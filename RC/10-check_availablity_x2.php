<?php //Formato unico (Certificada)
require_once('includes/load.php');
sleep(1);
if (isset($_POST)) {
    $ran2 = (string)$_POST['ran2'];
    $price = $db->query("SELECT format_cant FROM `rc_alm_form` WHERE id='1';");
    foreach($price as $pri):
    $price = remove_junk($pri['format_cant']);
    endforeach;
    
    $result_1 = $db->query("SELECT ra2_alm FROM `rc_alm_box` WHERE ra2_alm='$ran2'");
    $result_2 = $db->query("SELECT * FROM `rc_alm_box` WHERE ra1_alm >'$ran2'-$price AND ra2_alm < '$ran2'+$price ORDER BY 'ra1_alm' ASC; ");
    
    if ($ran2 <= '9999999') {
        echo '<div class="alert alert-danger">Se requieren 8 Numeros.</div>';
    } 

    else {
    if ($ran2 === '') {
        echo '<div class="alert alert-warning">Requerido</div>';
    }


    else 
    {

        if ($result_2->num_rows > 0) {
            echo '<div class="alert alert-danger">Rango de folio ya ingresado.</div>';
            } 
            
            else { 
        
        if ($result_1->num_rows > 0) 
        {
            echo '<div class="alert alert-danger">Rango de folio Duplicada.</div>';
        } 
        else 
        {
            echo '<div class="alert alert-success">Correcto</div>';
        }
    }

    
}
}
}
?>