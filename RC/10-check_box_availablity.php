<?php 
//Codigo Incompleto, Verificando filtro
require_once('includes/load.php');
sleep(1);
if (isset($_POST)) {
    $boxav = (string)$_POST['boxav'];
    $Prueba = $useradd;
    
    $result = $db->query("xSELECT box_alm FROM `rc_alm_box` WHERE box_alm='$boxav', '$Prueba'");
    
    if ($boxav === '') {
        echo '<label>Comprobación:</div></label><div class="alert alert-warning">Ingrese Dato.</div>';
    }

    else {
    if ($result->num_rows > 0) {
        echo '<label>Comprobación:</div></label><div class="alert alert-danger">Codigo ya esta Ingresado.</div>';
    } else {
        echo '<label>Comprobación:</div></label><div class="alert alert-success">No Ingresado</div>';
    }
}
}
?>