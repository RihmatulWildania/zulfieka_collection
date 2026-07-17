<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

            $middleware->alias([
                'admin' => \App\Http\Middleware\AdminMiddleware::class,
            ]);

            // SESUAIKAN URL BARU DI SINI
            $middleware->validateCsrfTokens(except: [
                'midtrans/notification',
            ]);

        })
    ->withExceptions(function (Exceptions $exceptions): void {

        // Konfigurasi Exception (Bawaan project kamu)
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

    })
    ->create();