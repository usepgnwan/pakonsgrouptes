<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'api.token' => \App\Http\Middleware\CheckApiToken::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AuthenticationException $e, $request) { 
            if ($request->expectsJson()) {
                return response()->json([
                    'status'  => false, 
                    'message' => 'Token tidak valid atau sudah expired'
                ], 401);
            }

        });
        $exceptions->render(function (ThrottleRequestsException $e, $request) { 
            if ($request->expectsJson()) { 
                $retry = $e->getHeaders()['Retry-After'] ?? 0;
                return response()->json([
                    'status'  => false,
                    'code'    => 429,
                    'message' => 'Terlalu banyak percobaan. Coba lagi pada ' .ceil($retry / 60) . " menit kedepan",
                  
                ], 429); 
            } 
        });


    })->create();
