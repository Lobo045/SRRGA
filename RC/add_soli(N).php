<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Solicitud';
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
  $encuser  = remove_junk(ucfirst($user['user_enc']));

  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $facto = find_acto(1);
?>

<!--
<X?php 
  if ($encuser === '1')
  echo'';
  elseif ($encuser === '2')
  redirect('add_solicitud+.php',false);
  elseif ($encuser === '1')
  redirect('add_solicitud+.php',false);
  elseif ($encuser === '')
  redirect('home.php',false);
?>
-->



<?php
  if(isset($_POST['add_soli(N)'])){
  $req_fields = array('act-nom','act-appat','act-apmat','act-fnac','act-nact','act-lib','act-fechreg','act-ofi','act-mun','act-det','act-ori' );
   validate_fields($req_fields);
  
  if(empty($errors)){
     $a_nom     = remove_junk($db->escape($_POST['act-nom']));
     $a_appat   = remove_junk($db->escape($_POST['act-appat']));
     $a_apmat   = remove_junk($db->escape($_POST['act-apmat']));
     $a_fechnac = remove_junk($db->escape($_POST['act-fnac']));
     $a_nact    = remove_junk($db->escape($_POST['act-nact']));
     $a_libact  = remove_junk($db->escape($_POST['act-lib']));
     $a_fechreg = remove_junk($db->escape($_POST['act-fechreg']));
     $a_anreg   = date('Y', strtotime($a_fechreg));
     $a_ofi     = remove_junk($db->escape($_POST['act-ofi']));
     $a_mun     = remove_junk($db->escape($_POST['act-mun']));
     $a_cur     = '0';
     $p_det     = remove_junk($db->escape($_POST['act-det']));
     $a_ori     = remove_junk($db->escape($_POST['act-ori']));
     $a_acto     = remove_junk($db->escape($_POST['act-acto']));
     // 07102018 fin

      if($area === '1'){
        $areassign = NULL;
      }
      else{
        $areassign = $area;
      }
 

     $date    = make_date();
     $query  = "INSERT INTO act_process (";
     $query .=" tip_acto,tip_det_act,tip_act,nom_reg,apepat_reg,apemat_reg,fechnac_reg,no_act,lib_act,fechreg_act,anreg_act,ofi_act,mun_act,curp_act,rep_act,us_add,us_mod,first_mov,urank,us_are,tip_enc,prio_act,us_enc,are_assign";
     $query .=") VALUES (";
     $query .=" '{$a_acto}','1','1','{$a_nom}','{$a_appat}','{$a_apmat}','{$a_fechnac}','{$a_nact}','{$a_libact}','{$a_fechreg}','{$a_anreg}','{$a_ofi}','{$a_mun}','{$a_cur}','{$p_det}','{$useradd}','0','{$date}','{$urank}','{$area}','{$a_ori}','3','{$encus}','{$areassign}'";
     $query .=")";  
     if($db->query($query)){
       $berry2 = log_sol('Nacimiento',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
       $session->msg('s',"Solicitud Agregado Correctamente");
       redirect('solicitud', false);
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
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix"><strong><span class="glyphicon-panel glyphicon-chevron-right"></span><span>Solicitud de Nacimiento</span></strong>
</div>


<form method="post" action="add_soli(N).php" class="clearfix">
<table class="table" style="border-collapse: collapse; display:block;">
<tr>
<th style="width: 2%;" class="text-center">Solicitud de Detalles en Actas de Nacimiento.</th>
</tr>
</table>

<table class="table">
<td class="text-center" style="width: 5%;"></td>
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
<td class="text-center" style="width: 20%;">
  <label for="act-acto" class="control-label">Seleccionar Acto:</label>
  <select class="form-control" id="data-02" name="act-acto" autocomplete="off" required>
  <option value="">Seleccionar Acto</option>
  <?php  foreach ($facto as $acto): ?>
  <option value="<?php echo (int)$acto['id'] ?>">
  <?php echo $acto['tip_toname'] ?></option>
  <?php endforeach; ?>
  </select>
</td>
<td class="text-center" style="width: 5%;"></td>
</table>

<table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">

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
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-apmat" placeholder="En Caso de no tener poner '0'" maxlength="40" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="act-fnac" class="control-label">Fecha de Nacimiento:</label>
  <input onkeyup="validar()" type="date" class="form-control" name="act-fnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" required>
  </td>
 </tr>
 </table>


 <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">

<tr>
<td class="text-center" style="width: 10%;">
  <label for="act-nact" class="control-label">No Acta:</label>
  <input type="text" class="form-control form-number" name="act-nact" placeholder="No Acta" maxlength="5" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="act-lib" class="control-label">Libro:</label>
  <input type="text" class="form-control form-number-1" name="act-lib" placeholder="Libro" maxlength="4" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="act-fechreg" class="control-label">Fecha de Registro:</label>
  <input type="date" class="form-control" name="act-fechreg" placeholder="Fecha de Registro" min="1800-01-01" max="2050-01-01" autocomplete="off" required>
  </td>
</tr>
</table>


 <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">

<!--Modificando-->
<tr>
  <td class="text-center" style="width: 2%;">
  <label for="act-ofi" class="control-label">Oficialía:</label>
  <input type="text" class="form-control form-number-2" name="act-ofi" placeholder="Numero de Oficialía" maxlength="4" autocomplete="off" required>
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
</tr>
</table>


<table class="table">

 <tr>
  <th class="text-center" style="width: 2%;">Detalle de Solicitud.</th>
 </tr>

<tr>
<td>
<p>Maximo: 300 Caracteres:<span id="counted"></span></p>
<textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" name="act-det" placeholder="Escriba su Solicitud." rows="3" cols="130" maxlength="300" autocomplete="off" required></textarea>
</td>
</tr>
</table>


<Table>
<tr>
  <td class="text-center" style="width: 40%;">
  </td>
  <td td class="text-center" style="width: 5%;">
  <button class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</button>  
  </td>

  <td td class="text-center" style="width: 5%;">
    <button type="submit" name="add_soli(N)" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok"></span>Aceptar</button>
  </td>

</tr>
</Table>

          </form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
