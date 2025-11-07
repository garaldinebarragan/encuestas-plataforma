<?php

use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/api/usuarios', [UsuarioController::class, 'index']);
Route::get('/api/usuarios-stats', [UsuarioController::class, 'stats']);
