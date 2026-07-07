<?php
ob_start();
require_once('includes/load.php');
page_require_level(9);
ob_end_clean();
header('Content-Type: application/json');

$prod_id = isset($_GET['prod_id']) ? (int)$_GET['prod_id'] : 0;
if (!$prod_id) {
  echo json_encode(['prod_id' => 0, 'cantidad' => 0]);
  exit;
}
echo json_encode(['prod_id' => $prod_id, 'cantidad' => sum_stock_by_producto($prod_id)]);