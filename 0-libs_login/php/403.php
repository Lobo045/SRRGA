<?php
/*
    El contador de visitas más simple
*/
$date = date('m-Y');
$Month = date('m');
$Year = date('Y');
$IP = $_SERVER['REMOTE_ADDR'];
$nombreArchivo = "0-Report/Wrong/$Year/$Month/$IP/Block-403-{$IP}-$date-10.txt";
# Si no existe, lo creamos
if (!file_exists($nombreArchivo)) {
    mkdir("0-Report/Wrong/".$Year."/".$Month."/".$IP, 0777, true);
    touch($nombreArchivo);
}
# Obtenemos su contenido
$contenido = trim(file_get_contents($nombreArchivo));
# Si está vacío, lo igualamos a cero
if ($contenido == "") {
    $block = 0;
} else {
    # Si no, las visitas son lo que tenga el archivo
    $block = intval($contenido);
    // if ($block >= "10") {
    //     redirect($IP,false);
    // }
}
# Ya sea que las visitas son 0 o las que hayamos leído, las aumentamos
$block++;
# Y volvemos a escribir el valor en el archivo
file_put_contents($nombreArchivo, $block);
?>