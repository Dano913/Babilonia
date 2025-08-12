<?php
include_once(__DIR__ . '/../config/config.php');
include_once(__DIR__ . '/../config/sesion.php');
header('Content-Type: application/json');

if (!isset($_POST['obra_id']) || !isset($id_sesion)) {
    echo json_encode(['success' => false, 'message' => 'Faltan datos']);
    exit;
}

$obra_id = intval($_POST['obra_id']);
$usuario_id = intval($id_sesion);

try {
    $stmt = $pdo->prepare("DELETE FROM tb_favs WHERE usuario_id = ? AND libro_id = ?");
    $stmt->execute([$usuario_id, $obra_id]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
