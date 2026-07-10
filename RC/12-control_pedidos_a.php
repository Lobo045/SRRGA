<?php
$page_title = 'Control de Pedidos';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

// ── Cancelar pedido ──────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel') {
  $ped_id = (int)$_POST['ped_id'];
  if ($ped_id && sum_cancel_pedido($ped_id, $useradd)) {
    sum_log('rc_sum_pedidos', $ped_id, 'CANCELAR', 'Cancelado desde control', $useradd);
    $session->msg('s', 'Pedido cancelado.');
  } else {
    $session->msg('d', 'No se pudo cancelar el pedido.');
  }
  redirect('12-control_pedidos_a');
}

$estados = ['', 'Pendiente', 'Parcial', 'Completo', 'Cancelado'];
$badges  = ['', 'warning',  'info',    'success',  'danger'];

// ── Filtros / paginación (todo por GET) ──────────────────────
$buscar_f   = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
$estado_f   = isset($_GET['estado']) ? trim($_GET['estado']) : '';
$por_pagina = isset($_GET['por_pagina']) ? intval($_GET['por_pagina']) : 20;
if ($por_pagina <= 0) $por_pagina = 20;
$pagina     = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;

$total_filtrado = sum_pedidos_filtrado_total($estado_f, $buscar_f);
$total_paginas  = max(1, (int)ceil($total_filtrado / $por_pagina));
$pagina         = min($pagina, $total_paginas);
$offset         = ($pagina - 1) * $por_pagina;

$pedidos = sum_pedidos_filtrado($estado_f, $buscar_f, $por_pagina, $offset);

$qs_filtros = '&estado=' . urlencode($estado_f) . '&buscar=' . urlencode($buscar_f);
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
    <div class="row">
        <div class="col-md-12">
            <?php echo display_msg($msg); ?>
        </div>
    </div>
</div>

<!-- Botones -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Control de Pedidos —
                    Suministros</strong>
            </div>
            <div class="panel-body">

                <div class="pull-right">
                    <a href="12-cat_producto_a" class="btn btn-default">
                        <span class="glyphicon-btn-s glyphicon-th-list"></span> Catálogo de Productos
                    </a>
                    <a href="12-control_pendientes_a" class="btn btn-default">
                        <span class="glyphicon-btn-s glyphicon-inbox"></span> Pedidos Pendientes
                    </a>
                    <a href="12-control_requisiciones_a" class="btn btn-default">
                        <span class="glyphicon-btn-s glyphicon-list-alt"></span> Requisiciones de Lugares
                    </a>
                </div>
                <div class="pull-left">
                    <a href="12-add_pedido_tabla_a" class="btn btn-primary">
                        <span class="glyphicon-btn-s glyphicon-plus"></span> Nuevo Pedido
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Tabla de pedidos -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon-panel glyphicon-shopping-cart"></span> Pedidos</strong>
                <div class="pull-right">
                    <?php echo $total_filtrado; ?> resultado<?php echo $total_filtrado === 1 ? '' : 's'; ?>
                </div>
            </div>
            <div class="panel-body">
                <form method="GET" action="12-control_pedidos_a" class="form-inline">
                    <div class="form-group">
                        <label>Buscar:</label>
                        <input type="text" name="buscar" class="form-control"
                            value="<?php echo htmlspecialchars($buscar_f, ENT_QUOTES); ?>"
                            placeholder="Folio, descripción o requisición">
                    </div>
                    <div class="form-group" style="margin-left:8px;">
                        <label>Estado:</label>
                        <select name="estado" class="form-control">
                            <option value="">Todos</option>
                            <?php for ($e = 1; $e <= 4; $e++): ?>
                            <option value="<?php echo $e; ?>"
                                <?php echo (string)$estado_f === (string)$e ? 'selected' : ''; ?>>
                                <?php echo $estados[$e]; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="pull-right">
                        <?php if ($estado_f !== '' || $buscar_f !== ''): ?>
                        <a href="12-control_pedidos_a" class="btn btn-default" style="margin-left:4px;">Limpiar</a>
                        <?php endif; ?>
                        <input type="hidden" name="por_pagina" value="<?php echo (int)$por_pagina; ?>">
                        <button type="submit" class="btn btn-primary">
                            <span class="glyphicon-btn-s glyphicon-search"></span> Filtrar
                        </button>
                    </div>
                </form>
            </div>
            <div class="panel-body" style="padding:0;">
                <table class="table table-bordered table-striped table-hover" style="margin:0;">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:4%;">#</th>
                            <th style="width:13%;">Folio</th>
                            <th>Descripción</th>
                            <th class="text-center" style="width:12%;">Requisición</th>
                            <th class="text-center" style="width:11%;">Estado</th>
                            <th class="text-center" style="width:13%;">Fecha</th>
                            <th class="text-center" style="width:12%;">Creado por</th>
                            <th class="text-center" style="width:12%;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($pedidos): $n = $offset + 1; foreach ($pedidos as $p): ?>
                        <tr>
                            <td class="text-center"><?php echo $n++; ?></td>
                            <td><strong><?php echo remove_junk($p['ped_folio']); ?></strong></td>
                            <td><?php echo remove_junk($p['ped_desc']) ?: '<span class="text-muted">—</span>'; ?></td>
                            <td class="text-center">
                                <?php echo $p['ped_req_folio'] ? remove_junk($p['ped_req_folio']) : '<span class="text-muted">—</span>'; ?>
                            </td>
                            <td class="text-center">
                                <span class="label label-<?php echo $badges[$p['ped_estado']]; ?>">
                                    <?php echo $estados[$p['ped_estado']]; ?>
                                </span>
                            </td>
                            <td class="text-center"><?php echo read_date($p['first_mov']); ?></td>
                            <td class="text-center"><?php echo remove_junk($p['user_name']); ?></td>
                            <td class="text-center">
                                <a href="12-view_pedido_a?id=<?php echo (int)$p['id']; ?>" class="btn btn-info btn-xs"
                                    title="Ver detalle" data-toggle="tooltip">
                                    <span class="glyphicon-btn-s glyphicon-search"></span>
                                </a>
                                <?php if ($p['ped_estado'] == '1' || $p['ped_estado'] == '2'): ?>
                                <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" style="display:inline;"
                                    onsubmit="return confirm('¿Cancelar el pedido <?php echo remove_junk($p['ped_folio']); ?>?');">
                                    <input type="hidden" name="action" value="cancel">
                                    <input type="hidden" name="ped_id" value="<?php echo (int)$p['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-xs" title="Cancelar"
                                        data-toggle="tooltip">
                                        <span class="glyphicon-btn-s glyphicon-ban-circle"></span>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr>
                            <td colspan="8" class="text-center">No hay pedidos que coincidan con el filtro.</td>
                        </tr>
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
                                    <option
                                        value="?pagina=<?php echo $p; ?>&por_pagina=<?php echo $por_pagina; ?><?php echo $qs_filtros; ?>"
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
        </div>
    </div>
</div>

<script>
$('#por_pagina').on('change', function() {
    window.location = '?pagina=1&por_pagina=' + $(this).val() + '<?php echo $qs_filtros; ?>';
});
</script>

<?php include_once('layouts/footer.php'); ?>