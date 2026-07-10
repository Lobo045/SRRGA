<?php
// Buffer de salida: evita que cualquier notice/warning de la cadena de
// includes se cuele como texto antes del binario del Excel y lo corrompa.
ob_start();

require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  while (ob_get_level()) { ob_end_clean(); }
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->fromArray(
  ['prod_nombre', 'prod_clave', 'prod_precio', 'prod_tipo', 'prod_unidad', 'cantidad', 'cant_cajas', 'ped_req_folio', 'ped_req_fecha'],
  NULL, 'A1'
);

// Descartar cualquier salida acumulada por los includes antes de escribir el binario
while (ob_get_level()) { ob_end_clean(); }

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="plantilla_stock_inicial.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;