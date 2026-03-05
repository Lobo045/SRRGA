<?php
    require_once('includes/load.php');

    $id          = $_GET['id'];
    $doc_id      = $_GET['doc_id'];
    $select      = $_GET['select'];

    global $db;
    $sql = "DELETE FROM rc_jucio_corr WHERE id = $id;";

    if($db->query($sql)){

    $session->msg('s', 'Se Cancelo el documento');
    redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
    }
?>
