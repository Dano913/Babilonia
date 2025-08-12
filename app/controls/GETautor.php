<?php
include_once(__DIR__ . '/../models/autorModel.php');

if (isset($_GET['id'])) {
    $id_autor = intval($_GET['id']);
    $autor = getAutorPorId($pdo, $id_autor);

    if ($autor) {
        $nombre_autor = $autor['nombre'];
    } else {
        echo "Autor no encontrado.";
    }
} else {
    echo "ID de autor no proporcionado.";
}
?>