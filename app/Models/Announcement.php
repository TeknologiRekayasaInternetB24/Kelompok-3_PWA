<?php

namespace App\Models;

use App\Support\PublicCatalogCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saved(fn () => PublicCatalogCache::forgetAnnouncements());
        static::deleted(fn () => PublicCatalogCache::forgetAnnouncements());
    }

    protected $fillable = [
        'title',
        'content',
        'type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Label estetik untuk tipe pengumuman
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'libur' => 'Toko Sedang Libur',
            'promo' => 'Promo & Event',
            default => 'Info Resmi Toko',
        };
    }

    /**
     * Warna badge berdasarkan tipe
     */
    public function getBadgeClassAttribute(): string
    {
        return match ($this->type) {
            'libur' => 'bg-primary text-white',
            'promo' => 'bg-rose-accent text-white',
            default => 'bg-secondary-container text-secondary font-bold',
        };
    }

    /**
     * Ikon material simbol
     */
    public function getIconAttribute(): string
    {
        return match ($this->type) {
            'libur' => 'event_busy',
            'promo' => 'local_offer',
            default => 'campaign',
        };
    }
}
