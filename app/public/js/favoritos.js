// =====================
// Función de notificación
// =====================
function mostrarNotificacion(mensaje, color = '#4caf50') {
  const notificacionExistente = document.getElementById('notificacion');
  if (notificacionExistente) notificacionExistente.remove();

  const notif = document.createElement('div');
  notif.id = 'notificacion';
  notif.textContent = mensaje;
  Object.assign(notif.style, {
    position: 'fixed',
    bottom: '20px',
    right: '20px',
    backgroundColor: color,
    color: '#fff',
    padding: '10px 20px',
    borderRadius: '5px',
    boxShadow: '0 2px 6px rgba(0,0,0,0.3)',
    zIndex: 9999,
    fontSize: '16px'
  });
  document.body.appendChild(notif);
  setTimeout(() => notif.remove(), 3000);
}

// =====================
// Favoritos: Toggle con botón directo
// =====================
const BASE_URL = 'http://localhost/biblioteca_babilonia';

async function toggleFavorito(libroId) {
  const boton = document.querySelector(`button[data-libro-id="${libroId}"]`);
  if (!boton) return null;

  const accion = boton.classList.contains('favorito') ? 'quitar' : 'agregar';

  try {
    const response = await fetch(`${BASE_URL}/app/controls/GETfavs.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `libro_id=${encodeURIComponent(libroId)}&accion=${accion}`
    });

    const data = await response.json();

    if (data.success) {
      mostrarNotificacion(data.message, accion === 'agregar' ? '#4caf50' : '#f44336');
      return accion === 'agregar';
    } else {
      mostrarNotificacion(data.message, '#f44336');
      return null;
    }
  } catch (error) {
    console.error('Error en toggleFavorito:', error);
    mostrarNotificacion('Error de conexión con el servidor', '#f44336');
    return null;
  }
}

// =====================
// Favoritos: Quitar con confirmación
// =====================
function quitarFavorito(idObra, titulo) {
  if (confirm(`¿Estás seguro de que quieres quitar "${titulo}" de favoritos?`)) {
    fetch(`${BASE_URL}/app/controls/quitar_favorito.php`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: `obra_id=${encodeURIComponent(idObra)}`
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        mostrarNotificacion(`"${titulo}" fue quitado de favoritos.`, '#f44336');
        setTimeout(() => location.reload(), 1000);
      } else {
        alert('Error al quitar de favoritos.');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Error de conexión.');
    });
  }
}

// =====================
// Inicializar eventos de botones
// =====================
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('button[data-libro-id]').forEach(boton => {
    boton.addEventListener('click', async (event) => {
      event.preventDefault();
      event.stopPropagation();

      const libroId = boton.getAttribute('data-libro-id');
      mostrarNotificacion(`Procesando libro ${libroId}...`, '#2196f3');

      const resultado = await toggleFavorito(libroId);

      if (resultado === true) {
        boton.classList.add('favorito');
        boton.style.background = '#574604ff';
      } else if (resultado === false) {
        boton.classList.remove('favorito');
        boton.style.background = '#4f5663ff';
      }
    });
  });
});
