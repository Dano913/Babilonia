<?php
include_once(__DIR__ . '/../config/config.php');
include_once(__DIR__ . '/../config/sesion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libro_id = $_POST['libro_id'] ?? null;
    $estado = $_POST['estado'] ?? null;

    if ($libro_id && $estado && isset($id_sesion)) {
        try {
            $sql = "INSERT INTO tb_lecturas (usuario_id, libro_id, estado) 
                    VALUES (?, ?, ?)
                    ON DUPLICATE KEY UPDATE estado = VALUES(estado)";
            $stmt = $pdo->prepare($sql);
            $resultado = $stmt->execute([$id_sesion, $libro_id, $estado]);

            if ($resultado) {
                echo "Estado añadido o actualizado correctamente";
            } else {
                echo "Error al añadir o actualizar el estado";
            }
        } catch (PDOException $e) {
            echo "Error de base de datos: " . $e->getMessage();
        }
    } else {
        echo "Faltan datos en la petición POST o sesión no iniciada";
    }
} else {
    echo "Método HTTP no permitido";
}
