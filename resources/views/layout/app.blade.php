<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ── Variables de color ── */
        :root {
            --bs-primary: #4F6AF0;
            --bs-primary-rgb: 79, 106, 240;
            --bs-secondary: #64748B;
            --bs-secondary-rgb: 100, 116, 139;
            --bs-success: #15803D;
            --bs-success-rgb: 21, 128, 61;
            --bs-danger: #DC2626;
            --bs-warning: #D97706;
            --bs-body-bg: #F0F4F8;
            --bs-body-color: #1E2A3A;
            --bs-border-color: #E2E8F0;
        }

        /* ── Base ── */
        body {
            background-color: #F0F4F8;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: #1E2A3A;
        }

        /* ── Bootstrap color overrides ── */
        .bg-primary,
        .btn-primary {
            background-color: #4F6AF0 !important;
            border-color: #4F6AF0 !important;
            color: #fff !important;
        }

        .bg-secondary,
        .btn-secondary {
            background-color: #64748B !important;
            border-color: #64748B !important;
            color: #fff !important;
        }

        .bg-success,
        .btn-success {
            background-color: #15803D !important;
            border-color: #15803D !important;
            color: #fff !important;
        }

        .bg-danger,
        .btn-danger {
            background-color: #DC2626 !important;
            border-color: #DC2626 !important;
            color: #fff !important;
        }

        .bg-warning,
        .btn-warning {
            background-color: #D97706 !important;
            border-color: #D97706 !important;
            color: #fff !important;
        }

        .btn-primary:hover {
            background-color: #3B55D4 !important;
            border-color: #3B55D4 !important;
        }

        .btn-secondary:hover {
            background-color: #475569 !important;
            border-color: #475569 !important;
        }

        .btn-success:hover {
            background-color: #166534 !important;
            border-color: #166534 !important;
        }

        .btn-danger:hover {
            background-color: #B91C1C !important;
            border-color: #B91C1C !important;
        }

        .text-primary {
            color: #4F6AF0 !important;
        }

        .text-secondary {
            color: #64748B !important;
        }

        .text-success {
            color: #15803D !important;
        }

        .text-danger {
            color: #DC2626 !important;
        }

        .text-warning {
            color: #D97706 !important;
        }

        /* Badges con fondo suave */
        .badge.bg-primary {
            background-color: #EEF2FF !important;
            color: #4338CA !important;
        }

        .badge.bg-secondary {
            background-color: #F1F5F9 !important;
            color: #475569 !important;
        }

        .badge.bg-success {
            background-color: #DCFCE7 !important;
            color: #15803D !important;
        }

        .badge.bg-danger {
            background-color: #FEF2F2 !important;
            color: #DC2626 !important;
        }

        .badge.bg-warning {
            background-color: #FFF7ED !important;
            color: #C2410C !important;
        }

        /* ── Badges de rol ── */
        .badge-administrador {
            background-color: #FEF2F2;
            color: #DC2626;
        }

        .badge-usuario {
            background-color: #EEF2FF;
            color: #4338CA;
        }

        .badge-candidato {
            background-color: #DCFCE7;
            color: #15803D;
        }

        .badge {
            padding: 0.3em 0.6em;
            font-size: 0.75em;
            font-weight: 600;
            border-radius: 5px;
        }

        /* ── Estados ── */
        .estado-activo {
            color: #15803D;
            font-weight: 600;
        }

        .estado-inactivo {
            color: #DC2626;
            font-weight: 600;
        }

        .estado-pendiente {
            color: #D97706;
            font-weight: 600;
        }

        /* ── Layout ── */
        .main-content {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
        }

        .sidebar {
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        /* ── Secciones ── */
        .section,
        .content-section {
            display: none;
        }

        .section.active,
        .content-section.active {
            display: block;
        }

        /* ── Navbar ── */
        .navbar {
            background-color: #fff !important;
            border-bottom: 1px solid #E2E8F0;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
        }

        .navbar .container-fluid {
            height: 50px;
            padding-left: 50px;
        }

        /* ── Nav links sidebar ── */
        .nav-link.active {
            background-color: rgba(79, 106, 240, 0.12) !important;
            border-left: 3px solid #4F6AF0;
            color: #4F6AF0 !important;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.06) !important;
        }

        /* ── Cards ── */
        .card,
        .dashboard-card {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }

        /* ── Password strength ── */
        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 3px;
        }

        .strength-weak {
            background-color: #DC2626;
            width: 25%;
        }

        .strength-medium {
            background-color: #D97706;
            width: 50%;
        }

        .strength-strong {
            background-color: #15803D;
            width: 75%;
        }

        .strength-very-strong {
            background-color: #4F6AF0;
            width: 100%;
        }

        /* ── Toggle móvil ── */
        .sidebar-toggle {
            position: fixed;
            top: 7px;
            left: 85%;
            z-index: 1001;
            background: #1E2A3A;
            border: none;
            border-radius: 8px;
            width: 40px;
            height: 40px;
            font-size: 18px;
            color: white;
            display: none;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            transition: background 0.15s;
        }

        .sidebar-toggle:hover {
            background: #4F6AF0;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed !important;
                box-shadow: 2px 0 12px rgba(0, 0, 0, 0.15);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0 !important;
                width: 100%;
            }

            .sidebar-toggle {
                display: block;
            }

            .navbar .container-fluid {
                height: 40px;
            }

            .table-responsive {
                font-size: 14px;
            }

            .btn {
                margin-bottom: 5px;
            }

            .card {
                margin-bottom: 15px;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .main-content {
                margin-left: 200px;
            }

            .sidebar-toggle {
                left: 90%;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.5rem;
            }

            h2 {
                font-size: 1.25rem;
            }

            .card-title {
                font-size: 1rem;
            }

            .navbar-brand {
                font-size: 1rem;
            }
        }
    </style>
    <style>
        :root {
            --bs-primary: #4F6AF0;
            --bs-primary-rgb: 79, 106, 240;
            --bs-secondary: #64748B;
            --bs-secondary-rgb: 100, 116, 139;
            --bs-success: #15803D;
            --bs-success-rgb: 21, 128, 61;
            --bs-danger: #DC2626;
            --bs-warning: #D97706;
            --bs-body-bg: #F0F4F8;
            --bs-body-color: #1E2A3A;
            --bs-border-color: #E2E8F0;
        }

        body {
            background-color: #F0F4F8;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        .bg-primary,
        .btn-primary {
            background-color: #4F6AF0 !important;
            border-color: #4F6AF0 !important;
            color: #fff !important;
        }

        .bg-secondary,
        .btn-secondary {
            background-color: #64748B !important;
            border-color: #64748B !important;
            color: #fff !important;
        }

        .bg-success,
        .btn-success {
            background-color: #15803D !important;
            border-color: #15803D !important;
            color: #fff !important;
        }

        .bg-danger,
        .btn-danger {
            background-color: #DC2626 !important;
            border-color: #DC2626 !important;
            color: #fff !important;
        }

        .bg-warning,
        .btn-warning {
            background-color: #D97706 !important;
            border-color: #D97706 !important;
            color: #fff !important;
        }

        .text-primary {
            color: #4F6AF0 !important;
        }

        .text-secondary {
            color: #64748B !important;
        }

        .text-success {
            color: #15803D !important;
        }

        .badge.bg-primary {
            background-color: #EEF2FF !important;
            color: #4338CA !important;
        }

        .badge.bg-secondary {
            background-color: #F1F5F9 !important;
            color: #475569 !important;
        }

        .badge.bg-success {
            background-color: #DCFCE7 !important;
            color: #15803D !important;
        }

        .badge.bg-danger {
            background-color: #FEF2F2 !important;
            color: #DC2626 !important;
        }

        .badge.bg-warning {
            background-color: #FFF7ED !important;
            color: #C2410C !important;
        }

        .card {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
        }

        .navbar {
            background-color: #fff !important;
            border-bottom: 1px solid #E2E8F0;
        }

        /* Estado activo del nav */
        .nav-link.active {
            background-color: rgba(79, 106, 240, 0.12) !important;
            border-left: 3px solid #4F6AF0;
            color: #4F6AF0 !important;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.06) !important;
        }
    </style>

</head>

<body>
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    @include('layout.sidebar')

    <div class="main-content" id="mainContent">
        @include('layout.navbar')

        <main class="container-fluid py-4">
            @yield('content')
        </main>
    </div>
        
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
                const BASE_URL = '/encuestas/public';

        async function safeFetch(url, options = {}) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!csrfToken) {
                console.warn('⚠️ No se encontró el token CSRF en la metaetiqueta.');
            }

            const defaultHeaders = {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {})
            };

            // ✅ No añadir Content-Type si es FormData
            if (options.method && options.method !== 'GET' 
                && !options.headers?.['Content-Type']
                && !(options.body instanceof FormData)) {
                defaultHeaders['Content-Type'] = 'application/json';
            }

            const headers = { ...defaultHeaders, ...(options.headers || {}) };

            try {
                const response = await fetch(url, {
                    ...options,
                    headers,
                    credentials: 'include'
                });

                if (response.status === 401 || response.status === 419) {
                    if (!window.sessionExpiredShown && !window.location.href.includes('/login')) {
                        window.sessionExpiredShown = true;
                        alert('Tu sesión ha expirado. Serás redirigido al login.');
                        window.location.href = `${BASE_URL}/login`;
                    }
                    return null;
                }

                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await response.text();
                    console.error('Respuesta no JSON:', text.substring(0, 200));
                    throw new Error('El servidor devolvió HTML en lugar de JSON.');
                }

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || `Error HTTP ${response.status}`);
                }

                return data;

            } catch (error) {
                console.error('❌ safeFetch error:', error);
                throw error;
            }
        }
