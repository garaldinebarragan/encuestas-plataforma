<div class="container-fluid py-4">
    <!-- Sección A: Lista de Encuestas (visible por defecto) -->
    <div class="section section-a active">
        <h3 class="mb-4">📊 Gestión de Encuestas</h3>

        <!-- ======= Tarjetas de estadísticas ======= -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-secondary">TOTAL ENCUESTAS</h6>
                        <h3 id="totalEncuestas">0</h3>
                        <p class="text-muted mb-0">Encuestas en el sistema</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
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

            <div class="col-md-3">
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

            <div class="col-md-3">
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

        <!-- ======= Tabla de encuestas ======= -->
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Lista de Encuestas</h5>
                <button class="btn btn-primary btn-sm" onclick="showEncuestaSection('B')">
                    <i class="fas fa-plus"></i> Nueva Encuesta
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tablaEncuestas">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Anónima</th>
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

    <!-- Sección B: Formulario de creación -->
    <div class="section section-b" style="display: none;">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0">📝 Crear Nueva Encuesta</h3>
                <button class="btn btn-secondary btn-sm" onclick="showEncuestaSection('A')">
                    <i class="fas fa-arrow-left"></i> Volver a la lista
                </button>
            </div>
            <div class="card-body">
                <form id="encuestaForm">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label required">Título de la encuesta</label>
                                <input type="text" class="form-control" name="titulo" required maxlength="255" placeholder="Ingrese el título de la encuesta">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label required">Estado</label>
                                <select class="form-select" name="estado" required>
                                    <option value="borrador">Borrador</option>
                                    <option value="activa">Activa</option>
                                    <option value="inactiva">Inactiva</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" name="descripcion" rows="3" maxlength="500" placeholder="Descripción opcional de la encuesta"></textarea>
                        <small class="text-muted">Máximo 500 caracteres</small>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Fecha de inicio</label>
                                <input type="date" class="form-control" name="fecha_inicio">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Fecha de fin</label>
                                <input type="date" class="form-control" name="fecha_fin">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Límite de respuestas</label>
                                <input type="number" class="form-control" name="limite_respuestas" min="1" placeholder="Ej: 100">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="anonima" id="anonima" value="1">
                            <label class="form-check-label" for="anonima">Encuesta anónima</label>
                        </div>
                        <small class="text-muted">Las respuestas no estarán asociadas a usuarios específicos</small>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="button" class="btn btn-secondary me-md-2" onclick="showEncuestaSection('A')">
                            <i class="fas fa-arrow-left"></i> Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Encuesta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sección C: Edición -->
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
    // Configuración base
    const API_BASE = 'http://localhost/encuestas/public/api';
    let encuestasData = [];

    // ======== INICIALIZACIÓN ========
    document.addEventListener('DOMContentLoaded', function() {
        cargarEncuestas();
        cargarEstadisticasEncuestas();
        setupEncuestaForm();
    });

    // ======== NAVEGACIÓN ENTRE SECCIONES ========
    function showEncuestaSection(section) {
        // Ocultar todas las secciones
        document.querySelectorAll('.section').forEach(sec => {
            sec.style.display = 'none';
            sec.classList.remove('active');
        });

        // Mostrar la sección seleccionada
        const targetSection = document.querySelector(`.section-${section.toLowerCase()}`);
        if (targetSection) {
            targetSection.style.display = 'block';
            targetSection.classList.add('active');
        }

        // Recargar datos si volvemos a la lista
        if (section === 'A') {
            cargarEncuestas();
            cargarEstadisticasEncuestas();
        }
    }

    // ======== CARGAR Y MOSTRAR ENCUESTAS ========
    async function cargarEncuestas() {
        try {
            const tbody = document.getElementById('encuestasBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <p class="mt-2">Cargando encuestas...</p>
                    </td>
                </tr>
            `;

            const response = await fetch(`${API_BASE}/encuestas`);
            const result = await response.json();

            if (result.success) {
                encuestasData = result.data;
                mostrarEncuestas(encuestasData);
            } else {
                throw new Error(result.message || 'Error al cargar encuestas');
            }

        } catch (error) {
            console.error('Error cargando encuestas:', error);
            document.getElementById('encuestasBody').innerHTML = `
                <tr>
                    <td colspan="10" class="text-center text-danger">
                        <i class="fas fa-exclamation-triangle"></i> Error al cargar encuestas: ${error.message}
                    </td>
                </tr>`;
        }
    }

    function mostrarEncuestas(encuestas) {
        const tbody = document.getElementById('encuestasBody');

        if (!encuestas || encuestas.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="text-center text-muted">
                        <i class="fas fa-inbox"></i> No hay encuestas registradas
                    </td>
                </tr>`;
            return;
        }

        tbody.innerHTML = encuestas.map(encuesta => `
            <tr>
                <td>${encuesta.id}</td>
                <td>
                    <strong>${escapeHtml(encuesta.titulo)}</strong>
                </td>
                <td>${encuesta.descripcion ? escapeHtml(encuesta.descripcion) : '-'}</td>
                <td>${getBadgeEstado(encuesta.estado)}</td>
                <td>${formatearFecha(encuesta.fecha_inicio) || '-'}</td>
                <td>${formatearFecha(encuesta.fecha_fin) || '-'}</td>
                <td>
                    <span class="badge ${encuesta.anonima ? 'bg-info' : 'bg-secondary'}">
                        ${encuesta.anonima ? 'Sí' : 'No'}
                    </span>
                </td>
                <td>${encuesta.usuario?.nombre || 'Sistema'}</td>
                <td>${formatearFecha(encuesta.created_at)}</td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editarEncuesta(${encuesta.id})" title="Editar">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="eliminarEncuesta(${encuesta.id})" title="Eliminar">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    // ======== ESTADÍSTICAS ========
    async function cargarEstadisticasEncuestas() {
        try {
            const response = await fetch(`${API_BASE}/encuestas-stats`);
            const result = await response.json();

            if (result.success) {
                actualizarEstadisticasEncuestas(result.data);
            }
        } catch (error) {
            console.warn('Error cargando estadísticas:', error);
        }
    }

    function actualizarEstadisticasEncuestas(stats) {
        if (!stats) return;

        const elementos = {
            totalEncuestas: stats.total || 0,
            encuestasActivas: stats.activas || 0,
            encuestasBorradores: stats.borradores || 0,
            encuestasInactivas: stats.inactivas || 0
        };

        // Actualizar números
        Object.keys(elementos).forEach(id => {
            const element = document.getElementById(id);
            if (element) element.textContent = elementos[id];
        });

        // Actualizar barras de progreso
        const barras = {
            barraActivas: stats.porcentaje_activas || 0,
            barraBorradores: stats.porcentaje_borradores || 0,
            barraInactivas: stats.porcentaje_inactivas || 0
        };

        Object.keys(barras).forEach(id => {
            const barra = document.getElementById(id);
            if (barra) barra.style.width = `${barras[id]}%`;
        });

        // Actualizar textos de porcentaje
        const porcentajes = {
            porcentajeActivas: `${stats.porcentaje_activas || 0}% del total`,
            porcentajeBorradores: `${stats.porcentaje_borradores || 0}% del total`,
            porcentajeInactivas: `${stats.porcentaje_inactivas || 0}% del total`
        };

        Object.keys(porcentajes).forEach(id => {
            const element = document.getElementById(id);
            if (element) element.textContent = porcentajes[id];
        });
    }

    // ======== FORMULARIO DE ENCUESTA ========
    function setupEncuestaForm() {
        const form = document.getElementById('encuestaForm');
        if (form) {
            form.addEventListener('submit', guardarEncuesta);
        }
    }

    async function guardarEncuesta(e) {
        e.preventDefault();

        const form = e.target;
        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.innerHTML;

        // Mostrar estado de carga
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';

        try {
            const formData = new FormData(form);

            // Convertir checkbox a valor booleano
            formData.set('anonima', formData.get('anonima') ? '1' : '0');

            const response = await fetch(`${API_BASE}/encuestas`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                mostrarMensaje('success', '✅ Encuesta creada correctamente');
                form.reset();
                showEncuestaSection('A');
            } else {
                throw new Error(result.message || 'Error al crear la encuesta');
            }

        } catch (error) {
            console.error('Error:', error);
            mostrarMensaje('error', `❌ Error: ${error.message}`);
        } finally {
            // Restaurar botón
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        }
    }

    // ======== CRUD OPERATIONS ========
    async function editarEncuesta(id) {
        try {
            const response = await fetch(`${API_BASE}/encuestas/${id}`);
            const result = await response.json();

            if (result.success) {
                // Implementar lógica de edición aquí
                console.log('Editar encuesta:', result.data);
                mostrarMensaje('info', `Editando encuesta ID: ${id}`);
                // showEncuestaSection('C');
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            mostrarMensaje('error', `❌ Error al cargar encuesta: ${error.message}`);
        }
    }

    async function eliminarEncuesta(id) {
        if (!confirm('¿Estás seguro de que deseas eliminar esta encuesta?\nEsta acción no se puede deshacer.')) {
            return;
        }

        try {
            const response = await fetch(`${API_BASE}/encuestas/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            });

            const result = await response.json();

            if (result.success) {
                mostrarMensaje('success', '✅ Encuesta eliminada correctamente');
                cargarEncuestas();
                cargarEstadisticasEncuestas();
            } else {
                throw new Error(result.message);
            }

        } catch (error) {
            mostrarMensaje('error', `❌ Error al eliminar: ${error.message}`);
        }
    }

    // ======== UTILIDADES ========
    function getBadgeEstado(estado) {
        const clases = {
            activa: 'bg-success',
            inactiva: 'bg-danger',
            borrador: 'bg-warning text-dark'
        };
        const texto = estado.charAt(0).toUpperCase() + estado.slice(1);
        return `<span class="badge ${clases[estado] || 'bg-secondary'}">${texto}</span>`;
    }

    function formatearFecha(fecha) {
        if (!fecha) return null;
        try {
            return new Date(fecha).toLocaleDateString('es-ES');
        } catch {
            return fecha;
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function mostrarMensaje(tipo, mensaje) {
        // Crear notificación simple
        const alertClass = tipo === 'success' ? 'alert-success' :
            tipo === 'error' ? 'alert-danger' : 'alert-info';

        const alertDiv = document.createElement('div');
        alertDiv.className = `alert ${alertClass} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Insertar al inicio del contenedor principal
        const container = document.querySelector('.container-fluid');
        container.insertBefore(alertDiv, container.firstChild);

        // Auto-eliminar después de 5 segundos
        setTimeout(() => {
            if (alertDiv.parentElement) {
                alertDiv.remove();
            }
        }, 5000);
    }

    // Manejar errores globales
    window.addEventListener('error', function(e) {
        console.error('Error global:', e.error);
    });
    cargarEncuestas();
    cargarEstadisticasEncuestas();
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
</style>