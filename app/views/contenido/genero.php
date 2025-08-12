<?php 
  include '../../config/config.php';
  include '../../controls/GETgenero.php';
  include '../../config/sesion.php';
  ob_start();
?>

<div class="container" style="width: 80%;">
  <div style="margin-bottom: 60px;">
    <h1 class="text-center font-great-vibes" style="font-size: 80px; color: #fff; margin-top: 20px;">
      Temáticas de <?= htmlspecialchars($genero_nombre) ?>
    </h1>
  </div>
  <?php if (!empty($tematicas)): ?>
    <div class="row">
      <?php foreach($tematicas as $tema): ?>
        <div class="col-md-4">
          <a href="<?= $URL ?>/app/views/contenido/tematica.php?id=<?= $tema['id'] ?>" style="text-decoration: none; color: inherit;">
            <div style="margin: 10px; border: 1px solid rgb(45, 39, 39); border-radius: 8px; background-color: #000; display: flex; flex-direction: column; height: 300px; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease;"
              onmouseover="this.style.transform='scale(1.03)'; this.style.boxShadow='0 4px 20px rgb(45, 39, 39)'"
              onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'">
              <div style="height: 220px; overflow: hidden;">
                <img
                  src="<?= $URL ?>/app/public/images/tematicas/<?= $tema['archivo'] ?>.jpeg?v=<?= time() ?>"
                  alt="Imagen de <?= htmlspecialchars($tema['nombre']) ?>"
                  style="width: 100%; height: 100%; object-fit: cover; object-position: center;"
                  onerror="this.src='<?= $URL ?>/public/images/default-tematica.jpg'">
              </div>
              <div style="color: #fff; display: flex; justify-content: center; align-items: center; flex: 1;">
                <h1 style="background-color: #000; z-index: 10; font-size: 24px; text-align: center; padding: 10px;">
                  <?= htmlspecialchars($tema['nombre']) ?>
                </h1>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
  <?php endif; ?>
</div>
<?php
  $content = ob_get_clean();
  include '../layouts/layout.php';
?>
