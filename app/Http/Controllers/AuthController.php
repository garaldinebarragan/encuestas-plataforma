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

        if (!Auth::attempt([
            'usuario' => $request->usuario,
            'password' => $request->password
        ])) {
            return back()->with('error', 'Usuario o contraseña incorrectos');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('menu'));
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
        $usuario->load('roles', 'permissions');

        return response()->json([
            'success' => true,
            'data' => $usuario
        ]);
    }
   }
