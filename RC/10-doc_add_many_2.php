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
$fecha = date('Y/m/d');



$format_info = search_keyFormat($user['pla_us'], $select_type);
if($format_info[0] === NULL){
    $session->msg("d", "NO TIENE NUMEROS DE FOLIO PARA ");
    redirect('10-control_reception_neo?select_type='.$select_type);
}
$ult_res    = lookuplast_format($place, $select_type);
$all_ranges = search_all_keyFormats($place, $select_type);

if(isset($_GET['inicio'])){
$inicio = intval($_GET['inicio']);
}elseif($format_info[0]['ra1_entr'] > $ult_res[0]['fo_homo'] ){
  $inicio = $format_info[0]['ra1_entr'];
}else{
  $inicio = $ult_res[0]['fo_homo'];
}
// $inicio = isset($_GET['inicio']) ? intval($_GET['inicio']) : $ult_res[0]['fo_homo'];

$fin = isset($_GET['fin']) ? intval($_GET['fin']) : $format_info[0]['ra2_entr'];
$id_key_format = (int)$format_info[0]['id'];

$offset = ($pagina - 1) * $por_pagina;

// ====== GUARDADO AJAX ======
if (isset($_POST['action']) && $_POST['action'] === 'save') {
  $fo_homo      = intval($_POST['fo_homo']);
  $campo        = $_POST['campo'];
  $valor        = $_POST['valor'];
  $date_reg     = !empty($_POST['date_reg']) ? $_POST['date_reg'] : $fecha;
  $place_int    = intval($place);
  $select_type_int = intval($select_type);

  $campos_permitidos = ['date_reg', 'registro', 'fo_sis', 'fo_uni', 'precio', 'banca', 'Ref_Banca', 'date_dept'];
  if (!in_array($campo, $campos_permitidos, true)) {
    echo "error";
    exit;
  }

  $db->query("START TRANSACTION");
  $check = $db->query("SELECT id FROM formato_almacen WHERE fo_homo = $fo_homo AND lugar = $place_int AND select_type = $select_type_int FOR UPDATE");
  if ($check->num_rows > 0) {
    $db->query("UPDATE formato_almacen SET $campo = '{$db->escape($valor)}' WHERE fo_homo = $fo_homo AND lugar = $place_int AND select_type = $select_type_int");
  } else {
    if ($campo === 'date_reg') {
      $db->query("INSERT INTO formato_almacen (fo_homo, select_type, lugar, date_reg) VALUES ($fo_homo, $select_type_int, $place_int, '{$db->escape($valor)}')");
    } else {
      $db->query("INSERT INTO formato_almacen (fo_homo, select_type, lugar, date_reg, $campo) VALUES ($fo_homo, $select_type_int, $place_int, CURRENT_TIMESTAMP, '{$db->escape($valor)}')");
    }
    $db->query("UPDATE format_key SET restantes = restantes - 1 WHERE id = $id_key_format");
  }
  $db->query("COMMIT");

  if (($campo === 'registro' || $campo === 'date_reg') && $select_type === '2') {
    if ($campo === 'date_reg') {
      $valor    = $_POST['numb'];
      $date_reg = $_POST['valor'];
    }
    $temp   = lookup_precio_homo($valor, $date_reg);
    $precio = $temp[0][0];
    if ($valor === '22') {
      $db->query("UPDATE formato_almacen SET precio = NULL, fo_sis = NULL, fo_uni = NULL, Banca = NULL, Ref_Banca = NULL, date_dept = NULL WHERE fo_homo = $fo_homo AND lugar = $place_int AND select_type = $select_type_int");
    } else {
      $db->query("UPDATE formato_almacen SET precio = $precio WHERE fo_homo = $fo_homo AND lugar = $place_int AND select_type = $select_type_int");
    }
  }
  if (($campo === 'registro' || $campo === 'date_reg') && $select_type === '1') {
    if ($campo === 'date_reg') {
      $valor = $_POST['numb'];
    }
    $precio = 0;
    if ($valor !== '2') $precio = 70;
    if ($valor === '2') {
      $db->query("UPDATE formato_almacen SET precio = NULL, fo_sis = NULL, fo_uni = NULL, Banca = NULL, Ref_Banca = NULL, date_dept = NULL WHERE fo_homo = $fo_homo AND lugar = $place_int AND select_type = $select_type_int");
    } else {
      $db->query("UPDATE formato_almacen SET precio = $precio WHERE fo_homo = $fo_homo AND lugar = $place_int AND select_type = $select_type_int");
    }
  }
  echo "ok";
  exit;
}

  if(isset($_POST['10-doc_add_many'])){
    $inicio_ofi = remove_junk($db->escape($_POST['inicio'])); //Inicio 
    $fin_ofi = remove_junk($db->escape($_POST['fin'])); // Final 
    $select_type_ofi = remove_junk($db->escape($_POST['select_type'])); // Final 

    if(lookUp_keyValue($select_type, $place, $inicio_ofi, $fin_ofi)){
      
      $session->msg("s", "El documento con el folio {$inicio_ofi} ha sido cancelado");
      redirect('10-doc_add_many?select_type='.$select_type_ofi.'&inicio='.$inicio_ofi.'&fin='.$fin_ofi);

    }else{
      $session->msg("d", "Favor de elegir un rango dentro de {$format_info[0]['ra1_entr']} a {$format_info[0]['ra2_entr']}");
      redirect('10-control_reception_neo?select_type='.$select_type);
    }

 }

