<?php
$page_title = 'Mis Requisiciones';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$us_place   = (int)$user['pla_us'];

if ($us_place === 0) {
  $session->msg('d', 'Tu usuario no tiene un lugar asignado. Contacta a tu administrador.');
  redirect('home.php');
}

// ── Cancelar requisición (solo si sigue Pendiente) ──────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel') {
  $req_id = (int)$_POST['req_id'];
  if ($req_id && sum_cancel_requisicion($req_id, $useradd)) {
    sum_log('rc_sum_requisicion', $req_id, 'CANCELAR', 'Cancelada por el lugar', $useradd);
    $session->msg('s', 'Requisición cancelada.');
  } else {
    $session->msg('d', 'No se pudo cancelar la requisición.');
  }
  redirect('12-mis_requisiciones');
}

$estados = ['', 'Pendiente', 'En Proceso', 'Editada', 'Cerrada', 'Negada', 'Cancelada'];
$badges  = ['', 'warning',   'info',       'primary', 'success', 'danger', 'default'];

// ── Ver detalle de una requisición específica ───────────────────
$ver_id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$req_sel  = null;
$detalle  = null;
if ($ver_id) {
  $req_sel = sum_find_requisicion($ver_id);
  if (!$req_sel || (int)$req_sel['req_lugar'] !== $us_place) {
    $session->msg('d', 'No tienes acceso a esta requisición.');
    redirect('12-mis_requisiciones');
  }
  $detalle = sum_requisicion_det($ver_id);
}

$abiertas = sum_requisiciones_by_lugar_abiertas($us_place);
$cerradas = sum_requisiciones_by_lugar_cerradas($us_place);
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<?php if ($req_sel && $detalle !== null): ?>
<!-- Vista de detalle -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-file"></span> Detalle de Requisición</strong>
  </div>
  <div class="panel-body">
    <a href="12-mis_requisiciones" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar
    </a>
  </div>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-info-sign"></span> Información de la Requisición</strong>
  </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-3">
        <p><strong>Folio:</strong><br><?php echo remove_junk($req_sel['req_folio']); ?></p>
      </div>
      <div class="col-md-3">
        <p><strong>Estado:</strong><br>
          <span class="label label-<?php echo $badges[$req_sel['req_estado']]; ?>">
            <?php echo $estados[$req_sel['req_estado']]; ?>
          </span>
        </p>
      </div>
      <div class="col-md-3">
        <p><strong>Fecha necesaria:</strong><br>
          <?php echo $req_sel['req_fecha_necesidad'] ? read_dateofftime($req_sel['req_fecha_necesidad']) : '<span class="text-muted">—</span>'; ?>
        </p>
      </div>
      <div class="col-md-3">
        <p><strong>Solicitada por:</strong><br><?php echo remove_junk($req_sel['user_name']); ?></p>
      </div>
    </div>
    <?php if ($req_sel['req_desc']): ?>
    <p><strong>Descripción:</strong> <?php echo remove_junk($req_sel['req_desc']); ?></p>
    <?php endif; ?>
    <?php if ($req_sel['req_nota']): ?>
    <p><strong>Nota de Administración:</strong> <?php echo remove_junk($req_sel['req_nota']); ?></p>
    <?php endif; ?>
  </div>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-th-list"></span> Productos Solicitados</strong>
  </div>
  <div class="panel-body">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th class="text-center" style="width:5%;">#</th>
          <th>Producto</th>
          <th class="text-center" style="width:12%;">Unidad</th>
          <th class="text-center" style="width:15%;">Cantidad</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($detalle): $n = 1; foreach ($detalle as $d): ?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td><?php echo remove_junk($d['prod_nombre']); ?></td>
          <td class="text-center"><?php echo remove_junk($d['prod_unidad']); ?></td>
          <td class="text-center"><strong><?php echo (int)$d['cant_sol']; ?></strong></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="4" class="text-center text-muted">Sin productos.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>

<?php else: ?>

