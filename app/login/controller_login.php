<?php
include('../config/config.php');

session_start();

// Obtener las variables del formulario
$email = $_POST['email'];
$password = $_POST['password'];

// Consulta segura usando parámetros
$query_login = $pdo->prepare("SELECT * FROM tb_usuarios WHERE email = :email AND estado = '1'");
$query_login->bindParam(':email', $email);
$query_login->execute();

$usuario = $query_login->fetch(PDO::FETCH_ASSOC);

if ($usuario) {
    // Comprobar la contraseña usando password_verify
    if (password_verify($password, $usuario['password'])) {
        // Contraseña correcta, iniciar sesión
        $_SESSION['u_usuario'] = $email;
        header('Location: ../views/contenido/index.php');
        exit();
    } else {
        // Contraseña incorrecta
        header('Location: ' . $URL . '/app/login/error.php?error=incorrect_password');
        exit();
    }
} else {
    // El email no existe o el usuario está inactivo
    header('Location: ' . $URL . '/app/login/error.php?error=email_not_found');
    exit();
}
?>
