<?php
    include('../../config/config.php');
    include('../../config/sesion.php');
    include('../../controls/GETautores_genero.php');
    ob_start();
?>

<div style="display: flex; justify-content: center; align-items: center;">
    <div style="padding: 10px;">
        <section class="content-header">
            <div style="justify-content: center; display: flex; height: 150px; align-items: center;">
                <h1 style="font-size: 70px; font-family: 'Montserrat'; font-weight: 800; color: #fff;">AUTORES</h1>
            </div>            
            <div class="container" style="width: 80%;">
                <div id="botones-orden" style="display: flex; justify-content: center; align-items: center; gap: 90px; margin: 20px;">
                    <button style="width: 200px; height: 40px; font-size: 20px;" class="btn btn-primary" data-criterio="nombre" data-orden="asc">Nombre ↑</button>
                    <button style="width: 200px; height: 40px; font-size: 20px;" class="btn btn-primary" data-criterio="nacimiento" data-orden="asc">Nacimiento ↑</button>
                    <button style="width: 200px; height: 40px; font-size: 20px;" class="btn btn-primary" data-criterio="fallecimiento" data-orden="asc">Fallecimiento ↑</button>
                    <button style="width: 200px; height: 40px; font-size: 20px;" class="btn btn-primary" data-criterio="numero_obras" data-orden="asc">Obras ↑</button>
                        <input 
                        type="text" 
                        id="buscador-autores" 
                        placeholder="Buscar autor por nombre..." 
                        style="width: 200px; font-size: 16px; border-radius: 4px; padding: 8px; border: 1px solid #000;"
                    />
                </div>
                <div id="contenedor-autores" class="row">
                    <?php foreach($autores as $autor): ?>
                        <div class="col-md-3 tarjeta-autor"
                            data-nombre="<?php echo htmlspecialchars($autor['nombre']); ?>"
                            data-nacimiento="<?php echo $autor['nacimiento']; ?>"
                            data-fallecimiento="<?php echo !empty($autor['fallecimiento']) ? $autor['fallecimiento'] : '9999-12-31'; ?>"
                        >
                            <a href="<?php echo $URL . '/app/views/contenido/autor.php?id=' . $autor['id']; ?>" style="text-decoration: none; color: inherit;">
                                <div 
                                    style="
                                        margin: 10px; 
                                        border: 1px solid #ccc; 
                                        border-radius: 8px; 
                                        background-color: #000; 
                                        align-items: center; 
                                        display: flex; 
                                        flex-direction: column; 
                                        height: 250px; 
                                        overflow: hidden; 
                                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                                    "
                                    onmouseover="this.style.transform='scale(1.03)'; this.style.boxShadow='0 4px 20px rgba(255,255,255,0.3)'"
                                    onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'"
                                >
                                    <div style="overflow: hidden; width: 100%;">
                                        <img src="<?php echo $URL . '/app/public/images/autores/' . strtolower($genero['genero']) . '/' . $autor['archivo'] . '.jpeg?v=' . time(); ?>" alt="Foto de <?php echo $autor['nombre']; ?>" style="width:100%; background-color: #000; z-index: 1;">
                                    </div>
                                    <div style="height: 100px; color: #fff; justify-content: center; display: flex; flex-direction: column; align-items: center; font-size: 25px;">
                                        <p style="margin-top: 10px; background-color: #000; z-index: 10; height: 35px;"><?php echo $autor['nombre']; ?></p>
                                        <p>
                                            <?php
                                                echo $autor['nacimiento'];
                                                if (!empty($autor['fallecimiento'])) {
                                                    echo " &nbsp;&nbsp; - &nbsp;&nbsp; " . $autor['fallecimiento'];
                                                }
                                            ?>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>
</div>
<script src="<?= $URL ?>/app/public/js/botones-orden.js?v=<?= time() ?>"></script>
<?php
    $content = ob_get_clean();
    include '../layouts/layout.php';
?>