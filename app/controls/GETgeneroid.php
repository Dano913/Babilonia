<?php
include_once(__DIR__ . '/../models/tematicaModel.php');
include_once(__DIR__ . '/../models/generoModel.php');

$tematica_id = $_GET['id'] ?? null;

if ($tematica_id) {
    try {
        // Obtener info de la temática
        $tematica = getTematicaPorId($pdo, $tematica_id);

        if ($tematica && isset($tematica['genero_id'])) {
            $genero_id_tematica = $tematica['genero_id'];

            // Obtener el género por ese id
            $genero = getGeneroPorId($pdo, $genero_id_tematica);

            if ($genero && isset($genero['id_genero'])) {
                // Comprobamos que el id del género coincide con el de la temática
                if ($genero['id_genero'] == $genero_id_tematica) {
                } else {
                    echo "Los IDs de género no coinciden.";
                }
            } else {
                echo "No se encontró el género para el ID proporcionado.";
            }
        } else {
            echo "No se encontró la temática o no tiene genero_id.";
        }
    } catch (PDOException $e) {
        echo "Error en la consulta: " . $e->getMessage();
    }
} else {
    echo "No se proporcionó ID de temática.";
}
?>
