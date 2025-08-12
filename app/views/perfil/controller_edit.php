<?php
include('../app/config/config.php');
session_start();

if (isset($_SESSION['u_usuario'])) {
    // Obtener los datos del formulario
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $genero = $_POST['genero'];
    
    // Validar los datos (por ejemplo, verificar si el email ya está registrado, si es necesario)
    // Aquí podrías agregar validaciones de seguridad, como verificar si el email ya existe en la base de datos
    
    try {
        // Actualizar los datos en la base de datos
        $sql = "UPDATE tb_usuarios 
                SET nombre = :nombre, fecha_nacimiento = :fecha_nacimiento, genero = :genero
                WHERE email = :email_sesion";
        
        $stmt = $pdo->prepare($sql);
        
        // Vincular los valores a los parámetros de la consulta
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':fecha_nacimiento', $fecha_nacimiento);
        $stmt->bindParam(':genero', $genero);
        $stmt->bindParam(':email_sesion', $_SESSION['u_usuario']);
        
        // Ejecutar la consulta
        $stmt->execute();

        // Si el formulario incluye un cambio de foto, podrías manejarlo aquí también
        
        // Redirigir a la página principal o a donde sea necesario
        header("Location: index.php");
        exit;
        
    } catch (PDOException $e) {
        echo "Error al actualizar los datos: " . $e->getMessage();
    }
} else {
    // Redirigir al login si no hay sesión activa
    header('Location: '.$URL.'/login/');
    exit;
}
?>
