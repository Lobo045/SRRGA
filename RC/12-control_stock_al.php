<?php
$page_title = 'Control de Stock';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '10' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php', false);
}

// ── Abrir caja ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'abrir_caja') {
  $prod_id = (int)$_POST['prod_id'];
  if ($prod_id && sum_abrir_caja($prod_id, $useradd)) {
    sum_log('rc_sum_productos', $prod_id, 'ABRIR_CAJA', 'Caja abierta desde Control de Stock', $useradd);
    $session->msg('s', 'Caja abierta correctamente.');
  } else {
    $session->msg('d', 'No se pudo abrir la caja (verifica que haya cajas cerradas disponibles).');
  }
  redirect('12-control_stock_al');
}

$categorias = sum_all_categorias();
$tipos  = [''];
$tbadge = [''];
foreach ($categorias as $c) {
  $tipos[$c['id']]  = $c['cat_nombre'];
  $tbadge[$c['id']] = $c['cat_color'];
}

// ── Filtros / paginación (todo por GET, sin recargar todo el stock de un jalón) ──
$buscar_f   = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
$tipo_f     = isset($_GET['tipo']) ? trim($_GET['tipo']) : '';
$estado_f   = isset($_GET['estado']) ? trim($_GET['estado']) : '';
$por_pagina = isset($_GET['por_pagina']) ? intval($_GET['por_pagina']) : 20;
if ($por_pagina <= 0) $por_pagina = 20;
$pagina     = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;

// Totales globales (no dependen del filtro/paginación actual)
$resumen          = sum_stock_resumen();
$total_productos  = (int)$resumen['total'];
$bajo_stock       = (int)$resumen['bajo_stock'];
$sin_stock        = (int)$resumen['sin_stock'];

$total_filtrado = sum_stock_filtrado_total($tipo_f, $buscar_f, $estado_f);
$total_paginas  = max(1, (int)ceil($total_filtrado / $por_pagina));
$pagina         = min($pagina, $total_paginas);
$offset         = ($pagina - 1) * $por_pagina;

$stock = sum_stock_filtrado($tipo_f, $buscar_f, $estado_f, $por_pagina, $offset);

$qs_filtros = '&tipo=' . urlencode($tipo_f) . '&estado=' . urlencode($estado_f) . '&buscar=' . urlencode($buscar_f);
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<!-- Botones -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-stats"></span> Control de Stock — Suministros</strong>

  </div>
  <div class="panel-body">
    <div class="pull-right">
    <?php if ($secure_dep === '8' || $secure_dep === '1'): ?>
    <a href="12-control_pendientes_a" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-inbox"></span> Pedidos Pendientes
    </a>
    <?php endif; ?>
    </div>
    <div class="pull-left">
    <?php if ($secure_dep === '10' || $secure_dep === '1'): ?>
    <a href="12-add_distribucion_al" class="btn btn-primary">
      <span class="glyphicon-btn-s glyphicon-share"></span> Nueva Distribución
    </a>
    <?php endif; ?>
    </div>
  </div>
</div></div></div>

<!-- Resumen (totales globales, sirven como accesos rápidos de filtro) -->
<div class="row" style="margin-bottom:10px;">
  <div class="col-md-4">
    <a href="12-control_stock_al?por_pagina=<?php echo $por_pagina; ?>" style="text-decoration:none;">
      <div class="panel panel-default text-center">
        <div class="panel-body">
          <h4 style="margin:0;"><?php echo $total_productos; ?></h4>
          <small class="text-muted">Productos en catálogo</small>
        </div>
      </div>
    </a>
  </div>
  <div class="col-md-4">
    <a href="12-control_stock_al?estado=bajo&por_pagina=<?php echo $por_pagina; ?>" style="text-decoration:none;">
      <div class="panel panel-warning text-center" <?php echo $estado_f === 'bajo' ? 'style="border-width:3px;"' : ''; ?>>
        <div class="panel-body">
          <h4 style="margin:0;"><?php echo $bajo_stock; ?></h4>
          <small>Stock bajo (1–5)</small>
        </div>
      </div>
    </a>
  </div>
  <div class="col-md-4">
    <a href="12-control_stock_al?estado=sin&por_pagina=<?php echo $por_pagina; ?>" style="text-decoration:none;">
      <div class="panel panel-danger text-center" <?php echo $estado_f === 'sin' ? 'style="border-width:3px;"' : ''; ?>>
        <div class="panel-body">
          <h4 style="margin:0;"><?php echo $sin_stock; ?></h4>
          <small>Sin stock</small>
        </div>
      </div>
    </a>
  </div>
