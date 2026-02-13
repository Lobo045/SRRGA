<?php
require_once('includes/load.php');

$start = $_POST['start_date'] ?? '';
$end = $_POST['end_date'] ?? '';

if (!$start || !$end) {
  echo json_encode([]);
  exit;
}

// Escape user input
$start = $db->escape($start);
$end = $db->escape($end);

// Adjust to include full day range
// Example: if user selects 2025-10-10 to 2025-10-12
// -> it includes everything from 2025-10-10 00:00:00 to 2025-10-12 23:59:59
$sql = "SELECT id, date_reg, fo_homo, fo_sis, fo_uni, registro, banca, Ref_Banca, date_dept 
        FROM formato_almacen 
        WHERE date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
        ORDER BY date_reg DESC";

$result = $db->query($sql);
$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode($data);
?>
