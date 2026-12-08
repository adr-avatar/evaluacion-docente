
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EstudianteAuthController;
use App\Http\Controllers\Auth\AdminAuthController;

// Login de estudiantes
Route::get('/', function () {
    return view('auth.login-estudiante');
})->name('login.estudiante');

Route::post('/estudiante/login', [EstudianteAuthController::class, 'login'])
    ->name('estudiante.login');
    Route::post('/estudiante/logout', [EstudianteAuthController::class, 'logout'])->name('estudiante.logout');

// Dashboard estudiantil
Route::get('/estudiante/dashboard', function () {
    if (!session()->has('estudiante_id')) {
        return redirect()->route('login.estudiante');
    }

    return view('estudiante.dashboard');
})->name('estudiante.dashboard');

// Login de Dirección (público)
Route::get('/admin/login', function () {
    return view('auth.login-admin');
})->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

// Rutas protegidas del administrador
Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');
});

