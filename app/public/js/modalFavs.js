let botonFavoritoSeleccionado = null;

    function abrirModalConfirm(boton) {
        botonFavoritoSeleccionado = boton;
        const esFavorito = boton.classList.contains('favorito');
        const modal = document.getElementById('modalConfirmFavorito');
        const mensaje = document.getElementById('modalMensaje');

        mensaje.textContent = esFavorito ? '¿Quieres quitar este libro de favoritos?' : '¿Quieres añadir este libro a favoritos?';

        modal.style.display = 'flex';
    }

    document.getElementById('btnConfirm').addEventListener('click', function() {
        if (!botonFavoritoSeleccionado) return;

        const libroId = botonFavoritoSeleccionado.getAttribute('data-libro-id');
        const añadido = toggleFavorito(libroId);

        if (añadido) {
            botonFavoritoSeleccionado.classList.add('favorito');
        } else {
            botonFavoritoSeleccionado.classList.remove('favorito');
        }
        cerrarModal();

        // ALERTA con usuario y acción
        const accionTexto = añadido ? 'añadió' : 'quitó';
        alert(`Usuario "${usuarioActual}" ${accionTexto} "${tituloObra}" a favoritos.`);

        mostrarNotificacion(añadido ? 'Libro añadido a favoritos' : 'Libro quitado de favoritos', añadido ? '#4CAF50' : '#f44336');
    });

    document.getElementById('btnCancel').addEventListener('click', cerrarModal);

    function cerrarModal() {
        const modal = document.getElementById('modalConfirmFavorito');
        modal.style.display = 'none';
        botonFavoritoSeleccionado = null;
    }

    function mostrarNotificacion(mensaje, color = '#4caf50') {
        let notificacion = document.getElementById('notificacion');
        if (!notificacion) {
            notificacion = document.createElement('div');
            notificacion.id = 'notificacion';
            notificacion.style.position = 'fixed';
            notificacion.style.bottom = '20px';
            notificacion.style.right = '20px';
            notificacion.style.padding = '10px 20px';
            notificacion.style.color = '#fff';
            notificacion.style.borderRadius = '5px';
            notificacion.style.display = 'none';
            notificacion.style.zIndex = '10000';
            document.body.appendChild(notificacion);
        }

        notificacion.textContent = mensaje;
        notificacion.style.background = color;
        notificacion.style.display = 'block';

        setTimeout(() => {
            notificacion.style.display = 'none';
        }, 3000);
    }