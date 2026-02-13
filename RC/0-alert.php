<?php
  $page_title = 'Alertas';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  page_require_level(9);
  $user      = current_user();
  $uaenc     = remove_junk(ucfirst($user['user_enc']));
  $usfix     = remove_junk(ucfirst($user['id']));
  $urank     = remove_junk(ucfirst($user['user_level']));
  $area      = remove_junk(ucfirst($user['user_dept']));
  $uarea     = remove_junk(ucfirst($user['user_dept']));
  $uaenc2    = remove_junk(ucfirst($user['user_level']));
  $userid    = remove_junk(ucfirst($user['id']));
  $c_alert   = alert_inf_1(encri_d_form("1"),'p_usupport');
  $d_alert   = alert_inf_2('act_process');
  $req_open  = open_sub_dup(encri_d_form("1"));
  $solactop  = open_act_table();
  $capopen    = open_capt_table($urank,$area,$userid);
  $cap_alert  = alert_cap($urank,$area,$userid);
  function alert_inf_1($data,$table){
    global $db;
    if(tableExists($table))
    {
      $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} a WHERE a.solu_dept IN ('2') AND us_assign = '0' AND dep_assign='{$db->escape($data) }' AND a.active='1'";
      $result = $db->query($sql);
       return($db->fetch_assoc($result));
    }
  }

  function alert_inf_2($table){
    global $db;
    if(tableExists($table))
    {
      $sql  = "SELECT COUNT(id) AS total FROM {$db->escape($table)} a WHERE (a.solu_act IN ('1','6') AND a.us_are IN ('1','4') AND a.are_assign IN ('0','1','20') AND us_assign_mov = '0' AND a.active='1')";
      $result = $db->query($sql);
       return($db->fetch_assoc($result));
    }
  }

  function open_sub_dup($data)
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_dept_2 IN ('1') AND dep_assign='{$db->escape($data)}' AND us_assign = '0' AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov DESC;";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /* Solicitudes solo Abiertas
  /*--------------------------------------------------------------*/
  function open_act_table()
  {
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
    $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.assign_mov,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,a.are_assign,h.name AS 'usatend',a.tip_det_act,a.us_assign, i.name AS 'usassign',a.us_are,a.tip_enc,a.tip_act";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" WHERE (a.solu_act IN ('1','6') AND a.us_are IN ('1','4') AND a.are_assign IN ('0','1','20') AND us_assign_mov = '0' AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov ASC;";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /* Solicitudes(Captura)
  /*--------------------------------------------------------------*/
  function open_capt_table($urank,$uarea,$userid)
  {
    global $db;
    $sql  =" SELECT a.tip_det_act,a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,a.tip_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign'";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" WHERE (a.solu_act IN ('1','6') AND a.us_are IN ('1','4') AND a.are_assign = '{$uarea}' AND a.us_assign ='{$userid}' AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov DESC;";
    return find_by_sql($sql);
  }

  function alert_cap($urank,$uarea,$userid){
    global $db;
    if(tableExists($table))
    {
      $sql  = "SELECT COUNT(id) AS total FROM act_process a WHERE (a.solu_act IN ('1','6') AND a.are_assign = '{$uarea}' AND a.us_assign ='{$userid}' AND a.active='1')";
      $result = $db->query($sql);
       return($db->fetch_assoc($result));
    }
  }

  $fecha       = date('Y-m-d');
  $fecha_mod   = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-10 min'));
  $fecha_1     = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2     = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdos      = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascin      = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<?php if($area === '1' & $uaenc ==='6' || $uaenc ==='1'): //1: Sistemas / 6: Supervisor    161?>
  <?php $alert_t = $c_alert['total'] + $d_alert['total'];?>
  <script>setTimeout('document.location.reload()',40000); </script>
  <script>
    if (<?php echo ($alert_t);?> >= 1) {
      var snd = new Audio('./libs/audio/010607649.mp3');
      snd.play();
    }
  </script>

  <?php //Ventana Solicitudes Normales ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Menu</span></strong>
      <div class="pull-right">
      </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >

        <tbody>

          <tr>

            <td class="text-center">
            <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
            <a href="Ψ-data_request_arch" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-book"></span>Solicitudes de Archivo</a>
            <a href="add_solitip" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud Actas</a>
            </td>
          </tr>

        </tbody>
      </table>
      <table class="table table-bordered table-striped" >

        <tbody>
          <tr>
            <td class="text-center">Duplicidades: <?php echo $c_alert['total'];?> / Solicitud de Actas: <?php echo $d_alert['total'];?> / Total: <?php echo $alert_t;?></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div></div>




  <?php //Ventana Solicitudes Normales ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Duplicidad</span></strong>
      <div class="pull-right">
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
            <th class="text-center">Trasferido de Archivo:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($req_open as $reqop):?>
          <tr>
            <td class="text-center"> <?php echo count_id(); ?></td>
            <td class="text-center"> <?php $type_act = find_table_n_foreach('tip_act',decri_d_form($reqop['tip_act'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo decri_d_form(remove_junk($reqop['data_id_int'])); ?></td>
            <td class="text-center"> <?php echo decri_d_form(remove_junk($reqop['nom_reg'])); ?> <?php echo decri_d_form(remove_junk($reqop['apepat_reg'])); ?> <?php echo decri_d_form(remove_junk($reqop['apemat_reg'])); ?></td>
            <td class="text-center"> <?php echo read_date($reqop['first_mov']); ?></td>
            <td class="text-center"><?php $user_act = find_table_n_foreach('users',$reqop['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
            
            <td class="text-center"> <?php echo read_date($reqop['i_reque_fetch_arch']); ?></td>
            <td class="text-center">
              <?php $us_assign = find_table_n_foreach('users',$reqop['us_assign']); ?><?php
                if (remove_junk($reqop['us_assign']) === '0' || IS_NULL($reqop['us_assign'])) echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($reqop['us_assign']) <> '0') echo remove_junk($us_assign['name'].' '.$us_assign['ap_pat'].' '.$us_assign['ap_mat']);
              ?>
            </td>
            <td class="text-center">
              <?php
                if (remove_junk($reqop['us_assign']) === '0' || IS_NULL($reqop['us_assign'])) echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($reqop['us_assign']) <> '0') echo read_date($reqop['assign_mov']);
              ?>
            </td>
            <td class="text-center">
              <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($reqop['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ψ-assign_inf?data=<?php echo spec_cha_e($reqop['id']);?>" class="btn btn-accept btn-xs" title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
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
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes de Actas</span></strong>
      <div class="pull-right">
      </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Origen:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center">Fecha Asignado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($solactop as $solacts):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_acto']); ?>"><?php echo remove_junk($solacts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($solacts['name_tip']) <> 'Otros')
                echo remove_junk($solacts['name_tip']);
              ?>
            </td>
            <td class="text-center"> <?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($solacts['usname']); ?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_priority']); ?>"><?php echo remove_junk($solacts['prio_name']); ?></span></td> 
            <td class="text-center">
              <?php 
                if (dateofftime($solacts['first_mov']) === $fecha)            echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_1)      echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_2)      echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === '')            echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($solacts['first_mov']) <= $mascin)  echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($solacts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($solacts['first_mov']) <> 'Otro')         echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_status']); ?>"><?php echo remove_junk($solacts['name_tipo']); ?></span></td>
            <td class="text-center"> 
              <?php if (remove_junk($solacts['us_assign']) === '0') echo'<span class="label label-danger">Sin Asignar</span>';
              elseif (remove_junk($solacts['us_assign']) <> '0')  echo remove_junk($solacts['usassign']);?>
            </td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['us_assign']) === '0')
                echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($solacts['us_assign']) <> '0')
                echo read_date($solacts['assign_mov']);
              ?>
            </td>

            <?php //Funcion de Botones?>
            <td class="text-center">
              <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ψ-data_application?data=<?php echo spec_cha_e($solacts['id']);?>" class="btn btn-info btn-xs"title="Solicitar a Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-book"></span></a>
              <?php if(remove_junk($solacts['us_add']) === $usfix): //Solicitud Abierta Sin Asignar?>
                <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <?php endif;?>
              <?php $capsec = remove_junk(ucfirst($solacts['us_assign'])); //Funcion Botones?>

              <?php if($solacts['us_are'] <> '6'): //Solicitud No Asignada?><?php if($solacts['us_are'] <> '33'): //Solicitud No Asignada?><?php if($solacts['tip_enc'] <> '4'): //Si es diferente a Rel Exterior?>

                <?php if($capsec === '0'): //-----0-------?>
                    <?php if($uaenc === '1'): //Para usuario Administrador?>
                      <?php if(remove_junk($solacts['solu_act']) === '1'):?>
                        <?php if(remove_junk($solacts['are_assign']) === '20' || remove_junk($solacts['are_assign']) === '33'):?>
                          <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                        <?php endif;?>
                          <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php elseif(remove_junk($solacts['solu_act']) === '6'):?>
                        <?php if(remove_junk($solacts['are_assign']) === '20' || remove_junk($solacts['are_assign']) === '33'):?>
                          <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                          <?php endif;?>
                          <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php endif;?>
                    <?php endif;?>

                    <?php if($uaenc === '5'): //Para usuario Operador?>

                      <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                          <?php if(remove_junk($solacts['are_assign']) === '20' || remove_junk($solacts['are_assign']) === '33'):?>
                            <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                          <?php endif;?>
                          <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                          <?php if(remove_junk($solacts['are_assign']) === '20' || remove_junk($solacts['are_assign']) === '33'):?>
                          <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                          <?php endif;?>
                          <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                          <?php if(remove_junk($solacts['are_assign']) === '20' || remove_junk($solacts['are_assign']) === '33'):?>
                          <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                          <?php endif;?>
                          <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php endif;?>

                    <?php endif;?>

                    <?php if($uaenc === '6'): //Para usuario Supervisor?>
                      <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                        <?php if(remove_junk($solacts['are_assign']) === '20' || remove_junk($solacts['are_assign']) === '33'):?>
                          <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                        <?php endif;?>
                      <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                        <?php if(remove_junk($solacts['are_assign']) === '20' || remove_junk($solacts['are_assign']) === '33'):?>
                          <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                        <?php endif;?>
                      <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                        <?php if(remove_junk($solacts['are_assign']) === '20' || remove_junk($solacts['are_assign']) === '33'):?>
                          <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                        <?php endif;?>
                          <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>

                    <?php endif;?>

                    <?php if($uaenc === '4'): //Para usuario soporte?>

                      <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                        <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                        <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                        <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php endif;?>

                    <?php endif;?>
                    
                <?php endif; //-----0-------?>

                <?php if($capsec <> '0'): //Solicitud Asignada a Usuario?>
                  <?php if($uaenc === '1'): //Rango Administrador?>

                    <?php if(remove_junk($solacts['solu_act']) === '1'): //Solicitud Diferente a Cualquiera?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Reasignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php elseif(remove_junk($solacts['solu_act']) === '6'): //Solicitud con Error?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Reasignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>

                  <?php endif;?>

                  <?php if($uaenc === '3'): //Rango Usuario?>

                    <?php if(remove_junk($solacts['solu_act']) === '1'): //Solicitud Diferente a Cualquiera?>

                      <?php if(remove_junk($solacts['us_assign']) === $usfix): //Solicitud con Error (Usuario que subio la Solicitud puede Editar)?>
                        <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php endif;?>

                    <?php elseif(remove_junk($solacts['solu_act']) === '6'): //Solicitud con Error?>
                        <?php if(remove_junk($solacts['us_assign']) === $usfix): //Solicitud con Error (Usuario que subio la Solicitud puede Editar)?>
                          <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                        <?php endif;?>
                    <?php endif;?>

                  <?php endif;?>

                  <?php if($uaenc === '4'): //Rango Operador?>
                    
                    <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <?php endif;?>

                  <?php endif;?>

                  <?php if($uaenc === '5'): //Rango Operador?>
                    
                    <?php if(remove_junk($solacts['solu_act']) === '3'): //Solicitud con Error?>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>

                      <?php if(remove_junk($solacts['us_add']) === $usfix): //Solicitud con Error (Usuario que subio la Solicitud puede Editar)?>
                        <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php endif;?>

                    <?php elseif(remove_junk($solacts['solu_act']) === '2'): //Solicitud En Proceso?>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php if(remove_junk($solacts['us_add']) === $usfix): //Solicitud con Error?>
                        <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php endif;?>

                    <?php elseif(remove_junk($solacts['solu_act']) <> '3'): //Solicitud Diferente a Cualquiera?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Reasignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>

                  <?php endif;?>

                  <?php if($uaenc === '6'): //Rango Supervisor?>

                    <?php if(remove_junk($solacts['solu_act']) === '3'): //Solicitud con Error?>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php if(remove_junk($solacts['us_add']) === $usfix): //Solicitud con Error (Usuario que subio la Solicitud puede Editar)?>
                        <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php endif;?>

                    <?php elseif(remove_junk($solacts['solu_act']) === '2'): //Solicitud En Proceso?>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php if(remove_junk($solacts['us_add']) === $usfix): //Solicitud con Error?>
                        <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php endif;?>
                    <?php elseif(remove_junk($solacts['solu_act']) <> '3'): //Solicitud Diferente a Cualquiera?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Reasignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>

                  <?php endif;?>
                <?php endif;?>

              <?php endif;?><?php endif;?><?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

  
