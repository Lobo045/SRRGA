<?php
  require_once('includes/load.php');

echo "hello";
$id = $_POST['cons_id'] ?? null;
$comentario = $_POST['data_coment'] ?? null;


echo $id;
echo $comentario;



try {      
    enviar_comentario($id,$comentario);

            // Mensaje de éxito
            $session->msg('s', "El comentario ha sido enviada exitosamente.");
            redirect('al_con.php', false);

        } catch (Exception $e) {
            // Manejo de errores
            $session->msg('d', "Error al enviar el comentario: " . $e->getMessage());
            redirect('al_con.php', false);
        }
    
?>