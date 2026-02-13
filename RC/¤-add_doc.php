<?php
  $page_title = 'Subir Documento';
  require_once('includes/load.php');
  include_once('layouts/header.php');
    use Dompdf\Dompdf;

  // include_once('ø-a-data.php');
  // $all_origin  = find_table_dept('pi_origin','list','ASC',$area);
?>

<?php
if (isset($_POST['submit'])) {

    $user           = current_user();
    $user_id        = remove_junk(ucfirst($user["id"]));
    $trn            = 1;

    $data_01        = remove_junk($db->escape($_POST['data-01']));
    $data_02        = remove_junk($db->escape($_POST['data-02']));
    $data_03        = remove_junk($db->escape($_POST['data-03']));
    $data_04        = remove_junk($db->escape($_POST['data-04']));
    $data_05        = remove_junk($db->escape($_POST['data-05']));
    $data_06        = remove_junk($db->escape($_POST['data-06']));
    $data_07        = remove_junk($db->escape($_POST['data-07']));
    $fileUpload     = $_FILES['file_upload'];

    $Day            = date('d');
    $Month          = date('m');
    $Year           = date('Y');

    $dir_i          = "uploads/docs/ø/Data-A"."/".$Year."/".$Month; 
    $new_name       = randString(8).'0';
    $name           = "$new_name.pdf";  // Queremos que se guarde como pdf SIEMPRE 
    $filePath       = "$dir_i/$name";

    $sign           = remove_junk(ucfirst($user['sign_image']));
    $sign           = $sign.'.png';
    $select_type    = 0;

            if (!file_exists($dir_i)) {
        mkdir($dir_i, 0777, true);
    }

    if ($fileUpload['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($fileUpload['name'], PATHINFO_EXTENSION));

        if ($ext === 'pdf') {
            if (move_uploaded_file($fileUpload['tmp_name'], $filePath)) {
                $session->msg('s', "Documento PDF agregado exitosamente.");
            } else {
                $session->msg('d', "Error al subir el documento PDF.");
                    redirect('ø-control_data_requests', false);

                
            }
          ///Si el archvio no es pdf usamos dom pdf para guardarlo
        } elseif (in_array($ext, ['jpg', 'jpeg', 'png'])) {
    $imageData = base64_encode(file_get_contents($fileUpload['tmp_name']));
    $src = 'data:image/' . $ext . ';base64,' . $imageData;
    $html = '<html><body style="text-align:center;">
                <img src="' . $src . '" style="max-width:100%;max-height:100%;" />
             </body></html>';
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    file_put_contents($filePath, $dompdf->output());

    $session->msg('s', "Imagen convertida y guardada como PDF exitosamente.");
    } else {
            $session->msg('d', "Tipo de archivo no soportado. Solo PDF o imágenes.");
                                redirect('ø-control_data_requests', false);

        }

    } else {
        $session->msg('d', "Error al subir el archivo.");
            redirect('ø-control_data_requests', false);
      
    }

    // DB Insert
    global $db;
    $sql = "INSERT INTO va_doc (id_user, data_turn, data_day, data_month, data_year, select_type,
            ofi_ans, ofi_num, ofi_asun, ofi_per, ofi_reg, ofi_pues, ofi_ver,
            ofi_archUp, sign, document, id_atn, doc_name, file_path, fist_mov, last_mov)
            VALUES ({$user_id}, {$trn}, {$Day}, {$Month}, {$Year}, {$select_type},
            0, '{$data_02}', '{$data_01}', '{$data_03}', '{$data_04}', '{$data_05}',
            '{$data_06}', '{$data_07}', '{$sign}', NULL, NULL, '{$name}', '{$filePath}',
            CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);";
    $db->query($sql);

    redirect('ø-control_data_requests', false);
}


?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<form method="post" action="ø-add_doc" enctype="multipart/form-data" class="clearfix">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> <span>Agregar Datos</span></strong>
    <div class="pull-right">

    </div>
    </div>


    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
    </table>

    <table class="table">
      
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">No. Oficio</label>
        <input type="text" class="form-control" name="data-02" placeholder="Ej. aa ####/####" title="No. Oficio" data-toggle="tooltip" maxlength="60" required>
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-01" class="control-label">Asunto</label>
        <input type="text" class="form-control" name="data-01" placeholder="Ej. Apoyo a requerimento Judical" title="Asunto" data-toggle="tooltip" maxlength="60" required>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 30%;">
        <label for="data-06" class="control-label">Verificar:</label>
        <input type="text" class="form-control" name="data-06" placeholder="Ej. Matrimonio, Hijos, Etc." title="Asunto" data-toggle="tooltip" maxlength="60" required>
      </td>
      <td class="text-center" style="width: 5%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-03">Nombre de Persona:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-03" placeholder="(Si son varias personas se hace ponen todas aqui)" title="Nombre de la Persona" data-toggle="tooltip" maxlength="500" required>
      </td>
      <td class="text-center" style="width: 5%;">
      </td>
      <td class="text-center" style="width: 30%;">
        <label for="data-04">Oficio remitido:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-04" placeholder="Oficio Remitido por..." title="Oficio Remitido por..." data-toggle="tooltip" maxlength="60" required>
      </td>
      <td class="text-center" style="width: 5%;"></td>

    <table class="table">
      <td class="text-center" style="width: 3%;"></td>

      <td class="text-center" style="width: 20%;">
      <label for="data-05" class="control-label">Puesto (opcional):</label>
        <input type="text" class="form-control" name="data-05" placeholder="Puesto de la persona que genera el oficio" title="Puesto" data-toggle="tooltip" maxlength="60">
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 20%;">
      <label for="data-07" class="control-label">Archivos Subidos (opcional):</label>
        <input type="text" class="form-control" name="data-07" placeholder="Ej. Dos actas de matrimonio" title="Archivos que se estan Subiendo" data-toggle="tooltip" maxlength="60">
      </td>
      <td class="text-center" style="width: 3%;"></td>

    </table>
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
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>add_doc
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Generar</button>
      </td>
    </table>



    </div></div></div></div>
</form>


<?php include_once('layouts/footer.php'); ?>