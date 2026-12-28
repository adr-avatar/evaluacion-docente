<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Asignacion;
use App\Models\Estudiante;
use App\Models\Pregunta;
use App\Models\RespuestaEvaluacion;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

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

        $asignacionDelEstudiante = $estudiante->asignaciones()
            ->where('asignaciones.id', $asignacion->id)
            ->first();

        abort_unless($asignacionDelEstudiante, 403);

        if ($asignacionDelEstudiante->pivot->completado) {
            return redirect()
                ->route('estudiante.evaluaciones')
                ->with('info', 'Esta evaluación ya fue completada.');
        }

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

    /**
     * Valida y guarda las respuestas de forma anónima.
     * La relación estudiante-asignación se marca como completada en la
     * misma transacción que inserta las respuestas.
     */
    public function guardar(Request $request, Asignacion $asignacion): RedirectResponse
    {
        $estudianteId = $request->session()->get('estudiante_id');
        $estudiante = Estudiante::findOrFail($estudianteId);

        // Verifica que la asignación realmente pertenezca al estudiante.
        $asignacionDelEstudiante = $estudiante->asignaciones()
            ->where('asignaciones.id', $asignacion->id)
            ->first();

        abort_unless($asignacionDelEstudiante, 403);

        if ($asignacionDelEstudiante->pivot->completado) {
            return redirect()
                ->route('estudiante.evaluaciones')
                ->with('error', 'Esta evaluación ya fue enviada anteriormente.');
        }

        $preguntas = Pregunta::where('activa', true)
            ->orderBy('orden')
            ->get();

        if ($preguntas->isEmpty()) {
            return redirect()
                ->route('estudiante.evaluaciones')
                ->with('error', 'No hay preguntas activas para evaluar.');
        }

        // Solo se aceptan identificadores de preguntas activas existentes.
        $idsPreguntasPermitidas = $preguntas->modelKeys();
        $reglas = [
            'respuestas' => [
                'required',
                'array:' . implode(',', $idsPreguntasPermitidas),
            ],
        ];

        foreach ($preguntas as $pregunta) {
            $campoRespuesta = "respuestas.{$pregunta->id}";

            if ($pregunta->tipo === 'escala') {
                $reglas[$campoRespuesta] = ['required', 'array:puntuacion'];
                $reglas["{$campoRespuesta}.puntuacion"] = [
                    'required',
                    'integer',
                    'between:1,5',
                ];
            } elseif ($pregunta->tipo === 'texto') {
                $reglas[$campoRespuesta] = ['required', 'array:comentario'];
                $reglas["{$campoRespuesta}.comentario"] = [
                    'nullable',
                    'string',
                ];
            }
        }

        $datosValidados = $request->validate($reglas, [
            'respuestas.required' => 'Debes completar las respuestas del cuestionario.',
            'respuestas.*.puntuacion.required' => 'Debes seleccionar una opción para cada pregunta de escala.',
            'respuestas.*.puntuacion.integer' => 'Las puntuaciones deben ser números enteros.',
            'respuestas.*.puntuacion.between' => 'Las puntuaciones deben estar entre 1 y 5.',
        ]);

        $respuestas = $datosValidados['respuestas'];

        $guardado = DB::transaction(function () use (
            $estudianteId,
            $asignacion,
            $preguntas,
            $respuestas
        ): bool {
            // Bloquea la fila del pivote para impedir dos envíos simultáneos.
            $pivote = DB::table('estudiante_asignacion')
                ->where('estudiante_id', $estudianteId)
                ->where('asignacion_id', $asignacion->id)
                ->lockForUpdate()
                ->first();

            abort_unless($pivote, 403);

            if ($pivote->completado) {
                return false;
            }

            foreach ($preguntas as $pregunta) {
                $respuesta = $respuestas[$pregunta->id];

                RespuestaEvaluacion::create([
                    'asignacion_id' => $asignacion->id,
                    'pregunta_id' => $pregunta->id,
                    'puntuacion' => $pregunta->tipo === 'escala'
                        ? (int) $respuesta['puntuacion']
                        : null,
                    'comentario' => $pregunta->tipo === 'texto'
                        ? ($respuesta['comentario'] ?? null)
                        : null,
                ]);
            }

            DB::table('estudiante_asignacion')
                ->where('id', $pivote->id)
                ->update([
                    'completado' => true,
                    'fecha_evaluacion' => now()->toDateString(),
                ]);

            return true;
        });

        if (! $guardado) {
            return redirect()
                ->route('estudiante.evaluaciones')
                ->with('error', 'Esta evaluación ya fue enviada anteriormente.');
        }

        return redirect()
            ->route('estudiante.evaluaciones')
            ->with('success', 'Evaluación enviada correctamente. Tus respuestas se guardaron de forma anónima.');
    }
}
