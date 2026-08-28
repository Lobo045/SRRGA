<?php defined('SITE_ROOT'); ?>
<?php
  $page_title = 'Historial de Borrados';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingsolu clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-list-alt"></span>
          <span>Historial de Borrados</span>
        </strong>
        <div class="pull-right">
          <a href="10-admin_menu" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>

      <div class="panel-body">
        <?php
          $pages = new Paginator;
          $pages->default_ipp = 20;
          $sql_forms = $db->query("SELECT COUNT(*) as c FROM admin_delete_log");
          $count_row = $db->fetch_assoc($sql_forms);
          $pages->items_total = (int)$count_row['c'];
          $pages->mid_range = 9;
          $pages->paginate();
          $result = $db->query(
            "SELECT a.id, a.tabla, a.record_id, a.detail_log, a.us_add, a.first_mov, u.name AS usname
             FROM admin_delete_log a
             LEFT JOIN users u ON u.id = a.us_add
             ORDER BY a.first_mov DESC".$pages->limit."");
        ?>

        <div>
          <?php if ($pages->items_total > 0) { ?>
          <?php echo $pages->display_pages(); ?>
          <?php echo $pages->display_items_per_page(); ?>
          <?php echo $pages->display_jump_menu(); ?>
          <?php } ?>
        </div>

        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center" style="width: 1%;">#</th>
              <th class="text-center" style="width: 10%;">Fecha:</th>
              <th class="text-center" style="width: 10%;">Usuario:</th>
              <th class="text-center" style="width: 15%;">Tabla:</th>
              <th class="text-center" style="width: 10%;">ID Registro:</th>
              <th class="text-center" style="width: 40%;">Detalle:</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($pages->items_total > 0) { $n = 1; while ($val = $db->fetch_assoc($result)) { ?>
            <tr>
              <td class="text-center"> <?php echo $n++; ?></td>
              <td class="text-center"> <?php echo remove_junk($val['first_mov']); ?></td>
              <td class="text-center"> <?php echo remove_junk($val['usname']); ?></td>
              <td class="text-center"> <?php echo remove_junk($val['tabla']); ?></td>
              <td class="text-center"> <?php echo remove_junk($val['record_id']); ?></td>
              <td class="text-left"> <?php echo remove_junk($val['detail_log']); ?></td>
            </tr>
            <?php } } else { ?>
            <tr>
              <td colspan="6" align="center"><strong>No hay borrados registrados.</strong></td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
