<?php
  $page_title = 'Edición de Petición';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Σ-a-data.php');
  page_require_level(9);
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

//$docs_count = join_Σ_sum_docs($doc_edit['id']);  foreach ($docs_count as $rdocs): if ($rdocs['docs'] === '0') echo '0'; elseif ($rdocs['docs'] > '0');  endforeach;
//if($rdocs['docs'] === '0' AND $doc_edit['us_add'] === $usid){echo'';}

//elseif ($doc_edit['us_add'] <> $usid)
//{$session->msg('d','No es el usuario que solicita.'); 
//  redirect('Σ-control_data_requests',false);}

//elseif ($rdocs['docs'] > '0')
//{$session->msg('d','hay oficios presentados en la Solicitud, no se puede modificar.'); 
//  redirect('Σ-control_data_requests',false);}
?>

<?php
$record   = remove_junk($doc_edit['record']);
if($select_decry === '1'){
  if(isset($_POST['submit'])){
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
      else {$session->msg('d',' Lo siento, registro falló.'); redirect('Σ-edit_doc?data='.$data_id.'&select='.$data_select.'', false);}
    }
  }
}

  if($select_decry === '2'){
    if(isset($_POST['submit'])){
    $req_fields   = array('data-1');
    validate_fields($req_fields);
    if(empty($errors)){
    $id       = $doc_edit['id'];
    $data_1   = remove_junk($db->escape($_POST['data-1']));//Tipo
    $m_tact   = remove_junk($doc_edit['tip_acto']);
    $date = make_date();
      if(update_docs_Σ_a_2($id_decry,$data_1,'6',$usid,$date,$depto)){
        $log = log_Σ($id_decry,'2',encri_d_form('Se edita el Procedimiento de la peticion.'),$m_tact,$usid,$depto,$date,'1',$data_1,$record);
        if($data_1 === '1'){
          $session->msg('s',"Tipo de Solicitud Cambiado, Favor rellene los datos Faltantes. ");
          redirect('Σ-edit_doc?data='.$data_id.'&select='.spec_cha_e('1').'', false);
        };
        if($data_1 === '2'){
          $session->msg('s',"Tipo de Solicitud Cambiado, Favor rellene los datos Faltantes. ");
          redirect('Σ-edit_doc?data='.$data_id.'&select='.spec_cha_e('1').'', false);
        }
        if($data_1 === '3'){
          $session->msg('s',"Tipo de Solicitud Cambiado, Favor rellene los datos Faltantes. ");
          redirect('Σ-edit_doc?data='.$data_id.'&select='.spec_cha_e('1').'', false);
        }
        if($data_1 === '4'){
          $session->msg('s',"Tipo de Solicitud Cambiado, Favor rellene los datos Faltantes. ");
          redirect('Σ-edit_doc?data='.$data_id.'&select='.spec_cha_e('1').'', false);
        }
      } else {
        $session->msg('d',' Lo siento, registro falló.');
        redirect('Σ-edit_doc?data='.$data_id.'&select='.spec_cha_e('2').'', false);
      }
    } else{
    $session->msg("d", $errors);
      redirect('Σ-edit_doc?data='.$data_id.'&select='.spec_cha_e('2').'',false);
    }
    }
  }

  if($select_decry === '3'){
    if(isset($_POST['submit'])){
      if(empty($errors)){
        $data_id = $data_id;
        $m_name   = remove_junk($doc_edit['name_mod']);
        $m_tdoc   = remove_junk($doc_edit['file_type_doc']);
        $m_filed  = remove_junk($doc_edit['file_des']);
        $m_tact   = remove_junk($doc_edit['tip_acto']);
        $m_tproc  = remove_junk($doc_edit['tip_process']);
        $date     = make_date(); //Fecha
        $Month    = date('m');
        $Year     = date('Y');
        $name     = remove_junk($doc_edit['file_name_i']);
        $dir_i    = remove_junk($doc_edit['file_dir_i']);
        $m_fir    = remove_junk($doc_edit['file_des']);
        $docs     = new DocsΣ();
        $docs->edit_docs_Σ_i($data_id,$_FILES['file_upload'],$dir_i);
          if($docs->process_docs_update_Σ_i()){
            $log = log_Σ($id_decry,'2',encri_d_form('Se edita el archivo de la peticion.'),$m_tact,$usid,$depto,$date,'1',$m_tproc,$record);
            $session->msg('s',"Archivo Remplazado.");
            //redirect('Σ-control_data_requests', false);
            redirect('Σ-edit_doc?data='.$data_id.'&select='.spec_cha_e('3').'', false);
          } else {
            $err = remove_junk($_FILES['file_upload']['error']);
            $session->msg('d',join($docs->errors));
            redirect('Σ-edit_doc?data='.$data_id.'&select='.spec_cha_e('3').'', false);
          }
      } else{
      $session->msg("d", $errors);
        redirect('Σ-edit_doc?data='.$data_id.'&select='.spec_cha_e('3').'',false);
      }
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
        <a href="Σ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('1');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Datos</a>
        <a href="Σ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('2');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Tipo</a>
        <a href="Σ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('3');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Archivo</a>
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Solicitudes</a>
      </div>
    </div>
  </div>
  </div>
<?php endif; ?>

<?php if($select_decry === '1'):
  if ($doc_edit['us_add'] <> $usid)
  {$session->msg('d','No es el usuario que solicita.'); 
  redirect('Σ-control_data_requests',false);} //Solo Vista Seleccion 1 Edicion Datos?>
  
    <?php if($doc_edit['tip_process'] === '1'): ?>
      <form action="Σ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo $data_select;?>" method="POST" enctype="multipart/form-data">
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
        <div class="panel-format-neutral">
          <strong><strong><span class="glyphicon-panel glyphicon-pencil"></span> <span>Editar procedimiento de aclaración</span></strong>
          <div class="pull-right"></div>
        </div>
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
              <select class="form-control" name="data-03-s" title="Tipo de acta del documento." data-toggle="tooltip" required>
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
            <tr><th class="text-center" style="width: 30%;"><span id="counted_1">Detalle incorrecto, Conteo:</span> (Limite de caracteres: 1000)</th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter_1(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-16" placeholder="Escriba aquí" rows="3" cols="120" maxlength="1000" title="Detalle explicado de lo incorrecto en la documentación." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($doc_edit['detail_incorrect']));?></textarea>
            </td>
            </tr>
          </table>

        <table class="table">
          <tr><th class="text-center" style="width: 30%;"><span id="counted_2">Detalle Correcto, Conteo:</span> (Limite de caracteres: 1000)</th></tr>
          <td class="text-center" style="width: 30%;">
          <textarea onkeyup="wordcounter_2(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-17" placeholder="Escriba aquí" rows="3" cols="120" maxlength="1000" title="Detalle explicado de lo correcto o lo que debe ser en la documentación." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($doc_edit['detail_correct']));?></textarea>
          </td>
          </tr>
        </table>

        <?php if($view === 'No'): ?>
        <table class="table">
          <td class="text-center" style="width: 20%;"></td>
          <td class="text-center" style="width: 20%;">
            <label for="data-35" class="control-label">Asignar Departamento:</label>
            <select class="form-control" name="data-35" title="Tipo de acta del documento." data-toggle="tooltip" required>
            <option value="">Departamento:</option>
            <?php  foreach ($all_dept as $dept): ?>
            <option value="<?php echo (int)$dept['id']; ?>"  <?php if($doc_edit['are_assign'] === $dept['id']): echo "Selected"; endif; ?> >
            <?php echo $dept['area_name'] ?></option>
            <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center" style="width: 20%;"></td>
        </table>
        <?php endif;?>

        <table class="table">
          <td class="text-center" style="width: 40%;"></td>
          <td class="text-center" style="width: 5%;"><a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
          <td class="text-center" style="width: 5%;"><button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button></td>
        </table>
      </div></div></div></div>
      </form>
    <?php endif;?>

    <?php if($doc_edit['tip_process'] === '2'): ?>
      <form action="Σ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo $data_select;?>" method="POST" enctype="multipart/form-data">
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
        <div class="panel-format-neutral">
          <strong><strong><span class="glyphicon-panel glyphicon-pencil"></span><span>Editar procedimiento de rectificación particular</span></strong>
          <div class="pull-right"></div>
        </div>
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
              <select class="form-control" name="data-03-s" title="Tipo de acta del documento." data-toggle="tooltip" required>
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
              <label for="data-11">No. Espediente Judicial:</label>
              <input type="text" class="form-control" name="data-11" placeholder="No." title="Numero de expediente judicial (0000/0000)" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['file_num_jud']));?>" maxlength="10" autocomplete="off" required>
            </td>

            <td class="text-center" style="width: 10%;">
              <label for="data-18">Telefono de Contacto:</label>
              <input type="text" class="form-control" id="phonetel" name="data-18" placeholder="Numero de Telefono (Opcional)" title="Numero de Telefono (Opcional)" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['tel_cont']));?>">
            </td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 10%;">
              <label for="data-20">Folio de Boleta de Pago:</label>
              <input type="text" class="form-control form-number" name="data-20" placeholder="No." title="Folio de boleta de pago." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['ticket_pay']));?>" maxlength="10" autocomplete="off" required>
            </td>
            <td class="text-center" style="width: 10%;">
              <label for="data-21">Folio de Verificacion:</label>
              <input type="text" class="form-control form-number-1" name="data-21" placeholder="No." title="Folio de verificacion de boleta de pago." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['ticket_check']));?>" maxlength="10" autocomplete="off" required>
            </td>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;"><span id="counted_1">Detalle incorrecto, Conteo:</span> (Limite de caracteres: 1000)</th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter_1(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-16" placeholder="Escriba aquí" rows="3" cols="120" maxlength="1000" title="Detalle explicado de lo incorrecto en la documentación." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($doc_edit['detail_incorrect']));?></textarea>
            </td>
            </tr>
          </table>

        <table class="table">
          <tr><th class="text-center" style="width: 30%;"><span id="counted_2">Detalle Correcto, Conteo:</span> (Limite de caracteres: 1000)</th></tr>
          <td class="text-center" style="width: 30%;">
          <textarea onkeyup="wordcounter_2(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-17" placeholder="Escriba aquí" rows="3" cols="120" maxlength="1000" title="Detalle explicado de lo correcto o lo que debe ser en la documentación." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($doc_edit['detail_correct']));?></textarea>
          </td>
          </tr>
        </table>

        <?php if($view === 'No'): ?>
        <table class="table">
          <td class="text-center" style="width: 20%;"></td>
          <td class="text-center" style="width: 20%;">
            <label for="data-35" class="control-label">Asignar Departamento:</label>
            <select class="form-control" name="data-35" title="Tipo de acta del documento." data-toggle="tooltip" required>
            <option value="">Departamento:</option>
            <?php  foreach ($all_dept as $dept): ?>
            <option value="<?php echo (int)$dept['id']; ?>"  <?php if($doc_edit['are_assign'] === $dept['id']): echo "Selected"; endif; ?> >
            <?php echo $dept['area_name'] ?></option>
            <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center" style="width: 20%;"></td>
        </table>
        <?php endif;?>

        <table class="table">
          <td class="text-center" style="width: 40%;"></td>
          <td class="text-center" style="width: 5%;"><a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
          <td class="text-center" style="width: 5%;"><button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button></td>
        </table>
      </div></div></div></div>
      </form>
    <?php endif;?>

    <?php if($doc_edit['tip_process'] === '3'): ?>
      <form action="Σ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo $data_select;?>" method="POST" enctype="multipart/form-data">
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
        <div class="panel-format-neutral">
          <strong><strong><span class="glyphicon-panel glyphicon-pencil"></span> <span>Editar procedimientos de rectificación registro civil</span></strong>
          <div class="pull-right"></div>
        </div>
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
              <select class="form-control" name="data-03-s" title="Tipo de acta del documento." data-toggle="tooltip" required>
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
              <label for="data-11">No. Espediente Judicial:</label>
              <input type="text" class="form-control" name="data-11" placeholder="No." title="Numero de expediente judicial (0000/0000)" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['file_num_jud']));?>" maxlength="10" autocomplete="off" required>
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
            <tr><th class="text-center" style="width: 30%;"><span id="counted_1">Detalle incorrecto, Conteo:</span> (Limite de caracteres: 1000)</th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter_1(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-16" placeholder="Escriba aquí" rows="3" cols="120" maxlength="1000" title="Detalle explicado de lo incorrecto en la documentación." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($doc_edit['detail_incorrect']));?></textarea>
            </td>
            </tr>
          </table>

        <table class="table">
          <tr><th class="text-center" style="width: 30%;"><span id="counted_2">Detalle Correcto, Conteo:</span> (Limite de caracteres: 1000)</th></tr>
          <td class="text-center" style="width: 30%;">
          <textarea onkeyup="wordcounter_2(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-17" placeholder="Escriba aquí" rows="3" cols="120" maxlength="1000" title="Detalle explicado de lo correcto o lo que debe ser en la documentación." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($doc_edit['detail_correct']));?></textarea>
          </td>
          </tr>
        </table>

        <?php if($view === 'No'): ?>
        <table class="table">
          <td class="text-center" style="width: 20%;"></td>
          <td class="text-center" style="width: 20%;">
            <label for="data-35" class="control-label">Asignar Departamento:</label>
            <select class="form-control" name="data-35" title="Tipo de acta del documento." data-toggle="tooltip" required>
            <option value="">Departamento:</option>
            <?php  foreach ($all_dept as $dept): ?>
            <option value="<?php echo (int)$dept['id']; ?>"  <?php if($doc_edit['are_assign'] === $dept['id']): echo "Selected"; endif; ?> >
            <?php echo $dept['area_name'] ?></option>
            <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center" style="width: 20%;"></td>
        </table>
        <?php endif;?>

        <table class="table">
          <td class="text-center" style="width: 40%;"></td>
          <td class="text-center" style="width: 5%;"><a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
          <td class="text-center" style="width: 5%;"><button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button></td>
        </table>
      </div></div></div></div>
      </form>
    <?php endif;?>

    <?php if($doc_edit['tip_process'] === '4'): ?>
      <form action="Σ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo $data_select;?>" method="POST" enctype="multipart/form-data">
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
        <div class="panel-format-neutral">
          <strong><strong><span class="glyphicon-panel glyphicon-pencil"></span> <span>Editar procedimiento de corrección</span></strong>
          <div class="pull-right"></div>
        </div>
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
              <select class="form-control" name="data-03-s" title="Tipo de acta del documento." data-toggle="tooltip" required>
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
              <input type="text" class="form-control form-number" id="phonetel" name="data-18" placeholder="Numero de Telefono (Opcional)" title="Numero de Telefono (Opcional)" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['tel_cont']));?>">
            </td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 5%;"></td>
            <td class="text-center" style="width: 10%;">
              <label for="data-15">No. Boleta:</label>
              <input type="text" class="form-control form-number-1" name="data-15" placeholder="No." title="Numero de Boleta" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['ticket_num']));?>" maxlength="15" autocomplete="off" required>
            </td>
            <td class="text-center" style="width: 10%;">
              <label for="data-19">Cadena:</label>
              <input type="text" class="form-control form-number-2" name="data-19" placeholder="No." title="Cadena de SIRABI" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['cad_act']));?>" maxlength="20" autocomplete="off" required>
            </td>
            <td class="text-center" style="width: 5%;"></td>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;"><span id="counted_1">Detalle incorrecto, Conteo:</span> (Limite de caracteres: 1000)</th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter_1(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-16" placeholder="Escriba aquí" rows="3" cols="120" maxlength="1000" title="Detalle explicado de lo incorrecto en la documentación." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($doc_edit['detail_incorrect']));?></textarea>
            </td>
            </tr>
          </table>

        <table class="table">
          <tr><th class="text-center" style="width: 30%;"><span id="counted_2">Detalle Correcto, Conteo:</span> (Limite de caracteres: 1000)</th></tr>
          <td class="text-center" style="width: 30%;">
          <textarea onkeyup="wordcounter_2(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-17" placeholder="Escriba aquí" rows="3" cols="120" maxlength="1000" title="Detalle explicado de lo correcto o lo que debe ser en la documentación." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($doc_edit['detail_correct']));?></textarea>
          </td>
          </tr>
        </table>

        <?php if($view === 'No'): ?>
        <table class="table">
          <td class="text-center" style="width: 20%;"></td>
          <td class="text-center" style="width: 20%;">
            <label for="data-35" class="control-label">Asignar Departamento:</label>
            <select class="form-control" name="data-35" title="Tipo de acta del documento." data-toggle="tooltip" required>
            <option value="">Departamento:</option>
            <?php  foreach ($all_dept as $dept): ?>
            <option value="<?php echo (int)$dept['id']; ?>"  <?php if($doc_edit['are_assign'] === $dept['id']): echo "Selected"; endif; ?> >
            <?php echo $dept['area_name'] ?></option>
            <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center" style="width: 20%;"></td>
        </table>
        <?php endif;?>

        <table class="table">
          <td class="text-center" style="width: 40%;"></td>
          <td class="text-center" style="width: 5%;"><a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
          <td class="text-center" style="width: 5%;"><button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button></td>
        </table>
      </div></div></div></div>
      </form>
    <?php endif;?>
