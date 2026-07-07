<?php
$page_title = 'Cargar Stock Inicial';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

use PhpOffice\PhpSpreadsheet\IOFactory;

$expected_headers = ['prod_nombre', 'prod_clave', 'prod_precio', 'prod_tipo', 'prod_unidad', 'cantidad'];
$tipos_labels     = ['', 'Papelería', 'Limpieza', 'Consumible/Otro'];
$tipo_map = [
  'papelería'        => 1, 'papeleria'        => 1,
  'limpieza'         => 2,
  'consumible/otro'  => 3, 'consumible / otro' => 3,
];

$vista   = 'form';
$nuevos  = [];
$actualizar = [];
$errores = [];

// ── Cancelar (limpiar vista previa pendiente) ────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancelar') {
  unset($_SESSION['stock_import_preview']);
  redirect('12-cargar_stock_a');
}

// ── Confirmar: guardar en base de datos lo ya validado ───────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'confirmar') {
  $pendiente = $_SESSION['stock_import_preview'] ?? null;
  unset($_SESSION['stock_import_preview']);

  if (!$pendiente || (empty($pendiente['nuevos']) && empty($pendiente['actualizar']))) {
    $session->msg('d', 'No hay una carga pendiente por confirmar. Sube el archivo de nuevo.');
    redirect('12-cargar_stock_a');
  }

  $n_nuevos = 0;
  foreach ($pendiente['nuevos'] as $fila) {
    $prod_id = (int)sum_add_producto($fila['nombre'], $fila['clave'], $fila['precio'], '', $fila['tipo'], $fila['unidad'], $useradd);
    if ($prod_id) {
      sum_update_stock_add($prod_id, $fila['cantidad']);
      $n_nuevos++;
    }
  }

  $n_actualizados = 0;
  foreach ($pendiente['actualizar'] as $fila) {
    $ok = sum_update_producto($fila['id'], $fila['nombre'], $fila['clave'], $fila['precio'], $fila['desc_actual'], $fila['tipo'], $fila['unidad'], $useradd);
    if ($ok) {
      sum_update_stock_add($fila['id'], $fila['cantidad']);
      $n_actualizados++;
    }
  }

  sum_log('rc_sum_productos', 0, 'CARGA_MASIVA_STOCK', "{$n_nuevos} nuevos, {$n_actualizados} actualizados", $useradd);

  $session->msg('s', "Carga completada: {$n_nuevos} productos nuevos, {$n_actualizados} actualizados.");
  redirect('12-cat_producto_a');
}

