<?php

namespace App\Http\Controllers;

use App\Models\Examen;
use App\Models\ResultadoExamen;
use App\Models\Usuario;
use App\Models\Encuesta;
use App\Models\Respuesta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    /**
     * Mostrar la vista de reportes
     */
    public function index(Request $request)
    {
        $tipo = $request->get('tipo', 'examenes');
        $periodo = $request->get('periodo', 'mes');
        $estado = $request->get('estado', '');

        // Obtener estadísticas según el tipo
        $stats = $this->obtenerEstadisticas($tipo, $periodo);

        // Obtener datos filtrados
        $datosFiltrados = $this->obtenerDatosFiltrados($tipo, $periodo, $estado);

        // Obtener datos de gráficas
        $graficaTendencia = $this->obtenerGraficaTendencia($tipo, $periodo);
        $estadosData = $this->obtenerEstadosData($tipo, $periodo);

        return view('sections.reportes', array_merge($stats, [
            'tipo' => $tipo,
            'periodo' => $periodo,
            'estado' => $estado,
            'datosFiltrados' => $datosFiltrados,
            'graficaTendencia' => $graficaTendencia,
            'estadosData' => $estadosData
        ]));
    }

    /**
     * Obtener datos via AJAX para actualizar la tabla
     */
    public function datos(Request $request)
    {
        $tipo = $request->get('tipo', 'examenes');
        $periodo = $request->get('periodo', 'mes');
        $estado = $request->get('estado', '');

        // Obtener estadísticas
        $stats = $this->obtenerEstadisticas($tipo, $periodo);

        // Obtener datos filtrados
        $datosFiltrados = $this->obtenerDatosFiltrados($tipo, $periodo, $estado);

        // Obtener datos de gráficas
        $graficaTendencia = $this->obtenerGraficaTendencia($tipo, $periodo);
        $estadosData = $this->obtenerEstadosData($tipo, $periodo);

        return response()->json(array_merge($stats, [
            'datosFiltrados' => $datosFiltrados,
            'graficaTendencia' => $graficaTendencia,
            'estadosData' => $estadosData
        ]));
    }

    /**
     * Obtener datos para la gráfica de tendencia
     */
    private function obtenerGraficaTendencia($tipo, $periodo)
    {
        $fechaInicio = $this->obtenerFechaInicio($periodo);

        // Obtener los últimos 6 meses para las etiquetas
        $labels = [];
        $completados = [];
        $promedios = [];

        for ($i = 5; $i >= 0; $i--) {
            $mes = Carbon::now()->subMonths($i);
            $labels[] = $mes->format('M');

            // Obtener datos del mes
            $inicioMes = $mes->copy()->startOfMonth();
            $finMes = $mes->copy()->endOfMonth();

            if ($tipo === 'examenes') {
                $count = ResultadoExamen::whereBetween('created_at', [$inicioMes, $finMes])->count();
                $avg = ResultadoExamen::whereBetween('created_at', [$inicioMes, $finMes])->avg('porcentaje') ?? 0;
                $completados[] = $count;
                $promedios[] = round($avg, 1);
            } elseif ($tipo === 'encuestas') {
                $count = Respuesta::whereBetween('created_at', [$inicioMes, $finMes])->count();
                $completados[] = $count;
                $promedios[] = 0;
            } else {
                $count = Usuario::whereBetween('created_at', [$inicioMes, $finMes])->count();
                $completados[] = $count;
                $promedios[] = 0;
            }
        }

        return [
            'labels' => $labels,
            'completados' => $completados,
            'promedios' => $promedios
        ];
    }

    /**
     * Obtener datos para la gráfica de estados (pastel)
     */
    private function obtenerEstadosData($tipo, $periodo)
    {
        $fechaInicio = $this->obtenerFechaInicio($periodo);

        if ($tipo === 'examenes') {
            // Usar clone para evitar agotar el query builder
            $queryBase = ResultadoExamen::query();
            if ($fechaInicio) {
                $queryBase->where('created_at', '>=', $fechaInicio);
            }

            $completados = (clone $queryBase)->where('estado', 'completado')->count();
            $progreso = (clone $queryBase)->where('estado', 'en_progreso')->count();
            $abandonados = (clone $queryBase)->where('estado', 'abandonado')->count();

            // Si no hay datos, usar datos por defecto
            if ($completados == 0 && $progreso == 0 && $abandonados == 0) {
                $completados = 70;
                $progreso = 20;
                $abandonados = 10;
            }
        } elseif ($tipo === 'encuestas') {
            $queryBase = Respuesta::query();
            if ($fechaInicio) {
                $queryBase->where('created_at', '>=', $fechaInicio);
            }
            $completados = (clone $queryBase)->count();
            $progreso = 0;
            $abandonados = 0;

            if ($completados == 0) {
                $completados = 50;
                $progreso = 30;
                $abandonados = 20;
            }
        } else {
            $queryBase = Usuario::query();
            if ($fechaInicio) {
                $queryBase->where('created_at', '>=', $fechaInicio);
            }
            $completados = (clone $queryBase)->count();
            $progreso = 0;
            $abandonados = 0;

            if ($completados == 0) {
                $completados = 60;
                $progreso = 25;
                $abandonados = 15;
            }
        }

        return [
            'completados' => $completados,
            'progreso' => $progreso,
            'abandonados' => $abandonados
        ];
    }

    /**
     * Obtener estadísticas según el tipo de reporte
     */
    private function obtenerEstadisticas($tipo, $periodo)
    {
        $fechaInicio = $this->obtenerFechaInicio($periodo);

        switch ($tipo) {
            case 'examenes':
                return $this->obtenerEstadisticasExamenes($fechaInicio);
            case 'encuestas':
                return $this->obtenerEstadisticasEncuestas($fechaInicio);
            case 'usuarios':
                return $this->obtenerEstadisticasUsuarios($fechaInicio);
            default:
                return $this->obtenerEstadisticasExamenes($fechaInicio);
        }
    }

    /**
     * Obtener estadísticas de exámenes
     */
    private function obtenerEstadisticasExamenes($fechaInicio)
    {
        // Usar clone para evitar agotar el query builder
        $queryBase = ResultadoExamen::query();

        if ($fechaInicio) {
            $queryBase->where('created_at', '>=', $fechaInicio);
        }

        $totalExamenes = (clone $queryBase)->count();
        $promedio = (clone $queryBase)->avg('porcentaje') ?? 0;
        $aprobados = (clone $queryBase)->where('aprobado', true)->count();
        $tasaAprobacion = $totalExamenes > 0 ? round(($aprobados / $totalExamenes) * 100, 1) : 0;
        $usuarios = Usuario::count();

        return [
            'statExamenes' => $totalExamenes,
            'statPromedio' => round($promedio, 1), // Ahora es número
            'statAprobacion' => $tasaAprobacion, // Ahora es número
            'statUsuarios' => $usuarios
        ];
    }

    /**
     * Obtener estadísticas de encuestas
     */
    private function obtenerEstadisticasEncuestas($fechaInicio)
    {
        // Usar clone para evitar agotar el query builder
        $queryBase = Respuesta::query();

        if ($fechaInicio) {
            $queryBase->where('created_at', '>=', $fechaInicio);
        }

        $totalRespuestas = (clone $queryBase)->count();
        $encuestasCompletas = Encuesta::where('estado', 'activa')->count();
        $usuarios = Usuario::count();

        // Calcular tasa de participación
        $tasaParticipacion = $usuarios > 0 ? round(($totalRespuestas / $usuarios) * 100, 1) : 0;

        return [
            'statExamenes' => $totalRespuestas,
            'statPromedio' => $encuestasCompletas, // Ahora es número (count)
            'statAprobacion' => $tasaParticipacion, // Ahora es número (percentage)
            'statUsuarios' => $usuarios
        ];
    }

    /**
     * Obtener estadísticas de usuarios
     */
    private function obtenerEstadisticasUsuarios($fechaInicio)
    {
        // Usar clone para evitar agotar el query builder
        $queryBase = Usuario::query();

        if ($fechaInicio) {
            $queryBase->where('created_at', '>=', $fechaInicio);
        }

        $totalUsuarios = (clone $queryBase)->count();
        $usuariosActivos = (clone $queryBase)->where('estado', 'activo')->count();
        $usuariosInactivos = $totalUsuarios - $usuariosActivos;

        return [
            'statExamenes' => $totalUsuarios,
            'statPromedio' => $usuariosActivos,
            'statAprobacion' => $usuariosInactivos,
            'statUsuarios' => $totalUsuarios
        ];
    }

    /**
     * Obtener datos filtrados según tipo, período y estado
     */
    private function obtenerDatosFiltrados($tipo, $periodo, $estado = '')
    {
        $fechaInicio = $this->obtenerFechaInicio($periodo);

        switch ($tipo) {
            case 'examenes':
                return $this->obtenerDatosExamenes($fechaInicio, $estado);
            case 'encuestas':
                return $this->obtenerDatosEncuestas($fechaInicio);
            case 'usuarios':
                return $this->obtenerDatosUsuarios($fechaInicio);
            default:
                return $this->obtenerDatosExamenes($fechaInicio, $estado);
        }
    }

    /**
     * Obtener datos de exámenes
     */
    private function obtenerDatosExamenes($fechaInicio, $estado)
    {
        $query = ResultadoExamen::with(['usuario', 'examen']);

        if ($fechaInicio) {
            $query->where('created_at', '>=', $fechaInicio);
        }

        if (!empty($estado)) {
            $query->where('estado', $estado);
        }

        $resultados = $query->orderBy('created_at', 'desc')->limit(100)->get();

        return $resultados->map(function ($resultado) {
            return [
                'usuario' => $resultado->usuario->nombre ?? $resultado->usuario->usuario ?? 'N/A',
                'examen' => $resultado->examen->titulo ?? 'N/A',
                'estado' => $resultado->estado ?? 'completado',
                'porcentaje' => $resultado->porcentaje ?? 0,
                'puntaje' => ($resultado->puntaje_obtenido ?? 0) . '/' . ($resultado->puntaje_maximo ?? 0),
                'fecha' => $resultado->created_at->format('d/m/Y H:i')
            ];
        })->toArray();
    }

    /**
     * Obtener datos de encuestas
     */
    private function obtenerDatosEncuestas($fechaInicio)
    {
        $query = Respuesta::with(['usuario', 'encuesta']);

        if ($fechaInicio) {
            $query->where('created_at', '>=', $fechaInicio);
        }

        $respuestas = $query->orderBy('created_at', 'desc')->limit(100)->get();

        return $respuestas->map(function ($respuesta) {
            return [
                'usuario' => $respuesta->usuario->nombre ?? $respuesta->usuario->usuario ?? 'N/A',
                'encuesta' => $respuesta->encuesta->titulo ?? 'N/A',
                'fecha' => $respuesta->created_at->format('d/m/Y H:i')
            ];
        })->toArray();
    }

    /**
     * Obtener datos de usuarios
     */
    private function obtenerDatosUsuarios($fechaInicio)
    {
        $query = Usuario::query();

        if ($fechaInicio) {
            $query->where('created_at', '>=', $fechaInicio);
        }

        $usuarios = $query->orderBy('created_at', 'desc')->limit(100)->get();

        return $usuarios->map(function ($usuario) {
            return [
                'nombre' => $usuario->nombre ?? 'N/A',
                'email' => $usuario->email ?? 'N/A',
                'rol' => $usuario->rol ?? 'usuario',
                'area' => $usuario->area ?? 'N/A',
                'fecha' => $usuario->created_at->format('d/m/Y')
            ];
        })->toArray();
    }

    /**
     * Obtener fecha de inicio según el período
     */
    private function obtenerFechaInicio($periodo)
    {
        switch ($periodo) {
            case 'hoy':
                return Carbon::today();
            case 'semana':
                return Carbon::now()->startOfWeek();
            case 'mes':
                return Carbon::now()->startOfMonth();
            case 'trimestre':
                return Carbon::now()->startOfQuarter();
            case 'año':
                return Carbon::now()->startOfYear();
            default:
                return Carbon::now()->startOfMonth();
        }
    }

    /**
     * Exportar a PDF usando DomPDF
     */
    public function exportarPDF(Request $request)
    {
        $tipo = $request->get('tipo', 'examenes');
        $periodo = $request->get('periodo', 'mes');
        $estado = $request->get('estado', '');

        $stats = $this->obtenerEstadisticas($tipo, $periodo);
        $datos = $this->obtenerDatosFiltrados($tipo, $periodo, $estado);
        $estadosData = $this->obtenerEstadosData($tipo, $periodo);
        $graficaTendencia = $this->obtenerGraficaTendencia($tipo, $periodo);

        $titulo = 'Reporte de ' . ucfirst($tipo);
        $fecha = Carbon::now()->format('d/m/Y H:i');

        $pdf = Pdf::loadView('sections.reportes-pdf', [
            'titulo'          => $titulo,
            'tipo'            => $tipo,
            'periodo'         => $periodo,
            'fecha'           => $fecha,
            'stats'           => $stats,
            'datos'           => $datos,
            'estadosData'     => $estadosData,
            'graficaTendencia' => $graficaTendencia,
        ]);

        return $pdf->download('reporte_' . $tipo . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
    }

    /**
     * Exportar a Excel
     */
    public function exportarExcel(Request $request)
    {
        $tipo = $request->get('tipo', 'examenes');
        $periodo = $request->get('periodo', 'mes');
        $estado = $request->get('estado', '');

        $fechaInicio = $this->obtenerFechaInicio($periodo);
        $datos = $this->obtenerDatosFiltrados($tipo, $periodo, $estado);

        // Generar nombre de archivo
        $nombreArchivo = 'reporte_' . $tipo . '_' . Carbon::now()->format('Ymd_His') . '.csv';

        // Crear contenido CSV
        $csv = $this->generarCSV($tipo, $datos);

        // Retornar como descarga
        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$nombreArchivo}\"",
        ]);
    }

    /**
     * Generar contenido CSV
     */
    private function generarCSV($tipo, $datos)
    {
        $csv = '';

        if ($tipo === 'examenes' && !empty($datos)) {
            $csv .= "Usuario,Examen,Estado,Porcentaje,Puntaje,Fecha\n";
            foreach ($datos as $dato) {
                $csv .= "{$dato['usuario']},{$dato['examen']},{$dato['estado']},{$dato['porcentaje']}%,{$dato['puntaje']},{$dato['fecha']}\n";
            }
        } elseif ($tipo === 'encuestas' && !empty($datos)) {
            $csv .= "Usuario,Encuesta,Fecha\n";
            foreach ($datos as $dato) {
                $csv .= "{$dato['usuario']},{$dato['encuesta']},{$dato['fecha']}\n";
            }
        } elseif ($tipo === 'usuarios' && !empty($datos)) {
            $csv .= "Nombre,Email,Rol,Área,Fecha\n";
            foreach ($datos as $dato) {
                $csv .= "{$dato['nombre']},{$dato['email']},{$dato['rol']},{$dato['area']},{$dato['fecha']}\n";
            }
        }

        return $csv;
    }
}
