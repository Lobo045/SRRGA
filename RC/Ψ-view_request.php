<?php
  $page_title = 'Atender Solicitud';
  require_once('includes/load.php');
  include_once('Ψ-a-data.php');
  page_require_level(9);


  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);

  $user       = current_user();
  $act_rev    = find_by_idact('p_archive',$id_decry);
  $all_tact   = find_allactive('tip_act');
  $all_munact = find_allactive('municipality');
  $all_oact   = find_allactive('tip_enc');
  $all_user   = find_allactive('users');
  $usname     = remove_junk(ucfirst($act_rev['a_us_add']));
  $see_users  = find_nameuser($usname);
  $usname2    = remove_junk(ucfirst($act_rev['a_us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3    = remove_junk(ucfirst($act_rev['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $uscancel    = remove_junk(ucfirst($act_rev['a_us_disable']));
  $see_usc      = find_nameuser($uscancel);
  $useradd    = $_SESSION["user_id"];
  $urank      = remove_junk(ucfirst($user['user_level']));
  $area       = remove_junk(ucfirst($user['user_dept']));
  $id_sol     =  remove_junk(ucfirst($act_rev['id']));
?>

<?php
  $d_tenc = $act_rev['tip_enc'];
  $f_tenc = find_tabla_id('tip_enc',$d_tenc); 

  $d_tact = $act_rev['tip_act'];
  $f_tact = find_tabla_id('tip_act',$d_tact); 

  $d_acto = $act_rev['tip_acto'];
  $f_acto = find_tabla_id('tip_acto',$d_acto); 

  $d_prio = $act_rev['prio_act'];
  $f_prio = find_tabla_id('priority',$d_prio); 

  $d_munic = $act_rev['mun_act'];
  $f_munic = find_tabla_id('municipality',$d_munic); 

  $d_stat = $act_rev['solu_act'];
  $f_stat = find_tabla_id('status_sol',$d_stat); 
?>

<?php 
  if ($urank === '100')
  redirect('home.php',false);
  elseif ($urank === '5')
  echo'';
  elseif ($urank === '4')
  echo'';
  elseif ($urank === '3')
  echo'';
  elseif ($urank === '2')
  echo'';
  elseif ($urank === '1')
  echo'';
  else
  redirect('home.php',false);
?>


<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral">
    <strong><span class="glyphicon-panel glyphicon-search"></span><span>Vista de Solicitud:</span></strong>
    <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div>
    <table class="table">
      <td class="text-center-ar" style="width: 10%;">
        <label class="control-label">No. Solicitud:</label>
        <p class="form-view"><?php echo remove_junk($act_rev['id']);?></p>
      </td>
      <?php foreach ($f_tenc as $tenc): ?>
        <td class="text-center-ar" style="width: 20%;">
        <label class="control-label text-center-ar">Origen:</label>
        <p class="form-view"><?php echo remove_junk($tenc['name_tip']);?></p>
        </td>
      <?php endforeach; ?>

      <?php foreach ($f_tact as $tact): ?>
        <td class="text-center-ar" style="width: 20%;">
        <label class="control-label text-center-ar">Tipo de Acta:</label>
        <p class="form-view"><?php echo remove_junk($tact['act_name']);?></p>
        </td>
      <?php endforeach; ?>

      <?php foreach ($f_acto as $acto): ?>
        <td class="text-center-ar" style="width: 25%;">
        <label class="control-label text-center-ar">Tipo de Acto:</label>
        <p class="form-view"><?php echo remove_junk($acto['tip_toname']);?></p>
        </td>
      <?php endforeach; ?>
    </table>

    <table class="table">
      <td class="text-center-ar" style="width: 10%;">
        <label for="fech-reg" class="control-label">Ingresado:</label>
        <p class="form-view"><?php echo read_date($act_rev['a_first_mov']);?></p>
      </td>
      <td class="text-center-ar" style="width: 10%;">
        <label class="control-label">Solicitado por:</label>
        <?php foreach ($see_users as $see_user): ?>
        <p class="form-view"><?php echo remove_junk($see_user['name'].' '.$see_user['ap_pat']);?></p>
        <?php endforeach; ?>
      </td>

      <td class="text-center-ar" style="width: 10%;">
        <label class="control-label">Depto:</label>
        <p class="form-view"><?php $a_see_depto_2 = find_namearea($act_rev['a_us_are']); foreach ($a_see_depto_2 as $asd2): echo remove_junk($asd2['area_name']); endforeach;?></p>
      </td>
      </td>
    </table>

    <table class="table">
      <tr><th class="text-center-ar" style="width: 100%;">Detalle de Acta</th></tr>
    </table>

    <table class="table">
      <?php if($act_rev['tip_act'] === '1'):?>
      <tr>
        <td class="text-center-ar" style="width: 10%;">
          <label class="control-label">Nombre de registrado</label>
          <p class="form-view"><?php echo remove_junk($act_rev['nom_reg']);?> <?php echo remove_junk($act_rev['apepat_reg']);?> <?php echo remove_junk($act_rev['apemat_reg']);?></p>
        </td>
        
        <td class="text-center-ar" style="width: 10%;">
          <label class="control-label">Fecha de Nacimiento</label>
          <p class="form-view"><?php echo read_dateofftime($act_rev['fechnac_reg']);?></p>
        </td>
      </tr>

      <?php elseif($act_rev['tip_act'] === '2'):?>
      <tr>
        <td class="text-center-ar" style="width: 10%;">
          <label class="control-label">Nombre del Difunto</label>
          <p class="form-view"><?php echo remove_junk($act_rev['nom_reg']);?> <?php echo remove_junk($act_rev['apepat_reg']);?> <?php echo remove_junk($act_rev['apemat_reg']);?></p>
        </td>
      </tr>
      <?php elseif($act_rev['tip_act'] === '3'): ?>
        <tr>
          <td class="text-center-ar" style="width: 10%;">
            <label class="control-label">Nombre de Conyugue 1</label>
            <p class="form-view"><?php echo remove_junk($act_rev['nom_reg']);?> <?php echo remove_junk($act_rev['apepat_reg']);?> <?php echo remove_junk($act_rev['apemat_reg']);?></p>
          </td>
          <td class="text-center-ar" style="width: 10%;">
            <label class="control-label">Nombre de Conyugue 2</label>
            <p class="form-view"><?php echo remove_junk($act_rev['nom_reg2']);?> <?php echo remove_junk($act_rev['apepat_reg2']);?> <?php echo remove_junk($act_rev['apemat_reg2']);?></p>
          </td>
        </tr>
      <?php endif;?>
    </table>

    <table class="table">
      <tr>
        <td class="text-center-ar" style="width: 5%;">
          <label  class="control-label">No Acta</label>
          <p class="form-view"><?php echo remove_junk($act_rev['no_act']);?></p>
        </td>
        <td class="text-center-ar" style="width: 5%;">
          <label  class="control-label">Libro:</label>
          <p class="form-view"><?php echo remove_junk($act_rev['lib_act']);?></p>
        </td>
        <td class="text-center-ar" style="width: 10%;">
          <label  class="control-label">Fecha de Registro</label>
          <p class="form-view"><?php echo read_dateofftime($act_rev['fechreg_act']);?></p>
        </td>

        <td class="text-center-ar" style="width: 5%;">
          <label class="control-label">Año de Registro</label>
          <p class="form-view"><?php echo remove_junk($act_rev['anreg_act']);?></p>
        </td>
        <td class="text-center-ar" style="width: 5%;">
          <label class="control-label">Oficialía</label>
          <p class="form-view"><?php echo remove_junk($act_rev['ofi_act']);?></p>
        </td>

        <?php foreach ($f_munic as $munic): ?>
          <td class="text-center-ar" style="width: 10%;">
          <label class="control-label text-center-ar">Municipio de Registro:</label>
          <p class="form-view"><?php echo remove_junk($munic['name']);?></p>
          </td>
        <?php endforeach; ?>
      </tr>
    </table>

    <table class="table">
      <tr><th class="text-center-ar" style="width: 30%;">Solicitud:</th></tr>
      <tr>
      <td align = "center">
        <p class="form-view"><?php if(empty(read_date($act_rev['a_det_req']))) echo 'Sin Observaciones'; else echo remove_junk($act_rev['a_det_req']);?></p>
      </td>
      </tr>
    </table>

    <table class="table">
      <tr><th class="text-center-ar" style="width: 30%;">Respuesta:</th></tr>
      <tr>
      <td align = "center">
        <p class="form-view"><?php if(empty(read_date($act_rev['a_det_sol_req']))) echo 'Sin Respuesta'; else echo remove_junk($act_rev['a_det_sol_req']);?></p>
      </td>
      </tr>
    </table>

    <?php if($act_rev['a_check_disable'] === '1'):?>
    <table class="table">
      <tr><th class="text-center-ar" style="width: 30%;">Cancelación de solicitud:</th></tr>
      <tr>
      </tr>
    </table>

    <table class="table">
      <td class="text-center-ar" style="width: 30%;">
      <label for="fech-sol" class="control-label">Cancelo:</label>
      <?php foreach ($see_usc as $usc): ?>
        <p class="form-view"><?php if (remove_junk(ucfirst($act_rev['a_us_disable'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($act_rev['a_us_disable'])) <> '0') echo remove_junk($usc['name'].' '.$usc['ap_pat']);?></p>
      <?php endforeach; ?>
      </td>
      <td align = "center">
      <label for="fech-sol" class="control-label">Motivo:</label>
      <p class="form-view"><?php if(empty(read_date($act_rev['a_req_disabled']))) echo 'Sin Comentarios'; else echo remove_junk($act_rev['a_req_disabled']);?></p>
      </td>
    </table>
    <?php endif;?>



    <table class="table">
      <tr><th class="text-center-ar" style="width: 30%;">Estado de Solicitud:</th></tr>
      <tr>
      </tr>
    </table>
    <table class="table">
      <td class="text-center-ar" style="width: 10%;">
        <label for="fech-sol" class="control-label">Estado:</label>
        <p class="form-view"><?php $sol_act = find_table_n_foreach('status_sol',$act_rev['a_solu_req']); ?><span class="label <?php echo remove_junk($sol_act['label_type']); ?>"><?php echo remove_junk($sol_act['name_tipo']); ?></span></p>
      </td>

      <td class="text-center-ar" style="width: 10%;">
        <label for="fech-sol" class="control-label">Atendido el:</label>
        <p class="form-view"><?php if(empty(read_date($act_rev['a_fech_atend']))) echo 'No Atendido'; else echo read_date($act_rev['a_fech_atend']);?></p>
      </td>

      <td class="text-center-ar" style="width: 10%;">
        <label for="fech-sol" class="control-label">Atendio:</label>
        <?php foreach ($see_users2 as $see_user2): ?>
          <p class="form-view"><?php if (remove_junk(ucfirst($act_rev['a_us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($act_rev['a_us_atend'])) <> '0') echo remove_junk($see_user2['name'].' '.$see_user2['ap_pat']);?></p>
        <?php endforeach; ?>
      </td>
    </table>

    <?php if($act_rev['a_solu_req'] === '4'): {?>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Archivo Escaneado</th></tr>
      <tr>

      <?php if(!$act_rev['file_name_i']): {?>
        <table class="table">
          <td class="text-center" style="width: 30%;">
            <p class="form-view">Sin archivo Anexo</p>
          </td>
        </table>
      <?php } else: {?>
      <td class="text-center">
        <a href="Ψ-view_attached_act?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver documento de Archivo</a>
      </td>
      <?php } endif; ?>
      </tr>
    </table>
  <?php } endif; ?>

</div></div></div>

<?php include_once('layouts/footer.php'); ?>
