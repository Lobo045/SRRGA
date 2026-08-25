<?php
// Buffer de salida: evita que cualquier notice/warning de la cadena de
// includes se cuele como texto antes del binario del Excel y lo corrompa.
ob_start();

require_once('includes/load.php');

$user        = current_user();
$place       = $user['pla_us'];
$select_type = isset($_GET['select_type']) ? (int)$_GET['select_type'] : 0;
$mes         = isset($_GET['mes']) ? (int)$_GET['mes'] : 0;
$anio        = isset($_GET['anio']) ? (int)$_GET['anio'] : 0;

if (!in_array($select_type, [1, 2], true) || $mes < 1 || $mes > 12 || $anio < 2010) {
  while (ob_get_level()) { ob_end_clean(); }
  $session->msg('d', 'Selecciona Formato, Mes y Año antes de descargar la plantilla.');
  redirect('10-add_registry_bulk_excel');
}

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Font;

$formatoNombre = $select_type === 1 ? 'Unico' : 'Homologado';
$firma = $formatoNombre . ' ' . str_pad((string)$mes, 2, '0', STR_PAD_LEFT) . '-' . $anio;

$headers = ['No. Folio', 'Fecha de Registro', 'Tipo de Registro', 'Institución Bancaria', 'Referencia de Depósito', 'Fecha de Depósito'];
if ($select_type === 2) {
  $headers[] = 'Folio Sistema';
  $headers[] = 'Folio Formato Único (NAC)';
}

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Fila 1: firma de control (se valida al subir el archivo, evita mezclar
// plantillas de un formato/mes distinto al declarado).
$sheet->setCellValue('A1', $firma);
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);

// Fila 2: encabezados.
$sheet->fromArray($headers, NULL, 'A2');
$ultimaCol = $sheet->getHighestColumn();
$sheet->getStyle('A2:' . $ultimaCol . '2')->getFont()->setBold(true);

foreach (range('A', $ultimaCol) as $col) {
  $sheet->getColumnDimension($col)->setWidth(22);
}

while (ob_get_level()) { ob_end_clean(); }

$filename = 'Plantilla ' . $firma . '.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
