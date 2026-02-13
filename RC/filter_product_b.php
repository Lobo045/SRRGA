<?php
  $page_title = 'Filtro de Equipos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
  $products         = find_filter_b($_REQUEST['F1'],$_REQUEST['F2'],$_REQUEST['F3'],$_REQUEST['F4'],$_REQUEST['F5'],$_REQUEST['F6']);
  $count_find       = count_find_filter_b($_REQUEST['F1'],$_REQUEST['F2'],$_REQUEST['F3'],$_REQUEST['F4'],$_REQUEST['F5'],$_REQUEST['F6']);
  $all_categories   = find_all('categories');
  $all_place        = find_all_place_active('places');
  $all_model        = find_allOrdmod('model');
  $all_stat         = find_allactive('status');
  $all_user         = find_allOrdus('users');
?>


<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
<div class="row">
  <div class="col-md-12">
  <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-headingop clearfix">
<strong>
<img class="img-tittle" src=".\libs\css\img\B\note.png">
<span>Filtro de Equipos</span>
</strong>
<div class="pull-right">
<a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
<a class="btn btn-accept" onclick="export_table_to_csv('Equipos.csv')"><img class="img-botton" src=".\libs\css\img\W\note.png">Generar CSV</a>
<a href="filter_product_b_rep?F1=<?php echo $_REQUEST['F1'];?>&F2=<?php echo $_REQUEST['F2'];?>&F3=<?php echo $_REQUEST['F3'];?>&F4=<?php echo $_REQUEST['F4'];?>&F5=<?php echo $_REQUEST['F5'];?>&F6=<?php echo $_REQUEST['F6'];?>" type="submit" name="submitsol" class="btn btn-primary" target="_blank"><img class="img-botton" src=".\libs\css\img\W\printer.png">Imprimir</a>
<a href="add_product" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\add.png">Agregar Equipo</a>
</div>
</div>
<div class="panel-body">
<table>
         </div>
        </div>
        <div class="panel-body">
        <table class="table table-bordered table-striped">
        <?php foreach ($count_find as $count):?>
          <td class="text-center"><p class="form-view">Equipos encontrados: <?php echo remove_junk($count['COUNT(*)']);?></p></td>
        <?php endforeach; ?>
        </table>
          <table class="table table-bordered table-striped">
   
              <tr>
                <th class="text-center" style="width: 1%;">No.:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Imagen:</th>
                <th class="text-center" style="width: 10%;">Categoria:</th>
                <th class="text-center" style="width: 7%;">C.I:</th>
                <th class="text-center" style="width: 7%;">Codigo:</th>
                <th class="text-center" style="width: 5%;">Marca:</th>
                <th class="text-center" style="width: 10%;">Modelo:</th>
                <th class="text-center" style="width: 10%;">N/S:</th>
                <th class="text-center" style="width: 10%;">Ubicado:</th>
                <th class="text-center" style="width: 10%;">Asignado a:</th>
                <th class="text-center" style="width: 30%;">Fecha:</th>
                <th class="text-center" style="width: 100px;">Acciones:</th>
              </tr>

                  <?php foreach ($products as $product):?>
                <tr>
                  <td class="text-center"><?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($product['name_sta']); ?></td>
                  <td>
                    <?php if($product['media_id'] === '0'): ?>
                    <img  class="img-avatar img-circle" src="uploads/models/no_image.jpg" alt="">
                    <?php else: ?>
                    <img class="img-avatar img-circle" src="uploads/models/<?php echo $product['file_name']; ?>" alt="">
                    <?php endif; ?>
                  </td>
                  <td class="text-center"> <?php echo remove_junk($product['name_cat']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['pro_code_int']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['pro_code']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['name_mark']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['name_mod']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['pro_ser']); ?></td> 
                  <td class="text-center"> <?php echo remove_junk($product['place']); ?></td> 
                  <td class="text-center"> <?php echo remove_junk($product['usname']); ?></td>
                  <td class="text-center"> <?php echo read_date($product['date']); ?></td>
                  <td class="text-center">
                      <div class="btn-group">
                      <a href="view_product.php?id=<?php echo (int)$product['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                      </a>
                      <a href="edit_product.php?id=<?php echo (int)$product['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                      </a>
                  </td>
                </tr>

                
              <?php endforeach; ?>
          </table>

        </div>
      </div>
    </div>
  </div>

<?php include_once('layouts/footer.php'); ?>