<?php endif; ?>

<?php if($select_decry === '2'):
  if ($doc_edit['us_add'] <> $usid)
  {$session->msg('d','No es el usuario que solicita.'); 
  redirect('Σ-control_data_requests',false);} //Solo Vista Seleccion 2 Edicion Procedimiento?>
  
  <form action="Σ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('2');?>" method="POST" enctype="multipart/form-data">
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-format-neutral">
      <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Editar Procedimiento</span></strong>
      <div class="pull-right">

      </div>
      </div>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Procedimiento:</th></tr>
      </table>

      <table class="table">
      <td class="text-center" style="width: 10%;"></td>
        <td class="text-center" style="width: 20%;">
        <label for="data-1" class="control-label">Procedimiento:</label>
        <select class="form-control" name="data-1" placeholder="Seleccionar" title="Tipo de Proceso" data-toggle="tooltip" max="200" required>
        <option value="">[Seleccionar]</option>
        <option value="1" <?php if($doc_edit['tip_process'] === "1"): echo "selected"; endif; ?>>Procedimiento de Aclaración</option>
        <option value="2" <?php if($doc_edit['tip_process'] === "2"): echo "selected"; endif; ?>>Procedimiento de rectificación particulares</option>
        <option value="3" <?php if($doc_edit['tip_process'] === "3"): echo "selected"; endif; ?>>Procedimiento de rectificación registro civil</option>
        <option value="4" <?php if($doc_edit['tip_process'] === "4"): echo "selected"; endif; ?>>Procedimiento de correccion</option>
        </select>
      </td>
      <td class="text-center" style="width: 10%;"></td>
      </table> 


      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
        <button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button>
        </td>
      </table>
      </div></div></div></div>

  </form>
