<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
        <h1 class="h2">📊 Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button class="btn btn-outline-secondary" onclick="location.reload()">
                <i class="fas fa-sync-alt"></i> Actualizar
            </button>
        </div>
    </div>

    <!-- Tarjetas de Estadísticas -->
    <div class="row mb-4">
        <!-- Encuestas Activas -->
        <div class="col-md-3 mb-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted mb-2">Encuestas Activas</p>
                            <h3 class="mb-0">{{ $encuestasActivas }}</h3>
                            <small class="text-success">de {{ $encuestasTotal }} total</small>
                        </div>
                        <div style="font-size: 2.5rem; color: #0d6efd;">
                            <i class="fas fa-check-square"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Exámenes Completados -->
        <div class="col-md-3 mb-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted mb-2">Exámenes Completados</p>
                            <h3 class="mb-0">{{ $examenesCompletados }}</h3>
                            <small class="text-info">de {{ $examenesTotal }} total</small>
                        </div>
                        <div style="font-size: 2.5rem; color: #198754;">
                            <i class="fas fa-file-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Usuarios -->
        <div class="col-md-3 mb-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted mb-2">Usuarios Registrados</p>
                            <h3 class="mb-0">{{ $usuariosTotal }}</h3>
                            <small class="text-warning">Activos en plataforma</small>
                        </div>
                        <div style="font-size: 2.5rem; color: #ffc107;">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Respuestas Recibidas -->
        <div class="col-md-3 mb-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted mb-2">Respuestas Recibidas</p>
                            <h3 class="mb-0">{{ $respuestasTotal }}</h3>
                            <small class="text-danger">Total en sistema</small>
                        </div>
                        <div style="font-size: 2.5rem; color: #dc3545;">
                            <i class="fas fa-comments"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fila de Información Adicional -->
    <div class="row mb-4">
        <!-- Promedio de Calificaciones -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-2">Promedio de Calificaciones</p>
                    <h2 class="text-primary mb-0">{{ number_format($promedioCalificaciones, 2) }}/100</h2>
                    <div class="progress mt-3" style="height: 5px;">
                        <div class="progress-bar bg-primary" style="width: 80%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tasa de Finalización -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-2">Tasa de Finalización</p>
                    <h2 class="text-success mb-0">{{ $tasaFinalizacion }}%</h2>
                    <div class="progress mt-3" style="height: 5px;">
                        <div class="progress-bar bg-success" style="width: 30%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Encuestas Pendientes -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-2">Encuestas Inactivas</p>
                    <h2 class="text-warning mb-0">{{ $encuestasTotal - $encuestasActivas }}</h2>
                    <small class="text-muted">Pendientes de publicar</small>
                </div>
            </div>
        </div>

        <!-- Exámenes Pendientes -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-2">Exámenes Pendientes</p>
                    <h2 class="text-danger mb-0">{{ $examenesTotal - $examenesCompletados }}</h2>
                    <small class="text-muted">Por completar</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="row mb-4">
        <!-- Gráfico de Encuestas por Estado -->
        <div class="col-lg-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0">Encuestas por Estado</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartEncuestas" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Gráfico de Exámenes por Estado -->
        <div class="col-lg-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0">Exámenes por Estado</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartExamenes" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Últimas Respuestas -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0">Últimas Respuestas Recibidas</h5>
                </div>
                <div class="card-body">
                    @if($ultimasRespuestas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Usuario</th>
                                    <th>Encuesta</th>
                                    <th>Pregunta</th>
                                    <th>Respuesta</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ultimasRespuestas as $respuesta)
                                @php
                                $primerDetalle = $respuesta->detalles->first();
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $respuesta->usuario->name ?? 'Anónimo' }}</strong>
                                    </td>
                                    <td>{{ $respuesta->encuesta->titulo ?? 'N/A' }}</td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $primerDetalle ? Str::limit($primerDetalle->pregunta->texto ?? 'N/A', 40) : 'N/A' }}
                                        </small>
                                    </td>
                                    <td>
                                        <small class="text-truncate d-inline-block" style="max-width: 150px;">
                                            @if($primerDetalle && is_array($primerDetalle->respuesta))
                                            {{ implode(', ', $primerDetalle->respuesta) }}
                                            @else
                                            {{ $primerDetalle ? Str::limit($primerDetalle->respuesta, 50) : 'N/A' }}
                                            @endif
                                        </small>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $respuesta->created_at->diffForHumans() }}
                                        </small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle"></i> No hay respuestas recibidas aún.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts para Charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Colores
    const colors = {
        primary: '#0d6efd',
        success: '#198754',
        danger: '#dc3545',
        warning: '#ffc107',
        info: '#0dcaf0',
        light: '#f8f9fa'
    };

    // Gráfico de Encuestas por Estado
    const ctxEncuestas = document.getElementById('chartEncuestas');
    const encuestasPorEstado = JSON.parse('<?php echo json_encode($encuestasPorEstado); ?>');

    if (ctxEncuestas) {
        new Chart(ctxEncuestas, {
            type: 'doughnut',
            data: {
                labels: Object.keys(encuestasPorEstado),
                datasets: [{
                    data: Object.values(encuestasPorEstado),
                    backgroundColor: [
                        colors.primary,
                        colors.success,
                        colors.warning,
                        colors.danger
                    ],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });
    }

    // Gráfico de Exámenes por Estado
    const ctxExamenes = document.getElementById('chartExamenes');
    const examensPorEstado = JSON.parse('<?php echo json_encode($examensPorEstado); ?>');

    if (ctxExamenes) {
        new Chart(ctxExamenes, {
            type: 'bar',
            data: {
                labels: Object.keys(examensPorEstado),
                datasets: [{
                    label: 'Cantidad de Exámenes',
                    data: Object.values(examensPorEstado),
                    backgroundColor: [
                        colors.info,
                        colors.success,
                        colors.danger
                    ],
                    borderRadius: 5,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            font: {
                                size: 12
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
</script>

<style>
    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .card-body {
        padding: 1.5rem;
    }

    .table-hover tbody tr:hover {
        background-color: #f5f5f5;
    }
</style>