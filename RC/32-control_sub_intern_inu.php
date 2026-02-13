<?php //Configuracion y Datos
  //Configuracion de la Pagina
    $page_title = 'Solicitudes';
    require_once('includes/load.php');
    include_once('layouts/header.php');
    page_require_level(9);
  //Configuracion de Datos Generales
    $user           = current_user();
    $uaenc          = remove_junk(ucfirst($user['user_enc']));
    $usfix          = remove_junk(ucfirst($user['id']));
    $urank          = remove_junk(ucfirst($user['user_level']));
    $area           = remove_junk(ucfirst($user['user_dept']));
    $uarea          = remove_junk(ucfirst($user['user_dept']));
    $uaenc2         = remove_junk(ucfirst($user['user_level']));
    $userid         = remove_junk(ucfirst($user['id']));
   
    $solactop       = table_sub_d($usfix);
    $solactsol      = table_sub_s($usfix);


    function table_sub_d($data_us)
    {
      global $db;
      $sql  =" SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',";
      $sql  .=" a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.us_add,a.first_mov,a.last_mov,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',a.fetch_delivery,a.pro_turn,a.pro_section,a.pro_foja,a.pro_nacta,a.pro_sex,a.pro_ec,a.pro_code,a.pro_us_attend,a.us_asign";
      $sql  .=" FROM 32_pro_ord_inu_2 a";
      $sql  .=" LEFT JOIN municipality m ON m.id = a.pro_mun";
      $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
      $sql  .=" LEFT JOIN status_sol s ON s.id = a.pro_solu";
      $sql  .=" WHERE (a.pro_solu IN ('1','6') AND pro_us_attend='{$data_us}' AND a.active='1')";
      $sql  .=" ORDER BY last_mov DESC LIMIT 20;";
      return find_by_sql($sql);
    }


    function table_sub_s($data_us)
    {
      global $db;
      $sql  =" SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',";
      $sql  .=" a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.us_add,a.first_mov,a.last_mov,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',a.fetch_delivery,a.pro_turn,a.pro_section,a.pro_foja,a.pro_nacta,a.pro_sex,a.pro_ec,a.pro_code,a.pro_us_attend,a.us_asign,a.us_attend,a.attend_mov";
      $sql  .=" FROM 32_pro_ord_inu_2 a";
      $sql  .=" LEFT JOIN municipality m ON m.id = a.pro_mun";
      $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
      $sql  .=" LEFT JOIN status_sol s ON s.id = a.pro_solu";
      $sql  .=" WHERE (a.pro_solu IN ('4') AND us_attend='{$data_us}' AND a.active='1')";
      $sql  .=" ORDER BY last_mov DESC LIMIT 20;";
      return find_by_sql($sql);
    }


    $solactpen      = $P;

    $fecha          = date('Y-m-d');
    $fecha_mod      = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-10 min'));
    $fecha_1        = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
    $fecha_2        = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
    $masdos         = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
    $mascin         = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<?php if($area === '1' || $area === '32'):?>
  <?php //Ventana Solicitudes Normales ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <a href="32-report_sub_intern_inu" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-print"></span>Reporte</a>
      </div>
    </div>
    <div class="panel-body"  style="font-size: 12px;">

    <table class="table table-bordered table-striped" >
      <thead>
      <tr>
        <th class="text-center">#</th>
        <th class="text-center">Nombre Difunto:</th>
        <th class="text-center">Certificado:</th>
        <th class="text-center">Usuario:</th>
        <?php if($vista === 'NO'): ?>
        <th class="text-center">Foja:</th>
        <th class="text-center">No. Acta:</th>
        <th class="text-center">Sexo:</th>
        <th class="text-center">CODE:</th>
        <?php endif;?>
        <th class="text-center">Usuario Captura :</th>
        <th class="text-center">Fecha de Ingreso:</th>
        <th class="text-center" style="width: 15%;">Acciones:</th>
      </tr>
      </thead>
      <tbody>
        <?php foreach ($solactop as $inhum):?>
        <tr>
          <td class="text-center"><?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['namedif']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_cert']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['usadd']);?></td>
          <?php if($vista === 'NO'): ?>
          <td class="text-center"><?php echo remove_junk($inhum['pro_foja']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_nacta']);?></td>
          <td class="text-center">
          <?php if($inhum['pro_sex'] === '' || IS_NULL($inhum['pro_sex'])) echo "N/A";?>
          <?php if($inhum['pro_sex'] === '1') echo "Hombre"; ?>
          <?php if($inhum['pro_sex'] === '2') echo "Mujer"; ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_code']);?></td>
          <?php endif; ?>
          <td class="text-center"><?php $user_act = find_table_n_foreach('users',$inhum['pro_us_attend']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
          <td class="text-center"><?php echo read_date($inhum['first_mov']); ?></td>
          <td class="text-center"><?php //Funcion de Botones?>

          <a href="32-view_intern_inu?data=<?php echo spec_cha_e($inhum['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
          <a href="32-rev_sub_inter_inu?data=<?php echo spec_cha_e($inhum['id']);?>" class="btn btn-accept btn-xs" title="Finalizar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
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
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Finalizadas 10 Ultimas</span></strong>
      <div class="pull-right">

      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
        <tr>
          <th class="text-center">#</th>
          <th class="text-center">Nombre Difunto:</th>
          <th class="text-center">Certificado:</th>
          <th class="text-center">Usuario:</th>
          <th class="text-center">Foja:</th>
          <th class="text-center">No. Acta:</th>
          <?php if($vista === 'NO'): ?>
          <th class="text-center">Sexo:</th>
          <th class="text-center">CODE:</th>
          <?php endif; ?>
          <th class="text-center">Usuario Atendió:</th>
          <th class="text-center">Fecha Atendido:</th>
          <th class="text-center" style="width: 15%;">Acciones:</th>
        </tr>
        </thead>
        <tbody>
          <?php foreach ($solactsol as $inhum):?>
          <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center"><?php echo remove_junk($inhum['namedif']);?></td>
            <td class="text-center"><?php echo remove_junk($inhum['pro_cert']);?></td>
            <td class="text-center"><?php echo remove_junk($inhum['usadd']);?></td>
            <td class="text-center"><?php echo remove_junk($inhum['pro_foja']);?></td>
            <td class="text-center"><?php echo remove_junk($inhum['pro_nacta']);?></td>
            <?php if($vista === 'NO'): ?>
            <td class="text-center">
            <?php if($inhum['pro_sex'] === '' || IS_NULL($inhum['pro_sex'])) echo "N/A";?>
            <?php if($inhum['pro_sex'] === '1') echo "Hombre"; ?>
            <?php if($inhum['pro_sex'] === '2') echo "Mujer"; ?></td>
            <td class="text-center"><?php echo remove_junk($inhum['pro_code']);?></td>
            <?php endif; ?>
            <td class="text-center"><?php $user_act = find_table_n_foreach('users',$inhum['us_attend']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
            <td class="text-center"><?php echo read_date($inhum['attend_mov']); ?></td>
            <td class="text-center"><?php //Funcion de Botones?>

            <a href="32-view_intern_inu?data=<?php echo spec_cha_e($inhum['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>


<?php endif;?>

<?php include_once('layouts/footer.php'); ?>
