<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\ForceJsonResponse;
use App\Http\Middleware\LimitUploadSize;
use App\Http\Middleware\TrackVisits;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        api: __DIR__ .'/../routes/api.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Reject oversized requests early, before Laravel parses body
        $middleware->prepend(LimitUploadSize::class);

        // Trust proxy headers (X-Forwarded-Proto/Host) so HTTPS is detected behind ngrok/Cloudflare
        $middleware->trustProxies(at: '*', headers:
            \Illuminate\Http\Request::HEADER_X_FORWARDED_FOR |
            \Illuminate\Http\Request::HEADER_X_FORWARDED_HOST |
            \Illuminate\Http\Request::HEADER_X_FORWARDED_PORT |
            \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO |
            \Illuminate\Http\Request::HEADER_X_FORWARDED_AWS_ELB
        );

        $middleware->api(prepend:[
            ForceJsonResponse::class,
        ]);
        $middleware->web(append: [
            TrackVisits::class,
        ]);
        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
