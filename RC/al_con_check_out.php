<?php
  require_once('includes/load.php');


  if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    }
$hour = date("h:i:s a"); 
echo $id;

try {      
       almacen_checkout($id,$hour);

            // Mensaje de éxito
            $session->msg('s', "Se ha registrado la salida del Oficial");
            redirect('al_con.php', false);

    } catch (Exception $e) {
            // Manejo de errores
            $session->msg('d', "Error al Registrar la salida: " . $e->getMessage());
            redirect('al_con.php', false);
        }
    
?>