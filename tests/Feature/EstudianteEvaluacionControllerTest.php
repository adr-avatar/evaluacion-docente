<?php

namespace Tests\Feature;

use App\Models\Asignacion;
use App\Models\Docente;
use App\Models\Estudiante;
use App\Models\Periodo;
use App\Models\Pregunta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EstudianteEvaluacionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_submit_answers_and_mark_the_assignment_as_completed(): void
    {
        [$estudiante, $asignacion, $preguntaEscala, $preguntaTexto] = $this->crearEvaluacionAsignada();

        $response = $this->withSession([
            'estudiante_id' => $estudiante->id,
        ])->post(route('estudiante.cuestionario.guardar', $asignacion), [
            'respuestas' => [
                $preguntaEscala->id => ['puntuacion' => '5'],
                $preguntaTexto->id => ['comentario' => 'Las explicaciones fueron claras.'],
            ],
        ]);

        $response->assertRedirect(route('estudiante.evaluaciones'));
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('respuestas_evaluaciones', 2);
        $this->assertDatabaseHas('respuestas_evaluaciones', [
            'asignacion_id' => $asignacion->id,
            'pregunta_id' => $preguntaEscala->id,
            'puntuacion' => 5,
            'comentario' => null,
        ]);
        $this->assertDatabaseHas('respuestas_evaluaciones', [
            'asignacion_id' => $asignacion->id,
            'pregunta_id' => $preguntaTexto->id,
            'puntuacion' => null,
            'comentario' => 'Las explicaciones fueron claras.',
        ]);

        $this->assertDatabaseHas('estudiante_asignacion', [
            'estudiante_id' => $estudiante->id,
            'asignacion_id' => $asignacion->id,
            'completado' => true,
        ]);

        $pivote = DB::table('estudiante_asignacion')
            ->where('estudiante_id', $estudiante->id)
            ->where('asignacion_id', $asignacion->id)
            ->first();

        $this->assertNotNull($pivote->fecha_evaluacion);
        $this->assertFalse(Schema::hasColumn('respuestas_evaluaciones', 'estudiante_id'));
    }

    public function test_completed_evaluation_cannot_be_submitted_twice(): void
    {
        [$estudiante, $asignacion, $preguntaEscala, $preguntaTexto] = $this->crearEvaluacionAsignada();

        $datos = [
            'respuestas' => [
                $preguntaEscala->id => ['puntuacion' => '4'],
                $preguntaTexto->id => ['comentario' => 'Comentario de prueba.'],
            ],
        ];

        $this->withSession(['estudiante_id' => $estudiante->id])
            ->post(route('estudiante.cuestionario.guardar', $asignacion), $datos)
            ->assertRedirect(route('estudiante.evaluaciones'))
            ->assertSessionHas('success');

        $this->withSession(['estudiante_id' => $estudiante->id])
            ->post(route('estudiante.cuestionario.guardar', $asignacion), $datos)
            ->assertRedirect(route('estudiante.evaluaciones'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('respuestas_evaluaciones', 2);
        $this->assertDatabaseCount('estudiante_asignacion', 1);
    }

    public function test_scale_answers_must_be_between_one_and_five(): void
    {
        [$estudiante, $asignacion, $preguntaEscala, $preguntaTexto] = $this->crearEvaluacionAsignada();

        $response = $this->withSession(['estudiante_id' => $estudiante->id])
            ->from(route('estudiante.cuestionario', $asignacion))
            ->post(route('estudiante.cuestionario.guardar', $asignacion), [
                'respuestas' => [
                    $preguntaEscala->id => ['puntuacion' => '6'],
                    $preguntaTexto->id => ['comentario' => 'Comentario de prueba.'],
                ],
            ]);

        $response->assertRedirect(route('estudiante.cuestionario', $asignacion));
        $response->assertSessionHasErrors("respuestas.{$preguntaEscala->id}.puntuacion");
        $this->assertDatabaseCount('respuestas_evaluaciones', 0);

        $this->assertDatabaseHas('estudiante_asignacion', [
            'estudiante_id' => $estudiante->id,
            'asignacion_id' => $asignacion->id,
            'completado' => false,
        ]);
    }

    public function test_student_cannot_submit_an_assignment_that_is_not_linked_to_them(): void
    {
        [$estudiante, $asignacion, $preguntaEscala, $preguntaTexto] = $this->crearEvaluacionAsignada();
        $otroEstudiante = Estudiante::create([
            'matricula' => 'TEST-OTRO',
            'curp' => 'TEST000101HDFRRL02',
            'nombre_completo' => 'Estudiante No Asignado',
            'grupo' => '1A',
            'turno' => 'Matutino',
        ]);

        $response = $this->withSession(['estudiante_id' => $otroEstudiante->id])
            ->post(route('estudiante.cuestionario.guardar', $asignacion), [
                'respuestas' => [
                    $preguntaEscala->id => ['puntuacion' => '5'],
                    $preguntaTexto->id => ['comentario' => 'No debería guardarse.'],
                ],
            ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('respuestas_evaluaciones', 0);
    }

    private function crearEvaluacionAsignada(): array
    {
        $periodo = Periodo::create([
            'nombre' => 'Periodo de prueba',
            'activo' => true,
        ]);

        $docente = Docente::create([
            'numero_empleado' => 'EMP-TEST-42',
            'nombre_completo' => 'Docente de prueba',
        ]);

        $asignacion = Asignacion::create([
            'periodo_id' => $periodo->id,
            'docente_id' => $docente->id,
            'materia' => 'Matemáticas',
            'grupo' => '1A',
        ]);

        $estudiante = Estudiante::create([
            'matricula' => 'TEST-EST-42',
            'curp' => 'TEST000101HDFRRL01',
            'nombre_completo' => 'Estudiante de prueba',
            'grupo' => '1A',
            'turno' => 'Matutino',
        ]);

        DB::table('estudiante_asignacion')->insert([
            'estudiante_id' => $estudiante->id,
            'asignacion_id' => $asignacion->id,
            'completado' => false,
            'fecha_evaluacion' => null,
        ]);

        $preguntaEscala = Pregunta::create([
            'texto' => 'Pregunta de escala de prueba',
            'tipo' => 'escala',
            'seccion' => 'docente',
            'orden' => 1,
            'activa' => true,
        ]);

        $preguntaTexto = Pregunta::create([
            'texto' => 'Pregunta abierta de prueba',
            'tipo' => 'texto',
            'seccion' => 'docente',
            'orden' => 2,
            'activa' => true,
        ]);

        return [$estudiante, $asignacion, $preguntaEscala, $preguntaTexto];
    }
}
