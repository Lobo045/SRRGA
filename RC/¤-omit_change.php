<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registrar Brigada';
  require_once('includes/load.php');
  $user = current_user();
  $doc_id = $_GET['id'];
  // $actos = ["NACIMIENTO","MATRIMONIO","DIVORCIO","DEFUNCION","RECONOCIMIENTO"];
  $actos = ["","NACIMIENTO","MATRIMONIO","DIVORCIO"];

  $doc_info = ¤_view_total_data($doc_id);
  $acto = $doc_info[0]['acto'];

  if($acto === '1'){
    $doc_info_sec = ¤_get_all_from_nac_table($doc_id);
  }elseif($acto === '2'){
    $doc_info_sec = ¤_get_all_from_nac_table($doc_id);
    $doc_info_tri = ¤_get_all_from_tes_table($doc_id);

  }elseif($acto === '3'){
    $doc_info_sec = ¤_get_all_from_nac_table($doc_id);
    $doc_info_tri = ¤_get_all_from_tes_table($doc_id);

  }

    $idlog = $doc_info[0]['prom'];
    $id_decry = $doc_info[0]['id_binnacle_rc'];
    include_once('¤-a-data.php');
?>

<?php
if (isset($_POST['submit'])) {
    
        global $db;

        /* -------------------------
        Sanitize modal inputs
        --------------------------*/
        if($acto === '1'){
            $fields = [
            'modal-name',
            'modal-apt1',
            'modal-apt2',
            'modal-curp',
            'modal-mun',
            'modal-nom_p1',
            'modal-ap1_p1',
            'modal-ap2_p1',
            'modal-nom_p1a',
            'modal-ap1_p1a',
            'modal-ap2_p1a',
            'modal-nom_p1b',
            'modal-ap1_p1b',
            'modal-ap2_p1b',
            'modal-nom_p2',
            'modal-ap1_p2',
            'modal-ap2_p2',
            'modal-nom_p2a',
            'modal-ap1_p2a',
            'modal-ap2_p2a',
            'modal-nom_p2b',
            'modal-ap1_p2b',
            'modal-ap2_p2b',
            'modal-name-c'
            ];
            $data = [];
            foreach ($fields as $field) {
                $data[$field] = remove_junk($db->escape($_POST[$field] ?? ''));
            }

            /* -------------------------
            Map readable variables
            --------------------------*/
            $modal_name   = $data['modal-name'];
            $modal_apt1   = $data['modal-apt1'];
            $modal_apt2   = $data['modal-apt2'];
            $modal_curp   = $data['modal-curp'];
            $modal_mun    = $data['modal-mun'];
            $modal_nom_p1 = $data['modal-nom_p1'];
            $modal_ap1_p1 = $data['modal-ap1_p1'];
            $modal_ap2_p1 = $data['modal-ap2_p1'];
            $modal_nom_p1a = $data['modal-nom_p1a'];
            $modal_ap1_p1a = $data['modal-ap1_p1a'];
            $modal_ap2_p1a = $data['modal-ap2_p1a'];
            $modal_nom_p1b = $data['modal-nom_p1b'];
            $modal_ap1_p1b = $data['modal-ap1_p1b'];
            $modal_ap2_p1b = $data['modal-ap2_p1b'];
            $modal_nom_p2 = $data['modal-nom_p2'];
            $modal_ap1_p2 = $data['modal-ap1_p2'];
            $modal_ap2_p2 = $data['modal-ap2_p2'];
            $modal_nom_p2a = $data['modal-nom_p2a'];
            $modal_ap1_p2a = $data['modal-ap1_p2a'];
            $modal_ap2_p2a = $data['modal-ap2_p2a'];
            $modal_nom_p2b = $data['modal-nom_p2b'];
            $modal_ap1_p2b = $data['modal-ap1_p2b'];
            $modal_ap2_p2b = $data['modal-ap2_p2b'];
            $modal_name_c = $data['modal-name-c'];

            /* -------------------------
            Existing DB values
            --------------------------*/
            $wrong      = $doc_info[0]['wrong'];
            $correction = $doc_info[0]['correction'];
            $debe_decir = $doc_info[0]['debe_decir'];

            /* -------------------------
            Compare & build text
            --------------------------*/
            $comparisons = [
                ['label' => 'Nombre del Registrado(a)',                 'new' => $modal_name,   'old' => $doc_info[0]['nom']],
                ['label' => 'Apellido Paterno del Registrado(a)',       'new' => $modal_apt1,   'old' => $doc_info[0]['ap_pat']],
                ['label' => 'Apellido Materno del Registrado(a)',       'new' => $modal_apt2,   'old' => $doc_info[0]['ap_mat']],
                ['label' => 'CURP',                                     'new' => $modal_curp,   'old' => $doc_info[0]['curp']],
                ['label' => 'Municipio',                                'new' => $modal_mun,    'old' => $doc_info[0]['municipio']],
                ['label' => 'Nombre del padre',                         'new' => $modal_nom_p1, 'old' => $doc_info[0]['nom_prom1']],
                ['label' => 'Apellido Paterno del padre',               'new' => $modal_ap1_p1, 'old' => $doc_info[0]['ap_pat_prom1']],
                ['label' => 'Apellido Materno del padre',               'new' => $modal_ap2_p1, 'old' => $doc_info[0]['ap_mat_prom1']],
                ['label' => 'Nombre del abuelo paterno',                'new' => $modal_nom_p1a, 'old' => $doc_info_sec[0]['nom_prom1a']],
                ['label' => 'Apellido Paterno del abuelo paterno',      'new' => $modal_ap1_p1a, 'old' => $doc_info_sec[0]['ap_pat_prom1a']],
                ['label' => 'Apellido Materno del abuelo paterno',      'new' => $modal_ap2_p1a, 'old' => $doc_info_sec[0]['ap_mat_prom1a']],
                ['label' => 'Nombre de la abuela paterna',              'new' => $modal_nom_p1b, 'old' => $doc_info_sec[0]['nom_prom1b']],
                ['label' => 'Apellido Paterno de la abuela paterna',    'new' => $modal_ap1_p1b, 'old' => $doc_info_sec[0]['ap_pat_prom1b']],
                ['label' => 'Apellido Materno de la abuela paterna',    'new' => $modal_ap2_p1b, 'old' => $doc_info_sec[0]['ap_mat_prom1b']],
                ['label' => 'Nombre de la madre',                       'new' => $modal_nom_p2, 'old' => $doc_info[0]['nom_prom2']],
                ['label' => 'Apellido Paterno de la madre',             'new' => $modal_ap1_p2, 'old' => $doc_info[0]['ap_pat_prom2']],
                ['label' => 'Apellido Materno de la madre',             'new' => $modal_ap2_p2, 'old' => $doc_info[0]['ap_mat_prom2']],
                ['label' => 'Nombre del abuelo materno',                'new' => $modal_nom_p2a, 'old' => $doc_info_sec[0]['nom_prom2a']],
                ['label' => 'Apellido Paterno del abuelo materno',      'new' => $modal_ap1_p2a, 'old' => $doc_info_sec[0]['ap_pat_prom2a']],
                ['label' => 'Apellido Materno del abuelo materno',      'new' => $modal_ap2_p2a, 'old' => $doc_info_sec[0]['ap_mat_prom2a']],
                ['label' => 'Nombre de la abuela materna',              'new' => $modal_nom_p2b, 'old' => $doc_info_sec[0]['nom_prom2b']],
                ['label' => 'Apellido Paterno de la abuela materna',    'new' => $modal_ap1_p2b, 'old' => $doc_info_sec[0]['ap_pat_prom2b']],
                ['label' => 'Apellido Materno de la abuela materna',    'new' => $modal_ap2_p2b, 'old' => $doc_info_sec[0]['ap_mat_prom2b']],
            ];
        }elseif($acto === '2'){//MATRIMONIO
            $fields = [
            'modal-nom_p1',
            'modal-ap1_p1',
            'modal-ap2_p1',
            'modal-nom_p1a',
            'modal-ap1_p1a',
            'modal-ap2_p1a',
            'modal-nom_p1b',
            'modal-ap1_p1b',
            'modal-ap2_p1b',
            'modal-nom_p2',
            'modal-ap1_p2',
            'modal-ap2_p2',
            'modal-nom_p2a',
            'modal-ap1_p2a',
            'modal-ap2_p2a',
            'modal-nom_p2b',
            'modal-ap1_p2b',
            'modal-ap2_p2b',

            'modal-nom_p1t',
            'modal-ap1_p1t',
            'modal-ap2_p1t',
            'modal-nom_p2t',
            'modal-ap1_p2t',
            'modal-ap2_p2t',
            'modal-nom_p3t',
            'modal-ap1_p3t',
            'modal-ap2_p3t',
            'modal-nom_p4t',
            'modal-ap1_p4t',
            'modal-ap2_p4t',
            'modal-name-c'
            ];
            $data = [];
            foreach ($fields as $field) {
                $data[$field] = remove_junk($db->escape($_POST[$field] ?? ''));
            }

            /* -------------------------
            Map readable variables
            --------------------------*/
            $modal_nom_p1 = $data['modal-nom_p1'];
            $modal_ap1_p1 = $data['modal-ap1_p1'];
            $modal_ap2_p1 = $data['modal-ap2_p1'];
            $modal_nom_p1a = $data['modal-nom_p1a'];
            $modal_ap1_p1a = $data['modal-ap1_p1a'];
            $modal_ap2_p1a = $data['modal-ap2_p1a'];
            $modal_nom_p1b = $data['modal-nom_p1b'];
            $modal_ap1_p1b = $data['modal-ap1_p1b'];
            $modal_ap2_p1b = $data['modal-ap2_p1b'];
            $modal_nom_p2 = $data['modal-nom_p2'];
            $modal_ap1_p2 = $data['modal-ap1_p2'];
            $modal_ap2_p2 = $data['modal-ap2_p2'];
            $modal_nom_p2a = $data['modal-nom_p2a'];
            $modal_ap1_p2a = $data['modal-ap1_p2a'];
            $modal_ap2_p2a = $data['modal-ap2_p2a'];
            $modal_nom_p2b = $data['modal-nom_p2b'];
            $modal_ap1_p2b = $data['modal-ap1_p2b'];
            $modal_ap2_p2b = $data['modal-ap2_p2b'];
        
            $modal_nom_p1t = $data['modal-nom_p1t'];
            $modal_ap1_p1t = $data['modal-ap1_p1t'];
            $modal_ap2_p1t = $data['modal-ap2_p1t'];
            $modal_nom_p2t = $data['modal-nom_p2t'];
            $modal_ap1_p2t = $data['modal-ap1_p2t'];
            $modal_ap2_p2t = $data['modal-ap2_p2t'];
            $modal_nom_p3t = $data['modal-nom_p3t'];
            $modal_ap1_p3t = $data['modal-ap1_p3t'];
            $modal_ap2_p3t = $data['modal-ap2_p3t'];
            $modal_nom_p4t = $data['modal-nom_p4t'];
            $modal_ap1_p4t = $data['modal-ap1_p4t'];
            $modal_ap2_p4t = $data['modal-ap2_p4t'];

            $modal_name_c = $data['modal-name-c'];

            /* -------------------------
            Existing DB values
            --------------------------*/
            $wrong      = $doc_info[0]['wrong'];
            $correction = $doc_info[0]['correction'];
            $debe_decir = $doc_info[0]['debe_decir'];

            /* -------------------------
            Compare & build text
            --------------------------*/
            $comparisons = [
                ['label' => 'Nombre del padre',                         'new' => $modal_nom_p1, 'old' => $doc_info[0]['nom_prom1']],
                ['label' => 'Apellido Paterno del padre',               'new' => $modal_ap1_p1, 'old' => $doc_info[0]['ap_pat_prom1']],
                ['label' => 'Apellido Materno del padre',               'new' => $modal_ap2_p1, 'old' => $doc_info[0]['ap_mat_prom1']],
                ['label' => 'Nombre del abuelo paterno',                'new' => $modal_nom_p1a, 'old' => $doc_info_sec[0]['nom_prom1a']],
                ['label' => 'Apellido Paterno del abuelo paterno',      'new' => $modal_ap1_p1a, 'old' => $doc_info_sec[0]['ap_pat_prom1a']],
                ['label' => 'Apellido Materno del abuelo paterno',      'new' => $modal_ap2_p1a, 'old' => $doc_info_sec[0]['ap_mat_prom1a']],
                ['label' => 'Nombre de la abuela paterna',              'new' => $modal_nom_p1b, 'old' => $doc_info_sec[0]['nom_prom1b']],
                ['label' => 'Apellido Paterno de la abuela paterna',    'new' => $modal_ap1_p1b, 'old' => $doc_info_sec[0]['ap_pat_prom1b']],
                ['label' => 'Apellido Materno de la abuela paterna',    'new' => $modal_ap2_p1b, 'old' => $doc_info_sec[0]['ap_mat_prom1b']],
                ['label' => 'Nombre de la madre',                       'new' => $modal_nom_p2, 'old' => $doc_info[0]['nom_prom2']],
                ['label' => 'Apellido Paterno de la madre',             'new' => $modal_ap1_p2, 'old' => $doc_info[0]['ap_pat_prom2']],
                ['label' => 'Apellido Materno de la madre',             'new' => $modal_ap2_p2, 'old' => $doc_info[0]['ap_mat_prom2']],
                ['label' => 'Nombre del abuelo materno',                'new' => $modal_nom_p2a, 'old' => $doc_info_sec[0]['nom_prom2a']],
                ['label' => 'Apellido Paterno del abuelo materno',      'new' => $modal_ap1_p2a, 'old' => $doc_info_sec[0]['ap_pat_prom2a']],
                ['label' => 'Apellido Materno del abuelo materno',      'new' => $modal_ap2_p2a, 'old' => $doc_info_sec[0]['ap_mat_prom2a']],
                ['label' => 'Nombre de la abuela materna',              'new' => $modal_nom_p2b, 'old' => $doc_info_sec[0]['nom_prom2b']],
                ['label' => 'Apellido Paterno de la abuela materna',    'new' => $modal_ap1_p2b, 'old' => $doc_info_sec[0]['ap_pat_prom2b']],
                ['label' => 'Apellido Materno de la abuela materna',    'new' => $modal_ap2_p2b, 'old' => $doc_info_sec[0]['ap_mat_prom2b']],
                ['label' => 'Nombre del Primer testigo',                'new' => $modal_nom_p1t, 'old' => $doc_info_tri[0]['nom_prom1']],
                ['label' => 'Apellido Paterno del Primer testigo',      'new' => $modal_ap1_p1t, 'old' => $doc_info_tri[0]['ap_pat_prom1']],
                ['label' => 'Apellido Materno del Primer testigo',      'new' => $modal_ap2_p1t, 'old' => $doc_info_tri[0]['ap_mat_prom1']],
                ['label' => 'Nombre del segundo testigo',               'new' => $modal_nom_p2t, 'old' => $doc_info_tri[0]['nom_prom2']],
                ['label' => 'Apellido Paterno del segundo testigo',     'new' => $modal_ap1_p2t, 'old' => $doc_info_tri[0]['ap_pat_prom2']],
                ['label' => 'Apellido Materno del segundo testigo',     'new' => $modal_ap2_p2t, 'old' => $doc_info_tri[0]['ap_mat_prom2']],
                ['label' => 'Nombre del tercer testigo',                'new' => $modal_nom_p3t, 'old' => $doc_info_tri[0]['nom_prom3']],
                ['label' => 'Apellido Paterno del tercer testigo',      'new' => $modal_ap1_p3t, 'old' => $doc_info_tri[0]['ap_pat_prom3']],
                ['label' => 'Apellido Materno del tercer testigo',      'new' => $modal_ap2_p3t, 'old' => $doc_info_tri[0]['ap_mat_prom3']],
                ['label' => 'Nombre del cuarto testigo',                'new' => $modal_nom_p4t, 'old' => $doc_info_tri[0]['nom_prom4']],
                ['label' => 'Apellido Paterno del cuarto testigo',      'new' => $modal_ap1_p4t, 'old' => $doc_info_tri[0]['ap_pat_prom4']],
                ['label' => 'Apellido Materno del cuarto testigo',      'new' => $modal_ap2_p4t, 'old' => $doc_info_tri[0]['ap_mat_prom4']],
            ];
        }elseif($acto === '3'){
            $fields = [
            'modal-nom_p1',
            'modal-ap1_p1',
            'modal-ap2_p1',
            'modal-nom_p1a',
            'modal-ap1_p1a',
            'modal-ap2_p1a',
            'modal-nom_p1b',
            'modal-ap1_p1b',
            'modal-ap2_p1b',
            'modal-nom_p2',
            'modal-ap1_p2',
            'modal-ap2_p2',
            'modal-nom_p2a',
            'modal-ap1_p2a',
            'modal-ap2_p2a',
            'modal-nom_p2b',
            'modal-ap1_p2b',
            'modal-ap2_p2b',

            'modal-nom_p1t',
            'modal-ap1_p1t',
            'modal-ap2_p1t',
            'modal-nom_p2t',
            'modal-ap1_p2t',
            'modal-ap2_p2t',
            'modal-nom_p3t',
            'modal-ap1_p3t',
            'modal-ap2_p3t',
            'modal-nom_p4t',
            'modal-ap1_p4t',
            'modal-ap2_p4t',
            'modal-name-c'
            ];
            $data = [];
            foreach ($fields as $field) {
                $data[$field] = remove_junk($db->escape($_POST[$field] ?? ''));
            }

            /* -------------------------
            Map readable variables
            --------------------------*/
            $modal_nom_p1 = $data['modal-nom_p1'];
            $modal_ap1_p1 = $data['modal-ap1_p1'];
            $modal_ap2_p1 = $data['modal-ap2_p1'];
            $modal_nom_p2 = $data['modal-nom_p2'];
            $modal_ap1_p2 = $data['modal-ap1_p2'];
            $modal_ap2_p2 = $data['modal-ap2_p2'];
            $modal_nom_p1t = $data['modal-nom_p1t'];
            $modal_ap1_p1t = $data['modal-ap1_p1t'];
            $modal_ap2_p1t = $data['modal-ap2_p1t'];
            $modal_nom_p2t = $data['modal-nom_p2t'];
            $modal_ap1_p2t = $data['modal-ap1_p2t'];
            $modal_ap2_p2t = $data['modal-ap2_p2t'];
            $modal_name_c = $data['modal-name-c'];

            /* -------------------------
            Existing DB values
            --------------------------*/
            $wrong      = $doc_info[0]['wrong'];
            $correction = $doc_info[0]['correction'];
            $debe_decir = $doc_info[0]['debe_decir'];

            /* -------------------------
            Compare & build text
            --------------------------*/
            $comparisons = [
                ['label' => 'Nombre del padre',                         'new' => $modal_nom_p1, 'old' => $doc_info[0]['nom_prom1']],
                ['label' => 'Apellido Paterno del padre',               'new' => $modal_ap1_p1, 'old' => $doc_info[0]['ap_pat_prom1']],
                ['label' => 'Apellido Materno del padre',               'new' => $modal_ap2_p1, 'old' => $doc_info[0]['ap_mat_prom1']],
                ['label' => 'Nombre de la madre',                       'new' => $modal_nom_p2, 'old' => $doc_info[0]['nom_prom2']],
                ['label' => 'Apellido Paterno de la madre',             'new' => $modal_ap1_p2, 'old' => $doc_info[0]['ap_pat_prom2']],
                ['label' => 'Apellido Materno de la madre',             'new' => $modal_ap2_p2, 'old' => $doc_info[0]['ap_mat_prom2']],
                ['label' => 'Nombre del Primer testigo',                'new' => $modal_nom_p1t, 'old' => $doc_info_tri[0]['nom_prom1']],
                ['label' => 'Apellido Paterno del Primer testigo',      'new' => $modal_ap1_p1t, 'old' => $doc_info_tri[0]['ap_pat_prom1']],
                ['label' => 'Apellido Materno del Primer testigo',      'new' => $modal_ap2_p1t, 'old' => $doc_info_tri[0]['ap_mat_prom1']],
                ['label' => 'Nombre del segundo testigo',               'new' => $modal_nom_p2t, 'old' => $doc_info_tri[0]['nom_prom2']],
                ['label' => 'Apellido Paterno del segundo testigo',     'new' => $modal_ap1_p2t, 'old' => $doc_info_tri[0]['ap_pat_prom2']],
                ['label' => 'Apellido Materno del segundo testigo',     'new' => $modal_ap2_p2t, 'old' => $doc_info_tri[0]['ap_mat_prom2']]
            ];
        }

        if($modal_name_c != '1'){
            if($wrong === '' && $comparisons === '' && $debe_decir === ''){
                foreach ($comparisons as $item) {
                    if($item['new'] !== $item['old']){
                        $wrong      .= "{$item['label']} quedó inscrito como '{$item['old']}'.";
                        $correction .= "{$item['label']} debe decir '{$item['new']}'.";
                        $debe_decir .= "{$item['new']}";
                    }
                }
            }else{
            foreach ($comparisons as $item) {
                    if($item['new'] !== $item['old']){
                        $wrong      .= "\n{$item['label']} quedó inscrito como '{$item['old']}'.";
                        $correction .= "\n{$item['label']} debe decir '{$item['new']}'.";
                        $debe_decir .= "\n{$item['new']}";
                    }
                }   
            }
        }elseif($modal_name_c === '1'){ ///////////////////////////////////////////////////
            if($wrong === '' && $comparisons === '' && $debe_decir === ''){
                foreach ($comparisons as $item) {
                    if ($item['new'] !== $item['old']) {
                        $wrong      .= "El {$item['label']} del contrayente SE OMITIO.";
                        $correction .= "El {$item['label']} debe decir '{$item['new']}'.";
                        $debe_decir .= "{$item['new']}";
                    }
                }
            }else{
            foreach ($comparisons as $item) {
                    if ($item['new'] !== $item['old']) {
                        $wrong      .= "\nEl {$item['label']} del contrayente SE OMITIO.";
                        $correction .= "\nEl {$item['label']} debe decir '{$item['new']}'.";
                        $debe_decir .= "\n{$item['new']}";
                    }
                }   
            }
        }


        /* -------------------------
        Escape final strings
        --------------------------*/
        $wrong       = $db->escape($wrong);
        $correction = $db->escape($correction);
        $debe_decir = $db->escape($debe_decir);

        /* -------------------------
        Debug (safe for JS)
        --------------------------*/
        ?>
        <script>
            console.log(<?php echo json_encode($wrong); ?>);
            console.log(<?php echo json_encode($correction); ?>);
            console.log(<?php echo json_encode($debe_decir); ?>);
        </script>
        <?php

        /* -------------------------
        Update DB
        --------------------------*/
        $sql = "
            UPDATE rc_jucio
            SET correction = '{$correction}',
                debe_decir = '{$debe_decir}',
                wrong = '{$wrong}'
            WHERE id = {$doc_id}
        ";

        if ($db->query($sql)) {
            $session->msg('s', 'Se agregó el concepto');
        } else {
            $session->msg('d', 'Lo siento, el registro falló.');
        }

        redirect('¤-add_judge?select=4&id='.$doc_id, false);
}

