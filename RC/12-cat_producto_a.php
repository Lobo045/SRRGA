<?php
$page_title = 'Catálogo de Productos';
require_once('includes/load.php');
page_require_level(9);

$user      = current_user();
$useradd   = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

$categorias = sum_all_categorias();
$tipos = [''];
$badge = [''];
foreach ($categorias as $c) {
  $tipos[$c['id']] = $c['cat_nombre'];
  $badge[$c['id']] = $c['cat_color'];
}

$unidad_labels = ['pieza' => 'Pieza', 'caja' => 'Caja', 'paquete' => 'Paquete',
                  'litro' => 'Litro', 'kilogramo' => 'Kilogramo', 'rollo' => 'Rollo',
                  'par' => 'Par', 'bolsa' => 'Bolsa', 'frasco' => 'Frasco'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = isset($_POST['action']) ? $_POST['action'] : '';

  if ($action === 'add') {
    $nombre = remove_junk(ucfirst($_POST['prod_nombre']));
    $clave  = remove_junk($_POST['prod_clave']);
    $precio = (float)$_POST['prod_precio'];
    $desc   = remove_junk($_POST['prod_desc']);
    $tipo   = (int)$_POST['prod_tipo'];
    $unidad_v = remove_junk(strtolower($_POST['prod_unidad']));

    $doble_unidad = isset($_POST['doble_unidad']) && $_POST['doble_unidad'] === '1';
    $piezas_caja  = $doble_unidad ? (int)$_POST['prod_piezas_caja'] : null;
    $unidad_pieza = $doble_unidad ? remove_junk(strtolower($_POST['prod_unidad_pieza'])) : null;

    $faltantes = [];
    if (!$nombre) $faltantes[] = 'Nombre';
    if (!isset($tipos[$tipo])) $faltantes[] = 'Tipo';
    if (!$unidad_v) $faltantes[] = 'Unidad de medida';
    if ($_POST['prod_precio'] === '' || $precio < 0) $faltantes[] = 'Precio';
    if ($doble_unidad && $piezas_caja < 2) $faltantes[] = 'Piezas por caja (mínimo 2)';
    if ($doble_unidad && !$unidad_pieza) $faltantes[] = 'Unidad de pieza';

    if (empty($faltantes)) {
      if (sum_add_producto($nombre, $clave, $precio, $desc, $tipo, $unidad_v, $useradd, $piezas_caja, $unidad_pieza)) {
        $session->msg('s', 'Producto agregado correctamente.');
      } else {
        $session->msg('d', 'Error al agregar el producto.');
      }
    } else {
      $session->msg('w', 'Completa los campos requeridos: ' . implode(', ', $faltantes) . '.');
    }
    redirect('12-cat_producto_a');
  }

  if ($action === 'edit') {
    $id     = (int)$_POST['prod_id'];
    $nombre = remove_junk(ucfirst($_POST['prod_nombre']));
    $clave  = remove_junk($_POST['prod_clave']);
    $precio = (float)$_POST['prod_precio'];
    $desc   = remove_junk($_POST['prod_desc']);
    $tipo   = (int)$_POST['prod_tipo'];
    $unidad_v = remove_junk(strtolower($_POST['prod_unidad']));

    $faltantes = [];
    if (!$id) $faltantes[] = 'ID de producto';
    if (!$nombre) $faltantes[] = 'Nombre';
    if (!isset($tipos[$tipo])) $faltantes[] = 'Tipo';
    if (!$unidad_v) $faltantes[] = 'Unidad de medida';
    if ($_POST['prod_precio'] === '' || $precio < 0) $faltantes[] = 'Precio';

    if (empty($faltantes)) {
      if (sum_update_producto($id, $nombre, $clave, $precio, $desc, $tipo, $unidad_v, $useradd)) {
        $session->msg('s', 'Producto actualizado.');
      } else {
        $session->msg('d', 'Error al actualizar el producto.');
      }
    } else {
      $session->msg('w', 'Completa los campos requeridos: ' . implode(', ', $faltantes) . '.');
    }
    redirect('12-cat_producto');
  }

  if ($action === 'deactivate') {
    $id = (int)$_POST['prod_id'];
    if ($id && sum_deactivate_producto($id)) {
      $session->msg('s', 'Producto desactivado.');
    } else {
      $session->msg('d', 'Error al desactivar el producto.');
    }
    redirect('12-cat_producto');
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
    <strong><span class="glyphicon-panel glyphicon-th-list"></span><span> Catálogo de Productos — Suministros</span></strong>
    <div class="pull-right">
      <a href="12-control_pedidos_a" class="btn btn-default">
        <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar
      </a>
    </div>
  </div>
  <div class="panel-body">
    <div class="pull-left">
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAgregar">
        <span class="glyphicon-btn-s glyphicon-plus"></span> Agregar Producto
      </button>
      <a href="12-control_categorias_a" class="btn btn-default">
        <span class="glyphicon-btn-s glyphicon-tags"></span> Categorías
      </a>
    </div>
    <div class="pull-right">
      <a href="12-cargar_stock_a" class="btn btn-default">
        <span class="glyphicon-btn-s glyphicon-upload"></span> Cargar Stock Inicial
      </a>
    </div>
  </div>
</div></div></div>

<!-- Tabla de productos -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span> Productos Activos</span></strong>
  </div>
  <div class="panel-body">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th class="text-center" style="width:4%;">#</th>
          <th>Nombre</th>
          <th class="text-center" style="width:10%;">Clave</th>
          <th class="text-center" style="width:9%;">Precio</th>
          <th class="text-center" style="width:12%;">Tipo</th>
          <th class="text-center" style="width:8%;">Unidad</th>
          <th>Descripción</th>
          <th class="text-center" style="width:12%;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($productos): $n = 1; foreach ($productos as $p): ?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td><?php echo remove_junk($p['prod_nombre']); ?></td>
          <td class="text-center"><?php echo remove_junk($p['prod_clave']); ?></td>
          <td class="text-right">$<?php echo number_format((float)$p['prod_precio'], 2); ?></td>
          <td class="text-center">
            <?php
              echo '<span class="label label-' . ($badge[$p['prod_tipo']] ?? 'default') . '">' . ($tipos[$p['prod_tipo']] ?? '—') . '</span>';
            ?>
          </td>
          <td class="text-center">
            <?php echo isset($unidad_labels[$p['prod_unidad']]) ? $unidad_labels[$p['prod_unidad']] : remove_junk($p['prod_unidad']); ?>
            <?php if ((int)$p['prod_piezas_caja'] > 1): ?>
            <br><small class="text-muted">(<?php echo (int)$p['prod_piezas_caja']; ?> <?php echo remove_junk($p['prod_unidad_pieza']); ?>/<?php echo $unidad_labels[$p['prod_unidad']] ?? remove_junk($p['prod_unidad']); ?>)</small>
            <?php endif; ?>
          </td>
          <td><?php echo remove_junk($p['prod_desc']); ?></td>
          <td class="text-center">
            <a href="12-edit_product?id=<?php echo (int)$p['id'];?>" class="btn btn-warning btn-xs"  title="Editar Registro" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" style="display:inline;"
              onsubmit="return confirm('¿Desactivar este producto?');">
              <input type="hidden" name="action" value="deactivate">
              <input type="hidden" name="prod_id" value="<?php echo (int)$p['id']; ?>">
              <button type="submit" class="btn btn-danger btn-xs" title="Desactivar">
                <span class="glyphicon-btn-s glyphicon-remove"></span>
              </button>
            </form>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="8" class="text-center">No hay productos registrados.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>

<!-- Modal: Agregar -->
<div class="modal fade" id="modalAgregar" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <input type="hidden" name="action" value="add">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Agregar Producto</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nombre <span class="text-danger">*</span></label>
            <input type="text" name="prod_nombre" class="form-control" required maxlength="150">
          </div>
          <div class="form-group">
            <label>Clave</label>
            <input type="text" name="prod_clave" class="form-control" maxlength="14" pattern="[0-9A-Za-z]{0,14}" placeholder="Ej: 12345678901234">
          </div>
          <div class="form-group">
            <label>Precio <span class="text-danger">*</span></label>
            <input type="number" name="prod_precio" class="form-control" step="0.01" min="0" value="0.00" required>
          </div>
          <div class="form-group">
            <label>Tipo <span class="text-danger">*</span></label>
              <select class="form-control" name="prod_tipo" placeholder="Seleccionar" max="200" id='menuSelector' onchange="showSelectedMenu1()" >
              <option value="">[Seleccionar]</option>
              <?php foreach ($categorias as $c): ?>
                <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['cat_nombre'], ENT_QUOTES); ?></option>
              <?php endforeach; ?>
              </select>

          </div>
          <div class="form-group">
            <label>Unidad de medida <span class="text-danger">*</span></label>
            <select class="form-control" name="prod_unidad" required>
              <option value="">[Seleccionar]</option>
              <?php foreach ($unidad_labels as $val => $label): ?>
              <option value="<?php echo $val; ?>"><?php echo $label; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Descripción</label>
            <textarea name="prod_desc" class="form-control" rows="2" maxlength="300"></textarea>
          </div>
          <div class="form-group">
            <label>
              <input type="checkbox" id="add_doble_unidad" name="doble_unidad" value="1"
                onchange="$('#add_doble_unidad_campos').toggle(this.checked);">
              Se compra por caja, se reparte por pieza
            </label>
          </div>
          <div id="add_doble_unidad_campos" style="display:none;">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Piezas por caja</label>
                  <input type="number" name="prod_piezas_caja" class="form-control" min="2" placeholder="Ej: 12">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Unidad de pieza</label>
                  <select class="form-control" name="prod_unidad_pieza">
                    <?php foreach ($unidad_labels as $val => $label): if ($val === 'caja') continue; ?>
                    <option value="<?php echo $val; ?>" <?php echo $val === 'pieza' ? 'selected' : ''; ?>><?php echo $label; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
var unidadCompat = {
  'pieza': '12', 'caja': '14', 'paquete': '9', 'litro': '6', 'kilogramo': '5',
  'rollo': '13', 'par': '11', 'bolsa': '1', 'frasco': '15'
};

$('#modalEditar').on('show.bs.modal', function(e) {
  var btn = $(e.relatedTarget);
  $('#edit_id').val(btn.attr('data-id'));
  $('#edit_nombre').val(btn.attr('data-nombre'));
  $('#edit_clave').val(btn.attr('data-clave'));
  $('#edit_precio').val(btn.attr('data-precio'));
  $('#edit_desc').val(btn.attr('data-desc'));
  $('#edit_tipo').val(btn.attr('data-tipo'));

  var unidadVal = String(btn.attr('data-unidad'));
  if ($('#edit_unidad option[value="' + unidadVal + '"]').length === 0 && unidadCompat[unidadVal]) {
    unidadVal = unidadCompat[unidadVal];
  }
  $('#edit_unidad').val(unidadVal);

  if (!btn.attr('data-id')) {
    console.error('Editar: data-id vacío en el botón clicado', btn[0]);
  }
});
</script>

<?php include_once('layouts/footer.php'); ?>
