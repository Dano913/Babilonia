const tipoBusqueda = document.getElementById('tipo-busqueda');
const buscadorObras = document.getElementById('buscador-obras');
const buscadorAutores = document.getElementById('buscador-autores');
const contenedorObras = document.getElementById('contenedor-obras');
const contenedorAutores = document.getElementById('contenedor-autores');

tipoBusqueda.addEventListener('change', () => {
    const tipo = tipoBusqueda.value;

    if (tipo === 'obras') {
        buscadorObras.style.display = 'block';
        buscadorAutores.style.display = 'none';
        contenedorObras.style.display = 'flex';
        contenedorAutores.style.display = 'none';
    } else {
        buscadorObras.style.display = 'none';
        buscadorAutores.style.display = 'block';
        contenedorObras.style.display = 'none';
        contenedorAutores.style.display = 'flex';
    }
});
