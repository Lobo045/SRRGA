<?php
/*
    El contador de visitas más simple
*/
$date = date('d-m-Y');
$Month = date('m');
$Year = date('Y');
$IP = $_SERVER['REMOTE_ADDR'];
$nombreArchivo = "0-Report/User-Idle/$Year/$Month/$IP/Idle-$username-{$IP}-$date-2.txt";
# Si no existe, lo creamos
if (!file_exists($nombreArchivo)) {
    mkdir("0-Report/User-Idle/".$Year."/".$Month."/".$IP, 0777, true);
    touch($nombreArchivo);
}
# Obtenemos su contenido
$contenido = trim(file_get_contents($nombreArchivo));
# Si está vacío, lo igualamos a cero
if ($contenido == "") {
    $visitas = 0;
} else {
    # Si no, las visitas son lo que tenga el archivo
    $visitas = intval($contenido);
    if ($visitas >= "2") {
        redirect('403',false);
    }
}
# Ya sea que las visitas son 0 o las que hayamos leído, las aumentamos
$visitas++;
# Y volvemos a escribir el valor en el archivo
file_put_contents($nombreArchivo, $visitas);
?>