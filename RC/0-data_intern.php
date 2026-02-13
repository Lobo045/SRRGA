<?php
  $page_title = 'Entrega para Formatos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $config = find_by_id('user_conf',$usfix);
  $data_1 = data_act_1();
  $data_2 = data_act_2();
  $data_3 = data_act_3();
  $data_4 = data_act_4();
  //1-SA.php
?>

<?php 
  //if ($uaenc === '3')
  //redirect('home.php',false);
  //elseif ($uaenc === '4')
  //echo'';
  //elseif ($uaenc === '5')
  //echo'';
  //elseif ($uaenc === '6')
  //echo'';
  //elseif ($uaenc === '2')
  //echo'';
  //elseif ($uaenc === '1')
  //echo'';
  //else
  //redirect('home.php',false);
?>

<?php include_once('layouts/header.php'); ?>
  
<div class="row">
  <div>
  <?php echo display_msg($msg); ?>
  </div>
</div>

<?php // Entrega para Formatos en Abiertas Usuario ?>
  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong>
  <img class="img-tittle" src=".\libs\css\img\B\note.png">
  <span>Entrega para Formatos Abiertas (Entrantes)</span>
  </strong>
  <div class="pull-right">
  <?php // Lugar para Boton ?>
  </div>
  </div>
  <div class="panel-body">


  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center">Tipo de Solicitudes Resueltas (Global):</th>
  </tr>
  </thead>
  <tbody>

<td class="text-center">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Tipo de Solicitud:</th>
  <th class="text-center" style="width: 5%;">Conteo:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($data_4 as $dat4):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($dat4['Tipo']); ?></td>
  <td class="text-center"> <?php echo remove_junk($dat4['Conteo']); ?></td>
  </tr>
  <?php endforeach; ?>


  
  <tr>
    
  </tr>
  </tbody>
  </table>

  <table class="table table-bordered table-striped" >
  <tr>
  <td class="text-center" style="width: 20%;"></td>
  <td class="text-center" style="width: 40%;">
  <canvas id="myChart-p"></canvas>
  <script src="../RC/libs/js/chart.js"></script>
  <script>
  var ctx = document.getElementById('myChart-p').getContext('2d');
  var chart = new Chart(ctx, {
  type: 'doughnut',
  data:{
  datasets: [{
  data:             [<?php foreach ( $data_4 as $result):?><?php $total_1  = remove_junk($result['Conteo']);?> '<?php echo $total_1;?>', <?php endforeach; ?>],
  backgroundColor:  [<?php foreach ( $data_4 as $result):?><?php $color_1  = remove_junk($result['Color']);?> '<?php echo $color_1;?>', <?php endforeach; ?>],
  label: 'Formato'}],
  labels:           [<?php foreach ( $data_4 as $result):?><?php $format_1 = remove_junk($result['Tipo']);?> '<?php echo  $format_1;?>', <?php endforeach; ?>]},
  options: {responsive: false}
  });
  </script>
</td>
<td class="text-center" style="width: 20%;"></td>
</table>

</td>


</table>


  
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center">Usuarios que ingresa Solicitudes (Global):</th>
  </tr>
  </thead>
  <tbody>

<td class="text-center">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Usuario:</th>
  <th class="text-center" style="width: 5%;">Conteo de Solicitudes Agregadas:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($data_1 as $dat1):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($dat1['Usuario']); ?></td>
  <td class="text-center"> <?php echo remove_junk($dat1['Conteo']); ?></td>
  </tr>
  <?php endforeach; ?>
  <tr>
  </tr>
  </tbody>
  </table>
</td>


<table class="table table-bordered table-striped" >
<thead>
<tr>
<th class="text-center">Usuarios que Solucionaron Solicitudes (Global):</th>
<th class="text-center">Usuarios que Cerrarron Solicitudes (Global):</th>
</tr>
</thead>
<tbody>

<td class="text-center">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Usuario:</th>
  <th class="text-center" style="width: 5%;">Conteo de Solicitudes Atendidas:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($data_2 as $dat2):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($dat2['Usuario']); ?></td>
  <td class="text-center"> <?php echo remove_junk($dat2['Conteo']); ?></td>
  </tr>
  <?php endforeach; ?>
  <tr>
  </tr>
  </tbody>
  </table>
</td>

<td class="text-center">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Usuario:</th>
  <th class="text-center" style="width: 5%;">Conteo de Solicitudes Cerradas:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($data_3 as $dat3):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($dat3['Usuario']); ?></td>
  <td class="text-center"> <?php echo remove_junk($dat3['Conteo']); ?></td>
  </tr>
  <?php endforeach; ?>
  <tr>
  </tr>
  </tbody>
  </table>
</td>

</tbody>
</table>


</div>
</div>
</div>
</div>
<?php // Fin ?>



</div>
</div>
<?php include_once('layouts/footer.php'); ?>
