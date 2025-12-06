<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register alias middleware
        $middleware->alias([
            'role' => App\Http\Middleware\CheckRole::class,
            'check.banned' => App\Http\Middleware\CheckBanned::class,
        ]);
        
        // Add global middleware (akan dieksekusi untuk semua request)
        $middleware->web([
            App\Http\Middleware\ShareAdminData::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();