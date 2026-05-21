<?php
    require_once('includes/load.php');

    $id          = $_GET['id'];
    $instance      = $_GET['instance'];

    $doc_correciones = ¤_get_correcion($id);
    $lenght = count($doc_correciones);
    $total_lines = $lenght;
    for ($i = 0; $i < $lenght; $i++){
        if(str_contains(strtolower($doc_correciones[$i]['correcion']), "omitió") || str_contains(strtolower($doc_correciones[$i]['correcion']), "omitio")){
            $e_correcion .= $doc_correciones[$i]['tipo']." es ".$doc_correciones[$i]['correcion']." en lugar de omitirse. ";
            $e_wrong .= $doc_correciones[$i]['tipo']." se omitió. ";
        }else{
            $e_correcion .= $doc_correciones[$i]['tipo']." es ".$doc_correciones[$i]['correcion']." en lugar de ".$doc_correciones[$i]['error'].". ";
            $e_wrong .= $doc_correciones[$i]['tipo']." esta escrito como ".$doc_correciones[$i]['error']." el cual ".$doc_correciones[$i]['decir']." ".$doc_correciones[$i]['correcion'].'. ';
        }
    };

    if($instance === '1'){
        global $db;

        $sql = "UPDATE rc_jucio SET wrong = '{$e_wrong}' WHERE id = $id;";

        if($db->query($sql)){
            $session->msg('s', 'Se Cancelo el documento');
            redirect('¤-add_judge?select=7&id='.$id, false);
        } else {
            $session->msg('d','Lo siento, Registro falló.');
            redirect('¤-add_judge?select=7&id='.$id, false);
        }
    }else if($instance === '2'){
        global $db;

        $sql = "UPDATE rc_jucio SET correction = '{$e_correcion}' WHERE id = $id;";

        if($db->query($sql)){
            $session->msg('s', 'Se Cancelo el documento');
            redirect('¤-add_judge?select=7&id='.$id, false);
        } else {
            echo "<script>console.log('2:".$instance."')</script>";
            $session->msg('d','Lo siento, Registro falló.');
            redirect('¤-add_judge?select=7&id='.$id, false);
        }
    }

?>
