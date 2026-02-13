<?php  
//defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Edicion Orden';
  require_once('includes/load.php');
  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);

  page_require_level(9);
  $user = current_user();
  $all_photo      = find_all('media');
  $all_tact       = find_allactive('tip_act');
  $all_pact       = find_allactivedesc('priority');
  $all_munact     = find_allactive('municipality');
  $all_rela       = find_allactive('32_pro_relationship');
  $user_data      = $_SESSION["user_id"];
  $urank          = remove_junk(ucfirst($user['user_level']));
  $area           = remove_junk(ucfirst($user['user_dept']));
  $encus          = remove_junk(ucfirst($user['user_enc']));
  $uaenc          = remove_junk(ucfirst($user['user_enc']));
  $results        = join_32_table_o_edit('32_pro_ord_inu',$id_decry);
  $us_add         = remove_junk($results['us_add']);
  $id             = remove_junk($results['id']);
  $data_check_1   = remove_junk($results['data_check_1']);
  $pro_death      = remove_junk($results['pro_death']);

  $data_log_01    = remove_junk($results['first_mov']);
  $data_log_02    = remove_junk($results['last_mov']);
  $data_log_03    = remove_junk($results['us_attend']);
  $data_log_04    = remove_junk($results['attend_mov']);

  if($results['pro_death'] === '5'){
  $all_satact = find_allactive('state');
  $all_munact = find_allMunicipios('state_municipality');
  $results        = join_32_table_o2_edit('32_pro_ord_inu',$id_decry);

  }
  if($results['pro_death'] === '6'){
  $results        = join_32_table_o2_edit('32_pro_ord_inu',$id_decry);
  $all_contry     = find_all_A_O('country','country_name','ASC');
  $munic          = find_estado_32_help_estado($results['pro_state']);
  }




  $results_logs   = log_register_32('32_pro_ord_inu',$id_decry);



  $log_01    = remove_junk($results_logs['id']);
  $log_02    = remove_junk($results_logs['pro_tip']);
  $log_03    = remove_junk($results_logs['pro_death']);
  $log_04    = remove_junk($results_logs['pro_type_procedure']);
  $log_05    = remove_junk($results_logs['pro_section']);
  $log_06    = remove_junk($results_logs['pro_turn']);
  $log_07    = remove_junk($results_logs['pro_nom']);
  $log_08    = remove_junk($results_logs['pro_apepat']);
  $log_09    = remove_junk($results_logs['pro_apemat']);
  $log_10    = remove_junk($results_logs['data_check_1']);
  $log_11    = remove_junk($results_logs['pro_nom_dif']);
  $log_12    = remove_junk($results_logs['pro_apepat_dif']);
  $log_13    = remove_junk($results_logs['pro_apemat_dif']);
  $log_14    = remove_junk($results_logs['pro_nom_fam']);
  $log_15    = remove_junk($results_logs['pro_apepat_fam']);
  $log_16    = remove_junk($results_logs['pro_apemat_fam']);
  $log_17    = remove_junk($results_logs['pro_parent_fam']);
  $log_18    = remove_junk($results_logs['pro_folio']);
  $log_19    = remove_junk($results_logs['pro_cert']);
  $log_20    = remove_junk($results_logs['pro_price']);
  $log_21    = remove_junk($results_logs['pro_mun']);
  $log_22    = remove_junk($results_logs['pro_mortuary']);
  $log_23    = remove_junk($results_logs['pro_tip_mortuary']);
  $log_24    = remove_junk($results_logs['pro_name_pantheon']);
  $log_25    = remove_junk($results_logs['pro_solu']);
  $log_26    = remove_junk($results_logs['us_add']);
  $log_27    = remove_junk($results_logs['us_mod']);
  $log_28    = remove_junk($results_logs['us_attend']);
  $log_29    = remove_junk($results_logs['urank']);
  $log_30    = remove_junk($results_logs['us_are']);
  $log_31    = remove_junk($results_logs['check_delivery']);
  $log_32    = remove_junk($results_logs['fetch_delivery']);
  $log_33    = remove_junk($results_logs['active']);
  $log_34    = remove_junk($results_logs['first_mov']);
  $log_35    = remove_junk($results_logs['attend_mov']);
  $log_36    = remove_junk($results_logs['mod_mov']);
  $log_37    = remove_junk($results_logs['mod_count']);
  $log_38    = remove_junk($results_logs['last_mov']);
