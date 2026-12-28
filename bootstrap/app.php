<?php

use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ThrottleRequestsException $exception, Request $request) {
            if (! $request->is('login')) {
                return null;
            }

            $errors = (new ViewErrorBag)->put('default', new MessageBag([
                'email' => 'Terlalu banyak percobaan masuk. Silakan coba lagi beberapa saat lagi.',
            ]));

            return response()->view('auth.login', [
                'errors' => $errors,
                'oldEmail' => (string) $request->input('email'),
                'retryAfter' => (int) ($exception->getHeaders()['Retry-After'] ?? 60),
            ], 429, $exception->getHeaders());
        });
    })->create();
