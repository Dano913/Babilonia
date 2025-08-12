<?php
    session_start();
    if(isset($_SESSION['u_usuario'])){
        //echo "existe la sesion";
        //echo "Bienvenido ".$_SESSION['u_usuario'];
        
        $email_sesion = $_SESSION['u_usuario'];
        $query_sesion = $pdo->prepare("SELECT * FROM tb_usuarios WHERE email = :email AND estado = :estado");
        $estado = '1';
        $query_sesion->bindParam(':email', $email_sesion, PDO::PARAM_STR);
        $query_sesion->bindParam(':estado', $estado, PDO::PARAM_STR);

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

    }else{
        header('Location: '.$URL.'/app/login/');
    }
?>