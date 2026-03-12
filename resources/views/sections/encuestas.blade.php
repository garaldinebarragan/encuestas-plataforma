<div class="container-fluid py-4">
    <!-- ===========================
         SECCIÓN A: LISTA DE ENCUESTAS
    ============================ -->
    <div class="section section-a active">
        <h3 class="mb-4"> Gestión de Encuestas</h3>

        <!-- ======= TARJETAS DE ESTADÍSTICAS ======= -->
        <div class="row mb-4">
            <div class="col-md-3" id="cardTotal">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-secondary">TOTAL ENCUESTAS</h6>
                        <h3 id="totalEncuestas">0</h3>
                        <p class="text-muted mb-0">Encuestas en el sistema</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3" id="cardActivas">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-success">ENCUESTAS ACTIVAS</h6>
                        <h3 id="encuestasActivas">0</h3>
                        <div class="progress mt-2" style="height: 6px;">
                            <div id="barraActivas" class="progress-bar bg-success" style="width: 0%"></div>
                        </div>
                        <p class="text-muted mt-1" id="porcentajeActivas"></p>
                    </div>
                </div>
            </div>

            <div class="col-md-3" id="cardBorradores">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-warning">BORRADORES</h6>
                        <h3 id="encuestasBorradores">0</h3>
                        <div class="progress mt-2" style="height: 6px;">
                            <div id="barraBorradores" class="progress-bar bg-warning" style="width: 0%"></div>
                        </div>
                        <p class="text-muted mt-1" id="porcentajeBorradores"></p>
                    </div>
                </div>
            </div>

            <div class="col-md-3" id="cardInactivas">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-danger">INACTIVAS</h6>
                        <h3 id="encuestasInactivas">0</h3>
                        <div class="progress mt-2" style="height: 6px;">
                            <div id="barraInactivas" class="progress-bar bg-danger" style="width: 0%"></div>
                        </div>
                        <p class="text-muted mt-1" id="porcentajeInactivas"></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======= TABLA DE ENCUESTAS ======= -->
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">

                <div class="d-flex gap-3 align-items-center">
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" id="filtroEstado" onchange="filtrarEncuestas()">
                            <option value="">Todos los estados</option>
                            <option value="activa">Activa</option>
                            <option value="inactiva">Inactiva</option>
                            <option value="borrador">Borrador</option>
                        </select>
                    </div>

                    <!-- AGREGAR ESTE CAMPO DE CLASIFICACIÓN -->
                    <div class="mb-3">
                        <label class="form-label">Clasificación</label>
                        <select class="form-select" id="filtroClasificacion" onchange="filtrarEncuestas()">
                            <option value="">Todas las clasificaciones</option>
                            <option value="onboarding">Onboarding</option>
                            <option value="evaluacion_jerarquica_90">Evaluación Jerárquica 90°</option>
                            <option value="clima_laboral">Clima Laboral</option>
                            <option value="evaluacion_desempeno">Evaluación de Desempeño</option>
                        </select>
                    </div>

                </div>

                @can('crear encuestas')
                    <button class="btn btn-primary btn-sm" onclick="showEncuestaSection('B')">
                        <i class="fas fa-plus"></i> Nueva Encuesta
                    </button>
                @endcan
            </div>

            <div class="card-body">
                <h5 class="mb-3">Lista de Encuestas</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tablaEncuestas">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Clasificación</th>
                                <th>Estado</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Creador</th>
                                <th>Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="encuestasBody">
                            <tr>
                                <td colspan="10" class="text-center">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Cargando...</span>
                                    </div>
                                    <p class="mt-2">Cargando encuestas...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ===========================
         SECCIÓN B: CREAR ENCUESTA
    ============================ -->
    <div class="section section-b" style="display: none;">
        <div class="card shadow-sm">
            <div class="row">
                <div class="col-12" style="padding: 5%;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2> <i class="fas fa-file-circle-plus"></i> Crear Nueva Encuesta</h2>
                        <button class="btn btn-secondary" onclick="showEncuestaSection('A')">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </button>
                    </div>
                    <div id="alerta"></div>

                    <form id="formEncuesta">
                        @csrf

                        <!-- INFORMACIÓN GENERAL -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Información de la Encuesta</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label">Título de la Encuesta *</label>
                                            <input type="text" class="form-control" name="titulo" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Estado</label>
                                            <select class="form-select" name="estado">
                                                <option value="activa">Activa</option>
                                                <option value="inactiva">Inactiva</option>
                                                <option value="borrador">Borrador</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="mb-3">
                                                <label class="form-label">Descripción</label>
                                                <textarea class="form-control" name="descripcion" rows="3"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Clasificación</label>
                                                <select class="form-select" name="clasificacion">
                                                    <option value="onboarding">Onboarding</option>
                                                    <option value="evaluacion_jerarquica_90">Evaluación Jerárquica 90°
                                                    </option>
                                                    <option value="clima_laboral">Clima Laboral</option>
                                                    <option value="evaluacion_desempeno">Evaluación de Desempeño
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Fecha de inicio</label>
                                            <input type="date" class="form-control" name="fecha_inicio">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Fecha de fin</label>
                                            <input type="date" class="form-control" name="fecha_fin">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3 form-check">
                                    <input class="form-check-input" type="checkbox" name="anonima" value="1">
                                    <label class="form-check-label">Encuesta anónima</label>
                                </div>
                            </div>
                        </div>

                        <!-- PREGUNTAS -->
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Preguntas de la Encuesta</h5>
                            </div>
                            <div class="card-body">
                                <div id="preguntas-container"></div>
                                <button type="button" class="btn btn-primary btn-sm" id="btnAgregarPregunta"
                                    style="float: right;">
                                    Agregar
                                    Pregunta
                                </button>
                            </div>
                        </div>


                        <div class="mt-4">
                            <button type="submit" class="btn btn-success " id="crear_encuesta">
                                <i class="fas fa-save me-1"></i> Guardar Encuesta
                            </button>
                            <button type="button" class="btn btn-secondary"
                                onclick="showEncuestaSection('A')">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <template id="template-pregunta">
        <div class="card pregunta-card mb-3">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <span class="numero-pregunta">1</span>. Pregunta
                </h6>
                <button type="button" class="btn btn-sm btn-danger btnEliminarPregunta">
                    <i class="fas fa-times"></i> Eliminar
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label required">Texto de la pregunta</label>
                            <input type="text" class="form-control texto-pregunta" name="preguntas[][texto]"
                                required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label required">Tipo de pregunta</label>
                            <select class="form-select tipo-pregunta" name="preguntas[][tipo]" required>
                                <option value="opcion_unica">Opción única</option>
                                <option value="texto_libre">Texto libre</option>
                                <option value="escala">Escala</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input obligatoria" name="preguntas[][obligatoria]">
                    <label class="form-check-label">Pregunta obligatoria</label>
                </div>

                <!-- Contenedor para opciones (se muestra solo cuando no es texto libre) -->
                <div class="opciones-container">
                    <label class="form-label">Opciones de respuesta</label>
                    <div class="opciones-list">
                        <!-- Las opciones se agregarán aquí dinámicamente -->
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary btnAgregarOpcion mt-2">
                        <i class="fas fa-plus"></i> Agregar Opción
                    </button>
                </div>
            </div>
        </div>
    </template>

    <!-- ===========================
         SECCIÓN C: EDICIÓN
    ============================ -->
    <div class="section section-c" style="display: none;">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0"> Editar Encuesta</h3>
                <button class="btn btn-secondary btn-sm" onclick="showEncuestaSection('A')">
                    <i class="fas fa-arrow-left"></i> Volver a la lista
                </button>
            </div>
            <div class="card-body" id="edit-encuesta-container">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </div>

    <!-- ===========================
         SECCIÓN D: VISUALIZACIÓN
    ============================ -->
    <div class="section section-d" style="display: none;">
        <div class="card shadow-sm">

            <div class="card-body" id="view-encuesta-container">
                <!-- Dinámico -->
            </div>
        </div>
    </div>

    <!-- ===========================
         SECCIÓN F: VER RESPUESTAS
    ============================ -->
    <div class="section section-f" style="display: none;">
        <div class="container-fluid py-4">
            <!-- Botón volver -->
            <div class="mb-4">
                <button class="btn btn-secondary" onclick="showEncuestaSection('A')">
                    <i class="fas fa-arrow-left me-1"></i> Volver a la lista
                </button>
            </div>

            <div class="mb-4">
                <h2 id="stat-titulo"></h2>
                <p class="text-muted" id="stat-descripcion"></p>
            </div>

            <div class="row mb-4" id="estadisticas-respuestas">
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-primary" id="stat-total-respuestas">0</h3>
                            <p class="mb-0">Total Respuestas</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-success" id="stat-registradas">0</h3>
                            <p class="mb-0">Respuestas Registradas</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-info" id="stat-actualizacion">-</h3>
                            <p class="mb-0">Actualización</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4" id="filtros-respuestas">
                <div class="col-md-3">
                    <label class="form-label">Área</label>
                    <select class="form-select" id="filtro-area" onchange="filtrarPorArea()">
                        <option value="">Todas las áreas</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Ventas">Ventas</option>
                        <option value="Atención al Cliente">Atención al Cliente</option>
                        <option value="Operaciones">Operaciones</option>
                        <option value="Recursos Humanos">Recursos Humanos</option>
                        <option value="Tecnología">Tecnología</option>
                        <option value="Finanzas">Finanzas</option>
                        <option value="Seguridad">Seguridad</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha</label>
                    <input type="date" class="form-control" id="filtro-fecha" onchange="filtrarPorFecha()">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-outline-secondary btn-sm" onclick="limpiarFiltros()"
                        id="btn-limpiar-filtros">
                        <i class="fas fa-eraser me-1"></i> Limpiar filtros
                    </button>
                </div>
            </div>

            <hr class="my-4">


            <!-- Contenedor de respuestas -->
            <div id="respuestas-container">
            </div>
            <div class="btn-group">
                <button class="btn btn-outline-danger" onclick="exportarListaRespuestasPDF()">
                    <i class="fas fa-file-pdf me-1"></i> PDF (Respuestas)
                </button>
                <button class="btn btn-outline-success" onclick="exportarListaRespuestasExcel()">
                    <i class="fas fa-file-excel me-1"></i> Excel (Respuestas)
                </button>

            </div>
            <!-- Botón de Gráficas -->
            <div class="mb-4" id="boton-graficas" style="float: right;">
                <button type="button" class="btn btn-primary" onclick="abrirModalGraficos()">
                    <i class="fas fa-chart-bar me-2"></i>Ver Gráficas
                </button>
            </div>
        </div>

    </div>

    <!-- ===========================
         SECCIÓN E: RESPONDER ENCUESTA
    ============================ -->
    <div class="section section-e" style="display: none;">
        <div class="card shadow-sm respuesta-section">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0"><i class="fas fa-edit me-2"></i> <span id="titulo-encuesta-respuesta"></span>
                    </h3>
                    <small class="text-muted" id="descripcion-encuesta"></small>
                </div>
                <button class="btn btn-outline-secondary btn-sm" onclick="showEncuestaSection('A')">
                    <i class="fas fa-arrow-left"></i> Volver
                </button>
            </div>

            <div class="card-body">
                <!-- PROGRESO -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="progress" style="height: 8px;">
                            <div id="barra-progreso" class="progress-bar" role="progressbar" style="width: 0%">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span id="estado-progreso">0% completado</span>
                            <span id="contador-preguntas">0 de 0 preguntas</span>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-outline-secondary btn-sm" id="btn-guardar-borrador">
                            <i class="fas fa-save"></i> Guardar borrador
                        </button>
                    </div>
                </div>

                <!-- FORMULARIO DE RESPUESTAS -->
                <form id="form-respuestas">
                    <div id="preguntas-respuestas-container">
                        <!-- Preguntas se cargarán aquí dinámicamente -->
                    </div>

                    <!-- BOTONES DE ACCIÓN -->
                    <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                        <div>
                            <button type="button" class="btn btn-outline-secondary"
                                onclick="showEncuestaSection('A')">
                                <i class="fas fa-times me-2"></i> Cancelar
                            </button>
                            <button type="button" class="btn btn-secondary ms-2" id="btn-limpiar">
                                <i class="fas fa-eraser me-2"></i> Limpiar respuestas
                            </button>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary" id="btn-enviar-respuestas">
                                <i class="fas fa-paper-plane me-2"></i> Enviar respuestas
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL DE CONFIRMACIÓN -->
    <div class="modal fade" id="modal-confirmacion" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">¡Encuesta enviada!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h4>Gracias por tu participación</h4>
                    <p class="text-muted">Tus respuestas han sido registradas correctamente.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal"
                        onclick="showEncuestaSection('A')">
                        <i class="fas fa-home me-2"></i> Volver al inicio
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    // =========================
    // CONFIGURACIÓN
    // =========================
    const API_BASE = 'http://localhost/encuestas/public/api';
    let todasLasEncuestas = []; // Almacena todas las encuestas cargadas

    // preparar área estática en caso de que el usuario abra directamente la sección F
    document.addEventListener('DOMContentLoaded', () => {
        actualizarOpcionesArea();
    });

    // =========================
    // FUNCIONES BÁSICAS
    // =========================
    function mostrarMensaje(tipo, mensaje) {
        const alertClass = {
            'success': 'alert-success',
            'error': 'alert-danger',
            'warning': 'alert-warning',
            'info': 'alert-info'
        } [tipo] || 'alert-info';

        // Limpiar mensajes anteriores
        document.querySelectorAll('.alert').forEach(alert => alert.remove());

        const alertDiv = document.createElement('div');
        alertDiv.className = `alert ${alertClass} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.querySelector('.container-fluid').insertBefore(alertDiv, document.querySelector('.container-fluid')
            .firstChild);

        setTimeout(() => {
            if (alertDiv.parentElement) {
                alertDiv.remove();
            }
        }, 5000);
    }

    function showEncuestaSection(section) {
        console.log(`🔄 Cambiando a sección: ${section}`);
        document.querySelectorAll('.section').forEach(sec => {
            sec.style.display = 'none';
        });

        const targetSection = document.querySelector(`.section-${section.toLowerCase()}`);
        if (targetSection) {
            targetSection.style.display = 'block';
        }

        // Ocultar sección de estadísticas cuando no estamos en F
        if (section !== 'F') {
            ocultarSeccionEstadisticas();
        }

        if (section === 'A') {
            cargarEncuestas();
            cargarEstadisticasEncuestas();
            limpiarFiltros(); // Limpiar filtros al volver
        } else if (section === 'B') {
            // Resetear formulario
            document.getElementById('formEncuesta').reset();
            document.getElementById('preguntas-container').innerHTML = '';
            agregarPregunta();
        }
    }

    function filtrarEncuestas() {
        const filtroEstado = document.getElementById('filtroEstado').value;
        const filtroClasificacion = document.getElementById('filtroClasificacion').value;

        console.log('🔍 Aplicando filtros:', {
            estado: filtroEstado,
            clasificacion: filtroClasificacion
        });

        let encuestasFiltradas = todasLasEncuestas;

        // Aplicar filtro de estado
        if (filtroEstado) {
            encuestasFiltradas = encuestasFiltradas.filter(encuesta =>
                encuesta.estado === filtroEstado
            );
        }

        // Aplicar filtro de clasificación
        if (filtroClasificacion) {
            encuestasFiltradas = encuestasFiltradas.filter(encuesta =>
                encuesta.clasificacion === filtroClasificacion
            );
        }

        console.log(`📊 Resultado filtrado: ${encuestasFiltradas.length} de ${todasLasEncuestas.length} encuestas`);
        mostrarEncuestas(encuestasFiltradas);
    }

    function limpiarFiltros() {
        document.getElementById('filtroEstado').value = '';
        document.getElementById('filtroClasificacion').value = '';
        filtrarEncuestas();
        console.log('🧹 Filtros limpiados');
    }


    // =========================
    // CARGA DE ENCUESTAS
    // =========================
    async function cargarEncuestas() {
        try {
            console.log('📡 Solicitando encuestas...');
            const response = await fetch(`${API_BASE}/encuestas`);
            const result = await response.json();

            console.log('📊 Respuesta de API:', result);

            if (result.success) {
                todasLasEncuestas = result.data; // Guardar todas las encuestas
                filtrarEncuestas(); // Mostrar con filtros iniciales (si hay)
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('❌ Error:', error);
            mostrarMensaje('error', 'Error al cargar encuestas: ' + error.message);
        }
    }

    // ======== ESTADÍSTICAS ========
    // ======== ESTADÍSTICAS - VERSIÓN MEJORADA ========
    async function cargarEstadisticasEncuestas() {
        try {
            console.log('📊 Cargando estadísticas desde API...');
            const response = await fetch(`${API_BASE}/encuestas-stats`);

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();
            console.log('📈 Respuesta de estadísticas API:', result);

            if (result.success) {
                actualizarEstadisticasEncuestas(result.data);
            } else {
                // Si la API falla, calcular desde las encuestas ya cargadas
                calcularEstadisticasDesdeEncuestas(todasLasEncuestas);
            }
        } catch (error) {
            console.warn('⚠️ API de estadísticas no disponible, calculando localmente:', error);
            // Calcular desde las encuestas ya cargadas
            calcularEstadisticasDesdeEncuestas(todasLasEncuestas);
        }
    }

    // Función para calcular estadísticas desde el array de encuestas
    function calcularEstadisticasDesdeEncuestas(encuestas) {
        console.log('🔄 Calculando estadísticas desde array de encuestas...');

        if (!encuestas || encuestas.length === 0) {
            console.log('📭 No hay encuestas para calcular estadísticas');
            actualizarEstadisticasEncuestas({
                total: 0,
                activas: 0,
                borradores: 0,
                inactivas: 0
            });
            return;
        }

        const stats = {
            total: encuestas.length,
            activas: encuestas.filter(e => e.estado === 'activa').length,
            borradores: encuestas.filter(e => e.estado === 'borrador').length,
            inactivas: encuestas.filter(e => e.estado === 'inactiva').length
        };

        console.log(`📊 Estadísticas calculadas:`, stats);
        actualizarEstadisticasEncuestas(stats);
    }

    // Función actualizada para actualizar la UI de estadísticas
    function actualizarEstadisticasEncuestas(stats) {
        console.log('🔄 Actualizando UI de estadísticas:', stats);

        if (!stats) {
            console.warn('⚠️ No hay datos de estadísticas');
            return;
        }

        const total = stats.total || 0;
        const activas = stats.activas || 0;
        const borradores = stats.borradores || 0;
        const inactivas = stats.inactivas || 0;

        // Actualizar números
        document.getElementById('totalEncuestas').textContent = total;
        document.getElementById('encuestasActivas').textContent = activas;
        document.getElementById('encuestasBorradores').textContent = borradores;
        document.getElementById('encuestasInactivas').textContent = inactivas;

        // Calcular porcentajes
        const porcentajeActivas = total > 0 ? (activas / total) * 100 : 0;
        const porcentajeBorradores = total > 0 ? (borradores / total) * 100 : 0;
        const porcentajeInactivas = total > 0 ? (inactivas / total) * 100 : 0;

        console.log(
            `📈 Porcentajes: A=${Math.round(porcentajeActivas)}%, B=${Math.round(porcentajeBorradores)}%, I=${Math.round(porcentajeInactivas)}%`
        );

        // Actualizar barras
        const barraActivas = document.getElementById('barraActivas');
        const barraBorradores = document.getElementById('barraBorradores');
        const barraInactivas = document.getElementById('barraInactivas');

        if (barraActivas) barraActivas.style.width = `${porcentajeActivas}%`;
        if (barraBorradores) barraBorradores.style.width = `${porcentajeBorradores}%`;
        if (barraInactivas) barraInactivas.style.width = `${porcentajeInactivas}%`;

        // Actualizar textos de porcentaje
        const textoActivas = document.getElementById('porcentajeActivas');
        const textoBorradores = document.getElementById('porcentajeBorradores');
        const textoInactivas = document.getElementById('porcentajeInactivas');

        if (textoActivas) textoActivas.textContent = `${Math.round(porcentajeActivas)}% del total`;
        if (textoBorradores) textoBorradores.textContent = `${Math.round(porcentajeBorradores)}% del total`;
        if (textoInactivas) textoInactivas.textContent = `${Math.round(porcentajeInactivas)}% del total`;

        console.log('✅ UI de estadísticas actualizada');
    }

    function actualizarEstadisticasEncuestas(stats) {
        console.log('🔄 Actualizando estadísticas con datos de API:', stats);

        if (!stats) {
            calcularEstadisticasDesdeDatos();
            return;
        }

        const total = stats.total || 0;
        const activas = stats.activas || 0;
        const borradores = stats.borradores || 0;
        const inactivas = stats.inactivas || 0;

        // Actualizar números
        document.getElementById('totalEncuestas').textContent = total;
        document.getElementById('encuestasActivas').textContent = activas;
        document.getElementById('encuestasBorradores').textContent = borradores;
        document.getElementById('encuestasInactivas').textContent = inactivas;

        // Actualizar barras de progreso
        actualizarBarrasProgreso(total, activas, borradores, inactivas);

        console.log('✅ Estadísticas actualizadas desde API');
    }

    function actualizarBarrasProgreso(total, activas, borradores, inactivas) {
        console.log('📊 Actualizando barras de progreso...');

        const porcentajeActivas = total > 0 ? (activas / total) * 100 : 0;
        const porcentajeBorradores = total > 0 ? (borradores / total) * 100 : 0;
        const porcentajeInactivas = total > 0 ? (inactivas / total) * 100 : 0;

        console.log(
            `📈 Porcentajes: Activas=${porcentajeActivas}%, Borradores=${porcentajeBorradores}%, Inactivas=${porcentajeInactivas}%`
        );

        // Actualizar barras
        const barraActivas = document.getElementById('barraActivas');
        const barraBorradores = document.getElementById('barraBorradores');
        const barraInactivas = document.getElementById('barraInactivas');

        if (barraActivas) barraActivas.style.width = `${porcentajeActivas}%`;
        if (barraBorradores) barraBorradores.style.width = `${porcentajeBorradores}%`;
        if (barraInactivas) barraInactivas.style.width = `${porcentajeInactivas}%`;

        // Actualizar textos de porcentaje
        const textoActivas = document.getElementById('porcentajeActivas');
        const textoBorradores = document.getElementById('porcentajeBorradores');
        const textoInactivas = document.getElementById('porcentajeInactivas');

        if (textoActivas) textoActivas.textContent = `${Math.round(porcentajeActivas)}% del total`;
        if (textoBorradores) textoBorradores.textContent = `${Math.round(porcentajeBorradores)}% del total`;
        if (textoInactivas) textoInactivas.textContent = `${Math.round(porcentajeInactivas)}% del total`;

        console.log('✅ Barras de progreso actualizadas');
    }


    function mostrarEncuestas(encuestas) {
        const tbody = document.getElementById('encuestasBody');
        console.log('🎯 Mostrando encuestas:', encuestas);

        if (!encuestas || encuestas.length === 0) {
            tbody.innerHTML = `
            <tr>
                <td colspan="10" class="text-center text-muted">
                    <i class="fas fa-inbox"></i> No hay encuestas registradas
                </td>
            </tr>`;

            // Actualizar estadísticas a cero
            calcularEstadisticasDesdeEncuestas([]);
            return;
        }

        let html = '';
        encuestas.forEach(encuesta => {
            const descripcionCorta = encuesta.descripcion ?
                (encuesta.descripcion.length > 50 ? encuesta.descripcion.substring(0, 50) + '...' : encuesta
                    .descripcion) :
                '-';

            const anonima = encuesta.anonima === 1 || encuesta.anonima === true;
            const usuarioNombre = encuesta.usuario?.nombre || 'Sistema';
            const clasificacionesMap = {
                onboarding: 'Onboarding',
                evaluacion_jerarquica_90: 'Evaluación Jerárquica 90°',
                clima_laboral: 'Clima Laboral',
                evaluacion_desempeno: 'Evaluación de Desempeño'
            };
            const clasificacionColors = {
                onboarding: 'primary',
                evaluacion_jerarquica_90: 'info',
                clima_laboral: 'success',
                evaluacion_desempeno: 'warning'
            };


            html += `
            <tr>
                <td>${encuesta.id}</td>
                <td><strong>${encuesta.titulo}</strong></td> 
                <td>
                    <span class="badge bg-${clasificacionColors[encuesta.clasificacion] ?? 'secondary'}">
                        ${clasificacionesMap[encuesta.clasificacion] ?? encuesta.clasificacion}
                    </span>
                </td>
                <td><span class="badge bg-${encuesta.estado === 'activa' ? 'success' : encuesta.estado === 'borrador' ? 'warning' : 'danger'}">${encuesta.estado}</span></td>
                <td>${encuesta.fecha_inicio ? new Date(encuesta.fecha_inicio).toLocaleDateString('es-MX') : '-'}</td>
                <td>${encuesta.fecha_fin ? new Date(encuesta.fecha_fin).toLocaleDateString('es-MX') : '-'}</td>
                <td>
                    ${
                        anonima
                        ? '<span class="text-muted badge "><i class="fas fa-usuario-secret"></i> Anónima</span>'
                        : `<span class="text-primary badge"><i class="fas fa-usuario"></i> ${usuarioNombre}</span>`
                    }
                </td>
                <td>${new Date(encuesta.created_at).toLocaleDateString('es-MX')}</td>
                <td>
                    <button class="btn btn-sm btn-outline-secondary" onclick="verEncuesta(${encuesta.id})">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-success" onclick="responderEncuesta(${encuesta.id})">
                        <i class="fas fa-comment"></i>
                    </button>
                    @can('editar encuestas')
                    <button class="btn btn-sm btn-outline-info" onclick="verRespuestas(${encuesta.id})">
                        <i class="fas fa-chart-bar"></i>
                    </button>
                   

                    <button class="btn btn-sm btn-outline-primary" onclick="editarEncuesta(${encuesta.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    @endcan
                    @can('eliminar encuestas')
                    <button class="btn btn-sm btn-outline-danger" onclick="eliminarEncuesta(${encuesta.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                    @endcan
                    
                </td>
            </tr>
        `;
        });

        tbody.innerHTML = html;

        // Calcular estadísticas desde los datos cargados
        const stats = {
            total: encuestas.length,
            activas: encuestas.filter(e => e.estado === 'activa').length,
            borradores: encuestas.filter(e => e.estado === 'borrador').length,
            inactivas: encuestas.filter(e => e.estado === 'inactiva').length
        };

        calcularEstadisticasDesdeEncuestas(encuestas);
        console.log(`✅ Mostradas ${encuestas.length} encuestas y actualizadas estadísticas`);
    }


    document.addEventListener('DOMContentLoaded', function() {
        console.log('🚀 === SISTEMA DE ENCUESTAS INICIADO ===');
        console.log('🔗 API Base:', API_BASE);

        // Cargar encuestas y estadísticas al inicio
        cargarEncuestas();
        cargarEstadisticasEncuestas(); // ← AGREGAR ESTA LÍNEA

        // Configurar botón agregar pregunta
        const btnAgregar = document.getElementById('btnAgregarPregunta');
        if (btnAgregar) {
            btnAgregar.addEventListener('click', agregarPregunta);
        } else {
            console.error('❌ No se encontró el botón btnAgregarPregunta');
        }

        console.log('✅ Sistema inicializado correctamente');
    });

    function showEncuestaSection(section) {
        console.log(`🔄 Cambiando a sección: ${section}`);
        document.querySelectorAll('.section').forEach(sec => {
            sec.style.display = 'none';
        });

        const targetSection = document.querySelector(`.section-${section.toLowerCase()}`);
        if (targetSection) {
            targetSection.style.display = 'block';
        }

        if (section === 'A') {
            cargarEncuestas();
            limpiarFiltros(); // ← AGREGAR ESTA LÍNEA
        } else if (section === 'B') {
            // Resetear formulario
            document.getElementById('formEncuesta').reset();
            document.getElementById('preguntas-container').innerHTML = '';
            agregarPregunta();
        }
    }


    // =========================
    // GESTIÓN DE PREGUNTAS
    // =========================
    let preguntaCount = 0;

    function agregarPregunta() {
        preguntaCount++;
        const template = document.getElementById('template-pregunta');
        const clone = template.content.cloneNode(true);

        const preguntaCard = clone.querySelector('.pregunta-card');
        const btnEliminar = clone.querySelector('.btnEliminarPregunta');
        const btnAgregarOpcion = clone.querySelector('.btnAgregarOpcion');
        const tipoPregunta = clone.querySelector('.tipo-pregunta');
        const opcionesContainer = clone.querySelector('.opciones-container');

        // Actualizar número
        clone.querySelector('.numero-pregunta').textContent = preguntaCount;

        // Eventos
        btnEliminar.addEventListener('click', function() {
            console.log('🗑️ Eliminando pregunta');
            preguntaCard.remove();
            actualizarNumerosPreguntas();
        });

        btnAgregarOpcion.addEventListener('click', function() {
            console.log('➕ Agregando opción');
            agregarOpcion(this.closest('.opciones-container').querySelector('.opciones-list'));
        });

        tipoPregunta.addEventListener('change', function() {
            console.log('🔄 Cambiando tipo a:', this.value);
            const opcionesContainer = this.closest('.pregunta-card').querySelector('.opciones-container');
            opcionesContainer.style.display = this.value === 'texto_libre' ? 'none' : 'block';

            if (this.value === 'texto_libre') {
                opcionesContainer.querySelector('.opciones-list').innerHTML = '';
            }
        });

        // Estado inicial - agregar 2 opciones para tipos que las necesitan
        if (tipoPregunta.value !== 'texto_libre') {
            const opcionesList = opcionesContainer.querySelector('.opciones-list');
            agregarOpcion(opcionesList);
            agregarOpcion(opcionesList);
        } else {
            opcionesContainer.style.display = 'none';
        }

        document.getElementById('preguntas-container').appendChild(clone);
        actualizarNumerosPreguntas();
        console.log(`📝 Pregunta ${preguntaCount} agregada`);
    }

    function agregarOpcion(container) {
        const opcionDiv = document.createElement('div');
        opcionDiv.className = 'input-group mb-2';
        opcionDiv.innerHTML = `
            <input type="text" class="form-control opcion-input" placeholder="Texto de la opción" required>
            <button type="button" class="btn btn-outline-danger btnEliminarOpcion">
                <i class="fas fa-times"></i>
            </button>
        `;

        opcionDiv.querySelector('.btnEliminarOpcion').addEventListener('click', function() {
            if (container.children.length > 1) {
                opcionDiv.remove();
                console.log('❌ Opción eliminada');
            } else {
                mostrarMensaje('warning', 'Debe haber al menos una opción');
            }
        });

        container.appendChild(opcionDiv);
        console.log('✅ Opción agregada');
    }

    function actualizarNumerosPreguntas() {
        document.querySelectorAll('.pregunta-card').forEach((card, index) => {
            card.querySelector('.numero-pregunta').textContent = index + 1;
        });
        console.log(`🔢 Numeros actualizados: ${document.querySelectorAll('.pregunta-card').length} preguntas`);
    }

    // FORMULARIO - CON DEBUG COMPLETO

    document.getElementById('formEncuesta').addEventListener('submit', async function(e) {
        e.preventDefault();
        console.log('🔄 === INICIANDO ENVÍO DE ENCUESTA ===');

        const submitBtn = document.getElementById('crear_encuesta');
        const originalText = submitBtn.innerHTML;

        try {
            // 1. DESHABILITAR BOTÓN
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';

            // 2. VALIDAR DATOS BÁSICOS
            const titulo = document.querySelector('[name="titulo"]').value.trim();
            if (!titulo) {
                throw new Error('El título es requerido');
            }

            // 3. RECOGER DATOS BÁSICOS
            const datos = {
                titulo: titulo,
                clasificacion: document.querySelector('[name="clasificacion"]').value,
                descripcion: document.querySelector('[name="descripcion"]').value.trim(),
                estado: document.querySelector('[name="estado"]').value,
                fecha_inicio: document.querySelector('[name="fecha_inicio"]').value,
                fecha_fin: document.querySelector('[name="fecha_fin"]').value,
                anonima: document.querySelector('[name="anonima"]').checked ? 1 : 0,
                _token: document.querySelector('[name="_token"]').value
            };

            console.log('📋 Datos básicos:', datos);

            // 4. RECOGER PREGUNTAS
            datos.preguntas = [];
            const preguntasCards = document.querySelectorAll('.pregunta-card');

            if (preguntasCards.length === 0) {
                throw new Error('Debe agregar al menos una pregunta');
            }

            preguntasCards.forEach((card, index) => {
                const textoPregunta = card.querySelector('.texto-pregunta').value.trim();
                const tipoPregunta = card.querySelector('.tipo-pregunta').value;
                const obligatoria = card.querySelector('.obligatoria').checked;

                console.log(`📝 Procesando pregunta ${index + 1}:`, {
                    textoPregunta,
                    tipoPregunta,
                    obligatoria
                });

                if (!textoPregunta) {
                    throw new Error(`La pregunta ${index + 1} no tiene texto`);
                }

                const pregunta = {
                    texto: textoPregunta,
                    tipo: tipoPregunta,
                    obligatoria: obligatoria,
                    opciones: []
                };

                // Recoger opciones si no es texto libre
                if (tipoPregunta !== 'texto_libre') {
                    const opcionesInputs = card.querySelectorAll('.opcion-input');
                    opcionesInputs.forEach((input, opcIndex) => {
                        const textoOpcion = input.value.trim();
                        if (textoOpcion) {
                            pregunta.opciones.push(textoOpcion);
                            console.log(`   📌 Opción ${opcIndex + 1}:`, textoOpcion);
                        }
                    });

                    // Validar que tenga al menos 2 opciones
                    if (pregunta.opciones.length < 2) {
                        throw new Error(
                            `La pregunta "${textoPregunta}" debe tener al menos 2 opciones válidas`
                        );
                    }
                }

                datos.preguntas.push(pregunta);
            });

            console.log('📦 Todas las preguntas:', datos.preguntas);

            // 5. PREPARAR FORM DATA
            const formData = new FormData();
            for (const key in datos) {
                if (key === 'preguntas') {
                    formData.append(key, JSON.stringify(datos[key]));
                } else {
                    formData.append(key, datos[key]);
                }
            }

            // 6. DEBUG: Mostrar qué se envía
            console.log('📤 Enviando FormData:');
            for (let [key, value] of formData.entries()) {
                console.log(`   ${key}:`, value);
            }

            // 7. ENVIAR AL SERVIDOR
            console.log('🚀 Enviando petición a:', `${API_BASE}/encuestas`);
            const response = await fetch(`${API_BASE}/encuestas`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                    // NO incluir Content-Type para FormData
                },
                body: formData
            });

            console.log('📨 Respuesta HTTP:', response.status, response.statusText);

            // 8. PROCESAR RESPUESTA
            const result = await response.json();
            console.log('📩 Respuesta JSON:', result);

            if (result.success) {
                mostrarMensaje('success', '✅ Encuesta creada correctamente');
                console.log('🎉 Encuesta creada exitosamente');

                // Limpiar formulario
                this.reset();
                document.getElementById('preguntas-container').innerHTML = '';
                preguntaCount = 0;

                // Volver a lista después de 1 segundo
                setTimeout(() => {
                    showEncuestaSection('A');
                }, 1000);

            } else {
                let errorMsg = result.message || 'Error desconocido';
                if (result.errors) {
                    errorMsg += ' - ' + JSON.stringify(result.errors);
                }
                throw new Error(errorMsg);
            }

        } catch (error) {
            console.error('❌ ERROR COMPLETO:', error);
            mostrarMensaje('error', `❌ Error: ${error.message}`);
        } finally {
            // Rehabilitar botón
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            console.log('🏁 Proceso de envío finalizado');
        }
    });

    // =========================
    // BOTÓN AGREGAR PREGUNTA
    // =========================
    document.getElementById('btnAgregarPregunta').addEventListener('click', function() {
        console.log('🔼 Agregando nueva pregunta...');
        agregarPregunta();
    });

    // =========================
    // OTRAS FUNCIONES
    // =========================
    async function eliminarEncuesta(id) {
        if (!confirm('¿Estás seguro de que deseas eliminar esta encuesta?\nEsta acción no se puede deshacer.')) {
            return;
        }

        try {
            console.log('🗑️ Eliminando encuesta ID:', id);
            const response = await fetch(`${API_BASE}/encuestas/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('[name="_token"]').value,
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();
            console.log('📩 Respuesta eliminación:', result);

            if (result.success) {
                mostrarMensaje('success', '✅ Encuesta eliminada correctamente');
                cargarEncuestas();
                cargarEstadisticasEncuestas(); // ← AGREGAR ESTA LÍNEA
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Error eliminando:', error);
            mostrarMensaje('error', '❌ Error al eliminar encuesta');
        }
    }

    // SECCION VER ENCUESTAS
    async function verEncuesta(id) {
        try {
            console.log(`👁️ Solicitando encuesta ID: ${id}`);
            const response = await fetch(`${API_BASE}/encuestas/${id}`);

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            const text = await response.text();
            console.log('📄 Respuesta del servidor (texto):', text.substring(0, 500));

            // Intenta parsear como JSON
            let result;
            try {
                result = JSON.parse(text);
            } catch (e) {
                console.error('❌ Error al parsear JSON:', e);

                // Si es HTML (error de Laravel), mostrar mensaje
                if (text.includes('<!DOCTYPE html>')) {
                    mostrarMensaje('error',
                        'El servidor devolvió una página HTML en lugar de JSON. Verifica el endpoint de la API.'
                    );
                    return;
                }
                throw new Error('La respuesta no es JSON válido');
            }

            if (result.success) {
                mostrarVistaEncuesta(result.data);
                showEncuestaSection('D');
            } else {
                throw new Error(result.message || 'Error en la respuesta del servidor');
            }
        } catch (error) {
            console.error('❌ Error al cargar encuesta:', error);
            mostrarMensaje('error', `Error al cargar encuesta: ${error.message}`);
        }
    }
    // Función para mostrar vista completa de encuesta
    function mostrarVistaEncuesta(encuesta) {
        const container = document.getElementById('view-encuesta-container');

        // Mapeo de clasificaciones
        const clasificacionesMap = {
            onboarding: 'Onboarding',
            evaluacion_jerarquica_90: 'Evaluación Jerárquica 90°',
            clima_laboral: 'Clima Laboral',
            evaluacion_desempeno: 'Evaluación de Desempeño'
        };

        // Mapeo de tipos de pregunta
        const tipoPreguntaMap = {
            opcion_unica: 'Opción única',
            opcion_multiple: 'Opción múltiple',
            texto_libre: 'Texto libre',
            escala: 'Escala'
        };

        let preguntasHTML = '';
        if (encuesta.preguntas && encuesta.preguntas.length > 0) {
            preguntasHTML = encuesta.preguntas.map((pregunta, index) => {
                let opcionesHTML = '';
                if (pregunta.opciones && pregunta.opciones.length > 0) {
                    if (pregunta.tipo === 'escala') {
                        // Mostrar opciones de escala de forma horizontal
                        opcionesHTML = `
                            <div class="mt-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted"><strong>Opciones:</strong></small>
                                </div>
                                <div class="d-flex gap-2 flex-wrap">
                                    ${pregunta.opciones.map(opcion => 
                                        `<span class="badge bg-light text-dark border">${opcion.texto}</span>`
                                    ).join('')}
                                </div>
                            </div>
                        `;
                    } else {
                        // Mostrar opciones normales
                        opcionesHTML = `
                            <div class="mt-3">
                                <strong class="d-block mb-2">Opciones:</strong>
                                <ul class="list-group list-group-flush">
                                    ${pregunta.opciones.map(opcion => 
                                        `<li class="list-group-item">${opcion.texto}</li>`
                                    ).join('')}
                                </ul>
                            </div>
                        `;
                    }
                }

                const tipoColor = {
                    'opcion_unica': 'primary',
                    'opcion_multiple': 'info',
                    'texto_libre': 'warning',
                    'escala': 'success'
                } [pregunta.tipo] || 'secondary';

                return `
                <div class="card mb-4 border-start border-${tipoColor}" style="border-start-width: 4px !important;">
                    <div class="card-header bg-light">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1"><span class="badge bg-${tipoColor} me-2">${index + 1}</span> ${escapeHtml(pregunta.texto)}</h6>
                                <small class="text-muted">
                                    <i class="fas fa-tag me-1"></i>${tipoPreguntaMap[pregunta.tipo] || pregunta.tipo}
                                    ${pregunta.obligatoria ? '<span class="ms-2"><i class="fas fa-asterisk text-danger"></i> Obligatoria</span>' : ''}
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        ${opcionesHTML}
                    </div>
                </div>
            `;
            }).join('');
        } else {
            preguntasHTML =
                '<div class="alert alert-info"><i class="fas fa-info-circle me-2"></i>No hay preguntas en esta encuesta.</div>';
        }


        const Color = {
            'onboarding': 'primary',
            'evaluacion_jerarquica_90': 'info',
            'clima_laboral': 'success',
            'evaluacion_desempeno': 'warning'
        } [encuesta.clasificacion] || 'secondary';


        container.innerHTML = `
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="flex-grow-1">
                        <h2 class="mb-3">${escapeHtml(encuesta.titulo)}</h2>
                        
                        <div class="mb-3">
                            <span class="badge bg-${encuesta.estado === 'activa' ? 'success' : encuesta.estado === 'borrador' ? 'warning' : 'danger'} me-2">
                                ${encuesta.estado.toUpperCase()}
                            </span>
                            <span class="badge bg-${Color} me-2">
                                ${clasificacionesMap[encuesta.clasificacion] || encuesta.clasificacion || 'Sin clasificación'}
                            </span>
                            ${encuesta.anonima ? '<span class="badge bg-secondary"><i class="fas fa-usuario-secret me-1"></i>Anónima</span>' : ''}
                        </div>

                        ${encuesta.descripcion ? `
                            <div class="alert alert-light border-start border-${Color} border-3">
                                <p class="mb-0">${escapeHtml(encuesta.descripcion)}</p>
                            </div>
                        ` : ''}

                        <div class="row text-muted small mt-3">
                            ${encuesta.fecha_inicio ? `
                                <div class="col-auto">
                                    <i class="fas fa-calendar-alt me-1"></i><strong>Inicio:</strong> ${new Date(encuesta.fecha_inicio).toLocaleDateString('es-MX')}
                                </div>
                            ` : ''}
                            ${encuesta.fecha_fin ? `
                                <div class="col-auto">
                                    <i class="fas fa-calendar-times me-1"></i><strong>Fin:</strong> ${new Date(encuesta.fecha_fin).toLocaleDateString('es-MX')}
                                </div>
                            ` : ''}
                            <div class="col-auto">
                                <i class="fas fa-clock me-1"></i><strong>Creada:</strong> ${new Date(encuesta.created_at).toLocaleDateString('es-MX')}
                            </div>
                        </div>
                    </div>
                    
                    <button class="btn btn-secondary btn-sm ms-3" onclick="showEncuestaSection('A')">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </button>
                </div>

                <hr class="my-4">

                <!-- PREGUNTAS -->
                <div>
                    <h4 class="mb-4">
                        <i class="fas fa-question-circle me-2 text-primary"></i>Preguntas 
                        <span class="badge bg-primary ms-2">${encuesta.preguntas ? encuesta.preguntas.length : 0}</span>
                    </h4>
                    ${preguntasHTML}
                </div>
            </div>
        </div>
    `;
    }

    // Función auxiliar para formatear fecha
    function formatDateForInput(dateString) {
        if (!dateString) return '';
        const date = new Date(dateString);
        return date.toISOString().split('T')[0];
    }
    // Función para editar encuesta (VERSIÓN COMPLETA)
    async function editarEncuesta(id) {
        try {
            console.log(`✏️ Solicitando encuesta para editar ID: ${id}`);

            // Mostrar indicador de carga
            mostrarMensaje('info', 'Cargando encuesta para editar...');

            // 1. INTENTAR OBTENER LOS DATOS DE LA ENCUESTA
            let response = await fetch(`${API_BASE}/encuestas/${id}`);

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            const result = await response.json();
            console.log('📄 Respuesta del servidor:', result);

            if (result.success && result.data) {
                // 2. CARGAR EL FORMULARIO DE EDICIÓN
                await cargarFormularioEdicionCompleto(result.data);

                // 3. MOSTRAR LA SECCIÓN DE EDICIÓN
                showEncuestaSection('C');

                // 4. MOSTRAR MENSAJE DE ÉXITO
                mostrarMensaje('success', 'Encuesta cargada para editar correctamente');

                console.log(`✅ Encuesta ${id} cargada para edición`);
            } else {
                throw new Error(result.message || 'No se pudo obtener los datos de la encuesta');
            }

        } catch (error) {
            console.error('❌ Error al cargar encuesta para editar:', error);

            // Intentar cargar datos de respaldo desde localStorage
            const encuestaBackup = buscarEncuestaEnCache(id);
            if (encuestaBackup) {
                console.log('📦 Usando datos de respaldo desde cache');
                await cargarFormularioEdicionCompleto(encuestaBackup);
                showEncuestaSection('C');
                mostrarMensaje('warning', 'Encuesta cargada desde cache (modo offline)');
            } else {
                mostrarMensaje('error', `Error al cargar la encuesta: ${error.message}`);

                // Redirigir a visualización como fallback
                mostrarMensaje('info', 'Redirigiendo a vista de lectura...');
                setTimeout(() => verEncuesta(id), 1500);
            }
        }
    }

    // SECCCCION DE VER RESPUESTAS ----
    let encuestaActualId = null;
    let respuestaActualData = null; // Almacena los datos de la respuesta actual para exportar PDF
    let filtrosActuales = {
        area: '',
        fecha: ''
    };

    async function verRespuestas(encuestaId, filtros = {}) {
        try {
            // si cambiamos de encuesta limpiamos los filtros anteriores
            if (encuestaActualId !== encuestaId) {
                filtrosActuales = {
                    area: '',
                    fecha: ''
                };
                const sel = document.getElementById('filtro-area');
                if (sel) sel.value = '';
                const inp = document.getElementById('filtro-fecha');
                if (inp) inp.value = '';
            }
            encuestaActualId = encuestaId;
            // asegurar que el selector contiene las áreas fijas
            actualizarOpcionesArea();
            mostrarMensaje('info', 'Cargando respuestas...');

            let url = `${API_BASE}/encuestas/${encuestaId}/respuestas`;
            const params = new URLSearchParams();
            if (filtros.area) params.append('area', filtros.area);
            if (filtros.fecha) params.append('fecha', filtros.fecha);
            if (params.toString()) url += '?' + params.toString();

            // Primero cargar las respuestas básicas
            const response = await fetch(url);
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const result = await response.json();
            if (result.success) {
                // Limpiar contenedor y cargar
                document.getElementById('respuestas-container').innerHTML = '';

                // Obtener estadísticas también
                const statsResponse = await fetch(`${API_BASE}/encuestas/${encuestaId}/estadisticas`);
                let estadisticasData = null;
                if (statsResponse.ok) {
                    const statsResult = await statsResponse.json();
                    if (statsResult.success) {
                        estadisticasData = statsResult.data;
                    }
                }

                await cargarRespuestas(result.data, estadisticasData);

                // Mostrar la sección de estadísticas con filtros
                mostrarSeccionEstadisticas();

                showEncuestaSection('F');
                mostrarMensaje('success', 'Respuestas cargadas');
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('❌ Error:', error);
            mostrarMensaje('error', error.message);
        }
    }

    function mostrarSeccionEstadisticas() {
        const section = document.getElementById('estadisticas-section');
        if (section) {
            section.classList.remove('d-none');
        }
    }

    function ocultarSeccionEstadisticas() {
        const section = document.getElementById('estadisticas-section');
        if (section) {
            section.classList.add('d-none');
        }
    }

    function abrirModalGraficos(encuestaId = null) {
        // Eliminar modal previo si existe
        const existingModal = document.getElementById('modalGraficos');
        if (existingModal) existingModal.remove();

        // Usar datos guardados o el parámetro
        const data = window.graficosData;

        if (!data || !data.estadisticas) {
            console.warn('No hay datos de gráficas para esta encuesta');
            mostrarMensaje('warning', 'No hay datos suficientes para mostrar gráficas');
            return;
        }

        const encuestaIdToUse = encuestaId || data.encuestaId;
        const estadisticas = data.estadisticas;
        const preguntas = data.preguntas || {}; // Obtener textos de preguntas

        // Plantilla del modal
        const modalHTML = `
        <div class="modal fade" id="modalGraficos" tabindex="-1" aria-labelledby="modalGraficosLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalGraficosLabel">
                            <i class="fas fa-chart-bar me-2"></i>Estadísticas de respuestas
                        </h5>
                        <div>
                            <button class="btn btn-sm btn-outline-secondary me-2" onclick="exportarEstadisticasPDF()">
                                <i class="fas fa-file-pdf me-1"></i> PDF
                            </button>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                    </div>
                    <div class="modal-body" id="modalGraficosBody">
                        <div id="graficos-container" class="row"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    `;

        document.body.insertAdjacentHTML('beforeend', modalHTML);

        // Renderizar gráficas
        renderGraphsInModal(estadisticas, preguntas);

        const modal = new bootstrap.Modal(document.getElementById('modalGraficos'));
        modal.show();

        // Limpiar al cerrar
        document.getElementById('modalGraficos').addEventListener('hidden.bs.modal', function() {
            this.remove();
        });
    }

    function renderGraphsInModal(estadisticasPorPregunta, preguntas = {}) {
        const graficosContainer = document.getElementById('graficos-container');
        graficosContainer.innerHTML = '';

        if (!estadisticasPorPregunta || Object.keys(estadisticasPorPregunta).length === 0) {
            graficosContainer.innerHTML =
                '<div class="col-12"><div class="alert alert-info">No hay suficientes datos para mostrar gráficas.</div></div>';
            return;
        }

        // Tipos permitidos: solo opción única y escala (se repiten para asegurarnos)
        const tiposPermitidos = ['opcion_unica', 'escala'];

        Object.entries(estadisticasPorPregunta).forEach(([preguntaId, stats], index) => {
            // DEBUG: vigilar cada pregunta procesada
            console.log('🔎 Procesando gráfica para pregunta', preguntaId, stats);

            // ✅ FILTRO: solo continuar si el tipo está en los permitidos
            if (!tiposPermitidos.includes(stats.tipo)) return;


            // si se trata de escala convertimos cualquier distribución/array a "conteo" para unificar
            // Normalizar datos de escala — reemplaza el bloque if(stats.tipo === 'escala')
            if (stats.tipo === 'escala') {
                if (!stats.conteo || Object.keys(stats.conteo).length === 0) {
                    stats.conteo = stats.distribucion || {};
                }
            }

            // Obtener labels y datos a partir de conteo (se usa para ambos tipos)
            let labels = [];
            let data = [];
            if (stats.conteo) {
                labels = Object.keys(stats.conteo);
                data = Object.values(stats.conteo);
            }

            if (labels.length === 0) return;

            // Encontrar el índice de la respuesta más popular
            const maxValue = Math.max(...data);
            const maxIndex = data.indexOf(maxValue);

            // Obtener texto de la pregunta
            const preguntaTexto = preguntas[preguntaId] || `Pregunta #${index + 1}`;

            const preguntaCard = document.createElement('div');
            preguntaCard.className = 'col-md-6 mb-4';
            preguntaCard.innerHTML = `
                <div class="card h-100">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-secondary rounded-circle d-flex align-items-center justify-content-center"
                                style="width:28px;height:28px;font-size:0.85rem;">${index + 1}</span>
                            <strong>${escapeHtml(preguntaTexto.substring(0, 50))}${preguntaTexto.length > 50 ? '...' : ''}</strong>
                            <span class="badge bg-secondary">${stats.tipo === 'escala' ? 'Escala' : 'Opción única'}</span>
                        </div>
                        <span class="badge bg-success">
                            <i class="fas fa-star me-1"></i>Top: ${labels[maxIndex]} (${maxValue})
                        </span>
                    </div>
                    <div class="card-body"><canvas id="chart-preg-${preguntaId}" width="400" height="200"></canvas></div>
                </div>
            `;
            graficosContainer.appendChild(preguntaCard);

            const ctx = document.getElementById(`chart-preg-${preguntaId}`).getContext('2d');

            // Colores: la respuesta más popular en verde, las demás en azul
            const backgroundColors = data.map((value, i) => {
                if (i === maxIndex && value === maxValue) {
                    return 'rgba(40, 167, 69, 0.7)'; // Verde
                }
                return 'rgba(54, 162, 235, 0.5)'; // Azul
            });

            const borderColors = data.map((value, i) => {
                if (i === maxIndex && value === maxValue) {
                    return 'rgba(40, 167, 69, 1)';
                }
                return 'rgba(54, 162, 235, 1)';
            });

            new Chart(ctx, {
                type: 'doughnut', // Puedes cambiarlo a 'bar' si prefieres
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Respuestas',
                        data: data,
                        backgroundColor: backgroundColors,
                        borderColor: borderColors,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            display: true
                        },
                        tooltip: {
                            callbacks: {
                                afterLabel: function(context) {
                                    const total = data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((context.raw / total) * 100)
                                        .toFixed(1) : 0;
                                    const isTop = context.dataIndex === maxIndex;
                                    return isTop ? `⭐ Respuesta más popular (${percentage}%)` :
                                        `${percentage}%`;
                                }
                            }
                        }
                    }
                }
            });
        });

        // Si después del filtro no hay gráficas, mostrar mensaje
        if (graficosContainer.children.length === 0) {
            graficosContainer.innerHTML =
                '<div class="col-12"><div class="alert alert-info">No hay preguntas de opción única o escala para mostrar.</div></div>';
        }
    }

    // Función para renderizar respuestas de texto libre
    function renderTextResponses(respuestas) {
        if (!respuestas || respuestas.length === 0) {
            return '<p class="text-muted">No hay respuestas de texto libre.</p>';
        }

        return respuestas.map(r => `
            <div class="border-bottom py-2">
                <i class="fas fa-quote-left text-muted me-2"></i>
                ${escapeHtml(r.texto || r)}
            </div>
        `).join('');
    }

    /**
     * Llena el selector de áreas con la lista fija de departamentos.
     * Este método ignora cualquier dato externo; utiliza el catálogo especificado.
     */
    function actualizarOpcionesArea() {
        const select = document.getElementById('filtro-area');
        if (!select) return;
        const lista = [
            'Marketing',
            'Ventas',
            'Atención al Cliente',
            'Operaciones',
            'Recursos Humanos',
            'Tecnología',
            'Finanzas',
            'Seguridad'
        ];
        select.innerHTML = '<option value="">Todas las áreas</option>';
        lista.forEach(area => {
            const opt = document.createElement('option');
            opt.value = area;
            opt.textContent = area;
            select.appendChild(opt);
        });
    }

    function limpiarFiltros() {
        filtrosActuales.area = '';
        filtrosActuales.fecha = '';
        const sel = document.getElementById('filtro-area');
        if (sel) sel.value = '';
        const inp = document.getElementById('filtro-fecha');
        if (inp) inp.value = '';
        if (encuestaActualId) {
            verRespuestas(encuestaActualId, filtrosActuales);
        }
    }

    function filtrarPorArea() {
        const area = document.getElementById('filtro-area').value;
        filtrosActuales.area = area;
        verRespuestas(encuestaActualId, filtrosActuales);
    }

    function filtrarPorFecha() {
        const fecha = document.getElementById('filtro-fecha').value;
        filtrosActuales.fecha = fecha;
        verRespuestas(encuestaActualId, filtrosActuales);
    }

    // Función para cargar y mostrar respuestas
    async function cargarRespuestas(data, estadisticasData = null) {
        const container = document.getElementById('respuestas-container');
        const {
            encuesta,
            respuestas,
            estadisticas
        } = data;

        // Guardar preguntas de la encuesta para uso posterior en verDetalleRespuesta
        window.preguntasEncuesta = encuesta.preguntas || [];

        // preparar el selector con áreas fijas en cada carga
        actualizarOpcionesArea();

        // Guardar estadísticas para usar después
        if (estadisticasData && estadisticasData.estadisticas && estadisticasData.estadisticas.por_pregunta) {
            window.estadisticasDetalladas = estadisticasData.estadisticas.por_pregunta;
            // Crear mapeo de preguntas para mostrar texto en gráficos
            const preguntasMap = {};
            if (encuesta.preguntas) {
                encuesta.preguntas.forEach(p => {
                    preguntasMap[p.id] = p.texto;
                });
            }
            window.graficosData = {
                encuestaId: encuesta.id,
                estadisticas: estadisticasData.estadisticas.por_pregunta,
                preguntas: preguntasMap
            };
        } else if (estadisticas && estadisticas.por_pregunta) {
            window.estadisticasDetalladas = estadisticas.por_pregunta;
            // Crear mapeo de preguntas para mostrar texto en gráficos
            const preguntasMap = {};
            if (encuesta.preguntas) {
                encuesta.preguntas.forEach(p => {
                    preguntasMap[p.id] = p.texto;
                });
            }
            window.graficosData = {
                encuestaId: encuesta.id,
                estadisticas: estadisticas.por_pregunta,
                preguntas: preguntasMap
            };
        } else {
            window.estadisticasDetalladas = null;
            window.graficosData = null;
        }

        // actualizar título y descripción estáticos
        if (document.getElementById('stat-titulo')) {
            document.getElementById('stat-titulo').textContent = encuesta.titulo || '';
        }
        if (document.getElementById('stat-descripcion')) {
            document.getElementById('stat-descripcion').textContent = encuesta.descripcion || '';
        }
        // siempre actualizar estadísticas aunque no haya respuestas
        if (document.getElementById('stat-total-respuestas')) {
            document.getElementById('stat-total-respuestas').textContent = estadisticas?.total_respuestas || (
                respuestas?.data?.length || 0);
        }
        if (document.getElementById('stat-registradas')) {
            document.getElementById('stat-registradas').textContent = respuestas?.data?.length || 0;
        }
        if (document.getElementById('stat-actualizacion')) {
            document.getElementById('stat-actualizacion').textContent = new Date().toLocaleDateString('es-MX');
        }

        if (!respuestas || respuestas.data.length === 0) {
            container.innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Esta encuesta aún no tiene respuestas.
            </div>
            `;
            return;
        }

        // Información del encabezado
        let html = `
    
        <!-- Lista de respuestas -->
        <div>
            <h4 class="mb-4">
                <i class="fas fa-comments me-2 text-info"></i>Respuestas Recibidas
                <span class="badge bg-info ms-2">${respuestas.data.length}</span>
            </h4>
    `;

        respuestas.data.forEach((respuesta, index) => {
            const fecha = new Date(respuesta.created_at).toLocaleDateString('es-MX');
            const hora = new Date(respuesta.created_at).toLocaleTimeString('es-MX');

            // Obtener nombre del respondiente - puede estar en diferentes campos
            const respondiente = respuesta.nombre ||
                respuesta.usuario?.nombre ||
                respuesta.usuario?.nombre ||
                respuesta.respondiente ||
                'Anónimo';

            // Obtener área
            const area = respuesta.area ||
                respuesta.usuario?.area ||
                respuesta.usuario?.area ||
                'No especificado';

            // Contar respuestas contestadas
            const respuestasContestadas = respuesta.detalles?.length || 0;

            html += `
            <div class="card mb-3 border-start border-info" style="border-start-width: 4px !important;">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">
                                <span class="badge bg-info me-2">#${respuesta.id}</span>
                                <i class="fas fa-user me-1"></i><strong>${escapeHtml(respondiente)}</strong>
                            </h6>
                            <small class="text-muted">
                                <i class="fas fa-building me-1"></i>${escapeHtml(area)} • 
                                <i class="fas fa-calendar me-1"></i>${fecha} ${hora}
                            </small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" onclick="verDetalleRespuesta(${respuesta.id})">
                            <i class="fas fa-eye me-1"></i> Ver Detalle
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="progress mb-2" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-check-circle text-success me-1"></i>
                        Respondió <strong>${respuestasContestadas} pregunta(s)</strong>
                    </small>
                </div>
            </div>
        `;
        });

        html += `</div>`;

        container.innerHTML = html;
    }


    async function exportarEstadisticasPDF() {
        const {
            jsPDF
        } = window.jspdf;

        await new Promise(resolve => setTimeout(resolve, 400));

        const doc = new jsPDF('p', 'mm', 'a4');
        const pageWidth = doc.internal.pageSize.getWidth();
        const pageHeight = doc.internal.pageSize.getHeight();
        const margen = 15;
        const anchoUtil = pageWidth - margen * 2;

        // ── Encabezado ──────────────────────────────────────────────
        doc.setFillColor(67, 97, 238);
        doc.rect(0, 0, pageWidth, 28, 'F');
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(17);
        doc.setFont('helvetica', 'bold');
        const titulo = document.querySelector('#titulo-encuesta-respuesta')?.textContent?.trim() || 'Encuesta';
        doc.text(`Estadísticas: ${titulo}`, margen, 17);
        doc.setFontSize(9);
        doc.setFont('helvetica', 'normal');
        doc.text(`Generado: ${new Date().toLocaleString('es-MX')}`, margen, 25);

        let y = 38;

        const graficos = document.querySelectorAll('#graficos-container canvas');

        if (graficos.length === 0) {
            doc.setTextColor(100, 100, 100);
            doc.setFontSize(12);
            doc.text('No hay gráficas disponibles.', margen, y);
            doc.save(`estadisticas_${titulo.replace(/\s+/g, '_')}.pdf`);
            return;
        }

        // ── Mapeo de IDs a número real de pregunta ───────────────────
        const preguntasOrdenadas = window.graficosData?.preguntas || {};
        const preguntaIds = Object.keys(preguntasOrdenadas);

        const col = (anchoUtil - 9) / 2;

        for (let i = 0; i < graficos.length; i++) {
            const canvas = graficos[i];

            const cw = canvas.width || 400;
            const ch = canvas.height || 400;
            const ratio = ch / cw;
            const alto = col * ratio;

            const esIzquierda = i % 2 === 0;
            const x = margen + (esIzquierda ? 0 : col + 6);

            if (esIzquierda && i > 0) {
                const canvasPrev = graficos[i - 1];
                const ratioPrev = (canvasPrev.height || 400) / (canvasPrev.width || 400);
                const altoPrev = col * ratioPrev;
                y += altoPrev + 18;
            }

            if (y + alto + 8 > pageHeight - margen) {
                doc.addPage();
                y = margen;
            }

            // ── Número REAL de la pregunta ───────────────────────────
            const canvasId = canvas.id.replace('chart-preg-', '');
            const numeroPregunta = preguntaIds.indexOf(canvasId) + 1;
            const textoLabel = preguntasOrdenadas[canvasId] ||
                canvas.closest('.card')?.querySelector('.card-header strong')?.textContent?.trim() ||
                `Pregunta ${numeroPregunta}`;

            // Badge azul con número
            doc.setFillColor(67, 97, 238);
            doc.roundedRect(x, y - 6, 6, 6, 1, 1, 'F');

            doc.setTextColor(255, 255, 255);
            doc.setFontSize(12);
            doc.setFont('helvetica', 'bold');
            doc.text(`${numeroPregunta}`, x + 3, y - 1.5, {
                align: 'center'
            });

            // Texto de la pregunta
            doc.setTextColor(50, 50, 50);
            doc.setFontSize(8);
            doc.setFont('helvetica', 'bold');
            doc.text(textoLabel.substring(0, 50), x + 8, y - 1.5);

            // Borde
            doc.setDrawColor(220, 220, 220);
            doc.setLineWidth(0.3);
            doc.roundedRect(x, y, col, alto, 2, 2);

            // Imagen
            try {
                const imgData = canvas.toDataURL('image/png', 1.0);
                doc.addImage(imgData, 'PNG', x, y, col, alto);
            } catch (err) {
                console.warn(`No se pudo capturar canvas ${i}:`, err);
                doc.setTextColor(200, 50, 50);
                doc.setFontSize(8);
                doc.text('Error al capturar gráfica', x + 5, y + alto / 2);
            }
        }

        // ── Pie de página ────────────────────────────────────────────
        const totalPaginas = doc.internal.getNumberOfPages();
        for (let p = 1; p <= totalPaginas; p++) {
            doc.setPage(p);
            doc.setFontSize(8);
            doc.setTextColor(150, 150, 150);
            doc.setFont('helvetica', 'normal');
            doc.text(`Página ${p} de ${totalPaginas}`, pageWidth / 2, pageHeight - 6, {
                align: 'center'
            });
        }

        doc.save(`estadisticas_${titulo.replace(/\s+/g, '_')}.pdf`);
    }
    // =============================================
    // EXPORTAR LISTA DE RESPUESTAS A PDF
    // =============================================
    async function exportarListaRespuestasPDF() {
        const {
            jsPDF
        } = window.jspdf;
        const doc = new jsPDF('l', 'mm', 'a4'); // landscape para más columnas
        const pageWidth = doc.internal.pageSize.getWidth();
        const pageHeight = doc.internal.pageSize.getHeight();
        const margen = 15;

        // Encabezado
        doc.setFillColor(67, 97, 238);
        doc.rect(0, 0, pageWidth, 28, 'F');
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(16);
        doc.setFont('helvetica', 'bold');
        const titulo = document.getElementById('stat-titulo')?.textContent?.trim() || 'Encuesta';
        doc.text(`Respuestas: ${titulo}`, margen, 17);
        doc.setFontSize(9);
        doc.setFont('helvetica', 'normal');
        doc.text(`Generado: ${new Date().toLocaleString('es-MX')}`, margen, 25);

        let y = 38;

        try {
            // Build query parameters from current filters
            const params = new URLSearchParams();
            if (filtrosActuales.area) params.append('area', filtrosActuales.area);
            if (filtrosActuales.fecha) params.append('fecha', filtrosActuales.fecha);

            const queryString = params.toString();
            const url = queryString ?
                `${API_BASE}/encuestas/${encuestaActualId}/respuestas?${queryString}` :
                `${API_BASE}/encuestas/${encuestaActualId}/respuestas`;

            // Obtener respuestas desde la API con filtros aplicados
            const response = await fetch(url);
            const result = await response.json();

            if (!result.success || !result.data?.respuestas?.data?.length) {
                doc.setTextColor(100, 100, 100);
                doc.setFontSize(12);
                doc.text('No hay respuestas disponibles.', margen, y);
                doc.save(`respuestas_${titulo.replace(/\s+/g, '_')}.pdf`);
                return;
            }

            const respuestas = result.data.respuestas.data;
            const encuesta = result.data.encuesta;
            const preguntas = encuesta.preguntas || [];

            // Encabezados de tabla
            const colRespondiente = 50;
            const colArea = 40;
            const colFecha = 35;
            const anchoUtil = pageWidth - margen * 2;
            const colRespuesta = anchoUtil - colRespondiente - colArea - colFecha;

            const dibujarEncabezadoTabla = () => {
                doc.setFillColor(240, 240, 240);
                doc.rect(margen, y, anchoUtil, 8, 'F');
                doc.setTextColor(50, 50, 50);
                doc.setFontSize(8);
                doc.setFont('helvetica', 'bold');
                doc.text('Respondiente', margen + 2, y + 5.5);
                doc.text('Área', margen + colRespondiente + 2, y + 5.5);
                doc.text('Fecha', margen + colRespondiente + colArea + 2, y + 5.5);
                doc.text('Respuestas (resumen)', margen + colRespondiente + colArea + colFecha + 2, y + 5.5);
                y += 10;
            };

            dibujarEncabezadoTabla();

            respuestas.forEach((resp, idx) => {
                const respondiente = resp.nombre || resp.usuario?.nombre || 'Anónimo';
                const area = resp.area || resp.usuario?.area || 'N/A';
                const fecha = new Date(resp.created_at).toLocaleDateString('es-MX');
                const numRespuestas = resp.detalles?.length || 0;
                const resumen = `${numRespuestas} pregunta(s) respondida(s)`;

                // Fila alternada
                if (idx % 2 === 0) {
                    doc.setFillColor(250, 250, 255);
                    doc.rect(margen, y - 1, anchoUtil, 8, 'F');
                }

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(8);
                doc.setTextColor(50, 50, 50);

                doc.text(respondiente.substring(0, 28), margen + 2, y + 5);
                doc.text(area.substring(0, 22), margen + colRespondiente + 2, y + 5);
                doc.text(fecha, margen + colRespondiente + colArea + 2, y + 5);
                doc.text(resumen, margen + colRespondiente + colArea + colFecha + 2, y + 5);

                y += 8;

                // Nueva página si se acaba el espacio
                if (y > pageHeight - 20) {
                    doc.addPage();
                    y = margen;
                    dibujarEncabezadoTabla();
                }
            });

            // ── DETALLE POR PREGUNTA ──────────────────────
            doc.addPage();
            y = margen;

            doc.setFontSize(13);
            doc.setFont('helvetica', 'bold');
            doc.setTextColor(67, 97, 238);
            doc.text('Detalle de Respuestas por Pregunta', margen, y);
            y += 10;

            preguntas.forEach((pregunta, pIdx) => {
                if (y > pageHeight - 30) {
                    doc.addPage();
                    y = margen;
                }

                // Título de pregunta
                doc.setFillColor(67, 97, 238);
                doc.rect(margen, y, anchoUtil, 7, 'F');
                doc.setTextColor(255, 255, 255);
                doc.setFontSize(8);
                doc.setFont('helvetica', 'bold');
                doc.text(`${pIdx + 1}. ${pregunta.texto.substring(0, 90)}`, margen + 2, y + 5);
                y += 9;

                respuestas.forEach((resp) => {
                    const respondiente = resp.nombre || resp.usuario?.nombre || 'Anónimo';
                    const detalle = resp.detalles?.find(d => d.pregunta_id == pregunta.id || d
                        .pregunta?.id == pregunta.id);
                    let respTexto = 'Sin respuesta';

                    if (detalle) {
                        if (detalle.tipo_pregunta === 'opcion_multiple' || detalle.tipo ===
                            'opcion_multiple') {
                            try {
                                respTexto = JSON.parse(detalle.respuesta).join(', ');
                            } catch {
                                respTexto = detalle.respuesta || 'Sin respuesta';
                            }
                        } else {
                            respTexto = detalle.opcion || detalle.valor || detalle.respuesta ||
                                'Sin respuesta';
                        }
                    }

                    if (y > pageHeight - 15) {
                        doc.addPage();
                        y = margen;
                    }

                    doc.setTextColor(50, 50, 50);
                    doc.setFont('helvetica', 'normal');
                    doc.setFontSize(7.5);
                    doc.text(`• ${respondiente.substring(0, 30)}:`, margen + 4, y + 4);
                    doc.text(respTexto.substring(0, 120), margen + 55, y + 4);
                    y += 6;
                });

                y += 4;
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

            doc.save(`respuestas_${titulo.replace(/\s+/g, '_')}.pdf`);

        } catch (error) {
            console.error('Error exportando PDF:', error);
            mostrarMensaje('error', 'Error al exportar PDF: ' + error.message);
        }
    }

    // =============================================
    // EXPORTAR LISTA DE RESPUESTAS A EXCEL
    // =============================================
    async function exportarListaRespuestasExcel() {
        try {
            // Build query parameters from current filters
            const params = new URLSearchParams();
            if (filtrosActuales.area) params.append('area', filtrosActuales.area);
            if (filtrosActuales.fecha) params.append('fecha', filtrosActuales.fecha);

            const queryString = params.toString();
            const url = queryString ?
                `${API_BASE}/encuestas/${encuestaActualId}/respuestas?${queryString}` :
                `${API_BASE}/encuestas/${encuestaActualId}/respuestas`;

            // Obtener respuestas desde la API con filtros aplicados
            const response = await fetch(url);
            const result = await response.json();

            if (!result.success) throw new Error(result.message);

            const respuestas = result.data.respuestas.data;
            const encuesta = result.data.encuesta;
            const preguntas = encuesta.preguntas || [];
            const titulo = encuesta.titulo || 'Encuesta';

            const wb = XLSX.utils.book_new();

            // ── HOJA 1: Resumen ──────────────────────────
            const resumenRows = [
                [`Reporte de Respuestas: ${titulo}`],
                [`Fecha de generación: ${new Date().toLocaleString('es-MX')}`],
                [`Total de respuestas: ${respuestas.length}`],
                [],
                ['#', 'Respondiente', 'Área', 'Fecha', 'Hora', 'Preguntas respondidas']
            ];

            respuestas.forEach((resp, idx) => {
                const fecha = new Date(resp.created_at);
                resumenRows.push([
                    idx + 1,
                    resp.nombre || resp.usuario?.nombre || 'Anónimo',
                    resp.area || resp.usuario?.area || 'N/A',
                    fecha.toLocaleDateString('es-MX'),
                    fecha.toLocaleTimeString('es-MX'),
                    resp.detalles?.length || 0
                ]);
            });

            const wsResumen = XLSX.utils.aoa_to_sheet(resumenRows);
            wsResumen['!cols'] = [{
                wch: 5
            }, {
                wch: 30
            }, {
                wch: 25
            }, {
                wch: 15
            }, {
                wch: 12
            }, {
                wch: 22
            }];
            XLSX.utils.book_append_sheet(wb, wsResumen, 'Resumen');

            // ── HOJA 2: Detalle completo (matriz) ────────
            // Cabecera: Respondiente | Área | Fecha | Pregunta1 | Pregunta2 | ...
            const cabeceraDetalle = ['Respondiente', 'Área', 'Fecha'];
            preguntas.forEach((p, i) => cabeceraDetalle.push(`P${i + 1}: ${p.texto.substring(0, 50)}`));

            const detalleRows = [cabeceraDetalle];

            respuestas.forEach((resp) => {
                const fila = [
                    resp.nombre || resp.usuario?.nombre || 'Anónimo',
                    resp.area || resp.usuario?.area || 'N/A',
                    new Date(resp.created_at).toLocaleString('es-MX')
                ];

                preguntas.forEach((pregunta) => {
                    const detalle = resp.detalles?.find(
                        d => d.pregunta_id == pregunta.id || d.pregunta?.id == pregunta.id
                    );

                    let respTexto = '';
                    if (detalle) {
                        if (detalle.tipo_pregunta === 'opcion_multiple' || detalle.tipo ===
                            'opcion_multiple') {
                            try {
                                respTexto = JSON.parse(detalle.respuesta).join(', ');
                            } catch {
                                respTexto = detalle.respuesta || '';
                            }
                        } else {
                            respTexto = detalle.opcion || detalle.valor || detalle.respuesta || '';
                        }
                    }
                    fila.push(respTexto);
                });

                detalleRows.push(fila);
            });

            const wsDetalle = XLSX.utils.aoa_to_sheet(detalleRows);
            // Anchos automáticos
            const colWidths = cabeceraDetalle.map((h, i) => ({
                wch: i < 3 ? 25 : 35
            }));
            wsDetalle['!cols'] = colWidths;
            XLSX.utils.book_append_sheet(wb, wsDetalle, 'Detalle por Persona');

            // ── HOJA 3: Agrupado por pregunta ────────────
            const porPreguntaRows = [];
            preguntas.forEach((pregunta, pIdx) => {
                porPreguntaRows.push([`Pregunta ${pIdx + 1}: ${pregunta.texto}`]);
                porPreguntaRows.push(['Respondiente', 'Área', 'Respuesta']);

                respuestas.forEach((resp) => {
                    const detalle = resp.detalles?.find(
                        d => d.pregunta_id == pregunta.id || d.pregunta?.id == pregunta.id
                    );
                    let respTexto = 'Sin respuesta';
                    if (detalle) {
                        if (detalle.tipo_pregunta === 'opcion_multiple' || detalle.tipo ===
                            'opcion_multiple') {
                            try {
                                respTexto = JSON.parse(detalle.respuesta).join(', ');
                            } catch {
                                respTexto = detalle.respuesta || 'Sin respuesta';
                            }
                        } else {
                            respTexto = detalle.opcion || detalle.valor || detalle.respuesta ||
                                'Sin respuesta';
                        }
                    }
                    porPreguntaRows.push([
                        resp.nombre || resp.usuario?.nombre || 'Anónimo',
                        resp.area || resp.usuario?.area || 'N/A',
                        respTexto
                    ]);
                });

                porPreguntaRows.push([]); // Espacio entre preguntas
            });

            const wsPorPregunta = XLSX.utils.aoa_to_sheet(porPreguntaRows);
            wsPorPregunta['!cols'] = [{
                wch: 30
            }, {
                wch: 25
            }, {
                wch: 50
            }];
            XLSX.utils.book_append_sheet(wb, wsPorPregunta, 'Por Pregunta');

            XLSX.writeFile(wb, `respuestas_${titulo.replace(/\s+/g, '_')}.xlsx`);
            mostrarMensaje('success', '✅ Excel exportado correctamente');

        } catch (error) {
            console.error('Error exportando Excel:', error);
            mostrarMensaje('error', 'Error al exportar Excel: ' + error.message);
        }
    }

    // =============================================
    // EXPORTAR DETALLE DE RESPUESTA A PDF
    // =============================================
    function exportarDetalleRespuestaPDF() {
        const {
            jsPDF
        } = window.jspdf;

        if (!respuestaActualData) {
            mostrarMensaje('error', 'No hay datos de respuesta para exportar');
            return;
        }

        const doc = new jsPDF('p', 'mm', 'a4');
        const pageWidth = doc.internal.pageSize.getWidth();
        const pageHeight = doc.internal.pageSize.getHeight();
        const margen = 10;
        const anchoUtil = pageWidth - margen * 2;

        // Encabezado
        doc.setFillColor(67, 97, 238);
        doc.rect(0, 0, pageWidth, 28, 'F');
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(16);
        doc.setFont('helvetica', 'bold');
        const titulo = document.getElementById('stat-titulo')?.textContent?.trim() || 'Encuesta';
        doc.text(`Detalle de Respuesta #${respuestaActualData.id}`, margen, 17);
        doc.setFontSize(9);
        doc.setFont('helvetica', 'normal');
        doc.text(`Generado: ${new Date().toLocaleString('es-MX')}`, margen, 25);

        let y = 38;

        // Información del respondiente
        doc.setFillColor(240, 240, 240);
        doc.rect(margen, y, anchoUtil, 8, 'F');
        doc.setTextColor(50, 50, 50);
        doc.setFontSize(11);
        doc.setFont('helvetica', 'bold');
        doc.text('Información del Respondiente', margen + 2, y + 5.5);
        y += 12;

        const respondiente = respuestaActualData.nombre ||
            respuestaActualData.usuario?.nombre ||
            respuestaActualData.usuario?.nombre ||
            'Anónimo';
        const area = respuestaActualData.area ||
            respuestaActualData.usuario?.area ||
            respuestaActualData.usuario?.area ||
            'No especificado';
        const fecha = new Date(respuestaActualData.created_at).toLocaleString('es-MX');

        doc.setFontSize(10);
        doc.setFont('helvetica', 'normal');

        // Nombre
        doc.setTextColor(50, 50, 50);
        doc.text('Nombre:', margen, y);
        doc.setTextColor(0, 0, 0);
        doc.text(respondiente, margen + 25, y);
        y += 6;

        // Área
        doc.setTextColor(50, 50, 50);
        doc.text('Área:', margen, y);
        doc.setTextColor(0, 0, 0);
        doc.text(area, margen + 25, y);
        y += 6;

        // Fecha
        doc.setTextColor(50, 50, 50);
        doc.text('Fecha/Hora:', margen, y);
        doc.setTextColor(0, 0, 0);
        doc.text(fecha, margen + 25, y);
        y += 6;

        // Total preguntas respondidas
        doc.setTextColor(50, 50, 50);
        doc.text('Preguntas respondidas:', margen, y);
        doc.setTextColor(0, 0, 0);
        doc.text(`${respuestaActualData.detalles?.length || 0}`, margen + 40, y);
        y += 15;

        // Título de respuestas detalladas
        doc.setFillColor(67, 97, 238);
        doc.rect(margen, y, anchoUtil, 8, 'F');
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(11);
        doc.setFont('helvetica', 'bold');
        doc.text('Respuestas Detalladas', margen + 2, y + 5.5);
        y += 18;

        // Detalles de cada pregunta
        if (respuestaActualData.detalles && respuestaActualData.detalles.length > 0) {
            respuestaActualData.detalles.forEach((detalle, idx) => {
                // Verificar si necesita nueva página
                if (y > pageHeight - 40) {
                    doc.addPage();
                    y = margen;
                }

                // Fondo para cada pregunta
                doc.setFillColor(245, 245, 245);
                doc.rect(margen, y - 3, anchoUtil, 7, 'F');

                // Número de pregunta
                doc.setFillColor(67, 97, 238);
                doc.circle(margen + 4, y + 2, 3, 'F');
                doc.setTextColor(255, 255, 255);
                doc.setFontSize(8);
                doc.setFont('helvetica', 'bold');
                doc.text(`${idx + 1}`, margen + 4, y + 2.5, {
                    align: 'center'
                });

                // Texto de la pregunta
                doc.setTextColor(50, 50, 50);
                doc.setFontSize(9);
                doc.setFont('helvetica', 'bold');
                const preguntaTexto = detalle.pregunta?.texto || 'Pregunta';
                const preguntaLines = doc.splitTextToSize(preguntaTexto, anchoUtil - 15);
                doc.text(preguntaLines, margen + 10, y + 2);

                y += preguntaLines.length * 4 + 4;

                // Respuesta
                doc.setFont('helvetica', 'normal');
                doc.setFontSize(10);

                let respuestaTexto = '';
                let tipoRespuesta = '';

                switch (detalle.tipo_pregunta || detalle.tipo) {
                    case 'texto_libre':
                        respuestaTexto = detalle.respuesta || 'Sin respuesta';
                        tipoRespuesta = 'Texto libre';
                        break;
                    case 'escala':
                        respuestaTexto = detalle.valor || detalle.respuesta || 'Sin respuesta';
                        tipoRespuesta = 'Escala';
                        break;
                    case 'opcion_unica':
                        respuestaTexto = detalle.opcion || detalle.respuesta || 'Sin respuesta';
                        tipoRespuesta = 'Opción única';
                        break;
                    case 'opcion_multiple':
                        if (detalle.respuesta) {
                            try {
                                const opciones = JSON.parse(detalle.respuesta);
                                respuestaTexto = Array.isArray(opciones) ? opciones.join(', ') : detalle
                                    .respuesta;
                            } catch (e) {
                                respuestaTexto = detalle.respuesta;
                            }
                        } else {
                            respuestaTexto = 'Sin respuesta';
                        }
                        tipoRespuesta = 'Opción múltiple';
                        break;
                    default:
                        respuestaTexto = detalle.respuesta || 'Sin respuesta';
                }

                // Tipo de respuesta
                doc.setTextColor(100, 100, 100);
                doc.setFontSize(8);
                doc.text(`Tipo: ${tipoRespuesta}`, 175, y);
                y += 3;

                // Etiqueta + Respuesta en la misma línea
                doc.setTextColor(50, 50, 50);
                doc.setFontSize(9);
                doc.setFont('helvetica', 'bold');
                doc.text('Respuesta:', margen, y);

                const anchoEtiqueta = doc.getTextWidth('Respuesta: ');
                doc.setTextColor(0, 0, 0);
                doc.setFont('helvetica', 'normal');
                doc.setFontSize(9);
                const respuestaLines = doc.splitTextToSize(respuestaTexto, anchoUtil - anchoEtiqueta - 5);
                doc.text(respuestaLines, margen + anchoEtiqueta + 2, y);

                y += respuestaLines.length * 5 + 8;
            });
        } else {
            doc.setTextColor(100, 100, 100);
            doc.setFontSize(10);
            doc.text('No hay respuestas disponibles.', margen, y);
        }

        // Pie de página
        const totalPaginas = doc.internal.getNumberOfPages();
        for (let p = 1; p <= totalPaginas; p++) {
            doc.setPage(p);
            doc.setFontSize(8);
            doc.setTextColor(150, 150, 150);
            doc.setFont('helvetica', 'normal');
            doc.text(`Página ${p} de ${totalPaginas}`, pageWidth / 2, pageHeight - 5, {
                align: 'center'
            });
        }

        const nombreArchivo =
            `detalle_respuesta_${respuestaActualData.id}_${new Date().toISOString().split('T')[0]}.pdf`;
        doc.save(nombreArchivo);

        mostrarMensaje('success', '✅ PDF exportado correctamente');
    }

    // Función para ver detalle de una respuesta

    async function verDetalleRespuesta(respuestaId) {
        try {
            console.log(`👀 Cargando detalle de respuesta ID: ${respuestaId}`);

            const response = await fetch(`${API_BASE}/respuestas/${respuestaId}`);
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();
            console.log('📄 Detalle de respuesta:', result);

            if (result.success) {
                mostrarDetalleRespuesta(result.data);
            } else {
                throw new Error(result.message || 'Error al cargar detalle');
            }

        } catch (error) {
            console.error('❌ Error al cargar detalle:', error);
            mostrarMensaje('error', `Error al cargar detalle: ${error.message}`);
        }
    }

    // Función para mostrar el detalle de una respuesta en modal
    function mostrarDetalleRespuesta(respuesta) {
        // Guardar los datos para exportar PDF
        respuestaActualData = respuesta;

        // Obtener información del respondiente
        const respondiente = respuesta.nombre ||
            respuesta.usuario?.nombre ||
            respuesta.usuario?.nombre ||
            respuesta.respondiente ||
            'Anónimo';

        const area = respuesta.area ||
            respuesta.usuario?.area ||
            respuesta.usuario?.area ||
            'No especificado';

        const fecha = new Date(respuesta.created_at).toLocaleString('es-MX');

        let detallesHTML = '';

        if (respuesta.detalles && respuesta.detalles.length > 0) {
            detallesHTML = respuesta.detalles.map((detalle, idx) => {
                let respuestaTexto = '';
                let tipoRespuesta = 'Sin respuesta';

                switch (detalle.tipo_pregunta || detalle.tipo) {
                    case 'texto_libre':
                        respuestaTexto = detalle.respuesta || 'Sin respuesta';
                        tipoRespuesta = '✏️ Texto libre';
                        break;

                    case 'escala':
                        respuestaTexto = detalle.valor || detalle.respuesta || 'Sin respuesta';
                        tipoRespuesta = '📊 Escala';
                        break;

                    case 'opcion_unica':
                        respuestaTexto = detalle.opcion || detalle.respuesta || 'Sin respuesta';
                        tipoRespuesta = '🔘 Opción única';
                        break;

                    case 'opcion_multiple':
                        if (detalle.respuesta) {
                            try {
                                const opciones = JSON.parse(detalle.respuesta);
                                respuestaTexto = Array.isArray(opciones) ? opciones.join(', ') : detalle
                                    .respuesta;
                            } catch (e) {
                                respuestaTexto = detalle.respuesta;
                            }
                        } else {
                            respuestaTexto = 'Sin respuesta';
                        }
                        tipoRespuesta = '☑️ Opción múltiple';
                        break;

                    default:
                        respuestaTexto = detalle.respuesta || 'Sin respuesta';
                }

                return `
                <div class="card mb-3 border-start border-secondary" style="border-start-width: 3px !important;">
                    <div class="card-header bg-light">
                        <h6 class="mb-1">
                            <span class="badge bg-secondary me-2">${idx + 1}</span>
                            ${escapeHtml(detalle.pregunta?.texto || 'Pregunta')}
                        </h6>
                        <small class="text-muted">${tipoRespuesta}</small>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info mb-0">
                            <strong>Respuesta:</strong> ${escapeHtml(respuestaTexto)}
                        </div>
                    </div>
                </div>
            `;
            }).join('');
        } else {
            detallesHTML =
                '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i>No hay detalles de respuestas disponibles.</div>';
        }

        let html = `
        <div class="modal fade" id="modalDetalleRespuesta" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title">
                            <i class="fas fa-file-alt me-2"></i>Detalle de Respuesta #${respuesta.id}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- INFORMACIÓN DEL RESPONDIENTE -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="fas fa-usuario me-2"></i>Información del Respondiente</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-2">
                                            <strong><i class="fas fa-usuario-circle me-1 text-primary"></i>Nombre:</strong><br>
                                            ${escapeHtml(respondiente)}
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-2">
                                            <strong><i class="fas fa-building me-1 text-primary"></i>Área:</strong><br>
                                            ${escapeHtml(area)}
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-0">
                                            <strong><i class="fas fa-clock me-1 text-primary"></i>Fecha/Hora:</strong><br>
                                            ${fecha}
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-0">
                                            <strong><i class="fas fa-check-circle me-1 text-success"></i>Preguntas Respondidas:</strong><br>
                                            ${respuesta.detalles?.length || 0}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- RESPUESTAS DETALLADAS -->
                        <div>
                            <h6 class="mb-3">
                                <i class="fas fa-list me-2 text-info"></i>Respuestas Detalladas
                            </h6>
                            ${detallesHTML}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-danger me-2" onclick="exportarDetalleRespuestaPDF()">
                            <i class="fas fa-file-pdf me-1"></i> Exportar PDF
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    `;

        // Agregar al DOM y mostrar
        document.body.insertAdjacentHTML('beforeend', html);
        const modal = new bootstrap.Modal(document.getElementById('modalDetalleRespuesta'));
        modal.show();

        // Limpiar modal después de cerrar
        document.getElementById('modalDetalleRespuesta').addEventListener('hidden.bs.modal', function() {
            this.remove();
        });
    }

    // Función auxiliar para buscar en cache local
    function buscarEncuestaEnCache(id) {
        try {
            const encuestasGuardadas = JSON.parse(localStorage.getItem('encuestas_cache') || '[]');
            return encuestasGuardadas.find(e => e.id == id);
        } catch (e) {
            console.warn('No hay datos en cache:', e);
            return null;
        }
    }


    // FUNCIÓN PRINCIPAL PARA CARGAR FORMULARIO DE EDICIÓN
    async function cargarFormularioEdicionCompleto(encuesta) {
        console.log('🔄 Cargando formulario de edición para:', encuesta);

        const container = document.getElementById('edit-encuesta-container');

        // Guardar encuesta en cache para respaldo
        guardarEncuestaEnCache(encuesta);

        // Formatear fechas para inputs
        const fechaInicio = encuesta.fecha_inicio ? formatDateForInput(encuesta.fecha_inicio) : '';
        const fechaFin = encuesta.fecha_fin ? formatDateForInput(encuesta.fecha_fin) : '';

        // Mapear clasificaciones
        const clasificacionesMap = {
            onboarding: 'Onboarding',
            evaluacion_jerarquica_90: 'Evaluación Jerárquica 90°',
            clima_laboral: 'Clima Laboral',
            evaluacion_desempeno: 'Evaluación de Desempeño'
        };

        // Generar HTML del formulario
        container.innerHTML = `
        <div class="row">
            <div class="col-12">
                <div id="edit-messages"></div>
                
                <!-- FORMULARIO DE EDICIÓN -->
                <form id="editForm" novalidate>
                    <input type="hidden" name="_token" value="${document.querySelector('[name="_token"]').value}">
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" id="edit_encuesta_id" name="id" value="${encuesta.id}">
                    
                    <!-- TÍTULO Y ESTADO -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-edit me-2"></i>Editar Encuesta
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label required">
                                            <i class="fas fa-heading me-1"></i>Título de la Encuesta
                                        </label>
                                        <input type="text" class="form-control form-control-lg" 
                                               id="edit_titulo" name="titulo" 
                                               value="${escapeHtml(encuesta.titulo)}" 
                                               placeholder="Ingrese el título de la encuesta"
                                               required>
                                        <div class="invalid-feedback">Por favor ingrese un título para la encuesta</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label required">
                                            <i class="fas fa-toggle-on me-1"></i>Estado
                                        </label>
                                        <select class="form-select" name="estado" required>
                                            <option value="activa" ${encuesta.estado === 'activa' ? 'selected' : ''}>
                                                🔵 Activa
                                            </option>
                                            <option value="inactiva" ${encuesta.estado === 'inactiva' ? 'selected' : ''}>
                                                🔴 Inactiva
                                            </option>
                                            <option value="borrador" ${encuesta.estado === 'borrador' ? 'selected' : ''}>
                                                🟡 Borrador
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-align-left me-1"></i>Descripción
                                        </label>
                                        <textarea class="form-control" name="descripcion" 
                                                  rows="3" placeholder="Descripción de la encuesta">${escapeHtml(encuesta.descripcion || '')}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-tags me-1"></i>Clasificación
                                        </label>
                                        <select class="form-select" name="clasificacion">
                                            <option value="onboarding" ${encuesta.clasificacion === 'onboarding' ? 'selected' : ''}>
                                                 Onboarding
                                            </option>
                                            <option value="evaluacion_jerarquica_90" ${encuesta.clasificacion === 'evaluacion_jerarquica_90' ? 'selected' : ''}>
                                                 Evaluación Jerárquica 90°
                                            </option>
                                            <option value="clima_laboral" ${encuesta.clasificacion === 'clima_laboral' ? 'selected' : ''}>
                                                 Clima Laboral
                                            </option>
                                            <option value="evaluacion_desempeno" ${encuesta.clasificacion === 'evaluacion_desempeno' ? 'selected' : ''}>
                                                Evaluación de Desempeño
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-calendar-alt me-1"></i>Fecha de inicio
                                        </label>
                                        <input type="date" class="form-control" name="fecha_inicio" 
                                               value="${fechaInicio}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-calendar-times me-1"></i>Fecha de fin
                                        </label>
                                        <input type="date" class="form-control" name="fecha_fin" 
                                               value="${fechaFin}">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" 
                                       name="anonima" value="1" id="edit_anonima" 
                                       ${encuesta.anonima ? 'checked' : ''}>
                                <label class="form-check-label" for="edit_anonima">
                                    <i class="fas fa-usuario-secret me-1"></i>Encuesta anónima
                                </label>
                                <small class="form-text text-muted d-block">
                                    Los usuarios no serán identificados en las respuestas
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- SECCIÓN DE PREGUNTAS -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-question-circle me-2"></i>Preguntas
                                <span class="badge bg-light text-dark ms-2">${encuesta.preguntas ? encuesta.preguntas.length : 0}</span>
                            </h5>
                        </div>
                        <div class="card-body" id="preguntas-edit-container">
                            ${await generarPreguntasEdicionCompleto(encuesta.preguntas || [])}
                        </div> <button type="button" class="btn btn-light btn-sm" id="btnAgregarPreguntaEdit" style="float: right;">
                                <i class="fas fa-plus me-1"></i>Agregar Pregunta
                            </button>
                    </div>
                    
                    <!-- BOTONES DE ACCIÓN -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button type="button" class="btn btn-outline-secondary" onclick="showEncuestaSection('A')">
                                        <i class="fas fa-arrow-left me-2"></i>Volver a la lista
                                    </button>
                                    <button type="button" class="btn btn-outline-info ms-2" onclick="verEncuesta(${encuesta.id})">
                                        <i class="fas fa-eye me-2"></i>Vista previa
                                    </button>
                                </div>
                                <div>
                                    <button type="reset" class="btn btn-outline-danger me-2" onclick="confirmarReset()">
                                        <i class="fas fa-undo me-2"></i>Restablecer
                                    </button>
                                    <button type="submit" class="btn btn-primary" id="btnGuardarEdicion">
                                        <i class="fas fa-save me-2"></i>Guardar cambios
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    `;

        // Configurar eventos del formulario
        configurarEventosEdicionCompleto();

        console.log('✅ Formulario de edición cargado');
    }

    // FUNCIÓN PARA GENERAR PREGUNTAS EN EDICIÓN
    async function generarPreguntasEdicionCompleto(preguntas) {
        if (!preguntas || preguntas.length === 0) {
            return `
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                No hay preguntas en esta encuesta. 
                <button type="button" class="btn btn-sm btn-primary ms-2" onclick="agregarPreguntaEdicion()">
                    <i class="fas fa-plus me-1"></i>Agregar la primera pregunta
                </button>
            </div>
        `;
        }

        return preguntas.map((pregunta, index) => {
            const mostrarOpciones = pregunta.tipo !== 'texto_libre';
            const tipoPreguntaMap = {
                'opcion_unica': 'Opción única',
                'opcion_multiple': 'Opción múltiple',
                'texto_libre': 'Texto libre',
                'escala': 'Escala'
            };

            // Generar opciones si existen
            let opcionesHTML = '';
            if (mostrarOpciones && pregunta.opciones && pregunta.opciones.length > 0) {
                opcionesHTML = pregunta.opciones.map((opcion, opcionIndex) => `
                <div class="input-group mb-2">
                    <span class="input-group-text">${opcionIndex + 1}</span>
                    <input type="text" class="form-control" 
                           name="preguntas[${index}][opciones][${opcionIndex}]" 
                           value="${escapeHtml(opcion.texto || opcion)}" 
                           placeholder="Texto de la opción" required>
                    <button type="button" class="btn btn-outline-danger" 
                            onclick="eliminarOpcionEdicion(${index}, ${opcionIndex})" 
                            ${pregunta.opciones.length <= 1 ? 'disabled' : ''}>
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `).join('');
            } else if (mostrarOpciones) {
                // Si no hay opciones pero el tipo las requiere, crear dos por defecto
                opcionesHTML = `
                <div class="input-group mb-2">
                    <span class="input-group-text">1</span>
                    <input type="text" class="form-control" 
                           name="preguntas[${index}][opciones][0]" 
                           placeholder="Opción 1" required>
                    <button type="button" class="btn btn-outline-danger" disabled>
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="input-group mb-2">
                    <span class="input-group-text">2</span>
                    <input type="text" class="form-control" 
                           name="preguntas[${index}][opciones][1]" 
                           placeholder="Opción 2" required>
                    <button type="button" class="btn btn-outline-danger" disabled>
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            }

            return `
            <div class="card pregunta-edit-card mb-3" data-index="${index}" data-id="${pregunta.id || ''}">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <span class="badge bg-primary me-2">${index + 1}</span>
                        Pregunta
                        <small class="text-muted ms-2">${tipoPreguntaMap[pregunta.tipo] || pregunta.tipo}</small>
                    </h6>
                    <div>
                        <button type="button" class="btn btn-sm btn-outline-success me-1" 
                                onclick="moverPreguntaArriba(${index})" ${index === 0 ? 'disabled' : ''}>
                            <i class="fas fa-arrow-up"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success me-1" 
                                onclick="moverPreguntaAbajo(${index})" ${index === preguntas.length - 1 ? 'disabled' : ''}>
                            <i class="fas fa-arrow-down"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" 
                                onclick="eliminarPreguntaEdicion(${index})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <input type="hidden" name="preguntas[${index}][id]" value="${pregunta.id || ''}">
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label required">
                                    <i class="fas fa-question me-1"></i>Texto de la pregunta
                                </label>
                                <input type="text" class="form-control" 
                                       name="preguntas[${index}][texto]" 
                                       value="${escapeHtml(pregunta.texto)}" 
                                       placeholder="Escriba la pregunta aquí" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label required">
                                    <i class="fas fa-list me-1"></i>Tipo de pregunta
                                </label>
                                <select class="form-select tipo-pregunta-edit" 
                                        name="preguntas[${index}][tipo]" 
                                        required 
                                        onchange="actualizarOpcionesEdicion(${index}, this.value)">
                                    <option value="opcion_unica" ${pregunta.tipo === 'opcion_unica' ? 'selected' : ''}>
                                        Opción única
                                    </option>
                                    <option value="texto_libre" ${pregunta.tipo === 'texto_libre' ? 'selected' : ''}>
                                        Texto libre
                                    </option>
                                    <option value="escala" ${pregunta.tipo === 'escala' ? 'selected' : ''}>
                                        Escala
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3 form-check form-switch">
                        <input type="checkbox" class="form-check-input" 
                               name="preguntas[${index}][obligatoria]" 
                               id="obligatoria_${index}" 
                               ${pregunta.obligatoria ? 'checked' : ''}>
                        <label class="form-check-label" for="obligatoria_${index}">
                            <i class="fas fa-exclamation-circle me-1"></i>Pregunta obligatoria
                        </label>
                    </div>
                    
                    <!-- CONTENEDOR DE OPCIONES -->
                    <div class="opciones-edit-container mt-3" 
                         id="opciones-container-${index}" 
                         style="display: ${mostrarOpciones ? 'block' : 'none'}">
                        <label class="form-label">
                            <i class="fas fa-list-ol me-1"></i>Opciones de respuesta
                        </label>
                        <div class="opciones-edit-list" id="opciones-list-${index}">
                            ${opcionesHTML}
                        </div>
                        ${mostrarOpciones ? `
                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" 
                                    onclick="agregarOpcionEdicion(${index})">
                                <i class="fas fa-plus me-1"></i>Agregar Opción
                            </button>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
        }).join('');
    }

    // FUNCIÓN PARA CONFIGURAR EVENTOS DEL FORMULARIO
    function configurarEventosEdicionCompleto() {
        const form = document.getElementById('editForm');
        if (form) {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                await guardarEdicionEncuesta();
            });
        }

        // Botón agregar pregunta
        const btnAgregar = document.getElementById('btnAgregarPreguntaEdit');
        if (btnAgregar) {
            btnAgregar.addEventListener('click', function() {
                agregarPreguntaEdicion();
            });
        }

        // Validación en tiempo real
        const inputs = document.querySelectorAll('#editForm input[required], #editForm select[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                this.classList.add('touched');
                validarCampo(this);
            });
        });

        console.log('✅ Eventos de edición configurados');
    }

    // FUNCIÓN PARA GUARDAR LA EDICIÓN (actualizada)
    async function guardarEdicionEncuesta() {
        console.log('💾 === INICIANDO GUARDADO DE EDICIÓN ===');

        const form = document.getElementById('editForm');
        const btnGuardar = document.getElementById('btnGuardarEdicion');
        const encuestaId = document.getElementById('edit_encuesta_id').value;

        try {
            // Deshabilitar botón y mostrar carga
            btnGuardar.disabled = true;
            const originalText = btnGuardar.innerHTML;
            btnGuardar.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Guardando...';

            // Validar formulario
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                throw new Error('Por favor complete los campos requeridos marcados en rojo');
            }

            // Recoger datos del formulario
            const formData = new FormData(form);
            const datos = {
                _token: formData.get('_token'),
                _method: 'PUT',
                titulo: formData.get('titulo'),
                descripcion: formData.get('descripcion'),
                estado: formData.get('estado'),
                clasificacion: formData.get('clasificacion'),
                fecha_inicio: formData.get('fecha_inicio'),
                fecha_fin: formData.get('fecha_fin'),
                anonima: formData.get('anonima') === 'on' ? 1 : 0,
                preguntas: []
            };

            // Recoger preguntas CORREGIDO
            const preguntaCards = document.querySelectorAll('.pregunta-edit-card');
            if (preguntaCards.length === 0) {
                throw new Error('Debe agregar al menos una pregunta');
            }

            preguntaCards.forEach((card, index) => {
                // Obtener datos básicos de la pregunta
                const textoInput = card.querySelector('input[name$="[texto]"]');
                const tipoSelect = card.querySelector('select[name$="[tipo]"]');
                const obligatoriaCheckbox = card.querySelector('input[name$="[obligatoria]"]');
                const idInput = card.querySelector('input[name$="[id]"]');

                const pregunta = {
                    id: idInput?.value || null,
                    texto: textoInput.value.trim(),
                    tipo: tipoSelect.value,
                    obligatoria: obligatoriaCheckbox?.checked || false,
                    opciones: []
                };

                // Validar pregunta
                if (!pregunta.texto) {
                    throw new Error(`La pregunta ${index + 1} no tiene texto`);
                }

                console.log(`📝 Procesando pregunta ${index + 1}:`, {
                    texto: pregunta.texto,
                    tipo: pregunta.tipo,
                    obligatoria: pregunta.obligatoria
                });

                // Recoger opciones si el tipo lo requiere
                if (pregunta.tipo !== 'texto_libre') {
                    const opcionesInputs = card.querySelectorAll('input[name$="[opciones][]"]');
                    opcionesInputs.forEach((input, opcIndex) => {
                        const textoOpcion = input.value.trim();
                        if (textoOpcion) {
                            pregunta.opciones.push({
                                texto: textoOpcion
                            });
                            console.log(`   📌 Opción ${opcIndex + 1}:`, textoOpcion);
                        }
                    });

                    console.log(`   🔢 Total opciones recolectadas:`, pregunta.opciones.length);

                    if (pregunta.opciones.length < 2) {
                        throw new Error(
                            `La pregunta "${pregunta.texto}" debe tener al menos 2 opciones válidas`);
                    }
                }

                datos.preguntas.push(pregunta);
            });

            console.log('📦 Todas las preguntas preparadas:', datos.preguntas);

            // Preparar datos para envío
            const sendData = new FormData();
            sendData.append('_token', datos._token);
            sendData.append('_method', datos._method);
            sendData.append('titulo', datos.titulo);
            sendData.append('descripcion', datos.descripcion);
            sendData.append('estado', datos.estado);
            sendData.append('clasificacion', datos.clasificacion);
            sendData.append('fecha_inicio', datos.fecha_inicio);
            sendData.append('fecha_fin', datos.fecha_fin);
            sendData.append('anonima', datos.anonima);
            sendData.append('preguntas', JSON.stringify(datos.preguntas));

            // Enviar al servidor
            console.log('🚀 Enviando petición PUT a:', `${API_BASE}/encuestas/${encuestaId}`);
            const response = await fetch(`${API_BASE}/encuestas/${encuestaId}`, {
                method: 'POST', // Laravel espera POST con _method=PUT
                headers: {
                    'Accept': 'application/json'
                },
                body: sendData
            });

            const result = await response.json();
            console.log('📩 Respuesta del servidor:', result);

            if (result.success) {
                // Mostrar mensaje de éxito
                mostrarMensajeEdicion('success', `
            <h5><i class="fas fa-check-circle me-2"></i>Encuesta actualizada</h5>
            <p>La encuesta "${datos.titulo}" se ha actualizado correctamente.</p>
        `);

                // Actualizar cache
                datos.id = parseInt(encuestaId);
                datos.updated_at = new Date().toISOString();
                guardarEncuestaEnCache(datos);

                // Volver a lista después de 2 segundos
                setTimeout(() => {
                    showEncuestaSection('A');
                    cargarEncuestas(); // Recargar lista
                }, 2000);

            } else {
                throw new Error(result.message || 'Error del servidor al actualizar');
            }

        } catch (error) {
            console.error('❌ Error al guardar:', error);
            mostrarMensajeEdicion('error', `
        <h5><i class="fas fa-exclamation-triangle me-2"></i>Error al guardar</h5>
        <p>${error.message}</p>
    `);
        } finally {
            // Restaurar botón
            btnGuardar.disabled = false;
            btnGuardar.innerHTML = '<i class="fas fa-save me-2"></i>Guardar cambios';
        }
    }
    // FUNCIONES AUXILIARES NECESARIAS
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function formatDateForInput(dateString) {
        if (!dateString) return '';
        const date = new Date(dateString);
        return date.toISOString().split('T')[0];
    }

    function guardarEncuestaEnCache(encuesta) {
        try {
            let cache = JSON.parse(localStorage.getItem('encuestas_cache') || '[]');
            const index = cache.findIndex(e => e.id == encuesta.id);

            if (index >= 0) {
                cache[index] = encuesta;
            } else {
                cache.push(encuesta);
            }

            localStorage.setItem('encuestas_cache', JSON.stringify(cache));
        } catch (e) {
            console.warn('No se pudo guardar en cache:', e);
        }
    }

    function validarCampo(campo) {
        if (campo.value.trim() === '' && campo.hasAttribute('required')) {
            campo.classList.add('is-invalid');
            return false;
        } else {
            campo.classList.remove('is-invalid');
            return true;
        }
    }

    function confirmarReset() {
        if (confirm('¿Está seguro de que desea restablecer todos los cambios?')) {
            document.getElementById('editForm').reset();
        }
    }

    // Función para agregar nueva pregunta en modo edición
    function agregarPreguntaEdicion() {
        const container = document.getElementById('preguntas-edit-container');
        const index = container.querySelectorAll('.pregunta-edit-card').length;

        const nuevaPreguntaHTML = `
    <div class="card pregunta-edit-card mb-3" data-index="${index}" data-id="">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h6 class="mb-0">
                <span class="badge bg-success me-2">Nueva</span>
                Pregunta
            </h6>
            <div>
                <button type="button" class="btn btn-sm btn-outline-success me-1" 
                        onclick="moverPreguntaArriba(${index})" ${index === 0 ? 'disabled' : ''}>
                    <i class="fas fa-arrow-up"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-success me-1" 
                        onclick="moverPreguntaAbajo(${index})" ${index === 0 ? 'disabled' : ''}>
                    <i class="fas fa-arrow-down"></i>
                </button>
                <button type="button" class="btn btn-sm btn-danger" onclick="eliminarPreguntaEdicion(${index})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <input type="hidden" name="preguntas[${index}][id]" value="">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label required">Texto de la pregunta</label>
                        <input type="text" class="form-control pregunta-texto" 
                               name="preguntas[${index}][texto]" 
                               placeholder="Escriba la pregunta aquí" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label required">Tipo de pregunta</label>
                        <select class="form-select tipo-pregunta-edit" 
                                name="preguntas[${index}][tipo]" 
                                required 
                                onchange="actualizarOpcionesEdicion(${index}, this.value)">
                            <option value="opcion_unica">Opción única</option>
                            <option value="opcion_multiple">Opción múltiple</option>
                            <option value="texto_libre">Texto libre</option>
                            <option value="escala">Escala</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="mb-3 form-check form-switch">
                <input type="checkbox" class="form-check-input" 
                       name="preguntas[${index}][obligatoria]" 
                       id="obligatoria_nueva_${index}">
                <label class="form-check-label" for="obligatoria_nueva_${index}">
                    Pregunta obligatoria
                </label>
            </div>
            
            <!-- Opciones (ocultas por defecto, se muestran según tipo) -->
            <div class="opciones-edit-container" id="opciones-container-${index}" style="display: none;">
                <label class="form-label">Opciones de respuesta</label>
                <div class="opciones-edit-list" id="opciones-list-${index}"></div>
                <button type="button" class="btn btn-sm btn-outline-primary mt-2" 
                        onclick="agregarOpcionEdicion(${index})">
                    <i class="fas fa-plus me-1"></i>Agregar Opción
                </button>
            </div>
        </div>
    </div>
    `;

        container.insertAdjacentHTML('beforeend', nuevaPreguntaHTML);
        actualizarOpcionesEdicion(index, 'opcion_unica');
        console.log(`✅ Nueva pregunta agregada en índice ${index}`);
    }


    // Función para eliminar pregunta en edición
    function eliminarPreguntaEdicion(index) {
        if (confirm('¿Está seguro de eliminar esta pregunta? Esta acción no se puede deshacer.')) {
            const container = document.getElementById('preguntas-edit-container');
            const preguntaCard = container.querySelector(`.pregunta-edit-card[data-index="${index}"]`);

            if (preguntaCard) {
                preguntaCard.remove();
                // Re-indexar las preguntas restantes
                actualizarNumerosPreguntasEdicion();
            }
        }
    }

    // Función para actualizar números de preguntas
    function actualizarNumerosPreguntasEdicion() {
        const preguntaCards = document.querySelectorAll('.pregunta-edit-card');
        preguntaCards.forEach((card, newIndex) => {
            card.setAttribute('data-index', newIndex);
            const badge = card.querySelector('.badge');
            if (badge && !badge.classList.contains('bg-success')) {
                badge.textContent = newIndex + 1;
            }
        });
    }

    // Función para mostrar mensajes en la sección de edición
    function mostrarMensajeEdicion(tipo, mensaje) {
        const container = document.getElementById('edit-messages');
        const alertClass = {
            'success': 'alert-success',
            'error': 'alert-danger',
            'warning': 'alert-warning',
            'info': 'alert-info'
        } [tipo] || 'alert-info';

        container.innerHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

        // Auto-ocultar después de 5 segundos para mensajes de éxito/info
        if (tipo === 'success' || tipo === 'info') {
            setTimeout(() => {
                const alert = container.querySelector('.alert');
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        }
    }

    // =========================
    // FUNCIONES PARA GESTIÓN DE OPCIONES EN EDICIÓN
    // =========================

    function agregarOpcionEdicion(preguntaIndex) {
        const opcionesList = document.getElementById(`opciones-list-${preguntaIndex}`);
        if (!opcionesList) return;

        const opcionCount = opcionesList.querySelectorAll('.input-group').length;

        const opcionDiv = document.createElement('div');
        opcionDiv.className = 'input-group mb-2';
        opcionDiv.innerHTML = `
        <span class="input-group-text">${opcionCount + 1}</span>
        <input type="text" class="form-control" 
               name="preguntas[${preguntaIndex}][opciones][]" 
               value="Opción ${opcionCount + 1}" required>
        <button type="button" class="btn btn-outline-danger" 
                onclick="eliminarOpcionEdicion(${preguntaIndex}, ${opcionCount})">
            <i class="fas fa-times"></i>
        </button>
    `;

        opcionesList.appendChild(opcionDiv);
        console.log(`✅ Opción agregada a pregunta ${preguntaIndex + 1}`);
    }

    function eliminarOpcionEdicion(preguntaIndex, opcionIndex) {
        const opcionesList = document.getElementById(`opciones-list-${preguntaIndex}`);
        if (!opcionesList) return;

        const opcionDivs = opcionesList.querySelectorAll('.input-group');
        if (opcionDivs.length <= 1) {
            mostrarMensaje('warning', 'Debe haber al menos una opción');
            return;
        }

        if (opcionIndex >= 0 && opcionIndex < opcionDivs.length) {
            opcionDivs[opcionIndex].remove();
            console.log(`❌ Opción eliminada de pregunta ${preguntaIndex + 1}`);

            // Re-numerar las opciones restantes
            actualizarNumerosOpciones(preguntaIndex);
        }
    }

    function actualizarNumerosOpciones(preguntaIndex) {
        const opcionesList = document.getElementById(`opciones-list-${preguntaIndex}`);
        if (!opcionesList) return;

        const opcionDivs = opcionesList.querySelectorAll('.input-group');
        opcionDivs.forEach((div, index) => {
            const span = div.querySelector('.input-group-text');
            if (span) span.textContent = index + 1;

            // Actualizar el índice en el botón de eliminar
            const btn = div.querySelector('button');
            if (btn) {
                btn.setAttribute('onclick', `eliminarOpcionEdicion(${preguntaIndex}, ${index})`);
            }
        });
    }

    function actualizarOpcionesEdicion(preguntaIndex, tipo) {
        const opcionesContainer = document.getElementById(`opciones-container-${preguntaIndex}`);
        const opcionesList = document.getElementById(`opciones-list-${preguntaIndex}`);
        const btnAgregarOpcion = opcionesContainer?.querySelector('button');

        if (!opcionesContainer || !opcionesList) return;

        if (tipo === 'texto_libre') {
            // Ocultar opciones para texto libre
            opcionesContainer.style.display = 'none';
            opcionesList.innerHTML = '';
        } else {
            // Mostrar opciones para otros tipos
            opcionesContainer.style.display = 'block';

            // Si no hay opciones, agregar 2 por defecto
            if (opcionesList.querySelectorAll('.input-group').length === 0) {
                for (let i = 0; i < 2; i++) {
                    const opcionDiv = document.createElement('div');
                    opcionDiv.className = 'input-group mb-2';
                    opcionDiv.innerHTML = `
                    <span class="input-group-text">${i + 1}</span>
                    <input type="text" class="form-control" 
                           name="preguntas[${preguntaIndex}][opciones][]" 
                           value="Opción ${i + 1}" required>
                    <button type="button" class="btn btn-outline-danger" 
                            onclick="eliminarOpcionEdicion(${preguntaIndex}, ${i})" 
                            ${i < 2 ? 'disabled' : ''}>
                        <i class="fas fa-times"></i>
                    </button>
                `;
                    opcionesList.appendChild(opcionDiv);
                }
            }
        }

        console.log(`🔄 Tipo de pregunta ${preguntaIndex + 1} cambiado a: ${tipo}`);
    }

    function moverPreguntaArriba(index) {
        const container = document.getElementById('preguntas-edit-container');
        const preguntas = container.querySelectorAll('.pregunta-edit-card');

        if (index <= 0) return;

        const preguntaActual = preguntas[index];
        const preguntaAnterior = preguntas[index - 1];

        // Intercambiar posiciones
        container.insertBefore(preguntaActual, preguntaAnterior);

        // Actualizar números
        actualizarNumerosPreguntasEdicion();
        console.log(`⬆️ Pregunta ${index + 1} movida arriba`);
    }

    function moverPreguntaAbajo(index) {
        const container = document.getElementById('preguntas-edit-container');
        const preguntas = container.querySelectorAll('.pregunta-edit-card');

        if (index >= preguntas.length - 1) return;

        const preguntaActual = preguntas[index];
        const preguntaSiguiente = preguntas[index + 1];

        // Intercambiar posiciones
        if (preguntaSiguiente.nextSibling) {
            container.insertBefore(preguntaActual, preguntaSiguiente.nextSibling);
        } else {
            container.appendChild(preguntaActual);
        }

        // Actualizar números
        actualizarNumerosPreguntasEdicion();
        console.log(`⬇️ Pregunta ${index + 1} movida abajo`);
    }

    // =========================
    // FUNCIÓN generarPreguntasEdicionCompleto
    // =========================

    async function generarPreguntasEdicionCompleto(preguntas) {
        if (!preguntas || preguntas.length === 0) {
            return `
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            No hay preguntas en esta encuesta. 
            <button type="button" class="btn btn-sm btn-primary ms-2" onclick="agregarPreguntaEdicion()">
                <i class="fas fa-plus me-1"></i>Agregar la primera pregunta
            </button>
        </div>
    `;
        }

        return preguntas.map((pregunta, index) => {
            const mostrarOpciones = pregunta.tipo !== 'texto_libre';
            const tipoPreguntaMap = {
                'opcion_unica': 'Opción única',
                'opcion_multiple': 'Opción múltiple',
                'texto_libre': 'Texto libre',
                'escala': 'Escala'
            };

            // Generar opciones si existen
            let opcionesHTML = '';
            if (mostrarOpciones && pregunta.opciones && pregunta.opciones.length > 0) {
                opcionesHTML = pregunta.opciones.map((opcion, opcionIndex) => `
            <div class="input-group mb-2">
                <span class="input-group-text">${opcionIndex + 1}</span>
                <input type="text" class="form-control opcion-input" 
                       name="preguntas[${index}][opciones][]" 
                       value="${escapeHtml(opcion.texto || opcion)}" 
                       placeholder="Texto de la opción" required>
                <button type="button" class="btn btn-outline-danger" 
                        onclick="eliminarOpcionEdicion(${index}, ${opcionIndex})" 
                        ${pregunta.opciones.length <= 2 ? 'disabled' : ''}>
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `).join('');
            } else if (mostrarOpciones) {
                // Si no hay opciones pero el tipo las requiere, crear dos por defecto
                opcionesHTML = `
            <div class="input-group mb-2">
                <span class="input-group-text">1</span>
                <input type="text" class="form-control opcion-input" 
                       name="preguntas[${index}][opciones][]" 
                       value="Opción 1" required>
                <button type="button" class="btn btn-outline-danger" disabled>
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="input-group mb-2">
                <span class="input-group-text">2</span>
                <input type="text" class="form-control opcion-input" 
                       name="preguntas[${index}][opciones][]" 
                       value="Opción 2" required>
                <button type="button" class="btn btn-outline-danger" disabled>
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
            }

            return `
        <div class="card pregunta-edit-card mb-3" data-index="${index}" data-id="${pregunta.id || ''}">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <span class="badge bg-primary me-2">${index + 1}</span>
                    Pregunta
                    <small class="text-muted ms-2">${tipoPreguntaMap[pregunta.tipo] || pregunta.tipo}</small>
                </h6>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-success me-1" 
                            onclick="moverPreguntaArriba(${index})" ${index === 0 ? 'disabled' : ''}>
                        <i class="fas fa-arrow-up"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success me-1" 
                            onclick="moverPreguntaAbajo(${index})" ${index === preguntas.length - 1 ? 'disabled' : ''}>
                        <i class="fas fa-arrow-down"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" 
                            onclick="eliminarPreguntaEdicion(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <input type="hidden" name="preguntas[${index}][id]" value="${pregunta.id || ''}">
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label required">
                                <i class="fas fa-question me-1"></i>Texto de la pregunta
                            </label>
                            <input type="text" class="form-control pregunta-texto" 
                                   name="preguntas[${index}][texto]" 
                                   value="${escapeHtml(pregunta.texto)}" 
                                   placeholder="Escriba la pregunta aquí" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label required">
                                <i class="fas fa-list me-1"></i>Tipo de pregunta
                            </label>
                            <select class="form-select tipo-pregunta-edit" 
                                    name="preguntas[${index}][tipo]" 
                                    required 
                                    onchange="actualizarOpcionesEdicion(${index}, this.value)">
                                <option value="opcion_unica" ${pregunta.tipo === 'opcion_unica' ? 'selected' : ''}>
                                     Opción única
                                </option>
                                <option value="texto_libre" ${pregunta.tipo === 'texto_libre' ? 'selected' : ''}>
                                    Texto libre
                                </option>
                                <option value="escala" ${pregunta.tipo === 'escala' ? 'selected' : ''}>
                                     Escala
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3 form-check form-switch">
                    <input type="checkbox" class="form-check-input" 
                           name="preguntas[${index}][obligatoria]" 
                           id="obligatoria_${index}" 
                           ${pregunta.obligatoria ? 'checked' : ''}>
                    <label class="form-check-label" for="obligatoria_${index}">
                        <i class="fas fa-exclamation-circle me-1"></i>Pregunta obligatoria
                    </label>
                </div>
                
                <!-- CONTENEDOR DE OPCIONES -->
                <div class="opciones-edit-container mt-3" 
                     id="opciones-container-${index}" 
                     style="display: ${mostrarOpciones ? 'block' : 'none'}">
                    <label class="form-label">
                        <i class="fas fa-list-ol me-1"></i>Opciones de respuesta
                    </label>
                    <div class="opciones-edit-list" id="opciones-list-${index}">
                        ${opcionesHTML}
                    </div>
                    ${mostrarOpciones ? `
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" 
                                onclick="agregarOpcionEdicion(${index})">
                            <i class="fas fa-plus me-1"></i>Agregar Opción
                        </button>
                    ` : ''}
                </div>
            </div>
        </div>
    `;
        }).join('');
    }

    // =========================
    // SECCIÓN E: RESPONDER ENCUESTA
    // =========================

    let encuestaActual = null;
    let respuestasActuales = {};
    let tiempoInicio = null;

    // Función para responder encuesta
    async function responderEncuesta(id) {
        await cargarEncuestaParaResponder(id);
    }

    async function cargarEncuestaParaResponder(id) {
        try {
            console.log(`📝 Cargando encuesta para responder ID: ${id}`);

            // Mostrar indicador de carga
            mostrarMensaje('info', 'Cargando encuesta...');

            // Obtener datos de la encuesta
            const response = await fetch(`${API_BASE}/encuestas/${id}`);

            if (!response.ok) {
                throw new Error('No se pudo cargar la encuesta');
            }

            const result = await response.json();
            encuestaActual = result.data;

            // Verificar si la encuesta está activa
            if (encuestaActual.estado !== 'activa') {
                mostrarMensaje('warning', `Esta encuesta está ${encuestaActual.estado}. No se puede responder.`);
                cargarEncuestas();
                return;
            }

            // Verificar fechas
            const hoy = new Date();
            if (encuestaActual.fecha_inicio) {
                const fechaInicio = new Date(encuestaActual.fecha_inicio);
                if (hoy < fechaInicio) {
                    mostrarMensaje('info',
                        `Esta encuesta estará disponible a partir del ${fechaInicio.toLocaleDateString()}`);
                    return;
                }
            }

            if (encuestaActual.fecha_fin) {
                const fechaFin = new Date(encuestaActual.fecha_fin);
                if (hoy > fechaFin) {
                    mostrarMensaje('info', `Esta encuesta finalizó el ${fechaFin.toLocaleDateString()}`);
                    return;
                }
            }

            // Inicializar respuestas
            respuestasActuales = {
                encuesta_id: id,
                respuestas: {}
            };

            // Registrar tiempo de inicio
            tiempoInicio = Date.now();

            // Cargar borrador guardado si existe
            cargarBorrador(id);

            // Mostrar la encuesta
            mostrarEncuestaParaResponder();
            showEncuestaSection('E');

        } catch (error) {
            console.error('❌ Error al cargar encuesta para responder:', error);
            mostrarMensaje('error', `Error: ${error.message}`);
            cargarEncuestas();
        }
    }

    function mostrarEncuestaParaResponder() {
        if (!encuestaActual) return;

        // Actualizar título y descripción
        document.getElementById('titulo-encuesta-respuesta').textContent = encuestaActual.titulo;

        const descripcionElement = document.getElementById('descripcion-encuesta');
        if (encuestaActual.descripcion) {
            descripcionElement.textContent = encuestaActual.descripcion;
            descripcionElement.style.display = 'block';
        } else {
            descripcionElement.style.display = 'none';
        }

        // Generar preguntas
        const container = document.getElementById('preguntas-respuestas-container');
        container.innerHTML = generarPreguntasParaResponder(encuestaActual.preguntas || []);

        // Actualizar contador
        actualizarProgreso();

        // Configurar eventos
        configurarEventosRespuestas();
    }

    function generarPreguntasParaResponder(preguntas) {
        if (!preguntas || preguntas.length === 0) {
            return '<div class="alert alert-info">No hay preguntas en esta encuesta.</div>';
        }

        return preguntas.map((pregunta, index) => {
            const esRequerida = pregunta.obligatoria;
            const respuestaGuardada = respuestasActuales.respuestas[pregunta.id];

            let preguntaHTML = `
        <div class="pregunta-respuesta" id="pregunta-${index}" data-pregunta-id="${pregunta.id}">
            <div class="d-flex align-items-center mb-3">
                <span class="pregunta-numero">${index + 1}</span>
                <h5 class="mb-0">${escapeHtml(pregunta.texto)}</h5>
                ${esRequerida ? '<span class="requerida ms-2">* Requerida</span>' : ''}
            </div>
    `;

            // Generar inputs según tipo de pregunta
            switch (pregunta.tipo) {
                case 'opcion_unica':
                    preguntaHTML += generarOpcionUnicaRespuesta(pregunta, index, respuestaGuardada);
                    break;

                case 'opcion_multiple':
                    preguntaHTML += generarOpcionMultipleRespuesta(pregunta, index, respuestaGuardada);
                    break;

                case 'texto_libre':
                    preguntaHTML += generarTextoLibreRespuesta(pregunta, index, respuestaGuardada);
                    break;

                case 'escala':
                    preguntaHTML += generarEscalaRespuesta(pregunta, index, respuestaGuardada);
                    break;

                default:
                    preguntaHTML += '<p class="text-danger">Tipo de pregunta no soportado</p>';
            }

            preguntaHTML += '</div>';
            return preguntaHTML;
        }).join('');
    }

    function generarOpcionUnicaRespuesta(pregunta, index, respuestaGuardada) {
        const opciones = pregunta.opciones || [];
        let html = '<div class="opciones-unica">';

        opciones.forEach((opcion, opcionIndex) => {
            const opcionId = `pregunta-${index}-opcion-${opcionIndex}`;
            const opcionTexto = opcion.texto || opcion;
            const checked = respuestaGuardada && respuestaGuardada.respuesta == opcionTexto ? 'checked' : '';

            html += `
        <div class="opcion-respuesta" onclick="seleccionarOpcionUnicaRespuesta(${index}, ${opcionIndex})">
            <input type="radio" 
                   class="form-check-input me-3" 
                   name="pregunta_${index}" 
                   id="${opcionId}"
                   value="${escapeHtml(opcionTexto)}"
                   ${checked}
                   ${pregunta.obligatoria ? 'required' : ''}>
            <label class="form-check-label w-100" for="${opcionId}" style="cursor: pointer;">
                ${escapeHtml(opcionTexto)}
            </label>
        </div>
    `;
        });

        html += '</div>';
        return html;
    }

    function generarOpcionMultipleRespuesta(pregunta, index, respuestaGuardada) {
        const opciones = pregunta.opciones || [];
        let html = '<div class="opciones-multiple">';

        opciones.forEach((opcion, opcionIndex) => {
            const opcionId = `pregunta-${index}-opcion-${opcionIndex}`;
            const opcionTexto = opcion.texto || opcion;
            const checked = respuestaGuardada &&
                Array.isArray(respuestaGuardada.respuesta) &&
                respuestaGuardada.respuesta.includes(opcionTexto) ? 'checked' : '';

            html += `
        <div class="opcion-respuesta">
            <input type="checkbox" 
                   class="form-check-input me-3" 
                   name="pregunta_${index}[]" 
                   id="${opcionId}"
                   value="${escapeHtml(opcionTexto)}"
                   ${checked}
                   onchange="actualizarRespuestaMultiple(${index}, ${opcionIndex})">
            <label class="form-check-label w-100" for="${opcionId}" style="cursor: pointer;">
                ${escapeHtml(opcionTexto)}
            </label>
        </div>
    `;
        });

        html += '</div>';
        return html;
    }

    function generarTextoLibreRespuesta(pregunta, index, respuestaGuardada) {
        const valor = respuestaGuardada ? respuestaGuardada.respuesta : '';

        return `
    <div class="texto-libre">
        <textarea class="form-control texto-libre-input" 
                  name="pregunta_${index}" 
                  placeholder="Escribe tu respuesta aquí..."
                  ${pregunta.obligatoria ? 'required' : ''}
                  oninput="actualizarRespuestaTexto(${index}, this.value)">${escapeHtml(valor)}</textarea>
        <small class="text-muted">Puedes escribir tanto como quieras</small>
    </div>
`;
    }

    function generarEscalaRespuesta(pregunta, index, respuestaGuardada) {
        const escalaMin = pregunta.escala_min || 1;
        const escalaMax = pregunta.escala_max || 5;
        const valor = respuestaGuardada ? respuestaGuardada.respuesta : null;

        let html = `
    <div class="escala">
        <div class="d-flex justify-content-between mb-2">
            <small>${pregunta.escala_etiqueta_inicio || 'Muy en desacuerdo'}</small>
            <small>${pregunta.escala_etiqueta_fin || 'Muy de acuerdo'}</small>
        </div>
        <div class="escala-numeros">
`;

        for (let i = escalaMin; i <= escalaMax; i++) {
            const selected = valor == i ? 'selected' : '';
            html += `
        <div class="escala-numero ${selected}" 
             onclick="seleccionarEscala(${index}, ${i})"
             title="${i}">
            ${i}
        </div>
    `;
        }

        html += `
        </div>
        <input type="hidden" 
               name="pregunta_${index}" 
               value="${valor || ''}"
               ${pregunta.obligatoria ? 'required' : ''}>
    </div>
`;

        return html;
    }

    // FUNCIONES PARA MANEJAR RESPUESTAS
    function seleccionarOpcionUnicaRespuesta(preguntaIndex, opcionIndex) {
        const preguntaElement = document.getElementById(`pregunta-${preguntaIndex}`);
        const opciones = preguntaElement.querySelectorAll('.opcion-respuesta');

        // Remover selección anterior
        opciones.forEach(opcion => opcion.classList.remove('selected'));

        // Seleccionar nueva
        const opcionSeleccionada = opciones[opcionIndex];
        if (opcionSeleccionada) {
            opcionSeleccionada.classList.add('selected');
            const radioInput = opcionSeleccionada.querySelector('input[type="radio"]');
            if (radioInput) {
                radioInput.checked = true;
                actualizarRespuestaOpcionUnica(preguntaIndex);
            }
        }
    }

    function actualizarRespuestaOpcionUnica(preguntaIndex) {
        const preguntaElement = document.getElementById(`pregunta-${preguntaIndex}`);
        const preguntaId = preguntaElement.dataset.preguntaId;
        const radioSeleccionado = preguntaElement.querySelector('input[type="radio"]:checked');

        if (radioSeleccionado) {
            respuestasActuales.respuestas[preguntaId] = {
                pregunta_id: parseInt(preguntaId),
                tipo: 'opcion_unica',
                respuesta: radioSeleccionado.value
            };

            preguntaElement.classList.add('completada');
            preguntaElement.classList.remove('incompleta');
        }

        actualizarProgreso();
        guardarBorrador();
    }

    function actualizarRespuestaMultiple(preguntaIndex, opcionIndex) {
        const preguntaElement = document.getElementById(`pregunta-${preguntaIndex}`);
        const preguntaId = preguntaElement.dataset.preguntaId;
        const opcionElement = preguntaElement.querySelectorAll('.opcion-respuesta')[opcionIndex];
        const checkbox = opcionElement.querySelector('input[type="checkbox"]');

        if (checkbox.checked) {
            opcionElement.classList.add('selected');
        } else {
            opcionElement.classList.remove('selected');
        }

        const checkboxes = preguntaElement.querySelectorAll('input[type="checkbox"]');
        const respuestasSeleccionadas = Array.from(checkboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.value);

        if (respuestasSeleccionadas.length > 0) {
            respuestasActuales.respuestas[preguntaId] = {
                pregunta_id: parseInt(preguntaId),
                tipo: 'opcion_multiple',
                respuesta: respuestasSeleccionadas
            };

            preguntaElement.classList.add('completada');
            preguntaElement.classList.remove('incompleta');
        } else {
            delete respuestasActuales.respuestas[preguntaId];
            preguntaElement.classList.remove('completada');
            preguntaElement.classList.add('incompleta');
        }

        actualizarProgreso();
        guardarBorrador();
    }

    function actualizarRespuestaTexto(preguntaIndex, valor) {
        const preguntaElement = document.getElementById(`pregunta-${preguntaIndex}`);
        const preguntaId = preguntaElement.dataset.preguntaId;

        if (valor.trim()) {
            respuestasActuales.respuestas[preguntaId] = {
                pregunta_id: parseInt(preguntaId),
                tipo: 'texto_libre',
                respuesta: valor
            };

            preguntaElement.classList.add('completada');
            preguntaElement.classList.remove('incompleta');
        } else {
            delete respuestasActuales.respuestas[preguntaId];
            preguntaElement.classList.remove('completada');
            preguntaElement.classList.add('incompleta');
        }

        actualizarProgreso();
        guardarBorrador();
    }

    function seleccionarEscala(preguntaIndex, valor) {
        const preguntaElement = document.getElementById(`pregunta-${preguntaIndex}`);
        const preguntaId = preguntaElement.dataset.preguntaId;
        const numeros = preguntaElement.querySelectorAll('.escala-numero');
        const inputHidden = preguntaElement.querySelector('input[type="hidden"]');

        // Remover selección anterior
        numeros.forEach(num => num.classList.remove('selected'));

        // Seleccionar nuevo
        const numeroSeleccionado = Array.from(numeros).find(num => parseInt(num.textContent) === valor);
        if (numeroSeleccionado) {
            numeroSeleccionado.classList.add('selected');
            inputHidden.value = valor;

            respuestasActuales.respuestas[preguntaId] = {
                pregunta_id: parseInt(preguntaId),
                tipo: 'escala',
                respuesta: valor.toString()
            };

            preguntaElement.classList.add('completada');
            preguntaElement.classList.remove('incompleta');
        }

        actualizarProgreso();
        guardarBorrador();
    }

    // ACTUALIZAR PROGRESO
    function actualizarProgreso() {
        if (!encuestaActual || !encuestaActual.preguntas) return;

        const totalPreguntas = encuestaActual.preguntas.length;
        const preguntasRequeridas = encuestaActual.preguntas.filter(p => p.obligatoria).length;
        const preguntasRespondidas = Object.keys(respuestasActuales.respuestas).length;

        // Calcular porcentaje
        let porcentaje = 0;
        if (preguntasRequeridas > 0) {
            const requeridasRespondidas = encuestaActual.preguntas
                .filter(p => p.obligatoria)
                .filter(p => {
                    const preguntaId = p.id;
                    return respuestasActuales.respuestas[preguntaId];
                }).length;

            porcentaje = Math.round((requeridasRespondidas / preguntasRequeridas) * 100);
        } else {
            porcentaje = Math.round((preguntasRespondidas / totalPreguntas) * 100);
        }

        // Actualizar UI
        const barraProgreso = document.getElementById('barra-progreso');
        const estadoProgreso = document.getElementById('estado-progreso');
        const contadorPreguntas = document.getElementById('contador-preguntas');

        barraProgreso.style.width = `${porcentaje}%`;
        barraProgreso.textContent = `${porcentaje}%`;

        // Color según progreso
        if (porcentaje === 100) {
            barraProgreso.classList.remove('bg-warning', 'bg-info');
            barraProgreso.classList.add('bg-success');
        } else if (porcentaje >= 50) {
            barraProgreso.classList.remove('bg-warning', 'bg-success');
            barraProgreso.classList.add('bg-info');
        } else {
            barraProgreso.classList.remove('bg-info', 'bg-success');
            barraProgreso.classList.add('bg-warning');
        }

        estadoProgreso.textContent = `${porcentaje}% completado`;
        contadorPreguntas.textContent = `${preguntasRespondidas} de ${totalPreguntas} preguntas`;
    }

    // GUARDAR BORRADOR
    function guardarBorrador() {
        if (!encuestaActual) return;

        const borrador = {
            encuesta_id: encuestaActual.id,
            respuestas: respuestasActuales.respuestas,
            fecha_guardado: new Date().toISOString()
        };

        localStorage.setItem(`borrador_encuesta_${encuestaActual.id}`, JSON.stringify(borrador));
        console.log('💾 Borrador guardado');
    }

    function cargarBorrador(encuestaId) {
        try {
            const borradorGuardado = localStorage.getItem(`borrador_encuesta_${encuestaId}`);
            if (borradorGuardado) {
                const borrador = JSON.parse(borradorGuardado);
                respuestasActuales.respuestas = borrador.respuestas || {};
                console.log('📂 Borrador cargado');
                return true;
            }
        } catch (error) {
            console.warn('Error cargando borrador:', error);
        }
        return false;
    }

    // CONFIGURAR EVENTOS DE RESPUESTAS
    function configurarEventosRespuestas() {
        // Guardar borrador automáticamente cada 30 segundos
        const intervaloBorrador = setInterval(() => {
            if (encuestaActual && Object.keys(respuestasActuales.respuestas).length > 0) {
                guardarBorrador();
            }
        }, 30000);

        // Botón guardar borrador manualmente
        document.getElementById('btn-guardar-borrador').addEventListener('click', function() {
            guardarBorrador();
            mostrarMensaje('success', 'Borrador guardado correctamente');
        });

        // Botón limpiar respuestas
        document.getElementById('btn-limpiar').addEventListener('click', function() {
            if (confirm(
                    '¿Estás seguro de que deseas limpiar todas las respuestas? Se perderán los datos no guardados.'
                )) {
                limpiarRespuestas();
            }
        });

        // Formulario de envío
        document.getElementById('form-respuestas').addEventListener('submit', async function(e) {
            e.preventDefault();
            await enviarRespuestas();
        });

        // Validar campos
        document.querySelectorAll('.texto-libre-input').forEach(textarea => {
            textarea.addEventListener('blur', function() {
                const preguntaIndex = this.name.replace('pregunta_', '');
                if (this.value.trim() === '' && this.required) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
        });
    }

    function limpiarRespuestas() {
        if (!encuestaActual) return;

        // Limpiar objeto de respuestas
        respuestasActuales.respuestas = {};

        // Limpiar inputs
        document.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(input => {
            input.checked = false;
            input.closest('.opcion-respuesta')?.classList.remove('selected');
        });

        document.querySelectorAll('.texto-libre-input').forEach(textarea => {
            textarea.value = '';
        });

        document.querySelectorAll('.escala-numero').forEach(num => {
            num.classList.remove('selected');
        });

        document.querySelectorAll('input[type="hidden"]').forEach(input => {
            input.value = '';
        });

        // Limpiar clases de estado
        document.querySelectorAll('.pregunta-respuesta').forEach(pregunta => {
            pregunta.classList.remove('completada', 'incompleta');
        });

        // Limpiar localStorage
        localStorage.removeItem(`borrador_encuesta_${encuestaActual.id}`);

        // Actualizar progreso
        actualizarProgreso();

        mostrarMensaje('info', 'Respuestas limpiadas');
    }

    // ENVIAR RESPUESTAS
    async function enviarRespuestas() {
        try {
            console.log('📤 Enviando respuestas...');

            const btnEnviar = document.getElementById('btn-enviar-respuestas');
            const originalText = btnEnviar.innerHTML;

            // Deshabilitar botón
            btnEnviar.disabled = true;
            btnEnviar.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Enviando...';

            // Validar preguntas requeridas
            const preguntasRequeridas = encuestaActual.preguntas.filter(p => p.obligatoria);
            const errores = [];

            preguntasRequeridas.forEach(pregunta => {
                const preguntaId = pregunta.id;
                if (!respuestasActuales.respuestas[preguntaId]) {
                    errores.push(`La pregunta "${pregunta.texto}" es requerida`);
                }
            });
            if (errores.length > 0) {
                throw new Error(errores.join('\n'));
            }

            // Preparar datos para enviar (según la nueva estructura del backend)
            const datosEnvio = {
                encuesta_id: encuestaActual.id,
                respuestas: Object.values(respuestasActuales.respuestas)
            };

            console.log('📦 Datos a enviar:', datosEnvio);

            // Enviar al servidor
            const response = await fetch(`${API_BASE}/respuestas`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('[name="_token"]').value
                },
                body: JSON.stringify(datosEnvio)
            });

            const result = await response.json();
            console.log('📩 Respuesta del servidor:', result);

            if (result.success) {
                // Limpiar borrador
                localStorage.removeItem(`borrador_encuesta_${encuestaActual.id}`);

                // Mostrar modal de confirmación
                const modal = new bootstrap.Modal(document.getElementById('modal-confirmacion'));
                modal.show();

                // Registrar en historial
                registrarRespuestaEnHistorial(encuestaActual.id, encuestaActual.titulo);

                // Regresar a la lista de encuestas después de 2 segundos
                setTimeout(() => {
                    cargarEncuestas();
                }, 2000);

            } else {
                throw new Error(result.message || 'Error al enviar respuestas');
            }

        } catch (error) {
            console.error('❌ Error al enviar respuestas:', error);
            mostrarMensaje('error', `Error: ${error.message}`);

            // Rehabilitar botón
            const btnEnviar = document.getElementById('btn-enviar-respuestas');
            btnEnviar.disabled = false;
            btnEnviar.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Enviar respuestas';
        }
    }

    // FUNCIONES AUXILIARES
    function registrarRespuestaEnHistorial(encuestaId, encuestaTitulo) {
        try {
            const historial = JSON.parse(localStorage.getItem('historial_respuestas') || '[]');
            historial.push({
                encuesta_id: encuestaId,
                titulo: encuestaTitulo,
                fecha: new Date().toISOString(),
                completada: true
            });

            // Mantener solo las últimas 20 respuestas
            if (historial.length > 20) {
                historial.shift();
            }

            localStorage.setItem('historial_respuestas', JSON.stringify(historial));
        } catch (error) {
            console.warn('Error registrando en historial:', error);
        }
    }
    // =========================
    // INICIALIZACIÓN
    // =========================
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🚀 === SISTEMA DE ENCUESTAS INICIADO ===');
        console.log('🔗 API Base:', API_BASE);
        console.log('📍 URL actual:', window.location.href);

        // Cargar encuestas al inicio
        cargarEncuestas();

        // Configurar botón agregar pregunta
        const btnAgregar = document.getElementById('btnAgregarPregunta');
        if (btnAgregar) {
            btnAgregar.addEventListener('click', agregarPregunta);
        } else {
            console.error('❌ No se encontró el botón btnAgregarPregunta');
        }

        console.log('✅ Sistema inicializado correctamente');
    });
    cargarEncuestas();
