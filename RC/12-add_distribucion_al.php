<?php
$page_title = 'Nueva Distribución';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '10' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

// ── Guardar ──────────────────────────────────────────────────
if(isset($_POST['12-add_distribucion_al'])){
  $lugar_id = (int)$_POST['lugar_id'];
  $obs      = remove_junk($_POST['dist_obs']);
  $prod_ids = isset($_POST['prod_id'])  ? $_POST['prod_id']  : [];
  $cantidades = isset($_POST['cant_dist']) ? $_POST['cant_dist'] : [];

  // Filtrar filas vacías
  $lineas = [];
  foreach ($prod_ids as $k => $pid) {
    $pid  = (int)$pid;
    $cant = (int)($cantidades[$k] ?? 0);
    if ($pid > 0 && $cant > 0) {
      $lineas[] = ['prod_id' => $pid, 'cant' => $cant];
    }
  }

  if (!$lugar_id) {
    $session->msg('w', 'Selecciona un lugar de entrega.');
    redirect('12-add_distribucion_al');
  }

  $lugar_codigo = trim($_POST['lugar_codigo'] ?? '');
  if (!sum_get_lugar_codigo($lugar_id)) {
    $session->msg('d', 'Este lugar aún no tiene un código configurado. Debe configurarlo en Mis Requisiciones antes de poder recibir una entrega.');
    redirect('12-add_distribucion_al');
  }
  if (!sum_check_lugar_codigo($lugar_id, $lugar_codigo)) {
    $session->msg('d', 'El código ingresado no coincide con el código del lugar.');
    redirect('12-add_distribucion_al');
  }

  if (empty($lineas)) {
    $session->msg('w', 'Agrega al menos un producto con cantidad mayor a 0.');
    redirect('12-add_distribucion_al');
  }

  $dist_id = sum_add_distribucion($lugar_id, $obs, $useradd);

  if (!$dist_id) {
    $session->msg('d', 'Error al crear la distribución.');
    redirect('12-add_distribucion_al');
  }

  $insertados  = [];
  $stock_error = false;

  foreach ($lineas as $l) {
    if (!sum_update_stock_sub($l['prod_id'], $l['cant'])) {
      $stock_error = true;
      break;
    }
    sum_add_distribucion_det($dist_id, $l['prod_id'], $l['cant']);
    $insertados[] = $db->insert_id();
  }

  if ($stock_error) {
    foreach ($insertados as $det_id) {
      $db->query("UPDATE rc_sum_distribucion_det SET active='0' WHERE id='{$det_id}'");
    }
    $db->query("UPDATE rc_sum_distribucion SET active='0' WHERE id='{$dist_id}'");
    $session->msg('d', 'Stock insuficiente en uno o más productos. No se realizó ningún cambio.');
    redirect('12-control_distribuciones_al');
  }

  sum_log('rc_sum_distribucion', $dist_id, 'DISTRIBUIR', "Lugar ID:{$lugar_id}", $useradd);
  $session->msg('s', 'Distribución guardada correctamente.');
  redirect('12-control_distribuciones_al');
}

$productos = sum_all_productos();
$lugares   = find_all('places');
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-share"></span> Nueva Distribución de Suministros</strong>
  </div>
  <div class="panel-body">
    <a href="12-control_distribuciones_al" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Ver Distribuciones
    </a>
    <a href="12-control_stock_al" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-stats"></span> Ver Stock
    </a>
  </div>
</div></div></div>

<form method="POST" action="<?php echo '12-add_distribucion_al' ?>" id="formDist">
<input type="hidden" name="12-add_distribucion_al" value="1">
<input type="hidden" name="lugar_codigo" id="lugar_codigo_hidden">
<!-- Datos generales -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-info-sign"></span> Datos de la Distribución</strong>
  </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-5">
        <div class="form-group">
          <label>Lugar de entrega <span class="text-danger">*</span></label>
          <select name="lugar_id" class="form-control" required>
            <option value="">— Seleccionar lugar —</option>
            <?php foreach ($lugares as $l): ?>
            <option value="<?php echo (int)$l['id']; ?>">
              <?php echo htmlspecialchars($l['place'], ENT_QUOTES); ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="col-md-7">
        <div class="form-group">
          <label>Observaciones <small class="text-muted">(opcional)</small></label>
          <input type="text" name="dist_obs" class="form-control" maxlength="300"
            placeholder="Ej: Entrega mensual oficina 3">
        </div>
      </div>
    </div>
  </div>
</div></div></div>

