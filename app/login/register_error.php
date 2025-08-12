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
    <p class="login-box-msg" style="font-size: 2.5rem; color: #888;">Regístrate</p>

    <body style="background-color: #111; color: #fff; font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; width: 100vw; margin: 0;">
    <?php if (isset($_GET['error'])): ?>
  <?php if ($_GET['error'] === 'email_exists'): ?>
    <div class="alert alert-danger" style="padding: 5px; padding-left: 10px; margin-left: 30px; margin-right: 30px;">
      El usuario ya existe
    </div>
  <?php elseif ($_GET['error'] === 'pass_mismatch'): ?>
    <div class="alert alert-danger" style="padding: 5px; padding-left: 10px; margin-left: 30px; margin-right: 30px;">
      Las contraseñas no coinciden
    </div>
  <?php endif; ?>
<?php endif; ?>
    <form action="controller_register.php" method="post" style="display: flex; flex-direction: column; gap: 20px; background-color: rgba(255, 255, 255, 0.05); padding: 30px; padding-top: 10px; border-radius: 10px; width: 100%;  box-shadow: 0 0 10px rgba(255, 255, 255, 0.2);">
    <div class="row">
        <div class="col-md-6">
        <input 
      type="text" 
      name="nombre" 
      placeholder="Nombre" 
      required 
      style="background-color: #333; border: none; color: #fff; padding: 10px; border-radius: 5px; width: 100%;"
    >
        </div>
        <div class="col-md-6">
    <input 
      type="email" 
      name="email" 
      placeholder="Email" 
      required 
      style="background-color: #333; border: none; color: #fff; padding: 10px; border-radius: 5px; width: 100%;"
    >
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
        <select id="genero" name="genero" class="form-control" style="background-color: #333; border: none; color: #fff; padding: 10px; border-radius: 5px; width: 100%;" required>
  <option value="">Selecciona una opción</option>
  <option value="Masculino">Masculino</option>
  <option value="Femenino">Femenino</option>
</select>

        </div>
        <div class="col-md-6">
    <input 
      type="date" 
      name="fecha_nacimiento" 
      placeholder="Fecha de Nacimiento" 
      required 
      style="background-color: #333; border: none; color: #fff; padding: 10px; border-radius: 5px; width: 100%;"
    >
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
        <input 
      type="password" 
      name="password" 
      placeholder="Contraseña" 
      required 
      style="background-color: #333; border: none; color: #fff; padding: 10px; border-radius: 5px; width: 100%;"
    >
        </div>
        <div class="col-md-6">
        <input 
      type="password" 
      name="verificar_password" 
      placeholder="Repite Contraseña" 
      required 
      style="background-color: #333; border: none; color: #fff; padding: 10px; border-radius: 5px; width: 100%;"
    >
        </div>
    </div>
    <div class="row">
    <div class="col-md-12">
        <input 
      type="submit" 
      value="Registrar" 
      style="background-color:rgb(34, 59, 87); color: #fff; border: none; padding: 10px; border-radius: 5px; cursor: pointer; width: 100%;"
    >
    </div>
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
