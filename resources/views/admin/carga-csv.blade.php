
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carga masiva CSV</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100">

    <header class="bg-red-800 px-8 py-5 text-white">
        <h1 class="text-2xl font-bold">Carga masiva de datos</h1>
        <p class="text-sm text-red-100">Registro de estudiantes y asignaciones académicas</p>
    </header>

    <main class="mx-auto max-w-5xl p-8">

        <div class="mb-6">
            <a href="{{ route('admin.dashboard') }}"
               class="text-red-800 hover:underline">
                ← Volver al panel administrativo
            </a>
        </div>

        <div class="rounded-xl bg-white p-8 shadow">

            {{-- Mensajes de éxito y errores --}}
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-800">
                    <p class="font-semibold">Se encontraron errores:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h2 class="mb-2 text-xl font-bold text-gray-800">
                Importar archivo CSV
            </h2>

            <p class="mb-6 text-gray-600">
                Selecciona el periodo escolar y carga el archivo
                con la información de estudiantes y materias.
            </p>

            <form action="{{ route('admin.csv.procesar') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6">
                @csrf

                <div>
                    <label for="periodo_id"
                           class="mb-2 block font-semibold text-gray-700">
                        Periodo escolar
                    </label>

                    <select name="periodo_id"
                            id="periodo_id"
                            required
                            class="w-full rounded-lg border border-gray-300 p-3">
                        <option value="">Selecciona un periodo</option>

                        @foreach ($periodos as $periodo)
                            <option value="{{ $periodo->id }}"
                                {{ old('periodo_id') == $periodo->id ? 'selected' : '' }}>
                                {{ $periodo->nombre }}
                                {{ $periodo->activo ? '(Activo)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="archivo_csv"
                           class="mb-2 block font-semibold text-gray-700">
                        Archivo CSV
                    </label>

                    <input type="file"
                           name="archivo_csv"
                           id="archivo_csv"
                           accept=".csv"
                           required
                           class="w-full rounded-lg border border-gray-300 p-3">

                    <p class="mt-2 text-sm text-gray-500">
                        Selecciona un archivo con extensión .csv.
                    </p>
                </div>

                <div class="rounded-lg bg-blue-50 p-5">
                    <h3 class="mb-3 font-bold text-blue-900">
                        Columnas que debe contener el archivo
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-blue-200 text-blue-900">
                                    <th class="p-2">Columna</th>
                                    <th class="p-2">Descripción</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                <tr><td class="p-2">matricula</td><td class="p-2">Matrícula del estudiante</td></tr>
                                <tr><td class="p-2">nombre_completo</td><td class="p-2">Nombre completo</td></tr>
                                <tr><td class="p-2">curp</td><td class="p-2">CURP del estudiante</td></tr>
                                <tr><td class="p-2">grado</td><td class="p-2">Grado escolar</td></tr>
                                <tr><td class="p-2">grupo</td><td class="p-2">Grupo escolar</td></tr>
                                <tr><td class="p-2">materia</td><td class="p-2">Materia asignada</td></tr>
                                <tr><td class="p-2">docente</td><td class="p-2">Nombre del docente</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="mt-3 text-sm text-blue-800">
                        Asegúrate de respetar exactamente los nombres
                        de las columnas.
                    </p>
                </div>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ asset('plantillas/plantilla-estudiantes.csv') }}"
                       download
                       class="rounded-lg border border-green-700 px-5 py-3 font-semibold text-green-700 hover:bg-green-50">
                        Descargar plantilla CSV
                    </a>

                    <button type="submit"
                            class="rounded-lg bg-red-800 px-5 py-3 font-semibold text-white hover:bg-red-900">
                        Procesar archivo
                    </button>
                </div>

            </form>
        </div>
    </main>

</body>
</html>
