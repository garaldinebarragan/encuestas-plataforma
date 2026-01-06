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


                <button class="btn btn-primary btn-sm" onclick="showEncuestaSection('B')">
                    <i class="fas fa-plus"></i> Nueva Encuesta
                </button>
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
                                                    <option value="evaluacion_jerarquica_90">Evaluación Jerárquica</option>
                                                    <option value="clima_laboral">Clima Laboral</option>
                                                    <option value="evaluacion_desempeno">Evaluación de Desempeño</option>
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
                                <button type="button" class="btn btn-primary btn-sm" id="btnAgregarPregunta">
                                    <i class="fas fa-plus me-1"></i> Agregar Pregunta
                                </button>
                            </div>
                            <div class="card-body">
                                <div id="preguntas-container"></div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success " id="crear_encuesta">
                                <i class="fas fa-save me-1"></i> Guardar Encuesta
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="showEncuestaSection('A')">Cancelar</button>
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
                            <input type="text" class="form-control texto-pregunta" name="preguntas[][texto]" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label required">Tipo de pregunta</label>
                            <select class="form-select tipo-pregunta" name="preguntas[][tipo]" required>
                                <option value="opcion_unica">Opción única</option>
                                <option value="opcion_multiple">Opción múltiple</option>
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
                <h3 class="mb-0">✏️ Editar Encuesta</h3>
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
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0"><i class="bi bi-eye"></i> Visualizar Encuesta</h3>
                <button class="btn btn-secondary btn-sm" onclick="showEncuestaSection('A')">
                    <i class="fas fa-arrow-left"></i> Volver
                </button>
            </div>
            <div class="card-body" id="view-encuesta-container">
                <!-- Dinámico -->
            </div>
        </div>
    </div>

    <!-- ===========================
         SECCIÓN E: RESPONDER ENCUESTA
    ============================ -->
    <div class="section section-e" style="display: none;">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0"><i class="fas fa-user-edit"></i> Editar Usuario</h3>
                <button class="btn btn-secondary btn-sm" onclick="showEncuestaSection('A')">
                    <i class="fas fa-arrow-left"></i> Volver a la lista
                </button>
            </div>
            <div class="card-body" id="answer-form-container">
                <!-- El contenido se carga dinámicamente -->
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

        document.querySelector('.container-fluid').insertBefore(alertDiv, document.querySelector('.container-fluid').firstChild);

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
    async function cargarEstadisticasEncuestas() {
        try {
            console.log('📊 Cargando estadísticas...');
            const response = await fetch(`${API_BASE}/encuestas-stats`);
            const result = await response.json();

            console.log('📈 Respuesta de estadísticas:', result);

            if (result.success) {
                actualizarEstadisticasEncuestas(result.data);
            } else {
                // Si falla la API, calcular desde los datos locales
                calcularEstadisticasDesdeDatos();
            }
        } catch (error) {
            console.warn('⚠️ Error cargando estadísticas, calculando localmente:', error);
            calcularEstadisticasDesdeDatos();
        }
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

    function calcularEstadisticasDesdeDatos() {
        console.log('🔄 Calculando estadísticas desde datos locales...');

        // Obtener todas las filas de la tabla
        const filas = document.querySelectorAll('#encuestasBody tr');
        let total = 0;
        let activas = 0;
        let borradores = 0;
        let inactivas = 0;

        filas.forEach(fila => {
            // Solo contar filas que no sean de "no hay datos" o "cargando"
            if (!fila.querySelector('td[colspan]')) {
                total++;

                // Buscar el badge de estado
                const badge = fila.querySelector('.badge');
                if (badge) {
                    const estado = badge.textContent.trim().toLowerCase();
                    if (estado === 'activa') activas++;
                    else if (estado === 'borrador') borradores++;
                    else if (estado === 'inactiva') inactivas++;
                }
            }
        });

        console.log(`📊 Estadísticas calculadas: Total=${total}, Activas=${activas}, Borradores=${borradores}, Inactivas=${inactivas}`);

        // Actualizar UI
        document.getElementById('totalEncuestas').textContent = total;
        document.getElementById('encuestasActivas').textContent = activas;
        document.getElementById('encuestasBorradores').textContent = borradores;
        document.getElementById('encuestasInactivas').textContent = inactivas;

        actualizarBarrasProgreso(total, activas, borradores, inactivas);
    }

    function actualizarBarrasProgreso(total, activas, borradores, inactivas) {
        console.log('📊 Actualizando barras de progreso...');

        const porcentajeActivas = total > 0 ? (activas / total) * 100 : 0;
        const porcentajeBorradores = total > 0 ? (borradores / total) * 100 : 0;
        const porcentajeInactivas = total > 0 ? (inactivas / total) * 100 : 0;

        console.log(`📈 Porcentajes: Activas=${porcentajeActivas}%, Borradores=${porcentajeBorradores}%, Inactivas=${porcentajeInactivas}%`);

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
            actualizarEstadisticasEncuestas({
                total: 0,
                activas: 0,
                borradores: 0,
                inactivas: 0
            });
            return;
        }

        let html = '';
        encuestas.forEach(encuesta => {
            const descripcionCorta = encuesta.descripcion ?
                (encuesta.descripcion.length > 50 ? encuesta.descripcion.substring(0, 50) + '...' : encuesta.descripcion) :
                '-';

            const anonima = encuesta.anonima === 1 || encuesta.anonima === true;
            const usuarioNombre = encuesta.usuario?.nombre || 'Sistema';
            const clasificacionesMap = {
                onboarding: 'Onboarding',
                evaluacion_jerarquica_90: 'Evaluación Jerárquica',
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
                        ? '<span class="text-muted badge "><i class="fas fa-user-secret"></i> Anónima</span>'
                        : `<span class="text-primary badge"><i class="fas fa-user"></i> ${usuarioNombre}</span>`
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
                    <button class="btn btn-sm btn-outline-primary" onclick="editarEncuesta(${encuesta.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="eliminarEncuesta(${encuesta.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                    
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

        actualizarEstadisticasEncuestas(stats);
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
            cargarEstadisticasEncuestas(); // ← AGREGAR ESTA LÍNEA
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
                        throw new Error(`La pregunta "${textoPregunta}" debe tener al menos 2 opciones válidas`);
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

    // Función para ver encuesta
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
                    mostrarMensaje('error', 'El servidor devolvió una página HTML en lugar de JSON. Verifica el endpoint de la API.');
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
                    opcionesHTML = `
                    <div class="mt-2">
                        <strong>Opciones:</strong>
                        <ul class="list-group list-group-flush mt-1">
                            ${pregunta.opciones.map(opcion => 
                                `<li class="list-group-item">${opcion.texto}</li>`
                            ).join('')}
                        </ul>
                    </div>
                `;
                }

                return `
                <div class="card mb-3">
                    <div class="card-header">
                        <h6 class="mb-0">Pregunta ${index + 1}</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Texto:</strong> ${pregunta.texto}</p>
                        <p><strong>Tipo:</strong> ${tipoPreguntaMap[pregunta.tipo] || pregunta.tipo}</p>
                        <p><strong>Obligatoria:</strong> ${pregunta.obligatoria ? 'Sí' : 'No'}</p>
                        ${opcionesHTML}
                    </div>
                </div>
            `;
            }).join('');
        } else {
            preguntasHTML = '<div class="alert alert-info">No hay preguntas en esta encuesta.</div>';
        }

        container.innerHTML = `
        <div class="row">
            <div class="col-md-8">
                <!-- INFORMACIÓN GENERAL -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="mb-0">${encuesta.titulo}</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong>Estado:</strong> 
                                    <span class="badge bg-${encuesta.estado === 'activa' ? 'success' : encuesta.estado === 'borrador' ? 'warning' : 'danger'}">
                                        ${encuesta.estado}
                                    </span>
                                </p>
                                <p><strong>Clasificación:</strong> 
                                    <span class="badge bg-info">
                                        ${clasificacionesMap[encuesta.clasificacion] || encuesta.clasificacion || 'Sin clasificación'}
                                    </span>
                                </p>
                                <p><strong>Anónima:</strong> ${encuesta.anonima ? 'Sí' : 'No'}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Fecha inicio:</strong> ${encuesta.fecha_inicio ? new Date(encuesta.fecha_inicio).toLocaleDateString('es-MX') : 'No definida'}</p>
                                <p><strong>Fecha fin:</strong> ${encuesta.fecha_fin ? new Date(encuesta.fecha_fin).toLocaleDateString('es-MX') : 'No definida'}</p>
                                <p><strong>Creada:</strong> ${new Date(encuesta.created_at).toLocaleDateString('es-MX')}</p>
                            </div>
                        </div>
                        
                        ${encuesta.descripcion ? `
                            <div class="mb-3">
                                <strong>Descripción:</strong>
                                <p class="mb-0">${encuesta.descripcion}</p>
                            </div>
                        ` : ''}
                    </div>
                </div>
                
                <!-- PREGUNTAS -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Preguntas (${encuesta.preguntas ? encuesta.preguntas.length : 0})</h5>
                    </div>
                    <div class="card-body">
                        ${preguntasHTML}
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- ACCIONES -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Acciones</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" onclick="editarEncuesta(${encuesta.id})">
                                <i class="fas fa-edit me-2"></i> Editar Encuesta
                            </button>
                            <button class="btn btn-success" onclick="responderEncuesta(${encuesta.id})">
                                <i class="fas fa-comment me-2"></i> Ver Respuestas
                            </button>
                            <button class="btn btn-secondary" onclick="showEncuestaSection('A')">
                                <i class="fas fa-arrow-left me-2"></i> Volver a la lista
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- ESTADÍSTICAS -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Estadísticas</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <h3>${encuesta.preguntas ? encuesta.preguntas.length : 0}</h3>
                            <p class="text-muted">Preguntas</p>
                        </div>
                        <div class="text-center mt-3">
                            <h3>0</h3>
                            <p class="text-muted">Respuestas</p>
                        </div>
                    </div>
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
                                                📋 Onboarding
                                            </option>
                                            <option value="evaluacion_jerarquica_90" ${encuesta.clasificacion === 'evaluacion_jerarquica_90' ? 'selected' : ''}>
                                                📊 Evaluación Jerárquica 90°
                                            </option>
                                            <option value="clima_laboral" ${encuesta.clasificacion === 'clima_laboral' ? 'selected' : ''}>
                                                🌡️ Clima Laboral
                                            </option>
                                            <option value="evaluacion_desempeno" ${encuesta.clasificacion === 'evaluacion_desempeno' ? 'selected' : ''}>
                                                📈 Evaluación de Desempeño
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
                                    <i class="fas fa-user-secret me-1"></i>Encuesta anónima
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
                            <button type="button" class="btn btn-light btn-sm" id="btnAgregarPreguntaEdit">
                                <i class="fas fa-plus me-1"></i>Agregar Pregunta
                            </button>
                        </div>
                        <div class="card-body" id="preguntas-edit-container">
                            ${await generarPreguntasEdicionCompleto(encuesta.preguntas || [])}
                        </div>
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
                                        🔘 Opción única
                                    </option>
                                    <option value="opcion_multiple" ${pregunta.tipo === 'opcion_multiple' ? 'selected' : ''}>
                                        ☑️ Opción múltiple
                                    </option>
                                    <option value="texto_libre" ${pregunta.tipo === 'texto_libre' ? 'selected' : ''}>
                                        ✏️ Texto libre
                                    </option>
                                    <option value="escala" ${pregunta.tipo === 'escala' ? 'selected' : ''}>
                                        📊 Escala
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

            // Recoger preguntas
            const preguntaCards = document.querySelectorAll('.pregunta-edit-card');
            if (preguntaCards.length === 0) {
                throw new Error('Debe agregar al menos una pregunta');
            }

            preguntaCards.forEach((card, index) => {
                const pregunta = {
                    id: card.querySelector('input[name$="[id]"]')?.value || null,
                    texto: card.querySelector('input[name$="[texto]"]').value.trim(),
                    tipo: card.querySelector('select[name$="[tipo]"]').value,
                    obligatoria: card.querySelector('input[name$="[obligatoria]"]')?.checked || false,
                    opciones: []
                };

                // Validar pregunta
                if (!pregunta.texto) {
                    throw new Error(`La pregunta ${index + 1} no tiene texto`);
                }

                // Recoger opciones si el tipo lo requiere
                if (pregunta.tipo !== 'texto_libre') {
                    const opcionesInputs = card.querySelectorAll('input[name$="[opciones]"]');
                    opcionesInputs.forEach(input => {
                        const textoOpcion = input.value.trim();
                        if (textoOpcion) {
                            pregunta.opciones.push({
                                texto: textoOpcion
                            });
                        }
                    });

                    if (pregunta.opciones.length < 2) {
                        throw new Error(`La pregunta "${pregunta.texto}" debe tener al menos 2 opciones`);
                    }
                }

                datos.preguntas.push(pregunta);
            });

            console.log('📤 Enviando datos:', datos);

            // Enviar al servidor
            const response = await fetch(`${API_BASE}/encuestas/${encuestaId}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': datos._token
                },
                body: JSON.stringify(datos)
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
                <button type="button" class="btn btn-sm btn-danger" onclick="eliminarPreguntaEdicion(${index})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <div class="card-body">
                <input type="hidden" name="preguntas[${index}][id]" value="">
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label required">Texto de la pregunta</label>
                            <input type="text" class="form-control" 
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



    function responderEncuesta(id) {
        mostrarMensaje('info', `📝 Funcionalidad de responder encuesta ID: ${id} en desarrollo`);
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
</style>