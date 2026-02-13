<?php 
require_once('includes/load.php');
sleep(1);
if (isset($_POST)) {
    $ipadm = (string)$_POST['ipadm'];
    
    $result = $db->query("SELECT pro_ip FROM `products` WHERE pro_ip='$ipadm'");
    
    if ($ipadm === '') {
        echo '<label>Comprobación:</div><div class="alert alert-warning">Ingrese Dato.</div>';
    }

    else {
    if ($result->num_rows > 0) {
        echo '<label>Comprobación:</div><div class="alert alert-danger">IP ya esta Ingresado.</div>';
    } else {
        echo '<label>Comprobación:</div><div class="alert alert-success">IP No Ingresado</div>';
    }
}
}
?>