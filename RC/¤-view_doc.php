<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  //$recent_doc = find_recent_product_added('4');
  $usermod      = $_SESSION["user_id"];

  $meses = ["","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

  $select_type = $_GET['select_type'];
  $doc_id = $_GET['id'];
  $doc_info = ¤_view_total_data($doc_id);

  $actos = ["","NACIMIENTO","MATRIMONIO","DIVORCIO"];
  $all_dep = ["Seleccionar Dependencia","Por sus Propios Derechos","Patria Potestad","Por Poder","Conyuge Superstite","Presunto Heredero","En representación de","Albecea"];
  $all_ocupacion = ["No Especifica","No trabja","Actividad Agropecuaria","Estudiante","Empleado","Jubilado","Ministro","Profecionista","Otra Actividad"];
  $all_estado_civil = ["No Especifica","Soltero(a)", "Casado(a)", "Divorciado(a)"];
  

  $dateArray='';
  if($doc_info[0]['acto'] === '1'){
    $date = $doc_info[0]['fech_reg'];
    $fechaArray = explode("-", $date);

    $dateArray = $fechaArray[0].' de '. $meses[(int)$fechaArray[1]].' del '. $fechaArray[2];
  }else{
    $date = $doc_info[0]['fech_reg'];
    $fechaArray = explode("-", $date);

    $dateArray = $fechaArray[2].' de '. $meses[(int)$fechaArray[1]].' del '. $fechaArray[0];
  }

  $output_types = '';
  // $all_names_types = ¤_view_type_docs($doc_id);
  for ($i = 0; $i < count($all_names_types)-1; $i++) {
  $output_types .=  $all_names_types[$i]['doc_type']. ", ";
  }   
  $output_types .=  $all_names_types[$i]['doc_type'];

  $Day            = date('d');
  $Month          = (int)date('m');
  $Year           = date('Y');

  $montday = $meses[$Month];


  $fecha_hoy = $Day.' de '.$montday.' de '.$Year;


  //Codigo de "debe decir"
  $decir = explode("\n", $doc_info[0]['debe_decir']);

  $debe = explode("\n", $doc_info[0]['wrong']);

  $count = substr_count($doc_info[0]['wrong'], "\n");

  $debe_decir = $doc_info[0]['wrong'];

  for ($i=0; $i < $count; $i++) { 
    $search = "\n";
    $replace = " el cual debe decir '{$decir[$i]}'. ";

    $debe_decir = preg_replace('/' . preg_quote($search, '/') . '/', $replace, $debe_decir, 1);
  }
    $search = ";";
    $replace = " el cual debe decir '{$decir[$i]}'";

    $debe_decir = preg_replace('/' . preg_quote($search, '/') . '/', $replace, $debe_decir, 1);


  
  //User id reg
  $uc = ¤_lookup_user_by_id($doc_info[0]['id_user_reg']);
  $uc_name = "{$uc[0][0]} {$uc[0][1]} {$uc[0][2]} {$uc[0][3]}";

  $idlog = $doc_info[0]['prom'];
  $id_decry = $doc_info[0]['id_binnacle_rc'];
  include_once('¤-a-data.php');

  
?>


<?php include_once('layouts/header.php'); ?>


<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span>Visor de Documentos</span></strong>
        <!-- <strong><span class="glyphicon glyphicon-link"></span><span>Visor de Documentos <?php print_r($debe_decir) ?></span></strong> -->

        <div class="pull-right">
        <a id="downloadBtn" data-toggle="modal" data-target="#loadingModal" class="btn btn-success"><span class="glyphicon-btn-xl glyphicon-download"></span>Descargar</a>
        <a class="btn btn-accept" href="¤-main_menu"><span class="glyphicon-btn-xl glyphicon-home"></span>Menu Prinicipal</a>
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>
      <div class="panel-body">


            <table class="table">
                <tr>
                    <td class="text-left" style="width: 5%;">
                        <a id="button1" href="¤-view_doc?select_type=1&id=<?php echo $doc_id ?>"
                            class="btn btn-primary svg_helper">
                              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M5.825 22q-.75 0-1.25-.55T4.2 20.175q.425-1.8 1.575-3.225t2.875-2.225q-.8-.725-1.225-1.687T7 11q0-1.35.663-2.5T9.5 6.675q-.25-.375-.375-.8T9 5q0-1.25.875-2.125T12 2t2.125.875T15 5q0 .45-.125.875t-.375.8q1.175.675 1.838 1.825T17 11q0 1.075-.437 2.038t-1.238 1.687q1.725.8 2.875 2.225t1.575 3.225q.175.725-.325 1.275t-1.275.55z"/>
                              </svg>
                            <span class="text">Documento 1</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button2" href="¤-view_doc?select_type=2&id=<?php echo $doc_id ?>"
                            class="btn btn-primary svg_helper">
                              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M7 22q-.825 0-1.412-.587T5 20v-2q0-.575.3-1.037t.8-.738L11 13.75V12l-3.475 1.725q-.3.15-.625.225t-.65.075q-.775 0-1.463-.4t-1.062-1.15q-.35-.675-.3-1.437T3.9 9.625L7 5l-.975-1.45q-.35-.5-.05-1.025t.9-.525H11q3.325 0 5.663 2.325T19 10v10q0 .825-.587 1.413T17 22z"/>
                              </svg>
                            <span class="text">Documento 2</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button3" href="¤-view_doc?select_type=3&id=<?php echo $doc_id ?>"
                            class="btn btn-primary svg_helper">
                              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M13 22v-8.875q0-.5.038-1.012t.412-.863q1.1-1.05 2.513-1.65T19 9q1.65 0 2.825 1.175T23 13v5q0 1.65-1.175 2.825T19 22zm-8 0q-1.65 0-2.825-1.175T1 18v-5q0-1.65 1.175-2.825T5 9t3.088.625t2.537 1.7q.35.35.363.825t.012.975V22zm7-12.125q-.575-.575-1.237-1.05T9.375 8q.35-.3.763-.513T11 7.15V6H8V4h3V1h2v3h3v2h-3v1.125q.475.125.875.35t.75.525q-.725.35-1.388.825T12 9.875"/>
                              </svg>
                            <span class="text">Documento 3</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button4" href="¤-view_doc?select_type=4&id=<?php echo $doc_id ?> "
                            class="btn btn-primary svg_helper">
                              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M3 22v-4q0-.825.588-1.412T5 16h1.3l.55-4H4v-2h16v2h-2.85l.55 4H19q.825 0 1.413.588T21 18v4zM6.45 8.5L5 2q.825.625 1.7 1.175t1.925.55q1 0 1.838-.513T12 2q.7.7 1.538 1.213t1.837.512q1.05 0 1.925-.55T19 2l-1.425 6.5z"/>
                              </svg>
                            <span class="text">Documento 4</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button4" href="¤-view_doc?select_type=5&id=<?php echo $doc_id ?> "
                            class="btn btn-primary svg_helper">
                              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M3 22v-4q0-.825.588-1.412T5 16h1.3l.55-4H4v-2h16v2h-2.85l.55 4H19q.825 0 1.413.588T21 18v4zM6.45 8.5L5 2q.825.625 1.7 1.175t1.925.55q1 0 1.838-.513T12 2q.7.7 1.538 1.213t1.837.512q1.05 0 1.925-.55T19 2l-1.425 6.5z"/>
                              </svg>
                            <span class="text">Documento 5</span>
                        </a>
                    </td>
                </tr>
            </table>


        <div class="pdfhtml-view-div">

        <?php
        if($select_type === '1'){
          include ('docs\na\¤-View_helper.php');
        }elseif($select_type === '2'){
          include ('docs\na\¤-View_helper_2.php');
        }elseif($select_type === '3'){
          include ('docs\na\¤-View_helper_3.php');
        }elseif($select_type === '4'){
          include ('docs\na\¤-View_helper_4.php');
        }elseif($select_type === '5'){
          include ('docs\na\¤-View_helper_5.php');
        }
        ?>
        </div>

      </div>
  </div></div></div></div>

<div id="loadingModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h3 class="modal-title" id="ModalbuttonLabel">
          <strong><span class="glyphicon glyphicon-alert"></span> <span>Espere un Momento</span></strong>
        </h3>
      </div>

      <div class="modal-body text-center">
        <h1>Generando Vista Previa</h1>
        <p><img src="libs/images/loader/preloader.gif" width="100" height="100" alt="Cargando"></p>
      </div>

      <div class="modal-footer"></div>

    </div>
  </div>
</div>
<script>
    document.getElementById("downloadBtn").addEventListener("click", function() {
        // Show the modal
        document.getElementById("loadingModal").style.display = "flex";

        // Embed PHP variable into JS correctly
        var selectType = "<?php echo $select_type; ?>";
        var doc_id = "<?php echo $doc_id; ?>";

        window.location.href = "¤-generate_helper.php?selectType=" + selectType + "&id=" + doc_id;

        // Hide modal after a few seconds (optional fallback)
        setTimeout(() => {
            $('#loadingModal').modal('hide');
        }, 10000); // hides after 10s if download dialog appears
    });

</script>



<?php include_once('layouts/footer.php'); ?>
