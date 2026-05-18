<?php

use App\Http\Middleware\AdminMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);

        $middleware->api(prepend: [
            \App\Http\Middleware\DetectApiTier::class,
        ]);

        $middleware->api(append: [
            'throttle:api-tiered',
            \App\Http\Middleware\RecordApiRateUsage::class,
            \App\Http\Middleware\ApiJsonTransformer::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (TooManyRequestsHttpException $e, $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            $headers = $e->getHeaders();
            $payload = [
                'message' => $e->getMessage() ?: 'Too Many Requests',
            ];

            if (isset($headers['X-RateLimit-Limit'][0])) {
                $payload['limit'] = (int) $headers['X-RateLimit-Limit'][0];
            }

            if (isset($headers['X-RateLimit-Remaining'][0])) {
                $payload['remaining'] = (int) $headers['X-RateLimit-Remaining'][0];
            }

            if (isset($headers['Retry-After'][0])) {
                $payload['retry_after'] = (int) $headers['Retry-After'][0];
            }

            return response()->json($payload, 429)->withHeaders($headers);
        });
    })->create();
