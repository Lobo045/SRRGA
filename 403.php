<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>

<?php
 include_once('0-libs_login/php/403.php'); 
 ?>

<!DOCTYPE html>
<html>
<head>
    <html lang="es" oncontextmenu="return false">
    <link href="0-libs_login/images/tab/LogoR.png" rel="icon" type="image/png" />
    <head>
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8" />
    <title>Denegado</title>
    <!-- Hola :) -->
  </head>
<header>

<style>
  /* Hola :) */
  
  html {
    font-size: 10px;
  }

  body {
    font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    overflow-x: hidden;
    overflow-y: auto;
    height: 100%;
    width: 100%;
    background-image: url("0-libs_login/images/background/RC.png");
    background-size: 100%;
    background-size: cover;
    background-color: #000;

  }

  .loger-page {
    margin-top: 50px;
    margin-left: auto;
    margin-right: auto;
    width: 400px;
    padding: 10px 20px;
    background-color: #90a5b3;
    border: 1px solid #f2f2f2;
    border-radius: 20px;
  }

  .loger-page .text-center {
    margin-bottom: 10px;
  }

  .h1, h1 {
    font-size: 36px;
  }

  p {
    margin: 0 0 10px;
  }

  .h1, .h2, .h3, h1, h2, h3 {
    margin-top: 20px;
    margin-bottom: 10px;
  }

  .h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {
    font-family: inherit;
    font-weight: 500;
    line-height: 1.1;
    color: inherit;
  }

  .text-center {
    text-align: center;
    font-size: 14px;
    font-weight: 700;
  }
</style>

</header>
  <body>
    <div class="loger-page">
    <div class="text-center">
    <h1 style="color:#774B4B";>Acceso Denegado</h1>

    <!-- Hola :) -->

    <p>Favor de contactar al Administrador</p>
    </div>
  </body>
</html>

<?php
 include_once('0-libs_login/php/val_corr_user.php'); 
?>
