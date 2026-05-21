<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registrar Brigada';
  require_once('includes/load.php');
  $user = current_user();


  $select = $_GET['select'];
  $muncipios = mostrar_municipios();
    // $actos = ["NACIMIENTO","MATRIMONIO","DIVORCIO","DEFUNCION","RECONOCIMIENTO"];
    $actos = ["","NACIMIENTO","MATRIMONIO","DIVORCIO"];
    $TituloS = ["","NACIMIENTO","MATRIMONIO","DIVORCIO"];



  $all_brigada = find_all('places');
  $doc_id = (int)$_GET['id'];
  $doc_info = ¤_view_total_data($doc_id);
  $doc_comp = ¤_view_total_comp($doc_id);

  if( $_GET['id'] !== null){
    require_once("endpointConcection/nacimento.php");
  }

    $all_dep = ["","Por sus Propios Derechos","Patria Potestad","Por Poder","Conyuge Superstite","Presunto Heredero","En representación de","Albecea"];
    $all_ocupacion = ["No Especifica","No trabja","Actividad Agropecuaria","Estudiante","Empleado","Jubilado","Ministro","Profecionista", "Hogar","Otra Actividad"];
    $all_estado_civil = ["No Especifica","Soltero(a)", "Casado(a)", "Divorciado(a)", "Vuido(a)", "Union libre"];

    $idlog = $doc_info[0]['prom'];
    $id_decry = $doc_info[0]['id_binnacle_rc'];
    include_once('¤-a-data.php');

$textarea_content = htmlspecialchars($doc_info[0]['debe_decir']);

// Count the number of newline characters (\n)
$line_breaks_count = substr_count($textarea_content, "\n");


if (trim($textarea_content) === '') {
    $total_lines = 0;
} else {
        $total_lines = count(explode("\n", $textarea_content)); 
}

$doc_correciones = ¤_get_correcion($doc_id);
$lenght = count($doc_correciones);
$total_lines = $lenght;
for ($i = 0; $i < $lenght; $i++){
    $wrong .= $doc_correciones[$i]['tipo']." ".$doc_correciones[$i]['quedo']." ".$doc_correciones[$i]['error'];
    $e_wrong .= $doc_correciones[$i]['tipo']." ".$doc_correciones[$i]['quedo']." ".$doc_correciones[$i]['error']." el cual ".$doc_correciones[$i]['decir']." ".$doc_correciones[$i]['correcion'].'. ';
    $correcion .= $doc_correciones[$i]['tipo']." ".$doc_correciones[$i]['decir']." ".$doc_correciones[$i]['correcion'];
    $e_correcion .= $doc_correciones[$i]['tipo']." es ".$doc_correciones[$i]['correcion']." en lugar de ".$doc_correciones[$i]['error'].". ";
    $debe_decir .= $doc_correciones[$i]['correcion'];

    if($i === $lenght-1){
    }else{
        $wrong .= "\n";
        $correcion .= "\n";
        $debe_decir .= "\n";
    }
};

if($select >= '4' && $doc_correciones[0]['error'] === NULL){
    redirect('¤-omit_change_2?select=1&id='.$doc_id, false);
}
?>

