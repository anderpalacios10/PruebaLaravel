<?php


use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use Inertia\Inertia;

// Página de login
Route::get('/login', function () {
    return Inertia::render('Login');
})->name('login');

// Acción de login (procesa el formulario)
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Acción de logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Página principal después de iniciar sesión
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard', [
        'message' => '¡Bienvenido al sistema!',
    ]);
// Route::get('/dashboard', function () {
//     return inertia('Dashboard', [
//         'message' => '¡Bienvenido al sistema!',
    // ]);
})->middleware('auth')->name('dashboard');
// })->name('dashboard'); // ❌ sin ->middleware('auth')
