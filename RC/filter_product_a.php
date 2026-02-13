<?php
  $page_title = 'Filtro de Equipos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
  $all_categories   = find_all('categories');
  $all_place        = find_all_place_active('places');
  $all_model        = find_allOrdmod('model');
  $all_mark         = find_allactive('mark');
  $all_stat         = find_allactive('status');
  $all_user         = find_allOrdus('users');
?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
<div class="row">
  <div class="col-md-12">
  <?php echo display_msg($msg); ?>
  </div>
</div>


<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-heading">
  <strong>
    <span class="glyphicon-panel glyphicon-list-alt"></span>
    <span>Filtro Busqueda</span>
  </strong>
  </div>

<?php
  if(isset($_POST['validate'])){
    if(empty($errors)){
      $p_sup    = remove_junk($db->escape($_POST['product-place']));
      $p_cat    = remove_junk($db->escape($_POST['product-categorie']));
      $p_mod    = remove_junk($db->escape($_POST['product-model']));
      $p_mark   = remove_junk($db->escape($_POST['product-mark']));
      $p_sta    = remove_junk($db->escape($_POST['product-status']));
      $p_asig   = remove_junk($db->escape($_POST['product-asign']));
      $session->msg('s',' Busqueda Exitosa.');
      redirect('filter_product_b?F1='.$p_mod.'&F2='.$p_cat.'&F3='.$p_sta.'&F4='.$p_asig.'&F5='.$p_sup.'&F6='.$p_mark, false);
    } else{
      $session->msg('d',' Fallo en el filtro.');
      redirect('filter_product_a.php',false);
    }
  }
?>


<form method="post" action="filter_product_a">
  <table class="table">
    <input hidden type="text" name="validate" value='1'>
    <td class="text-center" style="width: 20%;">
      <div class="form-group">
      <label for="product-categorie">Tipo de Equipo:</label>
      <select class="form-control" name="product-categorie" required>
      <option value="">Seleccione Categoría</option>
      <option value="%">Todo</option>
      <?php  foreach ($all_categories as $cat): ?>
      <option value="<?php echo (int)$cat['id'] ?>">
      <?php echo $cat['name_cat'] ?></option>
      <?php endforeach; ?>
      </select>
      </div>
    </td>

    <td class="text-center" style="width: 20%;">
      <div class="form-group">
      <label for="product-mark">Marca del Equipo:</label>
      <select class="form-control" name="product-mark" required>
      <option value="">Seleccione Marca</option>
      <option value="%">Todo</option>
      <?php  foreach ($all_mark as $mark): ?>
      <option value="<?php echo (int)$mark['id'] ?>">
      <?php echo $mark['name_mark'] ?></option>
      <?php endforeach; ?>
      </select>
      </div>
    </td>

    <td class="text-center" style="width: 20%;">
      <div class="form-group">
      <label for="product-model">Modelo del Equipo:</label>
      <select class="form-control" name="product-model" required>
      <option value="">Seleccione Modelo</option>
      <option value="%">Todo</option>
      <?php  foreach ($all_model as $mod): ?>
      <option value="<?php echo (int)$mod['id'] ?>">
      <?php echo $mod['name_mod'] ?></option>
      <?php endforeach; ?>
      </select>
      </div>
    </td>
  </table>

  <table class="table">
    <td class="text-center" style="width: 5%;">
    </td>

    <td class="text-center" style="width: 20%;">
      <div class="form-group">
      <label for="product-place" class="control-label">Ubicacion:</label>
      <select class="form-control" name="product-place" required>
      <option value="">Seleccione Ubicacion</option>
      <option value="%">Todo</option>
      <?php  foreach ($all_place as $apla): ?>
      <option value="<?php echo (int)$apla['id'] ?>">
      <?php echo $apla['place'] ?></option>
      <?php endforeach; ?>
      </select>
      </div>
    </td>

    <td class="text-center" style="width: 20%;">
      <div class="form-group">
      <label for="product-asign">Equipo Asignado:</label>
      <select class="form-control" name="product-asign" required>
      <option value="">Seleccione Usuario</option>
      <option value="%">Todo</option>
      <?php  foreach ($all_user as $use): ?>
      <option value="<?php echo (int)$use['id']; ?>" <?php if($product['pro_asign'] === $use['id']): echo "selected"; endif; ?> >
      <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']); ?></option>
      <?php endforeach; ?>
      </select>
      </div>
    </td>

    <td class="text-center" style="width: 20%;">
      <div class="form-group">
      <label for="Estado">Condicion del Equipo:</label>
      <select class="form-control" name="product-status" required>
      <option value="">Seleccione Condicion</option>
      <option value="%">Todo</option>
      <?php  foreach ($all_stat as $sta): ?>
      <option value="<?php echo (int)$sta['id'] ?>">
      <?php echo $sta['name_sta'] ?></option>
      <?php endforeach; ?>
      </select>
      </div>
    </td>

    <td class="text-center" style="width: 5%;">
    </td>
  </table>


  <table class="table">
    <td class="text-center" style="width: 40%;">
    </td>
    <td class="text-center" style="width: 5%;">
      <a href="control_inventory" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </td>

    <td class="text-center" style="width: 5%;">
      <button type="submit" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar</button>
    </td>
  </table>
</form>

</div>
</div>
</div>
</div>

<?php include_once('layouts/footer.php'); ?>
