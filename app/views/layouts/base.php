<?php
    include('../app/config/config.php');
?>
<!DOCTYPE html>
<html>
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php include('../layout/head.php'); ?>
        <title>Sistema de Farmacia</title>
    </head>
    <body class="hold-transition skin-blue sidebar-mini sidebar-collapse">
        <div class="wrapper">
            <?php include('../layout/menu.php'); ?>
            <div class="content-wrapper">
                <section class=content-header></section>
            </div>
            <?php include('../layout/footer.php'); ?>
        </div>
        <?php include('../layout/links.php'); ?>
    </body>
</html>
<aside class="main-sidebar">
    <section class="sidebar">
      <div class="user-panel" style="padding: 15px 4px; display: flex; align-items: start;">
        <div class="pull-left image" style="margin: 0px;">
          <?php 
            $caracter = ".";
            $buscar = strpos($foto_perfil_sesion, $caracter);
            if($buscar == true){
          ?>
              <img src="<?php echo $URL;?>/app/views/usuarios/update_usuarios/<?php echo $foto_perfil_sesion;?>" alt="Foto de perfil" style="object-fit: cover; border-radius: 50%; width: 40px; height: 40px;">
          <?php
            }else{
              if($genero_sesion == "Masculino"){
          ?>
                <img src="<?php echo $URL;?>/app/public/images/masculino.jpg" alt="Foto de perfil" width="40" height="40" style="border-radius: 50%;">
          <?php
              }else{
          ?>
                <img src="<?php echo $URL;?>/app/public/images/femenino.jpg" alt="Foto de perfil" width="40" height="40" style="border-radius: 50%;">
          <?php
              }
            }
          ?>
        </div>
        <div class="pull-left info" style="align-items: start; padding: 0px;">
          <p class="" style="margin: 0; padding: 0px 10px; font-size: 14px; font-weight: 600; color: #fff; height: 40px; width: 160px; display: flex; justify-content: center; align-items: center;">
            <?php echo $nombre_sesion;?>
          </p>
        </div>
      </div>
      
    </section>
  </aside>