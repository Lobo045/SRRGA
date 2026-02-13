<?php
  $page_title = 'Subir Documento';
  require_once('includes/load.php');
  include_once('layouts/header.php');
    use Dompdf\Dompdf;

  // include_once('ø-a-data.php');
  // $all_origin  = find_table_dept('pi_origin','list','ASC',$area);
  $id = $_GET['id'];
?>

<?php
if (isset($_POST['submit'])) {

    $user           = current_user();
    $user_id        = remove_junk(ucfirst($user["id"]));

    $data_00        = remove_junk($db->escape($_POST['data-id_og']));
    $data_01        = remove_junk($db->escape($_POST['data-fol_take']));
    $data_02        = remove_junk($db->escape($_POST['data-fol_num']));
    $data_03        = remove_junk($db->escape($_POST['data-per_take']));
    $data_04        = remove_junk($db->escape($_POST['data-per_num']));
    $data_05        = remove_junk($db->escape($_POST['data-comment']));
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
    ?>
    <script>
      console.log("<?php echo $data_00 ?>")
      console.log("<?php echo $user_id ?>")
      console.log("<?php echo $data_01 ?>")
      console.log("<?php echo $data_02 ?>")
      console.log("<?php echo $data_03 ?>")
      console.log("<?php echo $data_04 ?>")
      console.log("<?php echo $data_05?>")
      console.log("<?php echo $filePath ?>")
    </script>
    <?php

    if($data_05 != ''){
      global $db;
      $sql1 = "INSERT INTO 11_brig_comment (id_user_reg, comment) VALUES ({$user_id}, '{$data_05}');";
      $db->query($sql1);
      $temp = ♤_get_top_comment_id();
      $top_id = $temp[0]['id'];
    }else{
      $top_id = NULL;
    }

    // DB Insert
    global $db;
    $sql = "INSERT INTO 11_brig_ans (id_brige, id_user_ans, total_fol ,no_fol, total_per, no_per, comment_ans, file_path_ans)
                        VALUES ($data_00, $user_id, '$data_01' ,'$data_02', '$data_03', '$data_04', $top_id, '$filePath');";
    $db->query($sql);

    ?>
    <script>
      console.log("<?php echo $data_00 ?>")

    </script>
    <?php

    global $db;
    $sql1 = " UPDATE 11_brig SET time_type = 10 WHERE id = $data_00";
    $db->query($sql1);

    redirect('♤-main_menu', false);
}

?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<form method="post" action="♤-add_registry_ans" enctype="multipart/form-data" class="clearfix">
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
      <td class="text-center" style="width: 10%;"></td>

      <td class="text-center" style="width: 40%;">
          <input type="hidden" name="data-id_og" value="<?php echo $id; ?>">   

          <label for="act-ofi" class="control-label">Numero de Folios que se Llevaron:</label>
          <textarea
              onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
              onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
              type="text" placeholder="Sin datos." rows="5" cols="120" maxlength="500"
              autocomplete="off" name="data-fol_take"></textarea>
      </td>
      <td class="text-center" style="width: 10%;">      </td>

    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">      </td>


      <td class="text-center" style="width: 40%;">
        <label for="data-06" class="control-label">No. De folios que se utilizaron:</label>
        <input type="text" class="form-control" name="data-fol_num" placeholder="Numero de personas que asisten" title="Asunto" data-toggle="tooltip" maxlength="50" required>
      </td>
      <td class="text-center" style="width: 10%;">      </td>

    </table>

    <table class="table">
            <td class="text-center" style="width: 10%;">      </td>

            <td class="text-center" style="width: 40%;">
                <label for="data-per_take" class="control-label">Personas que Asistieron:</label>
                <textarea
                    onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                    onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                    type="text" placeholder="Sin datos." rows="5" cols="120" maxlength="500"
                    autocomplete="off" name="data-per_take"></textarea>
            </td>
      <td class="text-center" style="width: 10%;"></td>

    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;"></td>

      <td class="text-center" style="width: 40%;">
        <label for="data-06" class="control-label">No. Personas que Asisten:</label>
        <input type="text" class="form-control" name="data-per_num" placeholder="Numero de personas que asisten" title="Asunto" data-toggle="tooltip" maxlength="50" required>
      </td>
      <td class="text-center" style="width: 10%;">      </td>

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