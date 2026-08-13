<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registrar Brigada';
  require_once('includes/load.php');
  $user = current_user();
  $doc_id = $_GET['id'];
  $select_type = $_GET['select'];

//   $datos_error = get_rc_jucio_corr($doc_id, $select_type);

  // $actos = ["NACIMIENTO","MATRIMONIO","DIVORCIO","DEFUNCION","RECONOCIMIENTO"];
  $actos = ["","NACIMIENTO","MATRIMONIO","DIVORCIO"];

  $doc_info = ¤_view_total_data($doc_id);
  $acto = $doc_info[0]['acto'];
  $data_curp = $doc_info[0]['curp'];
  $data_apt1 = $doc_info[0]['ap_pat'];
  $data_apt2 = $doc_info[0]['ap_mat'];
  $data_name = $doc_info[0]['nom'];

  $acta = $doc_info[0]['acta'];


    if($acto === '1'){
      include_once("endpointConcection/nacimento.php");
        if($resultado['status'] === 'False'){
          $session->msg('d', 'No se encontro el acta');
          redirect('¤-main_menu', false);
        }
        $i= 0;
        foreach ($resultado['result'] as $result) {
            if ((string)$acta === (string)$result['ACTA']) {
                echo "<script>console.log('".$result['ACTA']."')</script>";
                echo "<script>console.log('".$acta."')</script>";
                $resultFound = $result;
                break;
            }
            $i++;
        }
        include_once("endpointConcection/nacimentoMapperCorrecion.php");

    }
    if ($acto === '2') {
        include_once("endpointConcection/matrimonio.php");

        if ($resultado['status'] === 'False') {
            $session->msg('d', 'No se encontro el acta');
            redirect('¤-main_menu', false);
        }

        $resultFound = null;
        $i = 0;
        foreach ($resultado['result'] as $result) {
            if ((string)$acta === (string)$result['acta']) {
                $resultFound = $result;
                break;
            }
            $i++;
        }
        if ($resultFound === null) {
            $session->msg('d', 'No se encontró el acta en los resultados.');
            redirect('¤-main_menu', false);
        }

        include_once("endpointConcection/matrimonioMapperCorrecion.php");
    }
    if($acto === '3'){
        include_once("endpointConcection/divorcioCorrecion.php");
        if($resultado['status'] === 'False'){
            $session->msg('d', 'No se encontro el acta');
            redirect('¤-main_menu', false);
        }
        
        $resultFound = null;
        $i = 0;
        foreach ($resultado['result'] as $result) {
            if ((string)$acta === (string)$result['acta']) {
                $resultFound = $result;
                break;
            }
            $i++;
        }
        include_once("endpointConcection/divorcioMapperCorrecion.php");
    }

    $idlog = $doc_info[0]['prom'];
    $id_decry = $doc_info[0]['id_binnacle_rc'];
    include_once('¤-a-data.php');
?>

<?php
if (isset($_POST['submit'])) {

global $db;

$wrong = $doc_info[0]['wrong'];
$correction = $doc_info[0]['correction'];
$debe_decir = $doc_info[0]['debe_decir'];

$e_wrong = $doc_info[0]['wrong'];
$e_correcion = $doc_info[0]['correction'];

$comparisons = json_decode($_POST['comparisons_json'], true);
echo "<script> console.log('comparisons:" . $comparisons . "') </script>";


foreach ($comparisons as $item) {

    $num = $item['num'];
    $label = $item['label'];
    $old   = $item['old'];
    $queda   = $item['queda'];
    $debe   = $item['debe'];
    $new   = $item['new'];

    if ($wrong === '' || $wrong === NULL) {
    }else{
        $wrong      .= "\n";
        $correction .= "\n";
        $debe_decir .= "\n";
    }

    $wrong      .= "{$item['label']} {$item['queda']} '{$item['old']}'.";
    $correction .= "{$item['label']} {$item['debe']} '{$item['new']}'.";
    $debe_decir .= $item['new'];
}

$wrong       = $db->escape($wrong);
$correction  = $db->escape($correction);
$debe_decir  = $db->escape($debe_decir);
$doc_id      = (int)$doc_id;

/* -------------------------
Debug
--------------------------*/

// echo "<script>";
// echo "console.log(" . json_encode($wrong) . ");";
// echo "console.log(" . json_encode($correction) . ");";
// echo "console.log(" . json_encode($debe_decir) . ");";
// echo "console.log(" . json_encode($doc_id) . ");";
// echo "</script>";


$sql = "INSERT INTO rc_jucio_corr(id_juico, s_type, colum, tipo, quedo , error, decir , correcion) VALUES ";

$lenght = count($comparisons); 
$i = 0; 

if($lenght === 0){
    $session->msg('s', 'Todo se guardo bien');
            redirect('¤-add_judge?select=4&id='.$doc_id);
}

echo "<script> console.log('lenght:" . $lenght . "') </script>";

while ($lenght > $i) { 
    $num    = $comparisons[$i]['num'];
    $label  = $comparisons[$i]['label'];
    $old    = $comparisons[$i]['old'];
    $queda  = $comparisons[$i]['queda'];
    $debe   = $comparisons[$i]['debe'];
    $new    = $comparisons[$i]['new'];
        echo "<script> console.log('label:" . $label . "') </script>";

    if($i === $lenght-1){
        echo "<script> console.log('I:" . $i . "') </script>";

    $sql .= " ($doc_id,$select_type,$num, '{$label}','{$queda}', '{$old}', '{$debe}', '{$new}'); ";
    }else{
    $sql .= " ($doc_id,$select_type,$num, '{$label}','{$queda}', '{$old}', '{$debe}', '{$new}'), ";
    }
    if(str_contains(strtolower($comparisons[$i]['old']), "omitió") || str_contains(strtolower($comparisons[$i]['old']), "omitio")){
        $e_correcion .= $comparisons[$i]['label']." es ".$comparisons[$i]['new']." en lugar de omitirse. ";
        $e_wrong .= $comparisons[$i]['label']." se omitió el cual ".$comparisons[$i]['debe']." ".$comparisons[$i]['new'].'. ';
    }else{
        $e_correcion .= $comparisons[$i]['label']." es ".$comparisons[$i]['new']." en lugar de ".$comparisons[$i]['old'].". ";
        $e_wrong .= $comparisons[$i]['label']." esta escrito como ".$comparisons[$i]['old']." el cual ".$comparisons[$i]['debe']." ".$comparisons[$i]['new'].'. ';
    }

    $i++;
}

if ($db->query($sql)) {
    global $db;
    $sql2 = "UPDATE rc_jucio
            SET wrong = '{$e_wrong}', correction = '{$e_correcion}'
            WHERE id = $doc_id;";

    $db->query($sql2);

    $session->msg('s', 'Se agregó el concepto');
            redirect('¤-omit_change_2?select='.$select_type.'&id='.$doc_id, false);

} else {
    $session->msg('d', 'Lo siento, el registro falló.');
            redirect('¤-omit_change_2?select='.$select_type.'&id='.$doc_id, false);
}
}

?>
<?php include_once('layouts/header.php'); ?>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("form");

    form.addEventListener("submit", function () {

        let comparisons = [];
        console.log("Sumbited");

        document.querySelectorAll("tbody tr").forEach(row => {

            let cols = row.querySelectorAll("td");
            console.log("cols");



            if (cols.length >= 5) {
            console.log("cols");

                let num = cols[0].innerText.trim();
                let label = cols[1].innerText.trim();
                let quedI = cols[2].innerText.trim();
                let oldVal = cols[3].innerText.trim();
                let debeD = cols[4].innerText.trim();
                let newVal = cols[5].innerText.trim();

                if (newVal !== "" && newVal !== 'Ella Padres' && newVal !== 'Otros Datos' && newVal !== 'Testigos') {

                    comparisons.push({
                        num: num,
                        label: label,
                        queda: quedI,
                        old: oldVal,
                        debe: debeD,
                        new: newVal
                    });

                }

            }

        });

        document.getElementById("comparisons_json").value = JSON.stringify(comparisons);
        console.log("JSON enviado:", comparisons);

    });

});

