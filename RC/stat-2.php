<?php
  $page_title = 'Vista';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
?>

<?php
 $date1 = make_date("Y-m");
 $date2 = make_date("Y-m");
 $user = current_user();
 $usid = remove_junk(ucfirst($user['id']));
 $count_capnow = count_by_nowcap($usid,$date1,$date2,'act_process');
 $count_captotal = count_by_totalcap($usid,'act_process');
 $count_capopen = count_by_opencap($usid,$date1,$date2,'act_process');
 $count_captotal = count_by_totalcap($usid,'act_process');
 $tablelog  = 'user_log';
 $c_log     = count_by_daylog($date1,$date2,'user_log');
 $c_logact     = count_by_mouthlog($date1,$date2,'user_log');
 $c_solday     = count_by_daylog($date1,$date2,'act_process');
 $c_solmounth   = count_by_mouthlog($date1,$date2,'act_process');
 $c_user          = count_by_id('users');
 $c_useract          = count_by_idact('users');
 $c_munip         = count_by_id('municipality');
 $c_munipact      = count_by_idact('municipality');
 $products_sold   = find_higest_product('10');
 $recent_products = find_recent_product_added('5');
 $recent_sales    = find_recent_sale_added('5');
 $urank = remove_junk(ucfirst($user['user_level']));
?>


<!DOCTYPE html>
  <html lang="en" oncontextmenu="return false">
  <link href="uploads/img/LogoR.png" rel="icon" type="image/png" />
  <link href="uploads/img/LogoR.ico" rel="icon" type="image/x-icon" />
    <head>
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8" />
    <title><?php if (!empty($page_title))
           echo remove_junk($page_title);
            elseif(!empty($user))
           echo ucfirst($user['name']);
            else echo "Sistema Reporte";?>
    </title>
  
    <link rel="stylesheet" href="libs/css/main.css" />
    <link rel="stylesheet" href="libs/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="libs/js/jquery.toCSV.min.js"/>
    <script>setTimeout('document.location.reload()',30000); </script>
    <script>
    if (<?php  echo $count_capopen['total']; ?> >= 1) {
        var snd = new Audio('./libs/audio/008716019.mp3');
        snd.play();
    }
    </script>

<div class="row">
  <div class="col-md-3">
  <div class="panel panel-box clearfix">
  <div class="panel-icon pull-left bg-metalicgreen">
  <span class="glyphicon-panel glyphicon-th-list"></span>
  </div>
  <div class="panel-value pull-right">
  <p class="text-muted">Solicitudes de Captura</p>
  <h3 class="margin-top">Hoy: <?php  echo $count_capnow['total']; ?> </h3>
  <h4 class="margin-top">Total: <?php  echo $count_captotal['total']; ?> </h4>
  </div>
  </div>
  </div>

  <div class="col-md-3">
    <div class="panel panel-box clearfix">
        <div class="panel-icon pull-left bg-green">
        <span class="glyphicon-panel glyphicon-edit"></span>
        </div>
        <div class="panel-value pull-right">
          <p class="text-muted">Solicitudes Abiertos</p>
          <h3 class="margin-top">Pendientes:  <?php  echo $count_capopen['total']; ?> </h3>
        </div>
    </div>
  </div>

  </div>
