<?php
    require_once('includes/load.php');

    $id          = (int)$_GET['id'];

    global $db;
    $sql = "UPDATE rc_jucio
    SET time_type = 1
    WHERE id = $id;";

    if($db->query($sql)){

        $judge_id = ¤_view_total_data($id);
        $id_final = $judge_id[0]['id_binnacle_rc'];

        $data_16  = $judge_id[0]['wrong'];; //Detalle explicado que esta Incorrecto
        $data_17  = $judge_id[0]['correction'];; //Detalle explicado que esta Correcto

        $data_16  = encri_d_form($data_16); //Detalle explicado que esta Incorrecto
        $data_17  = encri_d_form($data_17); //Detalle explicado que esta Correcto
            
        global $db;
        $sql = "UPDATE s_binnacle_rc
                SET doc_sol = 1, detail_incorrect = '{$data_16}', detail_correct = '{$data_17}'
                WHERE id = $id_final;";
        $db->query($sql);

    $session->msg('s', 'Se valido el documento');
    redirect('¤-main_menu', false);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('¤-main_menu', false);
    }
?>
