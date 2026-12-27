<?php

use App\Console\Commands\SimulateTrackingUpdates;
use App\Http\Middleware\EnsureAdminAuthenticated;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\TrackWebsiteVisit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([
        SimulateTrackingUpdates::class,
    ])
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin.auth' => EnsureAdminAuthenticated::class,
            'active.user' => EnsureUserIsActive::class,
        ]);

        $middleware->web(append: [
            TrackWebsiteVisit::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
