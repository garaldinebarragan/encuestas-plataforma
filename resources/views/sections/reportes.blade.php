{{-- resources/views/sections/reportes.blade.php --}}
<div class="container-fluid py-4">
    <!-- ===========================
         SECCIÓN DE REPORTES Y ESTADÍSTICAS
    ============================ -->
    <div class="section section-a active">
        <h3 class="mb-4"><i class="fas fa-chart-bar me-2"></i> Reportes y Estadísticas</h3>

        <!-- ======= TARJETAS DE ESTADÍSTICAS GENERALES ======= -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0 stat-card">
                    <div class="card-body">
                        <h6 class="text-secondary">EXÁMENES REALIZADOS</h6>
                        <h3 class="stat-number" id="statExamenes">{{ $statExamenes ?? 0 }}</h3>
                        <p class="text-muted mb-0">Total de intentos</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 stat-card">
                    <div class="card-body">
                        <h6 class="text-success">PROMEDIO CALIFICACIONES</h6>
                        <h3 class="stat-number" id="statPromedio">
                            {{ $statPromedio ?? 0 }}{{ $tipo === 'examenes' ? '%' : '' }}</h3>
                        @php
                            $promedioNumero = floatval($statPromedio ?? 0);
                        @endphp
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-success" id="barraPromedio"
                                style="width: {{ min(100, $promedioNumero) }}%"></div>
                        </div>
                        <p class="text-muted mt-1">Calificación promedio</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 stat-card">
                    <div class="card-body">
                        <h6 class="text-warning">TASA DE APROBACIÓN</h6>
                        <h3 class="stat-number" id="statAprobacion">
                            {{ $statAprobacion ?? 0 }}{{ in_array($tipo, ['examenes', 'encuestas']) ? '%' : '' }}</h3>
                        @php
                            $aprobacionNumero = floatval($statAprobacion ?? 0);
                        @endphp
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-warning" id="barraAprobacion"
                                style="width: {{ min(100, $aprobacionNumero) }}%"></div>
                        </div>
                        <p class="text-muted mt-1">Porcentaje de aprobados</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 stat-card">
                    <div class="card-body">
                        <h6 class="text-info">USUARIOS REGISTRADOS</h6>
                        <h3 class="stat-number" id="statUsuarios">{{ $statUsuarios ?? 0 }}</h3>
                        @php
                            $usuariosValor = $statUsuarios ?? 0;
                            $porcentajeUsuarios = $usuariosValor > 0 ? min(100, ($usuariosValor / 100) * 100) : 0;
                        @endphp
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-info" id="barraUsuarios"
                                style="width: {{ $porcentajeUsuarios }}%"></div>
                        </div>
                        <p class="text-muted mt-1">Usuarios registrados</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======= FILTROS ======= -->
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0"><i class="fas fa-filter me-2"></i>Filtros</h5>
                <button class="btn btn-sm btn-outline-primary" onclick="limpiarFiltros()">
                    <i class="fas fa-undo me-1"></i> Limpiar filtros
                </button>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Tipo de Reporte</label>
                        <select class="form-select" id="filtroTipo">
                            <option value="examenes" {{ ($tipo ?? 'examenes') == 'examenes' ? 'selected' : '' }}>
                                Exámenes</option>
                            <option value="encuestas" {{ ($tipo ?? '') == 'encuestas' ? 'selected' : '' }}>Encuestas
                            </option>
                            <option value="usuarios" {{ ($tipo ?? '') == 'usuarios' ? 'selected' : '' }}>Usuarios
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Período</label>
                        <select class="form-select" id="filtroPeriodo">
                            <option value="hoy" {{ ($periodo ?? '') == 'hoy' ? 'selected' : '' }}>Hoy</option>
                            <option value="semana" {{ ($periodo ?? '') == 'semana' ? 'selected' : '' }}>Esta Semana
                            </option>
                            <option value="mes" {{ ($periodo ?? 'mes') == 'mes' ? 'selected' : '' }}>Este Mes
                            </option>
                            <option value="trimestre" {{ ($periodo ?? '') == 'trimestre' ? 'selected' : '' }}>Este
                                Trimestre</option>
                            <option value="año" {{ ($periodo ?? '') == 'año' ? 'selected' : '' }}>Este Año</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" id="filtroEstado">
                            <option value="">Todos los estados</option>
                            <option value="completado" {{ ($estado ?? '') == 'completado' ? 'selected' : '' }}>
                                Completado</option>
                            <option value="en_progreso" {{ ($estado ?? '') == 'en_progreso' ? 'selected' : '' }}>En
                                Progreso</option>
                            <option value="abandonado" {{ ($estado ?? '') == 'abandonado' ? 'selected' : '' }}>
                                Abandonado</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" class="btn btn-primary w-100" onclick="aplicarFiltros()">
                            <i class="fas fa-filter me-1"></i> Aplicar Filtros
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======= GRÁFICAS ======= -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Tendencia de Resultados</h5>
                    </div>
                    <div class="card-body">
                        <div style="position: relative; height: 300px; width: 100%;">
                            <canvas id="graficaTendencia"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Distribución por Estado</h5>
                    </div>
                    <div class="card-body">
                        <div style="position: relative; height: 300px; width: 100%;">
                            <canvas id="graficaPastel"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======= BOTONES DE EXPORTACIÓN ======= -->
        <div class="mb-3 d-flex justify-content-end gap-2">
            <button class="btn btn-success" onclick="exportarExcel()">
                <i class="fas fa-file-excel me-1"></i> Exportar Excel
            </button>
            <button class="btn btn-danger" onclick="exportarPDF()">
                <i class="fas fa-file-pdf me-1"></i> Exportar PDF
            </button>
            <button class="btn btn-secondary" onclick="imprimirReporte()">
                <i class="fas fa-print me-1"></i> Imprimir
            </button>
        </div>

        <!-- ======= TABLA DE RESULTADOS ======= -->
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0" id="tituloTabla">
                    <i class="fas fa-file-alt me-2"></i>Resultados de Exámenes
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="tablaReportes">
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
                            @forelse($datosFiltrados ?? [] as $dato)
                                <tr>
                                    <td>{{ $dato['usuario'] ?? 'N/A' }}</td>
                                    <td>{{ $dato['examen'] ?? 'N/A' }}</td>
                                    <td><span
                                            class="badge bg-{{ $dato['estado'] == 'completado' ? 'success' : ($dato['estado'] == 'en_progreso' ? 'warning' : 'danger') }}">{{ $dato['estado'] ?? 'N/A' }}</span>
                                    </td>
                                    <td>{{ $dato['porcentaje'] ?? 0 }}%</td>
                                    <td>{{ $dato['puntaje'] ?? '0/0' }}</td>
                                    <td>{{ $dato['fecha'] ?? 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No hay datos disponibles</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PARA VER DETALLE DE RESULTADO -->
<div class="modal fade" id="modalDetalleResultado" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-alt me-2"></i>Detalle del Resultado
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalDetalleResultadoBody">
                <!-- Contenido dinámico -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 10px;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }
</style>

<script>
    console.log('Script de reportes cargado');
    window.APP_BASE_URL = '/encuestas/public';


    let graficaTendencia = null;
    let graficaPastel = null;

    const datosIniciales = {
        graficaTendencia: @json($graficaTendencia ?? null),
        estadosData: @json($estadosData ?? null)
    };

    // ── Cargar Chart.js y arrancar ──────────────────────────
    function cargarChartJS(callback) {
        if (typeof Chart !== 'undefined') {
            callback();
            return;
        }
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
        script.onload = () => setTimeout(callback, 50); // pequeño delay para seguridad
        script.onerror = () => console.error('Error al cargar Chart.js');
        document.head.appendChild(script);
    }

    cargarChartJS(() => inicializarGraficas(datosIniciales));


    function inicializarGraficas(datos) {
        const canvasTendencia = document.getElementById('graficaTendencia');
        const canvasPastel = document.getElementById('graficaPastel');

        if (!canvasTendencia || !canvasPastel) {
            console.error('Canvas no encontrado, reintentando...');
            setTimeout(() => inicializarGraficas(datos), 200);
            return;
        }

        const tendencia = datos.graficaTendencia || {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
            completados: [12, 19, 15, 17, 14, 13],
            promedios: [65, 70, 68, 72, 75, 73]
        };
        const estados = datos.estadosData || {
            completados: 70,
            progreso: 20,
            abandonados: 10
        };

        if (graficaTendencia) graficaTendencia.destroy();
        if (graficaPastel) graficaPastel.destroy();

        graficaTendencia = new Chart(canvasTendencia.getContext('2d'), {
            type: 'line',
            data: {
                labels: tendencia.labels,
                datasets: [{
                    label: 'Exámenes Completados',
                    data: tendencia.completados,
                    borderColor: 'rgb(75,192,192)',
                    backgroundColor: 'rgba(75,192,192,0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Promedio de Calificaciones',
                    data: tendencia.promedios,
                    borderColor: 'rgb(255,159,64)',
                    backgroundColor: 'rgba(255,159,64,0.1)',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Cantidad'
                        }
                    },
                    y1: {
                        type: 'linear',
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Porcentaje'
                        },
                        min: 0,
                        max: 100,
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });

        graficaPastel = new Chart(canvasPastel.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Completados', 'En Progreso', 'Abandonados'],
                datasets: [{
                    data: [estados.completados, estados.progreso, estados.abandonados],
                    backgroundColor: ['rgba(40,167,69,0.8)', 'rgba(255,193,7,0.8)',
                        'rgba(220,53,69,0.8)'
                    ],
                    borderColor: ['rgb(40,167,69)', 'rgb(255,193,7)', 'rgb(220,53,69)'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: ctx => {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                return `${ctx.label}: ${ctx.raw} (${Math.round((ctx.raw/total)*100)}%)`;
                            }
                        }
                    }
                }
            }
        });

        console.log('Gráficas inicializadas correctamente');
    }

    function aplicarFiltros() {
        const tipo = document.getElementById('filtroTipo').value;
        const periodo = document.getElementById('filtroPeriodo').value;
        const estado = document.getElementById('filtroEstado').value;

        // Mostrar carga
        const tbody = document.querySelector('#tablaReportes tbody');
        tbody.innerHTML =
            '<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Cargando datos...</td></tr>';

        fetch(`/encuestas/public/menu/sections/reportes-ajax?tipo=${tipo}&periodo=${periodo}&estado=${estado}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error en la respuesta: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                console.log('Datos recibidos:', data);

                // Obtener el tipo actual de reporte
                const tipo = document.getElementById('filtroTipo').value;

                // Función para formatear valores según el tipo
                const formatearPromedio = (valor) => {
                    return tipo === 'examenes' ? (valor || 0) + '%' : (valor || 0);
                };
                const formatearAprobacion = (valor) => {
                    return (tipo === 'examenes' || tipo === 'encuestas') ? (valor || 0) + '%' : (valor || 0);
                };

                // 1. Actualizar tarjetas de estadísticas
                document.getElementById('statExamenes').textContent = data.statExamenes || 0;
                document.getElementById('statPromedio').textContent = formatearPromedio(data.statPromedio);
                document.getElementById('statAprobacion').textContent = formatearAprobacion(data.statAprobacion);
                document.getElementById('statUsuarios').textContent = data.statUsuarios || 0;

                // 2. Actualizar barras de progreso
                actualizarBarrasProgreso(data, tipo);

                // 3. Actualizar título de la tabla
                const tituloMap = {
                    'examenes': 'Resultados de Exámenes',
                    'encuestas': 'Respuestas de Encuestas',
                    'usuarios': 'Usuarios Registrados'
                };
                document.getElementById('tituloTabla').innerHTML =
                    `<i class="fas fa-file-alt me-2"></i>${tituloMap[tipo]}`;

                // 4. Actualizar tabla según el tipo
                actualizarTabla(tipo, data.datosFiltrados || []);

                // 5. Actualizar gráficas con los nuevos datos
                actualizarGraficas(data);
            })
            .catch(error => {
                console.error('Error:', error);
                tbody.innerHTML =
                    '<tr><td colspan="6" class="text-center text-danger">Error al cargar los datos</td></tr>';
            });
    }

    function actualizarGraficas(data) {
        console.log('Actualizando gráficas. tendencia:', graficaTendencia, 'pastel:', graficaPastel);

        if (!graficaTendencia || !graficaPastel) {
            console.warn('Gráficas aún no listas, reinicializando...');
            inicializarGraficas(data);
            return;
        }

        if (data.graficaTendencia) {
            graficaTendencia.data.labels = data.graficaTendencia.labels || [];
            graficaTendencia.data.datasets[0].data = data.graficaTendencia.completados || [];
            graficaTendencia.data.datasets[1].data = data.graficaTendencia.promedios || [];
            graficaTendencia.update();
        }

        if (data.estadosData) {
            graficaPastel.data.datasets[0].data = [
                data.estadosData.completados || 0,
                data.estadosData.progreso || 0,
                data.estadosData.abandonados || 0
            ];
            graficaPastel.update();
        }
    }

    function actualizarBarrasProgreso(data, tipo) {
        const promedioNumero = parseFloat(data.statPromedio) || 0;
        const aprobacionNumero = parseFloat(data.statAprobacion) || 0;
        const usuariosValor = parseInt(data.statUsuarios) || 0;

        // Para usuarios, mostrar el valor directamente en la barra
        const porcentajeUsuarios = tipo === 'usuarios' ?
            Math.min(100, usuariosValor) :
            (tipo === 'examenes' || tipo === 'encuestas' ? Math.min(100, usuariosValor) : 0);

        // Para examenes y encuestas, las barras representan porcentajes (0-100)
        // Para usuarios, la barra muestra una escala relativa
        document.getElementById('barraPromedio').style.width = Math.min(100, promedioNumero) + '%';
        document.getElementById('barraAprobacion').style.width = Math.min(100, aprobacionNumero) + '%';
        document.getElementById('barraUsuarios').style.width = porcentajeUsuarios + '%';
    }

    function actualizarTabla(tipo, datos) {
        const thead = document.querySelector('#tablaReportes thead tr');
        const tbody = document.querySelector('#tablaReportes tbody');

        if (tipo === 'examenes') {
            thead.innerHTML = `
                <th>Usuario</th>
                <th>Examen</th>
                <th>Estado</th>
                <th>Porcentaje</th>
                <th>Puntaje</th>
                <th>Fecha</th>
            `;

            if (datos.length > 0) {
                tbody.innerHTML = datos.map(d => `
                    <tr>
                        <td>${d.usuario || 'N/A'}</td>
                        <td>${d.examen || 'N/A'}</td>
                        <td><span class="badge bg-${getEstadoColor(d.estado)}">${d.estado || 'N/A'}</span></td>
                        <td>${d.porcentaje || 0}%</td>
                        <td>${d.puntaje || '0/0'}</td>
                        <td>${d.fecha || 'N/A'}</td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">No hay datos disponibles</td></tr>';
            }

        } else if (tipo === 'encuestas') {
            thead.innerHTML = `
                <th>Usuario</th>
                <th>Encuesta</th>
                <th>Fecha</th>
            `;

            if (datos.length > 0) {
                tbody.innerHTML = datos.map(d => `
                    <tr>
                        <td>${d.usuario || 'N/A'}</td>
                        <td>${d.encuesta || 'N/A'}</td>
                        <td>${d.fecha || 'N/A'}</td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">No hay datos disponibles</td></tr>';
            }

        } else if (tipo === 'usuarios') {
            thead.innerHTML = `
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Área</th>
                <th>Fecha</th>
            `;

            if (datos.length > 0) {
                tbody.innerHTML = datos.map(d => `
                    <tr>
                        <td>${d.nombre || 'N/A'}</td>
                        <td>${d.email || 'N/A'}</td>
                        <td><span class="badge bg-primary">${d.rol || 'N/A'}</span></td>
                        <td>${d.area || 'N/A'}</td>
                        <td>${d.fecha || 'N/A'}</td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No hay datos disponibles</td></tr>';
            }
        }
    }

    function getEstadoColor(estado) {
        const colores = {
            'completado': 'success',
            'en_progreso': 'warning',
            'abandonado': 'danger'
        };
        return colores[estado] || 'secondary';
    }

    function limpiarFiltros() {
        document.getElementById('filtroTipo').value = 'examenes';
        document.getElementById('filtroPeriodo').value = 'mes';
        document.getElementById('filtroEstado').value = '';
        aplicarFiltros();
    }

    function exportarPDF() {
        const tipo = document.getElementById('filtroTipo').value;
        const periodo = document.getElementById('filtroPeriodo').value;
        const estado = document.getElementById('filtroEstado').value;
        const base = window.APP_BASE_URL || '';
        window.location.href = `${base}/reportes/exportar/pdf?tipo=${tipo}&periodo=${periodo}&estado=${estado}`;
    }

    function exportarExcel() {
        const tipo = document.getElementById('filtroTipo').value;
        const periodo = document.getElementById('filtroPeriodo').value;
        const estado = document.getElementById('filtroEstado').value;
        const base = window.APP_BASE_URL || '';
        window.location.href = `${base}/reportes/exportar/excel?tipo=${tipo}&periodo=${periodo}&estado=${estado}`;
    }

    function imprimirReporte() {
        window.print();
    }
</script>
