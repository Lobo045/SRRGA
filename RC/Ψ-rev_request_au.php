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

<?php
$solu_rep  = remove_junk($db->escape($act_rev['solu_act']));
if($solu_rep === '1' || $solu_rep === '6'){
  if(isset($_POST['Ψ-rev_request_au'])){
  if(empty($errors)){
    if(!$act_rev['file_name_i']) {
      $session->msg('w',' No se ha anexado el archivo a esta solicitud.'); redirect('Ψ-rev_request_au?data='.$data_id, false);
      } 
    else{


    $act_revt     = encri_d_form('(Se envia a Archivo): '.decri_d_form(remove_junk($db->escape($act_rev['rep_act']))));;
    $act_cade     = '';
    $act_tip      = remove_junk($db->escape($act_rev['tip_act']));
    $a_nom        = remove_junk($db->escape($act_rev['nom_reg']));
    $a_appat      = remove_junk($db->escape($act_rev['apepat_reg']));
    $a_apmat      = remove_junk($db->escape($act_rev['apemat_reg']));
    $a_id         = remove_junk($db->escape($act_rev['id']));
    $dept_asi     = encri_d_form('13');
    $date         = make_date();

    $act_est  = '2';
    $query   = "UPDATE p_usupport SET";
    $query  .=" rep_act ='{$act_revt}',cad_act ='{$act_cade}',solu_act ='{$act_est}',solu_dept='1',dep_assign='{$dept_asi}',active='1',us_atend ='{$useradd}',fech_atend ='{$date}'";
    $query  .=" WHERE (id ='{$act_rev['id']}' and solu_act IN (1,6) and active = '1');";

    
    $result = $db->query($query);
      if($result && $db->affected_rows() === 1){$msgint = msg_int($id_decry,$act_revt,$useradd,$area,$date); $session->msg('s',"La Solicitud ha sido Actualizado. "); redirect('Ψ-request_au', false);} 
      else {$session->msg('d',' Lo siento, Actualización falló.'); redirect('Ψ-rev_request_au?data='.$data_id, false);}
    }
    } else{
     $session->msg("d", $errors);
     redirect('Ψ-rev_request_au.php?data='.$act_rev['id'], false);
 }
  }
}

