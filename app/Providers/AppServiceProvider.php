<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        // Prevent "Specified key was too long" errors on older MySQL / MariaDB shared hosts.
        Schema::defaultStringLength(191);

        // Force HTTPS asset and route URLs when deployed behind a TLS reverse proxy (e.g., Render/Railway).
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
