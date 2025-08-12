document.getElementById('botones-orden').addEventListener('click', function(e) {
    if (e.target.tagName !== 'BUTTON') return;

    const boton = e.target;
    const criterio = boton.dataset.criterio;
    let orden = boton.dataset.orden;

    // Alternar orden
    orden = orden === 'asc' ? 'desc' : 'asc';
    boton.dataset.orden = orden;
    boton.textContent = `${capitalize(criterio.replace('_', ' '))} ${orden === 'asc' ? '↑' : '↓'}`;

    const contenedor = document.getElementById('contenedor-autores');
    const tarjetas = Array.from(contenedor.querySelectorAll('.tarjeta-autor'));

    tarjetas.sort((a, b) => {
        let valA = a.dataset[criterio];
        let valB = b.dataset[criterio];

        if (criterio === 'numero_obras') {
            valA = parseInt(valA) || 0;
            valB = parseInt(valB) || 0;
            return orden === 'asc' ? valA - valB : valB - valA;
        }

        if (criterio === 'nacimiento' || criterio === 'fallecimiento') {
            const dateA = new Date(valA);
            const dateB = new Date(valB);
            if (isNaN(dateA)) return 1;
            if (isNaN(dateB)) return -1;
            return orden === 'asc' ? dateA - dateB : dateB - dateA;
        }

        if (criterio === 'nombre') {
            return orden === 'asc' ? valA.localeCompare(valB) : valB.localeCompare(valA);
        }

        return 0;
    });

    tarjetas.forEach(tarjeta => contenedor.appendChild(tarjeta));
});

function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

document.getElementById('buscador-autores').addEventListener('input', function(e) {
    const texto = e.target.value.toLowerCase();
    const tarjetas = document.querySelectorAll('.tarjeta-autor');

    tarjetas.forEach(tarjeta => {
        const nombre = tarjeta.dataset.nombre.toLowerCase();
        if (nombre.includes(texto)) {
            tarjeta.style.display = 'block';
        } else {
            tarjeta.style.display = 'none';
        }
    });
});