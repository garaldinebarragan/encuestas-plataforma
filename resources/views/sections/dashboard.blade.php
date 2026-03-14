<div class="container-fluid py-4">
    <style>
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .chart-container {
                height: 250px;
            }

            .card-body {
                padding: 1rem !important;
            }
        }

        @media (min-width: 1200px) {
            .chart-container {
                height: 400px;
            }
        }

        canvas {
            max-height: 100%;
        }
    </style>

    <!-- Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
        <h1 class="h2">Dashboard</h1>
    </div>

    {{-- ========== SECCIÓN ADMINISTRADOR ========== --}}
    @role('Administrador')
        <!-- Tarjetas de estadísticas -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-secondary">ENCUESTAS ACTIVAS</h6>
                        <h3 id="encuestasActivas">{{ $encuestasActivas }}</h3>
                        <p class="text-muted mb-0">Encuestas activas en el sistema</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-success">TOTAL ENCUESTAS</h6>
                        <h3 id="encuestasTotal">{{ $encuestasTotal }}</h3>
                        <p class="text-muted mb-0">Total de encuestas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-info">EXÁMENES TOTALES</h6>
                        <h3 id="examenesTotal">{{ $examenesTotal }}</h3>
                        <p class="text-muted mb-0">Exámenes disponibles</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-warning">EXÁMENES COMPLETADOS</h6>
                        <h3 id="examenesCompletados">{{ $examenesCompletados }}</h3>
                        <p class="text-muted mb-0">Exámenes finalizados</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-secondary">USUARIOS REGISTRADOS</h6>
                        <h3 id="usuariosTotal">{{ $usuariosTotal }}</h3>
                        <p class="text-muted mb-0">Usuarios en el sistema</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-dark">RESPUESTAS TOTALES</h6>
                        <h3 id="respuestasTotal">{{ $respuestasTotal }}</h3>
                        <p class="text-muted mb-0">Respuestas recibidas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-danger">PROMEDIO CALIFICACIONES</h6>
                        <h3 id="promedioCalificaciones">{{ number_format($promedioCalificaciones, 2) }}%</h3>
                        <p class="text-muted mb-0">Promedio general</p>
                    </div>
                </div>
            </div>
        </div>
    @endrole

    {{-- ========== SECCIÓN COORDINADOR ========== --}}
    @role('Coordinador')
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-primary">ENCUESTAS ACTIVAS</h6>
                        <h3>{{ $encuestasActivas }}</h3>
                        <p class="text-muted mb-0">Encuestas activas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-success">TOTAL ENCUESTAS</h6>
                        <h3>{{ $encuestasTotal }}</h3>
                        <p class="text-muted mb-0">Total de encuestas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-info">EXÁMENES TOTALES</h6>
                        <h3>{{ $examenesTotal }}</h3>
                        <p class="text-muted mb-0">Exámenes disponibles</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-warning">RESPUESTAS</h6>
                        <h3>{{ $respuestasTotal }}</h3>
                        <p class="text-muted mb-0">Respuestas recibidas</p>
                    </div>
                </div>
            </div>
        </div>
    @endrole

    {{-- ========== SECCIÓN USUARIO ========== --}}
    @role('Usuario')
        <div class="alert alert-info">
            <i class="fas fa-user"></i> Bienvenido, {{ auth()->user()->nombre }}. Aquí tienes un resumen de tu actividad.
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-primary">EXÁMENES ASIGNADOS</h6>
                        <h3>{{ $examenesTotal }}</h3>
                        <p class="text-muted mb-0">Exámenes disponibles para ti</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-success">EXÁMENES COMPLETADOS</h6>
                        <h3>{{ $examenesCompletados }}</h3>
                        <p class="text-muted mb-0">Exámenes que has terminado</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-info">PROMEDIO CALIFICACIONES</h6>
                        <h3>{{ number_format($promedioCalificaciones, 2) }}%</h3>
                        <p class="text-muted mb-0">Tu promedio general</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-warning">TASA DE FINALIZACIÓN</h6>
                        <h3>{{ $tasaFinalizacion }}%</h3>
                        <p class="text-muted mb-0">Porcentaje de exámenes completados</p>
                    </div>
                </div>
            </div>
        </div>
    @endrole

    {{-- ========== SECCIÓN CANDIDATO ========== --}}
    @role('Candidato')
        <div class="alert alert-warning">
            <i class="fas fa-user-graduate"></i> Panel de candidato: sigue el progreso de tus evaluaciones.
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-primary">EXÁMENES TOTALES</h6>
                        <h3>{{ $examenesTotal }}</h3>
                        <p class="text-muted mb-0">Exámenes disponibles</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-success">EXÁMENES COMPLETADOS</h6>
                        <h3>{{ $examenesCompletados }}</h3>
                        <p class="text-muted mb-0">Exámenes finalizados</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-info">PROMEDIO CALIFICACIONES</h6>
                        <h3>{{ number_format($promedioCalificaciones, 2) }}%</h3>
                        <p class="text-muted mb-0">Tu promedio general</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-warning">TASA DE FINALIZACIÓN</h6>
                        <h3>{{ $tasaFinalizacion }}%</h3>
                        <p class="text-muted mb-0">Porcentaje de exámenes completados</p>
                    </div>
                </div>
            </div>
        </div>
    @endrole

    {{-- ========== GRÁFICOS (solo admin y coordinador) ========== --}}
    @hasanyrole('Administrador|Coordinador')
        @if (!empty($encuestasPorEstado) && count($encuestasPorEstado) > 0)
            <div class="row mb-4">
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light border-0">
                            <h5 class="mb-0"><i class="fas fa-chart-line me-1"></i>Encuestas por Estado</h5>

                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="chartEncuestas"></canvas>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light border-0">
                            <h5 class="mb-0">Exámenes por Estado</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="chartExamenes"></canvas>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endhasanyrole

    {{-- ========== ÚLTIMAS RESPUESTAS ========== --}}
    @if ($ultimasRespuestas->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light border-0">
                        <h5 class="mb-0">Últimas Respuestas Recibidas</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Encuesta</th>
                                        <th>Fecha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ultimasRespuestas as $respuesta)
                                        <tr>
                                            <td>
                                                @can('ver usuarios')
                                                    <strong>{{ $respuesta->usuario->nombre ?? 'Anónimo' }}</strong>
                                                @else
                                                    <small>Usuario #{{ $respuesta->user_id }}</small>
                                                @endcan
                                            </td>
                                            <td>{{ $respuesta->encuesta->titulo ?? 'N/A' }}</td>
                                            <td>{{ $respuesta->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
{{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> --}}

<script>
    // Datos desde PHP a JS
    const encuestasPorEstado = @json($encuestasPorEstado ?? []);
    const examensPorEstado = @json($examensPorEstado ?? []);

    if (Object.keys(encuestasPorEstado).length > 0) {
        new Chart(document.getElementById('chartEncuestas'), {
            type: 'line',
            data: {
                labels: Object.keys(encuestasPorEstado),
                datasets: [{
                    label: 'Encuestas por Estado',
                    data: Object.values(encuestasPorEstado),
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                },
                animation: {
                    duration: 1500
                }
            }

        });

    }

    if (Object.keys(examensPorEstado).length > 0) {
        new Chart(document.getElementById('chartExamenes'), {
            type: 'bar',
            data: {
                labels: Object.keys(examensPorEstado),
                datasets: [{
                    label: 'Cantidad de Exámenes',
                    data: Object.values(examensPorEstado),
                    backgroundColor: ['#0dcaf0', '#198754', '#dc3545'],
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                },
                animation: {
                    duration: 1000
                }
            }
        });

    }
</script>
