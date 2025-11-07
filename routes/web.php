<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuarioController;

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'loginView'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas
Route::middleware(['web', 'auth.custom'])->group(function () {

    // Ruta principal SPA
    Route::get('/', function () {
        return view('layout.app');
    });

    Route::get('/menu', function () {
        return view('layout.app');
    })->name('menu');

    // Ruta para formulario de creación
    Route::get('/usuarios/crear', [UsuarioController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios/crear', [UsuarioController::class, 'store'])->name('usuarios.store');

    // Rutas API
    Route::get('/api/usuarios', [UsuarioController::class, 'index']);
    Route::get('/api/usuarios/{id}', [UsuarioController::class, 'show']);
    Route::get('/api/usuarios-stats', [UsuarioController::class, 'stats']);
    Route::post('/api/usuarios', [UsuarioController::class, 'apiStore']); // Usar apiStore para API
    Route::put('/api/usuarios/{id}', [UsuarioController::class, 'update']);
    Route::delete('/api/usuarios/{id}', [UsuarioController::class, 'destroy']);
});
