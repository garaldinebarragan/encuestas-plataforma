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
        } else if (section === 'B') {
            // Resetear formulario
            document.getElementById('formEncuesta').reset();
            document.getElementById('preguntas-container').innerHTML = '';
            agregarPregunta(); // Agregar primera pregunta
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
                    <button class="btn btn-sm btn-outline-secondary" onclick="showEncuestas(${encuesta.id})">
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

    function editarEncuesta(id) {
        mostrarMensaje('info', '✏️ Funcionalidad de edición en desarrollo');
    }

    function verEncuesta(id) {
        mostrarMensaje('info', `👁️ Funcionalidad de ver detalles encuesta ID: ${id} en desarrollo`);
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