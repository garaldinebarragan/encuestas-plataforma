<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Session;

/*
|--------------------------------------------------------------------------
| Rutas de autenticación
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'loginView'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Rutas protegidas (solo con sesión activa)
|--------------------------------------------------------------------------
*/

Route::middleware('web')->group(function () {

    Route::get('/menu', function () {
        if (!Session::has('usuario_id')) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión primero');
        }

        return view('layout.app');
    })->name('menu');

    // ✅ AQUÍ VIENE LA MAGIA: creamos todas las rutas que tu sidebar necesita
    Route::prefix('sections')->group(function () {

        Route::view('/dashboard', 'sections.dashboard')->name('sections.dashboard');
        Route::view('/examenes', 'sections.examenes')->name('sections.examenes');
        Route::view('/usuarios', 'sections.usuarios')->name('sections.usuarios');
        Route::view('/reportes', 'sections.reportes')->name('sections.reportes');
        Route::view('/configuracion', 'sections.configuracion')->name('sections.configuracion');
        Route::view('/permisos', 'sections.permisos')->name('sections.permisos');
    });
});