<!-- Productos -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-th-list"></span> Productos a Distribuir</strong>
    <div id="botton-right">
      <button type="button" class="btn btn-primary btn-sm" id="btnAgregarFila">
        <span class="glyphicon glyphicon-plus"></span> Agregar producto
      </button>
    </div>
  </div>
  <div class="panel-body">
    <table class="table table-bordered" id="tablaDist">
      <thead>
        <tr>
          <th style="width:45%;">Producto</th>
          <th class="text-center" style="width:12%;">Unidad</th>
          <th class="text-center" style="width:13%;">Stock disponible</th>
          <th class="text-center" style="width:18%;">Cantidad a entregar</th>
          <th class="text-center" style="width:12%;">Quitar</th>
        </tr>
      </thead>
      <tbody id="tbodyDist">
        <tr class="fila-dist">
          <td>
            <select name="prod_id[]" class="form-control select-producto" required>
              <option value="">— Seleccionar producto —</option>
              <?php foreach ($productos as $p):
                $unidad_dist = ((int)$p['prod_piezas_caja'] > 1 && $p['prod_unidad_pieza']) ? $p['prod_unidad_pieza'] : $p['prod_unidad'];
              ?>
              <option value="<?php echo (int)$p['id']; ?>"
                data-unidad="<?php echo htmlspecialchars($unidad_dist, ENT_QUOTES); ?>">
                <?php echo htmlspecialchars($p['prod_nombre'], ENT_QUOTES); ?>
              </option>
              <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center unidad-cell">—</td>
          <td class="text-center stock-cell"><span class="text-muted">—</span></td>
          <td class="text-center">
            <input type="number" name="cant_dist[]" class="form-control input-cant text-center" min="1" value="1" required>
          </td>
          <td class="text-center">
            <button type="button" class="btn btn-danger btn-xs btn-quitar">
              <span class="glyphicon glyphicon-trash"></span>
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="panel-footer text-right">
    <a href="12-control_distribuciones_al" class="btn btn-default">Cancelar</a>
    <button type="button" id="btnAbrirConfirmacion" class="btn btn-success">
      <span class="glyphicon glyphicon-ok"></span> Guardar Distribución
    </button>
  </div>
</div></div></div>
</form>

<!-- Modal confirmar entrega -->
<div class="modal fade" id="modalConfirmarEntrega" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Confirmar Entrega</h4>
      </div>
      <div class="modal-body">
        <p>Para finalizar, ingresa el código del lugar que recibe la entrega.</p>
        <div class="form-group">
          <label>Código del lugar</label>
          <input type="text" id="inputCodigoModal" class="form-control" maxlength="8"
            pattern="[A-Za-z0-9]{8}" placeholder="8 caracteres"
            title="Debe tener exactamente 8 caracteres, solo letras y números">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-success" id="btnConfirmarEntrega">
          <span class="glyphicon glyphicon-ok"></span> Confirmar y Guardar
        </button>
      </div>
    </div>
  </div>
</div>

<script>
var opcionesProductos = <?php
  $opts = [];
  foreach ($productos as $p) {
    $unidad_dist = ((int)$p['prod_piezas_caja'] > 1 && $p['prod_unidad_pieza']) ? $p['prod_unidad_pieza'] : $p['prod_unidad'];
    $opts[] = [
      'id'     => (int)$p['id'],
      'nombre' => htmlspecialchars($p['prod_nombre'], ENT_QUOTES),
      'unidad' => htmlspecialchars($unidad_dist, ENT_QUOTES),
    ];
  }
  echo json_encode($opts);
?>;

function buildSelect() {
  var html = '<select name="prod_id[]" class="form-control select-producto" required><option value="">— Seleccionar producto —</option>';
  opcionesProductos.forEach(function(p) {
    html += '<option value="' + p.id + '" data-unidad="' + p.unidad + '">' + p.nombre + '</option>';
  });
  return html + '</select>';
}

// Al seleccionar producto: muestra unidad y consulta stock
$(document).on('change', '.select-producto', function() {
  var $tr    = $(this).closest('tr');
  var opt    = $(this).find('option:selected');
  var prodId = $(this).val();

  $tr.find('.unidad-cell').text(opt.data('unidad') || '—');
  $tr.find('.stock-cell').html('<span class="text-muted">…</span>');

  if (!prodId) { $tr.find('.stock-cell').html('<span class="text-muted">—</span>'); return; }

  $.getJSON('12-data_stock', { prod_id: prodId }, function(r) {
    var cant = parseInt(r.cantidad) || 0;
    $tr.find('.stock-cell').html(cant > 0 ? '<strong>' + cant + '</strong>' : '<span class="label label-danger">Sin stock</span>');
    $tr.find('.input-cant').attr('max', cant);
  });
});

// Agregar fila
$('#btnAgregarFila').on('click', function() {
  $('#tbodyDist').append(
    '<tr class="fila-dist">' +
    '<td>' + buildSelect() + '</td>' +
    '<td class="text-center unidad-cell">—</td>' +
    '<td class="text-center stock-cell"><span class="text-muted">—</span></td>' +
    '<td class="text-center"><input type="number" name="cant_dist[]" class="form-control input-cant text-center" min="1" value="1" required></td>' +
    '<td class="text-center"><button type="button" class="btn btn-danger btn-xs btn-quitar"><span class="glyphicon glyphicon-trash"></span></button></td>' +
    '</tr>'
  );
});

// Quitar fila
$(document).on('click', '.btn-quitar', function() {
  if ($('#tbodyDist tr').length > 1) {
    $(this).closest('tr').remove();
  } else {
    alert('Debe haber al menos un producto.');
  }
});

// Confirmar entrega: pide el código del lugar antes de guardar de verdad
$('#btnAbrirConfirmacion').on('click', function() {
  var form = document.getElementById('formDist');
  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }
  $('#inputCodigoModal').val('');
  $('#modalConfirmarEntrega').modal('show');
});

$('#modalConfirmarEntrega').on('shown.bs.modal', function() {
  $('#inputCodigoModal').focus();
});

$('#btnConfirmarEntrega').on('click', function() {
  var codigo = $('#inputCodigoModal').val().trim();
  if (!/^[A-Za-z0-9]{8}$/.test(codigo)) {
    alert('El código debe tener exactamente 8 caracteres (letras y números).');
    return;
  }
  $('#lugar_codigo_hidden').val(codigo);
  $('#modalConfirmarEntrega').modal('hide');
  document.getElementById('formDist').submit();
});
</script>

<?php include_once('layouts/footer.php'); ?>
