<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Digitalizacion';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $sup_rev = find_by_idact('dig_process',(int)$_GET['id']);
  $find_mail_one = find_place_id((int)$sup_rev['ofi_sup'],(int)$sup_rev['mun_sup']);
  $viewdetails = find_details_ofi((int)$sup_rev['pla_sub']);
  $all_categories = find_all('categories');
  $all_tact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $usermod = $_SESSION["user_id"];
  $all_munact = find_allactive('municipality');
  $usnamesoli = remove_junk(ucfirst($sup_rev['us_soli']));
  $usnameatend = remove_junk(ucfirst($sup_rev['us_atend']));
  $see_userssoli = find_nameuser($usnamesoli);
  $see_usersatend = find_nameuser($usnameatend);
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $all_pact = find_allactive('priority');
  $all_tact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $all_oact = find_allactive('tip_sup');
  $all_eact = find_allactive('status_sol');
  $all_place = find_all_place_active('places');
  if(!$sup_rev){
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
 if(isset($_POST['digi-rev'])){
   if(empty($errors)){
    $sup_revt     = remove_junk($db->escape($_POST['sup-sol']));
    $sup_est      = remove_junk($db->escape($_POST['sup-est']));
    $a_id         = remove_junk($db->escape($sup_rev['id']));
    $date    = make_date();
    $query   = " UPDATE dig_process SET";
    $query  .=" us_atend ='{$usfix}',fech_atend ='{$date}'";
    $query  .=" WHERE (id ='{$sup_rev['id']}' and us_atend= '0' and active = '1');";
    $result = $db->query($query);
    if($result && $db->affected_rows() === 1){
      //$berry2 = log_rev($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
      $session->msg('s',"El Registro se Actualizo. ");
      redirect('digi-control', false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('digi-control', false);
    }
} else{
$session->msg("d", $errors);
redirect('digi-control', false);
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
        <strong>
          <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Datos de la Caja a Digitalizar</span>
            </strong>
</div>

<form method="post" action="digi-rev.php?id=<?php echo (int)$sup_rev['id'] ?>" class="clearfix" >

<table class="table">
<tr><th class="text-center">Datos de la caja, Favor de leer antes de Asignar:</th></tr>
</table>

<table class="table">
<td class="text-center" style="width: 20%;">
<label class="control-label">Identificador:</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Numero de Solicitud" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['id']);?>" required>
</td>

<?php foreach ($see_userssoli as $ussoli): ?>
<td class="text-center" style="width: 20%;">
<label class="control-label">Ingresado:</label>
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
    <option value="<?php echo (int)$apla['id'];?>" <?php if($sup_rev['pla_dig'] === $apla['id']): echo "selected"; endif; ?>>
    <?php echo $apla['place'] ?></option>
    <?php endforeach; ?>
    </select>
  </td>

  <td class="text-center" style="width: 15%;">
              <label for="fech-sol" class="control-label text-center">Solicitud Ingresada el:</label>
              <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($sup_rev['first_mov']);?>">
            </td>
</tr>
</table>

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
  <tr>
    <td class="text-center" style="width: 10%;">
      <table>
      <td class="text-center" style="width: 10%;">
      <label for="control-label" class="control-label">Rango de Actas Inicio:</label>
      <input readonly="readonly" disabled="true" type="text" class="text-center form-control form-number-2" name="ra1-dig" placeholder="Inicio" max="15000" value="<?php echo remove_junk($sup_rev['ra1_dig']);?>">
      </td>
      <td class="text-center" style="width: 5%;">
      <b>a</b>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="control-label" class="control-label">Rango de Actas Final:</label>
      <input readonly="readonly" disabled="true" type="text" class="text-center form-control form-number-3" name="ra2-dig" placeholder="Final" max="15000" value="<?php echo remove_junk($sup_rev['ra2_dig']);?>">
      </td>
      <td class="text-center" style="width: 5%;">
      <b> = </b>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="control-label" class="control-label">Total de Actas en Caja:</label>
      <input readonly="readonly" disabled="true" type="text" class="text-center form-control form-number-3" name="total-dig" placeholder="Final" max="15000" value="<?php echo remove_junk($sup_rev['ra2_dig'] - $sup_rev['ra1_dig']);?>">
      </td>
      </table>
    </td>
  </tr>
</table>


<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
<tr><th class="text-center" style="width: 30%;">Detalles Extra de la Caja:</th></tr>
<tr>
<td align = "center">
<textarea style="color:red" name="sup-det" readonly="readonly" disabled placeholder="Sin Detalles" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['rep_dig']);?></textarea>
</td>
</tr>
</table>

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
<tr><th class="text-center" style="width: 30%;">Desea Asignar esta caja?, los datos quedan bloqueados para otras personas hasta que concluya el proceso de digitalizacion de toda la caja </th></tr>
</table>

<table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
<td class="text-center" style="width: 5%;">
  <button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
</td>
<td class="text-center" style="width: 5%;">
  <button type="submit" name="digi-rev" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Asignar</button>
</td>
</table>


          </form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
