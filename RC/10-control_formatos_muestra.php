<?php
  $page_title = 'Almacen';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user = current_user();
?>

<?php include_once('layouts/header.php'); ?>
  
<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

  <?php // Botones ?>
<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-headingop clearfix">
<strong>
<img class="img-tittle" src=".\libs\css\img\B\note.png">
<span>Proceso de Formato</span>
</strong>
</div>
<div class="panel-body">

<table class="table table-bordered table-striped">

<thead>
<tr>
<th class="text-center">#</th>
<th class="text-center">Paso:</th>
<th class="text-center">Detalle:</th>
</tr>
</thead>
<tbody>
<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">
<a href="10-control_rem" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Paso 1: Registro de Stock</a>
</td>
<td class="text-center">Administracion de almacen y registro del Stock en Cajas para disponer a entrega, esto con el fin de solicitar mas actas si el numero baja.</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">
<a href="10-control_ent" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\recon.png">Paso 2: Entrega y Revision (En Proceso)</a>
</td>
<td class="text-center">Proceso de revision sobre lo solicitado por el oficial en el area de almacen, aclaraciones y revision de stock en la oficialia con lo entregado en el Reporte de Oficialia.</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">
<a href="10-control_reception" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\book.png">Paso 3: Reporte Oficialia(X)</a>
</td>
<td class="text-center">Reporte y Solicitud de Actas para entrega, este paso es requerido para realizar el paso 2, se encuentra en proceso con codigo solo Interno. </td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">
<a href="10-data_formatos" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\book.png">DATA: Formatos</a>
</td>
<td class="text-center">Informacion Formatos. </td>
</tr>

</tbody>
</table>

</div>
</div>
</div>
</div>

  <?php include_once('layouts/footer.php'); ?>
