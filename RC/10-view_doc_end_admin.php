<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  $all_photo    = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $all_tip      = find_all('tip_enc');
  $usermod      = $_SESSION["user_id"];
  $id          = (int)$_GET['id'];
  $place          = (int)$_GET['place'];

  $instance          = $_GET['instance'];
  $docs_view    = docs_table_view_i('d_cont_doc',$doc);
  $user         = current_user();

  $doc_delete     = find_by_id('d_cont_doc',(int)$doc);

  $results_sub      = find_table_n_foreach('d_cont_doc',(int)$_GET['doc']);
  $id_pdf            = remove_junk(ucfirst($results_sub['pdf_id']));

  $cerredemes = lookup_cierre_byid($place, $id);

?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span>Visor de Documentos <?php echo $cerredemes[0]['id'] ?></span></strong>
        <div class="pull-right">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>
      <div class="panel-body">
        <div class="pdf-view-div">
          <?php if($instance === '1'): ?>
            <embed src= "<?php print_r($cerredemes[0]['file_path1']) ?>">
          <?php elseif($instance === '2'): ?>
            <embed src= "<?php print_r($cerredemes[0]['file_path2']) ?>">
          <?php endif ?>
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



<?php include_once('layouts/footer.php'); ?>
