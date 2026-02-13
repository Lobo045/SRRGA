<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Captura Orden';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page

  page_require_level(9);
  $user = current_user();
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $all_tact = find_allactive('tip_act');
  $all_pact = find_allactivedesc('priority');


  $all_munact = find_allactive('municipality');
  $all_contry = find_all_A_O('country','country_name','ASC');
  $all_state = find_all_A_O('state','state_name','ASC');
  $all_rela= find_allactive('32_pro_relationship');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $tip_select = $_GET['tip'];
  $pro_select = $_GET['pro'];


  // //check if tip select is 5 or anything else
  if($tip_select === '5'){
    $all_satact = find_allactive('state');
    $all_munact = find_allMunicipios('state_municipality');
  }

?>

<?php
  if(isset($_POST['32-add_data_def'])){
  $req_fields = array('data-4');
   validate_fields($req_fields);
  
  if(empty($errors)){
    $data_1   = remove_junk($db->escape($_POST['data-1']));//Folio Orden inhumación X
    $data_2   = remove_junk($db->escape($_POST['data-2']));//No. Certificacion
    $data_3   = remove_junk($db->escape($_POST['data-3']));//Costo o precio
    $data_4   = remove_junk($db->escape($_POST['data-4']));//Nombre de Suscrito
    $data_5   = remove_junk($db->escape($_POST['data-5']));//APP Sus
    $data_6   = remove_junk($db->escape($_POST['data-6']));//APM Sus

    if($tip_select === '1')
    {
      $data_check  = remove_junk($db->escape($_POST['data-check']));
      if(empty($data_check))
      {
        $data_check = '0';
        $data_7     = 'Muerte Fetal';//Nombre Difunto
        $data_8     = '(N/A)';//APP Dif
        $data_9     = '(N/A)';//APM Dif
      }
      if($data_check === '1')
      {
        $data_check = '1';
        $data_7     = remove_junk($db->escape($_POST['data-7']));//Nombre Difunto
        $data_8     = remove_junk($db->escape($_POST['data-8']));//APP Dif
        $data_9     = remove_junk($db->escape($_POST['data-9']));//APM Dif
      }
    }

    elseif($tip_select === '2' || $tip_select === '5' || $tip_select === '6')
    {
      $data_7   = remove_junk($db->escape($_POST['data-7']));//Nombre Difunto
      $data_8   = remove_junk($db->escape($_POST['data-8']));//APP Dif
      $data_9   = remove_junk($db->escape($_POST['data-9']));//APM Dif
    }

    elseif($tip_select === '3')
    {
      $data_check  = remove_junk($db->escape($_POST['data-check']));
      if(empty($data_check))
      {
        $data_check = '0';
        $data_7     = 'Miembro Corporal';//Nombre Difunto
        $data_8     = '(N/A)';//APP Dif
        $data_9     = '(N/A)';//APM Dif
      }
      if($data_check === '1')
      {
        $data_check = '1';
        $data_7     = remove_junk($db->escape($_POST['data-7']));//Nombre Difunto
        $data_8     = remove_junk($db->escape($_POST['data-8']));//APP Dif
        $data_9     = remove_junk($db->escape($_POST['data-9']));//APM Dif
      }
    }

    $data_10  = remove_junk($db->escape($_POST['data-10']));//Nombre Familiar X
    $data_11  = remove_junk($db->escape($_POST['data-11']));//APP Fam X
    $data_12  = remove_junk($db->escape($_POST['data-12']));//APM Fam X
    $data_13  = '0';// remove_junk($db->escape($_POST['data-13']));//Telefono Prueba
    $data_14  = '0';// remove_junk($db->escape($_POST['data-14']));//Celular Prueba
    $data_15  = remove_junk($db->escape($_POST['data-15']));//Parentesco
    $data_16  = remove_junk($db->escape($_POST['data-16']));//Nombre Funeraria
    $data_17  = remove_junk($db->escape($_POST['data-17']));//Lugar 0 y 1
    $data_18  = remove_junk($db->escape($_POST['data-18']));//Nombre de Lugar
    $data_19  = remove_junk($db->escape($_POST['data-19']));//Municipio
    $data_20  = '0';//remove_junk($db->escape($_POST['data-20']));//Correo Prueba


    $turn     = auto_turn();
    $trn      = $turn['pro_turn'];
    $sec      = 'H';
    $data_22  = ($trn+1);//Turno
    $data_23  = 'H';//Seccion 

    //$data_24  = remove_junk($db->escape($_POST['data-24']));
    //if(empty($data_24))
    //{
      //$data_21    = date('Y-m-d');//Fecha de entrega
      //$data_24_in = '0';
    //}
    //elseif($data_24 === '1')
    //{
      //$data_21     = remove_junk($db->escape($_POST['date-delivery']));//Fecha de entrega
      //$data_24_in  = remove_junk($db->escape($_POST['data-24']));
    //}

    $data_21    = date('Y-m-d');//Fecha de entrega
    $data_24_in = '0';
    $data_25    = $pro_select;


    if($tip_select === '5'){

    $data_30    = remove_junk($db->escape($_POST['data-30']));//Estado
    $date     = make_date();
    $query  ="INSERT INTO 32_pro_ord_inu (";
    $query .=" pro_type_procedure,pro_death,pro_cert,pro_price,pro_nom,pro_apepat,pro_apemat,pro_nom_dif,pro_apepat_dif,pro_apemat_dif,pro_parent_fam,pro_mortuary,pro_tip_mortuary,pro_name_pantheon,pro_mun,us_add,first_mov,us_are,pro_solu,active,fetch_delivery,pro_turn,pro_section,check_delivery,data_check_1, pro_state";
    $query .=") VALUES (";
    $query .="'{$data_25}','{$tip_select}','{$data_2}','{$data_3}','{$data_4}','{$data_5}','{$data_6}','{$data_7}','{$data_8}','{$data_9}','{$data_15}','{$data_16}','{$data_17}','{$data_18}','{$data_19}','{$useradd}','{$date}','32','1','1','{$data_21}','{$data_22}','{$data_23}','{$data_24_in}','{$data_check}', {$data_30}";
    $query .=")";

    }elseif($tip_select === '6'){

       
    $text_1    = remove_junk($db->escape($_POST['data-text1']));//text

    $query2  ="INSERT INTO 32_help_estado (estado) VALUES ('{$text_1}')";
    $db->query($query2);

    $estado_ID = get_32_help_estado_new();
    $estado_ID = $estado_ID[0]['id'];

    $date     = make_date();
    $query  ="INSERT INTO 32_pro_ord_inu (";
    $query .=" pro_type_procedure,pro_death,pro_cert,pro_price,pro_nom,pro_apepat,pro_apemat,pro_nom_dif,pro_apepat_dif,pro_apemat_dif,pro_parent_fam,pro_mortuary,pro_tip_mortuary,pro_name_pantheon,pro_mun,us_add,first_mov,us_are,pro_solu,active,fetch_delivery,pro_turn,pro_section,check_delivery,data_check_1, pro_state";
    $query .=") VALUES (";
    $query .="'{$data_25}','{$tip_select}','{$data_2}','{$data_3}','{$data_4}','{$data_5}','{$data_6}','{$data_7}','{$data_8}','{$data_9}','{$data_15}','{$data_16}','{$data_17}','{$data_18}','{$data_19}','{$useradd}','{$date}','32','1','1','{$data_21}','{$data_22}','{$data_23}','{$data_24_in}','{$data_check}', {$estado_ID}";
    $query .=")";

    }else {
    $date     = make_date();
    $query  ="INSERT INTO 32_pro_ord_inu (";
    $query .=" pro_type_procedure,pro_death,pro_cert,pro_price,pro_nom,pro_apepat,pro_apemat,pro_nom_dif,pro_apepat_dif,pro_apemat_dif,pro_parent_fam,pro_mortuary,pro_tip_mortuary,pro_name_pantheon,pro_mun,us_add,first_mov,us_are,pro_solu,active,fetch_delivery,pro_turn,pro_section,check_delivery,data_check_1";
    $query .=") VALUES (";
    $query .="'{$data_25}','{$tip_select}','{$data_2}','{$data_3}','{$data_4}','{$data_5}','{$data_6}','{$data_7}','{$data_8}','{$data_9}','{$data_15}','{$data_16}','{$data_17}','{$data_18}','{$data_19}','{$useradd}','{$date}','32','1','1','{$data_21}','{$data_22}','{$data_23}','{$data_24_in}','{$data_check}'";
    $query .=")";

    }

    //$query  = "INSERT INTO 32_pro_ord_inu (";
    //$query .=" pro_type_procedure,pro_death,pro_cert,pro_price,pro_nom,pro_apepat,pro_apemat,pro_nom_dif,pro_apepat_dif,pro_apemat_dif,pro_tel_fam,pro_cel_fam,pro_parent_fam,pro_mortuary,pro_tip_mortuary,pro_name_pantheon,pro_mun,pro_mail_fam,us_add,first_mov,us_are,pro_solu,active,fetch_delivery,pro_turn,pro_section,check_delivery,data_check_1";
    //$query .=") VALUES (";
    //$query .="'{$data_25}','{$tip_select}','{$data_2}','{$data_3}','{$data_4}','{$data_5}','{$data_6}','{$data_7}','{$data_8}','{$data_9}','{$data_13}','{$data_14}','{$data_15}','{$data_16}','{$data_17}','{$data_18}','{$data_19}','{$data_20}','{$useradd}','{$date}','32','1','1','{$data_21}','{$data_22}','{$data_23}','{$data_24_in}','{$data_check}'";
    //$query .=")";  
    if($db->query($query)){
      //$berry2 = log_solcapdef('Defuncion',$a_nom,$a_appat,$a_apmat,'1900-01-01',$a_fechreg,$date,$useradd);
      $session->msg('s',"Datos de orden agregado");
        redirect('32-control_data_inhumation', false);
    } else {
      $session->msg('d',' Lo siento, falló el registro.');
      redirect('32-control_data_inhumation', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('32-control_data_inhumation',false);
  }
 }
?>
<?php include_once('layouts/header.php'); ?>

<script>

	function habilitar1(value){
		if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-1").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-1").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-2").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-2").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-3").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-3").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-4").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-4").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-5").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-5").disabled=true;
		}
	}

