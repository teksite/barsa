<?php

use App\Http\Middleware\MinifyHtmlOutputMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Modules\Main\Http\Middleware\ConvertNumberMiddleware;
use Modules\RestrictIp\Http\Middleware\RestrictIpMiddleWare;
use Spatie\ResponseCache\Middlewares\CacheResponse;
use Spatie\ResponseCache\Middlewares\DoNotCacheResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            CacheResponse::class,
            ConvertNumberMiddleware::class,
            RestrictIpMiddleWare::class,
            //MinifyHtmlOutputMiddleware::class
        ]);
        $middleware->api(append: [
            ConvertNumberMiddleware::class,
            RestrictIpMiddleWare::class,
        ]);
        $middleware->alias([
            'doNotCacheResponse' => DoNotCacheResponse::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Record not found.'
                ], 404);
            }
        });
    })
    ->create();
