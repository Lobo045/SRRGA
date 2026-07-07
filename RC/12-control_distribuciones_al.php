<?php
$page_title = 'Control de Distribuciones';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '10' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

$distribuciones = sum_all_distribuciones();
$estados  = ['', 'Entregado', 'Cancelado'];
$badges   = ['', 'success',  'danger'];
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-share"></span> Historial de Distribuciones</strong>
  </div>
  <div class="panel-body">
    <a href="12-control_stock_al" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar
    </a>
    <a href="12-add_distribucion_al" class="btn btn-primary">
      <span class="glyphicon-btn-s glyphicon-plus"></span> Nueva Distribución
    </a>
    <a href="12-control_stock_al" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-stats"></span> Ver Stock
    </a>
  </div>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Distribuciones</strong>
  </div>
  <div class="panel-body">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th class="text-center" style="width:4%;">#</th>
          <th style="width:20%;">Lugar</th>
          <th>Observaciones</th>
          <th class="text-center" style="width:11%;">Estado</th>
          <th class="text-center" style="width:14%;">Fecha</th>
          <th class="text-center" style="width:13%;">Entregado por</th>
          <th class="text-center" style="width:10%;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($distribuciones): $n = 1; foreach ($distribuciones as $d): ?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td><strong><?php echo remove_junk($d['lugar_nombre']); ?></strong></td>
          <td><?php echo $d['dist_obs'] ? remove_junk($d['dist_obs']) : '<span class="text-muted">—</span>'; ?></td>
          <td class="text-center">
            <span class="label label-<?php echo $badges[$d['dist_estado']]; ?>">
              <?php echo $estados[$d['dist_estado']]; ?>
            </span>
          </td>
          <td class="text-center"><?php echo read_date($d['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($d['user_name']); ?></td>
          <td class="text-center">
            <button class="btn btn-info btn-xs btn-ver-det" title="Ver detalle"
              data-id="<?php echo (int)$d['id']; ?>"
              data-lugar="<?php echo htmlspecialchars($d['lugar_nombre'], ENT_QUOTES); ?>"
              data-fecha="<?php echo read_date($d['first_mov']); ?>"
              data-toggle="modal" data-target="#modalDetalle">
              <span class="glyphicon-btn-s glyphicon-search"></span>
            </button>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="7" class="text-center text-muted">No hay distribuciones registradas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>

<!-- Modal detalle -->
<div class="modal fade" id="modalDetalle" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Detalle de Distribución — <span id="modal-lugar"></span></h4>
      </div>
      <div class="modal-body">
        <p><strong>Fecha:</strong> <span id="modal-fecha"></span></p>
        <div id="modal-tabla"><p class="text-muted">Cargando…</p></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
$('#modalDetalle').on('show.bs.modal', function(e) {
  var btn    = $(e.relatedTarget);
  var distId = btn.data('id');
  $('#modal-lugar').text(btn.data('lugar'));
  $('#modal-fecha').text(btn.data('fecha'));
  $('#modal-tabla').html('<p class="text-muted">Cargando…</p>');

  $.getJSON('12-data_distribucion_det', { dist_id: distId }, function(r) {
    if (!r.length) {
      $('#modal-tabla').html('<p class="text-muted">Sin productos.</p>');
      return;
    }
    var html = '<table class="table table-bordered table-striped"><thead><tr>' +
      '<th>#</th><th>Producto</th><th class="text-center">Unidad</th><th class="text-center">Cantidad</th>' +
      '</tr></thead><tbody>';
    $.each(r, function(i, p) {
      html += '<tr><td>' + (i+1) + '</td><td>' + p.prod_nombre + '</td>' +
              '<td class="text-center">' + p.prod_unidad + '</td>' +
              '<td class="text-center"><strong>' + p.cant_dist + '</strong></td></tr>';
    });
    html += '</tbody></table>';
    $('#modal-tabla').html(html);
  });
});
</script>

<?php include_once('layouts/footer.php'); ?>
