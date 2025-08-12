<?php                                                                            //
    include_once(__DIR__ . '/../models/tematicaModel.php');                     //- MODELO TEMÁTICA
    include_once(__DIR__ . '/../models/autorModel.php');                       //- MODELO AUTOR
                                                                              //
    if (!isset($_GET['id'])) {                                               //- TEMÁTICA DETECTADA
        echo "<p style='color:red;'>ID de temática no especificado.</p>";   //
        exit;                                                              //
    }                                                                     //
    $id_tematica = intval($_GET['id']);                                  //- GUARDA EL ID EN $id_tematica
    $tematica = getTematicaPorId($pdo, $id_tematica);                   //- OBTENGO LA TEMATICA POR ID Y SU INFO
    if (!$tematica) {                                                  //
        echo "<p style='color:red;'>Temática no encontrada.</p>";     //- ERROR SI NO HAY TEMÁTICA
        exit;                                                        //
    }                                                               //
    $nombre_tematica = $tematica['nombre'];                        //- GUARDA EL NOMBRE DE TEMATICA EN $nombre_tematica
    $autores = getAutoresPorTematica($pdo, $tematica['nombre']);  //- OBTENGO AUTORES DE LA TEMATICA 
    
?>