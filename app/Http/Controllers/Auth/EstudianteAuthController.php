<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\Periodo;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class EstudianteAuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'matricula' => ['required', 'string'],
            'curp' => ['required', 'string', 'size:18'],
        ]);

        $estudiante = Estudiante::where('matricula', $datos['matricula'])
            ->where('curp', strtoupper($datos['curp']))
            ->first();

        if (!$estudiante) {
            return back()
                ->withErrors([
                    'matricula' => 'La matrícula o CURP son incorrectas.',
                ])
                ->onlyInput('matricula');
        }

        $periodoActivo = Periodo::where('activo', true)->first();

        if (!$periodoActivo) {
            return back()->withErrors([
                'matricula' => 'No hay un periodo escolar activo.',
            ])->onlyInput('matricula');
        }

        $tieneAsignaciones = $estudiante->asignaciones()
            ->where('periodo_id', $periodoActivo->id)
            ->exists();

        if (!$tieneAsignaciones) {
            return back()->withErrors([
                'matricula' => 'No tienes materias asignadas en el periodo escolar activo.',
            ])->onlyInput('matricula');
        }

        $request->session()->regenerate();

        $request->session()->put('estudiante_id', $estudiante->id);
        $request->session()->put('estudiante_nombre', $estudiante->nombre_completo);

        return redirect()->route('estudiante.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget([
            'estudiante_id',
            'estudiante_nombre',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.estudiante');
    }
}
