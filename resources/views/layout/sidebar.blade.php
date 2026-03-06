<div class="sidebar position-fixed" style="width: 250px; height: 100vh; background-color: #0d1d64ff; overflow-y: auto;">
    <!-- Header del sidebar -->
    <div class="sidebar-brand d-flex align-items-center p-3">
        <div class="sidebar-brand-icon text-white me-2">
            <i class="fas fa-poll fa-2x"></i>
        </div>
        <div class="sidebar-brand-text text-white h5 mb-0 d-none d-md-block">
            Sistema de Encuestas
        </div>
    </div>

    <hr class="sidebar-divider my-0" />

    <!-- Información del usuario -->
    <div class="nav-item text-center p-3">
        <img class="img-profile rounded-circle" src="https://cdn-icons-png.flaticon.com/512/6073/6073874.png"
            width="60" />

        @auth
            <h6 class="text-white mt-2 mb-1">{{ auth()->user()->nombre }}</h6>
            <p class="text-white-50 small mb-0">
                <i class="fas fa-user-tag me-1"></i>
                {{ auth()->user()->getRoleNames()->first() ?? 'Sin rol' }}
            </p>
        @else
            <h6 class="text-white mt-2 mb-1">Invitado</h6>
            <p class="text-white-50 small mb-0">
                <a href="{{ route('login') }}" class="text-white-50">
                    <i class="fas fa-sign-in-alt me-1"></i> Iniciar sesión
                </a>
            </p>
        @endauth
    </div>

    <hr class="sidebar-divider" />

    <!-- Menú de navegación -->
    <div class="sidebar-heading px-3 py-2">
        <span class="text-white small fw-bold">Administración</span>
    </div>

    <ul class="nav flex-column">
        @can('ver dashboard')
            <li class="nav-item">
                <a class="nav-link sp-link d-flex align-items-center px-3 py-2" href="#" data-section="dashboard">
                    <i class="fas fa-fw fa-tachometer-alt text-white me-3"></i>
                    <span class="text-white">Dashboard</span>
                </a>
            </li>
        @endcan

        @can('ver encuestas')
            <li class="nav-item">
                <a class="nav-link sp-link d-flex align-items-center px-3 py-2" href="#" data-section="encuestas">
                    <i class="fas fa-fw fa-poll text-white me-3"></i>
                    <span class="text-white">Encuestas</span>
                </a>
            </li>
        @endcan

        @can('ver examenes')
            <li class="nav-item">
                <a class="nav-link sp-link d-flex align-items-center px-3 py-2" href="#" data-section="examenes">
                    <i class="fas fa-fw fa-question-circle text-white me-3"></i>
                    <span class="text-white">Exámenes</span>
                </a>
            </li>
        @endcan

        @can('ver usuarios')
            <li class="nav-item">
                <a class="nav-link sp-link d-flex align-items-center px-3 py-2" href="#" data-section="usuarios">
                    <i class="fas fa-fw fa-users text-white me-3"></i>
                    <span class="text-white">Usuarios</span>
                </a>
            </li>
        @endcan

        @can('ver reportes')
            <li class="nav-item">
                <a class="nav-link sp-link d-flex align-items-center px-3 py-2" href="#" data-section="reportes">
                    <i class="fas fa-fw fa-chart-bar text-white me-3"></i>
                    <span class="text-white">Reportes</span>
                </a>
            </li>
        @endcan
    </ul>

    <hr class="sidebar-divider" />

    <div class="sidebar-heading px-3 py-2">
        <span class="text-white small fw-bold">Configuración</span>
    </div>

    <ul class="nav flex-column mb-4">
        <li class="nav-item">
            <a class="nav-link sp-link d-flex align-items-center px-3 py-2" href="#" data-section="ajustes">
                <i class="fas fa-fw fa-cog text-white me-3"></i>
                <span class="text-white">Ajustes</span>
            </a>
        </li>

        @can('gestionar permisos')
            <li class="nav-item">
                <a class="nav-link sp-link d-flex align-items-center px-3 py-2" href="#" data-section="permisos">
                    <i class="fas fa-fw fa-key text-white me-3"></i>
                    <span class="text-white">Permisos</span>
                </a>
            </li>
        @endcan
    </ul>
</div>
