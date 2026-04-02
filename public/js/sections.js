document.addEventListener('DOMContentLoaded', function () {

    async function loadSection(section) {
        const main = document.querySelector('#mainContent main');

        try {
            const response = await fetch(`/encuestas/public/menu/sections/${section}`, {
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html,application/json',
                },
                credentials: 'include'
            });

            if (response.status === 401 || response.status === 419) {
                window.location.href = '/encuestas/public/login';
                return;
            }

            if (!response.ok) throw new Error('Error ' + response.status);

            const html = await response.text();

            // 🚨 Detectar si Laravel devolvió login ANTES de procesar
            if (html.includes('<!DOCTYPE html') && html.toLowerCase().includes('login')) {
                console.warn('⚠️ Sesión expirada, redirigiendo...');
                window.location.href = '/encuestas/public/login';
                return;
            }

            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            // ✅ 1. LIMPIAR RECURSOS PREVIOS
            document.querySelectorAll('link[data-dynamic], style[data-dynamic], script[data-dynamic]')
                .forEach(el => el.remove());

            // ✅ 2. INSERTAR CONTENIDO HTML SIN SCRIPTS
            const contentWithoutScripts = html.replace(/<script\b[^>]*>[\s\S]*?<\/script>/gi, '');
            main.innerHTML = contentWithoutScripts;

            // ✅ 3. CARGAR ESTILOS
            const styles = doc.querySelectorAll('link[rel="stylesheet"], style');
            styles.forEach(style => {
                if (style.href) {
                    const newLink = document.createElement('link');
                    newLink.rel = 'stylesheet';
                    newLink.href = style.href + '?v=' + Date.now();
                    newLink.dataset.dynamic = 'true';
                    document.head.appendChild(newLink);
                } else {
                    const newStyle = document.createElement('style');
                    newStyle.textContent = style.textContent;
                    newStyle.dataset.dynamic = 'true';
                    document.head.appendChild(newStyle);
                }
            });

            // ✅ 4. CARGAR SCRIPTS
            const scripts = doc.querySelectorAll('script');
            scripts.forEach(script => {
                const newScript = document.createElement('script');
                newScript.dataset.dynamic = 'true';
                if (script.src) {
                    newScript.src = script.src + '?v=' + Date.now();
                    newScript.async = false;
                } else {
                    const safeCode = script.textContent
                        .replace(/\bconst\s+/g, 'var ')
                        .replace(/\blet\s+/g, 'var ');
                    newScript.textContent = `(async function() { ${safeCode} })();`;
                }
                document.body.appendChild(newScript);
            });

            // ✅ 5. DISPARAR EVENTO
            window.dispatchEvent(new CustomEvent('sectionLoaded', { 
                detail: { section: section } 
            }));

        } catch (error) {
            console.error('Error al cargar la sección:', error);
            main.innerHTML = `
                <div class="alert alert-danger">
                    <h5>Error al cargar la sección</h5>
                    <p>${error.message}</p>
                    <button onclick="loadSection('${section}')" class="btn btn-primary mt-2">Reintentar</button>
                </div>
            `;
        }
    }

    // Detectar clics en el menú
    document.querySelectorAll('.nav-link[data-section]').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const section = this.getAttribute('data-section');
            loadSection(section);

            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            this.classList.add('active');

            history.pushState({ section: section }, '', `#${section}`);
        });
    });

    // Botones atrás/adelante
    window.addEventListener('popstate', function(event) {
        if (event.state && event.state.section) {
            loadSection(event.state.section);
            document.querySelectorAll('.nav-link').forEach(l => {
                l.classList.toggle('active', l.getAttribute('data-section') === event.state.section);
            });
        }
    });

    // Cargar sección inicial
    const initialSection = window.location.hash ? window.location.hash.substring(1) : 'dashboard';
    loadSection(initialSection);

    document.querySelectorAll('.nav-link').forEach(l => {
        l.classList.toggle('active', l.getAttribute('data-section') === initialSection);
    });

    // Exponer loadSection globalmente por si se necesita desde otros scripts
    window.loadSection = loadSection;
});