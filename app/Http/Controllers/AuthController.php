<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Mostrar vista de login
     */
    public function loginView()
    {
        return view('auth.login');
    }

    /**
     * Procesar inicio de sesión
     */
    public function login(Request $request)
    {
        $request->validate([
            'usuario' => 'required',
            'password' => 'required',
        ]);

        // Buscar usuario por nombre o email
        $user = Usuario::where('usuario', $request->usuario)
            ->orWhere('email', $request->usuario)
            ->first();

        // Validar usuario y contraseña
        if (!$user || !Hash::check($request->password, $user->contraseña)) {
            return back()->with('error', 'Usuario o contraseña incorrectos');
        }

        // Iniciar sesión con el sistema de autenticación de Laravel
        Auth::login($user);

        // Regenerar sesión por seguridad
        $request->session()->regenerate();

        // Redirigir al menú principal
        return redirect('/menu');
    }

    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalida la sesión y token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Sesión cerrada correctamente');
    }

    /**
     * API opcional: Obtener usuario autenticado actual
     */
    public function usuarioActual()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'No hay sesión activa',
                'data' => null
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Usuario autenticado encontrado',
            'data' => Auth::user()
        ]);
    }
}
