<?php
    include('../../config/config.php');
    include('../../controls/GETtematica.php');
    include('../../controls/GETtematicas.php');
    include '../../config/sesion.php';
    ob_start();
?>

<div style="display: flex; flex-direction: column; justify-content: center; align-items: center;">
    <nav style="width: 90%; display: flex; justify-content: space-between; align-items: center;">
        <div style="width: 10%;">

        </div>
        <ul style="list-style: none; padding: 0; margin: 0; display: flex; gap: 40px; justify-content: center;">
            <li>
            <a href="<?php echo $URL;?>/app/views/contenido/obras_tematica.php?id=<?php echo $tematica['id']; ?>"
                style="display: inline-block; padding: 5px 10px; font-weight: 600; font-size: 18px; text-decoration: none; border: 2px solid transparent; border-radius: 8px; background-color: rgb(0, 0, 0); color: #3498db; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);"
                onmouseover="this.style.borderColor='#0056b3';"
                onmouseout="this.style.borderColor='transparent';">
                Obras
            </a>
            </li>
            <li>
            <a href="<?php echo $URL;?>/app/views/contenido/tematica.php?id=<?php echo $tematica['id']; ?>"
                style="display: inline-block; padding: 5px 10px; font-weight: 600; font-size: 18px; text-decoration: none; border: 2px solid transparent; border-radius: 8px; background-color: rgb(0, 0, 0); color: #3498db; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);"
                onmouseover="this.style.borderColor='#0056b3';"
                onmouseout="this.style.borderColor='transparent';">
                Contexto
            </a>
            </li>
            <li>
            <a href="<?php echo $URL;?>/app/views/contenido/autores_tematica.php?id=<?php echo $tematica['id']; ?>"
                style="display: inline-block; padding: 5px 10px; font-weight: 600; font-size: 18px; text-decoration: none; border: 2px solid transparent; border-radius: 8px; background-color: rgb(0, 0, 0); color: #3498db; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);"
                onmouseover="this.style.borderColor='#0056b3';"
                onmouseout="this.style.borderColor='transparent';">
                Autores
            </a>
            </li>
        </ul>
        <form method="get" action="" style="width: 10%; display: flex; justify-content: center;">
            <select id="tematicaSelect" name="id" onchange="this.form.submit()" style="padding: 5px 1px; font-weight: 600; font-size: 18px; outline: none; border: none; border-radius: 8px; background-color:rgb(0, 0, 0);color: #3498db; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);" onmouseover="this.style.borderColor='#0056b3';" onmouseout="this.style.borderColor='#007BFF';">
                <?php if (isset($tematicas_mismo_genero)): ?>
                    <?php foreach ($tematicas_mismo_genero as $tema): ?>
                        <option style="font-weight: 600;" value="<?php echo $tema['id']; ?>" <?php if ($tema['id'] == $tematica['id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($tema['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </form>
    </nav>
    <section class="content-header py-10" style="display: flex; align-items: center; flex-direction: column; width: 90%; margin-top: 20px;">  
        <div class="text-center font-extrabold font-great-vibes" style="font-size: 80px; color: #fff;">   
        <p>Obras sobre <?= htmlspecialchars($tematica_seleccionada['nombre']) ?> </p>
        </div>
        <?php if (count($obras) > 0): ?>
            <?php foreach ($obras as $obra): ?>
                <div style="display: flex; width: 80%; margin-bottom: 50px; gap: 40px; align-items: flex-start;">
                    <div style="display: flex; width: 100%; gap: 40px;">
                        <div style="display: flex; flex-direction: column; gap: 20px; align-items: start; font-size: 17px; color:rgba(255, 255, 255, 0.78);">
                            <img 
                                src="<?php echo $URL . '/app/public/images/portada/' . strtolower($obra['genero']) . '/' . $obra['archivo'] . '.jpeg?v=' . time(); ?>" 
                                alt="Portada de <?php echo htmlspecialchars($obra['titulo']); ?>" 
                                style="width: auto; width: 200px; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);" 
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
                            <strong style="font-size: 30px;"><?php echo htmlspecialchars($obra['titulo']); ?></strong>
                            <?php echo !empty($obra['sinopsis']) ? nl2br(htmlspecialchars($obra['sinopsis'])) : 'Sin sinopsis disponible.'; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="font-size: 20px;">No hay obras disponibles.</p>
        <?php endif; ?>
    </section>
</div>
<?php
    $content = ob_get_clean();
    include '../layouts/layout.php';
?>