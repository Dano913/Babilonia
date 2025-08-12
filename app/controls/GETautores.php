<?php
include_once(__DIR__ . '/../models/autorModel.php');

try {
    $autores = getTodosLosAutoresConGenero($pdo);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>