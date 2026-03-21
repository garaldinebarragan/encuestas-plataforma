<div class="container-fluid py-4">

    {{-- ========== ENCABEZADO ========== --}}
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
        <h1 class="h2">Dashboard</h1>
    </div>

    {{-- ========================================================
         VISTA: ADMINISTRADOR
    ======================================================== --}}
    @role('Administrador')
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-secondary">ENCUESTAS ACTIVAS</h6>
                        <h3>{{ $encuestasActivas }}</h3>
                        <p class="text-muted mb-0">Encuestas activas en el sistema</p>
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
                        <h6 class="text-warning">EXÁMENES COMPLETADOS</h6>
                        <h3>{{ $examenesCompletados }}</h3>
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
                        <h3>{{ $usuariosTotal }}</h3>
                        <p class="text-muted mb-0">Usuarios en el sistema</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-dark">RESPUESTAS TOTALES</h6>
                        <h3>{{ $respuestasTotal }}</h3>
                        <p class="text-muted mb-0">Respuestas recibidas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-danger">PROMEDIO CALIFICACIONES</h6>
                        <h3>{{ number_format($promedioCalificaciones, 2) }}%</h3>
                        <p class="text-muted mb-0">Promedio general</p>
                    </div>
                </div>
            </div>
        </div>
    @endrole

    {{-- ========================================================
         VISTA: COORDINADOR
    ======================================================== --}}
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
                        <h6 class="text-info">EXÁMENES ASIGNADOS</h6>
                        <h3>{{ $examenesTotal }}</h3>
                        <p class="text-muted mb-0">Exámenes disponibles para ti</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-warning">EXÁMENES COMPLETADOS</h6>
                        <h3>{{ $examenesCompletados }}</h3>
                        <p class="text-muted mb-0">Exámenes finalizados</p>
                    </div>
                </div>
            </div>
        </div>
    @endrole

    {{-- ========================================================
         GRÁFICAS (Administrador y Coordinador)
    ======================================================== --}}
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

        @if ($ultimasRespuestas->count() > 0)
            <div class="row mb-4">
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

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const respuestasPorDia = @json($respuestasPorDia ?? []);
            const resultadosPorDia = @json($resultadosPorDia ?? []);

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
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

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
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
        </script>
    @endhasanyrole

    {{-- ========================================================
         VISTA: CANDIDATO / USUARIO  (datos 100% personales)
    ======================================================== --}}
    @hasanyrole('Candidato|Usuario')
        <div class="alert alert-info border-0 shadow-sm">
            <i class="fas fa-user-circle me-2"></i>
            <strong>Bienvenido/a</strong> — Aquí puedes ver el progreso personal de tus evaluaciones.
        </div>

        {{-- Sección: Exámenes personales --}}
        <h5 class="text-muted mb-3 mt-2">
            <i class="fas fa-file-alt me-1"></i> Mis Exámenes
        </h5>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-primary">EXÁMENES DISPONIBLES</h6>
                        <h3>{{ $misExamenesTotal }}</h3>
                        <p class="text-muted mb-0">Exámenes asignados a ti</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-success">EXÁMENES RESPONDIDOS</h6>
                        <h3>{{ $misExamenesRespondidos }}</h3>
                        <p class="text-muted mb-0">Exámenes que has completado</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-warning">TASA DE FINALIZACIÓN</h6>
                        <h3>{{ $miTasaFinalizacion }}%</h3>
                        <p class="text-muted mb-0">Respondidos vs disponibles</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-danger">MI PROMEDIO</h6>
                        <h3>{{ number_format($miPromedioCalificaciones, 2) }}%</h3>
                        <p class="text-muted mb-0">Promedio de tus exámenes</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sección: Encuestas personales --}}
        <h5 class="text-muted mb-3">
            <i class="fas fa-poll me-1"></i> Mis Encuestas
        </h5>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-info">ENCUESTAS DISPONIBLES</h6>
                        <h3>{{ $misEncuestasTotal }}</h3>
                        <p class="text-muted mb-0">Encuestas activas para ti</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-secondary">ENCUESTAS RESPONDIDAS</h6>
                        <h3>{{ $misEncuestasRespondidas }}</h3>
                        <p class="text-muted mb-0">Encuestas que has completado</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabla: Últimos exámenes respondidos --}}
        @if (isset($misUltimosResultados) && $misUltimosResultados->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light border-0">
                            <h5 class="mb-0">Mis Últimos Exámenes Respondidos</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Examen</th>
                                            <th>Calificación</th>
                                            <th>Fecha</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($misUltimosResultados as $resultado)
                                            <tr>
                                                <td>{{ $resultado->examen->titulo ?? 'N/A' }}</td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $resultado->calificacion >= 70 ? 'success' : 'danger' }}">
                                                        {{ number_format($resultado->calificacion, 2) }}%
                                                    </span>
                                                </td>
                                                <td>{{ $resultado->created_at->format('d/m/Y H:i') }}</td>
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
    @endhasanyrole

</div>
