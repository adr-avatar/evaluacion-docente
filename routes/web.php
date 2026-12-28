<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EstudianteAuthController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Admin\CargaCsvController;
use App\Http\Controllers\Estudiante\EstudianteEvaluacionController;

// ==========================================
// ACCESO DE ESTUDIANTES
// ==========================================

Route::get('/', function () {
    if (session()->has('estudiante_id')) {
        return redirect()->route('estudiante.dashboard');
    }

    return view('auth.login-estudiante');
})->name('login.estudiante');

Route::post('/estudiante/login', [EstudianteAuthController::class, 'login'])
    ->name('estudiante.login');

// ==========================================
// RUTAS PROTEGIDAS DEL ESTUDIANTE
// ==========================================

Route::middleware(['estudiante.auth'])->prefix('estudiante')->group(function () {

    Route::get('/dashboard', function () {
        return view('estudiante.dashboard');
    })->name('estudiante.dashboard');

    Route::get('/evaluaciones', [EstudianteEvaluacionController::class, 'index'])
        ->name('estudiante.evaluaciones');

    Route::get('/cuestionario/{asignacion}', [EstudianteEvaluacionController::class, 'cuestionario'])
        ->name('estudiante.cuestionario');

    Route::post('/cuestionario/{asignacion}', [EstudianteEvaluacionController::class, 'guardar'])
        ->name('estudiante.cuestionario.guardar');

    Route::post('/logout', [EstudianteAuthController::class, 'logout'])
        ->name('estudiante.logout');
});

// ==========================================
// ACCESO DE ADMINISTRACIÓN
// ==========================================

Route::middleware(['guest'])->group(function () {

    Route::get('/admin/login', function () {
        return view('auth.login-admin');
    })->name('admin.login');

    Route::post('/admin/login', [AdminAuthController::class, 'login'])
        ->name('admin.login.submit');
});

// ==========================================
// RUTAS PROTEGIDAS DEL ADMINISTRADOR
// ==========================================

Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/carga-csv', function () {
        $periodos = \App\Models\Periodo::all();

        return view('admin.carga-csv', compact('periodos'));
    })->name('admin.carga-csv');

    Route::post('/carga-csv', [CargaCsvController::class, 'procesar'])
        ->name('admin.csv.procesar');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');
});
