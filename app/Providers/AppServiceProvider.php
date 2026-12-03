<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Sumber data Lacak Perizinan: database perizinan (kpp) lewat ODBC; test memakai sumber data palsu
        $this->app->bind(\App\Services\Kpp\SumberDataPerizinan::class, \App\Services\Kpp\SumberDataPerizinanKpp::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Alamat dasar url()/asset() mengikuti host yang dipakai pengunjung (localhost, IP lokal,
        // atau domain), sehingga aset tetap termuat saat diakses dari perangkat lain.
        // Hanya skema yang dipaksa: https jika APP_URL memakai https (mis. di belakang proxy).
        if (strpos((string) config('app.url'), 'https://') === 0 && ! $this->app->runningInConsole()) {
            URL::forceScheme('https');
        }
    }
}
