<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$bootstrapCacheDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'eduhelperagent'.DIRECTORY_SEPARATOR.'bootstrap-cache';

if (! is_dir($bootstrapCacheDir)) {
    mkdir($bootstrapCacheDir, 0777, true);
}

foreach ([
    'APP_PACKAGES_CACHE' => $bootstrapCacheDir.DIRECTORY_SEPARATOR.'packages.php',
    'APP_SERVICES_CACHE' => $bootstrapCacheDir.DIRECTORY_SEPARATOR.'services.php',
    'APP_CONFIG_CACHE' => $bootstrapCacheDir.DIRECTORY_SEPARATOR.'config.php',
    'APP_EVENTS_CACHE' => $bootstrapCacheDir.DIRECTORY_SEPARATOR.'events.php',
] as $key => $value) {
    putenv("{$key}={$value}");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

// Ignore machine-level proxy variables that can break OpenRouter calls
// when they point to a dead local proxy (for example 127.0.0.1:9).
foreach (['HTTP_PROXY', 'HTTPS_PROXY', 'ALL_PROXY', 'http_proxy', 'https_proxy', 'all_proxy'] as $proxyVar) {
    putenv($proxyVar);
    unset($_ENV[$proxyVar], $_SERVER[$proxyVar]);
}

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

$drivePrefix = substr($bootstrapCacheDir, 0, 3);

if ($drivePrefix !== false) {
    $app->addAbsoluteCachePathPrefix($drivePrefix);
}

return $app;
