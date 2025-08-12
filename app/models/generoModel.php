<?php
    //TODO GETgenero.php // GETtematicas.php */
    function getNombreGenero($pdo, $idGenero) {
        $sql = "SELECT genero FROM tb_generos WHERE id = :id";        // * Defino consulta SQL 
        $query = $pdo->prepare($sql);                                // * Preparo consulta con PDO
        $query->bindParam(':id', $idGenero, PDO::PARAM_INT);        // * Enlazo $idGenero con :id
        $query->execute();                                         // * Ejecuto consulta en la base de datos
        $genero = $query->fetch(PDO::FETCH_ASSOC);                // * Obtengo una fila como array asociativo
        return $genero ? ucfirst($genero['genero']) : "Género";  // * Si encuentro género pongo la primera letra mayúscula, sino devolvemos "Género" por defecto
    }                                                         
    //TODO GETgenero.php */       
    function getTodosLosGeneros($pdo) {
        $sql = "SELECT id, genero, archivo FROM tb_generos"; // * Defino consulta SQL
        $query = $pdo->prepare($sql);                       // * Preparo consulta con PDO 
        $query->execute();                                 // * Ejecuto consulta en la base de datos
        return $query->fetchAll(PDO::FETCH_ASSOC);        // * Obtengo las filas como array asociativo
    }
    function getGeneroPorId($pdo, $id_genero) { 
        $sql = "SELECT id_genero, genero AS nombre_genero FROM tb_generos WHERE id_genero = :id_genero";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id_genero', $id_genero, PDO::PARAM_INT); 
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
?>