?>

<?php 
  if('32' === $user_data || '312' === $user_data || '238' === $user_data || '4' === $user_data){//Permisos Especiales
      echo'';
    }
    else{
      if($us_add === $user_data){
        echo'';
        }
        else{
        $session->msg('d','No tiene permiso para modificar, no ingreso esta solicitud.');
        redirect('32-control_data_inhumation',false);
        }
    }
?>

<?php
  if(isset($_POST['sumit'])){
  $req_fields = array('data-4');
   validate_fields($req_fields);
  
  if(empty($errors)){
    $id             = remove_junk($results['id']);
    $data_1       = remove_junk($db->escape($_POST['data-1']));//Folio Orden Inumacion X
    $data_2       = remove_junk($db->escape($_POST['data-2']));//No. Certificacion
    $data_3       = remove_junk($db->escape($_POST['data-3']));//Costo o precio
    $data_4       = remove_junk($db->escape($_POST['data-4']));//Nombre de Suscrito
    $data_5       = remove_junk($db->escape($_POST['data-5']));//APP Sus
    $data_6       = remove_junk($db->escape($_POST['data-6']));//APM Sus
  
    $data_select  = remove_junk($db->escape($_POST['data-select']));//Tipo de Fallecimiento

    if($data_select === '1')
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

    if($data_select === '2' || $data_select === '5' || $data_select === '6' )
    {
      $data_7     = remove_junk($db->escape($_POST['data-7']));//Nombre Difunto
      $data_8     = remove_junk($db->escape($_POST['data-8']));//APP Dif
      $data_9     = remove_junk($db->escape($_POST['data-9']));//APM Dif
    }


    $data_10  = remove_junk($db->escape($_POST['data-10']));//Nombre Familiar X
    $data_11  = remove_junk($db->escape($_POST['data-11']));//APP Fam X
    $data_12  = remove_junk($db->escape($_POST['data-12']));//APM Fam X
    $data_13  = '0';//remove_junk($db->escape($_POST['data-13']));//Telefono
    $data_14  = '0';//remove_junk($db->escape($_POST['data-14']));//Celular
    $data_15  = remove_junk($db->escape($_POST['data-15']));//Parentesco
    $data_16  = remove_junk($db->escape($_POST['data-16']));//Nombre Funeraria
    $data_17  = remove_junk($db->escape($_POST['data-17']));//Lugar 0 y 1
    $data_18  = remove_junk($db->escape($_POST['data-18']));//Nombre de Lugar
    $data_19  = remove_junk($db->escape($_POST['data-19']));//Municipio
    $data_20  = '0';//remove_junk($db->escape($_POST['data-20']));//Correo

    $data_22  = remove_junk($db->escape($_POST['date-delivery']));//Fecha de Entrega
    $data_log = (remove_junk($results['mod_count']));
    $data_count = (remove_junk($results['mod_count']) + 1);

    //$data_24  = remove_junk($db->escape($_POST['data-24']));
    //if(empty($data_24))
    //{
      //$data_22    = date('Y-m-d');//Fecha de entrega
      //$data_24_in = '0';
    //}
    //elseif($data_24 === '1')
    //{
      //$data_22     = remove_junk($db->escape($_POST['date-delivery']));//Fecha de entrega
      //$data_24_in  = remove_junk($db->escape($_POST['data-24']));
    //}

    $data_22    = date('Y-m-d');//Fecha de entrega
    $data_24_in = '0';

    $date     = make_date();
    $Log_1    = log_edit_32($id,$us_add,$user_data,$data_count,$data_log_01,$data_log_02,$data_log_03,$data_log_04);
    $Log_2    = log_mirrow_32('1',$log_01,$log_02,$log_03,$log_04,$log_05,$log_06,$log_07,$log_08,$log_09,$log_10,$log_11,$log_12,$log_13,$log_14,$log_15,$log_16,$log_17,$log_18,$log_19,$log_20,$log_21,$log_22,$log_23,$log_24,$log_25,$log_26,$log_27,$log_28,$log_29,$log_30,$log_31,$log_32,$log_33,$log_34,$log_35,$log_36,$log_37,$log_38);
    
    if($data_select === '5'){
    $data_30  = remove_junk($db->escape($_POST['data-30']));//Municipio

    $query  = "UPDATE 32_pro_ord_inu SET";
    $query .=" pro_cert='{$data_2}',pro_price='{$data_3}',pro_nom='{$data_4}',pro_apepat='{$data_5}',pro_apemat='{$data_6}',
    pro_nom_dif='{$data_7}',pro_apepat_dif='{$data_8}',pro_apemat_dif='{$data_9}',
    pro_parent_fam='{$data_15}',pro_mortuary='{$data_16}',pro_tip_mortuary='{$data_17}',pro_name_pantheon='{$data_18}',
    pro_mun='{$data_19}', pro_state='{$data_30}',pro_death='{$data_select}',fetch_delivery='{$data_22}',check_delivery='{$data_24_in}',us_mod='{$user_data}',
    last_mov='{$date}',us_are='32',pro_solu='6',active='1',data_check_1='$data_check',mod_count='$data_count'
    WHERE id ='{$id}' AND active = '1'";
    }elseif($data_select === '6'){

    $data_30  = remove_junk($db->escape($_POST['data-30']));//Estado/entidad
    $id_state_6 = $results['pro_state'];
    
    $query2  = "UPDATE 32_help_estado SET estado='{$data_30}' WHERE id ={$id_state_6}";
    $db->query($query2);

    $query  = "UPDATE 32_pro_ord_inu SET";
    $query .=" pro_cert='{$data_2}',pro_price='{$data_3}',pro_nom='{$data_4}',pro_apepat='{$data_5}',pro_apemat='{$data_6}',
    pro_nom_dif='{$data_7}',pro_apepat_dif='{$data_8}',pro_apemat_dif='{$data_9}',
    pro_parent_fam='{$data_15}',pro_mortuary='{$data_16}',pro_tip_mortuary='{$data_17}',pro_name_pantheon='{$data_18}',
    pro_mun='{$data_19}',pro_death='{$data_select}',fetch_delivery='{$data_22}',check_delivery='{$data_24_in}',us_mod='{$user_data}',
    last_mov='{$date}',us_are='32',pro_solu='6',active='1',data_check_1='$data_check',mod_count='$data_count'
    WHERE id ='{$id}' AND active = '1'";

    }else{
    $query  = "UPDATE 32_pro_ord_inu SET";
    $query .=" pro_cert='{$data_2}',pro_price='{$data_3}',pro_nom='{$data_4}',pro_apepat='{$data_5}',pro_apemat='{$data_6}',
    pro_nom_dif='{$data_7}',pro_apepat_dif='{$data_8}',pro_apemat_dif='{$data_9}',
    pro_parent_fam='{$data_15}',pro_mortuary='{$data_16}',pro_tip_mortuary='{$data_17}',pro_name_pantheon='{$data_18}',
    pro_mun='{$data_19}',pro_death='{$data_select}',fetch_delivery='{$data_22}',check_delivery='{$data_24_in}',us_mod='{$user_data}',
    last_mov='{$date}',us_are='32',pro_solu='6',active='1',data_check_1='$data_check',mod_count='$data_count'
    WHERE id ='{$id}' AND active = '1'";
    }
  

    if($db->query($query)){
      $Log_2 = log_mirrow_32('2',$log_01,$log_02,$data_select,$log_04,$log_05,$log_06,$data_4,$data_5,$data_6,$data_check,$data_7,$data_8,$data_9,$log_14,$log_15,$log_16,$data_15,$log_18,$data_2,$data_3,$data_19,$data_16,$data_17,$data_18,$log_25,$log_26,$user_data,$log_28,$log_29,$log_30,$data_24_in,$data_22,$log_33,$log_34,$log_35,$date,$data_count,$log_38);   
      $session->msg('s',"Datos de orden editados");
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

  if (item.id === 1999) {
    option.selected = true;
  }

  select.appendChild(option);
});
  }
  function setMuni(){
  const select = document.getElementById('municipio');
  console.log(select.value)
  }
  window.onload = function() {
   setMunicipios()
   setMuni()
  let municipio = document.getElementById("municipio");
  municipio.value = <?php echo (int)$results['pro_mun']?>

};
</script>