?>

<script>
  function setMunicipios(){
  const state = document.getElementById('state');
  const select = document.getElementById('oficialias');
  // console.log(state.value)
  // municipio.disabled  = false 
    select.innerHTML = "";

  let listMun = <?php echo json_encode($all_brigada); ?>;

  ofi = "ofi"
  let filtered = listMun.filter(item => item.pla_mun_id === state.value);
  console.log(filtered[0].place)

  filtered.forEach(item => {
    const option = document.createElement("option");
    option.value = item.id;      
    option.textContent = item.place;
    select.appendChild(option);
  });
  }
  function setMuni(){
  const select = document.getElementById('oficialias');
  // console.log(select.value)

  }
</script>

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
                            <a class="btn btn-danger" href='¤-main_menu'><span
                                    class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                        </td>

                    </table>

                </strong>
            </div>

            <form method="post" action="¤-omit_change?id=<?php echo $doc_id ?>" enctype="multipart/form-data">

                <div class="modal-body">
                    </tr>
                    </table>
    <?php if($acto === '1'): ?>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Informacion Personal <?php echo $acto ?> </th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    

                    <table class="table table-bordered table-striped">

                        <td class="text-center style="width: 100%;">
                            <label for="act-ofi" class="control-label">Nombre:</label>
                            <input value='<?php print_r($doc_info[0]['nom']) ?>' type="text" onKeyUp="this.value = this.value.toUpperCase();" class="form-control"
                            name="modal-name" placeholder="" autocomplete="off">
                        </td>
                    </table>
                    <table class="table table-bordered table-striped">

                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-apt1" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-apt2" placeholder="" autocomplete="off">
                        </td>
                    </table>

                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                            <td class="text-center style="width: 50%;">
                                <label for="act-ofi" class="control-label">CURP</label>
                                <input value='<?php print_r($doc_info[0]['curp']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                                name="modal-curp" placeholder="" autocomplete="off">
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
    <?php endif ?>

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
                            name="modal-nom_p1" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno del Padre:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap1_p1" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno del Padre:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p1" placeholder="" autocomplete="off">
                        </td>
                    </table>
                    <?php if($acto !== '3'): ?>
                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre del Abuelo:</label>
                            <input value='<?php print_r($doc_info_sec[0]['nom_prom1a']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p1a" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno del Abuelo:</label>
                            <input value='<?php print_r($doc_info_sec[0]['ap_pat_prom1a']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap1_p1a" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno del Abuelo:</label>
                            <input value='<?php print_r($doc_info_sec[0]['ap_mat_prom1a']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p1a" placeholder="" autocomplete="off">
                        </td>
                    </table>
                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre de la Abuela:</label>
                            <input value='<?php print_r($doc_info_sec[0]['nom_prom1b']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p1b" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno de la Abuela:</label>
                            <input value='<?php print_r($doc_info_sec[0]['ap_pat_prom1b']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap1_p1b" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno de la Abuela:</label>
                            <input value='<?php print_r($doc_info_sec[0]['ap_mat_prom1b']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p1b" placeholder="" autocomplete="off">
                        </td>
                    </table>
                    <?php endif; ?>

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
                            <label for="act-ofi" class="control-label">Nombre de la Madre:</label>
                            <input value='<?php print_r($doc_info[0]['nom_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p2" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno de la Madre:</label>
                            <input value='<?php print_r($doc_info[0]['ap_pat_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                             name="modal-ap1_p2" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno de la Madre:</label>
                            <input value='<?php print_r($doc_info[0]['ap_mat_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p2" placeholder="" autocomplete="off">
                        </td>
                    </table>
                    <?php if($acto !== '3'): ?>

                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre del Abuelo:</label>
                            <input value='<?php print_r($doc_info_sec[0]['nom_prom2a']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p2a" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno del Abuelo:</label>
                            <input value='<?php print_r($doc_info_sec[0]['ap_pat_prom2a']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                             name="modal-ap1_p2a" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno del Abuelo:</label>
                            <input value='<?php print_r($doc_info_sec[0]['ap_mat_prom2a']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p2a" placeholder="" autocomplete="off">
                        </td>
                    </table>
                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre de la Abuela:</label>
                            <input value='<?php print_r($doc_info_sec[0]['nom_prom2b']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p2b" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno de la Abuela:</label>
                            <input value='<?php print_r($doc_info_sec[0]['ap_pat_prom2b']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                             name="modal-ap1_p2b" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno de la Abuela:</label>
                            <input value='<?php print_r($doc_info_sec[0]['ap_mat_prom2b']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p2b" placeholder="" autocomplete="off">
                        </td>
                    </table>
                    <?php endif; ?>

