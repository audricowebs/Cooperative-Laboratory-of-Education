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
    ->withMiddleware(function (Middleware $middleware): void {
        // alias middleware (gaya yang sama dengan mini-gramedia)
        $middleware->alias([
            'isLoggedIn' => App\Http\Middleware\IsLoggedIn::class,
            'isGuest' => App\Http\Middleware\IsGuest::class,
            'isGuru' => App\Http\Middleware\IsGuru::class,
            'isMurid' => App\Http\Middleware\IsMurid::class,
            'isAdmin' => App\Http\Middleware\IsAdmin::class,
            'wajibGantiPassword' => App\Http\Middleware\WajibGantiPassword::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
