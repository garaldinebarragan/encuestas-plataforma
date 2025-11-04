<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
            transition: margin-left 0.3s;
        }

        .sidebar {
            transition: transform 0.3s;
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
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block;
            }
        }
    </style>
</head>

<body>
    <!-- Botón para toggle sidebar en móvil -->
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    @include('layout.sidebar')

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Navbar -->
        @include('layout.navbar')

        <!-- Contenido Dinámico -->
        <main class="container-fluid py-4" id="dynamicContent">
            <!-- Secciones de contenido -->
            <div class="content-section active" id="section-dashboard">
                @include('sections.dashboard')
            </div>

            <div class="content-section" id="section-encuestas">
                @include('sections.encuestas')
            </div>

            <div class="content-section" id="section-examenes">
                @include('sections.examenes')
            </div>

            <div class="content-section" id="section-usuarios">
                @include('sections.usuarios')
            </div>

            <div class="content-section" id="section-reportes">
                @include('sections.reportes')
            </div>

            <div class="content-section" id="section-configuracion">
                @include('sections.configuracion')
            </div>

            <div class="content-section" id="section-permisos">
                @include('sections.permisos')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar en móvil
            document.getElementById('sidebarToggle').addEventListener('click', function() {
                document.getElementById('sidebar').classList.toggle('show');
            });

            // Navegación SPA
            const navLinks = document.querySelectorAll('.sp-link');
            const contentSections = document.querySelectorAll('.content-section');

            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Remover active de todos los links
                    navLinks.forEach(l => l.classList.remove('active'));

                    // Agregar active al link clickeado
                    this.classList.add('active');

                    // Ocultar todas las secciones
                    contentSections.forEach(section => {
                        section.classList.remove('active');
                    });

                    // Mostrar sección correspondiente
                    const sectionId = 'section-' + this.getAttribute('data-section');
                    const targetSection = document.getElementById(sectionId);
                    if (targetSection) {
                        targetSection.classList.add('active');
                    }

                    // Cerrar sidebar en móvil
                    if (window.innerWidth <= 768) {
                        document.getElementById('sidebar').classList.remove('show');
                    }

                    // Actualizar URL sin recargar
                    const sectionName = this.getAttribute('data-section');
                    history.pushState(null, null, `#${sectionName}`);
                });
            });

            // Manejar navegación con botones atrás/adelante
            window.addEventListener('popstate', function() {
                const hash = window.location.hash.substring(1) || 'dashboard';
                showSection(hash);
            });

            // Cargar sección basada en hash de URL
            function showSection(sectionName) {
                // Remover active de todos los links
                navLinks.forEach(l => l.classList.remove('active'));

                // Agregar active al link correspondiente
                const correspondingLink = document.querySelector(`[data-section="${sectionName}"]`);
                if (correspondingLink) {
                    correspondingLink.classList.add('active');
                }

                // Ocultar todas las secciones
                contentSections.forEach(section => {
                    section.classList.remove('active');
                });

                // Mostrar sección correspondiente
                const sectionId = 'section-' + sectionName;
                const targetSection = document.getElementById(sectionId);
                if (targetSection) {
                    targetSection.classList.add('active');
                }
            }

            // Cargar sección inicial basada en hash
            const initialHash = window.location.hash.substring(1) || 'dashboard';
            showSection(initialHash);
        });
    </script>

    @yield('scripts')
</body>

</html>