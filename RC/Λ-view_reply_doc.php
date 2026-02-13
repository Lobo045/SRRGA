<?php
  $page_title = 'Revision';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Λ-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<?php if($results['doc_sol'] == 1 || $results['doc_sol'] == 4 || $results['doc_sol'] == 6 ): ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
    <div class="pull-right">
    <td class="text-center" style="width: 1%;"><a href="Λ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
    </div>
    </div>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 30%;">
      <label>Asunto:</label>
        <p class="form-view"><?php echo remove_junk($results['name_mod']);?></p>
      </td>
      <td class="text-center" style="width: 30%;">
        <label>Identificador Interno:</label>
        <p class="form-view"><?php echo remove_junk($results['data_id_int']);?></p>
      </td>
    </table> 
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Descripcion:</th></tr>
      <td class="text-center" style="width: 30%;">
        <p class="form-view"><?php echo remove_junk($results['file_des']);?></p>
      </td>
      </tr>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label>No Oficio:</label>
      <p class="form-view"><?php echo remove_junk($results['no_ofi']);?></p>
      </td>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Usuario:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label>Particular:</label>
      <p class="form-view"><?php echo remove_junk($results['data_per']);?> <?php echo remove_junk($results['part']);?></p>
      </td>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Documento Anexo:</th></tr>
    </table>

    <table class="table">
      <div class="pdf-view-div">
      <embed src= "<?php echo remove_junk($results['file_dir_a']);?>/<?php echo remove_junk($results['file_name_a']);?>">
      </div>
    </table>

    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <td class="text-center" style="width: 1%;"><a href="Λ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
      </td>
    </table>
  </div></div></div>

<?php endif; ?>

<?php include_once('layouts/footer.php'); ?>
