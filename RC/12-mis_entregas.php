<?php
$page_title = 'Mis Entregas';
require_once('includes/load.php');
page_require_level(9);

$user     = current_user();
$us_place = (int)$user['pla_us'];

if ($us_place === 0) {
  $session->msg('d', 'Tu usuario no tiene un lugar asignado. Contacta a tu administrador.');
  redirect('home.php');
}

$distribuciones = sum_distribuciones_by_place($us_place);
$estados = ['', 'Entregado', 'Cancelado'];
$badges  = ['', 'success',  'danger'];

// Ver detalle de una entrega específica
$ver_id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$detalle  = null;
$dist_sel = null;
if ($ver_id) {
  $dist_sel = sum_find_distribucion($ver_id);
  // Seguridad: solo puede ver entregas de su lugar
  if (!$dist_sel || (int)$dist_sel['dist_lugar'] !== $us_place) {
    $session->msg('d', 'No tienes acceso a esta entrega.');
    redirect('12-mis_entregas');
  }
  $detalle = sum_distribucion_det($ver_id);
}
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<?php if ($dist_sel && $detalle !== null): ?>
<!-- Vista de detalle -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-file"></span> Detalle de Entrega</strong>
  </div>
  <div class="panel-body">

  </div>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-info-sign"></span> Información de la Entrega</strong>
  </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-4">
        <p><strong>Lugar:</strong><br><?php echo remove_junk($dist_sel['lugar_nombre']); ?></p>
      </div>
      <div class="col-md-4">
        <p><strong>Fecha:</strong><br><?php echo read_date($dist_sel['first_mov']); ?></p>
      </div>
      <div class="col-md-4">
        <p><strong>Entregado por:</strong><br><?php echo remove_junk($dist_sel['user_name']); ?></p>
      </div>
    </div>
    <?php if ($dist_sel['dist_obs']): ?>
    <p><strong>Observaciones:</strong> <?php echo remove_junk($dist_sel['dist_obs']); ?></p>
    <?php endif; ?>
  </div>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-th-list"></span> Productos Entregados</strong>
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
          <td class="text-center"><strong><?php echo (int)$d['cant_dist']; ?></strong></td>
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
    <strong><span class="glyphicon-panel glyphicon-inbox"></span> Entregas Recibidas</strong>
    <div class="pull-right" >
      <a href="12-mis_requisiciones" class="btn btn-primary">
        <span class="glyphicon-btn-s glyphicon-inbox"></span> Mis Requisiciones
      </a>
    </div>
  </div>
  <div class="panel-body">
      <div class="panel-body">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th class="text-center" style="width:5%;">#</th>
          <th style="width:25%;">Lugar</th>
          <th>Observaciones</th>
          <th class="text-center" style="width:12%;">Estado</th>
          <th class="text-center" style="width:15%;">Fecha</th>
          <th class="text-center" style="width:10%;">Detalle</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($distribuciones): $n = 1; foreach ($distribuciones as $d): ?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td><?php echo remove_junk($d['lugar_nombre']); ?></td>
          <td><?php echo $d['dist_obs'] ? remove_junk($d['dist_obs']) : '<span class="text-muted">—</span>'; ?></td>
          <td class="text-center">
            <span class="label label-<?php echo $badges[$d['dist_estado']]; ?>">
              <?php echo $estados[$d['dist_estado']]; ?>
            </span>
          </td>
          <td class="text-center"><?php echo read_date($d['first_mov']); ?></td>
          <td class="text-center">
            <a href="12-mis_entregas?id=<?php echo (int)$d['id']; ?>"
               class="btn btn-info btn-xs" title="Ver detalle">
              <span class="glyphicon-btn-s glyphicon-search"></span>
            </a>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="6" class="text-center text-muted">No se han registrado entregas para tu lugar.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  </div>
</div></div></div>

<!-- Lista de entregas -->
<?php endif; ?>

<?php include_once('layouts/footer.php'); ?>