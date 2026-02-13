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

$per_ar1_per1 = $result['apellido_paterno_divorciado1'];
$per_ap2_per1 = $result['apellido_materno_divorciado1'];
$per_nom_per1 = $result['nombre_divorciado1'];
$per_nac_per1 = $result['nacionalidad_divorciado1'];

$per_ar1_per2 = $result['apellido_paterno_divorciado2'];
$per_ap2_per2 = $result['apellido_materno_divorciado2'];
$per_nom_per2 = $result['nombre_divorciado2'];
$per_nac_per2 = $result['nacionalidad_divorciado2'];

$per_ar1_tes1 = $result['apellido1_testigo1'];
$per_ap2_tes1 = $result['apellido2_testigo1'];
$per_nom_tes1 = $result['nombre_testigo1'];

$per_ar1_tes2 = $result['apellido1_testigo2'];
$per_ap2_tes2 = $result['apellido2_testigo2'];
$per_nom_tes2 = $result['nombre_testigo2'];

$per_ar1_tes3 = '--';
$per_ap2_tes3 = '--';
$per_nom_tes3 = '--';

$per_ar1_tes4 = '--';
$per_ap2_tes4 = '--';
$per_nom_tes4 = '--';
?>