<?php if($acto === '2' or $acto === '3'): ?>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Informacion de Testigos</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre:</label>
                            <input value='<?php print_r($doc_info_tri[0]['nom_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p1t" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info_tri[0]['ap_pat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap1_p1t" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info_tri[0]['ap_mat_prom1']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p1t" placeholder="" autocomplete="off">
                        </td>
                    </table>


                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre:</label>
                            <input value='<?php print_r($doc_info_tri[0]['nom_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p2t" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info_tri[0]['ap_pat_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap1_p2t" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info_tri[0]['ap_mat_prom2']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p2t" placeholder="" autocomplete="off">
                        </td>
                    </table>

                    <?php if($acto !== '3'): ?>

                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre:</label>
                            <input value='<?php print_r($doc_info_tri[0]['nom_prom3']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p3t" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info_tri[0]['ap_pat_prom3']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap1_p3t" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info_tri[0]['ap_mat_prom3']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p3t" placeholder="" autocomplete="off">
                        </td>
                    </table>


                    <table class="table table-bordered table-striped">
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Nombre:</label>
                            <input value='<?php print_r($doc_info_tri[0]['nom_prom4']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-nom_p4t" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Paterno:</label>
                            <input value='<?php print_r($doc_info_tri[0]['ap_pat_prom4']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap1_p4t" placeholder="" autocomplete="off">
                        </td>
                        <td class="text-center style="width: 50%;">
                            <label for="act-ofi" class="control-label">Apellido Materno:</label>
                            <input value='<?php print_r($doc_info_tri[0]['ap_mat_prom4']) ?>' onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"
                            name="modal-ap2_p4t" placeholder="" autocomplete="off">
                        </td>
                    </table>
                    <?php endif; ?>

