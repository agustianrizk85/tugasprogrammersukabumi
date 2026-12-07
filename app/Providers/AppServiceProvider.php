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
        // Railway serves the application over HTTPS. Generate HTTPS URLs for
        // assets, routes, and redirects when running in production.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
