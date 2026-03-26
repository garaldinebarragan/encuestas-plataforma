{{-- resources/views/sections/reportes.blade.php --}}
<div class="container-fluid py-4">
    <div class="section section-a active">
        <h3 class="mb-4"><i class="fas fa-chart-bar me-2"></i> Reportes y Estadísticas</h3>

        <!-- ======= TARJETAS DINÁMICAS (cambian según tipo) ======= -->
        <div class="row mb-4" id="tarjetasDinamicas">
            {{-- Se renderizan por JS al cargar --}}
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

        <!-- ======= DETALLE ESPECÍFICO POR TIPO ======= -->
        <div id="detalleEspecifico" class="mb-4"></div>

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
                                    <td>
                                        <span
                                            class="badge bg-{{ $dato['estado'] == 'completado' ? 'success' : ($dato['estado'] == 'en_progreso' ? 'warning' : 'danger') }}">
                                            {{ $dato['estado'] ?? 'N/A' }}
                                        </span>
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

<!-- MODAL DETALLE -->
<div class="modal fade" id="modalDetalleResultado" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-file-alt me-2"></i>Detalle del Resultado</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalDetalleResultadoBody"></div>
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
        estadosData: @json($estadosData ?? null),
        statExamenes: @json($statExamenes ?? 0),
        statPromedio: @json($statPromedio ?? 0),
        statAprobacion: @json($statAprobacion ?? 0),
        statUsuarios: @json($statUsuarios ?? 0),
        statsEspecificas: @json($statsEspecificas ?? []),
    };

    // ── Cargar Chart.js ─────────────────────────────────────
    function cargarChartJS(callback) {
        if (typeof Chart !== 'undefined') {
            callback();
            return;
        }
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
        script.onload = () => setTimeout(callback, 50);
        script.onerror = () => console.error('Error al cargar Chart.js');
        document.head.appendChild(script);
    }

    cargarChartJS(() => {
        // Al cargar: renderizar tarjetas iniciales y luego gráficas
        renderizarTarjetas('{{ $tipo ?? 'examenes' }}', datosIniciales);
        renderizarDetalleEspecifico('{{ $tipo ?? 'examenes' }}', datosIniciales);
        inicializarGraficas(datosIniciales);
    });

    // ── RENDERIZAR TARJETAS DINÁMICAS ────────────────────────
    function renderizarTarjetas(tipo, data) {
        const container = document.getElementById('tarjetasDinamicas');
        if (!container) return;

        let tarjetas = [];

        if (tipo === 'examenes') {
            const aprobados = data.statsEspecificas?.aprobados ?? 0;
            const reprobados = data.statsEspecificas?.reprobados ?? 0;
            const total = Math.max(aprobados + reprobados, 1);
            tarjetas = [{
                    id: 'statCard0',
                    label: 'EXÁMENES REALIZADOS',
                    valor: data.statExamenes ?? 0,
                    color: 'primary',
                    rgb: [67, 97, 238],
                    icono: 'fa-file-alt',
                    barra: null
                },
                {
                    id: 'statCard1',
                    label: 'APROBADOS',
                    valor: aprobados,
                    color: 'success',
                    rgb: [40, 167, 69],
                    icono: 'fa-check-circle',
                    barra: Math.round((aprobados / total) * 100)
                },
                {
                    id: 'statCard2',
                    label: 'REPROBADOS',
                    valor: reprobados,
                    color: 'danger',
                    rgb: [220, 53, 69],
                    icono: 'fa-times-circle',
                    barra: Math.round((reprobados / total) * 100)
                },
                {
                    id: 'statCard3',
                    label: 'TIEMPO PROMEDIO',
                    valor: data.statsEspecificas?.tiempoPromedio ?? 'N/A',
                    color: 'warning',
                    rgb: [255, 193, 7],
                    icono: 'fa-clock',
                    barra: null
                },
            ];
        } else if (tipo === 'encuestas') {
            tarjetas = [{
                    id: 'statCard0',
                    label: 'ENCUESTAS ACTIVAS',
                    valor: data.statsEspecificas?.totalEncuestas ?? 0,
                    color: 'info',
                    rgb: [23, 162, 184],
                    icono: 'fa-poll',
                    barra: null
                },
                {
                    id: 'statCard1',
                    label: 'TASA DE RESPUESTA',
                    valor: (data.statsEspecificas?.tasaRespuesta ?? 0) + '%',
                    color: 'primary',
                    rgb: [67, 97, 238],
                    icono: 'fa-reply-all',
                    barra: data.statsEspecificas?.tasaRespuesta ?? 0
                },
                {
                    id: 'statCard2',
                    label: 'TOTAL RESPUESTAS',
                    valor: data.statExamenes ?? 0,
                    color: 'success',
                    rgb: [40, 167, 69],
                    icono: 'fa-check-double',
                    barra: null
                },
                {
                    id: 'statCard3',
                    label: 'PREGUNTAS RESPONDIDAS',
                    valor: data.statsEspecificas?.totalPreguntas ?? 0,
                    color: 'warning',
                    rgb: [255, 193, 7],
                    icono: 'fa-question-circle',
                    barra: null
                },
            ];
        } else if (tipo === 'usuarios') {
            const activos = data.statsEspecificas?.activos ?? 0;
            const total = Math.max(data.statUsuarios ?? 1, 1);
            tarjetas = [{
                    id: 'statCard0',
                    label: 'USUARIOS REGISTRADOS',
                    valor: data.statUsuarios ?? 0,
                    color: 'primary',
                    rgb: [67, 97, 238],
                    icono: 'fa-users',
                    barra: null
                },
                {
                    id: 'statCard1',
                    label: 'USUARIOS ACTIVOS',
                    valor: activos,
                    color: 'success',
                    rgb: [40, 167, 69],
                    icono: 'fa-user-check',
                    barra: Math.round((activos / total) * 100)
                },
                {
                    id: 'statCard2',
                    label: 'NUEVOS ESTE MES',
                    valor: data.statsEspecificas?.nuevosEsteMes ?? 0,
                    color: 'info',
                    rgb: [23, 162, 184],
                    icono: 'fa-user-plus',
                    barra: null
                },
                {
                    id: 'statCard3',
                    label: 'ÁREAS REGISTRADAS',
                    valor: Object.keys(data.statsEspecificas?.porArea ?? {}).length,
                    color: 'warning',
                    rgb: [255, 193, 7],
                    icono: 'fa-building',
                    barra: null
                },
            ];
        }

        container.innerHTML = tarjetas.map(t => `
            <div class="col-md-3">
                <div class="card shadow-sm border-0 stat-card border-top border-${t.color} border-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-${t.color} small fw-bold mb-1">${t.label}</h6>
                                <h3 class="stat-number mb-0" id="${t.id}">${t.valor}</h3>
                            </div>
                            <div class="rounded-circle bg-${t.color} bg-opacity-10 p-2">
                                <i class="fas ${t.icono} text-${t.color} fa-lg"></i>
                            </div>
                        </div>
                        ${t.barra !== null
                            ? `<div class="progress mt-2" style="height:5px;">
                                   <div class="progress-bar bg-${t.color}" style="width:${t.barra}%"></div>
                               </div>`
                            : '<div style="height:13px;"></div>'
                        }
                        <p class="text-muted mb-0 mt-1" style="font-size:11px;">${obtenerSubtitulo(tipo, t.id)}</p>
                    </div>
                </div>
            </div>
        `).join('');
    }

    function obtenerSubtitulo(tipo, id) {
        const subs = {
            examenes: {
                statCard0: 'Total de intentos',
                statCard1: 'Tasa de aprobación',
                statCard2: 'Tasa de reprobación',
                statCard3: 'Por examen completado'
            },
            encuestas: {
                statCard0: 'Disponibles actualmente',
                statCard1: 'Usuarios que respondieron',
                statCard2: 'Respuestas registradas',
                statCard3: 'Total acumulado'
            },
            usuarios: {
                statCard0: 'En el sistema',
                statCard1: 'Activos este mes',
                statCard2: 'Registros recientes',
                statCard3: 'Departamentos con usuarios'
            },
        };
        return subs[tipo]?.[id] ?? '';
    }

    // ── RENDERIZAR DETALLE ESPECÍFICO ────────────────────────
    function renderizarDetalleEspecifico(tipo, data) {
        const container = document.getElementById('detalleEspecifico');
        if (!container) return;

        if (tipo === 'examenes') {
            const topAreas = data.statsEspecificas?.topAreas ?? {};
            const mejorExamen = data.statsEspecificas?.mejorExamen ?? 'N/A';
            const aprobados = data.statsEspecificas?.aprobados ?? 0;
            const reprobados = data.statsEspecificas?.reprobados ?? 0;
            const total = Math.max(aprobados + reprobados, 1);

            container.innerHTML = `
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Detalle de Exámenes</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h6 class="text-muted mb-3">Aprobados vs Reprobados</h6>
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-success me-2" style="width:90px">Aprobados</span>
                                <div class="flex-grow-1 progress" style="height:14px;">
                                    <div class="progress-bar bg-success" style="width:${Math.round((aprobados/total)*100)}%"></div>
                                </div>
                                <strong class="ms-2">${aprobados}</strong>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-danger me-2" style="width:90px">Reprobados</span>
                                <div class="flex-grow-1 progress" style="height:14px;">
                                    <div class="progress-bar bg-danger" style="width:${Math.round((reprobados/total)*100)}%"></div>
                                </div>
                                <strong class="ms-2">${reprobados}</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted mb-3">Indicadores Clave</h6>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span class="text-muted">Mejor examen</span>
                                <strong>${mejorExamen}</strong>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span class="text-muted">Tiempo promedio</span>
                                <strong>${data.statsEspecificas?.tiempoPromedio ?? 'N/A'}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Promedio general</span>
                                <strong class="text-primary">${data.statPromedio ?? 0}%</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted mb-3">Promedio por Área</h6>
                            ${Object.entries(topAreas).map(([area, prom]) => {
                                const maxVal = Math.max(...Object.values(topAreas), 1);
                                return `<div class="d-flex align-items-center mb-2">
                                    <span style="width:110px;font-size:11px" class="text-muted">${area}</span>
                                    <div class="flex-grow-1 progress" style="height:10px;">
                                        <div class="progress-bar bg-primary" style="width:${Math.round((prom/maxVal)*100)}%"></div>
                                    </div>
                                    <strong class="ms-2">${prom}%</strong>
                                </div>`;
                            }).join('') || '<p class="text-muted">Sin datos</p>'}
                        </div>
                    </div>
                </div>
            </div>`;
        }

        if (tipo === 'encuestas') {
            const clasificaciones = data.statsEspecificas?.clasificaciones ?? {};
            const masRespondida = data.statsEspecificas?.masRespondida ?? 'N/A';
            const maxClasif = Math.max(...Object.values(clasificaciones), 1);
            const colores = {
                onboarding: 'primary',
                evaluacion_jerarquica_90: 'info',
                clima_laboral: 'success',
                evaluacion_desempeno: 'warning'
            };
            const nombres = {
                onboarding: 'Onboarding',
                evaluacion_jerarquica_90: 'Eval. Jerárquica 90°',
                clima_laboral: 'Clima Laboral',
                evaluacion_desempeno: 'Eval. Desempeño'
            };

            container.innerHTML = `
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-poll me-2"></i>Detalle de Encuestas</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Por Clasificación</h6>
                            ${Object.entries(clasificaciones).map(([key, val]) => `
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-${colores[key]||'secondary'} me-2" style="width:145px;font-size:10px">${nombres[key]||key}</span>
                                    <div class="flex-grow-1 progress" style="height:12px;">
                                        <div class="progress-bar bg-${colores[key]||'secondary'}" style="width:${Math.round((val/maxClasif)*100)}%"></div>
                                    </div>
                                    <strong class="ms-2">${val}</strong>
                                </div>
                            `).join('') || '<p class="text-muted">Sin datos</p>'}
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Indicadores Clave</h6>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span class="text-muted">Más respondida</span>
                                <strong>${masRespondida}</strong>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span class="text-muted">Tasa de respuesta</span>
                                <strong class="text-info">${data.statsEspecificas?.tasaRespuesta ?? 0}%</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Encuestas anónimas</span>
                                <strong>${data.statsEspecificas?.anonimas ?? 0}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
        }

        if (tipo === 'usuarios') {
            const porRol = data.statsEspecificas?.porRol ?? {};
            const porArea = data.statsEspecificas?.porArea ?? {};
            const maxRol = Math.max(...Object.values(porRol), 1);
            const maxArea = Math.max(...Object.values(porArea), 1);

            container.innerHTML = `
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white">
                    <h6 class="mb-0"><i class="fas fa-users me-2"></i>Detalle de Usuarios</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Por Rol</h6>
                            ${Object.entries(porRol).map(([rol, cant]) => `
                                <div class="d-flex align-items-center mb-2">
                                    <span style="width:100px;font-size:11px" class="text-muted">${rol}</span>
                                    <div class="flex-grow-1 progress" style="height:12px;">
                                        <div class="progress-bar bg-primary" style="width:${Math.round((cant/maxRol)*100)}%"></div>
                                    </div>
                                    <strong class="ms-2">${cant}</strong>
                                </div>
                            `).join('') || '<p class="text-muted">Sin datos</p>'}
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Por Área</h6>
                            ${Object.entries(porArea).slice(0,6).map(([area, cant]) => `
                                <div class="d-flex align-items-center mb-2">
                                    <span style="width:120px;font-size:11px" class="text-muted">${area}</span>
                                    <div class="flex-grow-1 progress" style="height:12px;">
                                        <div class="progress-bar bg-warning" style="width:${Math.round((cant/maxArea)*100)}%"></div>
                                    </div>
                                    <strong class="ms-2">${cant}</strong>
                                </div>
                            `).join('') || '<p class="text-muted">Sin datos</p>'}
                        </div>
                    </div>
                </div>
            </div>`;
        }
    }

    // ── GRÁFICAS ─────────────────────────────────────────────
    function inicializarGraficas(datos) {
        const canvasTendencia = document.getElementById('graficaTendencia');
        const canvasPastel = document.getElementById('graficaPastel');

        if (!canvasTendencia || !canvasPastel) {
            setTimeout(() => inicializarGraficas(datos), 200);
            return;
        }

        // Obtener el tipo actual de los filtros
        const tipoActual = document.getElementById('filtroTipo')?.value || 'examenes';

        const tendencia = datos.graficaTendencia || {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
            dataset1: [12, 19, 15, 17, 14, 13],
            dataset2: [65, 70, 68, 72, 75, 73],
            label1: 'Completados',
            label2: 'Promedio'
        };

        // Nueva estructura de estadosData con soporte para diferentes tipos
        const estados = datos.estadosData || {
            tipo: 'estados',
            titulo: 'Distribución por Estado',
            labels: ['Completados', 'En Progreso', 'Abandonados'],
            data: [70, 20, 10],
            colores: ['rgba(40,167,69,0.8)', 'rgba(255,193,7,0.8)', 'rgba(220,53,69,0.8)']
        };

        // Actualizar título de la gráfica de tendencia según el tipo
        const tituloTendencia = canvasTendencia.parentElement.parentElement.querySelector('.card-title');
        if (tituloTendencia) {
            let tituloTexto = 'Tendencia de Resultados';
            if (tipoActual === 'encuestas') {
                tituloTexto = 'Tendencia de Respuestas';
            } else if (tipoActual === 'usuarios') {
                tituloTexto = 'Tendencia de Usuarios';
            }
            tituloTendencia.innerHTML = `<i class="fas fa-chart-line me-2"></i>${tituloTexto}`;
        }

        // Actualizar título de la gráfica de pastel
        const tituloPastel = canvasPastel.parentElement.parentElement.querySelector('.card-title');
        if (tituloPastel) {
            tituloPastel.innerHTML = `<i class="fas fa-chart-pie me-2"></i>${estados.titulo || 'Distribución'}`;
        }

        if (graficaTendencia) graficaTendencia.destroy();
        if (graficaPastel) graficaPastel.destroy();

        // Gráfica de tendencia
        graficaTendencia = new Chart(canvasTendencia.getContext('2d'), {
            type: 'line',
            data: {
                labels: tendencia.labels,
                datasets: [{
                    label: tendencia.label1 || 'Dataset 1',
                    data: tendencia.dataset1 || [],
                    borderColor: 'rgb(75,192,192)',
                    backgroundColor: 'rgba(75,192,192,0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: tendencia.label2 || 'Dataset 2',
                    data: tendencia.dataset2 || [],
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
                            text: 'Promedio'
                        },
                        min: 0,
                        max: tipoActual === 'examenes' ? 100 : undefined,
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });

        // Gráfica de pastel (personalizada según el tipo)
        const coloresPastel = estados.colores || ['rgba(40,167,69,0.8)', 'rgba(255,193,7,0.8)', 'rgba(220,53,69,0.8)'];
        const bordesPastel = coloresPastel.map(c => c.replace('0.8', '1'));

        graficaPastel = new Chart(canvasPastel.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: estados.labels || [],
                datasets: [{
                    data: estados.data || [],
                    backgroundColor: coloresPastel,
                    borderColor: bordesPastel,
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
    }

    function actualizarGraficas(data) {
        if (!graficaTendencia || !graficaPastel) {
            inicializarGraficas(data);
            return;
        }

        // Obtener el tipo actual
        const tipoActual = document.getElementById('filtroTipo')?.value || 'examenes';

        // Actualizar tendencia
        if (data.graficaTendencia) {
            const tendencia = data.graficaTendencia;
            graficaTendencia.data.labels = tendencia.labels || [];
            graficaTendencia.data.datasets[0].data = tendencia.dataset1 || [];
            graficaTendencia.data.datasets[0].label = tendencia.label1 || 'Dataset 1';
            graficaTendencia.data.datasets[1].data = tendencia.dataset2 || [];
            graficaTendencia.data.datasets[1].label = tendencia.label2 || 'Dataset 2';

            // Actualizar título de tendencia
            const tituloTendencia = document.querySelector('#graficaTendencia')?.closest('.card')?.querySelector(
                '.card-title');
            if (tituloTendencia) {
                let tituloTexto = 'Tendencia de Resultados';
                if (tipoActual === 'encuestas') {
                    tituloTexto = 'Tendencia de Respuestas';
                } else if (tipoActual === 'usuarios') {
                    tituloTexto = 'Tendencia de Usuarios';
                }
                tituloTendencia.innerHTML = `<i class="fas fa-chart-line me-2"></i>${tituloTexto}`;
            }

            // Actualizar escala Y1 para exámenes
            if (tipoActual === 'examenes' && graficaTendencia.options.scales.y1) {
                graficaTendencia.options.scales.y1.max = 100;
            }

            graficaTendencia.update();
        }

        // Actualizar pastel con nueva estructura
        if (data.estadosData) {
            const estados = data.estadosData;
            graficaPastel.data.labels = estados.labels || [];
            graficaPastel.data.datasets[0].data = estados.data || [];

            // Actualizar colores
            if (estados.colores) {
                const bordes = estados.colores.map(c => c.replace('0.8', '1'));
                graficaPastel.data.datasets[0].backgroundColor = estados.colores;
                graficaPastel.data.datasets[0].borderColor = bordes;
            }

            // Actualizar título
            const tituloPastel = document.querySelector('#graficaPastel')?.closest('.card')?.querySelector(
                '.card-title');
            if (tituloPastel && estados.titulo) {
                tituloPastel.innerHTML = `<i class="fas fa-chart-pie me-2"></i>${estados.titulo}`;
            }

            graficaPastel.update();
        }
    }

    // ── APLICAR FILTROS ──────────────────────────────────────
    function aplicarFiltros() {
        const tipo = document.getElementById('filtroTipo').value;
        const periodo = document.getElementById('filtroPeriodo').value;
        const estado = document.getElementById('filtroEstado').value;

        const tbody = document.querySelector('#tablaReportes tbody');
        tbody.innerHTML =
            '<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Cargando...</td></tr>';

        // ✅ Limpiar el detalle mientras carga
        document.getElementById('detalleEspecifico').innerHTML =
            '<div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Cargando detalle...</div>';

        fetch(`/encuestas/public/menu/sections/reportes-ajax?tipo=${tipo}&periodo=${periodo}&estado=${estado}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(r => {
                if (!r.ok) throw new Error('Error ' + r.status);
                return r.json();
            })
            .then(data => {
                console.log('Datos recibidos:', data); // ✅ Para depurar en consola

                const tituloMap = {
                    examenes: 'Resultados de Exámenes',
                    encuestas: 'Respuestas de Encuestas',
                    usuarios: 'Usuarios Registrados'
                };
                document.getElementById('tituloTabla').innerHTML =
                    `<i class="fas fa-file-alt me-2"></i>${tituloMap[tipo]}`;

                // ✅ Normalizar statsEspecificas por si el servidor lo manda diferente
                if (!data.statsEspecificas) {
                    data.statsEspecificas = data.stats_especificas || data.stats || {};
                }

                // ✅ Usar setTimeout para asegurar que el DOM esté listo
                renderizarTarjetas(tipo, data);

                setTimeout(() => {
                    renderizarDetalleEspecifico(tipo, data);
                    actualizarTabla(tipo, data.datosFiltrados || data.datos_filtrados || []);
                    actualizarGraficas(data);
                }, 50);
            })
            .catch(err => {
                console.error('Error:', err);
                document.getElementById('detalleEspecifico').innerHTML = '';
                tbody.innerHTML =
                    '<tr><td colspan="6" class="text-center text-danger">Error al cargar los datos</td></tr>';
            });
    }

    function actualizarTabla(tipo, datos) {
        const thead = document.querySelector('#tablaReportes thead tr');
        const tbody = document.querySelector('#tablaReportes tbody');

        if (tipo === 'examenes') {
            thead.innerHTML =
                `<th>Usuario</th><th>Examen</th><th>Estado</th><th>Porcentaje</th><th>Puntaje</th><th>Fecha</th>`;
            tbody.innerHTML = datos.length ?
                datos.map(d => `<tr>
                    <td>${d.usuario||'N/A'}</td>
                    <td>${d.examen||'N/A'}</td>
                    <td><span class="badge bg-${getEstadoColor(d.estado)}">${d.estado||'N/A'}</span></td>
                    <td>${d.porcentaje||0}%</td>
                    <td>${d.puntaje||'0/0'}</td>
                    <td>${d.fecha||'N/A'}</td>
                  </tr>`).join('') :
                '<tr><td colspan="6" class="text-center">No hay datos disponibles</td></tr>';

        } else if (tipo === 'encuestas') {
            thead.innerHTML = `<th>Usuario</th><th>Encuesta</th><th>Fecha</th>`;
            tbody.innerHTML = datos.length ?
                datos.map(d =>
                    `<tr><td>${d.usuario||'N/A'}</td><td>${d.encuesta||'N/A'}</td><td>${d.fecha||'N/A'}</td></tr>`)
                .join('') :
                '<tr><td colspan="3" class="text-center">No hay datos disponibles</td></tr>';

        } else if (tipo === 'usuarios') {
            thead.innerHTML = `<th>Nombre</th><th>Email</th><th>Rol</th><th>Área</th><th>Fecha</th>`;
            tbody.innerHTML = datos.length ?
                datos.map(d => `<tr>
                    <td>${d.nombre||'N/A'}</td>
                    <td>${d.email||'N/A'}</td>
                    <td><span class="badge bg-primary">${d.rol||'N/A'}</span></td>
                    <td>${d.area||'N/A'}</td>
                    <td>${d.fecha||'N/A'}</td>
                  </tr>`).join('') :
                '<tr><td colspan="5" class="text-center">No hay datos disponibles</td></tr>';
        }
    }

    function getEstadoColor(estado) {
        return {
            completado: 'success',
            en_progreso: 'warning',
            abandonado: 'danger'
        } [estado] || 'secondary';
    }

    function limpiarFiltros() {
        document.getElementById('filtroTipo').value = 'examenes';
        document.getElementById('filtroPeriodo').value = 'mes';
        document.getElementById('filtroEstado').value = '';
        aplicarFiltros();
    }

    // ── EXPORTAR PDF ─────────────────────────────────────────
    async function exportarPDF() {
        if (typeof window.jspdf === 'undefined') {
            await new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js';
                script.onload = resolve;
                script.onerror = reject;
                document.head.appendChild(script);
            });
        }

        const {
            jsPDF
        } = window.jspdf;
        const doc = new jsPDF('l', 'mm', 'a4');
        const pageWidth = doc.internal.pageSize.getWidth();
        const pageHeight = doc.internal.pageSize.getHeight();
        const margen = 15;
        const anchoUtil = pageWidth - margen * 2;

        // Leer filtros actuales (una sola declaración)
        const tipoActual = document.getElementById('filtroTipo').value;
        const periodoActual = document.getElementById('filtroPeriodo').value;
        const estadoActual = document.getElementById('filtroEstado').value;

        const tipoLabel = {
            examenes: 'Exámenes',
            encuestas: 'Encuestas',
            usuarios: 'Usuarios'
        } [tipoActual] || tipoActual;
        const periodoLabel = {
            hoy: 'Hoy',
            semana: 'Esta Semana',
            mes: 'Este Mes',
            trimestre: 'Este Trimestre',
            'año': 'Este Año'
        } [periodoActual] || periodoActual;

        // Encabezado
        doc.setFillColor(67, 97, 238);
        doc.rect(0, 0, pageWidth, 30, 'F');
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(18);
        doc.setFont('helvetica', 'bold');
        doc.text(`Reporte de ${tipoLabel}`, margen, 17);
        doc.setFontSize(9);
        doc.setFont('helvetica', 'normal');
        doc.text(
            `Período: ${periodoLabel}  |  Estado: ${estadoActual || 'Todos'}  |  Generado: ${new Date().toLocaleString('es-MX')}`,
            margen, 26);

        let y = 40;

        // ── Tarjetas: leer los 4 statCard dinámicos ───────────
        const stats = [0, 1, 2, 3].map(i => {
            const el = document.getElementById(`statCard${i}`);
            const labelEl = document.querySelectorAll('#tarjetasDinamicas .small.fw-bold')[i];
            const coloresPorTipo = {
                examenes: [
                    [67, 97, 238],
                    [40, 167, 69],
                    [220, 53, 69],
                    [255, 193, 7]
                ],
                encuestas: [
                    [23, 162, 184],
                    [67, 97, 238],
                    [40, 167, 69],
                    [255, 193, 7]
                ],
                usuarios: [
                    [67, 97, 238],
                    [40, 167, 69],
                    [23, 162, 184],
                    [255, 193, 7]
                ],
            };
            return {
                label: labelEl?.textContent || `Stat ${i+1}`,
                valor: el?.textContent || '0',
                color: (coloresPorTipo[tipoActual] || coloresPorTipo.examenes)[i],
            };
        });

        const anchoCard = (anchoUtil - 9) / 4;
        stats.forEach((stat, i) => {
            const x = margen + i * (anchoCard + 3);
            doc.setFillColor(245, 247, 255);
            doc.roundedRect(x, y, anchoCard, 22, 2, 2, 'F');
            doc.setFillColor(...stat.color);
            doc.roundedRect(x, y, anchoCard, 3, 1, 1, 'F');
            doc.setTextColor(100, 100, 100);
            doc.setFontSize(7);
            doc.setFont('helvetica', 'bold');
            doc.text(stat.label.toUpperCase(), x + 3, y + 9);
            doc.setTextColor(...stat.color);
            doc.setFontSize(16);
            doc.setFont('helvetica', 'bold');
            doc.text(String(stat.valor), x + 3, y + 19);
        });

        y += 30;

        // ── Gráficas ──────────────────────────────────────────
        const canvasTendencia = document.getElementById('graficaTendencia');
        const canvasPastel = document.getElementById('graficaPastel');

        if (canvasTendencia && canvasPastel) {
            try {
                doc.setTextColor(67, 97, 238);
                doc.setFontSize(11);
                doc.setFont('helvetica', 'bold');
                doc.text('Gráficas', margen, y);
                y += 5;

                const anchoPastel = anchoUtil * 0.32;
                const anchoTendencia = anchoUtil * 0.65;
                const altoGraficas = 70;

                doc.setDrawColor(220, 220, 220);
                doc.setLineWidth(0.3);
                doc.roundedRect(margen, y, anchoTendencia, altoGraficas, 2, 2);
                doc.roundedRect(margen + anchoTendencia + 3, y, anchoPastel, altoGraficas, 2, 2);

                doc.addImage(canvasTendencia.toDataURL('image/png', 1.0), 'PNG', margen + 1, y + 1,
                    anchoTendencia -
                    2, altoGraficas - 2);
                doc.addImage(canvasPastel.toDataURL('image/png', 1.0), 'PNG', margen + anchoTendencia + 4, y +
                    1,
                    anchoPastel - 2, altoGraficas - 2);

                y += altoGraficas + 8;
            } catch (err) {
                console.warn('Error capturando gráficas:', err);
            }
        }

        // ── Tabla ─────────────────────────────────────────────
        doc.setTextColor(67, 97, 238);
        doc.setFontSize(11);
        doc.setFont('helvetica', 'bold');
        doc.text('Detalle de Datos', margen, y);
        y += 5;

        const thEls = document.querySelectorAll('#tablaReportes thead th');
        const filas = document.querySelectorAll('#tablaReportes tbody tr');
        const columnas = Array.from(thEls).map(th => th.textContent.trim());
        const anchoCel = anchoUtil / columnas.length;

        doc.setFillColor(67, 97, 238);
        doc.rect(margen, y, anchoUtil, 8, 'F');
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(8);
        doc.setFont('helvetica', 'bold');
        columnas.forEach((col, i) => doc.text(col.substring(0, 20), margen + i * anchoCel + 2, y + 5.5));
        y += 9;

        filas.forEach((fila, idx) => {
            if (y > pageHeight - 15) {
                doc.addPage();
                y = margen;
            }
            if (idx % 2 === 0) {
                doc.setFillColor(248, 249, 255);
                doc.rect(margen, y - 1, anchoUtil, 7, 'F');
            }
            doc.setTextColor(50, 50, 50);
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(7.5);
            Array.from(fila.querySelectorAll('td')).forEach((celda, i) => {
                doc.text(celda.textContent.trim().substring(0, 25), margen + i * anchoCel + 2,
                    y +
                    4);
            });
            y += 7;
        });

        // Pie de página
        const totalPaginas = doc.internal.getNumberOfPages();
        for (let p = 1; p <= totalPaginas; p++) {
            doc.setPage(p);
            doc.setFontSize(7);
            doc.setTextColor(150);
            doc.text(`Página ${p} de ${totalPaginas}`, pageWidth / 2, pageHeight - 5, {
                align: 'center'
            });
        }

        doc.save(`reporte_${tipoActual}_${periodoActual}_${Date.now()}.pdf`);
    }

    function exportarExcel() {
        const tipo = document.getElementById('filtroTipo').value;
        const periodo = document.getElementById('filtroPeriodo').value;
        const estado = document.getElementById('filtroEstado').value;
        window.location.href =
            `${window.APP_BASE_URL}/reportes/exportar/excel?tipo=${tipo}&periodo=${periodo}&estado=${estado}`;
    }

    function imprimirReporte() {
        window.print();
    }
</script>