<div class="panel-body">
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>
  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default" style="background-color: #afadb7;">
  <div class="panel-heading">
  <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Agregar datos de Orden</span></strong>
</div>


<form method="post" action="32-edit_data_def?data=<?php echo $data_id?>" autocomplete="off" class="clearfix">
<table class="table"><?php//Titulo de Suscrito"?>
 <tr>
  <th class="text-center" style="width: 2%;">Tipo de Registro.</th>
 </tr>
</table>

<table class="table">
  <?php if($results['pro_death'] === '0'):?>
    <td class="text-center" style="width: 5%;">
      <fieldset>
        <div>
          <input type="radio" name="data-select" title="Habilitando el nombre pasara a ser (Muerte Fetal)" data-toggle="tooltip" value="1" required><label for="data-select">Muerte Fetal</label>
        </div>
        <div>
        <input type="radio" name="data-select" value="2"><label for="data-select">Fallecimiento</label>
        </div>
      </fieldset>
    </td>
  <?php endif;?>

  <?php if($results['pro_death'] === '1'):?>
    <td class="text-center" style="width: 5%;">
      <fieldset>
        <div>
          <input type="radio" name="data-select" title="Habilitando el nombre pasara a ser (Muerte Fetal)" data-toggle="tooltip" value="1" required checked><label for="data-select">Muerte Fetal</label>
        </div>
        <div>
        <input type="radio" name="data-select" value="2"><label for="data-select">Fallecimiento</label>
        </div>
      </fieldset>
    </td>
  <?php endif;?>

  <?php if($results['pro_death'] === '2'):?>
    <td class="text-center" style="width: 5%;">
      <fieldset>
        <div>
          <input type="radio" name="data-select" title="Habilitando el nombre pasara a ser (Muerte Fetal)" data-toggle="tooltip" value="1" required><label for="data-select">Muerte Fetal</label>
        </div>
        <div>
          <input type="radio" name="data-select" value="2" checked><label for="data-select">Fallecimiento</label>
        </div>
      </fieldset>
    </td>
  <?php endif;?>
    <?php if( $results['pro_death'] === '5'):?>
    <td class="text-center" style="width: 5%;">
      <fieldset>
        <div>
          <input type="radio" name="data-select" value="5" checked><label for="data-select">Fallecimiento Nacional</label>
        </div>
      </fieldset>
    </td>
  <?php endif;?>
  <?php if( $results['pro_death'] === '6'):?>
    <td class="text-center" style="width: 5%;">
      <fieldset>
        <div>
          <input type="radio" name="data-select" value="6" checked><label for="data-select">Fallecimiento Internacional</label>
        </div>
      </fieldset>
    </td>
  <?php endif;?>
