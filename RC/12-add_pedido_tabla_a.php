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

if (isset($_POST['12-add_pedido_tabla_a'])) {
  $desc      = remove_junk($_POST['ped_desc']);
  $req_folio = remove_junk($_POST['ped_req_folio']);
  $req_fecha = remove_junk($_POST['ped_req_fecha']);
  $checados  = isset($_POST['prod_check']) ? $_POST['prod_check'] : [];
  $cantidades = isset($_POST['cant_sol']) ? $_POST['cant_sol'] : [];

  $lineas = [];
  foreach ($checados as $pid) {
    $pid  = (int)$pid;
    $cant = (int)($cantidades[$pid] ?? 0);
    if ($pid > 0 && $cant > 0) {
      $lineas[] = ['prod_id' => $pid, 'cant' => $cant];
    }
  }

  if (empty($lineas)) {
    $session->msg('w', 'Marca al menos un producto con cantidad mayor a 0.');
    redirect('12-add_pedido_tabla_a');
  }

  $year  = date('Y');
  $r     = $db->fetch_assoc($db->query("SELECT COUNT(id) AS cnt FROM rc_sum_pedidos WHERE YEAR(first_mov)='{$year}'"));
  $folio = 'PED-' . $year . '-' . str_pad((int)$r['cnt'] + 1, 4, '0', STR_PAD_LEFT);

  $ped_id = sum_add_pedido($desc, $folio, $useradd, $req_folio, $req_fecha);

  if ($ped_id) {
    foreach ($lineas as $l) {
      sum_add_pedido_det($ped_id, $l['prod_id'], $l['cant']);
    }
    sum_log('rc_sum_pedidos', $ped_id, 'CREAR', "Folio: $folio", $useradd);

    $session->msg('s', "Pedido {$folio} creado correctamente.");
    redirect('12-control_pedidos_a');
  } else {
    $session->msg('d', 'Error al crear el pedido.');
    redirect('12-add_pedido_tabla_a');
  }
}

$productos = sum_all_productos();
$categorias = sum_all_categorias();
$tipos = [''];
foreach ($categorias as $c) {
  $tipos[$c['id']] = $c['cat_nombre'];
}

// Agrupar por tipo, igual que en Control de Stock
$por_tipo = [];
foreach ($productos as $p) {
  $por_tipo[$p['prod_tipo']][] = $p;
}
ksort($por_tipo);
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

<form method="POST" action="12-add_pedido_tabla_a" id="formPedido">

<!-- Descripción -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Datos del Pedido</strong>
  </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label>Descripción / Motivo <small class="text-muted">(opcional)</small></label>
          <input type="text" name="ped_desc" class="form-control" maxlength="300"
            placeholder="Ej: Reposición mensual de papelería">
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-group">
          <label>Número de Requisición <small class="text-muted">(opcional)</small></label>
          <input type="text" name="ped_req_folio" class="form-control" maxlength="20"
            placeholder="Ej: REQ-2026-0003">
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-group">
          <label>Fecha de Requisición <small class="text-muted">(opcional)</small></label>
          <input type="date" name="ped_req_fecha" class="form-control">
        </div>
      </div>
    </div>
  </div>
</div></div></div>

<!-- Buscador -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <input type="text" id="buscadorProducto" class="form-control"
          placeholder="Buscar producto por nombre…">
      </div>
      <div class="col-md-6 text-right">
        <span class="label label-primary" id="contadorSeleccionados">0 productos seleccionados</span>
      </div>
    </div>
  </div>
</div></div></div>

