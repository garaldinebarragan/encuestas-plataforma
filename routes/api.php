<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RespuestaController;
use App\Http\Controllers\ExamenController;
use App\Http\Controllers\UsuarioController;



// Rutas API adicionales si son necesarias
// (Las rutas principales están en routes/web.php bajo el prefijo /api)


Route::get('/encuestas/{id}/estadisticas', [RespuestaController::class, 'estadisticas']);
Route::get('/respuestas/encuesta/{encuestaId}', [RespuestaController::class, 'index']); // Ya existe

// Rutas públicas (si es necesario)
Route::get('/examenes/publicos', [ExamenController::class, 'disponiblesPublicos']);
Route::get('/examenes/{id}/verificar', [ExamenController::class, 'verificarDisponibilidad']);



// Rutas protegidas (requieren autenticación)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/examenes', [ExamenController::class, 'index']);
    Route::get('/examenes/eliminados', [ExamenController::class, 'eliminados']);
    Route::post('/examenes', [ExamenController::class, 'store']);
    Route::get('/examenes/{id}', [ExamenController::class, 'show']);
    Route::put('/examenes/{id}', [ExamenController::class, 'update']);
    Route::delete('/examenes/{id}', [ExamenController::class, 'destroy']);
    Route::post('/examenes/{id}/restaurar', [ExamenController::class, 'restaurar']);
    Route::get('/examenes/{id}/estadisticas', [ExamenController::class, 'estadisticas']);
    Route::post('/examenes/{id}/iniciar', [ExamenController::class, 'iniciar']);

    Route::get('/examenes/{id}/preguntas', [ExamenController::class, 'preguntas']);

    // ⭐ NUEVA RUTA: Calificación manual (PASO 2 del plan)
    Route::post('/intentos/{id}/calificar-manual', [IntentoController::class, 'calificarManual']);
});
