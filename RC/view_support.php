<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Vista Soporte';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $sup_view = find_by_idact('support_process',(int)$_GET['id']);
  $find_mail_one = find_place_id((int)$sup_view['ofi_sup'],(int)$sup_view['mun_sup']);
  $viewdetails = find_details_ofi((int)$sup_view['pla_sub']);
  $all_categories = find_all('categories');
  $all_tact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $usermod = $_SESSION["user_id"];
  $all_oact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $usname = remove_junk(ucfirst($sup_view['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($sup_view['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3 = remove_junk(ucfirst($sup_view['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $usnamesoli = remove_junk(ucfirst($sup_view['us_soli']));
  $see_userssoli = find_nameuser($usnamesoli);
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $all_pact = find_allactive('priority');
  $all_tact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $all_oact = find_allactive('tip_sup');
  $all_eact = find_allactive('status_sol');
  $all_place = find_all_place_active('places'); // Lugar
  if(!$sup_view){
    $session->msg("d","No Se Encuentra el Soporte.");
    redirect('solicitudpen.php');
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
            <span>Vista Solicitud</span>
            </strong>
            </td>
            <td style="width: 5%;">
         </td>

      </table>
</div>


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
<!--
  <tr><th class="text-center" style="width: 30%;">Dirección:</th></tr>
<tr>
<td align = "center">
<textarea name="sup-det" readonly="readonly" disabled placeholder="Escriba el Detalle de la Solicitud" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($pla_rev['pla_dir']);?></textarea>
</td>
</tr>
-->

<td class="text-center" style="width: 10%;">
        <a type="submit" name="Map" class="btn btn-info" href="https://www.google.com.mx/maps/search/<?php echo remove_junk($pla_rev['pla_tel_conta']);?>" target="_blank"><img class="img-botton" src=".\libs\css\img\W\map.png">Ubicacion</a>
</td>
</table>

<table class="table">
<tr><th class="text-center" style="width: 30%;">Detalle de Soporte:</th></tr>
<tr>
<td align = "center">
<textarea name="sup-det" readonly="readonly" disabled placeholder="Escriba el Detalle de la Solicitud" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_view['rep_sup']);?></textarea>
</td>
</tr>
</table>


<table class="table">
<tr><th class="text-center" style="width: 30%;">Respuesta:</th></tr>
<tr>
<td align = "center">
<p><span id="counted"></span></p>
<textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-sol" placeholder="Escriba la Solucion" rows="3" cols="120" maxlength="300" autocomplete="off" readonly="readonly" disabled required><?php echo remove_junk($sup_view['det_sol_sup']);?></textarea>
</td>
</tr>
</table>

<table class="table">
<td class="text-center" style="width: 10%;">
<label for="fech-sol" class="control-label">Estado:</label>
<?php 
if ($sup_view['solu_sup'] === '1')
echo '<span class="label label-success">Abierto</span>';
elseif ($sup_view['solu_sup'] === '2')
echo '<span class="label label-warning">En Proceso</span>';
elseif ($sup_view['solu_sup'] === '3')
echo '<span class="label label-success">Error</span>';
elseif ($sup_view['solu_sup'] === '4')
echo '<span class="label label-success">Solucionado</span>';
elseif ($sup_view['solu_sup'] === '5')
echo '<span class="label label-danger">Cerrado</span>';
elseif ($sup_view['solu_sup'] === '6')
echo '<span class="label label-info">Editado</span>';
elseif ($sup_view['solu_sup'] === '7')
echo '<span class="label label-danger">Revisar</span>';
?>
</td>

<td class="text-center" style="width: 10%;">
<label for="fech-sol" class="control-label">Atendido el:</label>
<input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($sup_view['fech_atend']);?>">
</td>

<td class="text-center" style="width: 10%;">
<label for="fech-sol" class="control-label">Atendio:</label>
<?php foreach ($see_users2 as $see_user2): ?>
<input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php if (remove_junk(ucfirst($sup_view['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($sup_view['us_atend'])) <> '0') echo remove_junk($see_user2['name']);?>">
<?php endforeach; ?>
</td>
</table>


<Table>
<tr>
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
    <button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
  </td>

</tr>
</Table>

         </div>
        </div>


<?php //Funcion Historial ?>
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-headingop clearfix">
  <strong>
  <img class="img-tittle" src=".\libs\css\img\B\note.png">
  <span>Historial de Detalles en Sitio 10 Ultimas</span>
  </strong>
  </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">No:</th>
            <th class="text-center">Lugar:</th>
            <th class="text-center">Solicitud:</th>
            <th class="text-center">Solucion:</th>
            <th class="text-center">Fecha Solicitado:</th>
            <th class="text-center">Fecha Respuesta:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center">Atendido:</th>
          </tr>
        </thead>
        <tbody>
                <?php foreach ($viewdetails as $viewdet):?>
                <tr>
                  <td class="text-center" style="width: 1%;"> <?php echo remove_junk($viewdet['id']); ?></td>
                  <td class="text-center" style="width: 7%;"><?php echo remove_junk($viewdet['place']); ?></td>
                  <td class="text-center" style="width: 30%;"> <?php echo remove_junk($viewdet['rep_sup']); ?></td>
                  <td class="text-center" style="width: 30%;"> <?php echo remove_junk($viewdet['det_sol_sup']); ?></td>
                  <td class="text-center" style="width: 7%;"> <?php echo read_date($viewdet['first_mov']); ?></td>
                  <td class="text-center" style="width: 7%;"> <?php echo read_date($viewdet['fech_atend']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($viewdet['usname']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($viewdet['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($viewdet['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-ref">Pendiente</span>';
                    elseif (remove_junk($viewdet['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($viewdet['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($viewdet['name_tipo']) === 'Editado')
                    echo '<span class="label label-tip">Editado</span>';
                    elseif (remove_junk($viewdet['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">Revisar --></span>';
                    elseif (remove_junk($viewdet['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($viewdet['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($viewdet['name_tipo']) <> 'Otro')
                    echo remove_junk($viewdet['name_tipo']);
                    ?>
                  </td>
                  <td class="text-center"> <?php echo remove_junk($viewdet['usatend']); ?></td>
                  </td>
                </tr>
                <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>  
</div>
<?php include_once('layouts/footer.php'); ?>
