<?php 
require_once('includes/load.php');
sleep(1);
if (isset($_POST)) {
    $box = (string)$_POST['box'];
    
    $result = $db->query("SELECT box_alm FROM `rc_alm_box` WHERE box_alm='$box'");
    
    if ($box === '') {
        echo '<label for="ord-alm">Comprobación:</div></label><div class="alert alert-warning">Requerido</div>';
    }

    else {
    if ($result->num_rows > 0) {
        echo '<label for="ord-alm">Comprobación:</div></label><div class="alert alert-danger">Caja Duplicada.</div>';
    } else {
        echo '<label for="ord-alm">Comprobación:</div></label><div class="alert alert-success">No Ingresado</div>';
    }
}
}

?>