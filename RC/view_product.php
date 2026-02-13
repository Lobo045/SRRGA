<?php
  $page_title = 'Ver Equipo';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(6);
?>

<?php
  $product = find_by_id('products',(int)$_GET['id']);
  $products = join_product_tableALL('products',(int)$_GET['id']);
  $all_photo = find_all('media');
  $model = remove_junk($product['pro_mod']);
  $find_mod_one = find_tabla_id('model',(int)$product['pro_mod']);
  $find_mark_one = find_tabla_id('mark',(int)$product['pro_mark']);
  $find_type_one = find_tabla_id('categories',(int)$product['categorie_id']);
  $find_status_one = find_tabla_id_view('status',(int)$product['pro_stat']);
  $find_assign_one = find_tabla_id('users',(int)$product['pro_asign']);
  $find_edit_one = find_tabla_id('users',(int)$product['us_mod']);
  $find_add_one = find_tabla_id('users',(int)$product['us_add']);
  $modelpro = find_image($model);
  $all_mark = find_all('mark');
  $all_model = find_allOrdmod('model');
  $all_stat = find_all('status');
  $all_user = find_allOrdus('users');
  $all_userar = find_all('user_area');
  $all_munact = find_allactive('municipality');
  if(!$product){
  $session->msg("d","Missing product id.");
  redirect('product.php');
  }
?>


