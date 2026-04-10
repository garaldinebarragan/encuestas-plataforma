document.addEventListener('DOMContentLoaded', function () {

    const BASE_URL = window.BASE_URL || '/encuestas';

    async function loadSection(section) {
        const main = document.querySelector('#mainContent main');

        try {
            const token = localStorage.getItem('token');

            const response = await fetch(`${BASE_URL}/menu/sections/${section}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html',
                    ...(token ? { 'Authorization': `Bearer ${token}` } : {})
                }
            });

            if (response.status === 401 || response.status === 419) {
                localStorage.removeItem('token');
                window.location.href = `${BASE_URL}/login`;
                return;
            }

            if (!response.ok) throw new Error('Error ' + response.status);

            const html = await response.text();

            // Detectar redirección al login
            if (html.includes('id="loginForm"')) {
                localStorage.removeItem('token');
                window.location.href = `${BASE_URL}/login`;
                return;
            }

            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            // 1. Limpiar recursos previos
            document.querySelectorAll('[data-dynamic]').forEach(el => el.remove());

            // 2. Insertar HTML sin scripts
            main.innerHTML = html.replace(/<script\b[^>]*>[\s\S]*?<\/script>/gi, '');

            // 3. Cargar estilos
            doc.querySelectorAll('link[rel="stylesheet"], style').forEach(style => {
                if (style.href) {
                    const newLink = document.createElement('link');
                    newLink.rel = 'stylesheet';
                    newLink.href = style.href;
                    newLink.dataset.dynamic = 'true';
                    document.head.appendChild(newLink);
                } else if (style.textContent.trim()) {
                    const newStyle = document.createElement('style');
                    newStyle.textContent = style.textContent;
                    newStyle.dataset.dynamic = 'true';
                    document.head.appendChild(newStyle);
                }
            });

            // 4. Ejecutar scripts inline con new Function (evita errores de appendChild)
            doc.querySelectorAll('script').forEach(script => {
                if (script.src) {
                    const newScript = document.createElement('script');
                    newScript.src = script.src;
                    newScript.async = false;
                    newScript.dataset.dynamic = 'true';
                    document.body.appendChild(newScript);
                } else if (script.textContent.trim()) {
                    try {
                        new Function(script.textContent)();
                    } catch (err) {
                        console.warn('Script inline error:', err);
                    }
                }
            });

            // 5. Notificar
            window.dispatchEvent(new CustomEvent('sectionLoaded', {
                detail: { section }
            }));

        } catch (error) {
            console.error('Error al cargar sección:', error);
            main.innerHTML = `
                <div class="alert alert-danger">
                    <h5>Error al cargar la sección</h5>
                    <p>${error.message}</p>
                    <button onclick="window.loadSection('${section}')" class="btn btn-primary mt-2">
                        Reintentar
                    </button>
                </div>
            `;
        }
    }

    window.loadSection = loadSection;

    // Clics en el menú
    document.querySelectorAll('.nav-link[data-section]').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const section = this.getAttribute('data-section');
            loadSection(section);
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            history.pushState({ section }, '', `#${section}`);
        });
    });

    // Botones atrás/adelante
    window.addEventListener('popstate', function (event) {
        if (event.state?.section) {
            loadSection(event.state.section);
            document.querySelectorAll('.nav-link').forEach(l => {
                l.classList.toggle('active', l.getAttribute('data-section') === event.state.section);
            });
        }
    });

    // Sección inicial
    const initialSection = window.location.hash
        ? window.location.hash.substring(1)
        : 'dashboard';

    loadSection(initialSection);

    document.querySelectorAll('.nav-link').forEach(l => {
        l.classList.toggle('active', l.getAttribute('data-section') === initialSection);
    });
});