</table>

<table class="table"><?php//Titulo de Suscrito"?>
 <tr>
  <th class="text-center" style="width: 2%;">Nombre de el Suscrito.</th>
 </tr>
</table>

<table class="table"><?PHP//Nombre Suscrito"?>
 <tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Nombre:</label>
    <input type="text" class="form-control" name="data-4" placeholder="Nombre" maxlength="40" value="<?php echo remove_junk($results['pro_nom']);?>" required>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-5" class="control-label">Apellido Paterno:</label>
    <input type="text" class="form-control" name="data-5" placeholder="Apellido Paterno" maxlength="40" value="<?php echo remove_junk($results['pro_apepat']);?>" required>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-6" class="control-label">Apellido Materno:</label>
    <input type="text" class="form-control" name="data-6" placeholder="Apellido Materno" maxlength="40" value="<?php echo remove_junk($results['pro_apemat']);?>" required>
  </td>
 </tr>
</table>

<table class="table">
  <tr>
  <?php if($vista === 'No'): //PRUEBA?>
    <td class="text-center" style="width: 10%;">
    <label for="data-13" class="control-label">Telefono: (Con Lada)</label>
    <input type="text" class="form-control text-center" id="phonetel" name="data-13" placeholder="(00) 00-00-00-00" maxlength="40" value="<?php echo remove_junk($results['pro_tel_fam']);?>">
    </td>

    <td class="text-center" style="width: 10%;">
    <label for="data-14" class="control-label">Celular:</label>
    <input type="text" class="form-control text-center" id="phonecel-1" name="data-14" placeholder="00-00-00-00-00" maxlength="40" value="<?php echo remove_junk($results['pro_cel_fam']);?>" required>
    </td>

    <td class="text-center" style="width: 10%;">
    <label for="data-20" class="control-label">Correo:</label>
    <input type="text" class="form-control text-center" name="data-20" placeholder="@correo.com" maxlength="60" value="<?php echo remove_junk($results['pro_mail_fam']);?>">
    </td>
    <?php endif;?>

    <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Parentesco:</label>
    <select type="number" class="form-control" name="data-15" placeholder="Seleccionar Municipio" max="200" required>
    <option value="">Seleccionar Parentesco</option>
    <?php  foreach ($all_rela as $relati): ?>
    <option value="<?php echo (int)$relati['id'] ?>" <?php if($results['pro_parent_fam'] === $relati['id']): echo "Selected"; endif; ?>>
    <?php echo $relati['name'] ?></option>
    <?php endforeach; ?>
    </select>
    </td>
  </tr>
