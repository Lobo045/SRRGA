<?php
  $page_title = 'Conteos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>

<?php
 $date1 = make_date("Y-m");
 $date2 = make_date("Y-m");

 $c_fichsol     = count_by_id('sagreg');

 $c_fichnac1    = count_by_idfichnac1('sagreg');
 $c_fichnac2    = count_by_idfichnac2('sagreg');
 $c_fichnac3    = count_by_idfichnac3('sagreg');
 $c_fichnactotal = $c_fichnac1['total'] + $c_fichnac2['total'] + $c_fichnac3['total'];

 $c_fichmat1    = count_by_idfichmat1('sagreg');
 $c_fichmat2    = count_by_idfichmat2('sagreg');
 $c_fichmat3    = count_by_idfichmat3('sagreg');
 $c_fichmattotal = $c_fichmat1['total'] + $c_fichmat2['total'] + $c_fichmat3['total'];

 $c_fichdef1    = count_by_idfichdef1('sagreg');
 $c_fichdef2    = count_by_idfichdef2('sagreg');
 $c_fichdef3    = count_by_idfichdef3('sagreg');
 $c_fichdeftotal = $c_fichdef1['total'] + $c_fichdef2['total'] + $c_fichdef3['total'];

 $c_fichtotal1    = count_by_idfichactive1('sagreg');
 $c_fichtotal2    = count_by_idfichactive2('sagreg');
 $c_fichtotal3    = count_by_idfichactive3('sagreg');
 $c_fich_total = $c_fichtotal1['total'] + $c_fichtotal2['total'] + $c_fichtotal3['total'];



 $tablelog  = 'user_log';
 $user = current_user();
 $urank = remove_junk(ucfirst($user['user_level']));
?>

<?php 
    if ($urank === '5')
    redirect('home.php',false);
    elseif ($urank === '4')
    echo'';
    elseif ($urank === '3')
    echo'';
    elseif ($urank === '2')
    echo'';
    elseif ($urank === '1')
    echo'';
    else
    redirect('home.php',false);
?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-6">
  <?php echo display_msg($msg); ?>
  </div>
</div>

<?php
if(isset($_POST['host_rcv'])){
    $ip = $_POST['rcping'];
    exec("ping -n 4 " . $ip, $output);
    echo "<pre>";
    print_r($output);
    echo "</pre>";
}

?>

<form action="count.php" method="post">
    Ping IP :
    <input type="text" name="rcping" value="<?php echo $cust_info['ReceiverIP']; ?>">
    <button style="font-size: 13px" type="submit" name="host_rcv">PING</button>
</form>
<?php if($_POST['host_rcv']){
    /// what should i do to open cmd and ping my ip
    }
?>


<?php
if(isset($_POST['host_rcv2'])){
    $ip = $_POST['rctracert'];
    exec("tracert $ip", $output, $status);
    echo '<pre>';
    print_r($output);
}

?>

<form action="count.php" method="post">
    Tracert IP :
    <input type="text" name="rctracert" value="<?php echo $cust_info['ReceiverIP']; ?>">
    <button style="font-size: 13px" type="submit" name="host_rcv2">Tracert</button>
</form>
<?php if($_POST['host_rcv2']){
    /// what should i do to open cmd and ping my ip
    }
?>


<form action="searchNew.php" method="GET">
    <input type="text" name="query" />
    <input type="submit" value="Search" />
</form>




<div class="row">
  <div class="col-md-3">
    <div class="panel panel-box clearfix">
    <div class="panel-icon pull-left bg-bluelight">
    <img class="img-menu" src=".\libs\css\img\B\nac.png">
    </div>
    <div class="panel-value pull-right">
    <p class="text-muted">Total de Nacimientos</p>
    <h3 class="margin-top">No: <?php  echo $c_fichnactotal; ?> </h3>
    <p class="text-muted">Fichas Brigadas</p>
    </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="panel panel-box clearfix">
    <div class="panel-icon pull-left bg-purple">
    <img class="img-menu" src=".\libs\css\img\B\def.png">
    </div>
    <div class="panel-value pull-right">
    <p class="text-muted">Total de Defunciones</p>
    <h3 class="margin-top">No: <?php  echo $c_fichdeftotal; ?> </h3>
    <p class="text-muted">Fichas Brigadas</p>
    </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="panel panel-box clearfix">
    <div class="panel-icon pull-left bg-orange">
    <img class="img-menu" src=".\libs\css\img\B\matri.png">
    </div>
    <div class="panel-value pull-right">
    <p class="text-muted">Total de Matrimonios</p>
    <h3 class="margin-top">No: <?php  echo $c_fichmattotal; ?> </h3>
    <p class="text-muted">Fichas Brigadas</p>
    </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="panel panel-box clearfix">
    <div class="panel-icon pull-left bg-bluelight">
    <img class="img-menu" src=".\libs\css\img\B\nac.png">
    </div>
    <div class="panel-value pull-right">
    <p class="text-muted">Total de Actas Solicitadas</p>
    <h3 class="margin-top">No: <?php  echo $c_fich_total; ?> </h3>
    <p class="text-muted">Fichas Brigadas</p>
    </div>
    </div>
  </div>

</div>

<div class="row">

  <div class="col-md-3">
    <div class="panel panel-box clearfix">
    <div class="panel-icon pull-left bg-bluelight">
    <img class="img-menu" src=".\libs\css\img\B\nac.png">
    </div>
    <div class="panel-value pull-right">
    <p class="text-muted">Total de Tramites</p>
    <h3 class="margin-top">No: <?php  echo $c_fichsol['total']; ?> </h3>
    <p class="text-muted">Fichas Brigadas</p>
    </div>
    </div>
  </div>
  

</div>





<?php include_once('layouts/footer.php'); ?>
