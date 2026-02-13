<?php
  require_once('includes/load.php');

echo "hello:)";
$id = $_POST['id'] ?? null;


echo $id;

try {      
    aceptar_constancia($id);

            // Mensaje de éxito
            $session->msg('s', "La constancia ha sido aceptada.");
            redirect('al_con.php', false);

        } catch (Exception $e) {
            // Manejo de errores
            $session->msg('d', "Error al aceptar la constancia: " . $e->getMessage());
            redirect('al_con.php', false);
        }
    
?>