</script>

        <script>
          function setMunicipios(){
          const state = document.getElementById('state');
          const select = document.getElementById('municipio');
          // console.log(state.value)
          municipio.disabled  = false 
            select.innerHTML = "";

          let listMun = <?php echo json_encode($all_munact); ?>;
          let filtered = listMun.filter(item => item.id_estado === state.value);

          filtered.forEach(item => {
            const option = document.createElement("option");
            option.value = item.id;      
            option.textContent = item.municipio;
            select.appendChild(option);
          });
          }
          function setMuni(){
          const select = document.getElementById('municipio');
          console.log(select.value)

          }
        </script>

<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<div class="row"><div class="col-md-12">
  <div class="panel panel-default" style="background-color: #afadb7;">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Agregar datos para Orden</span></strong>
    </div>

    <form method="post" action="32-add_data_def?tip=<?php echo remove_junk($tip_select);?>&pro=<?php echo remove_junk($pro_select);?>" class="clearfix">
      <table class="table"><?php//Titulo de Suscrito"?>
      <tr>
        <th class="text-center" style="width: 2%;">Nombre de el Suscrito.</th>
      </tr>
      </table>

      <table class="table"><?PHP//Nombre Suscrito"?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Nombre:</label>
          <input type="text" class="form-control" name="data-4" placeholder="Nombre" maxlength="40" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Apellido Paterno:</label>
          <input type="text" class="form-control" name="data-5" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-6" class="control-label">Apellido Materno:</label>
          <input type="text" class="form-control" name="data-6" placeholder="Apellido Materno" maxlength="40" autocomplete="off" required>
        </td>
      </tr>
      </table>

      <table class="table">
        <tr>
          <?php if($vista === 'No'): //Prueba?>
          <td class="text-center" style="width: 10%;">
          <label for="data-13" class="control-label">Telefono: (Con Lada)</label>
          <input type="text" class="form-control text-center" id="phonetel" name="data-13" placeholder="(00) 00-00-00-00" maxlength="40" autocomplete="off">
          </td>

          <td class="text-center" style="width: 10%;">
          <label for="data-14" class="control-label">Celular:</label>
          <input type="text" class="form-control text-center" id="phonecel-1" name="data-14" placeholder="00-00-00-00-00" maxlength="40" autocomplete="off" required>
          </td>

          <td class="text-center" style="width: 10%;">
          <label for="data-20" class="control-label">Correo:</label>
          <input type="text" class="form-control text-center" name="data-20" placeholder="@correo.com" maxlength="60" autocomplete="off">
          </td>
          <?php endif; ?>

          <td class="text-center" style="width: 10%;">
          <label for="data-15" class="control-label">Parentesco: (Pendiente)</label>
          <select type="number" class="form-control" name="data-15" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
          <option value="">Seleccionar Parentesco</option>
          <?php  foreach ($all_rela as $relati): ?>
          <option value="<?php echo (int)$relati['id'] ?>">
          <?php echo $relati['name'] ?></option>
          <?php endforeach; ?>
          </select>
          </td>
        </tr>
      </table>

      <?php if($tip_select === '1'): ?>
        <table class="table"><?php//Titulo de Difunto"?>
        <tr>
          <th class="text-center" style="width: 2%;">Datos de Muerte.</th>
        </tr>
        </table>
      <?php endif;?>

      <?php if($tip_select === '3'): ?>
        <table class="table"><?php//Titulo de Difunto"?>
        <tr>
          <th class="text-center" style="width: 2%;">Datos del Miembro Corporal.</th>
        </tr>
        </table>
      <?php endif;?>

      <?php if($tip_select === '3'): // Se inhabilita muerte fetal no cuenta con Nombre?>
        <table class="table table-striped"><?PHP//Nombre Difunto"?>
        <tr>
          <td class="text-center" style="width: 5%;">
            <label for="data-check" class="control-label">Habilite:</u></label>
            <input onchange="habilitar1(this.checked);" title="Habilite si el miembro corporal cuenta con el nombre al que le pertenece" data-toggle="tooltip" type="checkbox" id="check" name="data-check" value='1'>
          </td>
        
          <td class="text-center" style="width: 10%;">
            <label for="data-7" class="control-label">Nombre a quien le pertenece el Miembro:</label>
                <input type="text" class="form-control" id="data-u-1" name="data-7" placeholder="Nombre" maxlength="40"  value="" required disabled>
          </td>
            <td class="text-center" style="width: 10%;">
            <label for="data-8" class="control-label">Apellido Paterno:</label>
            <input type="text" class="form-control" id="data-u-2" name="data-8" placeholder="Apellido Paterno" maxlength="40"  value="" required disabled>
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="data-9" class="control-label">Apellido Materno:</label>
            <input type="text" class="form-control" id="data-u-3" name="data-9" placeholder="Apellido Materno" maxlength="40"  value="" required disabled>
          </td>
        </tr>
        </table>
      <?php endif; ?>

      <?php if($tip_select === '2'): ?>
        <table class="table"><?php//Titulo de Difunto"?>
        <tr>
          <th class="text-center" style="width: 2%;">Datos de Difunto.</th>
        </tr>
        </table>
      <?php endif; ?>

      <?php if($tip_select === '2'): ?>
        <table class="table"><?PHP//Nombre Difunto"?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="data-7" class="control-label">Nombre:</label>
                <input type="text" class="form-control" name="data-7" placeholder="Nombre" maxlength="40" autocomplete="off" required>
          </td>
            <td class="text-center" style="width: 10%;">
            <label for="data-8" class="control-label">Apellido Paterno:</label>
            <input type="text" class="form-control" name="data-8" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" required>
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="data-9" class="control-label">Apellido Materno:</label>
            <input type="text" class="form-control" name="data-9" placeholder="Apellido Materno" maxlength="40" autocomplete="off" required>
          </td>
        </tr>
        </table>
      <?php endif; ?>

      <?php if($tip_select === '5' || $tip_select === '6'): ?>
        <table class="table"><?php//Titulo de Difunto"?>
        <tr>
          <th class="text-center" style="width: 2%;">Datos de Difunto.</th>
        </tr>
        </table>
      <?php endif; ?>

      <?php if($tip_select === '5' || $tip_select === '6'): ?>
        <table class="table"><?PHP//Nombre Difunto"?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="data-7" class="control-label">Nombre:</label>
                <input type="text" class="form-control" name="data-7" placeholder="Nombre" maxlength="40" autocomplete="off" required>
          </td>
            <td class="text-center" style="width: 10%;">
            <label for="data-8" class="control-label">Apellido Paterno:</label>
            <input type="text" class="form-control" name="data-8" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" required>
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="data-9" class="control-label">Apellido Materno:</label>
            <input type="text" class="form-control" name="data-9" placeholder="Apellido Materno" maxlength="40" autocomplete="off" required>
          </td>
        </tr>
        </table>
      <?php endif; ?>
      

      <table class="table"><?php//Datos Principales"?>
        <td class="text-center" style="width: 20%;">
          <label for="data-2" class="control-label">No. Certificado:</label>
          <input type="text" class="form-control" name="data-2" placeholder="Certificado" maxlength="18" autocomplete="off" autocomplete="off" required>
        </td>

        <td class="text-center" style="width: 20%;">
          <label for="data-3">Costo (Sin agregar coma o punto):</label>
          <input type="text" class="text-center form-control decimales" name="data-3" placeholder="0.00" minlength="0" maxlength="30" autocomplete="off" value="<?php echo remove_junk($data_i_2['format_pre']);?>">
        </td>
      </table>

      <table class="table"><?php//Titulo de Familiar"?>
      <tr>
        <th class="text-center" style="width: 2%;">Datos Funeraria.</th>
      </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="data-16" class="control-label">Nombre de Funeraria:</label>
            <input type="text" class="form-control" name="data-16" placeholder="Nombre" maxlength="100"  required>
          </td>

          <td class="text-center" style="width: 5%;">
            <fieldset>
              <label>Lugar:</label>
              <div>
                <input type="radio" name="data-17" value="1" required><label for="data-17">Panteón</label>
              </div>
              <div>
                <input type="radio" name="data-17" value="2"><label for="data-17">Crematorio</label>
              </div>
            </fieldset>
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="data-18" class="control-label">Nombre Lugar:</label>
            <input type="text" class="form-control" name="data-18" placeholder="Nombre" maxlength="100"  required>
          </td>

          <?php if($tip_select === '5'): ?>
