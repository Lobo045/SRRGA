<?php
ob_start();
require_once('includes/load.php');
page_require_level(9);

$response = ['ok' => false, 'msg' => ''];

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '10' && $secure_dep !== '1') {
  $response['msg'] = 'Sin permiso.';
} elseif ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $response['msg'] = 'Método no permitido.';
} else {
  $lugar_id = isset($_POST['lugar_id']) ? (int)$_POST['lugar_id'] : 0;
  $obs      = isset($_POST['obs'])      ? remove_junk($_POST['obs']) : '';
  $lineas   = isset($_POST['lineas'])   ? json_decode($_POST['lineas'], true) : [];

  if (!$lugar_id || empty($lineas)) {
    $response['msg'] = 'Datos incompletos.';
  } else {
    $dist_id = sum_add_distribucion($lugar_id, $obs, $useradd);

    if (!$dist_id) {
      $response['msg'] = 'Error al crear la distribución.';
    } else {
      $insertados  = [];
      $stock_error = false;

      foreach ($lineas as $l) {
        $prod_id = (int)$l['prod_id'];
        $cant    = (int)$l['cant'];
        if ($prod_id <= 0 || $cant <= 0) continue;

        if (!sum_update_stock_sub($prod_id, $cant)) {
          $stock_error = true;
          break;
        }
        sum_add_distribucion_det($dist_id, $prod_id, $cant);
        $insertados[] = $db->insert_id();
      }

      if ($stock_error) {
        // Rollback
        foreach ($insertados as $det_id) {
          $db->query("UPDATE rc_sum_distribucion_det SET active='0' WHERE id='{$det_id}'");
        }
        $db->query("UPDATE rc_sum_distribucion SET active='0' WHERE id='{$dist_id}'");
        $response['msg'] = 'Stock insuficiente en uno o más productos. No se realizó ningún cambio.';
      } else {
        sum_log('rc_sum_distribucion', $dist_id, 'DISTRIBUIR', "Lugar ID:{$lugar_id}", $useradd);
        $response = ['ok' => true, 'msg' => 'Distribución guardada correctamente.'];
      }
    }
  }
}

ob_end_clean();
header('Content-Type: application/json');
echo json_encode($response);