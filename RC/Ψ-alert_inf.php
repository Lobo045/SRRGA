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
  $solactop  = Ψ_p_table_open_sub_2_alert(encri_d_form("1"));
  $c_alert   = Ψ_alert_inf('p_usupport');
  $fecha     = date('Y-m-d');
  $fecha_mod = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-10 min'));
  $fecha_1   = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2   = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdos     = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascin   = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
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
  if (<?php echo $c_alert['total']; ?> >= 1) {
    var snd = new Audio('./libs/audio/010607649.mp3');
    snd.play();
  }
</script>




<?php if($area === '1'): //1: Mostrar si el Departamento Sistemas y Archivo?>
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
              <th class="text-center">Nombre:</th>
              <th class="text-center">Ingreso:</th>
              <th class="text-center">Solicitante:</th>
              <th class="text-center">Dias:</th>
              <th class="text-center" style="width: 15%;">Acciones:</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($solactop as $solacts):?>
            <tr>
              <td class="text-center"> <?php echo count_id_1();?></td>
              <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',decri_d_form($solacts['tip_act'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
              <td class="text-center"> <?php echo decri_d_form(remove_junk($solacts['nom_reg'])); ?> <?php echo decri_d_form(remove_junk($solacts['apepat_reg'])); ?> <?php echo decri_d_form(remove_junk($solacts['apemat_reg'])); ?></td>
              <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>

              <td class="text-center"><?php $user_act = find_table_n_foreach('users',$solacts['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
            
              
              
              <td class="text-center">
                <?php 
                  if (dateofftime($solacts['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($solacts['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($solacts['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($solacts['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                  elseif (dateofftime($solacts['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                  elseif (dateofftime($solacts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                  elseif (dateofftime($solacts['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>
              <td class="text-center" <?php //Funcion de Botones?>>
                <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($solacts['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <a href="Ψ-assign_inf?data=<?php echo spec_cha_e($solacts['id']);?>" class="btn btn-accept btn-xs" title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>



  </div></div>

<?php endif;?>





<?php include_once('layouts/footer.php'); ?>
