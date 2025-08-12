<?php
include('../app/config/config.php');


session_start();
if(isset($_SESSION['u_usuario'])){
    //echo "existe la sesion";
    //echo "Bienvenido ".$_SESSION['u_usuario'];
    
    $email_sesion = $_SESSION['u_usuario'];
    $query_sesion = $pdo->prepare("SELECT * FROM tb_usuarios WHERE email = '$email_sesion' AND estado = '1'");
    $query_sesion->execute();
    $sesion_usuarios = $query_sesion->fetchAll(PDO::FETCH_ASSOC);
    foreach($sesion_usuarios as $sesion_usuario){
        $id_sesion = $sesion_usuario['id'];
        $nombre_sesion = $sesion_usuario['nombre'];
        $fecha_nacimiento_sesion = $sesion_usuario['fecha_nacimiento'];
        $email_sesion = $sesion_usuario['email'];
        $foto_perfil_sesion = $sesion_usuario['foto_perfil'];
        $genero_sesion = $sesion_usuario['genero'];
    }

    ?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <?php include('../layout/head.php'); ?>
        <title>Sistema de Farmacia</title>
    </head>
    
    <body class="hold-transition skin-blue sidebar-mini">

        <div class="wrapper">
            <?php include('../layout/menu.php'); ?>
            <div class="content-wrapper">
                <section class=content-header>
                    <div class="panel panel-primary">
                        <div class="panel-heading">Listado de Usuarios</div>
                        <div class="panel-body" style="display: flex; flex-direction: column;">
                            <div style="display: flex; width: 200px; height: 300px; margin-right: 20px; gap: 20px;">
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
                                    </label>
                                    <input type="file" name="foto" id="fotoInput" style="display: none;" onchange="document.getElementById('formFoto').submit()">
                                </form>
                                <form action="controller_edit.php" method="POST" style=" width: 550px;">
                                    <table style=" width: 550px;padding-left: 20px; padding-right: 20px; display: flex; font-size: 20px;">
                                        <tr style="display: flex; margin-bottom: 10px;">
                                            <td style="padding: 10px; width: 250px; display: flex;"><b>Nombre</b></td>
                                            <td style="padding: 5px; display: flex;">
                                                <input type="text" name="nombre" value="<?php echo $nombre_sesion;?>" class="form-control" style="height: 40px; font-size: 15px; width: 200px;">
                                            </td>
                                        </tr>
                                        <tr style="display: flex; margin-bottom: 10px;">
                                        <td style="padding: 10px; width: 250px; display: flex;"><b>Email</b></td>
                                        <td style="padding: 5px; display: flex;"><input type="email" name="email" value="<?php echo $email_sesion;?>" class="form-control" style="height: 40px; font-size: 15px; width: 200px;" disabled></td>
                                        </tr>
                                        <tr style="display: flex; margin-bottom: 10px;">
                                        <td style="padding: 10px; width: 250px; display: flex;"><b>Fecha de Nacimiento</b></td>
                                        <td style="padding: 5px; display: flex;"><input type="date" name="fecha_nacimiento" value="<?php echo $fecha_nacimiento_sesion;?>" class="form-control" style="height: 40px; font-size: 15px; width: 200px;"></td>
                                        </tr>
                                        <tr style="display: flex; margin-bottom: 10px;">
                                            <td style="padding: 10px; width: 250px; display: flex;"><b>Género</b></td>
                                            <td style="padding: 5px; display: flex;">
                                                <select id="genero" name="genero" class="form-control" style="height: 40px; font-size: 15px; width: 200px;">
                                                    <option value="Masculino" <?php if ($genero_sesion == "Masculino") echo "selected"; ?>>Masculino</option>
                                                    <option value="Femenino" <?php if ($genero_sesion == "Femenino") echo "selected"; ?>>Femenino</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="width: 300px; margin: 10px; display: flex; justify-content: center; gap: 40px;">
                                                    <button type="submit" class="btn btn-primary"><b>Guardar cambios</b></button>
                                                    <a href="index.php" class="btn" style="background-color: #ddd;"><b>Cancelar</b></a>
                                                </div>
                                            </td>
                                        </tr>
                                        
                                    </table>
                                </form>
                            </div>
                            
                        </div>
                    </div>
                </section>
            </div>
            <?php include('../layout/footer.php'); ?>
        </div>
        <?php include('../layout/links.php'); ?>
    </body>
</html>
<?php
}else{
    echo "No hay sesión iniciada";
    //header('Location: '.$URL.'/login/');
    }
?>