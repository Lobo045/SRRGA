<?php
ob_start();
require_once('includes/load.php');
page_require_level(9);
ob_end_clean();
header('Content-Type: application/json');

$dist_id = isset($_GET['dist_id']) ? (int)$_GET['dist_id'] : 0;
if (!$dist_id) { echo json_encode([]); exit; }

$detalle = sum_distribucion_det($dist_id);
echo json_encode($detalle);
