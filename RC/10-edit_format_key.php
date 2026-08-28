<?php defined('SITE_ROOT'); ?>
<?php
  $page_title = 'Editar Remesa';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $id   = isset($_GET['id']) ? intval($_GET['id']) : 0;

  if ($id === 0) {
    redirect('10-admin_control_total?select_type=0&data30=0&data19=0&start_date=0&end_date=0&help=3', false);
  }

  $registro = find_by_sql("SELECT * FROM format_key WHERE id = {$id} LIMIT 1");

  if (empty($registro)) {
    $session->msg('d', 'Registro no encontrado.');
    redirect('10-admin_control_total?select_type=0&data30=0&data19=0&start_date=0&end_date=0&help=3', false);
  }

  $registro = $registro[0];
?>

<?php
  if (isset($_POST['10-edit_format_key'])) {
    $restantes = intval($_POST['restantes']);

    $sql = "UPDATE format_key SET restantes = {$restantes} WHERE id = {$id}";
    $db->query($sql);

    $session->msg('s', 'Remesa actualizada correctamente.');
    redirect('10-admin_control_total?select_type=0&data30=0&data19=0&start_date=0&end_date=0&help=3', false);
  }
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
  <div class="row">
    <div class="col-md-12"><?php echo display_msg($msg); ?></div>
  </div>
</div>

<form method="post" action="10-edit_format_key?id=<?php echo $id; ?>" class="clearfix">
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-format-neutral clearfix">
          <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Editar Remesa #<?php echo $id; ?></strong>
          <div class="pull-right">
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          </div>
        </div>

        <table class="table">
          <td class="text-center" style="width: 20%;"></td>
          <td class="text-center" style="width: 20%;">
            <label class="control-label">Restantes:</label>
            <input type="number" name="restantes" value="<?php echo (int)$registro['restantes']; ?>" class="form-control form-number text-center" required>
          </td>
          <td class="text-center" style="width: 20%;"></td>
        </table>

        <table class="table">
          <td class="text-center" style="width: 40%;"></td>
          <td class="text-center" style="width: 5%;">
            <button type="submit" name="10-edit_format_key" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Guardar</button>
          </td>
        </table>

      </div>
    </div>
  </div>
</form>

<?php include_once('layouts/footer.php'); ?>
