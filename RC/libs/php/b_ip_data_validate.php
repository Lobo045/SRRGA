<?php
/*
    El contador de visitas más simple
*/
$date = date('d-m-Y');
$Month = date('m');
$Year = date('Y');
$IP = $_SERVER['REMOTE_ADDR'] ?? '';
$nombreArchivo = "./../0-Report/Block-Auth/$IP/Block-{$IP}-0.txt";
# Obtenemos su contenido
$contenido = file_exists($nombreArchivo) ? trim(file_get_contents($nombreArchivo)) : '';
# Si está vacío, lo igualamos a cero
if ($contenido == "") {
    $visitas = 0;
} else {
    # Si no, las visitas son lo que tenga el archivo
    $visitas = intval($contenido);
    if ($visitas >= "0") {
        redirect('./../403',false);
    }
}
?>