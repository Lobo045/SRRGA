<?php //Formato unico (Certificada)
require_once('includes/load.php');
sleep(1);
if (isset($_POST)) {
  $ran1_1 = (string)$_POST['ran1_08_d'];
  $price = $db->query("SELECT format_cant,format_min,format_min_2,format_max_2 FROM `rc_alm_form` WHERE id='8';");
  foreach($price as $pri):
  $price = remove_junk($pri['format_cant']);
  $f_min = remove_junk($pri['format_min']);
  $f_min =  ($f_min + 1);
  endforeach;
  $result_1 = $db->query("SELECT ra1_alm FROM `rc_alm_box` WHERE ra1_alm='$ran1_1' AND format_alm='8'");
  $result_2 = $db->query("SELECT * FROM `rc_alm_box` WHERE ra1_alm >'$ran1_1'-$price AND ra2_alm < '$ran1_1'+$price  AND format_alm='8' ORDER BY 'ra1_alm' ASC; ");
  if ($ran1_1 === ''){echo '<div class="alert alert-warning">Requerido</div>';}
  else{
    if (strlen($ran1_1) < $f_min)
    {echo '<div class="alert alert-danger">Se requiere '.$f_min.' Numeros.</div>';} 
    }
}
?>