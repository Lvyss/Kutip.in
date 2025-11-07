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
        // HAPUS/COMMENT yang ada HandleInertiaRequests
        $middleware->web(append: [
            // \App\Http\Middleware\HandleInertiaRequests::class, // HAPUS INI
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);

        // TAMBAH middleware admin kita
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
        'superadmin' => \App\Http\Middleware\SuperAdminMiddleware::class, // TAMBAH INI
    ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
?>