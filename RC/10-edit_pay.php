<?php
  $page_title = 'Editar Registro';
  require_once('includes/load.php');
  use Dompdf\Dompdf;
  page_require_level(9);
  $select      = ["","Formato Unico","Formato Homologado","Anotaciones Marginales"];
  $user        = current_user();
  $place       = $user['pla_us'];
  $id          = isset($_GET['id']) ? intval($_GET['id']) : 0;

  if ($id === 0) {
    redirect('10-control_cierre', false);
  }

  $registro = find_by_sql("SELECT * FROM cierre_formato WHERE id = {$id} LIMIT 1");

  if (empty($registro)) {
    $session->msg('d', "Registro no encontrado.");
    redirect('10-control_cierre', false);
  }

  $registro = $registro[0];
?>

<?php
if (isset($_POST['10-edit_pay'])) {

    $data_sd    = remove_junk($db->escape($_POST['start_date']));
    $data_ed    = remove_junk($db->escape($_POST['end_date']));
    $data_st    = intval($_POST['select_type']);
    $fileTicket = $_FILES['file_ticket'];

    $filePath   = $registro['file_path2'];

    // Si subió un archivo nuevo, reemplazarlo
    if ($fileTicket['error'] === UPLOAD_ERR_OK) {
        $Year   = date('Y');
        $dir_i  = "uploads/docs/10/Data-e/{$Year}/{$place}";

        if (!file_exists($dir_i)) {
            mkdir($dir_i, 0777, true);
        }

        $new_name = randString(8).'0';
        $newPath  = "$dir_i/$new_name.pdf";
        $ext      = strtolower(pathinfo($fileTicket['name'], PATHINFO_EXTENSION));

        if ($ext === 'pdf') {
            if (move_uploaded_file($fileTicket['tmp_name'], $newPath)) {
                $filePath = $newPath;
                $session->msg('s', "Ticket actualizado exitosamente.");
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
            file_put_contents($newPath, $dompdf->output());
            $filePath = $newPath;
            $session->msg('s', "Ticket convertido y actualizado exitosamente.");
        } else {
            $session->msg('d', "Tipo de archivo no soportado. Solo PDF o imágenes.");
        }
    }

    global $db;
    $sql  = "UPDATE cierre_formato SET ";
    $sql .= "select_type = {$data_st}, ";
    $sql .= "fecha_inicio = '{$data_sd}', ";
    $sql .= "fecha_final = '{$data_ed}', ";
    $sql .= "file_path2 = '{$filePath}' ";
    $sql .= "WHERE id = {$id}";
    $db->query($sql);

    $session->msg('s', "Registro actualizado correctamente.");
    redirect('10-control_cierre', false);
}
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
  <div class="row">
    <div class="col-md-12"><?php echo display_msg($msg); ?></div>
  </div>
</div>

<form method="post" action="10-edit_pay?id=<?php echo $id; ?>" enctype="multipart/form-data" class="clearfix">
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-format-neutral clearfix">
          <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Editar Registro #<?php echo $id; ?></strong>
          <div class="pull-right">
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          </div>
        </div>

        <table class="table">
          <td class="text-center" style="width: 5%;"></td>
          <td class="text-center" style="width: 20%;">
            <label class="control-label">Tipo de Formato:</label>
            <select name="select_type" class="form-control" required>
              <?php for ($i = 1; $i <= 3; $i++): ?>
                <option value="<?php echo $i; ?>" <?php echo ($registro['select_type'] == $i) ? 'selected' : ''; ?>>
                  <?php echo $select[$i]; ?>
                </option>
              <?php endfor; ?>
            </select>
          </td>
          <td class="text-center" style="width: 5%;"></td>
          <td class="text-center" style="width: 15%;">
            <label class="control-label">Desde:</label>
            <input type="text" name="start_date" value="<?php echo htmlspecialchars($registro['fecha_inicio']); ?>" class="form-control form-number text-center" required>
          </td>
          <td class="text-center" style="width: 5%;"></td>
          <td class="text-center" style="width: 15%;">
            <label class="control-label">Hasta:</label>
            <input type="text" name="end_date" value="<?php echo htmlspecialchars($registro['fecha_final']); ?>" class="form-control form-number text-center" required>
          </td>
          <td class="text-center" style="width: 5%;"></td>
        </table>

        <table class="table">
          <td class="text-center" style="width: 20%;"></td>
          <td class="text-center" style="width: 30%;">
            <label class="control-label">Archivo de ticket (dejar vacío para conservar el actual):</label>
            <?php if (!empty($registro['file_path2'])): ?>
              <p><small class="text-muted">Actual: <?php echo htmlspecialchars(basename($registro['file_path2'])); ?></small></p>
            <?php endif; ?>
            <div class="form-group"><div class="input-group">
              <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar<input type="file" name="file_ticket" style="display:none;" accept=".pdf,.jpg,.jpeg,.png"></label></span>
              <input type="text" class="form-control" id="file_ticket_name" readonly>
            </div></div>
          </td>
          <td class="text-center" style="width: 20%;"></td>
        </table>

        <table class="table">
          <td class="text-center" style="width: 40%;"></td>
          <td class="text-center" style="width: 5%;"></td>
          <td class="text-center" style="width: 5%;">
            <button type="submit" name="10-edit_pay" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Guardar</button>
          </td>
        </table>

      </div>
    </div>
  </div>
</form>

<script>
document.querySelectorAll('input[type="file"]').forEach(function(input) {
  input.addEventListener('change', function() {
    var label = this.closest('.input-group').querySelector('input[type="text"]');
    if (label) label.value = this.files[0] ? this.files[0].name : '';
  });
});
</script>

<?php include_once('layouts/footer.php'); ?>
