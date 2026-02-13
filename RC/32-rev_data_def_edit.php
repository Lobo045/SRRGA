<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Edicion Orden';
  require_once('includes/load.php');
  page_require_level(9);
  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);

  $user     = current_user();
  $all_rela = find_allactive('32_pro_relationship');
  $useradd  = $_SESSION["user_id"];
  $urank    = remove_junk(ucfirst($user['user_level']));
  $area     = remove_junk(ucfirst($user['user_dept']));
  $uaenc    = remove_junk(ucfirst($user['user_enc']));
  $results  = join_32_table_o2_edit('32_pro_ord_inu',$id_decry);
  $id       = remove_junk($results['id']);
  $data_count = (remove_junk($results['mod_count']) + 1);

  $data_log_01    = remove_junk($results['first_mov']);
  $data_log_02    = remove_junk($results['last_mov']);
  $data_log_03    = remove_junk($results['us_attend']);
  $data_log_04    = remove_junk($results['attend_mov']);

  $results_logs  = log_register_32('32_pro_ord_inu',$id_decry);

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
  if(isset($_POST['sumit'])){
  $req_fields = array('data-21');
   validate_fields($req_fields);
  if(empty($errors)){
    $data_1   = remove_junk($db->escape($_POST['data-1']));//Folio Orden Inumacion X
    $data_2   = remove_junk($db->escape($_POST['data-2']));//No. Certificacion
    $data_3   = remove_junk($db->escape($_POST['data-3']));//Costo o precio
    $data_4   = remove_junk($db->escape($_POST['data-4']));//Nombre de Suscrito
    $data_5   = remove_junk($db->escape($_POST['data-5']));//APP Sus
    $data_6   = remove_junk($db->escape($_POST['data-6']));//APM Sus
    $data_7   = remove_junk($db->escape($_POST['data-7']));//Nombre Difunto
    $data_8   = remove_junk($db->escape($_POST['data-8']));//APP Dif
    $data_9   = remove_junk($db->escape($_POST['data-9']));//APM Dif
    $data_10  = remove_junk($db->escape($_POST['data-10']));//Nombre Familiar X
    $data_11  = remove_junk($db->escape($_POST['data-11']));//APP Fam X
    $data_12  = remove_junk($db->escape($_POST['data-12']));//APM Fam X
    $data_13  = remove_junk($db->escape($_POST['data-13']));//Telefono
    $data_14  = remove_junk($db->escape($_POST['data-14']));//Celular
    $data_15  = remove_junk($db->escape($_POST['data-15']));//Parentesco
    $data_16  = remove_junk($db->escape($_POST['data-16']));//Nombre Funeraria
    $data_17  = remove_junk($db->escape($_POST['data-17']));//Lugar 0 y 1
    $data_18  = remove_junk($db->escape($_POST['data-18']));//Nombre de Lugar
    $data_19  = remove_junk($db->escape($_POST['data-19']));//Municipio
    $data_20  = remove_junk($db->escape($_POST['data-20']));//Correo
    $data_21  = remove_junk($db->escape($_POST['data-21']));//Folio de Formato
    $date    = make_date();

    $Log_1    = log_edit_32($id,$useradd,$useradd,$data_count,$data_log_01,$data_log_02,$data_log_03,$data_log_04);
    $Log_2    = log_mirrow_32('1',$log_01,$log_02,$log_03,$log_04,$log_05,$log_06,$log_07,$log_08,$log_09,$log_10,$log_11,$log_12,$log_13,$log_14,$log_15,$log_16,$log_17,$log_18,$log_19,$log_20,$log_21,$log_22,$log_23,$log_24,$log_25,$log_26,$log_27,$log_28,$log_29,$log_30,$log_31,$log_32,$log_33,$log_34,$log_35,$log_36,$log_37,$log_38);
    $query  = "UPDATE 32_pro_ord_inu SET";
    $query .=" pro_folio='{$data_21}',us_attend='{$useradd}',attend_mov='{$date}',last_mov='{$date}',us_are='32',pro_solu='4',active='1',mod_count='$data_count' WHERE id ='{$id_decry}' AND pro_solu IN ('4') AND active = '1'"; 
    if($db->query($query)){
      $Log_2 = log_mirrow_32('2',$log_01,$og_02,$log_03,$log_04,$log_05,$log_06,$log_07,$log_08,$log_09,$log_10,$log_11,$log_12,$log_13,$log_14,$log_15,$log_16,$log_17,$data_21,$log_19,$log_20,$log_21,$log_22,$log_23,$log_24,$log_25,$log_26,$useradd,$useradd,$log_29,$log_30,$log_31,$log_32,$log_33,$log_34,$date,$date,$data_count,$log_38); 

      $session->msg('s',"Folio Editado");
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
		{// habilitamos
    document.getElementById("ipadm").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("ipadm").disabled=true;
		}
	}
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


<form method="post" action="32-rev_data_def_edit?data=<?php echo $data_id?>" class="clearfix">

<table class="table"><?php//Titulo de Suscrito"?>
 <tr>
  <th class="text-center" style="width: 2%;">Tramite.</th>
 </tr>
</table>

<table class="table"><?PHP//Fecha entrega"?>
 <tr>
  <td class="text-center" style="width: 10%;"></td>
  <td class="text-center" style="width: 10%;">
  <label for="data-25" class="control-label">Tipo:</label>
    <?php if($results['pro_type_procedure'] === '0'):?>
      <p class="form-view">Sin Tipo de Tramite</p>
    <?php endif;?>
    <?php if($results['pro_type_procedure'] === '1'):?>
      <p class="form-view">Defuncion Normal</p>
    <?php endif;?>
    <?php if($results['pro_type_procedure'] === '2'):?>
      <p class="form-view">Traslado Nacional e Internacional</p>
    <?php endif;?>
    <?php if($results['pro_type_procedure'] === '3'):?>
      <p class="form-view">Sin Tipo de Tramite</p>
    <?php endif;?>
  </td>
  <td class="text-center" style="width: 10%;"></td>
 </tr>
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
    <p class="form-view"><?php echo remove_junk($results['pro_nom']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-5" class="control-label">Apellido Paterno:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apepat']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-6" class="control-label">Apellido Materno:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apemat']);?></p>
  </td>
 </tr>
</table>

<table class="table">
  <tr>
  <?php if($vista === 'No'): //PRUEBA?>
    <td class="text-center" style="width: 10%;">
      <label for="data-13" class="control-label">Telefono: (Con Lada)</label>
      <p class="form-view"><?php echo remove_junk($results['pro_tel_fam']);?></p>
    </td>

    <td class="text-center" style="width: 10%;">
      <label for="data-14" class="control-label">Celular:</label>
      <p class="form-view"><?php echo remove_junk($results['pro_cel_fam']);?></p>
    </td>

    <td class="text-center" style="width: 10%;">
      <label for="data-20" class="control-label">Correo:</label>
      <p class="form-view"><?php echo remove_junk($results['pro_mail_fam']);?></p>
    </td>
  <?php endif; //PRUEBA?>

    <td class="text-center" style="width: 10%;">
      <label for="data-15" class="control-label">Parentesco:</label>
      <?php $parent = find_by_id('32_pro_relationship',$results['pro_parent_fam']); ?>
      <p class="form-view"><?php echo remove_junk($parent['name']);?></p>
    </td>
  </tr>
</table>

<table class="table"><?php//Titulo de Difunto"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos de Difunto.</th>
 </tr>
</table>

<table class="table"><?PHP//Nombre Difunto"?>
 <tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-7" class="control-label">Nombre:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_nom_dif']);?></p>
  </td>
    <td class="text-center" style="width: 10%;">
    <label for="data-8" class="control-label">Apellido Paterno:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apepat_dif']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-9" class="control-label">Apellido Materno:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apemat_dif']);?></p>
  </td>
 </tr>
</table>

<table class="table"><?php//Datos Principales"?>

  <td class="text-center" style="width: 20%;">
    <label for="data-2" class="control-label">No. Certificado:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_cert']);?></p>
  </td>

  <td class="text-center" style="width: 20%;">
    <label for="data-3">Costo (Sin agregar coma o punto):</label>
    <p class="form-view"><?php echo remove_junk($results['pro_price']);?></p>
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
    <p class="form-view"><?php echo remove_junk($results['pro_mortuary']);?></p>
  </td>

  <?php if($results['pro_tip_mortuary'] === '1'):?>
    <td class="text-center" style="width: 5%;">
    <label for="data-16" class="control-label">Lugar:</label>
      <p class="form-view">Panteón</p>
    </td>
  <?php endif;?>

  <?php if($results['pro_tip_mortuary'] === '2'):?>
    <td class="text-center" style="width: 5%;">
    <label for="data-16" class="control-label">Lugar:</label>
      <p class="form-view">Crematorio</p>
    </td>
  <?php endif;?>

  <td class="text-center" style="width: 10%;">
    <label for="data-18" class="control-label">Nombre Lugar:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_name_pantheon']);?></p>
  </td>


  <?php if($results['pro_death'] === '5'): ?>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Estado:</label>
    <?php $parent = find_by_id('state',$results['pro_state']); ?>
    <p class="form-view"><?php echo remove_junk($parent['state_name']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Municipio:</label>
    <?php $parent = find_by_id('state_municipality',$results['pro_mun']); ?>
    <p class="form-view"><?php echo remove_junk($parent['municipio']);?></p>
  </td>
</tr>
</table>
  <?php elseif($results['pro_death'] === '6'): ?>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Estado:</label>
    <?php $parent = find_by_id('32_help_estado',$results['pro_state']); ?>
    <p class="form-view"><?php echo remove_junk($parent['estado']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Municipio:</label>
    <?php $parent = find_by_id('country',$results['pro_mun']); ?>
    <p class="form-view"><?php echo remove_junk($parent['country_name']);?></p>
  </td>
</tr>
</table>
  <?php else: ?>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Parentesco:</label>
    <?php $parent = find_by_id('municipality',$results['pro_mun']); ?>
    <p class="form-view"><?php echo remove_junk($parent['name']);?></p>
  </td>
</tr>
</table>
  <?php endif ?>

<table class="table"><?php//Titulo de Familiar"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos de Formato de Orden de Inhumacion.</th>
 </tr>
</table>

<Table class="table">
  <td class="text-center" style="width: 20%;">
    <label for="data-2" class="control-label">Folio de Formato:</label>
    <input type="text" class="form-control form-number" name="data-21" placeholder="Ingresar Folio de Formato de Inhumacion" maxlength="40" autocomplete="on" value="<?php echo remove_junk($results['pro_folio']);?>" required>
  </td>
</Table>

<Table class="table">
<tr>
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
    <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
  </td>

  <td class="text-center" style="width: 5%;">
      <button type="submit" name="sumit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-triangle-bottom"></span>Editar Folio</button>
  </td>

</tr>
</Table>


          </form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
