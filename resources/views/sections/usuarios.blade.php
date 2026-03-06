<style>
    .section {
        display: none;
    }

    .section.active {
        display: block !important;
    }
</style>

<div class="container-fluid py-4" id="section-usuarios">
    <!-- Sección A: Lista de Usuarios (visible por defecto) -->
    <div class="section section-a active">
        <h3 class="mb-4">Gestión de Usuarios</h3>

        <!-- ======= Tarjetas de estadísticas ======= -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-secondary">TOTAL USUARIOS</h6>
                        <h3 id="totalUsuarios">0</h3>
                        <p class="text-muted mb-0">Usuarios registrados en el sistema</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-success">USUARIOS ACTIVOS</h6>
                        <h3 id="usuariosActivos">0</h3>
                        <div class="progress mt-2" style="height: 6px;">
                            <div id="barraActivos" class="progress-bar bg-success" style="width: 0%"></div>
                        </div>
                        <p class="text-muted mt-1" id="porcentajeActivos"></p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-warning">NUEVOS (MES)</h6>
                        <h3 id="usuariosNuevos">0</h3>
                        <p class="text-muted mb-0">Registrados este mes</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-danger">USUARIOS INACTIVOS</h6>
                        <h3 id="usuariosInactivos">0</h3>
                        <div class="progress mt-2" style="height: 6px;">
                            <div id="barraInactivos" class="progress-bar bg-danger" style="width: 0%"></div>
                        </div>
                        <p class="text-muted mt-1" id="porcentajeInactivos"></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======= Tabla de usuarios ======= -->
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Lista de Usuarios</h5>
                <button class="btn btn-primary btn-sm" onclick="showUserSection('B')">
                    <i class="fas fa-plus"></i> Nuevo Usuario
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tablaUsuarios">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Nómina</th>
                                <th>Area</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Creación</th>
                                <th>Última Modificación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="usuariosBody">
                            <tr>
                                <td colspan="9" class="text-center">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Cargando...</span>
                                    </div>
                                    <p class="mt-2">Cargando usuarios...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección B: Formulario de creación (oculta por defecto) -->
    <div class="section section-b">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0"> <i class="fas fa-user-plus"></i> Agregar Nuevo Usuario</h3>
            </div>
            <div class="card-body">
                <!-- Mensajes de éxito/error -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        efygwfugregbuyr {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Mostrar errores de validación -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('usuarios.store') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Nombre completo</label>
                                <input type="text" class="form-control" name="nombre" value="{{ old('nombre') }}"
                                    required maxlength="100">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Número de nómina</label>
                                <input type="text" class="form-control" name="usuario" value="{{ old('usuario') }}"
                                    required maxlength="50" pattern="[a-zA-Z0-9_]+"
                                    title="Solo letras, números y guiones bajos">
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Email</label>
                                <input type="email" class="form-control" name="email"
                                    value="{{ old('email') }}" required maxlength="150">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Area</label>
                                <select class="form-select" name="area" required>
                                    <option value="">Seleccionar área</option>
                                    <option value="Marketing" {{ old('area') == 'Marketing' ? 'selected' : '' }}>
                                        Marketing</option>
                                    <option value="Ventas" {{ old('area') == 'Ventas' ? 'selected' : '' }}>Ventas
                                    </option>
                                    <option value="AtencionCliente"
                                        {{ old('area') == 'AtencionCliente' ? 'selected' : '' }}>Atención al Cliente
                                    </option>
                                    <option value="Operaciones" {{ old('area') == 'Operaciones' ? 'selected' : '' }}>
                                        Operaciones</option>
                                    <option value="RRHH" {{ old('area') == 'RRHH' ? 'selected' : '' }}>Recursos
                                        Humanos</option>
                                    <option value="Tecnologia" {{ old('area') == 'Tecnologia' ? 'selected' : '' }}>
                                        Tecnología</option>
                                    <option value="Finanzas" {{ old('area') == 'Finanzas' ? 'selected' : '' }}>
                                        Finanzas</option>
                                    <option value="Seguridad" {{ old('area') == 'Seguridad' ? 'selected' : '' }}>
                                        Seguridad</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" name="password" id="password"
                                        required minlength="6" oninput="checkPasswordStrength()">
                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="generatePassword()">
                                        <i class="fas fa-key"></i> Generar
                                    </button>
                                </div>
                                <div class="password-strength" id="password-strength"></div>
                                <small class="text-muted">Mínimo 6 caracteres</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Confirmar contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" name="confirm_password"
                                        id="confirm_password" required>
                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="togglePasswordVisibility()">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div id="password-match"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Estado</label>
                                <select class="form-select" name="estado" required>
                                    <option value="activo" {{ old('estado') == 'activo' ? 'selected' : '' }}>Activo
                                    </option>
                                    <option value="inactivo" {{ old('estado') == 'inactivo' ? 'selected' : '' }}>
                                        Inactivo</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Rol</label>
                                <select class="form-select" name="rol" required>
                                    <option value="">Seleccionar rol</option>
                                    <option value="Usuario" {{ old('rol') == 'Usuario' ? 'selected' : '' }}>Usuario
                                    </option>
                                    <option value="Candidato" {{ old('rol') == 'Candidato' ? 'selected' : '' }}>
                                        Candidato</option>
                                    <option value="Coordinador" {{ old('rol') == 'Coordinador' ? 'selected' : '' }}>
                                        Coordinador</option>
                                    <option value="Administrador"
                                        {{ old('rol') == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="button" class="btn btn-secondary me-md-2" onclick="showUserSection('A')">
                            <i class="fas fa-arrow-left"></i> Volver a la lista
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Sección C: Formulario de edición (oculta por defecto) -->
    <div class="section section-c">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0"><i class="fas fa-user-edit"></i> Editar Usuario</h3>
            </div>
            <div class="card-body" id="edit-form-container">
                <!-- El contenido se carga dinámicamente -->
            </div>
        </div>
    </div>
</div>

<style>
    .required::after {
        content: " *";
        color: #dc3545;
    }

    .password-strength {
        height: 5px;
        border-radius: 3px;
    }

    .strength-weak {
        background-color: #dc3545;
    }

    .strength-medium {
        background-color: #ffc107;
    }

    .strength-strong {
        background-color: #198754;
    }
</style>

<script>
    // Configuración
    const API_BASE = 'http://localhost/encuestas/public/api';

    // Función para cambiar entre secciones
    // ========== FUNCIONES DE NAVEGACIÓN ==========

    function showUserSection(section) {
        // Quitar la clase 'active' de todas las sub-secciones (respetando el scope de usuarios)
        document.querySelectorAll('#section-usuarios .section').forEach(sec => {
            sec.classList.remove('active');
        });

        // Agregar la clase 'active' a la sección seleccionada (las reglas CSS usan .active y !important)
        const targetSection = document.querySelector('.section-' + section.toLowerCase());
        if (targetSection) {
            targetSection.classList.add('active');
        }

        // Si volvemos a la lista, recargar datos
        if (section === 'A') {
            cargarUsuarios();
            cargarEstadisticas();
        }
    }

    // ========== FUNCIONES DE EDICIÓN ==========

    // Función para editar usuario
    async function editarUsuario(id) {
        try {
            console.log('📝 Editando usuario ID:', id);

            // Mostrar loading
            showUserSection('C');
            document.getElementById('edit-form-container').innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-2">Cargando datos del usuario...</p>
                </div>
            `;

            // Obtener datos del usuario (pedir solo el usuario por id)
            const response = await fetch(`${API_BASE}/usuarios/${id}`);

            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }

            const result = await response.json();

            if (result.success && result.data) {
                const usuario = result.data;
                // Llenar el formulario con los datos
                cargarFormularioEdicion(usuario);
            } else {
                throw new Error(result.message || 'Error al cargar datos del usuario');
            }

        } catch (error) {
            console.error('❌ Error cargando usuario para editar:', error);
            alert('Error al cargar usuario: ' + error.message);
            showUserSection('A');
        }
    }

    // Función para cargar datos en el formulario de edición
    function cargarFormularioEdicion(usuario) {
        const formHTML = `
            <!-- Mensajes de éxito/error -->
            <div id="edit-messages"></div>

            <form method="POST" id="editForm">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" id="edit_user_id" name="id" value="${usuario.id}">

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required">Nombre completo</label>
                            <input type="text" class="form-control" name="nombre" id="edit_nombre"
                                value="${usuario.nombre || ''}" required maxlength="100">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required">Número de nómina</label>
                            <input type="text" class="form-control" name="usuario" id="edit_usuario"
                                value="${usuario.usuario || ''}" required maxlength="50" pattern="[a-zA-Z0-9_]+"
                                title="Solo letras, números y guiones bajos">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required">Email</label>
                            <input type="email" class="form-control" name="email" id="edit_email"
                                value="${usuario.email || ''}" required maxlength="150">
                        </div>
                    </div>

                    <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label required">Área</label>
                       <select class="form-select" name="area" id="edit_area" required>
                            <option value="">Seleccionar área</option>
                            <option value="Marketing"  ${usuario.area ==='Marketing' ? 'selected' : '' }>Marketing</option>
                            <option value="Ventas" ${usuario.area ==='Ventas' ? 'selected' : ''}>Ventas</option>
                            <option value="AtencionCliente" ${usuario.area ==='AtencionCliente' ? 'selected' : ''}>Atención al Cliente</option>
                            <option value="Operaciones" ${usuario.area ==='Operaciones' ? 'selected' : ''}>Operaciones</option>
                            <option value="RRHH" ${usuario.area ==='RRHH' ? 'selected' : ''}>Recursos Humanos</option>
                            <option value="Tecnologia" ${usuario.area ==='Tecnologia' ? 'selected' : ''}>Tecnología</option>
                            <option value="Finanzas" ${usuario.area ==='Finanzas' ? 'selected' : ''}>Finanzas</option>
                            <option value="Seguridad" ${usuario.area ==='Seguridad' ? 'selected' : ''}>Seguridad</option>
                        </select>
                    </div>
                </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label required">Rol</label>
                            <select class="form-select" name="rol" id="edit_rol" required>
                                <option value="">Seleccionar rol</option>
                                <option value="Usuario" ${usuario.rol === 'Usuario' ? 'selected' : ''}>Usuario</option>
                                <option value="Candidato" ${usuario.rol === 'Candidato' ? 'selected' : ''}>Candidato</option>
                                <option value="Coordinador" ${usuario.rol === 'Coordinador' ? 'selected' : ''}>Coordinador</option>
                                <option value="Administrador" ${usuario.rol === 'Administrador' ? 'selected' : ''}>Administrador</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Contraseña (dejar en blanco para no cambiar)</label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="contraseña"
                                    id="edit_password" minlength="6">
                                 <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordEdit()">
                                        <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-outline-secondary" type="button" onclick="generateEditPassword()">
                                    <i class="fas fa-key"></i> Generar
                                </button>
                            </div>
                            <small class="text-muted">Mínimo 6 caracteres (opcional)</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required">Estado</label>
                            <select class="form-select" name="estado" id="edit_estado" required>
                                <option value="activo" ${usuario.estado === 'activo' ? 'selected' : ''}>Activo</option>
                                <option value="inactivo" ${usuario.estado === 'inactivo' ? 'selected' : ''}>Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="button" class="btn btn-secondary me-md-2" onclick="showUserSection('A')">
                        <i class="fas fa-arrow-left"></i> Volver a la lista
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizar Usuario
                    </button>
                </div>
            </form>
        `;

        document.getElementById('edit-form-container').innerHTML = formHTML;

        // Agregar event listener al formulario
        document.getElementById('editForm').addEventListener('submit', actualizarUsuario);
    }

    function togglePasswordEdit() {
        const password = document.getElementById('edit_password');
        if (!password) return;
        password.type = password.type === 'password' ? 'text' : 'password';
    }



    // Función para generar contraseña en edición
    function generateEditPassword() {
        const length = 12;
        const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
        let password = "";

        for (let i = 0; i < length; i++) {
            password += charset.charAt(Math.floor(Math.random() * charset.length));
        }

        document.getElementById('edit_password').value = password;
    }

    // Función para actualizar usuario
    async function actualizarUsuario(event) {
        event.preventDefault();

        const form = event.target;
        const formData = new FormData(form);
        const userId = document.getElementById('edit_user_id').value;

        try {
            // Mostrar loading
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Actualizando...';
            submitBtn.disabled = true;

            const response = await fetch(`${API_BASE}/usuarios/${userId}`, {
                method: 'POST', // Usar POST para Laravel con _method=PUT
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                mostrarMensajeEdicion('✅ Usuario actualizado correctamente', 'success');
                setTimeout(() => {
                    showUserSection('A');
                    cargarUsuarios();
                    cargarEstadisticas();
                }, 1500);
            } else {
                let errorMessage = result.message || 'Error al actualizar usuario';
                if (result.errors) {
                    errorMessage += '\n' + Object.values(result.errors).flat().join('\n');
                }
                mostrarMensajeEdicion('❌ ' + errorMessage, 'danger');
            }

        } catch (error) {
            console.error('❌ Error actualizando usuario:', error);
            mostrarMensajeEdicion('❌ Error de conexión: ' + error.message, 'danger');
        } finally {
            // Restaurar botón
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    }

    function mostrarMensajeEdicion(mensaje, tipo) {
        const messagesDiv = document.getElementById('edit-messages');
        messagesDiv.innerHTML = `
            <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                ${mensaje}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    }

    // ========== FUNCIONES DE ELIMINACIÓN ==========

    async function eliminarUsuario(id) {
        if (!confirm(`¿Estás seguro de que deseas eliminar el usuario ${id}?`)) {
            return;
        }

        try {
            const response = await fetch(`${API_BASE}/usuarios/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content'),
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (result.success) {
                alert('✅ Usuario eliminado correctamente');
                cargarUsuarios();
                cargarEstadisticas();
            } else {
                alert('❌ ' + (result.message || 'Error al eliminar usuario'));
            }

        } catch (error) {
            console.error('❌ Error eliminando usuario:', error);
            alert('❌ Error de conexión: ' + error.message);
        }
    }

    // ========== FUNCIONES EXISTENTES (mantener igual) ==========


    // Función principal para cargar usuarios
    async function cargarUsuarios() {
        try {
            console.log('📡 Cargando usuarios...');

            const response = await fetch(`${API_BASE}/usuarios`);

            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }

            const result = await response.json();
            console.log('📦 Respuesta:', result);

            if (result.success && Array.isArray(result.data)) {
                mostrarUsuarios(result.data);
            } else {
                throw new Error(result.message || 'Error en los datos recibidos');
            }

        } catch (error) {
            console.error('❌ Error cargando usuarios:', error);
            document.getElementById('usuariosBody').innerHTML = `
                <tr>
                    <td colspan="9" class="text-center text-danger">
                        <i class="fas fa-exclamation-triangle"></i> Error al cargar usuarios: ${error.message}
                        <br>
                        <button class="btn btn-sm btn-primary mt-2" onclick="cargarUsuarios()">
                            <i class="fas fa-redo"></i> Reintentar
                        </button>
                    </td>
                </tr>
            `;
        }
    }
    // Función para mostrar usuarios en la tabla
    function mostrarUsuarios(usuarios) {
        const tbody = document.getElementById('usuariosBody');

        if (!usuarios || usuarios.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="text-center text-muted">
                        <i class="fas fa-users-slash"></i> No hay usuarios registrados
                        <br>
                        <button class="btn btn-sm btn-primary mt-2" onclick="showUserSection('B')">
                            <i class="fas fa-plus"></i> Agregar primer usuario
                        </button>
                    </td>
                </tr>
            `;
            return;
        }

        let html = '';

        usuarios.forEach(usuario => {
            const colorRol = getColorRol(usuario.rol);
            const colorEstado = getColorEstado(usuario.estado);
            const fechaCreacion = formatearFecha(usuario.created_at);
            const fechaModificacion = formatearFecha(usuario.updated_at);

            html += `
                <tr>
                    <td><strong>${usuario.id}</strong></td>
                    <td>${escapeHtml(usuario.nombre || '')}</td>
                    <td>${escapeHtml(usuario.usuario || '')}</td>
                    <td>${escapeHtml(usuario.area || '')}</td>
                    <td>${escapeHtml(usuario.email || '')}</td>
                    <td>
                        <span class="badge bg-${colorRol}">
                            ${usuario.rol || 'N/A'}
                        </span>
                    </td>
                    <td>
                        <span class="${colorEstado}">
                            ${usuario.estado || 'N/A'}
                        </span>
                    </td>
                    <td><small>${fechaCreacion}</small></td>
                    <td><small>${fechaModificacion}</small></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary btn-edit-user" data-user-id="${usuario.id}" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-delete-user" data-user-id="${usuario.id}" title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = html;

        // Adjuntar un listener delegado en el tbody (más robusto que listeners por botón)
        if (!tbody.dataset.listenersAttached) {
            tbody.addEventListener('click', function(event) {
                const editBtn = event.target.closest('.btn-edit-user');
                if (editBtn) {
                    const id = editBtn.getAttribute('data-user-id');
                    if (id) {
                        console.log('🔎 Edit button clicked, id=', id);
                        editarUsuario(parseInt(id, 10));
                        return;
                    }
                }

                const deleteBtn = event.target.closest('.btn-delete-user');
                if (deleteBtn) {
                    const id = deleteBtn.getAttribute('data-user-id');
                    if (id) {
                        console.log('🗑️ Delete button clicked, id=', id);
                        eliminarUsuario(parseInt(id, 10));
                        return;
                    }
                }
            });
            tbody.dataset.listenersAttached = '1';
        }

        console.log('✅ Usuarios mostrados:', usuarios.length);
    }

    // Función para cargar estadísticas
    async function cargarEstadisticas() {
        try {
            const response = await fetch(`${API_BASE}/usuarios-stats`);

            if (response.ok) {
                const result = await response.json();

                if (result.success) {
                    actualizarEstadisticas(result.data);
                }
            }
        } catch (error) {
            console.warn('⚠️ Error cargando estadísticas:', error.message);
        }
    }

    // Actualizar tarjetas de estadísticas
    function actualizarEstadisticas(stats) {
        if (!stats) return;

        // Actualizar valores
        document.getElementById('totalUsuarios').textContent = stats.total || 0;
        document.getElementById('usuariosActivos').textContent = stats.activos || 0;
        document.getElementById('usuariosNuevos').textContent = stats.nuevos || 0;
        document.getElementById('usuariosInactivos').textContent = stats.inactivos || 0;

        // Actualizar barras de progreso
        const barraActivos = document.getElementById('barraActivos');
        const barraInactivos = document.getElementById('barraInactivos');
        const porcentajeActivos = document.getElementById('porcentajeActivos');
        const porcentajeInactivos = document.getElementById('porcentajeInactivos');

        if (barraActivos) barraActivos.style.width = `${stats.porcentaje_activos || 0}%`;
        if (barraInactivos) barraInactivos.style.width = `${stats.porcentaje_inactivos || 0}%`;
        if (porcentajeActivos) porcentajeActivos.textContent = `${stats.porcentaje_activos || 0}% del total`;
        if (porcentajeInactivos) porcentajeInactivos.textContent = `${stats.porcentaje_inactivos || 0}% del total`;
    }

    // Funciones de utilidad
    function getColorRol(rol) {
        const rolLower = (rol || '').toLowerCase();
        switch (rolLower) {
            case 'administrador':
                return 'danger';
            case 'usuario':
                return 'primary';
            case 'candidato':
                return 'warning';
            default:
                return 'secondary';
        }
    }

    function getColorEstado(estado) {
        const estadoLower = (estado || '').toLowerCase();
        switch (estadoLower) {
            case 'activo':
                return 'text-success fw-bold';
            case 'inactivo':
                return 'text-danger fw-bold';
            case 'pendiente':
                return 'text-warning fw-bold';
            default:
                return 'text-muted';
        }
    }

    function formatearFecha(fecha) {
        if (!fecha) return '-';
        try {
            const date = new Date(fecha);
            return date.toLocaleDateString('es-MX', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        } catch (error) {
            return 'Fecha inválida';
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Funciones del formulario
    function checkPasswordStrength() {
        const password = document.getElementById('password').value;
        const strengthBar = document.getElementById('password-strength');

        let strength = 0;
        if (password.length >= 6) strength += 25;
        if (password.match(/[a-z]+/)) strength += 25;
        if (password.match(/[A-Z]+/)) strength += 25;
        if (password.match(/[0-9]+/)) strength += 25;

        strengthBar.className = 'password-strength mt-2';
        strengthBar.innerHTML = '';

        if (password.length > 0) {
            let strengthClass = '';
            if (strength < 50) {
                strengthClass = 'strength-weak';
            } else if (strength < 75) {
                strengthClass = 'strength-medium';
            } else {
                strengthClass = 'strength-strong';
            }

            strengthBar.innerHTML = `
                <div class="progress" style="height: 5px;">
                    <div class="progress-bar ${strengthClass}" style="width: ${strength}%"></div>
                </div>
            `;
        }
    }

    function generatePassword() {
        const length = 12;
        const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
        let password = "";

        for (let i = 0; i < length; i++) {
            password += charset.charAt(Math.floor(Math.random() * charset.length));
        }

        document.getElementById('password').value = password;
        document.getElementById('confirm_password').value = password;
        checkPasswordStrength();
        validatePasswords();
    }

    function togglePasswordVisibility() {
        const password = document.getElementById('password');
        const confirm = document.getElementById('confirm_password');
        const type = password.type === 'password' ? 'text' : 'password';

        password.type = type;
        confirm.type = type;
    }

    function validatePasswords() {
        const password = document.getElementById('password');
        const confirm = document.getElementById('confirm_password');
        const matchDiv = document.getElementById('password-match');

        if (password.value !== confirm.value) {
            matchDiv.innerHTML = '<small class="text-danger">Las contraseñas no coinciden</small>';
            return false;
        } else if (password.value.length < 6) {
            matchDiv.innerHTML = '<small class="text-danger">La contraseña debe tener al menos 6 caracteres</small>';
            return false;
        } else {
            matchDiv.innerHTML = '<small class="text-success">Las contraseñas coinciden</small>';
            return true;
        }
    }

    // Validación en tiempo real
    document.getElementById('confirm_password').addEventListener('input', validatePasswords);
    document.getElementById('password').addEventListener('input', validatePasswords);

    cargarUsuarios();
    cargarEstadisticas();
</script>
