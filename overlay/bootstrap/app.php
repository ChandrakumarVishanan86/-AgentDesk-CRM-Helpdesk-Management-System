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
        // The public chat endpoint is called from an embeddable widget, so it skips CSRF.
        // It is protected by an unguessable conversation token and per-IP rate limiting.
        $middleware->validateCsrfTokens(except: ['a/*/message']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
