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
  $all_serv = join_service_table();
  $all_oact = find_allactive('tip_enc');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $all_enti = find_allactive('state');
  $all_carac = find_allactive('characteristics');
  $all_gend = find_allactive('gender');
  $all_ocup = find_allactiveocupasc('occupation');
  $all_scho = find_allactivesholasc('scholarship');
  $all_natio = find_allactive('country');
  $all_civstat = find_allactive('civil_stat');
  $all_brigad = find_allactivebrighistoric('brigada');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<script>
		function habilitar1(value)
		{
			if(value==true)
			{
				// habilitamos
				document.getElementById("checker1-1").disabled=false;
        document.getElementById("checker2-1").disabled=false;
        document.getElementById("checker3-1").disabled=false;
        document.getElementById("checker4-1").disabled=false;
        document.getElementById("checker5-1").disabled=false;
			}else if(value==false){
				// deshabilitamos
				document.getElementById("checker1-1").disabled=true;
        document.getElementById("checker2-1").disabled=true;
        document.getElementById("checker3-1").disabled=true;
        document.getElementById("checker4-1").disabled=true;
        document.getElementById("checker5-1").disabled=true;
			}
		}
	</script>

<script>
		function habilitar2(value)
		{
			if(value==true)
			{
				// habilitamos
				document.getElementById("checker1-2").disabled=false;
        document.getElementById("checker2-2").disabled=false;
        document.getElementById("checker3-2").disabled=false;
        document.getElementById("checker4-2").disabled=false;
        document.getElementById("checker5-2").disabled=false;
			}else if(value==false){
				// deshabilitamos
				document.getElementById("checker1-2").disabled=true;
        document.getElementById("checker2-2").disabled=true;
        document.getElementById("checker3-2").disabled=true;
        document.getElementById("checker4-2").disabled=true;
        document.getElementById("checker5-2").disabled=true;
			}
		}
	</script>

<script>
		function habilitar3(value)
		{
			if(value==true)
			{
				// habilitamos
				document.getElementById("checker1-3").disabled=false;
        document.getElementById("checker2-3").disabled=false;
        document.getElementById("checker3-3").disabled=false;
        document.getElementById("checker4-3").disabled=false;
        document.getElementById("checker5-3").disabled=false;
			}else if(value==false){
				// deshabilitamos
				document.getElementById("checker1-3").disabled=true;
        document.getElementById("checker2-3").disabled=true;
        document.getElementById("checker3-3").disabled=true;
        document.getElementById("checker4-3").disabled=true;
        document.getElementById("checker5-3").disabled=true;
			}
		}
	</script>

<script>
		function habilitar4(value)
		{
			if(value==true)
			{
				// habilitamos
				document.getElementById("checker1-4").disabled=false;
        document.getElementById("checker2-4").disabled=false;
        document.getElementById("checker3-4").disabled=false;
        document.getElementById("checker4-4").disabled=false;
        document.getElementById("checker5-4").disabled=false;
			}else if(value==false){
				// deshabilitamos
				document.getElementById("checker1-4").disabled=true;
        document.getElementById("checker2-4").disabled=true;
        document.getElementById("checker3-4").disabled=true;
        document.getElementById("checker4-4").disabled=true;
        document.getElementById("checker5-4").disabled=true;
			}
		}
	</script>

<script>
		function habilitar5(value)
		{
			if(value==true)
			{
				// habilitamos
				document.getElementById("checker1-5").disabled=false;
        document.getElementById("checker2-5").disabled=false;
        document.getElementById("checker3-5").disabled=false;
        document.getElementById("checker4-5").disabled=false;
        document.getElementById("checker5-5").disabled=false;
			}else if(value==false){
				// deshabilitamos
				document.getElementById("checker1-5").disabled=true;
        document.getElementById("checker2-5").disabled=true;
        document.getElementById("checker3-5").disabled=true;
        document.getElementById("checker4-5").disabled=true;
        document.getElementById("checker5-5").disabled=true;
			}
		}
	</script>

