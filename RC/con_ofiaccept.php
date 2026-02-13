<?php
  require_once('includes/load.php');

  $id = $_POST['cons_id'] ?? null;
  $horaActual = date("h:i:s a"); // Formato de 12 horas con am/pm en minúsculas
  $comentario = $_POST['data_coment'] ?? null;
  echo "La hora actual es: " . $horaActual;
try {      
    acepar_oficonsuper($id, $horaActual,$comentario);

            // Mensaje de éxito
            $session->msg('s', "La constancia ha sido enviada exitosamente.");
            redirect('con_state.php', false);

        } catch (Exception $e) {
            // Manejo de errores
            $session->msg('d', "Error al enviar la constancia: " . $e->getMessage());
            redirect('con_state.php', false);
        }
    
?>