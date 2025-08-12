<?php
include('../app/config/config.php');


$nombre = $_POST['nombre'];
$ap_paterno = $_POST['ap_paterno'];
$ap_materno = $_POST['ap_materno'];
$ci = $_POST['ci'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];
$telefono = $_POST['telefono'];
$codigo_postal = $_POST['codigo_postal'];
$cargo = $_POST['cargo'];
$pais = $_POST['pais'];
$email = $_POST['email'];
$password = $_POST['password'];
$cargo = $_POST['cargo'];
$user_creacion = "daniel.villacampa@gmail.com";
$estado = 1;
$genero = $_POST['genero'];

$email_tb = '';
$query_usuarios = $pdo->prepare("SELECT * FROM tb_usuarios WHERE email = '$email' AND estado = '1'");
                                $query_usuarios->execute();
                                $usuarios = $query_usuarios->fetchAll(PDO::FETCH_ASSOC);
                                foreach($usuarios as $usuario){
                                    $email_tb = $usuario['email'];
                                }
                                if($email_tb == $email){
                                    //echo "El correo ya existe";
                                    header ("Location: $URL/usuarios/error.php");
                                }else{
                                    //echo "El correo no existe";
                                

date_default_timezone_set("Europe/Madrid");
$fechaHora = date('Y-m-d H-i-s');
$nombreFoto = "SisFarmacia".date('Y-m-d_H-i-s');
$filename = $nombreFoto."_".$_FILES['file']['name'];
$location = "update_usuarios/".$filename;
move_uploaded_file($_FILES['file']['tmp_name'], $location);
   

    $sentencia = $pdo->prepare('INSERT INTO tb_usuarios 
    (nombre,ap_materno,ap_paterno,ci,fecha_nacimiento,telefono,codigo_postal,foto_perfil,pais,email,password,cargo,user_creacion,fyh_creacion,estado,genero)
    VALUES (:nombre,:ap_materno,:ap_paterno,:ci,:fecha_nacimiento,:telefono,:codigo_postal,:foto_perfil,:pais,:email,:password,:cargo,:user_creacion,:fyh_creacion,:estado,:genero)');
    $sentencia->bindParam(':nombre', $nombre);
    $sentencia->bindParam(':ap_materno', $ap_materno);
    $sentencia->bindParam(':ap_paterno', $ap_paterno);
    $sentencia->bindParam(':ci', $ci);
    $sentencia->bindParam(':fecha_nacimiento', $fecha_nacimiento);
    $sentencia->bindParam(':telefono', $telefono);
    $sentencia->bindParam(':codigo_postal', $codigo_postal);
    $sentencia->bindParam(':pais', $pais);
    $sentencia->bindParam(':email', $email);
    $sentencia->bindParam(':password', $password);
    $sentencia->bindParam(':foto_perfil', $filename);
    $sentencia->bindParam(':cargo', $cargo);
    $sentencia->bindParam(':user_creacion', $user_creacion);
    $sentencia->bindParam(':fyh_creacion', $fechaHora);
    $sentencia->bindParam(':estado', $estado);
    $sentencia->bindParam(':genero', $genero);

if($sentencia->execute()){
    echo "<script>alert('Usuario creado correctamente');window.location='../usuarios/index.php';</script>";
    header ("Location: $URL/usuarios/index.php");
}else{
    echo "<script>alert('Error al crear el usuario');window.location='../usuarios/index.php';</script>";
}
                                }