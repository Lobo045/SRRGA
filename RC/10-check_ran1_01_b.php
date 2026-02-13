<?php //Formato unico (Certificada)
require_once('includes/load.php');
sleep(1);
$secure_3 = remove_junk((int)$_GET['form']);
if (isset($_POST)) {
  $ran1_b = (string)$_POST['ran1-b'];
  $price = $db->query("SELECT format_cant FROM `rc_alm_form` WHERE id='1';");
  foreach($price as $pri):
  $price = remove_junk($pri['format_cant']);
  endforeach;
  $result_1 = $db->query("SELECT ra1_alm FROM `rc_alm_box` WHERE ra1_alm='$ran1_b' AND format_alm='1'");
  $result_2 = $db->query("SELECT * FROM `rc_alm_box` WHERE ra1_alm >'$ran1_b'-$price AND ra2_alm < '$ran1_b'+$price  AND format_alm='1' ORDER BY 'ra1_alm' ASC; ");
  if ($ran1_b === '') 
  {echo '<div class="alert alert-warning">Requerido</div>';}
  else{

    if ($result_1->num_rows > 0) 
    {echo '<div class="alert alert-danger">Rango de folio Duplicada.</div>';} 
    else {

      if ($ran1_b <= '9999999') 
      {echo '<div class="alert alert-danger">Se requieren 8 Numeros.</div>';} 
      else {

        if ($result_2->num_rows > 0) 
        {echo '<div class="alert alert-danger">Rango de folio ya ingresado.</div>';} 
        else 
        {echo '<div class="alert alert-success">No Ingresado '.$secure_3.'</div>';}
        }
      }
    }
  }
?>