<?php
require_once('includes/load.php');
sleep(1);
if (isset($_POST)) {
  $validator = ($_POST['validator']);
  $result_1 = $db->query("SELECT g_v_code FROM `g_table_adef` WHERE g_v_code='$validator' AND g_v_dl='1'");
  if ($validator === '') {
    echo '<div class="alert alert-warning">Requerido</div>';
  }
  else{
    if ($result_1->num_rows > 0) {
    //echo '<div class="alert alert-danger">Rango de folio Duplicada.</div>';
    echo '<div class="alert alert-success">Documento Valido</div>';
    } 
    else {
      echo '<div class="alert alert-danger">Codigo no Valido, favor de revisar.</div>'; 
    }
  
  }
}
?>