<?php endif; ?>

<?php if($select_decry === '3'): //Solo Vista Seleccion 3?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Editar Archivo</span></strong>
    </div>

    <form action="Σ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('3');?>" method="POST" enctype="multipart/form-data">
      <table class="table">
        <td class="text-center" style="width: 20%;"> 
          <div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar nuevo documento<input type="file" name="file_upload" style="display: none;"></label></span>
            <input type="text" class="form-control" value="<?php echo decri_d_form(remove_junk($doc_edit['file_name_i']));?>" readonly>
          </div>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>

        <td class="text-center" style="width: 5%;">
          <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>

        <td class="text-center" style="width: 5%;">
        <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Remplazar</button>
        </td>
      </table>
    </form>
  </div></div></div></div>

  <?php if($doc_edit['file_size_i'] <> '0'):{?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
        <strong><span class="glyphicon-panel glyphicon-link"></span><span>Vista Documento</span></strong>
        <div class="pull-right">
        </div>
      </div>
      <div class="panel-body">

      <?php if(file_exists($dir_i)):{?>
      <div class="pdf-view-div">
          <embed class="pdf-view" src= "<?php echo remove_junk($dir_i);?>">
      </div>
      <?php } ?>

      <?php else:{?>
        <table class="table">
          <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Vista de Documento:</label>
            <p class="form-view">Documento Dañado o no es Visible</p>
          </td>
        </table>
      <?php } ?>
      <?php endif;?>
    </div>
  </div></div></div></div>
  <?php } ?>
  <?php endif; ?>


<?php endif; ?>

<?PHP//div Modal Carga?>
<div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
    <h3 class="modal-title" id="ModalbuttonLabel">
    <strong><span class="glyphicon glyphicon-alert"></span><span>Espere un Momento</span></strong>
    </h3>
  </div>
  <div class="modal-body">
  <div align="center"><h1>Actualizando</h1></div>
  <div align="center"><p><img src="libs\images\loader\preloader.gif" width="100" height="100" alt="Charge"></p></div>
  </div>

  <div class="modal-footer">

  </div>

</div></div></div></div>
<?php //Fin Modal ?>

<?php include_once('layouts/footer.php'); ?>
