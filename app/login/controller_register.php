<?php
include('../config/config.php');

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = $_POST['password'];
$verificar_password = $_POST['verificar_password'];
$genero = $_POST['genero'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];

// Validar que las contraseñas coincidan
if ($password !== $verificar_password) {
    // Puedes redirigir a una página de error personalizada
    header('Location: ' . $URL . '/app/login/register_error.php?error=pass_mismatch');
    exit();
}

// Validar que el email no esté ya registrado
$query_check = $pdo->prepare("SELECT COUNT(*) FROM tb_usuarios WHERE email = :email");
$query_check->bindParam(':email', $email);
$query_check->execute();
$email_count = $query_check->fetchColumn();

if ($email_count > 0) {
    header('Location: ' . $URL . '/app/login/register_error.php?error=email_exists');
    exit();
}

// Hashear la contraseña
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insertar en la base de datos
try {
    $query = $pdo->prepare("INSERT INTO tb_usuarios (nombre, email, genero, fecha_nacimiento, password, estado) VALUES (:nombre, :email, :genero, :fecha_nacimiento, :password, '1')");
    $query->bindParam(':nombre', $nombre);
    $query->bindParam(':email', $email);
    $query->bindParam(':genero', $genero);
    $query->bindParam(':fecha_nacimiento', $fecha_nacimiento);
    $query->bindParam(':password', $password_hash);

    if ($query->execute()) {
        // Registro exitoso
        header('Location: ' . $URL . '/app/login/index.php?success=registered');
        exit();
    } else {
        // Error al insertar
        header('Location: ' . $URL . '/app/login/register_error.php?error=insert_failed');
        exit();
    }
} catch (PDOException $e) {
    // Error de base de datos
    echo "Error en la base de datos: " . $e->getMessage();
    exit();
}
?>
