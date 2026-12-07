<?php

use App\Http\Middleware\BridgeJwtToSessionGuard;
use App\Http\Middleware\EnsureActiveAccount;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\FlushQueuedCookies;
use App\Http\Middleware\ForceHttpsScheme;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\RefreshJwtToken;
use App\Http\Middleware\UseWebGuardForEmailVerification;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([__DIR__.'/../app/Console/Commands'])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(ForceHttpsScheme::class);

        $middleware->trustProxies(at: ['192.168.0.80']);

        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(prepend: [
            FlushQueuedCookies::class,
        ]);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
            RefreshJwtToken::class,
            BridgeJwtToSessionGuard::class,
            UseWebGuardForEmailVerification::class,
        ]);

        $middleware->prependToPriorityList(
            before: AuthenticatesRequests::class,
            prepend: RefreshJwtToken::class,
        );
        $middleware->prependToPriorityList(
            before: AuthenticatesRequests::class,
            prepend: BridgeJwtToSessionGuard::class,
        );
        $middleware->prependToPriorityList(
            before: AuthenticatesRequests::class,
            prepend: UseWebGuardForEmailVerification::class,
        );

        $middleware->alias([
            'guest' => RedirectIfAuthenticated::class,
            'active' => EnsureActiveAccount::class,
            'role' => EnsureRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (InvalidSignatureException $exception, Request $request) {
            if (! $request->routeIs('verification.verify')) {
                return null;
            }

            Log::warning('Email verification signature rejected.', [
                'scheme' => $request->getScheme(),
                'host' => $request->getHost(),
                'path' => $request->path(),
                'query_keys' => array_keys($request->query()),
                'app_url' => config('app.url'),
            ]);

            return redirect()
                ->route('verification.notice')
                ->with('status', 'Tautan verifikasi tidak valid atau sudah kedaluwarsa. Silakan kirim ulang email verifikasi.');
        });
    })->create();
