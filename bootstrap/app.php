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
        // Ensure 'web' group has session and cookie middleware for SPA + session-backed APIs
        $middleware->appendToGroup('web', [
            Illuminate\Cookie\Middleware\EncryptCookies::class,
            Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            Illuminate\Session\Middleware\StartSession::class,
            Illuminate\View\Middleware\ShareErrorsFromSession::class,
        ]);

        // Allow cross-site requests from same-origin (default) with CSRF protection already handled by Sanctum
        // No changes to 'api' group are needed for token auth
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
