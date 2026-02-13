<?php
  $page_title = 'Codigos';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>

<?php
 $date1 = make_date("Y-m");
 $date2 = make_date("Y-m");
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

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix"><strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Comandos</span></strong></div>
  <div class="panel-body">
  
    <form method="post">
      <button class="btn btn-danger" type="submit" name="host_rcv_1">Prueba</button>
    </form>

  </div>

  <table>
  <tbody>
    <?php 
      if(isset($_POST['host_rcv_1'])){
        putenv('LANG=en_US.UTF-8'); 
        exec("ipconfig",$output);
        print_r('<pre>');
        print_r ($output);
        print_r('</pre>');
      }
    ?>
  </tbody>
  </table>

</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral">
    <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Codigo</span></strong>
      <div class="pull-right"></div>
  </div>

  <div class="panel-body">

    <form action="code.php" method="post">
        Ping IP :
        <input type="text" name="rcping" value="<?php echo $cust_info['ReceiverIP']; ?>">
        <button style="font-size: 13px" type="submit" name="host_rcv">PING</button>
        <?php
          if(isset($_POST['host_rcv'])){
              $ip = $_POST['rcping'];
              exec("ping -n 10 " .$ip,$output);
              print_r('<pre>');
              print_r($output);
              print_r('</pre>');
          }
        ?>
    </form>

    <form action="code.php" method="post">
        Tracert IP :
        <input type="text" name="rctracert" value="<?php echo $cust_info['ReceiverIP']; ?>">
        <button style="font-size: 13px" type="submit" name="host_rcv2">Tracert</button>
        <?php
          if(isset($_POST['host_rcv2'])){
              $ip = $_POST['rctracert'];
              exec("tracert $ip", $output, $status);
              echo '<pre>';
              print_r($output);
              echo "</pre>";
          }
        ?>
    </form>

  </div>

    </div>
</div></div>

<?php include_once('layouts/footer.php'); ?>