</table>

<table class="table"><?php//Titulo de Difunto"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos de Difunto.</th>
 </tr>
</table>






<?php if($pro_death === '0'): ?>
<table class="table table-striped"><?PHP//Nombre Difunto"?>
 <tr>
  <td class="text-center" style="width: 5%;">
    <label for="data-check" class="control-label">Habilite si el difunto tiene nombre:</u></label>
    <input onchange="habilitar1(this.checked);" title="Habilite si cuenta con nombre o Desabilite para poner el nombre automatico de (Muerte Fetal)" data-toggle="tooltip" type="checkbox" id="check" name="data-check" <?php if($data_check_1 === "1"): echo "Checked"; endif; ?> value='1'>
  </td>
 
  <td class="text-center" style="width: 10%;">
    <label for="data-7" class="control-label">Nombre:</label>
        <input type="text" class="form-control" id="data-u-1" name="data-7" placeholder="Nombre" maxlength="40" value="<?php echo remove_junk($results['pro_nom_dif']);?>" required <?php if($data_check_1 === "0"): echo "disabled"; endif; ?>>
  </td>
    <td class="text-center" style="width: 10%;">
    <label for="data-8" class="control-label">Apellido Paterno:</label>
    <input type="text" class="form-control" id="data-u-2" name="data-8" placeholder="Apellido Paterno" maxlength="40" value="<?php echo remove_junk($results['pro_apepat_dif']);?>" required <?php if($data_check_1 === "0"): echo "disabled"; endif; ?>>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-9" class="control-label">Apellido Materno:</label>
    <input type="text" class="form-control" id="data-u-3" name="data-9" placeholder="Apellido Materno" maxlength="40" value="<?php echo remove_junk($results['pro_apemat_dif']);?>" required <?php if($data_check_1 === "0"): echo "disabled"; endif; ?>>
  </td>
 </tr>
</table>
<?php endif; ?>

  <?php if($results['pro_death'] === '2' || $results['pro_death'] === '5' || $results['pro_death'] === '6'):?>
<table class="table"><?PHP//Nombre Difunto"?>
 <tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-7" class="control-label">Nombre:</label>
        <input type="text" class="form-control" id="data-u-1" name="data-7" placeholder="Nombre" maxlength="40" value="<?php echo remove_junk($results['pro_nom_dif']);?>" required>
  </td>
    <td class="text-center" style="width: 10%;">
    <label for="data-8" class="control-label">Apellido Paterno:</label>
    <input type="text" class="form-control" id="data-u-2" name="data-8" placeholder="Apellido Paterno" maxlength="40" value="<?php echo remove_junk($results['pro_apepat_dif']);?>">
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-9" class="control-label">Apellido Materno:</label>
    <input type="text" class="form-control" id="data-u-3" name="data-9" placeholder="Apellido Materno" maxlength="40" value="<?php echo remove_junk($results['pro_apemat_dif']);?>">
  </td>
 </tr>
</table>
<?php endif; ?>

