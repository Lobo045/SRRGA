

<?php 
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
  require_once('0-includes_login/load.php');
  $_SESSION['loggedin_time'] = time();
?>

<!DOCTYPE html>
<head>
    <html lang="es" oncontextmenu="return false">
    <link href="./0-libs_login/images/tab/LogoR.png" rel="icon" type="image/png" />
      <head>
      <meta http-equiv="Content-type" content="text/html; charset=UTF-8" />
      <title>S-Report</title>
      <link rel="stylesheet" href="0-libs_login/css/main.css" />
      <link rel="stylesheet" href="0-libs_login/css/bootstrap.min.css" />
      <script type="text/javascript" src="0-libs_login/js/functions.js"></script>
      <script type="text/javascript" src="0-libs_login/js/jquery-3.2.1.min.js"></script>

    </head>
    <body>
    <?php  if ($session->isUserLoggedIn(true)): ?>
<header>
</header>

<?php endif;?>

