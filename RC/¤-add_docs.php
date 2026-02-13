<?php
  $page_title = 'Subir Documento';
  require_once('includes/load.php');
  include_once('layouts/header.php');
    use Dompdf\Dompdf;

  // include_once('ø-a-data.php');
  // $all_origin  = find_table_dept('pi_origin','list','ASC',$area);
  $actos = ["NACIMIENTO","MATRIMONIO","DIVORCIO","DEFUNCION","RECONOCIMIENTO"];
  $doc_id = $_GET['id'];
  $data_forum = ¤_view_one_data($doc_id);
  $doc_juicos = ¤_view_all_docs($doc_id);

?>

<?php
if (isset($_POST['submit'])) {

    ?>
    <script>
      console.log("wefquiwehfqweuhfpqweuhf")
    </script>
    <?php

    $data_name_doc        = remove_junk($db->escape($_POST['data-doc-name']));
    $fileUpload     = $_FILES['file_upload'];

    $Day            = date('d');
    $Month          = date('m');
    $Year           = date('Y');

    $dir_i          = "uploads/docs/¤/Data-A"."/".$Year."/".$Month; 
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
                    redirect('¤-main_menu', false);

                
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
                                redirect('¤-main_menu', false);

        }

    } else {
        $session->msg('d', "Error al subir el archivo.");
            redirect('¤-main_menu', false);
      
    }

    // DB Insert
    global $db;
    $sql = "INSERT INTO rc_jucio_docs(id_juicio, file_path, doc_name, doc_type) VALUES 
    ($doc_id, '{$dir_i}', '{$name}', '{$data_name_doc}');";
    $db->query($sql);

    redirect('¤-main_menu', false);
}


?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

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
        <label for="data-01" class="control-label">CURP</label>
        <input value=' <?php print_r($data_forum[0]['curp'])?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-01" placeholder="CURP" title="CURP" data-toggle="tooltip" maxlength="60" disabled>
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">No. Acta</label>
        <input value=' <?php print_r($data_forum[0]['acta'])?>' type="text" class="form-control" name="data-02" placeholder="Numero de Acta" title="Numero de acta" data-toggle="tooltip" maxlength="60" disabled>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 30%;">
        <label for="data-03" class="control-label">Nombre de Persona:</label>
        <input value=' <?php print_r($data_forum[0]['nom'])?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-03" placeholder="Nombre separado por un espacio" title="Nombre de la Persona" data-toggle="tooltip" maxlength="500" disabled>
      </td>
      <td class="text-center" style="width: 5%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-04">Apellido Paterno:</label>
        <input value=' <?php print_r($data_forum[0]['ap_pat'])?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-04" placeholder="Apellido Paterno de la Persona" title="Apellido Paterno:" data-toggle="tooltip" maxlength="500" disabled>
      </td>
      <td class="text-center" style="width: 5%;">
      </td>
      <td class="text-center" style="width: 30%;">
        <label for="data-05">Apellido Materno:</label>
        <input value=' <?php print_r($data_forum[0]['ap_mat'])?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-05" placeholder="Apellido Materno de la Persona" title="Apellido Materno:" data-toggle="tooltip" maxlength="60" disabled>
      </td>
      <td class="text-center" style="width: 5%;"></td>

    <table class="table">
      <td class="text-center" style="width: 3%;"></td>

      <td class="text-center" style="width: 20%;">
              <label for="act-ofi" class="control-label">Acto:</label>
              <select class="form-control" name="data-06" disabled>
            <option value=""><?php echo $actos[($data_forum[0]['acto'])]?></option>
            </select>
      </td>
      <td class="text-center" style="width: 3%;"></td>

    </table>
    </table>
        <table class="table">
      <tr><th class="text-center" style="width: 30%;">Documentos Agregados:</th></tr>
    </table>

      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">Tipo de Documento</th>
            <th class="text-center">Nombre de Archivo</th>
            <th class="text-center">Acciones</th>
          </tr>
        </thead>
    

        <tbody>
      <?php if($doc_juicos[0] !== NULL): 
      foreach ($doc_juicos as $doc_juico): ?>
          <tr>
            <td class="text-center"> <?php print_r($doc_juico['doc_type'])  ?></td>
            <td class="text-center"> <?php print_r($doc_juico['doc_name']);?></td>

          <td class="text-center" <?php //Funcion de Botones?>>

            <a href="¤-view_pdf?id=<?php echo($doc_juico['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
            </a>


            <a href="¤-delete_pdf?id=<?php echo($doc_juico['id']);?>" class="btn btn-danger btn-xs"title="Borrar Documento" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-remove"></span>
            </a>

            <!-- <a href="¤-add_docs?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-warning btn-xs"title="Agregar documentos" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-folder-close"></span>
            </a> -->

          </td>          
        </tr>
      <?php endforeach ?>
      <?php endif ?>
        </tbody>

      </table>


<form method="post" action="¤-add_docs?id=<?php echo $doc_id ?>" enctype="multipart/form-data" class="clearfix">


    <table class="table">
      <td class="text-center" style="width: 20%;"></td>

      <td class="text-center" style="width: 20%;">
              <label for="data-doc-name" class="control-label">Nombre del Documento:</label>
            <input type="text" class="form-control" name="data-doc-name" placeholder="Tipo de Documento Adjuntado" title="Documento Adjuntado" data-toggle="tooltip" maxlength="60">

      </td>
      <td class="text-center" style="width: 20%;"></td>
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
        <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Guardar</button>
      </td>

    </table>
</form>



    </div></div></div></div>


<?php include_once('layouts/footer.php'); ?>