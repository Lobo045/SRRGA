<?php //Formato Solicitud de Matrimonio
require_once('includes/load.php');
sleep(1);
if (isset($_POST)) {
  $ran1_4 = (string)$_POST['ran1_4'];
  $price = $db->query("SELECT format_cant,format_min,format_min_2,format_max_2 FROM `rc_alm_form` WHERE id='4';");
  foreach($price as $pri):
  $price = remove_junk($pri['format_cant']);
  $f_min = remove_junk($pri['format_min']);
  $min = remove_junk($pri['format_min_2']);
  $max = remove_junk($pri['format_max_2']);
  endforeach;
  $result_1 = $db->query("SELECT ra1_alm FROM `rc_alm_box` WHERE (solu_alm IN ('1','2','3','4') AND ra1_alm='$ran1_4' AND format_alm='4')");
  //$result_2 = $db->query("SELECT * FROM `rc_alm_box` WHERE ra1_alm >'$ran1_4'-$price AND ra2_alm < '$ran1_4'+$price AND format_alm='4' ORDER BY 'ra1_alm' ASC; ");
  if ($ran1_4 === '') {
    echo '<div class="alert alert-warning">Requerido</div>';
  }
  else{
    if ($result_1->num_rows > 0) {
    echo '<div class="alert alert-danger">Rango de folio Duplicada.</div>';
    } 
    else {
      if ($ran1_4 <= $min) // 6 Digitos en total, 5 Minimo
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