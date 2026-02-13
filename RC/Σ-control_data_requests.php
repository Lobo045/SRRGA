<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Control de Bitacoras';
require_once('includes/load.php');
include_once('layouts/header.php');
page_require_level(9);
//Configuracion de Datos Generales
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
//Configuracion de los Datos del Area de Sistemas
  $data_o = table_all_Σ('s_binnacle_rc',"1,6","10");
  $data_p = table_all_Σ('s_binnacle_rc',"2","10");
  $data_c = table_all_Σ('s_binnacle_rc',"4","10");
  $data_in = table_inhab_Σ('s_binnacle_rc',"10");
  $fecha = date('Y-m-d');
  $fecha_mod = date('Y-m-d H:i:s',strtotime($now.'-1 day,0 month,0 Year,0 hours,0 min'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php //Ventana Solicitudes Normales ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
  <strong>
    <span class="glyphicon-panel glyphicon-th-list"></span>
    <span>Documentación ingresada</span>
  </strong>
    <div class="pull-right">
    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      <a href="Σ-search_application_a" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar</a>
      <a href="Σ-control_select" class="btn btn-primary"><span class="glyphicon-btn-xl  glyphicon-th-list"></span>Ver todo</a>
      <a href="Σ-add_doc" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a>
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 5%;">Tipo:</th>
            <th class="text-center" style="width: 5%;">Acto:</th>
            <th class="text-center" style="width: 5%;">T. Acto:</th>
            <th class="text-center" style="width: 20%;">Solicitante:</th>
            <th class="text-center" style="width: 20%;">En Documento:</th>
            <th class="text-center" style="width: 10%;">Ingresa:</th>
            <th class="text-center" style="width: 1%;">Depto:</th>
            <th class="text-center" style="width: 10%;">Fecha:</th>
            <th class="text-center" style="width: 10%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data_o as $odata): 
          $file_dir_i   = remove_junk($odata['file_dir_i']);
          $file_name_i  = remove_junk($odata['file_name_i']);
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
          <tr>
            <td class="text-center"><?php echo count_id_1();?></td>
            <td class="text-center">
              <?php 
                if      ($odata['tip_process'] === '1'){echo '<span class="label label-info">Aclaración</span>';}
                elseif  ($odata['tip_process'] === '2'){echo '<span class="label label-info">Rectificación Particulares</span>';}
                elseif  ($odata['tip_process'] === '3'){echo '<span class="label label-info">Rectificación Registro Civil</span>';}
                elseif  ($odata['tip_process'] === '4'){echo '<span class="label label-info">Corrección</span>';}
              ?>
            </td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$odata['tip_acto']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"><?php $type_act_s = find_table_n_foreach('tip_acto',$odata['tip_acto_s']); ?><?php echo remove_junk($type_act_s['tip_toname']); ?></td>
            <td class="text-center"><?php echo remove_junk(decri_d_form($odata['nom_reg']).' '.decri_d_form($odata['apepat_reg']).' '.decri_d_form($odata['apemat_reg']));?></td>
            <td class="text-center"><?php echo remove_junk(decri_d_form($odata['nom_act']).' '.decri_d_form($odata['apepat_act']).' '.decri_d_form($odata['apemat_act']));?></td>  
            <td class="text-center"><?php $usadd = find_user_Σ($odata['us_add']); foreach ($usadd as $usera): echo remove_junk($usera['usadd']); endforeach;?></td>
            <td class="text-center"><?php $depto = find_depto_Σ($odata['us_are']); foreach ($depto as $dep): echo remove_junk($dep['area_name']); endforeach;?></td>

            <td class="text-center"><?php echo read_date($odata['first_mov']);?></td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="Σ-view_doc?data=<?php echo spec_cha_e($odata['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            
              <a href="Σ-edit_doc?data=<?php echo spec_cha_e($odata['id']);?>&select=TTIpmMO3OzXw4_MVM_r_WQ,," class="btn btn-info btn-xs"title="Agregar o editar Documento" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-open-file"></span></a>
            
          
            
              <?php if(remove_junk($odata['us_add']) === $usfix): ?> 
              <a href="Σ-edit_doc?data=<?php echo spec_cha_e($odata['id']);?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <a href="Σ-delete_doc?data=<?php echo spec_cha_e($odata['id']);?>" class="btn btn-danger btn-xs"title="Inhabilitar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
              <?php if ($odata['file_type_doc'] === '2'): // Boton Vista Subcidio/Oficios?>
              <a href="X-rev_data?data=<?php echo (int)$odata['id'];?>" class="btn btn-accept btn-xs" title="Asignar Departamento" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-random"></span>
              </a>
              <?php endif; ?>
              <a href="Σ-reply_doc?data=<?php echo spec_cha_e($odata['id']);?>" class="btn btn-accept btn-xs"title="Ver o Liberar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-flag"></span></a>
            <?php endif;?>
            <?php if(remove_junk($odata['us_add']) <> $usfix): ?> 
              <a href="#" class="btn btn-disabled btn-xs"  title="No es el usuario que agrego la solicitud." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-info-sign"></span></a>
            <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingerr clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-th-list"></span>
  <span>Documentación Inhabilitada</span>
  </strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 5%;">Tipo:</th>
            <th class="text-center" style="width: 5%;">Acto:</th>
            <th class="text-center" style="width: 20%;">Solicitante:</th>
            <th class="text-center" style="width: 20%;">En Documento:</th>
            <th class="text-center" style="width: 10%;">Ingresa:</th>
            <th class="text-center" style="width: 1%;">Depto:</th>
            <th class="text-center" style="width: 10%;">Fecha:</th>
            <th class="text-center" style="width: 10%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data_in as $pdata): 
          $file_dir_i   = remove_junk($pdata['file_dir_i']);
          $file_name_i  = remove_junk($pdata['file_name_i']);
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
          <tr>
            <td class="text-center"><?php echo count_id_1();?></td>
            <td class="text-center">
              <?php 
                if      ($pdata['tip_process'] === '1'){echo '<span class="label label-info">Aclaración</span>';}
                elseif  ($pdata['tip_process'] === '2'){echo '<span class="label label-info">Rectificación Particulares</span>';}
                elseif  ($pdata['tip_process'] === '3'){echo '<span class="label label-info">Rectificación Registro Civil</span>';}
                elseif  ($pdata['tip_process'] === '4'){echo '<span class="label label-info">Corrección</span>';}
              ?>
            </td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$pdata['tip_acto']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"><?php echo remove_junk(decri_d_form($pdata['nom_reg']).' '.decri_d_form($pdata['apepat_reg']).' '.decri_d_form($pdata['apemat_reg']));?></td>
            <td class="text-center"><?php echo remove_junk(decri_d_form($pdata['nom_act']).' '.decri_d_form($pdata['apepat_act']).' '.decri_d_form($pdata['apemat_act']));?></td>  
            <td class="text-center"><?php $usadd = find_user_Σ($pdata['us_inhab']); foreach ($usadd as $usera): echo remove_junk($usera['usadd']); endforeach;?></td>
            <td class="text-center"><?php $depto = find_depto_Σ($pdata['are_inhab']); foreach ($depto as $dep): echo remove_junk($dep['area_name']); endforeach;?></td>

            <td class="text-center"><?php echo read_date($pdata['inhab_mov']);?></td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="Σ-view_doc?data=<?php echo spec_cha_e($pdata['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingwarn clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-th-list"></span>
  <span>Documentación en Proceso</span>
  </strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 5%;">Tipo:</th>
            <th class="text-center" style="width: 5%;">Acto:</th>
            <th class="text-center" style="width: 20%;">Solicitante:</th>
            <th class="text-center" style="width: 20%;">En Documento:</th>
            <th class="text-center" style="width: 10%;">Ingresa:</th>
            <th class="text-center" style="width: 1%;">Depto:</th>
            <th class="text-center" style="width: 10%;">Fecha:</th>
            <th class="text-center" style="width: 10%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data_p as $pdata): 
          $file_dir_i   = remove_junk($pdata['file_dir_i']);
          $file_name_i  = remove_junk($pdata['file_name_i']);
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
          <tr>
            <td class="text-center"><?php echo count_id_1();?></td>
            <td class="text-center">
              <?php 
                if      ($pdata['tip_process'] === '1'){echo '<span class="label label-info">Aclaración</span>';}
                elseif  ($pdata['tip_process'] === '2'){echo '<span class="label label-info">Rectificación Particulares</span>';}
                elseif  ($pdata['tip_process'] === '3'){echo '<span class="label label-info">Rectificación Registro Civil</span>';}
                elseif  ($pdata['tip_process'] === '4'){echo '<span class="label label-info">Corrección</span>';}
              ?>
            </td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$pdata['tip_acto']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"><?php echo remove_junk(decri_d_form($pdata['nom_reg']).' '.decri_d_form($pdata['apepat_reg']).' '.decri_d_form($pdata['apemat_reg']));?></td>
            <td class="text-center"><?php echo remove_junk(decri_d_form($pdata['nom_act']).' '.decri_d_form($pdata['apepat_act']).' '.decri_d_form($pdata['apemat_act']));?></td>  
            <td class="text-center"><?php $usadd = find_user_Σ($pdata['us_add']); foreach ($usadd as $usera): echo remove_junk($usera['usadd']); endforeach;?></td>
            <td class="text-center"><?php $depto = find_depto_Σ($pdata['us_are']); foreach ($depto as $dep): echo remove_junk($dep['area_name']); endforeach;?></td>

            <td class="text-center"><?php echo read_date($pdata['first_mov']);?></td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="Σ-view_doc?data=<?php echo spec_cha_e($pdata['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Σ-edit_doc?data=<?php echo spec_cha_e($odata['id']);?>&select=TTIpmMO3OzXw4_MVM_r_WQ,," class="btn btn-info btn-xs"title="Agregar o editar Documento" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-open-file"></span></a>
              <?php if(remove_junk($pdata['us_add']) === $usfix): ?> 
              <a href="Σ-edit_doc?data=<?php echo spec_cha_e($pdata['id']);?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <?php if ($pdata['file_type_doc'] === '2'): // Boton Vista Subcidio/Oficios?>
              <a href="X-rev_data?data=<?php echo (int)$pdata['id'];?>" class="btn btn-accept btn-xs" title="Asignar Departamento" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-random"></span>
              </a>
              <?php endif; ?>
              <a href="Σ-reply_doc?data=<?php echo spec_cha_e($pdata['id']);?>" class="btn btn-accept btn-xs"title="Ver o Liberar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-flag"></span></a>
            <?php endif;?>
            <?php if(remove_junk($pdata['us_add']) <> $usfix): ?> 
              <a href="Σ-edit_doc?id=<?php echo (int)$pdata['id'];?>" class="btn btn-disabled btn-xs"  title="No es el usuario que agrego la solicitud." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-info-sign"></span></a>
            <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

</div></div></div>


<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-headingsolu clearfix">
    <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Solucionadas o Cerradas 10 Ultimas</span></strong>
      <div class="pull-right">
      </div>
  </div>
  <div class="panel-body">
  </div>
  <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 5%;">Tipo:</th>
            <th class="text-center" style="width: 5%;">Acto:</th>
            <th class="text-center" style="width: 20%;">Solicitante:</th>
            <th class="text-center" style="width: 20%;">En Documento:</th>
            <th class="text-center" style="width: 10%;">Ingresa:</th>
            <th class="text-center" style="width: 1%;">Depto:</th>
            <th class="text-center" style="width: 10%;">Fecha:</th>
            <th class="text-center" style="width: 10%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data_c as $sdata): 
          $file_dir_i   = remove_junk($sdata['file_dir_i']);
          $file_name_i  = remove_junk($sdata['file_name_i']);
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
          <tr>
            <td class="text-center"><?php echo count_id_1();?></td>
            <td class="text-center">
              <?php 
                if      ($sdata['tip_process'] === '1'){echo '<span class="label label-info">Aclaración</span>';}
                elseif  ($sdata['tip_process'] === '2'){echo '<span class="label label-info">Rectificación Particulares</span>';}
                elseif  ($sdata['tip_process'] === '3'){echo '<span class="label label-info">Rectificación Registro Civil</span>';}
                elseif  ($sdata['tip_process'] === '4'){echo '<span class="label label-info">Corrección</span>';}
              ?>
            </td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$sdata['tip_acto']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"><?php echo remove_junk(decri_d_form($sdata['nom_reg']).' '.decri_d_form($sdata['apepat_reg']).' '.decri_d_form($sdata['apemat_reg']));?></td>
            <td class="text-center"><?php echo remove_junk(decri_d_form($sdata['nom_act']).' '.decri_d_form($sdata['apepat_act']).' '.decri_d_form($sdata['apemat_act']));?></td>  
            <td class="text-center"><?php $usadd = find_user_Σ($sdata['us_add']); foreach ($usadd as $usera): echo remove_junk($usera['usadd']); endforeach;?></td>
            <td class="text-center"><?php $depto = find_depto_Σ($sdata['us_are']); foreach ($depto as $dep): echo remove_junk($dep['area_name']); endforeach;?></td>

            <td class="text-center"><?php echo read_date($sdata['first_mov']);?></td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="Σ-view_doc?data=<?php echo spec_cha_e($sdata['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
