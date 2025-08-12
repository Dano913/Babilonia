<?php
    include('../../config/config.php');
    include '../../config/sesion.php';
    include('../../controls/GETobra.php');

    // Obtener nombre del usuario desde base de datos
    $usuario_nombre = 'Invitado';
    if (isset($_SESSION['u_usuario'])) {
        $stmtNombre = $pdo->prepare("SELECT nombre FROM tb_usuarios WHERE email = ? LIMIT 1");
        $stmtNombre->execute([$_SESSION['u_usuario']]);
        $usuarioData = $stmtNombre->fetch(PDO::FETCH_ASSOC);
        if ($usuarioData) {
            $usuario_nombre = $usuarioData['nombre'];
        }
    }

     // Agregar esto para obtener favoritos solo para mostrar el estado inicial
    $favs = [];
    if (isset($id_sesion)) {
        $stmtFavs = $pdo->prepare("SELECT libro_id FROM tb_favs WHERE usuario_id = ?");
        $stmtFavs->execute([$id_sesion]);
        $favs = $stmtFavs->fetchAll(PDO::FETCH_COLUMN);
    }

    $estadoLectura = null;
        if (isset($id_sesion)) {
            $stmtEstado = $pdo->prepare("SELECT estado FROM tb_lecturas WHERE usuario_id = ? AND libro_id = ?");
            $stmtEstado->execute([$id_sesion, $obra['id']]);
            $estadoLectura = $stmtEstado->fetchColumn();
        }

    ob_start();                    
    if (!isset($favs) || !is_array($favs)) {
        $favs = [];
    }

    // Procesar comentario si se ha enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_comentario']) && isset($id_sesion)) {
    $comentarioTexto = trim($_POST['comentario']);
    $nombreUsuario = $usuario_nombre ?? 'Anónimo';

    if (!empty($comentarioTexto)) {
        $stmtInsert = $pdo->prepare("INSERT INTO tb_comentarios (libro_id, usuario_id, usuario_nombre, comentario) VALUES (?, ?, ?, ?)");
        $stmtInsert->execute([$obra['id'], $id_sesion, $nombreUsuario, $comentarioTexto]);

        // Redirigir para evitar duplicado en recarga
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit();
    }
}

?>

<div>
    <div style="display: flex; justify-content: center; align-items: center; padding: 10px;">
        <section style="width: 100%; display: flex; justify-content: center; align-items: center; flex-direction: column; color: #fff;">
            <div style="display: flex; width: 100%; gap: 40px;">
                <div style="display: flex; flex-direction: column; gap: 20px; align-items: start; font-size: 17px; color:rgba(255, 255, 255, 0.78);">
                    <img 
                        src="<?php echo $URL . '/app/public/images/portada/' . strtolower($obra['genero']) . '/' . $obra['archivo'] . '.jpeg?v=' . time(); ?>" 
                        alt="Portada de <?php echo htmlspecialchars($obra['titulo']); ?>" 
                        style="width: 200px; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);" 
                    />
                    <span style="display: flex; gap: 10px;">
                        <strong>Autor:</strong> <?php echo htmlspecialchars($obra['autor']); ?>
                    </span>
                    <span style="display: flex; gap: 10px;">
                        <strong>Publicación:</strong> <?php echo !empty($obra['anio']) ? htmlspecialchars($obra['anio']) : '-'; ?>
                    </span>
                    <span style="display: flex; gap: 10px;">
                        <strong>Temática:</strong> <?php echo !empty($obra['tematica']) ? htmlspecialchars($obra['tematica']) : '-'; ?>
                    </span>
                </div>
                <div style="display: flex; flex-direction: column; font-size: 20px; line-height: 1.5; text-align: justify; color:rgba(255, 255, 255, 0.78);">
                    <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                        <strong style="font-size: 30px;"><?php echo htmlspecialchars($obra['titulo']); ?></strong>
                        <div style="display: flex; width: 300px; justify-content: space-between;">
                            <select name="estado_lectura_<?php echo $obra['id']; ?>" 
        class="select-estado-lectura"
        data-libro-id="<?php echo $obra['id']; ?>"
        style="background: #4f5663ff; color: white; border-radius: 10px; border: none; padding: 5px 10px; cursor: pointer;">
    <option value="" disabled selected>Selecciona estado</option>
    <option value="por_leer" <?php echo $estadoLectura === 'por_leer' ? 'selected' : ''; ?>>Quiero leer</option>
    <option value="en_proceso" <?php echo $estadoLectura === 'en_proceso' ? 'selected' : ''; ?>>Leyendo</option>
    <option value="leido" <?php echo $estadoLectura === 'leido' ? 'selected' : ''; ?>>Leído</option>
