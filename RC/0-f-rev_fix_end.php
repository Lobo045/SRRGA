<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registro de Soporte';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $all_oact = find_allactive('tip_sup');
  $all_pfix = find_allactivedesc('priority');
  $id_control = (int)$_GET['id'];
  $f_rev = find_rev_fix((int)$_GET['id']);
  $f_open = find_rev_fix_h($id_control);
?>

<?php
  $update_fix = update_rev_fix_end($id_control,$usfix);
  $session->msg('s',"Registro Fix Finalizado");
  redirect('0-control_fix', false);
?>

<?php include_once('layouts/footer.php'); ?>
