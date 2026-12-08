
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del estudiante</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">

    <!-- ENCABEZADO -->
    <header
        style="background-color: #1e3a8a; color: #ffffff;"
        class="px-8 py-5 shadow-md flex flex-col sm:flex-row justify-between items-center gap-4">

        <div>
            <h1 class="text-2xl font-bold" style="color: #ffffff;">
                Panel del estudiante
            </h1>

            <p class="text-sm" style="color: #bfdbfe;">
                Sistema de Evaluación Docente
            </p>
        </div>

    

    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="max-w-5xl mx-auto px-6 py-10">

        <!-- BIENVENIDA -->
        <section class="bg-white rounded-xl shadow p-8">

            <h2 class="text-xl font-semibold text-gray-800">
                ¡Bienvenido!
            </h2>

            <p class="mt-3 text-gray-600">
                Has iniciado sesión correctamente.
            </p>

            <p class="mt-4 text-gray-800">
                <strong>Estudiante:</strong>
                {{ session('estudiante_nombre') }}
            </p>

        </section>

        <!-- OPCIONES DEL ESTUDIANTE -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">

            <!-- EVALUACIÓN DOCENTE -->
            <div class="bg-white rounded-xl shadow p-6">

                <h3 class="text-lg font-bold text-gray-800">
                    Evaluación docente
                </h3>

                <p class="text-gray-600 mt-2">
                    Aquí podrás consultar y realizar tus evaluaciones docentes.
                </p>

            </div>

            <!-- INFORMACIÓN DEL ESTUDIANTE -->
            <div class="bg-white rounded-xl shadow p-6">

                <h3 class="text-lg font-bold text-gray-800">
                    Mi información
                </h3>

                <p class="text-gray-600 mt-2">
                    Próximamente podrás consultar tu información académica.
                </p>

            </div>

        </section>
<!-- CERRAR SESIÓN -->
<div class="flex justify-center mt-10">
    <form action="{{ route('estudiante.logout') }}" method="POST">
        @csrf
        <button
            type="submit"
            class="bg-red-700 hover:bg-red-800 text-white px-8 py-3 rounded-lg font-semibold shadow transition">
            Cerrar sesión
        </button>
    </form>
</div>
    </main>

</body>
</html>

