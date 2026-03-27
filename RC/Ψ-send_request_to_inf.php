<?php
  $page_title = 'Atender Solicitud';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ψ-a-data.php');

  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);
  $data_page  = $_GET['page'];
  $page_decry = spec_cha_d($data_page);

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
  $us_03 = remove_junk(ucfirst($user['id']));
  $us_01 = remove_junk(ucfirst($user['id']));


  $all_uscap = find_us_oper('users');
    // Get a single random key
  $random_key = array_rand($all_uscap);
  // Use the key to get the value
  $random_value = $all_uscap[$random_key];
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
$solu_rep  = remove_junk($db->escape($act_rev['solu_act']));
if($solu_rep === '2'){
  if(isset($_POST['Ψ-send_request_to_inf'])){
  $req_fields = array('data-01');
  validate_fields($req_fields);
  if(empty($errors)){
    if(!$act_rev['file_name_a']) {
      $session->msg('w',' No se ha anexado el archivo a esta solicitud.'); redirect('Ψ-send_request_to_inf?data='.$data_id, false);
  } 
  else{
    $data_01 = encri_d_form(remove_junk($db->escape($_POST['data-01']))); // Cadena Correcta

    $data_20 = encri_d_form('(Se envia a Informatica): '.remove_junk($db->escape($_POST['data-20']))); //Observacion
    $date    = make_date();
    $d_assi  = encri_d_form("1");
    $query   = "UPDATE p_usupport SET";
    $query  .=" 
    i_active    = '1',
    cad_select  = '{$data_01}',
    i_reque_rep_arch = '{$data_20}',
    dep_assign  = '{$d_assi}',
    i_reque_fetch_arch ='{$date}',
    solu_dept_2 = '1'
    ";
    $query  .=" WHERE (id ='{$id_decry}' and solu_dept IN (2) and active = '1');";
    $result = $db->query($query);
    if($result && $db->affected_rows() === 1){
        $date    = make_date();
        $query1   = "UPDATE p_usupport SET";
        $query1  .=" us_assign ='{$random_value[0]}',assign_mov='{$date}',us_assign_mov='{$us_03}'";
        $query1  .=" WHERE (id ='{$id_decry}' and active = '1');";
        $result1  = $db->query($query1);
      if($result1 && $db->affected_rows() === 1){
      } else {
        $session->msg('d',' Lo siento, Actualización falló.');
        redirect('Ψ-assign_inf?data='.$data_id, false);
      }
      $msgint = msg_int($id_decry,$data_20,$useradd,$area,$date);
        redirect('mensaje?user_id='.$random_value[0].'&redirect=Ψ-request_arch&msj=1', false);
        // redirect('mensaje?user_id=1&redirect=Ψ-request_arch&msj=1', false);
      // $session->msg('s',"La Solicitud ha sido enviado. "); redirect('Ψ-request_arch', false);
      } 
    else {$session->msg('d',' Lo siento, Actualización falló.'); redirect('Ψ-send_request_to_inf?data='.$data_id, false);}
  }
} else{$session->msg("d", $errors); redirect('Ψ-send_request_to_inf?data='.$data_id, false);}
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
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Enviar:</span></strong>
    <div class="pull-right">
    <a class="btn btn-danger" href="Ψ-rev_request_arch?data=<?php echo $data_id;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div>
  <form method="post" action="Ψ-send_request_to_inf?data=<?php echo $data_id?>">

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
    <label class="control-label">Ingresado por:</label>
    <?php foreach ($see_users as $see_user): ?>
      <p class="form-view"><?php echo remove_junk($see_user['name']);?> <?php echo remove_junk($see_user['ap_pat']);?></p>
    <?php endforeach; ?>
  </td>
  <td class="text-center" style="width: 10%;">
    <label class="control-label text-center">Ingresado el Día:</label>
    <p class="form-view"><?php echo read_date($act_rev['first_mov']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="fech-sol" class="control-label">Atendio:</label>
    <?php foreach ($see_users2 as $see_user2): ?>
      <p class="form-view"><?php if (remove_junk(ucfirst($results['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($results['us_atend'])) <> '0') echo remove_junk($see_user2['name']);?></p>
    <?php endforeach; ?>
  </td>
  <td class="text-center" style="width: 10%;">
    <label class="control-label text-center">Atendido el Dia:</label>
    <p class="form-view"><?php if (empty(ucfirst($act_rev['us_atend']))) echo 'No Atendido'; elseif(remove_junk(ucfirst($act_rev['us_atend'])) <> '0') echo read_date($act_rev['fech_atend']);?></p>
  </td>
</table>

 <table class="table">
  <td class="text-center" style="width: 20%;">
    <label class="control-label">Nombre de persona que peticiona:</label>
    <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['nom_reg']));?> <?php echo decri_d_form(remove_junk($act_rev['apepat_reg']));?> <?php echo decri_d_form(remove_junk($act_rev['apemat_reg']));?></p>
  </td>
</table>

<?php if($solu_rep === '2'): {?>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Archivo Escaneado</th></tr>
      <tr>

    <?php if(!$act_rev['file_name_a']): {?>
      <td class="text-center">
        <a href="Ψ-doc_attached_arch?data=<?php echo $data_id;?>&page=<?php echo spec_cha_e('Ψ-send_request_to_inf');?>" type="submit" name="submitsol" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-open-file"></span>Agregar Archivo</a>
      </td>
      <?php } else: {?>
      <td class="text-center">
        <a href="Ψ-doc_attached_arch?data=<?php echo $data_id;?>&page=<?php echo spec_cha_e('Ψ-send_request_to_inf');?>" type="submit" name="submitsol" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-open-file"></span>Editar o ver Archivo</a>
      </td>
      <?php } endif; ?>

      </tr>
    </table>
<?php } endif; ?>

<table class="table">
  <tr><th class="text-center" style="width: 30%;">Seleccionar la Cadena que debe prevalecer</th></tr>
</table>

<table class="table">
  <tr>
    <?php if($act_rev['cad_select'] === '0' || IS_NULL($act_rev['cad_select'])):?>
      <fieldset>
      <td class="text-center" style="width: 20%;"><p class="form-view" style="font-size:25px;"><input type="radio" value="1" id="cad_01" name="data-01"/><label>Cadena 1: (<?php echo decri_d_form(remove_junk($act_rev['cad_01']));?>)</label></p></td>
      <td class="text-center" style="width: 20%;"><p class="form-view" style="font-size:25px;"><input type="radio" value="2" id="cad_02" name="data-01"/><label>Cadena 2: (<?php echo decri_d_form(remove_junk($act_rev['cad_02']));?>)</label></p></td>
      </fieldset>
    <?php elseif(decri_d_form($act_rev['cad_select']) === '1'):?>
      <fieldset>
      <td class="text-center" style="width: 20%;"><p class="form-view" style="font-size:25px;"><input type="radio" value="1" id="cad_01" name="data-01" checked/><label>Cadena 1: (<?php echo decri_d_form(remove_junk($act_rev['cad_01']));?>)</label></p></td>
      <td class="text-center" style="width: 20%;"><p class="form-view" style="font-size:25px;"><input type="radio" value="2" id="cad_02" name="data-01"/><label>Cadena 2: (<?php echo decri_d_form(remove_junk($act_rev['cad_02']));?>)</label></p></td>
      </fieldset>
    <?php elseif(decri_d_form($act_rev['cad_select']) === '2'):?>
      <fieldset>
      <td class="text-center" style="width: 20%;"><p class="form-view" style="font-size:25px;"><input type="radio" value="1" id="cad_01" name="data-01"/><label>Cadena 1: (<?php echo decri_d_form(remove_junk($act_rev['cad_01']));?>)</label></p></td>
      <td class="text-center" style="width: 20%;"><p class="form-view" style="font-size:25px;"><input type="radio" value="2" id="cad_02" name="data-01" checked/><label>Cadena 2: (<?php echo decri_d_form(remove_junk($act_rev['cad_02']));?>)</label></p></td>
      </fieldset>
    <?php endif;?>
</table>

 <table class="table">
  <td>
    <table class="table">
      <tr>
        <th class="text-center" style="width: 100%;">Acta 01:</th></tr>
      </tr>
    </table>
    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Cadena 01:</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['cad_01']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Nombre:</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_nom_1']));?> <?php echo decri_d_form(remove_junk($act_rev['i_appp_1']));?> <?php echo decri_d_form(remove_junk($act_rev['i_appm_1']));?></p>
      </td>
    </table>
    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Acto Registral:</label>
        <p class="form-view"> <?php $type_act = find_table_n_foreach('tip_act',decri_d_form($act_rev['i_acr_1'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></p>
      </td>
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Numero de Acta:</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_na_1']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Numero de Libro:</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_boo_1']));?></p>
      </td>
    </table>
    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Fecha de Registro:</label>
        <p class="form-view"><?php echo read_dateofftime(decri_d_form(remove_junk($act_rev['i_fr_1'])));?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Numero Oficialia:</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_ofi_1']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
        <?php $d_munic = decri_d_form(remove_junk($act_rev['i_mun_1'])); $f_munic = find_tabla_id('municipality',$d_munic); foreach ($f_munic as $munic): ?>
        <label class="control-label">Municipio de Registro:</label>
        <p class="form-view"><?php echo remove_junk($munic['name']);?></p>
        <?php endforeach; ?>
      </td>
    </table>
  </td>
  <td>
    <table class="table">
      <tr>
        <th class="text-center" style="width: 100%;">Acta 02:</th></tr>
      </tr>
    </table>
    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Cadena 02:</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['cad_02']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Nombre:</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_nom_2']));?> <?php echo decri_d_form(remove_junk($act_rev['i_appp_2']));?> <?php echo decri_d_form(remove_junk($act_rev['i_appm_2']));?></p>
      </td>
    </table>
    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Acto Registral:</label>
        <p class="form-view"> <?php $type_act = find_table_n_foreach('tip_act',decri_d_form($act_rev['i_acr_2'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></p>
      </td>
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Numero de Acta:</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_na_2']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Numero de Libro:</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_boo_2']));?></p>
      </td>
    </table>
    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Fecha de Registro:</label>
        <p class="form-view"><?php echo read_dateofftime(decri_d_form(remove_junk($act_rev['i_fr_2'])));?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Numero Oficialia:</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_ofi_2']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
        <?php $d_munic = decri_d_form(remove_junk($act_rev['i_mun_2'])); $f_munic = find_tabla_id('municipality',$d_munic); foreach ($f_munic as $munic): ?>
        <label class="control-label">Municipio de Registro:</label>
        <p class="form-view"><?php echo remove_junk($munic['name']);?></p>
        <?php endforeach; ?>
      </td>
    </table>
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

    <?php if($act_rev['solu_dept'] === '2'):?>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Observaciónes:</th></tr>
        <tr>
        <td align = "center">
        <p><span id="counted"></span></p>
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-20" placeholder="Observaciónes" rows="3" cols="120" maxlength="300" autocomplete="off" required></textarea>
        </td>
        </tr>
      </table>
      <table class="table">
        <td class="text-center">
        <div class="pull-right">
          <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <button type="submit" name="Ψ-send_request_to_inf" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Enviar</button>
        </div>
        </td>
      </table>
    <?php endif;?>
  
  </form>
</div></div>



<?php include_once('layouts/footer.php'); ?>
