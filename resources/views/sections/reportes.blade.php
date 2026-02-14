<!-- SECCIÓN DE REPORTES -->
<div class="container-fluid py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-8">
            <h1 class="page-title"><i class="fas fa-chart-bar me-2"></i>Reportes y Estadísticas</h1>
            <p class="text-muted">Análisis detallado de exámenes, encuestas y desempeño de usuarios</p>
        </div>
        <div class="col-4 text-end">
            <span class="fw-bold text-primary">Usuario: {{ $usuario->name ?? 'Invitado' }}</span>
        </div>
    </div>

    <!-- FILTROS -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Filtros</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tipo de Reporte</label>
                    <select class="form-select" id="tipoReporte" onchange="cambiarReporte()">
                        <option value="examenes">Exámenes</option>
                        <option value="encuestas">Encuestas</option>
                        <option value="usuarios">Usuarios</option>
                        <option value="intentos">Intentos de Examen</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Período</label>
                    <select class="form-select" id="periodo">
                        <option value="hoy">Hoy</option>
                        <option value="semana">Esta Semana</option>
                        <option value="mes">Este Mes</option>
                        <option value="trimestre">Este Trimestre</option>
                        <option value="año">Este Año</option>
                        <option value="custom">Personalizado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select class="form-select" id="estado">
                        <option value="">Todos</option>
                        <option value="completado">Completado</option>
                        <option value="en_progreso">En Progreso</option>
                        <option value="abandonado">Abandonado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button class="btn btn-primary w-100" onclick="generarReporte()">
                        <i class="fas fa-sync-alt me-1"></i>Generar Reporte
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ESTADÍSTICAS GENERALES -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Exámenes Realizados</p>
                            <h3 class="stat-number" id="statExamenes">156</h3>
                        </div>
                        <i class="fas fa-file-alt stat-icon text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Promedio de Calificación</p>
                            <h3 class="stat-number" id="statPromedio">78.5%</h3>
                        </div>
                        <i class="fas fa-star stat-icon text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Tasa de Aprobación</p>
                            <h3 class="stat-number" id="statAprobacion">82%</h3>
                        </div>
                        <i class="fas fa-check-circle stat-icon text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Usuarios Activos</p>
                            <h3 class="stat-number" id="statUsuarios">42</h3>
                        </div>
                        <i class="fas fa-users stat-icon text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- GRÁFICOS -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Distribución de Calificaciones</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartCalificaciones"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Exámenes por Estado</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartEstado"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Tendencia Mensual</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartTendencia"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Top 5 Mejores Desempeños</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Juan Pérez</span>
                            <span class="badge bg-success">95.5%</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>María García</span>
                            <span class="badge bg-success">94.0%</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Carlos López</span>
                            <span class="badge bg-success">92.3%</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Ana Martínez</span>
                            <span class="badge bg-success">91.8%</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Roberto Sánchez</span>
                            <span class="badge bg-success">90.5%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLA DE REPORTES DETALLADOS -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Detalle de Resultados</h5>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportarPDF()">
                    <i class="fas fa-file-pdf me-1"></i>PDF
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportarExcel()">
                    <i class="fas fa-file-excel me-1"></i>Excel
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="imprimirReporte()">
                    <i class="fas fa-print me-1"></i>Imprimir
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Examen/Encuesta</th>
                            <th>Fecha</th>
                            <th>Puntaje</th>
                            <th>Porcentaje</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tableResultados">
                        <tr>
                            <td>#001</td>
                            <td>Juan Pérez</td>
                            <td>Matemáticas Básicas</td>
                            <td>2026-02-05</td>
                            <td>38/40</td>
                            <td><span class="badge bg-success">95%</span></td>
                            <td><span class="badge bg-success">Completado</span></td>
                            <td>
                                <button class="btn btn-sm btn-info" title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-primary" title="Descargar">
                                    <i class="fas fa-download"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>#002</td>
                            <td>María García</td>
                            <td>Historia del Mundo</td>
                            <td>2026-02-04</td>
                            <td>35/40</td>
                            <td><span class="badge bg-success">88%</span></td>
                            <td><span class="badge bg-success">Completado</span></td>
                            <td>
                                <button class="btn btn-sm btn-info" title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-primary" title="Descargar">
                                    <i class="fas fa-download"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>#003</td>
                            <td>Carlos López</td>
                            <td>Encuesta de Satisfacción</td>
                            <td>2026-02-03</td>
                            <td>N/A</td>
                            <td><span class="badge bg-secondary">N/A</span></td>
                            <td><span class="badge bg-success">Completado</span></td>
                            <td>
                                <button class="btn btn-sm btn-info" title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-primary" title="Descargar">
                                    <i class="fas fa-download"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>#004</td>
                            <td>Ana Martínez</td>
                            <td>Física Aplicada</td>
                            <td>2026-02-02</td>
                            <td>32/40</td>
                            <td><span class="badge bg-warning">80%</span></td>
                            <td><span class="badge bg-success">Completado</span></td>
                            <td>
                                <button class="btn btn-sm btn-info" title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-primary" title="Descargar">
                                    <i class="fas fa-download"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>#005</td>
                            <td>Roberto Sánchez</td>
                            <td>Química General</td>
                            <td>2026-02-01</td>
                            <td>28/40</td>
                            <td><span class="badge bg-danger">70%</span></td>
                            <td><span class="badge bg-warning">En Progreso</span></td>
                            <td>
                                <button class="btn btn-sm btn-info" title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-primary" title="Descargar">
                                    <i class="fas fa-download"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Paginación -->
            <nav aria-label="Page navigation" class="mt-3">
                <ul class="pagination">
                    <li class="page-item"><a class="page-link" href="#">Anterior</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">Siguiente</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<style>
    .stat-card {
        border: none;
        border-top: 4px solid #007bff;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    .stat-number {
        font-size: 1.75rem;
        font-weight: bold;
        color: #333;
    }

    .stat-icon {
        font-size: 2rem;
        opacity: 0.5;
    }

    .page-title {
        font-weight: 600;
        color: #333;
    }

    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
    // Inicializar gráficos
    let chartCalificaciones, chartEstado, chartTendencia;

    function inicializarGraficos() {
        // Gráfico de Calificaciones (Histograma)
        const ctxCalif = document.getElementById('chartCalificaciones').getContext('2d');
        chartCalificaciones = new Chart(ctxCalif, {
            type: 'bar',
            data: {
                labels: ['60-70%', '70-80%', '80-90%', '90-100%'],
                datasets: [{
                    label: 'Cantidad de Resultados',
                    data: [12, 35, 78, 45],
                    backgroundColor: [
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(76, 175, 80, 0.8)',
                        'rgba(33, 150, 243, 0.8)',
                        'rgba(76, 175, 80, 0.9)'
                    ],
                    borderColor: [
                        'rgba(255, 193, 7, 1)',
                        'rgba(76, 175, 80, 1)',
                        'rgba(33, 150, 243, 1)',
                        'rgba(76, 175, 80, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Gráfico de Estado (Pie)
        const ctxEstado = document.getElementById('chartEstado').getContext('2d');
        chartEstado = new Chart(ctxEstado, {
            type: 'doughnut',
            data: {
                labels: ['Completado', 'En Progreso', 'Abandonado'],
                datasets: [{
                    data: [128, 22, 6],
                    backgroundColor: [
                        'rgba(76, 175, 80, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(244, 67, 54, 0.8)'
                    ],
                    borderColor: [
                        'rgba(76, 175, 80, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(244, 67, 54, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Gráfico de Tendencia (Línea)
        const ctxTendencia = document.getElementById('chartTendencia').getContext('2d');
        chartTendencia = new Chart(ctxTendencia, {
            type: 'line',
            data: {
                labels: ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4', 'Sem 5'],
                datasets: [{
                    label: 'Promedio de Calificaciones',
                    data: [72, 75, 78, 81, 78.5],
                    borderColor: 'rgba(33, 150, 243, 1)',
                    backgroundColor: 'rgba(33, 150, 243, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: 'rgba(33, 150, 243, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 0,
                        max: 100
                    }
                }
            }
        });
    }

    function cambiarReporte() {
        const tipo = document.getElementById('tipoReporte').value;
        console.log('Cambiar a reporte de:', tipo);
    }

    function generarReporte() {
        console.log('Generando reporte...');
    }

    function exportarPDF() {
        console.log('Exportando a PDF...');
        alert('Funcionalidad de exportación PDF (en desarrollo)');
    }

    function exportarExcel() {
        console.log('Exportando a Excel...');
        alert('Funcionalidad de exportación Excel (en desarrollo)');
    }

    function imprimirReporte() {
        window.print();
    }

    // Inicializar cuando el DOM esté listo
    document.addEventListener('DOMContentLoaded', function() {
        inicializarGraficos();
    });
</script>