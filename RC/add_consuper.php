<?php
  require_once('includes/load.php');

echo "hello";
$oficialia = $_POST['data-2'] ?? null;
$municipio = $_POST['municipio'] ?? null;
//$conclusion = $_POST['data-6'] ?? null;
$firma = $_POST['data-7'] ?? null;

$dia = $_POST['dia'] ?? null;
$mes = $_POST['mes'] ?? null;
$anio = $_POST['anio'] ?? null;
$pastmonth = $_POST['mes-pasado'] ?? null;
echo $oficialia;
echo $municipio;
//echo $conclusion;
echo $firma;
echo $dia;
echo $mes;
echo $anio;
echo $pastmonth;

$horaActual = date("h:i:s a"); // Formato de 12 horas con am/pm en minúsculas

echo "La hora actual es: " . $horaActual;

try {      
     const_supervision_add($oficialia, $municipio, $horaActual, $firma, $dia, $mes, $anio,$pastmonth);

            // Mensaje de éxito
            $session->msg('s', "La constancia ha sido enviada exitosamente.");
            redirect('con_state.php', false);

        } catch (Exception $e) {
            // Manejo de errores
            $session->msg('d', "Error al enviar la constancia: " . $e->getMessage());
            redirect('con_reg.php', false);
        }
    
?>