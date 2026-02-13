<?php //Formato unico (Certificada)
require_once('includes/load.php');
sleep(1);
if (isset($_POST)) {
  $data_1 = (string)$_POST['data-1'];
  $data_2 = (string)$_POST['data-2'];
  if ($data_1 === '') {
    echo '<div class="alert alert-warning"><span class="glyphicon-btn-xl glyphicon-exclamation-sign"></div>';
  }
  
  else{
    echo '<div class="alert alert-success"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span></div>';        
  }
}
?>