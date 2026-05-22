<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            '/odeme-sonuc', // Eski doping dönüşü
            '/kurumsal-abonelik/sonuc',
            // 🚀 YENİ: İyzico Kurumsal Abonelik Dönüş Rotaları
            '/abonelik/callback',
            '/subscription/callback',
            '*/callback' // Garanti joker rota
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();