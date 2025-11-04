<div class="sidebar position-fixed" id="sidebar" style="width: 250px; height: 100vh; background-color: #343a40;">
    <div class="sidebar-brand d-flex align-items-center justify-content-center p-4">
        <div class="sidebar-brand-icon text-white">
            <i class="fas fa-poll"></i>
        </div>
        <div class="sidebar-brand-text mx-3 text-white">Sistema de Encuestas</div>
    </div>

    <hr class="sidebar-divider my-0" />

    <div class="nav-item text-center p-3">
        <img class="img-profile rounded-circle" src="https://cdn-icons-png.flaticon.com/512/6073/6073874.png" width="60" />
        <h5 class="text-white">Bienvenido, {{ Auth::user()->name ?? 'Usuario' }}</h5>
        <p class="text-white-50">Rol: {{ Auth::user()->role ?? 'Administrador' }}</p>
    </div>

    <hr class="sidebar-divider" />

    <div class="sidebar-heading p-3">
        <span class="sidebar-text text-white">Administración</span>
    </div>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link sp-link {{ request()->is('dashboard') ? 'active' : '' }}"
                href="#"
                data-section="dashboard">
                <i class="fas fa-fw fa-tachometer-alt text-white"></i>
                <span class="sidebar-text text-white">Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link sp-link {{ request()->is('encuestas*') ? 'active' : '' }}"
                href="#"
                data-section="encuestas">
                <i class="fas fa-fw fa-poll text-white"></i>
                <span class="sidebar-text text-white">Encuestas</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link sp-link {{ request()->is('examenes*') ? 'active' : '' }}"
                href="#"
                data-section="examenes">
                <i class="fas fa-fw fa-question-circle text-white"></i>
                <span class="sidebar-text text-white">Exámenes</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link sp-link {{ request()->is('usuarios*') ? 'active' : '' }}"
                href="#"
                data-section="usuarios">
                <i class="fas fa-fw fa-users text-white"></i>
                <span class="sidebar-text text-white">Usuarios</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link sp-link {{ request()->is('reportes*') ? 'active' : '' }}"
                href="#"
                data-section="reportes">
                <i class="fas fa-fw fa-chart-bar text-white"></i>
                <span class="sidebar-text text-white">Reportes</span>
            </a>
        </li>
    </ul>

    <hr class="sidebar-divider" />

    <div class="sidebar-heading p-3">
        <span class="sidebar-text text-white">Configuración</span>
    </div>

    <ul class="nav flex-column mb-4">
        <li class="nav-item">
            <a class="nav-link sp-link {{ request()->is('ajustes*') ? 'active' : '' }}"
                href="#"
                data-section="ajustes">
                <i class="fas fa-fw fa-cog text-white"></i>
                <span class="sidebar-text text-white">Ajustes</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link sp-link {{ request()->is('permisos*') ? 'active' : '' }}"
                href="#"
                data-section="permisos">
                <i class="fas fa-fw fa-key text-white"></i>
                <span class="sidebar-text text-white">Permisos</span>
            </a>
        </li>
    </ul>
</div>