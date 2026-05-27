<?php
require_once 'includes/load.php'; // conexión a la BD
$page_title = 'Finalizados';

// ====== CONFIGURACIONES ======
$por_pagina = isset($_GET['por_pagina']) ? intval($_GET['por_pagina']) : 10;
$pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
$select_type      = $_GET['select_type'];
$user             = current_user();
$place          = $user['pla_us'];
// $today          = date("Y-m-d H:i:s");
$unic_format = ["FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO",  "FORMATO ÚNICO EXCENTO"];
$formatoUnicoPrecio = ["",70, NULL, 117];

$fecha = date('Y/m/d');

$data_2      = $_GET['data_2'];
$data_3      = $_GET['data_3'];
$data_4      = $_GET['data_4'];
$data_5      = $_GET['data_5'];
$data_6      = $_GET['data_6'];
$data_23      = $_GET['data_23'];
$data_16      = $_GET['data_16'];


// ====== GUARDADO AJAX - debe ir ANTES de cualquier redirect ======
if (isset($_POST['action']) && $_POST['action'] === 'bulk_save') {
  $rows = json_decode($_POST['rows'], true);
  if (empty($rows)) { echo "ok"; exit; }

  $place_int       = intval($place);
  $select_type_int = intval($select_type);
  $id_key_format   = intval($_POST['id_key_format'] ?? 0);
  $values          = [];
  $count           = 0;

  foreach ($rows as $row) {
    $fo_homo = intval($row['fo_homo']);
    if (!$fo_homo) continue;

    $date_reg  = $db->escape($row['date_reg']  ?? '');
    $registro  = $db->escape($row['registro']  ?? '');
    $banca     = $db->escape($row['banca']     ?? '');
    $ref       = $db->escape($row['Ref_Banca'] ?? '');
    $date_dept = $db->escape($row['date_dept'] ?? '');
    $fo_sis    = $db->escape($row['fo_sis']    ?? '');
    $fo_uni    = $db->escape($row['fo_uni']    ?? '');
    $registro_int = intval($row['registro'] ?? 0);
    $precio_map   = [1 => 70, 2 => 0, 3 => 117];
    $precio       = array_key_exists($registro_int, $precio_map) ? $precio_map[$registro_int] : 'NULL';

    $values[] = "($fo_homo, $select_type_int, $place_int, '$date_reg', '$registro', $precio, '$banca', '$ref', '$date_dept', '$fo_sis', '$fo_uni')";
    $count++;
  }

  if (empty($values)) { echo "ok"; exit; }

  $db->query("START TRANSACTION");
  $db->query("
    INSERT INTO formato_almacen
      (fo_homo, select_type, lugar, date_reg, registro, precio, banca, Ref_Banca, date_dept, fo_sis, fo_uni)
    VALUES " . implode(',', $values) . "
    ON DUPLICATE KEY UPDATE
      date_reg  = VALUES(date_reg),
      registro  = VALUES(registro),
      precio    = VALUES(precio),
      banca     = VALUES(banca),
      Ref_Banca = VALUES(Ref_Banca),
      date_dept = VALUES(date_dept),
      fo_sis    = VALUES(fo_sis),
      fo_uni    = VALUES(fo_uni)
  ");
  if ($id_key_format > 0) {
    $db->query("UPDATE format_key SET restantes = restantes - $count WHERE id = $id_key_format");
  }
  $db->query("COMMIT");

  echo "ok";
  exit;
}

$ult_res = lookuplast_format($place, $select_type);

$format_info = search_keyFormat($user['pla_us'], $select_type);
if($format_info[0] === NULL){
    $session->msg("d", "NO TIENE NUMEROS DE FOLIO PARA ");
    redirect('10-control_reception_neo?select_type='.$select_type);
}

if(isset($_GET['inicio'])){
$inicio = intval($_GET['inicio']);
}elseif($format_info[0]['ra1_entr'] > $ult_res[0]['fo_homo'] ){
  $inicio = $format_info[0]['ra1_entr'];
}else{
  $inicio = $ult_res[0]['fo_homo'];
}

$fin = isset($_GET['fin']) ? intval($_GET['fin']) : $format_info[0]['ra2_entr'];
$id_key_format = (int)$format_info[0]['id'];


if($ult_res[0]['fo_homo'] > $inicio or $ult_res[0]['fo_homo'] > $fin){
  $session->msg("d", "Folio Emepezar: ".$ult_res[0]['fo_homo']." Folio Inicio: ".$inicio." Folio Final: ".$fin);
  redirect('10-control_reception_neo?select_type='.$select_type);
}

$offset = ($pagina - 1) * $por_pagina;

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?= $page_title ?></title>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <style>
    td[contenteditable="true"] { background: #fff; cursor: text; }
    td[contenteditable="true"]:focus { background: #e8f0fe; outline: none; }
    select.form-select { width: 100%; padding: 3px; }
  </style>
</head>
<?php include_once('layouts/header.php'); ?>

<div class="row">
<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-th"></span>
      <span> Folios de Formato Unico </span>
      </strong>      
      <div class="pull-right">
        <a href="10-control_reception_neo?select_type=<?php echo $select_type ?>" class="btn btn-danger"><span class='glyphicon glyphicon-circle-arrow-left'></span> Cancelar </a>
        <button id="guardarTodo" class="btn btn-success"><span class='glyphicon glyphicon-save'></span> Guardar</button>
      </div>
    </div>

    <table class="table">
      <td class="text-center" style="width: 5%;"></td>
      <td class="text-center" style="width: 5%;">
        <label>Desde:</label>
        <input type="number" name="inicio" class="mx-2 form-control text-center" value="<?= $inicio ?>" disabled> 
      </td>
      <td class="text-center" style="width: 5%;">
        <label>Hasta:</label>
        <input type="number" name="fin" class="mx-2 form-control text-center" value="<?= $fin ?>" disabled  >
      </td>      
      <td class="text-center" style="width: 5%;">
        <label>Total:</label>
        <input type="number" name="fin" class="mx-2 form-control text-center" value="<?= $fin - $inicio + 1 ?>" disabled  >
      </td>
      <td class="text-center" style="width: 5%;"></td>
    </table> 

    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Numero de Folio</th>
          <th>Fecha de Registro</th>
          <!-- <th> No. Cadena de acta:</th> -->
          <th>Tipo de Formato</th>
          <th>Banca</th>
          <th>Referencia Bancaria</th>
          <th>Fecha de Transferencia</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $datos = [];
        $fech_dato = $data_16 ?? '';
        for ($i = $inicio; $i <= $fin; $i++):
          $dato = $datos[$i] ?? [];
        ?>
          <tr>
            <td contenteditable="false" data-campo="fo_homo" data-reg="<?= $i ?>"><?= $i ?? '' ?></td>

            <?php if($select_type === '1' && $dato['registro'] != '2'):?>
              <td>
                <input value="<?php echo $data_16 ?>" type="date" data-campo="date_reg" data-reg="<?= $i ?>" class="form-control fecha-registro" min="2010-01-01" max="2050-12-31" required>
              </td>       
              <td>
                
                <select class="form-control registro-select" data-campo="registro" data-reg="<?= $i ?>" date-reg="<?= $fech_dato ?>">
                  <option value="">-- Seleccionar --</option>
                  <?php 
                  $n = 1;
                  foreach ($unic_format as $op): ?>
                    <option value="<?= $n ?>" <?= ($data_23 ?? '') == $n? 'selected' : '' ?>>
                      <?= htmlspecialchars($op) ?>
                    </option>
                  <?php 
                  $n = $n + 1;
                endforeach; ?>
                </select>
                </td>
                <td contenteditable="true" data-campo="banca" data-reg="<?= $i ?>"><?= $data_4 ?? '' ?></td>
                <td contenteditable="true" data-campo="Ref_Banca" data-reg="<?= $i ?>"><?= $data_5 ?? '' ?></td>
                <td>
                  <input value="<?php echo $data_6 ?>" type="date" data-campo="date_dept" data-reg="<?= $i ?>" class="form-control registro-fecha" min="2010-01-01" max="2050-12-31" required>
                </td>
                </tr>
            <?php elseif($select_type === '1' && $dato['registro'] === '2'):
              $fech_dato = substr( $dato['date_reg'], 0, 10);
              ?>
              <td>
                <input value="<?php echo $fech_dato ?>" type="date" data-campo="date_reg" data-reg="<?= $i ?>" class="form-control fecha-registro" min="2010-01-01" max="2050-12-31" required>
              </td>       
              <td>
                
                <select class="form-control registro-select" data-campo="registro" data-reg="<?= $i ?>" date-reg="<?= $fech_dato ?>">
                  <option value="">-- Seleccionar --</option>
                  <?php 
                  $n = 1;
                  foreach ($unic_format as $op): ?>
                    <option value="<?= $n ?>" <?= ($dato['registro'] ?? '') == $n? 'selected' : '' ?>>
                      <?= htmlspecialchars($op) ?>
                    </option>
                  <?php 
                  $n = $n + 1;
                endforeach; ?>
                </select>
                </td>
                <td contenteditable="false" data-campo="banca" data-reg="<?= $i ?>"><?= $dato['banca'] ?? '' ?></td>
                <td contenteditable="false" data-campo="Ref_Banca" data-reg="<?= $i ?>"><?= $dato['Ref_Banca'] ?? '' ?></td>
                <!-- <td contenteditable="true" data-campo="date_dept" data-reg="<?= $i ?>"><?= $dato['date_dept'] ?? 'AAAA-MM-DD' ?></td> -->
                <td>
                  <input value="<?php echo $dato['date_dept'] ?>" type="date" data-campo="date_dept" data-reg="<?= $i ?>" class="form-control registro-fecha" min="2010-01-01" max="2050-12-31" required>
                </td>
                </tr>
            <?php endif;?>

        <?php endfor; ?>
      </tbody>
    </table>

  </div>
</div>
</div>

<script>
var CHUNK_SIZE = 50;
var ID_KEY_FORMAT = <?= $id_key_format ?>;

function recolectarFilas() {
  var data = [];
  $('tbody tr').each(function() {
    var row = {};
    var tr = $(this);
    row.fo_homo = tr.find('[data-campo="fo_homo"]').text().trim();
    tr.find('[contenteditable="true"]').each(function() {
      row[$(this).data('campo')] = $(this).text().trim();
    });
    tr.find('input[data-campo]').each(function() {
      row[$(this).data('campo')] = $(this).val();
    });
    tr.find('select[data-campo]').each(function() {
      row[$(this).data('campo')] = $(this).val();
    });
    data.push(row);
  });
  return data;
}

function enviarChunk(chunks, index, onComplete, onError) {
  if (index >= chunks.length) { onComplete(); return; }

  var total = chunks.length;
  $('#progreso').text('Guardando bloque ' + (index + 1) + ' de ' + total + '...');

  $.ajax({
    url: '',
    method: 'POST',
    timeout: 30000,
    data: { action: 'bulk_save', rows: JSON.stringify(chunks[index]), id_key_format: ID_KEY_FORMAT },
    success: function(res) {
      if (res.trim() === 'ok') {
        enviarChunk(chunks, index + 1, onComplete, onError);
      } else {
        // reintento automático una vez
        $.ajax({
          url: '', method: 'POST', timeout: 30000,
          data: { action: 'bulk_save', rows: JSON.stringify(chunks[index]), id_key_format: ID_KEY_FORMAT },
          success: function(res2) {
            if (res2.trim() === 'ok') enviarChunk(chunks, index + 1, onComplete, onError);
            else onError('Error en bloque ' + (index + 1));
          },
          error: function() { onError('Error de conexión en bloque ' + (index + 1)); }
        });
      }
    },
    error: function() {
      // reintento automático una vez
      setTimeout(function() {
        $.ajax({
          url: '', method: 'POST', timeout: 30000,
          data: { action: 'bulk_save', rows: JSON.stringify(chunks[index]), id_key_format: ID_KEY_FORMAT },
          success: function(res2) {
            if (res2.trim() === 'ok') enviarChunk(chunks, index + 1, onComplete, onError);
            else onError('Error en bloque ' + (index + 1));
          },
          error: function() { onError('Error de conexión en bloque ' + (index + 1)); }
        });
      }, 3000);
    }
  });
}

$('#guardarTodo').on('click', function(e) {
  e.preventDefault();
  var btn = $(this);
  btn.prop('disabled', true).text('Guardando...');
  $('<span id="progreso" class="label label-info" style="margin-left:10px;font-size:13px;"></span>').insertAfter(btn);

  var data = recolectarFilas();

  // Partir en chunks de CHUNK_SIZE
  var chunks = [];
  for (var i = 0; i < data.length; i += CHUNK_SIZE) {
    chunks.push(data.slice(i, i + CHUNK_SIZE));
  }

  enviarChunk(chunks, 0,
    function() {
      $('#progreso').text('¡Guardado completo!').removeClass('label-info').addClass('label-success');
      setTimeout(function() {
        window.location.href = "10-control_reception_neo?select_type=<?= $select_type ?>";
      }, 800);
    },
    function(msg) {
      $('#progreso').text(msg).removeClass('label-info').addClass('label-danger');
      btn.prop('disabled', false).text('Guardar');
    }
  );
});
</script>

<?php include_once('layouts/footer.php'); ?>
</html>
