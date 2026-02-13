<?php
  $page_title = 'Busqueda';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);

  $data_1     = spec_cha_d($_REQUEST['F1']);
  $data_2     = spec_cha_d($_REQUEST['F2']);
  $data_3     = spec_cha_d($_REQUEST['F3']);
  $search     = Σ_find_filter_b($data_1,$data_2,$data_3);
  $count_find = Σ_count_find_filter_b($data_1,$data_2,$data_3);

?>


<?php include_once('layouts/header.php'); ?>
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
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Acto:</th>
                <th class="text-center" style="width: 20%;">Solicitante:</th>
                <th class="text-center" style="width: 20%;">En Documento:</th>
                <th class="text-center" style="width: 10%;">Ingresa:</th>
                <th class="text-center" style="width: 1%;">Depto:</th>
                <th class="text-center" style="width: 10%;">Fecha:</th>
                <th class="text-center" style="width: 1%;">Estado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>

              <?php foreach ($search as $sea):?>
               
<tr>
  <td class="text-center"><?php echo count_id_1();?></td>
  <td class="text-center">
    <?php if ($sea['tip_process'] === '1'){echo '<span class="label label-info">Aclaración</span>';} elseif  ($sea['tip_process'] === '2'){echo '<span class="label label-info">Rectificación Particulares</span>';} elseif  ($sea['tip_process'] === '3'){echo '<span class="label label-info">Rectificación Registro Civil</span>';} elseif  ($sea['tip_process'] === '4'){echo '<span class="label label-info">Corrección</span>';}?>
  </td>
  <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$sea['tip_acto']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
  <td class="text-center"><?php echo remove_junk(decri_d_form($sea['nom_reg']).' '.decri_d_form($sea['apepat_reg']).' '.decri_d_form($sea['apemat_reg']));?></td>
  <td class="text-center"><?php echo remove_junk(decri_d_form($sea['nom_act']).' '.decri_d_form($sea['apepat_act']).' '.decri_d_form($sea['apemat_act']));?></td>  
  <td class="text-center"><?php $usadd = find_user_Σ($sea['us_add']); foreach ($usadd as $usera): echo remove_junk($usera['usadd']); endforeach;?></td>
  <td class="text-center"><?php $depto = find_depto_Σ($sea['us_are']); foreach ($depto as $dep): echo remove_junk($dep['area_name']); endforeach;?></td>
  <td class="text-center"><?php echo read_date($sea['first_mov']);?></td>
  <td class="text-center">
    <?php if ($sea['doc_sol'] === '1') echo '<span class="label label-info">Abierto</span>';
          elseif ($sea['doc_sol'] === '2') echo '<span class="label label-warning">En Proceso</span>';
          elseif ($sea['doc_sol'] === '3') echo '<span class="label label-danger">Error</span>';
          elseif ($sea['doc_sol'] === '4') echo '<span class="label label-success">Resuelto</span>';
          elseif ($sea['doc_sol'] === '6') echo '<span class="label label-info">Editado</span>';
    ?>
  </td>
  <td class="text-center" <?php //Funcion de Botones?>>
    <a href="Σ-view_doc?data=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
    <a href="Σ-edit_doc?data=<?php echo spec_cha_e($sea['id']);?>&select=TTIpmMO3OzXw4_MVM_r_WQ,," class="btn btn-info btn-xs"title="Agregar o editar Documento" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-open-file"></span></a>
    <?php if(remove_junk($sea['us_add']) === $usfix): ?> 
    <a href="Σ-edit_doc?data=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
    <a href="Σ-delete_doc?data=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-danger btn-xs"title="Inhabilitar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
    <a href="Σ-reply_doc?data=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-accept btn-xs"title="Ver o Liberar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-flag"></span></a>
    <?php endif;?>
    <?php if(remove_junk($sea['us_add']) <> $usfix): ?> <a href="#" class="btn btn-disabled btn-xs"  title="No es el usuario que agrego la solicitud." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-info-sign"></span></a>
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
