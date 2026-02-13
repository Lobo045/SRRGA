<?php
  require_once('includes/load.php');

echo "hello";
$oficialia = $_POST['oficialia'] ?? null;
$municipio = $_POST['municipio'] ?? null;
$conclusion = $_POST['conclusion'] ?? null;
$firma = $_POST['firma'] ?? null;
$dia = $_POST['dia'] ?? null;
$mes = $_POST['mes'] ?? null;
$anio = $_POST['anio'] ?? null;
$id = $_POST['id'] ?? null;

echo $oficialia;
echo $municipio;
echo $conclusion;
echo $firma;
echo $dia;
echo $mes;
echo $anio;
echo $id;


try {      
    editar_cosupervision($oficialia, $municipio, $conclusion, $firma, $dia, $mes, $anio,$id);

            // Mensaje de éxito
            $session->msg('s', "La constancia ha sido enviada exitosamente.");
            redirect('con_state.php', false);

        } catch (Exception $e) {
            // Manejo de errores
            $session->msg('d', "Error al enviar la constancia: " . $e->getMessage());
            redirect('con_state.php', false);
        }
    
?>