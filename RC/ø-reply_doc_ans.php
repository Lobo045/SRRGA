<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $all_photo    = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $all_tip      = find_all('tip_enc');
  $usermod      = $_SESSION["user_id"];
  $doc          = (int)$_GET['id'];
  $sub          = $_GET['sub'];
  $docs_view    = docs_table_view_i('d_cont_doc',$doc);
  $user         = current_user();
  $prueba       = '2';

  $meses = ["","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
  $id          = (int)$_GET['id'];
  $doc_A     = find_by_id_ø($id);

  // $id             = remove_junk(ucfirst($doc_A[0]['id']));
  $data_day       = remove_junk(ucfirst($doc_A[0]['data_day']));
  $data_month     = remove_junk(ucfirst($doc_A[0]['data_month']));
  $monthName      = $meses[$data_month];
  $data_year      = remove_junk(ucfirst($doc_A[0]['data_year']));
  $ofi_asun       = remove_junk(ucfirst($doc_A[0]['ofi_asun']));
  $ofi_num        = remove_junk(ucfirst($doc_A[0]['ofi_num']));
  $ofi_per        = remove_junk(ucfirst($doc_A[0]['ofi_per']));
  $ofi_reg        = remove_junk(ucfirst($doc_A[0]['ofi_reg']));
  $ofi_pues       = remove_junk(ucfirst($doc_A[0]['ofi_pues']));
  $sign           = remove_junk(ucfirst($doc_A[0]['sign']));
  $file_path      = remove_junk(ucfirst($doc_A[0]['file_path']));
  $select_type    = remove_junk($doc_A[0]['select_type']);


  $id_atn         = remove_junk(ucfirst($doc_A[0]['id_atn']));

  $info_users     = search_informatica();

  $Day            = date('d');
  $Month          = date('m');
  $Year           = date('Y');
    
?>

<?php
if(isset($_POST['ø-reply_doc_ans'])){
  $data_1 = remove_junk($db->escape($_POST['data-01'])); //Concepto
  $data_2 = remove_junk($db->escape($_POST['data-02'])); //Puesto del Particular
  $file_photo = $_FILES['file_upload'];

  $dir_i          = "uploads/docs/ø/Data-B"."/".$Year."/".$Month."/"; 
  // $new_name       = randString(8).'0'.'.pdf';
  // $name           = "$new_name";

  $sign           = remove_junk(ucfirst($user['sign_image']));
  $sign           = $sign.'.png';
  // $filePath       = "$dir_i/$new_name";

  $change = 10;

  global $db;
  $sql1   =" UPDATE va_doc";
  $sql1  .=" SET ofi_ans = '{$change}'";
  $sql1  .=" WHERE id = {$id};";
  $db->query($sql1);

// Create uploads dir if not exists
if (!is_dir($dir_i)) {
    mkdir($dir_i, 0777, true);
}

$imagePath = null; 

//Only run upload logic if a file was actually selected
if (!empty($_FILES['file_upload']['name'])) {
    $fileName = basename($_FILES["file_upload"]["name"]);
    $targetFile = $dir_i . $fileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Validate file is an image
    $check = getimagesize($_FILES["file_upload"]["tmp_name"]);
    if ($check !== false) {
        // Generate unique file name
        $newFileName = uniqid("img_", true) . "." . $imageFileType;
        $newTargetFile = $dir_i . $newFileName;

        // Allow only certain formats
        $allowedTypes = ["jpg", "jpeg", "png", "gif"];
        if (in_array($imageFileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["file_upload"]["tmp_name"], $newTargetFile)) {
                $imagePath = $newTargetFile; // save path to DB if needed
            }
        }
    }
}

//If no file uploaded, use default image
if ($imagePath === null) {
    $imagePath = null; // <- put a placeholder image in /uploads/
}

  global $db;
  $sql  = "UPDATE va_doc_ans ";
  $sql .= " SET respuesta = '{$newTargetFile}', puesto = '{$data_1}', mas_info = '{$data_2}'";
  $sql .= " WHERE id = {$id_atn}";
  $db->query($sql);

    redirect('ø-control_data_requests_admin',false);
  }
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<form method="post" action="ø-reply_doc_ans?id=<?php echo($id) ?>" enctype="multipart/form-data" class="clearfix">
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
      <table class="table">
        <tr><th class="text-center" style="width: 100%;"></th></tr>  
        <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>  
    </table>
    <table class="table">
            <!-- <td class="text-center"  style="width: 40%;">
      </td> -->
    <td class="text-center" style="width: 20%;">
          <label for="data-01" class="control-label">Puesto</label>
        <input type="text" class="form-control" name="data-01" placeholder="Puesto" title="Puesto de la Persona que Responde" data-toggle="tooltip" maxlength="60">
    </td>
      <td class="text-center"  style="width: 40%;">
      </td>
          <table class="table">
            <!-- <td class="text-center"  style="width: 20%;"></td> -->
            <td class="text-center"  style="width: 40%;">
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar Foto<input type="file" name="file_upload" style="display: none;"></label></span>
            <input type="text" class="form-control" readonly>
        </div>
      </td>
            <td class="text-center"  style="width: 20%;"></td>
          </table>
    <table class="table">
      <tr>
      <td>
      <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-02" placeholder="Comentarios (opcional)" rows="3" cols="130" maxlength="750" autocomplete="off"><?php echo remove_junk($ent_edit['rep_ent']);?></textarea>
      </td>
      </tr>
    </table>
    </table> 
    </form>

    <table class="table">
          <tr><th class="text-center" style="width: 30%;">Oficios :</th></tr>
    </table> 

      <table class="table">
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio Uno:</label>
        <p class="form-view">
          <a href="ø-view_doc?data=<?php echo $id; ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio Dos:</label>
        <p class="form-view">
          <a href="ø-view_docB?data=<?php echo $id; ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>

            <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="ø-reply_doc_ans" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-check"></span>Firmar</button>
      </td>
    </table>
      </table>
      
  <!-- <table class="table">

    <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span>Visor de Documentos</span></strong>
        <div class="pull-right">
        <a id="downloadBtn" data-toggle="modal" data-target="#loadingModal" class="btn btn-success"><span class="glyphicon-btn-xl glyphicon-download"></span>Descargar</a>
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>
      <div class="panel-body">
        <div class="pdfhtml-view-div">
        <?php
          include ('libs\generate\ø-sub_helperViewA.php');
        ?>
        </div>
      </div>
  </div></div></div></div>

  </table> -->

  </div></div></div></div>
<?php include_once('layouts/footer.php'); ?>