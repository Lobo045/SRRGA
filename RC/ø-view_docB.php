<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $all_photo    = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $all_tip      = find_all('tip_enc');
  $usermod      = $_SESSION["user_id"];

  $prueba       = '2';

  $meses = ["","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
  $doc          = (int)$_GET['data'];
  $doc_A     = find_by_id_ø($doc);
  
  $data_day = remove_junk(ucfirst($doc_A[0]['data_day']));
  $data_month = remove_junk(ucfirst($doc_A[0]['data_month']));
  $monthName = $meses[$data_month];
  $data_year = remove_junk(ucfirst($doc_A[0]['data_year']));

  $ofi_asun           = remove_junk(ucfirst($doc_A[0]['ofi_asun']));
  $ofi_num           = remove_junk(ucfirst($doc_A[0]['ofi_num']));

  $ofi_per = remove_junk(ucfirst($doc_A[0]['ofi_per']));
  $ofi_reg = remove_junk(ucfirst($doc_A[0]['ofi_reg']));

  $ofi_pues = remove_junk(ucfirst($doc_A[0]['ofi_pues']));
  $sign = remove_junk(ucfirst($doc_A[0]['sign']));

  $file_path = remove_junk(ucfirst($doc_A[0]['file_path']));
?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span>Visor de Documentos</span></strong>
        <div class="pull-right">
        <!-- <a id="downloadBtn" data-toggle="modal" data-target="#loadingModal" class="btn btn-success"><span class="glyphicon-btn-xl glyphicon-download"></span>Descargar</a> -->
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>
      <div class="panel-body">
        <div class="pdf-view-div">
        <embed src= "<?php echo $file_path?>">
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

            // Redirect to the PHP file that generates the PDF
            window.location.href = "Δ-generate_pdf_1.php?doc=<?php echo($id_pdf) ?>";
            
            // Hide modal after a few seconds (optional fallback)
            setTimeout(() => {
                $('#loadingModal').modal('hide');
            }, 10000); // hides after 10s if download dialog appears
        });
    </script>



<?php include_once('layouts/footer.php'); ?>
