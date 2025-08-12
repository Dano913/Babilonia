<?php
    include '../../config/config.php';
    include '../../config/sesion.php';
    include '../../controls/GETtematicas.php';
    include '../../controls/GETtitulos.php';
    include '../../controls/GETtematica.php';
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
    <section style="display: flex; align-items: center; flex-direction: column; width: 90%; margin-top: 35px;">        
        <div class="text-center font-extrabold font-great-vibes" style="font-size: 80px; color: #fff;">
            <?php echo htmlspecialchars($tematica['titulo']); ?>
        </div>
        <div class="text-center font-extrabold font-oleo-script" style="font-size: 35px; color:rgba(255, 255, 255, 0.78);">
            <?php echo htmlspecialchars($tematica['subtitulo']); ?>
        </div>

        <p style="font-size: 25px; color:rgba(255, 255, 255, 0.78); width: 100%; justify-content: center; text-align: justify; margin-top: 60px;">
            <?php echo nl2br($textoConDestacados);?>
        </p>
    </section>
</div>
<?php
    $content = ob_get_clean();
    include '../layouts/layout.php';
?>
