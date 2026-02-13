<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Revisar Soporte';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $sup_edit = find_by_idact('support_process',(int)$_GET['id']);
  $all_categories = find_all('categories');
  $all_place = find_all_place_active('places');
  $all_tact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $usermod = $_SESSION["user_id"];
  $all_oact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $all_ussup = find_allactivesuport('users');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $all_pact = find_allactive('priority');
  $all_tact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $all_oact = find_allactive('tip_sup');
  $all_eact = find_allactive('status_sol');
  $all_user = find_user_habi('users');
  if(!$sup_edit){
    $session->msg("d","No Se Encuentra la Solicitud.");
    redirect('solicitudpen.php');
  }
?>

<?php
  $pla_sup    = remove_junk($db->escape($_POST['sup-pla']));
  $pla_sub = place_inf($pla_sup);
?>

<?php foreach ($pla_sub as $plasub):?>
  <?php 
    $data_ofi = remove_junk($plasub['pla_ofi']);
    $data_mun = remove_junk($plasub['pla_mun_id']);
  ?>
<?php endforeach; ?>

<?php
 if(isset($_POST['edit_support'])){
   $req_fields = array('sup-det','sup-ori');
   validate_fields($req_fields);
   if(empty($errors)){
    $a_ofi =  $data_ofi;
    $a_mun =  $data_mun;
    $a_cur     = remove_junk($db->escape($_POST['sup-cur']));
    $p_det     = remove_junk($db->escape($_POST['sup-det']));
    $a_ori     = remove_junk($db->escape($_POST['sup-ori']));
    $a_id      = remove_junk($db->escape($sup_edit['id']));

    if($uaenc === '1'):
      {
         $usasign  = remove_junk($db->escape($_POST['us-assign']));
         $ussoli  = remove_junk($db->escape($_POST['us-solicit']));
      } 
    elseif($uaenc === '4'):
      {
        $usasign = $useradd;
        $ussoli  = remove_junk($db->escape($_POST['us-solicit']));
      } 
    elseif ($uaenc === '5'):
      {
        $usasign  = remove_junk($db->escape($_POST['us-assign']));
        $ussoli  = remove_junk($db->escape($_POST['us-solicit']));
      }
    elseif ($uaenc === '6'):
      {
        $usasign  = remove_junk($db->escape($_POST['us-assign']));
        $ussoli  = remove_junk($db->escape($_POST['us-solicit']));
      }
    endif;

    $date    = make_date();
    $query  = "UPDATE support_process SET";
    $query .=" pla_sub ='{$pla_sup}',ofi_sup='{$a_ofi}',mun_sup='{$a_mun}',rep_sup='{$p_det}',us_mod='{$useradd}',last_mov='{$date}',urank='{$urank}',us_are='{$area}',tip_sup='{$a_ori}',prio_sup='2',solu_sup='6',us_assign='$usasign',us_soli='$ussoli'";
    $query  .=" WHERE (id ='{$sup_edit['id']}' and solu_sup IN (1,2,3,6,7) and active = '1');";
    $result = $db->query($query);
    if($result && $db->affected_rows() === 1){
      //$berry2 = log_edit($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
      $session->msg('s',"El Registro se Actualizo. ");
      redirect('support.php', false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('support.php', false);
    }
} else{
$session->msg("d", $errors);
redirect('edit_support.php?id='.$sup_edit['id'], false);
}
}
?>




<?php include_once('layouts/header.php'); ?>




<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>



  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-th"></span><span>Solicitud</span></strong>
  </div>

<form method="post" action="edit_support.php?id=<?php echo (int)$sup_edit['id'] ?>" class="clearfix" >

<table class="table">
  <td class="text-center" style="width: 10%;">
  <label class="control-label">Numero de Solicitud:</label>
  <p class="form-view"><?php echo remove_junk($sup_edit['id']);?></p>
</td>

<td class="text-center" style="width: 20%;">
  <label for="sup-ori" class="control-label">Seleccionar Origen:</label>
  <select class="form-control" name="sup-ori" required>
  <option value="">Origen</option>
  <?php  foreach ($all_oact as $oact): ?>
  <option  value="<?php echo (int)$oact['id']; ?>" <?php if($sup_edit['tip_sup'] === $oact['id']): echo "Selected"; endif; ?> >
  <?php echo $oact['name_tip'] ?></option>
  <?php endforeach; ?>
  </select>
</td>

<td class="text-center" style="width: 20%;">
  <label for="sup-pla" class="control-label">Ubicación:</label>
  <select class="form-control" name="sup-pla" title="Ubicacion que muestra el encargado del area, el sistema toma en cuenta la ubicacion en este campo." data-toggle="tooltip" required>
  <option value="">Ubicacion</option>
  <?php  foreach ($all_place as $apla):
    $con_us = consult_user($apla['pla_resp']);?>
  <option value="<?php echo (int)$apla['id'];?>" <?php if($sup_edit['pla_sub'] === $apla['id']): echo "selected"; endif; ?>>
  <?php echo $apla['place'] ?> -  Encargado: (<?php echo remove_junk($con_us['name']); ?> <?php echo remove_junk($con_us['ap_pat']); ?> <?php echo remove_junk($con_us['ap_mat']); ?>)</option>
  <?php endforeach; ?>
  </select>
</td>

</tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 20%;">
      <label for="Usuario">Solicitante:</label>
      <select class="form-control" name="us-solicit" required>
      <option value="">Seleccionar Solicitante:</option>
      <option value="0">No asignado</option>
      <?php  foreach ($all_user as $use): 
      $con_us = consult_user($use['id']);
      $pla_cons  = consult_place($con_us['pla_us']);
      $are_cons  = consult_area($con_us['user_dept']);?>
      <option value="<?php echo (int)$use['id']; ?>" <?php if($sup_edit['us_soli'] === $use['id']): echo "selected"; endif; ?> >
      <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']); ?> (<?php echo $are_cons['area_name'] ?>)</option>
      <?php endforeach; ?>
      </select>
    </td>

    <?php if($uaenc === '1'): //Nivel Administrador?>
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Re-Asignar Soporte:</label>
        <select class="form-control" name="us-assign" required>
        <option value="">Seleccionar Usuario</option>
        <option value="0">Sin Asignar (General)</option>
        <?php  foreach ($all_ussup as $sup): ?>
        <option  value="<?php echo (int)$sup['id']; ?>" <?php if($sup_edit['us_assign'] === $sup['id']): echo "selected"; endif; ?>>
        <?php echo $sup['name'] ?> <?php echo $sup['ap_pat'] ?> <?php echo remove_junk($sup['ap_mat']); ?></option>
        <?php endforeach; ?>
        </select>
      </td>
    <?php endif;?>

    <?php if($uaenc === '5'): //Nivel Operador?>
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Re-Asignar Soporte:</label>
        <select class="form-control" name="us-assign" required>
        <option value="">Seleccionar Usuario</option>
        <?php  foreach ($all_ussup as $sup): ?>
        <option  value="<?php echo (int)$sup['id']; ?>" <?php if($sup_edit['us_assign'] === $sup['id']): echo "selected"; endif; ?>>
        <?php echo $sup['name'] ?> <?php echo $sup['ap_pat'] ?> <?php echo remove_junk($sup['ap_mat']); ?></option>
        <?php endforeach; ?>
        </select>
      </td>
    <?php endif;?>

    <?php if($uaenc === '6'): //Nivel Supervisor?>
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Re-Asignar Soporte:</label>
        <option value="0">Sin Asignar (General)</option>
        <select class="form-control" name="us-assign" required>
        <option value="">Seleccionar Usuario</option>
        <?php  foreach ($all_ussup as $sup): ?>
        <option  value="<?php echo (int)$sup['id']; ?>" <?php if($sup_edit['us_assign'] === $sup['id']): echo "selected"; endif; ?>>
        <?php echo $sup['name'] ?> <?php echo $sup['ap_pat'] ?> <?php echo remove_junk($sup['ap_mat']); ?></option>
        <?php endforeach; ?>
        </select>
      </td>
    <?php endif;?>
  </tr>
</table>

<table class="table">
<tr><th class="text-center" style="width: 30%;">Detalle de Soporte:</th></tr>
<tr>
<td align = "center">
<textarea name="sup-det" placeholder="Escriba el Detalle de la Solicitud" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_edit['rep_sup']);?></textarea>
</td>
</tr>
</table>

<Table>
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
    <button class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</button>
  </td>

  <td class="text-center" style="width: 5%;">
    <button type="submit" name="edit_support" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-edit"></span>Editar</button>
  </td>
</tr>
</Table>

          </form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
