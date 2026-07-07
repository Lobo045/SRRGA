<?php
/*
    El contador de visitas más simple
*/
$date = date('d-m-Y');
$Month = date('m');
$Year = date('Y');
$IP = $_SERVER['REMOTE_ADDR'] ?? '';
$username = $username ?? '';
$nombreArchivo = "./../0-Report/User-Idle/$Year/$Month/$IP/Idle-$username-{$IP}-$date-2.txt";
# Obtenemos su contenido
$contenido = file_exists($nombreArchivo) ? trim(file_get_contents($nombreArchivo)) : '';
# Si está vacío, lo igualamos a cero
if ($contenido == "") {
    $visitas = 0;
} else {
    # Si no, las visitas son lo que tenga el archivo
    $visitas = intval($contenido);
    if ($visitas >= "2") {
        redirect('./../403',false);
    }
}
?>