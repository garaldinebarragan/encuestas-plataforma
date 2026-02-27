<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    // Mostrar vista de login
    public function loginView()
    {
        return view('auth.login');
    }

    // Procesar inicio de sesión
    public function login(Request $request)
    {
        $request->validate([
            'usuario' => 'required',
            'password' => 'required'
        ]);


        $user = Usuario::where('usuario', $request->usuario)
            ->orWhere('email', $request->usuario)
            ->first();

        // Validar existencia y contraseña
        if (!$user || !Hash::check($request->password, $user->contraseña)) {
            return back()->with('error', 'Usuario o contraseña incorrectos');
        }

        // Iniciar sesión con el guard nativo de Laravel
        Auth::login($user, $request->has('remember'));
        if (Auth::check()) {
            logger('✅ Usuario autenticado ID: ' . Auth::id());
            logger('🔑 Session ID: ' . session()->getId());
        } else {
            logger('❌ Auth::check() es FALSE después de login');
            return back()->with('error', 'Error al iniciar sesión');
        }
        // Regenerar sesión por seguridad
        $request->session()->regenerate();

        // Redirigir al menú principal (o a la página que intentaba acceder)
        return redirect()->intended('/menu');
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Sesión cerrada correctamente');
    }

    // Obtener usuario actual desde la sesión (API)
    public function usuarioActual()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'No hay sesión activa'
            ], 401);
        }

        $usuario = Auth::user();

        // Depuración
        if (is_null($usuario)) {
            return response()->json([
                'success' => false,
                'message' => 'Auth::user() es null'
            ], 500);
        }

        if (!is_object($usuario)) {
            return response()->json([
                'success' => false,
                'message' => 'Auth::user() no es un objeto, es: ' . gettype($usuario)
            ], 500);
        }

        if (!method_exists($usuario, 'load')) {
            return response()->json([
                'success' => false,
                'message' => 'Auth::user() no tiene método load. Clase: ' . get_class($usuario)
            ], 500);
        }
        /** @var \App\Models\Usuario $usuario */
        $usuario = Auth::user();
        // Si todo bien, cargamos relaciones
        $usuario->load('roles', 'permissions');

        return response()->json([
            'success' => true,
            'data' => $usuario
        ]);
    }
}
