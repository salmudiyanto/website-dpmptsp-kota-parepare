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
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Tautan url()/asset() mengikuti APP_URL, sehingga tidak memuat /public
        // meskipun aplikasi disajikan dari subfolder (XAMPP) atau di balik proxy.
        $appUrl = rtrim((string) config('app.url'), '/');

        if ($appUrl !== '' && ! $this->app->runningInConsole()) {
            URL::forceRootUrl($appUrl);

            if (strpos($appUrl, 'https://') === 0) {
                URL::forceScheme('https');
            }
        }
    }
}