// ── Subir y validar (vista previa, no guarda nada todavía) ───────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'preview') {
  if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
    $session->msg('d', 'No se pudo subir el archivo. Intenta de nuevo.');
    redirect('12-cargar_stock_a');
  }

  try {
    $spreadsheet = IOFactory::load($_FILES['excel_file']['tmp_name']);
  } catch (Exception $e) {
    $session->msg('d', 'El archivo no se pudo leer. Verifica que sea un Excel válido (.xlsx, .xls o .csv).');
    redirect('12-cargar_stock_a');
  }

  $rows = $spreadsheet->getActiveSheet()->toArray();

  if (empty($rows)) {
    $session->msg('d', 'El archivo está vacío.');
    redirect('12-cargar_stock_a');
  }

  $header = array_map(function ($h) { return strtolower(trim((string)$h)); }, array_slice($rows[0], 0, 6));
  if ($header !== $expected_headers) {
    $session->msg('d', 'Los encabezados del archivo no coinciden con la plantilla. Se esperaba: ' . implode(', ', $expected_headers) . '.');
    redirect('12-cargar_stock_a');
  }

  for ($i = 1; $i < count($rows); $i++) {
    $row = $rows[$i];
    if (empty(array_filter($row, function ($v) { return trim((string)$v) !== ''; }))) {
      continue; // fila totalmente vacía, se ignora sin error
    }

    $num_fila = $i + 1; // número de fila tal como se ve en Excel (incluye encabezado)
    $nombre     = trim((string)($row[0] ?? ''));
    $clave      = trim((string)($row[1] ?? ''));
    // Quitar comas de separador de miles (ej. "1,300.00") antes de validar como numérico
    $precio_raw = str_replace(',', '', trim((string)($row[2] ?? '')));
    $tipo_raw   = trim((string)($row[3] ?? ''));
    $unidad     = trim((string)($row[4] ?? ''));
    $cant_raw   = str_replace(',', '', trim((string)($row[5] ?? '')));

    $fila_errores = [];

    if ($nombre === '') $fila_errores[] = 'nombre vacío';
    if (strlen($nombre) > 150) $fila_errores[] = 'nombre demasiado largo (máx. 150 caracteres)';
    if (strlen($clave) > 14) $fila_errores[] = 'clave demasiado larga (máx. 14 caracteres)';
    if ($precio_raw === '' || !is_numeric($precio_raw) || (float)$precio_raw < 0) {
      $fila_errores[] = 'precio inválido';
    }

    $tipo = $tipo_map[mb_strtolower($tipo_raw, 'UTF-8')] ?? null;
    if ($tipo === null) $fila_errores[] = "tipo \"{$tipo_raw}\" no reconocido";

    if ($unidad === '') $fila_errores[] = 'unidad vacía';
    if ($cant_raw === '' || !is_numeric($cant_raw) || (int)$cant_raw < 0) {
      $fila_errores[] = 'cantidad inválida';
    }

    if (!empty($fila_errores)) {
      $errores[] = ['fila' => $num_fila, 'motivo' => implode('; ', $fila_errores)];
      continue;
    }
    
    $data = [
      'fila'     => $num_fila,
      'nombre'   => $nombre,
      'clave'    => $clave,
      'precio'   => (float)$precio_raw,
      'tipo'     => $tipo,
      'unidad'   => strtolower($unidad),
      'cantidad' => (int)$cant_raw,
    ];

    $existente = sum_find_producto_by_clave($clave);
    if ($existente) {
      $data['id']          = (int)$existente['id'];
      $data['desc_actual'] = $existente['prod_desc'];
      $actualizar[] = $data;
    } else {
      $nuevos[] = $data;
    }
  }

  $_SESSION['stock_import_preview'] = [
    'nuevos'     => $nuevos,
    'actualizar' => $actualizar,
    'errores'    => $errores,
  ];
  $vista = 'preview';
}

// ── GET normal: descartar cualquier vista previa vieja ───────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  unset($_SESSION['stock_import_preview']);
}
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<!-- Botones -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-upload"></span> Cargar Stock Inicial</strong>
    <div class="pull-right">
      <a href="12-cat_producto_a" class="btn btn-default">
        <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar
      </a>
    </div>
  </div>
  <div class="panel-body">
    <a href="12-plantilla_stock_a" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-download-alt"></span> Descargar Plantilla
    </a>
  </div>
</div></div></div>

<?php if ($vista === 'preview'): ?>

