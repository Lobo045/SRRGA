<?php
$page_title = 'Control de Pedidos';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

// ── Cancelar pedido ──────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel') {
  $ped_id = (int)$_POST['ped_id'];
  if ($ped_id && sum_cancel_pedido($ped_id, $useradd)) {
    sum_log('rc_sum_pedidos', $ped_id, 'CANCELAR', 'Cancelado desde control', $useradd);
    $session->msg('s', 'Pedido cancelado.');
  } else {
    $session->msg('d', 'No se pudo cancelar el pedido.');
  }
  redirect('12-control_pedidos_a');
}

$pedidos = sum_all_pedidos();
$estados = ['', 'Pendiente', 'Parcial', 'Completo', 'Cancelado'];
$badges  = ['', 'warning',  'info',    'success',  'danger'];
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<!-- Botones -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Control de Pedidos — Suministros</strong>
  </div>
    <div class="panel-body">

    <div class="pull-right">
      <a href="12-cat_producto_a" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-th-list"></span> Catálogo de Productos
      </a>
      <a href="12-control_pendientes_a" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-inbox"></span> Pedidos Pendientes
      </a>
      <a href="12-control_requisiciones_a" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-list-alt"></span> Requisiciones de Lugares
      </a>
    </div>
    <div class="pull-left">
      <a href="12-add_pedido_tabla_a" class="btn btn-primary">
      <span class="glyphicon-btn-s glyphicon-plus"></span> Nuevo Pedido
      </a>
    </div>
    </div>

</div></div></div>

<!-- Tabla de pedidos -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-shopping-cart"></span> Pedidos</strong>
  </div>
  <div class="panel-body">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th class="text-center" style="width:4%;">#</th>
          <th style="width:14%;">Folio</th>
          <th>Descripción</th>
          <th class="text-center" style="width:12%;">Estado</th>
          <th class="text-center" style="width:14%;">Fecha</th>
          <th class="text-center" style="width:13%;">Creado por</th>
          <th class="text-center" style="width:13%;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($pedidos): $n = 1; foreach ($pedidos as $p): ?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td><strong><?php echo remove_junk($p['ped_folio']); ?></strong></td>
          <td><?php echo remove_junk($p['ped_desc']) ?: '<span class="text-muted">—</span>'; ?></td>
          <td class="text-center">
            <span class="label label-<?php echo $badges[$p['ped_estado']]; ?>">
              <?php echo $estados[$p['ped_estado']]; ?> 
            </span>
          </td>
          <td class="text-center"><?php echo read_date($p['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($p['user_name']); ?></td>
          <td class="text-center">
            <a href="12-view_pedido_a?id=<?php echo (int)$p['id']; ?>"
               class="btn btn-info btn-xs" title="Ver detalle" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-search"></span>
            </a>
            <?php if ($p['ped_estado'] == '1' || $p['ped_estado'] == '2'): ?>
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" style="display:inline;"
              onsubmit="return confirm('¿Cancelar el pedido <?php echo remove_junk($p['ped_folio']); ?>?');">
              <input type="hidden" name="action" value="cancel">
              <input type="hidden" name="ped_id" value="<?php echo (int)$p['id']; ?>">
              <button type="submit" class="btn btn-danger btn-xs" title="Cancelar" data-toggle="tooltip">
                <span class="glyphicon-btn-s glyphicon-ban-circle"></span>
              </button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="7" class="text-center">No hay pedidos registrados.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
