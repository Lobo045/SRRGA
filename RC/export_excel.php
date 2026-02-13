<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('includes/load.php');
require_once('vendor/autoload.php');

if (!class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet')) {
    die("⚠️ PhpSpreadsheet not loaded. Check composer installation or autoload path.");
}


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$start = $_GET['start_date'] ?? '';
$end = $_GET['end_date'] ?? '';

if (!$start || !$end) {
  die("No se proporcionaron fechas.");
}

$start = $db->escape($start);
$end = $db->escape($end);

$sql = "SELECT id, date_reg, fo_homo, fo_sis, fo_uni, registro, banca, Ref_Banca, date_dept 
        FROM formato_almacen 
        WHERE date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
        ORDER BY date_reg DESC";

$result = $db->query($sql);
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->fromArray(
  ['#', 'Fecha Registro', 'Folio Homologado', 'Folio Sistema', 'Folio Único', 'Registro', 'Banca', 'Ref. Bancaria', 'Fecha Depósito'],
  NULL, 'A1'
);

$rowNum = 2;
while ($row = $result->fetch_assoc()) {
  $sheet->fromArray(array_values($row), NULL, 'A' . $rowNum++);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="reporte_rango.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
