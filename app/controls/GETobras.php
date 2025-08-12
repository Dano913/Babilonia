<?php
include_once(__DIR__ . '/../models/obraModel.php');

try {
    $obras = getTodasLasObrasConGenero($pdo);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>