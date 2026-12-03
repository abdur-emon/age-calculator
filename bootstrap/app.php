<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // POST /calculate is a stateless, read-only JSON endpoint (no auth, no
        // side effects), so there is nothing for request-forgery protection to guard.
        $middleware->preventRequestForgery(except: ['calculate']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Validation errors on the JSON endpoint return 422 JSON, never a redirect.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('calculate') || $request->expectsJson(),
        );
    })
    ->booted(function (Application $app): void {
        // In production, build every URL (links, Vite assets, the logo) from APP_URL rather
        // than the request's Host header and scheme. The live domain (.dev) is HTTPS-only, so
        // assets must never come out as http:// behind a TLS-terminating proxy, and a spoofed
        // Host header can't change the generated URLs.
        if ($app->isProduction()) {
            URL::forceRootUrl(config('app.url'));
            URL::forceScheme(parse_url(config('app.url'), PHP_URL_SCHEME) ?: 'https');
        }
    })
    ->create();
