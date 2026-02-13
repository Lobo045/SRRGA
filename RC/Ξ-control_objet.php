<?php $page_title = 'Objeto'; include_once('Ξ-a-data.php'); page_require_level(9);?>
<?php 
  //if ($area === '1'){echo'';}
  //elseif ($area <> '1'){$session->msg('d','No cuenta con el permiso para esta pagina.'); redirect('home',false);}
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-chevron-right"></span>
        <span>Menú:</span>
        </strong>
        <div class="pull-right">
            <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>
      </div>
      <?PHP //div panel body?>
      <div class="panel-body">
        <a href="Ξ-control_model" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-list-alt"></span>Control de Modelos</a>
        <a href="Ξ-control_situation" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-list-alt"></span>Tipo Situación</a>
      </div>
      <?PHP //div panel body?>
    </div>
</div>

<div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-chevron-right"></span>
        <span>Objeto:</span>
        </strong>
        <div class="pull-right">
          <td style="width: 5%;">
          <a href="Ξ-control_inicio" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <a href="Ξ-add_objet" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Objeto</a>
          </td>
        </div>
      </div>
      <?PHP //div panel body?>
      <div class="panel-body">
        <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $box_rem = $db->query
        ("SELECT DISTINCT a.id FROM xi_objet a WHERE a.dept='$area'");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query
        ("SELECT *
        FROM xi_objet a WHERE a.dept='$area' ORDER BY detail ASC".$pages->limit."
        "); 
        ?>

        <div>
          <?php if($pages->items_total > 0) { ?>
          <?php echo $pages->display_pages();?>
          <?php echo $pages->display_items_per_page();?>
          <?php echo $pages->display_jump_menu(); ?>
          <?php }?>
        </div>

        <table class="table table-bordered table-striped">
          <thead>
          <tr>
          <th class="text-center">No:</th>
          <th class="text-center">Objeto:</th>
          <th class="text-center">Marca:</th>
          <th class="text-center">Modelo:</th>
          <th class="text-center">Situación:</th>
          <th class="text-center">N/S:</th>
          <th class="text-center">Fecha de Ingreso:</th>
          <th class="text-center">Ultimo Movimiento:</th>
          <th class="text-center">Vista:</th>
          <th class="text-center">Acciones:</th>
          </tr>
          </thead>
          <tbody>
          <?php if($pages->items_total>0){ $n = 1; while($val = $result->fetch_assoc()){?>
          <tr>
            <td class="text-center"><?php echo $n++; ?></td>
            <td class="text-center" style="width: 20%;"><?php echo decri_d_form(remove_junk($val['detail']));?></td>
            <td class="text-center"><?php $mark = find_mark_Ξ($val['detail_mk']);  echo decri_d_form(remove_junk($mark['detail']));?></td>
            <td class="text-center"><?php $model = find_model_Ξ($val['detail_ml']); echo decri_d_form(remove_junk($model['detail']));?></td>
            <td class="text-center"><?php $situation = find_situation_Ξ($val['detail_st']);  echo decri_d_form(remove_junk($situation['detail']));?></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($val['detail_ns']));?></td>
            <td class="text-center"><?php echo read_date($val['first_mov']);?></td>
            <td class="text-center"><?php echo read_date($val['last_mov']);?></td>
            <td class="text-center" style="width: 1%;">
              <?php if ($val['active'] === '1') echo '<span class="label label-success">Visible</span>';
                    elseif ($val['active'] === '0') echo '<span class="label label-danger">Oculto</span>';?>
            </td>
            <td class="text-center" <?php //Botones de Solicitudes Solucionadas ?>>
              <a href="Ξ-view_objet?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ξ-log_objet?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="historial" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-calendar"></span></a>
              <a href="Ξ-edit_objet?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
            </td>
          </tr>
          <?php }} else{?>	
          <tr>
          <td colspan="13" align="center"><strong>No se encontraron Datos</strong></td>
          </tr>
          <?php }?>
          </tbody>
        </table>
      </div>
      <?PHP //div panel body?>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>
