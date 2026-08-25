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

// ── Guardar ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = remove_junk(ucfirst($_POST['prod_nombre']));
  $clave  = remove_junk(strtoupper($_POST['prod_clave']));
  $precio = (float)$_POST['prod_precio'];
  $tipo   = (int)$_POST['prod_tipo'];
  $unidad = remove_junk($_POST['prod_unidad']);
  $desc   = remove_junk($_POST['prod_desc']);

  $tipo_valido = false;
  foreach ($categorias as $c) {
    if ((int)$c['id'] === $tipo) { $tipo_valido = true; break; }
  }

  if ($nombre && $tipo_valido && $unidad) {
    if (sum_update_producto($id, $nombre, $clave, $precio, $desc, $tipo, $unidad, $useradd)) {
      $session->msg('s', 'Producto actualizado correctamente.');
    } else {
      $session->msg('d', 'Error al actualizar el producto.');
    }
  } else {
    $session->msg('w', 'Completa todos los campos requeridos.');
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

<?php include_once('layouts/footer.php'); ?>