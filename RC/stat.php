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
 $capt = join_act_cap1('0','20','0');

 $count_capnowadm = count_by_nowcapadmin('20',$date1,$date2,'act_process');
 $count_captotaladm = count_by_totalcapadmin('20','act_process');

 $count_capnoassign = count_by_noassigncapadmin('20','act_process');
 $count_capassign = count_by_assigncapadmin('20','act_process');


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
    if (<?php echo $count_capnoassign['total']; ?> >= 1) {
        var snd = new Audio('./libs/audio/008716019.mp3');
        snd.play();
    }
    </script>

<div class="row">
  <div class="col-md-4">
    <div class="panel panel-box clearfix">
          <div class="panel-icon pull-left bg-metalicgreen">
            <img class="img-menu" src=".\libs\css\img\B\note.png">
          </div>
          <div class="panel-value pull-right">
            <p class="text-muted">Solicitudes de Captura</p>
            <h3 class="margin-top">Hoy: <?php  echo $count_capnowadm['total']; ?> </h3>
            <h4 class="margin-top">Total: <?php  echo $count_captotaladm['total']; ?> </h4>
          </div>
      </div>
  </div>


  <div class="col-md-4">
    <div class="panel panel-box clearfix">
        <div class="panel-icon pull-left bg-red">
          <img class="img-menu" src=".\libs\css\img\B\assign.png">
        </div>
        <div class="panel-value pull-right">
          <p class="text-muted">Solicitudes de Captura No Asignados</p>
          <h3 class="margin-top">No Asignados:  <?php echo $count_capnoassign['total']; ?> </h3>
        </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="panel panel-box clearfix">
        <div class="panel-icon pull-left bg-green">
          <img class="img-menu" src=".\libs\css\img\B\accept.png">
        </div>
        <div class="panel-value pull-right">
          <p class="text-muted">Solicitudes de Captura No Asignados</p>
          <h3 class="margin-top">Asignados:  <?php  echo $count_capassign['total']; ?> </h3>
        </div>
    </div>
  </div>

</div>




