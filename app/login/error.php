<?php include ('../config/config.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>AdminLTE 2 | Log in</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="<?php echo $URL;?>/app/templates/AdminLTE/bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo $URL;?>/app/templates/AdminLTE/dist/css/AdminLTE.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?php echo $URL;?>/app/templates/AdminLTE/plugins/iCheck/square/blue.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
</head>
<body class="hold-transition login-page" style="background-image: url('../public/images/libros.jpg'); background-repeat: repeat; background-position: center;  overflow: hidden;">
<div class="login-box" stlye="">
<div class="login-logo" style="
  display: flex;
  justify-content: center;
  align-items: center;
  height: 300px; /* Ajusta la altura */
  width: 100%;  /* Asegura que el contenedor ocupe todo el ancho disponible */
  margin: 0 auto;
">
  <a href="<?php echo $URL;?>" style="color: #fff; font-size: 10rem; text-align: center; text-decoration: none; display: flex;">
    <span style="letter-spacing: 10px;">B</span>
    <span style="letter-spacing: 10px;">A</span>
    <span style="letter-spacing: 10px;">B</span>
    <span style="letter-spacing: 10px;">I</span>
    <span style="letter-spacing: 10px;">L</span>
    <span style="letter-spacing: 10px;">O</span>
    <span style="letter-spacing: 10px;">N</span>
    <span style="letter-spacing: 10px;">I</span>
    <span>A</span>
  </a>
</div>
  <div class="login-box-body" style="border-radius: 5px; width: 600px;
  height: 300px;
  border-radius: 5px;
  background-color: rgba(0, 0, 0, 0.5);
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);">
    <p class="login-box-msg" style="font-size: 2rem;">Inicio de sesión</p>
    <?php
    if (isset($_GET['error'])) {
    $error = $_GET['error'];
    switch ($error) {
        case 'incorrect_password':
            echo '<div class="alert alert-danger" role="alert" style="margin: 20px;">La contraseña es incorrecta. Por favor, intenta de nuevo.</div>';
            break;
        case 'email_not_found':
            echo '<div class="alert alert-danger" role="alert" style="margin: 20px;">El correo electrónico no está registrado. Por favor, verifica tu email.</div>';
            break;
        default:
            echo '<div class="alert alert-danger" role="alert" style="margin: 20px;">Ha ocurrido un error. Por favor, intenta de nuevo.</div>';
    }
}
?>
    <form action="controller_login.php" method="post" style="display: flex; flex-direction: column; gap: 20px;">
      <div class="form-group has-feedback">
        <input type="email" class="form-control" style="background-color: #333; border: none;" placeholder="Email" name="email">
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <input type="password" style="background-color: #333; border: none;" class="form-control" placeholder="Password" name="password">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <div class="form-group d-flex" style="display: flex; gap: 20px;">
  <a href="register.php" class="btn btn-primary" style="flex: 1; text-align: center; color: #fff;  border: none;">Registrarse</a>
  <input type="submit" class="btn btn-primary" value="Ingresar" style="flex: 1;">
</div>
    </form>

  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->

<!-- jQuery 2.2.3 -->
<script src="<?php echo $URL;?>/app/templates/AdminLTE/plugins/jQuery/jquery-2.2.3.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="<?php echo $URL;?>/app/templates/AdminLTE/bootstrap/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="<?php echo $URL;?>/app/templates/AdminLTE/plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });
  });
</script>
</body>
</html>
