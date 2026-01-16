<div class="container-fluid py-4">
    <!-- ===========================
         SECCIÓN A: LISTA DE EXÁMENES
    ============================ -->
    <div class="section section-a active">
        <h3 class="mb-4">Gestión de Exámenes</h3>

        <!-- ======= TARJETAS DE ESTADÍSTICAS ======= -->
        <div class="row mb-4">
            <div class="col-md-3" id="cardTotal">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-secondary">TOTAL EXÁMENES</h6>
                        <h3 id="totalExamenes">0</h3>
                        <p class="text-muted mb-0">Exámenes en el sistema</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3" id="cardActivos">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-success">EXÁMENES ACTIVOS</h6>
                        <h3 id="examenesActivos">0</h3>
                        <div class="progress mt-2" style="height: 6px;">
                            <div id="barraActivos" class="progress-bar bg-success" style="width: 0%"></div>
                        </div>
                        <p class="text-muted mt-1" id="porcentajeActivos"></p>
                    </div>
                </div>
            </div>

            <div class="col-md-3" id="cardBorradores">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-warning">BORRADORES</h6>
                        <h3 id="examenesBorradores">0</h3>
                        <div class="progress mt-2" style="height: 6px;">
                            <div id="barraBorradores" class="progress-bar bg-warning" style="width: 0%"></div>
                        </div>
                        <p class="text-muted mt-1" id="porcentajeBorradores"></p>
                    </div>
                </div>
            </div>

            <div class="col-md-3" id="cardFinalizados">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-info">FINALIZADOS</h6>
                        <h3 id="examenesFinalizados">0</h3>
                        <div class="progress mt-2" style="height: 6px;">
                            <div id="barraFinalizados" class="progress-bar bg-info" style="width: 0%"></div>
                        </div>
                        <p class="text-muted mt-1" id="porcentajeFinalizados"></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======= TABLA DE EXÁMENES ======= -->
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex gap-3 align-items-center">
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" id="filtroEstado" onchange="filtrarExamenes()">
                            <option value="">Todos los estados</option>
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                            <option value="borrador">Borrador</option>
                            <option value="finalizado">Finalizado</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo de Examen</label>
                        <select class="form-select" id="filtroTipo" onchange="filtrarExamenes()">
                            <option value="">Todos los tipos</option>
                            <option value="evaluacion_conocimientos">Evaluación de Conocimientos</option>
                            <option value="certificacion">Certificación</option>
                            <option value="practico">Examen Práctico</option>
                            <option value="teorico">Examen Teórico</option>
                            <option value="habilidades">Evaluación de Habilidades</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Respuestas</label>
                        <select class="form-select" id="filtroRespuestas" onchange="filtrarExamenes()">
                            <option value="">Todas las cantidades</option>
                            <option value="0">0 respuestas</option>
                            <option value="1-5">1-5 respuestas</option>
                            <option value="6-10">6-10 respuestas</option>
                            <option value="11-20">11-20 respuestas</option>
                            <option value="21+">21+ respuestas</option>
                        </select>
                    </div>
                </div>

                <button class="btn btn-primary btn-sm" onclick="showExamenSection('B')">
                    <i class="fas fa-plus"></i> Nuevo Examen
                </button>
            </div>

            <div class="card-body">
                <h5 class="mb-3">Lista de Exámenes</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tablaExamenes">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Tipo</th>
                                <th>Respuestas</th>
                                <th>Estado</th>
                                <th>Puntaje</th>
                                <th>Tiempo (min)</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Creador</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="examenesBody">
                            <tr>
                                <td colspan="11" class="text-center">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Cargando...</span>
                                    </div>
                                    <p class="mt-2">Cargando exámenes...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ===========================
         SECCIÓN B: CREAR EXAMEN
    ============================ -->
    <div class="section section-b" style="display: none;">
        <div class="card shadow-sm">
            <div class="row">
                <div class="col-12" style="padding: 5%;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="fas fa-file-circle-plus"></i> Crear Nuevo Examen</h2>
                        <button class="btn btn-secondary" onclick="showExamenSection('A')">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </button>
                    </div>
                    <div id="alerta"></div>

                    <form id="formExamen">
                        @csrf

                        <!-- INFORMACIÓN GENERAL -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Información del Examen</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Título del Examen *</label>
                                            <input type="text" class="form-control" name="titulo" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Estado</label>
                                            <select class="form-select" name="estado">
                                                <option value="activo">Activo</option>
                                                <option value="inactivo">Inactivo</option>
                                                <option value="borrador">Borrador</option>
                                                <option value="finalizado">Finalizado</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Tipo de Examen</label>
                                            <select class="form-select" name="tipo_examen">
                                                <option value="evaluacion_conocimientos">Evaluación de Conocimientos</option>
                                                <option value="certificacion">Certificación</option>
                                                <option value="practico">Examen Práctico</option>
                                                <option value="teorico">Examen Teórico</option>
                                                <option value="habilidades">Evaluación de Habilidades</option>
                                            </select>
                                        </div>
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
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Número de Respuestas</label>
                                                    <input type="number" class="form-control" name="respuestas" min="0" value="0">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Puntaje Mínimo (%)</label>
                                                    <input type="number" class="form-control" name="puntaje_minimo" min="0" max="100" value="70">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Duración (minutos)</label>
                                            <input type="number" class="form-control" name="duracion_minutos" min="1" value="60">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Número de Intentos</label>
                                            <input type="number" class="form-control" name="intentos_permitidos" min="1" value="1">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Fecha de inicio</label>
                                            <input type="datetime-local" class="form-control" name="fecha_inicio">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Fecha de fin</label>
                                            <input type="datetime-local" class="form-control" name="fecha_fin">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3 form-check">
                                            <input class="form-check-input" type="checkbox" name="mostrar_resultados" value="1">
                                            <label class="form-check-label">Mostrar resultados al finalizar</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3 form-check">
                                            <input class="form-check-input" type="checkbox" name="aleatorizar_preguntas" value="1">
                                            <label class="form-check-label">Aleatorizar preguntas</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PREGUNTAS DEL EXAMEN -->
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Preguntas del Examen</h5>
                                <div>
                                    <button type="button" class="btn btn-primary btn-sm" id="btnAgregarPregunta">
                                        <i class="fas fa-plus me-1"></i> Agregar Pregunta
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="preguntas-container"></div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success" id="crear_examen">
                                <i class="fas fa-save me-1"></i> Guardar Examen
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="showExamenSection('A')">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Template para preguntas de examen -->
    <template id="template-pregunta-examen">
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
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required">Texto de la pregunta</label>
                            <input type="text" class="form-control texto-pregunta" name="preguntas[][texto]" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label required">Tipo de pregunta</label>
                            <select class="form-select tipo-pregunta" name="preguntas[][tipo]" required>
                                <option value="opcion_unica">Opción única</option>
                                <option value="opcion_multiple">Opción múltiple</option>
                                <option value="verdadero_falso">Verdadero/Falso</option>
                                <option value="texto_corto">Texto corto</option>
                                <option value="texto_largo">Texto largo</option>
                                <option value="emparejamiento">Emparejamiento</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label required">Puntaje</label>
                            <input type="number" class="form-control puntaje-pregunta" name="preguntas[][puntaje]" min="1" value="1" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Explicación (para retroalimentación)</label>
                            <textarea class="form-control explicacion-pregunta" name="preguntas[][explicacion]" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <input type="text" class="form-control categoria-pregunta" name="preguntas[][categoria]" placeholder="Ej: Matemáticas, Historia, etc.">
                        </div>
                    </div>
                </div>

                <!-- Contenedor para opciones -->
                <div class="opciones-container mt-3">
                    <label class="form-label">Opciones de respuesta</label>
                    <div class="opciones-list"></div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-sm btn-outline-primary btnAgregarOpcion">
                            <i class="fas fa-plus"></i> Agregar Opción
                        </button>
                        <small class="text-muted ms-2">Marca la opción correcta</small>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- Template para opciones de pregunta -->
    <template id="template-opcion">
        <div class="input-group mb-2">
            <div class="input-group-text">
                <input class="form-check-input mt-0 opcion-correcta" type="radio" name="opcion_correcta_{index}" value="{opcionIndex}">
            </div>
            <input type="text" class="form-control opcion-texto" placeholder="Texto de la opción" required>
            <input type="hidden" class="opcion-correcta-hidden" name="preguntas[][opciones][][correcta]" value="0">
            <button type="button" class="btn btn-outline-danger btnEliminarOpcion">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </template>
