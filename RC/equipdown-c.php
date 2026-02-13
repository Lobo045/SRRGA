<?php
  $page_title = 'Cambio Estado';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>

<?php
  $find_assign_one = find_tabla_id('users',(int)$product['pro_asign']);
  $all_user = find_allOrdus('users');
  $all_userar = find_all('user_area');
  $usermod = $_SESSION["user_id"];
?>



<?php //Asignado 94: como No Asignado y Lugar 56: Pabellon
  $query   = "UPDATE products SET baja_fech = NOW(), pro_stat = '6', ";
  $query  .=" pro_asign = '94', pro_ip = 'N/A',pla_sub = '56', pro_mun = '39', pro_ofi = '0', us_mod = '$usermod' ";
  $query  .=" WHERE pro_stat = '10' ";
  $result = $db->query($query);
  $session->msg('s',"Se ha actualizado el Listado. ");
  redirect('control_inv_baja', false);
?>


<?php include_once('layouts/header.php'); ?>
<?php include_once('layouts/footer.php'); ?>