<?php endif;?>

<?php if($area === '20' ): //20: Captura?>
  <?php $alert_t = $cap_alert['total'];?>
  <script>setTimeout('document.location.reload()',40000); </script>
  <script>
    if (<?php echo ($alert_t);?> >= 1) {
      var snd = new Audio('./libs/audio/008716019.mp3');
      snd.play();
    }
  </script>

  <?php //Ventana Solicitudes Normales ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Menu</span></strong>
      <div class="pull-right">
      </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >

        <tbody>

          <tr>

            <td class="text-center">
            <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
            <a href="Ψ-data_request_arch" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-book"></span>Solicitudes de Archivo</a>
            <a href="add_solitip" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud Actas</a>
            </td>
          </tr>

        </tbody>
      </table>
    </div>
  </div></div>


  <?php //Ventana Solicitudes Normales ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes de Actas</span></strong>
      <div class="pull-right">
      </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Origen:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center">Fecha Asignado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($capopen as $solacts):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_acto']); ?>"><?php echo remove_junk($solacts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']);?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($solacts['name_tip']) <> 'Otros')
                echo remove_junk($solacts['name_tip']);
              ?>
            </td>
            <td class="text-center"> <?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($solacts['usname']); ?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_priority']); ?>"><?php echo remove_junk($solacts['prio_name']); ?></span></td> 
            <td class="text-center">
              <?php 
                if (dateofftime($solacts['first_mov']) === $fecha)            echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_1)      echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_2)      echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === '')            echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($solacts['first_mov']) <= $mascin)  echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($solacts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($solacts['first_mov']) <> 'Otro')         echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_status']); ?>"><?php echo remove_junk($solacts['name_tipo']); ?></span></td>
            <td class="text-center"> 
              <?php if (remove_junk($solacts['us_assign']) === '0') echo'<span class="label label-danger">Sin Asignar</span>';
              elseif (remove_junk($solacts['us_assign']) <> '0')  echo remove_junk($solacts['usassign']);?>
            </td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['us_assign']) === '0')
                echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($solacts['us_assign']) <> '0')
                echo read_date($solacts['assign_mov']);
              ?>
            </td>

            <?php //Funcion de Botones?>
            <td class="text-center">
              <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ψ-data_application?data=<?php echo spec_cha_e($solacts['id']);?>" class="btn btn-info btn-xs"title="Solicitar a Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-book"></span></a>
              <?php if(remove_junk($solacts['us_add']) === $usfix): //Solicitud Abierta Sin Asignar?>
                <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <?php endif;?>
                <?php if($uarea === '20'):?>
                  <?php if(remove_junk($solacts['solu_act']) === '1'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                  <?php elseif(remove_junk($solacts['solu_act']) === '6'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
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
