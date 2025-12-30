<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; 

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
        // Jika URL mengandung 'ngrok', paksa gunakan HTTPS
        if (str_contains(request()->url(), 'ngrok')) {
            URL::forceScheme('https');
        }
    }
}