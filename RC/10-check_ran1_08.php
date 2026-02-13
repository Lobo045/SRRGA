<?php //Formato unico (Certificada)
require_once('includes/load.php');
sleep(1);
if (isset($_POST)) {
  $ran1_8 = (string)$_POST['ran1_8'];
  $price = $db->query("SELECT fformat_cant,format_min,format_min_2,format_max_2 FROM `rc_alm_form` WHERE id='8';");
  foreach($price as $pri):
  $price = remove_junk($pri['format_cant']);
  $f_min = remove_junk($pri['format_min']);
  $min = remove_junk($pri['format_min_2']);
  $max = remove_junk($pri['format_max_2']);
  endforeach;
  $result_1 = $db->query("SELECT ra1_alm FROM `rc_alm_box` WHERE (solu_alm IN ('1','2','3','4') AND ra1_alm='$ran1_8' AND format_alm='8')");
  //$result_2 = $db->query("SELECT * FROM `rc_alm_box` WHERE ra1_alm >'$ran1_8'-$price AND ra2_alm < '$ran1_8'+$price  AND format_alm='8' ORDER BY 'ra1_alm' ASC; ");
  if ($ran1_8 === '') {
    echo '<div class="alert alert-warning">Requerido</div>';
  }
  else{
    if ($result_1->num_rows > 0) {
    echo '<div class="alert alert-danger">Rango de folio Duplicada.</div>';
    } 
    else {
      if ($ran1_8 <= $min) // 5 Digitos en total, 4 Minimo
      {
      echo '<div class="alert alert-danger">Se requieren minimo '.$f_min.' Numeros.</div>';
      } 
      else {
        //if ($result_2->num_rows > 0) {
        //echo '<div class="alert alert-danger">Rango de folio ya ingresado.</div>';
        //} 
        //else 
        //{
          echo '<div class="alert alert-success">No Ingresado</div>';        
        //}
      }
    }
  }
}
?>