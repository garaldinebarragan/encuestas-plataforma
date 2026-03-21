<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            $user = Auth::user();

            // ── Variables que siempre se necesitan ──────────────────────────
            $encuestasActivas       = Encuesta::where('estado', 'activa')->count();
            $encuestasTotal         = Encuesta::count();
            $examenesTotal          = Examen::count();
            $usuariosTotal          = Usuario::count();
            $respuestasTotal        = Respuesta::count();
            $promedioCalificaciones = 0;
            $tasaFinalizacion       = 0;
            $examenesCompletados    = 0;

            // Variables exclusivas de Candidato/Usuario (vacías por defecto)
            $misExamenesTotal         = 0;
            $misExamenesRespondidos   = 0;
            $miTasaFinalizacion       = 0;
            $miPromedioCalificaciones = 0;
            $misEncuestasTotal        = 0;
            $misEncuestasRespondidas  = 0;
            $misUltimosResultados     = collect();

            // ── Datos para Admin / Coordinador ──────────────────────────────
            if ($user && $user->hasAnyRole(['Administrador', 'Coordinador'])) {
                $examenesCompletados    = ResultadoExamen::where('estado', 'completado')->count();
                $promedioCalificaciones = ResultadoExamen::where('estado', 'completado')
                    ->avg('porcentaje') ?? 0;
                $tasaFinalizacion       = $examenesTotal > 0
                    ? round(($examenesCompletados / $examenesTotal) * 100, 2)
                    : 0;
            }

            // ── Datos personales para Candidato / Usuario ───────────────────
            if ($user && $user->hasAnyRole(['Candidato', 'Usuario'])) {

                // Exámenes
                $misExamenesTotal       = Examen::where('estado', 'disponible')->count();
                $misExamenesRespondidos = ResultadoExamen::where('usuario_id', $user->id)
                    ->where('estado', 'completado')
                    ->count();
                $miTasaFinalizacion     = $misExamenesTotal > 0
                    ? round(($misExamenesRespondidos / $misExamenesTotal) * 100, 2)
                    : 0;
                $miPromedioCalificaciones = ResultadoExamen::where('usuario_id', $user->id)
                    ->where('estado', 'completado')
                    ->whereNotNull('porcentaje')
                    ->avg('porcentaje') ?? 0;

                // Encuestas
                $misEncuestasTotal      = Encuesta::where('estado', 'activa')->count();
                $misEncuestasRespondidas = Respuesta::where('usuario_id', $user->id)
                    ->distinct('encuesta_id')
                    ->count('encuesta_id');

                // Últimos 5 exámenes respondidos
                $misUltimosResultados   = ResultadoExamen::where('usuario_id', $user->id)
                    ->where('estado', 'completado')
                    ->with('examen')
                    ->latest()
                    ->take(5)
                    ->get();
            }

            // ── Gráficas (últimos 10 días) ───────────────────────────────────
            $respuestasPorDia = Respuesta::select(
                DB::raw('DATE(created_at) as fecha'),
                DB::raw('count(*) as total')
            )
                ->where('created_at', '>=', now()->subDays(9)->startOfDay())
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('fecha')
                ->pluck('total', 'fecha')
                ->toArray();

            $fechas = collect();
            for ($i = 9; $i >= 0; $i--) {
                $fecha = now()->subDays($i)->toDateString();
                $fechas->put($fecha, $respuestasPorDia[$fecha] ?? 0);
            }
            $respuestasPorDia = $fechas->toArray();

            $resultadosPorDia = ResultadoExamen::select(
                DB::raw('DATE(created_at) as fecha'),
                DB::raw('count(*) as total')
            )
                ->where('created_at', '>=', now()->subDays(9)->startOfDay())
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('fecha')
                ->pluck('total', 'fecha')
                ->toArray();

            $fechasResultados = collect();
            for ($i = 9; $i >= 0; $i--) {
                $fecha = now()->subDays($i)->toDateString();
                $fechasResultados->put($fecha, $resultadosPorDia[$fecha] ?? 0);
            }
            $resultadosPorDia = $fechasResultados->toArray();

            // ── Últimas respuestas (Admin/Coordinador) ───────────────────────
            $ultimasRespuestas = Respuesta::with(['usuario', 'encuesta', 'detalles.pregunta'])
                ->latest()
                ->limit(10)
                ->get();

            return view('sections.dashboard', compact(
                // Globales
                'encuestasActivas',
                'encuestasTotal',
                'examenesTotal',
                'examenesCompletados',
                'usuariosTotal',
                'respuestasTotal',
                'promedioCalificaciones',
                'tasaFinalizacion',
                // Gráficas
                'respuestasPorDia',
                'resultadosPorDia',
                'ultimasRespuestas',
                // Personales Candidato/Usuario
                'misExamenesTotal',
                'misExamenesRespondidos',
                'miTasaFinalizacion',
                'miPromedioCalificaciones',
                'misEncuestasTotal',
                'misEncuestasRespondidas',
                'misUltimosResultados'
            ));
        } catch (\Exception $e) {
            Log::error('Error in dashboard: ' . $e->getMessage());
            Log::error($e->getTraceAsString());

            return view('sections.dashboard', [
                'encuestasActivas'        => 0,
                'encuestasTotal'          => 0,
                'examenesTotal'           => 0,
                'examenesCompletados'     => 0,
                'usuariosTotal'           => 0,
                'respuestasTotal'         => 0,
                'promedioCalificaciones'  => 0,
                'tasaFinalizacion'        => 0,
                'respuestasPorDia'        => [],
                'resultadosPorDia'        => [],
                'ultimasRespuestas'       => collect(),
                'misExamenesTotal'        => 0,
                'misExamenesRespondidos'  => 0,
                'miTasaFinalizacion'      => 0,
                'miPromedioCalificaciones' => 0,
                'misEncuestasTotal'       => 0,
                'misEncuestasRespondidas' => 0,
                'misUltimosResultados'    => collect(),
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
        $roles       = Role::with('permissions')->get();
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
            $roles  = Role::all();

            foreach ($roles as $role) {
                $permissionIds = $assign[$role->id] ?? [];
                $permissions   = Permission::whereIn('id', $permissionIds)->get();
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
