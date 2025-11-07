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
                                <th>Usuario</th>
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
                <h3 class="mb-0">👥 Agregar Nuevo Usuario</h3>
                <button class="btn btn-secondary btn-sm" onclick="showUserSection('A')">
                    <i class="fas fa-arrow-left"></i> Volver a la lista
                </button>
            </div>
            <div class="card-body">
                <!-- Mensajes de éxito/error -->
                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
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
                                <input type="text" class="form-control" name="nombre"
                                    value="{{ old('nombre') }}"
                                    required maxlength="100">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Nombre de usuario</label>
                                <input type="text" class="form-control" name="usuario"
                                    value="{{ old('usuario') }}"
                                    required maxlength="50" pattern="[a-zA-Z0-9_]+"
                                    title="Solo letras, números y guiones bajos">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" name="password"
                                        id="password" required minlength="6"
                                        oninput="checkPasswordStrength()">
                                    <button class="btn btn-outline-secondary" type="button" onclick="generatePassword()">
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
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility()">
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
                                <label class="form-label required">Email</label>
                                <input type="email" class="form-control" name="email"
                                    value="{{ old('email') }}"
                                    required maxlength="150">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Rol</label>
                                <select class="form-select" name="rol" required>
                                    <option value="">Seleccionar rol</option>
                                    <option value="usuario" {{ old('rol') == 'usuario' ? 'selected' : '' }}>Usuario</option>
                                    <option value="candidato" {{ old('rol') == 'candidato' ? 'selected' : '' }}>Candidato</option>
                                    <option value="administrador" {{ old('rol') == 'administrador' ? 'selected' : '' }}>Administrador</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Estado</label>
                                <select class="form-select" name="estado" required>
                                    <option value="activo" {{ old('estado') == 'activo' ? 'selected' : '' }}>Activo</option>
                                    <option value="inactivo" {{ old('estado') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                                    <option value="pendiente" {{ old('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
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
                <h3 class="mb-0">✏️ Editar Usuario</h3>
                <button class="btn btn-secondary btn-sm" onclick="showUserSection('A')">
                    <i class="fas fa-arrow-left"></i> Volver a la lista
                </button>
            </div>
            <div class="card-body" id="edit-form-container">
                <!-- El contenido se carga dinámicamente -->
            </div>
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
        console.log('🔀 Navegando a sección:', section);

        // Ocultar todas
        document.getElementById('section-usuarios').querySelectorAll('.section').forEach(sec => {
            sec.style.display = 'none';
        });

        // Mostrar la seleccionada
        const target = document.querySelector(`.section-${section.toLowerCase()}`);
        if (target) {
            target.style.display = 'block';
            console.log('✅ Mostrando:', target.className);
        }

        // Recargar datos si es la lista
        if (section === 'A') {
            cargarUsuarios();
            cargarEstadisticas();
        }
    }

    // Y en el DOMContentLoaded:
    document.addEventListener('DOMContentLoaded', function() {
        // Mostrar solo sección A al inicio
        document.querySelectorAll('.section').forEach(sec => sec.style.display = 'none');
        document.querySelector('.section-a').style.display = 'block';

        cargarUsuarios();
        cargarEstadisticas();
    });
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
                            <label class="form-label required">Nombre de usuario</label>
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

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required">Rol</label>
                            <select class="form-select" name="rol" id="edit_rol" required>
                                <option value="">Seleccionar rol</option>
                                <option value="usuario" ${usuario.rol === 'usuario' ? 'selected' : ''}>Usuario</option>
                                <option value="candidato" ${usuario.rol === 'candidato' ? 'selected' : ''}>Candidato</option>
                                <option value="administrador" ${usuario.rol === 'administrador' ? 'selected' : ''}>Administrador</option>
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
                                <option value="pendiente" ${usuario.estado === 'pendiente' ? 'selected' : ''}>Pendiente</option>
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
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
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

    // Cargar datos al iniciar
    document.addEventListener('DOMContentLoaded', function() {
        cargarUsuarios();
        cargarEstadisticas();
    });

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
    // Función principal para cargar usuarios - VERSIÓN DEBUG
    async function cargarUsuarios() {
        try {
            console.log('📡 Iniciando carga de usuarios...');
            console.log('🔗 Endpoint:', `${API_BASE}/usuarios`);

            const response = await fetch(`${API_BASE}/usuarios`);
            console.log('📋 Status de respuesta:', response.status, response.statusText);
            console.log('🔍 Response headers:', response.headers);

            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status} - ${response.statusText}`);
            }

            const result = await response.json();
            console.log('📦 Respuesta JSON completa:', result);
            console.log('🔎 Estructura de datos:', {
                success: result.success,
                hasData: !!result.data,
                isArray: Array.isArray(result.data),
                dataLength: result.data ? result.data.length : 0,
                message: result.message
            });

            if (result.success && Array.isArray(result.data)) {
                console.log('✅ Datos válidos recibidos:', result.data.length, 'usuarios');
                console.log('📊 Primer usuario (si existe):', result.data[0]);
                mostrarUsuarios(result.data);
            } else {
                console.error('❌ Formato de datos incorrecto:', result);
                throw new Error(result.message || 'Formato de datos incorrecto');
            }

        } catch (error) {
            console.error('💥 Error cargando usuarios:', error);
            document.getElementById('usuariosBody').innerHTML = `
            <tr>
                <td colspan="9" class="text-center text-danger">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> Error al cargar usuarios
                        <br>
                        <strong>${error.message}</strong>
                        <br>
                        <small>Revisa la consola para más detalles</small>
                        <br>
                        <button class="btn btn-sm btn-primary mt-2" onclick="cargarUsuarios()">
                            <i class="fas fa-redo"></i> Reintentar
                        </button>
                    </div>
                </td>
            </tr>
        `;
        }
    }

    // Función para mostrar usuarios - VERSIÓN DEBUG
    function mostrarUsuarios(usuarios) {
        const tbody = document.getElementById('usuariosBody');
        console.log('🎯 Mostrando usuarios en tabla. Total:', usuarios.length);
        console.log('📋 Datos a mostrar:', usuarios);

        if (!usuarios || usuarios.length === 0) {
            console.log('ℹ️ No hay usuarios para mostrar');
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
        let userCount = 0;

        usuarios.forEach(usuario => {
            console.log(`👤 Procesando usuario ${userCount + 1}:`, usuario);

            const colorRol = getColorRol(usuario.rol);
            const colorEstado = getColorEstado(usuario.estado);
            const fechaCreacion = formatearFecha(usuario.created_at);
            const fechaModificacion = formatearFecha(usuario.updated_at);

            html += `
            <tr>
                <td><strong>${usuario.id}</strong></td>
                <td>${escapeHtml(usuario.nombre || '')}</td>
                <td>${escapeHtml(usuario.usuario || '')}</td>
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
            userCount++;
        });

        console.log('🔄 Insertando HTML en la tabla...');
        tbody.innerHTML = html;
        console.log('✅ HTML insertado. Filas creadas:', userCount);

        // Configurar event listeners para los botones
        configurarEventListeners();
    }

    // Función separada para configurar event listeners
    function configurarEventListeners() {
        const tbody = document.getElementById('usuariosBody');

        // Limpiar listeners anteriores
        tbody.replaceWith(tbody.cloneNode(true));
        const newTbody = document.getElementById('usuariosBody');

        newTbody.addEventListener('click', function(event) {
            console.log('🖱️ Click en tabla:', event.target);

            const editBtn = event.target.closest('.btn-edit-user');
            if (editBtn) {
                const id = editBtn.getAttribute('data-user-id');
                console.log('✏️ Botón editar clickeado, ID:', id);
                if (id) {
                    editarUsuario(parseInt(id, 10));
                    return;
                }
            }

            const deleteBtn = event.target.closest('.btn-delete-user');
            if (deleteBtn) {
                const id = deleteBtn.getAttribute('data-user-id');
                console.log('🗑️ Botón eliminar clickeado, ID:', id);
                if (id) {
                    eliminarUsuario(parseInt(id, 10));
                    return;
                }
            }
        });

        console.log('✅ Event listeners configurados');
    }

    // También actualiza cargarEstadisticas para debug
    async function cargarEstadisticas() {
        try {
            console.log('📊 Cargando estadísticas...');
            const response = await fetch(`${API_BASE}/usuarios-stats`);
            console.log('📈 Status stats:', response.status);

            if (response.ok) {
                const result = await response.json();
                console.log('📊 Datos de estadísticas:', result);

                if (result.success) {
                    actualizarEstadisticas(result.data);
                } else {
                    console.warn('⚠️ Stats no success:', result.message);
                }
            } else {
                console.warn('⚠️ Error en stats response:', response.status);
            }
        } catch (error) {
            console.warn('⚠️ Error cargando estadísticas:', error.message);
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
</script>