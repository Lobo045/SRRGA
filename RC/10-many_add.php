<?php
require_once 'includes/load.php'; // conexión a la BD
$page_title = 'Finalizados';

// ====== PROCESAR ACTUALIZACIONES AJAX ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['column'], $_POST['value'])) {
    $id = (int)$_POST['id'];
    $column = $db->escape($_POST['column']);
    $value = $db->escape($_POST['value']);

    $query = "UPDATE formato_almacen SET {$column} = '{$value}' WHERE id = {$id}";
    echo $db->query($query) ? "ok" : "error";
    exit;
}

// ====== MOSTRAR PÁGINA NORMAL ======
$user = current_user();
$place = remove_junk(ucfirst($user['pla_us']));
$select_type = 1;

// Rango
$inicio = isset($_GET['inicio']) ? intval($_GET['inicio']) : 401;
$fin = isset($_GET['fin']) ? intval($_GET['fin']) : 500;

// Consulta registros en base al rango
$query = $db->query("SELECT * FROM formato_almacen WHERE fo_homo BETWEEN {$inicio} AND {$fin}");
$registros = $db->while_loop($query);
?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-12">

    <div class="panel panel-default">
      <div class="panel-headingsolu clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-level-up"></span>
          <span>Documentos Finalizados</span>
        </strong>
        <div class="pull-right">
          <a href="10-control_reception" class="btn btn-danger">
            <span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar
          </a>
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary">
            <span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos
          </a>
        </div>
      </div>

      <div class="mb-3">
        <form method="get" class="form-inline text-center">
          <label>Desde:</label>
          <input type="text" name="inicio" class="mx-2 form-control text-center" value="<?= $inicio ?>" required>
          <label>Hasta:</label>
          <input type="text" name="fin" class="mx-2 form-control text-center" value="<?= $fin ?>" required>
          <button type="submit" class="btn btn-primary btn-sm">Generar</button>
        </form>
      </div>
    </div>

    <div class="panel panel-default">
      <table class="table table-bordered table-striped text-center">
        <thead>
          <tr>
            <th>Numero de Folio</th>
            <th>Folio Sistema</th>
            <th>Folio Único</th>
            <th>Registro</th>
            <th>Precio</th>
            <th>Banca</th>
            <th>Referencia Bancaria</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($registros)): ?>
            <?php foreach ($registros as $row): ?>
              <tr>
                <td><?= remove_junk($row['folio']) ?></td>
                <td contenteditable="true" onBlur="updateData(this, 'folio_sistema', <?= $row['id'] ?>)" onClick="highlightCell(this)"><?= remove_junk($row['folio_sistema']) ?></td>
                <td contenteditable="true" onBlur="updateData(this, 'folio_unico', <?= $row['id'] ?>)" onClick="highlightCell(this)"><?= remove_junk($row['folio_unico']) ?></td>
                <td contenteditable="true" onBlur="updateData(this, 'registro', <?= $row['id'] ?>)" onClick="highlightCell(this)"><?= remove_junk($row['registro']) ?></td>
                <td contenteditable="true" onBlur="updateData(this, 'precio', <?= $row['id'] ?>)" onClick="highlightCell(this)"><?= remove_junk($row['precio']) ?></td>
                <td contenteditable="true" onBlur="updateData(this, 'banca', <?= $row['id'] ?>)" onClick="highlightCell(this)"><?= remove_junk($row['banca']) ?></td>
                <td contenteditable="true" onBlur="updateData(this, 'referencia', <?= $row['id'] ?>)" onClick="highlightCell(this)"><?= remove_junk($row['referencia']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="7">No hay registros en este rango.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

<script>
function highlightCell(cell) {
  cell.style.backgroundColor = "#ffffcc"; // amarillo al editar
}

function updateData(cell, column, id) {
  const value = cell.innerText;
  cell.style.backgroundColor = "#fff"; // restaurar color

  fetch("", { // mismo archivo
    method: "POST",
    headers: {"Content-Type": "application/x-www-form-urlencoded"},
    body: `id=${id}&column=${column}&value=${encodeURIComponent(value)}`
  })
  .then(r => r.text())
  .then(resp => {
    if (resp.trim() !== "ok") {
      alert("Error al guardar: " + resp);
    }
  })
  .catch(() => alert("Error en la conexión."));
}
</script>

<?php include_once('layouts/footer.php'); ?>
