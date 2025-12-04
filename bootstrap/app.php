<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
// PENTING: Panggil file Middleware RoleMiddleware yang sudah dibuat
use App\Http\Middleware\RoleMiddleware; 

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // --- PENDAFTARAN ALIAS MIDDLEWARE ---
        // Ini kuncinya! Kita beri nama panggilan 'role' untuk RoleMiddleware
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
        // ------------------------------------
        
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();