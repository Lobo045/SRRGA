<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Atender Solicitud';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $act_sol = find_by_idact('act_process',(int)$_GET['id']);
  $all_tact = find_allactive('tip_act');
  $all_munact = find_allactive('municipality');
  $all_oact = find_allactive('tip_enc');
  $all_eact = find_allactive('status_sol');
  $all_pact = find_allactive('priority');
  $all_user = find_allactive('users');
  $usname = remove_junk(ucfirst($act_sol['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($act_sol['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3 = remove_junk(ucfirst($act_sol['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $id_sol =  remove_junk(ucfirst($act_sol['id']));
?>

<?php 
                if ($area === '0')
                redirect('home.php',false);
                elseif ($area === '20')
                echo'';
                else
                redirect('home.php',false);
?>

<?php
 if(isset($_POST['rev_solicitud(Cap)'])){
  $req_fields = array('act-sol','act-cade','act-est');
  validate_fields($req_fields);

 if(empty($errors)){
     $act_solt     = remove_junk($db->escape($_POST['act-sol']));
     $act_cade     = remove_junk($db->escape($_POST['act-cade']));
     $act_est      = remove_junk($db->escape($_POST['act-est']));
     $act_tip      = remove_junk($db->escape($act_sol['tip_act']));
     $a_nom        = remove_junk($db->escape($act_sol['nom_reg']));
     $a_appat      = remove_junk($db->escape($act_sol['apepat_reg']));
     $a_apmat      = remove_junk($db->escape($act_sol['apemat_reg']));
     $a_id         = remove_junk($db->escape($act_sol['id']));
     $date         = make_date();
     $query   = "UPDATE act_process SET";
     $query  .=" det_sol_act ='{$act_solt}',cad_act ='{$act_cade}',solu_act ='{$act_est}',us_atend ='{$useradd}',fech_atend ='{$date}'";
     $query  .=" WHERE (id ='{$act_sol['id']}' and solu_act IN (1,2,3,6,7) and active = '1');";
     $result = $db->query($query);
             if($result && $db->affected_rows() === 1){
              $berry2 = log_atend($a_id,$act_tip,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
              $session->msg('s',"La Solicitud ha sido Actualizado. ");
               redirect('solicitud.php', false);
             } else {
               $session->msg('d',' Lo siento, Actualización falló.');
               redirect('rev_solicitud(Cap).php?id='.$act_sol['id'], false);
             }
 } else{
     $session->msg("d", $errors);
     redirect('rev_solicitud(Cap).php?id='.$act_sol['id'], false);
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
  <form class="clearfix" method="post" action="report_solENVIMP.php?id=<?php echo (int)$act_sol['id'];?>" target="_blank">
    <div class="panel-body">
    <div class="col-md-5">
    <div class="input-group">
    <button href="report_solENVIMP.php?id=<?php echo (int)$act_sol['id'];?>" type="submit" name="submitsol" class="btn btn-primary" target="_blank"><img class="img-botton" src=".\libs\css\img\W\printer.png">Imprimir</button>
    </div>
    </div>
    </div>
    </form>
         </td>

      </table>
</div>

<form method="post" action="rev_solicitud(Cap).php?id=<?php echo (int)$act_sol['id'] ?>">
<!-- Nombre Completo de la Persona Inicio-->

<!-- Tipo Acta, Nombre, Apellido Paterno, Apellido Materno,Acta,Fecha de Registro,Año de Registro,Oficialia,Municipio,Detalles, EXTRAS: USUARIO, Relacion, Folio-->
<table class="table table-bordered" style="border-collapse: collapse; width: 100%; display:block;">
<td class="text-center" style="width: 15%;">
<label class="control-label">Seleccionar Origen:</label>
<select readonly="readonly" disabled="true" class="form-control">
<option value="">Origen</option>
<?php  foreach ($all_oact as $oact): ?>
<option  value="<?php echo (int)$oact['id']; ?>" <?php if($act_sol['tip_enc'] === $oact['id']): echo "Selected"; endif; ?> >
<?php echo $oact['name_tip'] ?></option>
<?php endforeach; ?>
</select>
</td>

<td class="text-center" style="width: 15%;">
<label class="control-label">Tipo de Acta:</label>
<select readonly="readonly" disabled="true" class="form-control">
<option value="">Tipo de Acta</option>
<?php  foreach ($all_tact as $tact): ?>
<option value="<?php echo (int)$tact['id']; ?>" <?php if($act_sol['tip_act'] === $tact['id']): echo "Selected"; endif; ?> >
<?php echo $tact['act_name'] ?></option>
<?php endforeach; ?>
</select>
</td>

<td class="text-center" style="width: 10%;">
<label class="control-label">Prioridad:</label>
<select readonly="readonly" disabled="true" class="form-control">
<option value="">Prioridad</option>
<?php  foreach ($all_pact as $pact): ?>
<option value="<?php echo (int)$pact['id']; ?>" <?php if($act_sol['prio_act'] === $pact['id']): echo "Selected"; endif; ?> >
<?php echo $pact['prio_name'] ?></option>
<?php endforeach; ?>
</select>
</td>

<td class="text-center" style="width: 20%;">
<label for="fech-reg" class="control-label">Ingresado:</label>
<input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-reg" placeholder="Resuelto" maxlength="200" autocomplete="off" value="<?php echo read_date($act_sol['first_mov']);?>">
</td>

<td class="text-center" style="width: 10%;">
<label class="control-label">No. Solicitud:</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" placeholder="Numero de Solicitud" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['id']);?>" required>
</td>

<td class="text-center" style="width: 15%;">
<label class="control-label">Ingresado por:</label>
<?php foreach ($see_users as $see_user): ?>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" placeholder="Usuario que Ingreso" maxlength="40" autocomplete="off" value="<?php echo remove_junk($see_user['name']);?>" required>
<?php endforeach; ?>
</td>

<td class="text-center" style="width: 20%;">
<label class="control-label">Editado por:</label>
<?php foreach ($see_users3 as $see_user3): ?>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" placeholder="Usuario que Ingreso" maxlength="40" autocomplete="off" value="<?php if (remove_junk(ucfirst($act_sol['us_mod'])) === '0') echo 'Sin Editar'; elseif(remove_junk(ucfirst($act_sol['us_mod'])) <> '0')  echo remove_junk($see_user3['name']);?>" required>
<?php endforeach; ?>
</td>

</table>

<?php if($act_sol['tip_act'] === '1'): ?>
<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%; display:block;">
 <tr>
  <td style="width: 10%;">
  <label class="control-label">Nombre de registrado</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['nom_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label for="sa-apat" class="control-label">Apellido Paterno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="sa-apat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['apepat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label  class="control-label">Apellido Materno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"  placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['apemat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label class="control-label">Fecha de Nacimiento</label>
  <input readonly="readonly" disabled="true" type="date" class="datepicker form-control" placeholder="Fecha de Nacimiento" autocomplete="off" value="<?php echo remove_junk($act_sol['fechnac_reg']);?>" required>
  </td>
 </tr>
 </table>

<?php elseif($act_sol['tip_act'] === '2'): ?>
<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%; display:block;">
 <tr>
  <td style="width: 10%;">
  <label class="control-label">Nombre de registrado</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['nom_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label for="sa-apat" class="control-label">Apellido Paterno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="sa-apat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['apepat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label  class="control-label">Apellido Materno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"  placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['apemat_reg']);?>" required>
  </td>
 </tr>
 </table>

<?php elseif($act_sol['tip_act'] === '3'): ?>
<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%; display:block;">
 <tr>
  <td style="width: 10%;">
  <label class="control-label">Nombre de Conyugue 1</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['nom_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label for="sa-apat" class="control-label">Apellido Paterno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="sa-apat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['apepat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label  class="control-label">Apellido Materno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"  placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['apemat_reg']);?>" required>
  </td>
 </tr>
 </table>
<?php endif;?>


<?php if($act_sol['tip_act'] === '1'): ?>

<?php elseif($act_sol['tip_act'] === '2'): ?>

<?php elseif($act_sol['tip_act'] === '3'): ?>
<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%; display:block;">
 <tr>
  <td style="width: 10%;">
  <label class="control-label">Nombre de Conyugue 2</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['nom_reg2']);?>" required>
  </td>
  <td style="width: 10%;">
  <label for="sa-apat" class="control-label">Apellido Paterno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="sa-apat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['apepat_reg2']);?>" required>
  </td>
  <td style="width: 10%;">
  <label  class="control-label">Apellido Materno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"  placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($act_sol['apemat_reg2']);?>" required>
  </td>
 </tr>
 </table>
<?php endif;?>

 <table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%; display:block;">

<tr>
<td class="text-center" style="width: 5%;">
  <label  class="control-label">No Acta</label>
  <input readonly="readonly" disabled="true" type="number" class="form-control"  placeholder="No Acta" max="3000" autocomplete="off" value="<?php echo remove_junk($act_sol['no_act']);?>" required>
  </td>
  <td class="text-center" style="width: 5%;">
  <label  class="control-label">Libro:</label>
  <input readonly="readonly" disabled="true" type="number" class="form-control"  placeholder="Libro" max="200" autocomplete="off" value="<?php echo remove_junk($act_sol['lib_act']);?>" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label  class="control-label">Fecha de Registro</label>
  <input readonly="readonly" disabled="true" type="date" class="datepicker form-control"  placeholder="Fecha de Registro" autocomplete="off" value="<?php echo remove_junk($act_sol['fechreg_act']);?>" required>
  </td>

  <td class="text-center" style="width: 5%;">
  <label class="control-label">Año de Registro</label>
    <input readonly="readonly" disabled="true" type="number" class="form-control"  placeholder="Año" max="2030" autocomplete="off" value="<?php echo remove_junk($act_sol['anreg_act']);?>" required>
  </td>
  <td class="text-center" style="width: 5%;">
  <label class="control-label">Oficialía</label>
  <input readonly="readonly" disabled="true" type="number" class="form-control"  placeholder="Seleccionar Oficialía" max="3000" autocomplete="off" value="<?php echo remove_junk($act_sol['ofi_act']);?>" required>
  </td>

  <td style="width: 10%;">
  <label class="control-label">Municipio de Registro</label>
  <select readonly="readonly" disabled="true" type="number" class="form-control"  placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
   <option value="">Seleccionar Municipio</option>
   <?php  foreach ($all_munact as $munact): ?>
   <option value="<?php echo (int)$munact['id']; ?>" <?php if($act_sol['mun_act'] === $munact['id']): echo "selected"; endif; ?> >
   <?php echo $munact['name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  </tr>

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
<td class="text-center" style="width: 10%;">
<label for="act-cur" class="control-label">CURP en SIRC.</u></label>
    <input readonly="readonly" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"  placeholder="Ingrese el CURP" maxlength="18" autocomplete="off" value="<?php echo remove_junk($act_sol['curp_act']);?>" required>
</td>


<?php if($act_sol['curp_act'] === $act_sol['curp_act_2']): ?>
<td class="text-center" style="width: 10%;">
<label class="control-label">No Requiere Actualizar CURP</u></label>
  </td>

<td class="text-center" style="width: 10%;">
<label for="act-cur2" class="control-label">CURP Nuevo o Correcto. (No Requiere Actualizar)</u></label>
    <input style="background-color: #8ED589;" readonly="readonly" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"  placeholder="Ingrese el CURP" maxlength="18" autocomplete="off" value="<?php echo remove_junk($act_sol['curp_act_2']);?>">
</td>

<?php elseif($act_sol['curp_act_2'] === ''): ?>
<td class="text-center" style="width: 10%;">
<label class="control-label">X Error Antes de Actualizar App X</u></label>
  </td>

<td class="text-center" style="width: 10%;">
<label for="act-cur2" class="control-label">CURP (CURP Nulo, Error Antes de Actualizar App)</u></label>
    <input style="background-color: #D5CF89;" readonly="readonly" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"  placeholder="Ingrese el CURP" maxlength="18" autocomplete="off" value="<?php echo remove_junk($act_sol['curp_act_2']);?>">
</td>

<?php elseif($act_sol['curp_act'] === '0'): ?>
<td class="text-center" style="width: 10%;">
<label class="control-label">>>>> Agregar CURP >>>></u></label>
  </td>

<td class="text-center" style="width: 10%;">
<label for="act-cur2" class="control-label">CURP Nuevo o Correcto. (Agregar CURP)</u></label>
    <input style="background-color: #D5CF89;" readonly="readonly" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"  placeholder="Ingrese el CURP" maxlength="18" autocomplete="off" value="<?php echo remove_junk($act_sol['curp_act_2']);?>">
</td>

<?php elseif($act_sol['curp_act'] <> $act_sol['curp_act_2']): ?>
<td class="text-center" style="width: 10%;">
<label class="control-label">>>>>Actualizar a este CURP >>>></u></label>
  </td>

<td class="text-center" style="width: 10%;">
<label for="act-cur2" class="control-label">CURP Nuevo o Correcto. (Requiere Actualizar)</u></label>
    <input style="background-color: #D58989;" readonly="readonly" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"  placeholder="Ingrese el CURP" maxlength="18" autocomplete="off" value="<?php echo remove_junk($act_sol['curp_act_2']);?>">
</td>

<?php endif;?>
</table>

  <table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
  <th class="text-center" style="width: 30%;">Cadena Generada con Datos de Esta Solicitud: 
  <u style="color: 	#B22222">
  <?php
  $n = 5;
  printf('%01d', $act_sol['tip_act']);
  printf('%02d', '19');
  printf('%03d', $act_sol['mun_act']);
  printf('%04d', $act_sol['ofi_act']);
  printf('%04d', $act_sol['anreg_act']);
  printf('%05d', $act_sol['no_act']);
  printf('%01d', '0');
  ?></u></th>

  <th class="text-center" style="width: 30%;">Con BIS "1" de esta Solicitud: 
  <u style="color: 	#B22222"><?php
  $n = 5;
  printf('%01d', $act_sol['tip_act']);
  printf('%02d', '19');
  printf('%03d', $act_sol['mun_act']);
  printf('%04d', $act_sol['ofi_act']);
  printf('%04d', $act_sol['anreg_act']);
  printf('%05d', $act_sol['no_act']);
  printf('%01d', '1');
  ?></u></th>
  </table>  


<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
<tr><th class="text-center" style="width: 30%;">Detalle de Solicitud</th></tr>
<tr>
<td align = "center">
<textarea readonly="readonly" disabled="true" name="act-det" placeholder="Escriba el Detalle de la Solicitud" rows="3" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($act_sol['rep_act']);?></textarea>
</td>
</tr>
</table>

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
<tr><th class="text-center" style="width: 30%;">Respuesta:</th></tr>
<tr>
<td align = "center">
<p><span id="counted"></span></p>
<textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="act-sol" placeholder="Escriba la Solucion" rows="3" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($act_sol['det_sol_act']);?></textarea>
</td>
</tr>
</table>

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
<td class="text-center" style="width: 15%;">
<label for="act-cade" class="control-label">Cadena:</label>
<input type="number" class="form-control" name="act-cade" placeholder="Escriba la Cadena de SIDEA" autocomplete="off" value="<?php echo remove_junk($act_sol['cad_act']);?>" required>
</td>

<td class="text-center" style="width: 10%;">
<label for="act-est" class="control-label">Seleccionar Estado:</label>
<select class="form-control" name="act-est" required>
<option value="">Sin Estado</option>
<?php  foreach ($all_eact as $eact): ?>
<option  value="<?php echo (int)$eact['id']; ?>" <?php if($act_sol['solu_act'] === $eact['id']): echo "Selected"; endif; ?> >
<?php echo $eact['name_tipo'] ?></option>
<?php endforeach; ?>
</select>
</td>

<td class="text-center" style="width: 10%;">
<label for="fech-sol" class="control-label">Atendido el:</label>
<input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($act_sol['fech_atend']);?>">
</td>

<td class="text-center" style="width: 10%;">
<label for="fech-sol" class="control-label">Atendio:</label>
<?php foreach ($see_users2 as $see_user2): ?>
<input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php if (remove_junk(ucfirst($act_sol['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($act_sol['us_atend'])) <> '0') echo remove_junk($see_user2['name']);?>">
<?php endforeach; ?>
</td>
</table>

<Table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%; align=right;">
<td style="width: 70%;"></td>
<td style="width: 10%;"></td>

<td style="width: 5%;">
    <div class="panel-body">
    <div class="col-md-5">
    <div class="input-group">
    <button class="btn btn-danger" onclick="window.history.go(-1); return false;"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
    </div>
    </div>
    </div>
  </td>

  <td style="width: 5 %;">
    <div class="panel-body">
    <div class="col-md-5">
    <div class="input-group">
      <button type="submit" name="rev_solicitud(Cap)" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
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
