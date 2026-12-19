<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Asignacion;
use App\Models\Estudiante;
use App\Models\Pregunta;
use Illuminate\Http\Request;

class EstudianteEvaluacionController extends Controller
{
    /**
     * Muestra las evaluaciones asignadas al estudiante.
     */
    public function index(Request $request)
    {
        $estudianteId = $request->session()->get('estudiante_id');

        $estudiante = Estudiante::with([
            'asignaciones' => function ($query) {
                $query->with('docente', 'periodo')
                    ->withPivot('id', 'completado', 'fecha_evaluacion');
            }
        ])->findOrFail($estudianteId);

        $evaluaciones = $estudiante->asignaciones
            ->sortBy('docente.nombre_completo');

        return view('estudiante.evaluaciones', compact(
            'estudiante',
            'evaluaciones'
        ));
    }

    /**
     * Muestra el cuestionario de una asignación específica.
     */
    public function cuestionario(Request $request, Asignacion $asignacion)
    {
        $estudianteId = $request->session()->get('estudiante_id');

        $estudiante = Estudiante::findOrFail($estudianteId);

        $perteneceAlEstudiante = $estudiante->asignaciones()
            ->where('asignaciones.id', $asignacion->id)
            ->exists();

        abort_unless($perteneceAlEstudiante, 403);

        $preguntas = Pregunta::where('activa', true)
            ->orderBy('orden')
            ->get()
            ->groupBy('seccion');

        $asignacion->load('docente', 'periodo');

        return view('estudiante.cuestionario', compact(
            'estudiante',
            'asignacion',
            'preguntas'
        ));
    }
}
