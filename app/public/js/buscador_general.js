document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('buscador-general');
    const selector = document.getElementById('tipo-busqueda');
    const contAutores = document.getElementById('contenedor-autores');
    const contObras = document.getElementById('contenedor-obras');

    input.addEventListener('input', () => {
        const valor = input.value.toLowerCase().trim();

        if (selector.value === 'autor') {
            contAutores.innerHTML = '';

            if (!valor) return;

            const filtrados = autores.filter(a =>
                a.nombre.toLowerCase().includes(valor)
            );

            if (filtrados.length === 0) {
                contAutores.innerHTML = '<p style="color: #fff;">No se encontraron autores.</p>';
                return;
            }

            filtrados.forEach(autor => {
                const div = document.createElement('div');
                div.style.marginBottom = '20px';

                div.innerHTML = `
                    <a href="${baseURL}/app/views/contenido/autor.php?id=${autor.id}" style="text-decoration: none; color: inherit;">
                        <div style="margin: 10px; border: 2px solid rgb(88, 88, 88); border-radius: 8px; background-color: #000; display: flex; width: 1000px; height: 250px; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                            <div style="overflow: hidden; width: 40%; display: flex; align-items: center;">
                                <img src="${baseURL}/app/public/images/autores/${autor.genero.toLowerCase()}/${autor.archivo}.jpeg?v=${Date.now()}" alt="Foto de ${autor.nombre}" style="width:100%;">
                            </div>
                            <div style="padding: 20px; height: 100px; color: #fff; justify-content: center; display: flex; align-items: center; font-size: 25px; gap: 30px;">
                                <p>${autor.nombre}</p>
                                <p>${autor.nacimiento}${autor.fallecimiento ? ' - ' + autor.fallecimiento : ''}</p>
                            </div>
                        </div>
                    </a>
                `;

                const tarjetaDiv = div.querySelector('div');
                tarjetaDiv.addEventListener('mouseover', () => {
                    tarjetaDiv.style.transform = 'scale(1.03)';
                    tarjetaDiv.style.boxShadow = '0 4px 20px rgba(255,255,255,0.3)';
                });
                tarjetaDiv.addEventListener('mouseout', () => {
                    tarjetaDiv.style.transform = 'scale(1)';
                    tarjetaDiv.style.boxShadow = 'none';
                });

                contAutores.appendChild(div);
            });
        }

        // ----------------------------------------
        // BÚSQUEDA DE OBRAS (si el selector está en "obra")
        // ----------------------------------------
        else if (selector.value === 'obra') {
            contObras.innerHTML = '';

            if (!valor) return;

            const filtradas = obras.filter(o =>
                o.nombre.toLowerCase().includes(valor)
            );

            if (filtradas.length === 0) {
                contObras.innerHTML = '<p style="color: #fff;">No se encontraron obras.</p>';
                return;
            }

            filtradas.forEach(obra => {
                const div = document.createElement('div');
                div.style.marginBottom = '20px';

                div.innerHTML = `
                    <a href="${baseURL}/app/views/contenido/obra.php?id=${obra.id}" style="text-decoration: none; color: inherit;">
                        <div style="margin: 10px; border: 2px solid rgb(88, 88, 88); border-radius: 8px; background-color: #000; display: flex; width: 1000px; height: 250px; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                            <div style="overflow: hidden; width: 40%; display: flex; align-items: center;">
                                <img src="${baseURL}/app/public/images/obras/${obra.genero.toLowerCase()}/${obra.archivo}.jpeg?v=${Date.now()}" alt="Portada de ${obra.nombre}" style="width:100%;">
                            </div>
                            <div style="padding: 20px; height: 100px; color: #fff; justify-content: center; display: flex; align-items: center; font-size: 25px; gap: 30px;">
                                <p>${obra.nombre}</p>
                                <p>${obra.autor}</p>
                            </div>
                        </div>
                    </a>
                `;

                const tarjetaDiv = div.querySelector('div');
                tarjetaDiv.addEventListener('mouseover', () => {
                    tarjetaDiv.style.transform = 'scale(1.03)';
                    tarjetaDiv.style.boxShadow = '0 4px 20px rgba(255,255,255,0.3)';
                });
                tarjetaDiv.addEventListener('mouseout', () => {
                    tarjetaDiv.style.transform = 'scale(1)';
                    tarjetaDiv.style.boxShadow = 'none';
                });

                contObras.appendChild(div);
            });
        }
    });
});
