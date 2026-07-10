<?php
$page_title = 'Editar Producto';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

$id      = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$producto = $id ? get_prod_by_id($id) : null;

if (!$producto) {
  $session->msg('d', 'Producto no encontrado.');
  redirect('12-cat_producto_a');
}

$categorias = sum_all_categorias();
$unidades = ['pieza', 'caja', 'paquete', 'litro', 'kilogramo', 'rollo', 'par', 'bolsa', 'frasco'];
$unidad_labels = ['pieza' => 'Pieza', 'caja' => 'Caja', 'paquete' => 'Paquete',
                  'litro' => 'Litro', 'kilogramo' => 'Kilogramo', 'rollo' => 'Rollo',
                  'par' => 'Par', 'bolsa' => 'Bolsa', 'frasco' => 'Frasco'];

$ya_era_doble_unidad = (int)$producto['prod_piezas_caja'] > 1;
$stock_actual         = sum_stock_by_producto($id);

// ── Guardar ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = remove_junk(ucfirst($_POST['prod_nombre']));
  $clave  = remove_junk(strtoupper($_POST['prod_clave']));
  $precio = (float)$_POST['prod_precio'];
  $tipo   = (int)$_POST['prod_tipo'];
  $unidad = remove_junk($_POST['prod_unidad']);
  $desc   = remove_junk($_POST['prod_desc']);

  $doble_unidad = isset($_POST['doble_unidad']) && $_POST['doble_unidad'] === '1';
  $piezas_caja  = $doble_unidad ? (int)$_POST['prod_piezas_caja'] : null;
  $unidad_pieza = $doble_unidad ? remove_junk(strtolower($_POST['prod_unidad_pieza'])) : null;
  $cajas_iniciales = (!$ya_era_doble_unidad && $doble_unidad) ? (int)($_POST['cajas_iniciales'] ?? 0) : 0;

  $tipo_valido = false;
  foreach ($categorias as $c) {
    if ((int)$c['id'] === $tipo) { $tipo_valido = true; break; }
  }

  $errores = [];
  if (!$nombre || !$tipo_valido || !$unidad) $errores[] = 'Completa todos los campos requeridos.';
  if ($doble_unidad && $piezas_caja < 2) $errores[] = 'Piezas por caja debe ser al menos 2.';
  if ($doble_unidad && !$unidad_pieza) $errores[] = 'Selecciona la unidad de pieza.';
  if ($cajas_iniciales > 0 && ($cajas_iniciales * $piezas_caja) > $stock_actual) {
    $errores[] = "No puedes marcar más cajas cerradas ({$cajas_iniciales} × {$piezas_caja} = " . ($cajas_iniciales * $piezas_caja) . ") de las que el stock actual permite ({$stock_actual}).";
  }

  if (empty($errores)) {
    if (sum_update_producto($id, $nombre, $clave, $precio, $desc, $tipo, $unidad, $useradd, $piezas_caja, $unidad_pieza)) {
      if ($cajas_iniciales > 0) {
        sum_migrar_stock_a_cajas($id, $cajas_iniciales, $piezas_caja);
      }
      $session->msg('s', 'Producto actualizado correctamente.');
    } else {
      $session->msg('d', 'Error al actualizar el producto.');
    }
  } else {
    $session->msg('w', implode(' ', $errores));
  }
  redirect('12-cat_producto_a');
}
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<form method="POST" action="<?php echo $_SERVER['PHP_SELF'] . '?id=' . $id; ?>">
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-pencil"></span> Editar Producto</strong>
    </div>

    <div class="panel-body">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label>Nombre <span class="text-danger">*</span></label>
            <input type="text" name="prod_nombre" class="form-control" required maxlength="150"
              value="<?php echo htmlspecialchars($producto['prod_nombre'], ENT_QUOTES); ?>">
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label>Clave</label>
            <input type="text" name="prod_clave" class="form-control" maxlength="14"
              placeholder="Ej: ABC123"
              value="<?php echo htmlspecialchars($producto['prod_clave'], ENT_QUOTES); ?>">
          </div>
        </div>
        <div class="col-md-2">
          <div class="form-group">
            <label>Precio</label>
            <input type="number" name="prod_precio" class="form-control" min="0" step="0.01"
              value="<?php echo number_format((float)$producto['prod_precio'], 2, '.', ''); ?>">
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label>Tipo <span class="text-danger">*</span></label>
            <select name="prod_tipo" class="form-control" required>
              <?php foreach ($categorias as $c): ?>
              <option value="<?php echo (int)$c['id']; ?>" <?php echo $producto['prod_tipo'] == $c['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($c['cat_nombre'], ENT_QUOTES); ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label>Unidad de medida <span class="text-danger">*</span></label>
            <select name="prod_unidad" class="form-control" required>
              <?php foreach ($unidad_labels as $val => $label): ?>
              <option value="<?php echo $val; ?>" <?php echo $producto['prod_unidad'] === $val ? 'selected' : ''; ?>>
                <?php echo $label; ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>Descripción</label>
            <textarea name="prod_desc" class="form-control" rows="2" maxlength="300"><?php echo htmlspecialchars($producto['prod_desc'], ENT_QUOTES); ?></textarea>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            <label>
              <input type="checkbox" id="edit_doble_unidad" name="doble_unidad" value="1"
                <?php echo $ya_era_doble_unidad ? 'checked' : ''; ?>
                onchange="toggleDobleUnidad(this.checked)">
              Se compra por caja, se reparte por pieza
            </label>
          </div>
        </div>
      </div>
      <div class="row" id="edit_doble_unidad_campos" style="<?php echo $ya_era_doble_unidad ? '' : 'display:none;'; ?>">
        <div class="col-md-3">
          <div class="form-group">
            <label>Piezas por caja</label>
            <input type="number" name="prod_piezas_caja" class="form-control" min="2"
              value="<?php echo $ya_era_doble_unidad ? (int)$producto['prod_piezas_caja'] : ''; ?>">
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label>Unidad de pieza</label>
            <select class="form-control" name="prod_unidad_pieza">
              <?php foreach ($unidad_labels as $val => $label): if ($val === 'caja') continue; ?>
              <option value="<?php echo $val; ?>" <?php echo $producto['prod_unidad_pieza'] === $val ? 'selected' : ($val === 'pieza' && !$producto['prod_unidad_pieza'] ? 'selected' : ''); ?>><?php echo $label; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <?php if (!$ya_era_doble_unidad && $stock_actual > 0): ?>
        <div class="col-md-6" id="cajas_iniciales_bloque" style="display:none;">
          <div class="form-group">
            <label>De las <?php echo (int)$stock_actual; ?> unidades que ya hay en stock, ¿cuántas son cajas cerradas? <small class="text-muted">(opcional)</small></label>
            <input type="number" name="cajas_iniciales" class="form-control" min="0" value="0">
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel-footer text-right">
      <a href="12-cat_producto_a" class="btn btn-default">
        <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Cancelar
      </a>
      <button type="submit" class="btn btn-warning">
        <span class="glyphicon-btn-s glyphicon-ok"></span> Actualizar
      </button>
    </div>

  </div></div></div>
</form>

<script>
var yaEraDobleUnidad = <?php echo $ya_era_doble_unidad ? 'true' : 'false'; ?>;
function toggleDobleUnidad(checked) {
  document.getElementById('edit_doble_unidad_campos').style.display = checked ? '' : 'none';
  var bloqueCajas = document.getElementById('cajas_iniciales_bloque');
  if (bloqueCajas) {
    bloqueCajas.style.display = (checked && !yaEraDobleUnidad) ? '' : 'none';
  }
}
</script>

<?php include_once('layouts/footer.php'); ?>