<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-12">
  <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
        <div class="panel-heading">
              <strong>
              <img class="img-botton" src=".\libs\css\img\W\equip.png">
              <span>Informacion de Equipo, No. Equipo: <?php echo (int)$product['id'] ?></span>
              </strong>
            <div id="botton-right">
            <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
            <a href="imp_one_equip.php?id=<?php echo (int)$product['id'];?>" type="submit" class="btn btn-primary" target="_blank"><img class="img-botton" src=".\libs\css\img\W\printer.png">Imprimir</a>
            </div>

        </div>

        <form method="post" action="edit_product.php?id=<?php echo (int)$product['id'] ?>">
            <table class="table " style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
            <td class="text-center" style="width: 10%;">
                <label for="Code Bar">Codigo de Barras:</label>
                <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="view-code" value="<?php echo remove_junk($product['pro_code']);?>">
            </td>

            <td class="text-center" style="width: 10%;">
            <label for="product-c.i">Codigo Interno:</label>
            <input readonly="readonly" disabled="true" type="text" class="text-center form-control form-number" name="product-ci" minlength="0" maxlength="5" value="<?php echo remove_junk($product['pro_code_int']);?>">
            </td>

            <td class="text-center" style="width: 10%;">
                <label for="Tipo">Tipo:</label>
                <?php  foreach ($find_type_one as $typ): ?>
                <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="view-tipo" value="<?php echo remove_junk($typ['name_cat']);?>">
                <?php endforeach; ?>
            </td>

            <td class="text-center" style="width: 10%;">
                <label for="Estado:">Estado:</label>
                <?php  foreach ($find_status_one as $sta): ?>
                <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="view-status" value="<?php echo remove_junk($sta['name_sta']);?>">
                <?php endforeach; ?>
            </td>

            <td class="text-center" style="width: 10%;">
              <label for="Ingresado">ingresado por:</label>
              <?php  foreach ($find_add_one as $addon): ?>
              <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="view-ingresado" value="<?php echo remove_junk($addon['name']);?> <?php echo remove_junk($addon['ap_pat']); ?> <?php echo remove_junk($addon['ap_mat']); ?>">
              <?php endforeach; ?>
            </td>

            <td class="text-center" style="width: 10%;">
              <label for="Ingresado">Editado por:</label>
              <?php  foreach ($find_edit_one as $edion): ?>
                <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="view-agregado" placeholder="Sin Modificacion" value="<?php echo remove_junk($edion['name']);?> <?php echo remove_junk($edion['ap_pat']); ?> <?php echo remove_junk($edion['ap_mat']); ?>">
              <?php endforeach; ?>
            </td>

            <table style="border-collapse: collapse; width: 100%;">
            <td class="text-center" style="width: 40%;">
                <div class="panel-body">
                <div class="col-md-12">
                <label for="view-title">Descripcion:</label>
                <div class="form-group">
                <div class="input-group">
                    <span class="input-group-addon">
                    <i class="glyphicon glyphicon-th-large"></i>
                    </span>
                    <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="view-descripcion" value="<?php echo remove_junk($product['pro_des']);?>">
                </div>
                </div>
                </div>
                </div> 
            </td>
            </table>

            <table class="table">

            <td class="text-center" style="width: 15%;">
                <label for="Model">Marca:</label>
                </span>
                <?php  foreach ($find_mark_one as $mar): ?>
                <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="view-marca" value="<?php echo remove_junk($mar['name_mark']);?>">
                <?php endforeach; ?>
            </td>

            <td class="text-center" style="width: 15%;">
                <label for="Model">Modelo:</label>
                <?php  foreach ($find_mod_one as $mod): ?>
                <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="view-model" value="<?php echo remove_junk($mod['name_mod']);?>">
                <?php endforeach; ?>
            </td>

            <td class="text-center" style="width: 15%;">
                <label for="view-serial">N/S:</label>
                <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="view-serial" value="<?php echo remove_junk($product['pro_ser']);?>">
            </td>

            <td class="text-center" style="width: 15%;">
                <label for="product-serial">IP Asignado:</label>
                <input type="text" class="text-center form-control" name="product-ip" required disabled placeholder="N/A" autocomplete="off" value="<?php echo remove_junk($product['pro_ip']);?>">
            </td>

            </table>

            <table class="table">
            <td class="text-center" style="width: 5%;">
            </td>

            <td class="text-center" style="width: 25%;">
              <label for="ubic">Ubicacion:</label>
              <?php $find_place = find_tabla_id('places',(int)$product['pla_sub']);?>
              <?php foreach ($find_place as $fpla): ?>
              <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="ubic" placeholder="Sin Ubicacion" value="<?php echo remove_junk($fpla['place']);?>">
              <?php endforeach; ?>
            </td>

            <td class="text-center" style="width: 25%;">
              <label for="Asignado">Asignado:</label>
              <?php  foreach ($find_assign_one as $aig): ?>
              <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="view-asignado" value="<?php echo remove_junk($aig['name']);?> <?php echo remove_junk($aig['ap_pat']); ?> <?php echo remove_junk($aig['ap_mat']); ?>">
              <?php endforeach; ?>
            </td>

            <td class="text-center" style="width: 25%;">
              <label for="Area">Area:</label>
              <?php foreach ($find_assign_one as $asi): ?>
              <?php $find_area_one = find_tabla_id('user_area',(int)$asi['user_dept']);?>
              <?php foreach ($find_area_one as $are): ?>
              <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="view-area" value="<?php echo remove_junk($are['area_name']);?>">
              <?php endforeach; ?>
              <?php endforeach; ?>
            </td>


      <td class="text-center" style="width: 5%;">
      </td>

      </table>

      <table class="table">
      <td class="text-center" style="width: 10%;">
         <h3>Ubicacion</h3>   
      </td>
</table>

            <table style="border-collapse: collapse; width: 100%;">
            <td class="text-center" style="width: 10%;">
            <?php foreach ($modelpro as $pro):?>
            <?php if($pro['media_id'] === '0'): ?>
            <img  class="img-circle img-equip" src="uploads/models/no_image.jpg" alt="">
            <?php else: ?>
            <img class="img-circle img-equip" src="uploads/models/<?php echo ($pro['file_name']); ?>" alt="">
            <?php endif; ?>
            <?php endforeach; ?>
            </td>
            </table>

            <table style="border-collapse: collapse; width: 100%;">
            <td class="text-center" style="width: 40%;">
            </td>
                </td>
                    <td>
                    <div class="panel-body">
                    <div class="col-md-5">
                    <div class="input-group">
                    <button class="btn btn-danger" onclick="window.history.go(-1); return false;"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
                    </div>
                    </div>
                    </div>
                </td>

            <td class="text-center" style="width: 40%;">
            </td>
            </table>
        </form>

        </div>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>