if($solu_rep === '2'){
  if(isset($_POST['Ψ-rev_request_au'])){
    if(empty($errors)){
      $act_revt     = encri_d_form(remove_junk($db->escape($_POST['act-sol'])));
      $act_cade     = '';
      $a_id         = remove_junk($db->escape($act_rev['id']));
      $date         = make_date();

      $act_est  = '2';
      $query  = "INSERT INTO p_usupport_rep (";
      $query .=" id_sub,msg,first_mov,last_mov,us_add,fech_atend,us_are";
      $query .=") VALUES (";
      $query .=" '{$a_id}','{$act_revt}','{$date}','{$date}','{$useradd}','{$date}','{$area}'";
      $query .=")"; 

      $result = $db->query($query);
        if($result && $db->affected_rows() === 1){
          //$msgint = msg_int($id_decry,$act_revt,$useradd,$area,$date);
          $session->msg('s',"Mensaje enviado. "); redirect('Ψ-rev_request_au?data='.$data_id, false);} 
        else {$session->msg('d',' Lo siento, el mensaje no se ha enviado.'); redirect('Ψ-rev_request_au.php?id='.$data_id, false);}
    } 
      else{$session->msg("d", $errors); redirect('Ψ-rev_request_au?data='.$data_id, false);}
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
      <a class="btn btn-danger" href="Ψ-request_au"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div>
  <form method="post" action="Ψ-rev_request_au.php?data=<?php echo $data_id?>">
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
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Nombre de persona que peticiona:</label>
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['nom_reg']));?> <?php echo decri_d_form(remove_junk($act_rev['apepat_reg']));?> <?php echo decri_d_form(remove_junk($act_rev['apemat_reg']));?></p>
      </td>
    </table>

  <table class="table">
    <tr>
      <th class="text-center" style="width: 100%;">Información del Actas:</th></tr>
    </tr>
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

    <?php if($act_rev['solu_dept'] === '2'): {?>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Detalle de Solicitud</th></tr>
        <tr>
        <td class="text-center">
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['det_sol_act']));?></p>
        </td>
        </tr>
      </table>
    <?php } endif; ?>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Archivo Escaneado</th></tr>
      <tr>
      </tr>
    </table>

    <?php if($act_rev['solu_act'] === '2'): {?>
      <table class="table">
      <tr>
        <td class="text-center" style="width: 40%;"></td>
          <?php if(!$act_rev['file_name_i']): {?>
          <td class="text-center" style="width: 10%;"><p class="form-view">Sin Archivos</p></td>
          <?php } else: {?>
          <td class="text-center"><a href="Ψ-view_attached_au?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver documento Atención</a></td>
          <?php } endif; ?>

          <?php if(!$act_rev['file_name_a']): {?>
          <td class="text-center" style="width: 10%;"><p class="form-view">Sin Archivos</p></td>
          <?php } else: {?>
          <td class="text-center" style="width: 10%;"><a href="Ψ-view_attached_arch?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver documento de Archivo</a></td>
          <?php } endif; ?>
          <?php if(!$act_rev['file_name_b']): {?>
          <td class="text-center" style="width: 10%;"><p class="form-view">Sin Archivos</p></td>
          <?php } else: {?>
          <td class="text-center" style="width: 10%;"><a href="Ψ-view_attached_inf?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver documento de Informatica</a></td>
          <?php } endif; ?>
          <td class="text-center" style="width: 40%;"></td>
      </tr>
      </table>
    <?php } endif; ?>


    <?php if($solu_rep === '1' || $solu_rep === '6'): {?>
      <table class="table">
        <tr>
        <td class="text-center" style="width: 30%;"></td>
      <?php if(!$act_rev['file_name_i']): {?>
          <td class="text-center" style="width: 10%;"><a href="Ψ-doc_attached?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-open-file"></span>Agregar Archivo</a></td>
          <?php } else: {?>
          <td class="text-center" style="width: 10%;"><a href="Ψ-doc_attached?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-open-file"></span>Editar o ver Archivo</a></td>
      <?php } endif; ?>
      <td class="text-center" style="width: 30%;"></td>
        </tr>
      </table>
    <?php } endif; ?>

    <?php if($solu_rep === '1' || $solu_rep === '6'): {?>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Acciones</th></tr>
      <tr>
      </tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
        <a href=" Ψ-cancel_request_au?data=<?php echo $data_id;?>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Cancelar Peticion</a>
      </td>
    </table>
    <?php } endif; ?>

    <?php if($act_rev['solu_act'] === '1' || $act_rev['solu_act'] === '6'):?>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Detalle de Solicitud</th></tr>
        <tr>
        <td class="text-center">
        <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['rep_act']));?></p>
        </td>
        </tr>
      </table>
    <?php endif;?>


    <?php if($act_rev['solu_act'] === '1' || $act_rev['solu_act'] === '6'):?>  
      <table class="table">
        <td class="text-center">
        <div class="pull-right">
          <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <button type="submit" name="Ψ-rev_request_au" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Enviar</button>
        </div>
        </td>
      </table>
    <?php endif;?>

    <?php if($act_rev['solu_act'] === '2'): $msg_sub = Ψ_find_by_sub_id_2('p_usupport_rep',$act_rev['id']);?>
      <table class="table table-bordered table-striped" >
        <tr><th class="text-center" style="width: 30%;">Mensajes recibidos: (Vista ultimos 10 mensajes)</th></tr>
      </table>
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Mensaje:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Usuario:</th>
            <th class="text-center">Departamento:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($msg_sub as $msgs):?>
          <tr>
            <td class="text-center" style="width: 1%;"> <?php echo count_id();?></td>
            <td class="text-center" style="width: 40%;"> <?php echo decri_d_form(remove_junk($msgs['msg'])); ?></td>
            <td class="text-center" style="width: 15%;"> <?php echo read_date($msgs['first_mov']); ?></td>
            <td class="text-center" style="width: 15%;"><?php $user_act = find_table_n_foreach('users',$msgs['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
            <td class="text-center" style="width: 15%;"><?php $user_dept = find_table_n_foreach('user_area',$msgs['us_are']); ?><?php echo remove_junk($user_dept['area_name']); ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Mensaje:</th></tr>
        <tr>
        <td align = "center">
        <p><span id="counted"></span></p>
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="act-sol" placeholder="Escriba Mensaje" rows="3" cols="120" maxlength="300" autocomplete="off" required></textarea>
        </td>
        </tr>
      </table>
      <table class="table">
        <td class="text-center">
        <div class="pull-right">
          <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <button type="submit" name="Ψ-rev_request_au" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Enviar Mensaje</button>
        </div>
        </td>
      </table>
    <?php endif;?>

  </form>
</div></div>



<?php include_once('layouts/footer.php'); ?>
