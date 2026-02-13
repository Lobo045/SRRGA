<?php 
require_once('includes/load.php');
sleep(1);
if (isset($_POST)) {
    $code = (string)$_POST['code'];
    
    $result = $db->query("SELECT pro_code FROM `products` WHERE pro_code='$code'");
    
    if ($code === '') {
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