<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  //$recent_doc = find_recent_product_added('4');
  $usermod      = $_SESSION["user_id"];
  $id          = (int)$_GET['id'];

  $pdf_info = ¤_view_pdf($id);
  $pdf_path = $pdf_info[0]['file_path']."/".$pdf_info[0]['doc_name']

?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>


<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span> Visor de Documentos <?php?></span></strong>
        <div class="pull-right">
        <!-- <a id="downloadBtn" data-toggle="modal" data-target="#loadingModal" class="btn btn-success"><span class="glyphicon-btn-xl glyphicon-download"></span>Descargar</a> -->
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>
      <div class="panel-body">
        <div class="pdf-view-div">
        <embed src= "<?php echo $pdf_path?>">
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
        var doc = "<?php echo $doc; ?>";

        if (selectType === "0") {
            window.location.href = "ø-generate_helper.php?doc=" + doc;
        }else{
            window.location.href = "ø-generate_helper_admin.php?doc=" + doc;
        }

        // Hide modal after a few seconds (optional fallback)
        setTimeout(() => {
            $('#loadingModal').modal('hide');
        }, 10000); // hides after 10s if download dialog appears
    });
</script>



<?php include_once('layouts/footer.php'); ?>
