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

class SectionController extends Controller
{
    public function dashboard()
    {
        try {
            // Encuestas activas
            $encuestasActivas = Encuesta::where('estado', 'activa')->count();
            $encuestasTotal = Encuesta::count();

            // Exámenes
            $examenesTotal = Examen::count();
            $examenesCompletados = ResultadoExamen::where('estado', 'completado')->count();

            // Usuarios
            $usuariosTotal = Usuario::count();

            // Respuestas
            $respuestasTotal = Respuesta::count();


            // Datos para gráfico de respuestas por día (últimos 10 días)
            $respuestasPorDia = Respuesta::select(DB::raw('DATE(created_at) as fecha'), DB::raw('count(*) as total'))
                ->where('created_at', '>=', now()->subDays(9)->startOfDay())
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('fecha')
                ->pluck('total', 'fecha')
                ->toArray();

            // Asegurar que todos los días estén presentes (aunque sea 0)
            $fechas = collect();
            for ($i = 9; $i >= 0; $i--) {
                $fecha = now()->subDays($i)->toDateString();
                $fechas->put($fecha, isset($respuestasPorDia[$fecha]) ? $respuestasPorDia[$fecha] : 0);
            }
            $respuestasPorDia = $fechas->toArray();

            // Datos para gráfico de resultados de exámenes por día (últimos 10 días)
            $resultadosPorDia = ResultadoExamen::select(DB::raw('DATE(created_at) as fecha'), DB::raw('count(*) as total'))
                ->where('created_at', '>=', now()->subDays(9)->startOfDay())
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('fecha')
                ->pluck('total', 'fecha')
                ->toArray();

            $fechasResultados = collect();
            for ($i = 9; $i >= 0; $i--) {
                $fecha = now()->subDays($i)->toDateString();
                $fechasResultados->put($fecha, isset($resultadosPorDia[$fecha]) ? $resultadosPorDia[$fecha] : 0);
            }
            $resultadosPorDia = $fechasResultados->toArray();

            // Últimas respuestas recibidas (últimas 10)
            $ultimasRespuestas = Respuesta::with(['usuario', 'encuesta', 'detalles.pregunta'])
                ->latest()
                ->limit(10)
                ->get();

            // Promedio de calificaciones en exámenes
            $promedioCalificaciones = ResultadoExamen::where('estado', 'completado')
                ->avg('porcentaje') ?? 0;
            $promedioCalificaciones = is_null($promedioCalificaciones) ? 0 : $promedioCalificaciones;

            // Tasa de finalización
            $tasaFinalizacion = $examenesTotal > 0
                ? round(($examenesCompletados / $examenesTotal) * 100, 2)
                : 0;

            return view('sections.dashboard', compact(
                'encuestasActivas',
                'encuestasTotal',
                'examenesTotal',
                'examenesCompletados',
                'usuariosTotal',
                'respuestasTotal',
                'respuestasPorDia',
                'resultadosPorDia',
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
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();

        $assigned = [];
        foreach ($roles as $role) {
            $assigned[$role->id] = $role->permissions->pluck('id')->toArray();
        }

        return view('sections.permisos', compact('roles', 'permissions', 'assigned'));
    }

    public function updatePermisos(Request $request)
    {
        try {
            $assign = $request->input('assign', []);
            $roles = Role::all();

            foreach ($roles as $role) {
                $permissionIds = $assign[$role->id] ?? [];

                // ← Busca los permisos por ID en lugar de pasar los IDs directo
                $permissions = Permission::whereIn('id', $permissionIds)->get();
                $role->syncPermissions($permissions);
            }

            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            return redirect()->back()->with('success', 'Permisos actualizados correctamente');
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
