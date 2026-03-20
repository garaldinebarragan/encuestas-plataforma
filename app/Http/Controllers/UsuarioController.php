<?php

namespace App\Http\Controllers;


use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller

{
    public function index()
    {
        try {
            $usuarios = Usuario::all();

            return response()->json([
                'success' => true,
                'data' => $usuarios,
                'message' => 'Usuarios cargados correctamente',
                'count' => $usuarios->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar usuarios: ' . $e->getMessage(),
                'data' => [],
                'count' => 0
            ], 500);
        }
    }

    // Método para mostrar la vista de creación
    public function create()
    {
        // La aplicación usa una SPA (layout.app) que incluye la sección de Usuarios.
        // Redirigimos a la ruta principal del panel con el hash #usuarios para que
        // el frontend muestre la sección de creación/usuarios.
        return redirect()->to(route('menu') . '#usuarios');
    }

    public function stats()
    {
        try {
            $total = Usuario::count();
            $activos = Usuario::where('estado', 'activo')->count();
            $inactivos = Usuario::where('estado', 'inactivo')->count();
            $pendientes = Usuario::where('estado', 'pendiente')->count();

            $nuevos = Usuario::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $total,
                    'activos' => $activos,
                    'inactivos' => $inactivos,
                    'pendientes' => $pendientes,
                    'nuevos' => $nuevos,
                    'porcentaje_activos' => $total > 0 ? round(($activos / $total) * 100, 2) : 0,
                    'porcentaje_inactivos' => $total > 0 ? round(($inactivos / $total) * 100, 2) : 0,
                ],
                'message' => 'Estadísticas cargadas correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar estadísticas: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    // Método para guardar desde formulario web (no API)
    public function store(Request $request)
    {
        try {
            // Validación para el formulario web
            $validated = $request->validate([
                'nombre' => 'required|string|max:100',
                'usuario' => 'required|string|max:50|unique:usuarios,usuario',
                'area' => 'required|string|max:100',
                'email' => 'required|email|max:150|unique:usuarios,email',
                'password' => 'required|string|min:6',
                'confirm_password' => 'required|same:password',
                'rol' => 'required|string',
                'estado' => 'required|string'
            ]);
            // Normalizar rol (mapear minúsculas a la forma capitalizada si se desea)
            $rolMap = [
                'administrador' => 'Administrador',
                'usuario' => 'Usuario',
                'candidato' => 'Candidato',
                'coordinador' => 'Coordinador'
            ];
            $rolRaw = $validated['rol'];
            $rol = $rolMap[strtolower($rolRaw)] ?? $rolRaw;

            // Crear el usuario con contraseña hasheada
            $usuario = Usuario::create([
                'nombre' => $validated['nombre'],
                'usuario' => $validated['usuario'],
                'area' => $validated['area'],
                'email' => $validated['email'],
                'contraseña' => Hash::make($validated['password']), // Hash de la contraseña
                'rol' => $rol,
                'estado' => $validated['estado'],
            ]);
            $usuario->assignRole($rol);

            // Redireccionar a la SPA usuarios (sección usuarios)
            return redirect()->to(route('menu') . '#usuarios')
                ->with('success', '✅ Usuario creado exitosamente!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Redireccionar con errores de validación
            return redirect()->to(route('menu') . '#usuarios')
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            // Redireccionar con error general
            return redirect()->to(route('menu') . '#usuarios')
                ->with('error', '❌ Error al crear usuario: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Método para API (mantener compatibilidad)
    public function apiStore(Request $request)
    {
        try {
            // Aceptar tanto 'password' como 'contraseña' en la API para compatibilidad.
            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'usuario' => 'required|string|max:255|unique:usuarios',
                'area' => 'required|string|max:100',
                'email' => 'required|email|unique:usuarios',
                'password' => 'sometimes|required|string|min:6',
                'contraseña' => 'sometimes|required|string|min:6',
                'rol' => 'required|string',
                'estado' => 'required|string'
            ]);

            // Determinar la contraseña enviada (compatibilidad)
            $plainPassword = $validated['password'] ?? $validated['contraseña'] ?? null;

            // Normalizar rol: si vienen en minúsculas ('administrador','usuario','candidato')
            // convertir a la forma capitalizada que define la BD (si aplica).
            $rol = $validated['rol'];
            $rolMap = [
                'administrador' => 'Administrador',
                'usuario' => 'Usuario',
                'candidato' => 'Candidato',
                'coordinador' => 'Coordinador'
            ];
            $rol = $rolMap[strtolower($rol)] ?? $rol;

            $estado = $validated['estado'];

            $usuario = Usuario::create([
                'nombre' => $validated['nombre'],
                'usuario' => $validated['usuario'],
                'area' => $validated['area'],
                'email' => $validated['email'],
                'contraseña' => $plainPassword ? Hash::make($plainPassword) : null,
                'rol' => $rol,
                'estado' => $estado,
            ]);
            $usuario->assignRole($rol);
            return response()->json([
                'success' => true,
                'message' => 'Usuario creado correctamente',
                'data' => $usuario
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $usuario = Usuario::find($id);

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ], 404);
            }

            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'usuario' => 'required|string|max:255|unique:usuarios,usuario,' . $id,
                'area' => 'required|string|max:100',
                'email' => 'required|email|unique:usuarios,email,' . $id,
                'rol' => 'required|string',
                'estado' => 'required|string'
            ]);

            // Normalizar rol antes de actualizar
            $rolMap = [
                'administrador' => 'Administrador',
                'usuario' => 'Usuario',
                'candidato' => 'Candidato',
                'coordinador' => 'Coordinador'
            ];
            $rolRaw = $validated['rol'];
            $rol = $rolMap[strtolower($rolRaw)] ?? $rolRaw;

            $data = [
                'nombre' => $validated['nombre'],
                'usuario' => $validated['usuario'],
                'area' => $validated['area'],
                'email' => $validated['email'],
                'rol' => $rol,
                'estado' => $validated['estado'],
            ];

            // Aceptar tanto 'contraseña' como 'password' en el payload de edición
            $newPassword = $request->input('contraseña') ?? $request->input('password');
            if (!empty($newPassword)) {
                // validar longitud mínima
                if (strlen($newPassword) < 6) {
                    return response()->json([
                        'success' => false,
                        'message' => 'La contraseña debe tener al menos 6 caracteres'
                    ], 422);
                }
                $data['contraseña'] = Hash::make($newPassword);
            }

            $usuario->update($data);
            $usuario->syncRoles($rol);
            return response()->json([
                'success' => true,
                'message' => 'Usuario actualizado correctamente',
                'data' => $usuario
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    // Mostrar un usuario por ID (API)
    public function show($id)
    {
        try {
            $usuario = Usuario::find($id);

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Usuario cargado correctamente',
                'data' => $usuario
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar usuario: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $usuario = Usuario::find($id);

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ], 404);
            }

            $usuario->delete();

            return response()->json([
                'success' => true,
                'message' => 'Usuario eliminado correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener el usuario autenticado completo
     */
    public function usuarioActual()
    {
        try {
            $usuario = Auth::user();

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'No hay usuario autenticado'
                ], 401);
            }
            /** @var \App\Models\Usuario $usuario */
            $usuario->load('roles', 'permissions');
            // Cargar relaciones de Spatie
            $usuario->load('roles', 'permissions');

            return response()->json([
                'success' => true,
                'message' => 'Usuario cargado correctamente',
                'data' => $usuario
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cambiar la contraseña del usuario actual (API)
     */
    public function updatePassword(Request $request, $id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        $validated = $request->validate([
            'password_actual' => 'required|string',
            'password_nueva' => 'required|string|min:8',
        ]);

        // Verificar contraseña actual
        if (!Hash::check($validated['password_actual'], $usuario->contraseña)) {
            return response()->json([
                'success' => false,
                'message' => 'La contraseña actual es incorrecta'
            ], 422);
        }

        $usuario->contraseña = $validated['password_nueva'];
        $usuario->save();

        return response()->json([
            'success' => true,
            'message' => 'Contraseña actualizada correctamente'
        ]);
    }
}