<?php endif ?>

                    <div class="modal-footer">
                    <td class="text-center style="width: 50%;">
                    <span class="form-view">  
                        Se Omite: <input title="" data-toggle="tooltip" type="checkbox" id="check" name="modal-name-c" value='1'>  
                    </span>
                    </td>
                    <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar Cambio</button>
                    </div>
                </div>
</form>

<?php include_once('layouts/footer.php'); ?>
      <script>
    const fullURL = window.location.href;
      // console.log(fullURL)
    if(fullURL.includes("select=1")){
      const button = document.getElementById('button1')
      console.log(button)
      button.classList.add('active')
    }else if(fullURL.includes("select=2")){
      const button = document.getElementById('button2')
      button.classList.add('active')
    }else if(fullURL.includes("select=3")){
      const button = document.getElementById('button3')
      button.classList.add('active')
    }else if(fullURL.includes("select=4")){
      const button = document.getElementById('button4')
      button.classList.add('active')
    }else if(fullURL.includes("select=5")){
      const button = document.getElementById('button5')
      button.classList.add('active')
    }else if(fullURL.includes("select=6")){
      const button = document.getElementById('button6')
      button.classList.add('active')
    }else if(fullURL.includes("select=7")){
      const button = document.getElementById('button7')
      button.classList.add('active')
    }else{
      //       button = getElementById('button1')
      // button.classList.add('active')
    }
      const municipio = document.getElementById('municipio');
      console.log(municipio)
      municipio.disabled  = true
  </script>
