<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $all_photo    = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $all_tip      = find_all('tip_enc');
  $usermod      = $_SESSION["user_id"];
  $doc          = (int)$_GET['doc'];
  $sub          = $_GET['sub'];
  $docs_view    = docs_table_view_i('d_cont_doc',$doc);
  $user         = current_user();

  $doc_delete     = find_by_id('d_cont_doc',(int)$doc);

  $results_sub      = find_table_n_foreach('d_cont_doc',(int)$_GET['doc']);
  $id_pdf            = remove_junk(ucfirst($results_sub['pdf_id']));

  if($id_pdf != NULL){
    $pdf_result            = Δ_table_sql_pdf($id_pdf);
      $select_type1        = remove_junk(ucfirst($pdf_result[0]['select_type']));
      $useradd_t           = remove_junk(ucfirst($pdf_result[0]['useradd_t']));
      $userposition_t      = remove_junk(ucfirst($pdf_result[0]['userposition_t']));
      $data_id_int         = remove_junk(ucfirst($pdf_result[0]['data_id_int']));
      $date_ofi            = remove_junk(ucfirst($pdf_result[0]['date_ofi']));
      $data_4_t            = remove_junk(ucfirst($pdf_result[0]['data_4_t']));
      $data_9              = remove_junk(ucfirst($pdf_result[0]['data_9']));
      $data_11_f           = remove_junk(ucfirst($pdf_result[0]['data_11_f']));
      $data_12             = remove_junk(ucfirst($pdf_result[0]['data_12']));
      $data_20             = remove_junk(ucfirst($pdf_result[0]['data_20']));
      $data_us_applicant   = remove_junk(ucfirst($pdf_result[0]['data_us_applicant']));
      $data_depende        = remove_junk(ucfirst($pdf_result[0]['data_depende']));
      $data_us_sub         = remove_junk(ucfirst($pdf_result[0]['data_us_sub']));
      $data_us_par         = remove_junk(ucfirst($pdf_result[0]['data_us_par']));
      $date_mouth          = remove_junk(ucfirst($pdf_result[0]['date_mouth']));
      $date_year           = remove_junk(ucfirst($pdf_result[0]['date_year']));

      $sign                   = remove_junk(ucfirst($pdf_result[0]['sign']));
      $nombreImagen_1         = remove_junk(ucfirst($pdf_result[0]['foto1']));
      $nombreImagen_2         = remove_junk(ucfirst($pdf_result[0]['foto2']));
      $nombreImagen_3         = remove_junk(ucfirst($pdf_result[0]['foto3']));
      $nombreImagen_4         = remove_junk(ucfirst($pdf_result[0]['foto4']));
  }
  $prueba       = '2';

?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<?php if($prueba === '2'): //Prueba?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span>Visor de Documentos</span></strong>
        <div class="pull-right">
              <?php if($id_pdf != NULL): ?>
        <a id="downloadBtn" data-toggle="modal" data-target="#loadingModal" class="btn btn-success"><span class="glyphicon-btn-xl glyphicon-download"></span>Descargar</a>
        <?php endif ?>
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>
      <div class="panel-body">
        <?php if($id_pdf == NULL): ?>
        <div class="pdf-view-div">
            <embed src= "<?php echo remove_junk($docs_view['file_dir_i']);?>/<?php echo remove_junk($docs_view['file_name_i']);?>">
        </div>
        <?php else: ?>
        <div class="pdfhtml-view-div">
        <?php
          include ('libs\generate\Δ-sub_helperViewA.php');
        ?>
        </div>
        <?php endif ?>
      </div>
  </div></div></div></div>
<?php endif; //Prueba?>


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
        <p>
          <!-- <img src="libs/images/loader/preloader.gif" width="100" height="100" alt="Cargando"> -->
