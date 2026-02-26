<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 12px;
        }

        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 22px;
        }

        .header .meta {
            color: #666;
            font-size: 10px;
            margin-top: 6px;
        }

        .badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }

        .badge-success {
            background: #1cc88a;
            color: white;
        }

        .badge-warning {
            background: #f6c23e;
            color: white;
        }

        .badge-danger {
            background: #e74a3b;
            color: white;
        }

        .badge-info {
            background: #36b9cc;
            color: white;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #858796;
            border-top: 1px solid #e3e6f0;
            padding-top: 12px;
        }

        th {
            background: #f8f9fc;
            color: #4e73df;
            font-size: 11px;
            padding: 9px 10px;
            text-align: left;
            border-bottom: 2px solid #e3e6f0;
        }

        td {
            font-size: 11px;
            padding: 8px 10px;
            border-bottom: 1px solid #f0f0f0;
        }

        /* Estilos para barras verticales */
        .chart-vertical {
            display: table;
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .chart-row {
            display: table-row;
        }

        .chart-cell {
            display: table-cell;
            text-align: center;
            vertical-align: bottom;
            padding: 0 2px;
        }

        .bar-container {
            height: 150px;
            /* altura fija para el área de la gráfica */
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
        }

        .bar {
            width: 30px;
            background-color: #4e73df;
            border-radius: 4px 4px 0 0;
            transition: height 0.3s;
            min-height: 2px;
        }

        .bar-label {
            font-size: 9px;
            font-weight: bold;
            margin-top: 5px;
            color: #555;
        }

        .bar-value {
            font-size: 8px;
            color: #333;
            margin-bottom: 2px;
        }

        /* Estilos para gráfica de líneas */
        .line-chart {
            display: table;
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            position: relative;
        }

        .line-row {
            display: table-row;
        }

        .line-cell {
            display: table-cell;
            text-align: center;
            vertical-align: bottom;
            position: relative;
        }

        .line-point {
            width: 8px;
            height: 8px;
            background-color: #1cc88a;
            border-radius: 50%;
            margin: 0 auto 2px;
            border: 2px solid white;
            box-shadow: 0 0 0 1px #1cc88a;
            z-index: 2;
            position: relative;
        }

        .line-connector {
            position: absolute;
            height: 2px;
            background-color: #1cc88a;
            top: 4px;
            /* ajustado para conectar centros de los puntos */
            left: 50%;
            width: 100%;
            z-index: 1;
        }

        .line-value {
            font-size: 9px;
            font-weight: bold;
            color: #1cc88a;
            margin-bottom: 2px;
        }

        .line-label {
            font-size: 9px;
            color: #555;
            margin-top: 5px;
        }

        .stack-bar {
            display: flex;
            height: 28px;
            border-radius: 4px;
            overflow: hidden;
            margin: 10px 0;
        }

        .stack-segment {
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 10px;
            font-weight: bold;
            height: 100%;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>{{ $titulo }}</h1>
        <div class="meta">Período: <strong>{{ $periodo }}</strong> &nbsp;|&nbsp; Generado: {{ $fecha }}
        </div>
    </div>

    <!-- Tarjetas de resumen -->
    <table width="100%" cellpadding="10" cellspacing="6" style="margin-bottom:18px;">
        <tr>
            <td width="25%" style="background:#4e73df; border-radius:6px; text-align:center; padding:14px;">
                <div style="font-size:9px; color:#c8d6f8; text-transform:uppercase;">Exámenes Realizados</div>
                <div style="font-size:24px; font-weight:bold; color:white;">
                    {{ number_format($stats['statExamenes'] ?? 0) }}</div>
                <div style="font-size:9px; color:#c8d6f8; margin-top:3px;">Total de intentos</div>
            </td>
            <td width="25%" style="background:#1cc88a; border-radius:6px; text-align:center; padding:14px;">
                <div style="font-size:9px; color:#c8f5e4; text-transform:uppercase;">Promedio</div>
                <div style="font-size:24px; font-weight:bold; color:white;">{{ $stats['statPromedio'] ?? '0%' }}</div>
                <div style="font-size:9px; color:#c8f5e4; margin-top:3px;">Calificación promedio</div>
            </td>
            <td width="25%" style="background:#f6c23e; border-radius:6px; text-align:center; padding:14px;">
                <div style="font-size:9px; color:#fef3cd; text-transform:uppercase;">Tasa de Éxito</div>
                <div style="font-size:24px; font-weight:bold; color:white;">{{ $stats['statAprobacion'] ?? '0%' }}</div>
                <div style="font-size:9px; color:#fef3cd; margin-top:3px;">Porcentaje aprobados</div>
            </td>
            <td width="25%" style="background:#36b9cc; border-radius:6px; text-align:center; padding:14px;">
                <div style="font-size:9px; color:#c8eef5; text-transform:uppercase;">Usuarios</div>
                <div style="font-size:24px; font-weight:bold; color:white;">
                    {{ number_format($stats['statUsuarios'] ?? 0) }}</div>
                <div style="font-size:9px; color:#c8eef5; margin-top:3px;">Registrados</div>
            </td>
        </tr>
    </table>

    @php
        // Datos para gráficas
        $completados = $estadosData['completados'] ?? 0;
        $progreso = $estadosData['progreso'] ?? 0;
        $abandonados = $estadosData['abandonados'] ?? 0;
        $total = max(1, $completados + $progreso + $abandonados);
        $pctC = round(($completados / $total) * 100);
        $pctP = round(($progreso / $total) * 100);
        $pctA = 100 - $pctC - $pctP;

        $labels = $graficaTendencia['labels'] ?? ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'];
        $barData = $graficaTendencia['completados'] ?? [0, 0, 0, 0, 0, 0];
        $lineData = $graficaTendencia['promedios'] ?? [0, 0, 0, 0, 0, 0];
        $n = max(count($barData), count($lineData), 1);
        $labels = array_slice(array_pad($labels, $n, ''), 0, $n);
        $barData = array_pad($barData, $n, 0);
        $lineData = array_pad($lineData, $n, 0);
        $maxB = max(max($barData), 1);
        $maxL = max(max($lineData), 1);
        $colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#fd7e14', '#6f42c1'];
    @endphp

    <!-- GRÁFICA 1: BARRAS VERTICALES - EXÁMENES POR MES -->
    <div
        style="background:#4e73df; padding:8px 12px; font-weight:bold; font-size:12px; color:white; border-radius:6px 6px 0 0;">
        EXÁMENES POR MES (barras verticales)
    </div>
    <div
        style="border:1px solid #dee2e6; border-top:none; background:white; padding:15px; margin-bottom:15px; border-radius:0 0 6px 6px;">
        <div class="chart-vertical">
            <div class="chart-row">
                @foreach ($barData as $i => $val)
                    @php
                        $pct = ($val / $maxB) * 100;
                        $color = $colors[$i % count($colors)];
                    @endphp
                    <div class="chart-cell">
                        <div class="bar-container">
                            <div class="bar-value">{{ $val }}</div>
                            <div class="bar"
                                style="height: {{ $pct }}%; background-color: {{ $color }};"></div>
                            <div class="bar-label">{{ $labels[$i] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- GRÁFICA 2: LÍNEAS - PROMEDIO DE CALIFICACIONES POR MES -->
    <div
        style="background:#1cc88a; padding:8px 12px; font-weight:bold; font-size:12px; color:white; border-radius:6px 6px 0 0;">
        PROMEDIO DE CALIFICACIONES POR MES (gráfico de líneas)
    </div>
    <div
        style="border:1px solid #dee2e6; border-top:none; background:white; padding:15px; margin-bottom:15px; border-radius:0 0 6px 6px;">
        <div class="line-chart">
            <div class="line-row">
                @foreach ($lineData as $i => $val)
                    @php
                        $pct = ($val / $maxL) * 100;
                        // La altura de la línea se simula con la posición del punto
                        // Usaremos un contenedor con altura fija para alinear los puntos
                    @endphp
                    <div class="line-cell">
                        <div
                            style="height: 120px; display: flex; flex-direction: column; justify-content: flex-end; align-items: center;">
                            <div class="line-value">{{ $val }}%</div>
                            <div style="position: relative; width: 100%; display: flex; justify-content: center;">
                                <div class="line-point" style="margin-bottom: {{ $pct }}px;"></div>
                                @if ($i < count($lineData) - 1)
                                    @php
                                        $nextPct = ($lineData[$i + 1] / $maxL) * 100;
                                        $diff = $nextPct - $pct;
                                        $angle = atan2($diff, 100); // aproximado
                                    @endphp
                                    <!-- Conexión entre puntos: usaremos un borde superior rotado? Es complejo. Mejor omitimos líneas y solo mostramos puntos. -->
                                @endif
                            </div>
                            <div class="line-label">{{ $labels[$i] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <!-- Nota: Las líneas de conexión requieren SVG o cálculos complejos. Por simplicidad, se muestran solo puntos. Si deseas líneas, considera usar una imagen o SVG básico, pero Dompdf tiene soporte limitado. -->
        <p style="font-size:9px; color:#999; text-align:center; margin-top:5px;">* Los puntos representan el promedio de
            cada mes.</p>
    </div>

    <!-- DISTRIBUCIÓN DE ESTADOS (horizontal) -->
    <div
        style="background:#6f42c1; padding:8px 12px; font-weight:bold; font-size:12px; color:white; border-radius:6px 6px 0 0;">
        DISTRIBUCIÓN DE ESTADOS
    </div>
    <div
        style="border:1px solid #dee2e6; border-top:none; background:white; padding:15px; margin-bottom:15px; border-radius:0 0 6px 6px;">

        <!-- Barra apilada horizontal -->
        <div style="font-size:10px; color:#666; margin-bottom:6px; font-weight:bold;">Distribución visual (total:
            {{ $total }})</div>
        <div class="stack-bar">
            @if ($pctC > 0)
                <div class="stack-segment" style="width: {{ $pctC }}%; background-color: #1cc88a;">
                    {{ $pctC }}%
                </div>
            @endif
            @if ($pctP > 0)
                <div class="stack-segment" style="width: {{ $pctP }}%; background-color: #f6c23e;">
                    {{ $pctP }}%
                </div>
            @endif
            @if ($pctA > 0)
                <div class="stack-segment" style="width: {{ $pctA }}%; background-color: #e74a3b;">
                    {{ $pctA }}%
                </div>
            @endif
        </div>

        <!-- Tarjetas de estados -->
        <table width="100%" cellpadding="8" cellspacing="6">
            <tr>
                <td width="33%" style="background:#1cc88a; border-radius:6px; text-align:center; padding:12px;">
                    <div style="font-size:26px; font-weight:bold; color:white;">{{ $completados }}</div>
                    <div style="font-size:10px; color:white;">Completados</div>
                    <div style="font-size:14px; font-weight:bold; color:white;">{{ $pctC }}%</div>
                </td>
                <td width="33%" style="background:#f6c23e; border-radius:6px; text-align:center; padding:12px;">
                    <div style="font-size:26px; font-weight:bold; color:white;">{{ $progreso }}</div>
                    <div style="font-size:10px; color:white;">En Progreso</div>
                    <div style="font-size:14px; font-weight:bold; color:white;">{{ $pctP }}%</div>
                </td>
                <td width="33%" style="background:#e74a3b; border-radius:6px; text-align:center; padding:12px;">
                    <div style="font-size:26px; font-weight:bold; color:white;">{{ $abandonados }}</div>
                    <div style="font-size:10px; color:white;">Abandonados</div>
                    <div style="font-size:14px; font-weight:bold; color:white;">{{ $pctA }}%</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- TABLA DE DETALLE -->
    <div
        style="background:#4e73df; padding:10px 14px; font-weight:bold; font-size:13px; color:white; border-radius:6px 6px 0 0;">
        {{ $tipo === 'examenes' ? 'DETALLE DE EXÁMENES' : ($tipo === 'encuestas' ? 'RESPUESTAS DE ENCUESTAS' : 'USUARIOS REGISTRADOS') }}
    </div>
    <div style="border:1px solid #e3e6f0; border-top:none; border-radius:0 0 6px 6px;">
        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
            @if ($tipo === 'examenes')
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Examen</th>
                        <th>Estado</th>
                        <th>Porcentaje</th>
                        <th>Puntaje</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($datos as $dato)
                        <tr>
                            <td>{{ $dato['usuario'] ?? 'N/A' }}</td>
                            <td>{{ $dato['examen'] ?? 'N/A' }}</td>
                            <td>
                                @if (($dato['estado'] ?? '') === 'completado')
                                    <span class="badge badge-success">Completado</span>
                                @elseif(($dato['estado'] ?? '') === 'en_progreso')
                                    <span class="badge badge-warning">En Progreso</span>
                                @else
                                    <span class="badge badge-danger">Abandonado</span>
                                @endif
                            </td>
                            <td>{{ $dato['porcentaje'] ?? 0 }}%</td>
                            <td>{{ $dato['puntaje'] ?? '0/0' }}</td>
                            <td>{{ $dato['fecha'] ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:20px;">Sin datos</td>
                        </tr>
                    @endforelse
                </tbody>
            @elseif($tipo === 'encuestas')
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Encuesta</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($datos as $dato)
                        <tr>
                            <td>{{ $dato['usuario'] ?? 'N/A' }}</td>
                            <td>{{ $dato['encuesta'] ?? 'N/A' }}</td>
                            <td>{{ $dato['fecha'] ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center; padding:20px;">Sin datos</td>
                        </tr>
                    @endforelse
                </tbody>
            @elseif($tipo === 'usuarios')
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Área</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($datos as $dato)
                        <tr>
                            <td>{{ $dato['nombre'] ?? 'N/A' }}</td>
                            <td>{{ $dato['email'] ?? 'N/A' }}</td>
                            <td><span class="badge badge-info">{{ $dato['rol'] ?? 'usuario' }}</span></td>
                            <td>{{ $dato['area'] ?? 'N/A' }}</td>
                            <td>{{ $dato['fecha'] ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:20px;">Sin datos</td>
                        </tr>
                    @endforelse
                </tbody>
            @endif
        </table>
    </div>

    <div class="footer">Sistema de Encuestas y Exámenes — Reporte generado el {{ $fecha }}</div>

</body>

</html>
