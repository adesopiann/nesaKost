<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\RedirectAuthenticatedUser;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'redirect.authenticated' => RedirectAuthenticatedUser::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (\Throwable $exception, Request $request) {
        // Keep API/JSON responses in their normal JSON format.
        if ($request->is('api/*') || $request->expectsJson()) {
            return null;
        }

        // Laravel's validation/authentication redirects should retain their native behavior.
        if ($exception instanceof \Illuminate\Validation\ValidationException
            || $exception instanceof \Illuminate\Authentication\AuthenticationException) {
            return null;
        }

        $status = $exception instanceof HttpExceptionInterface
            ? $exception->getStatusCode()
            : 500;

        // Render friendly pages for common client/server HTTP failures.
        $supportedStatuses = [400, 401, 403, 404, 405, 419, 429, 500, 502, 503, 504];
        if (! in_array($status, $supportedStatuses, true)) {
            return null;
        }

        return response()->view('errors.http', ['status' => $status], $status);
        });
    })
    ->create();
