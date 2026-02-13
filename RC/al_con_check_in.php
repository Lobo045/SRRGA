<?php
  require_once('includes/load.php');


  if (isset($_GET['id']) && isset($_GET['user'])) {
    $id = (int)$_GET['id'];
    $user = htmlspecialchars($_GET['user']); 
    }
$hour = date("h:i:s a"); 


try {      
       almacen_checkin($id,$hour,$user);

            // Mensaje de éxito
            $session->msg('s', "Se ha registrado la entrada del Oficial");
            redirect('al_con.php', false);

    } catch (Exception $e) {
            // Manejo de errores
            $session->msg('d', "Error al Registrar la entrada: " . $e->getMessage());
            redirect('al_con.php', false);
        }
    
?>