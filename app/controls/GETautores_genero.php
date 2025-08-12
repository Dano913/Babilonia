<?php
include_once(__DIR__ . '/../models/generoModel.php');
include_once(__DIR__ . '/../models/tematicaModel.php');

$tematicas = [];
$genero_nombre = "Género";
$generos = [];

// Si ya tienes el autor cargado con su id_genero
if (isset($autor['id_genero']) && !empty($autor['id_genero'])) {
    $idGenero = intval($autor['id_genero']);
    try {
        $tematicas = getTematicasPorGenero($pdo, $idGenero);
        $genero_nombre = getNombreGenero($pdo, $idGenero);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>