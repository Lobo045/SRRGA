<?php 
require_once('includes/load.php');
sleep(1);
if (isset($_POST)) {
    $order = (string)$_POST['order'];
    
    $result = $db->query("SELECT ord_alm FROM `rc_alm_rem` WHERE ord_alm='$order'");
    
    if ($order <= '9999') {
        echo '<label for="ord-alm">Comprobación:</div></label><div class="alert alert-danger">Se requieren 5 Numeros.</div>';
    } 
    

    else {
    if ($order === '') {
        echo '<label for="ord-alm">Comprobación:</div></label><div class="alert alert-warning">Requerido</div>';
    }

    else {
    if ($result->num_rows > 0) {
        echo '<label for="ord-alm">Comprobación:</div></label><div class="alert alert-danger">Orden Duplicada.</div>';
    } else {
        echo '<label for="ord-alm">Comprobación:</div></label><div class="alert alert-success">No Ingresado</div>';
    }
}
}
}
?>