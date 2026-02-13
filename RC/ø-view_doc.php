<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  //$recent_doc = find_recent_product_added('4');
  $usermod      = $_SESSION["user_id"];
  $doc          = (int)$_GET['doc'];

  $meses = ["","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
  $doc          = (int)$_GET['data'];
  $doc_A     = find_by_id_ø($doc);

  $data_day           = remove_junk(ucfirst($doc_A[0]['data_day']));
  $data_month         = remove_junk(ucfirst($doc_A[0]['data_month']));
  $monthName          = $meses[$data_month];
  $data_year          = remove_junk(ucfirst($doc_A[0]['data_year']));
  $ofi_asun           = remove_junk(ucfirst($doc_A[0]['ofi_asun']));
  $ofi_num            = remove_junk(ucfirst($doc_A[0]['ofi_num']));
  $ofi_per            = remove_junk(ucfirst($doc_A[0]['ofi_per']));
  $ofi_reg            = remove_junk(ucfirst($doc_A[0]['ofi_reg']));
  $ofi_pues           = remove_junk(ucfirst($doc_A[0]['ofi_pues']));
  $ofi_archUp         = remove_junk(ucfirst($doc_A[0]['ofi_archUp']));
  $ofi_ver            = remove_junk(ucfirst($doc_A[0]['ofi_ver']));
  $ofi_reg_mun        = remove_junk(ucfirst($doc_A[0]['ofi_reg_mun']));
  $ofi_ver_num       = remove_junk(ucfirst($doc_A[0]['ofi_ver_num']));
  $ofi_archUp           = remove_junk(ucfirst($doc_A[0]['ofi_archUp']));
  $file_path      = remove_junk(ucfirst($doc_A[0]['file_path']));
  
  $sign               = remove_junk(ucfirst($doc_A[0]['sign']));
  $id_user               = remove_junk(ucfirst($doc_A[0]['id_user']));

  $user_in = find_user_ø(remove_junk($id_user));

  $select_type               = remove_junk(ucfirst($doc_A[0]['select_type']));

  $ofi_date      = remove_junk(ucfirst($doc_A[0]['ofi_date']));

  $fecha_hoy = $data_day.' de '.$monthName.' de '.$data_year;

  $user = get_user_byid_ø($id_user);
  $name                = remove_junk(ucfirst($user[0]['name']));
  $last1                = remove_junk(ucfirst($user[0]['ap_pat']));
  $last2                = remove_junk(ucfirst($user[0]['ap_mat']));
  $fullName           = strtoupper($name." ".$last1." ".$last2);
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
        <a id="downloadBtn" data-toggle="modal" data-target="#loadingModal" class="btn btn-success"><span class="glyphicon-btn-xl glyphicon-download"></span>Descargar</a>
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>
      <div class="panel-body">
      <?php if($select_type === '3'):?>
        <div class="pdf-view-div">
        <embed src= "<?php echo $file_path?>">
        </div>
      <?php else:?>
        <div class="pdfhtml-view-div">

        <?php
        if($select_type === '0'){
          include ('docs\va\ø-View_helper.php');
        }else{
          include ('docs\va_admin\ø-View_helper_admin.php');
        }
        ?>
        </div>
              <?php endif ?>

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
