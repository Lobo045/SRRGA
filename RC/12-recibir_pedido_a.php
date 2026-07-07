<?php
$page_title = 'Recibir Pedido';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pedido = $id ? sum_find_pedido($id) : null;

if (!$pedido) {
  $session->msg('d', 'Pedido no encontrado.');
  redirect('12-control_pendientes_a');
}

if ($pedido['ped_estado'] == '3' || $pedido['ped_estado'] == '4') {
  $session->msg('w', 'Este pedido ya no puede recibir más productos.');
  redirect('12-control_pendientes_a');
}

$detalle  = sum_pedido_det($id);
$estados  = ['', 'Pendiente', 'Parcial', 'Completo', 'Cancelado'];
$badges   = ['', 'warning',  'info',    'success',  'danger'];
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<!-- Encabezado -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-ok-circle"></span>
      Recibir Pedido: <strong><?php echo remove_junk($pedido['ped_folio']); ?></strong>
    </strong>
  </div>
  <div class="panel-body">
    <a href="12-control_pendientes_a" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar
    </a>
  </div>
</div></div></div>

<!-- Info del pedido -->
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
        <p><strong>Solicitado por:</strong><br><?php echo remove_junk($pedido['user_name']); ?></p>
      </div>
    </div>
    <?php if ($pedido['ped_desc']): ?>
    <p><strong>Descripción:</strong> <?php echo remove_junk($pedido['ped_desc']); ?></p>
    <?php endif; ?>
  </div>
</div></div></div>

<!-- Formulario de recepción -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Productos a Recibir</strong>
  </div>
  <div class="panel-body">

    <div class="row" style="margin-bottom:15px;">
      <div class="col-md-8">
        <label>Observaciones <small class="text-muted">(opcional)</small></label>
        <input type="text" id="rec_obs" class="form-control" maxlength="300"
          placeholder="Ej: Llegó incompleto, producto dañado…">
      </div>
    </div>

    <table class="table table-bordered table-striped" id="tablaRecepcion">
      <thead>
        <tr>
          <th>Producto</th>
          <th class="text-center" style="width:9%;">Unidad</th>
          <th class="text-center" style="width:12%;">Solicitado</th>
          <th class="text-center" style="width:12%;">Ya recibido</th>
          <th class="text-center" style="width:12%;">Pendiente</th>
          <th class="text-center" style="width:14%;">Recibir ahora</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($detalle as $d):
          $pendiente = (int)$d['cant_sol'] - (int)$d['cant_rec'];
        ?>
        <tr data-det-id="<?php echo (int)$d['id']; ?>"
            data-prod-id="<?php echo (int)$d['prod_id']; ?>"
            data-cant-sol="<?php echo (int)$d['cant_sol']; ?>"
            data-pendiente="<?php echo $pendiente; ?>">
          <td><?php echo remove_junk($d['prod_nombre']); ?></td>
          <td class="text-center"><?php echo remove_junk($d['prod_unidad']); ?></td>
          <td class="text-center"><strong><?php echo (int)$d['cant_sol']; ?></strong></td>
          <td class="text-center">
            <?php if ((int)$d['cant_rec'] > 0): ?>
              <span class="text-success"><?php echo (int)$d['cant_rec']; ?></span>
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
          <td class="text-center">
            <?php if ($pendiente > 0): ?>
            <input type="number" class="form-control input-cant text-center"
              min="0" max="<?php echo $pendiente; ?>" value="<?php echo $pendiente; ?>">
            <?php else: ?>
            <span class="text-muted">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div id="msgRecepcion" style="display:none;" class="alert"></div>

  </div>
  <div class="panel-footer text-right">
    <a href="12-control_pendientes_a" class="btn btn-default">Cancelar</a>
    <button type="button" id="btnGuardar" class="btn btn-success">
      <span class="glyphicon glyphicon-ok"></span> Guardar Recepción
    </button>
  </div>
</div></div></div>

<script>
$('#btnGuardar').on('click', function() {
  var lineas = [];

  $('#tablaRecepcion tbody tr').each(function() {
    var $tr       = $(this);
    var pendiente = parseInt($tr.data('pendiente'));
    if (pendiente <= 0) return; // ya completo, omitir

    var $input  = $tr.find('.input-cant');
    var cant    = parseInt($input.val()) || 0;
    if (cant <= 0) return; // el almacenista puso 0, omitir

    lineas.push({
      ped_det_id : parseInt($tr.data('det-id')),
      prod_id    : parseInt($tr.data('prod-id')),
      cant_sol   : parseInt($tr.data('pendiente')),
      cant_rec   : cant
    });
  });

  if (lineas.length === 0) {
    mostrarMsg('warning', 'Ingresa al menos una cantidad mayor a 0.');
    return;
  }

  $('#btnGuardar').prop('disabled', true).text('Guardando…');

  $.ajax({
    url    : '12-save_recepcion',
    method : 'POST',
    data   : {
      ped_id : <?php echo (int)$pedido['id']; ?>,
      obs    : $('#rec_obs').val(),
      lineas : JSON.stringify(lineas)
    },
    dataType: 'json',
    success: function(r) {
      if (r.ok) {
        mostrarMsg('success', r.msg);
        setTimeout(function() { window.location = '12-control_pendientes_a'; }, 1500);
      } else {
        mostrarMsg('danger', r.msg);
        $('#btnGuardar').prop('disabled', false).text('Guardar Recepción');
      }
    },
    error: function() {
      mostrarMsg('danger', 'Error de conexión. Intenta de nuevo.');
      $('#btnGuardar').prop('disabled', false).text('Guardar Recepción');
    }
  });
});

function mostrarMsg(tipo, texto) {
  $('#msgRecepcion').removeClass('alert-success alert-danger alert-warning')
    .addClass('alert-' + tipo).html(texto).show();
}
</script>

<?php include_once('layouts/footer.php'); ?>