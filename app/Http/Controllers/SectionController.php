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

            // Datos para gráfico de encuestas por estado - con valores por defecto
            $encuestasPorEstado = Encuesta::select('estado', DB::raw('count(*) as total'))
                ->groupBy('estado')
                ->pluck('total', 'estado')
                ->toArray();
            if (empty($encuestasPorEstado)) {
                $encuestasPorEstado = ['activa' => 0, 'inactiva' => 0];
            }

            // Datos para gráfico de exámenes por estado - con valores por defecto
            $examensPorEstado = ResultadoExamen::select('estado', DB::raw('count(*) as total'))
                ->groupBy('estado')
                ->pluck('total', 'estado')
                ->toArray();
            if (empty($examensPorEstado)) {
                $examensPorEstado = ['completado' => 0, 'en_progreso' => 0];
            }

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
        // Roles basados en el enum de la tabla usuarios
        $roles = collect([
            (object)['id' => 'Administrador', 'name' => 'Administrador'],
            (object)['id' => 'Coordinador', 'name' => 'Coordinador'],
            (object)['id' => 'Usuario', 'name' => 'Usuario'],
            (object)['id' => 'Candidato', 'name' => 'Candidato'],
        ]);

        // Permisos predefinidos del sistema
        $permissions = collect([
            (object)['id' => 'ver_dashboard', 'name' => 'Ver Dashboard', 'description' => 'Acceso al panel principal'],
            (object)['id' => 'ver_encuestas', 'name' => 'Ver Encuestas', 'description' => 'Ver lista de encuestas'],
            (object)['id' => 'crear_encuestas', 'name' => 'Crear Encuestas', 'description' => 'Crear nuevas encuestas'],
            (object)['id' => 'editar_encuestas', 'name' => 'Editar Encuestas', 'description' => 'Modificar encuestas existentes'],
            (object)['id' => 'eliminar_encuestas', 'name' => 'Eliminar Encuestas', 'description' => 'Borrar encuestas'],
            (object)['id' => 'ver_examenes', 'name' => 'Ver Exámenes', 'description' => 'Ver lista de exámenes'],
            (object)['id' => 'crear_examenes', 'name' => 'Crear Exámenes', 'description' => 'Crear nuevos exámenes'],
            (object)['id' => 'editar_examenes', 'name' => 'Editar Exámenes', 'description' => 'Modificar exámenes existentes'],
            (object)['id' => 'eliminar_examenes', 'name' => 'Eliminar Exámenes', 'description' => 'Borrar exámenes'],
            (object)['id' => 'ver_usuarios', 'name' => 'Ver Usuarios', 'description' => 'Ver lista de usuarios'],
            (object)['id' => 'crear_usuarios', 'name' => 'Crear Usuarios', 'description' => 'Crear nuevos usuarios'],
            (object)['id' => 'editar_usuarios', 'name' => 'Editar Usuarios', 'description' => 'Modificar usuarios existentes'],
            (object)['id' => 'eliminar_usuarios', 'name' => 'Eliminar Usuarios', 'description' => 'Borrar usuarios'],
            (object)['id' => 'ver_reportes', 'name' => 'Ver Reportes', 'description' => 'Acceder a reportes'],
            (object)['id' => 'exportar_reportes', 'name' => 'Exportar Reportes', 'description' => 'Exportar a PDF/Excel'],
            (object)['id' => 'gestionar_permisos', 'name' => 'Gestionar Permisos', 'description' => 'Administrar permisos y roles'],
        ]);

        // Cargar permisos asignados desde la base de datos
        $assigned = [];
        try {
            $usuarios = Usuario::whereNotNull('permisos')->where('permisos', '!=', '')->get();
            foreach ($usuarios as $usuario) {
                $permisosArray = json_decode($usuario->permisos, true) ?? [];
                $assigned[$usuario->rol] = $permisosArray;
            }
        } catch (\Exception $e) {
            Log::warning('Error cargando permisos: ' . $e->getMessage());
        }

        return view('sections.permisos', compact('roles', 'permissions', 'assigned'));
    }

    public function updatePermisos(Request $request)
    {
        $request->validate([
            'assign' => 'required|array',
        ]);

        try {
            $assign = $request->input('assign');

            // Actualizar permisos por rol
            foreach ($assign as $rol => $permisos) {
                Usuario::where('rol', $rol)
                    ->update(['permisos' => json_encode($permisos)]);
            }

            return redirect()->back()->with('success', 'Permisos actualizados correctamente');
        } catch (\Exception $e) {
            Log::error('Error actualizando permisos: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al actualizar permisos');
        }
    }
}
