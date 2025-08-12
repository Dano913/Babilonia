<?php
  include_once(__DIR__ . '/../models/tematicaModel.php');

  $genero_id = $_GET['id'] ?? null;
  $tematicas = [];
  $tematica_seleccionada = null;

  if ($genero_id) {
      $tematicas = getTematicasPorGenero($pdo, $genero_id);
      $tematica_seleccionada = getTematicaPorId($pdo, $genero_id);
  }
?>