<!-- Vista previa -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-eye-open"></span> Vista Previa</strong>
  </div>
  <div class="panel-body">
    <p>
      <span class="label label-success"><?php echo count($nuevos); ?> nuevos</span>
      <span class="label label-info"><?php echo count($actualizar); ?> actualizados</span>
      <span class="label label-danger"><?php echo count($errores); ?> con error</span>
    </p>

    <?php if ($nuevos): ?>
    <h4>Productos nuevos</h4>
    <table class="table table-bordered table-striped">
      <thead>
        <tr><th>Fila</th><th>Nombre</th><th>Clave</th><th>Precio</th><th>Tipo</th><th>Unidad</th><th>Cantidad</th></tr>
      </thead>
      <tbody>
        <?php foreach ($nuevos as $f): ?>
        <tr>
          <td><?php echo (int)$f['fila']; ?></td>
          <td><?php echo htmlspecialchars($f['nombre'], ENT_QUOTES); ?></td>
          <td><?php echo htmlspecialchars($f['clave'], ENT_QUOTES) ?: '<span class="text-muted">—</span>'; ?></td>
          <td>$<?php echo number_format($f['precio'], 2); ?></td>
          <td><?php echo $tipos_labels[$f['tipo']]; ?></td>
          <td><?php echo htmlspecialchars($f['unidad'], ENT_QUOTES); ?></td>
          <td><strong><?php echo (int)$f['cantidad']; ?></strong></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>

    <?php if ($actualizar): ?>
    <h4>Productos que se actualizarán (la cantidad se suma a su stock actual)</h4>
    <table class="table table-bordered table-striped">
      <thead>
        <tr><th>Fila</th><th>Nombre</th><th>Clave</th><th>Precio</th><th>Tipo</th><th>Unidad</th><th>Cantidad a sumar</th></tr>
      </thead>
      <tbody>
        <?php foreach ($actualizar as $f): ?>
        <tr>
          <td><?php echo (int)$f['fila']; ?></td>
          <td><?php echo htmlspecialchars($f['nombre'], ENT_QUOTES); ?></td>
          <td><?php echo htmlspecialchars($f['clave'], ENT_QUOTES); ?></td>
          <td>$<?php echo number_format($f['precio'], 2); ?></td>
          <td><?php echo $tipos_labels[$f['tipo']]; ?></td>
          <td><?php echo htmlspecialchars($f['unidad'], ENT_QUOTES); ?></td>
          <td><strong>+<?php echo (int)$f['cantidad']; ?></strong></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>

    <?php if ($errores): ?>
    <h4>Filas con error (no se guardarán)</h4>
    <table class="table table-bordered table-striped">
      <thead>
        <tr><th style="width:10%;">Fila</th><th>Motivo</th></tr>
      </thead>
      <tbody>
        <?php foreach ($errores as $e): ?>
        <tr>
          <td><?php echo (int)$e['fila']; ?></td>
          <td class="text-danger"><?php echo htmlspecialchars($e['motivo'], ENT_QUOTES); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

  <div class="panel-footer text-right">
    <form method="POST" action="12-cargar_stock_a" style="display:inline;">
      <input type="hidden" name="action" value="cancelar">
      <button type="submit" class="btn btn-default">Cancelar</button>
    </form>
    <?php if ($nuevos || $actualizar): ?>
    <form method="POST" action="12-cargar_stock_a" style="display:inline;">
      <input type="hidden" name="action" value="confirmar">
      <button type="submit" class="btn btn-primary">
        <span class="glyphicon-btn-s glyphicon-ok"></span> Confirmar Carga
      </button>
    </form>
    <?php endif; ?>
  </div>
</div></div></div>

<?php else: ?>

<!-- Instrucciones -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-info-sign"></span> Formato Esperado</strong>
  </div>
  <div class="panel-body">
    <p>La primera fila del Excel debe traer exactamente estos encabezados, en este orden. Si no tienes el archivo listo, descarga la plantilla en blanco de arriba.</p>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>prod_nombre</th>
          <th>prod_clave</th>
          <th>prod_precio</th>
          <th>prod_tipo</th>
          <th>prod_unidad</th>
          <th>cantidad</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Obligatorio</td>
          <td>Opcional</td>
          <td>Obligatorio, numérico</td>
          <td>Obligatorio: Papelería, Limpieza o Consumible/Otro</td>
          <td>Obligatorio (ej. pieza, caja, paquete…)</td>
          <td>Obligatorio, numérico (0 en adelante)</td>
        </tr>
      </tbody>
    </table>
    <p class="text-muted">Si la clave de una fila ya existe en el catálogo, ese producto se actualiza y la cantidad se suma a su stock actual. Si no existe (o viene vacía), se crea un producto nuevo.</p>
  </div>
</div></div></div>

<!-- Subir archivo -->
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-upload"></span> Subir Archivo</strong>
  </div>
  <form method="POST" action="12-cargar_stock_a" enctype="multipart/form-data">
    <input type="hidden" name="action" value="preview">
    <div class="panel-body">
      <div class="form-group">
        <label>Archivo Excel <small class="text-muted">(.xlsx, .xls o .csv)</small></label>
        <input type="file" name="excel_file" class="form-control" accept=".xlsx,.xls,.csv" required>
      </div>
    </div>
    <div class="panel-footer text-right">
      <button type="submit" class="btn btn-primary">
        <span class="glyphicon-btn-s glyphicon-eye-open"></span> Subir y Revisar
      </button>
    </div>
  </form>
</div></div></div>

<?php endif; ?>

<?php include_once('layouts/footer.php'); ?>
