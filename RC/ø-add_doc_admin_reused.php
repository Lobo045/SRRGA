<?php defined('SITE_ROOT'); ?>
<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user             = current_user();
  $all_categories   = find_all('categories');
  $all_photo        = find_all('media');
  //$recent_doc     = find_recent_product_added('4');
  $recent_doc       = join_docs_table_recent_Δ();
  $all_tip          = find_all('tip_enc');
  $all_concept      = find_d_type_concept('1');
  // $ofi_active      = find_d_type_ofi();
  $all_depend       = find_all_A_O('d_dependencies','dep_name','ASC');
  $all_typedoc      = find_allactive('d_type_doc');
  $useradd          = $_SESSION["user_id"];
  $usposition       = remove_junk(ucfirst($user['user_carg']));
  $select_type      = $_GET['select'];


  $pdf              = $_GET['pdf'];
  $doc_A     = find_by_id_ø($pdf);
  $pdfURL           = remove_junk($doc_A[0]['file_path']);
  $pdfName          = remove_junk($doc_A[0]['doc_name']);

  
  $area             = remove_junk(ucfirst($user['user_dept']));

?>

<?php
    if(isset($_POST['ø-add_doc_admin_reused'])){

    $user           = current_user();
    $user_id        = remove_junk(ucfirst($user["id"]));
    // $turn           = auto_turn_ø('1');// 1: Subcidio
    // $trn            = $turn['data_turn'];
    $trn            = 1;


    $data_OfNum     = remove_junk($db->escape($_POST['data-OfNum']));   //ofi_num
    $data_Acta      = remove_junk($db->escape($_POST['data-Acta']));    //ofi_ver
    $data_Num       = remove_junk($db->escape($_POST['data-Num']));     //ofi_ver_num
    $data_Day       = remove_junk($db->escape($_POST['data-Day']));     //ofi_date
    $data_Ofic      = remove_junk($db->escape($_POST['data-Ofic']));    //ofi_reg
    $data_muni      = remove_junk($db->escape($_POST['data-muni']));    //ofi_reg_mun
    // $filePDF        = $_FILES['file_upload'];

    $Day            = date('d');
    $Month          = date('m');
    $Year           = date('Y');

    $new_name       = $pdfName;
    $name           = "$new_name".'.pdf';

    $sign           = remove_junk(ucfirst($user['sign_image']));
    $sign           = $sign.'.png';

    $filePath       = $pdfURL;
    $select_type      = $_GET['select'];


    global $db;
    $sql = " INSERT INTO va_doc (id_user,  select_type, data_turn,  data_day,  data_month,  data_year,  ofi_ans,  ofi_num,  ofi_ver,  ofi_ver_num,  ofi_date,  ofi_reg,  ofi_reg_mun,  doc_name,  sign,  document,  id_atn,  file_path,  fist_mov,  last_mov";
    $sql .= " ) VALUES ({$user_id},  {$select_type}, {$trn},  {$Day},  {$Month},  {$Year},  0,  '{$data_OfNum}',  '{$data_Acta}',  '{$data_Num}',  '{$data_Day}',  '{$data_Ofic}',  '{$data_muni}',  '{$new_name}','{$sign}',  NULL, NULL, '{$filePath}',  CURRENT_TIMESTAMP,  CURRENT_TIMESTAMP);";

    $db->query($sql);

    $session->msg('s',"Documento agregado exitosamente.");
    redirect('ø-control_data_requests_admin',false);
  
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

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<form method="post" action="ø-add_doc_admin_reused?select=<?php echo remove_junk($select_type); ?>&pdf=<?php echo remove_junk($pdf); ?>" enctype="multipart/form-data" class="clearfix">
  <?php if($select_type === '1'): ?>
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon glyphicon-home"></span> <span>Inicio de Solicitud</span></strong>
    <div class="pull-right">

    </div>
    </div>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Oficio:  <?php print_r($pdfURL) ?></th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 5%;">
        <label for="data-OfNum">Numero de oficio:</label>
        <input type="text" class="form-control text-center" name="data-OfNum" placeholder="No. Oficio" title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="data-Tipo">Tipo de Acta</label>
        <input type="text" class="form-control text-center" name="data-Acta" placeholder="Ej. Acta de divorcio" title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
      </td>

      <td class="text-center" style="width: 2%;">
        <label for="data-Tipo">Numero de Acta</label>
        <input type="text" class="form-control form-number text-center" name="data-Num" placeholder="Ej. #" title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-Day" class="control-label">Fecha:</label><br>
      <input type="date" id="start" name="data-Day" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" name="data-20" >
      </td>
    </table> 

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label for="data-8">Oficialia: </label>
      <input type="text" class="form-control" name="data-Ofic" placeholder="Ej. Oficialía Segunda del Registro Civil" required>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="data-8">Municipio: </label>
      <input type="text" class="form-control" name="data-muni" placeholder="Ej. General Escobedo" required>
      </td>
    </table>
        <table class="table">
      <tr><th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y menos de 150MB de peso)</th></tr>
    </table>
    <table class="table">
    <td class="text-center" style="width: 20%;"></td>
      <td class="text-center"  style="width: 30%;">
        <div class="form-group"><div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_upload" style="display: none;" disabled></label></span>
            <div type="text" class="form-control" readonly><?php echo $pdfName ?></div>
        </div>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table> 
    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="ø-add_doc_admin_reused" name="ø-add_doc_admin_reused" class="btn btn-accept"  <?php //id="waside" onclick="button_add(true)"?>><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
      </td>
    </table>



    </div></div></div></div>
    </form>
    
  <?php endif;?>

  <?php if($select_type === '2'): ?>
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon glyphicon-home"></span> <span>Inicio de Solicitud</span></strong>
    <div class="pull-right">

    </div>
    </div>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 5%;">
        <label for="data-OfNum">Numero de oficio:</label>
        <input type="text" class="form-control text-center" name="data-OfNum" placeholder="No. Oficio" title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="data-Tipo">Tipo de Acta</label>
        <input type="text" class="form-control text-center" name="data-Acta" placeholder="Ej. Acta de divorcio" title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
      </td>

      <td class="text-center" style="width: 2%;">
        <label for="data-Tipo">Numero de Acta</label>
        <input type="text" class="form-control form-number text-center" name="data-Num" placeholder="Ej. #" title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-Day" class="control-label">Fecha:</label><br>
      <input type="date" id="start" name="data-Day" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" name="data-20" >
      </td>
    </table> 

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label for="data-8">Oficialia: </label>
      <input type="text" class="form-control" name="data-Ofic" placeholder="Ej. Oficialía Segunda del Registro Civil" required>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="data-8">Municipio: </label>
      <input type="text" class="form-control" name="data-muni" placeholder="Ej. General Escobedo" required>
      </td>
    </table>
        <table class="table">
      <tr><th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y menos de 150MB de peso)</th></tr>
    </table>
    <table class="table">
    <td class="text-center" style="width: 20%;"></td>
      <td class="text-center"  style="width: 30%;">
        <div class="form-group"><div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_upload" style="display: none;" disabled></label></span>
            <div type="text" class="form-control" readonly><?php echo $pdfName ?></div>
        </div>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table> 
    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="ø-add_doc_admin_reused" name="ø-add_doc_admin_reused" class="btn btn-accept"  <?php //id="waside" onclick="button_add(true)"?>><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
      </td>
    </table>



    </div></div></div></div>
    </form>
    
  <?php endif;?>


<?php include_once('layouts/footer.php'); ?>