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
     * Valida, procesa el CSV y registra estudiantes, docentes y asignaciones.
     *
     * Formato esperado:
     * matricula,nombre_completo,curp,grado,grupo,materia,docente
     */
    public function procesar(Request $request): RedirectResponse
    {
        $datos = $request->validate(
            [
                'periodo_id' => ['required', 'integer', 'exists:periodos,id'],
                'archivo_csv' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
            ],
            [
                'periodo_id.required' => 'Debes seleccionar un periodo escolar.',
                'archivo_csv.required' => 'Debes seleccionar un archivo CSV.',
                'archivo_csv.mimes' => 'El archivo debe tener formato .csv.',
                'archivo_csv.max' => 'El archivo no debe pesar más de 2 MB.',
            ]
        );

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

            $faltantes = array_diff($columnasRequeridas, $encabezados);

            if ($faltantes !== []) {
                return back()
                    ->withErrors([
                        'archivo_csv' => 'Faltan columnas requeridas en el encabezado: ' . implode(', ', $faltantes) . '.',
                    ])
                    ->withInput();
            }

            // Fase 1: Lectura y validación completa antes de insertar en BD.
            $filasValidas = [];
            $errores = [];
            $numeroFila = 1; // La fila 1 corresponde al encabezado.
            $clavesEnArchivo = [];
            $curpPorMatriculaEnArchivo = [];

            while (($valores = fgetcsv($archivo, 0, ',', '"', '\\')) !== false) {
                $numeroFila++;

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
                $grupo = trim((string) ($fila['grupo'] ?? ''));
                $materia = trim((string) ($fila['materia'] ?? ''));
                $docenteNombre = trim((string) ($fila['docente'] ?? ''));

                // EPO 364 opera únicamente en turno Vespertino.
                $turno = !empty($fila['turno'])
                    ? ucfirst(strtolower(trim((string) $fila['turno'])))
                    : 'Vespertino';

                // 1. Validación de campos vacíos.
                $camposVacios = [];
                foreach ([
                    'matricula' => $matricula,
                    'nombre_completo' => $nombreCompleto,
                    'curp' => $curp,
                    'grado' => $grado,
                    'grupo' => $grupo,
                    'materia' => $materia,
                    'docente' => $docenteNombre,
                ] as $campo => $valor) {
                    if ($valor === '') {
                        $camposVacios[] = $campo;
                    }
                }

                if ($camposVacios !== []) {
                    $errores[] = "Fila {$numeroFila}: faltan datos obligatorios (" . implode(', ', $camposVacios) . ').';
                    continue;
                }

                // 2. Validación de formatos.
                if (preg_match('/^[A-Z0-9]{18}$/', $curp) !== 1) {
                    $errores[] = "Fila {$numeroFila}: la CURP '{$curp}' no es válida (debe tener exactamente 18 caracteres alfanuméricos).";
                }

                if (!ctype_digit($grado) || (int) $grado < 1 || (int) $grado > 6) {
                    $errores[] = "Fila {$numeroFila}: el grado/semestre '{$grado}' debe ser un número entre 1 y 6.";
                }

                if (!ctype_digit($grupo) || strlen($grupo) > 3 || (int) $grupo < 1) {
                    $errores[] = "Fila {$numeroFila}: el grupo '{$grupo}' debe ser numérico (ej. 02, 2 o 502).";
                }

                // Arma el identificador Semestre + Grupo (ej. 5 + 02 => 502, 1 + 5 => 105).
                // Si el CSV ya trae el código completo de 3 dígitos (ej. 502), lo respeta.
                if (strlen($grupo) === 3) {
                    if ($grupo[0] !== $grado) {
                        $errores[] = "Fila {$numeroFila}: el grupo '{$grupo}' no coincide con el grado/semestre '{$grado}'.";
                    }
                    $grupoCompleto = $grupo;
                } else {
                    $grupoCompleto = $grado . str_pad($grupo, 2, '0', STR_PAD_LEFT);
                }

                // 3. Validación de filas duplicadas dentro del mismo CSV.
                $claveUnica = strtolower($matricula) . '|' . strtolower($materia) . '|' . $grupoCompleto;
                if (isset($clavesEnArchivo[$claveUnica])) {
                    $errores[] = "Fila {$numeroFila}: registro duplicado (misma matrícula '{$matricula}', materia '{$materia}' y grupo '{$grupoCompleto}' que en la fila {$clavesEnArchivo[$claveUnica]}).";
                } else {
                    $clavesEnArchivo[$claveUnica] = $numeroFila;
                }

                // 4. Consistencia de CURP por matrícula dentro del mismo CSV.
                if (isset($curpPorMatriculaEnArchivo[$matricula]) && $curpPorMatriculaEnArchivo[$matricula] !== $curp) {
                    $errores[] = "Fila {$numeroFila}: la matrícula '{$matricula}' aparece con dos CURP distintas en el archivo.";
                } else {
                    $curpPorMatriculaEnArchivo[$matricula] = $curp;
                }

                $filasValidas[] = [
                    'numero_fila' => $numeroFila,
                    'matricula' => $matricula,
                    'nombre_completo' => $nombreCompleto,
                    'curp' => $curp,
                    'grupo_completo' => $grupoCompleto,
                    'turno' => $turno,
                    'materia' => $materia,
                    'docente_nombre' => $docenteNombre,
                ];
            }

            if ($filasValidas === [] && $errores === []) {
                return back()
                    ->withErrors(['archivo_csv' => 'El archivo CSV no contiene filas con datos para importar.'])
                    ->withInput();
            }

            // 5. Consistencia de CURP contra estudiantes ya existentes en BD.
            $matriculas = array_keys($curpPorMatriculaEnArchivo);
            $existentes = Estudiante::whereIn('matricula', $matriculas)
                ->pluck('curp', 'matricula')
                ->all();

            foreach ($filasValidas as $fila) {
                $mat = $fila['matricula'];
                if (isset($existentes[$mat]) && strtoupper($existentes[$mat]) !== $fila['curp']) {
                    $errores[] = "Fila {$fila['numero_fila']}: la matrícula '{$mat}' ya está registrada en el sistema con otra CURP.";
                }
            }

            if ($errores !== []) {
                return back()
                    ->withErrors($errores)
                    ->withInput();
            }

            // Fase 2: Inserción transaccional si todo el archivo es válido.
            $resultado = DB::transaction(function () use ($filasValidas, $datos): array {
                $filasProcesadas = 0;
                $vinculacionesCreadas = 0;

                foreach ($filasValidas as $fila) {
                    $estudiante = Estudiante::updateOrCreate(
                        ['matricula' => $fila['matricula']],
                        [
                            'curp' => $fila['curp'],
                            'nombre_completo' => $fila['nombre_completo'],
                            'grupo' => $fila['grupo_completo'],
                            'turno' => $fila['turno'],
                        ]
                    );

                    $numeroEmpleado = 'EMP-' . strtoupper(substr(md5(strtolower($fila['docente_nombre'])), 0, 8));

                    $docente = Docente::firstOrCreate(
                        ['nombre_completo' => $fila['docente_nombre']],
                        ['numero_empleado' => $numeroEmpleado]
                    );

                    $asignacion = Asignacion::firstOrCreate([
                        'periodo_id' => $datos['periodo_id'],
                        'docente_id' => $docente->id,
                        'materia' => $fila['materia'],
                        'grupo' => $fila['grupo_completo'],
                    ]);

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