</select>

                            <button style="background: <?php echo in_array($obra['id'], $favs) ? '#e6c200' : '#4f5663ff'; ?>; border-radius: 10px; border: none; color: white; cursor: pointer; transition: background 0.2s; width: 40px;"
                                    data-libro-id="<?php echo $obra['id']; ?>"
                                    class="<?php echo in_array($obra['id'], $favs) ? 'favorito' : ''; ?>"
                                    onmouseover="this.children[0].style.color='#e6c200'"
                                    onmouseout="this.children[0].style.color='white'"
                                    onmousedown="this.children[0].style.color='#e6c200'"
                                    onmouseup="this.children[0].style.color='#e6c200'">
                                <i class="fa-solid fa-star"></i>
                            </button>
                            <button style="background: #4f5663ff; border-radius: 10px; border: none; color: white; cursor: pointer; transition: background 0.2s; width: 40px;"
                                onmouseover="this.children[0].style.color='#ff7b7b'" 
                                onmouseout="this.children[0].style.color='white'" 
                                onmousedown="this.children[0].style.color='#ff4c4c'" 
                                onmouseup="this.children[0].style.color='#ff7b7b'">
                                <i class="fa-solid fa-pencil"></i>
                            </button>
                        </div>
                    </div>
                    <?php echo !empty($obra['sinopsis']) ? nl2br(htmlspecialchars($obra['sinopsis'])) : 'Sin sinopsis disponible.'; ?>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Modal de confirmación -->
<div id="modalConfirmFavorito" style="display:none; position: fixed; top:0; left:0; width:100vw; height:100vh; background: rgba(0,0,0,0.6); justify-content: center; align-items: center; z-index: 9999;">
    <div style="background: #222; padding: 20px; border-radius: 10px; max-width: 400px; color: white; text-align: center;">
        <p id="modalMensaje" style="margin-bottom: 20px;">¿Quieres añadir este libro a favoritos?</p>
        <button id="btnConfirm" style="background: #4CAF50; border: none; color: white; padding: 10px 20px; margin-right: 10px; border-radius: 5px; cursor: pointer;">Sí</button>
        <button id="btnCancel" style="background: #f44336; border: none; color: white; padding: 10px 20px; border-radius: 5px; cursor: pointer;">No</button>
    </div>
</div>

<!-- Modal de confirmación de estado de lectura -->
<div id="modalConfirmEstado" style="display:none; position: fixed; top:0; left:0; width:100vw; height:100vh; background: rgba(0,0,0,0.6); justify-content: center; align-items: center; z-index: 10000;">
    <div style="background: #222; padding: 20px; border-radius: 10px; max-width: 400px; color: white; text-align: center;">
        <p id="modalMensajeEstado" style="margin-bottom: 20px;">Mensaje dinámico aquí</p>
        <button id="btnConfirmEstado" style="background: #4CAF50; border: none; color: white; padding: 10px 20px; margin-right: 10px; border-radius: 5px; cursor: pointer;">Sí</button>
        <button id="btnCancelEstado" style="background: #f44336; border: none; color: white; padding: 10px 20px; border-radius: 5px; cursor: pointer;">No</button>
    </div>
</div>

