<?php
$per_ent = $result['entidad_registro'];
$per_lib = $result['libro'];
$per_mun = $result['nombre_municipio_registro'];
$per_tom = $result['tomo'];
$per_bis = $result['BIS'];

$mystring = $result['nombre_oficialia'];
$findme   = ':';
$pos = strpos($mystring, $findme);

$pos = strpos($result['nombre_oficialia'], ':');
$number = $result['nombre_oficialia'][$pos + 2];

$per_ofi = $number;

$per_act = $result['acta'];
$per_ani = $result['anio_registro'];

$per_ap1   = '';
$per_ap2   = '';
$per_nom   = '';

$per_fec_r = $result['fecha_registro'];
$per_fec_n = '';

$per_ar1_per1 = $result['apellido_paterno_contrayente1'];
$per_ap2_per1 = $result['apellido_materno_contrayente1'];
$per_nom_per1 = $result['nombre_contrayente1'];
$per_nac_per1 = $result['nacionalidad_contrayente1'];

$per_ar1a_per1 = $result['apellido_paterno_padre_contrayente1'];
$per_ap2a_per1 = $result['apellido_materno_padre_contrayente1'];
$per_noma_per1 = $result['nombre_padre_contrayente1'];

$per_ar1b_per1 = '';
$per_ap2b_per1 = $result['apellido_madre_contrayente1'];
$per_nomb_per1 = $result['nombre_madre_contrayente1'];

echo "<script>console.log('".$result['nombre_madre_contrayente1']."')</script>";

$per_ar1_per2 = $result['apellido_paterno_contrayente2'];
$per_ap2_per2 = $result['apellido_materno_contrayente2'];
$per_nom_per2 = $result['nombre_contrayente2'];
$per_nac_per2 = $result['nacionalidad_contrayente2'];

$per_ar1a_per2 = $result['apellido_paterno_padre_contrayente2'];
$per_ap2a_per2 = $result['apellido_materno_padre_contrayente2'];
$per_noma_per2 = $result['nombre_padre_contrayente2'];

$per_ar1b_per2 = '';
$per_ap2b_per2 = $result['apellido_madre_contrayente2'];
$per_nomb_per2 = $result['nombre_madre_contrayente2'];

$per_ar1_tes1 = $result['apellido1_testigo1'];
$per_ap2_tes1 = $result['apellido2_testigo1'];
$per_nom_tes1 = $result['nombre_testigo1'];

$per_ar1_tes2 = $result['apellido1_testigo2'];
$per_ap2_tes2 = $result['apellido2_testigo2'];
$per_nom_tes2 = $result['nombre_testigo2'];

$per_ar1_tes3 = $result['apellido1_testigo3'];
$per_ap2_tes3 = $result['apellido2_testigo3'];
$per_nom_tes3 = $result['nombre_testigo3'];

$per_ar1_tes4 = $result['apellido1_testigo4'];
$per_ap2_tes4 = $result['apellido2_testigo4'];
$per_nom_tes4 = $result['nombre_testigo4'];
?>