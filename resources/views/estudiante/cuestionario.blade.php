<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuestionario de evaluación docente</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">

    <header class="bg-blue-900 text-white px-6 py-5 shadow-md">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold">Evaluación Docente</h1>
            <p class="text-blue-200 text-sm">Cuestionario del estudiante</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-10">

        <div class="mb-6">
            <a href="{{ route('estudiante.evaluaciones') }}"
               class="text-blue-700 hover:text-blue-900 font-semibold">
                ← Regresar a evaluaciones
            </a>
        </div>

        <section class="bg-white rounded-xl shadow p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-800">
                Evaluación del docente
            </h2>

           
          <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-y-2 md:gap-x-10 text-gray-700">

    <!-- LADO IZQUIERDO: DOCENTE -->
    <div class="space-y-2">
        <p><strong>Docente:</strong> {{ $asignacion->docente->nombre_completo }}</p>
        <p><strong>Materia:</strong> {{ $asignacion->materia }}</p>
    </div>

    <!-- LADO DERECHO: ESTUDIANTE -->
    <div class="space-y-2">
        <p><strong>Estudiante:</strong> {{ $estudiante->nombre_completo }}</p>
        <p><strong>Grupo:</strong> {{ $asignacion->grupo }}</p>
    </div>

</div>
        </section>

        <!-- Instrucciones -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 mb-8">
            <h3 class="font-bold text-blue-900 mb-2">
                Instrucciones
            </h3>

            <p class="text-gray-800 text-sm font-bold">
                Lee cuidadosamente cada afirmación y selecciona la opción
                que represente mejor tu experiencia durante el semestre.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-5 gap-2 mt-4 text-sm text-center">
                <div class="bg-white rounded-lg p-2">1 - Nunca</div>
                <div class="bg-white rounded-lg p-2">2 - Casi nunca</div>
                <div class="bg-white rounded-lg p-2">3 - A veces</div>
                <div class="bg-white rounded-lg p-2">4 - Casi siempre</div>
                <div class="bg-white rounded-lg p-2">5 - Siempre</div>
            </div>
        </div>

        <form method="POST" action="{{ route('estudiante.cuestionario.guardar', $asignacion) }}">
            @csrf

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-6" role="alert">
                    <p class="font-semibold mb-2">Revisa las respuestas del cuestionario:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        @foreach ($preguntas as $seccion => $listaPreguntas)

            @php
                $esDocente = $seccion === 'docente';

                $estilosSeccion = $esDocente
                    ? [
                        'contenedor' => 'bg-blue-50 border-blue-200',
                        'titulo' => 'bg-blue-100 text-blue-900 border-blue-200',
                        'numero' => 'hover:bg-blue-100 hover:border-blue-400',
                        'indicador' => 'text-blue-800 bg-blue-100'
                    ]
                    : [
                        'contenedor' => 'bg-green-50 border-green-200',
                        'titulo' => 'bg-green-100 text-green-900 border-green-200',
                        'numero' => 'hover:bg-green-100 hover:border-green-400',
                        'indicador' => 'text-green-800 bg-green-100'
                    ];
            @endphp

            <section class="{{ $estilosSeccion['contenedor'] }} border rounded-xl shadow p-6 mb-8">

                <div class="{{ $estilosSeccion['titulo'] }} border rounded-lg px-4 py-4 mb-6">
                    <h3 class="text-xl font-bold">
                        {{ $esDocente
                            ? 'Evaluación del docente'
                            : 'Autoevaluación del estudiante' }}
                    </h3>

                    <p class="text-sm mt-1">
                        {{ $esDocente
                            ? 'Comparte tu opinión sobre el desempeño de tu docente.'
                            : 'Reflexiona sobre tu propio desempeño durante el semestre.' }}
                    </p>
                </div>

                @foreach ($listaPreguntas as $pregunta)

                    <div class="border-b border-gray-200 py-6 last:border-0">

                        <p class="font-semibold text-gray-800 mb-4">
                            {{ $loop->iteration }}. {{ $pregunta->texto }}
                        </p>

