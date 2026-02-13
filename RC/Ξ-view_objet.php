<?php $page_title = 'Ver'; include_once('Ξ-a-data.php');page_require_level(9); $data_o_xi = find_by_id('xi_objet',$id_decry);?>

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
          <a class="btn btn-danger" href="Ξ-control_objet"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
    </div>

    <table class="table">
      <td class="text-center" style="width: 20%;">
      <label>Nombre:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_o_xi['detail']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
      </td>
    </table>

    <table class="table">

      <td class="text-center" style="width: 20%;">
        <label>Cuenta con N/S?:</label>
        <p class="form-view"><?php if(decri_d_form($data_o_xi['detail_check']));?>
          <?php 
            if (remove_junk($data_o_xi['detail_check']) === '0')
            echo'<span class="label label-danger">No</span>';
            elseif (remove_junk($data_o_xi['detail_check']) === '1')
            echo'<span class="label label-success">Si</span>'; 
          ?>
        </p>
      </td>
      <td class="text-center" style="width: 20%;">
      <label>N/S:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_o_xi['detail_ns']));?></p>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;">
      <label>Modelo:</label>
      <p class="form-view"> <?php $model = find_model_Ξ($data_o_xi['detail_ml']); echo decri_d_form(remove_junk($model['detail']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
      <label>Marca:</label>
      <p class="form-view"> <?php $mark = find_mark_Ξ($data_o_xi['detail_mk']);  echo decri_d_form(remove_junk($mark['detail']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
      <label>Situación:</label>
      <p class="form-view"> <?php $situation = find_situation_Ξ($data_o_xi['detail_st']);  echo decri_d_form(remove_junk($situation['detail']));?></p>
      </td>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label>Detalle:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_o_xi['detail_description']));?></p>
      </td>
    </table>
<?php include_once('layouts/footer.php');?>