<?php
  ob_start();
  require_once('includes/load.php');
  if($session->isUserLoggedIn(true)) { redirect('home', false);}
$user = current_user(); 
date_default_timezone_set('America/Monterrey');
$see_names = find_name('1');
?>
<?php include_once('layouts/header.php'); ?>

<div class="login-page">
    <div class="text-center">
       <h1>Bienvenido</h1>
       <img src="uploads\img\LogoR.png" alt="RGA" height="150" width="150">
       <h3>Iniciar sesión</h3>
     </div>

     <?php echo display_msg($msg); ?>
      <form method="post" action="auth" class="clearfix">
        <div class="form-group">
              <label for="username" class="control-label">Usuario:</label>
              <input type="name" class="form-control" name="username" placeholder="Usuario" autocomplete="on" required>
        </div>
        <div class="form-group">
            <label for="Password" class="control-label">Contraseña:</label>
            <input type="password" name= "password" class="form-control" placeholder="Contraseña" required>
        </div>
        <div class="form-group">
                <button type="submit" class="btn btn-info  pull-right">Entrar</button>
        </div>
      </form>

<?php include_once('layouts/footer.php'); ?>
