<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/admin';

    public function boot(): void
    {
        $this->routes(function (): void {
            Route::middleware('admin')
                ->prefix('admin')
                ->group(base_path('routes/admin.php'));
        });
    }
}