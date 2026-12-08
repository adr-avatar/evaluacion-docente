<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EstudianteAuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'matricula' => ['required', 'string'],
            'curp'      => ['required', 'string'],
        ]);

        $estudiante = Estudiante::where('matricula', trim($credenciales['matricula']))
            ->where('curp', strtoupper(trim($credenciales['curp'])))
            ->first();

        if (! $estudiante) {
            return back()
                ->withErrors(['matricula' => 'La matrícula o la CURP no coinciden con nuestros registros.'])
                ->onlyInput('matricula');
        }

        $request->session()->regenerate();
        $request->session()->put([
            'estudiante_id'     => $estudiante->id,
            'estudiante_nombre' => $estudiante->nombre_completo,
        ]);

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