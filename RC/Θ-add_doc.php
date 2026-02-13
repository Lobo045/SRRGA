<?php defined('SITE_ROOT'); ?>
<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Θ-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>

<?php
    if(isset($_POST['Θ-add_doc'])){
    $req_fields   = array('data-1','data-2');
    validate_fields($req_fields);
    if(empty($errors)){
    $data_1 = remove_junk($db->escape($_POST['data-1'])); //Nombre de Asunto
    $data_2 = remove_junk($db->escape($_POST['data-2'])); //Descripción
    $data_3 = remove_junk($db->escape($_POST['data-3'])); //Numero Oficio
    $data_5 = remove_junk($db->escape($_POST['data-5'])); //Titulo
    $data_6 = remove_junk($db->escape($_POST['data-6'])); //Nombre
    $data_7 = remove_junk($db->escape($_POST['data-7'])); //Apmat
    $data_8 = remove_junk($db->escape($_POST['data-8'])); //Appat
    $data_10 = '0'; //Fecha de Oficio
    $data_11 = NULL; // El o LA

    $data_22_check = remove_junk($db->escape($_POST['data-22'])); // Data Check 1
    if(empty(remove_junk($db->escape($_POST['data-22'])))){
      $data_22 = '1'; // Data Check 1 Opcion particular Obligatorio
    }
    if($data_22_check === '1'){
      $data_22 = remove_junk($db->escape($_POST['data-22'])); // Data Check 1
    }
      $data_4 = remove_junk($db->escape($_POST['data-4'])); //Concepto
      $data_9 = NULL;
      $data_12 = NULL;
      $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
      $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
      $data_15 = NULL; // El o LA Sub
      $data_16 = NULL; // Titulo Sub
      $data_17 = NULL; // Nombre Sub
      $data_18 = NULL; // Apellido Pat Sub
      $data_19 = NULL; // Apellido Mat Sub
      $data_20 = NULL; // Cantidad
      $data_21 = remove_junk($db->escape($_POST['data-21'])); // Dependencias
    
    $data_23 = ($trn+1);//Turno
    $data_24 = NULL; // Cadena-1
    $data_25 = NULL; // Cadena-2
    $data_dept = remove_junk($db->escape($_POST['data-area'])); // Dependencias

    $m_tdoc         = '1'; //Tipo Docuemnto
    $us_name        = remove_junk($user['name'], $user['ap_pat'],$user['ap_mat']);
    $date           = make_date(); //Fecha
    $date_g         = date_full($date);
    $Month          = date('m');
    $Year           = date('Y');
    $data_id_int    = "D/".$data_23."/".$Month."/".$Year; //Numero de Oficio Automatico
    $new_name       = randString(8).'0'.'.pdf';
    $dir_i          = NULL;
    //$dir_i        = "uploads/docs/Θ/Data-i"."/".$Year."/".$Month;
    $dir_A          = "uploads/docs/Θ/Data-A";
    $name           = "$new_name";

    $docs = new doc_Θ();
    $docs->upload_docs_Θ_a($_FILES['file_upload'],$data_id_int,$Month,$Year,$data_1,$data_2,$data_3,$data_4,$data_5,$data_6,$data_7,$data_8,'1',$m_tdoc,$useradd,$date,'1',$dir_i,'','',$data_9,$select_type,$data_dept,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22,$data_23,$dir_A,$data_24,$data_25,$data_dept);
    if($docs->process_docs_Θ_a()){
      //include ('libs\generate\Θ-generate_doc_1.php');
      ///if (!file_exists($new_name)) {mkdir($dir_i, 0777, true);}
      //$bytes = file_put_contents($dir_i."/".$name, $contenido);
      $session->msg('s',"Documento agregado exitosamente. ");
      redirect('Θ-control_data_requests', false);
    } else {
      $session->msg('d',' Lo siento, registro falló. '.join($docs->errors).' ');
      redirect('Θ-add_doc', false);
    }
  } else{
   $session->msg("d", $errors);
    redirect('Θ-add_doc',false);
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

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<form method="post" action="Θ-add_doc" enctype="multipart/form-data" class="clearfix" autocomplete="off">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-home"></span> <span>Datos del Archivo</span></strong>
    <div class="pull-right">

    </div>
    </div>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
    </table>
    <table class="table">
      <td class="text-center" style="width: 30%;">
        <label for="data-1">Asunto:</label>
        <input type="text" class="form-control" name="data-1" placeholder="asunto" title="Titulo para esta Solicitud (Limite 40 caracteres)." data-toggle="tooltip" maxlength="40" required>
        </td>
        <td class="text-center" style="width: 5%;">
        <div id="result-data-1"></div>
      </td>

      <td class="text-center" style="width: 20%;"></td>
    </table> 

    <table class="table">
      <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
      <td class="text-center" style="width: 30%;">
      <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio." data-toggle="tooltip" required></textarea>
      </td>
      </tr>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y menos de 150MB de peso)</th></tr>
    </table>
    <table class="table">
    <td class="text-center" style="width: 20%;"></td>
      <td class="text-center"  style="width: 30%;">
        <div class="form-group"><div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_upload" style="display: none;" required></label></span>
            <input type="text" class="form-control" readonly>
        </div>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table> 

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos del Documento:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label for="data-3">No. Oficio:</label>
        <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio." data-toggle="tooltip" required>
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-21">Dependencia:</label>
        <input type="text" class="form-control" name="data-21" placeholder="Dependencia" title="Dependencia." data-toggle="tooltip" required>
      </td>
    </table>


    <table class="table">
      <td class="text-center" style="width: 5%;">
      <label for="data-5">Titulo:</label>
      <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" required>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="data-6">Nombre del Particular:</label>
      <input type="text" class="form-control" name="data-6" placeholder="Nombre:" required>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="data-7">Apellido Paterno:</label>
      <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" required>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="data-8">Apellido Materno:</label>
      <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" required>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;"></td>
      <td class="text-center" style="width: 10%;">
        <label for="data-area">Area de Asignacion:</label>
        <select class="form-control" name="data-area">
        <option value="">Seleccionar</option>
        <?php foreach ($areas as $area ):?>
        <option value="<?php echo $area['area_asig'];?>"><?php echo ucwords($area['area_name']);?></option>
        <?php endforeach;?>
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
        <button type="submit" name="Θ-add_doc" class="btn btn-accept"  <?php //id="waside" onclick="button_add(true)"?>><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
      </td>
    </table>

    </div></div></div></div>
    </form>


<?php include_once('layouts/footer.php'); ?>