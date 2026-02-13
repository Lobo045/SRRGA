<?php
  $page_title = 'Solicitud a Archivo';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // include_once('Ψ-a-data.php'); Esto se desahubito por los chavos del servicio social
  // page_require_level(9);

  $data_id   = $_GET['data'];
  $id_decry  = spec_cha_d($data_id);

  $user = current_user();
  
  $app_data  = find_by_idact('act_process',$id_decry);

?>

<?php
  $user     = current_user();
  $useradd  = $_SESSION["user_id"];
  $usarea   = remove_junk(ucfirst($user['user_dept']));
  $d_tenc   = $app_data['tip_enc'];
  $f_tenc   = find_tabla_id('tip_enc',$d_tenc); 

  $d_tact   = $app_data['tip_act'];
  $f_tact   = find_tabla_id('tip_act',$d_tact); 

  $d_acto   = $app_data['tip_acto'];
  $f_acto   = find_tabla_id('tip_acto',$d_acto); 

  $d_prio   = $app_data['prio_act'];
  $f_prio   = find_tabla_id('priority',$d_prio); 

  $d_munic  = $app_data['mun_act'];
  $f_munic  = find_tabla_id('municipality',$d_munic); 

  $d_stat = $app_data['solu_act'];
  $f_stat = find_tabla_id('status_sol',$d_stat); 
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $usname = remove_junk(ucfirst($app_data['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($app_data['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname4 = remove_junk(ucfirst($app_data['us_mod']));
  $see_users4 = find_nameuser($usname3);
  $all_eact = find_allactive('status_sol');



  $app_view = Ψ_join_table($id_decry);

  if($area === '4' || $area === '24' || $area === '25' || $area === '21'){
    if($app_data['us_are'] === $area){ 
      //OK
    }
    else{
      $session->msg('d','No es el Área que solicita la petición.');
      redirect('solicitud', false);}
  }
?>

<?php
  if(!$app_data){
  $session->msg("d","No se encuentran los datos.");
  redirect('solicitud');
  }
?>

<?php
 if(isset($_POST['Ψ-data_application'])){
  $req_fields   = array('data-01');
  validate_fields($req_fields);
 if(empty($errors)){
     $data_01 = remove_junk($db->escape($app_data['id']));
     $data_02 = remove_junk($db->escape($app_data['tip_act']));
     $data_03 = remove_junk($db->escape($app_data['tip_acto']));
     $data_04 = remove_junk($db->escape($app_data['nom_reg']));
     $data_05 = remove_junk($db->escape($app_data['apepat_reg']));
     $data_06 = remove_junk($db->escape($app_data['apemat_reg']));
     $data_07 = remove_junk($db->escape($app_data['nom_reg2']));
     $data_08 = remove_junk($db->escape($app_data['apepat_reg2']));
     $data_09 = remove_junk($db->escape($app_data['apemat_reg2']));
     $data_10 = remove_junk($db->escape($app_data['fechnac_reg']));
     $data_11 = remove_junk($db->escape($app_data['no_act']));
     $data_12 = remove_junk($db->escape($app_data['lib_act']));
     $data_13 = remove_junk($db->escape($app_data['tom_act']));
     $data_14 = remove_junk($db->escape($app_data['foj_act']));
     $data_15 = remove_junk($db->escape($app_data['bis_act']));
     $data_16 = remove_junk($db->escape($app_data['fechreg_act']));
     $data_17 = remove_junk($db->escape($app_data['anreg_act']));
     $data_18 = remove_junk($db->escape($app_data['ofi_act']));
     $data_19 = remove_junk($db->escape($app_data['mun_act']));
     //$data_20 = remove_junk($db->escape($app_data['cert_act'])); OK
     //$data_21 = remove_junk($db->escape($app_data['curp_act'])); OK
     //$data_22 = remove_junk($db->escape($app_data['curp_act_2'])); OK
     //$data_23 = remove_junk($db->escape($app_data['rep_act'])); OK
     //$data_24 = remove_junk($db->escape($app_data['solu_act'])); OK
     //$data_25 = remove_junk($db->escape($app_data['det_sol_act'])); OK
     $data_26 = remove_junk($db->escape($app_data['fech_atend']));
     //$data_27 = remove_junk($db->escape($app_data['cad_act'])); OK
     $data_28 = remove_junk($db->escape($app_data['prio_act']));
     $data_29 = remove_junk($db->escape($app_data['tip_enc']));
     $data_30 = remove_junk($db->escape($app_data['us_add']));
     $data_31 = remove_junk($db->escape($app_data['us_enc']));
     $data_32 = remove_junk($db->escape($app_data['us_mod']));
     $data_33 = remove_junk($db->escape($app_data['us_atend']));
     $data_34 = remove_junk($db->escape($app_data['urank']));
     $data_35 = remove_junk($db->escape($app_data['us_are']));
     //$data_36 = remove_junk($db->escape($app_data['us_assign'])); OK
     //$data_37 = remove_junk($db->escape($app_data['us_assign_mov'])); OK
     //$data_38 = remove_junk($db->escape($app_data['are_assign'])); OK
     $data_39 = remove_junk($db->escape($app_data['tip_det_act']));
     $data_40 = remove_junk($db->escape($app_data['alt_act']));
     $data_41 = 1;
     $data_42 = remove_junk($db->escape($app_data['first_mov']));
     //$data_43 = remove_junk($db->escape($app_data['assign_mov'])); OK
     $data_44 = remove_junk($db->escape($app_data['last_mov']));


     $data_45 = remove_junk($db->escape($_POST['data-01']));
     $date    = make_date();
     $query    = "INSERT INTO p_archive (";
     $query  .=" id_sub,tip_act,tip_acto,nom_reg,apepat_reg,apemat_reg,nom_reg2,apepat_reg2,apemat_reg2,fechnac_reg,no_act,lib_act,tom_act,foj_act,bis_act,fechreg_act,anreg_act,ofi_act,mun_act,fech_atend,prio_act,tip_enc,us_add,us_enc,us_mod,us_atend,urank,us_are,tip_det_act,alt_act,active,first_mov,last_mov,a_first_mov,a_us_add,a_us_are,a_det_req";
     $query    .=") VALUES (";
     $query    .="'{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}','{$data_09}','{$data_10}','{$data_11}','{$data_12}','{$data_13}','{$data_14}','{$data_15}','{$data_16}','{$data_17}','{$data_18}','{$data_19}','{$data_26}','{$data_28}','{$data_29}','{$data_30}','{$data_31}','{$data_32}','{$data_33}','{$data_34}','{$data_35}','{$data_39}','{$data_40}','{$data_41}','{$data_42}','{$data_44}','{$date}','{$useradd}','{$usarea}','{$data_45}'";
     $query    .=")";  


     $result = $db->query($query);
             if($result && $db->affected_rows() === 1){
              //$berry2 = log_atend($a_id,$act_tip,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
              $session->msg('s',"Documentación Solicitada.");
               redirect('Ψ-data_application?data='.$data_id, false);
             } else {
               $session->msg('d','La solicitud de la documentación fallo.');
               redirect('rev_solicitud?id='.$id_decry, false);
             }
 } else{
     $session->msg("d", $errors);
     redirect('rev_solicitud?id='.$id_decry, false);
 }
  }
?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row"><div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes para esta solicitud</span></strong>
      <div class="pull-right">
        <a href="solicitud" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <?php if($app_view){?>
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Origen:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Fecha Ingreso:</th>
            <th class="text-center">Ingresa:</th>
            <th class="text-center">Solicitante documentación:</th>
            <th class="text-center">Depto:</th>
            <th class="text-center">Fecha de Solicitud:</th>
            <th class="text-center">Estado de Archivo:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($app_view as $acvie):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($acvie['label_acto']); ?>"><?php echo remove_junk($acvie['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$acvie['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($acvie['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($acvie['name_tip']) <> 'Otros')
                echo remove_junk($acvie['name_tip']);
              ?>
            </td>
            <td class="text-center"> <?php echo remove_junk($acvie['nom_reg']); ?> <?php echo remove_junk($acvie['apepat_reg']); ?> <?php echo remove_junk($acvie['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($acvie['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($acvie['usname1']); ?></td>
            <td class="text-center">
            <?php $a_see_users_2 = find_nameuser($acvie['a_us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center">
            <?php $a_see_depto_2 = find_namearea($asu2['user_dept']); foreach ($a_see_depto_2 as $asd2): echo remove_junk($asd2['area_name']); endforeach;?>
            </td>
            <td class="text-center"> <?php echo read_date($acvie['a_first_mov']);?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($acvie['label_status']); ?>"><?php echo remove_junk($acvie['name_tipo']); ?></span></td>
            <?php //Funcion de Botones?>
            <td class="text-center">
              <a href="Ψ-view_request?data=<?php echo spec_cha_e($acvie['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($acvie['a_check_disable'] === '0' & $acvie['a_solu_req'] === '1'  OR $acvie['a_solu_req'] === '6'):?>
              <a href="Ψ-data_cancel?data=<?php echo spec_cha_e($acvie['id_sub']);?>&datab=<?php echo spec_cha_e($acvie['id']);?>" class="btn btn-danger btn-xs" title="Cancelar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
              <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <?php } 
        else {?>
          <tr>
        <thead>
          <tr><th class="text-center">Solicitudes:</th></tr>
        </thead>
        <tbody>
          <tr><td class="text-center">Sin solicitudes Activas</td></tr>
        </tbody>
        <?php } ?>

      </table>
    </div>
</div></div></div>


<form method="post" action="Ψ-data_application?data=<?php echo $data_id?>">
<div class="row"><div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-format-neutral">
        <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Solicitud de Libro o copias Certificadas</span></strong>
          <div class="pull-right"><?PHP//class="pull-right"?>
            <a href="solicitud" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a>
            <a href="report_solENVIMP.php?id=<?php echo (int)$app_data['id'];?>" type="submit" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Imprimir</a>
          </div>                  <?PHP//class="pull-right"?>
      </div>

      <div class="panel-body">
        <form class="clearfix">
          <!-- Nombre Completo de la Persona Inicio-->
          <table class="table">
            <tr>
              <th class="text-center" style="width: 100%;">Información Interna:</th></tr>
            </tr>
          </table>

          <table class="table">
            <?php foreach ($f_stat as $stat): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Estado:</label>
              <p class="form-view"><?php echo remove_junk($stat['name_tipo']);?></p>
            </td>
            <?php endforeach; ?>

            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Cadena:</label>
              <p class="form-view" style="color: 	#B22222"><?php if (empty(ucfirst($app_data['cad_act']))) echo 'Sin Cadena'; elseif(remove_junk(ucfirst($app_data['us_atend'])) <> '0') echo remove_junk($app_data['cad_act']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label">Ingresado por:</label>
              <?php foreach ($see_users as $see_user): ?>
                <p class="form-view"><?php echo remove_junk($see_user['name']);?> <?php echo remove_junk($see_user['ap_pat']);?></p>
              <?php endforeach; ?>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Ingresado el Día:</label>
              <p class="form-view"><?php echo read_date($app_data['first_mov']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label for="fech-sol" class="control-label">Atendio:</label>
              <?php foreach ($see_users2 as $see_user2): ?>
                <p class="form-view"><?php if (remove_junk(ucfirst($results['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($results['us_atend'])) <> '0') echo remove_junk($see_user2['name']);?></p>
              <?php endforeach; ?>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Atendido el Dia:</label>
              <p class="form-view"><?php if (empty(ucfirst($app_data['us_atend']))) echo 'No Atendido'; elseif(remove_junk(ucfirst($app_data['us_atend'])) <> '0') echo read_date($app_data['fech_atend']);?></p>
            </td>
          </table>

          <table class="table">
            <tr>
              <th class="text-center" style="width: 100%;">Información del Acta:</th></tr>
            </tr>
          </table>

          <!-- Tipo Acta, Nombre, Apellido Paterno, Apellido Materno,Acta,Fecha de Registro,Año de Registro,Oficialia,Municipio,Detalles, EXTRAS: USUARIO, Relacion, Folio-->
          <table class="table">
            <?php foreach ($f_tenc as $tenc): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Origen:</label>
              <p class="form-view"><?php echo remove_junk($tenc['name_tip']);?></p>
            </td>
            <?php endforeach; ?>

            <?php foreach ($f_tact as $tact): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Tipo de Acta:</label>
              <p class="form-view"><?php echo remove_junk($tact['act_name']);?></p>
            </td>
            <?php endforeach; ?>

            <?php foreach ($f_acto as $acto): ?>
            <td class="text-center" style="width: 25%;">
              <label class="control-label text-center">Tipo de Acto:</label>
              <p class="form-view"><?php echo remove_junk($acto['tip_toname']);?></p>
            </td>
            <?php endforeach; ?>

            <?php foreach ($f_prio as $prio): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Prioridad:</label>
              <p class="form-view"><?php echo remove_junk($prio['prio_name']);?></p>
            </td>
            <?php endforeach; ?>
          </table>

          <?php if($app_data['tip_act'] === '1'): //Mostrar Nombres si es de Nacimiento?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Nombre de registrado</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg']);?> <?php echo remove_junk($app_data['apepat_reg']);?> <?php echo remove_junk($app_data['apemat_reg']);?></p>
            </td>

            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Fecha de Nacimiento</label>
              <p class="form-view"><?php echo read_dateofftime($app_data['fechnac_reg']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($app_data['tip_act'] === '2'): //Mostrar Nombres si es de Defuncion?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Nombre del Fallecido/a</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg']);?> <?php echo remove_junk($app_data['apepat_reg']);?> <?php echo remove_junk($app_data['apemat_reg']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($app_data['tip_act'] === '3'): //Mostrar Nombres si es de Matrimonio?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Cónyuge 1:</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg']);?> <?php echo remove_junk($app_data['apepat_reg']);?> <?php echo remove_junk($app_data['apemat_reg']);?></p>
            </td>

            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Cónyuge 2:</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg2']);?> <?php echo remove_junk($app_data['apepat_reg2']);?> <?php echo remove_junk($app_data['apemat_reg2']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($app_data['tip_act'] === '4'): //Mostrar Nombres si es de Divorcio?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Divorciante 1:</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg']);?> <?php echo remove_junk($app_data['apepat_reg']);?> <?php echo remove_junk($app_data['apemat_reg']);?></p>
            </td>

            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Divorciante 2:</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg2']);?> <?php echo remove_junk($app_data['apepat_reg2']);?> <?php echo remove_junk($app_data['apemat_reg2']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($app_data['tip_act'] === '5'): ?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Nombre de registrado</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg']);?> <?php echo remove_junk($app_data['apepat_reg']);?> <?php echo remove_junk($app_data['apemat_reg']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Fecha de Nacimiento</label>
            <p class="form-view"><?php echo read_dateofftime($app_data['fechnac_reg']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($app_data['tip_act'] === '6'): ?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Nombre de registrado</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg']);?> <?php echo remove_junk($app_data['apepat_reg']);?> <?php echo remove_junk($app_data['apemat_reg']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Fecha de Nacimiento</label>
            <p class="form-view"><?php echo read_dateofftime($app_data['fechnac_reg']);?></p>
            </td>
            </tr>
          </table>
          <?php endif;?>

          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">No Acta</label>
              <p class="form-view"><?php echo remove_junk($app_data['no_act']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Libro de Acta</label>
              <p class="form-view"><?php echo remove_junk($app_data['lib_act']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Fecha de Registro</label>
              <p class="form-view"><?php echo read_dateofftime($app_data['fechreg_act']);?></p>
            </td>
            </tr>
          </table>

          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Año:</label>
              <p class="form-view"><?php echo remove_junk($app_data['anreg_act']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Oficialía:</label>
              <p class="form-view"><?php echo remove_junk($app_data['ofi_act']);?></p>
            </td>

            <?php foreach ($f_munic as $munic): ?>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Municipio:</label>
              <p class="form-view"><?php echo remove_junk($munic['name']);?></p>
            </td>
            <?php endforeach; ?>

            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">CURP:</label>
            <p class="form-view"><?php echo remove_junk($app_data['curp_act']);?></p>
            </td>
            </tr>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;">Detalle de Solicitud</th></tr>
            <tr>
            <td class="text-center">
            <p class="form-view"><?php echo remove_junk($app_data['rep_act']);?></p>
            </td>
            </tr>
          </table>

        <table class="table">
          <tr><th class="text-center" style="width: 30%;">Solicitar Documentacion: (Limite 300 Caracteres) </th></tr>
          <tr>
          <td align = "center">
          <p><span id="counted"></span><u style="color: 	#B22222">Favor de detallar la solicitud a archivo si es una inscripción.</u></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-01" placeholder="Escriba observaciones" rows="3" cols="120" maxlength="300" autocomplete="off" required></textarea>
          </td>
          </tr>
        </table>


          <table class="table">
            <td class="text-center">
            <div class="pull-right">
              <button type="submit" name="Ψ-data_application" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Solicitar documentación</button>
            </div>
            </td>
          </table>

      </div>

</div></div></div>

</form>

<?php include_once('layouts/footer.php'); ?>
