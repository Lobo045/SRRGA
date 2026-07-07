<?php
$page_title = 'Nuevo Pedido';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

if (isset($_POST['12-add_pedido_a'])) {
  $desc     = remove_junk($_POST['ped_desc']);
  $prod_ids = isset($_POST['prod_id']) ? $_POST['prod_id'] : [];
  $cantidades = isset($_POST['cant_sol']) ? $_POST['cant_sol'] : [];
  // Filtrar filas vacías
  $lineas = [];
  foreach ($prod_ids as $k => $pid) {
    $pid  = (int)$pid;
    $cant = (int)($cantidades[$k] ?? 0);
    if ($pid > 0 && $cant > 0) {
      $lineas[] = ['prod_id' => $pid, 'cant' => $cant];
    }
  }
  
  if (empty($lineas)) {
    $session->msg('w', 'Agrega al menos un producto con cantidad mayor a 0.');
    redirect('12-add_pedido_a');
  }

  $year  = date('Y');
  $r     = $db->fetch_assoc($db->query("SELECT COUNT(id) AS cnt FROM rc_sum_pedidos WHERE YEAR(first_mov)='{$year}'"));
  $folio = 'PED-' . $year . '-' . str_pad((int)$r['cnt'] + 1, 4, '0', STR_PAD_LEFT);

  $ped_id = sum_add_pedido($desc, $folio, $useradd);

  if ($ped_id) {
    foreach ($lineas as $l) {
      sum_add_pedido_det($ped_id, $l['prod_id'], $l['cant']);
      echo "<script>console.log('count')</script>";
    }
    sum_log('rc_sum_pedidos', $ped_id, 'CREAR', "Folio: $folio", $useradd);

    $session->msg('s', "Pedido {$folio} creado correctamente.");
    redirect('12-control_pedidos_a');
  } else {
    $session->msg('d', 'Error al crear el pedido.');

    redirect('12-add_pedido_a');
  }
}

$productos = sum_all_productos();
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<!-- Botones -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-shopping-cart"></span> Nuevo Pedido de Suministros</strong>
  </div>
  <div class="panel-body">
    <a href="12-control_pedidos_a" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Ver Pedidos
    </a>
  </div>
</div></div></div>

<form method="POST" action="12-add_pedido_a" id="formPedido">
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Datos del Pedido</strong>
  </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-8">
        <div class="form-group">
          <label>Descripción / Motivo <small class="text-muted">(opcional)</small></label>
          <input type="text" name="ped_desc" class="form-control" maxlength="300"
            placeholder="Ej: Reposición mensual de papelería">
        </div>
      </div>
    </div>
  </div>
</div></div></div>

<!-- Tabla de productos -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-th-list"></span> Productos Solicitados</strong>
    <div id="botton-right">
      <button type="button" class="btn btn-primary btn-sm" id="btnAgregarFila">
        <span class="glyphicon glyphicon-plus"></span> Agregar producto
      </button>
    </div>
  </div>
  <div class="panel-body">
    <table class="table table-bordered" id="tablaProductos">
      <thead>
        <tr>
          <th style="width:55%;">Producto</th>
          <th style="width:15%;" class="text-center">Unidad</th>
          <th style="width:20%;" class="text-center">Cantidad solicitada</th>
          <th style="width:10%;" class="text-center">Quitar</th>
        </tr>
      </thead>
      <tbody id="tbodyProductos">
        <!-- fila inicial -->
        <tr class="fila-producto">
          <td>
            <select name="prod_id[]" class="form-control select-producto" required>
              <option value="">— Seleccionar producto —</option>
              <?php foreach ($productos as $p): ?>
              <option value="<?php echo (int)$p['id']; ?>"
                data-unidad="<?php echo htmlspecialchars($p['prod_unidad'], ENT_QUOTES); ?>">
                <?php echo htmlspecialchars($p['prod_nombre'], ENT_QUOTES); ?>
              </option>
              <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center unidad-cell">—</td>
          <td class="text-center">
            <input type="number" name="cant_sol[]" class="form-control" min="1" value="1" required>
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
    <a href="12-control_pedidos_a" class="btn btn-default">Cancelar</a>
    <button type="submit" name = "12-add_pedido_a" class="btn btn-primary">
      <span class="glyphicon-btn-s glyphicon-ok"></span> Guardar Pedido
    </button>
  </div>
</div></div></div>
</form>

<script>
// Opciones de productos para clonar en nuevas filas
var opcionesProductos = <?php
  $opts = [];
  foreach ($productos as $p) {
    $opts[] = [
      'id'     => (int)$p['id'],
      'nombre' => htmlspecialchars($p['prod_nombre'], ENT_QUOTES),
      'unidad' => htmlspecialchars($p['prod_unidad'], ENT_QUOTES),
    ];
  }
  echo json_encode($opts);
?>;

function buildSelect() {
  var html = '<select name="prod_id[]" class="form-control select-producto" required>';
  html += '<option value="">— Seleccionar producto —</option>';
  opcionesProductos.forEach(function(p) {
    html += '<option value="' + p.id + '" data-unidad="' + p.unidad + '">' + p.nombre + '</option>';
  });
  html += '</select>';
  return html;
}

// Mostrar unidad al seleccionar producto
$(document).on('change', '.select-producto', function() {
  var unidad = $(this).find('option:selected').data('unidad') || '—';
  $(this).closest('tr').find('.unidad-cell').text(unidad);
});

// Agregar fila
$('#btnAgregarFila').on('click', function() {
  var fila = '<tr class="fila-producto">' +
    '<td>' + buildSelect() + '</td>' +
    '<td class="text-center unidad-cell">—</td>' +
    '<td class="text-center"><input type="number" name="cant_sol[]" class="form-control" min="1" value="1" required></td>' +
    '<td class="text-center"><button type="button" class="btn btn-danger btn-xs btn-quitar"><span class="glyphicon glyphicon-trash"></span></button></td>' +
    '</tr>';
  $('#tbodyProductos').append(fila);
});

// Quitar fila (mínimo 1)
$(document).on('click', '.btn-quitar', function() {
  if ($('#tbodyProductos tr').length > 1) {
    $(this).closest('tr').remove();
  } else {
    alert('El pedido debe tener al menos un producto.');
  }
});

// Validar antes de enviar: sin productos duplicados
$('#formPedido').on('submit', function(e) {
  var ids = [];
  var duplicado = false;
  $('.select-producto').each(function() {
    var val = $(this).val();
    if (val && ids.indexOf(val) !== -1) { duplicado = true; }
    if (val) ids.push(val);
  });
  if (duplicado) {
    e.preventDefault();
    alert('Hay productos repetidos en el pedido. Revisa las filas.');
  }
});
</script>

<?php include_once('layouts/footer.php'); ?>
