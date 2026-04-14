<?php
require_once 'includes/load.php';
require 'vendor/autoload.php'; // ✅ Excel support

use PhpOffice\PhpSpreadsheet\IOFactory;

$page_title = 'Finalizados';

// ================= EXCEL =================
$excelData = [];

if (isset($_FILES['excel_file']) && $_FILES['excel_file']['error'] == 0) {

  $fileTmpPath = $_FILES['excel_file']['tmp_name'];
  $fileName = $_FILES['excel_file']['name'];
  $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

  if ($fileExtension == 'xlsx' || $fileExtension == 'xls') {
    try {
      $spreadsheet = IOFactory::load($fileTmpPath);
      $sheet = $spreadsheet->getActiveSheet();

      foreach ($sheet->toArray() as $index => $row) {
        if ($index == 0) continue;

        $excelData[] = [
          "date_reg" => $row[0] ?? '',
          "registro" => $row[1] ?? '',
          "precio" => $row[2] ?? '',
          "banca" => $row[3] ?? '',
          "Ref_Banca" => $row[4] ?? '',
          "date_dept" => $row[5] ?? ''
        ];
      }

    } catch (Exception $e) {
      echo "Error Excel: " . $e->getMessage();
    }
  }
}
// ================= END EXCEL =================


// ====== CONFIGURACIONES ======
$por_pagina = isset($_GET['por_pagina']) ? intval($_GET['por_pagina']) : 10;
$pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
$select_type = $_GET['select_type'];
$user = current_user();
$place = $user['pla_us'];

$unic_format = ["FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO", "FORMATO ÚNICO EXCENTO"];
$formatoUnicoPrecio = ["",70, NULL, 117];

$fecha = date('Y/m/d');

$data_2 = $_GET['data_2'];
$data_3 = $_GET['data_3'];
$data_4 = $_GET['data_4'];
$data_5 = $_GET['data_5'];
$data_6 = $_GET['data_6'];
$data_23 = $_GET['data_23'];
$data_16 = $_GET['data_16'];

$ult_res = lookuplast_format($place, $select_type);
$format_info = search_keyFormat($user['pla_us'], $select_type);

if($format_info[0] === NULL){
  $session->msg("d", "NO TIENE NUMEROS DE FOLIO");
  redirect('10-control_reception_neo?select_type='.$select_type);
}

$ult_res = lookuplast_format($place, $select_type);

if(isset($_GET['inicio'])){
  $inicio = intval($_GET['inicio']);
}elseif($format_info[0]['ra1_entr'] > $ult_res[0]['fo_homo']){
  $inicio = $format_info[0]['ra1_entr'];
}else{
  $inicio = $ult_res[0]['fo_homo'];
}

$fin = isset($_GET['fin']) ? intval($_GET['fin']) : $format_info[0]['ra2_entr'];
$id_key_format = (int)$format_info[0]['id'];

$offset = ($pagina - 1) * $por_pagina;


// ================= AJAX SAVE =================
if (isset($_POST['action']) && $_POST['action'] === 'bulk_save') {

  $rows = json_decode($_POST['rows'], true);

  foreach ($rows as $row) {

    $fo_homo = intval($row['fo_homo']);

    if($fo_homo != NULL){
      $db->query("
        INSERT INTO formato_almacen
        (fo_homo, select_type, lugar, date_reg, registro, precio, banca, Ref_Banca, date_dept)
        VALUES
        ($fo_homo, $select_type, $place,
        '{$db->escape($row['date_reg'])}',
        '{$db->escape($row['registro'])}',
        {$db->escape($row['precio'])},
        '{$db->escape($row['banca'])}',
        '{$db->escape($row['Ref_Banca'])}',
        '{$db->escape($row['date_dept'])}')
      ");

      $db->query("UPDATE format_key SET restantes = restantes - 1 WHERE id = $id_key_format;");
    }
  }

  echo "ok";
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title><?= $page_title ?></title>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>
td[contenteditable="true"] { background: #fff; }
td[contenteditable="true"]:focus { background: #e8f0fe; }
</style>
</head>

<?php include_once('layouts/header.php'); ?>

<div class="panel panel-default">
<div class="panel-heading">

<!-- ✅ EXCEL UPLOAD -->
<form method="POST" enctype="multipart/form-data" style="margin-bottom:10px;">
  <input type="file" name="excel_file" accept=".xlsx,.xls" required>
  <button type="submit" class="btn btn-primary">
    Cargar Excel
  </button>
</form>

<button id="guardarTodo" class="btn btn-success">Guardar</button>

</div>

<table class="table table-bordered">
<thead>
<tr>
<th>Folio</th>
<th>Fecha Registro</th>
<th>Tipo</th>
<th>Precio</th>
<th>Banca</th>
<th>Referencia</th>
<th>Fecha Transferencia</th>
</tr>
</thead>

<tbody>

<?php 
$excelIndex = 0;

for ($i = $inicio; $i <= $fin; $i++): 
  $dato = [];

  if (!empty($excelData[$excelIndex])) {
    $dato = $excelData[$excelIndex];
    $excelIndex++;
  }
?>

<tr>
<td data-campo="fo_homo"><?= $i ?></td>

<td><input type="date" data-campo="date_reg" value="<?= $dato['date_reg'] ?? '' ?>"></td>

<td>
<select data-campo="registro">
<option value="">--</option>
<?php foreach ($unic_format as $k => $op): ?>
<option value="<?= $k ?>" <?= (($dato['registro'] ?? '') == $k) ? 'selected' : '' ?>>
<?= $op ?>
</option>
<?php endforeach; ?>
</select>
</td>

<td contenteditable="true" data-campo="precio"><?= $dato['precio'] ?? '' ?></td>
<td contenteditable="true" data-campo="banca"><?= $dato['banca'] ?? '' ?></td>
<td contenteditable="true" data-campo="Ref_Banca"><?= $dato['Ref_Banca'] ?? '' ?></td>
<td><input type="date" data-campo="date_dept" value="<?= $dato['date_dept'] ?? '' ?>"></td>

</tr>

<?php endfor; ?>

</tbody>
</table>

</div>

<script>
$('#guardarTodo').on('click', function(){

let data = [];

$('tbody tr').each(function(){
  let row = {};
  let tr = $(this);

  row.fo_homo = tr.find('[data-campo="fo_homo"]').text().trim();

  tr.find('[contenteditable]').each(function(){
    row[$(this).data('campo')] = $(this).text().trim();
  });

  tr.find('input, select').each(function(){
    let campo = $(this).data('campo');
    if(campo) row[campo] = $(this).val();
  });

  data.push(row);
});

$.post('', {
  action: 'bulk_save',
  rows: JSON.stringify(data)
}, function(){
  alert("Guardado ✅");
  location.reload();
});

});
</script>

<?php include_once('layouts/footer.php'); ?>
</html>