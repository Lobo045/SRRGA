<?php 
require_once('includes/load.php');
sleep(1);
if (isset($_POST)) {
    $nser = (string)$_POST['nser'];
    
    $result = $db->query("SELECT pro_ser FROM `products` WHERE pro_ser='$nser'");
    
    if ($nser === '') {
        echo '<label">Comprobación:</div></label><div class="alert alert-warning">Ingrese Dato.</div>';
    }

    else {
    if ($result->num_rows > 0) {
        echo '<label">Comprobación:</div></label><div class="alert alert-danger">N/S ya esta Ingresado.</div>';
    } else {
        echo '<label">Comprobación:</div></label><div class="alert alert-success">N/S No Ingresado</div>';
    }
}
}
?>