<?php

use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\EncuestaController;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Rutas API para Usuarios
Route::get('/usuarios', [UsuarioController::class, 'index']);
Route::get('/usuarios/{id}', [UsuarioController::class, 'show']);
Route::get('/usuarios-stats', [UsuarioController::class, 'stats']);
Route::post('/usuarios', [UsuarioController::class, 'apiStore']);
Route::put('/usuarios/{id}', [UsuarioController::class, 'update']);
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']);

// Rutas API para Encuestas (FALTANTES)
Route::get('/encuestas', [EncuestaController::class, 'index']);
Route::get('/encuestas/{id}', [EncuestaController::class, 'show']);
Route::get('/encuestas-stats', [EncuestaController::class, 'stats']);
Route::post('/encuestas', [EncuestaController::class, 'store']);
Route::put('/encuestas/{id}', [EncuestaController::class, 'update']);
Route::delete('/encuestas/{id}', [EncuestaController::class, 'destroy']);

Route::get('/usuario-actual', [AuthController::class, 'usuarioActual']);
// Para obtener datos para editar (opcional)
Route::get('/encuestas/{id}/edit', [EncuestaController::class, 'edit']);
