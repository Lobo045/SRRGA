<?php
  require_once('includes/load.php');

  $id = $_POST['id'] ?? null;
  $horaActual = date("h:i:s a"); // Formato de 12 horas con am/pm en minúsculas
  $date = $_POST['date-rej'] ?? null;
  echo "La hora actual es: " . $horaActual;
  
try {      
    rechazar_oficonsuper($id, $date, $horaActual);

            // Mensaje de éxito
            $session->msg('s', "La constancia ha sido enviada exitosamente.");
            redirect('con_state.php', false);

        } catch (Exception $e) {
            // Manejo de errores
            $session->msg('d', "Error al enviar la constancia: " . $e->getMessage());
            redirect('con_state.php', false);
        }
    
?>