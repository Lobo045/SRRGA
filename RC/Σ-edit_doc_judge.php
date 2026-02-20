<?php
  $page_title = 'Agregar Solicitud';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Σ-a-data.php');
  
  //$recent_doc = find_recent_product_added('4');
  $recent_doc   = join_docs_table_recent_Δ();
  $all_concept  = find_d_type_concept('1');
  $all_depend   = find_all_A_O('d_dependencies','dep_name','ASC');
  $all_typedoc  = find_allactive('d_type_doc');
  $year_input   = date('Y');
  $year_input_1 = ($year_input-1);
  $year_input_2 = ($year_input-2);
  $year_input_3 = ($year_input-3);
  $year_input_4 = ($year_input-4);

  $actos = ["NACIMIENTO","MATRIMONIO","DIVORCIO","DEFUNCION","RECONOCIMIENTO"];
  $user = current_user();
  $userid = remove_junk(ucfirst($user['id']));
  
  $person_info = ¤_get_by_binnacle($doc_edit['id']);

?>

<?php 
$data_03_s = remove_junk($db->escape($_POST['data-03-s'])); //Departamento asignado del procedimiento a atender  
$data_acto = find_acto_Σ($data_03_s);
foreach ($data_acto as $dact):?>
  <?php $data_03 = remove_junk($dact['tip_acto']);?>
<?php endforeach; ?>

<?php 
  if(!$doc_edit || $doc_edit['check_inhab'] == '1'){
    $session->msg("d","No se encuentra la información solicitada.");
    redirect('Σ-control_data_requests',false);
  }
?>

