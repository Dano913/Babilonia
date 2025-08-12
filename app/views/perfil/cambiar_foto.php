<?php
session_start();
include('../app/config/config.php');

if (isset($_SESSION['u_usuario']) && isset($_FILES['foto'])) {
    $email = $_SESSION['u_usuario'];
    $foto = $_FILES['foto'];
    
    $nombreArchivo = date('YmdHis') . "_" . $foto['name'];
    $rutaDestino = "../usuarios/update_usuarios/" . $nombreArchivo;
    
    move_uploaded_file($foto['tmp_name'], $rutaDestino);

    $sql = "UPDATE tb_usuarios SET foto_perfil = ? WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombreArchivo, $email]);

    header("Location: perfil.php"); // Ajusta a tu ruta
} else {
    echo "Error al subir la foto";
}
