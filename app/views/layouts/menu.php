<?php
$currentPath = $_SERVER['REQUEST_URI'];
$isContenido = strpos($currentPath, '/contenido/') !== false;
$isPerfil = strpos($currentPath, '/perfil/') !== false;
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
  .nav.navbar-nav li a {
    color: rgb(196, 196, 196);
    padding: 8px 12px;
    border-radius: 4px;
    transition: all 0.3s ease;
    text-decoration: none;
  }

  .nav.navbar-nav li a:hover {
    color: #FFFFFF;
    background-color: transparent;
    text-shadow: 1px 4px 4px rgb(0, 0, 0);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.8);
  }
  .navbar{
    background: rgb(29, 39, 63);
  }
  aside.main-sidebar {
        background: linear-gradient(to top, rgb(79, 86, 99), rgb(29, 39, 63));
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }
    .logo{
      background: rgb(29, 39, 63);
    }
    header > label{
  position: fixed;
  top: 4px;
  z-index: 2100;
  display: none;
  padding: 0.8rem;
  font-size: 1rem;
  cursor: pointer;
}
header > label:active {
  transform: scale(0.95);
  opacity: 0.7;
}
header > input:checked + label + nav {
  left: 0;
}

header > nav:first-of-type {
  display: flex;
  justify-content: space-between;
  align-items: center;
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px 20px;
}
header > nav:first-of-type > div {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 20px;
}

header > nav:first-of-type > div > h2 {
  display: none;
}

header > nav:first-of-type > ul {
  display: flex;
  gap: 1.5rem;
  list-style: none;
}
header > nav:first-of-type > ul > li {
  display: flex;
  place-content: center;
  width: 120px;
  border-radius: 20px;
  transition: transform 0.1s ease, background 0.3s ease;
}

header > nav:first-of-type > ul > li:hover {
  background: linear-gradient(to top, rgb(11, 3, 88), rgb(0, 0, 0));
}

header > nav:first-of-type > ul > li:active {
  transform: scale(0.96);
}

