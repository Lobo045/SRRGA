<?php
  $page_title = 'Lista Equipos Impresion';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(3);
  $result = find_by_imp($_GET['list']);
?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
<div  class="col-md-12">
<div class="panel panel-default">
<div class="panel-heading clearfix">
<strong>
<img class="img-tittle" src=".\libs\css\img\B\user.png">
<span>Listados de Impresion de Equipos</span>
</strong>
<div class="pull-right">
</div>
</div>
              
<table class="table table-bordered table-striped">
<thead>
<tr>
<th class="text-center" style="width: 1%;">#:</th>
<th class="text-center" style="width: 1%;">Codigo:</th>
<th class="text-center" style="width: 10%;">Estado:</th>
<th class="text-center" style="width: 5%;">Imagen:</th>
<th class="text-center" style="width: 10%;">Tipo:</th>
<th class="text-center" style="width: 10%;">Marca:</th>
<th class="text-center" style="width: 10%;">Modelo:</th>
<th class="text-center" style="width: 10%;">N/S:</th>
<th class="text-center" style="width: 5%;">Asignado:</th>
<th class="text-center" style="width: 10%;">Acciones:</th>
</tr>
</thead>
<tbody>
<?php foreach ($result as $val):?>
<tr>
<td><?php echo $n++; ?></td>
<td class="text-center">  <?php echo mb_strtoupper($val['pro_code_imp']); ?></td>
<td class="text-center"> <?php echo mb_strtoupper($val['name_sta']); ?></td>
<td align="center">
<?php if($val['media_id'] === '0'): ?>
<img class="center zoomin-img img-circle" src="uploads/models/no_image.jpg" alt="">
<?php else: ?>
<img class="center zoomin-img img-circle" src="uploads/models/<?php echo $val['file_name']; ?>" alt="">
<?php endif; ?>
</td>
<td class="text-center"> <?php echo mb_strtoupper($val['name_cat']); ?></td>
<td class="text-center"> <?php echo mb_strtoupper($val['name_mark']); ?></td>
<td class="text-center"> <?php echo mb_strtoupper($val['name_mod']); ?></td>
<td class="text-center"> <?php echo mb_strtoupper($val['pro_ser']); ?></td>
<td class="text-center"> <?php echo mb_strtoupper($val['usname']); ?> <?php echo mb_strtoupper($val['ap_pat']); ?> <?php echo mb_strtoupper($val['ap_mat']); ?></td>
<td class="text-center">
<div class="btn-group">
<a href="view_product.php?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
<img class="img-minbot" src=".\libs\css\img\W\magni.png">
</a>
<a href="edit_product.php?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
<img class="img-minbot" src=".\libs\css\img\W\edit.png">
</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table> 

</div>
</div>

  <?php include_once('layouts/footer.php'); ?>
