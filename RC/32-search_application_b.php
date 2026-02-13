<?php
  $page_title = 'Busqueda Inhumación';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);

  $data_1     = spec_cha_d($_REQUEST['F1']);
  $data_2     = spec_cha_d($_REQUEST['F2']);
  $data_3     = spec_cha_d($_REQUEST['F3']);
  $data_4     = spec_cha_d($_REQUEST['F4']);
  $search     = find_32_filter_b($data_1,$data_2,$data_3,$data_4);
  $count_find = count_32_find_filter_b($data_1,$data_2,$data_3,$data_4);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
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
<table class="table"><tr><th class="text-center" style="width: 30%;">Limite de busqueda 30</th></tr></table>
<table class="table table-bordered table-striped">
<?php foreach ($count_find as $count):?>
<td class="text-center"><p class="form-view">Datos Encontrados: <?php echo remove_junk($count['COUNT(*)']);?></p></td>
<?php endforeach; ?>
</table>


<table class="table table-bordered table-striped">
<tr>
  <th class="text-center">#</th>
  <th class="text-center">Nombre Ingresado:</th>
  <th class="text-center">Nombre Difunto:</th>
  <th class="text-center">Tipo Difunto:</th>
  <th class="text-center">Certificado:</th>
  <th class="text-center">Folio:</th>
  <th class="text-center">Tipo Lugar:</th>
  <th class="text-center">Usuario que Ingresa:</th>
  <th class="text-center">Fecha de Ingreso:</th>
  <th class="text-center" style="width: 15%;">Acciones:</th>
</tr>
<?php foreach ($search as $sea):?>    
  <tr>
          <td class="text-center"> <?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($sea['pro_nom']);?> <?php echo remove_junk($sea['pro_apepat']);?> <?php echo remove_junk($sea['pro_apemat']);?></td>
          <td class="text-center"><?php echo remove_junk($sea['pro_nom_dif']);?> <?php echo remove_junk($sea['pro_apepat_dif']);?> <?php echo remove_junk($sea['pro_apemat_dif']);?></td>
          <td class="text-center"> 
            <?php 
            if (remove_junk($sea['pro_death']) === '0')
            echo'<span class="label label-danger">(N/A)</span>';
            if (remove_junk($sea['pro_death']) === '1')
            echo'<span class="label label-danger">Muerte Fetal</span>';
            if (remove_junk($sea['pro_death']) === '2')
            echo'<span class="label label-info">Fallecimiento</span>';
            if (remove_junk($sea['pro_death']) === '3')
            echo'<span class="label label-info">Miembro Corporal</span>';
            ?>
          </td>
          <td class="text-center"> <?php echo remove_junk($sea['pro_cert']); ?></td>

          <?php if(empty($sea['pro_folio'])):?>
          <td class="text-center">(N/A)</td>
          <?php endif;?>
          <?php if(isset($sea['pro_folio'])):?>
          <td class="text-center"> <?php echo remove_junk($sea['pro_folio']); ?></td>
          <?php endif;?>

          <td class="text-center"> 
            <?php if (remove_junk($sea['pro_tip_mortuary']) === '1')
            echo'<span class="label label-info">Panteón</span>';
            if (remove_junk($sea['pro_tip_mortuary']) === '2')
            echo'<span class="label label-danger">Crematorio</span>';?>
          </td>
          <td class="text-center"><?php $user_act = find_table_n_foreach('users',$sea['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat']); ?></td>
          <td class="text-center"> <?php echo read_date($sea['first_mov']); ?></td>
          <td class="text-center" <?php //Funcion de Botones?>>
          <?php if(remove_junk($sea['pro_solu']) === '1' || remove_junk($sea['pro_solu']) === '2' || remove_junk($sea['pro_solu']) === '6'): //persona que agrega?>
          <?php if(remove_junk($sea['us_add']) === $usfix): //persona que agrega?>
            <a href="32-print_receipt?data=<?php echo spec_cha_e((int)$sea['id']);?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
            <a href="32-edit_data_def?data=<?php echo spec_cha_e((int)$sea['id']);?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <?php endif;?>
          <?php endif;?>
            <a href="32-view_data_def?data=<?php echo spec_cha_e((int)$sea['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            <?php if(remove_junk($sea['pro_solu']) === '1' || remove_junk($sea['pro_solu']) === '6'): //persona que agrega?>
            <a href="32-rev_data_def?data=<?php echo spec_cha_e((int)$sea['id']);?>" class="btn btn-accept btn-xs"title="Agregar Folio" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\category.png"></a>
            <?php endif;?>


          <?php if(remove_junk($sea['pro_solu']) === '4'): //persona que agrega?>
          <?php if('0' === $usfix || '1' === $usfix): //Permisos especiales?>
            <a href="32-edit_data_def?data=<?php echo spec_cha_e((int)$sea['id']);?>" class="btn btn-warning btn-xs"title="Editar (S)" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <?php endif;?>
          <?php if('32' === $usfix || '312' === $usfix || '238' === $usfix || '4' === $usfix || '1' === $usfix) : //Permisos especiales?>
            <a href="32-rev_data_def_edit?data=<?php echo spec_cha_e((int)$sea['id']);?>" class="btn btn-warning btn-xs"title="Editar Folio (S)" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
          <?php endif;?>
          <?php endif;?>
          </td>
        </tr>
<?php endforeach; ?>

</table>

        </div>
      </div>
    </div>
  </div>

<?php include_once('layouts/footer.php'); ?>