<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 24 24">
  <rect width="7.33" height="7.33" x="1" y="1" fill="currentColor">
    <animate id="SVGzjrPLenI" attributeName="x" begin="0;SVGXAURnSRI.end+0.2s" dur="0.6s" values="1;4;1"/>
    <animate attributeName="y" begin="0;SVGXAURnSRI.end+0.2s" dur="0.6s" values="1;4;1"/>
    <animate attributeName="width" begin="0;SVGXAURnSRI.end+0.2s" dur="0.6s" values="7.33;1.33;7.33"/>
    <animate attributeName="height" begin="0;SVGXAURnSRI.end+0.2s" dur="0.6s" values="7.33;1.33;7.33"/>
  </rect>
  <rect width="7.33" height="7.33" x="8.33" y="1" fill="currentColor">
    <animate attributeName="x" begin="SVGzjrPLenI.begin+0.1s" dur="0.6s" values="8.33;11.33;8.33"/>
    <animate attributeName="y" begin="SVGzjrPLenI.begin+0.1s" dur="0.6s" values="1;4;1"/>
    <animate attributeName="width" begin="SVGzjrPLenI.begin+0.1s" dur="0.6s" values="7.33;1.33;7.33"/>
    <animate attributeName="height" begin="SVGzjrPLenI.begin+0.1s" dur="0.6s" values="7.33;1.33;7.33"/>
  </rect>
  <rect width="7.33" height="7.33" x="1" y="8.33" fill="currentColor">
    <animate attributeName="x" begin="SVGzjrPLenI.begin+0.1s" dur="0.6s" values="1;4;1"/>
    <animate attributeName="y" begin="SVGzjrPLenI.begin+0.1s" dur="0.6s" values="8.33;11.33;8.33"/>
    <animate attributeName="width" begin="SVGzjrPLenI.begin+0.1s" dur="0.6s" values="7.33;1.33;7.33"/>
    <animate attributeName="height" begin="SVGzjrPLenI.begin+0.1s" dur="0.6s" values="7.33;1.33;7.33"/>
  </rect>
  <rect width="7.33" height="7.33" x="15.66" y="1" fill="currentColor">
    <animate attributeName="x" begin="SVGzjrPLenI.begin+0.2s" dur="0.6s" values="15.66;18.66;15.66"/>
    <animate attributeName="y" begin="SVGzjrPLenI.begin+0.2s" dur="0.6s" values="1;4;1"/>
    <animate attributeName="width" begin="SVGzjrPLenI.begin+0.2s" dur="0.6s" values="7.33;1.33;7.33"/>
    <animate attributeName="height" begin="SVGzjrPLenI.begin+0.2s" dur="0.6s" values="7.33;1.33;7.33"/>
  </rect>
  <rect width="7.33" height="7.33" x="8.33" y="8.33" fill="currentColor">
    <animate attributeName="x" begin="SVGzjrPLenI.begin+0.2s" dur="0.6s" values="8.33;11.33;8.33"/>
    <animate attributeName="y" begin="SVGzjrPLenI.begin+0.2s" dur="0.6s" values="8.33;11.33;8.33"/>
    <animate attributeName="width" begin="SVGzjrPLenI.begin+0.2s" dur="0.6s" values="7.33;1.33;7.33"/>
    <animate attributeName="height" begin="SVGzjrPLenI.begin+0.2s" dur="0.6s" values="7.33;1.33;7.33"/>
  </rect>
  <rect width="7.33" height="7.33" x="1" y="15.66" fill="currentColor">
    <animate attributeName="x" begin="SVGzjrPLenI.begin+0.2s" dur="0.6s" values="1;4;1"/>
    <animate attributeName="y" begin="SVGzjrPLenI.begin+0.2s" dur="0.6s" values="15.66;18.66;15.66"/>
    <animate attributeName="width" begin="SVGzjrPLenI.begin+0.2s" dur="0.6s" values="7.33;1.33;7.33"/>
    <animate attributeName="height" begin="SVGzjrPLenI.begin+0.2s" dur="0.6s" values="7.33;1.33;7.33"/></rect>
    <rect width="7.33" height="7.33" x="15.66" y="8.33" fill="currentColor">
      <animate attributeName="x" begin="SVGzjrPLenI.begin+0.3s" dur="0.6s" values="15.66;18.66;15.66"/>
      <animate attributeName="y" begin="SVGzjrPLenI.begin+0.3s" dur="0.6s" values="8.33;11.33;8.33"/>
      <animate attributeName="width" begin="SVGzjrPLenI.begin+0.3s" dur="0.6s" values="7.33;1.33;7.33"/>
      <animate attributeName="height" begin="SVGzjrPLenI.begin+0.3s" dur="0.6s" values="7.33;1.33;7.33"/>
    </rect><rect width="7.33" height="7.33" x="8.33" y="15.66" fill="currentColor">
      <animate attributeName="x" begin="SVGzjrPLenI.begin+0.3s" dur="0.6s" values="8.33;11.33;8.33"/>
      <animate attributeName="y" begin="SVGzjrPLenI.begin+0.3s" dur="0.6s" values="15.66;18.66;15.66"/>
      <animate attributeName="width" begin="SVGzjrPLenI.begin+0.3s" dur="0.6s" values="7.33;1.33;7.33"/>
      <animate attributeName="height" begin="SVGzjrPLenI.begin+0.3s" dur="0.6s" values="7.33;1.33;7.33"/>
    </rect>
    <rect width="7.33" height="7.33" x="15.66" y="15.66" fill="currentColor">
      <animate id="SVGXAURnSRI" attributeName="x" begin="SVGzjrPLenI.begin+0.4s" dur="0.6s" values="15.66;18.66;15.66"/>
      <animate attributeName="y" begin="SVGzjrPLenI.begin+0.4s" dur="0.6s" values="15.66;18.66;15.66"/>
      <animate attributeName="width" begin="SVGzjrPLenI.begin+0.4s" dur="0.6s" values="7.33;1.33;7.33"/>
      <animate attributeName="height" begin="SVGzjrPLenI.begin+0.4s" dur="0.6s" values="7.33;1.33;7.33"/>
    </rect>
</svg>
        </p>
      </div>

      <div class="modal-footer"></div>

    </div>
  </div>
</div>

    <script>
        document.getElementById("downloadBtn").addEventListener("click", function() {
            // Show the modal
            document.getElementById("loadingModal").style.display = "flex";

            // Redirect to the PHP file that generates the PDF
            window.location.href = "Δ-generate_pdf_1.php?doc=<?php echo($id_pdf) ?>";
            
            // Hide modal after a few seconds (optional fallback)
            setTimeout(() => {
                $('#loadingModal').modal('hide');
            }, 10000); // hides after 10s if download dialog appears
        });
    </script>



<?php include_once('layouts/footer.php'); ?>
