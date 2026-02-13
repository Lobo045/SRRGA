<?php
  $page_title = 'Almacen';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $depto = remove_junk(ucfirst($user['user_dept']));
  $totbox_I = count_box_total_1(1);
  $totbox_C = count_box_incomplet(2);
  $totbox_E = count_box_total_2(4);
  $totbox_cancel = count_box_total_2(5);
  $totform  = count_box_new();
  $totbox   = count_box_total();
?>

<?php foreach ($totbox_C as $totb):?>
<?php $countbox_C = remove_junk($totb['totbox']); ?></td>
<?php endforeach; ?>
<?php foreach ($totbox_I as $totb):?>
<?php $countbox_I = remove_junk($totb['totbox']); ?></td>
<?php endforeach; ?>
<?php foreach ($totbox_E as $totb):?>
<?php $countbox_E = remove_junk($totb['totbox']); ?></td>
<?php endforeach; ?>
<?php foreach ($totbox_cancel as $totb):?>
<?php $countbox_cancel = remove_junk($totb['totbox']); ?></td>
<?php endforeach; ?>

<?php include_once('layouts/header.php'); ?>
  

<?php //Permisos
 if ( $depto === '1' ||  $depto === '18'){echo '';}
  else{
  $session->msg("d","No cuenta con el permiso para ver esta ventana.");
  redirect('home.php',false);}
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php // Botones ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-list-alt"></span>
    <span>Menu</span>
    </strong>
  </div>
  <div class="panel-body">
    <a href="18-control_ent_search_1" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Entrega por Usuario</a>
    <a href="18-control_ent_search_2" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Entrega por Ubicacion</a>
    <a href="18-control_ent_search_3" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Fecha ultimo movimiento</a>
    <a href="18-report_delivery" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-th-list"></span>Reportes</a>
  </div>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-inbox"></span>
  <span>Conteos de Almacen</span>
  </strong>
  <?PHP//div pull-right?>
  <div class="pull-right">
  </div>
<?PHP//div pull-right?>
</div>

<div class="panel-body">
<table style="width: 100%;" class="table table-bordered table-striped">
<thead>
<tr>
<th class="text-center" style="width: 50%;">Descripcion:</th>
<th class="text-center" style="width: 50%;">#</th>
</tr>
</thead>
<tbody>
<tr>
<td class="text-center">Total de Cajas con Lote Completa</td>
<td class="text-center"><?php echo $countbox_C;?></td>
</tr>
<tr>
<td class="text-center">Total de Cajas Vacias (Sin Formatos)</td>
<td class="text-center"><?php echo $countbox_E;?></td>
</tr>

<?php foreach ($totform as $totf):?>
<tr>
<td class="text-center"><?php echo remove_junk($totf['format_name']); ?></td>
<td class="text-center"><?php echo remove_junk($totf['sform']); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<?php // Grafica 0 ?>
<table style="width: 100%;" class="table table-grafic">
  <thead>
  <tr>
  <th class="text-center" style="width: 50%;">Grafica con Total Ingresado:</th>
  </tr>
  </thead>
  <tbody>
  <tr>
  <td class="text-center">
  <table>
  <td class="text-center" style="width: 100%;"></td>
  <canvas id="myChart-p"></canvas>
  <script src="../RC/libs/js/chart.js"></script>
  
  <?php
  $grafic_p = grafic_format_t();
  ?>
  <script>
  var ctx = document.getElementById('myChart-p').getContext('2d');
  var chart = new Chart(ctx, {
  type: 'doughnut',
  data:{
  datasets: [{
  data:             [<?php foreach ( $grafic_p as $result):?><?php $total_1  = remove_junk($result['Total']);?> '<?php echo $total_1;?>', <?php endforeach; ?>],
  backgroundColor:  [<?php foreach ( $grafic_p as $result):?><?php $color_1  = remove_junk($result['color_type']);?> '<?php echo $color_1;?>', <?php endforeach; ?>],
  label: 'Formato'}],
  labels:           [<?php foreach ( $grafic_p as $result):?><?php $format_1 = remove_junk($result['format_name']);?> '<?php echo  $format_1;?>', <?php endforeach; ?>]},
  options: {responsive: false}
  });
  </script>
  </td>
  <td class="text-center" style="width: 40%;"></td>
  <td class="text-center" style="width: 1%;"></td>
  </table>
  </td>
  </tr>
  </tbody>
</table>

<?php $grafic = grafic_box(1);?>
<?php foreach ($grafic as $graf):?>
<?php 
$format_t_1 = remove_junk(ucfirst($graf['tipo']));
$format_b_1 = remove_junk(ucfirst($graf['cajas']));
$format_f_1 = remove_junk(ucfirst($graf['Formatos']));?>
<?php endforeach; ?>

<?php $grafic = grafic_box(2);?>
<?php foreach ($grafic as $graf):?>
<?php 
$format_t_2 = remove_junk(ucfirst($graf['tipo']));
$format_b_2 = remove_junk(ucfirst($graf['cajas']));
$format_f_2 = remove_junk(ucfirst($graf['Formatos']));?>
<?php endforeach; ?>

