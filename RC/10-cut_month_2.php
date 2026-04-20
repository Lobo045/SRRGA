<?php
  $page_title = 'Subir Documento';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  use Dompdf\Dompdf;
  $select         = ["","Formato Unico","Formato Homologado"];
  $user             = current_user();
  $place          = $user['pla_us'];
  $month = Date('m');
  $select_type      = $_GET['select_type'];


  // include_once('ø-a-data.php');
  // $all_origin  = find_table_dept('pi_origin','list','ASC',$area);
?>

<?php
if (isset($_POST['submit'])) {

    $user           = current_user();
    $user_id        = remove_junk(ucfirst($user["id"]));
    $trn            = 1;

    $data_23        = $select_type;
    $data_sd        = remove_junk($db->escape($_POST['start_date']));
    $data_ed        = remove_junk($db->escape($_POST['end_date']));
    $fileTicket     = $_FILES['file_ticket'];
    $fileFolio      = $_FILES['file_folio'];

    $Day            = date('d');
    $Month          = date('m');
    $Year           = date('Y');


    $dir_i          = "uploads/docs/10/Data-e"."/".$Year."/".$place; 

    $new_name       = randString(8).'0';
    $name           = "$new_name.pdf";  // Queremos que se guarde como pdf SIEMPRE 
    $filePath       = "$dir_i/$name";

    $new_name2      = randString(8).'1';
    $name2          = "$new_name2.pdf";  // Queremos que se guarde como pdf SIEMPRE 
    $filePath2      = "$dir_i/$name2";

    // DB Insert
    global $db;
    $sql = "INSERT INTO cierre_formato( select_type, place, fecha_inicio, fecha_final, file_path1, file_path2)
            VALUES 
            ({$data_23}, {$place},'{$data_sd}', '{$data_ed}', '{$filePath2}', '{$filePath}');";
    $db->query($sql);

    if (!file_exists($dir_i)) {
        mkdir($dir_i, 0777, true);
    }

    if ($fileTicket['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($fileTicket['name'], PATHINFO_EXTENSION));

        if ($ext === 'pdf') {
            if (move_uploaded_file($fileTicket['tmp_name'], $filePath)) {
                $session->msg('s', "Documento PDF agregado exitosamente.");
            } else {
                $session->msg('d', "Error al subir el documento PDF.");
            }
          ///Si el archvio no es pdf usamos dom pdf para guardarlo
        } elseif (in_array($ext, ['jpg', 'jpeg', 'png'])) {
          $imageData = base64_encode(file_get_contents($fileTicket['tmp_name']));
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
            }

    } else {
        $session->msg('d', "Error al subir el archivo.");
    }


    if ($fileFolio['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($fileFolio['name'], PATHINFO_EXTENSION));

        if ($ext === 'pdf') {
            if (move_uploaded_file($fileFolio['tmp_name'], $filePath)) {
                $session->msg('s', "Documento PDF agregado exitosamente.");
            } else {
                $session->msg('d', "Error al subir el documento PDF.");
            }
          ///Si el archvio no es pdf usamos dom pdf para guardarlo
        } elseif (in_array($ext, ['jpg', 'jpeg', 'png'])) {
          $imageData = base64_encode(file_get_contents($fileFolio['tmp_name']));
          $src = 'data:image/' . $ext . ';base64,' . $imageData;
          $html = '<html><body style="text-align:center;">
                      <img src="' . $src . '" style="max-width:100%;max-height:100%;" />
                  </body></html>';
          $dompdf = new Dompdf();
          $dompdf->loadHtml($html);
          $dompdf->setPaper('A4', 'portrait');
          $dompdf->render();
          file_put_contents($filePath2, $dompdf->output());
          $session->msg('s', "Imagen convertida y guardada como PDF exitosamente.");
        } else {
                $session->msg('d', "Tipo de archivo no soportado. Solo PDF o imágenes.");
            }

    } else {
        $session->msg('d', "Error al subir el archivo.");
    }

    redirect('10-control_cierre', false);
}


?>
<?php if(isset($select_type)): ?>
<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<form method="post" action="10-cut_month" enctype="multipart/form-data" class="clearfix">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> <span>Agregar Datos</span></strong>
    <div class="pull-right">

    </div>
    </div>


    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Informacion Sobre Los registros:</th></tr>
    </table>
    
          <table class="table">
          <td class="text-center" style="width: 5%;"></td>

      <!-- <td class="text-center" style="width: 10%;">
        <label for="data-23">Tipo de Formato:</label>
        <select class="form-control" name="data-23" placeholder="Seleccionar" >
        <option value="">[Seleccionar]</option>
        <?php $i = 1; while ($i < count($select)):?>
          <option value="<?php echo $i ?>">
            <?php print_r($select[$i]);  
            $i++?>
          </option>
        <?php endwhile; ?>
        ?>
        </select>
      </td> -->

          <td class="text-center" style="width: 10%;">
          <label for="start_date">Desde:</label>
          <input value='<?php echo $start; ?>' type="number" id="start_date" name="start_date" class="form-control mx-2" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
          </td>
          <td class="text-center" style="width: 10%;">

          <label for="end_date">Hasta:</label>
          <input value='<?php echo $end; ?>' type="number" id="end_date" name="end_date" class="form-control mx-2 min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>  
          </td>
          <td class="text-center" style="width: 5%;">
                <table class="table">
    </table>

   </table>
    </table>
    <table class="table">
    <td class="text-center" style="width: 20%;"></td>
    
      <td class="text-center"  style="width: 30%;">
        <label for="file-ticket">Archivo de ticket:</label>
        <div class="form-group"><div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_ticket" style="display: none;" required></label></span>
            <input type="text" class="form-control" readonly>
        </div>
      </td>
      <td class="text-center"  style="width: 30%;">
        <label for="file-folio">Archivo de del Ultimo Folio:</label>
        <div class="form-group"><div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_folio" style="display: none;" required></label></span>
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
<?php else: ?>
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
      <tr><th class="text-center" style="width: 30%;">Eilje el Tipo de Formato:</th></tr>
    </table>
    <table class="table">
      <td class="text-left" style="width: 15%;">
        <a href="10-cut_month_2?select_type=1" class="btn btn-success"><span class='glyphicon glyphicon-book'>  </span> Formato Unico</a>
        <a href="10-cut_month_2?select_type=2" class="btn btn-success"><span class='glyphicon glyphicon-book'>  </span> Cambiar Homologado </a>
      </td>
      <td class="text-center" style="width: 5%;"></td>
    </table>

<?php endif ?>

<?php include_once('layouts/footer.php'); ?>