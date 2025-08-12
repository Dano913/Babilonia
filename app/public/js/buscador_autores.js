document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('buscador-autores');
    const contenedor = document.getElementById('contenedor-autores');
    
    // Verificar que los elementos existen
    if (!input || !contenedor) {
        console.error('Elementos no encontrados:', { input: !!input, contenedor: !!contenedor });
        return;
    }
    
    // Verificar que tenemos datos de autores
    if (typeof autores === 'undefined' || !Array.isArray(autores)) {
        console.error('Datos de autores no disponibles');
        return;
    }
    
    console.log('Buscador de autores inicializado con', autores.length, 'autores');
    
    input.addEventListener('input', () => {
        const valor = input.value.toLowerCase().trim();
        contenedor.innerHTML = '';
        
        if (!valor) {
            // Ocultar contenedor cuando no hay búsqueda
            contenedor.style.display = 'none';
            return;
        }
        
        const filtrados = autores.filter(a => {
            // Verificar que el autor tiene nombre antes de buscar
            if (!a.nombre) return false;
            return a.nombre.toLowerCase().includes(valor);
        });
        
        console.log(`Búsqueda: "${valor}" - ${filtrados.length} resultados`);
        
        if (filtrados.length === 0) {
            // Mostrar contenedor incluso si no hay resultados
            contenedor.style.display = 'flex';
            contenedor.innerHTML = '<p style="color: #fff; text-align: center; width: 100%; padding: 20px;">No se encontraron autores.</p>';
            return;
        }
        
        // IMPORTANTE: Mostrar el contenedor cuando hay resultados
        contenedor.style.display = 'flex';
        
        filtrados.forEach(autor => {
            const div = document.createElement('div');
            div.style.marginBottom = '20px';
            
            // Manejar el género de forma segura
            const genero = autor.genero ? autor.genero.toLowerCase() : 'default';
            const archivo = autor.archivo || 'default';
            const rutaImagen = `${baseURL}/app/public/images/autores/${genero}/${archivo}.jpeg?v=${Date.now()}`;
            const rutaImagenDefault = `${baseURL}/app/public/images/default-author.jpg`;
            
            div.innerHTML = `
                <a href="${baseURL}/app/views/contenido/autor.php?id=${autor.id}" style="text-decoration: none; color: inherit;">
                    <div class="autor-card" style="border: 2px solid rgb(43, 43, 43); border-radius: 8px; background-color: rgb(29, 39, 63); display: flex; width: 60vw; height: 100px; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease; align-items: center; padding: 0px 10px;">
                            <img src="${rutaImagen}" 
                                 alt="Foto de ${autor.nombre}" 
                                 style="width: 70px; height: 80px; object-fit: cover;" 
                                 onerror="this.src='${rutaImagenDefault}'; console.log('Error cargando imagen para ${autor.nombre}');">
                        <div style="padding: 20px; color: #fff; justify-content: start; display: flex; align-items: center; font-size: 25px; gap: 30px; flex: 1;">
                                <p style="font-size: 18px; color: #ccc; font-weight: bold;">${autor.nombre}</p>
                                <p style="font-size: 18px; color: #ccc;">
                                    ${autor.nacimiento || ''}${autor.fallecimiento ? ' - ' + autor.fallecimiento : ''}
                                </p>
                                ${autor.genero ? `<p style="font-size: 18px; color: #ccc;">Género: ${autor.genero}</p>` : ''}
                        </div>
                    </div>
                </a>
            `;
            
            // Añadir efecto hover
            const tarjetaDiv = div.querySelector('.autor-card');
            tarjetaDiv.addEventListener('mouseover', () => {
                tarjetaDiv.style.transform = 'scale(1.03)';
                tarjetaDiv.style.boxShadow = '0 4px 20px rgba(255,255,255,0.3)';
            });
            tarjetaDiv.addEventListener('mouseout', () => {
                tarjetaDiv.style.transform = 'scale(1)';
                tarjetaDiv.style.boxShadow = 'none';
            });
            
            contenedor.appendChild(div);
        });
    });
    
    // Ocultar resultados cuando se hace clic fuera del buscador
    document.addEventListener('click', (e) => {
        if (!input.contains(e.target) && !contenedor.contains(e.target)) {
            contenedor.style.display = 'none';
        }
    });
    
    // Mostrar contenedor cuando se hace foco en el input (si hay texto)
    input.addEventListener('focus', () => {
        if (input.value.trim()) {
            contenedor.style.display = 'flex';
        }
    });
});