</div>


<script>
    // ============================================
    // VARIABLES Y CONFIGURACIÓN GLOBAL
    // ============================================

    const API_BASE = 'http://localhost/encuestas/public/api';
    let todosExamenes = [];
    let examenesFiltrados = [];

    // ============================================
    // FUNCIONES PARA MANEJAR LAS SECCIONES
    // ============================================
    function showExamenSection(section) {
        // Ocultar todas las secciones
        document.querySelectorAll('.section').forEach(sec => {
            sec.style.display = 'none';
            sec.classList.remove('active');
        });

        // Mostrar la sección seleccionada
        const sectionElement = document.querySelector(`.section-${section.toLowerCase()}`);
        if (sectionElement) {
            sectionElement.style.display = 'block';
            sectionElement.classList.add('active');

            // Si es la sección A (lista), cargar los exámenes
            if (section === 'A') {
                cargarExamenes();
            }

            // Si es la sección B (crear), inicializar formulario
            if (section === 'B') {
                inicializarFormularioExamen();
            }
        }
    }

    // ============================================
    // FUNCIONES PARA CARGAR Y MOSTRAR EXÁMENES
    // ============================================
    async function cargarExamenes() {
        try {
            const examenesBody = document.getElementById('examenesBody');

            // Mostrar loading
            examenesBody.innerHTML = `
<tr>
    <td colspan="11" class="text-center">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
        <p class="mt-2">Cargando exámenes...</p>
    </td>
</tr>
`;

            // Llamada a la API
            const respuesta = await fetch(`${API_BASE}/examenes`);
            const resultado = await respuesta.json();

            if (!respuesta.ok) {
                throw new Error(resultado.message || 'Error en la API');
            }

            if (!resultado.success) {
                throw new Error(resultado.message || 'Error al obtener exámenes');
            }

            // Los exámenes están en resultado.data.data (debido a la paginación)
            todosExamenes = resultado.data.data || [];

            // Actualizar estadísticas
            actualizarEstadisticas(todosExamenes);

            // Mostrar todos los exámenes inicialmente
            examenesFiltrados = [...todosExamenes];
            mostrarExamenesEnTabla(examenesFiltrados);

        } catch (error) {
            console.error('Error cargando exámenes:', error);
            document.getElementById('examenesBody').innerHTML = `
<tr>
    <td colspan="11" class="text-center text-danger">
        <i class="fas fa-exclamation-triangle"></i>
        Error al cargar los exámenes: ${error.message}
    </td>
</tr>
`;
        }
    }

    function mostrarExamenesEnTabla(examenes) {
        const examenesBody = document.getElementById('examenesBody');

        if (examenes.length === 0) {
            examenesBody.innerHTML = `
<tr>
    <td colspan="11" clss="text-center text-muted">
        <i class="fas fa-search"></i>
        No se encontraron exámenes con los filtros aplicados.
    </td>
</tr>
`;
            return;
        }

        let html = '';

        examenes.forEach(examen => {
            const estadoClass = getEstadoClass(examen.estado);
            const tipoTexto = getTipoTexto(examen.tipo_examen);

            html += `
<tr>
    <td>${examen.id}</td>
    <td>
        <strong>${examen.titulo}</strong>
        ${examen.descripcion ? `<br><small class="text-muted">${examen.descripcion.substring(0, 50)}${examen.descripcion.length > 50 ? '...' : ''}</small>` : ''}
    </td>
    <td>${tipoTexto}</td>
    <td>
        <span class="badge bg-info">${examen.respuestas || 0}</span>
    </td>
    <td>
        <span class="badge ${estadoClass}">${examen.estado}</span>
    </td>
    <td>
        <strong>${examen.puntaje_total || 0}</strong>
        <br>
        <small class="text-muted">Mín: ${examen.puntaje_minimo}%</small>
    </td>
    <td>${examen.duracion_minutos}</td>
    <td>${formatFecha(examen.fecha_inicio)}</td>
    <td>${formatFecha(examen.fecha_fin)}</td>
    <td>${examen.usuario ? examen.usuario.nombre : 'Sistema'}</td>
    <td>
        <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-outline-primary" onclick="editarExamen(${examen.id})" title="Editar">
                <i class="fas fa-edit"></i>
            </button>
            <button type="button" class="btn btn-outline-success" onclick="verExamen(${examen.id})" title="Ver">
                <i class="fas fa-eye"></i>
            </button>
            <button type="button" class="btn btn-outline-info" onclick="asignarExamen(${examen.id})" title="Asignar">
                <i class="fas fa-user-plus"></i>
            </button>
            <button type="button" class="btn btn-outline-danger" onclick="eliminarExamen(${examen.id})" title="Eliminar">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </td>
</tr>
`;
        });

        examenesBody.innerHTML = html;
    }

    // ============================================
    // FUNCIONES DE FILTRADO
    // ============================================
    function filtrarExamenes() {
        const estado = document.getElementById('filtroEstado').value;
        const tipo = document.getElementById('filtroTipo').value;
        const respuestasFiltro = document.getElementById('filtroRespuestas').value;

        examenesFiltrados = todosExamenes.filter(examen => {
            // Filtrar por estado
            if (estado && examen.estado !== estado) return false;

            // Filtrar por tipo
            if (tipo && examen.tipo_examen !== tipo) return false;

            // Filtrar por respuestas
            if (respuestasFiltro) {
                const respuestas = examen.respuestas || 0;
                if (respuestasFiltro === '0' && respuestas !== 0) return false;
                if (respuestasFiltro === '1-5' && (respuestas < 1 || respuestas > 5)) return false;
                if (respuestasFiltro === '6-10' && (respuestas < 6 || respuestas > 10)) return false;
                if (respuestasFiltro === '11-20' && (respuestas < 11 || respuestas > 20)) return false;
                if (respuestasFiltro === '21+' && respuestas <= 20) return false;
            }

            return true;
        });

        mostrarExamenesEnTabla(examenesFiltrados);
    }

    // ============================================
    // FUNCIONES DE ACTUALIZACIÓN DE ESTADÍSTICAS
    // ============================================
    function actualizarEstadisticas(examenes) {
        const total = examenes.length;
        const activos = examenes.filter(e => e.estado === 'activo').length;
        const borradores = examenes.filter(e => e.estado === 'borrador').length;
        const finalizados = examenes.filter(e => e.estado === 'finalizado').length;

        // Actualizar contadores
        document.getElementById('totalExamenes').textContent = total;
        document.getElementById('examenesActivos').textContent = activos;
        document.getElementById('examenesBorradores').textContent = borradores;
        document.getElementById('examenesFinalizados').textContent = finalizados;

        // Calcular porcentajes
        const porcentajeActivos = total > 0 ? Math.round((activos / total) * 100) : 0;
        const porcentajeBorradores = total > 0 ? Math.round((borradores / total) * 100) : 0;
        const porcentajeFinalizados = total > 0 ? Math.round((finalizados / total) * 100) : 0;

        // Actualizar barras de progreso
        document.getElementById('barraActivos').style.width = `${porcentajeActivos}%`;
        document.getElementById('barraBorradores').style.width = `${porcentajeBorradores}%`;
        document.getElementById('barraFinalizados').style.width = `${porcentajeFinalizados}%`;

        // Actualizar textos de porcentaje
        document.getElementById('porcentajeActivos').textContent = `${porcentajeActivos}% del total`;
        document.getElementById('porcentajeBorradores').textContent = `${porcentajeBorradores}% del total`;
        document.getElementById('porcentajeFinalizados').textContent = `${porcentajeFinalizados}% del total`;

        // Añadir clases interactivas a las tarjetas
        const tarjetas = ['cardTotal', 'cardActivos', 'cardBorradores', 'cardFinalizados'];
        tarjetas.forEach(id => {
            const card = document.getElementById(id);
            card.style.cursor = 'pointer';
            card.addEventListener('click', () => filtrarPorCard(id));
        });
    }

    function filtrarPorCard(cardId) {
        let estado = '';

        switch (cardId) {
            case 'cardActivos':
                estado = 'activo';
                break;
            case 'cardBorradores':
                estado = 'borrador';
                break;
            case 'cardFinalizados':
                estado = 'finalizado';
                break;
            default:
                // Si es el total, mostrar todos
                examenesFiltrados = [...todosExamenes];
                mostrarExamenesEnTabla(examenesFiltrados);
                return;
        }

        // Aplicar filtro
        document.getElementById('filtroEstado').value = estado;
        filtrarExamenes();
    }

    // ============================================
    // FUNCIONES DE ACCIONES SOBRE EXÁMENES
    // ============================================
    function editarExamen(id) {
        // Aquí deberías redirigir o cargar el formulario de edición
        alert(`Editar examen ${id} - Esta funcionalidad se implementará después`);
        // showExamenSection('B'); // Para ir al formulario de edición
        // cargarDatosExamen(id);
    }

    function verExamen(id) {
        // Redirigir a la vista de detalles del examen
        window.location.href = `/examenes/${id}`;
    }

    function asignarExamen(id) {
        // Mostrar modal para asignar examen a usuarios
        alert(`Asignar examen ${id} - Esta funcionalidad se implementará después`);
    }

    async function eliminarExamen(id) {
        if (!confirm('¿Estás seguro de que deseas eliminar este examen?')) {
            return;
        }

        try {
            const response = await fetch(`${API_BASE}/examenes/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            });

            const resultado = await response.json();

            if (response.ok && resultado.success) {
                // Eliminar del array local
                todosExamenes = todosExamenes.filter(examen => examen.id !== id);
                examenesFiltrados = examenesFiltrados.filter(examen => examen.id !== id);

                // Actualizar tabla
                mostrarExamenesEnTabla(examenesFiltrados);

                // Actualizar estadísticas
                actualizarEstadisticas(todosExamenes);

                // Mostrar mensaje de éxito
                mostrarAlerta(resultado.message || 'Examen eliminado correctamente', 'success');
            } else {
                throw new Error(resultado.message || 'Error al eliminar el examen');
            }
        } catch (error) {
            console.error('Error:', error);
            mostrarAlerta(error.message || 'Error al eliminar el examen', 'danger');
        }
    }

    // ============================================
    // FUNCIONES AUXILIARES
    // ============================================
    function getEstadoClass(estado) {
        const clases = {
            'activo': 'bg-success',
            'inactivo': 'bg-secondary',
            'borrador': 'bg-warning',
            'finalizado': 'bg-info'
        };
        return clases[estado] || 'bg-secondary';
    }

    function getTipoTexto(tipo) {
        const tipos = {
            'evaluacion_conocimientos': 'Evaluación',
            'certificacion': 'Certificación',
            'practico': 'Práctico',
            'teorico': 'Teórico',
            'habilidades': 'Habilidades'
        };
        return tipos[tipo] || tipo;
    }

    function getDificultadClass(dificultad) {
        const clases = {
            'basico': 'bg-success',
            'intermedio': 'bg-warning',
            'avanzado': 'bg-danger'
        };
        return clases[dificultad] || 'bg-secondary';
    }

    function formatFecha(fechaString) {
        if (!fechaString) return 'No definida';

        const fecha = new Date(fechaString);
        return fecha.toLocaleDateString('es-ES', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function mostrarAlerta(mensaje, tipo = 'info') {
        const alertaDiv = document.getElementById('alerta');
        alertaDiv.innerHTML = `
<div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
    ${mensaje}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
`;

        // Auto-eliminar después de 5 segundos
        setTimeout(() => {
            if (alertaDiv.firstChild) {
                alertaDiv.firstChild.remove();
            }
        }, 5000);

    }

    // ============================================
    // INICIALIZACIÓN DEL FORMULARIO (SECCIÓN B)
    // ============================================
    function inicializarFormularioExamen() {
        const form = document.getElementById('formExamen');
        const preguntasContainer = document.getElementById('preguntas-container');
        const btnAgregarPregunta = document.getElementById('btnAgregarPregunta');

        // Limpiar contenedor de preguntas
        preguntasContainer.innerHTML = '';

        // Agregar primera pregunta
        agregarPregunta();

        // Configurar evento para agregar preguntas
        btnAgregarPregunta.addEventListener('click', agregarPregunta);

        // Configurar envío del formulario
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Validar formulario
            if (!validarFormularioExamen()) {
                return;
            }

            // Deshabilitar botón para evitar doble envío
            const btnSubmit = document.getElementById('crear_examen');
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';

            try {
                // Obtener datos del formulario
                const formData = new FormData(form);
                const data = Object.fromEntries(formData);

                // Procesar preguntas (esto es un ejemplo básico)
                data.preguntas = obtenerPreguntasDelFormulario();

                // Enviar datos al servidor
                const response = await fetch(`${API_BASE}/examenes`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const resultado = await response.json();

                if (response.ok && resultado.success) {
                    mostrarAlerta(resultado.message || 'Examen creado correctamente', 'success');

                    // Recargar exámenes
                    await cargarExamenes();

                    // Limpiar formulario
                    form.reset();
                    preguntasContainer.innerHTML = '';
                    agregarPregunta();

                    // Volver a la lista
                    setTimeout(() => {
                        showExamenSection('A');
                    }, 1500);
                } else {
                    throw new Error(resultado.message || 'Error al crear el examen');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarAlerta('Error al crear el examen', 'danger');
            } finally {
                // Rehabilitar botón
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<i class="fas fa-save me-1"></i> Guardar Examen';
            }
        });
    }

    function agregarPregunta() {
        const preguntasContainer = document.getElementById('preguntas-container');
        const template = document.getElementById('template-pregunta-examen');
        const clone = template.content.cloneNode(true);

        // Actualizar número de pregunta
        const numeroPreguntas = preguntasContainer.querySelectorAll('.pregunta-card').length;
        clone.querySelector('.numero-pregunta').textContent = numeroPreguntas + 1;

        // Configurar eventos
        const card = clone.querySelector('.pregunta-card');
        const btnEliminar = clone.querySelector('.btnEliminarPregunta');
        const btnAgregarOpcion = clone.querySelector('.btnAgregarOpcion');
        const tipoSelect = clone.querySelector('.tipo-pregunta');

        // Eliminar pregunta
        btnEliminar.addEventListener('click', function() {
            card.remove();
            actualizarNumerosPreguntas();
        });

        // Agregar opción
        btnAgregarOpcion.addEventListener('click', function() {
            agregarOpcionAPregunta(card);
        });

        // Cambiar tipo de pregunta
        tipoSelect.addEventListener('change', function() {
            manejarCambioTipoPregunta(card, this.value);
        });

        // Inicializar con opción por defecto si es tipo de opción
        if (tipoSelect.value === 'opcion_unica' || tipoSelect.value === 'opcion_multiple') {
            agregarOpcionAPregunta(card);
        }

        preguntasContainer.appendChild(clone);
    }

    function agregarOpcionAPregunta(preguntaCard) {
        const opcionesList = preguntaCard.querySelector('.opciones-list');
        const template = document.getElementById('template-opcion');
        const clone = template.content.cloneNode(true);

        const numeroOpciones = opcionesList.querySelectorAll('.input-group').length;

        // Actualizar índices
        const inputs = clone.querySelectorAll('input, .form-check-input');
        inputs.forEach(input => {
            if (input.type === 'radio') {
                const name = `opcion_correcta_${preguntaCard.dataset.index || '0'}`;
                input.name = name;
                input.value = numeroOpciones;
            }
        });

        // Configurar evento para eliminar opción
        const btnEliminar = clone.querySelector('.btnEliminarOpcion');
        btnEliminar.addEventListener('click', function() {
            this.closest('.input-group').remove();
        });

        // Configurar evento para marcar como correcta
        const radioCorrecta = clone.querySelector('.opcion-correcta');
        radioCorrecta.addEventListener('change', function() {
            if (this.checked) {
                const hiddenInput = this.closest('.input-group').querySelector('.opcion-correcta-hidden');
                hiddenInput.value = '1';
            }
        });

        opcionesList.appendChild(clone);
    }

    function actualizarNumerosPreguntas() {
        const preguntas = document.querySelectorAll('.pregunta-card');
        preguntas.forEach((pregunta, index) => {
            pregunta.querySelector('.numero-pregunta').textContent = index + 1;
        });
    }

    function manejarCambioTipoPregunta(card, tipo) {
        const opcionesContainer = card.querySelector('.opciones-container');

        if (tipo === 'texto_corto' || tipo === 'texto_largo' || tipo === 'emparejamiento') {
            opcionesContainer.style.display = 'none';
        } else {
            opcionesContainer.style.display = 'block';
        }

        // Si es opción única o múltiple y no tiene opciones, agregar una
        if ((tipo === 'opcion_unica' || tipo === 'opcion_multiple') &&
            card.querySelectorAll('.opcion-texto').length === 0) {
            agregarOpcionAPregunta(card);
        }
    }

    function obtenerPreguntasDelFormulario() {
        const preguntas = [];

        document.querySelectorAll('.pregunta-card').forEach((card, preguntaIndex) => {
            const pregunta = {
                texto: card.querySelector('.texto-pregunta').value,
                tipo: card.querySelector('.tipo-pregunta').value,
                puntaje: parseInt(card.querySelector('.puntaje-pregunta').value),
                explicacion: card.querySelector('.explicacion-pregunta').value,
                categoria: card.querySelector('.categoria-pregunta').value,
                orden: preguntaIndex,
                opciones: []
            };

            // Obtener opciones si es necesario
            if (pregunta.tipo === 'opcion_unica' || pregunta.tipo === 'opcion_multiple') {
                card.querySelectorAll('.input-group').forEach((opcionGroup, opcionIndex) => {
                    const opcion = {
                        texto: opcionGroup.querySelector('.opcion-texto').value,
                        correcta: opcionGroup.querySelector('.opcion-correcta').checked,
                        orden: opcionIndex
                    };
                    pregunta.opciones.push(opcion);
                });
            }

            preguntas.push(pregunta);
        });

        return preguntas;
    }

    function validarFormularioExamen() {
        const titulo = document.querySelector('input[name="titulo"]').value.trim();
        if (!titulo) {
            mostrarAlerta('El título del examen es obligatorio', 'warning');
            return false;
        }

        // Validar que haya al menos una pregunta
        const preguntas = document.querySelectorAll('.pregunta-card');
        if (preguntas.length === 0) {
            mostrarAlerta('Debe agregar al menos una pregunta', 'warning');
            return false;
        }

        // Validar cada pregunta
        for (let pregunta of preguntas) {
            const texto = pregunta.querySelector('.texto-pregunta').value.trim();
            if (!texto) {
                mostrarAlerta('Todas las preguntas deben tener texto', 'warning');
                return false;
            }

            const tipo = pregunta.querySelector('.tipo-pregunta').value;

            // Validar opciones si es tipo de opción
            if (tipo === 'opcion_unica' || tipo === 'opcion_multiple') {
                const opciones = pregunta.querySelectorAll('.opcion-texto');
                if (opciones.length === 0) {
                    mostrarAlerta('Las preguntas de opción deben tener al menos una opción', 'warning');
                    return false;
                }

                // Validar que al menos una opción esté marcada como correcta
                const tieneCorrecta = Array.from(pregunta.querySelectorAll('.opcion-correcta'))
                    .some(radio => radio.checked);

                if (!tieneCorrecta) {
                    mostrarAlerta('Las preguntas de opción deben tener al menos una opción correcta', 'warning');
                    return false;
                }
            }
        }

        return true;
    }

    // ============================================
    // INICIALIZACIÓN AL CARGAR LA PÁGINA
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        // Cargar exámenes al inicio
        cargarExamenes();

        // Configurar filtros
        document.getElementById('filtroEstado').addEventListener('change', filtrarExamenes);
        document.getElementById('filtroTipo').addEventListener('change', filtrarExamenes);
        document.getElementById('filtroRespuestas').addEventListener('change', filtrarExamenes);
    });

    cargarExamenes();
</script>
<style>
    .badge {
        text-transform: capitalize;
    }

    .card {
        transition: transform 0.2s;
    }

    .card:hover {
        transform: translateY(-2px);
    }

    .pregunta-card {
        border-left: 4px solid #007bff;
    }

    .opciones-container {
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 5px;
        border: 1px solid #dee2e6;
    }

    .required:after {
        content: " *";
        color: #dc3545;
    }

    .section {
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }
</style>