header > nav:first-of-type > ul > li:hover > a {
  font-weight: 900;
}
  @media (max-width: 800px) {
    nav:first-of-type > div:nth-of-type(1){
      width:5%;
    }
    nav:first-of-type > div:nth-of-type(2){
      width:80%;
    }
    nav:first-of-type > div:nth-of-type(3){
      display:none !important;
    }
    nav:first-of-type > div:nth-of-type(4){
      width:5%;
    }
    nav:first-of-type{
      padding: 10px 2px 1px 10px;
    }
    header > label {
    display: block;
  }

  header > label > img {
    width: 32px;
    height: 32px;
  }

  header > nav:first-of-type > div > h2 {
    display: flex;
  }

  header > nav:first-of-type {
    position: fixed;
    top: 0;
    left: -80%;
    width: 50%;
    max-width: 250px;
    height: 100vh;
    background-color: #000000;
    border-radius: 10px;
    z-index: 1000;
    transition: left 0.3s ease;
    align-items: center;
    display: flex;
    flex-direction: column;
    justify-content: start;
    gap: 10px;
    
  }

  header > nav:first-of-type > h1 {
    color: #fff;
  }

  header > nav:first-of-type > ul {
    flex-direction: column;
    gap: 1rem;
    display: flex;
    justify-content: start;
    align-items: start;
    margin-top: 10px;
    width: 100%;
  }

  header > nav:first-of-type > ul > li {
    width: 100%;
    align-items: start;
    flex-direction: column;
    display: flex;
  }

  header > nav:first-of-type > ul > li > a {
    display: flex;
    align-items: start;
    justify-content: start;
    font-size: 17px;
    color: #e2e8f0;
    text-decoration: none;
    width: 90%;
  }

  header > nav:first-of-type > ul > li > a > i {
    width: 25px;
    height: 25px;
    display: flex;
    place-content: center;
    
  }

  header > nav:not {
    display: none;
  }

  header > nav:first-of-type > div {
    margin-left: 20px;
  }

  header > nav:first-of-type > div > img, h1{ 
    display: none;
  }

    
  }
  @media (min-width: 800px) {
    header {
      display: flex;
      padding: 0;
      height: 50px;
      width: 100%;
    }
    header > nav:nth-of-type(1) {
      display: none;
    }
    header > nav:nth-of-type(2) {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 15%;
      height: auto;
      gap: 20px;
    }
    header > nav:nth-of-type(2) > img {
      width: 40px;
    }
    header > nav:nth-of-type(2) > h1 {
      font-size: 25px;
      color: #fff;
      display: flex;
      margin: 0;
    }
    header > nav:nth-of-type(3) {
      width: 70%;
    }
    header > nav:nth-of-type(3) > ul {
      display: flex;
      gap: 30px;
      justify-content: center;
      width: 100%;
      align-items: center;
      height: 100%;
      font-size: 20px;
      color: #ffffff;
    }
    header a {
      color: #ffffff;
    }
    header > nav:nth-of-type(3) > ul > li {
      display: flex;
      justify-content: center;
      width: 20%;
    }
    header > nav:nth-of-type(4) {
      width: 15%;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    header > nav:nth-of-type(4) > div {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 20px;
    }
    header > nav:nth-of-type(4) > div > div:nth-of-type(1) {
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0;
    }
    header > nav:nth-of-type(4) > div > div:nth-of-type(2) {
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
      margin: 0;
    }
    header > nav:nth-of-type(4) > div > div:nth-of-type(2) > h2 {
      font-size: 15px;
      margin: 0;
    }
  }
</style>
<header>
  <input type="checkbox" id="menu-toggle" hidden>
  <label for="menu-toggle"><img src="<?= $URL ?>/app/public/images/icons/square.svg" alt="Square Icon" width="25" height="25" /></label>
  
  <nav>
    <ul class="sidebar-menu">
        <?php
          $currentFile = basename($_SERVER['PHP_SELF']);
          if (
            ($isContenido && $currentFile === 'index.php') ||
            ($isCatalogo && $currentFile === 'index.php')
          ):
        ?>

        <li class="treeview">
          <a href="#" style="color: #FFFFFF; font-size: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fa fa-book"></i>
            <span>Inicio</span>
          </a>
          <a href="#" style="color: #FFFFFF; font-size: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fa fa-book"></i>
            <span>Contenido</span>
          </a>
          <a href="#" style="color: #FFFFFF; font-size: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fa fa-book"></i>
            <span>Catálogo</span>
          </a>
          <a href="#" style="color: #FFFFFF; font-size: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fa fa-book"></i>
            <span>Artículos</span>
          </a>
          <a href="#" style="color: #FFFFFF; font-size: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fa fa-book"></i>
            <span>Administración</span>
          </a>
        </li>
        <?php
          elseif (
            $isPerfil && $currentFile === 'index.php'
          ):
        ?>

        <li class="treeview">
          <a href="#" style="font-size: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fa fa-book"></i>
            <span>Contenido</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <a href="#" style="font-size: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fa fa-book"></i>
            <span>Perfil</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <a href="#" style="font-size: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fa fa-book"></i>
            <span>Usuarios</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>
        
        <?php
          elseif ($isContenido && $currentFile === 'genero.php'):
            $iconos = [
              'narrativa' => 'fa-book-open',
              'filosofia' => 'fa-brain',
              'poesia' => 'fa-pen-fancy',
              'ciencia' => 'fa-flask',
              'ideologia' => 'fa-balance-scale',
              'historia' => 'fa-landmark',
            ];
        ?>
        <li class="treeview" style="font-size: 20px;"> 
          <a href="#" style="display: flex; gap: 10px; align-items: center;">
            <i class="fa fa-folder-open"></i> <span>Sobre este género</span>
          </a>
          <ul class="treeview-menu" style="margin-left: 10px; display: block;">
            <li>
              <a style="display: flex; gap: 10px; align-items: center; font-size: 17px;" href="<?php echo $URL;?>/app/views/contenido/autores.php?id=<?php echo $genero['id']; ?>">
                              <i class="fa fa-user"></i> Lista de Autores
                          </a>
            </li>
            <li>
              <a href="<?= $URL ?>/app/views/contenido/obras.php?id=<?= $genero['id'] ?>" style="display: flex; gap: 10px; align-items: center; font-size: 17px;">
                <i class="fa fa-folder-open"></i>Lista de Obras
              </a>
            </li>
          </ul>
          <a href="#" style="display: flex; gap: 10px; align-items: center;">
                  <i class="fa fa-folder-open"></i> <span>Otros géneros</span>
          </a>
          <ul style="list-style: none; padding: 0; display: block; margin-left: 10px;" class="treeview-menu">
            <?php foreach($generos as $genero): 
                $enlace = "$URL/app/views/contenido/genero.php?id={$genero['id']}";
                $clave = strtolower($genero['genero']);
                $icono = isset($iconos[$clave]) ? $iconos[$clave] : 'fa-book';
            ?>
            <li style="margin-left: 10px; font-size: 19px;">
              <a href="<?= $enlace ?>" style="display: flex; gap: 10px; align-items: center; text-decoration: none; font-size: 19px;">
                  <i class="fa-solid <?= $icono ?>" style="margin-right: 8px;"></i>
                  <?= ucfirst($genero['genero']) ?>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </li>
        <?php 
          elseif ($currentFile === 'tematica.php' || $currentFile === 'autores_tematica.php' || $currentFile === 'obras_tematica.php'):
          $nombre_tematica = $tematica['nombre'];
        ?>
        <li class="treeview" style="font-size: 20px;">
          <a href="#" style="display: flex; gap: 10px; align-items: center;">
              <i class="fa fa-folder-open"></i> <span>Sobre esta temática</span>
          </a>
          <ul class="treeview-menu" style="margin-left: 10px; display: block;">
              <li>
                  <a style="display: flex; gap: 10px; align-items: center; font-size: 17px;" href="<?php echo $URL;?>/app/views/contenido/tematica.php?id=<?php echo $tematica['id']; ?>">
                      <i class="fa fa-clock-o"></i> Contexto
                  </a>
              </li>
              <li>
                  <a style="display: flex; gap: 10px; align-items: center; font-size: 17px;" href="<?php echo $URL;?>/app/views/contenido/autores_tematica.php?id=<?php echo $tematica['id']; ?>">
                      <i class="fa fa-user"></i> Lista de Autores
                  </a>
              </li>
              <li>
                  <a style="display: flex; gap: 10px; align-items: center; font-size: 17px;" href="<?php echo $URL;?>/app/views/contenido/obras_tematica.php?id=<?php echo $tematica['id']; ?>">
                      <i class="fa fa-book"></i> Lista de Obras
                  </a>
              </li>
          </ul>
        </li>     
        <?php
          $iconos_tematica = [
              'Amor' => 'fa fa-heart',
              'Muerte' => 'fa fa-skull',
              'Guerra' => 'fa fa-fighter-jet',
              'Fantasía' => 'bi bi-star-fill',
              'Aventura' => 'bi bi-rocket-takeoff-fill',
              'Naturaleza' => 'fa fa-leaf',
              'Moralidad' => 'fa fa-brain',
              'Sociedad' => 'fa fa-users',
              'Memoria' => 'fas fa-clock',
              'Identidad' => 'fas fa-infinity',
              'Tecnología' => 'bi bi-gear-fill',
              'Libertad' => 'bi bi-lightning-charge-fill',
              // Añade más según lo necesites
          ];
        ?> 
        <li class="treeview menu-open" style="font-size: 20px;">
          <a href="#" style="display: flex; gap: 10px; align-items: center;">
              <i class="fa fa-folder-open"></i> <span>Otras temáticas</span>
          </a>
          <ul class="treeview-menu" style="margin-left: 10px; display: block;">
            <?php if (!empty($tematicas_mismo_genero) && is_array($tematicas_mismo_genero)): ?>
                <?php foreach ($tematicas_mismo_genero as $tema): ?>
                    <?php if ($tema['id'] != $tematica['id']): ?>
                        <?php
                            $nombre = $tema['nombre'];
                            $icono = isset($iconos_tematica[$nombre]) ? $iconos_tematica[$nombre] : 'fa-book';
                        ?>
                        <li>
                            <a href="<?php echo $URL; ?>/app/views/contenido/tematica.php?id=<?php echo $tema['id']; ?>" style="font-size: 17px; padding: 5px 14px; display: flex; gap: 10px; align-items: center;">
                                <i class="<?php echo htmlspecialchars($icono); ?>"></i> <?php echo htmlspecialchars($nombre); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </li>
        <?php endif; ?>
        <?php
          $currentFile = basename($_SERVER['PHP_SELF']);
          if ($isCatalogo && ($currentFile === 'obras.php' || $currentFile === 'autores.php')):
        ?>
          <li class="treeview">
            <a href="#" style="color: #FFFFFF; font-size: 25px; display: flex; align-items: center; gap: 10px;">
              <span>Catálogo general</span>
            </a>
            <ul class="treeview-menu" style="margin-left: 10px; display: flex; flex-direction: column; gap: 10px;">
              <li>
                <a href="<?php echo $URL;?>/app/views/catalogo/autores.php" style="font-size: 20px; color: #FFFFFF;">
                  <i class="fa fa-user"></i> Autores
                </a>
              </li>
              <li>
                <a href="<?php echo $URL;?>/app/views/catalogo/obras.php" style="font-size: 20px; color: #FFFFFF;">
                  <i class="fa fa-book"></i> Obras
                </a>
              </li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
  </nav>
  <nav>
    <img src="<?= $URL ?>/app/public/images/icons/librospila.png" alt="Pila de libros"/>
    <h1><strong>B</strong>abilonia</h1>
  </nav>
  <nav>
    <ul>
      <li>
        <a href="<?= $URL ?>/app/views/contenido/index.php">
          <span>Inicio</span>
        </a>
      </li>
      <li>
        <a href="<?= $URL ?>/app/views/contenido/index.php">
          <span>Artículos</span>
        </a>
      </li>
      <li>
        <a href="<?= $URL ?>/app/views/biblioteca/index.php">
          <span>Mis libros</span>
        </a>
      </li>
      <li>
        <a href="<?= $URL ?>/app/views/contenido/index.php">
          <span>Administración</span>
        </a>
      </li>
    <ul>
  </nav>
  <nav>
    <div>
      <div>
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
      <div>
        <h2>
          <?php echo $nombre_sesion;?>
        </h2>
      </div>
    </div>
  </nav>
</header>
