<?php
    include_once(__DIR__ . '/../models/obraModel.php');
    include '../../helpers/underline.php';

    $titulos = obtenerTitulosPorTematica($pdo, $tematica['nombre']);
    $autores = obtenerAutoresPorTematica($pdo, $tematica['nombre']);

    $textoLimpio = htmlspecialchars($tematica['trayectoria']);
    $textoConDestacados = destacarTitulosYAutores($textoLimpio, $titulos, $autores);
?>