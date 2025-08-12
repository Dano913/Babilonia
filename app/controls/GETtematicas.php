<?php
    include_once(__DIR__ . '/../models/tematicaModel.php'); // - MODELO TEMATICA
    include_once(__DIR__ . '/../models/obraModel.php');    // - MODELO OBRA
    $tematica_id = $_GET['id'] ?? null;                   // - DETECTA TEMÁTICA POR ID
    $tematica = null;                                    // - PREPARA LA TEMATICA PARA SER USADA
    $tematicas = [];                                    // - INICIA EL ARRAY DE TEMATICAS
    $obras = [];                                       // - DECLARA EL ARRAY DE OBRAS
    if ($tematica_id) {                               // - SI DETECTA ID EJECUTA
        try {
            $tematica = getTematicaPorId($pdo, $tematica_id);                           // - OBTENGO LA TEMATICA POR ID Y SU INFO
            if ($tematica && isset($tematica['genero_id'])) {                          // - COMPRUEBO QUE LA TEMÁTICA EXISTE Y COMPRUEBO QUE TIENE EL CAMPO genero_id 
                $tematicas = getTematicasPorGenero($pdo, $tematica['genero_id']);     // - OBTENGO TODAS LAS TEMÁTICAS DEL GÉNERO SELECCIONADO
                $tematicas_mismo_genero = $tematicas;                                // - GUARDO LAS TEMÁTICAS EN OTRA VARIABLE
            }                                                                       //
            if ($tematica && isset($tematica['nombre'])) {                         // - VERIFICA QUE LA TEMÁTICA EXISTE Y QUE TIENE EL CAMPO nombre
                $obras = getObrasPorTematicaConGenero($pdo, $tematica['nombre']); // - OBTENGO LAS OBRAS DE TEMÁTICA Y GÉNERO
            }                                                                    //
        } catch (PDOException $e) {                                             //
            echo "Error: " . $e->getMessage();                                 // - ERROR
        }                                                                     //
    }                                                                        //
?>