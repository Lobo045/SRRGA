<?php
require_once('includes/load.php');
global $db;

$data = json_decode(file_get_contents("php://input"), true);

foreach ($data as $row) {

    $id    = (int)$row['id'];
    $tipo  = $db->escape($row['tipo']);
    $quedo = $db->escape($row['quedo']);
    $error = $db->escape($row['error']);

    $sql = "UPDATE rc_jucio_corr 
            SET tipo = '{$tipo}',
                quedo = '{$quedo}',
                error = '{$error}'
            WHERE id = {$id}";

    $db->query($sql);
}

?>