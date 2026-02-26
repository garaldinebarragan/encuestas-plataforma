<div class="max-w-7xl mx-auto p-6">
    <!-- Menú de navegación responsivo -->
    <nav class="mb-8">
        <div class="flex items-center justify-between flex-wrap bg-indigo-600 p-4 rounded-lg">
            <div class="flex items-center flex-shrink-0 text-white mr-6">
                <span class="font-semibold text-xl tracking-tight">Panel</span>
            </div>
            <div class="block lg:hidden">
                <button id="menu-toggle"
                    class="flex items-center px-3 py-2 border rounded text-white border-white hover:text-indigo-200 hover:border-indigo-200 focus:outline-none">
                    <svg class="fill-current h-5 w-5" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <title>Menu</title>
                        <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z" />
                    </svg>
                </button>
            </div>
            <div id="menu-links" class="w-full block flex-grow lg:flex lg:items-center lg:w-auto hidden lg:block">
                <div class="text-sm lg:flex-grow">
                    <a href="#"
                        class="block mt-4 lg:inline-block lg:mt-0 text-white hover:text-indigo-200 mr-4">Permisos</a>
                    <a href="#"
                        class="block mt-4 lg:inline-block lg:mt-0 text-white hover:text-indigo-200 mr-4">Usuarios</a>
                    <a href="#"
                        class="block mt-4 lg:inline-block lg:mt-0 text-white hover:text-indigo-200 mr-4">Roles</a>
                    <a href="#"
                        class="block mt-4 lg:inline-block lg:mt-0 text-white hover:text-indigo-200">Reportes</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-semibold text-gray-800">Permisos</h2>
            <p class="text-sm text-gray-600">Asigna permisos a los roles desde esta sección.</p>
        </div>
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif
        <div class="w-80">
            <input id="permSearch" type="search" placeholder="Buscar permiso..."
                class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring" />
        </div>
    </div>

    <form action="{{ route('permisos.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="overflow-x-auto bg-white border rounded-lg shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Permiso</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Descripción</th>
                        @foreach ($roles as $role)
                            <th class="px-4 py-3 text-center text-sm font-medium text-gray-700">{{ $role->name }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody id="permTable" class="bg-white divide-y divide-gray-100">
                    @foreach ($permissions as $permission)
                        <tr data-search="{{ strtolower($permission->name . ' ' . ($permission->description ?? '')) }}">
                            <td class="px-4 py-3 text-sm text-gray-800">{{ $permission->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $permission->description ?? '-' }}</td>
                            @foreach ($roles as $role)
                                <td class="px-4 py-3 text-center">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="assign[{{ $role->id }}][]"
                                            value="{{ $permission->id }}" class="form-checkbox h-4 w-4 text-indigo-600"
                                            @if (isset($assigned[$role->id]) && in_array($permission->id, $assigned[$role->id])) checked @endif />
                                    </label>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-end">
            <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Guardar
                cambios</button>
        </div>
    </form>

    <script>
        // Menú hamburguesa
        (function() {
            const menuToggle = document.getElementById('menu-toggle');
            const menuLinks = document.getElementById('menu-links');
            if (menuToggle && menuLinks) {
                menuToggle.addEventListener('click', function() {
                    menuLinks.classList.toggle('hidden');
                });
            }
            // Filtro de permisos
            const input = document.getElementById('permSearch');
            const table = document.getElementById('permTable');
            if (input && table) {
                input.addEventListener('input', function() {
                    const q = this.value.trim().toLowerCase();
                    Array.from(table.querySelectorAll('tr')).forEach(tr => {
                        const hay = tr.getAttribute('data-search') || '';
                        tr.style.display = q === '' || hay.includes(q) ? '' : 'none';
                    });
                });
            }
        })();
    </script>
</div>
