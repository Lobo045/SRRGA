<?php
    require_once('includes/load.php');

    $id          = (int)$_GET['id'];

    global $db;
    $sql = "UPDATE 11_brig 
    SET time_type = NULL
    WHERE id = $id;";

    if($db->query($sql)){

    $session->msg('s', 'Se Cancelo el documento');
    redirect('♤-main_menu', false);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('♤-main_menu', false);
    }
?>
