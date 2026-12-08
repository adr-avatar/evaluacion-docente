<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EstudianteAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('estudiante_id')) {
            return redirect()
                ->route('login.estudiante')
                ->withErrors(['matricula' => 'Debes iniciar sesión con tu matrícula y CURP para acceder.']);
        }

        return $next($request);
    }
}