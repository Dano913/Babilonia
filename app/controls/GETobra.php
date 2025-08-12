<?php
    include_once(__DIR__ . '/../models/obraModel.php');

    if (!isset($_GET['id'])) {
        die('ID de obra no especificado');
    }
    $id = intval($_GET['id']);
    $obra = getObraPorIdConGenero($pdo, $id); // Usa la función con JOIN

    if (!$obra) {
        die('Obra no encontrada');
    }
?>