// ====== CARGAR DATOS ======
$total_paginas = ceil(($fin - $inicio + 1) / $por_pagina);
$inicio_rango = $inicio + $offset;
$fin_rango = min($inicio + $offset + $por_pagina - 1, $fin);
$datos = [];
$result = $db->query("SELECT * FROM formato_almacen WHERE fo_homo BETWEEN $inicio_rango AND $fin_rango AND (select_type = $select_type AND lugar = $place)");
while ($r = $result->fetch_assoc()) $datos[$r['fo_homo']] = $r;

$registros_posibles = [];
$result_select = $db->query("SELECT id, Name FROM name_doc WHERE id > 0");
while ($r = $result_select->fetch_assoc()) {
  $registros_posibles[] = $r;
}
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
    tr.fila-activa > td { background-color: #eaf4fb !important; }
    .btn-fill-col { margin-left:4px; padding:1px 5px; font-size:11px; line-height:1.4; cursor:pointer; }
  </style>
</head>
<?php include_once('layouts/header.php'); ?>

<div class="row">
<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-th"></span>
      <?php if($select_type === '1'): ?>
      <span>Folios de Formato Unico</span>
      <?php elseif($select_type === '2'): ?>
      <span>Folios de Formato Homologado</span>

      <?php endif ?>

      </strong>      
      <div class="pull-right">
        <?php if(count($all_ranges) > 1): ?>
        <select id="selector-rango" class="form-control" style="display:inline-block;width:auto;margin-right:6px;">
          <?php foreach ($all_ranges as $r):
            $es_activo  = $r['restantes'] > 0;
            $seleccionado = ($r['ra1_entr'] == $inicio && $r['ra2_entr'] == $fin);
            $etiqueta   = $r['ra1_entr'] . ' - ' . $r['ra2_entr'] . ($es_activo ? ' (activo)' : ' (completo)');
          ?>
          <option value="<?= $r['ra1_entr'] ?>-<?= $r['ra2_entr'] ?>" <?= $seleccionado ? 'selected' : '' ?>>
            <?= htmlspecialchars($etiqueta) ?>
          </option>
          <?php endforeach; ?>
        </select>
        <?php endif; ?>
        <?php if($select_type === '1'): ?>
        <a href="10-doc_add_many?select_type=2" class="btn btn-success"><span class='glyphicon glyphicon-retweet'>  </span> Cambiar Formato</a>

        <?php elseif($select_type === '2'): ?>
        <a href="10-doc_add_many?select_type=1" class="btn btn-success"><span class='glyphicon glyphicon-retweet'>  </span> Cambiar Formato</a>

        <?php endif ?>

        <a href="10-control_reception_neo?select_type=<?php echo $select_type ?>" class="btn btn-danger"><span class='glyphicon glyphicon-circle-arrow-left'></span> Regresar </a>
        <a href="10-doc_add_many?select_type=<?php echo $select_type ?>" class="btn btn-success"><span class='glyphicon glyphicon-save'></span> Guardar </a>
      </div>
    </div>
    
    <div class="mb-3 text-center">
    <form method="post" action="10-doc_add_many?select_type=<?php echo $select_type ?>" enctype="multipart/form-data" class="form-inline data-no-loader">
        <label>Desde:</label>
        <input type="number" name="inicio" class="mx-2 form-control text-center" value="<?= $inicio ?>" required> 
        <label>Hasta:</label>
        <input type="number" name="fin" class="mx-2 form-control text-center" value="<?= $fin ?>" required>
        <input type="hidden" name="select_type" value="<?php echo $select_type; ?>">   
        <button type="submit" name="10-doc_add_many" class="btn btn-primary btn-sm data-no-loader"><span class='glyphicon glyphicon-search'></span> Buscar</button>

      </form>
    </div>

    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <?php if($select_type === '1'): ?>
          <th>Numero de Folio</th>
          <th>Fecha de Registro <button class="btn btn-xs btn-default btn-fill-col" data-campo="date_reg" title="Rellenar celdas vacías">↓</button></th>
          <th>Tipo de Formato <button class="btn btn-xs btn-default btn-fill-col" data-campo="registro" title="Rellenar celdas vacías">↓</button></th>
          <th>Banca <button class="btn btn-xs btn-default btn-fill-col" data-campo="banca" title="Rellenar celdas vacías">↓</button></th>
          <th>Referencia Bancaria <button class="btn btn-xs btn-default btn-fill-col" data-campo="Ref_Banca" title="Rellenar celdas vacías">↓</button></th>
          <th>Fecha de Transferencia <button class="btn btn-xs btn-default btn-fill-col" data-campo="date_dept" title="Rellenar celdas vacías">↓</button></th>
          <?php elseif($select_type === '2'): ?>
          <th>Numero de Folio</th>
          <th>Fecha de Registro <button class="btn btn-xs btn-default btn-fill-col" data-campo="date_reg" title="Rellenar celdas vacías">↓</button></th>
          <th>Folio Sistema <button class="btn btn-xs btn-default btn-fill-col" data-campo="fo_sis" title="Rellenar celdas vacías">↓</button></th>
          <th>Folio Unico (Para nacimento EXCENTO)</th>
          <th>Tipo de Formato <button class="btn btn-xs btn-default btn-fill-col" data-campo="registro" title="Rellenar celdas vacías">↓</button></th>
          <th>Precio</th>
          <th>Banca <button class="btn btn-xs btn-default btn-fill-col" data-campo="banca" title="Rellenar celdas vacías">↓</button></th>
          <th>Referencia Bancaria <button class="btn btn-xs btn-default btn-fill-col" data-campo="Ref_Banca" title="Rellenar celdas vacías">↓</button></th>
          <th>Fecha de Transferencia <button class="btn btn-xs btn-default btn-fill-col" data-campo="date_dept" title="Rellenar celdas vacías">↓</button></th>
          <?php endif;?>
        </tr>
      </thead>
      <tbody>
        <?php for ($i = $inicio_rango; $i <= $fin_rango; $i++): 
          $dato = $datos[$i] ?? [];
        ?>
          <tr>
            <td contenteditable="false" data-campo="fo_homo" data-reg="<?= $i ?>"><?= $i ?? '' ?></td>
            <!-- <td contenteditable="true" data-campo="fo_sis" data-reg="<?= $i ?>"><?= $dato['fo_sis'] ?? '' ?></td> -->

            <?php if($select_type === '1' && $dato['registro'] != '2'): 
              $fech_dato = substr( $dato['date_reg'], 0, 10);
              ?>
              <td>
                <input value="<?php echo $fech_dato ?>" type="date" data-campo="date_reg" data-reg="<?= $i ?>" data-numb="<?= $dato['registro']?>" class="form-control fecha-registro" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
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
                <td contenteditable="true" data-campo="banca" data-reg="<?= $i ?>"><?= $dato['banca'] ?? '' ?></td>
                <td contenteditable="true" data-campo="Ref_Banca" data-reg="<?= $i ?>"><?= $dato['Ref_Banca'] ?? '' ?></td>
                <!-- <td contenteditable="true" data-campo="date_dept" data-reg="<?= $i ?>"><?= $dato['date_dept'] ?? 'AAAA-MM-DD' ?></td> -->
                <td>
                  <input value="<?php echo $dato['date_dept'] ?>" type="date" data-campo="date_dept" data-reg="<?= $i ?>" class="form-control registro-fecha" min="2010-01-01" max="2050-12-31" required>
                </td>
                </tr>
            <?php elseif($select_type === '1' && $dato['registro'] === '2'):
              $fech_dato = substr( $dato['date_reg'], 0, 10);
              ?>
              <td>
                <input value="<?php echo $fech_dato ?>" type="date" data-campo="date_reg" data-reg="<?= $i ?>" data-numb="<?= $dato['registro']?>" class="form-control fecha-registro" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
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

            <?php if($select_type === '2' && $dato['registro'] != '22'): 
                $fech_dato = substr( $dato['date_reg'], 0, 10);
                ?>
              <td>
                <input value="<?php echo $fech_dato ?>" type="date" data-campo="date_reg" data-reg="<?= $i ?>" data-numb="<?= $dato['registro']?>" class="form-control fecha-registro" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
              </td>        
              <td contenteditable="true" data-campo="fo_sis" data-reg="<?= $i ?>"><?= $dato['fo_sis'] ?? '' ?></td>
              <td contenteditable="true" data-campo="fo_uni" data-reg="<?= $i ?>"><?= $dato['fo_uni'] ?? '' ?></td>
              <td>
                <select class="form-control registro-select" data-campo="registro" data-reg="<?= $i ?>" data-date="<?= $fech_dato ?>">
                  <option value="">-- Seleccionar --</option>
                  <?php foreach ($registros_posibles as $op): ?>
                    <option value="<?= $op['id'] ?>" <?= ($dato['registro'] ?? '') == $op['id'] ? 'selected' : '' ?>>
                      <?= htmlspecialchars($op['Name']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </td>
              <td contenteditable="true" data-campo="precio" data-reg="<?= $i ?>"><?= $dato['precio'] ?? '' ?></td>
              <td contenteditable="true" data-campo="banca" data-reg="<?= $i ?>"><?= $dato['banca'] ?? '' ?></td>
              <td contenteditable="true" data-campo="Ref_Banca" data-reg="<?= $i ?>"><?= $dato['Ref_Banca'] ?? '' ?></td>
              <!-- <td contenteditable="true" data-campo="date_dept" data-reg="<?= $i ?>"><?= $dato['date_dept'] ?? 'AAAA-MM-DD' ?></td> -->
              <td>
                <input value="<?php echo $dato['date_dept'] ?>" type="date" data-campo="date_dept" data-reg="<?= $i ?>" class="form-control registro-fecha" min="2010-01-01" max="2050-12-31" required>
              </td>
              </tr>
            <?php elseif($select_type === '2' && $dato['registro'] == '22'):
              $fech_dato = substr($dato['date_reg'], 0, 10);
              ?>
              <!-- else for cancaled -->
              <td>
                <input value="<?php echo $fech_dato ?>" type="date" data-campo="date_reg" data-reg="<?= $i ?>" data-numb="<?= $dato['registro']?>" class="form-control fecha-registro" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
              </td>         
              <td contenteditable="false" data-campo="fo_sis" data-reg="<?= $i ?>"><?= $dato['fo_sis'] ?? '' ?></td>
              <td contenteditable="false" data-campo="fo_uni" data-reg="<?= $i ?>"><?= $dato['fo_uni'] ?? '' ?></td>
              <td>
                <select class="form-control registro-select" data-campo="registro" data-reg="<?= $i ?>" data-date="<?= $fech_dato ?>">
                  <option value="">-- Seleccionar --</option>
                  <?php foreach ($registros_posibles as $op): ?>
                    <option value="<?= $op['id'] ?>" <?= ($dato['registro'] ?? '') == $op['id'] ? 'selected' : '' ?>>
                      <?= htmlspecialchars($op['Name']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </td>
              <td contenteditable="false" data-campo="precio" data-reg="<?= $i ?>"><?= $dato['precio'] ?? '' ?></td>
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

    <!-- PAGINACIÓN -->
    <div class="text-center">
      <table>
        <tr>
          <td style="width: 10%;"></td>
          <td style="width: 20%;">
            <label>Registros por página:</label>
            <select id="por_pagina" class="form-control w-auto">
              <option <?= $por_pagina==10?'selected':'' ?>>10</option>
              <option <?= $por_pagina==20?'selected':'' ?>>20</option>
              <option <?= $por_pagina==50?'selected':'' ?>>50</option>
            </select>
          </td>
          <td style="width: 5%;"></td>

          <td style="width: 20%;">

          <div class="mt-2">
            <label for="">Pagina:</label>
              <select class="form-control " onchange="window.location.href=this.value;">
                <?php for ($p = 1; $p <= $total_paginas; $p++): ?>
                  <?php if($p === $pagina): ?>

                  <option value="?pagina=<?= $p ?>&por_pagina=<?= $por_pagina ?>&inicio=<?= $inicio ?>&fin=<?= $fin ?>&select_type=<?= $select_type ?>" 
                  class="btn btn-sm btn-outline-primary" selected>
                  <?= $p ?>
                  </option>
                  <?php else: ?>
                  <option value="?pagina=<?= $p ?>&por_pagina=<?= $por_pagina ?>&inicio=<?= $inicio ?>&fin=<?= $fin ?>&select_type=<?= $select_type ?>" 
                  class="btn btn-sm btn-primary'">
                  <?= $p ?>
                  </option>
                  <?php endif ?>
                <?php endfor; ?>
              </select>
          </div>
          </td>

          <td style="width: 10%;"></td>
          </tr>
      </table>
    </div>
  </div>
</div>
</div>

<script>
// === Guardado AJAX con reintento automático ===
function saveField(data, element, retries) {
  retries = (retries === undefined) ? 3 : retries;
  element.css('background', '#fff3cd'); // amarillo = guardando

  $.ajax({
    url: '',
    type: 'POST',
    data: $.extend({ action: 'save' }, data),
    timeout: 12000,
    success: function(res) {
      if (res.trim() === 'ok') {
        element.css('background', '#d4edda');
        setTimeout(function() { element.css('background', ''); }, 1200);
      } else {
        reintentarGuardado(data, element, retries, 'Error: ' + res);
      }
    },
    error: function() {
      reintentarGuardado(data, element, retries, 'Error de conexión');
    }
  });
}

function reintentarGuardado(data, element, retries, msg) {
  if (retries > 0) {
    element.css('background', '#ffe0a0');
    setTimeout(function() { saveField(data, element, retries - 1); }, 3000);
  } else {
    element.css('background', '#f8d7da');
    console.log(msg + ' (fo_homo=' + data.fo_homo + ', campo=' + data.campo + ')');
  }
}

$('td[contenteditable="true"]').on('blur', function() {
  var td = $(this);
  var valor = td.text().trim();
  if (valor === '') return;
  saveField({ campo: td.data('campo'), valor: valor, fo_homo: td.data('reg'), numb: td.data('numb') }, td);
});

$('.registro-select').on('change', function() {
  var select = $(this);
  saveField({ campo: select.data('campo'), valor: select.val(), fo_homo: select.data('reg'), date_reg: select.data('date') }, select);
});

$('.registro-fecha').on('change', function() {
  var fecha = $(this);
  saveField({ campo: fecha.data('campo'), valor: fecha.val(), fo_homo: fecha.data('reg'), numb: fecha.data('numb') }, fecha);
});

$('.fecha-registro').on('change', function() {
  var fecha = $(this);
  saveField({ campo: fecha.data('campo'), valor: fecha.val(), fo_homo: fecha.data('reg'), numb: fecha.data('numb') }, fecha);
});

$('#por_pagina').on('change', function() {
  window.location = '?pagina=1&por_pagina=' + $(this).val() + '&inicio=<?= $inicio ?>&fin=<?= $fin ?>&select_type=<?= $select_type ?>';
});

$('#selector-rango').on('change', function() {
  var partes = $(this).val().split('-');
  window.location = '10-doc_add_many?select_type=<?= $select_type ?>&inicio=' + partes[0] + '&fin=' + partes[1] + '&pagina=1&por_pagina=<?= $por_pagina ?>';
});

// ── Rellenar columna vacía ────────────────────────────────────────
$('.btn-fill-col').on('click', function() {
  var campo = $(this).data('campo');
  var $celdas = allEditables().filter('[data-campo="' + campo + '"]');

  // Buscar primer valor no vacío
  var refVal = null;
  $celdas.each(function() {
    var v = $(this).is('td') ? $(this).text().trim() : $(this).val();
    if (v) { refVal = v; return false; }
  });
  if (!refVal) { alert('No hay ningún valor de referencia en esta columna.'); return; }

  var vacias = $celdas.filter(function() {
    var v = $(this).is('td') ? $(this).text().trim() : $(this).val();
    return !v;
  }).length;
  if (vacias === 0) { alert('Todas las celdas de esta columna ya tienen valor.'); return; }
  if (!confirm('Se rellenarán ' + vacias + ' celda(s) vacía(s) con "' + refVal + '". ¿Continuar?')) return;

  $celdas.each(function() {
    var $el = $(this);
    var v = $el.is('td') ? $el.text().trim() : $el.val();
    if (v) return;
    if ($el.is('td')) {
      $el.text(refVal);
    } else {
      $el.val(refVal);
    }
    saveField({ campo: campo, valor: refVal, fo_homo: $el.data('reg'), date_reg: $el.data('date'), numb: $el.data('numb') }, $el);
  });
});

// ── Navegación tipo Excel ─────────────────────────────────────────
function allEditables() {
  return $('td[contenteditable="true"], select.registro-select, input.fecha-registro, input.registro-fecha').filter(':visible');
}

function goToEl($el) {
  if (!$el || !$el.length) return;
  $el[0].focus();
  if ($el.is('td[contenteditable]')) {
    var r = document.createRange(), s = window.getSelection();
    r.selectNodeContents($el[0]); r.collapse(false);
    s.removeAllRanges(); s.addRange(r);
  }
}

$(document)
  .on('focus', 'td[contenteditable="true"], select.registro-select, input.fecha-registro, input.registro-fecha', function() {
    $('tr.fila-activa').removeClass('fila-activa');
    $(this).closest('tr').addClass('fila-activa');
  })
  .on('keydown', 'td[contenteditable="true"], select.registro-select, input.fecha-registro, input.registro-fecha', function(e) {
    var $el   = $(this);
    var $all  = allEditables();
    var idx   = $all.index(this);
    var campo = $el.data('campo');
    var reg   = parseInt($el.data('reg'));

    if (e.key === 'Tab') {
      e.preventDefault();
      goToEl($all.eq(e.shiftKey ? idx - 1 : idx + 1));

    } else if (e.key === 'Enter' || e.key === 'ArrowDown') {
      e.preventDefault();
      goToEl($all.filter('[data-campo="' + campo + '"][data-reg="' + (reg + 1) + '"]').first());

    } else if (e.key === 'ArrowUp') {
      e.preventDefault();
      goToEl($all.filter('[data-campo="' + campo + '"][data-reg="' + (reg - 1) + '"]').first());

    } else if (e.ctrlKey && e.key === 'd') {
      e.preventDefault();
      var $above = $all.filter('[data-campo="' + campo + '"][data-reg="' + (reg - 1) + '"]');
      if (!$above.length) return;
      var val = $above.is('td') ? $above.text().trim() : $above.val();
      if (!val) return;
      if ($el.is('td')) {
        $el.text(val).trigger('blur');
      } else {
        $el.val(val).trigger('change');
      }
      var $next = $all.filter('[data-campo="' + campo + '"][data-reg="' + (reg + 1) + '"]');
      if ($next.length) setTimeout(function() { goToEl($next.first()); }, 150);
    }
  });
</script>

<?php include_once('layouts/footer.php'); ?>
</html>
