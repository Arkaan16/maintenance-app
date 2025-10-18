<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerRouteMiddleware();
    }
    
    /**
     * Register route middleware
     */
    protected function registerRouteMiddleware(): void
    {
        Route::aliasMiddleware('role', \App\Http\Middleware\CheckRole::class);
    }
}
