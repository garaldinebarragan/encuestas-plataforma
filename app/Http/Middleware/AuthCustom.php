<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthCustom
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar si el usuario está logueado (usando sesiones)
        if (!session()->has('usuario_id')) {
            return redirect('/login')->with('error', 'Por favor inicia sesión');
        }

        return $next($request);
    }
}
