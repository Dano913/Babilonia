<?php

include('../config/config.php');

session_start();
if(isset($_SESSION['u_usuario'])){
    echo "existe la sesion";
    session_destroy();
    header('Location: '.$URL.'/app/login/');
}else{
    echo "No hay sesión iniciada";
}

?>