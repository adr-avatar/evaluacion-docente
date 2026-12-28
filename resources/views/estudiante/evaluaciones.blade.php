<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis evaluaciones</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100">

    <header class="bg-blue-900 text-white px-8 py-5 shadow-md">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">Evaluación Docente</h1>
                <p class="text-blue-200 text-sm">Panel del estudiante</p>
            </div>

            <a href="{{ route('estudiante.dashboard') }}"
               class="bg-blue-800 hover:bg-blue-700 px-4 py-2 rounded-lg">
                Volver al panel
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-10">

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 mb-6" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-lg p-4 mb-6" role="status">
                {{ session('info') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-6" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <section class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800">
                Mis evaluaciones
            </h2>

            <p class="font-semibold text-gray-700">
             Selecciona una materia para comenzar la evaluación de tu docente.
             </p>
            <p class="text-gray-700 mt-3">
                <strong>Estudiante:</strong>
                {{ $estudiante->nombre_completo }}
            </p>
        </section>

        @php
            $pendientes = $evaluaciones->filter(
                fn ($evaluacion) => ! $evaluacion->pivot->completado
            );

            $completadas = $evaluaciones->filter(
                fn ($evaluacion) => $evaluacion->pivot->completado
            );
        @endphp

        <section class="mb-10">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">
                Evaluaciones pendientes ({{ $pendientes->count() }})
            </h3>

            @forelse ($pendientes as $evaluacion)
                <article class="bg-white rounded-xl shadow p-6 mb-4 border border-gray-200">
                    <div class="flex flex-col sm:flex-row justify-between gap-4">
                        <div>
                            <h4 class="text-lg font-bold text-gray-800">
                                {{ $evaluacion->docente->nombre_completo }}
                            </h4>

                            <p class="text-gray-600 mt-1">
                                Materia: {{ $evaluacion->materia }}
                            </p>

                            <p class="text-gray-500 text-sm mt-1">
                                Grupo: {{ $evaluacion->grupo }}
                            </p>
                        </div>

                        <div class="flex items-center">
                            <a href="{{ route('estudiante.cuestionario', $evaluacion->id) }}"
                               class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-3 rounded-lg font-semibold text-center">
                                Comenzar evaluación
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="bg-white rounded-xl shadow p-6 text-gray-600">
                    No tienes evaluaciones pendientes.
                </div>
            @endforelse
        </section>

        <section>
            <h3 class="text-xl font-semibold text-gray-800 mb-4">
                Evaluaciones completadas
            </h3>

            @forelse ($completadas as $evaluacion)
                <article class="bg-white rounded-xl shadow p-6 mb-4 border border-gray-200">
                    <div class="flex justify-between items-center gap-4">
                        <div>
                            <h4 class="font-bold text-gray-800">
                                {{ $evaluacion->docente->nombre_completo }}
                            </h4>

                            <p class="text-gray-600 text-sm mt-1">
                                {{ $evaluacion->materia }}
                            </p>
                        </div>

                        <span class="text-green-700 font-semibold">
                            Completada
                        </span>
                    </div>
                </article>
            @empty
                <p class="text-gray-500">
                    Todavía no tienes evaluaciones completadas.
                </p>
            @endforelse
        </section>

    </main>
</body>
</html>

