<?php
    include('../../config/config.php');
    include '../../config/sesion.php';
    include('../../controls/GETautor_obras.php');
    ob_start();                      
?>

<div >
    <div style="display: flex; justify-content: center; align-items: center; padding: 10px;">
        <section style="width: 100%; display: flex; justify-content: center; align-items: center; flex-direction: column; color: #fff;">
            <h1 style="font-family: 'Montserrat'; font-weight:900; font-size: 60px; text-align: center; margin-top: 30px;">
                <?php echo $autor['nombre']; ?>
            </h1>

            <div style="padding: 30px; width: 90%; margin: 0 auto;">
                <div style="overflow: hidden;">
                    <div style="margin-bottom: 20px;">
                        <h1 style="font-size: 40px; margin: 0 0 20px 0;">Biografía</h1>
                        <div style="float: right; width: 400px; margin-left: 60px; margin-bottom: 20px;">
                            <img src="<?php echo $URL . '/app/public/images/autores'. '/' . strtolower($genero_nombre) . '/' . $autor['archivo'] . '.jpeg?v=' . time(); ?>" 
                                    alt="Foto de <?php echo $autor['nombre']; ?>" 
                                    style="width: 100%; height: auto; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.3);" />
                        </div>
                        <p style="font-size: 22px; line-height: 1.6; text-align: justify; margin-bottom: 20px;">
                            <?php echo nl2br($autor['biografia']); ?>
                        </p>
                    </div>
                </div>
            </div>
            <div style="height: 35%; width: 90%; display: flex; flex-direction: column; gap: 20px; padding: 30px;">
                <h1 style="font-size: 40px;">Obras</h1>
                <table style="width: 100%; border-collapse: collapse; font-size: 18px; line-height: 1.6;">
                    <tbody>
                        <?php if (count($obras) > 0): ?>
                            <?php foreach ($obras as $obra): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; margin-bottom: 20px; gap: 40px; align-items: flex-start;">
                                            <div style="display: flex; gap: 20px; margin-bottom: 10px;">
                                                <div style="display: flex; flex-direction: column; gap: 10px; align-items: start; font-size: 20px;">
                                                    <img 
                                                        src="<?php echo $URL . '/app/public/images/portada/' . strtolower($genero['nombre_genero']) . '/' . $obra['archivo'] . '.jpeg?v=' . time(); ?>" 
                                                        alt="Portada de <?php echo $obra['titulo']; ?>" 
                                                        style="width: auto; height: 200px; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);" 
                                                    />
                                                    <span style="display: flex; flex-direction: column;">
                                                        <strong>Autor:</strong> <?php echo $obra['autor']; ?>
                                                    </span>
                                                    <span style="display: flex; flex-direction: column;">
                                                        <strong>Publicación:</strong> <?php echo !empty($obra['anio']) ? $obra['anio'] : '-'; ?>
                                                    </span>
                                                    <span style="display: flex; flex-direction: column;">
                                                        <strong>Temática:</strong> <?php echo !empty($obra['tematica']) ? $obra['tematica'] : '-'; ?>
                                                    </span>
                                                </div>
                                                <div style="display: flex; flex-direction: column; font-size: 20px; line-height: 1.5; text-align: justify;">
                                                    <strong style="font-size: 30px;"><?php echo $obra['titulo']; ?></strong>
                                                    <?php echo !empty($obra['sinopsis']) ? nl2br($obra['sinopsis']) : 'Sin sinopsis disponible.'; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 8px;">Este autor no tiene obras registradas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
<?php
    $content = ob_get_clean();
    include '../layouts/layout.php';
?>
