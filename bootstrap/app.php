<?php

use App\Http\Controllers\Controller;
use App\Http\Middleware\ApiTokenMiddleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([__DIR__.'/../app/Console/Commands'])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'api.token' => ApiTokenMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role' => RoleMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        $middleware->redirectGuestsTo(fn (Request $request): ?string => $request->is('api/*')
            ? null
            : route('filament.admin.auth.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*')
                || $request->expectsJson(),
        );

        $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            return Controller::apiResponse(false, 'The requested API route or resource was not found.', 404);
        });

        $exceptions->render(function (AuthenticationException $exception, Request $request) {
            if (! $request->is('api/*') && ! $request->expectsJson()) {
                return null;
            }

            return Controller::apiResponse(
                false,
                'Unauthenticated.',
                401,
            );
        });

        /*
         * API validation errors.
         */
        $exceptions->render(function (
            ValidationException $exception,
            Request $request
        ) {
            if (! $request->is('api/*') && ! $request->expectsJson()) {
                return null;
            }

            $errors = $exception->errors();
            $message = collect($errors)->flatten()->first();
            $message = is_string($message)
                ? $message
                : $exception->getMessage();

            return Controller::apiResponse(
                false,
                $message,
                422,
                ['errors' => $errors],
            );
        });

        /*
         * Custom HTML error pages.
         */
        $exceptions->render(function (
            Throwable $exception,
            Request $request
        ) {
            // Let Laravel and Filament handle guest redirects.
            if ($exception instanceof AuthenticationException) {
                return null;
            }
            if ($request->is('api/*')) {
                $status = $exception instanceof HttpExceptionInterface
                    ? $exception->getStatusCode()
                    : 500;

                $message = match ($status) {
                    401 => 'Unauthenticated.',
                    403 => 'You do not have permission to perform this action.',
                    405 => 'This HTTP method is not allowed for this endpoint.',
                    413 => 'The uploaded request is too large. Please upload smaller images.',
                    419 => 'Your session has expired. Please sign in and try again.',
                    429 => 'Too many requests. Please wait before trying again.',
                    503 => 'The service is temporarily unavailable. Please try again later.',
                    default => $status >= 500
                        ? 'Unable to process your request. Please try again later.'
                        : 'Your request could not be processed. Please check your input.',
                };

                $headers = $exception instanceof HttpExceptionInterface
                    ? $exception->getHeaders()
                    : [];

                return Controller::apiResponse(false, $message, $status)->withHeaders($headers);
            }

            if ($request->expectsJson()) {
                return null;
            }

            $status = $exception instanceof HttpExceptionInterface
                ? $exception->getStatusCode()
                : match (true) {
                    $exception instanceof AuthorizationException => 403,
                    $exception instanceof AuthenticationException => 401,
                    default => 500,
                };

            $supportedStatuses = [401, 403, 404, 419, 429, 500, 503];

            if (! in_array($status, $supportedStatuses, true)) {
                return null;
            }

            $titles = [
                401 => 'Authentication Required',
                403 => 'Access Denied',
                404 => 'Page Not Found',
                419 => 'Page Expired',
                429 => 'Too Many Requests',
                500 => 'Internal Server Error',
                503 => 'Service Unavailable',
            ];

            $messages = [
                401 => 'Please sign in to access this page.',
                403 => 'You do not have permission to perform this action.',
                404 => 'The page you requested could not be found.',
                419 => 'Your session has expired. Please refresh and try again.',
                429 => 'Too many requests. Please wait before trying again.',
                500 => 'Something went wrong on our side. Please try again later.',
                503 => 'The service is temporarily unavailable. Please try again later.',
            ];

            return response()->view("errors.{$status}", [
                'errorCode' => $status,
                'title' => $titles[$status],
                'message' => $messages[$status],
                'exception' => $exception,
            ], $status);
        });
    })
    ->create();