<?php
$record   = remove_junk($doc_edit['record']);
  if(isset($_POST['Σ-edit_doc_judge?data='.$data_id.'&select='.$data_select])){
    $req_fields = array('data-04','data-05','data-06');
    validate_fields($req_fields);
    if(empty($errors)){
      $id_m = $doc_edit['id'];
      $tpro_m = $doc_edit['tip_process'];
      if($tpro_m === '1'){
        $data_03 = $data_03; //tipo de Acto N,D,M,Div,Rec,Ado
        $data_04 = encri_d_form(remove_junk($db->escape($_POST['data-04']))); //Nombre Sol
        $data_05 = encri_d_form(remove_junk($db->escape($_POST['data-05']))); //Apellido Pat Sol
        $data_06 = encri_d_form(remove_junk($db->escape($_POST['data-06']))); //Apellido Mat Sol
        $data_name_check = remove_junk($db->escape($_POST['data-name-c'])); //Check
          if(empty($data_name_check)){
            //Nombre Igual
            $check_name = '0';
            $data_07 = encri_d_form(remove_junk($db->escape($_POST['data-04']))); //Nombre Documento
            $data_08 = encri_d_form(remove_junk($db->escape($_POST['data-05']))); //Apellido Pat Doc
            $data_09 = encri_d_form(remove_junk($db->escape($_POST['data-06']))); //Apellido Mat Doc
          }
          if($data_name_check === '1'){
            //Nombre Diferente
            $check_name = '1';
            $data_07 = encri_d_form(remove_junk($db->escape($_POST['data-07']))); //Nombre Documento
            $data_08 = encri_d_form(remove_junk($db->escape($_POST['data-08']))); //Apellido Pat Doc
            $data_09 = encri_d_form(remove_junk($db->escape($_POST['data-09']))); //Apellido Mat Doc
          }
        $data_10 = encri_d_form(remove_junk($db->escape($_POST['data-10']))); //Numero de expediente interno (0000)
        $data_11 = NULL; //Numero de expediente Judicial (0000/2024)
        $data_15 = NULL; //Numero de Boleta
        $data_16 = encri_d_form(remove_junk($db->escape($_POST['data-16']))); //Detalle explicado que esta Incorrecto
        $data_17 = encri_d_form(remove_junk($db->escape($_POST['data-17']))); //Detalle explicado que esta Correcto
        $data_18 = encri_d_form(remove_junk($db->escape($_POST['data-18']))); //Telefono de Contacto
        $data_19 = NULL; //Cadena de SIRABI
        $data_20 = encri_d_form(remove_junk($db->escape($_POST['data-20']))); //Folio de Boleta de Pago
        $data_21 = NULL; //Folio de Verificacion de Pago
        $data_22 = NULL; //Usuario que Modifica
        $data_23 = NULL; //Fecha de edicion de la solicitud o cambios realizados
        $data_24 = NULL; //Departamento que Edito
        $data_25 = NULL; //Usuario que atiende
        $data_26 = NULL; //Fecha de Atencion de la solicitud
        $data_27 = NULL; //Departamento que atendio
        $data_28 = NULL; //Lo que Realizaron escrito
        $data_29 = $usid; //Usuario que agrega la solicitud
        $data_30 = $depto; //Departamento que agrega la Solicitud
        $data_31 = $date; //Primera fecha de movimiento de ingreso
        $data_32 = $date; //Ultima fecha de movimiento
        $data_33 = NULL; //Fecha de asignacion
        $data_34 = NULL; //Usuario que asigna
        $data_35 = '0';//remove_junk($db->escape($_POST['data-35'])); //Departamento asignado del procedimiento a atender
        $data_36 = NULL; //Revision de que el usuario lo Inhabilita
        $data_37 = NULL; //Detalle de Inhablilitado
        $data_38 = NULL; //Fecha cuando se Inhabilito
        $data_39 = '1'; //Vista en las ventanas
        $data_40 = '1'; //doc_sol
      }
      if($tpro_m === '2'){
        $data_03 = $data_03; //tipo de Acto N,D,M,Div,Rec,Ado
        $data_04 = encri_d_form(remove_junk($db->escape($_POST['data-04']))); //Nombre Sol
        $data_05 = encri_d_form(remove_junk($db->escape($_POST['data-05']))); //Apellido Pat Sol
        $data_06 = encri_d_form(remove_junk($db->escape($_POST['data-06']))); //Apellido Mat Sol
        $data_name_check = remove_junk($db->escape($_POST['data-name-c'])); //Check
          if(empty($data_name_check)){
            //Nombre Igual
            $check_name = '0';
            $data_07 = encri_d_form(remove_junk($db->escape($_POST['data-04']))); //Nombre Documento
            $data_08 = encri_d_form(remove_junk($db->escape($_POST['data-05']))); //Apellido Pat Doc
            $data_09 = encri_d_form(remove_junk($db->escape($_POST['data-06']))); //Apellido Mat Doc
          }
          if($data_name_check === '1'){
            //Nombre Diferente
            $check_name = '1';
            $data_07 = encri_d_form(remove_junk($db->escape($_POST['data-07']))); //Nombre Documento
            $data_08 = encri_d_form(remove_junk($db->escape($_POST['data-08']))); //Apellido Pat Doc
            $data_09 = encri_d_form(remove_junk($db->escape($_POST['data-09']))); //Apellido Mat Doc
          }
        $data_10 = encri_d_form(remove_junk($db->escape($_POST['data-10']))); //Numero de expediente interno (0000)
        $data_11 = encri_d_form(remove_junk($db->escape($_POST['data-11']))); //Numero de expediente Judicial (0000/2024)
        $data_15 = NULL; //Numero de Boleta
        $data_16 = encri_d_form(remove_junk($db->escape($_POST['data-16']))); //Detalle explicado que esta Incorrecto
        $data_17 = encri_d_form(remove_junk($db->escape($_POST['data-17']))); //Detalle explicado que esta Correcto
        $data_18 = encri_d_form(remove_junk($db->escape($_POST['data-18']))); //Telefono de Contacto
        $data_19 = NULL; //Cadena de SIRABI
        $data_20 = encri_d_form(remove_junk($db->escape($_POST['data-20']))); //Folio de Boleta de Pago
        $data_21 = encri_d_form(remove_junk($db->escape($_POST['data-21'])));
        $data_22 = NULL; //Usuario que Modifica
        $data_23 = NULL; //Fecha de edicion de la solicitud o cambios realizados
        $data_24 = NULL; //Departamento que Edito
        $data_25 = NULL; //Usuario que atiende
        $data_26 = NULL; //Fecha de Atencion de la solicitud
        $data_27 = NULL; //Departamento que atendio
        $data_28 = NULL; //Lo que Realizaron escrito
        $data_29 = $usid; //Usuario que agrega la solicitud
        $data_30 = $depto; //Departamento que agrega la Solicitud
        $data_31 = $date; //Primera fecha de movimiento de ingreso
        $data_32 = $date; //Ultima fecha de movimiento
        $data_33 = NULL; //Fecha de asignacion
        $data_34 = NULL; //Usuario que asigna
        $data_35 = '0';// remove_junk($db->escape($_POST['data-35'])); //Departamento asignado del procedimiento a atender
        $data_36 = NULL; //Revision de que el usuario lo Inhabilita
        $data_37 = NULL; //Detalle de Inhablilitado
        $data_38 = NULL; //Fecha cuando se Inhabilito
        $data_39 = '1'; //Vista en las ventanas
        $data_40 = '1'; //doc_sol
      }
      if($tpro_m === '3'){
        $data_03 = $data_03; //tipo de Acto N,D,M,Div,Rec,Ado
        $data_04 = encri_d_form(remove_junk($db->escape($_POST['data-04']))); //Nombre Sol
        $data_05 = encri_d_form(remove_junk($db->escape($_POST['data-05']))); //Apellido Pat Sol
        $data_06 = encri_d_form(remove_junk($db->escape($_POST['data-06']))); //Apellido Mat Sol
        $data_name_check = remove_junk($db->escape($_POST['data-name-c'])); //Check
          if(empty($data_name_check)){
            //Nombre Igual
            $check_name = '0';
            $data_07 = encri_d_form(remove_junk($db->escape($_POST['data-04']))); //Nombre Documento
            $data_08 = encri_d_form(remove_junk($db->escape($_POST['data-05']))); //Apellido Pat Doc
            $data_09 = encri_d_form(remove_junk($db->escape($_POST['data-06']))); //Apellido Mat Doc
          }
          if($data_name_check === '1'){
            //Nombre Diferente
            $check_name = '1';
            $data_07 = encri_d_form(remove_junk($db->escape($_POST['data-07']))); //Nombre Documento
            $data_08 = encri_d_form(remove_junk($db->escape($_POST['data-08']))); //Apellido Pat Doc
            $data_09 = encri_d_form(remove_junk($db->escape($_POST['data-09']))); //Apellido Mat Doc
          }
        $data_10 = encri_d_form(remove_junk($db->escape($_POST['data-10']))); //Numero de expediente interno (0000)
        $data_11 = encri_d_form(remove_junk($db->escape($_POST['data-11']))); //Numero de expediente Judicial (0000/2024)
        $data_15 = NULL; //Numero de Boleta
        $data_16 = encri_d_form(remove_junk($db->escape($_POST['data-16']))); //Detalle explicado que esta Incorrecto
        $data_17 = encri_d_form(remove_junk($db->escape($_POST['data-17']))); //Detalle explicado que esta Correcto
        $data_18 = encri_d_form(remove_junk($db->escape($_POST['data-18']))); //Telefono de Contacto
        $data_19 = NULL; //Cadena de SIRABI
        $data_20 = encri_d_form(remove_junk($db->escape($_POST['data-20']))); //Folio de Boleta de Pago
        $data_21 = NULL; //Folio de Verificacion de Pago
        $data_22 = NULL; //Usuario que Modifica
        $data_23 = NULL; //Fecha de edicion de la solicitud o cambios realizados
        $data_24 = NULL; //Departamento que Edito
        $data_25 = NULL; //Usuario que atiende
        $data_26 = NULL; //Fecha de Atencion de la solicitud
        $data_27 = NULL; //Departamento que atendio
        $data_28 = NULL; //Lo que Realizaron escrito
        $data_29 = $usid; //Usuario que agrega la solicitud
        $data_30 = $depto; //Departamento que agrega la Solicitud
        $data_31 = $date; //Primera fecha de movimiento de ingreso
        $data_32 = $date; //Ultima fecha de movimiento
        $data_33 = NULL; //Fecha de asignacion
        $data_34 = NULL; //Usuario que asigna
        $data_35 = '0';//remove_junk($db->escape($_POST['data-35'])); //Departamento asignado del procedimiento a atender
        $data_36 = NULL; //Revision de que el usuario lo Inhabilita
        $data_37 = NULL; //Detalle de Inhablilitado
        $data_38 = NULL; //Fecha cuando se Inhabilito
        $data_39 = '1'; //Vista en las ventanas
        $data_40 = '1'; //doc_sol
      }
      if($tpro_m === '4'){
        $data_03 = $data_03; //tipo de Acto N,D,M,Div,Rec,Ado
        $data_04 = encri_d_form(remove_junk($db->escape($_POST['data-04']))); //Nombre Sol
        $data_05 = encri_d_form(remove_junk($db->escape($_POST['data-05']))); //Apellido Pat Sol
        $data_06 = encri_d_form(remove_junk($db->escape($_POST['data-06']))); //Apellido Mat Sol
        $data_name_check = remove_junk($db->escape($_POST['data-name-c'])); //Check
          if(empty($data_name_check)){
            //Nombre Igual
            $check_name = '0';
            $data_07 = encri_d_form(remove_junk($db->escape($_POST['data-04']))); //Nombre Documento
            $data_08 = encri_d_form(remove_junk($db->escape($_POST['data-05']))); //Apellido Pat Doc
            $data_09 = encri_d_form(remove_junk($db->escape($_POST['data-06']))); //Apellido Mat Doc
          }
          if($data_name_check === '1'){
            //Nombre Diferente
            $check_name = '1';
            $data_07 = encri_d_form(remove_junk($db->escape($_POST['data-07']))); //Nombre Documento
            $data_08 = encri_d_form(remove_junk($db->escape($_POST['data-08']))); //Apellido Pat Doc
            $data_09 = encri_d_form(remove_junk($db->escape($_POST['data-09']))); //Apellido Mat Doc
          }
        $data_10 = encri_d_form(remove_junk($db->escape($_POST['data-10']))); //Numero de expediente interno (0000)
        $data_11 = encri_d_form(remove_junk($db->escape($_POST['data-11']))); //Numero de expediente Judicial (0000/2024)
        $data_15 = encri_d_form(remove_junk($db->escape($_POST['data-15']))); //Numero de Boleta
        $data_16 = encri_d_form(remove_junk($db->escape($_POST['data-16']))); //Detalle explicado que esta Incorrecto
        $data_17 = encri_d_form(remove_junk($db->escape($_POST['data-17']))); //Detalle explicado que esta Correcto
        $data_18 = encri_d_form(remove_junk($db->escape($_POST['data-18']))); //Telefono de Contacto
        $data_19 = encri_d_form(remove_junk($db->escape($_POST['data-19']))); //Cadena de SIRABI
        $data_20 = encri_d_form(remove_junk($db->escape($_POST['data-20']))); //Folio de Boleta de Pago
        $data_21 = encri_d_form(remove_junk($db->escape($_POST['data-21'])));
        $data_22 = NULL; //Usuario que Modifica
        $data_23 = NULL; //Fecha de edicion de la solicitud o cambios realizados
        $data_24 = NULL; //Departamento que Edito
        $data_25 = NULL; //Usuario que atiende
        $data_26 = NULL; //Fecha de Atencion de la solicitud
        $data_27 = NULL; //Departamento que atendio
        $data_28 = NULL; //Lo que Realizaron escrito
        $data_29 = $usid; //Usuario que agrega la solicitud
        $data_30 = $depto; //Departamento que agrega la Solicitud
        $data_31 = $date; //Primera fecha de movimiento de ingreso
        $data_32 = $date; //Ultima fecha de movimiento
        $data_33 = NULL; //Fecha de asignacion
        $data_34 = NULL; //Usuario que asigna
        $data_35 = '0';// remove_junk($db->escape($_POST['data-35'])); //Departamento asignado del procedimiento a atender
        $data_36 = NULL; //Revision de que el usuario lo Inhabilita
        $data_37 = NULL; //Detalle de Inhablilitado
        $data_38 = NULL; //Fecha cuando se Inhabilito
        $data_39 = '1'; //Vista en las ventanas
        $data_40 = '1'; //doc_sol
      }
      if(update_docs_Σ_a_1($id_m,$data_03_s,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09,$data_10,$data_11,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22,$data_23,$data_24,$data_32,$data_35,$data_39,$data_40,$name,$dir_01,$date,$check_name)){$log = log_Σ($id_decry,'2',encri_d_form('Se edita los Datos de la peticion.'),$data_03,$usid,$depto,$date,'1',$tpro_m,$record); $session->msg('s',"Documento Editado exitosamente. "); redirect('Σ-control_data_requests', true);}
      else {$session->msg('d',' Lo siento, registro falló.'); redirect('¤-main_menu', false);}
    }
  }

