
document.addEventListener('DOMContentLoaded', function() {
    // Función para cargar sección
    function loadSection(url) {
        fetch(url)
            .then(response => response.text())
            .then(html => {
                document.querySelector('#mainContent main').innerHTML = html;
            })
            .catch(error => {
                console.error('Error cargando la sección:', error);
            });
    }

    // Event listener para los enlaces del sidebar
    document.querySelectorAll('.nav-link[data-section]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const section = this.getAttribute('data-section');
            loadSection(`/menu/sections/${section}`);
            
            // Actualizar enlaces activos
            document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Cargar dashboard por defecto
    if (window.location.pathname === '/' || window.location.pathname === '/menu') {
        loadSection('/menu/sections/dashboard');
    }
});
