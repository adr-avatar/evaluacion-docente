<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asignacion;
use App\Models\Docente;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class CargaCsvController extends Controller
{
    /**
     * Procesa el CSV y registra estudiantes, docentes y asignaciones.
     *
     * El formato esperado es:
     * matricula,nombre_completo,curp,grado,grupo,materia,docente
     */
    public function procesar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'periodo_id' => ['required', 'integer', 'exists:periodos,id'],
            'archivo_csv' => ['required', 'file'],
        ]);

        $rutaArchivo = $datos['archivo_csv']->getRealPath();
        $archivo = $rutaArchivo !== false ? fopen($rutaArchivo, 'rb') : false;

        if ($archivo === false) {
            return back()
                ->withErrors(['archivo_csv' => 'No fue posible abrir el archivo CSV.'])
                ->withInput();
        }

        try {
            $encabezados = fgetcsv($archivo, 0, ',', '"', '\\');

            if ($encabezados === false) {
                return back()
                    ->withErrors(['archivo_csv' => 'El archivo CSV está vacío.'])
                    ->withInput();
            }

            // Elimina BOM UTF-8 y normaliza los nombres de las columnas.
            $encabezados = array_map(
                static fn ($columna) => strtolower(trim(str_replace("\xEF\xBB\xBF", '', (string) $columna))),
                $encabezados
            );

            $columnasRequeridas = [
                'matricula',
                'nombre_completo',
                'curp',
                'grado',
                'grupo',
                'materia',
                'docente',
            ];

            if (array_diff($columnasRequeridas, $encabezados) !== []) {
                return back()
                    ->withErrors([
                        'archivo_csv' => 'El encabezado del CSV no coincide con la plantilla esperada.',
                    ])
                    ->withInput();
            }

            $resultado = DB::transaction(function () use ($archivo, $encabezados, $datos): array {
                $filasProcesadas = 0;
                $vinculacionesCreadas = 0;

                while (($valores = fgetcsv($archivo, 0, ',', '"', '\\')) !== false) {
                    // Omite líneas completamente vacías.
                    $hayContenido = collect($valores)->contains(
                        static fn ($valor) => $valor !== null && trim((string) $valor) !== ''
                    );

                    if (!$hayContenido) {
                        continue;
                    }

                    // Completa columnas faltantes y descarta valores sobrantes.
                    $valores = array_slice(array_pad($valores, count($encabezados), null), 0, count($encabezados));
                    $fila = array_combine($encabezados, $valores);

                    $matricula = trim((string) ($fila['matricula'] ?? ''));
                    $nombreCompleto = trim((string) ($fila['nombre_completo'] ?? ''));
                    $curp = strtoupper(trim((string) ($fila['curp'] ?? '')));
                    $grado = trim((string) ($fila['grado'] ?? ''));
                    $grupo = strtoupper(trim((string) ($fila['grupo'] ?? '')));
                    $materia = trim((string) ($fila['materia'] ?? ''));
                    $docenteNombre = trim((string) ($fila['docente'] ?? ''));

                    // La Fase 1 no contiene una columna grado; se conserva junto al grupo.
                    $grupoCompleto = trim($grado) . strtoupper(trim($grupo));

                    // El CSV actual no incluye turno, por lo que se utiliza Matutino.
                    $turno = $fila['turno'] ?? 'Matutino';
                    $turno = trim((string) $turno);

                    // Reutiliza la matrícula y actualiza los datos importados del estudiante.
                    $estudiante = Estudiante::updateOrCreate(
                        ['matricula' => $matricula],
                        [
                            'curp' => $curp,
                            'nombre_completo' => $nombreCompleto,
                            'grupo' => $grupoCompleto,
                            'turno' => $turno,
                        ]
                    );

                    // Genera un identificador determinístico para no crear otro docente
                    // cuando el mismo nombre vuelva a aparecer en otra importación.
                    $numeroEmpleado = 'EMP-' . strtoupper(substr(md5(strtolower($docenteNombre)), 0, 8));

                    $docente = Docente::firstOrCreate(
                        ['nombre_completo' => $docenteNombre],
                        ['numero_empleado' => $numeroEmpleado]
                    );

                    // Reutiliza una asignación con el mismo periodo, docente, materia y grupo.
                    $asignacion = Asignacion::firstOrCreate([
                        'periodo_id' => $datos['periodo_id'],
                        'docente_id' => $docente->id,
                        'materia' => $materia,
                        'grupo' => $grupoCompleto,
                    ]);

                    // No vuelve a adjuntar ni modifica el estado de una relación existente.
                    $yaEstaVinculado = $estudiante->asignaciones()
                        ->where('asignaciones.id', $asignacion->id)
                        ->exists();

                    if (!$yaEstaVinculado) {
                        $estudiante->asignaciones()->attach($asignacion->id, [
                            'completado' => false,
                            'fecha_evaluacion' => null,
                        ]);

                        $vinculacionesCreadas++;
                    }

                    $filasProcesadas++;
                }

                return [
                    'filas' => $filasProcesadas,
                    'vinculaciones' => $vinculacionesCreadas,
                ];
            });

            return back()->with(
                'success',
                "Importación completada. Filas procesadas: {$resultado['filas']}. " .
                "Nuevas vinculaciones estudiante-asignación: {$resultado['vinculaciones']}."
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withErrors([
                    'archivo_csv' => 'No fue posible completar la importación. Revisa el registro de Laravel para conocer el detalle.',
                ])
                ->withInput();
        } finally {
            fclose($archivo);
        }
    }
}
