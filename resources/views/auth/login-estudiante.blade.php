
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Evaluación | Próceres de la Educación</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans">

    <main class="grid min-h-screen lg:grid-cols-2">

        <!-- PANEL IZQUIERDO: FORMULARIO -->
        <section class="flex items-center justify-center px-6 py-10 sm:px-12 lg:px-16">
            <div class="w-full max-w-md">

                <!-- IDENTIDAD DE LA ESCUELA -->
                <div class="mb-7 flex flex-col items-center text-center">
                    <img
                        src="{{ asset('images/Escudo2N.jpg') }}"
                        alt="Escudo de Próceres de la Educación"
                        class="mb-3 h-20 w-20 object-contain"
                        onerror="this.style.display='none'"
                    >

                    <h1 class="text-2xl font-extrabold tracking-wide text-red-700 sm:text-3xl">
                        PRÓCERES
                    </h1>

                    <p class="text-sm font-semibold tracking-[0.22em] text-slate-600">
                        DE LA EDUCACIÓN
                    </p>

                    <div class="mt-5 h-1 w-16 rounded-full bg-red-700"></div>
                </div>

                <!-- BIENVENIDA DINÁMICA -->
                <div class="mb-7 text-center">
                    <h2 id="welcome-title" class="text-3xl font-bold leading-tight text-slate-800" aria-live="polite">
                        ¡Bienvenido!
                    </h2>

                    <p id="welcome-description" class="mt-3 text-base leading-relaxed text-slate-500">
                        Selecciona tu tipo de acceso para ingresar al portal.
                    </p>
                </div>

                <!-- SELECTOR DESPLEGABLE -->
                <div class="mb-6">
                    <label for="tipo_acceso" class="mb-2 block text-sm font-semibold text-slate-700">
                        Tipo de acceso
                    </label>

                    <div class="relative">
                        <select
                            id="tipo_acceso"
                            name="tipo_acceso"
                            form="login-form"
                            required
                            class="w-full appearance-none rounded-xl border border-slate-300 bg-white px-4 py-3.5 pr-12 text-slate-700 outline-none transition focus:border-red-600 focus:ring-4 focus:ring-red-100"
                        >
                            <option value="" selected disabled>Selecciona una opción</option>
                            <option value="estudiante">Estudiantes</option>
                            <option value="direccion">Dirección</option>
                            <option value="administracion">Administración</option>
                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- FORMULARIO -->
                <form id="login-form" action="{{ route('estudiante.login') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- CAMPOS DE ESTUDIANTE -->
                    <div id="student-fields" class="hidden space-y-5">

                        <div>
                            <label for="matricula" class="mb-2 block text-sm font-semibold text-slate-700">
                                Matrícula
                            </label>

                            <input
                                type="text"
                                id="matricula"
                                name="matricula"
                                placeholder="Ingresa tu matrícula"
                                autocomplete="username"
                                disabled
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-slate-800 outline-none transition focus:border-red-600 focus:ring-4 focus:ring-red-100"
                            >
                        </div>

                        <!-- CURP CON BOTÓN PARA MOSTRAR / OCULTAR -->
                        <div>
                            <label for="curp" class="mb-2 block text-sm font-semibold text-slate-700">
                                CURP
                            </label>

                            <div class="relative">
                                <input
                                    type="password"
                                    id="curp"
                                    name="curp"
                                    placeholder="Ingresa tu CURP"
                                    autocomplete="current-password"
                                    maxlength="18"
                                    disabled
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 pr-12 text-slate-800 outline-none transition focus:border-red-600 focus:ring-4 focus:ring-red-100"
                                >

                                <button
                                    type="button"
                                    onclick="togglePassword('curp', this)"
                                    class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-500 hover:text-red-700"
                                    aria-label="Mostrar CURP"
                                    title="Mostrar u ocultar CURP"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- CAMPOS DE DIRECCIÓN Y ADMINISTRACIÓN -->
                    <div id="staff-fields" class="hidden space-y-5">

                        <!-- CORREO ELECTRÓNICO -->
                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Ingresa tu correo electrónico"
                                autocomplete="username"
                                disabled
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-slate-800 outline-none transition focus:border-red-600 focus:ring-4 focus:ring-red-100"
                            >
                        </div>

                        <!-- CONTRASEÑA CON BOTÓN PARA MOSTRAR / OCULTAR -->
                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                                Contraseña
                            </label>

                            <div class="relative">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Ingresa tu contraseña"
                                    autocomplete="current-password"
                                    disabled
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 pr-12 text-slate-800 outline-none transition focus:border-red-600 focus:ring-4 focus:ring-red-100"
                                >

                                <button
                                    type="button"
                                    onclick="togglePassword('password', this)"
                                    class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-500 hover:text-red-700"
                                    aria-label="Mostrar contraseña"
                                    title="Mostrar u ocultar contraseña"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </div>

                    <p id="selection-hint" class="rounded-xl bg-slate-50 px-4 py-3 text-center text-sm text-slate-500">
                        Primero selecciona tu tipo de acceso para mostrar los campos correspondientes.
                    </p>

                    <!-- BOTÓN DE INGRESO -->
                    <button
                        id="submit-button"
                        type="submit"
                        disabled
                        class="w-full cursor-not-allowed rounded-xl bg-slate-300 px-5 py-4 font-semibold text-white shadow-lg transition disabled:shadow-none"
                    >
                        Selecciona un tipo de acceso
                    </button>
                </form>

                <p class="mt-8 text-center text-sm text-slate-500">
                    ¿Tienes problemas para ingresar?
                    <a href="#" class="font-semibold text-red-700 hover:underline">
                        Contacta a administración
                    </a>
                </p>

                <p class="mt-10 text-center text-xs text-slate-400">
                    © {{ date('Y') }} Próceres de la Educación
                </p>

            </div>
        </section>

        <!-- PANEL DERECHO: BIENVENIDA INSTITUCIONAL -->
        <section class="relative flex min-h-[650px] items-start overflow-hidden bg-red-800 p-6 sm:p-8 lg:min-h-screen lg:p-10">

            <!-- DECORACIÓN CIRCULAR -->
            <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full border-[50px] border-white/10"></div>
            <div class="absolute -bottom-40 -left-32 h-96 w-96 rounded-full border-[50px] border-white/10"></div>

            <div class="relative z-10 mx-auto mt-2 w-full max-w-2xl">

                <!-- FOTOGRAFÍA -->
                <div class="relative overflow-hidden rounded-3xl border border-white/20 shadow-2xl">
                    <img
                        src="{{ asset('images/estudiantes.png') }}"
                        alt="Estudiantes de Próceres de la Educación trabajando en equipo"
                        class="h-[360px] w-full object-cover object-top sm:h-[420px]"
                    >

                    <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-red-950/75 via-red-900/35 to-transparent"></div>

                    <div
                        class="absolute left-0 top-0 h-24 w-32 bg-red-600/90"
                        style="clip-path: polygon(0 0, 100% 0, 0 100%);"
                    ></div>
                </div>

                <!-- MENSAJE INSTITUCIONAL -->
                <div class="mt-6 border-l-4 border-red-500 pl-5">
                    <h2 class="text-3xl font-extrabold leading-tight text-white sm:text-4xl">
                        Tu opinión transforma la educación.
                    </h2>

                    <p class="mt-3 max-w-xl text-base leading-relaxed text-white/90 sm:text-lg">
                        Participa, evalúa y contribuye a mejorar nuestra comunidad escolar.
                    </p>
                </div>

                <!-- INDICADORES -->
                <div class="mt-6 flex items-center gap-2">
                    <span class="h-2 w-8 rounded-full bg-white"></span>
                    <span class="h-2 w-2 rounded-full bg-white/40"></span>
                    <span class="h-2 w-2 rounded-full bg-white/40"></span>
                </div>

            </div>
        </section>

    </main>

    <!-- FUNCIÓN PARA MOSTRAR / OCULTAR CONTRASEÑAS -->
    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);

            if (!input) return;

            const mostrar = input.type === 'password';

            input.type = mostrar ? 'text' : 'password';

            button.setAttribute(
                'aria-label',
                mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña'
            );

            button.innerHTML = mostrar
                ? `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A11.4 11.4 0 0112 5c6.4 0 10 7 10 7a17.5 17.5 0 01-4.1 4.7M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1 0 1.9-.2 2.7-.4"/>
                </svg>`
                : `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            const selector = document.getElementById('tipo_acceso');
            const loginForm = document.getElementById('login-form');
            const welcomeTitle = document.getElementById('welcome-title');
            const welcomeDescription = document.getElementById('welcome-description');
            const studentFields = document.getElementById('student-fields');
            const staffFields = document.getElementById('staff-fields');
            const selectionHint = document.getElementById('selection-hint');
            const submitButton = document.getElementById('submit-button');

            const studentInputs = studentFields.querySelectorAll('input');
            const staffInputs = staffFields.querySelectorAll('input');

            const profiles = {
                estudiante: {
                    title: '¡Bienvenido al Portal de Alumnos!',
                    description: 'Ingresa tus datos escolares para realizar tus evaluaciones.',
                    button: 'Ingresar al Portal de Alumnos'
                },
                direccion: {
                    title: '¡Bienvenido al Portal de Dirección!',
                    description: 'Ingresa tus credenciales para consultar los reportes y resultados generales.',
                    button: 'Ingresar al Portal de Dirección'
                },
                administracion: {
                    title: '¡Bienvenido al Portal de Administración!',
                    description: 'Acceso exclusivo para los desarrolladores encargados de gestionar el sistema.',
                    button: 'Ingresar a Administración'
                }
            };

            function enableInputs(inputs, enabled) {
                inputs.forEach(function (input) {
                    input.disabled = !enabled;
                    input.required = enabled;
                });
            }

            function changeRole(role) {
                const profile = profiles[role];
                const isStudent = role === 'estudiante';
                const isStaff = role === 'direccion' || role === 'administracion';

                if (!profile) {
                    welcomeTitle.textContent = '¡Bienvenido!';
                    welcomeDescription.textContent = 'Selecciona tu tipo de acceso para ingresar al portal.';
                    studentFields.classList.add('hidden');
                    staffFields.classList.add('hidden');
                    enableInputs(studentInputs, false);
                    enableInputs(staffInputs, false);
                    selectionHint.classList.remove('hidden');
                    submitButton.disabled = true;
                    submitButton.textContent = 'Selecciona un tipo de acceso';
                    submitButton.className = 'w-full cursor-not-allowed rounded-xl bg-slate-300 px-5 py-4 font-semibold text-white shadow-lg transition disabled:shadow-none';
                    return;
                }

                welcomeTitle.textContent = profile.title;
                welcomeDescription.textContent = profile.description;

                loginForm.action = isStudent
                    ? "{{ route('estudiante.login') }}"
                    : "{{ route('admin.login.submit') }}";

                studentFields.classList.toggle('hidden', !isStudent);
                staffFields.classList.toggle('hidden', !isStaff);

                enableInputs(studentInputs, isStudent);
                enableInputs(staffInputs, isStaff);

                selectionHint.classList.add('hidden');

                submitButton.disabled = false;
                submitButton.textContent = profile.button;
                submitButton.className = 'w-full rounded-xl bg-red-700 px-5 py-4 font-semibold text-white shadow-lg shadow-red-700/20 transition hover:bg-red-800 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-red-200';
            }

            selector.addEventListener('change', function () {
                changeRole(this.value);
            });

            changeRole(selector.value);
        });
    </script>

</body>
</html>
