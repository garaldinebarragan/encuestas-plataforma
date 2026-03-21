<div class="sidebar position-fixed"
    style="width: 250px; height: 100vh; background-color: #1E2A3A; display: flex; flex-direction: column;">

    <hr class="sidebar-divider my-0" />

    {{-- Información del usuario --}}
    <div class="nav-item p-3" style="border-bottom: 1px solid rgba(255,255,255,0.07);">
        <div class="d-flex align-items-center gap-2">

            <div
                style="width: 40px; height: 40px; border-radius: 50%; flex-shrink: 0;
                background: rgba(79,106,240,0.25); display: flex; align-items: center;
                justify-content: center; font-size: 20px; font-weight: 600; color: #7B96F5;">
                @auth
                    {{ strtoupper(substr(auth()->user()->nombre, 0, 1)) }}{{ strtoupper(substr(explode(' ', auth()->user()->nombre)[1] ?? '', 0, 1)) }}
                @else
                    GU
                @endauth
            </div>

            <div style="overflow: hidden;">
                @auth
                    <div
                        style="font-size: 13px; font-weight: 700; color: #E2E8F0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ auth()->user()->nombre }}
                    </div>
                    <div style="font-size: 13px; color: rgba(255,255,255,0.35); margin-top: 1px;">
                        <i class="fas fa-user-tag me-1"></i>
                        {{ auth()->user()->getRoleNames()->first() ?? 'Sin rol' }}
                    </div>
                @else
                    <div style="font-size: 17px; font-weight: 500; color: #E2E8F0;">Invitado</div>
                    <div style="font-size: 10px; margin-top: 1px;">
                        <a href="{{ route('login') }}" style="color: rgba(255,255,255,0.35); text-decoration: none;">
                            <i class="fas fa-sign-in-alt me-1"></i> Iniciar sesión
                        </a>
                    </div>
                @endauth
            </div>

        </div>
    </div>

    {{-- Menú principal (ocupa todo el espacio disponible) --}}
    <div style="flex: 1; overflow-y: auto;">

        <hr class="sidebar-divider" />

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

        <ul class="nav flex-column">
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

    {{-- Cerrar sesión — siempre pegado al fondo --}}
    <div style="border-top: 1px solid rgba(255,255,255,0.07);">
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="nav-link sp-link d-flex align-items-center px-3 py-2 w-100 border-0"
                style="background: none; color: #ffffff;">
                <i class="fas fa-fw fa-sign-out-alt me-3" style="color: #ffffff;"></i>
                <span>Cerrar Sesión</span>
            </button>
        </form>
    </div>

</div>
