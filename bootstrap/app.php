<?php

use App\Http\Middleware\EnsurePasswordChanged;
use App\Http\Middleware\PermissionMiddleware;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SecurityHeadersMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeadersMiddleware::class);
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'password.changed' => EnsurePasswordChanged::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function ($response, Throwable $exception, Request $request) {
            if ($request->expectsJson()) {
                return $response;
            }

            if ($exception instanceof PostTooLargeException) {
                $backUrl = $request->headers->get('referer');
                if ($backUrl && str_starts_with($backUrl, url('/'))) {
                    return redirect($backUrl)->withErrors([
                        'upload' => 'Uploaded files exceed the server upload limit (64MB max). Please upload smaller or compressed files.',
                    ]);
                }

                return response()->view('errors.generic', [
                    'status' => 413,
                    'title' => 'Uploaded Files Are Too Large',
                    'message' => 'Your uploaded image or video exceeds the maximum allowed upload size (64MB). Please compress the file or upload one at a time.',
                ], 413);
            }

            $status = $response->getStatusCode();
            $friendlyHandled = [401, 403, 404, 419, 429, 500, 503];

            if ($exception instanceof HttpExceptionInterface && ! in_array($status, $friendlyHandled, true) && $status >= 400) {
                return response()->view('errors.generic', [
                    'status' => $status,
                    'title' => 'Request Cannot Be Completed',
                    'message' => 'We could not process that request cleanly. Please check the URL or return to the homepage.',
                ], $status);
            }

            return $response;
        });
    })->create();
