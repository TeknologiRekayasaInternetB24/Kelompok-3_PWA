<?php

namespace App\Providers;

use App\Support\PublicCatalogCache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Bagikan data pengumuman toko aktif dan status libur ke seluruh tampilan publik
        View::composer(['layouts.app', 'public.*'], function ($view) {
            $activeAnnouncements = collect();
            $isStoreHoliday = false;

            try {
                if (Schema::hasTable('announcements')) {
                    $activeAnnouncements = PublicCatalogCache::announcements();
                    $isStoreHoliday = $activeAnnouncements->contains('type', 'libur');
                }
            } catch (\Throwable $e) {
                // Graceful fallback jika tabel belum ada / error
            }

            // Hitung jam operasional WIB (08:00 - 20:00 WIB)
            $nowWib = now('Asia/Jakarta');
            $currentHour = (int) $nowWib->format('G'); // 0 - 23
            $isOpenHours = ($currentHour >= 8 && $currentHour < 20);

            if ($isStoreHoliday) {
                $storeStatus = 'holiday';
                $storeStatusBadge = 'Toko Sedang Libur';
                $storeScheduleSummary = 'Libur Hari Ini (Konsultasi WA Tetap Buka)';
                $storeScheduleDetail = 'Toko fisik libur hari ini • Buka kembali besok 08:00 WIB';
            } elseif ($isOpenHours) {
                $storeStatus = 'open';
                $storeStatusBadge = 'Buka Sekarang';
                $storeScheduleSummary = 'Buka Hari Ini (08:00 - 20:00 WIB)';
                $storeScheduleDetail = 'Buka setiap hari • Siap melayani pemesanan buket';
            } else {
                $storeStatus = 'closed';
                $storeStatusBadge = 'Tutup Sementara';
                $storeScheduleSummary = 'Tutup Sementara (Buka Pukul 08:00 WIB)';
                $storeScheduleDetail = 'Operasional 08:00 - 20:00 WIB • Chat WhatsApp tetap dapat diproses besok';
            }

            $view->with('activeAnnouncements', $activeAnnouncements)
                 ->with('isStoreHoliday', $isStoreHoliday)
                 ->with('isOpenHours', $isOpenHours)
                 ->with('storeStatus', $storeStatus)
                 ->with('storeStatusBadge', $storeStatusBadge)
                 ->with('storeScheduleSummary', $storeScheduleSummary)
                 ->with('storeScheduleDetail', $storeScheduleDetail);
        });

        // Bagikan data bank aktif ke seluruh panel admin (Keuangan, Pesanan, dsb)
        View::composer(['layouts.admin', 'admin.*'], function ($view) {
            $availableBanks = collect();
            try {
                if (Schema::hasTable('banks')) {
                    $availableBanks = \App\Models\Bank::where('is_active', true)->orderBy('id')->get();
                }
            } catch (\Throwable $e) {}
            $view->with('availableBanks', $availableBanks);
        });
    }
}
