<?php
require_once('includes/load.php'); // if you already have a DB connection setup

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $helper_id = lookup_formatokey($id);

    if($helper_id[0]['process'] !== '0'){
        $session->msg("d", "No se pudo obtener el Id");
        redirect('10-control_reception_neo?select_type=1');      
    }

    // Update a specific record — example increments a number column
    $sql = "UPDATE format_key SET process = 1 , last_move = CURRENT_TIMESTAMP WHERE id = {$id}";
    if ($db->query($sql)) {
        // redirect or show success
          $session->msg("s", "Agregado correctamente");
          redirect('10-control_reception_neo?select_type=1');    
    } else {
          $session->msg("d", "Error al actualizar el registro");
          redirect('10-control_reception_neo?select_type=1');        
        }
} else {
          $session->msg("d", "No se pudo obtener el Id");
          redirect('10-control_reception_neo?select_type=1');      
}
?>