<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Rutas Web (HTML, vistas, formularios)
        Route::middleware('web')
            ->group(base_path('routes/web.php'));

        // Rutas API (JSON, tokens, autenticación)
        Route::middleware('api')
            ->prefix('api')
            ->group(base_path('routes/api.php'));
    }
}