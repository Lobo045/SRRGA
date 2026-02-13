<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Revisar Soporte';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $sup_view = find_by_idact('support_process',(int)$_GET['id']);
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
  $all_user = find_allOrdus('users');
  if(!$sup_view){
    $session->msg("d","No Se Encuentra la Solicitud.");
    redirect('support.php');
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
 if(isset($_POST['edit_support_assign'])){
   $req_fields = array();
   validate_fields($req_fields);
   if(empty($errors)){
    $date    = make_date();
    $query  = "UPDATE support_process SET";
    $query .=" last_mov='{$date}',prio_sup='2',solu_sup='2',us_assign='{$useradd}'";
    $query  .=" WHERE (id ='{$sup_view['id']}' and solu_sup IN (1,2,3,6,7) and us_assign='0' and active = '1');";
    $result = $db->query($query);
    if($result && $db->affected_rows() === 1){
      //$berry2 = log_edit($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
      $session->msg('s',"Solicitud Asignada, revise 'En Proceso'. ");
      redirect('support.php', false);
    } else {
      $session->msg('d',' Lo siento, Ya fue Asignada.');
      redirect('support.php', false);
    }
} else{
$session->msg("d", $errors);
redirect('support.php', false);
}
}
?>


<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
  <?php echo display_msg($msg); ?>
  </div>
</div>

  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-heading">
  <table style="border-collapse: collapse; width: 100%; display:block;">
  <td>
  <strong>
  <img class="img-tittle" src=".\libs\css\img\B\note.png">
  <span>Desea Asignaser este Soporte?</span>
  </strong>
  </td>
  <td style="width: 5%;">
  </td>
  </table>
</div>

<form method="post" action="edit_support_assign?id=<?php echo (int)$sup_view['id'] ?>" class="clearfix" >
<table class="table">
<tr><th class="text-center">Datos del Soporte:</th></tr>
</table>

<table class="table">
<td class="text-center" style="width: 20%;">
<label class="control-label">Solicitud:</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Numero de Solicitud" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_view['id']);?>" required>
</td>

<td class="text-center" style="width: 15%;">
<label for="sup-ori" class="control-label text-center">Origen:</label>
<select class="form-control text-center" name="sup-ori" readonly="readonly" disabled required>
<option value="">Origen</option>
<?php  foreach ($all_oact as $oact): ?>
<option  value="<?php echo (int)$oact['id']; ?>" <?php if($sup_view['tip_sup'] === $oact['id']): echo "Selected"; endif; ?> >
<?php echo $oact['name_tip'] ?></option>
<?php endforeach; ?>
</select>
</td>

<?php foreach ($see_userssoli as $ussoli): ?>
<td class="text-center" style="width: 20%;">
<label class="control-label">Solicitado por:</label>
        <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Solicitante" maxlength="40" autocomplete="off" value="<?php echo remove_junk($ussoli['name']);?> <?php echo remove_junk($ussoli['ap_pat']);?> <?php echo remove_junk($ussoli['ap_mat']);?>" required>
</td>
<?php endforeach; ?>

</tr>
</table>


<table class="table">

  <td class="text-center" style="width: 20%;">
    <label for="sup-pla" class="control-label text-center">Ubicacion:</label>
    <select class="form-control text-center" name="sup-pla" readonly="readonly" disabled>
    <option value="">No hay Ubicacion</option>
    <?php  foreach ($all_place as $apla): // Prueba?>
    <option value="<?php echo (int)$apla['id'];?>" <?php if($sup_view['pla_sub'] === $apla['id']): echo "selected"; endif; ?>>
    <?php echo $apla['place'] ?></option>
    <?php endforeach; ?>
    </select>
  </td>


  <td class="text-center" style="width: 20%;">
  <label  class="control-label text-center">Municipio</label>
  <select type="number" class="form-control text-center" name="sup-mun" readonly="readonly" disabled placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
   <option value="">Seleccionar Municipio</option>
   <?php  foreach ($all_munact as $munact): ?>
   <option value="<?php echo (int)$munact['id']; ?>" <?php if($sup_view['mun_sup'] === $munact['id']): echo "selected"; endif; ?> >
   <?php echo $munact['name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  <td class="text-center" style="width: 10%;">
  <label  class="control-label text-center">No. Oficialia</label>
  <input  type="text" class="form-control text-center" name="sup-ofi" readonly="readonly" disabled placeholder="Seleccionar Oficialía" max="3000" autocomplete="off" value="<?php echo remove_junk($sup_view['ofi_sup']);?>" required>
  </td>

  <td class="text-center" style="width: 15%;">
              <label for="fech-sol" class="control-label text-center">Solicitud Ingresada el:</label>
              <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($sup_view['first_mov']);?>">
            </td>
</tr>
</table>

<?php $pla_rev = find_by_place($sup_view['ofi_sup'],$sup_view['mun_sup']); ?>

<table class="table">
<tr><th class="text-center">Datos de Contacto:</th></tr>
</table>
<table class="table">
<td class="text-center" style="width: 10%;">
<label class="control-label">Contacto 1:</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Sin Contacto" maxlength="40" autocomplete="off" value="<?php echo remove_junk($pla_rev['pla_tel_conta']);?>" required>
</td>

<td class="text-center" style="width: 10%;">
<label class="control-label">Numero Telefonico:</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Sin Numero Local" maxlength="40" autocomplete="off" value="<?php echo remove_junk($pla_rev['pla_tel']);?>" required>
</td>

<td class="text-center" style="width: 10%;">
<label class="control-label">Contacto 2:</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Sin Contacto" maxlength="40" autocomplete="off" value="<?php echo remove_junk($pla_rev['pla_cel_conta']);?>" required>
</td>

<td class="text-center" style="width: 10%;">
<label class="control-label">Numero Celular:</label>
        <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Tel Celular" maxlength="40" autocomplete="off" value="<?php echo remove_junk($pla_rev['pla_cel']);?>" required>
</td>

<td class="text-center" style="width: 10%;">
<label class="control-label">Oficial:</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Sin Contacto" maxlength="40" autocomplete="off" value="<?php echo remove_junk($pla_rev['pla_cel_conta_2']);?>" required>
</td>

<td class="text-center" style="width: 10%;">
<label class="control-label">Numero Celular:</label>
        <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Tel Celular" maxlength="40" autocomplete="off" value="<?php echo remove_junk($pla_rev['pla_cel_2']);?>" required>
</td>

</tr>
</table>

<?php $ip_rev = find_by_ip($sup_view['ofi_sup'],$sup_view['mun_sup']); ?>

<table class="table">
<td class="text-center" style="width: 20%;">
<?php  foreach ($find_mail_one as $mai): ?>
<label class="control-label">Correo Oficialia:</label>
        <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Correo" maxlength="40" autocomplete="off" value="<?php echo remove_junk($mai['pla_mail']);?>" required>
<?php endforeach; ?>
</td>
<td class="text-center" style="width: 10%;">
<label class="control-label">Ip Modem Lugar:</label>
        <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin IP" maxlength="40" autocomplete="off" value="<?php echo remove_junk($ip_rev['ip_ide']);?>" required>
</td>
<td class="text-center" style="width: 20%;">
<?php  foreach ($find_mail_one as $mai): ?>
<label class="control-label">Correo Titular:</label>
        <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Correo" maxlength="40" autocomplete="off" value="<?php echo remove_junk($mai['pla_mailofi']);?>" required>
<?php endforeach; ?>
</td>
</tr>
</table>

<table class="table">
<tr><th class="text-center" style="width: 30%;">Detalle de Soporte:</th></tr>
<tr>
<td align = "center">
<textarea name="sup-det" readonly="readonly" disabled placeholder="Escriba el Detalle de la Solicitud" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_view['rep_sup']);?></textarea>
</td>
</tr>
</table>



<Table>
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
    <button class="btn btn-danger" onclick="window.history.go(-1); return false;"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
  </td>

  <td class="text-center" style="width: 5%;">
    <button type="submit" name="edit_support_assign" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-random"></span>Asignar</button>
  </td>
</tr>
</Table>

          </form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
