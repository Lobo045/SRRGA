
<?php
  $page_title = 'Lista de Municipios';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  $all_muni = find_allactive('municipality');
   page_require_level(2);

?>
<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>



<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-map-marker"></span><span>Listado de estados de la República Mexicana</span></strong>
    <div class="pull-right"><a href="add_product.php" class="btn btn-primary">Agragar Municipio</a></div>
  </div>
  <div class="panel-body">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th class="text-center" style="width: 100px;">No.</th>
          <th class="text-center" style="width: 15%;"> Municipios </th>
          <th class="text-center" style="width: 50%;"> Observacion </th>
          <th class="text-center" style="width: 15%;"> Fecha Captura </th>
          <th class="text-center" style="width: 15%;"> Ultimo Movimiento </th>
          <!-- Desabilitado <th class="text-center" style="width: 100%;"> Accion </th> -->
        </tr>
      </thead>
      <tbody>
        <?php?>
        <?php  foreach ($all_muni as $muni): ?>
        <option value="<?php echo (int)$muni['id'] ?>"></option>
          <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center"> <?php echo remove_junk($muni['name']); ?></td>
            <td class="text-center"> <?php echo remove_junk($muni['obse_mun']); ?></td>
            <td class="text-center"> <?php echo remove_junk($muni['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($muni['last_mov']); ?></td>
            <td class="text-center" hidden>
            <!-- Desabilitado
            <div class="btn-group">
              <a href="edit_municipality.php?id=<X?php echo (int)$muni['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
                <span class="glyphicon glyphicon-edit"></span>
              </a>
              <a href="delete_product.php?id=<X?php echo (int)$muni['id'];?>" class="btn btn-danger btn-xs"  title="Eliminar" data-toggle="tooltip">
                <span class="glyphicon glyphicon-trash"></span>
              </a>
              -->
          <?php endforeach; ?>
          </td> 
          </tr>
      </tbody>
    </table>
  </div>
</div></div></div>
  <?php include_once('layouts/footer.php'); ?>
