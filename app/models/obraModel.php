<?php
    function getObrasPorAutor($pdo, $nombreAutor) {
        $sql = "SELECT * FROM tb_libros WHERE autor = :nombre_autor";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':nombre_autor', $nombreAutor, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function getObrasPorTematica($pdo, $nombreTematica) {
        $sql = "SELECT * FROM tb_libros WHERE tematica = :nombre_tematica";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':nombre_tematica', $nombreTematica, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function obtenerTitulosPorTematica(PDO $pdo, string $tematica): array {
        $consulta = $pdo->prepare("SELECT titulo FROM tb_libros WHERE tematica = :tematica");
        $consulta->execute([':tematica' => $tematica]);
        return $consulta->fetchAll(PDO::FETCH_COLUMN);
    }

    function obtenerAutoresPorTematica(PDO $pdo, string $tematica): array {
        $consulta = $pdo->prepare("SELECT DISTINCT autor FROM tb_libros WHERE tematica = :tematica AND autor IS NOT NULL AND autor != ''");
        $consulta->execute([':tematica' => $tematica]);
        return $consulta->fetchAll(PDO::FETCH_COLUMN);
    }
    function getTodasLasObras(PDO $pdo): array {
        $sql = "SELECT * FROM tb_libros";
        $stmt = $pdo->query($sql); // No se necesita prepare si no hay parámetros
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function getTodasLasObrasConGenero($pdo) {
        $sql = "
            SELECT l.*, g.genero 
            FROM tb_libros l
            LEFT JOIN tb_generos g ON l.id_genero = g.id
            ORDER BY l.titulo ASC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    //TODO GETtematicas.php
    function getObrasPorTematicaConGenero($pdo, $nombreTematica) {
            // * Prepara consulta SQL
           // * Selecciona todos los campos de tb_libros(l.*) y campo genero de tb_generos
          // * LEFT JOIN para atraer el nombre del género asociado al libro
         // * Filtra los libros cuya temática coincide con el valor recibido
        // * Ordena alfabeticamente
        $sql = "                                                                       
            SELECT l.*, g.genero FROM tb_libros l
            LEFT JOIN tb_generos g ON l.id_genero = g.id
            WHERE l.tematica = :nombre_tematica                                    
            ORDER BY l.titulo ASC
        ";                                                                     
        $stmt = $pdo->prepare($sql);                                            // * Prepara consulta con PDO
        $stmt->bindParam(':nombre_tematica', $nombreTematica, PDO::PARAM_STR); // * Asigna el valor del parámetro para evitar inyección
        $stmt->execute();                                                     // * Ejecuta consulta
        return $stmt->fetchAll(PDO::FETCH_ASSOC);                            // * Devuelve resultados como array asociativo
    }
    function getObrasPorAutorConGenero($pdo, $nombreAutor) {
        $sql = "
            SELECT l.*, g.genero 
            FROM tb_libros l
            LEFT JOIN tb_generos g ON l.id_genero = g.id
            WHERE l.autor = :nombre_autor
            ORDER BY l.titulo ASC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':nombre_autor', $nombreAutor, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function getObraPorIdConGenero($pdo, $id) {
        $sql = "SELECT l.*, g.genero 
                FROM tb_libros l
                LEFT JOIN tb_generos g ON l.id_genero = g.id
                WHERE l.id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
?>