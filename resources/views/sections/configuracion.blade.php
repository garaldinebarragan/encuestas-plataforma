<style>
    .section {
        display: none;
    }

    .section.active {
        display: block !important;
    }

    .profile-header {
        background: linear-gradient(135deg, #0d1d64 0%, #1a3a9e 100%);
        border-radius: 10px;
        padding: 30px;
        color: white;
        margin-bottom: 25px;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        margin: 0 auto 15px;
    }

    .info-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 25px;
        margin-bottom: 20px;
    }

    .info-label {
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 1rem;
        color: #212529;
        font-weight: 500;
    }

    .nav-pills-custom .nav-link {
        color: #495057;
        border-radius: 0;
        padding: 15px 20px;
        font-weight: 500;
    }

    .nav-pills-custom .nav-link.active {
        background-color: #0d1d64;
        color: white;
        border-radius: 5px;
    }

    .nav-pills-custom .nav-link:hover:not(.active) {
        background-color: #f8f9fa;
    }

    .required::after {
        content: " *";
        color: #dc3545;
    }

    .password-strength {
        height: 5px;
        border-radius: 3px;
        margin-top: 5px;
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

<div class="container-fluid py-4" id="section-configuracion">
    <!-- Header del perfil -->
    <div class="profile-header text-center">
        <div class="profile-avatar">
            <i class="fas fa-user"></i>
        </div>
        <h3 id="profile-nombre">Cargando...</h3>
        <p class="mb-0" id="profile-rol">---</p>
    </div>

    <!-- Navegación por pestañas -->
    <div class="row">
        <div class="col-md-3">
            <div class="info-card">
                <ul class="nav nav-pills flex-column nav-pills-custom" id="configTabs" role="tablist">
                    <li class="nav-item mb-2">
                        <a class="nav-link active" id="perfil-tab" data-bs-toggle="pill" href="#perfil" role="tab">
                            <i class="fas fa-user me-2"></i> Mi Perfil
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" id="seguridad-tab" data-bs-toggle="pill" href="#seguridad" role="tab">
                            <i class="fas fa-shield-alt me-2"></i> Seguridad
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" id="preferencias-tab" data-bs-toggle="pill" href="#preferencias"
                            role="tab">
                            <i class="fas fa-sliders-h me-2"></i> Preferencias
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-md-9">
            <!-- Contenido de las pestañas -->
            <div class="tab-content" id="configTabsContent">

                <!-- PESTAÑA: PERFIL -->
                <div class="tab-pane fade show active" id="perfil" role="tabpanel">
                    <div class="info-card">
                        <h5 class="mb-4"><i class="fas fa-user-circle me-2"></i>Información del Perfil</h5>

                        <!-- Mensajes -->
                        <div id="perfil-messages"></div>

                        <form id="perfil-form">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label required">Nombre completo</label>
                                        <input type="text" class="form-control" id="perfil_nombre" name="nombre"
                                            required maxlength="100">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Usuario</label>
                                        <input type="text" class="form-control" id="perfil_usuario" name="usuario"
                                            readonly disabled>
                                        <small class="text-muted">El nombre de usuario no se puede cambiar</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label required">Email</label>
                                        <input type="email" class="form-control" id="perfil_email" name="email"
                                            required maxlength="150">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Área</label>
                                        <select class="form-select" id="perfil_area" name="area">
                                            <option value="Marketing">Marketing</option>
                                            <option value="Ventas">Ventas</option>
                                            <option value="AtencionCliente">Atención al Cliente</option>
                                            <option value="Operaciones">Operaciones</option>
                                            <option value="RRHH">Recursos Humanos</option>
                                            <option value="Tecnologia">Tecnología</option>
                                            <option value="Finanzas">Finanzas</option>
                                            <option value="Seguridad">Seguridad</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Rol</label>
                                        <input type="text" class="form-control" id="perfil_rol" name="rol"
                                            readonly disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Estado</label>
                                        <input type="text" class="form-control" id="perfil_estado" name="estado"
                                            readonly disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary" id="btn-guardar-perfil">
                                    <i class="fas fa-save me-1"></i> Guardar Cambios
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Información adicional -->
                    <div class="info-card">
                        <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Información de la Cuenta</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="info-label">Fecha de creación</div>
                                    <div class="info-value" id="perfil_fecha_creacion">---</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="info-label">Última modificación</div>
                                    <div class="info-value" id="perfil_fecha_actualizacion">---</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PESTAÑA: SEGURIDAD -->
                <div class="tab-pane fade" id="seguridad" role="tabpanel">
                    <div class="info-card">
                        <h5 class="mb-4"><i class="fas fa-key me-2"></i>Cambiar Contraseña</h5>

                        <!-- Mensajes -->
                        <div id="password-messages"></div>

                        <form id="password-form">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label required">Contraseña actual</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="password_actual"
                                                name="password_actual" required>
                                            <button class="btn btn-outline-secondary" type="button"
                                                onclick="togglePasswordVisibility('password_actual')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label required">Nueva contraseña</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="password_nueva"
                                                name="password_nueva" required minlength="6"
                                                oninput="checkPasswordStrength()">
                                            <button class="btn btn-outline-secondary" type="button"
                                                onclick="togglePasswordVisibility('password_nueva')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="password-strength" id="password-strength"></div>
                                        <small class="text-muted">Mínimo 6 caracteres</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label required">Confirmar nueva contraseña</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="password_confirmar"
                                                name="password_confirmar" required>
                                            <button class="btn btn-outline-secondary" type="button"
                                                onclick="togglePasswordVisibility('password_confirmar')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div id="password-match"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Recomendaciones:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Usa al menos 8 caracteres</li>
                                    <li>Incluye mayúsculas, minúsculas y números</li>
                                    <li>Evita usar información personal</li>
                                </ul>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-warning" id="btn-cambiar-password">
                                    <i class="fas fa-lock me-1"></i> Cambiar Contraseña
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Sesiones activas (informativo) -->
                    <div class="info-card">
                        <h5 class="mb-3"><i class="fas fa-desktop me-2"></i>Sesión Actual</h5>
                        <p class="text-muted">Estás accediendo desde este dispositivo. Para cerrar sesión, usa el botón
                            de cerrar sesión en el menú.</p>
                    </div>
                </div>

                <!-- PESTAÑA: PREFERENCIAS -->
                <div class="tab-pane fade" id="preferencias" role="tabpanel">
                    <div class="info-card">
                        <h5 class="mb-4"><i class="fas fa-sliders-h me-2"></i>Preferencias de Usuario</h5>

                        <!-- Mensajes -->
                        <div id="preferencias-messages"></div>

                        <form id="preferencias-form">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Idioma de la interfaz</label>
                                        <select class="form-select" id="pref_idioma" name="idioma">
                                            <option value="es">Español</option>
                                            <option value="en">English</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Zona horaria</label>
                                        <select class="form-select" id="pref_zona_horaria" name="zona_horaria">
                                            <option value="America/Mexico_City">México (UTC-6)</option>
                                            <option value="America/Bogota">Colombia (UTC-5)</option>
                                            <option value="America/Buenos_Aires">Argentina (UTC-3)</option>
                                            <option value="Europe/Madrid">España (UTC+1)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Notificaciones por email</label>
                                        <select class="form-select" id="pref_notificaciones" name="notificaciones">
                                            <option value="1">Activadas</option>
                                            <option value="0">Desactivadas</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Modo de visualización</label>
                                        <select class="form-select" id="pref_tema" name="tema">
                                            <option value="light">Modo claro</option>
                                            <option value="dark">Modo oscuro</option>
                                            <option value="auto">Automático (sistema)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary" id="btn-guardar-preferencias">
                                    <i class="fas fa-save me-1"></i> Guardar Preferencias
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    // Configuración
    const API_BASE = 'http://localhost/encuestas/public/api';
    let usuarioActual = null;

    // ========== CARGAR DATOS DEL USUARIO ==========

    async function cargarPerfil() {
        try {
            const response = await fetch(`${API_BASE}/usuario-actual`);

            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }

            const result = await response.json();

            if (result.success && result.data) {
                // Si data es un objeto directo (del AuthController)
                if (result.data.id) {
                    usuarioActual = result.data;
                } else if (typeof result.data === 'number' || !isNaN(result.data)) {
                    // Si solo devuelve el ID, obtener datos completos
                    const userResponse = await fetch(`${API_BASE}/usuarios/${result.data}`);
                    const userResult = await userResponse.json();
                    if (userResult.success) {
                        usuarioActual = userResult.data;
                    }
                }

                if (usuarioActual) {
                    mostrarPerfil(usuarioActual);
                }
            }
        } catch (error) {
            console.error('❌ Error cargando perfil:', error);
            mostrarMensaje('perfil-messages', 'Error al cargar el perfil. Intenta recargar la página.', 'danger');
        }
    }

    function mostrarPerfil(usuario) {
        // Header
        document.getElementById('profile-nombre').textContent = usuario.nombre || 'Usuario';
        document.getElementById('profile-rol').textContent = usuario.rol || 'Usuario';

        // Formulario
        document.getElementById('perfil_nombre').value = usuario.nombre || '';
        document.getElementById('perfil_usuario').value = usuario.usuario || '';
        document.getElementById('perfil_email').value = usuario.email || '';
        document.getElementById('perfil_area').value = usuario.area || 'Marketing';
        document.getElementById('perfil_rol').value = usuario.rol || 'Usuario';
        document.getElementById('perfil_estado').value = usuario.estado || 'activo';

        // Fechas
        document.getElementById('perfil_fecha_creacion').textContent = formatearFecha(usuario.created_at);
        document.getElementById('perfil_fecha_actualizacion').textContent = formatearFecha(usuario.updated_at);
    }

    // ========== ACTUALIZAR PERFIL ==========

    document.getElementById('perfil-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        if (!usuarioActual) {
            mostrarMensaje('perfil-messages', 'Error: No se ha cargado el usuario', 'danger');
            return;
        }

        const btn = document.getElementById('btn-guardar-perfil');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
        btn.disabled = true;

        const formData = {
            nombre: document.getElementById('perfil_nombre').value,
            email: document.getElementById('perfil_email').value,
            area: document.getElementById('perfil_area').value,
            // Datos que no se pueden cambiar desde aquí
            usuario: usuarioActual.usuario,
            rol: usuarioActual.rol,
            estado: usuarioActual.estado
        };

        try {
            const response = await fetch(`${API_BASE}/usuarios/${usuarioActual.id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (result.success) {
                mostrarMensaje('perfil-messages', '✅ Perfil actualizado correctamente', 'success');
                // Actualizar datos locales
                usuarioActual = {
                    ...usuarioActual,
                    ...formData
                };
                // Actualizar header
                document.getElementById('profile-nombre').textContent = formData.nombre;
            } else {
                let errorMsg = result.message || 'Error al actualizar perfil';
                if (result.errors) {
                    errorMsg += ': ' + Object.values(result.errors).flat().join(', ');
                }
                mostrarMensaje('perfil-messages', '❌ ' + errorMsg, 'danger');
            }
        } catch (error) {
            console.error('❌ Error:', error);
            mostrarMensaje('perfil-messages', '❌ Error de conexión: ' + error.message, 'danger');
        } finally {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    });

    // ========== CAMBIAR CONTRASEÑA ==========

    function checkPasswordStrength() {
        const password = document.getElementById('password_nueva').value;
        const strengthBar = document.getElementById('password-strength');

        let strength = 0;
        if (password.length >= 6) strength += 25;
        if (password.length >= 8) strength += 25;
        if (password.match(/[a-z]+/)) strength += 25;
        if (password.match(/[A-Z]+/) && password.match(/[0-9]+/)) strength += 25;

        strengthBar.className = 'password-strength';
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

            strengthBar.innerHTML =
                `<div class="progress" style="height: 5px;"><div class="progress-bar ${strengthClass}" style="width: ${strength}%"></div></div>`;
        }
    }

    function validatePasswords() {
        const password = document.getElementById('password_nueva').value;
        const confirm = document.getElementById('password_confirmar').value;
        const matchDiv = document.getElementById('password-match');

        if (password !== confirm && confirm.length > 0) {
            matchDiv.innerHTML = '<small class="text-danger">Las contraseñas no coinciden</small>';
            return false;
        } else if (password.length < 6) {
            matchDiv.innerHTML = '<small class="text-danger">La contraseña debe tener al menos 6 caracteres</small>';
            return false;
        } else {
            matchDiv.innerHTML = '<small class="text-success">Las contraseñas coinciden</small>';
            return true;
        }
    }

    document.getElementById('password_confirmar').addEventListener('input', validatePasswords);

    document.getElementById('password-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        if (!validatePasswords()) {
            mostrarMensaje('password-messages', '❌ Las contraseñas no coinciden o son muy cortas',
                'danger');
            return;
        }

        if (!usuarioActual) {
            mostrarMensaje('password-messages', 'Error: No se ha cargado el usuario', 'danger');
            return;
        }

        const btn = document.getElementById('btn-cambiar-password');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Cambiando...';
        btn.disabled = true;

        const formData = {
            nombre: usuarioActual.nombre,
            usuario: usuarioActual.usuario,
            email: usuarioActual.email,
            area: usuarioActual.area,
            rol: usuarioActual.rol,
            estado: usuarioActual.estado,
            contraseña: document.getElementById('password_nueva').value,
            password_actual: document.getElementById('password_actual').value
        };

        try {
            const response = await fetch(`${API_BASE}/usuarios/${usuarioActual.id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (result.success) {
                mostrarMensaje('password-messages', '✅ Contraseña cambiada correctamente', 'success');
                document.getElementById('password-form').reset();
                document.getElementById('password-strength').innerHTML = '';
                document.getElementById('password-match').innerHTML = '';
            } else {
                let errorMsg = result.message || 'Error al cambiar contraseña';
                if (result.errors) {
                    errorMsg += ': ' + Object.values(result.errors).flat().join(', ');
                }
                mostrarMensaje('password-messages', '❌ ' + errorMsg, 'danger');
            }
        } catch (error) {
            console.error('❌ Error:', error);
            mostrarMensaje('password-messages', '❌ Error de conexión: ' + error.message, 'danger');
        } finally {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    });

    // ========== GUARDAR PREFERENCIAS ==========

    document.getElementById('preferencias-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const btn = document.getElementById('btn-guardar-preferencias');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
        btn.disabled = true;

        const preferencias = {
            idioma: document.getElementById('pref_idioma').value,
            zona_horaria: document.getElementById('pref_zona_horaria').value,
            notificaciones: document.getElementById('pref_notificaciones').value,
            tema: document.getElementById('pref_tema').value
        };

        try {
            // Guardar en localStorage como ejemplo
            localStorage.setItem('preferencias_usuario', JSON.stringify(preferencias));

            mostrarMensaje('preferencias-messages', '✅ Preferencias guardadas correctamente', 'success');

            // Aplicar tema si es necesario
            if (preferencias.tema === 'dark') {
                document.body.classList.add('dark-mode');
            } else {
                document.body.classList.remove('dark-mode');
            }
        } catch (error) {
            console.error('❌ Error:', error);
            mostrarMensaje('preferencias-messages', '❌ Error al guardar preferencias', 'danger');
        } finally {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    });

    // Cargar preferencias guardadas
    function cargarPreferencias() {
        try {
            const guardadas = localStorage.getItem('preferencias_usuario');
            if (guardadas) {
                const prefs = JSON.parse(guardadas);
                document.getElementById('pref_idioma').value = prefs.idioma || 'es';
                document.getElementById('pref_zona_horaria').value = prefs.zona_horaria || 'America/Mexico_City';
                document.getElementById('pref_notificaciones').value = prefs.notificaciones || '1';
                document.getElementById('pref_tema').value = prefs.tema || 'light';
            }
        } catch (e) {
            console.warn('No se pudieron cargar las preferencias guardadas');
        }
    }

    // ========== FUNCIONES AUXILIARES ==========

    function togglePasswordVisibility(inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    function mostrarMensaje(containerId, mensaje, tipo) {
        const container = document.getElementById(containerId);
        container.innerHTML = `
            <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                ${mensaje}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

        // Auto隐藏 después de 5 segundos
        setTimeout(() => {
            container.innerHTML = '';
        }, 5000);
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

    // Inicializar
    cargarPerfil();
    cargarPreferencias();
</script>
