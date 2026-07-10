<?php
$page_title = 'Requisiciones de Lugares';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

$estados = ['', 'Pendiente', 'En Proceso', 'Editada', 'Cerrada', 'Negada', 'Cancelada'];
$badges  = ['', 'warning',   'info',       'primary', 'success', 'danger', 'default'];
$categorias = sum_all_categorias();
$tipos   = [''];
$tbadges = [''];
foreach ($categorias as $c) {
  $tipos[$c['id']]   = $c['cat_nombre'];
  $tbadges[$c['id']] = $c['cat_color'];
}

// ── Actualizar estado / nota ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_estado') {
  $req_id = (int)$_POST['req_id'];
  $estado = (int)$_POST['req_estado'];
  $nota   = remove_junk($_POST['req_nota']);

  if ($req_id && $estado >= 1 && $estado <= 6 && sum_update_requisicion_estado($req_id, $estado, $nota, $useradd)) {
    sum_log('rc_sum_requisicion', $req_id, 'ACTUALIZAR ESTADO', "Nuevo estado: {$estados[$estado]}", $useradd);
    $session->msg('s', 'Requisición actualizada.');
  } else {
    $session->msg('d', 'No se pudo actualizar la requisición.');
  }
  redirect('12-control_requisiciones_a?id=' . $req_id);
}

// ── Ver detalle ──────────────────────────────────────────────────
$ver_id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$req_sel = null;
$detalle = null;
if ($ver_id) {
  $req_sel = sum_find_requisicion($ver_id);
  if (!$req_sel) {
    $session->msg('d', 'Requisición no encontrada.');
    redirect('12-control_requisiciones_a');
  }
  $detalle = sum_requisicion_det($ver_id);
}

$requisiciones = $req_sel ? [] : sum_all_requisiciones();
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<?php if ($req_sel): ?>
<!-- Detalle / gestión de la requisición -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-file"></span>
      Requisición: <strong><?php echo remove_junk($req_sel['req_folio']); ?></strong>
    </strong>
  </div>
  <div class="panel-body">
    <a href="12-control_requisiciones_a" class="btn btn-default">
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
        <p><strong>Lugar:</strong><br><?php echo remove_junk($req_sel['lugar_nombre']); ?></p>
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
          <th class="text-center" style="width:4%;">#</th>
          <th>Producto</th>
          <th class="text-center" style="width:12%;">Tipo</th>
          <th class="text-center" style="width:10%;">Unidad</th>
          <th class="text-center" style="width:12%;">Cantidad</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($detalle): $n = 1; foreach ($detalle as $d): ?>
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
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="5" class="text-center">Sin productos registrados.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>

<!-- Gestionar estado -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-cog"></span> Gestionar Requisición</strong>
  </div>
  <form method="POST" action="12-control_requisiciones_a">
    <input type="hidden" name="action" value="update_estado">
    <input type="hidden" name="req_id" value="<?php echo (int)$req_sel['id']; ?>">
    <div class="panel-body">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label>Estado</label>
            <select name="req_estado" class="form-control">
              <?php for ($i = 1; $i <= 6; $i++): ?>
              <option value="<?php echo $i; ?>" <?php echo $req_sel['req_estado'] == $i ? 'selected' : ''; ?>>
                <?php echo $estados[$i]; ?>
              </option>
              <?php endfor; ?>
            </select>
          </div>
        </div>
        <div class="col-md-8">
          <div class="form-group">
            <label>Nota de respuesta <small class="text-muted">(opcional, visible para el lugar)</small></label>
            <input type="text" name="req_nota" class="form-control" maxlength="300"
              value="<?php echo htmlspecialchars($req_sel['req_nota'], ENT_QUOTES); ?>"
              placeholder="Ej: Solo se autorizan 5 de las 10 piezas solicitadas">
          </div>
        </div>
      </div>
    </div>
    <div class="panel-footer text-right">
      <button type="submit" class="btn btn-primary">
        <span class="glyphicon-btn-s glyphicon-ok"></span> Guardar Cambios
      </button>
    </div>
  </form>
</div></div></div>

<?php else: ?>

<!-- Botones -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-inbox"></span> Requisiciones de Lugares</strong>
    <div class="pull-left" >
    <a href="12-control_pedidos_a" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar
    </a>
    </div>
  </div>
  <div class="panel-body">
    <a href="12-control_codigos_lugares_a" class="btn btn-primary">
      <span class="glyphicon-btn-s glyphicon-lock"></span> Códigos de Lugares
    </a>
  </div>
</div></div></div>

<!-- Tabla de requisiciones -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Requisiciones</strong>
    <div class="pull-right">
      <select id="filtroEstado" class="form-control input-sm">
        <option value="">Todos los estados</option>
        <?php for ($i = 1; $i <= 6; $i++): ?>
        <option value="<?php echo $i; ?>"><?php echo $estados[$i]; ?></option>
        <?php endfor; ?>
      </select>
    </div>
  </div>
  <div class="panel-body">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th class="text-center" style="width:4%;">#</th>
          <th style="width:12%;">Folio</th>
          <th style="width:18%;">Lugar</th>
          <th>Descripción</th>
          <th class="text-center" style="width:12%;">Fecha necesaria</th>
          <th class="text-center" style="width:11%;">Estado</th>
          <th class="text-center" style="width:9%;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($requisiciones): $n = 1; foreach ($requisiciones as $r): ?>
        <tr data-estado="<?php echo (int)$r['req_estado']; ?>">
          <td class="text-center"><?php echo $n++; ?></td>
          <td><strong><?php echo remove_junk($r['req_folio']); ?></strong></td>
          <td><?php echo remove_junk($r['lugar_nombre']); ?></td>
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
            <a href="12-control_requisiciones_a?id=<?php echo (int)$r['id']; ?>"
               class="btn btn-info btn-xs" title="Ver / Gestionar" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-search"></span>
            </a>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="7" class="text-center text-muted">No hay requisiciones registradas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>

<script>
$('#filtroEstado').on('change', function() {
  var val = $(this).val();
  $('tbody tr[data-estado]').each(function() {
    $(this).toggle(val === '' || $(this).data('estado').toString() === val);
  });
});
</script>

<?php endif; ?>

<?php include_once('layouts/footer.php'); ?>
