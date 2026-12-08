<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class EstudianteAuthController extends Controller
{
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