<?php
  $page_title = 'Busqueda';
  require_once('includes/load.php');
  include_once('Π-a-data.php');
  page_require_level(9);

  $data_1     = spec_cha_d($_REQUEST['F1']);
  $data_2     = spec_cha_d($_REQUEST['F2']);
  $data_3     = spec_cha_d($_REQUEST['F3']);
  $data_4     = spec_cha_d($_REQUEST['F4']);


  if($data_1 === '1'){$data_1 = '';} else {$data_1 = "data_name='".$data_1."' AND ";}
  if($data_2 === '1'){$data_2 = '';} else {$data_2 = "data_appat='".$data_2."' AND ";}
  if($data_3 === '1'){$data_3 = '';} else {$data_3 = "data_apmat='".$data_3."' AND ";}
  if($data_4 === '1'){$data_4 = '';} else {$data_4 = "data_id_int='".$data_4."' OR no_ofi_dep='".$data_4."' AND ";}

  $search     = Π_find_filter_b($data_1,$data_2,$data_3,$data_4,$area);
  $count_find = Π_count_find_filter_b($data_1,$data_2,$data_3,$data_4,$area);

?>


<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix"><strong><span class="glyphicon-panel glyphicon-search"></span><span>Busqueda de solicitud</span></strong>
    <div class="pull-right"><a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></div>
  </div>
  <div class="panel-body">
    <table>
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
              <th class="text-center">Asunto:</th>
              <th class="text-center">No. Interno:</th>
              <th class="text-center">No. Oficio:</th>
              <th class="text-center">U.Ingresa:</th>
              <th class="text-center">Fecha de Ingreso:</th>
              <th class="text-center">Limite:</th>
              <th class="text-center">Advertencia:</th>
              <th class="text-center">Peso de Archivo:</th>
              <th class="text-center">Vistas:</th>
              <th class="text-center">Asignado:</th>
              <th class="text-center">Entrada:</th>
              <th class="text-center">Estado:</th>
              <th class="text-center">Archivo:</th>
              <th class="text-center" style="width: 15%;">Acciones:</th>
            </tr>
            <?php foreach ($search as $sea):?>
              <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($sea['file_title'])); ?></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($sea['data_id_int'])); ?></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($sea['no_ofi_dep'])); ?></td>
            <td class="text-center"><?php $a_see_users_2 = find_nameuser($sea['us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?></td>
            <td class="text-center"><?php echo read_date($sea['first_mov']);?></td>
            <td class="text-center"><?php echo read_dateofftime($sea['data_flimit']);?></td>
            <?php if($sea['data_solu'] <> '4' && $sea['data_solu'] <> '9' && $sea['data_solu'] <> '10'):?>
            <td class="text-center">
              <?php 
                if (dateofftime($sea['data_flimit']) === NULL)         echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($sea['data_flimit']) === '')       echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($sea['data_flimit']) <= $fecha && dateofftime($sea['data_flimit']) <= $fecha_1)  echo '<span class="label label-danger-2">Vencido</span>';
                elseif (dateofftime($sea['data_flimit']) === $fecha)   echo '<span class="label label-danger">Fecha Limite</span>';
                elseif (dateofftime($sea['data_flimit']) === $fecha_2) echo '<span class="label label-warning">Vence en 1 Dia</span>';
                elseif (dateofftime($sea['data_flimit']) === $fecha_3) echo '<span class="label label-warning">Vence en 2 Dias</span>';
                elseif (dateofftime($sea['data_flimit']) === $fecha_4) echo '<span class="label label-warning">Vence en 3 Dias</span>';
                elseif (dateofftime($sea['data_flimit']) === $fecha_5) echo '<span class="label label-warning">Vence en 4 Dias</span>';
                elseif (dateofftime($sea['data_flimit']) === $fecha_6) echo '<span class="label label-warning">Vence en 5 Dias</span>';
                elseif (dateofftime($sea['data_flimit']) <= $fecha_7)  echo '<span class="label label-warning">Vence en 6 Dias</span>';
                elseif (dateofftime($sea['data_flimit']) <= $fecha_8)  echo '<span class="label label-ref">Vence en 7 Dias</span>';
                elseif (dateofftime($sea['data_flimit']) >= $fecha && dateofftime($sea['data_flimit']) <= $fecha_9)  echo '<span class="label label-success">En Tiempo</span>';
              ?>
            </td>
            <?php else:?>
              <td class="text-center"><span class="label label-warning">N/A</span></td>
            <?php endif?>
            <td class="text-center"><?php echo bytes(remove_junk($sea['file_size_i']));?></td>
            <td class="text-center"><?php $views_count  = join_Π_sum_views($sea['id']); foreach ($views_count as $vcount): if ($vcount['views'] === NULL)  echo '0'; elseif ($vcount['views'] > '0') echo remove_junk($vcount['views']); endforeach;?></td>
            <td class="text-center"><?php $docs_count = join_Π_sum_perms($sea['id']); foreach ($docs_count as $rdocs):?>
            <?php 
              if ($rdocs['perm'] === '0')echo '<span class="label label-info">No Asignado</span>';
              elseif ($rdocs['perm'] === NULL)echo '<span class="label label-danger">Error</span>';
              elseif ($rdocs['perm'] === '1')echo '<span class="label label-warning">Asignado</span>';
              elseif ($rdocs['perm'] === '2')echo '<span class="label label-success">Re-Asignado</span>';
              elseif ($rdocs['perm'] > '2')echo '<span class="label label-danger">Error</span>';
              ?>
              <?php endforeach; ?>
            </td>
            <td class="text-center"><?php 
              if ($sea['check_asign'] === '0')echo '<span class="label label-info">Nuevo</span>';
              elseif ($sea['check_asign'] === NULL)echo '<span class="label label-danger">Error</span>';
              elseif ($sea['check_asign'] === '1')echo '<span class="label label-success">Aceptado</span>';
              elseif ($sea['check_asign'] === '2')echo '<span class="label label-danger">Rechazado</span>';
              ?>
            </td>
            <td class="text-center"><?php 
              if (remove_junk($sea['data_solu']) === '4')
              echo'<span class="label label-success">Solucionado</span>';
              elseif (remove_junk($sea['data_solu']) === '2')
              echo'<span class="label label-warning">En Proceso</span>';
              elseif (remove_junk($sea['data_solu']) === '1')
              echo '<span class="label label-info">Abierto</span>';
              elseif (remove_junk($sea['name_tipo']) === '5')
              echo '<span class="label label-danger">Cerrado</span>';
              elseif (remove_junk($sea['data_solu']) === '6')
              echo '<span class="label label-info">Editado</span>';
              elseif (remove_junk($sea['data_solu']) === '7')
              echo '<span class="label label-danger">Revisar</span>';
              elseif (remove_junk($sea['data_solu']) === '9')
              echo '<span class="label label-danger">Cancelado</span>';
              elseif (remove_junk($sea['data_solu']) === '10')
              echo '<span class="label label-danger">Rechazado</span>';
              elseif (remove_junk($sea['data_solu']) === 'Revisar')
              echo '<span class="label label-danger">*ERROR*</span>';
              elseif (remove_junk($sea['data_solu']) === '3')
              echo '<span class="label label-danger">Error</span>';
              elseif (remove_junk($sea['data_solu']) <> 'Otro')
              echo remove_junk($sea['data_solu']);?>
            </td>
            <td class="text-center"><?php 
              if ($sea['check_disable'] === '0' OR $sea['check_disable'] === NULL)
              echo '<span class="label label-info">Disponible</span>';
              elseif ($sea['check_disable'] === '1')
              echo '<span class="label label-danger">Eliminado</span>';
            ?></td>
            <?php //Funcion de Botones?>
            <td class="text-center">
              <a href="Π-view_attached?data=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Π-log_history?data=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-info btn-xs" title="historial" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-calendar"></span></a>
              <a href="Π-view_history?data=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-info btn-xs" title="Vistas" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-eye-open"></span></a>
              <?php if($sea['check_disable'] === '0' || $sea['check_disable'] === NULL):?>
                <?php if($sea['check_asign'] <> '1' && $sea['check_asign'] <> '2' && $sea['data_solu'] <> '2' && $sea['data_solu'] <> '4' && $sea['data_solu'] <> '10'):?>
                  <a href="Π-edit_doc?data=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                  <a href="Π-perms_doc?data=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-info btn-xs"  title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                  <a href="Π-delete_request_doc?data=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-danger btn-xs" title="Eliminar"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
                <?php endif;?>
              <?php endif;?>
              <?php if($sea['a_check_disable'] === '0' & $sea['a_solu_req'] === '1'  OR $sea['a_solu_req'] === '6'):?>
              <a href="Ψ-data_cancel?data=<?php echo spec_cha_e($sea['id_sub']);?>&datab=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-danger btn-xs" title="Cancelar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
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
