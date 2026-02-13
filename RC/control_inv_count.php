<?php
  $page_title = 'Lista de Equipos';
  require_once('includes/load.php');
  page_require_level(2);
  $products = join_product_table();
  $all_user = find_allactive('users');
  $usname = remove_junk(ucfirst($act_sol['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($act_sol['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3 = remove_junk(ucfirst($act_sol['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $id_sol =  remove_junk(ucfirst($act_sol['id']));
  $all_user = find_all('users');
  $counteqdu = count_equip_dup();
  $totalequip = count_equip_total();
  $totalusadd = count_equip_usadd();
  $totalusmod = count_equip_usmod();
  $statequip = count_equip_stat();
  $catequip = count_equip_cat();
  $catbequip = count_equip_cat_baja();
?>

<?php include_once('layouts/header.php'); ?>

<?php // Botones ?>
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-headingop clearfix">
<strong>
<span class="glyphicon-panel glyphicon-list-alt"></span>
<span>Menu</span>
</strong>
</div>
<div class="panel-body">
  <a href="control_inv_place" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-map-marker"></span>Equipos por Ubicacion</a>
  <a href="control_inv_user" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-user"></span>Equipos por Usuarios</a>
  <a href="control_inv_model" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-tasks"></span>Equipos por Modelo</a>
  <a href="control_inv_status" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-object-align-horizontal"></span>Equipos por Condicion</a>
  <a href="control_inv_ip" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-option-horizontal"></span>Equipos por IP</a>
  <a href="filter_product_a" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl  glyphicon-filter"></span>Filtro de Equipos</a>
  <a href="control_inv_umod" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-export"></span>Equipo Ultima Mod</a>
</div>
</div>
</div>
    
<?php // Conteo Total de Equipos?>
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-headingop clearfix">
<strong>
<span class="glyphicon-panel glyphicon-stats"></span>
<span>Conteo</span>
</strong>
</div>
<div class="panel-body">
<table class="table table-bordered table-striped" >
<thead>
<tr>
<th class="text-center" style="width: 100%;">Total de equipos Ingresados</th>
</tr>
</thead>
<tbody>
<?php foreach ($totalequip as $tote):?>
<tr>
<td class="text-center"> <?php echo remove_junk($tote['Total']); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<table class="table table-bordered table-striped" >

<table class="table table-bordered table-striped">
<thead>
<tr>
<th class="text-center" style="width: 50%;">Por Usuario que Registra</th>
<th class="text-center" style="width: 50%;">Por Usuario que Edita</th>
</tr>
</thead>
<tbody>

<tr>
<td class="text-center">
<table class="table table-bordered table-striped" >
<thead>
<tr>
  <th class="text-center" style="width: 5%;">Usuario que Ingresa:</th>
  <th class="text-center" style="width: 5%;">Conteo:</th>
</tr>
</thead>
<tbody>
<?php foreach ($totalusadd as $stae):?>
<tr>
<td class="text-center"> <?php echo remove_junk($stae['usname']); ?></td>
<td class="text-center"> <?php echo remove_junk($stae['Total']); ?></td>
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
  <th class="text-center" style="width: 5%;">Ediciones por Usuario:</th>
  <th class="text-center" style="width: 5%;">Conteo:</th>
</tr>
</thead>
<tbody>
<?php foreach ($totalusmod as $usm):?>
<tr>
<td class="text-center"> <?php echo remove_junk($usm['usname']); ?></td>
<td class="text-center"> <?php echo remove_junk($usm['Total']); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<?php foreach ($totalusmod as $usm):?>
<?php $data_1_u = remove_junk($usm['usname']); ?>
<?php $data_2_u = remove_junk($usm['Total']); ?>
<?php endforeach; ?>

</td>


</tr>
</tbody>
</table>
</table>

<table class="table table-striped" >
<td class="text-center" style="width: 25%;"></td>
<td class="text-center" style="width: 50%;">
  <table class="table table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 5%;">Condicion de Equipos:</th>
  <th class="text-center" style="width: 5%;">Conteo:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($statequip as $stae):?>
  <tr>
  <td class="text-center"> <?php echo remove_junk($stae['name_sta']); ?></td>
  <td class="text-center"> <?php echo remove_junk($stae['Total']); ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
  </table>
<td>
<td class="text-center" style="width: 25%;"></td>
</table>

<table class="table table-striped" >
  <td class="text-center">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 5%;">Categoria de Equipos: (No Incluye Baja o Traspaso)</th>
  <th class="text-center" style="width: 5%;">Conteo:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($catequip as $cate):?>
  <tr>
  <td class="text-center"> <?php echo remove_junk($cate['name_cat']); ?></td>
  <td class="text-center"> <?php echo remove_junk($cate['Total']); ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
  </table>
<td>

<td class="text-center">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 5%;">Categoria de Equipos: (Solo Baja o Traspaso)</th>
  <th class="text-center" style="width: 5%;">Conteo:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($catbequip as $catbe):?>
  <tr>
  <td class="text-center"> <?php echo remove_junk($catbe['name_cat']); ?></td>
  <td class="text-center"> <?php echo remove_junk($catbe['Total']); ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
  </table>
<td>
</table>

</div>
</div>
</div>
  <?php include_once('layouts/footer.php'); ?>
