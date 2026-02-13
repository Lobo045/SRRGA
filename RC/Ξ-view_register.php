<?php $page_title = 'Ver'; include_once('Ξ-a-data.php');page_require_level(9); $data_reg_xi = find_by_id('xi_record_m',$id_decry);?>
<?php $time_v  = find_time_Ξ(remove_junk(decri_d_form($data_reg_xi['detail_tim'])));?>
<?php $main_v  = find_main_Ξ(remove_junk(decri_d_form($data_reg_xi['detail_mai'])));?>
<?php $objet_v = find_obj_Ξ(remove_junk(decri_d_form($data_reg_xi['detail_obj'])));?>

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
          <a class="btn btn-danger" href="Ξ-control_inicio"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
    </div>

    <table class="table">
      <td class="text-center" style="width: 20%;">
      <label>Nombre:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_reg_xi['detail']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;">
      <label>Objeto:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($objet_v['detail']));?></p>
      </td>

      <td class="text-center" style="width: 20%;">
      <label>Mantenimiento:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($main_v['detail']));?></p>
      </td>
    </p>
      </td>
      <td class="text-center" style="width: 20%;">
      <label>Tiempo Proximo:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($time_v['detail']));?></p>
      </td>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label>Detalle:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_reg_xi['detail_description']));?></p>
      </td>
    </table>
<?php include_once('layouts/footer.php');?>