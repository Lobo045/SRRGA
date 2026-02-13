<?php $page_title = 'Ver'; include_once('Ξ-a-data.php');page_require_level(9); $data_s_xi = find_by_id('xi_situation',$id_decry);?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-search"></span><span>Vista</span></strong>
        <div class="pull-right">
          <a class="btn btn-danger" href="Ξ-control_situation"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
    </div>

    <table class="table">
      <td class="text-center" style="width: 20%;">
      <label>Nombre:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_s_xi['detail']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
      </td>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label>Detalle:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_s_xi['detail_description']));?></p>
      </td>
    </table>
<?php include_once('layouts/footer.php');?>