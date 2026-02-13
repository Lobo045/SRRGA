<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<!--
<X?php 
                if ($uaenc === '3')
                echo'';
                elseif ($uaenc === '2')
                redirect('add_solicitud+.php',false);
                elseif ($uaenc === '1')
                redirect('add_solicitud+.php',false);
                elseif ($uaenc === '')
                redirect('home.php',false);
?>
-->



<?php
  if(isset($_POST['add_soli(CURP)'])){
  $req_fields = array('act-nom','act-appat','act-apmat','act-fnac','act-nact','act-lib','act-fechreg','act-anreg','act-ofi','act-mun','act-cur','act-cur-2','act-det','act-ori' );
   validate_fields($req_fields);
  
  if(empty($errors)){
     $a_nom     = remove_junk($db->escape($_POST['act-nom']));
     $a_appat   = remove_junk($db->escape($_POST['act-appat']));
     $a_apmat   = remove_junk($db->escape($_POST['act-apmat']));
     $a_fechnac = remove_junk($db->escape($_POST['act-fnac']));
     $a_nact    = remove_junk($db->escape($_POST['act-nact']));
     $a_libact  = remove_junk($db->escape($_POST['act-lib']));
     $a_fechreg = remove_junk($db->escape($_POST['act-fechreg']));
     $a_anreg   = remove_junk($db->escape($_POST['act-anreg']));
     $a_ofi     = remove_junk($db->escape($_POST['act-ofi']));
     $a_mun     = remove_junk($db->escape($_POST['act-mun']));
     $a_cur     = remove_junk($db->escape($_POST['act-cur']));
     $a_cur2     = remove_junk($db->escape($_POST['act-cur-2']));
     $p_det     = remove_junk($db->escape($_POST['act-det']));
     $a_ori     = remove_junk($db->escape($_POST['act-ori']));
     // 07102018 fin

     $date    = make_date();
     $query  = "INSERT INTO act_process (";
     $query .=" tip_act,nom_reg,apepat_reg,apemat_reg,fechnac_reg,no_act,lib_act,fechreg_act,anreg_act,ofi_act,mun_act,curp_act,curp_act_2,rep_act,us_add,us_mod,first_mov,urank,us_are,tip_enc,prio_act,us_enc";
     $query .=") VALUES (";
     $query .=" '1', '{$a_nom}', '{$a_appat}', '{$a_apmat}', '{$a_fechnac}','{$a_nact}','{$a_libact}','{$a_fechreg}','{$a_anreg}','{$a_ofi}','{$a_mun}','{$a_cur}','{$a_cur2}','{$p_det}','{$useradd}','0','{$date}','{$urank}','{$area}','{$a_ori}','3','{$encus}'";
     $query .=")";  
     if($db->query($query)){
       $berry2 = log_sol('Nacimiento',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
       $session->msg('s',"Solicitud Agregado Correctamente");
       redirect('add_solitip.php', false);
     } else {
       $session->msg('d',' Lo siento, registro falló.');
       redirect('add_solitip.php', false);
     }

   } else{
    $session->msg("d", $errors);
     redirect('add_solitip.php',false);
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
          <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Agregar Solicitud Actualizacion de CURP</span>
         </strong>
</div>


<form method="post" action="add_soli(CURP).php" class="clearfix">
<!-- Nombre Completo de la Persona Inicio-->

<!-- Tipo Acta, Nombre, Apellido Paterno, Apellido Materno,Acta,Fecha de Registro,Año de Registro,Oficialia,Municipio,Detalles, EXTRAS: USUARIO, Relacion, Folio-->
<table class="table table-bordered" style="border-collapse: collapse; display:block;">

<tr>
<th class="text-center">Solo para Actualizacion de CURP en SIRC y SIDEA.</th>
</tr>
</table>

<table class="table table-bordered" style="border-collapse: collapse; width: 40%; display:block;">

<td class="text-center" style="width: 20%;">
<label for="act-ori" class="control-label">Seleccionar Origen:</label>
<select class="form-control" name="act-ori" required>
<option value="">Origen</option>
<?php  foreach ($all_oact as $oact): ?>
<option value="<?php echo (int)$oact['id'] ?>">
<?php echo $oact['name_tip'] ?></option>
<?php endforeach; ?>
</select>
</td>

</table>

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">

 <tr>
  <td class="text-center" style="width: 10%;">
  <label for="act-nom" class="control-label">Nombre del Registrado:</u></label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-nom" placeholder="Nombre" maxlength="40" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="act-appat" class="control-label">Apellido Paterno:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-appat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="act-apmat" class="control-label">Apellido Materno:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-apmat" placeholder="Apellido Materno" maxlength="40" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="act-fnac" class="control-label">Fecha de Nacimiento:</label>
  <input onkeyup="validar()" type="date" class="form-control" name="act-fnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" required>
  </td>
 </tr>
 </table>


 <table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">

<tr>
<td class="text-center" style="width: 10%;">
  <label for="act-nact" class="control-label">No Acta:</label>
  <input type="number" class="form-control" name="act-nact" placeholder="No Acta" max="15000" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="act-lib" class="control-label">Libro:</label>
  <input type="number" class="form-control" name="act-lib" placeholder="Libro" max="200" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="act-fechreg" class="control-label">Fecha de Registro:</label>
  <input type="date" class="form-control" name="act-fechreg" placeholder="Fecha de Registro" min="1800-01-01" max="2050-01-01" autocomplete="off" required>
  </td>
</tr>
</table>


 <table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">

<!--Modificando-->
<tr>
  <td class="text-center" style="width: 2%;">
  <label for="act-anreg" class="control-label">Año de Registro:</label>
    <input type="number" class="form-control" name="act-anreg" placeholder="Año" max="2050" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 2%;">
  <label for="act-ofi" class="control-label">Oficialía:</label>
  <input type="number" class="form-control" name="act-ofi" placeholder="Numero de Oficialía" max="3000" autocomplete="off" required>
  </td>

<!--Modificando-->
  <td class="text-center" style="width: 2%;">
  <label for="act-ofi" class="control-label">Municipio de Registro:</label>
  <select type="number" class="form-control" name="act-mun" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
   <option value="">Seleccionar Municipio</option>
   <?php  foreach ($all_munact as $munact): ?>
   <option value="<?php echo (int)$munact['id'] ?>">
   <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
   <?php endforeach; ?>
   </select>
  </td>
<!--Modificando-->
</table>

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
<td class="text-center" style="width: 10%;">
  <label for="act-cur" class="control-label">CURP en SIRC o Incorrecto, En caso de estar en Blanco "0"</u></label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-cur" placeholder="Ingrese el CURP Actual o Incorrecto" maxlength="18" autocomplete="off" required>
</td>

<td class="text-center" style="width: 5%;">
<label class="control-label">>>>>Actualizar a este CURP >>>></u></label>
  </td>

<td class="text-center" style="width: 10%;">
  <label for="act-cur-2" class="control-label">CURP Nuevo o Correcto.</u></label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-cur-2" placeholder="Ingrese el CURP Correcto" maxlength="18" autocomplete="off" required>
</td>
</tr>
</table>


<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">

 <tr>
  <th class="text-center" style="width: 2%;">Detalle de Solicitud.</th>
 </tr>

<tr>
<td>
<p>Maximo: 300 Caracteres:<span id="counted"></span></p>
<input onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" class="form-control" name="act-det" placeholder="Escriba su Solicitud: En Caso de Actualizacion de CURP Favor de poner el CURP Incorrecto en el Recuadro de CURP y el CURP Correcto en este Cuadro" maxlength="300" autocomplete="off" required>
</td>
</tr>
</table>


<Table align="right">
<tr>

  <td>
    <div class="panel-body">
    <div class="col-md-10">
    <div class="input-group">
    <button class="btn btn-danger" onclick="history.go(-1);">Regresar</button>
    </div>
    </div>
    </div>
  </td>

  <td>
    <div class="panel-body">
    <div class="col-md-10">
    <div class="input-group">
      <button type="submit" name="add_soli(CURP)" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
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
