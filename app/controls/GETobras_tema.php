<?php                                                                   //
include_once(__DIR__ . '/../models/obraModel.php');                    //- MODELO OBRA
include_once(__DIR__ . '/../models/tematicaModel.php');               //- MODELO TEMATICA
                                                                     //
if (isset($_GET['id'])) {                                           //- TEMÁTICA DETECTADA
    $id_tematica = intval($_GET['id']);                            //- GUARDA EL ID EN $id_tematica
    $tematica = getTematicaPorId($pdo, $id_tematica);             //- OBTENGO LA TEMATICA POR ID Y SU INFO
                                                                 //
    if ($tematica) {                                            //
        $nombre_tematica = $tematica['nombre'];                //- GUARDA EL NOMBRE DE TEMATICA EN $nombre_tematica
        $obras = getObrasPorTematica($pdo, $nombre_tematica); //- OBTENGO OBRAS DE LA TEMATICA 
    } else {                                                 //
        echo "Temática no encontrada.";                     //- ERROR
    }                                                      //
} else {                                                  //
    echo "ID de temática no proporcionado.";             //- ERROR
}                                                       //
?>