<table class="table"><?php//Datos Principales"?>

  <td class="text-center" style="width: 20%;">
    <label for="data-2" class="control-label">No. Certificado:</label>
    <input type="text" class="form-control " name="data-2" placeholder="Certificado" maxlength="18" value="<?php echo remove_junk($results['pro_cert']);?>" required>
  </td>

  <td class="text-center" style="width: 20%;">
    <label for="data-3">Costo (Sin agregar coma o punto):</label>
    <input type="text" class="text-center form-control decimales" name="data-3" placeholder="0.00" minlength="0" maxlength="30" value="<?php echo remove_junk($results['pro_price']);?>">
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
    <input type="text" class="form-control" name="data-16" placeholder="Nombre" maxlength="100" value="<?php echo remove_junk($results['pro_mortuary']);?>" required>
  </td>

  <?php if($results['pro_tip_mortuary'] === '1'):?>
    <td class="text-center" style="width: 5%;">
      <fieldset>
        <label>Lugar:</label>
        <div>
          <input type="radio" name="data-17" value="1" required checked><label for="data-17">Panteón</label>
        </div>
        <div>
          <input type="radio" name="data-17" value="2"><label for="data-17">Crematorio</label>
        </div>
      </fieldset>
    </td>
  <?php endif;?>

  <?php if($results['pro_tip_mortuary'] === '2'):?>
    <td class="text-center" style="width: 5%;">
      <fieldset>
        <label>Lugar:</label>
        <div>
          <input type="radio" name="data-17" value="1"><label for="data-17">Panteón</label>
        </div>
        <div>
          <input type="radio" name="data-17" value="2" checked><label for="data-17">Crematorio</label>
        </div>
      </fieldset>
    </td>
  <?php endif;?>

  <?php if($results['pro_death'] === '5'):?>
      <td class="text-center" style="width: 10%;">
    <label for="data-18" class="control-label">Nombre Lugar:</label>
    <input type="text" class="form-control" name="data-18" placeholder="Nombre" maxlength="100" value="<?php echo remove_junk($results['pro_name_pantheon']);?>" required>
  </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-30" class="control-label">Estado/Entidad: <?php $results['pro_state'] ?></label>
          <select id="state" onChange='setMunicipios()' type="number" class="form-control" name="data-30" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
        <option value="">Seleccionar Estado/Entidad</option>
        <?php  foreach ($all_satact as $statact): ?>
          <option value="<?php echo (int)$statact['id'] ?>" <?php if($results['pro_state'] === $statact['id']): echo "Selected"; endif; ?>>
               <?php echo $statact['state_name'] ?></option>

        <?php endforeach; ?>
        </select>
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-19" class="control-label">Municipio de Registro:</label>
          <select onChange='setMuni()' id="municipio" type="number" class="form-control" name="data-19" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
            <option value="">Selecionar un Municipio</option></option>
        </select>
        </td>

  <?php elseif($results['pro_death'] === '6'):?>
    
      <td class="text-center" style="width: 10%;">
    <label for="data-18" class="control-label">Nombre Lugar:</label>
    <input type="text" class="form-control" name="data-18" placeholder="Nombre" maxlength="100" value="<?php echo remove_junk($results['pro_name_pantheon']);?>" required>
  </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-30" class="control-label">Pais: <?php $results['pro_state'] ?></label>
          <select type="number" class="form-control" name="data-19" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
        <option value="">Seleccionar pais</option>
        <?php  foreach ($all_contry as $statact): ?>
          <option value="<?php echo (int)$statact['id'] ?>" <?php if($results['pro_mun'] === $statact['id']): echo "Selected"; endif; ?>>
               <?php echo $statact['country_name'] ?></option>

        <?php endforeach; ?>
        </select>
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-30" class="control-label">Estado/Entidad:</label>
          <input type="text" class="form-control" name="data-30" placeholder="Lugar del Pais" maxlength="100" value="<?php echo remove_junk(( $munic[0]['estado'] ))?>" required>

        </td>

  <?php else:?>
      <td class="text-center" style="width: 10%;">
    <label for="data-18" class="control-label">Nombre Lugar:</label>
    <input type="text" class="form-control" name="data-18" placeholder="Nombre" maxlength="100" value="<?php echo remove_junk($results['pro_name_pantheon']);?>" required>
  </td>

  <td class="text-center" style="width: 10%;">
    <label for="data-19" class="control-label">Municipio de Registro:</label>
    <select type="number" class="form-control" name="data-19" placeholder="Seleccionar Municipio" max="200" required>
   <option value="">Seleccionar Municipio</option>
   <?php  foreach ($all_munact as $munact): ?>
   <option value="<?php echo (int)$munact['id'] ?>" <?php if($results['pro_mun'] === $munact['id']): echo "Selected"; endif; ?>>
   <?php echo $munact['name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>
</tr>
</table>
  
  <?php endif;?>
<Table class="table">
<tr>
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
    <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
  </td>

  <td class="text-center" style="width: 5%;">
      <button type="submit" name="sumit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-pencil"></span>Editar</button>
  </td>


</tr>
</Table>

          </form>
         </div>
        </div>
      </div>


<?php include_once('layouts/footer.php'); ?>