<?php
include_once(__DIR__ . '/../models/favsModel.php');
include_once(__DIR__ . '/../models/obraModel.php');
include_once(__DIR__ . '/../config/config.php');
include_once(__DIR__ . '/../config/sesion.php');

// Debug logs
error_log("Método: " . $_SERVER['REQUEST_METHOD']);
error_log("POST data: " . print_r($_POST, true));

// Establecer header para JSON
header('Content-Type: application/json');

// Solo procesar peticiones POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Verificar que existan los parámetros necesarios
if (!isset($_POST['libro_id']) || !isset($_POST['accion'])) {
    echo json_encode(['success' => false, 'message' => 'Parámetros faltantes']);
    exit;
}

$libro_id = intval($_POST['libro_id']);
$accion = $_POST['accion'];
$usuario_id = intval($id_sesion);

// Debug adicional
error_log("libro_id: $libro_id, accion: $accion, usuario_id: $usuario_id");

// Validar que el libro existe
$obra = getObraPorIdConGenero($pdo, $libro_id);
if (!$obra) {
    echo json_encode(['success' => false, 'message' => 'Obra no encontrada']);
    exit;
}

try {
    if ($accion === 'agregar') {
        // Comprobar si ya existe ese favorito para evitar duplicados
        $checkStmt = $pdo->prepare("SELECT id FROM tb_favs WHERE usuario_id = ? AND libro_id = ?");
        $checkStmt->execute([$usuario_id, $libro_id]);
        
        if ($checkStmt->rowCount() > 0) {
            echo json_encode([
                'success' => false, 
                'message' => "La obra '{$obra['titulo']}' ya está en tus favoritos, $nombre_sesion."
            ]);
        } else {
            // Insertar nuevo favorito con la fecha actual
            $fecha_agregado = date('Y-m-d H:i:s');
            $insertStmt = $pdo->prepare("INSERT INTO tb_favs (usuario_id, libro_id, fecha_agregado) VALUES (?, ?, ?)");
            $insertStmt->execute([$usuario_id, $libro_id, $fecha_agregado]);
            
            echo json_encode([
                'success' => true, 
                'message' => "La obra '{$obra['titulo']}' ha sido añadida a tus favoritos, $nombre_sesion."
            ]);
        }
    } 
    elseif ($accion === 'quitar') {
        // Eliminar favorito
        $deleteStmt = $pdo->prepare("DELETE FROM tb_favs WHERE usuario_id = ? AND libro_id = ?");
        $deleteStmt->execute([$usuario_id, $libro_id]);
        
        if ($deleteStmt->rowCount() > 0) {
            echo json_encode([
                'success' => true, 
                'message' => "La obra '{$obra['titulo']}' ha sido quitada de tus favoritos, $nombre_sesion."
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'message' => "La obra no estaba en tus favoritos."
            ]);
        }
    } 
    else {
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
    }
} catch (PDOException $e) {
    echo json_encode([
        'success' => false, 
        'message' => "Error al procesar favoritos: " . $e->getMessage()
    ]);
}
?>