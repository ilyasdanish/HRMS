<?php

use App\Http\Middleware\SetEmployeeTimezone;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ✅ Route middleware aliases (Spatie roles, etc.)
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'timezone' => SetEmployeeTimezone::class,
        ]);

        // ✅ Add your custom middleware to the `web` group
        $middleware->appendToGroup('web', SetEmployeeTimezone::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