@if ($pregunta->tipo === 'escala')

    <div class="flex flex-wrap gap-3">

        @php
            $significados = [
                1 => 'Nunca',
                2 => 'Casi nunca',
                3 => 'A veces',
                4 => 'Casi siempre',
                5 => 'Siempre'
            ];

           
$colores = [
    1 => [
        'hover' => 'hover:bg-blue-50 hover:border-blue-300',
        'seleccionado' => 'has-[:checked]:bg-blue-100 has-[:checked]:border-blue-400',
        'indicador' => 'bg-blue-50 text-blue-700',
        'radio' => 'accent-blue-500'
    ],
    2 => [
        'hover' => 'hover:bg-purple-50 hover:border-purple-300',
        'seleccionado' => 'has-[:checked]:bg-purple-100 has-[:checked]:border-purple-400',
        'indicador' => 'bg-purple-50 text-purple-700',
        'radio' => 'accent-blue-500'
    ],
    3 => [
        'hover' => 'hover:bg-orange-50 hover:border-orange-300',
        'seleccionado' => 'has-[:checked]:bg-orange-100 has-[:checked]:border-orange-400',
        'indicador' => 'bg-orange-50 text-orange-700',
        'radio' => 'accent-blue-500'
    ],
    4 => [
        'hover' => 'hover:bg-green-50 hover:border-green-300',
        'seleccionado' => 'has-[:checked]:bg-green-100 has-[:checked]:border-green-400',
        'indicador' => 'bg-green-50 text-green-700',
        'radio' => 'accent-blue-500'
    ],
    5 => [
        'hover' => 'hover:bg-yellow-50 hover:border-yellow-300',
        'seleccionado' => 'has-[:checked]:bg-yellow-100 has-[:checked]:border-yellow-400',
        'indicador' => 'bg-yellow-50 text-yellow-700',
        'radio' => 'accent-blue-500'
    ]
];
        @endphp

        @for ($valor = 1; $valor <= 5; $valor++)

            <label class="relative group flex flex-col items-center">

                <span class="flex items-center gap-2 border border-gray-400 rounded-lg px-5 py-4 cursor-pointer transition {{ $colores[$valor]['hover'] }} {{ $colores[$valor]['seleccionado'] }}">

                    <input
                        type="radio"
                        name="respuestas[{{ $pregunta->id }}][puntuacion]"
                        value="{{ $valor }}"
                        @checked((string) old("respuestas.{$pregunta->id}.puntuacion") === (string) $valor)
                        class="{{ $colores[$valor]['radio'] }}">

                    <span class="font-semibold text-lg">
                        {{ $valor }}
                    </span>

                </span>

                <span class="absolute top-full mt-2 hidden group-hover:block z-20 whitespace-nowrap rounded-md px-3 py-2 text-xs font-semibold shadow-md {{ $colores[$valor]['indicador'] }}">
                    {{ $significados[$valor] }}
                </span>

            </label>

        @endfor

    </div>
                        @elseif ($pregunta->tipo === 'texto')

                            <textarea
                                name="respuestas[{{ $pregunta->id }}][comentario]"
                                rows="4"
                                placeholder="Escribe tus comentarios o sugerencias..."
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old("respuestas.{$pregunta->id}.comentario") }}</textarea>

                        @endif

                    </div>

                @endforeach

            </section>

        @endforeach

        <div class="bg-white rounded-xl shadow p-6 text-center">
            <p class="text-gray-600 mb-4">
                Revisa tus respuestas antes de finalizar.
            </p>

            <button type="submit"
                    class="bg-blue-700 hover:bg-blue-800 text-white px-8 py-3 rounded-lg font-semibold transition">
                Enviar evaluación
            </button>
        </div>
        </form>

    </main>
</body>
</html>
