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
        // Endpoint integrasi SIPASTI diproteksi secret/HMAC sendiri, bukan CSRF browser
        $middleware->preventRequestForgery(except: [
            'api/integrasi/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, Request $request) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Ukuran berkas yang diunggah terlalu besar (maksimal 20MB per berkas).',
                    'errors' => [
                        'file1' => ['Ukuran berkas melebihi batas maksimal unggahan server (20MB).'],
                    ],
                ], 422);
            }

            return back()->withErrors(['file1' => 'Ukuran berkas melebihi batas maksimal unggahan server (20MB).']);
        });
    })->create();
