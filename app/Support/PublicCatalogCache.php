<?php

namespace App\Support;

use App\Models\Announcement;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class PublicCatalogCache
{
    private const TTL_MINUTES = 5;
    private const CATEGORIES_KEY = 'public.catalog.categories.v1';
    private const PRODUCTS_KEY = 'public.catalog.products.v1';
    private const PROMOS_KEY = 'public.catalog.promos.v1';
    private const ANNOUNCEMENTS_KEY = 'public.store.announcements.v1';

    public static function categories(): Collection
    {
        $rows = Cache::remember(self::CATEGORIES_KEY, now()->addMinutes(self::TTL_MINUTES), fn () =>
            Category::where('is_active', true)
                ->orderBy('display_order', 'asc')
                ->withCount('products')
                ->get()
                ->map(fn (Category $category) => [
                    'attributes' => $category->getAttributes(),
                    'products_count' => $category->products_count,
                ])
                ->all()
        );

        return collect($rows)->map(function (array $row) {
            $category = (new Category())->newFromBuilder($row['attributes']);
            $category->setAttribute('products_count', $row['products_count']);

            return $category;
        });
    }

    public static function products(): Collection
    {
        $rows = Cache::remember(self::PRODUCTS_KEY, now()->addMinutes(self::TTL_MINUTES), fn () =>
            Product::where('status', '!=', 'habis')
                ->with('category')
                ->get()
                ->map(fn (Product $product) => [
                    'attributes' => $product->getAttributes(),
                    'category' => $product->category?->getAttributes(),
                ])
                ->all()
        );

        return collect($rows)->map(function (array $row) {
            $product = (new Product())->newFromBuilder($row['attributes']);
            if ($row['category'] !== null) {
                $category = (new Category())->newFromBuilder($row['category']);
                $product->setRelation('category', $category);
            }

            return $product;
        });
    }

    public static function promos(): Collection
    {
        $today = now('Asia/Jakarta')->toDateString();
        $rows = Cache::remember(self::PROMOS_KEY.'.'.$today, now()->addMinutes(self::TTL_MINUTES), fn () =>
            Promo::with(['product', 'category'])
                ->where('is_active', true)
                ->where(fn ($query) => $query->whereNull('end_date')->orWhereDate('end_date', '>=', $today))
                ->latest()
                ->get()
                ->map(fn (Promo $promo) => [
                    'attributes' => $promo->getAttributes(),
                    'product' => $promo->product?->getAttributes(),
                    'category' => $promo->category?->getAttributes(),
                ])
                ->all()
        );

        return collect($rows)->map(function (array $row) {
            $promo = (new Promo())->newFromBuilder($row['attributes']);
            if ($row['product'] !== null) {
                $promo->setRelation('product', (new Product())->newFromBuilder($row['product']));
            }
            if ($row['category'] !== null) {
                $promo->setRelation('category', (new Category())->newFromBuilder($row['category']));
            }

            return $promo;
        });
    }

    public static function activePromosForPricing(): Collection
    {
        $today = now('Asia/Jakarta')->startOfDay();
        $key = 'public.catalog.active-promos.'.$today->toDateString();

        $rows = Cache::remember($key, now()->addMinutes(self::TTL_MINUTES), fn () =>
            Promo::where('is_active', true)
                ->where(fn ($query) => $query->whereNull('start_date')->orWhereDate('start_date', '<=', $today))
                ->where(fn ($query) => $query->whereNull('end_date')->orWhereDate('end_date', '>=', $today))
                ->latest()
                ->get()
                ->map(fn (Promo $promo) => $promo->getAttributes())
                ->all()
        );

        return collect($rows)->map(fn (array $attributes) => (new Promo())->newFromBuilder($attributes));
    }

    public static function announcements(): Collection
    {
        $rows = Cache::remember(self::ANNOUNCEMENTS_KEY, now()->addMinutes(self::TTL_MINUTES), fn () =>
            Announcement::where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(fn (Announcement $announcement) => $announcement->getAttributes())
                ->all()
        );

        return collect($rows)->map(fn (array $attributes) => (new Announcement())->newFromBuilder($attributes));
    }

    public static function forgetCatalog(): void
    {
        Cache::forget(self::CATEGORIES_KEY);
        Cache::forget(self::PRODUCTS_KEY);
        Cache::forget(self::PROMOS_KEY.'.'.now('Asia/Jakarta')->toDateString());
        self::forgetActivePromosForPricing();
    }

    public static function forgetAnnouncements(): void
    {
        Cache::forget(self::ANNOUNCEMENTS_KEY);
    }

    public static function forgetActivePromosForPricing(): void
    {
        Cache::forget('public.catalog.active-promos.'.now('Asia/Jakarta')->toDateString());
    }
}
