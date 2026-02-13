<?php
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
?>

<?php
  $brig = find_by_id('brigada',(int)$_GET['id']);
  $brigada = $brig['id'];
  $bri_des = $brig['brig_descrip'];
  $pro_ser = $brig['pro_ser'];
  $bri_date = $brig['brig_dat'];
?>

<?php
  $berry = log_brigdel($brigada,$bri_des,$bri_date,$usermod);
  $delete_id = delete_by_id('brigada',(int)$_GET['id']);
  $delete_brigasist = delete_by_brigasist('brig_asist',(int)$_GET['id']);
  if($delete_id){
      $session->msg("s","Brigada Eliminada");
      redirect('11-control_brigadas');
  } else {
      $session->msg("d","Eliminación falló");
      redirect('11-control_brigadas');
  }
?>
