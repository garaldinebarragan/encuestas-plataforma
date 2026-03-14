<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Tus estilos existentes */
        .badge-administrador {
            background-color: #dc3545;
            color: white;
        }

        .badge-usuario {
            background-color: #0d6efd;
            color: white;
        }

        .badge-candidato {
            background-color: #198754;
            color: white;
        }

        .badge {
            padding: 0.25em 0.4em;
            font-size: 0.75em;
            border-radius: 0.25rem;
        }

        .estado-activo {
            color: #198754;
            font-weight: bold;
        }

        .estado-inactivo {
            color: #dc3545;
            font-weight: bold;
        }

        .estado-pendiente {
            color: #fd7e14;
            font-weight: bold;
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
        }

        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-content {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
        }

        .sidebar {
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
        }

        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1) !important;
            border-left: 4px solid var(--primary-color);
        }

        .dashboard-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            border: none;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .sidebar-toggle {
            position: fixed;
            top: 20px;
            left: 260px;
            z-index: 1001;
            background: var(--primary-color);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            color: white;
            display: none;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .sidebar-toggle:hover {
            background: #2980b9;
        }

        .badge-administrador {
            background-color: #dc3545;
        }

        .badge-candidato {
            background-color: #ffc107;
            color: #000;
        }

        .badge-usuario {
            background-color: #0d6efd;
        }

        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 3px;
        }

        .strength-weak {
            background-color: #dc3545;
            width: 25%;
        }

        .strength-medium {
            background-color: #ffc107;
            width: 50%;
        }

        .strength-strong {
            background-color: #198754;
            width: 75%;
        }

        .strength-very-strong {
            background-color: #0d6efd;
            width: 100%;
        }

        .required::after {
            content: " *";
            color: #dc3545;
        }

        /* Media queries mejoradas */
        @media (max-width: 768px) {
            .sidebar {
                background-color: yellow;
                transform: translateX(-100%);
                position: fixed !important;
                box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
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

            /* Ajustes para el navbar en móvil */
            .navbar .container-fluid {
                padding-left: 50px;
                /* Espacio para el botón toggle */
            }

            /* Ajustes para tablas */
            .table-responsive {
                font-size: 14px;
            }

            /* Ajustes para botones */
            .btn {
                margin-bottom: 5px;
            }

            /* Ajustes para cards */
            .card {
                margin-bottom: 15px;
            }
        }

        /* Para tablets */
        @media (min-width: 769px) and (max-width: 1024px) {
            .main-content {
                margin-left: 200px;
            }

            .sidebar-toggle {
                left: 210px;
            }
        }

        /* Para pantallas muy pequeñas */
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
                visibility: hidden;
                font-size: 1rem;
                background-color: yellowgreen;
            }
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
