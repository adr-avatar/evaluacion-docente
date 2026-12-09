
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administrativo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100">

    <header class="bg-red-800 px-8 py-5 text-white">
        <h1 class="text-2xl font-bold">Panel administrativo</h1>
        <p class="text-sm text-red-100">Sistema de evaluación docente</p>
    </header>

    <main class="mx-auto max-w-6xl p-8">
        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-xl font-semibold text-gray-800">
                ¡Bienvenido!
            </h2>

            <p class="mt-2 text-gray-600">
                Has iniciado sesión correctamente en el panel administrativo.
            </p>
<div class="mt-6">
    <a href="{{ route('admin.carga-csv') }}"
       class="inline-block rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">
        Carga masiva de estudiantes (CSV)
    </a>
</div>
            <form action="{{ route('admin.logout') }}" method="POST" class="mt-6">
                @csrf
                <button type="submit"
                    class="rounded-lg bg-red-700 px-5 py-3 font-semibold text-white hover:bg-red-800">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </main>

</body>
</html>
