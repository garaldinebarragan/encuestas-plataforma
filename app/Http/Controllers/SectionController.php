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
        return view('sections.permisos');
    }
}
