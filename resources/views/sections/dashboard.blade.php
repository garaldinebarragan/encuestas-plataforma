<div class="container-fluid py-4">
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
                        // Gráfica de respuestas por día (línea)
                        if (fechasRespuestas.length > 0) {
                        new Chart(document.getElementById('chartRespuestasPorDia'), {
                        type: 'line',
                        data: {
                        labels: fechasRespuestas,
                        datasets: [{
                        label: 'Respuestas',
                        data: datosRespuestas,
                        fill: false,
                        borderColor: '#0d6efd',
                        backgroundColor: '#0d6efd',
                        tension: 0.3,
                        pointRadius: 5,
                        pointBackgroundColor: '#0d6efd',
                        pointBorderColor: '#fff',
                        }]
                        },
                        options: {
                        responsive: true,
                        plugins: {
                        legend: {
                        display: true
                        }
                        },
                        scales: {
                        y: {
                        beginAtZero: true,
                        stepSize: 1
                        }
                        }
                        }
                        });
                        }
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
                                // Gráfica de resultados de exámenes por día (línea)
                                if (fechasResultados.length > 0) {
                                new Chart(document.getElementById('chartResultadosPorDia'), {
                                type: 'line',
                                data: {
                                labels: fechasResultados,
                                datasets: [{
                                label: 'Resultados de Examen',
                                data: datosResultados,
                                fill: false,
                                borderColor: '#198754',
                                backgroundColor: '#198754',
                                tension: 0.3,
                                pointRadius: 5,
                                pointBackgroundColor: '#198754',
                                pointBorderColor: '#fff',
                                }]
                                },
                                options: {
                                responsive: true,
                                plugins: {
                                legend: {
                                display: true
                                }
                                },
                                scales: {
                                y: {
                                beginAtZero: true,
                                stepSize: 1
                                }
                                }
                                }
                                });
                                }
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

            {{-- ========== GRÁFICAS ÚLTIMOS 10 DÍAS (solo admin y coordinador) ========== --}}
            @hasanyrole('Administrador|Coordinador')
                <div class="row mb-4">
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-light border-0">
                                <h5 class="mb-0">Respuestas por Día (Últimos 10 días)</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="chartRespuestasPorDia" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-light border-0">
                                <h5 class="mb-0">Resultados de Examen por Día (Últimos 10 días)</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="chartResultadosPorDia" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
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

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Datos desde PHP a JS
            const respuestasPorDia = @json($respuestasPorDia ?? []);
            const resultadosPorDia = @json($resultadosPorDia ?? []);

            // Formatear fechas para mostrar solo día/mes
            const fechasRespuestas = Object.keys(respuestasPorDia).map(f => {
                const d = new Date(f);
                return d.toLocaleDateString('es-MX', {
                    day: '2-digit',
                    month: '2-digit'
                });
            });
            const datosRespuestas = Object.values(respuestasPorDia);

            const fechasResultados = Object.keys(resultadosPorDia).map(f => {
                const d = new Date(f);
                return d.toLocaleDateString('es-MX', {
                    day: '2-digit',
                    month: '2-digit'
                });
            });
            const datosResultados = Object.values(resultadosPorDia);

            // Gráfica de respuestas por día (línea)
            if (fechasRespuestas.length > 0) {
                new Chart(document.getElementById('chartRespuestasPorDia'), {
                    type: 'line',
                    data: {
                        labels: fechasRespuestas,
                        datasets: [{
                            label: 'Respuestas',
                            data: datosRespuestas,
                            fill: false,
                            borderColor: '#0d6efd',
                            backgroundColor: '#0d6efd',
                            tension: 0.3,
                            pointRadius: 5,
                            pointBackgroundColor: '#0d6efd',
                            pointBorderColor: '#fff',
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: true
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                stepSize: 1
                            }
                        }
                    }
                });
            }

            // Gráfica de resultados de exámenes por día (línea)
            if (fechasResultados.length > 0) {
                new Chart(document.getElementById('chartResultadosPorDia'), {
                    type: 'line',
                    data: {
                        labels: fechasResultados,
                        datasets: [{
                            label: 'Resultados de Examen',
                            data: datosResultados,
                            fill: false,
                            borderColor: '#198754',
                            backgroundColor: '#198754',
                            tension: 0.3,
                            pointRadius: 5,
                            pointBackgroundColor: '#198754',
                            pointBorderColor: '#fff',
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: true
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                stepSize: 1
                            }
                        }
                    }
                });
            }
        </script>
