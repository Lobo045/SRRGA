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
  
  $c_alert   = alert_inf_1(encri_d_form("1"),'p_usupport',$usfix);




  $req_open_us    = alert_open_op($usfix);


  function alert_open_op($useras)
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_dept_2 IN ('1') AND us_assign='{$db->escape($useras)}' AND dep_assign='u9fP6TgDDzqsCQM3ItLtlw==' AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov DESC;";
    return find_by_sql($sql);
  }



  function alert_inf_1($data,$table,$useras){
    global $db;
    if(tableExists($table))
    {
      $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} a WHERE a.solu_dept_2 IN ('1') AND us_assign='{$db->escape($useras)}' AND dep_assign='{$db->escape($data) }' AND a.active='1'";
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

  $alert_t = $c_alert['total'];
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



<?php if($area === '1' & $uaenc ==='5' || $uaenc ==='1'): //1: Sistemas / 6: Supervisor?>



  <?php //Ventana Solicitudes Normales ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes de Duplicidad por Usuario</span></strong>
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
          <?php foreach ($req_open_us as $reqop):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',decri_d_form($reqop['tip_act'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo decri_d_form(remove_junk($reqop['data_id_int'])); ?></td>
            <td class="text-center"> <?php echo decri_d_form(remove_junk($reqop['nom_reg'])); ?> <?php echo decri_d_form(remove_junk($reqop['apepat_reg'])); ?> <?php echo decri_d_form(remove_junk($reqop['apemat_reg'])); ?></td>
            <td class="text-center"> <?php echo read_date($reqop['first_mov']); ?></td>

            <td class="text-center"><?php $user_act = find_table_n_foreach('users',$reqop['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
           
            <td class="text-center">
              <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($reqop['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ψ-rev_request_inf?data=<?php echo spec_cha_e($reqop['id']);?>" class="btn btn-accept btn-xs" title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>

            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

<?php endif;?>


<?php include_once('layouts/footer.php'); ?>
