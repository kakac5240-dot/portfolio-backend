<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Derrière le proxy de Render, on veut des liens en https
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
