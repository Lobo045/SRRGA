<?php //Configuracion y Datos
  //Configuracion de la Pagina
    $page_title = 'Solicitudes';
    require_once('includes/load.php');
    include_once('layouts/header.php');
    include_once('Ψ-a-data.php');
    page_require_level(9);
  //Configuracion de Datos Generales
    $user        = current_user();
    $uaenc       = remove_junk(ucfirst($user['user_enc']));
    $usfix       = remove_junk(ucfirst($user['id']));
    $urank       = remove_junk(ucfirst($user['user_level']));
    $area        = remove_junk(ucfirst($user['user_dept']));
    $uarea       = remove_junk(ucfirst($user['user_dept']));
    $uaenc2      = remove_junk(ucfirst($user['user_level']));
    $userid      = remove_junk(ucfirst($user['id']));

    $req_open    = Ψ_p_table_open();
    $req_pending = Ψ_p_table_pending();
    $req_solved  = Ψ_p_table_solved();

    

    $fecha       = date('Y-m-d');
    $fecha_mod   = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-30 min'));
    $fecha_1     = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
    $fecha_2     = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
    $masdos      = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
    $mascin      = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
?>

<?php 
  if($area === '1' & $urank === '1' || $area == '4'){echo'';} //Informatica y Oficialia de Partes
  else
  {
    $session->msg('d','No tiene permiso para esta ventana.'); redirect('home',false);
  }
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<?php if($area === '1' || $area === '4'): //1: Mostrar si el Departamento Sistemas?>
  <?php //Ventana Solicitudes Normales ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <a href="Ψ-add_request_au" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a>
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
            <th class="text-center">Dias:</th>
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
              <?php 
                if (dateofftime($reqop['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($reqop['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($reqop['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($reqop['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($reqop['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($reqop['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($reqop['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <?php //Funcion de Botones?>
            <td class="text-center">
              <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($reqop['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ψ-edit_request_au?data=<?php echo spec_cha_e($reqop['id']);?>" class="btn btn-warning btn-xs" title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <a href="Ψ-rev_request_au?data=<?php echo spec_cha_e($reqop['id']);?>" class="btn btn-accept btn-xs" title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>

            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

  <?php //Ventana Solicitudes (Pendientes) ?>
  <div class="col-md-12"><div class="panel panel-default">
      <div class="panel-headingwarn clearfix">
        <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes en Proceso</span></strong>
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
              <th class="text-center">Dias:</th>
              <th class="text-center">Status Archivo:</th>
              <th class="text-center">Status Informatica:</th>
              <th class="text-center" style="width: 15%;">Acciones:</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($req_pending as $reqpen):?>
            <tr>
              <td class="text-center"> <?php echo count_id_1();?></td>
              <td class="text-center"> <?php $type_act = find_table_n_foreach('tip_act',decri_d_form($reqpen['tip_act'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
              <td class="text-center"> <?php echo decri_d_form(remove_junk($reqpen['data_id_int'])); ?></td>
              <td class="text-center"> <?php echo decri_d_form(remove_junk($reqpen['nom_reg'])); ?> <?php echo decri_d_form(remove_junk($reqpen['apepat_reg'])); ?> <?php echo decri_d_form(remove_junk($reqpen['apemat_reg'])); ?></td>
              <td class="text-center"> <?php echo read_date($reqpen['first_mov']); ?></td>

              <td class="text-center"><?php $user_act = find_table_n_foreach('users',$reqpen['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>

              <td class="text-center">
                <?php 
                  if (dateofftime($reqpen['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($reqpen['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($reqpen['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($reqpen['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                  elseif (dateofftime($reqpen['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                  elseif (dateofftime($reqpen['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                  elseif (dateofftime($reqpen['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>
              <td class="text-center"><?php $type_act = find_table_n_foreach('status_sol',$reqpen['solu_dept']); ?><span class="label <?php echo remove_junk($type_act['label_type']); ?>"><?php echo remove_junk($type_act['name_tipo']); ?></span></td>
              <?php if(remove_junk($reqpen['solu_dept_2']) === '0' || IS_NULL($reqpen['solu_dept_2'])):?>
                <td class="text-center"><span class="label label-danger">N/A</span></td>
              <?php elseif(remove_junk($reqpen['solu_dept_2']) <> '0'):?>
              <td class="text-center"><?php $type_act = find_table_n_foreach('status_sol',$reqpen['solu_dept_2']); ?><span class="label <?php echo remove_junk($type_act['label_type']); ?>"><?php echo remove_junk($type_act['name_tipo']); ?></span></td>
              <?php endif;?>
              <td class="text-center" <?php //Funcion de Botones?>>
                <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($reqpen['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ψ-rev_request_au?data=<?php echo spec_cha_e($reqpen['id']);?>" class="btn btn-accept btn-xs" title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
  </div></div>

  <?php //Funcion Solicitudes (Solucionadas) ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Solucionadas o Cerradas 05 Ultimas</span></strong>
      <div class="pull-right">
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Status Atencion:</th>
            <th class="text-center">Status Archivo:</th>
              <th class="text-center">Status Informatica:</th>
            <th class="text-center">Soluciono:</th>
            <th class="text-center">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($req_solved as $reqsol):?>
          <tr>
            <td class="text-center"> <?php echo count_id_2();?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',decri_d_form($reqsol['tip_act'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($reqsol['nom_reg'])); ?> <?php echo decri_d_form(remove_junk($reqsol['apepat_reg'])); ?> <?php echo decri_d_form(remove_junk($reqsol['apemat_reg'])); ?></td>
            <td class="text-center"><?php echo read_date($reqsol['first_mov']); ?></td>
            <td class="text-center"><?php $user_act = find_table_n_foreach('users',$reqsol['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('status_sol',$reqsol['solu_act']); ?><span class="label <?php echo remove_junk($type_act['label_type']); ?>"><?php echo remove_junk($type_act['name_tipo']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('status_sol',$reqsol['solu_dept']); ?><span class="label <?php echo remove_junk($type_act['label_type']); ?>"><?php echo remove_junk($type_act['name_tipo']); ?></span></td>
              <?php if(remove_junk($reqsol['solu_dept_2']) === '0' || IS_NULL($reqsol['solu_dept_2'])):?>
                <td class="text-center"><span class="label label-danger">N/A</span></td>
              <?php elseif(remove_junk($reqsol['solu_dept_2']) <> '0'):?>
              <td class="text-center"><?php $type_act = find_table_n_foreach('status_sol',$reqsol['solu_dept_2']); ?><span class="label <?php echo remove_junk($type_act['label_type']); ?>"><?php echo remove_junk($type_act['name_tipo']); ?></span></td>
              <?php endif;?>
            <td class="text-center"><?php $user_act = find_table_n_foreach('users',$reqsol['solu_us']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
            <td class="text-center" <?php //Botones de Solicitudes Solucionadas ?>>
              <?php if(remove_junk($reqsol['solu_act']) === '4' || remove_junk($reqsol['solu_act']) === '5' || remove_junk($reqsol['solu_act']) === '9'):?>
                <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($reqsol['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
                <span class="glyphicon-btn-s glyphicon-search"></span>
                </a>
              <?php endif;?>

              <?php if($uaenc === '4'):?>

                <?php if(remove_junk($reqsol['solu_act']) === '4'):?>
                  <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($reqsol['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
                  <span class="glyphicon-btn-s glyphicon-search"></span>
                  </a>
                <?php elseif(remove_junk($reqsol['solu_act']) === '5'):?>
                  <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($reqsol['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
                  <span class="glyphicon-btn-s glyphicon-search"></span>
                  </a>
                <?php endif;?>
                
              <?php endif;?>

              <?php if($uaenc === '6'):?>

                <?php if(remove_junk($reqsol['solu_act']) === '4'):?>
                  <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($reqsol['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
                  <span class="glyphicon-btn-s glyphicon-search"></span>
                  </a>
                <?php elseif(remove_junk($reqsol['solu_act']) === '5'):?>
                  <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($reqsol['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
                  <span class="glyphicon-btn-s glyphicon-search"></span>
                  </a>
                <?php endif;?>

              <?php endif;?>

            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div></div>
<?php endif;?>

<?php include_once('layouts/footer.php'); ?>
