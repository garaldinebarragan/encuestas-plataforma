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

        // Obtener estadísticas específicas según el tipo
        $statsEspecificas = $this->obtenerStatsEspecificas($tipo, $periodo);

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
            'estadosData' => $estadosData,
            'statsEspecificas' => $statsEspecificas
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

        // Obtener estadísticas específicas según el tipo
        $statsEspecificas = $this->obtenerStatsEspecificas($tipo, $periodo);

        // Obtener datos filtrados
        $datosFiltrados = $this->obtenerDatosFiltrados($tipo, $periodo, $estado);

        // Obtener datos de gráficas
        $graficaTendencia = $this->obtenerGraficaTendencia($tipo, $periodo);
        $estadosData = $this->obtenerEstadosData($tipo, $periodo);

        return response()->json(array_merge($stats, [
            'datosFiltrados' => $datosFiltrados,
            'graficaTendencia' => $graficaTendencia,
            'estadosData' => $estadosData,
            'statsEspecificas' => $statsEspecificas
        ]));
    }

    /**
     * Obtener estadísticas específicas según el tipo de reporte
     */
    private function obtenerStatsEspecificas($tipo, $periodo)
    {
        $fechaInicio = $this->obtenerFechaInicio($periodo);

        switch ($tipo) {
            case 'examenes':
                return $this->obtenerStatsEspecificasExamenes($fechaInicio);
            case 'encuestas':
                return $this->obtenerStatsEspecificasEncuestas($fechaInicio);
            case 'usuarios':
                return $this->obtenerStatsEspecificasUsuarios($fechaInicio);
            default:
                return [];
        }
    }

    /**
     * Obtener estadísticas específicas de exámenes
     */
    private function obtenerStatsEspecificasExamenes($fechaInicio)
    {
        $queryBase = ResultadoExamen::query();
        if ($fechaInicio) {
            $queryBase->where('created_at', '>=', $fechaInicio);
        }

        $aprobados = (clone $queryBase)->where('aprobado', true)->count();
        $reprobados = (clone $queryBase)->where('aprobado', false)->count();

        // Tiempo promedio
        $tiempoPromedio = (clone $queryBase)->avg('tiempo_utilizado');
        $tiempoFormateado = 'N/A';
        if ($tiempoPromedio) {
            $minutos = floor($tiempoPromedio / 60);
            $segundos = $tiempoPromedio % 60;
            $tiempoFormateado = sprintf('%d:%02d', $minutos, $segundos);
        }

        // Mejor examen (el de mayor promedio)
        $mejorExamen = 'N/A';
        $examenesConResultados = Examen::whereHas('resultados', function ($q) use ($fechaInicio) {
            if ($fechaInicio) {
                $q->where('created_at', '>=', $fechaInicio);
            }
        })->withCount(['resultados' => function ($q) use ($fechaInicio) {
            if ($fechaInicio) {
                $q->where('created_at', '>=', $fechaInicio);
            }
        }])->get();

        if ($examenesConResultados->isNotEmpty()) {
            $examenConMasIntentos = $examenesConResultados->sortByDesc('resultados_count')->first();
            $mejorExamen = $examenConMasIntentos->titulo ?? 'N/A';
        }

        // Promedio por área
        $resultados = ResultadoExamen::with(['usuario', 'examen'])
            ->whereHas('usuario', function ($q) {
                $q->whereNotNull('area');
            });
        if ($fechaInicio) {
            $resultados->where('created_at', '>=', $fechaInicio);
        }
        $resultados = $resultados->get();

        $porArea = [];
        foreach ($resultados as $resultado) {
            $area = $resultado->usuario->area ?? 'Sin área';
            if (!isset($porArea[$area])) {
                $porArea[$area] = ['total' => 0, 'porcentaje_sum' => 0];
            }
            $porArea[$area]['total']++;
            $porArea[$area]['porcentaje_sum'] += ($resultado->porcentaje ?? 0);
        }

        $promediosPorArea = [];
        foreach ($porArea as $area => $datos) {
            $promediosPorArea[$area] = $datos['total'] > 0 ? round($datos['porcentaje_sum'] / $datos['total'], 1) : 0;
        }

        return [
            'aprobados' => $aprobados,
            'reprobados' => $reprobados,
            'tiempoPromedio' => $tiempoFormateado,
            'mejorExamen' => $mejorExamen,
            'topAreas' => $promediosPorArea
        ];
    }

    /**
     * Obtener estadísticas específicas de encuestas
     */
    private function obtenerStatsEspecificasEncuestas($fechaInicio)
    {
        $queryBase = Respuesta::query();
        if ($fechaInicio) {
            $queryBase->where('created_at', '>=', $fechaInicio);
        }

        $totalRespuestas = (clone $queryBase)->count();
        $totalEncuestas = Encuesta::count();
        $usuarios = Usuario::count();

        // Tasa de respuesta
        $tasaRespuesta = $usuarios > 0 ? round(($totalRespuestas / $usuarios) * 100, 1) : 0;

        // Encuestas respondidas por clasificación
        $clasificaciones = [];
        $respuestas = Respuesta::with('encuesta')
            ->whereHas('encuesta', function ($q) {
                $q->whereNotNull('clasificacion');
            });
        if ($fechaInicio) {
            $respuestas->where('created_at', '>=', $fechaInicio);
        }
        $respuestas = $respuestas->get();

        foreach ($respuestas as $respuesta) {
            $clasif = $respuesta->encuesta->clasificacion ?? 'otra';
            $clasificaciones[$clasif] = ($clasificaciones[$clasif] ?? 0) + 1;
        }

        // Más respondida
        $masRespondida = 'N/A';
        $encuestasConRespuestas = Encuesta::whereHas('respuestas', function ($q) use ($fechaInicio) {
            if ($fechaInicio) {
                $q->where('created_at', '>=', $fechaInicio);
            }
        })->withCount(['respuestas' => function ($q) use ($fechaInicio) {
            if ($fechaInicio) {
                $q->where('created_at', '>=', $fechaInicio);
            }
        }])->get();

        if ($encuestasConRespuestas->isNotEmpty()) {
            $encuestaMasRespondida = $encuestasConRespuestas->sortByDesc('respuestas_count')->first();
            $masRespondida = $encuestaMasRespondida->titulo ?? 'N/A';
        }

        // Encuestas anónimas
        $anonimas = Encuesta::where('anonima', true)->count();

        // Total de preguntas respondidas
        $totalPreguntas = \App\Models\RespuestaDetalle::whereHas('respuesta', function ($q) use ($fechaInicio) {
            if ($fechaInicio) {
                $q->where('created_at', '>=', $fechaInicio);
            }
        })->count();

        return [
            'totalEncuestas' => $totalEncuestas,
            'tasaRespuesta' => $tasaRespuesta,
            'clasificaciones' => $clasificaciones,
            'masRespondida' => $masRespondida,
            'anonimas' => $anonimas,
            'totalPreguntas' => $totalPreguntas
        ];
    }

    /**
     * Obtener estadísticas específicas de usuarios
     */
    private function obtenerStatsEspecificasUsuarios($fechaInicio)
    {
        $queryBase = Usuario::query();
        if ($fechaInicio) {
            $queryBase->where('created_at', '>=', $fechaInicio);
        }

        $activos = (clone $queryBase)->where('estado', 'activo')->count();

        // Nuevos este mes
        $nuevosEsteMes = Usuario::where('created_at', '>=', Carbon::now()->startOfMonth())->count();

        // Por rol
        $porRol = Usuario::select('rol')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('rol')
            ->pluck('total', 'rol')
            ->toArray();

        // Por área
        $porArea = Usuario::select('area')
            ->selectRaw('COUNT(*) as total')
            ->whereNotNull('area')
            ->groupBy('area')
            ->pluck('total', 'area')
            ->toArray();

        return [
            'activos' => $activos,
            'nuevosEsteMes' => $nuevosEsteMes,
            'porRol' => $porRol,
            'porArea' => $porArea
        ];
    }

    /**
     * Obtener datos para la gráfica de tendencia
     */
    private function obtenerGraficaTendencia($tipo, $periodo)
    {
        $fechaInicio = $this->obtenerFechaInicio($periodo);

        // Obtener los últimos 6 meses para las etiquetas
        $labels = [];
        $dataset1 = [];
        $dataset2 = [];

        for ($i = 5; $i >= 0; $i--) {
            $mes = Carbon::now()->subMonths($i);
            $labels[] = $mes->format('M');

            // Obtener datos del mes
            $inicioMes = $mes->copy()->startOfMonth();
            $finMes = $mes->copy()->endOfMonth();

            if ($tipo === 'examenes') {
                $count = ResultadoExamen::whereBetween('created_at', [$inicioMes, $finMes])->count();
                $avg = ResultadoExamen::whereBetween('created_at', [$inicioMes, $finMes])->avg('porcentaje') ?? 0;
                $dataset1[] = $count;
                $dataset2[] = round($avg, 1);
            } elseif ($tipo === 'encuestas') {
                $count = Respuesta::whereBetween('created_at', [$inicioMes, $finMes])->count();
                $dataset1[] = $count;
                // Para encuestas: promedio de preguntas respondidas por survey
                $avgPreguntas = \App\Models\RespuestaDetalle::whereHas('respuesta', function ($q) use ($inicioMes, $finMes) {
                    $q->whereBetween('created_at', [$inicioMes, $finMes]);
                })->count() / max($count, 1);
                $dataset2[] = round($avgPreguntas, 1);
            } else {
                // Para usuarios: nuevos usuarios y usuarios activos
                $nuevos = Usuario::whereBetween('created_at', [$inicioMes, $finMes])->count();
                $activos = Usuario::whereBetween('created_at', [$inicioMes, $finMes])
                    ->where('estado', 'activo')
                    ->count();
                $dataset1[] = $nuevos;
                $dataset2[] = $activos;
            }
        }

        // Configurar etiquetas según el tipo
        $label1 = '';
        $label2 = '';
        if ($tipo === 'examenes') {
            $label1 = 'Exámenes Completados';
            $label2 = 'Promedio Calificaciones';
        } elseif ($tipo === 'encuestas') {
            $label1 = 'Respuestas Recibidas';
            $label2 = 'Promedio Preguntas';
        } else {
            $label1 = 'Nuevos Usuarios';
            $label2 = 'Usuarios Activos';
        }

        return [
            'labels' => $labels,
            'dataset1' => $dataset1,
            'dataset2' => $dataset2,
            'label1' => $label1,
            'label2' => $label2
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

            return [
                'tipo' => 'estados',
                'titulo' => 'Distribución por Estado',
                'labels' => ['Completados', 'En Progreso', 'Abandonados'],
                'data' => [$completados, $progreso, $abandonados],
                'colores' => [
                    'rgba(40,167,69,0.8)',
                    'rgba(255,193,7,0.8)',
                    'rgba(220,53,69,0.8)'
                ]
            ];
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

            return [
                'tipo' => 'estados',
                'titulo' => 'Estado de Respuestas',
                'labels' => ['Completadas', 'Pendientes', 'Abandonadas'],
                'data' => [$completados, $progreso, $abandonados],
                'colores' => [
                    'rgba(40,167,69,0.8)',
                    'rgba(255,193,7,0.8)',
                    'rgba(220,53,69,0.8)'
                ]
            ];
        } else {
            // Para usuarios: distribución por rol
            $usuariosPorRol = Usuario::select('rol')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('rol')
                ->pluck('total', 'rol')
                ->toArray();

            $labels = array_keys($usuariosPorRol);
            $data = array_values($usuariosPorRol);

            // Colores para roles
            $coloresRoles = [
                'admin' => 'rgba(220,53,69,0.8)',
                'coordinador' => 'rgba(255,193,7,0.8)',
                'empleado' => 'rgba(67,97,238,0.8)',
                'usuario' => 'rgba(23,162,184,0.8)',
                'default' => 'rgba(108,117,125,0.8)'
            ];

            $colores = array_map(function ($rol) use ($coloresRoles) {
                $rolLower = strtolower($rol);
                return $coloresRoles[$rolLower] ?? $coloresRoles['default'];
            }, $labels);

            // Si no hay datos
            if (empty($labels)) {
                $labels = ['Admin', 'Coordinador', 'Empleado'];
                $data = [5, 10, 20];
                $colores = [
                    'rgba(220,53,69,0.8)',
                    'rgba(255,193,7,0.8)',
                    'rgba(67,97,238,0.8)'
                ];
            }

            return [
                'tipo' => 'roles',
                'titulo' => 'Distribución por Rol',
                'labels' => $labels,
                'data' => $data,
                'colores' => $colores
            ];
        }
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
            'statUsuarios' => $usuarios,
            // Etiquetas para las tarjetas
            'label1' => 'EXÁMENES REALIZADOS',
            'label2' => 'PROMEDIO CALIFICACIONES',
            'label3' => 'TASA DE APROBACIÓN',
            'label4' => 'USUARIOS REGISTRADOS'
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
            'statPromedio' => $encuestasCompletas,
            'statAprobacion' => $tasaParticipacion,
            'statUsuarios' => $usuarios,
            // Etiquetas para las tarjetas
            'label1' => 'ENCUESTAS RESPONDIDAS',
            'label2' => 'ENCUESTAS ACTIVAS',
            'label3' => 'TASA DE PARTICIPACIÓN',
            'label4' => 'USUARIOS REGISTRADOS'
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
            'statUsuarios' => $totalUsuarios,
            // Etiquetas para las tarjetas
            'label1' => 'USUARIOS TOTALES',
            'label2' => 'USUARIOS ACTIVOS',
            'label3' => 'USUARIOS INACTIVOS',
            'label4' => 'USUARIOS REGISTRADOS'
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
