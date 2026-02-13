<!DOCTYPE html>
<?php
  $user       = current_user(); 
  $online     = remove_junk(ucfirst($user['us_online']));
  $last_ip    = remove_junk(ucfirst($user['last_ip']));
  $status     = remove_junk(ucfirst($user['status']));
  $see_names  = find_name('1');
  require_once('includes/load.php');
  $_SESSION['loggedin_time'] = time();
  $usdepto      = remove_junk(ucfirst($user['user_dept']));
  $usgroup      = remove_junk(ucfirst($user['user_level']));
  $ustype       = remove_junk(ucfirst($user['user_enc']));
  $see_area     = find_namearea($usdepto);
  $see_group    = find_namegroup($usgroup);
  $see_type     = find_nametype($ustype);
  $uaenc        = remove_junk(ucfirst($user['user_enc']));
  $usarea       = remove_junk(ucfirst($user['user_dept']));
  $inhab        = remove_junk(ucfirst($user['user_inhab']));
  $ip_now       = $_SERVER['REMOTE_ADDR'];
?>

<?php //Clasificacion
    if ($inhab === '0'){
      header("refresh:5;url=../logout");
    }
    elseif($status  === '0'){
      $session->msg('d',"Este usuario se encuentra ahora inactivo, se está cerrando esta sección..");
      header("refresh:10;url=../logout");
    }
    elseif (empty($usarea)){
    redirect('../',false);
    }
    elseif ($usarea === '0'){
      redirect('../',false);
    }
    elseif($online === '0'){
      $session->msg('w',"Se está accediendo en otro equipo o se cerro la sección en otro equipo, se está cerrando esta sección.");
      header("refresh:10;url=../logout");
    }
    elseif($last_ip <> $ip_now){
      session_destroy();
    }
    else{
      echo'';
    }
?>

<?php
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
?>

<html lang="es" oncontextmenu="return false">
  <link href="uploads/img/LogoR.png" rel="icon" type="image/png" />
    <head>
    <meta http-equiv="Content-type" content="application/xhtml+xml; charset=UTF-8" />
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <link rel="stylesheet" href="libs/css/main.css?nocache=" />
    <link rel="stylesheet" href="libs/css/bootstrap.min.css?nocache=" type="text/css" media="screen" />
    <title><?php if (!empty($page_title))
      echo remove_junk($page_title);
      elseif(!empty($user))
      echo ucfirst($user['name']);
      else echo "Sistema Reporte";?>
    </title>
</head>


