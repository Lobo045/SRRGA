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
?>

<?php
if (isset($_POST['10-cut_month_2'])) {

    $user_id        = remove_junk(ucfirst($user["id"]));

    $data_23        = $select_type;
    $data_sd        = remove_junk($db->escape($_POST['start_date']));
    $data_ed        = remove_junk($db->escape($_POST['end_date']));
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
    $sql = "INSERT INTO cierre_formato(select_type, place, fecha_inicio, fecha_final, file_path2)
            VALUES ({$data_23}, {$place}, '{$data_sd}', '{$data_ed}', '{$filePath}');";
    $db->query($sql);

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
            $imageData = base64_encode(file_get_contents($fileTicket['tmp_name']));
            $src  = 'data:image/' . $ext . ';base64,' . $imageData;
            $html = '<html><body style="text-align:center;"><img src="' . $src . '" style="max-width:100%;max-height:100%;"/></body></html>';
            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            file_put_contents($filePath, $dompdf->output());
            $session->msg('s', "Ticket convertido y guardado como PDF exitosamente.");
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
      <td class="text-center" style="width: 5%;"></td>
      <td class="text-center" style="width: 10%;">
        <label for="start_date">Desde:</label>
        <input value="<?php echo $last_submit[0]['fecha_final'] ?? ''; ?>" type="text" id="start_date" name="start_date" class="form-control form-number text-center" required>
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="end_date">Hasta:</label>
        <input value="" type="text" id="end_date" name="end_date" class="form-control form-number text-center" required>
      </td>
      <td class="text-center" style="width: 5%;"></td>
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