<!-- Botones -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-inbox"></span> Mis Requisiciones</strong>
      <div class="pull-right">
        <a href="home.php" class="btn btn-default">
          <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar
        </a>
      </div>
  </div>
  <div class="panel-body">
      <div class="pull-left">
        <a href="12-add_requisicion" class="btn btn-primary">
          <span class="glyphicon-btn-s glyphicon-plus"></span> Nueva Requisición
        </a>
      </div>
      <div class="pull-right">
        <a href="12-mi_codigo_lugar" class="btn btn-default">
          <span class="glyphicon-btn-s glyphicon-lock"></span> Info del Código
        </a>
      </div>
  </div>
</div></div></div>

<!-- Abiertas -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-time"></span> Últimas Requisiciones Abiertas</strong>
  </div>
  <div class="panel-body">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th class="text-center" style="width:4%;">#</th>
          <th style="width:14%;">Folio</th>
          <th>Descripción</th>
          <th class="text-center" style="width:13%;">Fecha necesaria</th>
          <th class="text-center" style="width:12%;">Estado</th>
          <th class="text-center" style="width:14%;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($abiertas): $n = 1; foreach ($abiertas as $r): ?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td><strong><?php echo remove_junk($r['req_folio']); ?></strong></td>
          <td><?php echo $r['req_desc'] ? remove_junk($r['req_desc']) : '<span class="text-muted">—</span>'; ?></td>
          <td class="text-center">
            <?php echo $r['req_fecha_necesidad'] ? read_dateofftime($r['req_fecha_necesidad']) : '<span class="text-muted">—</span>'; ?>
          </td>
          <td class="text-center">
            <span class="label label-<?php echo $badges[$r['req_estado']]; ?>">
              <?php echo $estados[$r['req_estado']]; ?>
            </span>
          </td>
          <td class="text-center">
            <a href="12-mis_requisiciones?id=<?php echo (int)$r['id']; ?>"
               class="btn btn-info btn-xs" title="Ver detalle" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-search"></span>
            </a>
            <?php if ($r['req_estado'] == '1'): ?>
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" style="display:inline;"
              onsubmit="return confirm('¿Cancelar la requisición <?php echo remove_junk($r['req_folio']); ?>?');">
              <input type="hidden" name="action" value="cancel">
              <input type="hidden" name="req_id" value="<?php echo (int)$r['id']; ?>">
              <button type="submit" class="btn btn-danger btn-xs" title="Cancelar" data-toggle="tooltip">
                <span class="glyphicon-btn-s glyphicon-ban-circle"></span>
              </button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="6" class="text-center text-muted">No tienes requisiciones abiertas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>

<!-- Cerradas -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-ok-circle"></span> Últimas Requisiciones Cerradas</strong>
  </div>
  <div class="panel-body">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th class="text-center" style="width:4%;">#</th>
          <th style="width:14%;">Folio</th>
          <th>Descripción</th>
          <th class="text-center" style="width:13%;">Fecha necesaria</th>
          <th class="text-center" style="width:12%;">Estado</th>
          <th class="text-center" style="width:10%;">Detalle</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($cerradas): $n = 1; foreach ($cerradas as $r): ?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td><strong><?php echo remove_junk($r['req_folio']); ?></strong></td>
          <td><?php echo $r['req_desc'] ? remove_junk($r['req_desc']) : '<span class="text-muted">—</span>'; ?></td>
          <td class="text-center">
            <?php echo $r['req_fecha_necesidad'] ? read_dateofftime($r['req_fecha_necesidad']) : '<span class="text-muted">—</span>'; ?>
          </td>
          <td class="text-center">
            <span class="label label-<?php echo $badges[$r['req_estado']]; ?>">
              <?php echo $estados[$r['req_estado']]; ?>
            </span>
          </td>
          <td class="text-center">
            <a href="12-mis_requisiciones?id=<?php echo (int)$r['id']; ?>"
               class="btn btn-info btn-xs" title="Ver detalle" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-search"></span>
            </a>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="6" class="text-center text-muted">No tienes requisiciones cerradas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>

<?php endif; ?>

<?php include_once('layouts/footer.php'); ?>