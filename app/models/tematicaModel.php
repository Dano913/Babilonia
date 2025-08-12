<?php
    //TODO GETtematicas.php // GETobras_tema.php // GETautores_tema.php
    function getTematicaPorId($pdo, $idTematica) {                  
        $sql = "SELECT * FROM tb_tematicas WHERE id = :id";     // * Prepara consulta SQL
        $stmt = $pdo->prepare($sql);                           // * Prepara consulta con PDO
        $stmt->bindParam(':id', $idTematica, PDO::PARAM_INT); // * Asigna el valor del parámetro para evitar inyección
        $stmt->execute();                                    // * Ejecuta consulta
        return $stmt->fetch(PDO::FETCH_ASSOC);              // * Devuelve resultados como array asociativo
    }
    //TODO GETgenero.php // GETtematicas.php
    function getTematicasPorGenero($pdo, $genero_id, $columns = '*') {
        $allowed_columns = ['id', 'nombre', 'archivo', 'titulo', 'subtitulo', 'genero_id'];                  // * Columnas permitidas para evitar inyección SQL
        if ($columns !== '*') {                                                                             // * Si no se seleccionan todas las columnas ('*'), filtra y limpia la lista de columnas
            $columns_array = explode(',', $columns);                                                       // - Convierte la cadena de columnas en array, separando por comas
            $columns_array = array_map('trim', $columns_array);                                           // - Quita espacios en blanco alrededor de cada nombre de columna
            $columns_array = array_filter($columns_array, fn($col) => in_array($col, $allowed_columns)); // - Filtra para que solo queden las columnas permitidas
            $columns = implode(', ', $columns_array);                                                   // - Convierte el array limpio de columnas de nuevo a cadena separada por comas
        }                                                                                              //
        $sql = "SELECT $columns FROM tb_tematicas WHERE genero_id = :genero_id";                      // * Prepara lconsulta SQL
        $stmt = $pdo->prepare($sql);                                                                 // * Prepara consulta con PDO
        $stmt->bindParam(':genero_id', $genero_id, PDO::PARAM_INT);                                 // * Asigna valor del parámetro para evitar inyección
        $stmt->execute();                                                                          // * Ejecuta consulta
        return $stmt->fetchAll(PDO::FETCH_ASSOC);                                                 // * Devuelve resultados como array asociativo
    }

    function getTodasLasTematicas($pdo) {
        $sql = "SELECT * FROM tb_tematicas";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
?>
