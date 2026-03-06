<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Encuesta;
use App\Models\Examen;
use App\Models\Usuario;
use App\Models\Respuesta;
use App\Models\ResultadoExamen;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;




class SectionController extends Controller
{
    public function dashboard()
    {
        try {
            $user = Auth::user();

            // Inicializar todas las variables por defecto
            $encuestasActivas = 0;
            $encuestasTotal = 0;
            $examenesTotal = 0;
            $examenesCompletados = 0;
            $usuariosTotal = 0;
            $respuestasTotal = 0;
            $promedioCalificaciones = 0;
            $tasaFinalizacion = 0;
            $encuestasPorEstado = [];
            $examensPorEstado = [];
            $ultimasRespuestas = collect();

            // Obtener roles del usuario
            $roles = $user->getRoleNames();

            if ($roles->isEmpty()) {
                // Si no tiene roles, mostrar datos básicos del usuario
                Log::warning('Usuario sin roles: ' . $user->id);
                $examenesTotal = 0;
                $examenesCompletados = 0;
            } elseif ($user->hasRole('Administrador')) {
                // Datos globales para administrador
                $encuestasActivas = Encuesta::where('estado', 'activa')->count();
                $encuestasTotal = Encuesta::count();
                $examenesTotal = Examen::count();
                $examenesCompletados = ResultadoExamen::where('estado', 'completado')->count();
                $usuariosTotal = Usuario::count();
                $respuestasTotal = Respuesta::count();

                $promedioCalificaciones = ResultadoExamen::where('estado', 'completado')->avg('porcentaje') ?? 0;
                $tasaFinalizacion = $examenesTotal > 0 ? round(($examenesCompletados / $examenesTotal) * 100, 2) : 0;

                $encuestasPorEstado = Encuesta::select('estado', DB::raw('count(*) as total'))
                    ->groupBy('estado')
                    ->pluck('total', 'estado')
                    ->toArray();
                if (empty($encuestasPorEstado)) $encuestasPorEstado = ['activa' => 0, 'inactiva' => 0];

                $examensPorEstado = ResultadoExamen::select('estado', DB::raw('count(*) as total'))
                    ->groupBy('estado')
                    ->pluck('total', 'estado')
                    ->toArray();
                if (empty($examensPorEstado)) $examensPorEstado = ['completado' => 0, 'en_progreso' => 0];

                $ultimasRespuestas = Respuesta::with(['usuario', 'encuesta', 'detalles.pregunta'])
                    ->latest()
                    ->limit(10)
                    ->get();
            } elseif ($user->hasRole('Coordinador')) {
                // Verificar si existe el campo coordinador_id en encuestas
                if (Schema::hasColumn('encuestas', 'coordinador_id')) {
                    $encuestasIds = Encuesta::where('coordinador_id', $user->id)->pluck('id');
                    $encuestasActivas = Encuesta::whereIn('id', $encuestasIds)->where('estado', 'activa')->count();
                    $encuestasTotal = $encuestasIds->count();

                    $examenesIds = Examen::whereIn('encuesta_id', $encuestasIds)->pluck('id');
                    $examenesTotal = $examenesIds->count();
                    $examenesCompletados = ResultadoExamen::whereIn('examen_id', $examenesIds)
                        ->where('estado', 'completado')
                        ->count();

                    $respuestasTotal = Respuesta::whereIn('encuesta_id', $encuestasIds)->count();

                    $promedioCalificaciones = ResultadoExamen::whereIn('examen_id', $examenesIds)
                        ->where('estado', 'completado')
                        ->avg('porcentaje') ?? 0;
                    $tasaFinalizacion = $examenesTotal > 0 ? round(($examenesCompletados / $examenesTotal) * 100, 2) : 0;

                    $encuestasPorEstado = Encuesta::whereIn('id', $encuestasIds)
                        ->select('estado', DB::raw('count(*) as total'))
                        ->groupBy('estado')
                        ->pluck('total', 'estado')
                        ->toArray();
                    if (empty($encuestasPorEstado)) $encuestasPorEstado = ['activa' => 0, 'inactiva' => 0];

                    $examensPorEstado = ResultadoExamen::whereIn('examen_id', $examenesIds)
                        ->select('estado', DB::raw('count(*) as total'))
                        ->groupBy('estado')
                        ->pluck('total', 'estado')
                        ->toArray();
                    if (empty($examensPorEstado)) $examensPorEstado = ['completado' => 0, 'en_progreso' => 0];

                    $ultimasRespuestas = Respuesta::whereIn('encuesta_id', $encuestasIds)
                        ->with(['usuario', 'encuesta', 'detalles.pregunta'])
                        ->latest()
                        ->limit(10)
                        ->get();
                } else {
                    // Si no existe el campo, mostrar datos limitados o vacíos
                    Log::warning('El campo coordinador_id no existe en la tabla encuestas');
                }
            } elseif ($user->hasRole('Candidato')) {
                $examenesTotal = Examen::where('usuario_id', $user->id)->count();
                $examenesCompletados = ResultadoExamen::where('usuario_id', $user->id)
                    ->where('estado', 'completado')
                    ->count();
                $respuestasTotal = Respuesta::where('user_id', $user->id)->count();

                $promedioCalificaciones = ResultadoExamen::where('usuario_id', $user->id)
                    ->where('estado', 'completado')
                    ->avg('porcentaje') ?? 0;
                $tasaFinalizacion = $examenesTotal > 0 ? round(($examenesCompletados / $examenesTotal) * 100, 2) : 0;

                $examensPorEstado = ResultadoExamen::where('usuario_id', $user->id)
                    ->select('estado', DB::raw('count(*) as total'))
                    ->groupBy('estado')
                    ->pluck('total', 'estado')
                    ->toArray();
                if (empty($examensPorEstado)) $examensPorEstado = ['completado' => 0, 'en_progreso' => 0];

                $ultimasRespuestas = Respuesta::where('user_id', $user->id)
                    ->with(['encuesta', 'detalles.pregunta'])
                    ->latest()
                    ->limit(5)
                    ->get();
            } elseif ($user->hasRole('Usuario')) {
                // Datos para usuario normal (no candidato, no coordinador)
                $examenesTotal = Examen::where('usuario_id', $user->id)->count();
                $examenesCompletados = ResultadoExamen::where('usuario_id', $user->id)
                    ->where('estado', 'completado')
                    ->count();
                $respuestasTotal = Respuesta::where('user_id', $user->id)->count();

                $promedioCalificaciones = ResultadoExamen::where('usuario_id', $user->id)
                    ->where('estado', 'completado')
                    ->avg('porcentaje') ?? 0;
                $tasaFinalizacion = $examenesTotal > 0 ? round(($examenesCompletados / $examenesTotal) * 100, 2) : 0;

                $examensPorEstado = ResultadoExamen::where('usuario_id', $user->id)
                    ->select('estado', DB::raw('count(*) as total'))
                    ->groupBy('estado')
                    ->pluck('total', 'estado')
                    ->toArray();
                if (empty($examensPorEstado)) $examensPorEstado = ['completado' => 0, 'en_progreso' => 0];

                $ultimasRespuestas = Respuesta::where('user_id', $user->id)
                    ->with(['encuesta', 'detalles.pregunta'])
                    ->latest()
                    ->limit(5)
                    ->get();
            }

            return view('sections.dashboard', compact(
                'encuestasActivas',
                'encuestasTotal',
                'examenesTotal',
                'examenesCompletados',
                'usuariosTotal',
                'respuestasTotal',
                'encuestasPorEstado',
                'examensPorEstado',
                'ultimasRespuestas',
                'promedioCalificaciones',
                'tasaFinalizacion'
            ));
        } catch (\Exception $e) {
            Log::error('Error in dashboard: ' . $e->getMessage());
            Log::error($e->getTraceAsString());

            return view('sections.dashboard', [
                'encuestasActivas' => 0,
                'encuestasTotal' => 0,
                'examenesTotal' => 0,
                'examenesCompletados' => 0,
                'usuariosTotal' => 0,
                'respuestasTotal' => 0,
                'encuestasPorEstado' => [],
                'examensPorEstado' => [],
                'ultimasRespuestas' => collect(),
                'promedioCalificaciones' => 0,
                'tasaFinalizacion' => 0
            ]);
        }
    }

