<?php
  $page_title = 'Admin página de inicio';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
?>

<?php
 $date1 = make_date("Y-m");
 $date2 = make_date("Y-m");
 $user = current_user();
 $urank = remove_junk(ucfirst($user['user_level']));
 $usfix = remove_junk(ucfirst($user['id']));

 // Total de Solicitudes de Soporte
 $c_actpro     = count_by_id('support_process');
 $c_actproact     = count_by_idact('support_process');

 // Soporte diario y Mensual
 $c_solday     = count_by_daylog($date1,$date2,'support_process');
 $c_solmounth   = count_by_mouthlog($date1,$date2,'support_process');

 $c_supuscont   = count_supportus($usfix,'support_process');
 $c_supuscontact   = count_supportusact($usfix,'support_process');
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


<div class="row">

<div class="col-md-3">
       <div class="panel panel-box clearfix">
         <div class="panel-icon pull-left bg-green">
         <img class="img-menu" src=".\libs\css\img\B\note.png">
        </div>
        <div class="panel-value pull-right">
        <p class="text-muted">Total de Soporte: (Global)</p>
        <h3 class="margin-top">Total:  <?php  echo $c_actpro['total']; ?> </h3>
        <h4 class="margin-top">Activos: <?php  echo $c_actproact['total']; ?> </h4>
        </div>
       </div>
    </div>

    <div class="col-md-3">
       <div class="panel panel-box clearfix">
         <div class="panel-icon pull-left bg-lilac">
         <img class="img-menu" src=".\libs\css\img\B\note.png">
        </div>
        <div class="panel-value pull-right">
        <p class="text-muted">Soporte Atendidos (Global)</p>
        <h3 class="margin-top">Hoy:  <?php  echo $c_solday['total']; ?> </h3>
        <h4 class="margin-top">Mes: <?php  echo $c_solmounth['total']; ?> </h4>
        </div>
       </div>
    </div>

    <div class="col-md-3">
       <div class="panel panel-box clearfix">
         <div class="panel-icon pull-left bg-metalicgreen">
         <img class="img-menu" src=".\libs\css\img\B\user.png">
        </div>
        <div class="panel-value pull-right">
          <p class="text-muted">Soporte Atendidos (Propio)</p>
          <h3 class="margin-top">Total: <?php  echo $c_supuscont['total']; ?> </h3>
          <h4 class="margin-top">Activos: <?php  echo $c_supuscontact['total']; ?> </h4>
        </div>
       </div>
    </div>





</div>
<?php include_once('layouts/footer.php'); ?>
