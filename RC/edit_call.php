<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Revisar Llamadas';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $call_edit = find_by_idact('call_process',(int)$_GET['id']);
  $all_categories = find_all('categories');
  $all_tact = find_allactive('tip_call');
  $all_munact = find_allactive('municipality');
  $usermod = $_SESSION["user_id"];
  $all_oact = find_allactive('tip_call');
  $all_munact = find_allactive('municipality');
  $usname = remove_junk(ucfirst($call_edit['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($call_edit['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3 = remove_junk(ucfirst($call_edit['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $all_pact = find_allactive('priority');
  $all_tact = find_allactive('tip_call');
  $all_munact = find_allactive('municipality');
  $all_oact = find_allactive('tip_call');
  $all_eact = find_allactive('status_sol');
  if(!$call_edit){
    $session->msg("d","No Se Encuentra la Solicitud.");
    redirect('solicitudpen.php');
  }

?>
<?php
 if(isset($_POST['edit_callport'])){
   $req_fields = array('sup-ofi','sup-det','sup-ori','sup-mun','sup-sol' );
   validate_fields($req_fields);
   if(empty($errors)){
    $a_ofi            = remove_junk($db->escape($_POST['sup-ofi']));
    $a_mun            = remove_junk($db->escape($_POST['sup-mun']));
    $a_cur            = remove_junk($db->escape($_POST['sup-cur']));
    $p_det            = remove_junk($db->escape($_POST['sup-det']));
    $a_ori            = remove_junk($db->escape($_POST['sup-ori']));
    $a_id             = remove_junk($db->escape($call_edit['id']));
    $call_sup_edit    = remove_junk($db->escape($_POST['sup-sol']));
    $date    = make_date();
    $query  = "UPDATE call_process SET";
    $query .=" det_sol_call ='{$call_sup_edit}',ofi_call='{$a_ofi}',mun_call='{$a_mun}',rep_call='{$p_det}',us_mod='{$useradd}',last_mov='{$date}',urank='{$urank}',us_are='{$area}',tip_call='{$a_ori}',prio_call='2',solu_call='4'";
    $query  .=" WHERE (id ='{$call_edit['id']}' and solu_call IN (1,2,3,4,6,7) and active = '1');";
    $result = $db->query($query);
    if($result && $db->affected_rows() === 1){
      //$berry2 = log_edit($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
      $session->msg('s',"El Registro se Actualizo. ");
      redirect('call.php', false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('call.php', false);
    }
} else{
$session->msg("d", $errors);
redirect('edit_call.php?id='.$call_edit['id'], false);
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
            <span>Solicitud</span>
            </strong>
            </td>
            <td style="width: 5%;">
         </td>

      </table>
</div>

<form method="post" action="edit_call?id=<?php echo (int)$call_edit['id'] ?>" class="clearfix" >

<table class="table table-bordered" style="border-collapse: collapse; width: 100%; display:block;">
<td class="text-center" style="width: 10%;">
<label class="control-label">Numero de Solicitud:</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" placeholder="Numero de Solicitud" maxlength="40" autocomplete="off" value="<?php echo remove_junk($call_edit['id']);?>" required>
</td>

<td class="text-center" style="width: 20%;">
<label for="sup-ori" class="control-label">Seleccionar Origen:</label>
<select class="form-control" name="sup-ori" required>
<option value="">Origen</option>
<?php  foreach ($all_oact as $oact): ?>
<option  value="<?php echo (int)$oact['id']; ?>" <?php if($call_edit['tip_call'] === $oact['id']): echo "Selected"; endif; ?> >
<?php echo $oact['name_tip'] ?></option>
<?php endforeach; ?>
</select>
</td>

  <td style="width: 20%;">
  <label  class="control-label">Municipio</label>
  <select type="number" class="form-control" name="sup-mun" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
   <option value="">Seleccionar Municipio</option>
   <?php  foreach ($all_munact as $munact): ?>
   <option value="<?php echo (int)$munact['id']; ?>" <?php if($call_edit['mun_call'] === $munact['id']): echo "selected"; endif; ?> >
   <?php echo $munact['name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  <td style="width: 20%;">
  <label  class="control-label">No. Oficialia (Pabellon: 0)</label>
  <input  type="number" class="form-control" name="sup-ofi" placeholder="Seleccionar Oficialía" max="3000" autocomplete="off" value="<?php echo remove_junk($call_edit['ofi_call']);?>" required>
  </td>

</tr>
</table>

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
<tr><th class="text-center" style="width: 30%;">Detalle de Llamada Recibida:</th></tr>
<tr>
<td align = "center">
<textarea name="sup-det" placeholder="Escriba el Detalle de la Solicitud" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($call_edit['rep_call']);?></textarea>
</td>
</tr>
</table>


<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
<tr><th class="text-center" style="width: 30%;">Respuesta o Solucion de la Llamada:</th></tr>
<tr>
<td align = "center">
<p><span id="counted"></span></p>
<textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-sol" placeholder="Escriba la Solucion" rows="3" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($call_edit['det_sol_call']);?></textarea>
</td>
</tr>
</table>

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">

<td class="text-center" style="width: 10%;">
<label for="fech-sol" class="control-label">Atendido el:</label>
<input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($call_edit['fech_atend']);?>">
</td>

<td class="text-center" style="width: 10%;">
<label for="fech-sol" class="control-label">Atendio:</label>
<?php foreach ($see_users2 as $see_user2): ?>
<input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php if (remove_junk(ucfirst($call_edit['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($call_edit['us_atend'])) <> '0') echo remove_junk($see_user2['name']);?>">
<?php endforeach; ?>
</td>
</table>


<Table align="right">
<tr>

  <td>
    <div class="panel-body">
    <div class="col-md-5">
    <div class="input-group">
    <button class="btn btn-danger" onclick="window.history.go(-1); return false;"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
    </div>
    </div>
    </div>
  </td>

  <td>
    <div class="panel-body">
    <div class="col-md-5">
    <div class="input-group">
      <button type="submit" name="edit_callport" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\edit.png">Editar</button>
    </div>
    </div>
    </div>
  </td>

</tr>
</Table>

          </form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
