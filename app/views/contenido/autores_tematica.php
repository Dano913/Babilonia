<?php
    include('../../config/config.php');
    include '../../config/sesion.php';
    include('../../controls/GETtematicas.php');
    include('../../controls/GETautores_tema.php');
    include('../../controls/GETgeneroid.php');  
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
    <section class="content-header" style="width: 90%; display: flex; flex-direction: column; align-items: center; margin-top: 20px;">
        <div class="text-center font-extrabold font-great-vibes" style="font-size: 80px; color: #fff;">
            <p>Novelistas que escribieron sobre <?php echo (htmlspecialchars($nombre_tematica)); ?> </p>
        </div>
        <?php if (count($autores) > 0): ?>
            <?php foreach ($autores as $autor): ?>
                <div  
                    style="margin-bottom: 20px; border: 1px solid rgb(45, 39, 39); height: 200px; width: 80vw; overflow: hidden; border-radius: 8px; background-color: #000; color: #fff; padding: 10px; transition: transform 0.3s ease, box-shadow 0.3s ease;"
                    data-nombre="<?php echo htmlspecialchars($autor['nombre']); ?>"
                    data-nacimiento="<?php echo $autor['nacimiento']; ?>"
                    data-fallecimiento="<?php echo !empty($autor['fallecimiento']) ? $autor['fallecimiento'] : '9999-12-31'; ?>"
                    data-numero_obras="<?php echo $autor['numero_obras']; ?>"
                    onmouseover="this.style.transform='scale(1.01)'; this.style.boxShadow='0 4px 20px rgb(45, 39, 39)'"
                    onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'"
                >
                    <a href="<?php echo $URL . '/app/views/contenido/autor.php?id=' . $autor['id']; ?>" style="text-decoration: none; color: inherit; display: flex; width: 100%;">
                        <div class="col-md-3" style="width: 280px; height: 175px; overflow: hidden; border-radius: 8px; border: 1px solid rgb(45, 39, 39); padding-left: 0;">
                            <img src="<?php echo $URL . '/app/public/images/autores'. '/' . strtolower($genero['nombre_genero']) . '/' . $autor['archivo'] . '.jpeg?v=' . time(); ?>" 
                                alt="Foto de <?php echo $autor['nombre']; ?>" 
                                style="width: 280px; object-fit: cover; border: 1px solid rgb(45, 39, 39);">
                        </div>
                        <div class="col-md-9" style="padding-left: 20px; display: flex; gap: 20px; font-size: 20px;">
                            <p style="margin: 0 0 5px 0;"><?php echo $autor['nombre']; ?></p>
                            <p style="margin: 0;">
                                <?php
                                    echo $autor['nacimiento'];
                                    if (!empty($autor['fallecimiento'])) {
                                        echo " &nbsp;&nbsp; - &nbsp;&nbsp; " . $autor['fallecimiento'];
                                    }
                                ?>
                            </p>
                            <p >
                                Número de obras: <?php echo $autor['numero_obras']; ?>
                            </p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No se encontraron autores para esta temática.</p>
        <?php endif; ?>
    </section>
</div>
<?php
    $content = ob_get_clean();
    include '../layouts/layout.php';
?>