<?php 
//                if ($uaenc === '3')
//                echo'';
//                elseif ($uaenc === '2')
//                redirect('add_solicitud+.php',false);
//                elseif ($uaenc === '1')
//                redirect('add_solicitud+.php',false);
//                elseif ($uaenc === '')
//                redirect('home.php',false);
?>



<?php
  if(isset($_POST['11-add_fichcapt(fin)'])){
  $req_fields = array('sagreg_brig','sagreg_ide','sagreg_nom','sagreg_appat','sagreg_apmat','sagreg_fechnac','sagreg_gend','sagreg_ent','sagreg_muni','sagreg_nation','sagreg_estciv');
   validate_fields($req_fields);
  
  if(empty($errors)){
     // Datos del Solicitante
     $reg_ide           = remove_junk($db->escape($_POST['sagreg_ide']));
     $reg_brig         = remove_junk($db->escape($_POST['sagreg_brig']));
     // $reg_caracter      = remove_junk($db->escape($_POST['sagreg_caracter']));
     $reg_nom           = remove_junk($db->escape($_POST['sagreg_nom']));
     $reg_appat         = remove_junk($db->escape($_POST['sagreg_appat']));
     $reg_apmat         = remove_junk($db->escape($_POST['sagreg_apmat']));
     $reg_fechnac       = remove_junk($db->escape($_POST['sagreg_fechnac']));
     $reg_ed            = remove_junk($db->escape($_POST['sagreg_ed']));
     $reg_gend          = remove_junk($db->escape($_POST['sagreg_gend']));
     $reg_ocup          = remove_junk($db->escape($_POST['sagreg_ocup']));
     $reg_esco          = remove_junk($db->escape($_POST['sagreg_esco']));
     $reg_natio          = remove_junk($db->escape($_POST['sagreg_nation']));
     $reg_ent           = remove_junk($db->escape($_POST['sagreg_ent']));
     $reg_domic         = remove_junk($db->escape($_POST['sagreg_domic']));
     $reg_nuex          = remove_junk($db->escape($_POST['sagreg_nuex']));
     $reg_inter1        = remove_junk($db->escape($_POST['sagreg_inter1']));
     $reg_inter2        = remove_junk($db->escape($_POST['sagreg_inter2']));
     $reg_col           = remove_junk($db->escape($_POST['sagreg_col']));
     $reg_muni          = remove_junk($db->escape($_POST['sagreg_muni']));
     $reg_estciv         = remove_junk($db->escape($_POST['sagreg_estciv']));

     // Solicitud de Tramite Sección 1
     $reg_activeact_1   = remove_junk($db->escape($_POST['sagreg_activeact_1']));
     $reg_tipact_1      = remove_junk($db->escape($_POST['sagreg_tipact_1']));
     $reg_nom_1         = remove_junk($db->escape($_POST['sagreg_nom_1']));
     $reg_appat_1       = remove_junk($db->escape($_POST['sagreg_appat_1']));
     $reg_apmat_1       = remove_junk($db->escape($_POST['sagreg_apmat_1']));
     $reg_fechnac_1     = remove_junk($db->escape($_POST['sagreg_fechnac_1']));
     $reg_gen_1      = remove_junk($db->escape($_POST['sagreg_gen_1']));

      // Solicitud de Tramite Sección 2
     $reg_activeact_2   = remove_junk($db->escape($_POST['sagreg_activeact_2']));
     $reg_tipact_2      = remove_junk($db->escape($_POST['sagreg_tipact_2']));
     $reg_nom_2         = remove_junk($db->escape($_POST['sagreg_nom_2']));
     $reg_appat_2       = remove_junk($db->escape($_POST['sagreg_appat_2']));
     $reg_apmat_2       = remove_junk($db->escape($_POST['sagreg_apmat_2']));
     $reg_fechnac_2     = remove_junk($db->escape($_POST['sagreg_fechnac_2']));
     $reg_gen_2      = remove_junk($db->escape($_POST['sagreg_gen_2']));

      // Solicitud de Tramite Sección 3
     $reg_activeact_3   = remove_junk($db->escape($_POST['sagreg_activeact_3']));
     $reg_tipact_3      = remove_junk($db->escape($_POST['sagreg_tipact_3']));
     $reg_nom_3         = remove_junk($db->escape($_POST['sagreg_nom_3']));
     $reg_appat_3       = remove_junk($db->escape($_POST['sagreg_appat_3']));
     $reg_apmat_3       = remove_junk($db->escape($_POST['sagreg_apmat_3']));
     $reg_fechnac_3     = remove_junk($db->escape($_POST['sagreg_fechnac_3']));
     $reg_gen_3      = remove_junk($db->escape($_POST['sagreg_gen_3']));

     // Solicitud de Tramite Sección 4
     $reg_activeact_4   = remove_junk($db->escape($_POST['sagreg_activeact_4']));
     $reg_tipact_4      = remove_junk($db->escape($_POST['sagreg_tipact_4']));
     $reg_gen_4      = remove_junk($db->escape($_POST['sagreg_gen_4']));

     // Solicitud de Tramite Sección 5
     $reg_activeact_5   = remove_junk($db->escape($_POST['sagreg_activeact_5']));
     $reg_tipact_5      = remove_junk($db->escape($_POST['sagreg_tipact_5']));
     $reg_gen_5      = remove_junk($db->escape($_POST['sagreg_gen_5']));
 

      // Datos Internos
     $active            = remove_junk($db->escape($_POST['active']));

     $date    = make_date();
     $query  = "INSERT INTO sagreg (";
     $query .=" sagreg_brigada,sagreg_ide,sagreg_caracter,sagreg_nom,sagreg_appat,sagreg_apmat,sagreg_fechnac,sagreg_ed,sagreg_gend,sagreg_ocup,sagreg_esco,sagreg_nation,sagreg_ent,sagreg_domic,sagreg_nuex,sagreg_inter1,sagreg_inter2,sagreg_col,sagreg_muni,sagreg_estciv,";
     $query .=" sagreg_activeact_1,sagreg_tipact_1,sagreg_gen_1,";
     $query .=" sagreg_activeact_2,sagreg_tipact_2,sagreg_gen_2,";
     $query .=" sagreg_activeact_3,sagreg_tipact_3,sagreg_gen_3,";
     $query .=" sagreg_activeact_4,sagreg_tipact_4,sagreg_gen_4,";
     $query .=" sagreg_activeact_5,sagreg_tipact_5,sagreg_gen_5,";
     $query .=" us_add,urank,us_are,active,first_mov,last_mov";
     $query .=") VALUES (";
     $query .=" '{$reg_brig}','{$reg_ide}','0','{$reg_nom}','{$reg_appat}','{$reg_apmat}','{$reg_fechnac}','{$reg_ed}','{$reg_gend}','{$reg_ocup}','{$reg_esco}','{$reg_natio}','{$reg_ent}','{$reg_domic}','{$reg_nuex}','{$reg_inter1}','{$reg_inter2}','{$reg_col}','{$reg_muni}','{$reg_estciv}',";
     $query .=" '{$reg_activeact_1}','{$reg_tipact_1}','{$reg_gen_1}',";
     $query .=" '{$reg_activeact_2}','{$reg_tipact_2}','{$reg_gen_2}',";
     $query .=" '{$reg_activeact_3}','{$reg_tipact_3}','{$reg_gen_3}',";
     $query .=" '{$reg_activeact_4}','{$reg_tipact_4}','{$reg_gen_4}',";
     $query .=" '{$reg_activeact_5}','{$reg_tipact_5}','{$reg_gen_5}',";
     $query .=" '{$useradd}','{$urank}','{$area}','1','{$date}','{$date}'";
     $query .=")";  
     if($db->query($query)){
       // $berry2 = log_sol('Ficha Brigada',$reg_nom,$reg_appat,$reg_apmat,$reg_fechnac,$date,$date,$us_add);
       $session->msg('s',"Ficha Agregada Correctamente");
       redirect('11-add_fichcapt(fin).php', false);
     } else {
       $session->msg('d',' Lo siento, registro falló.');
       redirect('11-add_fichcapt(fin).php', false);
     }

   } else{
    $session->msg("d", $errors);
     redirect('11-add_fichcapt(fin).php',false);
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
            <span>Agregar Ficha de Solicitud de Tramites  </span>
         </strong>
</div>


<form method="post" action="11-add_fichcapt(fin).php" class="clearfix">

<table class="table">

<tr>
<th class="text-center">
<h3>Solicitud de Tramites Gratuitas del estado de Nuevo León (fin)</h3>
</th>
</tr>
</table>

<table class="table" style="width: 100%;">
  <td class="text-center" style="width: 20%;">
  <label for="sagreg_ide" class="control-label">Folio:</label>
  <input type="number" class="form-control" name="sagreg_ide" placeholder="Folio" autocomplete="off" required>
  </td>

  <td class="text-center" style="width: 50%;">
  <label for="sagreg_gendX" class="control-label">Brigada Destino (fin):</label>
  <select type="number" class="form-control" name="sagreg_brig" placeholder="Seleccionar Brigada" autocomplete="off" required>
   <option value="">Seleccionar Brigada</option>
   <?php  foreach ($all_brigad as $brig): ?>
   <option value="<?php echo (int)$brig['id'] ?>">
   <?php echo $brig['brig_descrip'] ?> - Municipio: <?php echo $brig['munic'] ?> - (<?php echo read_dateofftime($brig['brig_dat'])?>)</option>
   <?php endforeach; ?>
   </select>
  </td>

  <td class="text-center" style="width: 20%;">
  </td>
</table>

<table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">

 <tr>
  <td class="text-center" style="width: 10%;">
  <label for="sagreg_nom" class="control-label">Nombre del Solicitante:</u></label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="sagreg_nom" placeholder="Nombre" maxlength="40" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="sagreg_appat" class="control-label">Apellido Paterno:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="sagreg_appat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="sagreg_apmat" class="control-label">Apellido Materno:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="sagreg_apmat" placeholder="Apellido Materno" maxlength="40" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 1%;">
  <label for="sagreg_fechnac" class="control-label">Fecha de Nacimiento:</label>
  <input onkeyup="validar()" type="date" class="form-control" name="sagreg_fechnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" required>
  </td>

  <td class="text-center" style="width: 5%;">
  <label for="sagreg_ed" class="control-label">Edad:</label>
  <input type="number" class="form-control" name="sagreg_ed" placeholder="Edad" max="150" autocomplete="off" required>
  </td>
 </tr>
 </table>


 <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
 <tr>
  <td class="text-center" style="width: 10%;">
  <label for="sagreg_gendX" class="control-label">Género:</label>
  <select type="number" class="form-control" name="sagreg_gend" placeholder="Seleccionar Genero" autocomplete="off" required>
   <option value="">Seleccionar el Género</option>
   <?php  foreach ($all_gend as $gend): ?>
   <option value="<?php echo (int)$gend['id'] ?>">
   <?php echo $gend['gen_name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  <td class="text-center" style="width: 10%;">
  <label for="sagreg_ocup" class="control-label">Ocupacion:</label>
  <select type="number" class="form-control" name="sagreg_ocup" placeholder="Seleccionar Ocupacion" autocomplete="off" required>
   <option value="">Seleccionar la Ocupacion</option>
   <?php  foreach ($all_ocup as $ocup): ?>
   <option value="<?php echo (int)$ocup['id'] ?>">
   <?php echo $ocup['ocupa_name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  <td class="text-center" style="width: 10%;">
  <label for="sagreg_esco" class="control-label">Escolaridad:</label>
  <select type="number" class="form-control" name="sagreg_esco" placeholder="Seleccionar Escolaridad" autocomplete="off" required>
   <option value="">Seleccionar Escolaridad</option>
   <?php  foreach ($all_scho as $scho): ?>
   <option value="<?php echo (int)$scho['id'] ?>">
   <?php echo $scho['schol_name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  <td class="text-center" style="width: 10%;">
  <label for="sagreg_esco" class="control-label">Estado Civil:</label>
  <select type="number" class="form-control" name="sagreg_estciv" placeholder="Seleccionar Escolaridad" autocomplete="off" required>
   <option value="">Seleccionar Estado Civil</option>
   <?php  foreach ($all_civstat as $civstat): ?>
   <option value="<?php echo (int)$civstat['id'] ?>">
   <?php echo $civstat['civil_name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  <td class="text-center" style="width: 10%;">
  <label for="sagreg_nation" class="control-label">Nacionalidad:</label>
  <select type="number" class="form-control" name="sagreg_nation" placeholder="Seleccionar Nacionalidad" autocomplete="off" required>
   <option value="">Seleccionar Nacionalidad</option>
   <?php  foreach ($all_natio as $natio): ?>
   <option value="<?php echo (int)$natio['id'] ?>">
   <?php echo $natio['nation_name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  <td class="text-center" style="width: 10%;">
  <label for="sagreg_ent" class="control-label">Estado de Origen:</label>
  <select type="number" class="form-control" name="sagreg_ent" placeholder="Seleccionar Estado" autocomplete="off" required>
   <option value="">Seleccionar Estado</option>
   <?php  foreach ($all_enti as $entid): ?>
   <option value="<?php echo (int)$entid['id'] ?>">
   <?php echo $entid['state_name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>
</table>

<table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
<tr>
<td class="text-center" style="width: 10%;">
<label for="sagreg_domic" class="control-label">Calle:</label>
<input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="sagreg_domic" placeholder="Escriba La Calle" maxlength="50" autocomplete="off" required>
</td>

<td class="text-center" style="width: 4%;">
<label for="sagreg_nuex" class="control-label">Numero Externo:</label>
<input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="sagreg_nuex" placeholder="No. " maxlength="10" autocomplete="off" required>
</td>

<td class="text-center" style="width: 9%;">
<label for="sagreg_inter1" class="control-label">Entrecalles:</label>
<input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="sagreg_inter1" placeholder="Entrecalles" maxlength="50" autocomplete="off" required>

<label for="sagreg_inter2" class="control-label">y</label>
<input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="sagreg_inter2" placeholder="Entrecalles" maxlength="50" autocomplete="off" required>

</td>

<td class="text-center" style="width: 10%;">
<label for="sagreg_col" class="control-label">Colonia:</label>
<input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="sagreg_col" placeholder="Escriba la Colonia" maxlength="50" autocomplete="off" required>
</td>

<td class="text-center" style="width: 8%;">
  <label for="sagreg_muni" class="control-label">Municipio:</label>
  <select type="number" class="form-control" name="sagreg_muni" placeholder="Seleccionar Municipio" autocomplete="off" required>
   <option value="">Seleccionar Municipio</option>
   <?php  foreach ($all_munact as $munact): ?>
   <option value="<?php echo (int)$munact['id'] ?>">
   <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
   <?php endforeach; ?>
   </select>
  </td>
</tr>
</table>

<table class="table table-bordered table-striped">
 <tr>
 <td class="text-center" style="width: 20%;">
 <h3>Tramite Solicitado</h3>
  </td>
 </table>

<table class="table table-striped" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">

 
 <tr>
      <td class="text-center" style="width: 20%;">
        </td>

      <td class="text-center" style="width: 1%;">
      <h3>1</h3>
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="sagreg_activeact_1" class="control-label">Habilitar Campo 1:</u></label>
          <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="sagreg_activeact_1" value="1">
        </td>

      <td class="text-center" style="width: 15%;">
        <label for="act-ofi" class="control-label">Tramite:</label>
        <select type="number" class="form-control" id="checker1-1" name="sagreg_tipact_1" placeholder="Seleccionar Tramite" max="200" autocomplete="off" required disabled>
        <option value="">Seleccionar Tramite</option>
        <?php  foreach ($all_serv as $serv): ?>
        <option value="<?php echo (int)$serv['id'] ?>">
        <?php echo $serv['service_descrip'] ?> - Area: (<?php echo $serv['area_name'] ?>)</option>
        <?php endforeach; ?>
        </select>
        </td>

        <td class="text-center" style="width: 10%;">
        <label for="sagreg_gendX" class="control-label">Género:</label>
        <select type="number" class="form-control" id="checker2-1" name="sagreg_gen_1" placeholder="Seleccionar Genero" autocomplete="off" required disabled>
        <option value="">Seleccionar el Género</option>
        <?php  foreach ($all_gend as $gend): ?>
        <option value="<?php echo (int)$gend['id'] ?>">
        <?php echo $gend['gen_name'] ?></option>
        <?php endforeach; ?>
        </select>
        </td>

        <td class="text-center" style="width: 20%;">
      </td>
  </tr>

 <tr>
    <td class="text-center" style="width: 20%;">
      </td>

    <td class="text-center" style="width: 1%;">
    <h3>2</h3>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="sagreg_activeact_2" class="control-label">Habilitar Campo 2:</u></label>
        <input onchange="habilitar2(this.checked);" type="checkbox" id="check" name="sagreg_activeact_2" value="1">
      </td>

    <td class="text-center" style="width: 10%;">

      <label for="sagreg_tipact_2" class="control-label">Tipo de Tramite:</label>
      <select type="number" class="form-control" id="checker1-2" name="sagreg_tipact_2" placeholder="Seleccionar Tipo" max="200" autocomplete="off" disabled>
      <option value="">Seleccionar Tipo de Tramite</option>
      <?php  foreach ($all_serv as $serv): ?>
      <option value="<?php echo (int)$serv['id'] ?>">
      <?php echo $serv['service_descrip'] ?></option>
      <?php endforeach; ?>
      </select>

      <td class="text-center" style="width: 10%;">
        <label for="sagreg_gendX" class="control-label">Género:</label>
        <select type="number" class="form-control" id="checker2-2" name="sagreg_gen_2" placeholder="Seleccionar Genero" autocomplete="off" required disabled>
        <option value="">Seleccionar el Género</option>
        <?php  foreach ($all_gend as $gend): ?>
        <option value="<?php echo (int)$gend['id'] ?>">
        <?php echo $gend['gen_name'] ?></option>
        <?php endforeach; ?>
        </select>
        </td>

        <td class="text-center" style="width: 20%;">
      </td>
      </td>
  </tr>


 <tr>
 <td class="text-center" style="width: 20%;">
      </td>
    <td class="text-center" style="width: 1%;">
    <h3>3</h3>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="sagreg_activeact_3" class="control-label">Habilitar Campo 3:</u></label>
        <input onchange="habilitar3(this.checked);" type="checkbox" id="check" name="sagreg_activeact_3" value="1">
      </td>

    <td class="text-center" style="width: 10%;">
      <label for="sagreg_tipact_3" class="control-label">Tipo de Tramite:</label>
      <select type="number" class="form-control" id="checker1-3" name="sagreg_tipact_3" placeholder="Seleccionar Tipo" max="200" autocomplete="off" disabled required>
      <option value="">Seleccionar Tipo de Tramite</option>
      <?php  foreach ($all_serv as $serv): ?>
      <option value="<?php echo (int)$serv['id'] ?>">
      <?php echo $serv['service_descrip'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="sagreg_gendX" class="control-label">Género:</label>
        <select type="number" class="form-control" id="checker2-3" name="sagreg_gen_3" placeholder="Seleccionar Genero" autocomplete="off" required disabled>
        <option value="">Seleccionar el Género</option>
        <?php  foreach ($all_gend as $gend): ?>
        <option value="<?php echo (int)$gend['id'] ?>">
        <?php echo $gend['gen_name'] ?></option>
        <?php endforeach; ?>
        </select>
        </td>

        <td class="text-center" style="width: 20%;">
      </td>
</tr>

 <tr>
 <td class="text-center" style="width: 20%;">
      </td>
    <td class="text-center" style="width: 1%;">
    <h3>4</h3>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="sagreg_activeact_4" class="control-label">Habilitar Campo 4:</u></label>
        <input onchange="habilitar4(this.checked);" type="checkbox" id="check" name="sagreg_activeact_4" value="1">
      </td>

    <td class="text-center" style="width: 10%;">
      <label for="sagreg_tipact_4" class="control-label">Tipo de Tramite:</label>
      <select type="number" class="form-control" id="checker1-4" name="sagreg_tipact_4" placeholder="Seleccionar Tipo" max="200" autocomplete="off" disabled required>
      <option value="">Seleccionar Tipo de Tramite</option>
      <?php  foreach ($all_serv as $serv): ?>
      <option value="<?php echo (int)$serv['id'] ?>">
      <?php echo $serv['service_descrip'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="sagreg_gendX" class="control-label">Género:</label>
        <select type="number" class="form-control" id="checker2-4" name="sagreg_gen_4" placeholder="Seleccionar Genero" autocomplete="off" required disabled>
        <option value="">Seleccionar el Género</option>
        <?php  foreach ($all_gend as $gend): ?>
        <option value="<?php echo (int)$gend['id'] ?>">
        <?php echo $gend['gen_name'] ?></option>
        <?php endforeach; ?>
        </select>
        </td>

        <td class="text-center" style="width: 20%;">
      </td>
  </tr>

 <tr>
 <td class="text-center" style="width: 20%;">
      </td>
 <td class="text-center" style="width: 1%;">
 <h3>5</h3>
  </td>

  <td class="text-center" style="width: 5%;">
    <label for="sagreg_activeact_5" class="control-label">Habilitar Campo 5:</u></label>
    <input onchange="habilitar5(this.checked);" type="checkbox" id="check" name="sagreg_activeact_5" value="1">
  </td>

 <td class="text-center" style="width: 10%;">
  <label for="sagreg_tipact_5" class="control-label">Tipo de Tramite:</label>
  <select type="number" class="form-control" id="checker1-5" name="sagreg_tipact_5" placeholder="Seleccionar Tipo" max="200" autocomplete="off" disabled required>
   <option value="">Seleccionar Tipo de Tramite</option>
   <?php  foreach ($all_serv as $serv): ?>
   <option value="<?php echo (int)$serv['id'] ?>">
   <?php echo $serv['service_descrip'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  <td class="text-center" style="width: 10%;">
        <label for="sagreg_gendX" class="control-label">Género:</label>
        <select type="number" class="form-control" id="checker2-5" name="sagreg_gen_5" placeholder="Seleccionar Genero" autocomplete="off" required disabled>
        <option value="">Seleccionar el Género</option>
        <?php  foreach ($all_gend as $gend): ?>
        <option value="<?php echo (int)$gend['id'] ?>">
        <?php echo $gend['gen_name'] ?></option>
        <?php endforeach; ?>
        </select>
        </td>

        <td class="text-center" style="width: 20%;">
      </td>
  </tr>

</table>

<table class="table" style="border-collapse: collapse; width: 100%;">
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
    <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
  </td>
  <td class="text-center" style="width: 5%;">
    <button type="submit" name="11-add_fichcapt(fin)" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
  </td>

          </form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
