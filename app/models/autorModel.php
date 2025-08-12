<?php
    function getTodosLosAutores($pdo) {
        $sql = "SELECT * FROM tb_autores ORDER BY nombre ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function getAutorPorId($pdo, $idAutor) {
        $sql = "SELECT * FROM tb_autores WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $idAutor, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    //TODO GETautores_tema.php
    function getAutoresPorTematica($pdo, $nombre_tematica) {
             // * Prepara consulta SQL
            // * Selecciona todos los campos de tb_autores(a.*) y cuenta cuantos libros tiene cada autor de la tematica seleccionada, se guarda en numero_obras
           // * LEFT JOIN para unir tb_autores y tb_libros y encontrar coincidencias
          // * Filtra los autores cuya temática coincide con el valor recibido
         // * Agrupa las obras por el id autor
        // * Ordena alfabeticamente
        $sql = "
            SELECT a.*, COUNT(l.tematica) AS numero_obras
            FROM tb_autores a
            INNER JOIN tb_libros l ON l.autor = a.nombre
            WHERE l.tematica = :nombre_tematica
            GROUP BY a.id
            ORDER BY a.nombre ASC
        ";
        $stmt = $pdo->prepare($sql);                                             // * Prepara consulta con PDO
        $stmt->bindParam(':nombre_tematica', $nombre_tematica, PDO::PARAM_STR); // * Asigna el valor del parámetro para evitar inyección
        $stmt->execute();                                                      // * Ejecuta consulta
        return $stmt->fetchAll(PDO::FETCH_ASSOC);                             // * Devuelve resultados como array asociativo
    }
    function getTodosLosAutoresPorId($pdo) {
        $sql = "
            SELECT a.*, g.genero
            FROM tb_autores a
            LEFT JOIN tb_generos g ON a.id_genero = g.id
            ORDER BY a.nombre ASC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function getTodosLosAutoresConGenero($pdo) {
        $sql = "
            SELECT a.*, g.genero 
            FROM tb_autores a
            LEFT JOIN tb_generos g ON a.id_genero = g.id
            ORDER BY a.nombre ASC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function getAutoresPorIdGenero($pdo, $idGenero) {
        $sql = "SELECT * FROM tb_autores WHERE id_genero = :idGenero";
        $query = $pdo->prepare($sql);
        $query->bindParam(':idGenero', $idGenero, PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
    function getAutoresConGenero($pdo) {
        $sql = "
            SELECT 
                a.*, 
                g.genero AS nombre_genero
            FROM tb_autores a
            LEFT JOIN tb_generos g ON a.id_genero = g.id
            ORDER BY a.nombre ASC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
?>
