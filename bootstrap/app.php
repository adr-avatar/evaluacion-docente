<?php

use App\Http\Middleware\EstudianteAuth;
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
        // Conserva aquí la línea redirectGuestsTo que ya tenía Saraymac, por ejemplo:
        $middleware->redirectGuestsTo(fn () => route('admin.login'));

        // Registra el alias para el middleware de estudiantes:
        $middleware->alias([
            'estudiante.auth' => EstudianteAuth::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
