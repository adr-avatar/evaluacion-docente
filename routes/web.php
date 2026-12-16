<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EstudianteAuthController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Admin\CargaCsvController;

// Acceso público: Estudiantes
Route::get('/', function () {
    if (session()->has('estudiante_id')) {
        return redirect()->route('estudiante.dashboard');
    }

    return view('auth.login-estudiante');
})->name('login.estudiante');

Route::post('/estudiante/login', [EstudianteAuthController::class, 'login'])
    ->name('estudiante.login');

// Rutas protegidas del Estudiante (Fase 3 - Saraymac)
Route::middleware(['estudiante.auth'])->prefix('estudiante')->group(function () {
    Route::get('/dashboard', function () {
        return view('estudiante.dashboard');
    })->name('estudiante.dashboard');

    Route::post('/logout', [EstudianteAuthController::class, 'logout'])
        ->name('estudiante.logout');
});
// Acceso público: Dirección / Administración
Route::middleware(['guest'])->group(function () {
    Route::get('/admin/login', function () {
        return view('auth.login-admin');
    })->name('admin.login');

    Route::post('/admin/login', [AdminAuthController::class, 'login'])
        ->name('admin.login.submit');
});

// Rutas protegidas del Administrador (CRUDs - Diego)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Interfaz de carga masiva CSV (Tarea 3.1 - Saraymac)
    Route::get('/carga-csv', function () {
        $periodos = \App\Models\Periodo::all();

        return view('admin.carga-csv', compact('periodos'));
    })->name('admin.carga-csv');

    // Procesamiento del archivo CSV (Tarea 3.2)
    Route::post('/carga-csv', [CargaCsvController::class, 'procesar'])
        ->name('admin.csv.procesar');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');
});
