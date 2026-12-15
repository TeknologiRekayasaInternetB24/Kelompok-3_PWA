<?php

namespace App\Models;

use App\Support\PublicCatalogCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Promo extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saved(function () {
            Product::clearActivePromosCache();
            PublicCatalogCache::forgetCatalog();
        });
        static::deleted(function () {
            Product::clearActivePromosCache();
            PublicCatalogCache::forgetCatalog();
        });
    }

    protected $fillable = [
        'code',
        'title',
        'category_id',
        'product_id',
        'type',
        'amount',
        'duration_days',
        'min_purchase',
        'start_date',
        'end_date',
        'quota',
        'used_count',
        'is_active',
    ];

    protected $casts = [
        'amount' => 'integer',
        'duration_days' => 'integer',
        'min_purchase' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'quota' => 'integer',
        'used_count' => 'integer',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function isCurrentlyActive(): bool
    {
        if (!$this->is_active) {
            return false;
        }
        $today = now()->startOfDay();
        if ($this->start_date && $today->lt($this->start_date)) {
            return false;
        }
        if ($this->end_date && $today->gt($this->end_date)) {
            return false;
        }
        return true;
    }

    public function getDaysRemainingAttribute(): int
    {
        if (!$this->end_date) {
            return 99;
        }
        $diff = now()->startOfDay()->diffInDays($this->end_date, false);
        return max(0, (int) $diff);
    }
}
