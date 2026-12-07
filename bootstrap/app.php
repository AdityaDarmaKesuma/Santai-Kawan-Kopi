<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Staf yang membuka halaman khusus Owner dialihkan ke Dashboard dengan pesan peringatan
        $exceptions->render(function (Throwable $exception, Request $request) {
            $isAccessDenied = $exception instanceof AuthorizationException
                || $exception instanceof AccessDeniedHttpException;

            if ($isAccessDenied && $request->user() && ! $request->expectsJson()) {
                return redirect()->route('home')
                    ->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut. Halaman ini khusus Owner.');
            }
        });
    })->create();
