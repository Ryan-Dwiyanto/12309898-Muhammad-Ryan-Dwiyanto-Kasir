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
        $middleware->alias([
            'islogin' => \App\Http\Middleware\Islogin::class,
            'isnotlogin' => \App\Http\Middleware\IsNotLogin::class,
            'isadmin' => \App\Http\Middleware\IsAdmin::class,
            'iskasir' => \App\Http\Middleware\IsKasir::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
