<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

/**
 * AppServiceProvider = tempat menyiapkan layanan aplikasi saat aplikasi mulai.
 * Saat ini belum ada yang perlu disiapkan khusus, jadi isinya kosong.
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Set bahasa untuk fungsi tanggal Carbon (mis. "2 jam yang lalu" -> Bahasa Indonesia).
        Carbon::setLocale(config('app.locale'));
    }
}
