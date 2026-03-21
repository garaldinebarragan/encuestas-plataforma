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
                            <option value="conocimientos">Evaluación de Conocimientos</option>
                            <option value="psicometrico">Psicométrico</option>
                            <option value="tecnico">Técnico</option>
                            <option value="idiomas">Idiomas</option>
                            <option value="practico">Práctico</option>
                        </select>
                    </div>
                </div>
                @can('crear examenes')
                    <button class="btn btn-primary btn-sm" onclick="showExamenSection('B')">
                        <i class="fas fa-plus"></i> Nuevo Examen
                    </button>
                @endcan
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
                                    <!-- Cambiar las opciones del select tipo -->
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Tipo de Examen</label>
                                            <select class="form-select" name="tipo">
                                                <option value="conocimientos">Evaluación de Conocimientos</option>
                                                <option value="psicometrico">Psicométrico</option>
                                                <option value="tecnico">Técnico</option>
                                                <option value="idiomas">Idiomas</option>
                                                <option value="practico">Práctico</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label">Instrucciones</label>
                                            <textarea class="form-control" name="instrucciones" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Puntaje Mínimo (%)</label>
                                                    <input type="number" class="form-control" name="puntaje_minimo"
                                                        min="0" max="100" value="70">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Duración (minutos)</label>
                                            <input type="number" class="form-control" name="duracion_minutos"
                                                min="1" value="60">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Número de Intentos</label>
                                            <input type="number" class="form-control" name="intentos_permitidos"
                                                min="1" value="1">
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
                                    <div class="col-md-4">
                                        <div class="mb-3 form-check">
                                            <input class="form-check-input" type="checkbox" name="mostrar_resultados"
                                                value="1">
                                            <label class="form-check-label">Mostrar resultados al finalizar</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3 form-check">
                                            <input class="form-check-input" type="checkbox"
                                                name="aleatorizar_preguntas" value="1">
                                            <label class="form-check-label">Aleatorizar preguntas</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3 form-check">
                                            <input class="form-check-input" type="checkbox" name="anonima"
                                                value="1">
                                            <label class="form-check-label">Examen anónimo</label>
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
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="preguntas-container"></div>
                                <button type="button" class="btn btn-primary btn-sm" id="btnAgregarPregunta"
                                    style="float: right;">
                                    <i class="fas fa-plus me-1"></i> Agregar Pregunta
                                </button>
                            </div>

                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success" id="crear_examen">
                                <i class="fas fa-save me-1"></i> Guardar Examen
                            </button>
                            <button type="button" class="btn btn-secondary"
                                onclick="showExamenSection('A')">Cancelar</button>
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
                            <input type="text" class="form-control texto-pregunta" name="preguntas[][texto]"
                                required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label required">Tipo de pregunta</label>
                            <select class="form-select tipo-pregunta" name="preguntas[][tipo]" required>
                                <option value="opcion_unica">Opción única</option>
                                <option value="opcion_multiple">Opción múltiple</option>
                                <option value="verdadero_falso">Verdadero/Falso</option>
                                <option value="texto_libre">Texto libre</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label required">Puntaje</label>
                            <input type="number" class="form-control puntaje-pregunta" name="preguntas[][puntaje]"
                                min="1" value="1" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Explicación (para retroalimentación)</label>
                            <textarea class="form-control explicacion-pregunta" name="preguntas[][explicacion]" rows="2"></textarea>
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
                <input class="form-check-input mt-0 opcion-correcta" type="radio">
            </div>
            <input type="text" class="form-control opcion-texto" placeholder="Texto de la opción">
            <input type="hidden" class="opcion-correcta-hidden" value="0">
            <button type="button" class="btn btn-outline-danger btnEliminarOpcion">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </template>
</div>


<!-- ===========================
     SECCIÓN C: EDITAR EXAMEN
============================ -->
<div class="section section-c" style="display: none;">
    <div class="card shadow-sm">
        <div class="row">
            <div class="col-12" style="padding: 5%;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-edit"></i> Editar Examen</h2>
                    <button class="btn btn-secondary" onclick="showExamenSection('A')">
                        <i class="fas fa-arrow-left me-1"></i> Volver a la lista
                    </button>
                </div>
                <div id="alertaEdicion"></div>

                <form id="formEditarExamen">
                    @csrf
                    <input type="hidden" name="examen_id" id="editar_examen_id">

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
                                        <input type="text" class="form-control" name="titulo" id="editar_titulo"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Estado</label>
                                        <select class="form-select" name="estado" id="editar_estado">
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
                                        <select class="form-select" name="tipo" id="editar_tipo">
                                            <option value="conocimientos">Evaluación de Conocimientos</option>
                                            <option value="psicometrico">Psicométrico</option>
                                            <option value="tecnico">Técnico</option>
                                            <option value="idiomas">Idiomas</option>
                                            <option value="practico">Práctico</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Instrucciones</label>
                                        <textarea class="form-control" name="instrucciones" id="editar_instrucciones" rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Puntaje Mínimo (%)</label>
                                                <input type="number" class="form-control" name="puntaje_minimo"
                                                    id="editar_puntaje_minimo" min="0" max="100"
                                                    value="70">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Duración (minutos)</label>
                                        <input type="number" class="form-control" name="duracion_minutos"
                                            id="editar_duracion" min="1" value="60">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Número de Intentos</label>
                                        <input type="number" class="form-control" name="intentos_permitidos"
                                            id="editar_intentos" min="1" value="1">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Fecha de inicio</label>
                                        <input type="datetime-local" class="form-control" name="fecha_inicio"
                                            id="editar_fecha_inicio">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Fecha de fin</label>
                                        <input type="datetime-local" class="form-control" name="fecha_fin"
                                            id="editar_fecha_fin">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3 form-check">
                                        <input class="form-check-input" type="checkbox" name="mostrar_resultados"
                                            id="editar_mostrar_resultados" value="1">
                                        <label class="form-check-label">Mostrar resultados al finalizar</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 form-check">
                                        <input class="form-check-input" type="checkbox" name="aleatorizar_preguntas"
                                            id="editar_aleatorizar" value="1">
                                        <label class="form-check-label">Aleatorizar preguntas</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 form-check">
                                        <input class="form-check-input" type="checkbox" name="anonima"
                                            id="editar_anonima" value="1">
                                        <label class="form-check-label">Examen anónimo</label>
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
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="preguntas-container-edicion"></div>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" id="btnAgregarPreguntaEdicion">
                            <i class="fas fa-plus me-1"></i> Agregar Pregunta
                        </button>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success" id="actualizar_examen">
                            <i class="fas fa-save me-1"></i> Actualizar Examen
                        </button>
                        <button type="button" class="btn btn-secondary"
                            onclick="showExamenSection('A')">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- ===========================
     SECCIÓN D: RESPONDER EXAMEN
============================ -->
<div class="section section-d" style="display: none;">
    <div class="card shadow-sm">
        <div class="row">
            <div class="col-12" style="padding: 5%;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2><i class="fas fa-file-pen"></i> Responder Examen</h2>
                        <div class="mt-2">
                            <span class="badge bg-info" id="examen-tipo-badge"></span>
                            <span class="badge bg-secondary ms-2" id="examen-duracion-badge"></span>
                            <span class="badge bg-warning ms-2" id="examen-intentos-badge"></span>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex align-items-center">
                            <div class="timer-container me-3">
                                <span class="timer-label">Tiempo restante:</span>
                                <div class="timer-display" id="timerDisplay">00:00:00</div>
                            </div>
                            <button class="btn btn-secondary" onclick="volverAListaDesdeRespuesta()">
                                <i class="fas fa-arrow-left me-1"></i> Volver
                            </button>
                        </div>
                    </div>
                </div>

                <div id="alertaRespuesta"></div>

                <!-- Información del examen -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Información del Examen</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h4 id="examenTitulo">Título del Examen</h4>
                                <p id="examenInstrucciones" class="text-muted"></p>
                            </div>
                            <div class="col-md-4">
                                <div class="alert alert-light">
                                    <h6><i class="fas fa-info-circle"></i> Datos importantes:</h6>
                                    <ul class="mb-0">
                                        <li>Puntaje mínimo: <span id="examenPuntajeMinimo">70</span>%</li>
                                        <li>Total de preguntas: <span id="examenTotalPreguntas">0</span></li>
                                        <li>Puntaje máximo: <span id="examenPuntajeMaximo">0</span></li>
                                        <li id="mostrarResultadosInfo" style="display: none;">
                                            <i class="fas fa-chart-line"></i> Verás tus resultados al finalizar
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contador de preguntas y progreso -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Preguntas del Examen</h5>
                            <div class="pregunta-counter">
                                <span id="preguntaActual">1</span> de <span id="totalPreguntas">0</span>
                            </div>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" id="progresoExamen"
                                style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary" onclick="navegarPregunta('anterior')"
                                id="btnAnterior">
                                <i class="fas fa-chevron-left"></i> Anterior
                            </button>
                            <button class="btn btn-outline-primary" onclick="navegarPregunta('siguiente')"
                                id="btnSiguiente">
                                Siguiente <i class="fas fa-chevron-right"></i>
                            </button>
                            <button class="btn btn-outline-success" onclick="mostrarResumen()" id="btnResumen">
                                <i class="fas fa-list-check"></i> Resumen
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Formulario para responder -->
                <form id="formRespuestaExamen">
                    @csrf
                    <input type="hidden" name="examen_id" id="examenId">
                    <input type="hidden" name="intento_id" id="intentoId">

                    <!-- Navegación por preguntas -->
                    <div class="mb-4">
                        <div class="preguntas-nav d-flex flex-wrap gap-2" id="preguntasNav"></div>
                    </div>

                    <!-- Contenedor de preguntas (se llena dinámicamente) -->
                    <div id="preguntasRespuestaContainer"></div>

                    <div class="mt-4">
                        <button type="button" class="btn btn-success btn-lg" onclick="finalizarExamen()"
                            id="btnFinalizar">
                            <i class="fas fa-flag-checkered me-2"></i> Finalizar Examen
                        </button>
                        <button type="button" class="btn btn-warning btn-lg" onclick="guardarBorrador()"
                            id="btnBorrador">
                            <i class="fas fa-save me-2"></i> Guardar Borrador
                        </button>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="confirmarFinalizar">
                            <label class="form-check-label" for="confirmarFinalizar">
                                Confirmo que he revisado todas mis respuestas
                            </label>
                        </div>
                    </div>
                </form>

                <!-- Modal de resumen -->
                <div class="modal fade" id="modalResumen" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Resumen del Examen</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Pregunta</th>
                                                <th>Estado</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tablaResumen"></tbody>
                                    </table>
                                </div>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>Leyenda:</strong>
                                    <span class="badge bg-success ms-2">Respondida</span>
                                    <span class="badge bg-warning ms-2">Pendiente</span>
                                    <span class="badge bg-secondary ms-2">Sin revisar</span>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-primary" onclick="irAPrimeraPendiente()">
                                    <i class="fas fa-arrow-right"></i> Ir a primera pendiente
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de resultados -->
<div class="modal fade" id="modalResultados" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-trophy"></i> Resultados del Examen</h5>
                <div class="mt-2">
                    <span class="fw-bold text-primary" id="modalTituloExamen"></span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <h3 id="resultadoTitulo"></h3>
                    <div class="resultado-puntaje display-4" id="resultadoPuntaje"></div>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar" id="resultadoBarra" style="width: 0%"></div>
                    </div>
                    <p class="mt-2" id="resultadoMensaje"></p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6>Detalles del Resultado</h6>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Puntaje obtenido:</span>
                                        <strong id="detallePuntaje"></strong>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Puntaje mínimo:</span>
                                        <strong id="detalleMinimo"></strong>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Porcentaje:</span>
                                        <strong id="detallePorcentaje"></strong>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Estado:</span>
                                        <span class="badge" id="detalleEstado"></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6>Estadísticas</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="stat-number" id="estadisticaCorrectas">0</div>
                                        <div class="stat-label">Correctas</div>
                                    </div>
                                    <div class="col-6">
                                        <div class="stat-number" id="estadisticaIncorrectas">0</div>
                                        <div class="stat-label">Incorrectas</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>Revisión de Respuestas</h5>
                    <div id="revisionRespuestas"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" onclick="descargarCertificado()">
                    <i class="fas fa-download"></i> Descargar Certificado
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación -->
<div class="modal fade" id="modalConfirmacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar acción</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalConfirmacionCuerpo">
                ¿Estás seguro de que deseas finalizar el examen?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnConfirmarAccion">Confirmar</button>
            </div>
        </div>
    </div>
</div>



<!-- ===========================
     SECCIÓN E: VER RESPUESTAS DE USUARIOS
