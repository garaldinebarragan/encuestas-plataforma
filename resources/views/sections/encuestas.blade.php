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
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label required">Título de la encuesta</label>
                                <input type="text" class="form-control" name="titulo" required maxlength="255">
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
                        <textarea class="form-control" name="descripcion" rows="3" maxlength="500"></textarea>
                        <small class="text-muted">Descripción opcional de la encuesta</small>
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
                                <input type="number" class="form-control" name="limite_respuestas" min="1">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="anonima" id="anonima">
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
    const API_BASE = 'http://localhost/encuestas/public/api';

    // ======== FUNCIONES PRINCIPALES ========

    document.addEventListener('DOMContentLoaded', () => {
        cargarEncuestas();
        cargarEstadisticasEncuestas();
        setupEncuestaForm();
    });

    function showEncuestaSection(section) {
        document.querySelectorAll('.section').forEach(sec => sec.style.display = 'none');
        const target = document.querySelector(`.section-${section.toLowerCase()}`);
        if (target) target.style.display = 'block';

        if (section === 'A') {
            cargarEncuestas();
            cargarEstadisticasEncuestas();
        }
    }

    // ======== CARGAR ENCUESTAS ========

    async function cargarEncuestas() {
        try {
            const response = await fetch(`${API_BASE}/encuestas`);
            const result = await response.json();

            if (result.success) mostrarEncuestas(result.data);
            else throw new Error(result.message);

        } catch (error) {
            console.error('Error cargando encuestas:', error);
            document.getElementById('encuestasBody').innerHTML = `
            <tr><td colspan="10" class="text-center text-danger">
                Error al cargar encuestas: ${error.message}
            </td></tr>`;
        }
    }

    function mostrarEncuestas(encuestas) {
        const tbody = document.getElementById('encuestasBody');
        if (!encuestas?.length) {
            tbody.innerHTML = `<tr><td colspan="10" class="text-center text-muted">
            No hay encuestas registradas
        </td></tr>`;
            return;
        }

        tbody.innerHTML = encuestas.map(e => `
        <tr>
            <td>${e.id}</td>
            <td>${e.titulo}</td>
            <td>${e.descripcion || '-'}</td>
            <td>${getBadgeEstado(e.estado)}</td>
            <td>${formatearFecha(e.fecha_inicio) || '-'}</td>
            <td>${formatearFecha(e.fecha_fin) || '-'}</td>
            <td>${e.anonima ? 'Sí' : 'No'}</td>
            <td>${e.usuario?.nombre || '-'}</td>
            <td>${formatearFecha(e.created_at)}</td>
            <td>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary" onclick="editarEncuesta(${e.id})"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-outline-danger" onclick="eliminarEncuesta(${e.id})"><i class="fas fa-trash"></i></button>
                </div>
            </td>
        </tr>`).join('');
    }

    // ======== ESTADÍSTICAS ========

    async function cargarEstadisticasEncuestas() {
        try {
            const response = await fetch(`${API_BASE}/encuestas-stats`);
            const result = await response.json();
            if (result.success) actualizarEstadisticasEncuestas(result.data);
        } catch (error) {
            console.warn('⚠️ Error cargando estadísticas:', error);
        }
    }

    function actualizarEstadisticasEncuestas(s) {
        if (!s) return;
        document.getElementById('totalEncuestas').textContent = s.total || 0;
        document.getElementById('encuestasActivas').textContent = s.activas || 0;
        document.getElementById('encuestasBorradores').textContent = s.borradores || 0;
        document.getElementById('encuestasInactivas').textContent = s.inactivas || 0;

        document.getElementById('barraActivas').style.width = `${s.porcentaje_activas || 0}%`;
        document.getElementById('barraBorradores').style.width = `${s.porcentaje_borradores || 0}%`;
        document.getElementById('barraInactivas').style.width = `${s.porcentaje_inactivas || 0}%`;

        document.getElementById('porcentajeActivas').textContent = `${s.porcentaje_activas || 0}% del total`;
        document.getElementById('porcentajeBorradores').textContent = `${s.porcentaje_borradores || 0}% del total`;
        document.getElementById('porcentajeInactivas').textContent = `${s.porcentaje_inactivas || 0}% del total`;
    }

    // ======== FORMULARIO ========

    function setupEncuestaForm() {
        const form = document.getElementById('encuestaForm');
        if (form) form.addEventListener('submit', guardarEncuesta);
    }

    async function guardarEncuesta(e) {
        e.preventDefault();
        const formData = new FormData(e.target);

        try {
            const response = await fetch(`${API_BASE}/encuestas`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                alert('✅ Encuesta creada correctamente');
                showEncuestaSection('A');
            } else alert('❌ Error: ' + result.message);

        } catch (error) {
            alert('❌ Error de conexión: ' + error.message);
        }
    }

    // ======== UTILIDADES ========

    function getBadgeEstado(estado) {
        const clases = {
            activa: 'bg-success',
            inactiva: 'bg-danger',
            borrador: 'bg-warning'
        };
        return `<span class="badge ${clases[estado] || 'bg-secondary'}">${estado}</span>`;
    }

    function formatearFecha(fecha) {
        if (!fecha) return null;
        return new Date(fecha).toLocaleDateString('es-MX');
    }

    // ======== CRUD ========

    function editarEncuesta(id) {
        alert('Editar encuesta ' + id);
    }

    async function eliminarEncuesta(id) {
        if (!confirm('¿Estás seguro de eliminar esta encuesta?')) return;

        try {
            const response = await fetch(`${API_BASE}/encuestas/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            const result = await response.json();

            if (result.success) {
                alert('✅ Encuesta eliminada');
                cargarEncuestas();
                cargarEstadisticasEncuestas();
            } else alert('❌ ' + result.message);

        } catch {
            alert('❌ Error de conexión');
        }
    }
</script>