<!-- Tablas agrupadas por tipo -->
<?php foreach ($por_tipo as $tipo => $items): ?>
<div class="row seccion-tipo"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix" style="cursor:pointer;" data-toggle-seccion="tipo-<?php echo $tipo; ?>">
    <strong>
      <span class="glyphicon-panel glyphicon-chevron-down"></span>
      <?php echo $tipos[$tipo]; ?>
      <small class="text-muted">(<?php echo count($items); ?>)</small>
    </strong>
  </div>
  <div class="panel-body" id="tipo-<?php echo $tipo; ?>" style="padding:0;">
    <table class="table table-bordered table-striped" style="margin:0;">
      <thead>
        <tr>
          <th class="text-center" style="width:5%;">✓</th>
          <th>Producto</th>
          <th class="text-center" style="width:12%;">Unidad</th>
          <th class="text-center" style="width:16%;">Cantidad</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $p): ?>
        <tr class="fila-producto" data-nombre="<?php echo htmlspecialchars($p['prod_nombre'], ENT_QUOTES); ?>">
          <td class="text-center">
            <input type="checkbox" class="chk-producto" name="prod_check[]" value="<?php echo (int)$p['id']; ?>">
          </td>
          <td><?php echo htmlspecialchars($p['prod_nombre'], ENT_QUOTES); ?></td>
          <td class="text-center"><?php echo htmlspecialchars($p['prod_unidad'], ENT_QUOTES); ?></td>
          <td class="text-center">
            <input type="number" class="form-control input-sm input-cant" min="1" value="1"
              name="cant_sol[<?php echo (int)$p['id']; ?>]" disabled>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></div></div>
<?php endforeach; ?>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-footer text-right">
    <a href="12-control_pedidos_a" class="btn btn-default">Cancelar</a>
    <button type="submit" name="12-add_pedido_tabla_a" class="btn btn-primary">
      <span class="glyphicon-btn-s glyphicon-ok"></span> Guardar Pedido
    </button>
  </div>
</div></div></div>
</form>

<script>
// Habilitar/deshabilitar la cantidad según el checkbox
$(document).on('change', '.chk-producto', function() {
  var $fila  = $(this).closest('tr');
  var $input = $fila.find('.input-cant');
  if ($(this).is(':checked')) {
    $input.prop('disabled', false).focus();
  } else {
    $input.prop('disabled', true);
  }
  actualizarContador();
});

function actualizarContador() {
  var n = $('.chk-producto:checked').length;
  $('#contadorSeleccionados').text(n + (n === 1 ? ' producto seleccionado' : ' productos seleccionados'));
}

// Buscador: filtra filas por nombre en todas las secciones
$('#buscadorProducto').on('keyup', function() {
  var texto = $(this).val().toString().toLowerCase().trim();

  // Deshacer cualquier ocultamiento de una búsqueda anterior (sección sin
  // resultados) o de un colapso manual, antes de recalcular coincidencias
  $('.seccion-tipo').show();
  $('.seccion-tipo .panel-body[id^="tipo-"]').show();
  $('[data-toggle-seccion] .glyphicon').removeClass('glyphicon-chevron-up').addClass('glyphicon-chevron-down');

  $('.fila-producto').each(function() {
    var nombre = $(this).data('nombre').toString().toLowerCase();
    $(this).toggle(nombre.indexOf(texto) !== -1);
  });

  // Ocultar secciones sin filas visibles
  $('.seccion-tipo').each(function() {
    var visibles = $(this).find('.fila-producto:visible').length;
    $(this).toggle(visibles > 0);
  });
});

// Evitar que Enter en el buscador envíe el formulario
$('#buscadorProducto').on('keydown', function(e) {
  if (e.which === 13 || e.keyCode === 13) {
    e.preventDefault();
  }
});

// Colapsar/expandir secciones por tipo
$(document).on('click', '[data-toggle-seccion]', function() {
  var target = $(this).data('toggle-seccion');
  var $icono = $(this).find('.glyphicon');
  $('#' + target).slideToggle(150);
  $icono.toggleClass('glyphicon-chevron-down glyphicon-chevron-up');
});

// Validar antes de enviar
$('#formPedido').on('submit', function(e) {
  var hayValidos = false;
  $('.chk-producto:checked').each(function() {
    var cant = parseInt($(this).closest('tr').find('.input-cant').val()) || 0;
    if (cant > 0) hayValidos = true;
  });
  if (!hayValidos) {
    e.preventDefault();
    alert('Marca al menos un producto con cantidad mayor a 0.');
  }
});
</script>

<?php include_once('layouts/footer.php'); ?>
