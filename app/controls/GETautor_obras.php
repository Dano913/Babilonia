<?php
include_once(__DIR__ . '/../models/autorModel.php');
include_once(__DIR__ . '/../models/obraModel.php');
include_once(__DIR__ . '/../models/generoModel.php');

$autor = null;
$genero_nombre = 'default';
$obras = [];

if (isset($_GET['id'])) {
    $id_autor = intval($_GET['id']);
    
    // Traer autor por ID
    $autor = getAutorPorId($pdo, $id_autor);
    
    if ($autor) {
        $genero_id = $autor['id_genero'] ?? null;

        if ($genero_id) {
            // Traer nombre del genero
            $genero = getGeneroPorId($pdo, $genero_id);
            if ($genero && isset($genero['nombre_genero'])) {
                $genero_nombre = $genero['nombre_genero'];
            }
        }

        // Traer obras del autor (puedes usar nombre o id según tu modelo)
        $obras = getObrasPorAutorConGenero($pdo, $autor['nombre']);

    } else {
        echo "Autor no encontrado.";
        exit;
    }
} else {
    echo "ID de autor no proporcionado.";
    exit;
}
?>