</script>
    <script src="{{ asset('js/sections.js') }}"></script>

    <!-- Script para el menú responsive -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.getElementById('mainContent');

            // Función para cerrar sidebar
            function closeSidebar() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('show');
                }
            }

            // Toggle sidebar al hacer clic en el botón
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    sidebar.classList.toggle('show');
                });
            }

            // Cerrar sidebar al hacer clic fuera en móvil
            document.addEventListener('click', function(event) {
                if (window.innerWidth <= 768) {
                    const isClickInsideSidebar = sidebar.contains(event.target);
                    const isClickOnToggle = sidebarToggle.contains(event.target);

                    if (!isClickInsideSidebar && !isClickOnToggle && sidebar.classList.contains('show')) {
                        sidebar.classList.remove('show');
                    }
                }
            });

            // Cerrar sidebar al seleccionar una opción del menú en móvil
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        setTimeout(() => {
                            sidebar.classList.remove('show');
                        }, 300);
                    }
                });
            });

            // Ajustar al cambiar tamaño de ventana
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    sidebar.classList.remove('show');
                }
            });

            // Prevenir que el sidebar capture el scroll en móvil
            if (window.innerWidth <= 768) {
                sidebar.style.overflowY = 'auto';
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @yield('scripts')
</body>

</html>
