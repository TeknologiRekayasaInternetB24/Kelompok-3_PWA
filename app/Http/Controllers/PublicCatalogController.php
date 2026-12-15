<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\PublicCatalogCache;
use Illuminate\Http\Request;

class PublicCatalogController extends Controller
{
    public function index(Request $request)
    {
        $selectedCategory = $request->query('kategori');
        $search = trim((string) $request->query('cari', ''));
        $maxPrice = $request->query('max_harga');

        $categories = PublicCatalogCache::categories();
        $allActiveProducts = PublicCatalogCache::products();
        $promos = PublicCatalogCache::promos();

        $productsQuery = $allActiveProducts->filter(function (Product $product) use ($selectedCategory, $search, $maxPrice) {
            if ($selectedCategory && $product->category?->slug !== $selectedCategory) {
                return false;
            }

            if ($search !== '') {
                $categoryName = $product->category?->name ?? '';
                $matchesSearch = stripos($product->name, $search) !== false
                    || stripos((string) $product->description, $search) !== false
                    || stripos((string) $product->tags, $search) !== false
                    || stripos($categoryName, $search) !== false;

                if (!$matchesSearch) {
                    return false;
                }
            }

            return !($maxPrice && is_numeric($maxPrice)) || $product->price <= (int) $maxPrice;
        });

        // 1. Koleksi Produk Flash Sale Khusus (Hanya tampil jika tidak sedang menggunakan kata kunci pencarian)
        if ($search === '') {
            $flashSaleProducts = $allActiveProducts->filter(function ($prod) {
                return $prod->discount_badge !== null;
            })->shuffle();

            $flashSaleIds = $flashSaleProducts->pluck('id')->all();

            // Filter Katalog Reguler (Tidak dobel: produk yang sudah di Flash Sale dikeluarkan dari bawah)
            if (!empty($flashSaleIds)) {
                $productsQuery = $productsQuery->reject(fn (Product $product) => in_array($product->id, $flashSaleIds, true));
            }
        } else {
            $flashSaleProducts = collect();
        }

        // Produk Favorit tetap diprioritaskan di atas, namun posisi sesama favorit maupun produk reguler otomatis diacak (dinamis) setiap reload
        $products = $productsQuery->where('is_featured', true)->shuffle()
            ->concat($productsQuery->where('is_featured', false)->shuffle())
            ->values();

        return view('public.etalase', compact('categories', 'products', 'promos', 'flashSaleProducts', 'selectedCategory', 'search', 'maxPrice'));
    }

    public function showProduct($slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        return response()->json($product);
    }

