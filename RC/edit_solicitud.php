<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Editar Solicitud';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $act_edit = find_by_idact('act_process',(int)$_GET['id']);
  $all_categories = find_all('categories');
  $all_munact = find_allactive('municipality');
  $usermod = $_SESSION["user_id"];
  $all_oact = find_allactive('tip_enc');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $all_pact = find_allactive('priority');
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_eact = find_allactive('status_sol');
  $all_tda = find_allactive('tip_det_act');
  if(!$act_edit){
    $session->msg("d","No Se Encuentra la Solicitud.");
    redirect('solicitud');
  }
?>

<?php 
  if ($area <> '1'){ if ($area <> '4'){
    $area_rev = $act_edit['are_assign'];
    $us_rev = $act_edit['us_add'];
    if ($area === $area_rev){
      echo'';}
    if ($area <> $area_rev){
      $session->msg('d','La peticion no es del area Asignada.');
      redirect('solicitud',false);}
      if ($useradd <> $us_rev){
        $session->msg('d','No puede editar esta peticion.');
        redirect('solicitud',false);}
  }}
?>


<?php
 if(isset($_POST['edit_solicitud'])){
   $req_fields = array('act-tip','act-nom','act-appat','act-apmat','act-nact','act-lib','act-fechreg','act-anreg','act-ofi','act-mun','act-det','act-ori' );
   validate_fields($req_fields);
   if(empty($errors)){
    $a_tact    = remove_junk($db->escape($_POST['act-tip']));
    $a_nom     = remove_junk($db->escape($_POST['act-nom']));
    $a_appat   = remove_junk($db->escape($_POST['act-appat']));
    $a_apmat   = remove_junk($db->escape($_POST['act-apmat']));
    $a_nom2     = remove_junk($db->escape($_POST['act-nom2']));
    $a_appat2   = remove_junk($db->escape($_POST['act-appat2']));
    $a_apmat2   = remove_junk($db->escape($_POST['act-apmat2']));
    $a_fechnac = remove_junk($db->escape($_POST['act-fnac']));
    $a_nact    = remove_junk($db->escape($_POST['act-nact']));
    $a_libact  = remove_junk($db->escape($_POST['act-lib']));
    $a_fechreg = remove_junk($db->escape($_POST['act-fechreg']));
    $a_anreg   = remove_junk($db->escape($_POST['act-anreg']));
    $a_ofi     = remove_junk($db->escape($_POST['act-ofi']));
    $a_mun     = remove_junk($db->escape($_POST['act-mun']));
    $a_cur     = remove_junk($db->escape($_POST['act-cur']));
    $p_det     = remove_junk($db->escape($_POST['act-det']));
    $a_ori     = remove_junk($db->escape($_POST['act-ori']));
    $a_id      = remove_junk($db->escape($act_edit['id']));


    if($area === '1' || $area === '6' || $area === '20'){
      $a_tda = remove_junk($db->escape($_POST['act-tda']));
    }
    else{
      $a_tda = '1';
    }

    //if($a_tda === '1'){ //Tipo de solicitud  1:General, 2: Captura, 3: Correccion
      //$a_acto_sign = '1';
    //}
    //else{
    //  if($a_ori === '4'){
    //    $a_acto_sign = '20'; //Actualizar a 33
    //  }
    //  else{
    //    if($area === '6' || $area === '33'){
    //      $a_acto_sign = '20'; //Actualizar a 33
    //    }
    //    else{
    //      $a_acto_sign = '20';
    //    }
    //  }
    // }
  

    $date    = make_date();
    $query  = "UPDATE act_process SET";
    $query .=" tip_act='{$a_tact}',nom_reg='{$a_nom}',apepat_reg='{$a_appat}',apemat_reg='{$a_apmat}',nom_reg2='{$a_nom2}',apepat_reg2='{$a_appat2}',apemat_reg2='{$a_apmat2}',fechnac_reg='{$a_fechnac}',no_act='{$a_nact}',lib_act='{$a_libact}',fechreg_act='{$a_fechreg}',anreg_act='{$a_anreg}',ofi_act='{$a_ofi}',mun_act='{$a_mun}',curp_act='{$a_cur}',rep_act='{$p_det}',us_mod='{$useradd}',last_mov='{$date}',urank='{$urank}',us_are='{$area}',tip_enc='{$a_ori}',prio_act='2',solu_act='6',tip_det_act='{$a_tda}'";
    $query  .=" WHERE (id ='{$act_edit['id']}' and solu_act IN (1,2,3,6,7) and active = '1');";
    $result = $db->query($query);
    if($result && $db->affected_rows() === 1){
      $berry2 = log_edit($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
      $session->msg('s',"La Solicitud ha sido Actualizado. ");
      redirect('solicitud', false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('solicitud', false);
    }
  } else{
  $session->msg("d", $errors);
  redirect('edit_solicitud?id='.$act_edit['id'], false);
  }
  }
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row"><div class="col-md-12">
  <?php if($act_edit['tip_act'] === '1'): ?>
      <div class="panel panel-default">
      <?php elseif($act_edit['tip_act'] === '2'): ?>
      <div style="background-color: #afadb7;" class="panel panel-default">
      <?php elseif($act_edit['tip_act'] === '3'): ?>
      <div style="background-color: #b7a18c;" class="panel panel-default">
      <?php elseif($act_edit['tip_act'] === '4'): ?>
      <div style="background-color: #b7948c;" class="panel panel-default">
      <?php elseif($act_edit['tip_act'] === '5'): ?>
      <div style="background-color: #b7948c;" class="panel panel-default">
      <?php elseif($act_edit['tip_act'] === '6'): ?>
      <div style="background-color: #b7948c;" class="panel panel-default">
  <?php endif;?>
  <div class="panel-heading"><strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Editar Solicitud</span></strong>
  <div class="pull-right">
    
  </div>
</div>

<form method="post" action="edit_solicitud?id=<?php echo (int)$act_edit['id'] ?>" class="clearfix" >
<!-- Nombre Completo de la Persona Inicio-->

<!-- Tipo Acta, Nombre, Apellido Paterno, Apellido Materno,Acta,Fecha de Registro,Año de Registro,Oficialia,Municipio,Detalles, EXTRAS: USUARIO, Relacion, Folio-->
<table class="table">
<td class="text-center" style="width: 20%;">
  <label for="act-ori" class="control-label">Seleccionar Origen:</label>
  <select class="form-control" name="act-ori" required>
  <option value="">Origen</option>
  <?php  foreach ($all_oact as $oact): ?>
  <option  value="<?php echo (int)$oact['id']; ?>" <?php if($act_edit['tip_enc'] === $oact['id']): echo "Selected"; endif; ?> >
  <?php echo $oact['name_tip'] ?></option>
  <?php endforeach; ?>
  </select>
</td>
<td class="text-center" style="width: 20%;">
  <label for="act-tip" class="control-label">Tipo de Acta:</label>
  <select class="form-control" name="act-tip" required>
  <option value="">Tipo de Acta</option>
  <?php  foreach ($all_tact as $tact): ?>
  <option value="<?php echo (int)$tact['id']; ?>" <?php if($act_edit['tip_act'] === $tact['id']): echo "Selected"; endif; ?> >
  <?php echo $tact['act_name'] ?></option>
  <?php endforeach; ?>
  </select>
</td>
<?php if($areas === '1' || $areas === '4' || $areas === '20'):?>
  <td class="text-center" style="width: 20%;">
  <label for="act-tda" class="control-label">Tipo de Solicitud:</label>
  <select class="form-control" name="act-tda" required>
  <option value="">Solicitud</option>
  <?php  foreach ($all_tda as $tda): ?>
  <option value="<?php echo (int)$tda['id']; ?>" <?php if($act_edit['tip_det_act'] === $tda['id']): echo "Selected"; endif; ?> >
  <?php echo $tda['name_tip_act'] ?></option>
  <?php endforeach; ?>
  </select>
  </td>
<?php endif;?>

<td class="text-center" style="width: 20%;">
<label class="control-label">Numero de Solicitud:</label>
  <p class="form-view"><?php echo remove_junk($act_edit['id']);?></p>
</td>

<td class="text-center" style="width: 20%;">
<label for="fech-reg" class="control-label">Ingresado:</label>
  <p class="form-view"><?php echo read_date($act_edit['first_mov']);?></p>
</td>
</thead>

</table>

<table class="table">

 <tr>
  <td style="width: 10%;">
  <label for="act-nom" class="control-label">Nombre de registrado:</label>
  <form method="post" action="edit_solicitud.php?id=<?php echo (int)$act_edit['id'] ?>">
        <input  onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-nom" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_edit['nom_reg']);?>" required>
  </td>
  <td  style="width: 10%;">
  <label for="act-appat" class="control-label">Apellido Paterno:</label>
        <input  onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-appat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_edit['apepat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label for="act-apmat" class="control-label">Apellido Materno:</label>
        <input  onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-apmat" placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_edit['apemat_reg']);?>" required>
  </td>

<?php if($act_edit['tip_act'] === '1'): ?>

<?php if($act_edit['fechnac_reg'] > $act_edit['fechreg_act']):?>
<td style="width: 10%;">
<label for="act-fnac" class="control-label"><u style="color: #B22222">La Fecha de Nacimiento es Mayor que la de Registro</u></label>
<input style="color: #B22222"  type="date" class="datepicker form-control" name="act-fnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" value="<?php echo remove_junk($act_edit['fechnac_reg']);?>" required>
</td>

<?php elseif($act_edit['fechnac_reg'] < $act_edit['fechreg_act']):?>
<td style="width: 10%;">
<label for="act-fnac" class="control-label">Fecha de Nacimiento:</label>
<input  type="date" class="datepicker form-control" name="act-fnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" value="<?php echo remove_junk($act_edit['fechnac_reg']);?>" required>
</td>

<?php elseif($act_edit['fechnac_reg'] = $act_edit['fechreg_act']):?>
<td style="width: 10%;">
<label for="act-fnac" class="control-label">Fecha de Nacimiento:</label>
<input  type="date" class="datepicker form-control" name="act-fnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" value="<?php echo remove_junk($act_edit['fechnac_reg']);?>" required>
</td>
<?php endif;?>

<?php elseif($act_edit['tip_act'] === '2'): ?>
<?php if($act_edit['fechnac_reg'] > $act_edit['fechreg_act']):?>
<td hidden style="width: 10%;">
<label for="act-fnac" class="control-label"><u style="color: #B22222">La Fecha de Nacimiento es Mayor que la de Registro</u></label>
<input readonly="readonly" style="color: #B22222"  type="date" class="datepicker form-control" name="act-fnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" value="<?php echo remove_junk($act_edit['fechnac_reg']);?>" required>
</td>

<?php elseif($act_edit['fechnac_reg'] < $act_edit['fechreg_act']):?>
<td hidden style="width: 10%;">
<label for="act-fnac" class="control-label">Fecha de Nacimiento:</label>
<input readonly="readonly" type="date" class="datepicker form-control" name="act-fnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" value="<?php echo remove_junk($act_edit['fechnac_reg']);?>" required>
</td>

<?php elseif($act_edit['fechnac_reg'] = $act_edit['fechreg_act']):?>
<td hidden style="width: 10%;">
<label for="act-fnac" class="control-label">Fecha de Nacimiento:</label>
<input readonly="readonly" type="date" class="datepicker form-control" name="act-fnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" value="<?php echo remove_junk($act_edit['fechnac_reg']);?>" required>
</td>
<?php endif;?>

<?php elseif($act_edit['tip_act'] === '3'): ?>
<?php if($act_edit['fechnac_reg'] > $act_edit['fechreg_act']):?>
<td hidden style="width: 10%;">
<label for="act-fnac" class="control-label"><u style="color: #B22222">La Fecha de Nacimiento es Mayor que la de Registro</u></label>
<input readonly="readonly" style="color: #B22222"  type="date" class="datepicker form-control" name="act-fnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" value="<?php echo remove_junk($act_edit['fechnac_reg']);?>" required>
</td>

<?php elseif($act_edit['fechnac_reg'] < $act_edit['fechreg_act']):?>
<td hidden style="width: 10%;">
<label for="act-fnac" class="control-label">Fecha de Nacimiento:</label>
<input readonly="readonly" type="date" class="datepicker form-control" name="act-fnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" value="<?php echo remove_junk($act_edit['fechnac_reg']);?>" required>
</td>

<?php elseif($act_edit['fechnac_reg'] = $act_edit['fechreg_act']):?>
<td hidden style="width: 10%;">
<label for="act-fnac" class="control-label">Fecha de Nacimiento:</label>
<input readonly="readonly" type="date" class="datepicker form-control" name="act-fnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" value="<?php echo remove_junk($act_edit['fechnac_reg']);?>" required>
</td>
<?php endif;?>
<?php endif;?>
</tr>
</table>

<?php if($act_edit['tip_act'] === '1'): ?>
  <table class="table">
  <tr>
    <td hidden style="width: 10%;">
    <label class="control-label">Nombre de Conyugue 2:</label>
          <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-nom2" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_edit['nom_reg2']);?>" required>
    </td>
    <td hidden style="width: 10%;">
    <label for="sa-apat" class="control-label">Apellido Paterno:</label>
          <input  onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-appat2" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_edit['apepat_reg2']);?>" required>
    </td>
    <td hidden style="width: 10%;">
    <label  class="control-label">Apellido Materno:</label>
          <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-apmat2" placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_edit['apemat_reg2']);?>" required>
    </td>
  </tr>
 </table>

<?php elseif($act_edit['tip_act'] === '2'): ?>
  <table class="table">
  <tr>
    <td hidden style="width: 10%;">
    <label class="control-label">Nombre de Conyugue 2:</label>
          <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-nom2" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_edit['nom_reg2']);?>" required>
    </td>
    <td hidden style="width: 10%;">
    <label for="sa-apat" class="control-label">Apellido Paterno</label>
          <input  onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-appat2" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_edit['apepat_reg2']);?>" required>
    </td>
    <td hidden style="width: 10%;">
    <label  class="control-label">Apellido Materno:</label>
          <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-apmat2" placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_edit['apemat_reg2']);?>" required>
    </td>
  </tr>
  </table>
<?php elseif($act_edit['tip_act'] === '3'): ?>
  <table class="table">
  <tr>
    <td style="width: 10%;">
    <label class="control-label">Nombre de Conyugue 2:</label>
          <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-nom2" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_edit['nom_reg2']);?>" required>
    </td>
    <td style="width: 10%;">
    <label for="sa-apat" class="control-label">Apellido Paterno:</label>
          <input  onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-appat2" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_edit['apepat_reg2']);?>" required>
    </td>
    <td style="width: 10%;">
    <label  class="control-label">Apellido Materno:</label>
          <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-apmat2" placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_edit['apemat_reg2']);?>" required>
    </td>
  </tr>
  </table>
 <?php endif;?>
  
 <table class="table">

<tr>
<td style="width: 10%;">
  <label for="act-nact" class="control-label">No Acta:</label>
  <input  type="number" class="form-control" name="act-nact" placeholder="No Acta" max="11000" autocomplete="off" value="<?php echo remove_junk($act_edit['no_act']);?>" required>
  </td>
  <td style="width: 10%;">
  <label for="act-lib" class="control-label">Libro:</label>
  <input  type="number" class="form-control" name="act-lib" placeholder="Libro" max="200" autocomplete="off" value="<?php echo remove_junk($act_edit['lib_act']);?>" required>
  </td>
  <td style="width: 10%;">
  <label for="act-fechreg" class="control-label">Fecha de Registro:</label>
  <input  type="date" class="datepicker form-control" name="act-fechreg" placeholder="Fecha de Registro" min="1800-01-01" max="2050-01-01" autocomplete="off" value="<?php echo remove_junk($act_edit['fechreg_act']);?>" required>
  </td>
</tr>
</table>


 <table class="table">
<tr>
  <td style="width: 10%;">
  <label for="act-anreg" class="control-label">Año de Registro:</label>
    <input  type="number" class="form-control" name="act-anreg" placeholder="Año" max="2050" autocomplete="off" value="<?php echo remove_junk($act_edit['anreg_act']);?>" required>
  </td>
  <td style="width: 10%;">
  <label for="act-ofi" class="control-label">Numero de Oficialia:</label>
  <input  type="number" class="form-control" name="act-ofi" placeholder="Seleccionar Oficialía" max="3000" autocomplete="off" value="<?php echo remove_junk($act_edit['ofi_act']);?>" required>
  </td>

  <td style="width: 10%;">
  <label for="act-mun" class="control-label">Municipio de Registro:</label>
  <select type="number" class="form-control" name="act-mun" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
   <option value="">Seleccionar Municipio</option>
   <?php  foreach ($all_munact as $munact): ?>
   <option value="<?php echo (int)$munact['id']; ?>" <?php if($act_edit['mun_act'] === $munact['id']): echo "selected"; endif; ?> >
   <?php echo $munact['name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  <td style="width: 10%;">
  <label for="act-cur" class="control-label">CURP:</label>
  <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-cur" placeholder="Ingrese el CURP" maxlength="18" autocomplete="off" value="<?php echo remove_junk($act_edit['curp_act']);?>" required>
</td>
</tr>
</table>

<table class="table">
<tr><th class="text-center" style="width: 30%;">Detalle de Solicitud,  <u style="color: 	#B22222">No Poner Comillas ("") o (''), Favor de poner Parentesis para Resaltar un dato ()</u></th></tr>
<tr>
<td align = "center">
<textarea name="act-det" placeholder="Escriba el Detalle de la Solicitud" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($act_edit['rep_act']);?></textarea>
</td>
</tr>
</table>

<table class="table">
<th class="text-center" style="width: 30%;">Cadena Generada con Datos de Esta Solicitud: 
<u style="color: 	#B22222"><?php
$n = 5;
printf('%01d', $act_edit['tip_act']);
printf('%02d', '19');
printf('%03d', $act_edit['mun_act']);
printf('%04d', $act_edit['ofi_act']);
printf('%04d', $act_edit['anreg_act']);
printf('%05d', $act_edit['no_act']);
printf('%01d', '0');
?></u></th>

<th class="text-center" style="width: 30%;">Con BIS "1" de esta Solicitud: 
<u style="color: 	#B22222"><?php
$n = 5;
printf('%01d', $act_edit['tip_act']);
printf('%02d', '19');
printf('%03d', $act_edit['mun_act']);
printf('%04d', $act_edit['ofi_act']);
printf('%04d', $act_edit['anreg_act']);
printf('%05d', $act_edit['no_act']);
printf('%01d', '1');
?></u></th>
</table>  

<table class="table">
<tr><th class="text-center" style="width: 30%;">Respuesta:</th></tr>
<tr>
<td align = "center">
<textarea readonly="readonly" disabled="true" placeholder="Sin Respuesta" rows="3" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($act_edit['det_sol_act']);?></textarea>
</td>
</tr>
</table>

<Table class="table">
<tr>
  <td class="text-center" style="width: 40%;">
  </td>

  <td class="text-center" style="width: 5%;">
  <button class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</button>
  </td>

  <td class="text-center" style="width: 5%;">
  <button type="submit" name="edit_solicitud" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-edit"></span>Editar</button>
  </td>

</tr>
</Table>

          </form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
