<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // ✅ Registrasi middleware alias custom
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class, // ⬅️ ini WAJIB
            'role' => \App\Http\Middleware\RoleMiddleware::class, // role checker
        ]);

        // (kalau kamu punya middleware lain, tambahkan di sini juga)
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
