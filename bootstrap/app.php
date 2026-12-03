<?php

use App\Http\Middleware\EnsureUserIsSuperadmin;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\TrackPublicVisitor;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: [
            'kws_vid',
        ]);

        $middleware->validateCsrfTokens(except: [
            'api/visitor-ping',
            'api/visitor-leave',
            'laporkan-masalah',
        ]);

        $middleware->web(append: [
            TrackPublicVisitor::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'superadmin' => EnsureUserIsSuperadmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function (Response $response, Throwable $exception, Request $request) {
            $status = $response->getStatusCode();

            // Tangani status error HTTP utama (403, 404, 500, 503)
            if (in_array($status, [403, 404, 500, 503])) {
                if ($request->is('api/*') || $request->expectsJson()) {
                    return $response;
                }

                // Biarkan debugger lokal menampilkan stack trace jika APP_DEBUG aktif untuk error 500
                if ($status === 500 && config('app.debug')) {
                    return $response;
                }

                return Inertia::render('Error', [
                    'status' => $status,
                    'message' => $exception instanceof HttpExceptionInterface ? $exception->getMessage() : null,
                ])->toResponse($request)->setStatusCode($status);
            }

            // Tangani error token CSRF / Sesi Kedaluwarsa (419)
            if ($status === 419) {
                if ($request->header('X-Inertia')) {
                    return back()->with([
                        'error' => 'Sesi keamanan formulir Anda telah kedaluwarsa. Silakan coba kembali.',
                    ]);
                }

                return Inertia::render('Error', [
                    'status' => 419,
                    'message' => 'Sesi keamanan telah kedaluwarsa.',
                ])->toResponse($request)->setStatusCode(419);
            }

            return $response;
        });
    })->create();
