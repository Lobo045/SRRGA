<?php
/*
    El contador de visitas más simple
*/
$date = date('d-m-Y');
$Month = date('m');
$Year = date('Y');
$IP = $_SERVER['REMOTE_ADDR'];
$nombreArchivo = "0-Report/Wrong/$Year/$Month/$IP/Bad-User-{$IP}-$date-5.txt";
$nombreArchivo02 = "0-Report/Wrong/$Year/$Month/$IP/Block-403-{$IP}-$Month-$Year-10.txt";
# Obtenemos su contenido
$contenido = trim(file_get_contents($nombreArchivo));
# Si está vacío, lo igualamos a cero
if ($contenido == "") {
    $visitas = 0;
} else {
    # Si no, las visitas son lo que tenga el archivo
    $visitas = intval($contenido);
    if ($visitas >= "5") {
      if ($visitas === "5") {block_log(encri_d_block($IP),encri_d_block($nombreArchivo),encri_d_block($nombreArchivo02));}
      redirect('403',false);
    }
}
?>