<?php
/*
    El contador de visitas más simple
*/
$date = date('d-m-Y');
$Month = date('m');
$Year = date('Y');
$IP = $_SERVER['REMOTE_ADDR'] ?? '';
$nombreArchivo = "./../0-Report/User-Idle/$Year/$Month/$IP/Idle-{$IP}-$date-10.txt";
# Obtenemos su contenido
$contenido = file_exists($nombreArchivo) ? trim(file_get_contents($nombreArchivo)) : '';
# Si está vacío, lo igualamos a cero
if ($contenido == "") {
    $visitas = 0;
} else {
    # Si no, las visitas son lo que tenga el archivo
    $visitas = intval($contenido);
    if ($visitas >= "10") {
        redirect('./../403',false);
    }
}
?>