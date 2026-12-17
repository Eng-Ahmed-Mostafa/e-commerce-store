<?php

use App\Http\Middleware\JwtMiddleware;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Http\Request;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands()
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'JwtMiddleware' => JwtMiddleware::class
        ]);

        // A signed-in user who opens /login or /register goes to the dashboard
        // for their role instead of the framework's default /home or /dashboard.
        $middleware->redirectUsersTo(
            fn (Request $request) => $request->user()->homeRoute()
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
