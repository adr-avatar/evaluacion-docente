
<?php

use Illuminate\Support\Facades\Route;

// Login de estudiantes
Route::get('/', function () {
    return view('auth.login-estudiante');
})->name('login.estudiante');

// Página original de Laravel
Route::get('/welcome', function () {
    return view('welcome');
});
