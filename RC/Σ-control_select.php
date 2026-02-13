<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Control de Bitacoras';
require_once('includes/load.php');
include_once('layouts/header.php');
include_once('Σ-a-data.php');
page_require_level(9);
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php if($select_decry === '0'): //if(IS_NULL($select_decry)):?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-book"></span><span>Seleccionar Bitacora:</span></strong>
    </div>
    <div class="panel-body">
      <a href="Σ-control_select?select=<?php echo spec_cha_e('1');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Procedimiento de Aclaración</a>
      <a href="Σ-control_select?select=<?php echo spec_cha_e('2');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Procedimiento de rectificación Particulares</a>
      <a href="Σ-control_select?select=<?php echo spec_cha_e('3');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Procedimientos de rectificación registro civil</a>
      <a href="Σ-control_select?select=<?php echo spec_cha_e('4');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Procedimientos de correccion</a>
      <a href="Σ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Bitacora</a>
    </div>
  </div></div></div>
<?php endif; ?>

<?php if($select_decry <> '0'): //if(IS_NULL($select_decry)):?>
<div class="row"><div  class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Datos</span></strong>
      <div class="pull-right">
      <a href="Σ-control_select" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Inicio Seleccion</a>
      </div>
    </div>
      
    <div class="panel-body">
          <?php
            $condition =	"tip_process='".$select_decry."' ORDER BY first_mov DESC";
            $pages = new Paginator;
            $pages->default_ipp = 10;
            $sql_forms = $db->query("SELECT * FROM s_binnacle_rc WHERE ".$condition." ");
            $pages->items_total = $sql_forms->num_rows;
            $pages->mid_range = 9;
            $pages->paginate();	     
            $result	=	$db->query("SELECT * FROM s_binnacle_rc WHERE ".$condition." ".$pages->limit." ");
          ?>
          <?php if($pages->items_total > 0){{ ?>
          <?php echo $pages->display_pages();?>
          <?php echo $pages->display_items_per_page();?>
          <?php echo $pages->display_jump_menu(); ?>
          <table class="table table-bordered table-striped">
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
            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 10%;">Acciones:</th>
            </tr>
          </thead>
          <tbody>
            <?php if($pages->items_total>0){$n = 1; while($val = $result->fetch_assoc()){ ?>
            <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center">
              <?php 
                if      ($val['tip_process'] === '1'){echo '<span class="label label-info">Aclaración</span>';}
                elseif  ($val['tip_process'] === '2'){echo '<span class="label label-info">Rectificación Particulares</span>';}
                elseif  ($val['tip_process'] === '3'){echo '<span class="label label-info">Rectificación Registro Civil</span>';}
                elseif  ($val['tip_process'] === '4'){echo '<span class="label label-info">Corrección</span>';}
              ?>
            </td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$val['tip_acto']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"><?php echo remove_junk(decri_d_form($val['nom_reg']).' '.decri_d_form($val['apepat_reg']).' '.decri_d_form($val['apemat_reg']));?></td>
            <td class="text-center"><?php echo remove_junk(decri_d_form($val['nom_act']).' '.decri_d_form($val['apepat_act']).' '.decri_d_form($val['apemat_act']));?></td>  
            <td class="text-center"><?php $usadd = find_user_Σ($val['us_add']); foreach ($usadd as $usera): echo remove_junk($usera['usadd']); endforeach;?></td>
            <td class="text-center"><?php $depto = find_depto_Σ($val['us_are']); foreach ($depto as $dep): echo remove_junk($dep['area_name']); endforeach;?></td>
            <td class="text-center"><?php echo read_date($val['first_mov']);?></td>
            <td class="text-center">
                <?php 
                  if ($val['doc_sol'] === '1')
                  echo '<span class="label label-info">Abierto</span>';
                  elseif ($val['doc_sol'] === '2')
                  echo '<span class="label label-warning">En Proceso</span>';
                  elseif ($val['doc_sol'] === '3')
                  echo '<span class="label label-danger">Error</span>';
                  elseif ($val['doc_sol'] === '4')
                  echo '<span class="label label-success">Resuelto</span>';
                  elseif ($val['doc_sol'] === '6')
                  echo '<span class="label label-info">Editado</span>';
                ?>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="Σ-view_doc?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Σ-edit_doc?data=<?php echo spec_cha_e($val['id']);?>&select=TTIpmMO3OzXw4_MVM_r_WQ,," class="btn btn-info btn-xs"title="Agregar o editar Documento" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-open-file"></span></a>
              <?php if(remove_junk($val['us_add']) === $usfix): ?> 
                <a href="Σ-edit_doc?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <a href="Σ-delete_doc?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-danger btn-xs"title="Inhabilitar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
              <?php if ($val['file_type_doc'] === '2'): // Boton Vista Subcidio/Oficios?>
                <a href="X-rev_data?data=<?php echo (int)$val['id'];?>" class="btn btn-accept btn-xs" title="Asignar Departamento" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
              <?php endif; ?>
              <a href="Σ-reply_doc?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Ver o Liberar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-flag"></span></a>
            <?php endif;?>
            <?php if(remove_junk($val['us_add']) <> $usfix): ?> <a href="#" class="btn btn-disabled btn-xs"  title="No es el usuario que agrego la solicitud." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-info-sign"></span></a>
            <?php endif;?>
            </td>
          </tr>

<?php } }else{?>
  <tr><td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td></tr>
<?php } ?>

          </tbody>
        </table>

<?php } }else{?><table class="table table-bordered table-striped"><tr><td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td></tr></table> <?php } ?>        

</div>

</div></div></div>

<?php endif; ?>

<?php include_once('layouts/footer.php'); ?>