    public function aiBudget(Request $request)
    {
        $minPrice = (int) (Product::where('status', '!=', 'habis')->min('price') ?: 35000);
        $maxPrice = (int) (Product::where('status', '!=', 'habis')->max('price') ?: 500000);

        $hasApplied = $request->has('terapkan');
        $rawBudget = $request->query('budget');
        if ($rawBudget !== null && $rawBudget !== '' && is_numeric($rawBudget)) {
            $budget = (int) $rawBudget;
        } else {
            $budget = min(200000, $maxPrice);
        }

        $momentsParam = $request->query('momen', ['wisuda']);
        $categoryParam = $request->query('kategori', 'semua');

        if (is_string($categoryParam)) {
            $selectedCategories = array_values(array_filter(array_map('trim', explode(',', $categoryParam))));
        } elseif (is_array($categoryParam)) {
            $selectedCategories = array_values(array_filter(array_map('trim', $categoryParam)));
        } else {
            $selectedCategories = ['semua'];
        }

        if (empty($selectedCategories)) {
            $selectedCategories = ['semua'];
        }

        $selectedCategory = implode(',', $selectedCategories);

        if (is_string($momentsParam)) {
            $selectedMoments = array_filter(array_map('trim', explode(',', $momentsParam)));
        } elseif (is_array($momentsParam)) {
            $selectedMoments = $momentsParam;
        } else {
            $selectedMoments = ['wisuda'];
        }

        if (empty($selectedMoments)) {
            $selectedMoments = ['semua'];
        }

        $upsellProducts = collect();

        $applyCategoryFilter = function ($builder) use ($selectedCategories) {
            if (!in_array('semua', $selectedCategories) && count($selectedCategories) > 0) {
                $numericIds = array_values(array_filter($selectedCategories, 'is_numeric'));
                $builder->whereHas('category', function ($q) use ($selectedCategories, $numericIds) {
                    $q->where(function ($sub) use ($selectedCategories, $numericIds) {
                        $sub->whereIn('slug', $selectedCategories);
                        if (!empty($numericIds)) {
                            $sub->orWhereIn('id', $numericIds);
                        }
                    });
                });
            }
        };

        if ($hasApplied || $request->wantsJson()) {
            $query = Product::where('status', '!=', 'habis')->with('category');

            if ($budget) {
                $query->where('price', '<=', $budget);
            }

            $applyCategoryFilter($query);

            if (!in_array('semua', $selectedMoments) && count($selectedMoments) > 0) {
                $query->where(function ($q) use ($selectedMoments) {
                    foreach ($selectedMoments as $m) {
                        $mClean = trim($m);
                        if ($mClean) {
                            $q->orWhereJsonContains('recommended_moments', $mClean)
                              ->orWhere('tags', 'like', "%{$mClean}%")
                              ->orWhere('name', 'like', "%{$mClean}%");
                        }
                    }
                });
            }

            $recommendations = $query->orderBy('price', 'desc')->take(12)->get();

            // Koleksi sedikit di atas budget (+10% s.d +25% dari budget yang dicari)
            if ($budget && $budget < $maxPrice) {
                $upsellQuery = Product::where('status', '!=', 'habis')
                    ->where('price', '>', $budget)
                    ->where('price', '<=', (int) ($budget * 1.25))
                    ->with('category');

                $applyCategoryFilter($upsellQuery);

                $upsellProducts = $upsellQuery->orderBy('price', 'asc')->take(4)->get();
            }

            // If no strict match, fallback to closest within budget
            if ($recommendations->isEmpty()) {
                $fallbackQuery = Product::where('status', '!=', 'habis')
                    ->with('category')
                    ->where('price', '<=', $budget * 1.3);

                $applyCategoryFilter($fallbackQuery);

                $recommendations = $fallbackQuery->orderBy('price', 'asc')->take(8)->get();
            }
        } else {
            $recommendations = collect();
        }

        $categories = Category::where('is_active', true)->orderBy('display_order')->get();
        $moment = implode(',', $selectedMoments);

        $aiAdvice = null;
        if ($hasApplied && $recommendations->isNotEmpty()) {
            $matchedNames = $recommendations->pluck('name')->toArray();
            $aiAdvice = app(\App\Services\GroqService::class)->generateConsultationAdvice(
                $budget,
                $moment,
                !in_array('semua', $selectedCategories) ? implode(', ', $selectedCategories) : null,
                $matchedNames
            );
        }

        if ($request->wantsJson()) {
            return response()->json([
                'budget' => $budget,
                'category' => $selectedCategory,
                'categories' => $selectedCategories,
                'moments' => $selectedMoments,
                'count' => $recommendations->count(),
                'products' => $recommendations,
                'upsell' => $upsellProducts,
                'advice' => $aiAdvice,
            ]);
        }

        return view('public.rekomendasi-ai', compact('recommendations', 'upsellProducts', 'budget', 'minPrice', 'maxPrice', 'selectedMoments', 'moment', 'categories', 'selectedCategory', 'selectedCategories', 'hasApplied', 'aiAdvice'));
    }

    public function promos()
    {
        $promos = PublicCatalogCache::promos();

        return view('public.promos', compact('promos'));
    }
}
