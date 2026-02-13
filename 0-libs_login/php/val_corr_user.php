<?php
/*
    Saca al usario de la pagina 403 si es que no deve estar aqui
    Bad-User-127.0.0.1-12-12-2025-5
    Block-403-127.0.0.1-12-2025-10
*/  
function redirect($url, $permanent = false)
{
    if (headers_sent() === false)
    {
      header('Location: ' . $url, true, ($permanent === true) ? 301 : 302);
    }

    exit();
}

$date = date('m-Y');
$Month = date('m');
$Year = date('Y');
$IP = $_SERVER['REMOTE_ADDR'];
$nombreArchivo1 = "0-Report/Wrong/$Year/$Month/$IP/Block-403-{$IP}-$date-10.txt";
$nombreArchivo2 = "0-Report/Wrong/$Year/$Month/$IP/Bad-User-{$IP}-$date-5.txt";

# Si no existe
if (!file_exists($nombreArchivo2)) {
      redirect('/SRRGA',false);
}


# Obtenemos su contenido
$contenido = trim(file_get_contents($nombreArchivo1));
# Si está vacío, lo igualamos a cero
if ($contenido == "") {

} else {
    # Si no, las visitas son lo que tenga el archivo
    $block = intval($contenido);
    if ($block >= "10") {
      redirect('/SRRGA',false);
    }
}

$contenido2 = trim(file_get_contents($nombreArchivo2));
# Si está vacío, lo igualamos a cero
if ($contenido2 == "") {

} else {
    # Si no, las visitas son lo que tenga el archivo
    $block2 = intval($contenido);
    ?>
    <script>
        console.log('<?php echo $block ?>')
    </script>
    <?php
    if ($block >= "5") {
      redirect('/SRRGA',false);
    }
}


?>