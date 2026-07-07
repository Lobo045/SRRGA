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
  $ped_id = isset($_POST['ped_id']) ? (int)$_POST['ped_id'] : 0;
  $obs    = isset($_POST['obs'])    ? remove_junk($_POST['obs']) : '';
  $lineas = isset($_POST['lineas']) ? json_decode($_POST['lineas'], true) : [];

  if (!$ped_id || empty($lineas)) {
    $response['msg'] = 'Datos incompletos.';
  } else {
    $pedido = sum_find_pedido($ped_id);

    if (!$pedido || $pedido['ped_estado'] == '3' || $pedido['ped_estado'] == '4') {
      $response['msg'] = 'Pedido no válido o ya cerrado.';
    } else {
      $con_disc = false;
      foreach ($lineas as $l) {
        if ((int)$l['cant_rec'] !== (int)$l['cant_sol']) { $con_disc = true; break; }
      }
      $rec_estado = $con_disc ? 2 : 1;

      $rec_id = sum_add_recepcion($ped_id, $obs, $rec_estado, $useradd);

      if (!$rec_id) {
        $response['msg'] = 'Error al crear la recepción.';
      } else {
        foreach ($lineas as $l) {
          $ped_det_id = (int)$l['ped_det_id'];
          $prod_id    = (int)$l['prod_id'];
          $cant_rec   = (int)$l['cant_rec'];
          $cant_sol   = (int)$l['cant_sol'];
          if ($cant_rec <= 0) continue;
          sum_add_recepcion_det($rec_id, $prod_id, $ped_det_id, $cant_rec, $cant_sol);
          sum_update_stock_add($prod_id, $cant_rec);
          sum_update_pedido_det_cant_rec($ped_det_id, $cant_rec);
        }
        sum_update_pedido_estado($ped_id);
        sum_log('rc_sum_recepcion', $rec_id, 'RECIBIR', "Pedido ID:{$ped_id}", $useradd);
        $response = ['ok' => true, 'msg' => 'Recepción guardada correctamente.'];
      }
    }
  }
}

ob_end_clean();
header('Content-Type: application/json');
echo json_encode($response);