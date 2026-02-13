<?php
  $page_title = 'Atender Solicitud';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ψ-a-data.php');

  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);

  page_require_level(9);
  $user       = current_user();
  $act_rev    = find_by_idact('p_usupport',$id_decry);
  $all_tact   = find_allactive('tip_act');
  $all_munact = find_allactive('municipality');
  $all_oact   = find_allactive('tip_enc');
  $all_eact   = find_allactive('status_sol');
  $all_pact   = find_allactive('priority');
  $all_user   = find_allactive('users');
  $usname     = remove_junk(ucfirst($act_rev['us_add']));
  $see_users  = find_nameuser($usname);
  $usname2    = remove_junk(ucfirst($act_rev['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3    = remove_junk(ucfirst($act_rev['us_mod']));
  $see_users3 = find_nameuser($usname3);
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
$solu_rep  = remove_junk($db->escape($act_rev['solu_dept_2']));
if($solu_rep === '1' || $solu_rep === '2'){
  if(isset($_POST['Ψ-cancel_request_inf'])){
  $req_fields = array('act-sol');
  validate_fields($req_fields);

  if(empty($errors)){
    $act_revt     = encri_d_form('(No Solucionado): '.remove_junk($db->escape($_POST['act-sol'])));
    $act_cade     = '';
    $act_tip      = remove_junk($db->escape($act_rev['tip_act']));
    $a_nom        = remove_junk($db->escape($act_rev['nom_reg']));
    $a_appat      = remove_junk($db->escape($act_rev['apepat_reg']));
    $a_apmat      = remove_junk($db->escape($act_rev['apemat_reg']));
    $a_id         = remove_junk($db->escape($act_rev['id']));
    $date         = make_date();
    $act_est  = '4';
    $query   = "UPDATE p_usupport SET";
    $query  .=" solu_rep_dept_2 ='{$act_revt}',solu_act='9',solu_dept='9',solu_dept_2='9',solu_us_dep_2 ='{$useradd}',solu_us='{$useradd}',us_atend ='{$useradd}',fech_atend='{$date}',solu_fetch='{$date}'";
    $query  .=" WHERE (id ='{$act_rev['id']}' and solu_dept_2 IN (1,2) and active = '1');";
    $result = $db->query($query);
      if($result && $db->affected_rows() === 1){
        $msgint = msg_int($id_decry,$act_revt,$useradd,$area,$date); $session->msg('s',"La Solicitud ha sido Actualizado. "); redirect('Ψ-request_inf', false);} 
      else {$session->msg('d',' Lo siento, Actualización falló.'); redirect('Ψ-cancel_request_inf?data='.$data_id, false);}
    
    } else{
     $session->msg("d", $errors);
     redirect('Ψ-cancel_request_inf.php?data='.$act_rev['id'], false);
 }
  }
}

?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Cancelar Peticion:</span></strong>
    <div class="pull-right">
      <a class="btn btn-danger" href="Ψ-rev_request_inf?data=<?php echo $data_id;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div>
  <form method="post" action="Ψ-cancel_request_inf.php?data=<?php echo $data_id?>">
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
        <td class="text-center" style="width: 15%;">
        <label class="control-label text-center">Prioridad:</label>
        <p class="form-view"><?php echo remove_junk($prio['prio_name']);?></p>
        </td>
      <?php endforeach; ?>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label class="control-label">No. Solicitud:</label>
        <p class="form-view"><?php echo remove_junk($act_rev['id']);?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="fech-reg" class="control-label">Ingresado:</label>
        <p class="form-view"><?php echo read_date($act_rev['first_mov']);?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Ingresado por:</label>
        <?php foreach ($see_users as $see_user): ?>
        <p class="form-view"><?php echo remove_junk($see_user['name']);?></p>
        <?php endforeach; ?>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Editado por:</label>
        <?php foreach ($see_users3 as $see_user3): ?>
        <p class="form-view"><?php if (remove_junk(ucfirst($act_rev['us_mod'])) === '0') echo 'Sin Editar'; elseif(remove_junk(ucfirst($act_rev['us_mod'])) <> '0')  echo remove_junk($see_user3['name']);?></p>
        <?php endforeach; ?>
      </td>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 100%;">Detalle de Acta</th></tr>
    </table>

    <table class="table">
      <?php if($act_rev['tip_act'] === '1' || $act_rev['tip_act'] === '5' || $act_rev['tip_act'] === '6'):?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label class="control-label">Nombre de registrado</label>
          <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['nom_reg']));?> <?php echo decri_d_form(remove_junk($act_rev['apepat_reg']));?> <?php echo decri_d_form(remove_junk($act_rev['apemat_reg']));?></p>
        </td>
        
        <td class="text-center" style="width: 10%;">
          <label class="control-label">Fecha de Nacimiento</label>
          <p class="form-view"><?php echo read_dateofftime($act_rev['fechnac_reg']);?></p>
        </td>
      </tr>

      <?php elseif($act_rev['tip_act'] === '2'):?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label class="control-label">Nombre del Difunto</label>
          <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['nom_reg']));?> <?php echo decri_d_form(remove_junk($act_rev['apepat_reg']));?> <?php echo decri_d_form(remove_junk($act_rev['apemat_reg']));?></p>
        </td>
      </tr>
      <?php elseif($act_rev['tip_act'] === '3' || $act_rev['tip_act'] === '4'): ?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Nombre de Conyugue 1</label>
            <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['nom_reg']));?> <?php echo decri_d_form(remove_junk($act_rev['apepat_reg']));?> <?php echo decri_d_form(remove_junk($act_rev['apemat_reg']));?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Nombre de Conyugue 2</label>
            <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['nom_reg2']));?> <?php echo decri_d_form(remove_junk($act_rev['apepat_reg2']));?> <?php echo decri_d_form(remove_junk($act_rev['apemat_reg2']));?></p>
          </td>
        </tr>
      <?php endif;?>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 5%;">
          <label  class="control-label">No Acta</label>
          <p class="form-view"><?php echo remove_junk($act_rev['no_act']);?></p>
        </td>
        <td class="text-center" style="width: 5%;">
          <label  class="control-label">Libro:</label>
          <p class="form-view"><?php echo remove_junk($act_rev['lib_act']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label  class="control-label">Fecha de Registro</label>
          <p class="form-view"><?php echo read_dateofftime($act_rev['fechreg_act']);?></p>
        </td>

        <td class="text-center" style="width: 5%;">
          <label class="control-label">Año de Registro</label>
          <p class="form-view"><?php echo remove_junk($act_rev['anreg_act']);?></p>
        </td>
        <td class="text-center" style="width: 5%;">
          <label class="control-label">Oficialía</label>
          <p class="form-view"><?php echo remove_junk($act_rev['ofi_act']);?></p>
        </td>

        <?php foreach ($f_munic as $munic): ?>
          <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Municipio de Registro:</label>
          <p class="form-view"><?php echo remove_junk($munic['name']);?></p>
          </td>
        <?php endforeach; ?>
      </tr>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
        <label class="control-label text-center">Cadena 1</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['cad_01']));?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label text-center">Cadena 2:</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['cad_02']));?></p>
      </td>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Detalle de Solicitud</th></tr>
      <tr>
      <td class="text-center">
      <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['rep_act']));?></p>
      </td>
      </tr>
    </table>

    <?php if($solu_rep === '2'): {?>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Archivo Escaneado</th></tr>
      <tr>


    <?php if(!$act_rev['file_name_b']): {?>
      <td class="text-center">
        <a href="Ψ-doc_attached_inf?data=<?php echo $data_id;?>&page=<?php echo spec_cha_e('Ψ-cancel_request_inf');?>" type="submit" name="submitsol" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-open-file"></span>Agregar Archivo (Opcional)</a>
      </td>
      <?php } else: {?>
      <td class="text-center">
        <a href="Ψ-doc_attached_inf?data=<?php echo $data_id;?>&page=<?php echo spec_cha_e('Ψ-cancel_request_inf');?>" type="submit" name="submitsol" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-open-file"></span>Editar o ver Archivo</a>
      </td>
      <?php } endif; ?>

      </tr>
    </table>
    <?php } endif; ?>


    <?php if($act_rev['solu_dept_2'] === '1' || $act_rev['solu_dept_2'] === '2'):?>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Respuesta:</th></tr>
        <tr>
        <td align = "center">
        <p><span id="counted"></span></p>
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="act-sol" placeholder="Escriba el Motivo" rows="3" cols="120" maxlength="300" autocomplete="off" required></textarea>
        </td>
        </tr>
      </table>
      <table class="table">
        <td class="text-center">
        <div class="pull-right">
          <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <button type="submit" name="Ψ-cancel_request_inf" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Rechazar</button>
        </div>
        </td>
      </table>
    <?php endif;?>
  
  </form>
</div></div>



<?php include_once('layouts/footer.php'); ?>
