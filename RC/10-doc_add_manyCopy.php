<?php
require_once 'includes/load.php'; // tu conexión a la BD

// ====== CONFIGURACIONES ======
$inicio = isset($_GET['inicio']) ? intval($_GET['inicio']) : 401;
$fin = isset($_GET['fin']) ? intval($_GET['fin']) : 500;
$por_pagina = isset($_GET['por_pagina']) ? intval($_GET['por_pagina']) : 10;
$pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
$offset = ($pagina - 1) * $por_pagina;

// ====== GUARDADO AJAX ======
if (isset($_POST['action']) && $_POST['action'] === 'save') {
  $fo_homo = intval($_POST['fo_homo']);
  $campo = $_POST['campo'];
  $valor = $_POST['valor'];

  $check = $db->query("SELECT id FROM formato_almacen WHERE fo_homo = $fo_homo");
  if ($check->num_rows > 0) {
    $db->query("UPDATE formato_almacen SET $campo = '{$db->escape($valor)}' WHERE fo_homo = $fo_homo");
  } else {
    $db->query("INSERT INTO formato_almacen (fo_homo, $campo) VALUES ($fo_homo, '{$db->escape($valor)}')");
  }
  echo "ok";
  exit;
}

// ====== CONSULTA DE DATOS ======
$total_query = $db->query("SELECT COUNT(*) AS total FROM formato_almacen WHERE fo_homo BETWEEN $inicio AND $fin");
$total = $total_query->fetch_assoc()['total'];
$total_paginas = ceil(($fin - $inicio + 1) / $por_pagina);

$inicio_rango = $inicio + $offset;
$fin_rango = min($inicio + $offset + $por_pagina - 1, $fin);

$datos = [];
$result = $db->query("SELECT * FROM formato_almacen WHERE fo_homo BETWEEN $inicio_rango AND $fin_rango");
while ($r = $result->fetch_assoc()) $datos[$r['fo_homo']] = $r;
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editor de Registros Paginado</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    td[contenteditable="true"] { background: #fff; cursor: text; }
    td[contenteditable="true"]:focus { background: #e8f0fe; outline: none; }
  </style>
</head>
<body class="p-4">
  <h3>📄 Registros <?= $inicio ?>–<?= $fin ?> (paginado)</h3>

  <table class="table table-bordered table-hover text-center bg-white">
    <thead class="table-primary">
      <tr>
        <th>#</th>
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
      <?php for ($i = $inicio_rango; $i <= $fin_rango; $i++): 
        $dato = $datos[$i] ?? [];
      ?>
        <tr>
          <td><strong><?= $i ?></strong></td>
          <td contenteditable="false" data-campo="fo_homo" data-reg="<?= $i ?>"><?= $i ?? '' ?></td>
          <td contenteditable="true" data-campo="fo_sis" data-reg="<?= $i ?>"><?= $dato['fo_sis'] ?? '' ?></td>
          <td contenteditable="true" data-campo="fo_uni" data-reg="<?= $i ?>"><?= $dato['fo_uni'] ?? '' ?></td>

          <td contenteditable="true" data-campo="precio" data-reg="<?= $i ?>"><?= $dato['precio'] ?? '' ?></td>
          <td contenteditable="true" data-campo="banca" data-reg="<?= $i ?>"><?= $dato['banca'] ?? '' ?></td>
          <td contenteditable="true" data-campo="Ref_Banca" data-reg="<?= $i ?>"><?= $dato['Ref_Banca'] ?? '' ?></td>
        </tr>
      <?php endfor; ?>
    </tbody>
  </table>

  <!-- PAGINACIÓN -->
  <div class="d-flex justify-content-between align-items-center mt-3">
    <div>
      <label>Registros por página:</label>
      <select id="por_pagina" class="form-select d-inline w-auto">
        <option <?= $por_pagina==10?'selected':'' ?>>10</option>
        <option <?= $por_pagina==20?'selected':'' ?>>20</option>
        <option <?= $por_pagina==50?'selected':'' ?>>50</option>
      </select>
    </div>
    <div>
      <?php for ($p = 1; $p <= $total_paginas; $p++): ?>
        <a href="?pagina=<?= $p ?>&por_pagina=<?= $por_pagina ?>&inicio=<?= $inicio ?>&fin=<?= $fin ?>"
           class="btn btn-sm <?= $p == $pagina ? 'btn-primary' : 'btn-outline-primary' ?>">
          <?= $p ?>
        </a>
      <?php endfor; ?>
    </div>
  </div>

  <script>
  // === Guardado AJAX al salir de una celda ===
  $('td[contenteditable="true"]').on('blur', function() {
    const td = $(this);
    const valor = td.text().trim();
    const campo = td.data('campo');
    const fo_homo = td.data('reg');

    $.post('', { action: 'save', campo, valor, fo_homo }, function(res) {
      if (res.trim() === 'ok') {
        td.css('background', '#d4edda');
        setTimeout(() => td.css('background', '#fff'), 600);
      } else {
        td.css('background', '#f8d7da');
      }
    });
  });

  // === Cambiar cantidad de registros por página ===
//   $('#por_pagina').on('change', function() {
//     const por_pagina = $(this).val();
//     window.location = `?pagina=1&por_pagina=${por_pagina}&inicio=<?= $inicio ?>&fin=<?= $fin ?>`;
//   });
  </script>
</body>
</html>
