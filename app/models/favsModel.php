<?php
    function agregarFavorito($pdo, $usuario_id, $libro_id) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO tb_favs (usuario_id, libro_id) VALUES (?, ?)");
        return $stmt->execute([$usuario_id, $libro_id]);
    }

    function quitarFavorito($pdo, $usuario_id, $libro_id) {
        $stmt = $pdo->prepare("DELETE FROM tb_favs WHERE usuario_id = ? AND libro_id = ?");
        return $stmt->execute([$usuario_id, $libro_id]);
    }

    function obtenerFavoritosUsuario($pdo, $usuario_id) {
        $stmt = $pdo->prepare("SELECT libro_id FROM tb_favs WHERE usuario_id = ?");
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    function esFavorito($pdo, $usuario_id, $libro_id) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_favs WHERE usuario_id = ? AND libro_id = ?");
        $stmt->execute([$usuario_id, $libro_id]);
        return $stmt->fetchColumn() > 0;
    }
?>