<?php $grafic = grafic_box(3);?>
<?php foreach ($grafic as $graf):?>
<?php 
$format_t_3 = remove_junk(ucfirst($graf['tipo']));
$format_b_3 = remove_junk(ucfirst($graf['cajas']));
$format_f_3 = remove_junk(ucfirst($graf['Formatos']));?>
<?php endforeach; ?>

<?php $grafic = grafic_box(4);?>
<?php foreach ($grafic as $graf):?>
<?php 
$format_t_4 = remove_junk(ucfirst($graf['tipo']));
$format_b_4 = remove_junk(ucfirst($graf['cajas']));
$format_f_4 = remove_junk(ucfirst($graf['Formatos']));?>
<?php endforeach; ?>

<?php $grafic = grafic_box(5);?>
<?php foreach ($grafic as $graf):?>
<?php 
$format_t_5 = remove_junk(ucfirst($graf['tipo']));
$format_b_5 = remove_junk(ucfirst($graf['cajas']));
$format_f_5 = remove_junk(ucfirst($graf['Formatos']));?>
<?php endforeach; ?>

<table style="width: 100%;" class="table table-bordered table-striped">
<thead>
<tr>
  <th class="text-center" style="width: 50%;">Por Caja</th>
  <th class="text-center" style="width: 50%;">Por Formato</th>
</tr>
</thead>
<tbody>

<tr>
<td class="text-center">

<?php // Grafica 1 ?>
<?php $grafic_p = grafic_box_p();?>
<table style="width: 100%;" class="table table-bordered table-striped">
  <thead>
    <tr>
      <th class="text-center" style="width: 50%;">Formato:</th>
      <th class="text-center" style="width: 50%;">Numero de cajas en existencia</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($grafic_p as $result):?>
    <tr>
      <td class="text-center" >
      <span class="label" style="background-color:<?php echo remove_junk($result['color_type'])?>;"><?php echo remove_junk($result['format_name'])?></span>
      </td>
      <td class="text-center"><?php echo remove_junk($result['Total']); ?></td>
    </tr>
    <?php endforeach; ?>
    <tr>
      <td class="text-center"></td>
      <td class="text-center"></td>
    </tr>
  </tbody>
</table>

<table style="width: 100%;" class="table table-grafic">
  <td class="text-center">
  <canvas id="myChart-2"></canvas>
  <script src="../RC/libs/js/chart.js"></script>
  <script>
  var ctx = document.getElementById('myChart-2').getContext('2d');
  var chart = new Chart(ctx, {
  type: 'doughnut',
  data:{
  datasets: [{
  data:             [<?php foreach ( $grafic_p as $result):?><?php $total_1  = remove_junk($result['Total']);?> '<?php echo $total_1;?>', <?php endforeach; ?>],
  backgroundColor:  [<?php foreach ( $grafic_p as $result):?><?php $color_1  = remove_junk($result['color_type']);?> '<?php echo $color_1;?>', <?php endforeach; ?>],
  label: 'Formato'}],
  labels:           [<?php foreach ( $grafic_p as $result):?><?php $format_1 = remove_junk($result['format_name']);?> '<?php echo  $format_1;?>', <?php endforeach; ?>]},
  options: {responsive: false}
  });
  </script>
  </td>
</table>
</td>

<td class="text-center">
<?php // Grafica 2 ?>
<?php $grafic_p = grafic_format_p();?>
<table style="width: 100%;" class="table table-bordered table-striped">
  <thead>
    <tr>
      <th class="text-center" style="width: 50%;">Formato:</th>
      <th class="text-center" style="width: 50%;">Numero de Formatos</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($grafic_p as $result):?>
    <tr>
      <td class="text-center" >
      <span class="label" style="background-color:<?php echo remove_junk($result['color_type'])?>;"><?php echo remove_junk($result['format_name'])?></span>
      </td>
      <td class="text-center" ><?php echo remove_junk($result['Total']); ?></td>
    </tr>
    <?php endforeach; ?>
    <tr>
      <td class="text-center"></td>
      <td class="text-center"></td>
    </tr>
  </tbody>
</table>

<table style="width: 100%;" class="table table-grafic">
  <td class="text-center">
  <canvas id="myChart-3"></canvas>
  <script src="../RC/libs/js/chart.js"></script>
  <script>
  var ctx = document.getElementById('myChart-3').getContext('2d');
  var chart = new Chart(ctx, {
  type: 'doughnut',
  data:{
  datasets: [{
  data:             [<?php foreach ( $grafic_p as $result):?><?php $total_1  = remove_junk($result['Total']);?> '<?php echo $total_1;?>', <?php endforeach; ?>],
  backgroundColor:  [<?php foreach ( $grafic_p as $result):?><?php $color_1  = remove_junk($result['color_type']);?> '<?php echo $color_1;?>', <?php endforeach; ?>],
  label: 'Formato'}],
  labels:           [<?php foreach ( $grafic_p as $result):?><?php $format_1 = remove_junk($result['format_name']);?> '<?php echo  $format_1;?>', <?php endforeach; ?>]},
  options: {responsive: false}
  });
  </script>
  </td>

  <td class="text-center">
</table>

</td>

</tbody>
</table>


</div>
</div>
</div>
</div>

  <?php include_once('layouts/footer.php'); ?>
