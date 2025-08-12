document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('buscador-obras');
    const contenedor = document.getElementById('contenedor-obras');
    
    // Verificar que los elementos existen
    if (!input || !contenedor) {
        console.error('Elementos no encontrados:', { input: !!input, contenedor: !!contenedor });
        return;
    }
    
    // Verificar que tenemos datos de obras
    if (typeof obras === 'undefined' || !Array.isArray(obras)) {
        console.error('Datos de obras no disponibles');
        return;
    }
    
    console.log('Buscador de obras inicializado con', obras.length, 'obras');
    
    input.addEventListener('input', () => {
        const valor = input.value.toLowerCase().trim();
        contenedor.innerHTML = '';
        
        if (!valor) {
            // Ocultar contenedor cuando no hay búsqueda
            contenedor.style.display = 'none';
            return;
        }
        
        const filtrados = obras.filter(obra => {
            // Verificar que la obra tiene título antes de buscar
            if (!obra.titulo) return false;
            return obra.titulo.toLowerCase().includes(valor);
        });
        
        console.log(`Búsqueda: "${valor}" - ${filtrados.length} resultados`);
        
        if (filtrados.length === 0) {
            // Mostrar contenedor incluso si no hay resultados
            contenedor.style.display = 'flex';
            contenedor.innerHTML = '<p style="color: #fff; text-align: center; width: 100%; padding: 20px;">No se encontraron obras.</p>';
            return;
        }
        
        // IMPORTANTE: Mostrar el contenedor cuando hay resultados
        contenedor.style.display = 'flex';
        
        filtrados.forEach(obra => {
            const div = document.createElement('div');
            div.style.marginBottom = '20px';
            
            // Manejar el género y archivo de forma segura
            const genero = obra.genero ? obra.genero.toLowerCase() : 'default';
            const archivo = obra.archivo || 'default';
            const rutaImagen = `${baseURL}/app/public/images/portada/${genero}/${archivo}.jpeg?v=${Date.now()}`;
            const rutaImagenDefault = `${baseURL}/app/public/images/default-book.jpg`;
            
            div.innerHTML = `
                <a href="${baseURL}/app/views/contenido/obra.php?id=${obra.id}" style="text-decoration: none; color: inherit;">
                    <div class="obra-card" style="border: 2px solid rgb(43, 43, 43); border-radius: 8px; background-color: rgb(29, 39, 63); display: flex; width: 60vw; height: 100px; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease; align-items: center; padding: 0px 10px;">
                        <img src="${rutaImagen}" 
                             alt="Portada de ${obra.titulo}" 
                             style="width: 70px; height: 80px; object-fit: cover;" 
                             onerror="this.src='${rutaImagenDefault}'; console.log('Error cargando imagen para ${obra.titulo}');">
                        <div style="padding: 20px; color: #fff; justify-content: start; display: flex; flex-direction: column; flex: 1;">
                            <h2 style="margin: 0; font-size: 20px; font-weight: bold;">${obra.titulo}</h2>
                            <div style="display: flex; gap: 20px; align-items: start; margin-top: 5px;">
                                <p style="margin: 0; font-size: 16px; color: #ccc;">Autor: ${obra.autor || 'Desconocido'}</p>
                                <p style="margin: 0; font-size: 16px; color: #ccc;">Temática: ${obra.tematica || 'Sin especificar'}</p>
                            </div>
                        </div>
                    </div>
                </a>
            `;
            
            // Añadir efecto hover
            const tarjetaDiv = div.querySelector('.obra-card');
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