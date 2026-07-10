<?php
$page_title = 'Detalle de Pedido';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php', false);
}

$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pedido = $id ? sum_find_pedido($id) : null;

if (!$pedido) {
  $session->msg('d', 'Pedido no encontrado.');
  redirect('12-control_pedidos_a', false);
}

$detalle = sum_pedido_det($id);
$estados = ['', 'Pendiente', 'Parcial', 'Completo', 'Cancelado'];
$badges  = ['', 'warning',  'info',    'success',  'danger'];
$categorias = sum_all_categorias();
$tipos   = [''];
$tbadges = [''];
foreach ($categorias as $c) {
  $tipos[$c['id']]   = $c['cat_nombre'];
  $tbadges[$c['id']] = $c['cat_color'];
}
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<!-- Navegación -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-file"></span>
      Pedido: <strong><?php echo remove_junk($pedido['ped_folio']); ?></strong>
    </strong>
  </div>
  <div class="panel-body">
    <a href="12-control_pedidos_a" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar
    </a>
    <?php if ($pedido['ped_estado'] == '1' || $pedido['ped_estado'] == '2'): ?>
    <form method="POST" action="12-control_pedidos_a" style="display:inline;"
      onsubmit="return confirm('¿Cancelar este pedido?');">
      <input type="hidden" name="action" value="cancel">
      <input type="hidden" name="ped_id" value="<?php echo (int)$pedido['id']; ?>">
      <button type="submit" class="btn btn-danger">
        <span class="glyphicon-btn-s glyphicon-ban-circle"></span> Cancelar Pedido
      </button>
    </form>
    <?php endif; ?>
  </div>
</div></div></div>

<!-- Encabezado del pedido -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-info-sign"></span> Información del Pedido</strong>
  </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-3">
        <p><strong>Folio:</strong><br><?php echo remove_junk($pedido['ped_folio']); ?></p>
      </div>
      <div class="col-md-3">
        <p><strong>Estado:</strong><br>
          <span class="label label-<?php echo $badges[$pedido['ped_estado']]; ?>">
            <?php echo $estados[$pedido['ped_estado']]; ?>
          </span>
        </p>
      </div>
      <div class="col-md-3">
        <p><strong>Fecha:</strong><br><?php echo read_date($pedido['first_mov']); ?></p>
      </div>
      <div class="col-md-3">
        <p><strong>Creado por:</strong><br><?php echo remove_junk($pedido['user_name']); ?></p>
      </div>
    </div>
    <div class="row">
      <div class="col-md-3">
        <p><strong>Número de Requisición:</strong><br>
          <?php echo $pedido['ped_req_folio'] ? remove_junk($pedido['ped_req_folio']) : '<span class="text-muted">—</span>'; ?>
        </p>
      </div>
      <div class="col-md-3">
        <p><strong>Fecha de Requisición:</strong><br>
          <?php echo $pedido['ped_req_fecha'] ? read_dateofftime($pedido['ped_req_fecha']) : '<span class="text-muted">—</span>'; ?>
        </p>
      </div>
    </div>
    <?php if ($pedido['ped_desc']): ?>
    <div class="row">
      <div class="col-md-12">
        <p><strong>Descripción:</strong><br><?php echo remove_junk($pedido['ped_desc']); ?></p>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div></div></div>

<!-- Productos del pedido -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-th-list"></span> Productos Solicitados</strong>
  </div>
  <div class="panel-body">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th class="text-center" style="width:4%;">#</th>
          <th>Producto</th>
          <th class="text-center" style="width:12%;">Tipo</th>
          <th class="text-center" style="width:10%;">Unidad</th>
          <th class="text-center" style="width:12%;">Cant. Solicitada</th>
          <th class="text-center" style="width:12%;">Cant. Recibida</th>
          <th class="text-center" style="width:12%;">Pendiente</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($detalle): $n = 1; foreach ($detalle as $d): ?>
        <?php $pendiente = (int)$d['cant_sol'] - (int)$d['cant_rec']; ?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td><?php echo remove_junk($d['prod_nombre']); ?></td>
          <td class="text-center">
            <span class="label label-<?php echo $tbadges[$d['prod_tipo']]; ?>">
              <?php echo $tipos[$d['prod_tipo']]; ?>
            </span>
          </td>
          <td class="text-center"><?php echo remove_junk($d['prod_unidad']); ?></td>
          <td class="text-center"><strong><?php echo (int)$d['cant_sol']; ?></strong></td>
          <td class="text-center">
            <?php if ((int)$d['cant_rec'] > 0): ?>
              <span class="text-success"><strong><?php echo (int)$d['cant_rec']; ?></strong></span>
            <?php else: ?>
              <span class="text-muted">0</span>
            <?php endif; ?>
          </td>
          <td class="text-center">
            <?php if ($pendiente > 0): ?>
              <span class="label label-warning"><?php echo $pendiente; ?></span>
            <?php else: ?>
              <span class="label label-success">Completo</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="7" class="text-center">Sin productos registrados.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>