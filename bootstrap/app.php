<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'atlet' => \App\Http\Middleware\AthleteMiddleware::class,
            'coach' => \App\Http\Middleware\CoachMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

// Vercel serverless functions have a read-only filesystem outside /tmp.
if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    $storagePath = '/tmp/storage';
    foreach (['', '/framework/views', '/framework/cache', '/framework/sessions', '/logs'] as $dir) {
        if (! is_dir($storagePath.$dir)) {
            mkdir($storagePath.$dir, 0755, true);
        }
    }
    $app->useStoragePath($storagePath);
}

return $app;
