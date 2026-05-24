<?php

use App\Http\Middleware\ClearCacheDailyMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Lareon\CMS\App\Http\Middleware\SetLanguage;
use Lareon\Modules\Fence\App\Http\Middleware\FenceMiddleware;
use Lareon\Modules\Fence\App\Http\Middleware\HoneyPotMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->web(
            append: [
                SetLanguage::class,
                ClearCacheDailyMiddleware::class,
            ],
            prepend: [
                FenceMiddleware::class,
                HoneyPotMiddleware::class,
            ]
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