'          <td class="text-center" style="width: 10%;">
            <label for="data-30" class="control-label">Estado/Entidad:</label>
            <select id="state" onChange='setMunicipios()' type="number" class="form-control" name="data-30" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
          <option value="">Seleccionar Estado/Entidad</option>
          <?php  foreach ($all_satact as $statact): ?>
          <option value="<?php echo (int)$statact['id'] ?>">
          <?php echo $statact['state_name'] ?> (<?php echo $statact['id'] ?>)</option>
          <?php endforeach; ?>
          </select>
          </td>

          <?php if($pro_select === '1' || $pro_select === '4'): ?>
          <td class="text-center" style="width: 10%;">
            <label for="data-19" class="control-label">Municipio de Registro:</label>
            <select onChange='setMuni()' id="municipio" type="number" class="form-control" name="data-19" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
              <option value="">Selecionar un Municipio</option></option>
          </select>
          </td>
          <?php endif; ?>'
          <?php endif; ?>

          <?php if(($pro_select === '1' || $pro_select === '4') && $tip_select !== '5'): ?>
          <td class="text-center" style="width: 10%;">
            <label for="data-19" class="control-label">Municipio de Registro:</label>
            <select id="municipio" type="number" class="form-control" name="data-19" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
          <option  value="">Seleccionar Municipio</option>
          <?php  foreach ($all_munact as $munact): ?>
          <option value="<?php echo (int)$munact['id'] ?>">
          <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
          <?php endforeach; ?>
          </select>
          </td>
          <?php endif; ?>


          <?php if($pro_select === '2'): ?>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Muestra (Traslados-No configurado)</label>
            <label for="data-X" class="control-label">Estado de Registro:</label>
            <select type="number" class="form-control" name="data-X" placeholder="Seleccionar Municipio" max="200"  required>
            <option value="">Seleccionar estado</option>
            <?php  foreach ($all_state as $state): ?>
            <option value="<?php echo (int) $state['id'] ?>">
            <?php echo $state['state_name'] ?></option>
            <?php endforeach; ?>
            </select>
          </td>
          <?php endif; ?>

          <?php if($tip_select === '6'): ?>
          <td class="text-center" style="width: 10%;">
            <label for="data-19" class="control-label">Pais de Registro:</label>
            <select type="number" class="form-control" name="data-19" placeholder="Seleccionar Municipio" max="200"  required>
            <option value="">Seleccionar Pais</option>
            <?php  foreach ($all_contry as $county): ?>
            <option value="<?php echo (int)$county['id'] ?>">
            <?php echo $county['country_name'] ?></option>
            <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="data-text1" class="control-label">Estado:</label>
            <input type="text" class="form-control" name="data-text1" placeholder="Nombre" maxlength="100" required>
          </td>
          <?php endif; ?>
        </tr>
      </table>

      <?php
        //<table class="table"><x?php//Titulo de Familiar"?x>
        //<tr>
          //<th class="text-center" style="width: 2%;">Datos Entrega.</th>
        //</tr>
        //</table>

        //<table class="table">
        //<tr>
          //<td class="text-center" style="width: 20%;"></td>
          //<td class="text-center" style="width: 10%;">
            //<label for="data-24" class="control-label">El usuario acepta otra fecha de entrega:</u></label>
            //<input onchange="habilitar1(this.checked);" title="Si: Habilite, No: no marque la casilla, la entrega se marca como hoy" data-toggle="tooltip" type="checkbox" id="check" name="data-24" value='1'>
          //</td>
          //<td class="text-center" style="width: 20%;">
            //<label for="date-delivery" class="control-label">Fecha Entrega:</label>
            //<input type="date" class="form-control text-center" name="date-delivery" id="data-u-1" placeholder="Fecha Entrega" autocomplete="off" min="1800-01-01" max="2050-01-01" required disabled>
          //</td>
          //<td class="text-center" style="width: 20%;"></td>
        //</tr>
        //</table>
      ?>

      <Table class="table">
        <tr>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          </td>
          <td class="text-center" style="width: 5%;">
              <button type="submit" name="32-add_data_def" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-saved"></span>Guardar</button>
          </td>
        </tr>
      </Table>
    </form>

  </div>
</div></div>

      <?php if($tip_select === '5'): ?>
        <script>
          const municipio = document.getElementById('municipio');
          console.log(municipio)
          municipio.disabled  = true
        </script>
      <?php endif; ?>

<?php include_once('layouts/footer.php'); ?>
