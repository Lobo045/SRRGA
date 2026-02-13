<?php
  $page_title = 'Edicion';
  require_once('includes/load.php');
  include_once('layouts/header.php');

  // Checkin What level user has permission to view this page
  page_require_level(9);
  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);
  $data_edit  = Ψ_find_by_id('p_usupport',$id_decry);

?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-link"></span><span>Vista Documento Actual</span></strong>
        <div class="pull-right">
          <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a> 
        </div>
    </div>
    <?php if(!$data_edit['file_name_b']): {?>
      <div class="panel-body">
        <table class="table">
          <td class="text-center" style="width: 30%;">
            <p class="form-view">Sin archivo Anexo</p>
          </td>
        </table>
      </div>
    <?php } else: {?>
      <div class="panel-body">
      <div class="pdf-view-div"><embed class="pdf-view" src= "<?php echo decri_d_form(remove_junk($data_edit['file_dir_b']));?>/<?php echo decri_d_form(remove_junk($data_edit['file_name_b']));?>"></div>
    </div>
      <?php } endif; ?>
  </div></div></div>

<?php include_once('layouts/footer.php');?>