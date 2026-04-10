<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\EncuestaController;
use App\Http\Controllers\RespuestaController;
use App\Http\Controllers\ExamenController;
use App\Http\Controllers\IntentoController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\ReporteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


// =======================
// 🔓 RUTAS PÚBLICAS
// =======================
Route::get('/login', [AuthController::class, 'loginView'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');




Route::post('/logout', function (Request $request) {
    // Cerrar sesión con la guard web
    Auth::guard('web')->logout();
    
    // Invalidar la sesión actual y regenerar token CSRF
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    
    // Redirigir al login
    return redirect('/login');
})->name('logout')->middleware('auth'); // o 'auth:sanctum' también funciona

Route::get('/test-session', function () {
    return [
        'auth_check' => Auth::check(),
        'session_id' => session()->getId(),
        'user' => Auth::user(),
    ];
});

// =======================
// 🔐 RUTAS PROTEGIDAS
// =======================
Route::middleware(['auth:sanctum'])->group(function () {

    // 🔸 RUTA PRINCIPAL SPA
    Route::get('/', fn() => view('layout.app'))->name('home');

    // 🔸 RUTA /menu (vista principal)
    Route::get('/menu', fn() => view('layout.app'))->name('menu');

    // ✅ Secciones del panel
    Route::prefix('menu/sections')->group(function () {
        Route::get('/dashboard', [SectionController::class, 'dashboard']);
        Route::get('/encuestas', [SectionController::class, 'encuestas']);
        Route::get('/examenes', [SectionController::class, 'examenes']);
        Route::get('/usuarios', [SectionController::class, 'usuarios']);
        Route::get('/reportes', [ReporteController::class, 'index']);      // ← ReporteController con datos
        Route::get('/reportes-ajax', [ReporteController::class, 'datos']);
        Route::get('/ajustes', [SectionController::class, 'ajustes']);
        Route::get('/permisos', [SectionController::class, 'permisos']);
        Route::put('/permisos', [SectionController::class, 'updatePermisos'])->name('permisos.update');
    });

    // ✅ Rutas de Reportes (definidas arriba en menu/sections)

    // Rutas de exportación
    Route::prefix('reportes')->group(function () {
        Route::get('/exportar/pdf', [ReporteController::class, 'exportarPDF']);
        Route::get('/exportar/excel', [ReporteController::class, 'exportarExcel']);
    });

    // =======================
    // 👥 FORMULARIOS WEB
    // =======================
    Route::get('/usuarios/crear', [UsuarioController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios/crear', [UsuarioController::class, 'store'])->name('usuarios.store');

    // =======================
    // ⚙️ API (rutas AJAX)
    // =======================
    Route::prefix('api')->group(function () {
        // Usuarios
        Route::get('/usuarios', [UsuarioController::class, 'index']);
        Route::get('/usuarios/{id}', [UsuarioController::class, 'show']);
        Route::get('/usuarios-stats', [UsuarioController::class, 'stats']);
        Route::post('/usuarios', [UsuarioController::class, 'apiStore']);
        Route::put('/usuarios/{id}', [UsuarioController::class, 'update']);
        Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']);
        Route::post('/usuarios/{id}/password', [UsuarioController::class, 'updatePassword']);

        // Encuestas
        Route::get('/encuestas', [EncuestaController::class, 'index']);
        Route::get('/encuestas/{id}', [EncuestaController::class, 'show']);
        Route::get('/encuestas/{id}/edit', [EncuestaController::class, 'edit']);
        Route::get('/encuestas-stats', [EncuestaController::class, 'stats']);
        Route::post('/encuestas', [EncuestaController::class, 'store']);
        Route::put('/encuestas/{id}', [EncuestaController::class, 'update']);
        Route::delete('/encuestas/{id}', [EncuestaController::class, 'destroy']);

        // Respuestas
        Route::get('/encuestas/{encuestaId}/respuestas', [RespuestaController::class, 'index']);
        Route::post('/respuestas', [RespuestaController::class, 'store']);
        Route::get('/respuestas/{id}', [RespuestaController::class, 'show']);
        Route::delete('/respuestas/{id}', [RespuestaController::class, 'destroy']);
        Route::get('/encuestas/{id}/estadisticas', [RespuestaController::class, 'estadisticas']);
        Route::get('/respuestas/encuesta/{encuestaId}', [RespuestaController::class, 'index']); // Ya existe
        Route::get('/encuestas/{id}/respuestas', [RespuestaController::class, 'index']);

        // Exámenes
        Route::get('/examenes', [ExamenController::class, 'index']);
        Route::get('/examenes/stats', [ExamenController::class, 'stats']);
        Route::post('/examenes', [ExamenController::class, 'store']);
        Route::get('/examenes/{id}', [ExamenController::class, 'show']);
        Route::put('/examenes/{id}', [ExamenController::class, 'update']);
        Route::delete('/examenes/{id}', [ExamenController::class, 'destroy']);
        Route::get('/examenes/{id}/resultados', [ExamenController::class, 'resultados']);
        Route::post('/examenes/{id}/iniciar', [ExamenController::class, 'iniciar']);
        Route::post('/examenes/{id}/calificar', [ExamenController::class, 'calificar']);

        Route::get('/examenes/{id}/preguntas', [ExamenController::class, 'preguntas']);

        // Intentos (crear intento, guardar borrador, finalizar)
        Route::post('/examenes/{id}/intentos', [IntentoController::class, 'store']);
        Route::post('/intentos/{id}/respuestas', [IntentoController::class, 'guardarRespuestas']);
        Route::post('/intentos/{id}/finalizar', [IntentoController::class, 'finalizar']);
        Route::get('/examenes/{examenId}/intentos', [IntentoController::class, 'index']);

        // ✅ RUTA PARA ADMIN: TODOS LOS INTENTOS (GET)
        Route::get('/examenes/{examenId}/intentos/todos', [IntentoController::class, 'todosLosIntentos']);
        Route::get('/intentos/{id}', [IntentoController::class, 'show']);
        // Usuario actual (para el sidebar)
        Route::get('/usuario-actual', [UsuarioController::class, 'usuarioActual']);

        Route::get('/menu/sections/dashboard', [SectionController::class, 'dashboard'])->name('dashboard.section');
        Route::post('/intentos/{id}/calificar-manual', [IntentoController::class, 'calificarManual']);
        // web.php
    });
});

