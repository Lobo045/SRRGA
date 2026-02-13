<?php
  $page_title = 'Busqueda Archivo';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ψ-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);

  $data_1     = spec_cha_d($_REQUEST['F1']);
  $data_2     = spec_cha_d($_REQUEST['F2']);
  $data_3     = spec_cha_d($_REQUEST['F3']);
  $search     = Ψ_find_filter_b($data_1,$data_2,$data_3);
  $count_find = Ψ_count_find_filter_b($data_1,$data_2,$data_3);

?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-format-neutral clearfix">
<strong>
<span class="glyphicon-panel glyphicon-search"></span>
<span>Busqueda de solicitud</span>
</strong>
<div class="pull-right">
<a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
</div>
</div>
<div class="panel-body">
<table>
</div>
</div>
<div class="panel-body">
<table class="table"><tr><th class="text-center" style="width: 30%;">Limite de busqueda 10</th></tr></table>
<table class="table table-bordered table-striped">
<?php foreach ($count_find as $count):?>
<td class="text-center"><p class="form-view">Datos Encontrados: <?php echo remove_junk($count['COUNT(*)']);?></p></td>
<?php endforeach; ?>
</table>


<table class="table table-bordered table-striped">
<tr>
  <th class="text-center">#</th>
  <th class="text-center">Tipo:</th>
  <th class="text-center">Tipo de Acta:</th>
  <th class="text-center">Nombre:</th>
  <th class="text-center">Fecha Ingreso:</th>
  <th class="text-center">Ingresa:</th>
  <th class="text-center">Solicitante documentación:</th>
  <th class="text-center">Depto:</th>
  <th class="text-center">Fecha de Solicitud:</th>
  <th class="text-center">Estado de Archivo:</th>
  <th class="text-center" style="width: 15%;">Acciones:</th>
</tr>
<?php foreach ($search as $sea):?>    
  <tr>
    <td class="text-center"><?php echo count_id();?></td>
    <td class="text-center"><?php $det_act = find_table_n_foreach('tip_det_act',$sea['tip_det_act']); ?><span class="label <?php echo remove_junk($det_act['label_type']); ?>"><?php echo remove_junk($det_act['name_tip_act']); ?></span></td>
    <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$sea['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
    <td class="text-center"> <?php echo remove_junk($sea['nom_reg']);?><?php echo remove_junk($sea['apepat_reg']); ?> <?php echo remove_junk($sea['apemat_reg']); ?></td>
    <td class="text-center"> <?php echo read_date($sea['first_mov']);?></td>
    <td class="text-center"><?php $a_see_users_1 = find_nameuser($sea['us_add']); foreach ($a_see_users_1 as $asu1): echo remove_junk($asu1['name'].' '.$asu1['ap_pat']); endforeach;?></td>
    <td class="text-center"><?php $a_see_users_2 = find_nameuser($sea['a_us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?></td>
    <td class="text-center"><?php $a_see_depto_2 = find_namearea($asu2['user_dept']); foreach ($a_see_depto_2 as $asd2): echo remove_junk($asd2['area_name']); endforeach;?></td>
    <td class="text-center"> <?php echo read_date($sea['a_first_mov']);?></td>
    <td class="text-center"><?php $sol_act = find_table_n_foreach('status_sol',$sea['a_solu_req']); ?><span class="label <?php echo remove_junk($sol_act['label_type']); ?>"><?php echo remove_junk($sol_act['name_tipo']); ?></span></td>
    <?php //Funcion de Botones?>
    <td class="text-center"><a href="Ψ-view_request?data=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
    <?php if(remove_junk($sea['us_add']) === $usfix): ?> 
    <?php if($sea['a_check_disable'] === '0' & $sea['a_solu_req'] === '1'  OR $sea['a_solu_req'] === '6'):?><a href="Ψ-data_cancel?data=<?php echo spec_cha_e($sea['id_sub']);?>&datab=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-danger btn-xs" title="Cancelar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a><?php endif;?></td>
    <?php endif;?>
    </tr>
<?php endforeach; ?>

</table>

        </div>
      </div>
    </div>
  </div>

<?php include_once('layouts/footer.php'); ?>