?>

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

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php if($select_decry === '0'): ?>
  <?php // Botones ?>
  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-th-list"></span>
        <span>Seleccionar:</span>
        </strong>
      </div>
      <div class="panel-body">
        <a href="Σ-edit_doc_judge?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('1');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Datos</a>
        <a href="Σ-edit_doc_judge?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('2');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Tipo</a>
        <a href="Σ-edit_doc_judge?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('3');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Archivo</a>
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Solicitudes</a>
      </div>
    </div>
  </div>
  </div>
<?php endif; ?>

<form method="post" action="Σ-edit_doc_judge?data=<?php echo $data_id;?>&select=<?php echo $data_select;?>" enctype="multipart/form-data" class="clearfix" autocomplete="off">
  <?php if($select_decry === '1'): ?>
    <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Ingreso de bitácora de procedimiento de aclaración</span></strong>
        <div class="pull-right">
        </div>
      </div>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Solicitud:</th></tr>
      </table>

          <table class="table">
            <td class="text-center" style="width: 10%;">
              <label for="data-04">Nombre Solicitante:</label>
              <input type="text" class="form-control" name="data-04" placeholder="Nombre" title="Nombre de la persona que solicita el tramite." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['nom_reg']));?>" maxlength="40" autocomplete="off" required>
            </td>
            <td class="text-center" style="width: 10%;">
              <label for="data-05">Apellido Paterno Solicitante:</label>
              <input type="text" class="form-control" name="data-05" placeholder="Apellido" title="Apellido paterno de la persona que solicita el tramite." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['apepat_reg']));?>" maxlength="20" autocomplete="off" required>
            </td>
            <td class="text-center" style="width: 10%;">
              <label for="data-06">Apellido Materno Solicitante:</label>
              <input type="text" class="form-control" name="data-06" placeholder="Apellido" title="Apellido materno de la persona que solicita el tramite." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['apemat_reg']));?>" maxlength="20" autocomplete="off" required>
            </td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 20%;"></td>
            <td class="text-center" style="width: 20%;">
              <label for="data-name-c" class="control-label">El nombre del solicitante es diferente al documento?:</u></label>
              <p class="form-view">Habilite: <input onchange="checknh(this.checked);" title="Si el nombre del solicitante y en el documento es el mismo, no habilite esta opción, el sistema pondrá el nombre en automático, si es diferente, habilite y escriba el nombre del documento." data-toggle="tooltip" type="checkbox" id="check" name="data-name-c"  <?php if($doc_edit['check_name'] === "1"): echo "Checked"; endif; ?> value='1'></p>
            </td>
            <td class="text-center" style="width: 20%;"></td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 10%;">
              <label for="data-07">Nombre Documentación:</label>
              <input type="text" class="form-control" id="data-u-1" name="data-07" placeholder="Nombre" title="Nombre de la persona que esta en el documento." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['nom_act']));?>" maxlength="40" autocomplete="off" required <?php if($doc_edit['check_name'] === "0"): echo "disabled"; endif; ?>>
            </td>
            <td class="text-center" style="width: 10%;">
              <label for="data-08">Apellido Paterno Documentación:</label>
              <input type="text" class="form-control" id="data-u-2" name="data-08" placeholder="Apellido" title="Apellido paterno de la persona que esta en el documento." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['apepat_act']));?>" maxlength="20" autocomplete="off" required <?php if($doc_edit['check_name'] === "0"): echo "disabled"; endif; ?>>
            </td>
            <td class="text-center" style="width: 10%;">
              <label for="data-09">Apellido Materno Documentación:</label>
              <input type="text" class="form-control" id="data-u-3" name="data-09" placeholder="Apellido" title="Apellido materno de la persona que esta en el documento." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['apemat_act']));?>" maxlength="20" autocomplete="off" required <?php if($doc_edit['check_name'] === "0"): echo "disabled"; endif; ?>>
            </td>
          </table>


          <table class="table">
            <td class="text-center" style="width: 20%;"></td>
            <td class="text-center" style="width: 20%;">
              <label for="data-03-s" class="control-label">Tipo de Acta:</label>
              <select class="form-control" name="data-03-s" title="Tipo de acta del documento." data-toggle="tooltip" disabled>
              <option value="">Tipo de Acta</option>
              <?php  foreach ($all_acs as $tact): ?>
              <option value="<?php echo (int)$tact['id']; ?>" <?php if($doc_edit['tip_acto'] === $tact['id']): echo "Selected"; endif; ?> >
              <?php echo $tact['tip_toname'] ?></option>
              <?php endforeach; ?>
              </select>
            </td>
            <td class="text-center" style="width: 20%;"></td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 10%;">
              <label for="data-10">No. Expediente Interno:</label>
              <input type="text" class="form-control" name="data-10" placeholder="No." title="Numero expediente de registro interno" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['file_num_int']));?>" maxlength="15" autocomplete="off" required>
            </td>
            <td class="text-center" style="width: 10%;">
              <label for="data-18">Telefono de Contacto:</label>
              <input type="text" class="form-control" id="phonetel" name="data-18" placeholder="Numero de Telefono (Opcional)" title="Numero de Telefono (Opcional)" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['tel_cont']));?>">
            </td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 10%;"></td>
            <td class="text-center" style="width: 10%;">
              <label for="data-20">Folio de Boleta de Pago:</label>
              <input type="text" class="form-control" name="data-20" placeholder="No." title="Folio de boleta de pago." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['ticket_pay']));?>" maxlength="10" autocomplete="off" required>
            </td>
            <td class="text-center" style="width: 10%;"></td>
          </table>

    <table class="table">
      
      <td class="text-center" style="width: 30%;">
        <label for="data-01" class="control-label">CURP (Opcional) </label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" value="<?php echo $person_info[0]['curp'] ?>" name="data-curp" placeholder="CURP" title="CURP" data-toggle="tooltip" maxlength="60" disabled>
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">No. Acta</label>
        <input type="text" class="form-control" name="data-acta" value="<?php echo $person_info[0]['acta'] ?>" placeholder="Numero de Acta" title="Numero de acta" data-toggle="tooltip" maxlength="60" required disabled>
      </td>
    </table>

      <?php if($view === 'No'): ?>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y menos de 150MB de peso)</th></tr>
      </table>
      <table class="table">
        <td class="text-center" style="width: 20%;"></td>
        <td class="text-center"  style="width: 30%;">
          <div class="form-group"><div class="input-group">
              <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_upload" style="display: none;"></label></span>
              <input type="text" class="form-control" readonly>
          </div>
        </td>
        <td class="text-center" style="width: 20%;"></td>
      </table>
      <?php endif;?> 

      <?php if($view === 'No'): ?>
      <table class="table">
        <td class="text-center" style="width: 20%;"></td>
        <td class="text-center" style="width: 20%;">
          <label for="data-35" class="control-label">Asignar Departamento:</label>
          <select class="form-control" name="data-35" title="Tipo de acta del documento." data-toggle="tooltip" required>
          <option value="">Departamento:</option>
          <?php  foreach ($all_dept as $dept): ?>
          <option value="<?php echo (int)$dept['id']; ?>">
          <?php echo $dept['area_name'] ?></option>
          <?php endforeach; ?>
          </select>
        </td>
        <td class="text-center" style="width: 20%;"></td>
      </table>
      <?php endif;?>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="submit" name="Σ-edit_doc_judge" class="btn btn-accept"  <?php //id="waside" onclick="button_add(true)"?>><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
        </td>
      </table>
    </div></div></div></div>
  <?php endif;?>
</form>

<?php include_once('layouts/footer.php'); ?>