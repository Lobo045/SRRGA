<?php
  $page_title = 'Subir Documento';
  require_once('includes/load.php');
  include_once('layouts/header.php');
    use Dompdf\Dompdf;
    $municipios = lookup_municipios();

?>

<?php
if (isset($_POST['submit'])) {

    $user           = current_user();
    $user_id        = remove_junk(ucfirst($user["id"]));
    $trn            = 1;

    $data_01        = remove_junk($db->escape($_POST['data-date']));
    $data_02        = remove_junk($db->escape($_POST['data-time_start']));
    $data_03        = remove_junk($db->escape($_POST['data-time_end']));
    $data_04        = remove_junk($db->escape($_POST['data-place']));
    $data_05        = remove_junk($db->escape($_POST['data-conv']));
    $data_06        = remove_junk($db->escape($_POST['data-serv']));
    $data_07        = remove_junk($db->escape($_POST['data-voBo']));
    $data_08        = remove_junk($db->escape($_POST['data-comment']));
    $data_09        = remove_junk($db->escape($_POST['data-mun']));

    $fileUpload     = $_FILES['file_upload'];

    $Day            = date('d');
    $Month          = date('m');
    $Year           = date('Y');

    $dir_i          = "uploads/docs/♤/Data-A"."/".$Year."/".$Month; 
    $new_name       = randString(8).'0';
    $name           = "$new_name.pdf";  // Queremos que se guarde como pdf SIEMPRE 
    $filePath       = "$dir_i/$name";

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
                    redirect('♤-main_menu', false);

                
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
                                redirect('♤-main_menu', false);

        }

    } else {
        $session->msg('d', "Error al subir el archivo.");
            redirect('♤-main_menu', false);
      
    }

    if($data_08 != ''){
      global $db;
      $sql1 = "INSERT INTO 11_brig_comment (id_user_reg, comment) VALUES ({$user_id}, '{$data_08}');";
      $db->query($sql1);
      $temp = ♤_get_top_comment_id();
      $top_id = $temp[0]['id'];
    }else{
      $top_id = NULL;
    }

    // DB Insert
    global $db;
    $sql = "INSERT INTO 11_brig (id_user_reg, time_type, date ,start, end, place, dep_conv, service, e_vobo, comment_reg, file_path_reg, municipio) VALUES 
            ({$user_id}, 0,'{$data_01}','{$data_02}', '{$data_03}', '{$data_04}', '{$data_05}' ,'{$data_06}', '{$data_07}', $top_id, '{$filePath}', '{$data_09}');";
    $db->query($sql);

    redirect('♤-main_menu', false);
}


?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<form method="post" action="♤-add_registry" enctype="multipart/form-data" class="clearfix">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> <span>Agregar Datos</span></strong>
    <div class="pull-right">

    </div>
    </div>


    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Ingreso:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">Fecha Del Registro:</label>
        <input type="date" name="data-date" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" title="Fecha del Evento " data-toggle="tooltip">
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">Hora de Inicio:</label>
        <input type="time" name="data-time_start" class="form-control text-center" title="Hora de Inicio" data-toggle="tooltip">
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-01" class="control-label">Hora de Final:</label>
        <input type="time" name="data-time_end" class="form-control text-center" title="Hora de Final" data-toggle="tooltip">
      </td>
    </table>

    <table class="table">
      </td>
      <td class="text-center" style="width: 70%;">
        <label for="data-06" class="control-label"> Lugar:</label>
        <input type="text" class="form-control" name="data-place" placeholder="Dirección del Lugar" title="Dirección del Evento" data-toggle="tooltip" maxlength="255" required>
      </td>

          <td class="text-center" style="width: 30%;">
            <label for="data30" class="control-label">Municipio:</label>
            <select onClick='setMunicipios()' id="state" onChange='setMunicipios()' type="number" class="form-control" name="data-mun" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
          <option value="">Seleccionar Municipio</option>
          <?php  foreach ($municipios as $muni): ?>
          <?php if($muni['id'] == $mun): ?>
          <option value="<?php echo (int)$muni['id'] ?>" selected>
            <script>setMunicipios()</script>
          <?php else: ?>
          <option value="<?php echo (int)$muni['id'] ?>">
          <?php endif ?>
          <?php echo $muni['name'] ?> (<?php echo $muni['id'] ?>)</option>
          <?php endforeach; ?>
          </select>
          </td>

    </table>

    <table class="table">
      </td>
      <td class="text-center" style="width: 2%;"></td>

      <td class="text-center" style="width: 30%;">
        <label for="data-06" class="control-label">Dependencia que Convoca:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-conv" placeholder="Nombre de Dependencia" title="" data-toggle="tooltip" maxlength="60" required>
      </td>


      <td class="text-center" style="width: 10%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-03">Servicio Solicitado:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-serv" placeholder="Servicios que se estan solicitando" title="" data-toggle="tooltip" maxlength="500" required>
      </td>
      <td class="text-center" style="width: 2%;"></td>
    </table>

    <table class="table">
      </td>
      <td class="text-center" style="width: 10%;"></td>

      <td class="text-center" style="width: 30%;">
        <label for="data-06" class="control-label">Emisor De VoBo:</label>
        <input type="text" class="form-control" name="data-voBo" placeholder="Emisor de VoBo." title="" data-toggle="tooltip" maxlength="60" required>
      </td>
      <td class="text-center" style="width: 10%;"></td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;"></td>
            <td class="text-center" style="width: 80%;">
                <label for="act-ofi" class="control-label">Commentarios:</label>
                <textarea
                    onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                    onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                    type="text" placeholder="Sin datos." rows="2" cols="120" maxlength="500"
                    autocomplete="off" name="data-comment"></textarea>
            </td>
      <td class="text-center" style="width: 10%;"></td>

    </table>

        <table class="table">
      <tr><th class="text-center" style="width: 30%;">Adjuntar Oficio Escaneado: (Debe ser Documento PDF y menos de 150MB de peso)</th></tr>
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
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Generar</button>
      </td>
    </table>



    

    </div></div></div></div>
</form>


<?php include_once('layouts/footer.php'); ?>