    public function encuestas()
    {
        return view('sections.encuestas');
    }
    public function examenes()
    {
        return view('sections.examenes');
    }
    public function usuarios()
    {
        return view('sections.usuarios');
    }
    public function reportes()
    {
        return view('sections.reportes');
    }
    public function ajustes()
    {
        return view('sections.configuracion');
    }

    public function permisos()
    {
        // Obtener todos los roles de Spatie
        $roles = Role::all();

        // Obtener todos los permisos de Spatie
        $permissions = Permission::all();

        // Obtener los permisos asignados a cada rol (usando los IDs)
        $assigned = [];
        foreach ($roles as $role) {
            $assigned[$role->id] = $role->permissions->pluck('id')->toArray();
        }

        return view('sections.permisos', compact('roles', 'permissions', 'assigned'));
    }

    public function updatePermisos(Request $request)
    {
        $request->validate([
            'assign' => 'required|array',
        ]);

        try {
            $assignments = $request->input('assign');

            foreach ($assignments as $roleId => $permissionIds) {
                $role = Role::findById($roleId);
                if ($role) {
                    // Sincronizar permisos: asigna los marcados, quita los no marcados
                    $role->syncPermissions($permissionIds);
                }
            }

            return redirect()->back()->with('success', 'Permisos actualizados correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar permisos: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ocurrió un error al actualizar los permisos.');
        }
    }
}
