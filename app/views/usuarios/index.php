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
            $ap_paterno_sesion = $sesion_usuario['ap_paterno'];
            $ap_materno_sesion = $sesion_usuario['ap_materno'];
            $ci_sesion = $sesion_usuario['ci'];
            $fecha_nacimiento_sesion = $sesion_usuario['fecha_nacimiento'];
            $telefono_sesion = $sesion_usuario['telefono'];
            $codigo_postal_sesion = $sesion_usuario['codigo_postal'];
            $cargo_sesion = $sesion_usuario['cargo'];
            $pais_sesion = $sesion_usuario['pais'];
            $email_sesion = $sesion_usuario['email'];
            $foto_perfil_sesion = $sesion_usuario['foto_perfil'];
            $password_sesion = $sesion_usuario['password'];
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
                        <div class="panel-body">
                            <table class="table table-hover table-bordered table-condensed">
                            <tr class="bg-gray-700">
                                            <th class="px-4 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Id</th>
                                            <th class="px-4 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Foto</th>
                                            <th class="px-4 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nombre</th>
                                            <th class="px-4 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Género</th>
                                            <th class="px-4 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Fecha Nacimiento</th>
                                            <th class="px-4 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Correo</th>
                                            <th class="px-4 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Acciones</th>
                                        </tr>
                                <?php
                                $contador_usuarios = 0;
                                $query_usuarios = $pdo->prepare("SELECT * FROM tb_usuarios WHERE estado = '1'");
                                $query_usuarios->execute();
                                $usuarios = $query_usuarios->fetchAll(PDO::FETCH_ASSOC);
                                foreach($usuarios as $usuario){
                                    $id = $usuario['id'];
                                    $nombre = $usuario['nombre'];
                                    $fecha_nacimiento = $usuario['fecha_nacimiento'];
                                    $email = $usuario['email'];
                                    $foto_perfil = $usuario['foto_perfil'];
                                    $genero = $usuario['genero'];
                                    $contador_usuarios = $contador_usuarios + 1;
                                ?>  
                                    <tr>
                                        <td><?php echo $contador_usuarios;?></td>
                                        <td>
                                            
                                        <?php 
                                            $caracter = ".";
                                            $buscar = strpos($foto_perfil, $caracter);
                                            if($buscar == true){
                                                //echo "existe foto";
                                                ?>
                                                <img src="<?php echo $URL;?>/usuarios/update_usuarios/<?php echo $foto_perfil;?>" 
     alt="Foto de perfil" width="50" height="50" 
     style="object-fit: cover; border-radius: 50%;">
                                                <?php
                                            }else{
                                                // echo "no existe foto";
                                                if($genero == "masculino"){
                                                    ?>
                                                    <img src="<?php echo $URL;?>/public/images/masculino.jpg" alt="Foto de perfil" width="50" height="50" style="border-radius: 50%;">
                                                    <?php
                                            }else{
                                                ?>
                                                <img src="<?php echo $URL;?>/public/images/femenino.jpg" alt="Foto de perfil" width="50" height="50" style="border-radius: 50%;">
                                                <?php
                                            }
                                        }
                                        ?>
                                        <td><?php echo $nombre;?></td>
                                        <td><?php echo $genero;?></td>
                                        <td><?php echo $fecha_nacimiento;?></td>
                                        <td><?php echo $email;?></td>
                                        <td> 
                                            <a href="edit.php?id=<?php echo $id;?>" class="btn btn-primary">Editar</a>
                                            <a href="delete.php?id=<?php echo $id;?>" class="btn btn-danger">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </table>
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
    //echo "No hay sesión iniciada";
    header('Location: '.$URL.'/login/');
    }

?>