<?php
  $page_title = 'Edicion de Remesa';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user           = current_user();
  $all_categories = find_all('categories');
  $all_place      = find_ofi_place_active('places');
  $all_form       = find_allactive('rc_alm_form');
  $all_pact       = find_allactivedesc('priority');
  $all_munact     = find_allactive('municipality');
  $all_user       = find_all_ofi_active('users');
  $useradd        = $_SESSION["user_id"];
  $usermod        = $_SESSION["user_id"];
  $urank          = remove_junk(ucfirst($user['user_level']));
  $area           = remove_junk(ucfirst($user['user_dept']));
  $encus          = remove_junk(ucfirst($user['user_enc']));
  $uaenc          = remove_junk(ucfirst($user['user_enc']));
  $all_format     = find_all('rc_alm_form');
  $remesa         = find_by_id('rc_alm_rem',(int)$_GET['id']);
  $solu_alm   = remove_junk($remesa['solu_alm']);
  if(!$remesa){
    $session->msg("d","No se encuentra la Remesa.");
    redirect('10-control_rem');
  }
?>

<?php
  if($solu_alm <> '1'){
    $session->msg("d","No tiene permiso para acrualizar la remesa ya se encuentra completa.");
    redirect('10-control_rem');
  }
?>

<?php
  $rem_alm    = remove_junk($db->escape($_POST['rem-alm']));
  $ord_alm    = remove_junk($db->escape($_POST['ord-alm']));
  $rang1_alm  = remove_junk($db->escape($_POST['ra1-alm']));
  $rang2_alm  = remove_junk($db->escape($_POST['ra2-alm']));
  $boxt_alm   = remove_junk($db->escape($_POST['boxt-alm']));
  $form_alm   = remove_junk($db->escape($_POST['for-alm']));
  $form_fix   = remove_junk($db->escape($_POST['for-alm']));
  $det_alm    = remove_junk($db->escape($_POST['det-alm']));
  $data_form  = format_inf($form_fix);
  $edit_alm   = remove_junk($remesa['edit_alm_rem']);
  $edit_5 = remove_junk($edit_alm); //Edicion
  $data_5 = ($edit_5 + 1);

  //Comprueba la Cantidad de formatos de formato
  $sec_f_5  = secure_form_ar_5($form_fix);
  foreach ($sec_f_5 as $sf5):
  $cant_form   = remove_junk($sf5['format_cant']);
  endforeach;

  $cant_form_rem =($cant_form * $boxt_alm);
  $secure_rang_1  = remove_junk($db->escape($_POST['ra1-alm']));
  $secure_rang_2  = remove_junk($db->escape($_POST['ra2-alm']));
  $sec_alm_5_a   = secure_alm_5_ar_a($secure_rang_1,$secure_rang_2,$cant_form,$form_fix);
  foreach ($sec_alm_5_a as $sa5_a):
  $sec_a_5_a = remove_junk($sa5_a['id']); 
  endforeach;

  $secure_rang_2 = remove_junk($db->escape($_POST['ra2-alm']));
  $sec_alm_5_b   = secure_alm_5_ar_b($secure_rang_1,$secure_rang_2,$cant,$form_fix);
  foreach ($sec_alm_5_b as $sa5_b):
  $sec_a_5_b = remove_junk($sa5_b['id']); 
  endforeach;

  $secure_rang_tot = (($secure_rang_1 -1) + $cant_form_rem);
?>

<?php foreach ($data_form as $dform): //Indicacion?>
  <?php 
    $d_form   = remove_junk($dform['format_cant']);
    $t_form   = ($boxt_alm * $d_form);
  ?>
<?php endforeach; ?>

<?php
  if(isset($_POST['10-cancel_rem'])){
    $date     = make_date();
    $query    = "UPDATE rc_alm_rem SET";
    $query    .=" solu_alm='5',us_mod='{$usermod}',last_mov='{$date}'";
    $query    .=" WHERE id='{$remesa['id']}'";
    if($db->query($query)){
    $update_box = box_update_reme_cancel($remesa['id']);
    $session->msg('s',"Registro Cancelado");
    redirect('10-control_rem',false);
    } else {
    $session->msg('d',' Lo siento, registro no se cancelo.');
    redirect('10-control_rem', false);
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


<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
            <span class="glyphicon-panel glyphicon-inbox"></span>
            <span>Cancelar Lote</span></strong>
        </div>

<form method="post" action="10-cancel_rem?id=<?php echo (int)$remesa['id'] ?>" id="GeneForm" class="clearfix">
<table class="table">
<tr>
<th class="text-center">Datos del Lote a Cancelar.</th>
</tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 10%;">
    <label class="control-label">Cantidad de Cajas en Total:</label>
        <p class="form-view"><?php echo remove_junk(ucwords($remesa['box_tot'])); ?></p>
    </td>
    <td class="text-center" style="width: 10%;">
      <label class="control-label">Formato:</label>
      <?php  foreach ($all_form as $form): ?>
      <?php if($remesa['format_alm'] === $form['id']): echo "<p class=\"form-view\">".$form['format_name']."</p>"; ?><?php endif; ?>
      <?php endforeach; ?>
    </td>

    <td class="text-center" style="width: 10%;">
    <label class="control-label">Rango de folios en Lote:</label>
      <p class="form-view"><?php echo remove_junk(ucwords($remesa['ra1_alm']));?> a <?php echo remove_junk(ucwords($remesa['ra2_alm']));?></p>
    </td>
  </tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 50%;">
    <label class="control-label">Numero de Orden:</label>
      <p class="form-view"><?php echo remove_junk(ucwords($remesa['ord_alm']));?></p>
    </td>
  </tr>
</table>

<table class="table">
<tr>
<th class="text-center" style="width: 2%;">Detalle del lote. (Opcional)</th>
</tr>
<tr>

<td class="text-center" style="width: 50%;">
<p class="form-view"><?php echo remove_junk(ucwords($remesa['descrip_alm']));?></p>
</td>

</tr>
</table>

<table class="table">
<td class="text-center" style="width: 40%;">
</td>
<td class="text-center" style="width: 5%;">
<a href="10-control_rem.php?RC=Incompleto" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
</td>
<td class="text-center" style="width: 5%;">
<button class="btn btn-danger" type="submit" name="10-cancel_rem"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar Remesa</button>
</td>
</tr>
</Table>
</form>

</div>
</div>
</div>


  
<?php include_once('layouts/footer.php'); ?>