<!-- Sección de Comentarios -->
<div style="margin-top: 40px; width: 100%; color: white;">
    <h2>Comentarios</h2>

    <?php if (isset($id_sesion)) : ?>
        <p><strong>Escribiendo como:</strong> <?php echo htmlspecialchars($usuario_nombre); ?></p>
        <form method="POST" style="margin-top: 20px;">
            <textarea name="comentario" rows="4" required style="width: 100%; padding: 10px; border-radius: 5px; color: black; background: white;"></textarea>
            <button type="submit" name="enviar_comentario" style="margin-top: 10px; padding: 10px 20px; border: none; background: #4CAF50; color: white; border-radius: 5px;">Enviar comentario</button>
        </form>
    <?php else: ?>
        <p>Inicia sesión para dejar un comentario.</p>
    <?php endif; ?>

    <div style="margin-top: 30px;">
        <?php
            $stmtComentarios = $pdo->prepare("
                SELECT usuario_nombre, comentario, fecha
                FROM tb_comentarios
                WHERE libro_id = ?
                ORDER BY fecha DESC
            ");
            $stmtComentarios->execute([$obra['id']]);
            $comentarios = $stmtComentarios->fetchAll(PDO::FETCH_ASSOC);

            if ($comentarios):
                foreach ($comentarios as $comentario):
        ?>
            <div style="background: #333; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                <strong><?php echo htmlspecialchars($comentario['usuario_nombre'] ?? 'Anónimo'); ?></strong>
                <span style="font-size: 12px; color: #ccc;"><?php echo date('d M Y H:i', strtotime($comentario['fecha'])); ?></span>
                <p style="margin-top: 5px;"><?php echo nl2br(htmlspecialchars($comentario['comentario'])); ?></p>
            </div>
        <?php
                endforeach;
            else:
                echo "<p>Aún no hay comentarios.</p>";
            endif;
        ?>
    </div>
</div>

<script>
    const usuarioActual = "<?php echo addslashes($usuario_nombre); ?>";
    const tituloObra = "<?php echo addslashes($obra['titulo']); ?>";
</script>

<script src="<?php echo $URL; ?>/app/public/js/favoritos.js?v=<?php echo time(); ?>"></script>
<script src="<?php echo $URL; ?>/app/public/js/modalFavs.js?v=<?php echo time(); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectEstado = document.querySelector('select[name^="estado_lectura_"]');
    const modal = document.getElementById('modalConfirmEstado');
    const modalMensaje = document.getElementById('modalMensajeEstado');
    const btnConfirm = document.getElementById('btnConfirmEstado');
    const btnCancel = document.getElementById('btnCancelEstado');

    if (selectEstado) {
        let valorAnterior = selectEstado.value;

        selectEstado.addEventListener('change', function () {
            const libroId = this.name.split('_').pop();
            const nuevoEstado = this.value;

            // Mensajes según el estado
            let mensaje = '';
            switch (nuevoEstado) {
                case 'por_leer':
                    mensaje = `¿Quieres leer "${tituloObra}"?`;
                    break;
                case 'en_proceso':
                    mensaje = `¿Estás leyendo "${tituloObra}"?`;
                    break;
                case 'leido':
                    mensaje = `¿Has terminado de leer "${tituloObra}"?`;
                    break;
                default:
                    mensaje = `¿Confirmas este cambio?`;
            }

            modalMensaje.textContent = mensaje;
            modal.style.display = 'flex';

            // Confirmar
            btnConfirm.onclick = function () {
                modal.style.display = 'none';
                valorAnterior = nuevoEstado;

                // Enviar la petición
                fetch('<?php echo $URL; ?>/app/controls/actualizar_estado.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `libro_id=${encodeURIComponent(libroId)}&estado=${encodeURIComponent(nuevoEstado)}`
                })
                .then(response => response.text())
                .then(data => {
                    console.log('✅ Estado actualizado:', data);
                    alert('Respuesta del servidor: ' + data);  // <-- alerta para depurar
                })
                .catch(error => {
                    console.error('❌ Error al actualizar estado:', error);
                    alert('Error en la conexión: ' + error.message);
                });
            };

            // Cancelar
            btnCancel.onclick = function () {
                modal.style.display = 'none';
                // Revertir selección al valor anterior
                selectEstado.value = valorAnterior;
            };
        });
    }
});

</script>

<?php
    $content = ob_get_clean();
    include '../layouts/layout.php';
?>
