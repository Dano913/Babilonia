<?php
    define('BD_SERVIDOR','localhost');
    define('BD_USUARIO','root');
    define('BD_PASSWORD','');
    define('BD_SISTEMA','biblioteca_babilonia');

    $URL = 'http://localhost/biblioteca_babilonia';

    $servidor = "mysql:host=".BD_SERVIDOR.";dbname=".BD_SISTEMA;

    try{
        $pdo = new PDO($servidor, BD_USUARIO, BD_PASSWORD, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
        //echo "<script>alert('Conexión exitosa a la base de datos');</script>";
    }catch (PDOException $e) {
        //echo "<script>alert('Error de conexión a la base de datos.');</script>";
    }
?>