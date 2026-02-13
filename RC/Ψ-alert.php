<?php
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ψ-a-data.php');
  page_require_level(9);
  $user      = current_user();
  $uaenc     = remove_junk(ucfirst($user['user_enc']));
  $usfix     = remove_junk(ucfirst($user['id']));
  $urank     = remove_junk(ucfirst($user['user_level']));
  $area      = remove_junk(ucfirst($user['user_dept']));
  $uarea     = remove_junk(ucfirst($user['user_dept']));
  $uaenc2    = remove_junk(ucfirst($user['user_level']));
  $userid    = remove_junk(ucfirst($user['id']));
  $solactop  = Ψ_join_table_1();
  $c_alert   = Ψ_alert_arch('p_archive');


  $req_open  = Ψ_p_table_open_sub(encri_d_form("13"));
  $c_alert_2   = Ψ_alert_arch_2(encri_d_form("13"),'p_usupport');

  $fecha       = date('Y-m-d');
  $fecha_mod   = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-10 min'));
  $fecha_1     = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2     = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdos      = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascin      = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));

  $alert_t = $c_alert['total'] + $c_alert_2['total'];
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<script>setTimeout('document.location.reload()',40000); </script>
<script>
  if (<?php echo ($alert_t);?> >= 1) {
    var snd = new Audio('./libs/audio/010607649.mp3');
    snd.play();
  }
</script>




<?php if($area === '1' || $area === '13'): //1: Mostrar si el Departamento Sistemas y Archivo?>
  <?php //Ventana Solicitudes Normales ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Documentos</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>
    <div class="panel-body"  style="font-size: 12px;">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center-ar">#</th>
            <th class="text-center-ar">Tipo de Acta:</th>
            <th class="text-center-ar">Origen:</th>
            <th class="text-center-ar">Nombre:</th>
            <th class="text-center-ar">Ingresa:</th>
            <th class="text-center-ar">Prioridad:</th>
            <th class="text-center-ar">Advertencia:</th>
            <th class="text-center-ar">Estado:</th>
            <th class="text-center-ar">Fecha Solicitud:</th>
            <th class="text-center-ar">Solicitante de Archivo:</th>
            <th class="text-center-ar">Depto:</th>
            <th class="text-center-ar" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($solactop as $solacts):?>
          <tr>
            <td class="text-center-ar"> <?php echo count_id();?></td>
            <td class="text-center-ar"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center-ar"> 
              <?php 
                if (remove_junk($solacts['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($solacts['name_tip']) <> 'Otros')
                echo remove_junk($solacts['name_tip']);
              ?>
            </td>
            <td class="text-center-ar"> <?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>
            <td class="text-center-ar"> <?php echo remove_junk($solacts['usname']); ?></td>
            <td class="text-center-ar"><span class="label <?php echo remove_junk($solacts['label_priority']); ?>"><?php echo remove_junk($solacts['prio_name']); ?></span></td> 
            <td class="text-center-ar">
              <?php 
                if (dateofftime($solacts['a_first_mov']) === $fecha)       echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['a_first_mov']) === $fecha_1) echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['a_first_mov']) === $fecha_2) echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['a_first_mov']) === '')       echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($solacts['a_first_mov']) <= $mascin)   echo'<span class="label label-danger">Mas de 7 Dias</span>';
                elseif (dateofftime($solacts['a_first_mov']) <= $masdos)   echo'<span class="label label-ref">Mas de 3 Dias</span>';
                elseif (dateofftime($solacts['a_first_mov']) <> 'Otro')    echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center-ar"><span class="label <?php echo remove_junk($solacts['label_status']); ?>"><?php echo remove_junk($solacts['name_tipo']); ?></span></td>
            <td class="text-center-ar"> 
              <?php echo read_date($solacts['a_first_mov']);
              ?>
            </td>
            <td class="text-center-ar">
            <?php $a_see_users_2 = find_nameuser($solacts['a_us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center-ar">
            <?php $a_see_depto_2 = find_namearea($asu2['user_dept']); foreach ($a_see_depto_2 as $asd2): echo remove_junk($asd2['area_name']); endforeach;?>
            </td>

            <?php //Funcion de Botones?>
            <td class="text-center-ar">
              <a href="Ψ-view_request?data=<?php echo spec_cha_e($solacts['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if(remove_junk($solacts['a_solu_req']) === '1'):?>
                <a href="Ψ-rev_request?data=<?php echo spec_cha_e($solacts['id']);?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip">
                <span class="glyphicon-btn-s glyphicon-th"></span>
                </a>
              <?php elseif(remove_junk($solacts['a_solu_req']) === '6'):?>
                <a href="Ψ-rev_request?data=<?php echo spec_cha_e($solacts['id']);?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip">
                <span class="glyphicon-btn-s glyphicon-th"></span>
                </a>
            <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>




  <?php //Ventana Solicitudes Normales ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Duplicidad</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">No. Int:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($req_open as $reqop):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',decri_d_form($reqop['tip_act'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo decri_d_form(remove_junk($reqop['data_id_int'])); ?></td>
            <td class="text-center"> <?php echo decri_d_form(remove_junk($reqop['nom_reg'])); ?> <?php echo decri_d_form(remove_junk($reqop['apepat_reg'])); ?> <?php echo decri_d_form(remove_junk($reqop['apemat_reg'])); ?></td>
            <td class="text-center"> <?php echo read_date($reqop['first_mov']); ?></td>

            <td class="text-center"><?php $user_act = find_table_n_foreach('users',$reqop['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
            
            <td class="text-center">
              <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($reqop['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ψ-rev_request_arch?data=<?php echo spec_cha_e($reqop['id']);?>" class="btn btn-accept btn-xs" title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>

            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

<?php endif;?>





<?php include_once('layouts/footer.php'); ?>
