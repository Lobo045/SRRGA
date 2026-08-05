<?php
  $page_title = 'Subir Documento';
  require_once('includes/load.php');
  use Dompdf\Dompdf;
  $select       = ["","Formato Unico","Formato Homologado", "Anotaciones Marginales"];
  $user         = current_user();
  $place        = $user['pla_us'];
  $month        = Date('m');
  $select_type  = $_GET['select_type'] ?? null;

  $last_submit  = !is_null($select_type) ? get_last_ticket_number($select_type, $place) : [];

  if($select_type === '1'){
    $nombreformato= ["","FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO",  "FORMATO ÚNICO EXENTO"];
  }
  if($select_type === '2'){
    $nombreformato = get_name_doc();
  }
  if($select_type === '3'){
    $nombreformato = get_name_doc_anot($place);
  }
?>

<?php
if (isset($_POST['10-cut_month_2'])) {

    $user_id        = remove_junk(ucfirst($user["id"]));

    $data_sd        = remove_junk($db->escape($_POST['start_date']));
    $data_ed        = remove_junk($db->escape($_POST['end_date']));
    $data_23_tipos  = isset($_POST['data-23']) ? array_map('intval', $_POST['data-23']) : [];
    $data_23_csv    = $db->escape(implode(',', $data_23_tipos));
    $folio_from     = (int)$data_sd;
    $folio_to       = (int)$data_ed;
    $fileTicket     = $_FILES['file_ticket'];

    $Day            = date('d');
    $Month          = date('m');
    $Year           = date('Y');

    $dir_i          = "uploads/docs/10/Data-e"."/".$Year."/".$place;

    $new_name       = randString(8).'0';
    $filePath       = "$dir_i/$new_name.pdf";

    if (!file_exists($dir_i)) {
        mkdir($dir_i, 0777, true);
    }

    global $db;
    $sql = "INSERT INTO cierre_formato(select_type, place, fecha_inicio, fecha_final, file_path2, doc_types)
            VALUES ({$select_type}, {$place}, '{$data_sd}', '{$data_ed}', '{$filePath}', '{$data_23_csv}');";
    $db->query($sql);
    $cierre_id = $db->insert_id();

    if ($cierre_id && $folio_from > 0 && $folio_to >= $folio_from && !empty($data_23_tipos)) {
        $registros_in = implode(',', $data_23_tipos);
        $sql_upd = "UPDATE formato_almacen
                    SET id_ticket = {$cierre_id}
                    WHERE select_type = {$select_type}
                      AND lugar       = {$place}
                      AND registro    IN ({$registros_in})
                      AND fo_homo     BETWEEN {$folio_from} AND {$folio_to}";
        $db->query($sql_upd);
    }

    // Ticket
    if ($fileTicket['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($fileTicket['name'], PATHINFO_EXTENSION));
        if ($ext === 'pdf') {
            if (move_uploaded_file($fileTicket['tmp_name'], $filePath)) {
                $session->msg('s', "Ticket PDF agregado exitosamente.");
            } else {
                $session->msg('d', "Error al subir el ticket PDF.");
            }
        } elseif (in_array($ext, ['jpg', 'jpeg', 'png'])) {
            // Fotos de celular pueden pesar 10-20+ MB a resolucion completa.
            // Cargar eso tal cual en memoria y mandarlo a Dompdf puede agotar
            // el memory_limit o tardar tanto que Apache corta la conexion a
            // medio proceso (eso es lo que el usuario ve como
            // PR_CONNECT_RESET_ERROR). Por eso se reescala ANTES de generar
            // el PDF, sin importar la resolucion original del archivo.
            if (filesize($fileTicket['tmp_name']) > 15 * 1024 * 1024) {
                $session->msg('d', "La imagen es demasiado grande (maximo 15MB). Comprime la foto o conviertela a PDF antes de subirla.");
            } else {
                try {
                    $source = imagecreatefromstring(file_get_contents($fileTicket['tmp_name']));
                    if ($source === false) {
                        throw new \Exception('No se pudo leer la imagen.');
                    }

                    $srcW = imagesx($source);
                    $srcH = imagesy($source);
                    $maxDim = 1600;
                    if ($srcW > $maxDim || $srcH > $maxDim) {
                        $ratio   = min($maxDim / $srcW, $maxDim / $srcH);
                        $dstW    = (int)round($srcW * $ratio);
                        $dstH    = (int)round($srcH * $ratio);
                        $resized = imagecreatetruecolor($dstW, $dstH);
                        imagecopyresampled($resized, $source, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);
                        imagedestroy($source);
                        $source = $resized;
                    }

                    ob_start();
                    imagejpeg($source, null, 82);
                    $imageData = base64_encode(ob_get_clean());
                    imagedestroy($source);

                    $src  = 'data:image/jpeg;base64,' . $imageData;
                    $html = '<html><body style="text-align:center;"><img src="' . $src . '" style="max-width:100%;max-height:100%;"/></body></html>';
                    $dompdf = new Dompdf();
                    $dompdf->loadHtml($html);
                    $dompdf->setPaper('A4', 'portrait');
                    $dompdf->render();
                    file_put_contents($filePath, $dompdf->output());
                    $session->msg('s', "Ticket convertido y guardado como PDF exitosamente.");
                } catch (\Throwable $e) {
                    $session->msg('d', "No se pudo convertir la imagen a PDF. Intenta con otra foto o sube el ticket como PDF.");
                }
            }
        } else {
            $session->msg('d', "Tipo de archivo no soportado. Solo PDF o imágenes.");
        }
    } else {
        $session->msg('d', "Error al subir el archivo de ticket.");
    }

    redirect('10-control_cierre', false);
}
?>

<?php include_once('layouts/header.php'); ?>

<?php if (!is_null($select_type)): ?>
<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
  </div>
</div>

<form method="post" action="10-cut_month_2?select_type=<?php echo $select_type ?>" enctype="multipart/form-data" class="clearfix">
    <div class="row">
      <div class="col-md-12">
        <div class="panel panel-default">
        <div class="panel-format-neutral clearfix">
          <strong><span class="glyphicon-panel glyphicon-list-alt"></span> <span>Agregar Datos</span></strong>
          <div class="pull-right">
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          </div>
        </div>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;"><?php echo $select[$select_type] ?></th></tr>
    </table>

    <table class="table">
      <tr>
        <td style="width: 5%;"></td>
        <td class="text-center" style="width: 15%;">
          <label for="start_date">Desde:</label>
          <input value="<?php echo $last_submit[0]['fecha_final'] ?? ''; ?>" type="text" id="start_date" name="start_date" class="form-control form-number text-center" required>
        </td>
        <td class="text-center" style="width: 15%;">
          <label for="end_date">Hasta:</label>
          <input value="" type="text" id="end_date" name="end_date" class="form-control form-number text-center" required>
        </td>
        <td style="width: 5%;"></td>
      </tr>
      <tr>
        <td colspan="4" style="padding: 10px 5%;">
          <label>Tipos de Documento:</label>
          <div style="border:1px solid #ddd; border-radius:4px; padding:10px 16px; background:#fff; display:flex; flex-wrap:wrap; gap:6px 24px;">
          <?php $i = 1; while ($i < count($nombreformato)):
            if($select_type === '1'){
              $doc_label = $nombreformato[$i];
            }elseif($select_type === '2'){
              $doc_label = $nombreformato[$i][1];
            }elseif($select_type === '3'){
              $doc_label = $nombreformato[$i]['name_doc'];
            }
          ?>
            <label style="font-weight:normal; cursor:pointer; white-space:nowrap; margin:0;">
              <input type="checkbox" name="data-23[]" value="<?php echo $i ?>" class="doc-check">
              &nbsp;<?php echo htmlspecialchars($doc_label); ?>
            </label>
          <?php $i++; endwhile; ?>
          </div>
          <small><a href="#" id="checkAll">Seleccionar todos</a> &nbsp;|&nbsp; <a href="#" id="uncheckAll">Limpiar</a></small>
        </td>
      </tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="file-ticket">Archivo de ticket:</label>
        <div class="form-group"><div class="input-group">
          <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar<input type="file" name="file_ticket" style="display:none;" accept=".pdf,.jpg,.jpeg,.png" required></label></span>
          <input type="text" class="form-control" id="file_ticket_name" readonly>
        </div></div>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;"></td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="10-cut_month_2" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Generar</button>
      </td>
    </table>

    </div></div></div>
</form>

<script>
document.querySelectorAll('input[type="file"]').forEach(function(input) {
  input.addEventListener('change', function() {
    var label = this.closest('.input-group').querySelector('input[type="text"]');
    if (label) label.value = this.files[0] ? this.files[0].name : '';
  });
});
document.getElementById('checkAll')  && document.getElementById('checkAll').addEventListener('click',   function(e){ e.preventDefault(); document.querySelectorAll('.doc-check').forEach(function(c){ c.checked = true; }); });
document.getElementById('uncheckAll') && document.getElementById('uncheckAll').addEventListener('click', function(e){ e.preventDefault(); document.querySelectorAll('.doc-check').forEach(function(c){ c.checked = false; }); });
</script>

<?php else: ?>
  <div class="panel-body">
    <div class="row">
      <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    </div>
  </div>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-list-alt"></span> <span>Agregar Datos</span></strong>
      <div class="pull-right">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Elije el Tipo de Formato:</th></tr>
    </table>
    <table class="table">
      <td class="text-left" style="width: 15%;">
        <a href="10-cut_month_2?select_type=1" class="btn btn-warning"><span class='glyphicon glyphicon-book'>  </span> Formato Unico</a>
        <a href="10-cut_month_2?select_type=2" class="btn btn-accept"><span class='glyphicon glyphicon-book'>  </span> Formato Homologado</a>
        <a href="10-cut_month_2?select_type=3" class="btn btn-info"><span class='glyphicon glyphicon-book'>  </span> Anotaciones Marginales</a>
      </td>
      <td class="text-center" style="width: 5%;"></td>
    </table>
  </div></div></div>
<?php endif ?>

<?php include_once('layouts/footer.php'); ?>
