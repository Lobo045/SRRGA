<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Control de Bitacoras';
require_once('includes/load.php');
include_once('layouts/header.php');
include_once('Π-a-data.php');
page_require_level(9);
$all_uscap = Π_find_us_assign($area);
?>

<?php include_once('layouts/header.php'); ?>


<?php
  if(isset($_POST['submit'])){
  validate_fields($req_dates);
    if(empty($errors)){
      $us_atend     = remove_junk($db->escape($_POST['us-assign']));
      if($us_atend === 'Vacio'){
        $us_atend = 'us_attend IS NULL';
      }
      elseif($us_atend <> 'Vacio'){
        $us_atend = 'us_attend= '.$us_atend;
      }
      $data_assign  = Π_find_assign($us_atend,$area);
    }
    else{
      $session->msg("d", $errors);
      redirect('Π-control_sub_data_assign', false);
    }
  } 
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-headingop clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-list-alt"></span>
    <span>Asignados y en Proceso</span>
    </strong>
    <div class="pull-right"> 
    </div>
    </div>
    <div class="panel-body">
    
    <form class="clearfix" method="post" action="Π-control_sub_data_assign">
     
      <table align = "center" class="table" >
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Usuario Asignado:</label>
      <select class="form-control" name="us-assign" required>
      <option value="">Seleccionar Usuario</option>
      <option value="Vacio">No estan en Proceso</option>
      <?php  foreach ($all_uscap as $capt): ?>
      <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
      <?php echo $capt['namecom'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>

      <table align = "right" class="table">
      <td class="text-center" style="width: 20%;">
      <a class="btn btn-danger" href="Π-control_sub_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <button type="submit" name="submit" class="btn btn-primary">Enviar</button>
      </td>
      </table >
    </form>

    </div>
</div>



<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingop clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-th-list"></span>
  <span>Datos</span>
  </strong>
    <div class="pull-right">
    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <thead>
      <tr>
        <th class="text-center">#</th>
        <th class="text-center">Identificador:</th>
        <th class="text-center">No. Interno:</th>
        <th class="text-center">No. Oficio:</th>
        <th class="text-center">U.Ingresa:</th>
        <th class="text-center">F. Ingreso:</th>
        <th class="text-center">Limite:</th>
        <th class="text-center">Advertencia:</th>
        <th class="text-center">Vistas general:</th>
        <th class="text-center">Entrada:</th>
        <th class="text-center">Estado:</th>
        <th class="text-center">Archivo:</th>
        <th class="text-center">Asignado:</th>
        <th class="text-center" style="width: 15%;">Acciones:</th>
      </tr>
      </thead>
      <tbody>
          <?php foreach ($data_assign as $val):?>
            <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($val['file_title'])); ?></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($val['data_id_int'])); ?></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($val['no_ofi_dep'])); ?></td>
            <td class="text-center">
            <?php $a_see_users_2 = find_nameuser($val['us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>

            <td class="text-center"><?php echo read_dateofftime($val['data_flimit']);?></td>
            <?php if($val['data_solu'] <> '4' AND $val['data_solu'] <> '10'):?>
            <td class="text-center">
              <?php 
                if (dateofftime($val['data_flimit']) === NULL)         echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($val['data_flimit']) === '')       echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($val['data_flimit']) <= $fecha && dateofftime($val['data_flimit']) <= $fecha_1)  echo '<span class="label label-danger-2">Vencido</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha)   echo '<span class="label label-danger">Fecha Limite</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_2) echo '<span class="label label-warning">Vence en 1 Dia</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_3) echo '<span class="label label-warning">Vence en 2 Dias</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_4) echo '<span class="label label-warning">Vence en 3 Dias</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_5) echo '<span class="label label-warning">Vence en 4 Dias</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_6) echo '<span class="label label-warning">Vence en 5 Dias</span>';
                elseif (dateofftime($val['data_flimit']) <= $fecha_7)  echo '<span class="label label-warning">Vence en 6 Dias</span>';
                elseif (dateofftime($val['data_flimit']) <= $fecha_8)  echo '<span class="label label-ref">Vence en 7 Dias</span>';
                elseif (dateofftime($val['data_flimit']) >= $fecha && dateofftime($val['data_flimit']) <= $fecha_9)  echo '<span class="label label-success">En Tiempo</span>';
              ?>
            </td>
            <?php elseif($val['data_solu'] === '4' || $val['data_solu'] === '10'):?>
              <td class="text-center"><span class="label label-warning">N/A</span></td>
            <?php endif?>
            <td class="text-center">  <?php $views_count  = join_Π_sum_sub_views($val['id'],$area); foreach ($views_count as $vcount):  if ($vcount['views'] === NULL)  echo '0'; elseif ($vcount['views'] > '0') echo remove_junk($vcount['views']); endforeach;?></td>
            <td class="text-center"><?php 
              if ($val['check_asign'] === '0')echo '<span class="label label-info">Nuevo</span>';
              elseif ($val['check_asign'] === NULL)echo '<span class="label label-danger">Error</span>';
              elseif ($val['check_asign'] === '1')echo '<span class="label label-success">Aceptado</span>';
              elseif ($val['check_asign'] === '2')echo '<span class="label label-danger">Rechazado</span>';
              elseif ($val['check_asign'] === '3')echo '<span class="label label-danger">Eliminado</span>';
              ?>
            </td>
            <td class="text-center"><?php 
              if (remove_junk($val['data_solu']) === '4')
              echo'<span class="label label-success">Solucionado</span>';
              elseif (remove_junk($val['data_solu']) === '2')
              echo'<span class="label label-warning">En Proceso</span>';
              elseif (remove_junk($val['data_solu']) === '1')
              echo '<span class="label label-info">Abierto</span>';
              elseif (remove_junk($val['name_tipo']) === '5')
              echo '<span class="label label-danger">Cerrado</span>';
              elseif (remove_junk($val['data_solu']) === '6')
              echo '<span class="label label-info">Editado</span>';
              elseif (remove_junk($val['data_solu']) === '7')
              echo '<span class="label label-danger">Revisar</span>';
              elseif (remove_junk($val['data_solu']) === '9')
              echo '<span class="label label-danger">Cerrado</span>';
              elseif (remove_junk($val['data_solu']) === '10')
              echo '<span class="label label-danger">Rechazado</span>';
              elseif (remove_junk($val['data_solu']) === 'Revisar')
              echo '<span class="label label-danger">*ERROR*</span>';
              elseif (remove_junk($val['data_solu']) === '3')
              echo '<span class="label label-danger">Error</span>';
              elseif (remove_junk($val['data_solu']) <> 'Otro')
              echo remove_junk($val['data_solu']);?>
            </td>
            <td class="text-center"><?php 
              if ($val['check_disable'] === '0' OR $val['check_disable'] === NULL)
              echo '<span class="label label-info">Disponible</span>';
              elseif ($val['check_disable'] === '1')
              echo '<span class="label label-danger">Eliminado</span>';
            ?></td>

            <td class="text-center"><?php echo remove_junk($val['namecom']); ?></td>

            <?php //Funcion de Botones?>

            <td class="text-center">
              <?php if($usenc === '1' || $usenc === '2' || $usenc === '6'):?>
                <a href="Π-log_history?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="historial" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-calendar"></span></a>
                <?php if($val['check_asign'] === '1' || $val['check_asign'] === '2'):?>
                  <a href="Π-view_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                  <a href="Π-view_sub_history?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Vistas" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-eye-open"></span></a>
                <?php endif;?>
                <?php if($val['check_disable'] === '0' OR $val['check_disable'] === NULL):?>
                  <?php if($val['check_asign'] === '1'):?>
                    <?php if($val['data_solu'] <> '2' AND $val['data_solu'] <> '4' AND $val['data_solu'] <> '9' AND $val['data_solu'] <> '10'):?>
                      <?php if($vista === 'No'):?><a href="Π-perms_sub_doc?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs"  title="Sub-Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a><?php endif;?>
                    <a href="Π-reject_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-danger btn-xs"title="Rechazar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove-sign"></span></a>
                    <a href="Π-doc_attached_end?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
                    <?php endif;?>

                    <?php if($val['data_solu'] === '2'):?>
                      <a href="Π-doc_attached_end?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
                    <?php endif;?>

                    <?php elseif($val['check_asign'] === '0'):?>
                    <a href="Π-rev_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>
                <?php endif;?>
              <?php endif;?>

              <?php if($usenc === '3'): //Permiso Usuarios?>
                <?php if($val['check_disable'] === '0' OR $val['check_disable'] === NULL):?>
                  <?php if($val['check_asign'] === '1'):?>
                    <?php if($val['data_solu'] <> '2' AND $val['data_solu'] <> '4' AND $val['data_solu'] <> '9' AND $val['data_solu'] <> '10'):?>
                    <a href="Π-doc_attached_end?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
                    <?php endif;?>

                    <?php if($val['data_solu'] === '2'):?>
                      <a href="Π-doc_attached_end?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
                    <?php endif;?>

                    <?php if($val['data_solu'] === '4' || $val['data_solu'] === '9' || $val['data_solu'] === '10'):?>
                      <a href="Π-view_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                    <?php endif;?>


                    <?php elseif($val['check_asign'] === '0'):?>
                      <a href="Π-rev_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>
                <?php endif;?>
                
              <?php endif;?>
            </td>


          </tr>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>

</div></div></div>


















<?php include_once('layouts/footer.php'); ?>
