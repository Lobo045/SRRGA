<?php
$page_title = 'Categorías de Producto';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

$colores = ['default' => 'Gris', 'primary' => 'Morado', 'info' => 'Azul',
            'success' => 'Verde', 'warning' => 'Amarillo', 'danger' => 'Rojo'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = isset($_POST['action']) ? $_POST['action'] : '';

  if ($action === 'add' || $action === 'edit') {
    $nombre = remove_junk(trim($_POST['cat_nombre']));
    $color  = remove_junk($_POST['cat_color']);

    $faltantes = [];
    if (!$nombre) $faltantes[] = 'Nombre';
    if (strlen($nombre) > 50) $faltantes[] = 'Nombre (máx. 50 caracteres)';
    if (!isset($colores[$color])) $faltantes[] = 'Color';

    if (empty($faltantes)) {
      if ($action === 'add') {
        $ok = sum_add_categoria($nombre, $color, $useradd) ? true : false;
        $session->msg($ok ? 's' : 'd', $ok ? 'Categoría agregada correctamente.' : 'Error al agregar la categoría.');
      } else {
        $id = (int)$_POST['cat_id'];
        $ok = $id && sum_update_categoria($id, $nombre, $color, $useradd);
        $session->msg($ok ? 's' : 'd', $ok ? 'Categoría actualizada.' : 'Error al actualizar la categoría.');
      }
    } else {
      $session->msg('w', 'Completa los campos requeridos: ' . implode(', ', $faltantes) . '.');
    }
    redirect('12-control_categorias_a');
  }

  if ($action === 'deactivate') {
    $id = (int)$_POST['cat_id'];
    $en_uso = $id ? sum_categoria_en_uso($id) : 0;
    if ($en_uso > 0) {
      $session->msg('d', "No se puede desactivar: {$en_uso} producto(s) usan esta categoría.");
    } elseif ($id && sum_deactivate_categoria($id)) {
      $session->msg('s', 'Categoría desactivada.');
    } else {
      $session->msg('d', 'Error al desactivar la categoría.');
    }
    redirect('12-control_categorias_a');
  }
}

$categorias = sum_all_categorias();
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<!-- Botones -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-tags"></span> Categorías de Producto</strong>
  </div>
  <div class="panel-body">
    <a href="12-cat_producto_a" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar
    </a>
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalCategoria"
      onclick="modoAgregar()">
      <span class="glyphicon-btn-s glyphicon-plus"></span> Agregar Categoría
    </button>
  </div>
</div></div></div>

<!-- Tabla de categorías -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Categorías Activas</strong>
  </div>
  <div class="panel-body">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th class="text-center" style="width:4%;">#</th>
          <th>Nombre</th>
          <th class="text-center" style="width:15%;">Vista previa</th>
          <th class="text-center" style="width:15%;">Productos que la usan</th>
          <th class="text-center" style="width:15%;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($categorias): $n = 1; foreach ($categorias as $c):
          $en_uso = sum_categoria_en_uso($c['id']);
        ?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td><?php echo remove_junk($c['cat_nombre']); ?></td>
          <td class="text-center">
            <span class="label label-<?php echo remove_junk($c['cat_color']); ?>">
              <?php echo remove_junk($c['cat_nombre']); ?>
            </span>
          </td>
          <td class="text-center"><?php echo $en_uso; ?></td>
          <td class="text-center">
            <button type="button" class="btn btn-warning btn-xs" title="Editar" data-toggle="tooltip"
              onclick="modoEditar(<?php echo (int)$c['id']; ?>, '<?php echo htmlspecialchars(addslashes($c['cat_nombre']), ENT_QUOTES); ?>', '<?php echo $c['cat_color']; ?>')"
              data-toggle="modal" data-target="#modalCategoria">
              <span class="glyphicon-btn-s glyphicon-pencil"></span>
            </button>
            <form method="POST" action="12-control_categorias_a" style="display:inline;"
              onsubmit="return confirm('¿Desactivar esta categoría?');">
              <input type="hidden" name="action" value="deactivate">
              <input type="hidden" name="cat_id" value="<?php echo (int)$c['id']; ?>">
              <button type="submit" class="btn btn-danger btn-xs" title="Desactivar" data-toggle="tooltip"
                <?php echo $en_uso > 0 ? 'disabled' : ''; ?>>
                <span class="glyphicon-btn-s glyphicon-remove"></span>
              </button>
            </form>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="5" class="text-center">No hay categorías registradas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>

<!-- Modal: Agregar / Editar -->
<div class="modal fade" id="modalCategoria" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form method="POST" action="12-control_categorias_a">
        <input type="hidden" name="action" id="cat_action" value="add">
        <input type="hidden" name="cat_id" id="cat_id" value="">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" id="modalCategoriaTitulo">Agregar Categoría</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nombre <span class="text-danger">*</span></label>
            <input type="text" name="cat_nombre" id="cat_nombre" class="form-control" required maxlength="50">
          </div>
          <div class="form-group">
            <label>Color <span class="text-danger">*</span></label>
            <select name="cat_color" id="cat_color" class="form-control" required>
              <?php foreach ($colores as $val => $label): ?>
              <option value="<?php echo $val; ?>"><?php echo $label; ?></option>
              <?php endforeach; ?>
            </select>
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
function modoAgregar() {
  document.getElementById('modalCategoriaTitulo').textContent = 'Agregar Categoría';
  document.getElementById('cat_action').value = 'add';
  document.getElementById('cat_id').value = '';
  document.getElementById('cat_nombre').value = '';
  document.getElementById('cat_color').value = 'default';
}

function modoEditar(id, nombre, color) {
  document.getElementById('modalCategoriaTitulo').textContent = 'Editar Categoría';
  document.getElementById('cat_action').value = 'edit';
  document.getElementById('cat_id').value = id;
  document.getElementById('cat_nombre').value = nombre;
  document.getElementById('cat_color').value = color;
}
</script>

<?php include_once('layouts/footer.php'); ?>
