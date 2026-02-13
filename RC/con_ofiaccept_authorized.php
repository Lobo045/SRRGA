<?php
  require_once('includes/load.php');

  $id = $_POST['id'] ?? null;
  

  echo "La hora actual es: " . $horaActual;
try {      
    autorizar_oficonsuper($id);

            // Mensaje de éxito
            $session->msg('s', "La constancia ha sido autorizada.");
            redirect('con_state.php', false);

        } catch (Exception $e) {
            // Manejo de errores
            $session->msg('d', "Error al enviar la constancia: " . $e->getMessage());
            redirect('con_state.php', false);
        }
    
?>