============================ -->
<div class="section section-e" style="display: none;">
    <div class="card shadow-sm">
        <div class="row">
            <div class="col-12" style="padding: 5%;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2><i class="fas fa-chart-bar"></i> Respuestas de Usuarios</h2>
                        <div class="mt-2">
                            <span class="badge bg-primary" id="examen-respuestas-titulo"></span>
                            <span class="badge bg-info ms-2" id="examen-respuestas-total"></span>
                        </div>
                    </div>
                    <div>
                        <button class="btn btn-secondary" onclick="volverAListaDesdeRespuestas()">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </button>
                    </div>
                </div>

                <div id="alertaRespuestas"></div>

                <!-- Estadísticas del examen -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted">INTENTOS TOTALES</h6>
                                <h2 id="estadistica-intentos">0</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted">APROBADOS</h6>
                                <h2 class="text-success" id="estadistica-aprobados">0</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted">PROMEDIO</h6>
                                <h2 class="text-info" id="estadistica-promedio">0%</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted">MEJOR PUNTAJE</h6>
                                <h2 class="text-warning" id="estadistica-mejor">0%</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label">Estado</label>
                                <select class="form-select" id="filtroEstadoIntento" onchange="filtrarIntentos()">
                                    <option value="">Todos los estados</option>
                                    <option value="completado">Completado</option>
                                    <option value="en_progreso">En progreso</option>
                                    <option value="abandonado">Abandonado</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Resultado</label>
                                <select class="form-select" id="filtroAprobado" onchange="filtrarIntentos()">
                                    <option value="">Todos</option>
                                    <option value="aprobado">Aprobados</option>
                                    <option value="reprobado">Reprobados</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Ordenar por</label>
                                <select class="form-select" id="ordenarPor" onchange="filtrarIntentos()">
                                    <option value="fecha_desc">Fecha (más reciente)</option>
                                    <option value="fecha_asc">Fecha (más antiguo)</option>
                                    <option value="puntaje_desc">Puntaje (mayor a menor)</option>
                                    <option value="puntaje_asc">Puntaje (menor a mayor)</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Buscar usuario</label>
                                <input type="text" class="form-control" id="buscarUsuario"
                                    placeholder="Nombre o email..." onkeyup="filtrarIntentos()">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de intentos -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Intentos de Usuarios</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Intento #</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th>Puntaje</th>
                                        <th>Porcentaje</th>
                                        <th>Resultado</th>
                                        <th>Tiempo</th>
                                        <th>Revisión Manual</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaIntentos">
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Cargando...</span>
                                            </div>
                                            <p class="mt-2">Cargando intentos...</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Exportar datos -->
                <div class="mt-3 text-end">
                    <button class="btn btn-outline-primary btn-sm" onclick="exportarDatos('csv')">
                        <i class="fas fa-file-csv"></i> Exportar CSV
                    </button>
                    <button class="btn btn-outline-success btn-sm ms-2" onclick="exportarDatos('excel')">
                        <i class="fas fa-file-excel"></i> Exportar Excel
                    </button>
                    <button class="btn btn-outline-info btn-sm ms-2" onclick="generarReporte()">
                        <i class="fas fa-chart-pie"></i> Generar Reporte
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para ver respuestas detalladas -->
<div class="modal fade" id="modalRespuestasDetalle" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <div class="w-100">
                    <h5 class="modal-title mb-1">
                        <i class="fas fa-file-alt"></i> Detalle de Respuestas
                    </h5>
                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                        <span class="fw-bold text-warning" id="detalle-examen-titulo"></span>
                        <span class="fw-bold text-white ms-3" id="detalle-usuario-nombre"></span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-4">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Información del Intento</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Usuario:</span>
                                    <strong id="detalle-usuario"></strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Intento #:</span>
                                    <strong id="detalle-intento"></strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Fecha:</span>
                                    <strong id="detalle-fecha"></strong>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Resultados</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Puntaje:</span>
                                    <strong id="detalle-puntaje"></strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Porcentaje:</span>
                                    <strong id="detalle-porcentaje"></strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Resultado:</span>
                                    <span class="badge" id="detalle-resultado-badge"></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="accordion" id="accordionRespuestas">
                    <!-- Aquí se generarán las preguntas y respuestas -->
                </div>

                <div class="mt-4">
                    <h6>Resumen Estadístico</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="display-6 text-success" id="resumen-correctas">0</div>
                                    <div class="text-muted">Correctas</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="display-6 text-danger" id="resumen-incorrectas">0</div>
                                    <div class="text-muted">Incorrectas</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="display-6 text-info" id="resumen-puntos">0</div>
                                    <div class="text-muted">Puntos obtenidos</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" onclick="descargarDetalleIntento()">
                    <i class="fas fa-download"></i> Descargar Detalle
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para estadísticas generales -->
<div class="modal fade" id="modalEstadisticas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-chart-bar"></i> Estadísticas del Examen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Distribución de Puntajes</h6>
                        <canvas id="graficoPuntajes" width="400" height="200"></canvas>
                    </div>
                    <div class="col-md-6">
                        <h6>Tasa de Aprobación</h6>
                        <canvas id="graficoAprobacion" width="400" height="200"></canvas>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <h6>Rendimiento por Pregunta</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Pregunta</th>
                                        <th>Tipo</th>
                                        <th>Puntaje</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaRendimiento"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" onclick="imprimirEstadisticas()">
                    <i class="fas fa-print"></i> Imprimir
                </button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    // ============================================
    // VARIABLES Y CONFIGURACIÓN GLOBAL
    // ============================================

    const API_BASE = 'http://localhost/encuestas/public/api';
    let todosExamenes = [];
    let examenesFiltrados = [];

    // Contadores para generar índices únicos de preguntas en los modos de creación/edición
    let preguntaCreacionCounter = 0;
    let preguntaEdicionCounter = 0;


    // ============================================
    // FUNCIONES PARA CARGAR Y MOSTRAR EXÁMENES
    // ============================================
    async function cargarExamenes() {
        try {
            const examenesBody = document.getElementById('examenesBody');

            examenesBody.innerHTML = `
        <tr>
            <td colspan="10" class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <p class="mt-2">Cargando exámenes...</p>
            </td>
        </tr>
        `;

            // Llamada a la API
            const response = await fetch(`${API_BASE}/examenes`);

            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }

            const resultado = await response.json();

            if (!resultado.success) {
                throw new Error(resultado.message || 'Error en la respuesta');
            }

            // Ajustar según la estructura de tu API
            let examenesData = [];

            if (resultado.data && resultado.data.data) {
                // Estructura con paginación
                examenesData = resultado.data.data;
            } else if (resultado.data) {
                // Estructura sin paginación
                examenesData = resultado.data;
            } else {
                examenesData = resultado;
            }

            console.log('Exámenes cargados:', examenesData);

            todosExamenes = examenesData;
            actualizarEstadisticas(todosExamenes);
            examenesFiltrados = [...todosExamenes];
            mostrarExamenesEnTabla(examenesFiltrados);

        } catch (error) {
            console.error('Error cargando exámenes:', error);

            let mensajeError = error.message;
            if (error.message.includes('Failed to fetch')) {
                mensajeError = 'No se pudo conectar al servidor. Verifica que esté corriendo.';
            }

            document.getElementById('examenesBody').innerHTML = `
        <tr>
            <td colspan="10" class="text-center text-danger">
                <i class="fas fa-exclamation-triangle"></i>
                ${mensajeError}
                <br>
                <small>URL: ${API_BASE}/examenes</small>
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
                <td colspan="10" class="text-center text-muted">
                    <i class="fas fa-search"></i>
                    No se encontraron exámenes con los filtros aplicados.
                </td>
            </tr>`;
            return;
        }

        let html = '';

        examenes.forEach(examen => {
            const estadoClass = getEstadoClass(examen.estado);
            const tipoTexto = getTipoTexto(examen.tipo);

            // Calcular puntaje total de manera segura
            const puntajeTotal = 100; // Valor por defecto
            const duracion = examen.duracion_minutos || 0;
            const fechaInicio = examen.fecha_inicio || null;
            const fechaFin = examen.fecha_fin || null;

            // Determinar si es anónimo (manejar diferentes formatos: 1/0, true/false, "1"/"0")
            const anonima = examen.anonima === 1 || examen.anonima === true || examen.anonima === "1";

            // Obtener nombre del creador de manera segura
            let usuarioNombre = 'Sistema';
            if (examen.usuario_creador) {
                // Verificar diferentes posibles nombres de propiedad
                if (examen.usuario_creador.nombre) {
                    usuarioNombre = examen.usuario_creador.nombre;
                } else if (examen.usuario_creador.name) {
                    usuarioNombre = examen.usuario_creador.name;
                } else if (examen.usuario_creador.username) {
                    usuarioNombre = examen.usuario_creador.username;
                } else if (examen.usuario_creador.email) {
                    usuarioNombre = examen.usuario_creador.email.split('@')[0];
                } else {
                    usuarioNombre = `Usuario ${examen.usuario_creador.id || 'ID'}`;
                }
            }

            html += `
        <tr>
            <td>${examen.id || 'N/A'}</td>
            <td>
                <strong>${examen.titulo || 'Sin título'}</strong>
                ${examen.instrucciones ? 
                    `<br><small class="text-muted">${examen.instrucciones.substring(0, 50)}${examen.instrucciones.length > 50 ? '...' : ''}</small>` : 
                    ''}
            </td>
            <td>${tipoTexto}</td>
            <td>
                <span class="badge ${estadoClass}">${examen.estado || 'sin estado'}</span>
            </td>
            <td>
                <strong>${puntajeTotal}</strong>
                <br>
                <small class="text-muted">Mín: ${examen.puntaje_minimo || 70}%</small>
            </td>
            <td>${duracion}</td>
            <td>${formatFecha(fechaInicio)}</td>
            <td>${formatFecha(fechaFin)}</td>
            <td>
                ${
                    anonima
                    ? '<span class="badge bg-secondary"><i class="fas fa-user-secret"></i> Anónimo</span>'
                    : `<span class="badge bg-primary"><i class="fas fa-user"></i> ${usuarioNombre}</span>`
                }
            </td>
            <td>
                <div class="btn-group btn-group-sm" role="group">
                    @can('editar examenes')
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="editarExamen(${examen.id})" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    @endcan
                      <button type="button" class="btn btn-outline-success" onclick="responderExamen(${examen.id})" title="Responder">
                        <i class="fas fa-user-pen"></i>
                    </button>
                    <button type="button" class="btn btn-outline-info" onclick="verRespuestasExamen(${examen.id})" title="Ver Respuestas">
                        <i class="fas fa-chart-bar"></i>
                    </button>
                    @can('eliminar examenes')
                    <button type="button" class="btn btn-outline-danger" onclick="eliminarExamen(${examen.id})" title="Eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                    @endcan
                </div>
            </td>
        </tr>`;
        });

        examenesBody.innerHTML = html;
    }

    // Función auxiliar para calcular puntaje total si no viene en la API
    function calcularPuntajeTotal(examen) {
        if (examen.preguntas && Array.isArray(examen.preguntas)) {
            return examen.preguntas.reduce((total, pregunta) => {
                return total + (pregunta.puntaje || 0);
            }, 0);
        }
        return 0;
    }
    // ============================================
    // FUNCIONES DE FILTRADO
    // ============================================
    function filtrarExamenes() {
        const estado = document.getElementById('filtroEstado').value;
        const tipo = document.getElementById('filtroTipo').value;

        examenesFiltrados = todosExamenes.filter(examen => {
            // Filtrar por estado
            if (estado && examen.estado !== estado) return false;

            // Filtrar por tipo
            if (tipo && examen.tipo !== tipo) return false;

            return true;
        });

        mostrarExamenesEnTabla(examenesFiltrados);
    }
    // ============================================
    // FUNCIONES DE ACTUALIZACIÓN DE ESTADÍSTICAS
    // ============================================
    function actualizarEstadisticas(examenes) {
        // Validar que examenes sea un array
        if (!Array.isArray(examenes)) {
            console.error('Error: examenes no es un array en actualizarEstadisticas:', examenes);

            // Restablecer estadísticas a cero
            document.getElementById('totalExamenes').textContent = '0';
            document.getElementById('examenesActivos').textContent = '0';
            document.getElementById('examenesBorradores').textContent = '0';
            document.getElementById('examenesFinalizados').textContent = '0';

            document.getElementById('barraActivos').style.width = '0%';
            document.getElementById('barraBorradores').style.width = '0%';
            document.getElementById('barraFinalizados').style.width = '0%';

            document.getElementById('porcentajeActivos').textContent = '0% del total';
            document.getElementById('porcentajeBorradores').textContent = '0% del total';
            document.getElementById('porcentajeFinalizados').textContent = '0% del total';

            return;
        }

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
        ['cardTotal', 'cardActivos', 'cardBorradores', 'cardFinalizados'].forEach(id => {
            const card = document.getElementById(id);
            if (card) {
                card.style.cursor = 'pointer';
                // Remover listeners anteriores para evitar duplicados
                card.onclick = null;
                card.addEventListener('click', () => filtrarPorCard(id));
            }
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
    // FUNCIONES DE EDICIÓN
    // ============================================
    async function editarExamen(id) {
        console.log('Editando examen ID:', id);
        try {
            // Mostrar carga
            showExamenSection('C');
            document.getElementById('preguntas-container-edicion').innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <p class="mt-2">Cargando examen...</p>
            </div>
        `;

            // Obtener datos del examen
            const response = await fetch(`${API_BASE}/examenes/${id}`);

            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }

            const resultado = await response.json();
            console.log('Datos del examen cargados:', resultado);
            if (!resultado.success) {
                throw new Error(resultado.message || 'Error al cargar el examen');
            }

            const examen = resultado.data;

            // Rellenar formulario con datos del examen
            document.getElementById('editar_examen_id').value = examen.id;
            document.getElementById('editar_titulo').value = examen.titulo || '';
            document.getElementById('editar_estado').value = examen.estado || 'borrador';
            document.getElementById('editar_tipo').value = examen.tipo || 'conocimientos';
            document.getElementById('editar_instrucciones').value = examen.instrucciones || '';
            document.getElementById('editar_puntaje_minimo').value = examen.puntaje_minimo || 70;
            document.getElementById('editar_duracion').value = examen.duracion_minutos || 60;
            document.getElementById('editar_intentos').value = examen.intentos_permitidos || 1;
            document.getElementById('editar_fecha_inicio').value = formatDateTimeLocal(examen.fecha_inicio);
            document.getElementById('editar_fecha_fin').value = formatDateTimeLocal(examen.fecha_fin);
            document.getElementById('editar_mostrar_resultados').checked = examen.mostrar_resultados == 1;
            document.getElementById('editar_aleatorizar').checked = examen.aleatorizar_preguntas == 1;
            document.getElementById('editar_anonima').checked = examen.anonima == 1;

            // Reiniciar contador de preguntas para evitar nombres de radio duplicados
            preguntaEdicionCounter = 0;

            // Cargar preguntas
            await cargarPreguntasExamen(id);

            // Inicializar eventos del formulario de edición
            inicializarFormularioEdicion();

        } catch (error) {
            console.error('Error cargando examen para editar:', error);
            mostrarAlertaEdicion('Error al cargar el examen: ' + error.message, 'danger');
            showExamenSection('A');
            console.error('Error en editarExamen:', error);
        }
    }

    async function cargarPreguntasExamen(examenId) {
        try {
            // Obtener preguntas del examen
            const response = await fetch(`${API_BASE}/examenes/${examenId}/preguntas`);

            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }

            const resultado = await response.json();
            const preguntas = resultado.data || resultado;

            // Limpiar contenedor
            const container = document.getElementById('preguntas-container-edicion');
            container.innerHTML = '';

            // Agregar cada pregunta
            preguntas.forEach((pregunta, index) => {
                agregarPreguntaEdicion(pregunta, index + 1);
            });

            // Si no hay preguntas, agregar una vacía
            if (preguntas.length === 0) {
                agregarPreguntaEdicion(null, 1);
            }

        } catch (error) {
            console.error('Error cargando preguntas:', error);
            document.getElementById('preguntas-container-edicion').innerHTML = `
            <div class="alert alert-warning">
                Error cargando preguntas: ${error.message}
            </div>
        `;
        }
    }

    function agregarPreguntaEdicion(preguntaData = null, numero = 1) {
        const container = document.getElementById('preguntas-container-edicion');
        const template = document.getElementById('template-pregunta-examen');
        const clone = template.content.cloneNode(true);

        // Actualizar número de pregunta
        const numeroPreguntas = container.querySelectorAll('.pregunta-card').length;
        clone.querySelector('.numero-pregunta').textContent = numeroPreguntas + 1;

        // Asignar un índice único a la pregunta (para nombres de radio únicos)
        const preguntaIndex = preguntaData?.id ? preguntaData.id.toString() : `nuevo_${preguntaEdicionCounter++}`;
        clone.querySelector('.pregunta-card').dataset.preguntaIndex = preguntaIndex;

        // Rellenar datos si existen
        if (preguntaData) {
            clone.querySelector('.texto-pregunta').value = preguntaData.texto || '';
            clone.querySelector('.tipo-pregunta').value = preguntaData.tipo || 'opcion_unica';
            clone.querySelector('.puntaje-pregunta').value = preguntaData.puntaje || 1;
            clone.querySelector('.explicacion-pregunta').value = preguntaData.explicacion || '';

            // Guardar ID si existe
            if (preguntaData.id) {
                const card = clone.querySelector('.pregunta-card');
                card.setAttribute('data-pregunta-id', preguntaData.id);
            }
        }

        // Configurar eventos
        const card = clone.querySelector('.pregunta-card');
        const btnEliminar = clone.querySelector('.btnEliminarPregunta');
        const btnAgregarOpcion = clone.querySelector('.btnAgregarOpcion');
        const tipoSelect = clone.querySelector('.tipo-pregunta');

        // Eliminar pregunta
        btnEliminar.addEventListener('click', function() {
            card.remove();
            actualizarNumerosPreguntasEdicion();
        });

        // Agregar opción
        btnAgregarOpcion.addEventListener('click', function() {
            agregarOpcionAPreguntaEdicion(card);
        });

        // Cambiar tipo de pregunta
        tipoSelect.addEventListener('change', function() {
            manejarCambioTipoPreguntaEdicion(card, this.value);
        });

        // Añadir la tarjeta a DOM antes de agregar opciones para que el índice de pregunta sea correcto
        container.appendChild(card);

        // Cargar opciones si existen
        if (preguntaData && preguntaData.opciones && preguntaData.opciones.length > 0) {
            preguntaData.opciones.forEach((opcion, index) => {
                agregarOpcionAPreguntaEdicion(card, opcion);
            });
        } else if (tipoSelect.value === 'opcion_unica' || tipoSelect.value === 'opcion_multiple') {
            agregarOpcionAPreguntaEdicion(card);
        }

        // Asegurar que el tipo de inputs coincida con el tipo de pregunta, incluso al cargar datos existentes
        actualizarTipoOpciones(card, tipoSelect.value);
        if (tipoSelect.value === 'verdadero_falso') {
            configurarOpcionesVerdaderoFalso(card);
        }
    }

    function agregarOpcionAPreguntaEdicion(card, opcionData = null) {
        const opcionesList = card.querySelector('.opciones-list');
        const template = document.getElementById('template-opcion');
        const clone = template.content.cloneNode(true);

        // Usar un índice único almacenado en el atributo data-pregunta-index de la tarjeta
        let preguntaIndex = card.dataset.preguntaIndex;
        if (!preguntaIndex) {
            preguntaIndex = preguntaEdicionCounter++;
            card.dataset.preguntaIndex = preguntaIndex;
        }
        const numeroOpciones = opcionesList.querySelectorAll('.input-group').length;

        const radioInput = clone.querySelector('.opcion-correcta');
        const hiddenInput = clone.querySelector('.opcion-correcta-hidden');
        const textInput = clone.querySelector('.opcion-texto');
        const inputGroup = clone.querySelector('.input-group');

        // --- NUEVO: Asignar required según el tipo de pregunta ---
        const tipoPregunta = card.querySelector('.tipo-pregunta')?.value || 'opcion_unica';
        if (tipoPregunta === 'opcion_unica' || tipoPregunta === 'opcion_multiple' || tipoPregunta ===
            'verdadero_falso') {
            textInput.setAttribute('required', '');
        } else {
            textInput.removeAttribute('required');
        }
        // ---------------------------------------------------------

        // Rellenar datos si existen
        if (opcionData) {
            textInput.value = opcionData.texto || '';
            if (opcionData.correcta) {
                radioInput.checked = true;
                hiddenInput.value = '1';
            }

            // Guardar ID si existe
            if (opcionData.id) {
                inputGroup.setAttribute('data-opcion-id', opcionData.id);
            }
        }

        // Configurar nombres de los campos
        const preguntaId = card.getAttribute('data-pregunta-id') || 'nuevo_' + preguntaIndex;
        const opcionId = opcionData?.id || 'nuevo_opcion_' + numeroOpciones;

        radioInput.type = tipoPregunta === 'opcion_multiple' ? 'checkbox' : 'radio';
        radioInput.name = `opcion_correcta_${preguntaIndex}`;
        textInput.name = `preguntas[${preguntaIndex}][opciones][${opcionId}][texto]`;
        hiddenInput.name = `preguntas[${preguntaIndex}][opciones][${opcionId}][correcta]`;

        // Configurar evento para radio/checkbox
        radioInput.addEventListener('change', function() {
            const tipoPreguntaActual = card.querySelector('.tipo-pregunta')?.value || 'opcion_unica';
            const estaChequeado = this.checked;

            if (estaChequeado && (tipoPreguntaActual === 'opcion_unica' || tipoPreguntaActual ===
                    'verdadero_falso')) {
                // En opciones únicas, solo un valor puede estar marcado
                card.querySelectorAll('.opcion-correcta').forEach(radio => {
                    if (radio !== this) {
                        radio.checked = false;
                        const otherHidden = radio.closest('.input-group').querySelector(
                            '.opcion-correcta-hidden');
                        otherHidden.value = '0';
                    }
                });
            }

            hiddenInput.value = estaChequeado ? '1' : '0';
        });

        // Configurar evento para eliminar
        const btnEliminar = clone.querySelector('.btnEliminarOpcion');
        btnEliminar.addEventListener('click', function() {
            this.closest('.input-group').remove();
        });

        opcionesList.appendChild(clone);
    }

    function manejarCambioTipoPreguntaEdicion(card, tipo) {
        const opcionesContainer = card.querySelector('.opciones-container');
        const opcionesTextos = card.querySelectorAll('.opcion-texto');

        if (tipo === 'texto_libre' || tipo === 'emparejamiento') {
            opcionesContainer.style.display = 'none';
            opcionesTextos.forEach(input => input.removeAttribute('required'));
            // Limpiar opciones existentes para que no bloqueen el envío
            card.querySelector('.opciones-list').innerHTML = '';
        } else {
            opcionesContainer.style.display = 'block';
            opcionesTextos.forEach(input => input.setAttribute('required', ''));

            if (tipo === 'verdadero_falso') {
                configurarOpcionesVerdaderoFalso(card);
            }

            if ((tipo === 'opcion_unica' || tipo === 'opcion_multiple') &&
                card.querySelectorAll('.opcion-texto').length === 0) {
                agregarOpcionAPreguntaEdicion(card);
            }
        }

        actualizarTipoOpciones(card, tipo);

        const btnAgregar = card.querySelector('.btnAgregarOpcion');
        if (btnAgregar) {
            btnAgregar.disabled = (tipo === 'verdadero_falso');
        }
    }

    // ============================================
    // MANEJADOR DEL FORMULARIO DE EDICIÓN
    // ============================================
    function inicializarFormularioEdicion() {
        console.log('Inicializando formulario de edición...');

        const form = document.getElementById('formEditarExamen');
        const btnAgregarPregunta = document.getElementById('btnAgregarPreguntaEdicion');
        const btnActualizar = document.getElementById('actualizar_examen'); // Verifica este ID

        // Verifica que los elementos existan
        if (!form) {
            console.error('Formulario no encontrado: formEditarExamen');
            return;
        }

        if (!btnActualizar) {
            console.error('Botón de actualizar no encontrado');
            // Busca el botón por texto
            const botones = document.querySelectorAll('button[type="submit"]');
            console.log('Botones submit encontrados:', botones);
            return;
        }

        // Configurar evento para agregar preguntas
        if (btnAgregarPregunta) {
            // Clonar el botón para eliminar listeners anteriores
            const btnNuevo = btnAgregarPregunta.cloneNode(true);
            btnAgregarPregunta.parentNode.replaceChild(btnNuevo, btnAgregarPregunta);

            btnNuevo.addEventListener('click', function() {
                console.log('Agregando pregunta...');
                agregarPreguntaEdicion();
            });
        }

        // Configurar envío del formulario
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            console.log('Formulario de edición enviado');

            await handleSubmitEditar(e);
        });
    }

    // ============================================
    // MANEJADOR DE ENVÍO DE EDICIÓN
    // ============================================
    async function handleSubmitEditar(e) {
        console.log('Manejando envío de edición...');

        if (!validarFormularioExamen('edicion')) {
            console.log('Validación falló');
            return;
        }

        // Busca el botón de actualizar de diferentes formas
        let btnSubmit = document.getElementById('actualizar_examen') ||
            document.getElementById('actualizar') ||
            e.target.querySelector('button[type="submit"]');

        if (!btnSubmit) {
            console.error('No se encontró el botón de submit');
            return;
        }

        const examenId = document.getElementById('editar_examen_id').value;
        console.log('Actualizando examen ID:', examenId);

        // Guardar texto original del botón
        const originalText = btnSubmit.innerHTML;

        // Deshabilitar botón
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Actualizando...';

        try {
            // Obtener datos del formulario
            const formData = new FormData(e.target);
            const data = {};

            // Convertir FormData a objeto
            for (let [key, value] of formData.entries()) {
                // Solo incluir valores que no sean de opciones (esos los manejaremos aparte)
                if (!key.includes('[opciones]')) {
                    data[key] = value;
                }
            }

            // Agregar preguntas estructuradas
            data.preguntas = obtenerPreguntasDelFormularioEdicion();

            console.log('Datos a enviar:', JSON.stringify(data, null, 2));

            // Enviar datos al servidor
            const response = await fetch(`${API_BASE}/examenes/${examenId}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            console.log('Respuesta recibida, status:', response.status);

            const resultado = await response.json();
            console.log('Resultado completo:', resultado);

            if (response.ok && resultado.success) {
                mostrarAlertaEdicion('Examen actualizado correctamente', 'success');

                // Recargar lista de exámenes
                await cargarExamenes();

                // Volver a la lista después de un tiempo
                setTimeout(() => {
                    showExamenSection('A');
                }, 1500);
            } else {
                const errorMsg = resultado.message || resultado.error || 'Error al actualizar el examen';
                console.error('Error del servidor:', errorMsg);
                throw new Error(errorMsg);
            }
        } catch (error) {
            console.error('Error en handleSubmitEditar:', error);
            mostrarAlertaEdicion('Error al actualizar el examen: ' + error.message, 'danger');
        } finally {
            // Rehabilitar botón
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = originalText;
        }
    }

    function obtenerPreguntasDelFormularioEdicion() {
        const preguntas = [];

        document.querySelectorAll('#preguntas-container-edicion .pregunta-card').forEach((card, preguntaIndex) => {
            const pregunta = {
                id: card.getAttribute('data-pregunta-id') || null, // Si tienes IDs de preguntas existentes
                texto: card.querySelector('.texto-pregunta').value,
                tipo: card.querySelector('.tipo-pregunta').value,
                puntaje: parseInt(card.querySelector('.puntaje-pregunta').value),
                explicacion: card.querySelector('.explicacion-pregunta').value,
                orden: preguntaIndex + 1,
                opciones: []
            };

            // Obtener opciones
            if (pregunta.tipo === 'opcion_unica' || pregunta.tipo === 'opcion_multiple' ||
                pregunta.tipo === 'verdadero_falso') {

                card.querySelectorAll('.input-group').forEach((opcionGroup, opcionIndex) => {
                    const textoInput = opcionGroup.querySelector('.opcion-texto');
                    const hiddenInput = opcionGroup.querySelector('.opcion-correcta-hidden');

                    if (textoInput && hiddenInput) {
                        const opcion = {
                            id: opcionGroup.getAttribute('data-opcion-id') ||
                                null, // Si tienes IDs de opciones existentes
                            texto: textoInput.value,
                            correcta: hiddenInput.value === '1',
                            orden: opcionIndex + 1
                        };

                        pregunta.opciones.push(opcion);
                    }
                });
            }

            preguntas.push(pregunta);
        });

        return preguntas;
    }

    function actualizarNumerosPreguntasEdicion() {
        const preguntas = document.querySelectorAll('#preguntas-container-edicion .pregunta-card');
        preguntas.forEach((pregunta, index) => {
            pregunta.querySelector('.numero-pregunta').textContent = index + 1;
        });
    }

    function mostrarAlertaTipo(mensaje, tipo, alertaId) {
        const alertaDiv = document.getElementById(alertaId);
        alertaDiv.innerHTML = `
        <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    }

    // Función auxiliar para formatear fecha a datetime-local
    function formatDateTimeLocal(dateString) {
        if (!dateString) return '';

        const date = new Date(dateString);
        const pad = (num) => num.toString().padStart(2, '0');

        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
    }


    function verExamen(id) {
        // Redirigir a la vista de detalles del examen
        window.location.href = `/examenes/${id}`;
    }

    async function eliminarExamen(id) {
        if (!confirm('¿Estás seguro de que deseas eliminar este examen?')) {
            return;
        }

        try {
            const response = await fetch(`${API_BASE}/examenes/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content'),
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
            'conocimientos': 'Conocimientos',
            'psicometrico': 'Psicométrico',
            'tecnico': 'Técnico',
            'idiomas': 'Idiomas',
            'practico': 'Práctico'
        };
        return tipos[tipo] || tipo;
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

        // Reiniciar contador de preguntas para que los nombres de radio sean únicos
        preguntaCreacionCounter = 0;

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
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            .getAttribute('content'),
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
                    preguntaCreacionCounter = 0;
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

        // Asignar un índice único para esta pregunta (mantener grupos de radio independientes)
        const preguntaIndex = preguntaCreacionCounter++;
        card.dataset.preguntaIndex = preguntaIndex;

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

        let preguntaIndex = preguntaCard.dataset.preguntaIndex;
        if (!preguntaIndex) {
            preguntaIndex = preguntaCreacionCounter++;
            preguntaCard.dataset.preguntaIndex = preguntaIndex;
        }
        const numeroOpciones = opcionesList.querySelectorAll('.input-group').length;

        const radioInput = clone.querySelector('.opcion-correcta');
        const hiddenInput = clone.querySelector('.opcion-correcta-hidden');
        const textInput = clone.querySelector('.opcion-texto');

        const tipoPregunta = preguntaCard.querySelector('.tipo-pregunta')?.value || 'opcion_unica';
        radioInput.type = tipoPregunta === 'opcion_multiple' ? 'checkbox' : 'radio';

        radioInput.name = `opcion_correcta_${preguntaIndex}`;
        radioInput.value = numeroOpciones;
        hiddenInput.name = `preguntas[${preguntaIndex}][opciones][${numeroOpciones}][correcta]`;
        textInput.name = `preguntas[${preguntaIndex}][opciones][${numeroOpciones}][texto]`;

        // Asignar required si el tipo de pregunta lo requiere
        if (tipoPregunta === 'opcion_unica' || tipoPregunta === 'opcion_multiple' || tipoPregunta ===
            'verdadero_falso') {
            textInput.setAttribute('required', '');
        } else {
            textInput.removeAttribute('required');
        }

        // Configurar evento para radio/checkbox
        radioInput.addEventListener('change', function() {
            const tipoPreguntaActual = preguntaCard.querySelector('.tipo-pregunta')?.value || 'opcion_unica';
            const estaChequeado = this.checked;

            if (estaChequeado && (tipoPreguntaActual === 'opcion_unica' || tipoPreguntaActual ===
                    'verdadero_falso')) {
                preguntaCard.querySelectorAll('.opcion-correcta').forEach(radio => {
                    if (radio !== this) {
                        radio.checked = false;
                        const otherHidden = radio.closest('.input-group').querySelector(
                            '.opcion-correcta-hidden');
                        otherHidden.value = '0';
                    }
                });
            }

            hiddenInput.value = estaChequeado ? '1' : '0';
        });

        // Configurar evento para eliminar
        const btnEliminar = clone.querySelector('.btnEliminarOpcion');
        btnEliminar.addEventListener('click', function() {
            this.closest('.input-group').remove();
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
        const opcionesTextos = card.querySelectorAll('.opcion-texto');

        // Tipos que NO usan opciones: ocultar contenedor y quitar required
        if (tipo === 'texto_libre' || tipo === 'emparejamiento') {
            opcionesContainer.style.display = 'none';
            opcionesTextos.forEach(input => input.removeAttribute('required'));
            // Limpiar opciones existentes para que no bloqueen el envío
            card.querySelector('.opciones-list').innerHTML = '';
        } else {
            // Tipos que SÍ usan opciones: mostrar y poner required a todas
            opcionesContainer.style.display = 'block';
            opcionesTextos.forEach(input => input.setAttribute('required', ''));

            // Si es verdadero/falso, configurar opciones fijas
            if (tipo === 'verdadero_falso') {
                configurarOpcionesVerdaderoFalso(card);
            }

            // Si es opción única o múltiple y no tiene opciones, agregar una por defecto
            if ((tipo === 'opcion_unica' || tipo === 'opcion_multiple') &&
                card.querySelectorAll('.opcion-texto').length === 0) {
                agregarOpcionAPregunta(card);
            }
        }

        // Ajustar radio/checkbox según el tipo
        actualizarTipoOpciones(card, tipo);

        // Habilitar/deshabilitar botón "Agregar opción"
        const btnAgregar = card.querySelector('.btnAgregarOpcion');
        if (btnAgregar) {
            btnAgregar.disabled = (tipo === 'verdadero_falso');
        }
    }

    function actualizarTipoOpciones(card, tipo) {
        const usarCheckbox = tipo === 'opcion_multiple';
        let encontradoChequeado = false;

        card.querySelectorAll('.opcion-correcta').forEach(input => {
            input.type = usarCheckbox ? 'checkbox' : 'radio';
            input.name = `opcion_correcta_${card.dataset.preguntaIndex}`;

            const inputGroup = input.closest('.input-group');
            const hidden = inputGroup?.querySelector('.opcion-correcta-hidden');
            const textoInput = inputGroup?.querySelector('.opcion-texto');
            const btnEliminar = inputGroup?.querySelector('.btnEliminarOpcion');

            if (textoInput) {
                textoInput.readOnly = tipo === 'verdadero_falso';
            }
            if (btnEliminar) {
                btnEliminar.style.display = tipo === 'verdadero_falso' ? 'none' : '';
            }

            if (!hidden) return;

            if (usarCheckbox) {
                hidden.value = input.checked ? '1' : '0';
            } else {
                // En radio (único) solo mantenemos la primera opción marcada
                if (input.checked && !encontradoChequeado) {
                    encontradoChequeado = true;
                    hidden.value = '1';
                } else {
                    input.checked = false;
                    hidden.value = '0';
                }
            }
        });
    }

    function configurarOpcionesVerdaderoFalso(card) {
        const opcionesList = card.querySelector('.opciones-list');
        const opciones = opcionesList.querySelectorAll('.input-group');
        const textos = ['Verdadero', 'Falso'];

        // Siempre reemplazar las opciones por las estándar para Verdadero/Falso
        opcionesList.innerHTML = '';
        // Detectar si estamos en edición o creación
        const isEdicion = card.closest('#preguntas-container-edicion') !== null;
        textos.forEach(() => {
            if (isEdicion) {
                agregarOpcionAPreguntaEdicion(card);
            } else {
                agregarOpcionAPregunta(card);
            }
        });

        // Asegurarse de que los textos estén fijados
        opcionesList.querySelectorAll('.input-group').forEach((inputGroup, idx) => {
            const textoInput = inputGroup.querySelector('.opcion-texto');
            const btnEliminar = inputGroup.querySelector('.btnEliminarOpcion');
            if (textoInput) {
                textoInput.value = textos[idx];
                textoInput.readOnly = true;
            }
            if (btnEliminar) {
                btnEliminar.style.display = 'none';
            }
        });
    }

    function obtenerPreguntasDelFormulario() {
        const preguntas = [];

        document.querySelectorAll('#preguntas-container .pregunta-card').forEach((card, preguntaIndex) => {
            const pregunta = {
                texto: card.querySelector('.texto-pregunta').value,
                tipo: card.querySelector('.tipo-pregunta').value,
                puntaje: parseInt(card.querySelector('.puntaje-pregunta').value),
                explicacion: card.querySelector('.explicacion-pregunta').value,
                orden: preguntaIndex + 1,
                opciones: []
            };

            // Obtener opciones si es necesario
            if (pregunta.tipo === 'opcion_unica' || pregunta.tipo === 'opcion_multiple' ||
                pregunta.tipo === 'verdadero_falso') {

                card.querySelectorAll('.input-group').forEach((opcionGroup, opcionIndex) => {
                    const textoInput = opcionGroup.querySelector('.opcion-texto');
                    const hiddenInput = opcionGroup.querySelector('.opcion-correcta-hidden');

                    if (textoInput && hiddenInput) {
                        const opcion = {
                            texto: textoInput.value,
                            correcta: hiddenInput.value === '1',
                            orden: opcionIndex + 1
                        };

                        pregunta.opciones.push(opcion);
                    }
                });
            }

            preguntas.push(pregunta);
        });

        return preguntas;
    }

    function validarFormularioExamen(tipoValidacion = 'creacion') {
        console.log('=== INICIANDO VALIDACIÓN ===');
        console.log('Tipo de validación:', tipoValidacion);

        try {
            let titulo, preguntasContainer;

            if (tipoValidacion === 'edicion') {
                titulo = document.getElementById('editar_titulo');
                preguntasContainer = document.getElementById('preguntas-container-edicion');
            } else {
                titulo = document.querySelector('input[name="titulo"]');
                preguntasContainer = document.getElementById('preguntas-container');
            }

            // Validación básica
            if (!titulo || !titulo.value.trim()) {
                console.error('❌ Título vacío');
                const msg = 'El título del examen es obligatorio';
                if (tipoValidacion === 'edicion') {
                    mostrarAlertaEdicion(msg, 'warning');
                } else {
                    mostrarAlerta(msg, 'warning');
                }
                return false;
            }

            if (!preguntasContainer) {
                console.error('❌ No se encontró contenedor de preguntas');
                const msg = 'Error: No se encontró el contenedor de preguntas';
                if (tipoValidacion === 'edicion') {
                    mostrarAlertaEdicion(msg, 'danger');
                } else {
                    mostrarAlerta(msg, 'danger');
                }
                return false;
            }

            const preguntas = preguntasContainer.querySelectorAll('.pregunta-card');
            console.log(`✓ Preguntas encontradas: ${preguntas.length}`);

            if (preguntas.length === 0) {
                console.error('❌ Sin preguntas');
                const msg = 'Debe agregar al menos una pregunta';
                if (tipoValidacion === 'edicion') {
                    mostrarAlertaEdicion(msg, 'warning');
                } else {
                    mostrarAlerta(msg, 'warning');
                }
                return false;
            }

            // Validación de preguntas
            for (let i = 0; i < preguntas.length; i++) {
                const pregunta = preguntas[i];
                const textoInput = pregunta.querySelector('.texto-pregunta');
                const tipoSelect = pregunta.querySelector('.tipo-pregunta');

                if (!textoInput || !textoInput.value.trim()) {
                    console.error(`❌ Pregunta ${i + 1}: Sin texto`);
                    const msg = `La pregunta ${i + 1} debe tener texto`;
                    if (tipoValidacion === 'edicion') {
                        mostrarAlertaEdicion(msg, 'warning');
                    } else {
                        mostrarAlerta(msg, 'warning');
                    }
                    return false;
                }

                const tipoPregunta = tipoSelect ? tipoSelect.value : 'opcion_unica';
                console.log(`  Pregunta ${i + 1}: tipo=${tipoPregunta}`);

                const opciones = pregunta.querySelectorAll('.opcion-texto');

                // Validar opciones si es tipo opción múltiple
                if (tipoPregunta === 'opcion_unica' || tipoPregunta === 'opcion_multiple' || tipoPregunta ===
                    'verdadero_falso') {
                    if (opciones.length === 0) {
                        console.error(`❌ Pregunta ${i + 1}: Sin opciones`);
                        const msg = `La pregunta ${i + 1} debe tener al menos una opción`;
                        if (tipoValidacion === 'edicion') {
                            mostrarAlertaEdicion(msg, 'warning');
                        } else {
                            mostrarAlerta(msg, 'warning');
                        }
                        return false;
                    }

                    // Verificar texto en opciones
                    for (let j = 0; j < opciones.length; j++) {
                        if (!opciones[j].value.trim()) {
                            console.error(`❌ Pregunta ${i + 1}, Opción ${j + 1}: Sin texto`);
                            const msg = `Opción ${j + 1} de la pregunta ${i + 1} debe tener texto`;
                            if (tipoValidacion === 'edicion') {
                                mostrarAlertaEdicion(msg, 'warning');
                            } else {
                                mostrarAlerta(msg, 'warning');
                            }
                            return false;
                        }
                    }

                    // Para opción única: validar que haya una correcta
                    if (tipoPregunta === 'opcion_unica' || tipoPregunta === 'verdadero_falso') {
                        const opcionesCorrectas = pregunta.querySelectorAll('.opcion-correcta:checked');
                        const hiddenCorrectas = Array.from(pregunta.querySelectorAll('.opcion-correcta-hidden'))
                            .some(h => h.value === '1');

                        console.log(
                            `  Pregunta ${i + 1}: opción correcta seleccionada=${opcionesCorrectas.length}, hidden correctas=${hiddenCorrectas}`
                        );

                        if (!opcionesCorrectas.length && !hiddenCorrectas) {
                            console.error(`❌ Pregunta ${i + 1}: Sin opción correcta`);
                            const msg = `Pregunta ${i + 1} debe tener una opción correcta seleccionada`;
                            if (tipoValidacion === 'edicion') {
                                mostrarAlertaEdicion(msg, 'warning');
                            } else {
                                mostrarAlerta(msg, 'warning');
                            }
                            return false;
                        }
                    }

                } else if (tipoPregunta === 'texto_libre') {
                    // Las preguntas de texto libre no necesitan opciones, están bien así
                    continue;
                }
            }

            console.log('✅ Validación exitosa');
            return true;

        } catch (error) {
            console.error('Error en validación:', error);
            if (tipoValidacion === 'edicion') {
                mostrarAlertaEdicion('Error en validación: ' + error.message, 'danger');
            } else {
                mostrarAlerta('Error en validación: ' + error.message, 'danger');
            }
            return false;
        }
    }

    function mostrarAlertaEdicion(mensaje, tipo = 'info') {
        const alertaDiv = document.getElementById('alertaEdicion');
        if (!alertaDiv) {
            console.error('No se encontró el div de alertaEdicion');
            return;
        }

        alertaDiv.innerHTML = `
        <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            <strong>${tipo === 'danger' ? 'Error:' : tipo === 'warning' ? 'Advertencia:' : 'Información:'}</strong> 
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    }

    function mostrarAlerta(mensaje, tipo = 'info') {
        const alertaDiv = document.getElementById('alerta');
        alertaDiv.innerHTML = `
        <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    }










    // ============================================
    // VARIABLES PARA RESPONDER EXAMEN
    // ============================================
    let examenActual = null;
    let preguntasExamen = [];
    let respuestasUsuario = {};
    let tiempoRestante = 0;
    let timerInterval = null;
    let preguntaActualIndex = 0;
    let intentoActualId = null;

    // ============================================
    // FUNCIONES PARA RESPONDER EXAMEN
    // ============================================
    function responderExamen(id) {
        console.log('Iniciando examen ID:', id);

        // Mostrar carga
        showExamenSection('D');
        document.getElementById('preguntasRespuestaContainer').innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="visually-hidden">Cargando examen...</span>
            </div>
            <p class="mt-3">Preparando examen...</p>
        </div>
    `;

        // Resetear variables
        resetearExamen();

        // Cargar examen
        cargarExamenParaResponder(id);
    }

    async function cargarExamenParaResponder(examenId) {
        try {
            // Cargar datos del examen
            const response = await fetch(`${API_BASE}/examenes/${examenId}`);

            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }

            const resultado = await response.json();

            if (!resultado.success) {
                throw new Error(resultado.message || 'Error al cargar el examen');
            }

            examenActual = resultado.data;

            // Verificar si el examen está disponible
            if (!verificarDisponibilidadExamen(examenActual)) {
                return;
            }

            // Configurar interfaz
            configurarInterfazExamen();

            // Crear intento
            await crearIntentoExamen();

            // Cargar preguntas
            await cargarPreguntasParaResponder(examenId);

        } catch (error) {
            console.error('Error cargando examen:', error);
            mostrarAlertaRespuesta('Error al cargar el examen: ' + error.message, 'danger');
            setTimeout(() => showExamenSection('A'), 2000);
        }
    }

    function verificarDisponibilidadExamen(examen) {
        const ahora = new Date();

        // Verificar fechas
        if (examen.fecha_inicio) {
            const fechaInicio = new Date(examen.fecha_inicio);
            if (ahora < fechaInicio) {
                mostrarAlertaRespuesta('Este examen aún no está disponible. Inicia el ' + formatFecha(fechaInicio),
                    'warning');
                setTimeout(() => showExamenSection('A'), 3000);
                return false;
            }
        }

        if (examen.fecha_fin) {
            const fechaFin = new Date(examen.fecha_fin);
            if (ahora > fechaFin) {
                mostrarAlertaRespuesta('Este examen ha finalizado. La fecha límite era el ' + formatFecha(fechaFin),
                    'warning');
                setTimeout(() => showExamenSection('A'), 3000);
                return false;
            }
        }

        // Verificar estado
        if (examen.estado !== 'activo') {
            mostrarAlertaRespuesta('Este examen no está disponible para responder.', 'warning');
            setTimeout(() => showExamenSection('A'), 3000);
            return false;
        }

        return true;
    }

    function configurarInterfazExamen() {
        // Configurar información básica
        document.getElementById('examenTitulo').textContent = examenActual.titulo;
        document.getElementById('examenInstrucciones').textContent = examenActual.instrucciones ||
            'No hay instrucciones específicas.';
        document.getElementById('examenPuntajeMinimo').textContent = examenActual.puntaje_minimo || 70;
        document.getElementById('examenId').value = examenActual.id;

        // Configurar badges
        document.getElementById('examen-tipo-badge').textContent = getTipoTexto(examenActual.tipo);
        document.getElementById('examen-duracion-badge').textContent = `${examenActual.duracion_minutos || 0} min`;
        document.getElementById('examen-intentos-badge').textContent =
            `Intentos: ${examenActual.intentos_permitidos || 1}`;

        // Mostrar información de resultados si aplica
        if (examenActual.mostrar_resultados) {
            document.getElementById('mostrarResultadosInfo').style.display = 'block';
        }
    }

    async function crearIntentoExamen() {
        try {
            const response = await fetch(`${API_BASE}/examenes/${examenActual.id}/intentos`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content'),
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    fecha_inicio: new Date().toISOString()
                })
            });

            const resultado = await response.json();

            if (!response.ok || !resultado.success) {
                // ⚠️ Error del servidor (incluye límite de intentos)
                throw new Error(resultado.message || 'Error al crear intento');
            }

            // ✅ Todo bien: guardamos el ID del intento
            intentoActualId = resultado.data.id;
            document.getElementById('intentoId').value = intentoActualId;
            console.log('Intento creado ID:', intentoActualId);
            return intentoActualId; // Importante: devolver el ID

        } catch (error) {
            console.error('Error creando intento:', error);
            mostrarAlertaRespuesta(error.message, 'danger'); // Mostramos el error al usuario
            throw error; // Relanzamos para que el flujo se detenga
        }
    }

    async function cargarPreguntasParaResponder(examenId) {
        try {
            const response = await fetch(`${API_BASE}/examenes/${examenId}/preguntas`);

            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }

            const resultado = await response.json();
            preguntasExamen = resultado.data || resultado;

            console.log('Preguntas cargadas:', preguntasExamen.length);

            // Inicializar respuestas
            inicializarRespuestas();

            // Configurar interfaz de preguntas
            configurarPreguntasInterfaz();

            // Iniciar temporizador si hay duración
            if (examenActual.duracion_minutos && examenActual.duracion_minutos > 0) {
                iniciarTemporizador(examenActual.duracion_minutos * 60); // Convertir a segundos
            }

        } catch (error) {
            console.error('Error cargando preguntas:', error);
            mostrarAlertaRespuesta('Error al cargar las preguntas: ' + error.message, 'danger');
        }
    }

    function inicializarRespuestas() {
        respuestasUsuario = {};

        preguntasExamen.forEach((pregunta, index) => {
            respuestasUsuario[index] = {
                pregunta_id: pregunta.id,
                respuesta: null,
                respondida: false,
                marcada_revision: false
            };
        });

        console.log('Respuestas inicializadas:', respuestasUsuario);
    }

    function configurarPreguntasInterfaz() {
        const container = document.getElementById('preguntasRespuestaContainer');
        const navContainer = document.getElementById('preguntasNav');

        // Limpiar contenedores
        container.innerHTML = '';
        navContainer.innerHTML = '';

        // Configurar contadores
        document.getElementById('totalPreguntas').textContent = preguntasExamen.length;
        document.getElementById('examenTotalPreguntas').textContent = preguntasExamen.length;

        // Calcular puntaje máximo
        const puntajeMaximo = preguntasExamen.reduce((total, pregunta) => total + (pregunta.puntaje || 1), 0);
        document.getElementById('examenPuntajeMaximo').textContent = puntajeMaximo;

        // Crear navegación
        preguntasExamen.forEach((pregunta, index) => {
            const botonNav = document.createElement('button');
            botonNav.type = 'button';
            botonNav.className = 'btn btn-outline-secondary btn-sm pregunta-nav-btn';
            botonNav.textContent = index + 1;
            botonNav.onclick = () => irAPregunta(index);
            botonNav.setAttribute('data-index', index);

            navContainer.appendChild(botonNav);
        });

        // Mostrar primera pregunta
        mostrarPregunta(0);

        // Actualizar progreso
        actualizarProgreso();
    }

    function mostrarPregunta(index) {
        if (index < 0 || index >= preguntasExamen.length) {
            return;
        }

        preguntaActualIndex = index;

        // Actualizar UI
        document.getElementById('preguntaActual').textContent = index + 1;

        // Actualizar estado de botones de navegación
        document.getElementById('btnAnterior').disabled = index === 0;
        document.getElementById('btnSiguiente').disabled = index === preguntasExamen.length - 1;

        // Actualizar botones de navegación
        actualizarBotonesNavegacion();

        // Mostrar la pregunta
        mostrarContenidoPregunta(index);

        // Actualizar progreso
        actualizarProgreso();
    }

    function mostrarContenidoPregunta(index) {
        const container = document.getElementById('preguntasRespuestaContainer');
        const pregunta = preguntasExamen[index];
        const respuesta = respuestasUsuario[index];

        let html = `
        <div class="card pregunta-respuesta-card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <span class="badge bg-primary me-2">${index + 1}</span>
                    ${pregunta.texto}
                    <span class="float-end">
                        <span class="badge bg-info">${pregunta.puntaje || 1} punto(s)</span>
                    </span>
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">${getTipoPreguntaTexto(pregunta.tipo)}</small>
                </div>
    `;

        // Mostrar opciones según el tipo
        switch (pregunta.tipo) {
            case 'opcion_unica':
                html += mostrarOpcionesUnica(pregunta, respuesta, index);
                break;

            case 'opcion_multiple':
                html += mostrarOpcionesMultiple(pregunta, respuesta, index);
                break;

            case 'verdadero_falso':
                html += mostrarVerdaderoFalso(pregunta, respuesta, index);
                break;

            case 'texto_libre':
                html += mostrarTextoCorto(pregunta, respuesta, index);
                break;

            default:
                html += `<p class="text-danger">Tipo de pregunta no soportado: ${pregunta.tipo}</p>`;
        }

        // Botones de acción para esta pregunta
        html += `
                <div class="mt-4 pt-3 border-top">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="marcarRevision${index}" 
                               ${respuesta.marcada_revision ? 'checked' : ''}
                               onchange="marcarParaRevision(${index}, this.checked)">
                        <label class="form-check-label" for="marcarRevision${index}">
                            <i class="fas fa-flag"></i> Marcar para revisión
                        </label>
                    </div>
                </div>
            </div>
        </div>
    `;

        container.innerHTML = html;
    }

    function mostrarOpcionesUnica(pregunta, respuesta, index) {
        let html = '<div class="opciones-respuesta">';

        pregunta.opciones.forEach((opcion, opcionIndex) => {
            const isChecked = respuesta.respuesta == opcion.id;

            html += `
            <div class="form-check mb-2">
                <input class="form-check-input" type="radio" 
                       name="pregunta_${index}" 
                       id="opcion_${index}_${opcionIndex}"
                       value="${opcion.id}"
                       ${isChecked ? 'checked' : ''}
                       onchange="guardarRespuesta(${index}, ${opcion.id})">
                <label class="form-check-label" for="opcion_${index}_${opcionIndex}">
                    ${opcion.texto}
                </label>
            </div>
        `;
        });

        html += '</div>';
        return html;
    }

    function mostrarOpcionesMultiple(pregunta, respuesta, index) {
        let html = '<div class="opciones-respuesta">';

        // Convertir respuesta a array si existe
        const respuestasArray = Array.isArray(respuesta.respuesta) ? respuesta.respuesta.map(String) : (respuesta
            .respuesta ? (String(respuesta.respuesta).split(',')) : []);

        pregunta.opciones.forEach((opcion, opcionIndex) => {
            const isChecked = respuestasArray.includes(String(opcion.id));

            html += `
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" 
                       id="opcion_${index}_${opcionIndex}"
                       value="${opcion.id}"
                       ${isChecked ? 'checked' : ''}
                       onchange="guardarRespuestaMultiple(${index}, ${opcion.id}, this.checked)">
                <label class="form-check-label" for="opcion_${index}_${opcionIndex}">
                    ${opcion.texto}
                </label>
            </div>
        `;
        });

        html += '</div>';
        return html;
    }

    function mostrarVerdaderoFalso(pregunta, respuesta, index) {
        // Usar ids de opciones para verdadero/falso
        let html = '<div class="opciones-respuesta">';
        pregunta.opciones.forEach((opcion, opcionIndex) => {
            const isChecked = respuesta.respuesta == opcion.id;
            html += `
            <div class="form-check mb-2">
                <input class="form-check-input" type="radio"
                       name="pregunta_${index}"
                       id="opcion_${index}_${opcionIndex}"
                       value="${opcion.id}"
                       ${isChecked ? 'checked' : ''}
                       onchange="guardarRespuesta(${index}, ${opcion.id})">
                <label class="form-check-label" for="opcion_${index}_${opcionIndex}">
                    ${opcion.texto}
                </label>
            </div>
            `;
        });
        html += '</div>';
        return html;
    }

    function mostrarTextoCorto(pregunta, respuesta, index) {
        return `
        <div class="form-group">
            <textarea class="form-control respuesta-texto" 
                      id="texto_${index}" 
                      rows="4" 
                      placeholder="Escribe tu respuesta aquí..."
                      oninput="guardarRespuestaTexto(${index}, this.value)">${respuesta.respuesta || ''}</textarea>
            <small class="text-muted">Respuesta de texto libre</small>
        </div>
    `;
    }

    function guardarRespuesta(preguntaIndex, respuesta) {
        respuestasUsuario[preguntaIndex].respuesta = respuesta;
        respuestasUsuario[preguntaIndex].respondida = true;

        // Marcar botón de navegación
        marcarPreguntaRespondida(preguntaIndex);

        // Auto avanzar si está configurado
        if (examenActual.avanzar_automatico) {
            setTimeout(() => {
                if (preguntaIndex < preguntasExamen.length - 1) {
                    mostrarPregunta(preguntaIndex + 1);
                }
            }, 500);
        }
    }

    function guardarRespuestaMultiple(preguntaIndex, opcionIndex, isChecked) {
        // Mantener array de ids
        let respuestasArray = Array.isArray(respuestasUsuario[preguntaIndex].respuesta) ? respuestasUsuario[
            preguntaIndex].respuesta.map(String) : (respuestasUsuario[preguntaIndex].respuesta ? (String(
            respuestasUsuario[preguntaIndex].respuesta).split(',')) : []);

        if (isChecked && !respuestasArray.includes(String(opcionIndex))) {
            respuestasArray.push(String(opcionIndex));
        } else if (!isChecked) {
            respuestasArray = respuestasArray.filter(r => r !== String(opcionIndex));
        }

        // Actualizar
        respuestasUsuario[preguntaIndex].respuesta = respuestasArray.map(r => (isNaN(r) ? r : parseInt(r)));
        respuestasUsuario[preguntaIndex].respondida = respuestasArray.length > 0;

        // Marcar botón de navegación
        marcarPreguntaRespondida(preguntaIndex);
    }

    function guardarRespuestaTexto(preguntaIndex, texto) {
        respuestasUsuario[preguntaIndex].respuesta = texto;
        respuestasUsuario[preguntaIndex].respondida = texto.trim().length > 0;

        // Marcar botón de navegación
        marcarPreguntaRespondida(preguntaIndex);
    }

    function marcarPreguntaRespondida(index) {
        const botonNav = document.querySelector(`.pregunta-nav-btn[data-index="${index}"]`);
        if (botonNav) {
            if (respuestasUsuario[index].respondida) {
                botonNav.classList.remove('btn-outline-secondary');
                botonNav.classList.add('btn-success');
            } else {
                botonNav.classList.remove('btn-success');
                botonNav.classList.add('btn-outline-secondary');
            }

            if (respuestasUsuario[index].marcada_revision) {
                botonNav.classList.add('btn-warning');
            }
        }

        // Actualizar progreso
        actualizarProgreso();
    }

    function marcarParaRevision(preguntaIndex, marcada) {
        respuestasUsuario[preguntaIndex].marcada_revision = marcada;
        marcarPreguntaRespondida(preguntaIndex);
    }

    function navegarPregunta(direccion) {
        let nuevoIndex = preguntaActualIndex;

        if (direccion === 'siguiente' && preguntaActualIndex < preguntasExamen.length - 1) {
            nuevoIndex = preguntaActualIndex + 1;
        } else if (direccion === 'anterior' && preguntaActualIndex > 0) {
            nuevoIndex = preguntaActualIndex - 1;
        }

        mostrarPregunta(nuevoIndex);
    }

    function irAPregunta(index) {
        mostrarPregunta(index);
    }

    function actualizarBotonesNavegacion() {
        // Actualizar todos los botones de navegación
        document.querySelectorAll('.pregunta-nav-btn').forEach((btn, index) => {
            if (index === preguntaActualIndex) {
                btn.classList.add('active');
                btn.classList.remove('btn-outline-secondary');
                btn.classList.add('btn-primary');
            } else {
                btn.classList.remove('active', 'btn-primary');
                if (!btn.classList.contains('btn-success') && !btn.classList.contains('btn-warning')) {
                    btn.classList.add('btn-outline-secondary');
                }
            }
        });
    }

    function actualizarProgreso() {
        const total = preguntasExamen.length;
        const respondidas = Object.values(respuestasUsuario).filter(r => r.respondida).length;
        const porcentaje = Math.round((respondidas / total) * 100);

        document.getElementById('progresoExamen').style.width = `${porcentaje}%`;
        document.getElementById('progresoExamen').textContent = `${porcentaje}%`;

        // Actualizar título de progreso
        document.getElementById('progresoExamen').parentElement.setAttribute('title',
            `${respondidas} de ${total} respondidas`);
    }

    function iniciarTemporizador(segundos) {
        tiempoRestante = segundos;

        // Detener temporizador anterior si existe
        if (timerInterval) {
            clearInterval(timerInterval);
        }

        // Actualizar display inicial
        actualizarTemporizadorDisplay();

        // Iniciar nuevo temporizador
        timerInterval = setInterval(() => {
            tiempoRestante--;
            actualizarTemporizadorDisplay();

            // Verificar si se acabó el tiempo
            if (tiempoRestante <= 0) {
                clearInterval(timerInterval);
                tiempoAgotado();
            }

            // Advertencia a 5 minutos
            if (tiempoRestante === 300) {
                mostrarAlertaRespuesta('¡Atención! Solo te quedan 5 minutos.', 'warning');
            }

            // Advertencia a 1 minuto
            if (tiempoRestante === 60) {
                mostrarAlertaRespuesta('¡Último minuto!', 'danger');
            }
        }, 1000);
    }

    function actualizarTemporizadorDisplay() {
        const horas = Math.floor(tiempoRestante / 3600);
        const minutos = Math.floor((tiempoRestante % 3600) / 60);
        const segundos = tiempoRestante % 60;

        const display = document.getElementById('timerDisplay');
        display.textContent =
            `${horas.toString().padStart(2, '0')}:${minutos.toString().padStart(2, '0')}:${segundos.toString().padStart(2, '0')}`;

        // Cambiar color según tiempo restante
        if (tiempoRestante < 300) { // Menos de 5 minutos
            display.classList.add('text-danger');
            display.classList.remove('text-warning');
        } else if (tiempoRestante < 600) { // Menos de 10 minutos
            display.classList.add('text-warning');
            display.classList.remove('text-danger');
        } else {
            display.classList.remove('text-danger', 'text-warning');
        }
    }

    function tiempoAgotado() {
        mostrarAlertaRespuesta('¡Tiempo agotado! El examen se enviará automáticamente.', 'danger');
        guardarBorrador(); // ✅ esta sí existe
        setTimeout(() => finalizarExamen(true), 3000);
    }

    async function guardarBorrador() {
        try {
            const respuestas = Object.values(respuestasUsuario).map(r => ({
                pregunta_id: r.pregunta_id,
                respuesta: r.respuesta
            }));

            const response = await fetch(`${API_BASE}/intentos/${intentoActualId}/respuestas`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content'),
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    respuestas: respuestas,
                    es_borrador: true
                })
            });

            const resultado = await response.json();

            if (response.ok && resultado.success) {
                mostrarAlertaRespuesta('Borrador guardado correctamente.', 'success');
            } else {
                throw new Error(resultado.message || 'Error al guardar borrador');
            }
        } catch (error) {
            console.error('Error guardando borrador:', error);
            mostrarAlertaRespuesta('Error al guardar borrador: ' + error.message, 'danger');
        }
    }

    function mostrarResumen() {
        const tabla = document.getElementById('tablaResumen');
        tabla.innerHTML = '';

        preguntasExamen.forEach((pregunta, index) => {
            const respuesta = respuestasUsuario[index];

            let estado = 'Pendiente';
            let estadoClass = 'bg-warning';

            if (respuesta.respondida) {
                estado = 'Respondida';
                estadoClass = 'bg-success';
            }

            if (respuesta.marcada_revision) {
                estado += ' (Revisión)';
                estadoClass = 'bg-warning';
            }

            const fila = document.createElement('tr');
            fila.innerHTML = `
            <td>${index + 1}</td>
            <td>${pregunta.texto.substring(0, 50)}${pregunta.texto.length > 50 ? '...' : ''}</td>
            <td><span class="badge ${estadoClass}">${estado}</span></td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="irAPregunta(${index})" data-bs-dismiss="modal">
                    <i class="fas fa-eye"></i> Ver
                </button>
            </td>
        `;

            tabla.appendChild(fila);
        });

        // Mostrar modal
        const modal = new bootstrap.Modal(document.getElementById('modalResumen'));
        modal.show();
    }

    function irAPrimeraPendiente() {
        const primeraPendiente = Object.entries(respuestasUsuario)
            .find(([index, respuesta]) => !respuesta.respondida);

        if (primeraPendiente) {
            const index = parseInt(primeraPendiente[0]);
            irAPregunta(index);
        }

        // Cerrar modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalResumen'));
        modal.hide();
    }

    function finalizarExamen(forzar = false) {
        // Verificar confirmación
        const confirmado = document.getElementById('confirmarFinalizar').checked;

        if (!confirmado && !forzar) {
            mostrarConfirmacion(
                '¿Estás seguro de que deseas finalizar el examen?',
                'Asegúrate de haber revisado todas tus respuestas.',
                () => {
                    document.getElementById('confirmarFinalizar').checked = true;
                    finalizarExamen(true);
                }
            );
            return;
        }

        // Verificar respuestas completas
        const totalPreguntas = preguntasExamen.length;
        const respondidas = Object.values(respuestasUsuario).filter(r => r.respondida).length;

        if (respondidas < totalPreguntas && !forzar) {
            mostrarConfirmacion(
                'Aún tienes preguntas sin responder',
                `Has respondido ${respondidas} de ${totalPreguntas} preguntas. ¿Deseas finalizar de todos modos?`,
                () => enviarExamen()
            );
            return;
        }

        enviarExamen();
    }

    async function enviarExamen() {
        await guardarBorrador();

        const btnFinalizar = document.getElementById('btnFinalizar');
        const originalText = btnFinalizar.innerHTML;
        btnFinalizar.disabled = true;
        btnFinalizar.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';

        try {
            const respuestas = Object.values(respuestasUsuario).map(r => ({
                pregunta_id: r.pregunta_id,
                respuesta: r.respuesta
            }));

            // Detectar si hay preguntas de texto libre respondidas
            const tieneTextoLibre = preguntasExamen.some(p => p.tipo === 'texto_libre');

            const response = await fetch(`${API_BASE}/intentos/${intentoActualId}/finalizar`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content'),
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    respuestas: respuestas,
                    tiempo_utilizado: (examenActual.duracion_minutos * 60) - tiempoRestante,
                    fecha_fin: new Date().toISOString(),
                    requiere_revision_manual: tieneTextoLibre // 👈 flag para el backend
                })
            });

            const resultado = await response.json();

            if (response.ok && resultado.success) {
                if (timerInterval) clearInterval(timerInterval);

                if (tieneTextoLibre) {
                    // Mostrar aviso en lugar de resultados inmediatos
                    mostrarAlertaRespuesta(
                        '<i class="fas fa-clock"></i> Tu examen fue enviado. ' +
                        'Contiene preguntas de texto libre que serán revisadas manualmente. ' +
                        'Recibirás tu calificación final cuando el evaluador las revise.',
                        'info'
                    );
                    setTimeout(() => showExamenSection('A'), 4000);

                } else if (examenActual.mostrar_resultados) {
                    mostrarResultados(resultado.data);
                } else {
                    mostrarAlertaRespuesta('Examen enviado correctamente.', 'success');
                    setTimeout(() => showExamenSection('A'), 3000);
                }
            } else {
                throw new Error(resultado.message || 'Error al enviar el examen');
            }
        } catch (error) {
            mostrarAlertaRespuesta('Error al enviar el examen: ' + error.message, 'danger');
        } finally {
            btnFinalizar.disabled = false;
            btnFinalizar.innerHTML = originalText;
        }
    }


    async function calificarRespuestasTextoLibre(intentoId) {
        try {
            const response = await fetch(`${API_BASE}/intentos/${intentoId}`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content')
                }
            });

            const resultado = await response.json();
            if (!resultado.success) throw new Error(resultado.message);

            const intento = resultado.data;
            const respuestasTextoLibre = (intento.respuestas_usuario || []).filter(r =>
                r.pregunta && r.pregunta.tipo === 'texto_libre'
            );

            if (respuestasTextoLibre.length === 0) {
                mostrarAlertaRespuestas('Este intento no tiene preguntas de texto libre.', 'info');
                return;
            }

            mostrarModalCalificacionManual(intento, respuestasTextoLibre);

        } catch (error) {
            mostrarAlertaRespuestas('Error al cargar el intento: ' + error.message, 'danger');
        }
    }

    function mostrarModalCalificacionManual(intento, respuestasTextoLibre) {
        // Crear modal dinámicamente si no existe
        let modal = document.getElementById('modalCalificacionManual');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'modalCalificacionManual';
            modal.className = 'modal fade';
            modal.setAttribute('tabindex', '-1');
            modal.setAttribute('aria-hidden', 'true');
            document.body.appendChild(modal);
        }

        const usuarioNombre = intento.usuario ?
            (intento.usuario.name || intento.usuario.nombre || intento.usuario.email ||
                `Usuario ${intento.usuario_id}`) :
            `Usuario ${intento.usuario_id}`;

        let preguntasHtml = respuestasTextoLibre.map((respuesta, idx) => {
            const pregunta = respuesta.pregunta;
            const puntajeMaximo = pregunta.puntaje || 1;
            const puntajeActual = respuesta.puntaje_obtenido || 0;

            return `
        <div class="card mb-3 border-warning" data-respuesta-id="${respuesta.id}">
            <div class="card-header bg-warning bg-opacity-10">
                <strong>Pregunta ${idx + 1}:</strong> ${pregunta.texto}
                <span class="badge bg-info ms-2">Puntaje máximo: ${puntajeMaximo}</span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label text-muted">Respuesta del usuario:</label>
                    <div class="p-3 bg-light rounded border">
                        ${respuesta.respuesta_texto || '<em class="text-muted">Sin respuesta</em>'}
                    </div>
                </div>

                ${pregunta.explicacion ? `
                    <div class="alert alert-info py-2">
                        <small><strong><i class="fas fa-lightbulb"></i> Criterio de evaluación:</strong>
                        ${pregunta.explicacion}</small>
                    </div>
                ` : ''}

                <div class="row align-items-center">
                    <div class="col-md-6">
                        <label class="form-label">
                            Puntaje a asignar
                            <small class="text-muted">(0 - ${puntajeMaximo})</small>
                        </label>
                        <div class="input-group">
                            <input type="number"
                                   class="form-control puntaje-manual"
                                   data-respuesta-id="${respuesta.id}"
                                   data-puntaje-maximo="${puntajeMaximo}"
                                   min="0"
                                   max="${puntajeMaximo}"
                                   value="${puntajeActual}"
                                   placeholder="0">
                            <span class="input-group-text">/ ${puntajeMaximo}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Comentario (opcional)</label>
                        <input type="text"
                               class="form-control comentario-manual"
                               data-respuesta-id="${respuesta.id}"
                               placeholder="Retroalimentación para el usuario...">
                    </div>
                </div>
            </div>
        </div>
        `;
        }).join('');

        modal.innerHTML = `
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <div>
                    <h5 class="modal-title mb-0">
                        <i class="fas fa-pen-to-square"></i> Calificación Manual
                    </h5>
                    <small>Usuario: <strong>${usuarioNombre}</strong>
                    — Intento #${intento.intento_numero || 1}</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i>
                    Asigna un puntaje a cada respuesta de texto libre.
                    El puntaje total se recalculará al guardar.
                </div>
                <div id="preguntasCalificacionManual">
                    ${preguntasHtml}
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="guardarCalificacionManual(${intento.id})">
                    <i class="fas fa-save"></i> Guardar Calificación
                </button>
            </div>
        </div>
    </div>
    `;

        new bootstrap.Modal(modal).show();
    }

    async function guardarCalificacionManual(intentoId) {
        const calificaciones = [];
        let hayErrores = false;

        document.querySelectorAll('#preguntasCalificacionManual .puntaje-manual').forEach(input => {
            const respuestaId = input.dataset.respuestaId;
            const puntajeMaximo = parseFloat(input.dataset.puntajeMaximo);
            const puntaje = parseFloat(input.value);
            const comentarioInput = document.querySelector(
                `.comentario-manual[data-respuesta-id="${respuestaId}"]`
            );

            // Validar rango
            if (isNaN(puntaje) || puntaje < 0 || puntaje > puntajeMaximo) {
                input.classList.add('is-invalid');
                hayErrores = true;
                return;
            }

            input.classList.remove('is-invalid');
            calificaciones.push({
                respuesta_id: respuestaId,
                puntaje_obtenido: puntaje,
                comentario: comentarioInput ? comentarioInput.value : ''
            });
        });

        if (hayErrores) {
            alert('Verifica que los puntajes estén dentro del rango permitido.');
            return;
        }

        const btnGuardar = document.querySelector('#modalCalificacionManual .btn-success');
        const textoOriginal = btnGuardar.innerHTML;
        btnGuardar.disabled = true;
        btnGuardar.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';

        try {
            const response = await fetch(`${API_BASE}/intentos/${intentoId}/calificar-manual`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content'),
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    calificaciones
                })
            });

            const resultado = await response.json();

            if (response.ok && resultado.success) {
                // Cerrar modal
                const modalEl = document.getElementById('modalCalificacionManual');
                bootstrap.Modal.getInstance(modalEl)?.hide();

                mostrarAlertaRespuestas(
                    '<i class="fas fa-check-circle"></i> Calificación guardada correctamente.',
                    'success'
                );

                // Recargar intentos
                await cargarExamenYIntentos(examenRespuestasId);
            } else {
                throw new Error(resultado.message || 'Error al guardar calificación');
            }
        } catch (error) {
            mostrarAlertaRespuestas('Error: ' + error.message, 'danger');
        } finally {
            btnGuardar.disabled = false;
            btnGuardar.innerHTML = textoOriginal;
        }
    }

    function mostrarResultados(resultados) {
        // Configurar información básica
        document.getElementById('resultadoTitulo').textContent = examenActual.titulo;
        // Mostrar título también en el modal
        if (document.getElementById('modalTituloExamen')) {
            document.getElementById('modalTituloExamen').textContent = examenActual.titulo;
        }
        document.getElementById('resultadoPuntaje').textContent =
            `${resultados.puntaje_obtenido || 0}/${resultados.puntaje_maximo || 100}`;
        document.getElementById('resultadoMensaje').textContent = resultados.mensaje || '';

        // Calcular porcentaje
        const porcentaje = resultados.puntaje_maximo > 0 ?
            Math.round((resultados.puntaje_obtenido / resultados.puntaje_maximo) * 100) :
            0;

        // Configurar barra de progreso
        const barra = document.getElementById('resultadoBarra');
        barra.style.width = `${porcentaje}%`;
        barra.textContent = `${porcentaje}%`;

        // Colorear según resultado
        if (porcentaje >= (examenActual.puntaje_minimo || 70)) {
            barra.classList.add('bg-success');
            document.getElementById('resultadoMensaje').innerHTML =
                '<i class="fas fa-check-circle text-success"></i> ¡Aprobado!';
        } else {
            barra.classList.add('bg-danger');
            document.getElementById('resultadoMensaje').innerHTML =
                '<i class="fas fa-times-circle text-danger"></i> No aprobado';
        }

        // Detalles
        document.getElementById('detallePuntaje').textContent = resultados.puntaje_obtenido || 0;
        document.getElementById('detalleMinimo').textContent = examenActual.puntaje_minimo || 70;
        document.getElementById('detallePorcentaje').textContent = `${porcentaje}%`;

        const estadoBadge = document.getElementById('detalleEstado');
        estadoBadge.textContent = porcentaje >= (examenActual.puntaje_minimo || 70) ? 'Aprobado' : 'Reprobado';
        estadoBadge.className = porcentaje >= (examenActual.puntaje_minimo || 70) ? 'badge bg-success' :
            'badge bg-danger';

        // Estadísticas
        document.getElementById('estadisticaCorrectas').textContent = resultados.correctas || 0;
        document.getElementById('estadisticaIncorrectas').textContent = resultados.incorrectas || 0;

        // Mostrar revisión de respuestas si está disponible
        if (resultados.detalles && resultados.detalles.length > 0) {
            mostrarRevisionRespuestas(resultados.detalles);
        }

        // Mostrar modal
        const modal = new bootstrap.Modal(document.getElementById('modalResultados'));
        modal.show();

        // Configurar botón de cerrar para volver a la lista
        modal._element.addEventListener('hidden.bs.modal', function() {
            showExamenSection('A');
        });
    }

    function mostrarRevisionRespuestas(detalles) {
        const container = document.getElementById('revisionRespuestas');
        let html = '';

        detalles.forEach((detalle, index) => {
            const pregunta = preguntasExamen.find(p => p.id === detalle.pregunta_id);
            if (!pregunta) return;

            const esCorrecta = detalle.es_correcta;
            const claseColor = esCorrecta ? 'border-success' : 'border-danger';
            const icono = esCorrecta ? 'fa-check text-success' : 'fa-times text-danger';

            html += `
            <div class="card mb-2 ${claseColor}">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h6>Pregunta ${index + 1}: ${pregunta.texto}</h6>
                        <span>
                            <i class="fas ${icono}"></i>
                            <span class="badge ${esCorrecta ? 'bg-success' : 'bg-danger'} ms-2">
                                ${detalle.puntos_obtenidos || 0}/${pregunta.puntaje || 1} puntos
                            </span>
                        </span>
                    </div>
                    
                    <div class="mt-2">
                        <strong>Tu respuesta:</strong> ${formatearRespuesta(detalle.respuesta_usuario, pregunta.tipo)}
                    </div>
                    
                    ${!esCorrecta && pregunta.tipo !== 'texto_libre' ? `
                        <div class="mt-1">
                            <strong>Respuesta correcta:</strong> ${formatearRespuestaCorrecta(pregunta)}
                        </div>
                    ` : ''}
                    
                    ${pregunta.explicacion ? `
                        <div class="mt-2 alert alert-info">
                            <strong><i class="fas fa-lightbulb"></i> Explicación:</strong> ${pregunta.explicacion}
                        </div>
                    ` : ''}
                </div>
            </div>
        `;
        });

        container.innerHTML = html;
    }

    function formatearRespuesta(respuesta, tipo) {
        if (!respuesta) return '<span class="text-muted">No respondida</span>';

        switch (tipo) {
            case 'opcion_unica':
            case 'verdadero_falso':
                return `<span class="badge bg-primary">${respuesta}</span>`;

            case 'opcion_multiple':
                const opciones = respuesta.split(',');
                return opciones.map(op => `<span class="badge bg-primary me-1">${op}</span>`).join('');

            case 'texto_libre':
                return `<em>"${respuesta}"</em>`;

            default:
                return respuesta;
        }
    }

    function formatearRespuestaCorrecta(pregunta) {
        if (pregunta.tipo === 'opcion_unica') {
            const correcta = pregunta.opciones.find(op => op.correcta);
            return correcta ? `<span class="badge bg-success">${correcta.texto}</span>` : '';
        } else if (pregunta.tipo === 'opcion_multiple') {
            const correctas = pregunta.opciones.filter(op => op.correcta);
            return correctas.map(op => `<span class="badge bg-success me-1">${op.texto}</span>`).join('');
        } else if (pregunta.tipo === 'verdadero_falso') {
            return `<span class="badge bg-success">${pregunta.opciones[0].correcta ? 'Verdadero' : 'Falso'}</span>`;
        }

        return '';
    }

    function descargarCertificado() {
        // Implementar descarga de certificado
        alert('Funcionalidad de certificado en desarrollo');
    }

    function mostrarConfirmacion(titulo, mensaje, callback) {
        document.getElementById('modalConfirmacionCuerpo').innerHTML = `
        <h5>${titulo}</h5>
        <p>${mensaje}</p>
    `;

        const btnConfirmar = document.getElementById('btnConfirmarAccion');
        btnConfirmar.onclick = function() {
            if (callback) callback();
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalConfirmacion'));
            modal.hide();
        };

        const modal = new bootstrap.Modal(document.getElementById('modalConfirmacion'));
        modal.show();
    }

    function mostrarAlertaRespuesta(mensaje, tipo = 'info') {
        const alertaDiv = document.getElementById('alertaRespuesta');
        alertaDiv.innerHTML = `
        <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    }

    function resetearExamen() {
        examenActual = null;
        preguntasExamen = [];
        respuestasUsuario = {};
        tiempoRestante = 0;
        preguntaActualIndex = 0;
        intentoActualId = null;

        if (timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
        }
    }

    function volverAListaDesdeRespuesta() {
        if (Object.values(respuestasUsuario).some(r => r.respondida)) {
            mostrarConfirmacion(
                '¿Salir del examen?',
                'Tienes respuestas sin guardar. Si sales ahora, perderás tu progreso.',
                () => {
                    if (timerInterval) clearInterval(timerInterval);
                    showExamenSection('A');
                }
            );
        } else {
            if (timerInterval) clearInterval(timerInterval);
            showExamenSection('A');
        }
    }

    function getTipoPreguntaTexto(tipo) {
        const tipos = {
            'opcion_unica': 'Selección única',
            'opcion_multiple': 'Selección múltiple',
            'verdadero_falso': 'Verdadero/Falso',
            'texto_libre': 'Texto libre',
            'emparejamiento': 'Emparejamiento'
        };

        return tipos[tipo] || tipo;
    }

    // ============================================
    // VARIABLES PARA LA SECCIÓN DE RESPUESTAS
    // ============================================
    let examenRespuestas = null;
    let intentosExamen = [];
    let intentosFiltrados = [];
    let examenRespuestasId = null;

    // ============================================
    // FUNCIONES PARA VER RESPUESTAS
    // ============================================
    function verRespuestasExamen(id) {
        console.log('Ver respuestas del examen ID:', id);

        // Mostrar carga
        showExamenSection('E');
        document.getElementById('tablaIntentos').innerHTML = `
        <tr>
            <td colspan="9" class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <p class="mt-2">Cargando respuestas...</p>
            </td>
        </tr>
    `;

        // Resetear variables
        examenRespuestasId = id;
        examenRespuestas = null;
        intentosExamen = [];
        intentosFiltrados = [];

        // Cargar datos del examen y sus intentos
        cargarExamenYIntentos(id);
    }

    async function cargarExamenYIntentos(examenId) {
        try {
            // Cargar datos del examen
            const responseExamen = await fetch(`${API_BASE}/examenes/${examenId}`);

            if (!responseExamen.ok) {
                throw new Error(`Error HTTP: ${responseExamen.status}`);
            }

            const resultadoExamen = await responseExamen.json();

            if (!resultadoExamen.success) {
                throw new Error(resultadoExamen.message || 'Error al cargar el examen');
            }

            examenRespuestas = resultadoExamen.data;

            // Configurar interfaz
            document.getElementById('examen-respuestas-titulo').textContent = examenRespuestas.titulo;
            document.getElementById('examen-respuestas-total').textContent = `ID: ${examenRespuestas.id}`;

            // Cargar intentos del examen (todos los intentos, no solo del usuario actual)
            // Necesitarás ajustar tu API para permitir a administradores ver todos los intentos
            const responseIntentos = await fetch(`${API_BASE}/examenes/${examenId}/intentos/todos`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content')
                }
            });

            if (!responseIntentos.ok) {
                console.warn('No se pudieron cargar todos los intentos, cargando solo los del usuario actual');
                // Si falla, cargar solo los intentos del usuario actual
                await cargarIntentosUsuario(examenId);
            } else {
                const resultadoIntentos = await responseIntentos.json();

                if (resultadoIntentos.success) {
                    intentosExamen = (resultadoIntentos.data || []).map(i => {
                        const porcentaje = (typeof i.porcentaje === 'number') ? i.porcentaje :
                            (i.puntaje_maximo > 0 ? Math.round(((i.puntaje_obtenido || 0) / i
                                .puntaje_maximo) * 100) : 0);
                        return Object.assign({}, i, {
                            porcentaje
                        });
                    });
                    intentosFiltrados = [...intentosExamen];
                    console.log('Intentos cargados (con porcentaje calculado):', intentosExamen);
                    mostrarIntentosEnTabla();
                    actualizarEstadisticasIntentos();
                } else {
                    throw new Error(resultadoIntentos.message || 'Error al cargar intentos');
                }
            }

        } catch (error) {
            console.error('Error cargando respuestas:', error);
            mostrarAlertaRespuestas('Error al cargar las respuestas: ' + error.message, 'danger');
        }
    }

    async function cargarIntentosUsuario(examenId) {
        try {
            // Cargar solo los intentos del usuario actual (como fallback)
            const response = await fetch(`${API_BASE}/examenes/${examenId}/intentos`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content')
                }
            });

            if (response.ok) {
                const resultado = await response.json();
                if (resultado.success) {
                    intentosExamen = (resultado.data || []).map(i => {
                        const porcentaje = (typeof i.porcentaje === 'number') ? i.porcentaje :
                            (i.puntaje_maximo > 0 ? Math.round(((i.puntaje_obtenido || 0) / i
                                .puntaje_maximo) * 100) : 0);
                        return Object.assign({}, i, {
                            porcentaje
                        });
                    });
                    intentosFiltrados = [...intentosExamen];
                    console.log('Intentos usuario cargados (con porcentaje calculado):', intentosExamen);
                    mostrarIntentosEnTabla();
                    actualizarEstadisticasIntentos();
                }
            }
        } catch (error) {
            console.error('Error cargando intentos del usuario:', error);
            mostrarAlertaRespuestas('Solo se pueden ver los intentos propios', 'warning');
        }
    }

    function mostrarIntentosEnTabla() {
        const tabla = document.getElementById('tablaIntentos');

        if (intentosFiltrados.length === 0) {
            tabla.innerHTML = `
        <tr>
            <td colspan="10" class="text-center text-muted">
                <i class="fas fa-inbox"></i>
                No hay intentos registrados para este examen.
            </td>
        </tr>
        `;
            return;
        }

        let html = '';

        intentosFiltrados.forEach(intento => {
            const estadoClass = getEstadoIntentoClass(intento.estado);
            const resultadoClass = intento.aprobado ? 'bg-success' : 'bg-danger';
            const resultadoTexto = intento.aprobado ? 'Aprobado' : 'Reprobado';
            const tiempoFormateado = formatTiempo(intento.tiempo_utilizado);
            const pendienteRevision = intento.estado === 'pendiente_revision';

            const usuarioNombre = intento.usuario ?
                (intento.usuario.nombre || intento.usuario.name || intento.usuario.email ||
                    `Usuario ${intento.usuario_id}`) :
                `Usuario ${intento.usuario_id}`;

            html += `
        <tr>
            <td>${usuarioNombre}</td>
            <td>${intento.intento_numero || 1}</td>
            <td>${formatFecha(intento.created_at)}</td>
            <td><span class="badge ${estadoClass}">${intento.estado}</span></td>
            <td>${intento.puntaje_obtenido || 0} / ${intento.puntaje_maximo || 100}</td>
            <td>${intento.porcentaje || 0}%</td>
            <td><span class="badge ${resultadoClass}">${resultadoTexto}</span></td>
            <td>${tiempoFormateado}</td>
            <td>
                ${pendienteRevision ? `
                    <span class="badge bg-warning text-dark">
                        <i class="fas fa-clock"></i> Pendiente revisión
                    </span>
                ` : `
                    <span class="badge bg-success">
                        <i class="fas fa-check"></i> Calificado
                    </span>
                `}
            </td>
            <td>
                @can('eliminar examenes')
                    
              
                ${pendienteRevision ? `
                    <button class="btn btn-sm btn-warning me-1"
                            onclick="calificarRespuestasTextoLibre(${intento.id})"
                            title="Calificar texto libre">
                        <i class="fas fa-pen-to-square"></i> Calificar
                    </button>
                ` : ''}  @endcan
                <button class="btn btn-sm btn-outline-primary"
                        onclick="verDetalleIntento(${intento.id})"
                        title="Ver detalles">
                    <i class="fas fa-eye"></i>
                </button>
            </td>
        </tr>
        `;
        });

        tabla.innerHTML = html;
    }

    function getEstadoIntentoClass(estado) {
        const clases = {
            'completado': 'bg-success',
            'en_progreso': 'bg-warning',
            'abandonado': 'bg-secondary',
            'expirado': 'bg-danger'
        };
        return clases[estado] || 'bg-secondary';
    }

    function formatTiempo(segundos) {
        if (!segundos) return '00:00';

        const horas = Math.floor(segundos / 3600);
        const minutos = Math.floor((segundos % 3600) / 60);
        const segs = segundos % 60;

        if (horas > 0) {
            return `${horas}:${minutos.toString().padStart(2, '0')}:${segs.toString().padStart(2, '0')}`;
        }

        return `${minutos}:${segs.toString().padStart(2, '0')}`;
    }

    function actualizarEstadisticasIntentos() {
        const total = intentosExamen.length;
        const aprobados = intentosExamen.filter(i => i.aprobado).length;
        const promedio = total > 0 ?
            Math.round(intentosExamen.reduce((sum, i) => sum + (i.porcentaje || 0), 0) / total) : 0;
        const mejor = total > 0 ? Math.max(...intentosExamen.map(i => i.porcentaje || 0)) : 0;

        document.getElementById('estadistica-intentos').textContent = total;
        document.getElementById('estadistica-aprobados').textContent = aprobados;
        document.getElementById('estadistica-promedio').textContent = promedio + '%';
        document.getElementById('estadistica-mejor').textContent = mejor + '%';
    }

    function filtrarIntentos() {
        const estado = document.getElementById('filtroEstadoIntento').value;
        const resultado = document.getElementById('filtroAprobado').value;
        const orden = document.getElementById('ordenarPor').value;
        const busqueda = document.getElementById('buscarUsuario').value.toLowerCase();

        intentosFiltrados = intentosExamen.filter(intento => {
            // Filtrar por estado
            if (estado && intento.estado !== estado) return false;

            // Filtrar por resultado (aprobado/reprobado)
            if (resultado === 'aprobado' && !intento.aprobado) return false;
            if (resultado === 'reprobado' && intento.aprobado) return false;

            // Filtrar por búsqueda de usuario
            if (busqueda) {
                const usuarioNombre = intento.usuario ?
                    (intento.usuario.nombre || intento.usuario.email || '').toLowerCase() :
                    '';
                if (!usuarioNombre.includes(busqueda)) return false;
            }

            return true;
        });

        // Ordenar
        intentosFiltrados.sort((a, b) => {
            switch (orden) {
                case 'fecha_desc':
                    return new Date(b.created_at) - new Date(a.created_at);
                case 'fecha_asc':
                    return new Date(a.created_at) - new Date(b.created_at);
                case 'puntaje_desc':
                    return (b.porcentaje || 0) - (a.porcentaje || 0);
                case 'puntaje_asc':
                    return (a.porcentaje || 0) - (b.porcentaje || 0);
                default:
                    return 0;
            }
        });

        mostrarIntentosEnTabla();
    }

    async function verDetalleIntento(intentoId) {
        try {
            const response = await fetch(`${API_BASE}/intentos/${intentoId}`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content')
                }
            });

            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }

            const resultado = await response.json();

            if (!resultado.success) {
                throw new Error(resultado.message || 'Error al cargar el intento');
            }

            const intento = resultado.data;
            mostrarModalDetalleIntento(intento);

        } catch (error) {
            console.error('Error cargando detalle del intento:', error);
            mostrarAlertaRespuestas('Error al cargar el detalle: ' + error.message, 'danger');
        }
    }

    function mostrarModalDetalleIntento(intento) {
        // Información básica

        // Mostrar nombre del examen y usuario en la cabecera del modal
        let examenTitulo = '';
        if (intento.examen && intento.examen.titulo) {
            examenTitulo = intento.examen.titulo;
        } else if (typeof examenRespuestas === 'object' && examenRespuestas && examenRespuestas.titulo) {
            examenTitulo = examenRespuestas.titulo;
        }
        document.getElementById('detalle-examen-titulo').textContent = examenTitulo;

        const usuarioNombre = intento.usuario ?
            (intento.usuario.name || intento.usuario.nombre || intento.usuario.email ||
                `Usuario ${intento.usuario_id}`) :
            `Usuario ${intento.usuario_id}`;
        document.getElementById('detalle-usuario-nombre').textContent = usuarioNombre;
        document.getElementById('detalle-usuario').textContent = usuarioNombre;
        document.getElementById('detalle-intento').textContent = intento.intento_numero || 1;
        document.getElementById('detalle-fecha').textContent = formatFecha(intento.created_at);
        document.getElementById('detalle-puntaje').textContent =
            `${intento.puntaje_obtenido || 0} / ${intento.puntaje_maximo || 100}`;
        document.getElementById('detalle-porcentaje').textContent = `${intento.porcentaje || 0}%`;

        const resultadoBadge = document.getElementById('detalle-resultado-badge');
        resultadoBadge.textContent = intento.aprobado ? 'Aprobado' : 'Reprobado';
        resultadoBadge.className = intento.aprobado ? 'badge bg-success' : 'badge bg-danger';

        // Mostrar respuestas
        const accordion = document.getElementById('accordionRespuestas');
        accordion.innerHTML = '';
        const respuestas = intento.respuestas_usuario || intento.respuestasUsuario || [];

        let correctas = 0;
        let incorrectas = 0;
        let puntosTotales = 0;

        respuestas.forEach((respuesta, index) => {
            const pregunta = respuesta.pregunta;
            if (!pregunta) return;

            const esCorrecta = respuesta.correcta;
            if (esCorrecta) {
                correctas++;
                puntosTotales += respuesta.puntaje_obtenido || 0;
            } else {
                incorrectas++;
            }


            const accordionItem = document.createElement('div');
            accordionItem.className = 'accordion-item';
            accordionItem.innerHTML = `
                <h2 class="accordion-header" id="heading${index}">
                    <button class="accordion-button ${!esCorrecta ? 'bg-light-warning' : ''}" 
                            type="button" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#collapse${index}" 
                            aria-expanded="true" 
                            aria-controls="collapse${index}">
                        <div class="d-flex justify-content-between w-100">
                            <span>
                                Pregunta ${index + 1}: ${pregunta.texto.substring(0, 50)}${pregunta.texto.length > 50 ? '...' : ''}
                            </span>
                            <span>
                                ${esCorrecta ? 
                                    '<span class="badge bg-success"><i class="fas fa-check"></i> Correcta</span>' : 
                                    '<span class="badge bg-danger"><i class="fas fa-times"></i> Incorrecta</span>'
                                }
                                <span class="badge bg-info ms-2">${respuesta.puntaje_obtenido || 0}/${pregunta.puntaje || 1} pts</span>
                            </span>
                        </div>
                    </button>
                </h2>
                <div id="collapse${index}" 
                     class="accordion-collapse collapse ${index === 0 ? 'show' : ''}" 
                     aria-labelledby="heading${index}" 
                     data-bs-parent="#accordionRespuestas">
                    <div class="accordion-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h6>${pregunta.texto}</h6>
                                <p class="text-muted">Tipo: ${getTipoPreguntaTexto(pregunta.tipo)}</p>
                                
                                <div class="mt-3">
                                    <strong>Respuesta del usuario:</strong>
                                    <div class="alert ${esCorrecta ? 'alert-success' : 'alert-danger'} mt-2">
                                        ${formatearRespuestaParaModal(respuesta, pregunta.tipo)}
                                    </div>
                                </div>
                                
                                ${!esCorrecta && pregunta.tipo !== 'texto_libre' && pregunta.opciones ? `
                                    <div class="mt-3">
                                        <strong>Respuesta correcta:</strong>
                                        <div class="alert alert-success mt-2">
                                            ${formatearRespuestaCorrectaParaModal(pregunta)}
                                        </div>
                                    </div>
                                ` : ''}
                                
                                ${pregunta.explicacion ? `
                                    <div class="mt-3">
                                        <strong>Explicación:</strong>
                                        <div class="alert alert-info mt-2">
                                            ${pregunta.explicacion}
                                        </div>
                                    </div>
                                ` : ''}
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Detalles</h6>
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Estado:</span>
                                                <span class="badge ${esCorrecta ? 'bg-success' : 'bg-danger'}">
                                                    ${esCorrecta ? 'Correcta' : 'Incorrecta'}
                                                </span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Puntos:</span>
                                                <span>${respuesta.puntaje_obtenido || 0}/${pregunta.puntaje || 1}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Tiempo:</span>
                                                <span>${formatTiempo(respuesta.tiempo_respuesta || 0)}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            accordion.appendChild(accordionItem);
        });



        // Actualizar resumen
        document.getElementById('resumen-correctas').textContent = correctas;
        document.getElementById('resumen-incorrectas').textContent = incorrectas;
        document.getElementById('resumen-puntos').textContent = puntosTotales;

        // Mostrar modal
        const modal = new bootstrap.Modal(document.getElementById('modalRespuestasDetalle'));
        modal.show();
    }

    function formatearRespuestaParaModal(respuesta, tipo) {
        if (!respuesta) return '<span class="text-muted">No respondida</span>';

        switch (tipo) {
            case 'opcion_unica':
                // Primero intentar obtener de la relación opcion
                if (respuesta.opcion && respuesta.opcion.texto) {
                    return respuesta.opcion.texto;
                }
                // Si no hay relación, buscar en respuesta_texto
                if (respuesta.respuesta_texto) {
                    return respuesta.respuesta_texto;
                }
                // Si está en respuesta_json, intentar parsear
                if (respuesta.respuesta_json) {
                    try {
                        const parsed = typeof respuesta.respuesta_json === 'string' ?
                            JSON.parse(respuesta.respuesta_json) : respuesta.respuesta_json;
                        if (typeof parsed === 'string') {
                            return parsed;
                        }
                        if (typeof parsed === 'number') {
                            // Si es un ID numérico, buscar la opción correspondiente
                            if (respuesta.pregunta && respuesta.pregunta.opciones) {
                                const opcion = respuesta.pregunta.opciones.find(op => op.id == parsed);
                                return opcion ? opcion.texto : `Opción ${parsed}`;
                            }
                            return `Opción ${parsed}`;
                        }
                    } catch (e) {
                        return String(respuesta.respuesta_json);
                    }
                }
                return 'No respondida';

            case 'opcion_multiple':
                let opcionesSeleccionadas = [];

                // Intentar obtener de respuesta_json
                if (respuesta.respuesta_json) {
                    try {
                        const parsed = typeof respuesta.respuesta_json === 'string' ?
                            JSON.parse(respuesta.respuesta_json) : respuesta.respuesta_json;

                        if (Array.isArray(parsed)) {
                            // parsed contiene IDs de opciones
                            if (respuesta.pregunta && respuesta.pregunta.opciones) {
                                opcionesSeleccionadas = parsed.map(id => {
                                    const opcion = respuesta.pregunta.opciones.find(op => op.id == id);
                                    return opcion ? opcion.texto : `Opción ${id}`;
                                });
                            } else {
                                opcionesSeleccionadas = parsed.map(id => `Opción ${id}`);
                            }
                        }
                    } catch (e) {
                        // Si no se puede parsear, mostrar como texto
                        return String(respuesta.respuesta_json);
                    }
                }

                return opcionesSeleccionadas.length > 0 ?
                    opcionesSeleccionadas.join(', ') :
                    (respuesta.respuesta_texto || 'No respondida');

            case 'texto_libre':
            case 'texto_largo':
                return respuesta.respuesta_texto || 'No respondida';

            case 'verdadero_falso':
                // Para verdadero/falso, buscar en opciones o respuesta_texto
                if (respuesta.opcion && respuesta.opcion.texto) {
                    return respuesta.opcion.texto;
                }
                if (respuesta.respuesta_texto) {
                    return respuesta.respuesta_texto;
                }
                // Intentar parsear respuesta_json
                if (respuesta.respuesta_json) {
                    try {
                        const parsed = typeof respuesta.respuesta_json === 'string' ?
                            JSON.parse(respuesta.respuesta_json) : respuesta.respuesta_json;
                        if (typeof parsed === 'string') {
                            return parsed;
                        }
                        if (typeof parsed === 'number' && respuesta.pregunta && respuesta.pregunta.opciones) {
                            const opcion = respuesta.pregunta.opciones.find(op => op.id == parsed);
                            return opcion ? opcion.texto : `Opción ${parsed}`;
                        }
                    } catch (e) {
                        return String(respuesta.respuesta_json);
                    }
                }
                return 'No respondida';

            default:
                return respuesta.respuesta_texto ||
                    (respuesta.respuesta_json ? String(respuesta.respuesta_json) : 'No respondida');
        }
    }

    function formatearRespuestaCorrectaParaModal(pregunta) {
        if (pregunta.tipo === 'opcion_unica') {
            const correcta = pregunta.opciones.find(op => op.correcta);
            return correcta ? correcta.texto : 'No definida';
        } else if (pregunta.tipo === 'opcion_multiple') {
            const correctas = pregunta.opciones.filter(op => op.correcta);
            return correctas.map(op => op.texto).join(', ');
        } else if (pregunta.tipo === 'verdadero_falso') {
            const correcta = pregunta.opciones.find(op => op.correcta);
            return correcta ? correcta.texto : 'No definida';
        }

        return 'No aplica';
    }

    function exportarDatos(formato) {
        if (intentosFiltrados.length === 0) {
            mostrarAlertaRespuestas('No hay datos para exportar', 'warning');
            return;
        }

        let contenido = '';
        const fecha = new Date().toISOString().split('T')[0];

        if (formato === 'csv') {
            // Encabezados CSV
            contenido = "Usuario,Intento,Fecha,Estado,Puntaje,Porcentaje,Resultado,Tiempo\n";

            intentosFiltrados.forEach(intento => {
                const usuarioNombre = intento.usuario ?
                    (intento.usuario.nombre || intento.usuario.email || `Usuario ${intento.usuario_id}`) :
                    `Usuario ${intento.usuario_id}`;

                contenido += `"${usuarioNombre}",`;
                contenido += `${intento.intento_numero || 1},`;
                contenido += `"${formatFecha(intento.created_at)}",`;
                contenido += `${intento.estado},`;
                contenido += `${intento.puntaje_obtenido || 0}/${intento.puntaje_maximo || 100},`;
                contenido += `${intento.porcentaje || 0}%,`;
                contenido += `${intento.aprobado ? 'Aprobado' : 'Reprobado'},`;
                contenido += `"${formatTiempo(intento.tiempo_utilizado)}"\n`;
            });

            descargarArchivo(`respuestas_examen_${examenRespuestasId}_${fecha}.csv`, contenido, 'text/csv');

        } else if (formato === 'excel') {
            // Para Excel, creamos HTML table
            contenido = `
            <html>
            <head>
                <meta charset="UTF-8">
                <style>
                    table { border-collapse: collapse; width: 100%; }
                    th, td { border: 1px solid black; padding: 8px; text-align: left; }
                    th { background-color: #f2f2f2; }
                </style>
            </head>
            <body>
                <h2>Respuestas del Examen: ${examenRespuestas?.titulo || ''}</h2>
                <h3>Fecha de exportación: ${new Date().toLocaleDateString()}</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Intento</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Puntaje</th>
                            <th>Porcentaje</th>
                            <th>Resultado</th>
                            <th>Tiempo</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

            intentosFiltrados.forEach(intento => {
                const usuarioNombre = intento.usuario ?
                    (intento.usuario.nombre || intento.usuario.email || `Usuario ${intento.usuario_id}`) :
                    `Usuario ${intento.usuario_id}`;

                contenido += `
                <tr>
                    <td>${usuarioNombre}</td>
                    <td>${intento.intento_numero || 1}</td>
                    <td>${formatFecha(intento.created_at)}</td>
                    <td>${intento.estado}</td>
                    <td>${intento.puntaje_obtenido || 0}/${intento.puntaje_maximo || 100}</td>
                    <td>${intento.porcentaje || 0}%</td>
                    <td>${intento.aprobado ? 'Aprobado' : 'Reprobado'}</td>
                    <td>${formatTiempo(intento.tiempo_utilizado)}</td>
                </tr>
            `;
            });

            contenido += `
                    </tbody>
                </table>
            </body>
            </html>
        `;

            descargarArchivo(`respuestas_examen_${examenRespuestasId}_${fecha}.xls`, contenido,
                'application/vnd.ms-excel');
        }
    }

    function descargarArchivo(nombre, contenido, tipo) {
        const blob = new Blob([contenido], {
            type: tipo
        });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = nombre;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    }

    function generarReporte() {
        if (intentosExamen.length === 0) {
            mostrarAlertaRespuestas('No hay datos para generar reporte', 'warning');
            return;
        }

        // Preparar datos para gráficos
        prepararGraficos();

        // Mostrar modal de estadísticas
        const modal = new bootstrap.Modal(document.getElementById('modalEstadisticas'));
        modal.show();
    }

    let charts = {
        puntajes: null,
        aprobacion: null
    };

    function prepararGraficos() {
        if (intentosExamen.length === 0) {
            mostrarAlertaRespuestas('No hay datos para generar reporte', 'warning');
            return;
        }

        // Destruir gráficos anteriores si existen

        // ===== SOLUCIÓN ROBUSTA: Destruir TODOS los gráficos de Chart.js =====
        try {
            // Método 1: Destruir usando nuestras referencias
            if (charts.puntajes) {
                charts.puntajes.destroy();
                charts.puntajes = null;
            }
            if (charts.aprobacion) {
                charts.aprobacion.destroy();
                charts.aprobacion = null;
            }

            // Método 2: Destruir usando el registro interno de Chart.js
            if (typeof Chart !== 'undefined') {
                // Chart.js v3 usa Chart.instances
                if (Chart.instances) {
                    Object.values(Chart.instances).forEach(instance => {
                        try {
                            instance.destroy();
                        } catch (e) {}
                    });
                }

                // Chart.js v4 usa diferentes métodos de registro
                // Intentar acceder al registro interno
                if (Chart.registry && Chart.registry.instances) {
                    Object.values(Chart.registry.instances).forEach(instance => {
                        try {
                            instance.destroy();
                        } catch (e) {}
                    });
                }
            }
        } catch (e) {
            console.warn('Error al destruir gráficos:', e);
        }

        // ===== Limpiar los canvas completamente =====
        const canvasPuntajes = document.getElementById('graficoPuntajes');
        const canvasAprobacion = document.getElementById('graficoAprobacion');

        if (canvasPuntajes) {
            // Obtener contexto y limpiar
            const ctx = canvasPuntajes.getContext('2d');
            ctx.clearRect(0, 0, canvasPuntajes.width, canvasPuntajes.height);

            // Resetear transformaciones
            ctx.setTransform(1, 0, 0, 1, 0, 0);
        }

        if (canvasAprobacion) {
            const ctx = canvasAprobacion.getContext('2d');
            ctx.clearRect(0, 0, canvasAprobacion.width, canvasAprobacion.height);
            ctx.setTransform(1, 0, 0, 1, 0, 0);
        }
        // Datos para gráfico de distribución de puntajes
        const puntajes = intentosExamen.map(i => i.porcentaje || 0);

        // Crear rangos
        const rangos = [{
                label: '0-20%',
                min: 0,
                max: 20,
                count: 0
            },
            {
                label: '21-40%',
                min: 21,
                max: 40,
                count: 0
            },
            {
                label: '41-60%',
                min: 41,
                max: 60,
                count: 0
            },
            {
                label: '61-80%',
                min: 61,
                max: 80,
                count: 0
            },
            {
                label: '81-100%',
                min: 81,
                max: 100,
                count: 0
            }
        ];

        puntajes.forEach(puntaje => {
            for (const rango of rangos) {
                if (puntaje >= rango.min && puntaje <= rango.max) {
                    rango.count++;
                    break;
                }
            }
        });

        // Gráfico de distribución de puntajes
        const ctxPuntajes = document.getElementById('graficoPuntajes').getContext('2d');
        new Chart(ctxPuntajes, {
            type: 'bar',
            data: {
                labels: rangos.map(r => r.label),
                datasets: [{
                    label: 'Número de intentos',
                    data: rangos.map(r => r.count),
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Gráfico de tasa de aprobación
        const aprobados = intentosExamen.filter(i => i.aprobado).length;
        const reprobados = intentosExamen.length - aprobados;

        const ctxAprobacion = document.getElementById('graficoAprobacion').getContext('2d');
        new Chart(ctxAprobacion, {
            type: 'doughnut',
            data: {
                labels: ['Aprobados', 'Reprobados'],
                datasets: [{
                    data: [aprobados, reprobados],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.5)',
                        'rgba(255, 99, 132, 0.5)'
                    ],
                    borderColor: [
                        'rgba(75, 192, 192, 1)',
                        'rgba(255, 99, 132, 1)'
                    ],
                    borderWidth: 1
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

        // Actualizar tabla de rendimiento por pregunta
        actualizarTablaRendimiento();
    }

    async function actualizarTablaRendimiento() {
        try {
            const response = await fetch(`${API_BASE}/examenes/${examenRespuestasId}/preguntas`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content')
                }
            });

            if (response.ok) {
                const resultado = await response.json();
                const preguntas = resultado.data || resultado;

                const tabla = document.getElementById('tablaRendimiento');
                tabla.innerHTML = '';

                preguntas.forEach((pregunta, index) => {
                    // Aquí necesitarías calcular estadísticas por pregunta
                    // Esto requeriría un endpoint adicional o procesamiento complejo
                    const fila = document.createElement('tr');
                    fila.innerHTML = `
                    <td>${index + 1}. ${pregunta.texto.substring(0, 50)}${pregunta.texto.length > 50 ? '...' : ''}</td>
                    <td>${getTipoPreguntaTexto(pregunta.tipo)}</td>
                    <td>${pregunta.puntaje || 1}</td>
                `;
                    tabla.appendChild(fila);
                });
            }
        } catch (error) {
            console.error('Error cargando rendimiento por pregunta:', error);
        }
    }

    function descargarDetalleIntento() {
        const modal = document.getElementById('modalRespuestasDetalle');
        const contenido = modal.querySelector('.modal-body');

        const tituloExamen = document.getElementById('detalle-examen-titulo').textContent || 'examen';
        const nombreUsuario = document.getElementById('detalle-usuario').textContent || 'usuario';
        const fecha = new Date().toISOString().split('T')[0];
        const nombreArchivo = `detalle_${tituloExamen}_${nombreUsuario}_${fecha}.pdf`.replace(/\s+/g, '_');

        const btnDescarga = document.querySelector('#modalRespuestasDetalle .modal-footer .btn-primary');
        const textoOriginal = btnDescarga ? btnDescarga.innerHTML : '';
        if (btnDescarga) {
            btnDescarga.disabled = true;
            btnDescarga.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generando PDF...';
        }

        // 1. Guardar estado original de cada panel y EXPANDIR TODOS
        const paneles = modal.querySelectorAll('.accordion-collapse');
        const estadosOriginales = [];

        paneles.forEach(panel => {
            estadosOriginales.push(panel.classList.contains('show'));
            panel.classList.add('show'); // forzar visible
            panel.style.display = 'block'; // por si Bootstrap lo oculta con display:none
        });

        // También quitar la clase "collapsed" de los botones para coherencia visual
        const botonesAccordion = modal.querySelectorAll('.accordion-button');
        const estadosBotones = [];
        botonesAccordion.forEach(btn => {
            estadosBotones.push(btn.classList.contains('collapsed'));
            btn.classList.remove('collapsed');
        });

        // 2. Construir el div para el PDF con todo expandido
        const divPDF = document.createElement('div');
        divPDF.style.padding = '20px';
        divPDF.style.fontFamily = 'Arial, sans-serif';
        divPDF.style.fontSize = '12px';

        divPDF.innerHTML = `
        <div style="text-align:center; margin-bottom:20px; border-bottom: 2px solid #0d6efd; padding-bottom:10px;">
            <h2 style="color:#0d6efd; margin:0;">Detalle de Respuestas</h2>
            <p style="margin:5px 0; font-size:14px;"><strong>${tituloExamen}</strong></p>
            <p style="margin:5px 0;">Usuario: <strong>${nombreUsuario}</strong></p>
            <p style="color:#666; font-size:11px;">Generado el ${new Date().toLocaleDateString('es-ES')}</p>
        </div>
        ${contenido.innerHTML}
    `;

        const opciones = {
            margin: [10, 10, 10, 10],
            filename: nombreArchivo,
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 2,
                useCORS: true,
                scrollY: 0
            },
            jsPDF: {
                unit: 'mm',
                format: 'a4',
                orientation: 'portrait'
            }
        };

        html2pdf()
            .set(opciones)
            .from(divPDF)
            .save()
            .then(() => {
                // 3. Restaurar estado original del accordion
                paneles.forEach((panel, i) => {
                    if (!estadosOriginales[i]) {
                        panel.classList.remove('show');
                        panel.style.display = '';
                    }
                });
                botonesAccordion.forEach((btn, i) => {
                    if (estadosBotones[i]) {
                        btn.classList.add('collapsed');
                    }
                });

                if (btnDescarga) {
                    btnDescarga.disabled = false;
                    btnDescarga.innerHTML = textoOriginal;
                }
            })
            .catch(error => {
                console.error('Error generando PDF:', error);

                // Restaurar aunque haya error
                paneles.forEach((panel, i) => {
                    if (!estadosOriginales[i]) {
                        panel.classList.remove('show');
                        panel.style.display = '';
                    }
                });
                botonesAccordion.forEach((btn, i) => {
                    if (estadosBotones[i]) btn.classList.add('collapsed');
                });

                if (btnDescarga) {
                    btnDescarga.disabled = false;
                    btnDescarga.innerHTML = textoOriginal;
                }
                alert('Error al generar el PDF. Intenta de nuevo.');
            });
    }

    function imprimirEstadisticas() {
        window.print();
    }

    function volverAListaDesdeRespuestas() {
        showExamenSection('A');
    }

    function mostrarAlertaRespuestas(mensaje, tipo = 'info') {
        const alertaDiv = document.getElementById('alertaRespuestas');
        alertaDiv.innerHTML = `
        <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    }

    // Actualizar la función showExamenSection para incluir la sección E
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

            // Cargar datos según la sección
            if (section === 'A') {
                cargarExamenes();
            } else if (section === 'B') {
                inicializarFormularioExamen();
            } else if (section === 'C') {
                document.getElementById('alertaEdicion').innerHTML = '';
            } else if (section === 'D') {
                document.getElementById('alertaRespuesta').innerHTML = '';
            } else if (section === 'E') {
                document.getElementById('alertaRespuestas').innerHTML = '';
            }
        }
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

    /* Estilos específicos para edición */
    .section-c .pregunta-card {
        border-left: 4px solid #6f42c1;
    }

    #preguntas-container-edicion .opciones-container {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 5px;
        padding: 15px;
    }

    /* Responsive para formularios de edición */
    @media (max-width: 768px) {
        .section-c .card-body .row>div {
            margin-bottom: 1rem;
        }
    }
</style>
