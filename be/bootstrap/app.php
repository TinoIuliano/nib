<?php

use App\Http\Middleware\BloccaUtentiNonAttivi;
use App\Http\Middleware\ModalitaManutenzione;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
        $middleware->append(SecurityHeaders::class);
        $middleware->appendToGroup('web', ModalitaManutenzione::class);
        $middleware->appendToGroup('web', BloccaUtentiNonAttivi::class);
        // Deve girare prima di 'auth', altrimenti gli ospiti verrebbero reindirizzati al login prima dell'anteprima
        $middleware->prependToPriorityList(\Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class, \App\Http\Middleware\RideSharePreview::class);
        $middleware->redirectUsersTo('/area-personale');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