</script>
<!-- Chart.js para gráficos -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- jsPDF para exportar PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<!-- html2canvas para capturar gráficos -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<!-- SheetJS (XLSX) para exportar Excel -->
<script src="https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js"></script>
<style>
    .required::after {
        content: " *";
        color: red;
    }

    .section {
        transition: all 0.3s ease;
    }

    .card {
        border: none;
        border-radius: 10px;
    }

    .btn-group-sm>.btn {
        padding: 0.25rem 0.5rem;
    }

    .table th {
        border-top: none;
        font-weight: 600;
    }

    .progress {
        border-radius: 3px;
    }

    .pregunta-card {
        border-left: 4px solid #007bff !important;
    }

    .card-header.bg-light {
        background-color: #f8f9fa !important;
    }

    .pregunta-numero {
        display: inline-block;
        background: #4361ee;
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        text-align: center;
        line-height: 30px;
        margin-right: 10px;
        font-weight: bold;
    }

    .opcion-respuesta {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        margin-bottom: 8px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .opcion-respuesta:hover {
        background: #f8f9fa;
        border-color: #4361ee;
    }

    .opcion-respuesta.selected {
        background: #e7f1ff;
        border-color: #4361ee;
        box-shadow: 0 2px 5px rgba(67, 97, 238, 0.2);
    }

    .texto-libre-input {
        min-height: 100px;
        resize: vertical;
    }

    .escala-numeros {
        display: flex;
        justify-content: space-between;
        margin-top: 15px;
        gap: 10px;
    }

    .escala-numero {
        flex: 1;
        max-width: 50px;
        height: 50px;
        border-radius: 10px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        font-weight: bold;
        font-size: 1.2rem;
    }

    .escala-numero:hover {
        background: #e9ecef;
        transform: scale(1.05);
    }

    .escala-numero.selected {
        background: #4361ee;
        color: white;
        transform: scale(1.1);
        box-shadow: 0 3px 8px rgba(67, 97, 238, 0.3);
    }

    .requerida {
        color: #dc3545;
        font-size: 0.9em;
        font-weight: 500;
    }

    .completada {
        border-left: 4px solid #28a745;
        background: #f8fff9;
    }

    .incompleta {
        border-left: 4px solid #ffc107;
        background: #fffdf6;
    }

    .respuesta-section {
        max-width: 900px;
        margin: 0 auto;
    }

    .pregunta-respuesta {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border: 1px solid #e0e0e0;
    }

    .pregunta-respuesta:hover {
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
</style>
