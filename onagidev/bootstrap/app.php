<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        using: function () {
            Route::middleware('web')->group(base_path('routes/static-assets.php'));

            if (config('domains.routing_enabled')) {
                Route::middleware('web')
                    ->domain(config('domains.landing'))
                    ->group(base_path('routes/landing.php'));

                Route::middleware('web')
                    ->domain(config('domains.marketplace'))
                    ->group(base_path('routes/marketplace.php'));
            } else {
                // Landing site is served on the www subdomain in production; main host = marketplace entry.
                Route::middleware('web')->get('/', function () {
                    return redirect()->route('marketplace.home');
                });

                Route::middleware('web')
                    ->prefix(trim(config('domains.marketplace_path_prefix', 'marketplace'), '/'))
                    ->group(base_path('routes/marketplace.php'));
            }
        },
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: env('TRUSTED_PROXIES', '*'));
        $middleware->web(prepend: [
            \App\Http\Middleware\AssignCspNonce::class,
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\EdgeAwareRateLimit::class,
            \App\Http\Middleware\SecurityHeaders::class,
        ]);
        $middleware->redirectGuestsTo(fn () => route('marketplace.login'));
        $middleware->redirectUsersTo(fn () => route('marketplace.account'));
        $middleware->alias([
            'seller.active' => \App\Http\Middleware\EnsureActiveSeller::class,
            'marketplace.admin' => \App\Http\Middleware\EnsureMarketplaceAdmin::class,
            'marketplace.email_verified' => \App\Http\Middleware\EnsureMarketplaceEmailVerified::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();