<?php
  
?>

<!DOCTYPE html>
<html lang="es">
  <head>
    <?php include __DIR__ . '/head.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Great+Vibes&family=Oleo+Script:wght@400&display=swap" rel="stylesheet">
  <style>
    .font-great-vibes {
        font-family: 'Great Vibes', cursive;
    }
    .font-dancing-script {
        font-family: 'Dancing Script', cursive;
    }
    .font-oleo-script {
        font-family: 'Oleo Script', cursive;
    }
    .wrapper{
      background: linear-gradient(to top, #4f5663ff, rgb(29, 39, 63));
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }
    @media (max-width: 800px) {
      nav{
        display:none;
      }
      .content-wrapper {
        width: 94vw !important;
        margin: 20px 10px;
      }
    }
    @media (min-width: 800px) {
      aside.main-sidebar,
      .sidebar-toggle {
        display: none !important;
      }
      body{
        display:flex;
        justify-content: center;
      }
      .wrapper{
        display: flex;
            flex-direction: column;
            align-items: center;
      }
      .content-wrapper {
        width: 94vw !important;
        margin: 20px 50px;
      }
    }
  </style>
  </head>
  <body class="sidebar-mini sidebar-collapse">
    <div class="wrapper">
      <?php include __DIR__ . '/menu.php'; ?>
      <div class="content-wrapper">
        <section class="content">
          <?= $content ?>
        </section>
      </div>
      <?php include __DIR__ . '/footer.php'; ?>
    </div>
    <?php include __DIR__ . '/links.php'; ?>
  </body>
</html>