</div>

<!-- Filtros -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-body">
    <form method="GET" action="12-control_stock_al" class="form-inline">
      <div class="form-group">
        <label>Buscar producto:</label>
        <input type="text" name="buscar" class="form-control" value="<?php echo htmlspecialchars($buscar_f, ENT_QUOTES); ?>" placeholder="Nombre del producto">
      </div>
      <div class="form-group" style="margin-left:8px;">
        <label>Tipo:</label>
        <select name="tipo" class="form-control">
          <option value="">Todos</option>
          <?php foreach ($categorias as $c): ?>
          <option value="<?php echo (int)$c['id']; ?>" <?php echo (string)$tipo_f === (string)$c['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['cat_nombre'], ENT_QUOTES); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group" style="margin-left:8px;">
        <label>Estado:</label>
        <select name="estado" class="form-control">
          <option value="">Todos</option>
          <option value="bajo" <?php echo $estado_f === 'bajo' ? 'selected' : ''; ?>>Bajo stock (1–5)</option>
          <option value="sin" <?php echo $estado_f === 'sin' ? 'selected' : ''; ?>>Sin stock</option>
        </select>
      </div>
      <input type="hidden" name="por_pagina" value="<?php echo (int)$por_pagina; ?>">
      <button type="submit" class="btn btn-primary" style="margin-left:8px;">
        <span class="glyphicon-btn-s glyphicon-search"></span> Filtrar
      </button>
      <?php if ($tipo_f !== '' || $estado_f !== '' || $buscar_f !== ''): ?>
      <a href="12-control_stock_al" class="btn btn-default" style="margin-left:4px;">Limpiar</a>
      <?php endif; ?>
    </form>
  </div>
</div></div></div>

<!-- Tabla -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Productos</strong>
    <div class="pull-right">
      <?php echo $total_filtrado; ?> resultado<?php echo $total_filtrado === 1 ? '' : 's'; ?>
    </div>
  </div>
  <div class="panel-body" style="padding:0;">
    <table class="table table-bordered table-striped" style="margin:0;">
      <thead>
        <tr>
          <th style="width:4%;" class="text-center">#</th>
          <th style="width:10%;" class="text-center">Clave</th>
          <th>Producto</th>
          <th class="text-center" style="width:14%;">Tipo</th>
          <th class="text-center" style="width:9%;">Unidad</th>
          <th class="text-center" style="width:13%;">Cantidad</th>
          <th class="text-center" style="width:14%;">Último ingreso</th>
          <th class="text-center" style="width:14%;">Último egreso</th>
          <th class="text-center" style="width:8%;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($stock): $n = $offset + 1; foreach ($stock as $s):
          $cant        = (int)$s['cantidad'];
          $cant_cajas  = (int)$s['cant_cajas'];
          $piezas_caja = (int)$s['prod_piezas_caja'];
          $es_doble_unidad = $piezas_caja > 1;
          $total_equivalente = $es_doble_unidad ? ($cant + $cant_cajas * $piezas_caja) : $cant;
          if ($total_equivalente === 0) {
            $row_class = 'danger';
          } elseif ($total_equivalente <= 5) {
            $row_class = 'warning';
          } else {
            $row_class = '';
          }
        ?>
        <tr class="<?php echo $row_class; ?>">
          <td class="text-center"><?php echo $n++; ?></td>
          <td class="text-center"><?php echo $s['prod_clave'] ? remove_junk($s['prod_clave']) : '<span class="text-muted">—</span>'; ?></td>
          <td><?php echo remove_junk($s['prod_nombre']); ?></td>
          <td class="text-center">
            <span class="label label-<?php echo $tbadge[$s['prod_tipo']]; ?>"><?php echo $tipos[$s['prod_tipo']]; ?></span>
          </td>
          <td class="text-center"><?php echo remove_junk($s['prod_unidad']); ?></td>
          <td class="text-center">
            <?php if ($es_doble_unidad): ?>
              <div><?php echo $cant_cajas; ?> cajas cerradas</div>
              <div><?php echo $cant; ?> <?php echo remove_junk($s['prod_unidad_pieza']); ?> sueltas</div>
            <?php elseif ($cant === 0): ?>
              <span class="label label-danger">Sin stock</span>
            <?php elseif ($cant <= 5): ?>
              <span class="label label-warning"><?php echo $cant; ?></span>
            <?php else: ?>
              <strong><?php echo $cant; ?></strong>
            <?php endif; ?>
          </td>
          <td class="text-center">
            <?php echo $s['last_entry'] ? read_date($s['last_entry']) : '<span class="text-muted">—</span>'; ?>
          </td>
          <td class="text-center">
            <?php echo $s['last_exit'] ? read_date($s['last_exit']) : '<span class="text-muted">—</span>'; ?>
          </td>
          <td class="text-center">
            <?php if ($es_doble_unidad): ?>
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" style="display:inline;"
              onsubmit="return confirm('¿Abrir 1 caja de <?php echo remove_junk($s['prod_nombre']); ?>? Pasará a <?php echo $piezas_caja; ?> <?php echo remove_junk($s['prod_unidad_pieza']); ?> sueltas.');">
              <input type="hidden" name="action" value="abrir_caja">
              <input type="hidden" name="prod_id" value="<?php echo (int)$s['prod_id']; ?>">
              <button type="submit" class="btn btn-default btn-xs" title="Abrir caja" data-toggle="tooltip"
                <?php echo $cant_cajas < 1 ? 'disabled' : ''; ?>>
                <span class="glyphicon-btn-s glyphicon-inbox"></span> Abrir caja
              </button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="9" class="text-center text-muted">No hay productos que coincidan con el filtro.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="text-center">
  <table>
    <tr>
      <td style="width:10%;"></td>
      <td style="width:20%;">
        <label>Registros por página:</label>
        <select id="por_pagina" class="form-control w-auto">
          <option <?php echo $por_pagina==10?'selected':''; ?>>10</option>
          <option <?php echo $por_pagina==20?'selected':''; ?>>20</option>
          <option <?php echo $por_pagina==50?'selected':''; ?>>50</option>
        </select>
      </td>
      <td style="width:5%;"></td>
      <td style="width:20%;">
        <div class="mt-2">
          <label>Página:</label>
          <select class="form-control" onchange="window.location.href=this.value;">
            <?php for ($p = 1; $p <= $total_paginas; $p++): ?>
            <option value="?pagina=<?php echo $p; ?>&por_pagina=<?php echo $por_pagina; ?><?php echo $qs_filtros; ?>"
              <?php echo $p === $pagina ? 'selected' : ''; ?>>
              <?php echo $p; ?> de <?php echo $total_paginas; ?>
            </option>
            <?php endfor; ?>
          </select>
        </div>
      </td>
      <td style="width:10%;"></td>
    </tr>
  </table>
</div>
</div></div></div>

<!-- Paginación -->

<script>
$('#por_pagina').on('change', function() {
  window.location = '?pagina=1&por_pagina=' + $(this).val() + '<?php echo $qs_filtros; ?>';
});
</script>

<?php include_once('layouts/footer.php'); ?>