<?php
if (isset($_POST['submit'])) {

        if($select === "1"){
            $curp                = remove_junk($db->escape($_POST['data-curp']));
            $oficialia           = remove_junk($db->escape($_POST['data-oficialia']));
            $anio                = remove_junk($db->escape($_POST['data-anio']));

        global $db;
            $sql = "UPDATE rc_jucio
                    SET anio = '{$anio}', oficialia = '{$oficialia}', curp = '{$curp}'
                    WHERE id = $doc_id;";

        if($db->query($sql)){

                $nom_1 = $doc_comp[0]['nom_prom1'];
                $ap1_1 = $doc_comp[0]['ap_pat_prom1'];
                $ap2_1 = $doc_comp[0]['ap_mat_prom1'];
                $comp_name1 = "{$nom_1} {$ap1_1} {$ap2_1}";

                $nom_2 = $doc_comp[0]['nom_prom2'];
                $ap1_2 = $doc_comp[0]['ap_pat_prom2'];
                $ap2_2 = $doc_comp[0]['ap_mat_prom2'];
                $comp_name2 = "{$nom_2} {$ap1_2} {$ap2_2}";

                if($nom_2 === "" or $nom_2 === NULL){
                    $comp_final_name = $comp_name1;
                }else{
                    $comp_final_name = $comp_name1.' y '.$comp_name2;
                }

                $idlog = $promueve;

                if($idlog === NULL or $idlog === "" or $id_decry === 0){
                $comp_answer = $comp_final_name;
                }
                if($idlog === "1"){//Por sus Propios Derechos
                    if( $nom_2 === NULL ||  $nom_2 === '' ||  $nom_2 === '0'){
                        $nom_1 = $doc_info[0]['nom'];
                        $ap1_1 = $doc_info[0]['ap_pat'];
                        $ap2_1 = $doc_info[0]['ap_mat'];
                        $comp_name1 = "{$nom_1} {$ap1_1} {$ap2_1}";
                        $comp_final_name = $comp_name1;
                    }else{
                        $comp_name1 = "{$nom_1} {$ap1_1} {$ap2_1}";
                        $comp_name2 = "{$nom_2} {$ap1_2} {$ap2_2}";
                        $comp_final_name = $comp_name1.' y '.$comp_name2;
                    }
                    $comp_answer = $comp_final_name.' Por sus Propios Derechos';
                }
                else if($idlog === "2"){//Patria Potestad
                    $comp_answer = $comp_final_name.' quien(es) ejerce(n) la Patria Potestad sobre el(llos) menor(es) '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                else if($idlog === "3"){//Por Poder
                    $comp_answer = $comp_final_name.' por poder de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                else if($idlog === "4"){//Conyuge Superstite
                    $comp_answer = $comp_final_name.' conyuge supersite de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                else if($idlog === "5"){//Presunto Heredero
                    $comp_answer = $comp_final_name.' como presunto(s) heredero(s) de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                else if($idlog === "6"){//En representación de
                    $comp_answer = $comp_final_name.' En reprecentación de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];

                }else if($idlog === "7"){//Albecea
                    $comp_answer = $comp_final_name.' como albacea de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                    echo "<script>console.log('idlog:".$idlog."')</script>";
                    echo "<script>console.log('comp_answer:".$comp_answer."')</script>";
                    echo "<script>console.log('comp_final_name:".$comp_final_name."')</script>";
                    echo "<script>console.log('comp_final_name:".$doc_id."')</script>";

                global $db;
                $sql1 = "UPDATE rc_jucio SET promueve = '{$comp_answer}' WHERE id = $doc_id;";
                $db->query($sql1);


        $session->msg('s', 'Se agrego el concepto');
            redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
        } else {
        $session->msg('d','Lo siento, Registro falló.');
            redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
        }
    }

    if($select === "2"){
        $estado_civil           = remove_junk($db->escape($_POST['data-es_civil']));
        $ocupacion              = remove_junk($db->escape($_POST['data-ocupacion']));
        $promueve               = remove_junk($db->escape($_POST['data-promueve']));
        $no_expediente          = remove_junk($db->escape($_POST['data-no_expediente']));
        $edad                   = remove_junk($db->escape($_POST['data-edad']));
        $pruebas                = remove_junk($db->escape($_POST['data-pruebas']));
        $CURP                   = remove_junk($db->escape($_POST['data-curp']));
        $fech_reg                = remove_junk($db->escape($_POST['data-fech_reg']));

        $apt_mat                = remove_junk($db->escape($_POST['data-ap_mat']));
        $apt_pat                = remove_junk($db->escape($_POST['data-ap_pat']));
        $nombre                 = remove_junk($db->escape($_POST['data-nom']));

        global $db;
            $sql = "UPDATE rc_jucio
                    SET fech_reg = '{$fech_reg}', nom = '{$nombre}', ap_pat = '{$apt_pat}', ap_mat = '{$apt_mat}',e_civil = '{$estado_civil}', ocupa = '{$ocupacion}', prom = '{$promueve}', no_exp = '{$no_expediente}', edad = '{$edad}', pruebas = '{$pruebas}'
                    WHERE id = $doc_id;";

        if($db->query($sql)){

                $nom_1 = $doc_comp[0]['nom_prom1'];
                $ap1_1 = $doc_comp[0]['ap_pat_prom1'];
                $ap2_1 = $doc_comp[0]['ap_mat_prom1'];
                $comp_name1 = "{$nom_1} {$ap1_1} {$ap2_1}";

                $nom_2 = $doc_comp[0]['nom_prom2'];
                $ap1_2 = $doc_comp[0]['ap_pat_prom2'];
                $ap2_2 = $doc_comp[0]['ap_mat_prom2'];
                $comp_name2 = "{$nom_2} {$ap1_2} {$ap2_2}";

                if($nom_2 === "" or $nom_2 === NULL){
                    $comp_final_name = $comp_name1;
                }else{
                    $comp_final_name = $comp_name1.' y '.$comp_name2;
                }

                $idlog = $promueve;

                if($idlog === NULL or $idlog === "" or $id_decry === 0){
                $comp_answer = $comp_final_name;
                }
                if($idlog === "1"){//Por sus Propios Derechos
                    if( $nom_2 === NULL ||  $nom_2 === '' ||  $nom_2 === '0'){
                        $nom_1 = $doc_info[0]['nom'];
                        $ap1_1 = $doc_info[0]['ap_pat'];
                        $ap2_1 = $doc_info[0]['ap_mat'];
                        $comp_name1 = "{$nom_1} {$ap1_1} {$ap2_1}";
                        $comp_final_name = $comp_name1;
                    }else{
                        $comp_name1 = "{$nom_1} {$ap1_1} {$ap2_1}";
                        $comp_name2 = "{$nom_2} {$ap1_2} {$ap2_2}";
                        $comp_final_name = $comp_name1.' y '.$comp_name2;
                    }
                    $comp_answer = $comp_final_name.' Por sus Propios Derechos';
                }
                else if($idlog === "2"){//Patria Potestad
                    $comp_answer = $comp_final_name.' quien(es) ejerce(n) la Patria Potestad sobre el(llos) menor(es) '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                else if($idlog === "3"){//Por Poder
                    $comp_answer = $comp_final_name.' por poder de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                else if($idlog === "4"){//Conyuge Superstite
                    $comp_answer = $comp_final_name.' conyuge supersite de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                else if($idlog === "5"){//Presunto Heredero
                    $comp_answer = $comp_final_name.' como presunto(s) heredero(s) de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                else if($idlog === "6"){//En representación de
                    $comp_answer = $comp_final_name.' En reprecentación de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];

                }else if($idlog === "7"){//Albecea
                    $comp_answer = $comp_final_name.' como albacea de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                    echo "<script>console.log('idlog:".$idlog."')</script>";
                    echo "<script>console.log('comp_answer:".$comp_answer."')</script>";
                    echo "<script>console.log('comp_final_name:".$comp_final_name."')</script>";
                    echo "<script>console.log('comp_final_name:".$doc_id."')</script>";

                global $db;
                $sql1 = "UPDATE rc_jucio SET promueve = '{$comp_answer}' WHERE id = $doc_id;";
                $db->query($sql1);


        $session->msg('s', 'Se agrego el concepto');
            redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
        } else {
        $session->msg('d','Lo siento, Registro falló.');
            redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
        }
    }

    if($select === "3"){
            $ap2_1              = remove_junk($db->escape($_POST['ap2_data1']));
            $ap1_1              = remove_junk($db->escape($_POST['ap1_data1']));
            $nom_1              = remove_junk($db->escape($_POST['nom_data1']));

            $edad_1             = remove_junk($db->escape($_POST['data-edad-1']));
            $estado_civil_1     = remove_junk($db->escape($_POST['data-estado-ciivl-1']));
            $nacionalidad1      = remove_junk($db->escape($_POST['nacio_data1']));
            $prof_1             = remove_junk($db->escape($_POST['data-profesion-1']));
            $dom_1              = remove_junk($db->escape($_POST['data-dom-1']));

            $ap2_2              = remove_junk($db->escape($_POST['ap2_data2']));
            $ap1_2              = remove_junk($db->escape($_POST['ap1_data2']));
            $nom_2              = remove_junk($db->escape($_POST['nom_data2']));

            $edad_2             = remove_junk($db->escape($_POST['data-edad-2']));
            $estado_civil_2     = remove_junk($db->escape($_POST['data-estado-ciivl-2']));
            $nacionalidad2      = remove_junk($db->escape($_POST['nacio_data2']));
            $prof_2             = remove_junk($db->escape($_POST['data-profesion-2']));
            $dom_2              = remove_junk($db->escape($_POST['data-dom-2']));

            if($ap1_2 === "" and $ap2_2 === "" and $nom_2 === ""){
            global $db;
                $sql = "UPDATE rc_jucio_compa
                        SET ap_pat_prom1 = '{$ap1_1}' ,ap_mat_prom1 = '{$ap2_1}', nom_prom1 = '{$nom_1}', edad_prom1 = '{$edad_1}', ecvil_prom1 = '{$estado_civil_1}', prof_prom1 = '{$prof_1}', nacio_prom1 = '{$nacionalidad1}', domi_prom1 = '{$dom_1}',
                            ap_pat_prom2 = NULL ,ap_mat_prom2 = NULL, nom_prom2 = NULL, edad_prom2 = NULL, ecvil_prom2 = NULL, prof_prom2 = NULL, nacio_prom2 = NULL, domi_prom2 = NULL
                        WHERE id_juico = $doc_id;";

            }elseif($ap1_2 !== "" and $ap2_2 !== "" and $nom_2 !== ""){
            global $db;
                $sql = "UPDATE rc_jucio_compa
                        SET ap_pat_prom1 = '{$ap1_1}' ,ap_mat_prom1 = '{$ap2_1}', nom_prom1 = '{$nom_1}', edad_prom1 = '{$edad_1}', ecvil_prom1 = '{$estado_civil_1}', prof_prom1 = '{$prof_1}', nacio_prom1 = '{$nacionalidad1}', domi_prom1 = '{$dom_1}',
                            ap_pat_prom2 = '{$ap1_2}' ,ap_mat_prom2 = '{$ap2_2}', nom_prom2 = '{$nom_2}', edad_prom2 = '{$edad_2}', ecvil_prom2 = '{$estado_civil_2}', prof_prom2 = '{$prof_2}', nacio_prom2 = '{$nacionalidad2}', domi_prom2 = '{$dom_2}'
                        WHERE id_juico = $doc_id;";

            }else{
            global $db;
                $sql = "UPDATE rc_jucio_compa
                        SET ap_pat_prom1 = '{$ap1_1}' ,ap_mat_prom1 = '{$ap2_1}', nom_prom1 = '{$nom_1}', edad_prom1 = '{$edad_1}', ecvil_prom1 = '{$estado_civil_1}', prof_prom1 = '{$prof_1}', nacio_prom1 = '{$nacionalidad1}', domi_prom1 = '{$dom_1}',
                            ap_pat_prom2 = '{$ap1_2}' ,ap_mat_prom2 = '{$ap2_2}', nom_prom2 = '{$nom_2}', edad_prom2 = '{$edad_2}', ecvil_prom2 = '{$estado_civil_2}', prof_prom2 = '{$prof_2}', nacio_prom2 = '{$nacionalidad2}', domi_prom2 = '{$dom_2}'
                        WHERE id_juico = $doc_id;";

            }
            if($db->query($sql)){

                if( $nom_2 === NULL ||  $nom_2 === '' ||  $nom_2 === '0'){
                    $nom_1 = $doc_info[0]['nom'];
                    $ap1_1 = $doc_info[0]['ap_pat'];
                    $ap2_1 = $doc_info[0]['ap_mat'];
                    $comp_name1 = "{$nom_1} {$ap1_1} {$ap2_1}";
                    $comp_final_name = $comp_name1;

                    $comp_answer = $comp_final_name.' Por sus Propios Derechos';
                }else{
                    $comp_name1 = "{$nom_1} {$ap1_1} {$ap2_1}";
                    $comp_name2 = "{$nom_2} {$ap1_2} {$ap2_2}";
                    $comp_final_name = $comp_name1.' y '.$comp_name2;

                }
                if($idlog === NULL or $idlog === "" or $id_decry === 0){
                $comp_answer = $comp_final_name;
                }
                if($idlog === "1"){
                    $comp_answer = $comp_final_name.' Por sus Propios Derechos';
                }
                else if($idlog === "2"){
                    $comp_answer = $comp_final_name.' quien(es) ejerce(n) la Patria Potestad sobre el(llos) menor(es) '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                else if($idlog === "3"){
                    $comp_answer = $comp_final_name.' por poder de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                else if($idlog === "4"){
                    $comp_answer = $comp_final_name.' conyuge supersite de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                else if($idlog === "5"){
                    $comp_answer = $comp_final_name.' como presunto(s) heredero(s) de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                else if($idlog === "6"){
                    $comp_answer = $comp_final_name.' En reprecentación de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }else if($idlog === "7"){
                    $comp_answer = $comp_final_name.' como albacea de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
                }
                    echo "<script>console.log('idlog:".$idlog."')</script>";
                    echo "<script>console.log('comp_answer:".$comp_answer."')</script>";
                    echo "<script>console.log('comp_final_name:".$comp_final_name."')</script>";
                    echo "<script>console.log('comp_final_name:".$doc_id."')</script>";

                global $db;
                $sql1 = "UPDATE rc_jucio SET promueve = '{$comp_answer}' WHERE id = $doc_id;";
                $db->query($sql1);

            $session->msg('s', 'Se agrego el concepto');
                redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
            } else {
            $session->msg('d','Lo siento, Registro falló.');
                redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
            }

    }

    if($select === "4"){
        if(isset($_POST['submit']) && isset($_POST['tableData'])) {

            global $db;

            $data = json_decode($_POST['tableData'], true);


            foreach ($data as $row) {
            // echo "<script>console.log('row:".$row."')</script>";

                $id    = (int)$row['id'];
                $tipo  = $db->escape($row['tipo']);
                $quedo = $db->escape($row['quedo']);
                $error = $db->escape($row['error']);

                $sql = "UPDATE rc_jucio_corr 
                        SET tipo = '{$tipo}',
                            quedo = '{$quedo}',
                            error = '{$error}'
                        WHERE id = {$id};";

                $db->query($sql);
            }

            $session->msg('s', 'Datos actualizados correctamente');
            redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
        }
    }

    if($select === "5"){
        if(isset($_POST['submit']) && isset($_POST['tableData'])) {

            global $db;

            $data = json_decode($_POST['tableData'], true);


            foreach ($data as $row) {
            // echo "<script>console.log('row:".$row."')</script>";

                $id    = (int)$row['id'];
                $tipo  = $db->escape($row['tipo']);
                $decir = $db->escape($row['decir']);
                $correcion = $db->escape($row['correcion']);

                $sql = "UPDATE rc_jucio_corr 
                        SET tipo = '{$tipo}',
                            decir = '{$decir}',
                            correcion = '{$correcion}'
                        WHERE id = {$id}";

                $db->query($sql);
            }

            $session->msg('s', 'Datos actualizados correctamente');
            redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
        }
    }

    if($select === "6"){
        if(isset($_POST['submit']) && isset($_POST['tableData'])) {

            global $db;

            $data = json_decode($_POST['tableData'], true);


            foreach ($data as $row) {
            // echo "<script>console.log('row:".$row."')</script>";

                $id    = (int)$row['id'];
                $correcion = $db->escape($row['correcion']);

                $sql = "UPDATE rc_jucio_corr 
                        SET correcion = '{$correcion}'
                        WHERE id = {$id}";

                $db->query($sql);
            }

            $session->msg('s', 'Datos actualizados correctamente');
            redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
        }
    }

    if($select === "7"){
        $error_data = remove_junk($db->escape($_POST['error-1']));
        $correcion_data = remove_junk($db->escape($_POST['correcion-1']));

        global $db;
            $sql = "UPDATE rc_jucio SET wrong = '{$error_data}', correction = '{$correcion_data}' WHERE id = $doc_id;";

        if($db->query($sql)){

        $session->msg('s', 'Se agrego el concepto');
            redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
        } else {
        $session->msg('d','Lo siento, Registro falló.');
            redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
        }
    }
    if($select === "8"){
        $promovente_data = remove_junk($db->escape($_POST['promovente-1']));
        $director_data =  remove_junk($db->escape($_POST['data-director']));
        global $db;
            $sql = "UPDATE rc_jucio SET promueve = '{$promovente_data}', director = '{$director_data}' WHERE id = $doc_id;";

        if($db->query($sql)){

        $session->msg('s', 'Se agrego el concepto');
            redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
        } else {
        $session->msg('d','Lo siento, Registro falló.');
            redirect('¤-add_judge?select='.$select.'&id='.$doc_id, false);
        }
    }
}
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
    <div class="row">
        <div class="col-md-12">
            <?php echo display_msg($msg); ?>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <!-- center in the vertical axis -->
            <div class="panel-format-neutral clearfix">
                <strong style="display:flex; align-items:center; justify-content; gap:8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 22 22">
                        <path fill="currentColor"
                            d="M2 5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2m17 4c.513 0 .936.463.993 1.06l.007.14v7.2c0 1.917-1.249 3.484-2.824 3.594L17 21H7c-1.598 0-2.904-1.499-2.995-3.388L4 17.4v-7.2C4 9.537 4.448 9 5 9zm-5 2h-4l-.117.007a1 1 0 0 0 0 1.986L10 13h4l.117-.007a1 1 0 0 0 0-1.986z" />
                    </svg>
                    <span> Aclaraciones </span>
                    <table class="table">
                        <td class="text-center" style="width: 50%;"></td>
                        <td class="text-center" style="width: 5%;">
                            <a class="btn btn-danger" href='¤-view_begin?id=<?php echo $doc_id ?>'><span
                                    class="glyphicon-btn-xl glyphicon-eye-open"></span>Ver Juicio</a>
                        </td>
                        <td class="text-center" style="width: 5%;">
                            <a class="btn btn-danger" href='¤-main_menu'><span
                                    class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                        </td>

                    </table>

                </strong>
            </div>

            <table class="table">
                <tr>
                    <td class="text-left" style="width: 5%;">
                        <a id="button1" href="¤-add_judge?select=1&id=<?php echo $doc_id ?>"
                        <?php if($select === '1'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M6 17h7v-2H6zm10 0h2V7h-2zM6 13h7v-2H6zm0-4h7V7H6zM2 21V3h20v18zm2-2h16V5H4zm0 0V5z" />
                            </svg>
                            <span class="text">Aclaraciones</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button2" href="¤-add_judge?select=2&id=<?php echo $doc_id ?>"
                        <?php if($select === '2'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="m12 6.85l-1.35-1.2q-.35-.3-.763-.475T9 5q-1.05 0-1.775.725T6.5 7.5t.725 1.775T9 10H5.25q-.35-.55-.55-1.175T4.5 7.5q0-1.875 1.313-3.188T9 3q.525 0 1.025.113t.975.362V1h2v2.475q.475-.225.975-.35T15 3q1.875 0 3.188 1.313T19.5 7.5q0 .7-.2 1.325T18.75 10H15q1.05 0 1.775-.725T17.5 7.5t-.725-1.775T15 5q-.475 0-.888.163t-.762.487zM3 22v-6h3.25l.5-4H3v-2h18v2h-3.75l.5 4H21v6zm2-2h14v-2H5zm3.25-4h7.475l-.5-4H8.75zM12 12" />
                            </svg>
                            <span class="text">Generales</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button3" href="¤-add_judge?select=3&id=<?php echo $doc_id ?>"
                        <?php if($select === '3'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h8.925l-2 2H5v14h14v-6.95l2-2V19q0 .825-.587 1.413T19 21zm4-6v-4.25l9.175-9.175q.3-.3.675-.45t.75-.15q.4 0 .763.15t.662.45L22.425 3q.275.3.425.663T23 4.4t-.137.738t-.438.662L13.25 15zM21.025 4.4l-1.4-1.4zM11 13h1.4l5.8-5.8l-.7-.7l-.725-.7L11 11.575zm6.5-6.5l-.725-.7zl.7.7z" />
                            </svg>
                            <span class="text">Comparecientes</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button4" href="¤-add_judge?select=4&id=<?php echo $doc_id ?>"
                        <?php if($select === '4'): ?>
                            class="btn btn-success svg_helper active">
                        <?php else: ?>
                            class="btn btn-success svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M7.4 17.25h1.875l2.675-4.1l2.7 4.1h1.95l-3.625-5.45L16.3 6.75h-1.875l-2.45 3.8l-2.45-3.8H7.6l3.375 5.075zM12 22q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22m0-2q3.325 0 5.663-2.337T20 12t-2.337-5.663T12 4T6.337 6.338T4 12t2.338 5.663T12 20m0-8" />
                            </svg>
                            <span class="text">Errores</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button5" href="¤-add_judge?select=5&id=<?php echo $doc_id ?>"
                        <?php if($select === '5'): ?>
                            class="btn btn-success svg_helper active">
                        <?php else: ?>
                            class="btn btn-success svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="m10.6 16.2l7.05-7.05l-1.4-1.4l-5.65 5.65l-2.85-2.85l-1.4 1.4zM5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h14q.825 0 1.413.588T21 5v14q0 .825-.587 1.413T19 21zm0-2h14V5H5zM5 5v14z" />
                            </svg>
                            <span class="text">Correciones</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button6" href="¤-add_judge?select=6&id=<?php echo $doc_id ?>"
                        <?php if($select === '6'): ?>
                            class="btn btn-success svg_helper active">
                        <?php else: ?>
                            class="btn btn-success svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="m6.5 22l-1-1v-4H2v-2l1.5-2.65V10H2V8h9v2H9.5v2.35L11 15v2H7.5v4zm5.5-2v-2h8V6H2q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v12q0 .825-.587 1.413T20 20z" />
                            </svg>
                            <span class="text">Debe decir</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button7" href="¤-add_judge?select=7&id=<?php echo $doc_id ?>"
                        <?php if($select === '7'): ?>
                            class="btn btn-success svg_helper active">
                        <?php else: ?>
                            class="btn btn-success svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M2 20V4h8l2 2h10v14zm10.2-6l-1.625 1.625l1.4 1.4L16 13l-4.025-4.025l-1.4 1.4L12.2 12H8v2z" />
                            </svg>
                            <span class="text">Resolución</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button3" href="¤-add_judge?select=8&id=<?php echo $doc_id ?>"
                        <?php if($select === '8'): ?>
                            class="btn btn-success svg_helper active">
                        <?php else: ?>
                            class="btn btn-success svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h8.925l-2 2H5v14h14v-6.95l2-2V19q0 .825-.587 1.413T19 21zm4-6v-4.25l9.175-9.175q.3-.3.675-.45t.75-.15q.4 0 .763.15t.662.45L22.425 3q.275.3.425.663T23 4.4t-.137.738t-.438.662L13.25 15zM21.025 4.4l-1.4-1.4zM11 13h1.4l5.8-5.8l-.7-.7l-.725-.7L11 11.575zm6.5-6.5l-.725-.7zl.7.7z" />
                            </svg>
                            <span class="text">Extras</span>
                        </a>
                    </td>
                </tr>
            </table>
            <form method="post" action="¤-add_judge?select=<?php echo $select ?>&id=<?php echo $doc_id ?>" enctype="multipart/form-data">
                <?php if($select === '1'): ?>

                  <div style="padding: 0 3% 3% 3%; ">

                      <div style="padding: 5px 10px 15px 20px; border: 2px solid gray;">

                          <table class="table">
                              <tr>
                                  <td class="text-center" style="width: 10%;">
                                      <label for="act-ofi" class="control-label">Acto:</label>
                                      <select class="form-control" name="data-acto" >
                                          <option value="">
                                              <?php print_r($actos[$doc_info[0]['acto']]) ?>
                                          </option>
                                          <?php  
                                            $i = 1;
                                            while($i < count($actos)): ?>
                                          <option value="<?php echo $i ?>">
                                              <?php echo $actos[$i] ?>
                                          </option>
                                          <?php 
                                            ++$i;   
                                            endwhile; ?>
                                      </select>
                                  </td>
                                  <td class="text-center" style="width: 3%;"></td>
                                  <td class="text-center" style="width: 5%;">
                                      <label for="act-fechreg" class="control-label">CURP:</label>
                                      <input value='<?php print_r($doc_info[0]['curp']) ?>' type="text"
                                      class="form-control" name="data-curp" placeholder="" min="1800-01-01"
                                      max="2050-01-01" autocomplete="off" >
                                  </td>
                              </tr>
                          </table>
                          <table class="table">
                              <tr>
                                  <td class="text-center" style="width: 10%;">
                                      <label for="act-ofi" class="control-label">Entidad:</label>
                                      <select type="number" class="form-control" name="data-ent"
                                          placeholder="Seleccionar Dependencia" max="200" autocomplete="off" >
                                          <option value="19" >Nuevo León</option>

                                      </select>
                                  </td>
                                  <td class="text-center" style="width: 3%;"></td>
                                  <td class="text-center" style="width: 5%;">
                                      <label for="act-fechreg" class="control-label">Libro:</label>
                                      <input value='<?php print_r($doc_info[0]['libro']) ?>' type="text"
                                      class="form-control" name="data-lib" placeholder="" min="1800-01-01"
                                      max="2050-01-01" autocomplete="off" >
                                  </td>
                              </tr>
                          </table>
                          <table class="table">
                              <tr>
                                  <td class="text-center" style="width: 10%;">
                                      <label for="act-ofi" class="control-label">Municipio:</label>
                                      <input value='<?php print_r($doc_info[0]['municipio']) ?>' type="text"
                                      class="form-control" name="data-mun" placeholder="" min="1800-01-01"
                                      max="2050-01-01" autocomplete="off" >

                                  </td>
                                  <td class="text-center" style="width: 3%;"></td>
                                  <td class="text-center" style="width: 5%;">
                                      <label for="act-fechreg" class="control-label">Tomo:</label>
                                      <input value='<?php print_r($doc_info[0]['tomo']) ?>' type="text"
                                      class="form-control" name="data-tomo" placeholder="" min="1800-01-01"
                                      max="2050-01-01" autocomplete="off" >
                                  </td>
                              </tr>
                          </table>
                          <table class="table">
                              <tr>
                                  <td class="text-center" style="width: 10%;">
                                      <label for="act-ofi" class="control-label">Oficialia:</label>
                                      <input value='<?php print_r($doc_info[0]['oficialia']) ?>' type="text"
                                      class="form-control" name="data-oficialia" placeholder="" min="1800-01-01"
                                      max="2050-01-01" autocomplete="off" >

                                  </td>
                                  <td class="text-center" style="width: 8%;"></td>
                                  <td class="text-center" style="width: 5%;">
                                      <label for="act-fechreg" class="control-label">Acta:</label>
                                      <input value='<?php print_r($doc_info[0]['acta']) ?>' type="text"
                                      class="form-control" name="data-acta" placeholder="" min="1800-01-01"
                                      max="2050-01-01" autocomplete="off" >
                                  </td>
                              </tr>
                          </table>
                          <table class="table">
                              <tr>
                                  <td class="text-center" style="width: 5%;">
                                      <label for="act-fechreg" class="control-label">Año:</label>
                                      <input value='<?php print_r($doc_info[0]['anio']) ?>' type="text"
                                      class="form-control" name="data-anio" placeholder="" min="1800-01-01"
                                      max="2050-01-01" autocomplete="off" >
                                  </td>
                                  <td class="text-center" style="width: 8%;"></td>
                                  <td class="text-center" style="width: 5%;">
                                      <label for="act-fechreg" class="control-label">Bis: </label>
                                      <input value='<?php print_r($doc_info[0]['bis']) ?>' type="text"
                                      class="form-control" name="data-bis" placeholder="" min="1800-01-01"
                                      max="2050-01-01" autocomplete="off" >
                                  </td>
                              </tr>

                          </table>
                      </div>

                  </div>

                <?php elseif($select === '2'): ?>
                  <div style="padding: 0 3% 3% 3%; ">
                      <div style="padding: 5px 10px 15px 20px; border: 2px solid gray;">
                          <table class="table">
                              <tr>
                                  <td class="text-center" style="width: 10%;">
                                      <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                                      <input value='<?php print_r($doc_info[0]['ap_pat']) ?>' type="text" class="form-control"
                                      name="data-ap_pat" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off" >
                                  </td>
                                  <td class="text-center" style="width: 3%;"></td>
                                  <td class="text-center" style="width: 5%;">
                                      <label for="act-fechreg" class="control-label">Nacionalidad:</label>
                                      <select type="number" class="form-control" name="brig-dep" placeholder="Seleccionar Dependencia"
                                          max="200" autocomplete="off" >
                                          <option value="1">Mexicano</option>
                                          <!-- <option value="Me"> -->
                                      </select>
                                  </td>

                              </tr>
                          </table>
                          <table class="table">
                              <tr>
                                  <td class="text-center" style="width: 10%;">
                                      <label for="act-ofi" class="control-label">Apellio Materno:</label>
                                      <input value='<?php print_r($doc_info[0]['ap_mat']) ?>' type="text" class="form-control"
                                      name="data-ap_mat" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off" >
                                  </td>
                                  <td class="text-center" style="width: 3%;"></td>
                                  <td class="text-center" style="width: 5%;">
                                      <label for="act-fechreg" class="control-label">Estado Civil:</label>

                                      <select type="number" class="form-control" name="data-es_civil" placeholder="Seleccionar Dependencia"
                                          max="200" autocomplete="off" >
                                          <?php
                                          $i = 0;
                                            foreach ($all_estado_civil as $inst):?>
                                            <?php if((int)$doc_info[0]['e_civil'] === $i):?>
                                            <option value="<?php echo $i ?>" selected>
                                                <?php echo $inst ?>
                                            </option>
                                            <?php else: ?>  
                                            <option value="<?php echo $i ?>">
                                                <?php echo $inst ?>
                                            </option>
                                            <?php                                            
                                            endif;
                                        ++$i;   
                                         endforeach; ?>
                                      </select>
                                  </td>
                              </tr>
                          </table>
                          <table class="table">
                              <tr>
                                  <td class="text-center" style="width: 10%;">
                                      <label for="act-ofi" class="control-label">Nombre:</label>
                                      <input value='<?php print_r($doc_info[0]['nom']) ?>' type="text" class="form-control"
                                      name="data-nom" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off" >
                                </td>
                                  <td class="text-center" style="width: 5%;"></td>
                                  <td class="text-center" style="width: 3%;">
                                      <label for="data-edad" class="control-label">edad:</label>
                                      <input value='<?php print_r($doc_info[0]['edad']) ?>' type="text" class="form-control"
                                      name="data-edad" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off" >
                                  </td>
                              </tr>
                          </table>
                          <table class="table">
                              <tr>
                                  <td class="text-center" style="width: 10%;">
                                      <label for="act-ofi" class="control-label">Pruebas:</label>
                                      <textarea
                                          onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                          onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                          type="text" placeholder="Sin datos." rows="2" cols="120" maxlength="500"
                                          autocomplete="off" name="data-pruebas"><?php print_r($doc_info[0]['pruebas']) ?></textarea>

                                  </td>
                                  <td class="text-center" style="width: 5%;"></td>
                                  <td class="text-center" style="width: 3%;">
                                  </td>
                              </tr>
                          </table>
                          <table class="table">
                              <tr>
                                  <td class="text-center" style="width: 5%;">
                                      <label for="act-fechreg" class="control-label">Fecha de Registro:</label>
                                      <input value='<?php print_r($doc_info[0]['fech_reg']) ?>' type="text" class="form-control"
                                      name="data-fech_reg" placeholder="" autocomplete="off" >
                                  </td>
                                  <td class="text-center" style="width: 8%;"></td>
                                  <td class="text-center" style="width: 5%;">
                                      <label for="act-fechreg" class="control-label">Ocupacion:</label>
                                        <select type="number" class="form-control" name="data-ocupacion" placeholder="Seleccionar Dependencia"
                                            max="200" autocomplete="off" >
                                            <?php
                                            $i = 0;
                                                foreach ($all_ocupacion as $inst):?>
                                                <?php if((int)$doc_info[0]['ocupa'] === $i):?>
                                                <option value="<?php echo $i ?>" selected>
                                                    <?php echo $inst ?>
                                                </option>
                                                <?php else: ?>  
                                                <option value="<?php echo $i ?>">
                                                    <?php echo $inst ?>
                                                </option>
                                                <?php                                            
                                                endif;
                                            ++$i;   
                                            endforeach; ?>
                                        </select>
                                  </td>
                              </tr>
                          </table>
                          <table class="table">
                              <tr>
                                  <td class="text-center" style="width: 10%;">
                                      <label for="act-fechreg" class="control-label">Se promueve por</label>
                                        <select type="number" class="form-control" name="data-promueve" placeholder="Seleccionar Dependencia"
                                            max="200" autocomplete="off" >
                                            <?php
                                            $i = 0;
                                                foreach ($all_dep as $inst):?>
                                                <?php if((int)$doc_info[0]['prom'] === $i):?>
                                                <option value="<?php echo $i ?>" selected>
                                                    <?php echo $inst ?>
                                                </option>
                                                <?php else: ?>  
                                                <option value="<?php echo $i ?>">
                                                    <?php echo $inst ?>
                                                </option>
                                                <?php                                            
                                                endif;
                                            ++$i;   
                                            endforeach; ?>
                                        </select>
                                  </td>
                                  <td class="text-center" style="width: 3%;"></td>
                                  <td class="text-center" style="width: 5%;">
                                      <label for="act-fechreg" class="control-label">No. Expediene:</label>
                                      <input value="<?php print_r($doc_info[0]['no_exp']) ?>" type="text" class="form-control" name="data-no_expediente" placeholder="" min="1800-01-01"
                                          max="2050-01-01" autocomplete="off" >
                                  </td>
                              </tr>
                          </table>
                          <table class="table">
                              <tr>
                                  <th class="control-label text-center"> <b>Se promuve por:</b> <span id="counted">(Caracteres): Limite de 500</span></th>
                              </tr>
                          </table>
                          <Table class="table">
                              <td class="text-center" style="width: 40%;">
                                  <textarea
                                      onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      type="text" name="promovente-1" placeholder="Sin datos." rows="<?php echo $total_lines/2 ?>" cols="120" maxlength="500"
                                      autocomplete="off" disabled><?php print_r($doc_info[0]['promueve']) ?></textarea>
                              </td>
                          </Table>
                      </div>

                  </div>

                <?php elseif($select === '3'): ?>
                    <div style="padding: 0 3% 3% 3%; ">

                        <div style="padding: 5px 10px 15px 20px; border: 2px solid gray;">

                            <table class="table">
                                <tr>
                                    <td class="text-center" style="width: 100%;">
                                          <label for="act-ofi" class="control-label" style="font-size: 18px">Promovente 1:</label>
                                    </td>
                                </tr>
                            </table>
                            <table class="table">
                                <tr>
                                    <td class="text-center" style="width: 33%;">
                                        <input value='<?php print_r($doc_comp[0]['nom_prom1'])?>' 
                                        type="text"
                                        class="form-control" name="nom_data1" placeholder="" min="1800-01-01" max="2050-01-01"
                                        autocomplete="off" >
                                    </td>
                                    <td class="text-center" style="width: 33%;">
                                        <input value='<?php print_r($doc_comp[0]['ap_pat_prom1'])?>' 
                                        type="text"
                                        class="form-control" name="ap1_data1" placeholder="" min="1800-01-01" max="2050-01-01"
                                        autocomplete="off" >
                                    </td>
                                    <td class="text-center" style="width: 33%;">
                                        <input value='<?php print_r($doc_comp[0]['ap_mat_prom1']) ?>' 
                                        type="text"
                                        class="form-control" name="ap2_data1" placeholder="" min="1800-01-01" max="2050-01-01"
                                        autocomplete="off" >
                                    </td>
                                </tr>
                            </table>
                            <table class="table">
                                <tr>
                                    <td class="text-center" style="width: 3%;">
                                        <label for="act-ofi" class="control-label">Edad:</label>
                                        <input value="<?php print_r($doc_comp[0]['edad_prom1']) ?>" type="text" class="form-control" name="data-edad-1" placeholder="" min="1800-01-01"
                                            max="2050-01-01" autocomplete="off" >

                                    </td>
                                    <td class="text-center" style="width: 1%;"></td>
                                    <td class="text-center" style="width: 5%;">
                                        <label for="act-fechreg" class="control-label">Estado Civil:
                                        </label>
                                        <select type="number" class="form-control" name="data-estado-ciivl-1" placeholder="Seleccionar Dependencia"
                                            max="200" autocomplete="off" >
                                            <?php
                                            $i = 0;
                                                foreach ($all_estado_civil as $inst):?>
                                                <?php if((int)$doc_comp[0]['ecvil_prom1'] === $i):?>
                                                <option value="<?php echo $i ?>" selected>
                                                    <?php echo $inst ?>
                                                </option>
                                                <?php else: ?>  
                                                <option value="<?php echo $i ?>">
                                                    <?php echo $inst ?>
                                                </option>
                                                <?php                                            
                                                endif;
                                            ++$i;   
                                            endforeach; ?>
                                        </select>
                                    </td>
                                    <td class="text-center" style="width: 1%;"></td>
                                    <td class="text-center" style="width: 10%;">
                                      <label for="act-fechreg" class="control-label">Profeción u Oficio:</label>
                                        <select type="number" class="form-control" name="data-profesion-1" placeholder="Seleccionar Dependencia"
                                            max="200" autocomplete="off" >
                                            <?php
                                            $i = 0;
                                                foreach ($all_ocupacion as $inst):?>
                                                <?php if((int)$doc_comp[0]['prof_prom1'] === $i):?>
                                                <option value="<?php echo $i ?>" selected>
                                                    <?php echo $inst ?>
                                                </option>
                                                <?php else: ?>  
                                                <option value="<?php echo $i ?>">
                                                    <?php echo $inst ?>
                                                </option>
                                                <?php                                            
                                                endif;
                                            ++$i;   
                                            endforeach; ?>
                                        </select>

                                    </td>
                                </tr>
                            </table>
                            <table class="table">
                                <tr>
                                    <td class="text-center" style="width: 5%;">
                                        <label for="act-ofi" class="control-label">Nacionalidad:</label>
                                        <input value="<?php print_r($doc_comp[0]['nacio_prom1']); ?>" type="text" class="form-control"
                                            name="nacio_data1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off" >

                                    </td>
                                    <td class="text-center" style="width: 1%;"></td>
                                    <td class="text-center" style="width: 10%;">
                                        <label for="act-fechreg" class="control-label">Domicilio:</label>
                                        <input value="<?php print_r($doc_comp[0]['domi_prom1']); ?>" type="text" class="form-control" name="data-dom-1" placeholder="" min="1800-01-01"
                                            max="2050-01-01" autocomplete="off" >
                                    </td>
                                </tr>
                            </table>
                        </div>

                    </div>

                    <div style="padding: 0 3% 3% 3%; ">

                        <div style="padding: 5px 10px 15px 20px; border: 2px solid gray;">

                            <table class="table">
                                <tr>
                                    <td class="text-center" style="width: 100%;">
                                          <label for="act-ofi" class="control-label" style="font-size: 18px">Promovente 2:</label>
                                    </td>
                                </tr>
                            </table>
                            <table class="table">
                                <tr>
                                    <td class="text-center" style="width: 33%;">
                                        <input value='<?php print_r($doc_comp[0]['nom_prom2'])?>' 
                                        type="text"
                                        class="form-control" name="nom_data2" placeholder="" min="1800-01-01" max="2050-01-01"
                                        autocomplete="off" >
                                    </td>
                                    <td class="text-center" style="width: 33%;">
                                        <input value='<?php print_r($doc_comp[0]['ap_pat_prom2'])?>' 
                                        type="text"
                                        class="form-control" name="ap1_data2" placeholder="" min="1800-01-01" max="2050-01-01"
                                        autocomplete="off" >
                                    </td>
                                    <td class="text-center" style="width: 33%;">
                                        <input value='<?php print_r($doc_comp[0]['ap_mat_prom2']) ?>' 
                                        type="text"
                                        class="form-control" name="ap2_data2" placeholder="" min="1800-01-01" max="2050-01-01"
                                        autocomplete="off" >
                                    </td>
                                </tr>
                            </table>
                            <table class="table">
                                <tr>
                                    <td class="text-center" style="width: 3%;">
                                        <label for="act-ofi" class="control-label">Edad:</label>
                                        <input value="<?php print_r($doc_comp[0]['edad_prom2']) ?>" type="text" class="form-control" name="data-edad-2" placeholder="" min="1800-01-01"
                                            max="2050-01-01" autocomplete="off" >

                                    </td>
                                    <td class="text-center" style="width: 1%;"></td>
                                    <td class="text-center" style="width: 5%;">
                                        <label for="act-fechreg" class="control-label">Estado Civil:
                                        </label>
                                        <select type="number" class="form-control" name="data-estado-ciivl-2" placeholder="Seleccionar Dependencia"
                                            max="200" autocomplete="off" >
                                            <?php
                                            $i = 0;
                                                foreach ($all_estado_civil as $inst):?>
                                                <?php if((int)$doc_comp[0]['ecvil_prom2'] === $i):?>
                                                <option value="<?php echo $i ?>" selected>
                                                    <?php echo $inst ?>
                                                </option>
                                                <?php else: ?>  
                                                <option value="<?php echo $i ?>">
                                                    <?php echo $inst ?>
                                                </option>
                                                <?php                                            
                                                endif;
                                            ++$i;   
                                            endforeach; ?>
                                        </select>
                                    </td>
                                    <td class="text-center" style="width: 1%;"></td>
                                    <td class="text-center" style="width: 10%;">
                                      <label for="act-fechreg" class="control-label">Profeción u Oficio::</label>
                                        <select type="number" class="form-control" name="data-profesion-2" placeholder="Seleccionar Dependencia"
                                            max="200" autocomplete="off" >
                                            <?php
                                            $i = 0;
                                                foreach ($all_ocupacion as $inst):?>
                                                <?php if((int)$doc_comp[0]['prof_prom2'] === $i):?>
                                                <option value="<?php echo $i ?>" selected>
                                                    <?php echo $inst ?>
                                                </option>
                                                <?php else: ?>  
                                                <option value="<?php echo $i ?>">
                                                    <?php echo $inst ?>
                                                </option>
                                                <?php                                            
                                                endif;
                                            ++$i;   
                                            endforeach; ?>
                                        </select>

                                    </td>
                                </tr>
                            </table>
                            <table class="table">
                                <tr>
                                    <td class="text-center" style="width: 5%;">
                                        <label for="act-ofi" class="control-label">Nacionalidad:</label>
                                        <input value="<?php print_r($doc_comp[0]['nacio_prom2']); ?>" type="text" class="form-control"
                                            name="nacio_data2" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off" >

                                    </td>
                                    <td class="text-center" style="width: 1%;"></td>
                                    <td class="text-center" style="width: 10%;">
                                        <label for="act-fechreg" class="control-label">Domicilio:</label>
                                        <input value="<?php print_r($doc_comp[0]['domi_prom2']); ?>" type="text" class="form-control" name="data-dom-2" placeholder="" min="1800-01-01"
                                            max="2050-01-01" autocomplete="off" >
                                    </td>
                                </tr>
                            </table>
                        </div>

                    </div>

                <?php elseif($select === '4'): ?>
                  <div style="padding: 0 3% 3% 3%; ">

                      <div style="padding: 5px 10px 15px 20px; border: 2px solid gray;">

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 1%;">  </th>
                                    <th style="width: 15%;"> Tipo de Dato </th>
                                    <th style="width: 20%;"> Quedo Inscrito </th>
                                    <th style="width: 14%;"> Error </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i < count($doc_correciones); $i++): ?>
                                    <tr>
                                        <td class="text-center">
                                            <a style="color:#e66465; font-size:10px;" href="¤-cancel_decir?id=<?php echo $doc_correciones[$i]['id'] ?>&doc_id=<?php echo $doc_id ?>&select=<?php echo $select ?>" class="btn btn-wrong btn-xs"title="Borrar" data-toggle="tooltip">
                                                <span class="glyphicon-btn-s glyphicon-remove"></span>
                                            </a>
                                        </td>
                                        <td contenteditable="true"
                                            data-id="<?php echo $doc_correciones[$i]['id'] ?>"
                                            data-campo="tipo">
                                            <?php echo $doc_correciones[$i]['tipo'] ?>
                                        </td>

                                        <td contenteditable="true"
                                            data-id="<?php echo $doc_correciones[$i]['id'] ?>"
                                            data-campo="quedo">
                                            <?php echo $doc_correciones[$i]['quedo'] ?>
                                        </td>

                                        <td contenteditable="true"
                                            data-id="<?php echo $doc_correciones[$i]['id'] ?>"
                                            data-campo="error">
                                            <?php echo $doc_correciones[$i]['error'] ?>
                                        </td>
                                    </tr>                            
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    <input type="hidden" name="tableData" id="tableData">

                          <table class="table">
                              <tr>
                                  <th class="control-label text-center"> <b>Errores:</b> <span id="counted">(Caracteres): Conteo</span></th>
                              </tr>
                          </table>
                          <Table class="table">
                              <td class="text-center" style="width: 40%;">
                                  <textarea
                                      onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      type="text" name="error-1" placeholder="Sin datos." rows="<?php echo $total_lines ?>" cols="120" maxlength="1500"
                                      autocomplete="off" disabled><?php echo $wrong ?></textarea>
                              </td>
                          </Table>

                      </div>

                  </div>

                <?php elseif($select === '5'): ?>
                  <div style="padding: 0 3% 3% 3%; ">

                      <div style="padding: 5px 10px 15px 20px; border: 2px solid gray;">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;">  </th>
                                <th style="width: 15%;"> Tipo de Dato </th>
                                <th style="width: 20%;"> Debe Decir </th>
                                <th style="width: 14%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for ($i = 0; $i < count($doc_correciones); $i++): ?>
                                <tr>
                                    <td class="text-center">
                                        <a style="color:#e66465; font-size:10px;" href="¤-cancel_decir?id=<?php echo $doc_correciones[$i]['id'] ?>&doc_id=<?php echo $doc_id ?>&select=<?php echo $select ?>" class="btn btn-wrong btn-xs"title="Borrar" data-toggle="tooltip">
                                            <span class="glyphicon-btn-s glyphicon-remove"></span>
                                        </a>
                                    </td>     
                                    <td contenteditable="true"
                                        data-id="<?php echo $doc_correciones[$i]['id'] ?>"
                                        data-campo="tipo">
                                        <?php echo $doc_correciones[$i]['tipo'] ?>
                                    </td>

                                    <td contenteditable="true"
                                        data-id="<?php echo $doc_correciones[$i]['id'] ?>"
                                        data-campo="decir">
                                        <?php echo $doc_correciones[$i]['decir'] ?>
                                    </td>

                                    <td contenteditable="true"
                                        data-id="<?php echo $doc_correciones[$i]['id'] ?>"
                                        data-campo="correcion">
                                        <?php echo $doc_correciones[$i]['correcion'] ?>
                                    </td>
                                </tr>                            
                            <?php endfor; ?>
                        </tbody>
                    </table>
                    <input type="hidden" name="tableData" id="tableData">

                          <table class="table">
                              <tr>
                                  <th class="control-label text-center"> <b>Correciones:</b> <span id="counted">(Caracteres):
                                          Conteo</span></th>
                              </tr>
                          </table>
                          <Table class="table">
                              <td class="text-center" style="width: 40%;">
                                  <textarea
                                      onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      type="text" name="correction-1" placeholder="Sin datos." rows="<?php echo $total_lines ?>" cols="120"
                                      autocomplete="off" disabled><?php echo $correcion ?></textarea>
                              </td>
                          </Table>
                      </div>

                  </div>

                <?php elseif($select === '6'): ?>
                  <div style="padding: 0 3% 3% 3%; ">

                      <div style="padding: 5px 10px 15px 20px; border: 2px solid gray;">

                                              <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 1%;">  </th>
                                    <th style="width: 15%;"> Correcion </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i < count($doc_correciones); $i++): ?>
                                    <tr>
                                        <td class="text-center">
                                            <a style="color:#e66465; font-size:10px;" href="¤-cancel_decir?id=<?php echo $doc_correciones[$i]['id'] ?>&doc_id=<?php echo $doc_id ?>&select=<?php echo $select ?>" class="btn btn-wrong btn-xs"title="Borrar" data-toggle="tooltip">
                                                <span class="glyphicon-btn-s glyphicon-remove"></span>
                                            </a>
                                        </td>
                                        <td contenteditable="true"
                                            data-id="<?php echo $doc_correciones[$i]['id'] ?>"
                                            data-campo="tipo">
                                            <?php echo $doc_correciones[$i]['correcion'] ?>
                                        </td>
                                    </tr>                            
                                <?php endfor; ?>
                            </tbody>
                        </table>

                          <table class="table">
                              <tr>
                                  <th class="control-label text-center"> <b>Debe Decir:</b> <span id="counted">(Caracteres): Conteo</span></th>
                              </tr>
                          </table>
                          <Table class="table">
                              <td class="text-center" style="width: 40%;">
                                  <textarea
                                      onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      type="text" name="debedecir-1" placeholder="Sin datos." rows="<?php echo $total_lines ?>" cols="120"
                                      autocomplete="off" disabled><?php print_r($debe_decir)?></textarea>
                              </td>
                          </Table>
                      </div>

                  </div>
                <?php elseif($select === '7'): ?>
                  <div style="padding: 0 3% 3% 3%; ">

                      <div style="padding: 5px 10px 15px 20px; border: 2px solid gray;">

                          <table class="table">
                              <tr>
                                  <th class="control-label text-center"> <b>Error:</b> <span id="counted">(Caracteres): Conteo</span></th>
                              </tr>
                          </table>
                          <Table class="table">
                              <td class="text-center" style="width: 40%;">
                                  <textarea
                                      onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      type="text" name="error-1" placeholder="Sin datos." rows="<?php echo $total_lines/2 ?>" cols="120"
                                      autocomplete="off" ><?php print_r($doc_info[0]['wrong']) ?></textarea>
                              </td>
                          </Table>
                            <Table class="table">
                                <td class="text-center" style="width: 50%;"></td>
                                <td class="text-center" style="width: 5%;">
                                    <a class="btn btn-success" data-toggle="modal" href='¤-recargar_datos?id=<?php echo $doc_id ?>&instance=1'><span class="glyphicon-btn-xl glyphicon-refresh"></span>Volver a Cargar</a>
                                </td>
                            </Table>

                          <table class="table">
                              <tr>
                                  <th class="control-label text-center"> <b>Correción:</b> <span id="counted2">(Caracteres): Conteo</span></th>
                              </tr>
                          </table>
                          <Table class="table">
                              <td class="text-center" style="width: 40%;">
                                  <textarea
                                      onkeyup="wordcounter2(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      onfocus="wordcounter2(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      type="text" name="correcion-1" placeholder="Sin datos." rows="<?php echo $total_lines/2 ?>" cols="120"
                                      autocomplete="off" ><?php print_r($doc_info[0]['correction']) ?></textarea>
                              </td>
                          </Table>
                            <Table class="table">
                                <td class="text-center" style="width: 50%;"></td>
                                <td class="text-center" style="width: 5%;">
                                    <a class="btn btn-success" href='¤-recargar_datos?id=<?php echo $doc_id ?>&instance=2'><span class="glyphicon-btn-xl glyphicon-refresh"></span>Volver a Cargar</a>
                                </td>
                            </Table>
                      </div>

                  </div>
                <?php elseif($select === '8'): ?>
                  <div style="padding: 0 3% 3% 3%; ">

                      <div style="padding: 5px 10px 15px 20px; border: 2px solid gray;">

                          <table class="table">
                              <tr>
                                  <th class="control-label text-center"> <b>Se promuve por:</b> <span id="counted">(Caracteres): Limite de 500</span></th>
                              </tr>
                          </table>
                          <Table class="table">
                              <td class="text-center" style="width: 40%;">
                                  <textarea
                                      onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                      type="text" name="promovente-1" placeholder="Sin datos." rows="<?php echo $total_lines/2 ?>" cols="120" maxlength="500"
                                      autocomplete="off" ><?php print_r($doc_info[0]['promueve']) ?></textarea>
                              </td>
                          </Table>
                          <table class="table">
                              <tr>
                                  <td class="text-center" style="width: 5%;">
                                      <label for="act-fechreg" class="control-label">Director:</label>
                                      <input value='<?php print_r($doc_info[0]['director']) ?>' type="text"
                                      class="form-control" name="data-director" placeholder="" min="1800-01-01"
                                      max="2050-01-01" autocomplete="off" >
                                  </td>
                              </tr>
                          </table>
                      </div>

                  </div>
                <?php endif ?>

    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
            <button type="button" onclick="window.location.href='¤-omit_change_2?select=1&id=<?php echo $doc_id ?>'"class="btn btn-warning" data-toggle="modal" ><span class="glyphicon-btn-xl glyphicon-pencil"></span> Errores y Correciones</button>
        </td>
      <!-- <td class="text-center" style="width: 5%;">
        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-pencil"></span> Errores y Correciones</button>
      </td> -->
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Guardar</button>
      </td>
      <!-- <td class="text-center" style="width: 5%;">
        <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-log-out"></span>Cerrar Documento</button>
      </td> -->

    </table>

</form>

<?PHP//div Modal Entrega?>
<div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="ModalbuttonLabel">Infomacion</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php if($doc_info[0]['acto'] === '1'): ?>
            <form method="post" action="¤-add_judge?select=<?php echo $select ?>&id=<?php echo $doc_id ?>" enctype="multipart/form-data">
                <div class="modal-body">
                    </tr>
                    </table>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Informacion Personal</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    

                    <table class="table table-bordered table-striped">

                        <td class="text-center style="width: 100%;">
                            <label for="act-ofi" class="control-label">Nombre:</label>
                            <input value='<?php print_r($doc_info[0]['nom']) ?>' type="text" onKeyUp="this.value = this.value.toUpperCase();" class="form-control"
                            name="modal-name" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                    </table>
                    <table class="table table-bordered table-striped">

                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-apt1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-apt2" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                    </table>

                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                            <td class="text-center style="width: 50%;">
                                <label for="act-ofi" class="control-label">CURP</label>
                                <input value='<?php print_r($doc_info[0]['curp']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                                name="modal-curp" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                            </td>
                            <td class="text-center style="width: 50%;">
                                <label for="act-ofi" class="control-label">Municipio:</label>
                                <input value='<?php print_r($doc_info[0]['municipio']) ?>' type="text"
                                class="form-control" placeholder="" min="1800-01-01"
                                name="modal-mun"
                                max="2050-01-01" autocomplete="off" >
                            </td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Promovente 1</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre Del Padre:</label>
                            <input value='<?php print_r($doc_info[0]['nom_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno del Padre:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap1_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno del Padre:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                    </table>
                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre del Abuelo:</label>
                            <input value='<?php print_r($doc_info[0]['nom_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap1_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                    </table>
                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre del Abuelo:</label>
                            <input value='<?php print_r($doc_info[0]['nom_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap1_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                    </table>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Promovente 2</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre:</label>
                            <input value='<?php print_r($doc_info[0]['nom_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p2" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                             name="modal-ap1_p2" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p2" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                    </table>
                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre:</label>
                            <input value='<?php print_r($doc_info[0]['nom_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p2" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                             name="modal-ap1_p2" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p2" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                    </table>
                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre del Abuelo:</label>
                            <input value='<?php print_r($doc_info[0]['nom_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap1_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                    </table>

                    <div class="modal-footer">
                    <td class="text-center style="width: 50%;">
                    <span class="form-view">  
                        Se Omite: <input title="" data-toggle="tooltip" type="checkbox" id="check" name="modal-name-c" value='1'>  
                    </span>
                    </td>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="history.go(0);"><span class="glyphicon-btn-xl glyphicon-remove-circle"></span>Cancelar</button>
                    <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar Cambio</button>
                    </div>
                </div>
            </form>
            <?php else: ?>
            <form method="post" action="¤-add_judge?select=<?php echo $select ?>&id=<?php echo $doc_id ?>" enctype="multipart/form-data">
                <div class="modal-body">
                    </tr>
                    </table>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Informacion Personal</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    

                    <table class="table table-bordered table-striped">

                        <td class="text-center style="width: 100%;" hidden>
                            <label for="act-ofi" class="control-label">Nombre:</label>
                            <input value='<?php print_r($doc_info[0]['nom']) ?>' type="text" onKeyUp="this.value = this.value.toUpperCase();" class="form-control"
                            name="modal-name" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                    </table>
                    <table class="table table-bordered table-striped">

                        <td class="text-center style="width: 50%;" hidden>
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-apt1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;" hidden>
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-apt2" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                    </table>

                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                            <td class="text-center style="width: 50%;" hidden>
                                <label for="act-ofi" class="control-label">CURP</label>
                                <input value='<?php print_r($doc_info[0]['curp']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                                name="modal-curp" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                            </td>
                            <td class="text-center style="width: 50%;">
                                <label for="act-ofi" class="control-label">Municipio:</label>
                                <input value='<?php print_r($doc_info[0]['municipio']) ?>' type="text"
                                class="form-control" placeholder="" min="1800-01-01"
                                name="modal-mun"
                                max="2050-01-01" autocomplete="off" >
                            </td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Promovente 1</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre:</label>
                            <input value='<?php print_r($doc_info[0]['nom_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap1_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p1" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                    </table>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Promovente 2</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre:</label>
                            <input value='<?php print_r($doc_info[0]['nom_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p2" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                             name="modal-ap1_p2" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p2" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off">
                        </td>
                    </table>


                    <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="history.go(0);"><span class="glyphicon-btn-xl glyphicon-remove-circle"></span>Cancelar</button>
                    <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar Cambio</button>
                    </div>
                </div>
            </form>
            <?php endif ?>

        </div>
    </div>
</div>
<?php //Fin Modal ?>

<?php include_once('layouts/footer.php'); ?>
<script>
document.querySelector('.btn-accept').addEventListener('click', function(e) {

    let data = [];

    document.querySelectorAll('tbody tr').forEach(row => {

        let rowData = {};

        row.querySelectorAll('[contenteditable=true]').forEach(cell => {
            rowData['id'] = cell.dataset.id;
            rowData[cell.dataset.campo] = cell.innerText.trim();
        });

        data.push(rowData);
    });

    document.getElementById('tableData').value = JSON.stringify(data);
    console.log("data:",data)
});
</script>