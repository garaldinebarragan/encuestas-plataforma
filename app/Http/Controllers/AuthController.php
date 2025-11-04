<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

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

        // Buscar por nombre de usuario o email
        $user = Usuario::where('usuario', $request->usuario)
            ->orWhere('email', $request->usuario)
            ->first();

        // Validar existencia y contraseña
        if (!$user || !Hash::check($request->password, $user->contraseña)) {
            return back()->with('error', 'Usuario o contraseña incorrectos');
        }

        // Guardar datos en sesión
        Session::put('usuario_id', $user->id);
        Session::put('usuario_nombre', $user->nombre);
        Session::put('usuario_rol', $user->rol);

        // (opcional) Regenerar sesión para mayor seguridad
        $request->session()->regenerate();

        // Redirigir al menú principal
        return redirect('/menu');
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        // Invalida la sesión y token
        Session::flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Sesión cerrada correctamente');
    }
}
