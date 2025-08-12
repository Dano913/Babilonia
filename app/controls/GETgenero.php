<?php  
    include_once(__DIR__ . '/../models/generoModel.php');    // - MODELO GENERO
    include_once(__DIR__ . '/../models/tematicaModel.php'); // - MODELO TEMATICA  
    $tematicas = [];                                       // - LISTA VACÍA QUE SE LLENA CON LAS TEMÁTICAS DEL
                                                          // * GENERO DETECTACTO  
    $genero_nombre = "Género";                           // - TEXTO POR DEFECTO SI NO SE SELECCIONA GÉNERO
    $generos = [];                                      // - LISTA VACÍA PARA TODOS LOS GÉNEROS
    if (isset($_GET['id'])) {                          // * GENERO DETECTADO    
        $idGenero = intval($_GET['id']);              // - GUARDA EL ID EN $idGenero
        try {           
            $tematicas = getTematicasPorGenero($pdo, $idGenero); // * TEMATICAS DEL GENERO DETECTADO Y CONEXION A BD          
            $genero_nombre = getNombreGenero($pdo, $idGenero);  // * VARIABLE QUE OBTIENE EL NOMBRE DEL GÉNERO DETECTADO   
        } catch (PDOException $e) {                            //
            echo "Error: " . $e->getMessage();                //
        }                                                    //
    }                                                       //
    try {                                                  //
        $generos = getTodosLosGeneros($pdo);              // - LISTA DE GÉNEROS SI NO SE SELECCIONA NINGUNO 
    } catch (PDOException $e) {                          //
        echo "Error: " . $e->getMessage();              // - ERROR     
    }                                                  //
?>