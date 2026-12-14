<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Support\PublicCatalogCache;

class Product extends Model
{
    use HasFactory;

    /** @var array<string, \Illuminate\Database\Eloquent\Collection<int, Promo>> */
    protected static array $activePromosCache = [];

    public static function clearActivePromosCache(): void
    {
        static::$activePromosCache = [];
        PublicCatalogCache::forgetActivePromosForPricing();
    }

    protected static function booted(): void
    {
        static::saved(fn () => PublicCatalogCache::forgetCatalog());
        static::deleted(fn () => PublicCatalogCache::forgetCatalog());
    }

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'strike_price',
        'cost_price',
        'stock',
        'status',
        'estimated_days',
        'image',
        'tags',
        'variations',
        'is_featured',
        'is_ai_recommended',
        'recommended_moments',
    ];

    protected $casts = [
        'price' => 'integer',
        'strike_price' => 'integer',
        'cost_price' => 'integer',
        'stock' => 'integer',
        'variations' => 'array',
        'recommended_moments' => 'array',
        'is_featured' => 'boolean',
        'is_ai_recommended' => 'boolean',
    ];

    protected $appends = [
        'final_price',
        'formatted_price',
        'formatted_strike_price',
        'discount_badge',
        'image_url',
    ];

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return asset('images/logo.jpg');
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }
        return asset(ltrim($this->image, '/'));
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getActivePromoAttribute(): ?Promo
    {
        $today = now()->startOfDay()->format('Y-m-d');
        $cacheKey = spl_object_id(app()) . '|' . $today;

        if (!isset(static::$activePromosCache[$cacheKey])) {
            static::$activePromosCache[$cacheKey] = PublicCatalogCache::activePromosForPricing();
        }

        $promos = static::$activePromosCache[$cacheKey];

        // 1. Cek promo langsung pada produk ini
        $promo = $promos->firstWhere('product_id', $this->id);
        if ($promo) {
            return $promo;
        }

        // 2. Cek promo pada kategori produk ini
        if ($this->category_id) {
            $catPromo = $promos->first(
                fn (Promo $p) => $p->category_id == $this->category_id && $p->product_id === null
            );
            if ($catPromo) {
                return $catPromo;
            }
        }

        // 3. Cek promo global (seluruh toko)
        return $promos->first(
            fn (Promo $p) => $p->category_id === null && $p->product_id === null
        );
    }

    public function getFinalPriceAttribute(): int
    {
        $promo = $this->active_promo;
        if (!$promo) {
            return (int) $this->price;
        }

        if ($promo->type === 'percent') {
            $discount = round(($this->price * $promo->amount) / 100);
            return max(0, (int) ($this->price - $discount));
        } else {
            return max(0, (int) ($this->price - $promo->amount));
        }
    }

    public function getEffectiveStrikePriceAttribute(): ?int
    {
        if ($this->active_promo) {
            return (int) $this->price;
        }
        return null;
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->final_price, 0, ',', '.');
    }

    public function getFormattedStrikePriceAttribute(): ?string
    {
        $strike = $this->effective_strike_price;
        return $strike ? 'Rp ' . number_format($strike, 0, ',', '.') : null;
    }

    public function getDiscountBadgeAttribute(): ?string
    {
        $promo = $this->active_promo;
        if (!$promo) {
            return null;
        }

        if ($promo->type === 'percent') {
            return '-' . $promo->amount . '%';
        } else {
            $pct = round(($promo->amount / max(1, $this->price)) * 100);
            return '-' . $pct . '%';
        }
    }
}
