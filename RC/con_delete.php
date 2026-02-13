<?php 
require_once('includes/load.php');
$cons_id = (int)$_GET['id'];

try {      
    eliminar_constancia($cons_id);

            // Mensaje de éxito
            $session->msg('s', "La constancia ha sido eliminada exitosamente.");
            redirect('con_state.php', false);

        } catch (Exception $e) {
            // Manejo de errores
            $session->msg('d', "Error al eliminar la constancia: " . $e->getMessage());
            redirect('con_state.php', false);
        }
    
?>