</script>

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
                    <span> ERROES Y CORRECIONES </span>
                    <table class="table">
                        <td class="text-center" style="width: 50%;"></td>

                        <td class="text-center" style="width: 5%;">
                            <a class="btn btn-danger" href='¤-add_judge?select=3&id=<?php echo $doc_id ?>'><span
                                    class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                        </td>

                    </table>

                </strong>
            </div>
    <?php if($acto === '1'): ?>
            <table class="table">
                <tr>
                    <td class="text-left" style="width: 5%;">
                        <a id="button1" href="¤-omit_change_2?select=1&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '1'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M6 17h7v-2H6zm10 0h2V7h-2zM6 13h7v-2H6zm0-4h7V7H6zM2 21V3h20v18zm2-2h16V5H4zm0 0V5z" />
                            </svg>
                            <span >Encabezado</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button2" href="¤-omit_change_2?select=2&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '2'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="m12 6.85l-1.35-1.2q-.35-.3-.763-.475T9 5q-1.05 0-1.775.725T6.5 7.5t.725 1.775T9 10H5.25q-.35-.55-.55-1.175T4.5 7.5q0-1.875 1.313-3.188T9 3q.525 0 1.025.113t.975.362V1h2v2.475q.475-.225.975-.35T15 3q1.875 0 3.188 1.313T19.5 7.5q0 .7-.2 1.325T18.75 10H15q1.05 0 1.775-.725T17.5 7.5t-.725-1.775T15 5q-.475 0-.888.163t-.762.487zM3 22v-6h3.25l.5-4H3v-2h18v2h-3.75l.5 4H21v6zm2-2h14v-2H5zm3.25-4h7.475l-.5-4H8.75zM12 12" />
                            </svg>
                            <span >Registrado</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button3" href="¤-omit_change_2?select=3&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '3'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h8.925l-2 2H5v14h14v-6.95l2-2V19q0 .825-.587 1.413T19 21zm4-6v-4.25l9.175-9.175q.3-.3.675-.45t.75-.15q.4 0 .763.15t.662.45L22.425 3q.275.3.425.663T23 4.4t-.137.738t-.438.662L13.25 15zM21.025 4.4l-1.4-1.4zM11 13h1.4l5.8-5.8l-.7-.7l-.725-.7L11 11.575zm6.5-6.5l-.725-.7zl.7.7z" />
                            </svg>
                            <span >Padres</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button4" href="¤-omit_change_2?select=4&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '4'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M7.4 17.25h1.875l2.675-4.1l2.7 4.1h1.95l-3.625-5.45L16.3 6.75h-1.875l-2.45 3.8l-2.45-3.8H7.6l3.375 5.075zM12 22q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22m0-2q3.325 0 5.663-2.337T20 12t-2.337-5.663T12 4T6.337 6.338T4 12t2.338 5.663T12 20m0-8" />
                            </svg>
                            <span >Abuelos Paternos</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button5" href="¤-omit_change_2?select=5&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '5'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="m10.6 16.2l7.05-7.05l-1.4-1.4l-5.65 5.65l-2.85-2.85l-1.4 1.4zM5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h14q.825 0 1.413.588T21 5v14q0 .825-.587 1.413T19 21zm0-2h14V5H5zM5 5v14z" />
                            </svg>
                            <span >Abuelos Maternos</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button6" href="¤-omit_change_2?select=6&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '6'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="m6.5 22l-1-1v-4H2v-2l1.5-2.65V10H2V8h9v2H9.5v2.35L11 15v2H7.5v4zm5.5-2v-2h8V6H2q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v12q0 .825-.587 1.413T20 20z" />
                            </svg>
                            <span >Testigos</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button7" href="¤-omit_change_2?select=7&id=<?php echo $doc_id ?>"
                            <?php if($select_type === '7'): ?>
                                class="btn btn-primary svg_helper active">
                            <?php else: ?>
                                class="btn btn-primary svg_helper">
                            <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M2 20V4h8l2 2h10v14zm10.2-6l-1.625 1.625l1.4 1.4L16 13l-4.025-4.025l-1.4 1.4L12.2 12H8v2z" />
                            </svg>
                            <span >Persona Distinta</span>
                        </a>
                    </td>
                </tr>
            </table>

            <form method="post" action="¤-omit_change_2?select=<?php echo $select_type ?>&id=<?php echo $doc_id ?>" enctype="multipart/form-data">
                
                <div class="modal-body">
                    <input type="hidden" name="comparisons_json" id="comparisons_json">

                    </tr>
                    </table>

        <?php if($select_type === '1'): ?>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;"> Encabezado del Acta </th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td contenteditable="true" data-campo="1">La Entidad De Registro </td>
                                <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="1"><?= $ENTIDAD ?? '' ?></td>
                                <td contenteditable="true" data-campo="1"> debe decir </td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td contenteditable="true" data-campo="2">El Municipo de Registro </td>
                                <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="2"><?= $MUNICIPIO_REGI ?? '' ?></td>
                                <td contenteditable="true" data-campo="2"> debe decir </td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td contenteditable="true" data-campo="3">La Oficialia </td>
                                <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="3"><?= $OFICIALIA ?? '' ?></td>
                                <td contenteditable="true" data-campo="3"> debe decir </td>
                                <td contenteditable="true" data-campo="3"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td contenteditable="true" data-campo="4">El Nombre del Oficial </td>
                                <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="4"><?= $NombreOficial ?? '' ?></td>
                                <td contenteditable="true" data-campo="4"> debe decir </td>
                                <td contenteditable="true" data-campo="4"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td contenteditable="true" data-campo="5"> Libro </td>
                                <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="5"><?= $LIBRO ?? '' ?></td>
                                <td contenteditable="true" data-campo="5"> debe decir </td>
                                <td contenteditable="true" data-campo="5"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td contenteditable="true" data-campo="6"> TOMO </td>
                                <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="6"><?= $TOMO ?? '' ?></td>
                                <td contenteditable="true" data-campo="6"> debe decir </td>
                                <td contenteditable="true" data-campo="6"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td contenteditable="true" data-campo="7"> ACTA </td>
                                <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="7"><?= $ACTA ?? '' ?></td>
                                <td contenteditable="true" data-campo="7"> debe decir </td>
                                <td contenteditable="true" data-campo="7"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td contenteditable="true" data-campo="8"> BIS </td>
                                <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="8"><?= $BIS ?? '' ?></td>
                                <td contenteditable="true" data-campo="8"> debe decir </td>
                                <td contenteditable="true" data-campo="8"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td contenteditable="true" data-campo="9"> FOJA </td>
                                <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="9"><?= $FOJA ?? '' ?></td>
                                <td contenteditable="true" data-campo="9"> debe decir </td>
                                <td contenteditable="true" data-campo="9"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td contenteditable="true" data-campo="10">La Fecha de Registro </td>
                                <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="10"><?= $FECHA_REGI ?? '' ?></td>
                                <td contenteditable="true" data-campo="10"> debe decir </td>
                                <td contenteditable="true" data-campo="10"><?= '' ?></td>
                            </tr>
                        </tbody>
                    </table>

        <?php elseif($select_type === '2'): ?>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;"> Informacion Personal </th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    
                    <table class="table table-bordered table-striped">
                    <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td contenteditable="true" data-campo="1">El Nombre del Registrado(a) </td>
                            <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="1"><?= $NOMBRE ?? '' ?></td>
                            <td contenteditable="true" data-campo="1"> debe decir </td>
                            <td contenteditable="true" data-campo="1"><?= '' ?></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td contenteditable="true" data-campo="2">El Apellido Paterno del Registrado(a) </td>
                            <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="2"><?= $PRIMER_APELLIDO ?? '' ?></td>
                            <td contenteditable="true" data-campo="2"> debe decir </td>
                            <td contenteditable="true" data-campo="2"><?= '' ?></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td contenteditable="true" data-campo="3">El Apellido Materno del Registrado(a) </td>
                            <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="3"><?= $SEGUNDO_APELLIDO ?? '' ?></td>
                            <td contenteditable="true" data-campo="3"> debe decir </td>
                            <td contenteditable="true" data-campo="3"><?= '' ?></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td contenteditable="true" data-campo="4">El CURP del Registrado(a) </td>
                            <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="4"><?= $CURP ?? '' ?></td>
                            <td contenteditable="true" data-campo="4"> debe decir </td>
                            <td contenteditable="true" data-campo="4"><?= '' ?></td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td contenteditable="true" data-campo="5">El Pais del Nacimiento </td>
                            <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="5"><?= '' ?></td>
                            <td contenteditable="true" data-campo="5"> debe decir </td>
                            <td contenteditable="true" data-campo="5"><?= '' ?></td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td contenteditable="true" data-campo="6">El Lugar de Nacimento </td>
                            <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="6"><?= $MUNICIPIO ?? '' ?></td>
                            <td contenteditable="true" data-campo="6"> debe decir </td>
                            <td contenteditable="true" data-campo="6"><?= '' ?></td>
                        </tr>
                        <tr>
                            <td>7</td>
                            <td contenteditable="true" data-campo="7">La Entidad de Nacimento </td>
                            <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="7"><?= $ENTIDAD_NACI ?? '' ?></td>
                            <td contenteditable="true" data-campo="7"> debe decir </td>
                            <td contenteditable="true" data-campo="7"><?= '' ?></td>
                        </tr>
                        <tr>
                            <td>8</td>
                            <td contenteditable="true" data-campo="8">La Fecha de Nacimiento </td>
                            <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="8"><?= $FECHA_NACI ?? '' ?></td>
                            <td contenteditable="true" data-campo="8"> debe decir </td>
                            <td contenteditable="true" data-campo="8"><?= '' ?></td>
                        </tr>
                        <tr>
                            <td>9</td>
                            <td contenteditable="true" data-campo="9">La Hora de Nacimiento </td>
                            <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="9"><?= $HORA_NACI ?? '' ?></td>
                            <td contenteditable="true" data-campo="9"> debe decir </td>
                            <td contenteditable="true" data-campo="9"><?= '' ?></td>
                        </tr>
                        <tr>
                            <td>10</td>
                            <td contenteditable="true" data-campo="10">El Minuto de Nacimiento </td>
                            <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="10"><?= $MINUTO_NACI ?? '' ?></td>
                            <td contenteditable="true" data-campo="10"> debe decir </td>
                            <td contenteditable="true" data-campo="10"><?= '' ?></td>
                        </tr>
                        <tr>
                            <td>11</td>
                            <td contenteditable="true" data-campo="11">El Sexo del Registrado(a) </td>
                            <td contenteditable="true" data-campo="11">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="11"><?= $SEXO ?? '' ?></td>
                            <td contenteditable="true" data-campo="11"> debe decir </td>
                            <td contenteditable="true" data-campo="11"><?= '' ?></td>
                        </tr>
                        <tr>
                            <td>12</td>
                            <td contenteditable="true" data-campo="12">Comparece </td>
                            <td contenteditable="true" data-campo="12">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="12"><?= $COMPARECE ?? '' ?></td>
                            <td contenteditable="true" data-campo="12"> debe decir </td>
                            <td contenteditable="true" data-campo="12"><?= '' ?></td>
                        </tr>
                        <tr>
                            <td>13</td>
                            <td contenteditable="true" data-campo="13">el Certificado De Nacimiento </td>
                            <td contenteditable="true" data-campo="13">quedó inscrito como</td>
                            <td contenteditable="true" data-campo="13"><?= $NACIMIENTO_CERTIFICADO ?? '' ?></td>
                            <td contenteditable="true" data-campo="13"> debe decir </td>
                            <td contenteditable="true" data-campo="13"><?= '' ?></td>
                        </tr>
                    </tbody>
                    </table>

            <?php elseif($select_type === '3'): ?>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Informacion De Los Padres</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td contenteditable="true" data-campo="1">El Nombre del padre </td>
                                <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="1"><?= $NOMBRE_PROGENITOR1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="1"> debe decir </td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td contenteditable="true" data-campo="2">El primer apellido del padre </td>
                                <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="2"><?= $PRIMER_APELLIDO_PROGENITOR1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="2"> debe decir </td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td contenteditable="true" data-campo="3">El segundo apellido del padre </td>
                                <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="3"><?= $SEGUNDO_APELLIDO_PROGENITOR1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="3"> debe decir </td>
                                <td contenteditable="true" data-campo="3"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td contenteditable="true" data-campo="4">La Edad del padre </td>
                                <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="4"><?= $EDAD_PROGENITOR1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="4"> debe decir </td>
                                <td contenteditable="true" data-campo="4"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td contenteditable="true" data-campo="5">La Nacionalidad del padre </td>
                                <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="5"><?= $NACIONALIDAD_PROGENITOR1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="5"> debe decir </td>
                                <td contenteditable="true" data-campo="5"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td contenteditable="true" data-campo="6">El CURP del Padre</td>
                                <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="6"><?= $CURP_PROGENITOR1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="6"> debe decir </td>
                                <td contenteditable="true" data-campo="6"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td contenteditable="true" data-campo="7">El Nombre de la madre </td>
                                <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="7"><?= $NOMBRE_PROGENITOR2 ?? '' ?></td>
                                <td contenteditable="true" data-campo="7"> debe decir </td>
                                <td contenteditable="true" data-campo="7"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td contenteditable="true" data-campo="8">El Primer apellido de la madre </td>
                                <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="8"><?= $PRIMER_APELLIDO_PROGENITOR2 ?? '' ?></td>
                                <td contenteditable="true" data-campo="8"> debe decir </td>
                                <td contenteditable="true" data-campo="8"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td contenteditable="true" data-campo="9">El segundo apellido de la madre </td>
                                <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="9"><?= $SEGUNDO_APELLIDO_PROGENITOR2 ?? '' ?></td>
                                <td contenteditable="true" data-campo="9"> debe decir </td>
                                <td contenteditable="true" data-campo="9"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td contenteditable="true" data-campo="10">La Edad de la madre </td>
                                <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="10"><?= $EDAD_PROGENITOR2 ?? '' ?></td>
                                <td contenteditable="true" data-campo="10"> debe decir </td>
                                <td contenteditable="true" data-campo="10"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>11</td>
                                <td contenteditable="true" data-campo="11">El Nacionalidad de la madre </td>
                                <td contenteditable="true" data-campo="11">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="11"><?= $NACIONALIDAD_PROGENITOR2 ?? '' ?></td>
                                <td contenteditable="true" data-campo="11"> debe decir </td>
                                <td contenteditable="true" data-campo="11"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>12</td>
                                <td contenteditable="true" data-campo="12">El CURP de la Madre </td>
                                <td contenteditable="true" data-campo="12">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="12"><?= $CURP_PROGENITOR2 ?? '' ?></td>
                                <td contenteditable="true" data-campo="12"> debe decir </td>
                                <td contenteditable="true" data-campo="12"><?= '' ?></td>
                            </tr>


                        </tbody>
                    </table>

            <?php elseif($select_type === '4'): ?>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Informacion De Abuelos Paternos</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td contenteditable="true" data-campo="1">El Nombre del abuelo paterno</td>
                                <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="1"><?= $NOMBRE_PADRE_PROGENITOR1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="1"> debe decir </td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td contenteditable="true" data-campo="2">El primer apellido del abuelo paterno</td>
                                <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="2"><?= $PRIMER_APELLIDO_PADRE_PROGENITOR1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="2"> debe decir </td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td contenteditable="true" data-campo="3">El segundo apellido del abuelo paterno</td>
                                <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="3"><?= $SEGUNDO_APELLIDO_PADRE_PROGENITOR1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="3"> debe decir </td>
                                <td contenteditable="true" data-campo="3"><?= '' ?></td>
                            </tr>

                            <tr>
                                <td>4</td>
                                <td contenteditable="true" data-campo="4">El Nombre de la Abuela paterna</td>
                                <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="4"><?= $NOMBRE_MADRE_PROGENITOR1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="4"> debe decir </td>
                                <td contenteditable="true" data-campo="4"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td contenteditable="true" data-campo="5">El primer apellido de la abuela paterna</td>
                                <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="5"><?= $PRIMER_APELLIDO_MADRE_PROGENITOR1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="5"> debe decir </td>
                                <td contenteditable="true" data-campo="5"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td contenteditable="true" data-campo="6">El segundo apellido de la abuela paterna</td>
                                <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="6"><?= $SEGUNDO_APELLIDO_MADRE_PROGENITOR1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="6"> debe decir </td>
                                <td contenteditable="true" data-campo="6"><?= '' ?></td>
                            </tr>

                            
                        </tbody>
                    </table>
            <?php elseif($select_type === '5'): ?>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Informacion De Abuelos Maternos</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td contenteditable="true" data-campo="1">El Nombre del abuelo materno</td>
                                <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="1"><?= $NOMBRE_PADRE_PROGENITOR2 ?? '' ?></td>
                                <td contenteditable="true" data-campo="1"> debe decir </td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td contenteditable="true" data-campo="2">El primer apellido del abuelo materno</td>
                                <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="2"><?= $PRIMER_APELLIDO_PADRE_PROGENITOR2 ?? '' ?></td>
                                <td contenteditable="true" data-campo="2"> debe decir </td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td contenteditable="true" data-campo="3">El segundo apellido abuelo materno</td>
                                <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="3"><?= $SEGUNDO_APELLIDO_PADRE_PROGENITOR2 ?? '' ?></td>
                                <td contenteditable="true" data-campo="3"> debe decir </td>
                                <td contenteditable="true" data-campo="3"><?= '' ?></td>
                            </tr>

                            <tr>
                                <td>4</td>
                                <td contenteditable="true" data-campo="4">El Nombre de la Abuela materna</td>
                                <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="4"><?= $NOMBRE_MADRE_PROGENITOR2 ?? '' ?></td>
                                <td contenteditable="true" data-campo="4"> debe decir </td>
                                <td contenteditable="true" data-campo="4"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td contenteditable="true" data-campo="5">El primer apellido de la abuela materna</td>
                                <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="5"><?= $PRIMER_APELLIDO_MADRE_PROGENITOR2 ?? '' ?></td>
                                <td contenteditable="true" data-campo="5"> debe decir </td>
                                <td contenteditable="true" data-campo="5"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td contenteditable="true" data-campo="6">El Apellido Materno de la abuela materna</td>
                                <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="6"><?= $SEGUNDO_APELLIDO_MADRE_PROGENITOR2 ?? '' ?></td>
                                <td contenteditable="true" data-campo="6"> debe decir </td>
                                <td contenteditable="true" data-campo="6"><?= '' ?></td>
                            </tr>

                        </tbody>
                    </table>
            <?php elseif($select_type === '6'): ?>
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Informacion De Los Testigos</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td contenteditable="true" data-campo="1">El Nombre del Primer Testigo </td>
                                <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                                <td contenteditable="true" data-campo="1"> debe decir </td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td contenteditable="true" data-campo="2">La Edad Del Primer Testigo </td>
                                <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                <td contenteditable="true" data-campo="2"> debe decir </td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td contenteditable="true" data-campo="3">La Nacionalidad del Primer Testigo </td>
                                <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="3"><?=  '' ?></td>
                                <td contenteditable="true" data-campo="3"> debe decir </td>
                                <td contenteditable="true" data-campo="3"><?= '' ?></td>
                            </tr>

                            <tr>
                                <td>4</td>
                                <td contenteditable="true" data-campo="4">El Nombre del Segundo Testigo </td>
                                <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                <td contenteditable="true" data-campo="4"> debe decir </td>
                                <td contenteditable="true" data-campo="4"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td contenteditable="true" data-campo="5">La Edad Del Segundo Testigo </td>
                                <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                <td contenteditable="true" data-campo="5"> debe decir </td>
                                <td contenteditable="true" data-campo="5"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td contenteditable="true" data-campo="6">La Nacionalidad del Segundo Testigo </td>
                                <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="6"><?=  '' ?></td>
                                <td contenteditable="true" data-campo="6"> debe decir </td>
                                <td contenteditable="true" data-campo="6"><?= '' ?></td>
                            </tr>
                        </tbody>
                    </table>
            <?php elseif($select_type === '7'): ?>
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Persona Distinita a los Padres</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td contenteditable="true" data-campo="1">El Nombre de Persona distinita a los padres </td>
                                <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                                <td contenteditable="true" data-campo="1"> debe decir </td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td contenteditable="true" data-campo="2">La Edad de Persona distinita a los padres </td>
                                <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                <td contenteditable="true" data-campo="2"> debe decir </td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td contenteditable="true" data-campo="3">El Parentesco de Persona distinita a los padres </td>
                                <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="3"><?=  '' ?></td>
                                <td contenteditable="true" data-campo="3"> debe decir </td>
                                <td contenteditable="true" data-campo="3    "><?= '' ?></td>
                            </tr>

                        </tbody>
                    </table>
                        
        <?php endif ?>
    <?php endif ?>
    <?php if($acto === '2'): ?>
            <table class="table">
                <tr>
                    <td class="text-left" style="width: 5%;">
                        <a id="button1" href="¤-omit_change_2?select=1&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '1'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M6 17h7v-2H6zm10 0h2V7h-2zM6 13h7v-2H6zm0-4h7V7H6zM2 21V3h20v18zm2-2h16V5H4zm0 0V5z" />
                            </svg>
                            <span >Encabezado</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button1" href="¤-omit_change_2?select=2&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '2'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M6 17h7v-2H6zm10 0h2V7h-2zM6 13h7v-2H6zm0-4h7V7H6zM2 21V3h20v18zm2-2h16V5H4zm0 0V5z" />
                            </svg>
                            <span >El</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button2" href="¤-omit_change_2?select=3&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '3'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="m12 6.85l-1.35-1.2q-.35-.3-.763-.475T9 5q-1.05 0-1.775.725T6.5 7.5t.725 1.775T9 10H5.25q-.35-.55-.55-1.175T4.5 7.5q0-1.875 1.313-3.188T9 3q.525 0 1.025.113t.975.362V1h2v2.475q.475-.225.975-.35T15 3q1.875 0 3.188 1.313T19.5 7.5q0 .7-.2 1.325T18.75 10H15q1.05 0 1.775-.725T17.5 7.5t-.725-1.775T15 5q-.475 0-.888.163t-.762.487zM3 22v-6h3.25l.5-4H3v-2h18v2h-3.75l.5 4H21v6zm2-2h14v-2H5zm3.25-4h7.475l-.5-4H8.75zM12 12" />
                            </svg>
                            <span >Ella</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button3" href="¤-omit_change_2?select=4&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '4'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h8.925l-2 2H5v14h14v-6.95l2-2V19q0 .825-.587 1.413T19 21zm4-6v-4.25l9.175-9.175q.3-.3.675-.45t.75-.15q.4 0 .763.15t.662.45L22.425 3q.275.3.425.663T23 4.4t-.137.738t-.438.662L13.25 15zM21.025 4.4l-1.4-1.4zM11 13h1.4l5.8-5.8l-.7-.7l-.725-.7L11 11.575zm6.5-6.5l-.725-.7zl.7.7z" />
                            </svg>
                            <span >El Padres</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button4" href="¤-omit_change_2?select=5&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '5'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M7.4 17.25h1.875l2.675-4.1l2.7 4.1h1.95l-3.625-5.45L16.3 6.75h-1.875l-2.45 3.8l-2.45-3.8H7.6l3.375 5.075zM12 22q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22m0-2q3.325 0 5.663-2.337T20 12t-2.337-5.663T12 4T6.337 6.338T4 12t2.338 5.663T12 20m0-8" />
                            </svg>
                            <span >Ella Padres</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button6" href="¤-omit_change_2?select=6&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '6'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="m6.5 22l-1-1v-4H2v-2l1.5-2.65V10H2V8h9v2H9.5v2.35L11 15v2H7.5v4zm5.5-2v-2h8V6H2q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v12q0 .825-.587 1.413T20 20z" />
                            </svg>
                            <span >Testigos</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button7" href="¤-omit_change_2?select=7&id=<?php echo $doc_id ?>"
                        <?php if($select_type === '7'): ?>
                            class="btn btn-primary svg_helper active">
                        <?php else: ?>
                            class="btn btn-primary svg_helper">
                        <?php endif ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M2 20V4h8l2 2h10v14zm10.2-6l-1.625 1.625l1.4 1.4L16 13l-4.025-4.025l-1.4 1.4L12.2 12H8v2z" />
                            </svg>
                            <span >Otros Datos</span>
                        </a>
                    </td>
                </tr>
            </table>

            <form method="post" action="¤-omit_change_2?select=<?php echo $select_type ?>&id=<?php echo $doc_id ?>" enctype="multipart/form-data">
                
                <div class="modal-body">
                    <input type="hidden" name="comparisons_json" id="comparisons_json">

                    </tr>
                    </table>
        <?php if($select_type === '1'): ?>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;"> Encabezado del Acta </th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td contenteditable="true" data-campo="1"> Entidad De Registro </td>
                                <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="1"><?= $entidad_registro ?? '' ?></td>
                                <td contenteditable="true" data-campo="1"> debe decir </td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td contenteditable="true" data-campo="2"> Municipo de Registro </td>
                                <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="2"><?= $nombre_municipio_registro ?? '' ?></td>
                                <td contenteditable="true" data-campo="2"> debe decir </td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td contenteditable="true" data-campo="3"> Oficialia </td>
                                <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="3"><?= $nombre_oficialia ?? '' ?></td>
                                <td contenteditable="true" data-campo="3"> debe decir </td>
                                <td contenteditable="true" data-campo="3"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td contenteditable="true" data-campo="4"> Nombre del Oficial </td>
                                <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                <td contenteditable="true" data-campo="4"> debe decir </td>
                                <td contenteditable="true" data-campo="4"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td contenteditable="true" data-campo="5"> Libro </td>
                                <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="5"><?= $libro ?? '' ?></td>
                                <td contenteditable="true" data-campo="5"> debe decir </td>
                                <td contenteditable="true" data-campo="5"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td contenteditable="true" data-campo="6"> TOMO </td>
                                <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="6"><?= $tomo ?? '' ?></td>
                                <td contenteditable="true" data-campo="6"> debe decir </td>
                                <td contenteditable="true" data-campo="6"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td contenteditable="true" data-campo="7"> ACTA </td>
                                <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="7"><?= $acta ?? '' ?></td>
                                <td contenteditable="true" data-campo="7"> debe decir </td>
                                <td contenteditable="true" data-campo="7"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td contenteditable="true" data-campo="8"> BIS </td>
                                <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="8"><?= $bis ?? '' ?></td>
                                <td contenteditable="true" data-campo="8"> debe decir </td>
                                <td contenteditable="true" data-campo="8"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td contenteditable="true" data-campo="9"> FOJA </td>
                                <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="9"><?= $foja ?? '' ?></td>
                                <td contenteditable="true" data-campo="9"> debe decir </td>
                                <td contenteditable="true" data-campo="9"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td contenteditable="true" data-campo="10"> Fecha de Registro </td>
                                <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="10"><?= $fecha_registro ?? '' ?></td>
                                <td contenteditable="true" data-campo="10"> debe decir </td>
                                <td contenteditable="true" data-campo="10"><?= '' ?></td>
                            </tr>
                        </tbody>
                    </table>

        <?php elseif($select_type === '2'): ?>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;"> Informacion Personal Promovente 1</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td contenteditable="true" data-campo="1">Nombre del Contrayente </td>
                                <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="1"><?= $nombre_contrayente1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="1"> debe decir </td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td contenteditable="true" data-campo="2">Apellido Paterno del Contrayente </td>
                                <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="2"><?= $apellido_paterno_contrayente1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="2"> debe decir </td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td contenteditable="true" data-campo="3"> Apellido Materno del Contrayente </td>
                                <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="3"><?= $apellido_materno_contrayente1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="3"> debe decir </td>
                                <td contenteditable="true" data-campo="3"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td contenteditable="true" data-campo="4">El CURP del contrayente </td>
                                <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="4"><?= $curp_contrayente1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="4"> debe decir </td>
                                <td contenteditable="true" data-campo="4"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td contenteditable="true" data-campo="5">Pais del Nacimiento </td>
                                <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="5"><?= $pais_contrayente1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="5"> debe decir </td>
                                <td contenteditable="true" data-campo="5"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td contenteditable="true" data-campo="6">El Lugar de Nacimento del Contrayente</td>
                                <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="6"><?= $municipio_contrayente1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="6"> debe decir </td>
                                <td contenteditable="true" data-campo="6"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td contenteditable="true" data-campo="7">Entidad de Nacimento </td>
                                <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="7"><?= $entidad_contrayente1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="7"> debe decir </td>
                                <td contenteditable="true" data-campo="7"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td contenteditable="true" data-campo="8">Fecha de Nacimiento </td>
                                <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="8"><?=  '' ?></td>
                                <td contenteditable="true" data-campo="8"> debe decir </td>
                                <td contenteditable="true" data-campo="8"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td contenteditable="true" data-campo="9">Hora de Nacimiento </td>
                                <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="9"><?=  '' ?></td>
                                <td contenteditable="true" data-campo="9"> debe decir </td>
                                <td contenteditable="true" data-campo="9"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td contenteditable="true" data-campo="10">Minuto de Nacimiento </td>
                                <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="10"><?= '' ?></td>
                                <td contenteditable="true" data-campo="10"> debe decir </td>
                                <td contenteditable="true" data-campo="10"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>11</td>
                                <td contenteditable="true" data-campo="11">Sexo del Contrayente </td>
                                <td contenteditable="true" data-campo="11">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="11"><?= $sexo_contrayente1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="11"> debe decir </td>
                                <td contenteditable="true" data-campo="11"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>12</td>
                                <td contenteditable="true" data-campo="12">Comparece </td>
                                <td contenteditable="true" data-campo="12">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                <td contenteditable="true" data-campo="12"> debe decir </td>
                                <td contenteditable="true" data-campo="12"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>13</td>
                                <td contenteditable="true" data-campo="13">Certificado De Nacimiento </td>
                                <td contenteditable="true" data-campo="13">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="13"><?= '' ?></td>
                                <td contenteditable="true" data-campo="13"> debe decir </td>
                                <td contenteditable="true" data-campo="13"><?= '' ?></td>
                            </tr>
                        </tbody>
                    </table>

        <?php elseif($select_type === '3'): ?>

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%;"> Informacion Personal Promovente 2</th>
                                    <input type="hidden" name="modal-input" value="1">
                                </tr>
                            </thead>
                        </table>
                        
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>  
                                    <td contenteditable="true" data-campo="1">Nombre de la Contrayente </td>
                                    <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="1"><?= $nombre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="1"> debe decir </td>
                                    <td contenteditable="true" data-campo="1"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td contenteditable="true" data-campo="2">Apellido Paterno de la Contrayente </td>
                                    <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="2"><?= $apellido_paterno_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="2"> debe decir </td>
                                    <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td contenteditable="true" data-campo="2">Apellido Materno de la Contrayente </td>
                                    <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="2"><?= $apellido_materno_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="2"> debe decir </td>
                                    <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td contenteditable="true" data-campo="3">El CURP de la Contrayente </td>
                                    <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="3"><?= $curp_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="3"> debe decir </td>
                                    <td contenteditable="true" data-campo="3"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td contenteditable="true" data-campo="4">Pais del Nacimiento </td>
                                    <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="4"><?= $pais_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="4"> debe decir </td>
                                    <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td contenteditable="true" data-campo="5">El Lugar de Nacimento de la Contrayente</td>
                                    <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="5"><?= $municipio_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="5"> debe decir </td>
                                    <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td contenteditable="true" data-campo="6">Entidad de Nacimento </td>
                                    <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="6"><?= $entidad_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="6"> debe decir </td>
                                    <td contenteditable="true" data-campo="6"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td contenteditable="true" data-campo="7">Fecha de Nacimiento </td>
                                    <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="7"><?=  '' ?></td>
                                    <td contenteditable="true" data-campo="7"> debe decir </td>
                                    <td contenteditable="true" data-campo="7"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td contenteditable="true" data-campo="8">Hora de Nacimiento </td>
                                    <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="8"><?=  '' ?></td>
                                    <td contenteditable="true" data-campo="8"> debe decir </td>
                                    <td contenteditable="true" data-campo="8"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td contenteditable="true" data-campo="9">Minuto de Nacimiento </td>
                                    <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="9"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="9"> debe decir </td>
                                    <td contenteditable="true" data-campo="9"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td contenteditable="true" data-campo="10">Sexo de la Contrayente </td>
                                    <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="10"><?= $sexo_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="10"> debe decir </td>
                                    <td contenteditable="true" data-campo="10"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>11</td>
                                    <td contenteditable="true" data-campo="11">Comparece </td>
                                    <td contenteditable="true" data-campo="11">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="11"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="11"> debe decir </td>
                                    <td contenteditable="true" data-campo="11"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td contenteditable="true" data-campo="12">Certificado De Nacimiento </td>
                                    <td contenteditable="true" data-campo="12">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="12"> debe decir </td>
                                    <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                </tr>
                            </tbody>
                        </table>

        <?php elseif($select_type === '4'): ?>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%;">Informacion De Padres Promovente 1</th>
                                    <input type="hidden" name="modal-input" value="1">
                                </tr>
                            </thead>
                        </table>
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td contenteditable="true" data-campo="1">Nombre del padre del Contrayente</td>
                                    <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="1"><?= $nombre_padre_contrayente1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="1"> debe decir </td>
                                    <td contenteditable="true" data-campo="1"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td contenteditable="true" data-campo="2">Primer Apellido del padre del Contrayente</td>
                                    <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="2"><?= $apellido_paterno_padre_contrayente1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="2"> debe decir </td>
                                    <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td contenteditable="true" data-campo="3">Segundo Apellido del padre del Contrayente </td>
                                    <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="3"><?= $apellido_materno_padre_contrayente1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="3"> debe decir </td>
                                    <td contenteditable="true" data-campo="3"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td contenteditable="true" data-campo="4"> Domicilio del padre del Contrayente </td>
                                    <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="4"> debe decir </td>
                                    <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td contenteditable="true" data-campo="5">Nacionalidad del padre del Contrayente </td>
                                    <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="5"> debe decir </td>
                                    <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td contenteditable="true" data-campo="6">Ocupacion del padre del Contrayente </td>
                                    <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="6"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="6"> debe decir </td>
                                    <td contenteditable="true" data-campo="6"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td contenteditable="true" data-campo="7">Otra Infomacion del padre del Contrayente</td>
                                    <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="7"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="7"> debe decir </td>
                                    <td contenteditable="true" data-campo="7"><?= '' ?></td>
                                </tr>

                                
                                <tr>
                                    <td>8</td>
                                    <td contenteditable="true" data-campo="8">Nombre de la Madre del Contrayente </td>
                                    <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="8"><?= $nombre_madre_contrayente1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="8"> debe decir </td>
                                    <td contenteditable="true" data-campo="8"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td contenteditable="true" data-campo="9">Primer Apellido de la Madre del Contrayente </td>
                                    <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="9"><?= $apellido1_madre_contrayente1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="9"> debe decir </td>
                                    <td contenteditable="true" data-campo="9"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td contenteditable="true" data-campo="10">Segundo Apellido de la Madre del Contrayente </td>
                                    <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="10"><?= $apellido2_madre_contrayente1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="10"> debe decir </td>
                                    <td contenteditable="true" data-campo="10"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>11</td>
                                    <td contenteditable="true" data-campo="11"> Domicilio de la Madre del Contrayente </td>
                                    <td contenteditable="true" data-campo="11">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="11"><?='' ?></td>
                                    <td contenteditable="true" data-campo="11"> debe decir </td>
                                    <td contenteditable="true" data-campo="11"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td contenteditable="true" data-campo="12">Nacionalidad de la Madre del Contrayente </td>
                                    <td contenteditable="true" data-campo="12">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="12"> debe decir </td>
                                    <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td contenteditable="true" data-campo="13">Ocupacion de la Madre del Contrayente </td>
                                    <td contenteditable="true" data-campo="13">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="13"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="13"> debe decir </td>
                                    <td contenteditable="true" data-campo="13"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td contenteditable="true" data-campo="14">Otra Infomacion de la Madre del Contrayente </td>
                                    <td contenteditable="true" data-campo="14">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="14"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="14"> debe decir </td>
                                    <td contenteditable="true" data-campo="14"><?= '' ?></td>
                                </tr>
                            </tbody>
                        </table>
        <?php elseif($select_type === '5'): ?>

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%;">Informacion De Padres Promovente 2</th>
                                    <input type="hidden" name="modal-input" value="1">
                                </tr>
                            </thead>
                        </table>
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td contenteditable="true" data-campo="1">Nombre del Padre de la contrayente</td>
                                    <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="1"><?= $nombre_padre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="1"> debe decir </td>
                                    <td contenteditable="true" data-campo="1"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td contenteditable="true" data-campo="2">Primer Apellido del Padre de la contrayente</td>
                                    <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="2"><?= $apellido_paterno_padre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="2"> debe decir </td>
                                    <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td contenteditable="true" data-campo="3">Segundo Apellido del Padre de la contrayente </td>
                                    <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="3"><?= $apellido_materno_padre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="3"> debe decir </td>
                                    <td contenteditable="true" data-campo="3"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td contenteditable="true" data-campo="4"> Domicilio del Padre de la contrayente </td>
                                    <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="4"> debe decir </td>
                                    <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td contenteditable="true" data-campo="5">Nacionalidad del Padre de la contrayente </td>
                                    <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="5"> debe decir </td>
                                    <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td contenteditable="true" data-campo="6">Ocupacion del Padre de la contrayente </td>
                                    <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="6"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="6"> debe decir </td>
                                    <td contenteditable="true" data-campo="6"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td contenteditable="true" data-campo="7">Otra Infomacion del Padre de la contrayente</td>
                                    <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="7"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="7"> debe decir </td>
                                    <td contenteditable="true" data-campo="7"><?= '' ?></td>
                                </tr>

                                
                                <tr>
                                    <td>8</td>
                                    <td contenteditable="true" data-campo="8">Nombre de la Madre de la contrayente </td>
                                    <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="8"><?= $nombre_madre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="8"> debe decir </td>
                                    <td contenteditable="true" data-campo="8"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td contenteditable="true" data-campo="9">Primer Apellido de la Madre de la contrayente </td>
                                    <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="9"><?= $apellido_padre_madre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="9"> debe decir </td>
                                    <td contenteditable="true" data-campo="9"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td contenteditable="true" data-campo="10">Segundo Apellido de la Madre de la contrayente </td>
                                    <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="10"><?= $apellido_madre_madre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="10"> debe decir </td>
                                    <td contenteditable="true" data-campo="10"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>11</td>
                                    <td contenteditable="true" data-campo="11"> Domicilio de la Madre de la contrayente </td>
                                    <td contenteditable="true" data-campo="11">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="11"><?='' ?></td>
                                    <td contenteditable="true" data-campo="11"> debe decir </td>
                                    <td contenteditable="true" data-campo="11"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td contenteditable="true" data-campo="12">Nacionalidad de la Madre de la contrayente </td>
                                    <td contenteditable="true" data-campo="12">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="12"> debe decir </td>
                                    <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td contenteditable="true" data-campo="13">Ocupacion de la Madre de la contrayente </td>
                                    <td contenteditable="true" data-campo="13">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="13"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="13"> debe decir </td>
                                    <td contenteditable="true" data-campo="13"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td contenteditable="true" data-campo="14">Otra Infomacion de la Madre de la contrayente </td>
                                    <td contenteditable="true" data-campo="14">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="14"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="14"> debe decir </td>
                                    <td contenteditable="true" data-campo="14"><?= '' ?></td>
                                </tr>
                            </tbody>
                        </table>
        <?php elseif($select_type === '6'): ?>
                            <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%;">Informacion De Los Testigos</th>
                                    <input type="hidden" name="modal-input" value="1">
                                </tr>
                            </thead>
                        </table>
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td contenteditable="true" data-campo="1"> Nombre del primer testigo </td>
                                    <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="1"><?= $nombre_testigo1.' '.$apellido1_testigo1.' '.$apellido2_testigo1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="1"> debe decir </td>
                                    <td contenteditable="true" data-campo="1"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td contenteditable="true" data-campo="2"> Edad Del primer testigo </td>
                                    <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="2"><?= $edad_testigo1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="2"> debe decir </td>
                                    <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td contenteditable="true" data-campo="3"> CURP del primer testigo </td>
                                    <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="3"><?=  $curp_testigo1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="3"> debe decir </td>
                                    <td contenteditable="true" data-campo="3"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td contenteditable="true" data-campo="4"> Sexo del primer testigo </td>
                                    <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="4"><?=  $sexo_testigo1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="4"> debe decir </td>
                                    <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td contenteditable="true" data-campo="5"> Nacionalidad del primer testigo </td>
                                    <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="5"><?=  '' ?></td>
                                    <td contenteditable="true" data-campo="5"> debe decir </td>
                                    <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>6</td>
                                    <td contenteditable="true" data-campo="6"> Nombre del segundo testigo </td>
                                    <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="6"><?= $nombre_testigo2.' '.$apellido1_testigo2.' '.$apellido2_testigo2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="6"> debe decir </td>
                                    <td contenteditable="true" data-campo="6"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td contenteditable="true" data-campo="7"> Edad Del segundo testigo </td>
                                    <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="7"><?= $edad_testigo2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="7"> debe decir </td>
                                    <td contenteditable="true" data-campo="7"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td contenteditable="true" data-campo="8"> CURP del segundo testigo </td>
                                    <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="8"><?=  $curp_testigo2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="8"> debe decir </td>
                                    <td contenteditable="true" data-campo="8"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td contenteditable="true" data-campo="9"> Sexo del segundo testigo </td>
                                    <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="9"><?=  $sexo_testigo2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="9"> debe decir </td>
                                    <td contenteditable="true" data-campo="9"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td contenteditable="true" data-campo="10"> Nacionalidad del segundo testigo </td>
                                    <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="10"><?=  '' ?></td>
                                    <td contenteditable="true" data-campo="10"> debe decir </td>
                                    <td contenteditable="true" data-campo="10"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>11</td>
                                    <td contenteditable="true" data-campo="11"> Nombre del tercer testigo </td>
                                    <td contenteditable="true" data-campo="11">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="11"><?= $nombre_testigo3.' '.$apellido1_testigo3.' '.$apellido2_testigo3 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="11"> debe decir </td>
                                    <td contenteditable="true" data-campo="11"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td contenteditable="true" data-campo="12"> Edad Del tercer testigo </td>
                                    <td contenteditable="true" data-campo="12">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="12"><?= $edad_testigo3 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="12"> debe decir </td>
                                    <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td contenteditable="true" data-campo="13"> CURP del tercer testigo </td>
                                    <td contenteditable="true" data-campo="13">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="13"><?=  $curp_testigo3 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="13"> debe decir </td>
                                    <td contenteditable="true" data-campo="13"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td contenteditable="true" data-campo="14"> Sexo del tercer testigo </td>
                                    <td contenteditable="true" data-campo="14">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="14"><?=  $sexo_testigo3 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="14"> debe decir </td>
                                    <td contenteditable="true" data-campo="14"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>15</td>
                                    <td contenteditable="true" data-campo="15"> Nacionalidad del tercer testigo </td>
                                    <td contenteditable="true" data-campo="15">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="15"><?=  '' ?></td>
                                    <td contenteditable="true" data-campo="15"> debe decir </td>
                                    <td contenteditable="true" data-campo="15"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>16</td>
                                    <td contenteditable="true" data-campo="16"> Nombre del cuarto testigo </td>
                                    <td contenteditable="true" data-campo="16">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="16"><?= $$nombre_testigo4.' '.$apellido1_testigo4.' '.$apellido2_testigo4 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="16"> debe decir </td>
                                    <td contenteditable="true" data-campo="16"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>17</td>
                                    <td contenteditable="true" data-campo="17"> Edad Del cuarto testigo </td>
                                    <td contenteditable="true" data-campo="17">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="17"><?= $edad_testigo4 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="17"> debe decir </td>
                                    <td contenteditable="true" data-campo="17"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>18</td>
                                    <td contenteditable="true" data-campo="18"> CURP del cuarto testigo </td>
                                    <td contenteditable="true" data-campo="18">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="18"><?=  $curp_testigo4 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="18"> debe decir </td>
                                    <td contenteditable="true" data-campo="18"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>19</td>
                                    <td contenteditable="true" data-campo="19"> Sexo del cuarto testigo </td>
                                    <td contenteditable="true" data-campo="19">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="19"><?=  $sexo_testigo4 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="19"> debe decir </td>
                                    <td contenteditable="true" data-campo="19"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>20</td>
                                    <td contenteditable="true" data-campo="20"> Nacionalidad del cuarto testigo </td>
                                    <td contenteditable="true" data-campo="20">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="20"><?=  '' ?></td>
                                    <td contenteditable="true" data-campo="20"> debe decir </td>
                                    <td contenteditable="true" data-campo="20"><?= '' ?></td>
                                </tr>
                            </tbody>
                        </table>
        <?php elseif($select_type === '7'): ?>
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Persona Distinita a los Padres</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td contenteditable="true" data-campo="1"> Nombre de Persona distinita a los padres </td>
                                <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                                <td contenteditable="true" data-campo="1"> debe decir </td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td contenteditable="true" data-campo="2"> Edad de Persona distinita a los padres </td>
                                <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                <td contenteditable="true" data-campo="2"> debe decir </td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td contenteditable="true" data-campo="3"> Parentesco de Persona distinita a los padres </td>
                                <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="3"><?=  '' ?></td>
                                <td contenteditable="true" data-campo="3"> debe decir </td>
                                <td contenteditable="true" data-campo="3"><?= '' ?></td>
                            </tr>

                        </tbody>
                    </table>
        <?php endif ?>
    <?php endif ?>
    <?php if($acto === '3'): ?>
            <table class="table">
                <tr>
                    <td class="text-left" style="width: 5%;">
                        <a id="button1" href="¤-omit_change_2?select=1&id=<?php echo $doc_id ?>"
                            class="btn btn-primary svg_helper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M6 17h7v-2H6zm10 0h2V7h-2zM6 13h7v-2H6zm0-4h7V7H6zM2 21V3h20v18zm2-2h16V5H4zm0 0V5z" />
                            </svg>
                            <span >Encabezado</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button1" href="¤-omit_change_2?select=2&id=<?php echo $doc_id ?>"
                            class="btn btn-primary svg_helper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M6 17h7v-2H6zm10 0h2V7h-2zM6 13h7v-2H6zm0-4h7V7H6zM2 21V3h20v18zm2-2h16V5H4zm0 0V5z" />
                            </svg>
                            <span >El</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button2" href="¤-omit_change_2?select=3&id=<?php echo $doc_id ?>"
                            class="btn btn-primary svg_helper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="m12 6.85l-1.35-1.2q-.35-.3-.763-.475T9 5q-1.05 0-1.775.725T6.5 7.5t.725 1.775T9 10H5.25q-.35-.55-.55-1.175T4.5 7.5q0-1.875 1.313-3.188T9 3q.525 0 1.025.113t.975.362V1h2v2.475q.475-.225.975-.35T15 3q1.875 0 3.188 1.313T19.5 7.5q0 .7-.2 1.325T18.75 10H15q1.05 0 1.775-.725T17.5 7.5t-.725-1.775T15 5q-.475 0-.888.163t-.762.487zM3 22v-6h3.25l.5-4H3v-2h18v2h-3.75l.5 4H21v6zm2-2h14v-2H5zm3.25-4h7.475l-.5-4H8.75zM12 12" />
                            </svg>
                            <span >Ella</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button6" href="¤-omit_change_2?select=6&id=<?php echo $doc_id ?>"
                            class="btn btn-primary svg_helper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="m6.5 22l-1-1v-4H2v-2l1.5-2.65V10H2V8h9v2H9.5v2.35L11 15v2H7.5v4zm5.5-2v-2h8V6H2q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v12q0 .825-.587 1.413T20 20z" />
                            </svg>
                            <span >Testigos</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button7" href="¤-omit_change_2?select=7&id=<?php echo $doc_id ?>"
                            class="btn btn-primary svg_helper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M2 20V4h8l2 2h10v14zm10.2-6l-1.625 1.625l1.4 1.4L16 13l-4.025-4.025l-1.4 1.4L12.2 12H8v2z" />
                            </svg>
                            <span >Otros Datos</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;" hidden>
                        <a id="button7" href="¤-omit_change_2?select=7&id=<?php echo $doc_id ?>"
                            class="btn btn-primary svg_helper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M2 20V4h8l2 2h10v14zm10.2-6l-1.625 1.625l1.4 1.4L16 13l-4.025-4.025l-1.4 1.4L12.2 12H8v2z" />
                            </svg>
                            <span >Otros Datos</span>
                        </a>
                    </td>
                </tr>
            </table>

            <form method="post" action="¤-omit_change_2?select=<?php echo $select_type ?>&id=<?php echo $doc_id ?>" enctype="multipart/form-data">
                
                <div class="modal-body">
                    <input type="hidden" name="comparisons_json" id="comparisons_json">

                    </tr>
                    </table>
        <?php if($select_type === '1'): ?>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;"> Encabezado del Acta </th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td contenteditable="true" data-campo="1"> Entidad De Registro </td>
                                <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="1"><?= $entidad_registro ?? '' ?></td>
                                <td contenteditable="true" data-campo="1"> debe decir </td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td contenteditable="true" data-campo="2"> Municipo de Registro </td>
                                <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="2"><?= $nombre_municipio_registro ?? '' ?></td>
                                <td contenteditable="true" data-campo="2"> debe decir </td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td contenteditable="true" data-campo="3"> Oficialia </td>
                                <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="3"><?= $nombre_oficialia ?? '' ?></td>
                                <td contenteditable="true" data-campo="3"> debe decir </td>
                                <td contenteditable="true" data-campo="3"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td contenteditable="true" data-campo="4"> Nombre del Oficial </td>
                                <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                <td contenteditable="true" data-campo="4"> debe decir </td>
                                <td contenteditable="true" data-campo="4"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td contenteditable="true" data-campo="5"> Libro </td>
                                <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="5"><?= $libro ?? '' ?></td>
                                <td contenteditable="true" data-campo="5"> debe decir </td>
                                <td contenteditable="true" data-campo="5"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td contenteditable="true" data-campo="6"> TOMO </td>
                                <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="6"><?= $tomo ?? '' ?></td>
                                <td contenteditable="true" data-campo="6"> debe decir </td>
                                <td contenteditable="true" data-campo="6"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td contenteditable="true" data-campo="7"> ACTA </td>
                                <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="7"><?= $acta ?? '' ?></td>
                                <td contenteditable="true" data-campo="7"> debe decir </td>
                                <td contenteditable="true" data-campo="7"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td contenteditable="true" data-campo="8"> BIS </td>
                                <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="8"><?= $bis ?? '' ?></td>
                                <td contenteditable="true" data-campo="8"> debe decir </td>
                                <td contenteditable="true" data-campo="8"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td contenteditable="true" data-campo="9"> FOJA </td>
                                <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="9"><?= $foja ?? '' ?></td>
                                <td contenteditable="true" data-campo="9"> debe decir </td>
                                <td contenteditable="true" data-campo="9"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td contenteditable="true" data-campo="10"> Fecha de Registro </td>
                                <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="10"><?= $fecha_registro ?? '' ?></td>
                                <td contenteditable="true" data-campo="10"> debe decir </td>
                                <td contenteditable="true" data-campo="10"><?= '' ?></td>
                            </tr>
                        </tbody>
                    </table>

        <?php elseif($select_type === '2'): ?>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;"> Informacion Personal Promovente 1</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td contenteditable="true" data-campo="1">Nombre del Contrayente </td>
                                <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="1"><?= $nombre_divorciado1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="1"> debe decir </td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td contenteditable="true" data-campo="2">Apellido Paterno del Contrayente </td>
                                <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="2"><?= $apellido_paterno_divorciado1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="2"> debe decir </td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td contenteditable="true" data-campo="3"> Apellido Materno del Contrayente </td>
                                <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="3"><?= $apellido_materno_divorciado1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="3"> debe decir </td>
                                <td contenteditable="true" data-campo="3"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td contenteditable="true" data-campo="4">El CURP del Contrayente </td>
                                <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="4"><?= $curp_divorciado1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="4"> debe decir </td>
                                <td contenteditable="true" data-campo="4"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td contenteditable="true" data-campo="5">Pais del divorcio </td>
                                <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="5"><?= $pais_divorciado1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="5"> debe decir </td>
                                <td contenteditable="true" data-campo="5"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td contenteditable="true" data-campo="6">El Lugar de divorcio </td>
                                <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="6"><?= $nacionalidad_divorciado1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="6"> debe decir </td>
                                <td contenteditable="true" data-campo="6"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td contenteditable="true" data-campo="7">Entidad de divorcio </td>
                                <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="7"><?= $entidad_divorciado1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="7"> debe decir </td>
                                <td contenteditable="true" data-campo="7"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td contenteditable="true" data-campo="8">Fecha de divorcio </td>
                                <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="8"><?=  '' ?></td>
                                <td contenteditable="true" data-campo="8"> debe decir </td>
                                <td contenteditable="true" data-campo="8"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td contenteditable="true" data-campo="9">Hora de divorcio </td>
                                <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="9"><?=  '' ?></td>
                                <td contenteditable="true" data-campo="9"> debe decir </td>
                                <td contenteditable="true" data-campo="9"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td contenteditable="true" data-campo="10">Minuto de divorcio </td>
                                <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="10"><?= '' ?></td>
                                <td contenteditable="true" data-campo="10"> debe decir </td>
                                <td contenteditable="true" data-campo="10"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>11</td>
                                <td contenteditable="true" data-campo="11">Sexo del Contrayente </td>
                                <td contenteditable="true" data-campo="11">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="11"><?= $sexo_divorciado1 ?? '' ?></td>
                                <td contenteditable="true" data-campo="11"> debe decir </td>
                                <td contenteditable="true" data-campo="11"><?= '' ?></td>
                            </tr>
                        </tbody>
                    </table>

        <?php elseif($select_type === '3'): ?>

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%;"> Informacion Personal Promovente 2</th>
                                    <input type="hidden" name="modal-input" value="1">
                                </tr>
                            </thead>
                        </table>
                        
                        <table class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td contenteditable="true" data-campo="1">Nombre del Contrayente </td>
                                    <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="1"><?= $nombre_divorciado2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="1"> debe decir </td>
                                    <td contenteditable="true" data-campo="1"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td contenteditable="true" data-campo="2">Apellido Paterno del Contrayente </td>
                                    <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="2"><?= $apellido_paterno_divorciado2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="2"> debe decir </td>
                                    <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td contenteditable="true" data-campo="3">Apellido Materno del Contrayente </td>
                                    <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="3"><?= $apellido_materno_divorciado2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="3"> debe decir </td>
                                    <td contenteditable="true" data-campo="3"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td contenteditable="true" data-campo="4">El CURP del Contrayente </td>
                                    <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="4"><?= $curp_divorciado2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="4"> debe decir </td>
                                    <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td contenteditable="true" data-campo="5">Pais del divorcio </td>
                                    <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="5"><?= $pais_divorciado1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="5"> debe decir </td>
                                    <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td contenteditable="true" data-campo="6">El Lugar de divorcio </td>
                                    <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="6"><?= $municipio_divorciado2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="6"> debe decir </td>
                                    <td contenteditable="true" data-campo="6"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td contenteditable="true" data-campo="7">Entidad de divorcio </td>
                                    <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="7"><?= $entidad_divorciado2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="7"> debe decir </td>
                                    <td contenteditable="true" data-campo="7"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td contenteditable="true" data-campo="8">Fecha de divorcio </td>
                                    <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="8"><?=  '' ?></td>
                                    <td contenteditable="true" data-campo="8"> debe decir </td>
                                    <td contenteditable="true" data-campo="8"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td contenteditable="true" data-campo="9">Hora de divorcio </td>
                                    <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="9"><?=  '' ?></td>
                                    <td contenteditable="true" data-campo="9"> debe decir </td>
                                    <td contenteditable="true" data-campo="9"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td contenteditable="true" data-campo="10">Minuto de divorcio </td>
                                    <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="10"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="10"> debe decir </td>
                                    <td contenteditable="true" data-campo="10"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>11</td>
                                    <td contenteditable="true" data-campo="11">Sexo del Contrayente </td>
                                    <td contenteditable="true" data-campo="11">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="11"><?= $sexo_divorciado2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="11"> debe decir </td>
                                    <td contenteditable="true" data-campo="11"><?= '' ?></td>
                                </tr>
                            </tbody>
                        </table>

        <?php elseif($select_type === '4'): ?>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%;">Informacion De Padres Promovente 1</th>
                                    <input type="hidden" name="modal-input" value="1">
                                </tr>
                            </thead>
                        </table>
                        <table class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td contenteditable="true" data-campo="1">Nombre del abuelo paterno</td>
                                    <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="1"><?= $nombre_padre_contrayente1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="1"> debe decir </td>
                                    <td contenteditable="true" data-campo="1"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td contenteditable="true" data-campo="2">Primer Apellido del abuelo paterno</td>
                                    <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="2"><?= $apellido_paterno_padre_contrayente1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="2"> debe decir </td>
                                    <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td contenteditable="true" data-campo="3">Segundo Apellido del abuelo paterno </td>
                                    <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="3"><?= $apellido_materno_padre_contrayente1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="3"> debe decir </td>
                                    <td contenteditable="true" data-campo="3"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td contenteditable="true" data-campo="4"> Domicilio del abuelo paterno </td>
                                    <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="4"> debe decir </td>
                                    <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td contenteditable="true" data-campo="5">Nacionalidad del abuelo paterno </td>
                                    <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="5"> debe decir </td>
                                    <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td contenteditable="true" data-campo="6">Ocupacion del abuelo paterno </td>
                                    <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="6"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="6"> debe decir </td>
                                    <td contenteditable="true" data-campo="6"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td contenteditable="true" data-campo="7">Otra Infomacion del abuelo paterno</td>
                                    <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="7"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="7"> debe decir </td>
                                    <td contenteditable="true" data-campo="7"><?= '' ?></td>
                                </tr>

                                
                                <tr>
                                    <td>8</td>
                                    <td contenteditable="true" data-campo="8">Nombre de la abuela paterna </td>
                                    <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="8"><?= $nombre_madre_contrayente1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="8"> debe decir </td>
                                    <td contenteditable="true" data-campo="8"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td contenteditable="true" data-campo="9">Primer Apellido de la abuela paterna </td>
                                    <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="9"><?= $apellido1_madre_contrayente1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="9"> debe decir </td>
                                    <td contenteditable="true" data-campo="9"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td contenteditable="true" data-campo="10">Segundo Apellido de la abuela paterna </td>
                                    <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="10"><?= $apellido2_madre_contrayente1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="10"> debe decir </td>
                                    <td contenteditable="true" data-campo="10"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>11</td>
                                    <td contenteditable="true" data-campo="11"> Domicilio de la abuela paterna </td>
                                    <td contenteditable="true" data-campo="11">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="11"><?='' ?></td>
                                    <td contenteditable="true" data-campo="11"> debe decir </td>
                                    <td contenteditable="true" data-campo="11"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td contenteditable="true" data-campo="12">Nacionalidad de la abuela paterna </td>
                                    <td contenteditable="true" data-campo="12">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="12"> debe decir </td>
                                    <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td contenteditable="true" data-campo="13">Ocupacion de la abuela paterna </td>
                                    <td contenteditable="true" data-campo="13">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="13"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="13"> debe decir </td>
                                    <td contenteditable="true" data-campo="13"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td contenteditable="true" data-campo="14">Otra Infomacion de la abuela paterna </td>
                                    <td contenteditable="true" data-campo="14">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="14"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="14"> debe decir </td>
                                    <td contenteditable="true" data-campo="14"><?= '' ?></td>
                                </tr>
                            </tbody>
                        </table>
        <?php elseif($select_type === '5'): ?>

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%;">Informacion De Padres Promovente 2</th>
                                    <input type="hidden" name="modal-input" value="1">
                                </tr>
                            </thead>
                        </table>
                        <table class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td contenteditable="true" data-campo="1">Nombre del abuelo materno</td>
                                    <td contenteditable="true" data-campo="1"><?= $nombre_padre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="1"> debe decir </td>
                                    <td contenteditable="true" data-campo="1"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td contenteditable="true" data-campo="2">Primer Apellido del abuelo materno</td>
                                    <td contenteditable="true" data-campo="2"><?= $apellido_paterno_padre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="2"> debe decir </td>
                                    <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td contenteditable="true" data-campo="3">Segundo Apellido del abuelo materno </td>
                                    <td contenteditable="true" data-campo="3"><?= $apellido_materno_padre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="3"> debe decir </td>
                                    <td contenteditable="true" data-campo="3"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td contenteditable="true" data-campo="4"> Domicilio del abuelo materno </td>
                                    <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="4"> debe decir </td>
                                    <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td contenteditable="true" data-campo="5">Nacionalidad del abuelo materno </td>
                                    <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="5"> debe decir </td>
                                    <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td contenteditable="true" data-campo="6">Ocupacion del abuelo materno </td>
                                    <td contenteditable="true" data-campo="6"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="6"> debe decir </td>
                                    <td contenteditable="true" data-campo="6"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td contenteditable="true" data-campo="7">Otra Infomacion del abuelo materno</td>
                                    <td contenteditable="true" data-campo="7"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="7"> debe decir </td>
                                    <td contenteditable="true" data-campo="7"><?= '' ?></td>
                                </tr>

                                
                                <tr>
                                    <td>8</td>
                                    <td contenteditable="true" data-campo="8">Nombre de la abuela materna </td>
                                    <td contenteditable="true" data-campo="8"><?= $nombre_madre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="8"> debe decir </td>
                                    <td contenteditable="true" data-campo="8"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td contenteditable="true" data-campo="9">Primer Apellido de la abuela materna </td>
                                    <td contenteditable="true" data-campo="9"><?= $apellido_padre_madre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="9"> debe decir </td>
                                    <td contenteditable="true" data-campo="9"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td contenteditable="true" data-campo="10">Segundo Apellido de la abuela materna </td>
                                    <td contenteditable="true" data-campo="10"><?= $apellido_madre_madre_contrayente2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="10"> debe decir </td>
                                    <td contenteditable="true" data-campo="10"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>11</td>
                                    <td contenteditable="true" data-campo="11"> Domicilio de la abuela materna </td>
                                    <td contenteditable="true" data-campo="11"><?='' ?></td>
                                    <td contenteditable="true" data-campo="11">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="11"> debe decir </td>
                                    <td contenteditable="true" data-campo="11"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td contenteditable="true" data-campo="12">Nacionalidad de la abuela materna </td>
                                    <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="12">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="12"> debe decir </td>
                                    <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td contenteditable="true" data-campo="13">Ocupacion de la abuela materna </td>
                                    <td contenteditable="true" data-campo="13"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="13">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="13"> debe decir </td>
                                    <td contenteditable="true" data-campo="13"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td contenteditable="true" data-campo="14">Otra Infomacion de la abuela materna </td>
                                    <td contenteditable="true" data-campo="14"><?= '' ?></td>
                                    <td contenteditable="true" data-campo="14">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="14"> debe decir </td>
                                    <td contenteditable="true" data-campo="14"><?= '' ?></td>
                                </tr>
                            </tbody>
                        </table>
        <?php elseif($select_type === '6'): ?>
                            <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%;">Informacion De Los Testigos</th>
                                    <input type="hidden" name="modal-input" value="1">
                                </tr>
                            </thead>
                        </table>
                        <table class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td contenteditable="true" data-campo="1"> Nombre del primer testigo </td>
                                    <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="1"><?= $nombre_testigo1.' '.$apellido1_testigo1.' '.$apellido2_testigo1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="1"> debe decir </td>
                                    <td contenteditable="true" data-campo="1"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td contenteditable="true" data-campo="2"> Edad Del primer testigo </td>
                                    <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="2"><?= $edad_testigo1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="2"> debe decir </td>
                                    <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td contenteditable="true" data-campo="3"> CURP del primer testigo </td>
                                    <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="3"><?=  $curp_testigo1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="3"> debe decir </td>
                                    <td contenteditable="true" data-campo="3"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td contenteditable="true" data-campo="4"> Sexo del primer testigo </td>
                                    <td contenteditable="true" data-campo="4">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="4"><?=  $sexo_testigo1 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="4"> debe decir </td>
                                    <td contenteditable="true" data-campo="4"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td contenteditable="true" data-campo="5"> Nacionalidad del primer testigo </td>
                                    <td contenteditable="true" data-campo="5">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="5"><?=  '' ?></td>
                                    <td contenteditable="true" data-campo="5"> debe decir </td>
                                    <td contenteditable="true" data-campo="5"><?= '' ?></td>
                                </tr>


                                <tr>
                                    <td>6</td>
                                    <td contenteditable="true" data-campo="6"> Nombre del segundo testigo </td>
                                    <td contenteditable="true" data-campo="6">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="6"><?= $nombre_testigo2.' '.$apellido1_testigo2.' '.$apellido2_testigo2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="6"> debe decir </td>
                                    <td contenteditable="true" data-campo="6"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td contenteditable="true" data-campo="7"> Edad Del segundo testigo </td>
                                    <td contenteditable="true" data-campo="7">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="7"><?= $edad_testigo2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="7"> debe decir </td>
                                    <td contenteditable="true" data-campo="7"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td contenteditable="true" data-campo="8"> CURP del segundo testigo </td>
                                    <td contenteditable="true" data-campo="8">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="8"><?=  $curp_testigo2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="8"> debe decir </td>
                                    <td contenteditable="true" data-campo="8"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td contenteditable="true" data-campo="9"> Sexo del segundo testigo </td>
                                    <td contenteditable="true" data-campo="9">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="9"><?=  $sexo_testigo2 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="9"> debe decir </td>
                                    <td contenteditable="true" data-campo="9"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td contenteditable="true" data-campo="10"> Nacionalidad del segundo testigo </td>
                                    <td contenteditable="true" data-campo="10">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="10"><?=  '' ?></td>
                                    <td contenteditable="true" data-campo="10"> debe decir </td>
                                    <td contenteditable="true" data-campo="10"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>11</td>
                                    <td contenteditable="true" data-campo="11"> Nombre del tercer testigo </td>
                                    <td contenteditable="true" data-campo="11">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="11"><?= $nombre_testigo3.' '.$apellido1_testigo3.' '.$apellido2_testigo3 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="11"> debe decir </td>
                                    <td contenteditable="true" data-campo="11"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td contenteditable="true" data-campo="12"> Edad Del tercer testigo </td>
                                    <td contenteditable="true" data-campo="12">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="12"><?= $edad_testigo3 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="12"> debe decir </td>
                                    <td contenteditable="true" data-campo="12"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td contenteditable="true" data-campo="13"> CURP del tercer testigo </td>
                                    <td contenteditable="true" data-campo="13">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="13"><?=  $curp_testigo3 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="13"> debe decir </td>
                                    <td contenteditable="true" data-campo="13"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td contenteditable="true" data-campo="14"> Sexo del tercer testigo </td>
                                    <td contenteditable="true" data-campo="14">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="14"><?=  $sexo_testigo3 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="14"> debe decir </td>
                                    <td contenteditable="true" data-campo="14"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>15</td>
                                    <td contenteditable="true" data-campo="15"> Nacionalidad del tercer testigo </td>
                                    <td contenteditable="true" data-campo="15">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="15"><?=  '' ?></td>
                                    <td contenteditable="true" data-campo="15"> debe decir </td>
                                    <td contenteditable="true" data-campo="15"><?= '' ?></td>
                                </tr>

                                <tr>
                                    <td>16</td>
                                    <td contenteditable="true" data-campo="16"> Nombre del cuarto testigo </td>
                                    <td contenteditable="true" data-campo="16">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="16"><?= $$nombre_testigo4.' '.$apellido1_testigo4.' '.$apellido2_testigo4 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="16"> debe decir </td>
                                    <td contenteditable="true" data-campo="16"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>17</td>
                                    <td contenteditable="true" data-campo="17"> Edad Del cuarto testigo </td>
                                    <td contenteditable="true" data-campo="17">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="17"><?= $edad_testigo4 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="17"> debe decir </td>
                                    <td contenteditable="true" data-campo="17"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>18</td>
                                    <td contenteditable="true" data-campo="18"> CURP del cuarto testigo </td>
                                    <td contenteditable="true" data-campo="18">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="18"><?=  $curp_testigo4 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="18"> debe decir </td>
                                    <td contenteditable="true" data-campo="18"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>19</td>
                                    <td contenteditable="true" data-campo="19"> Sexo del cuarto testigo </td>
                                    <td contenteditable="true" data-campo="19">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="19"><?=  $sexo_testigo4 ?? '' ?></td>
                                    <td contenteditable="true" data-campo="19"> debe decir </td>
                                    <td contenteditable="true" data-campo="19"><?= '' ?></td>
                                </tr>
                                <tr>
                                    <td>20</td>
                                    <td contenteditable="true" data-campo="20"> Nacionalidad del cuarto testigo </td>
                                    <td contenteditable="true" data-campo="20">quedó inscrito como</td>
                                    <td contenteditable="true" data-campo="20"><?=  '' ?></td>
                                    <td contenteditable="true" data-campo="20"> debe decir </td>
                                    <td contenteditable="true" data-campo="20"><?= '' ?></td>
                                </tr>
                            </tbody>
                        </table>
        <?php elseif($select_type === '7'): ?>
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Persona Distinita a los Padres</th>
                                <input type="hidden" name="modal-input" value="1">
                            </tr>
                        </thead>
                    </table>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%;"> # </th>
                                <th style="width: 15%; background-color: #022061""> Tipo de Dato </th>
                                <th style="width: 20%;"> Quedo Inscrito </th>
                                <th style="width: 14%; background-color: #660000"> Error </th>
                                <th style="width: 20%;"> debe decir </th>
                                <th style="width: 25%;"> Correcion </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td contenteditable="true" data-campo="1"> Nombre de Persona distinita a los padres </td>
                                <td contenteditable="true" data-campo="1">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                                <td contenteditable="true" data-campo="1"> debe decir </td>
                                <td contenteditable="true" data-campo="1"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td contenteditable="true" data-campo="2"> Edad de Persona distinita a los padres </td>
                                <td contenteditable="true" data-campo="2">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                                <td contenteditable="true" data-campo="2"> debe decir </td>
                                <td contenteditable="true" data-campo="2"><?= '' ?></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td contenteditable="true" data-campo="3"> Parentesco de Persona distinita a los padres </td>
                                <td contenteditable="true" data-campo="3">quedó inscrito como</td>
                                <td contenteditable="true" data-campo="3"><?=  '' ?></td>
                                <td contenteditable="true" data-campo="3"> debe decir </td>
                                <td contenteditable="true" data-campo="3"><?= '' ?></td>
                            </tr>

                        </tbody>
                    </table>
        <?php endif ?>
    <?php endif ?>
    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <!-- <td class="text-center" style="width: 5%;">
        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-pencil"></span> Errores y Correciones</button>
      </td> -->
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="submit" class="btn btn-success"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Guardar</button>     
      </td>
      <!-- <td class="text-center" style="width: 5%;">
        <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-log-out"></span>Cerrar Documento</button>
      </td> -->

    </table>          
</div>
</form>

<?php include_once('layouts/footer.php'); ?>