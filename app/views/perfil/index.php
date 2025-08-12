<?php
    include('../../config/config.php');
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <?php include('../layouts/head.php'); ?>
        <title>Sistema de Farmacia</title>
    </head>
    
    <body class="hold-transition skin-blue sidebar-mini">

        <div class="wrapper">
            <?php include('../layouts/menu.php'); ?>
            <div class="content-wrapper">
                <section class=content-header>
                    <div class="panel panel-primary">
                        <div class="panel-heading">Listado de Usuarios</div>
                        <div class="panel-body" style="display: flex;">
                            <div style="position: relative; width: 200px; height: 200px; margin-right: 1vw; margin-left: 1vw;">
                                <form action="cambiar_foto.php" method="POST" enctype="multipart/form-data" id="formFoto">
                                    <label for="fotoInput" style="cursor: pointer; display: block; width: 100%; height: 100%;">
                                        <img 
                                            src="<?php 
                                                if (strpos($foto_perfil_sesion, '.') !== false) {
                                                    echo $URL . '/usuarios/update_usuarios/' . $foto_perfil_sesion;
                                                } else {
                                                    echo $genero_sesion == 'masculino' ? $URL.'/public/images/masculino.jpg' : $URL.'/public/images/femenino.jpg';
                                                }
                                            ?>" 
                                            alt="Foto de perfil" 
                                            style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%; display: block;"
                                        >
                                        <div 
                                            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; 
                                                background-color: rgba(0,0,0,0.4); border-radius: 50%; 
                                                opacity: 0; transition: opacity 0.3s; 
                                                display: flex; align-items: center; justify-content: center;"
                                            onmouseover="this.style.opacity='1'" 
                                            onmouseout="this.style.opacity='0'"
                                        >
                                            <i class="bi bi-pencil-fill" style="font-size: 2rem; color: white;"></i>
                                        </div>
                                    </label>
                                    <input type="file" name="foto" id="fotoInput" style="display: none;" onchange="document.getElementById('formFoto').submit()">
                                </form>
                            </div>
                            <table style="width: 100%; font-size: 20px; margin-left: 5vw; margin-right: 2vw;">
                                <tr>
                                    <td style="padding: 10px;"><b>Nombre</b></td>
                                    <td style="padding: 10px;"><?php echo $nombre_sesion;?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px;"><b>Email</b></td>
                                    <td style="padding: 10px;"><?php echo $email_sesion;?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px;"><b>Fecha de Nacimiento</b></td>
                                    <td style="padding: 10px;"><?php echo $fecha_nacimiento_sesion;?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px;"><b>Género</b></td>
                                    <td style="padding: 10px;"><?php echo $genero_sesion;?></td>
                                    <td style="text-align: right;"><a href="edit.php" title="Editar perfil">
                                        <i class="bi bi-pencil-fill" style="font-size: 3rem; color: black; cursor: pointer;"></i>
                                    </a></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
            <?php include('../layouts/footer.php'); ?>
        </div>
        <?php include('../layouts/links.php'); ?>
    </body>
</html>