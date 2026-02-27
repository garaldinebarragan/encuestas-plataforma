<style>
    .section {
        display: none;
    }

    .section.active {
        display: block !important;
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
            <div class="tab-content" id="configTabsContent">
                <!-- PESTAÑA: PERFIL -->
                <div class="tab-pane fade show active" id="perfil" role="tabpanel">
                    <div class="info-card">
                        <h5 class="mb-3"><i class="fas fa-user me-2"></i>Información del Perfil</h5>
                        <div id="perfil-messages"></div>
                        <form id="perfil-form">
                            <div class="mb-3">
                                <label for="perfil_nombre" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="perfil_nombre" name="nombre" required>
                            </div>
                            <div class="mb-3">
                                <label for="perfil_usuario" class="form-label">Usuario</label>
                                <input type="text" class="form-control" id="perfil_usuario" name="usuario" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="perfil_email" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="perfil_email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="perfil_area" class="form-label">Área</label>
                                <input type="text" class="form-control" id="perfil_area" name="area" disabled>

                            </div>
                            <div class="mb-3">
                                <label for="perfil_rol" class="form-label">Rol</label>
                                <input type="text" class="form-control" id="perfil_rol" name="rol" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="perfil_estado" class="form-label">Estado</label>
                                <input type="text" class="form-control" id="perfil_estado" name="estado" disabled>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <small class="text-muted">Fecha de creación:</small>
                                    <div id="perfil_fecha_creacion" class="fw-bold">-</div>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Última actualización:</small>
                                    <div id="perfil_fecha_actualizacion" class="fw-bold">-</div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary" id="btn-guardar-perfil">
                                <i class="fas fa-save me-1"></i> Guardar Cambios
                            </button>
                        </form>
                    </div>
                </div>
                <!-- PESTAÑA: SEGURIDAD -->
                <div class="tab-pane fade" id="seguridad" role="tabpanel">
                    <div class="info-card">
                        <h5 class="mb-3"><i class="fas fa-shield-alt me-2"></i>Cambiar Contraseña</h5>
                        <div id="seguridad-messages"></div>
                        <form id="password-form">
                            <div class="mb-3">
                                <label for="password_actual" class="form-label">Contraseña Actual</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password_actual"
                                        name="password_actual" required>
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="togglePasswordVisibility('password_actual')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="password_nueva" class="form-label">Nueva Contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password_nueva"
                                        name="password_nueva" oninput="checkPasswordStrength()" required>
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="togglePasswordVisibility('password_nueva')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div id="password-strength" class="mt-2"></div>
                                <small class="text-muted">Mínimo 8 caracteres, incluye mayúsculas y números</small>
                            </div>
                            <div class="mb-3">
                                <label for="password_confirmar" class="form-label">Confirmar Nueva Contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password_confirmar"
                                        name="password_confirmar" required>
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="togglePasswordVisibility('password_confirmar')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-warning" id="btn-cambiar-password">
                                <i class="fas fa-key me-1"></i> Cambiar Contraseña
                            </button>
                        </form>
                    </div>
                </div>
                <!-- PESTAÑA: PREFERENCIAS -->
                <div class="tab-pane fade" id="preferencias" role="tabpanel">
                    <div class="info-card">
                        <h5 class="mb-3"><i class="fas fa-sliders-h me-2"></i>Preferencias del Sistema</h5>
                        <div id="preferencias-messages"></div>
                        <form id="preferencias-form">
                            <div class="mb-3">
                                <label for="pref_idioma" class="form-label">Idioma</label>
                                <select class="form-select" id="pref_idioma" name="idioma">
                                    <option value="es">Español</option>
                                    <option value="en">English</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="pref_zona_horaria" class="form-label">Zona Horaria</label>
                                <select class="form-select" id="pref_zona_horaria" name="zona_horaria">
                                    <option value="America/Mexico_City">México (UTC-6)</option>
                                    <option value="America/New_York">Nueva York (UTC-5)</option>
                                    <option value="America/Los_Angeles">Los Ángeles (UTC-8)</option>
                                    <option value="Europe/Madrid">Madrid (UTC+1)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="pref_notificaciones" class="form-label">Notificaciones</label>
                                <select class="form-select" id="pref_notificaciones" name="notificaciones">
                                    <option value="1">Activas</option>
                                    <option value="0">Inactivas</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="pref_tema" class="form-label">Tema</label>
                                <select class="form-select" id="pref_tema" name="tema">
                                    <option value="light">Claro</option>
                                    <option value="dark">Oscuro</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success" id="btn-guardar-preferencias">
                                <i class="fas fa-check me-1"></i> Guardar Preferencias
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        // Variables globales (var para evitar conflictos)
        var API_BASE = '/encuestas/public/api'; // Ruta relativa
        var usuarioActual = null;

        // Función de inicialización
        function initConfiguracion() {
            // Verificar que los elementos existan
            if (!document.getElementById('profile-nombre')) {
                console.warn('Elementos de configuración no encontrados, reintentando...');
                setTimeout(initConfiguracion, 100);
                return;
            }
            cargarPerfil();
            cargarPreferencias();
        }

        // Cargar datos del usuario
        function cargarPerfil() {
            fetch(API_BASE + '/usuario-actual', {
                    credentials: 'same-origin'
                })
                .then(function(response) {
                    if (!response.ok) throw new Error('Error HTTP: ' + response.status);
                    return response.json();
                })
                .then(function(result) {
                    if (result.success && result.data) {
                        if (result.data.id) {
                            usuarioActual = result.data;
                        } else if (typeof result.data === 'number' || !isNaN(result.data)) {
                            return fetch(API_BASE + '/usuarios/' + result.data)
                                .then(function(res) {
                                    return res.json();
                                })
                                .then(function(userResult) {
                                    if (userResult.success) {
                                        usuarioActual = userResult.data;
                                    }
                                });
                        }
                        if (usuarioActual) {
                            mostrarPerfil(usuarioActual);
                        }
                    }
                })
                .catch(function(error) {
                    console.error('Error cargando perfil:', error);
                    mostrarMensaje('perfil-messages', 'Error al cargar el perfil.', 'danger');
                });
        }

        function mostrarPerfil(usuario) {
            document.getElementById('profile-nombre').textContent = usuario.nombre || 'Usuario';
            document.getElementById('profile-rol').textContent = usuario.rol || 'Usuario';
            document.getElementById('perfil_nombre').value = usuario.nombre || '';
            document.getElementById('perfil_usuario').value = usuario.usuario || '';
            document.getElementById('perfil_email').value = usuario.email || '';
            document.getElementById('perfil_area').value = usuario.area || 'Marketing';
            document.getElementById('perfil_rol').value = usuario.rol || 'Usuario';
            document.getElementById('perfil_estado').value = usuario.estado || 'activo';
            document.getElementById('perfil_fecha_creacion').textContent = formatearFecha(usuario.created_at);
            document.getElementById('perfil_fecha_actualizacion').textContent = formatearFecha(usuario.updated_at);
        }

        // Funciones auxiliares (deben ser globales para onclick)
        window.togglePasswordVisibility = function(inputId) {
            var input = document.getElementById(inputId);
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
            }
        };

        window.checkPasswordStrength = function() {
            var password = document.getElementById('password_nueva');
            if (!password) return;
            var valor = password.value;
            var strengthBar = document.getElementById('password-strength');
            if (!strengthBar) return;
            var strength = 0;
            if (valor.length >= 6) strength += 25;
            if (valor.length >= 8) strength += 25;
            if (valor.match(/[a-z]+/)) strength += 25;
            if (valor.match(/[A-Z]+/) && valor.match(/[0-9]+/)) strength += 25;
            strengthBar.innerHTML = '';
            if (valor.length > 0) {
                var strengthClass = '';
                if (strength < 50) strengthClass = 'strength-weak';
                else if (strength < 75) strengthClass = 'strength-medium';
                else strengthClass = 'strength-strong';
                strengthBar.innerHTML = '<div class="progress" style="height:5px;"><div class="progress-bar ' +
                    strengthClass + '" style="width: ' + strength + '%"></div></div>';
            }
        };

        // Función para mostrar mensajes
        function mostrarMensaje(containerId, mensaje, tipo) {
            var container = document.getElementById(containerId);
            if (!container) return;
            container.innerHTML = '<div class="alert alert-' + tipo +
                ' alert-dismissible fade show" role="alert">' + mensaje +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            setTimeout(function() {
                container.innerHTML = '';
            }, 5000);
        }

        function formatearFecha(fecha) {
            if (!fecha) return '-';
            try {
                var date = new Date(fecha);
                return date.toLocaleDateString('es-MX', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            } catch (e) {
                return 'Fecha inválida';
            }
        }

        function cargarPreferencias() {
            try {
                var guardadas = localStorage.getItem('preferencias_usuario');
                if (guardadas) {
                    var prefs = JSON.parse(guardadas);
                    var elem;
                    if (elem = document.getElementById('pref_idioma')) elem.value = prefs.idioma || 'es';
                    if (elem = document.getElementById('pref_zona_horaria')) elem.value = prefs.zona_horaria ||
                        'America/Mexico_City';
                    if (elem = document.getElementById('pref_notificaciones')) elem.value = prefs.notificaciones ||
                        '1';
                    if (elem = document.getElementById('pref_tema')) elem.value = prefs.tema || 'light';
                }
            } catch (e) {
                console.warn('Error cargando preferencias');
            }
        }

        // Event listeners (solo si los elementos existen)
        function attachEvents() {
            var perfilForm = document.getElementById('perfil-form');
            if (perfilForm) {
                perfilForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (!usuarioActual) {
                        mostrarMensaje('perfil-messages', 'Error: Usuario no cargado', 'danger');
                        return;
                    }
                    var btn = document.getElementById('btn-guardar-perfil');
                    var originalText = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
                    btn.disabled = true;

                    var formData = {
                        nombre: document.getElementById('perfil_nombre').value,
                        email: document.getElementById('perfil_email').value,
                        area: document.getElementById('perfil_area').value,
                        usuario: usuarioActual.usuario,
                        rol: usuarioActual.rol,
                        estado: usuarioActual.estado
                    };

                    fetch(API_BASE + '/usuarios/' + usuarioActual.id, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    ?.content || ''
                            },
                            body: JSON.stringify(formData)
                        })
                        .then(function(res) {
                            return res.json();
                        })
                        .then(function(result) {
                            if (result.success) {
                                mostrarMensaje('perfil-messages', '✅ Perfil actualizado', 'success');
                                usuarioActual = Object.assign({}, usuarioActual, formData);
                                document.getElementById('profile-nombre').textContent = formData.nombre;
                            } else {
                                mostrarMensaje('perfil-messages', '❌ ' + (result.message || 'Error'),
                                    'danger');
                            }
                        })
                        .catch(function(error) {
                            mostrarMensaje('perfil-messages', '❌ Error de conexión', 'danger');
                        })
                        .finally(function() {
                            btn.innerHTML = originalText;
                            btn.disabled = false;
                        });
                });
            }

            // Event listeners para password-form
            var passwordForm = document.getElementById('password-form');
            if (passwordForm) {
                passwordForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (!usuarioActual) {
                        mostrarMensaje('seguridad-messages', 'Error: Usuario no cargado', 'danger');
                        return;
                    }
                    var passwordActual = document.getElementById('password_actual').value;
                    var passwordNueva = document.getElementById('password_nueva').value;
                    var passwordConfirmar = document.getElementById('password_confirmar').value;

                    if (passwordNueva !== passwordConfirmar) {
                        mostrarMensaje('seguridad-messages', 'Las contraseñas no coinciden', 'danger');
                        return;
                    }
                    if (passwordNueva.length < 8) {
                        mostrarMensaje('seguridad-messages',
                            'La contraseña debe tener al menos 8 caracteres', 'danger');
                        return;
                    }

                    var btn = document.getElementById('btn-cambiar-password');
                    var originalText = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Cambiando...';
                    btn.disabled = true;

                    fetch(API_BASE + '/usuarios/' + usuarioActual.id + '/password', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    ?.content || ''
                            },
                            body: JSON.stringify({
                                password_actual: passwordActual,
                                password_nueva: passwordNueva
                            })
                        })
                        .then(function(res) {
                            return res.json();
                        })
                        .then(function(result) {
                            if (result.success) {
                                mostrarMensaje('seguridad-messages', '✅ Contraseña actualizada',
                                    'success');
                                passwordForm.reset();
                            } else {
                                mostrarMensaje('seguridad-messages', '❌ ' + (result.message || 'Error'),
                                    'danger');
                            }
                        })
                        .catch(function(error) {
                            mostrarMensaje('seguridad-messages', '❌ Error de conexión', 'danger');
                        })
                        .finally(function() {
                            btn.innerHTML = originalText;
                            btn.disabled = false;
                        });
                });
            }

            // Event listeners para preferencias-form
            var preferenciasForm = document.getElementById('preferencias-form');
            if (preferenciasForm) {
                preferenciasForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    var prefs = {
                        idioma: document.getElementById('pref_idioma').value,
                        zona_horaria: document.getElementById('pref_zona_horaria').value,
                        notificaciones: document.getElementById('pref_notificaciones').value,
                        tema: document.getElementById('pref_tema').value
                    };

                    localStorage.setItem('preferencias_usuario', JSON.stringify(prefs));
                    mostrarMensaje('preferencias-messages', '✅ Preferencias guardadas', 'success');
                });
            }

        }

        // Inicializar
        initConfiguracion();
        attachEvents();

        // Escuchar evento de carga de sección (si se vuelve a cargar la misma sección)
        window.addEventListener('sectionLoaded', function(e) {
            if (e.detail && e.detail.section === 'configuracion') {
                initConfiguracion();
                attachEvents();
            }
        });
    })();
</script>
