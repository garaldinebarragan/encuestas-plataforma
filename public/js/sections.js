document.addEventListener('DOMContentLoaded', function () {

    async function loadSection(section) {
        const main = document.querySelector('#mainContent main');

        try {
            const response = await fetch(`/encuestas/public/menu/sections/${section}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (!response.ok) throw new Error('Error ' + response.status);

            const html = await response.text();
            
            // Usar DOMParser para procesar todo el HTML
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // 👇 1. CARGAR ESTILOS CSS PRIMERO
            const styles = doc.querySelectorAll('link[rel="stylesheet"], style');
            styles.forEach(style => {
                if (style.href) {
                    // Es un link CSS externo
                    const newLink = document.createElement('link');
                    newLink.rel = 'stylesheet';
                    newLink.href = style.href + '?v=' + Date.now();
                    newLink.dataset.dynamic = 'true';
                    document.head.appendChild(newLink);
                } else {
                    // Es un style inline
                    const newStyle = document.createElement('style');
                    newStyle.textContent = style.textContent;
                    newStyle.dataset.dynamic = 'true';
                    document.head.appendChild(newStyle);
                }
            });

            // 👇 2. LIMPIAR RECURSOS PREVIOS
            document.querySelectorAll('link[data-dynamic], style[data-dynamic], script[data-dynamic]').forEach(el => el.remove());

            // 👇 3. INSERTAR EL CONTENIDO HTML (sin scripts para evitar duplicados)
            const contentWithoutScripts = html.replace(/<script\b[^>]*>[\s\S]*?<\/script>/gi, '');
            main.innerHTML = contentWithoutScripts;

            // 👇 4. CARGAR SCRIPTS DE FORMA SEGURA
            const scripts = doc.querySelectorAll('script');
            scripts.forEach(script => {
                const newScript = document.createElement('script');
                newScript.dataset.dynamic = 'true';
                
                if (script.src) {
                    // Script externo
                    newScript.src = script.src + '?v=' + Date.now();
                    newScript.async = false;
                } else {
                    // Script inline - usar Function para evitar conflictos de scope
                    try {
                        // Convertir const/let a var para evitar errores de redeclaración
                        const safeCode = script.textContent
                            .replace(/\bconst\s+/g, 'var ')
                            .replace(/\blet\s+/g, 'var ');
                        newScript.textContent = safeCode;
                    } catch (error) {
                        console.warn('Error procesando script inline:', error);
                        newScript.textContent = script.textContent;
                    }
                }
                
                document.body.appendChild(newScript);
            });

            // 👇 5. DISPARAR EVENTO PARA NOTIFICAR QUE LA SECCIÓN SE CARGÓ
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

            // Actualiza el enlace activo
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            
            // Actualizar URL sin recargar
            history.pushState({ section: section }, '', `#${section}`);
        });
    });

    // Manejar botones atrás/adelante del navegador
    window.addEventListener('popstate', function(event) {
        if (event.state && event.state.section) {
            loadSection(event.state.section);
            
            // Actualizar enlace activo
            document.querySelectorAll('.nav-link').forEach(l => {
                l.classList.toggle('active', l.getAttribute('data-section') === event.state.section);
            });
        }
    });

    // Cargar dashboard por defecto o desde URL
    const initialSection = window.location.hash ? window.location.hash.substring(1) : 'dashboard';
    loadSection(initialSection);
    
    // Actualizar enlace activo inicial
    document.querySelectorAll('.nav-link').forEach(l => {
        l.classList.toggle('active', l.getAttribute('data-section') === initialSection);
    });
});