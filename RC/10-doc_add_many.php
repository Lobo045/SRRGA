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
$unic_format = get_name_doc_unic();
$fecha = date('Y/m/d');



$format_info = search_keyFormat($user['pla_us'], $select_type);
if($format_info[0] === NULL){
    $session->msg("d", "NO TIENE NUMEROS DE FOLIO PARA REGISTRAR");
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
  $check = $db->query("SELECT id, $campo AS valor_actual FROM formato_almacen WHERE fo_homo = $fo_homo AND lugar = $place_int AND select_type = $select_type_int FOR UPDATE");
  $sin_cambio = false;
  if ($check->num_rows > 0) {
    $row = $check->fetch_assoc();
    // Si el valor mandado es igual al que ya está guardado, no hay nada que
    // escribir: evita relanzar el UPDATE (y el recálculo de precio de abajo)
    // cuando el cliente reenvía un valor sin cambios reales (p.ej. al hacer
    // clic en una celda y salir sin editarla).
    $sin_cambio = ((string)$row['valor_actual'] === (string)$valor);
    if (!$sin_cambio) {
      $db->query("UPDATE formato_almacen SET $campo = '{$db->escape($valor)}' WHERE fo_homo = $fo_homo AND lugar = $place_int AND select_type = $select_type_int");
    }
  } else {
    if ($campo === 'date_reg') {
      $db->query("INSERT INTO formato_almacen (fo_homo, select_type, lugar, date_reg) VALUES ($fo_homo, $select_type_int, $place_int, '{$db->escape($valor)}')");
    } else {
      $db->query("INSERT INTO formato_almacen (fo_homo, select_type, lugar, date_reg, $campo) VALUES ($fo_homo, $select_type_int, $place_int, CURRENT_TIMESTAMP, '{$db->escape($valor)}')");
    }
    $db->query("UPDATE format_key SET restantes = restantes - 1 WHERE id = $id_key_format");
  }
  $db->query("COMMIT");

  $precio_resp = null;
  if (!$sin_cambio) {
    if (($campo === 'registro' || $campo === 'date_reg') && $select_type === '2') {
      if ($campo === 'date_reg') {
        $valor    = $_POST['numb'];
        $date_reg = $_POST['valor'];
      }
      $temp   = lookup_precio_homo($valor, $date_reg);
      $precio = $temp[0][0];
      if ($valor === '22') {
        $db->query("UPDATE formato_almacen SET precio = NULL, fo_sis = NULL, fo_uni = NULL, Banca = NULL, Ref_Banca = NULL, date_dept = NULL WHERE fo_homo = $fo_homo AND lugar = $place_int AND select_type = $select_type_int");
        $precio_resp = '';
      } else {
        $db->query("UPDATE formato_almacen SET precio = $precio WHERE fo_homo = $fo_homo AND lugar = $place_int AND select_type = $select_type_int");
        $precio_resp = $precio;
      }
    }
    if (($campo === 'registro' || $campo === 'date_reg') && $select_type === '1') {
      if ($campo === 'date_reg') {
        $valor = $_POST['numb'];
      }
      $precio = 0;
      if ($valor !== '2') $precio = 70;
      if ($valor === '2' or $valor === '4') {
        $db->query("UPDATE formato_almacen SET precio = NULL, fo_sis = NULL, fo_uni = NULL WHERE fo_homo = $fo_homo AND lugar = $place_int AND select_type = $select_type_int");
      } else {
        $db->query("UPDATE formato_almacen SET precio = $precio WHERE fo_homo = $fo_homo AND lugar = $place_int AND select_type = $select_type_int");
      }
    }
  }
  if ($precio_resp !== null) {
    echo json_encode(['status' => 'ok', 'precio' => $precio_resp]);
  } else {
    echo "ok";
  }
  exit;
}

  if(isset($_POST['10-doc_add_many'])){
    $inicio_ofi = remove_junk($db->escape($_POST['inicio'])); //Inicio 
    $fin_ofi = remove_junk($db->escape($_POST['fin'])); // Final 
    $select_type_ofi = remove_junk($db->escape($_POST['select_type'])); // Final 

    if(lookUp_keyValue($select_type, $place, $inicio_ofi, $fin_ofi)){
      redirect('10-doc_add_many?select_type='.$select_type_ofi.'&inicio='.$inicio_ofi.'&fin='.$fin_ofi);
    }
    elseif(lookUp_keyValue_start($select_type, $place, $inicio_ofi)){
      redirect('10-doc_add_many?select_type='.$select_type_ofi.'&inicio='.$inicio_ofi.'&fin='.$inicio_ofi);
    }
    elseif(lookUp_keyValue_end($select_type, $place, $fin_ofi)){
      redirect('10-doc_add_many?select_type='.$select_type_ofi.'&inicio='.$fin_ofi.'&fin='.$fin_ofi);
    }
    else{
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
    /* === Excel-like styling === */
    .excel-formula-bar {
        display: flex;
        align-items: center;
        background: #f3f3f3;
        border: 1px solid #ccc;
        border-bottom: none;
        padding: 3px 8px;
        gap: 10px;
        font-size: 13px;
    }

    .excel-name-box {
        background: #fff;
        border: 1px solid #aaa;
        padding: 2px 8px;
        min-width: 110px;
        font-size: 12px;
        font-weight: bold;
        text-align: center;
        color: #1a1a1a;
        border-radius: 2px;
    }

    .excel-fx {
        color: #888;
        font-style: italic;
        font-size: 13px;
    }

    #cell-val-preview {
        color: #444;
        font-size: 12px;
    }

    .excel-scroll-wrap {
        overflow-x: hidden;
        max-height: 62vh;
        overflow-y: auto;
        border: 1px solid #bbb;
    }

    table.excel-table {
        border-collapse: collapse;
        font-size: 12px;
        width: 100%;
        margin-bottom: 0;
    }

    table.excel-table thead th {
        background: #217346;
        color: #fff;
        padding: 5px 6px;
        position: sticky;
        top: 0;
        z-index: 10;
        border: 1px solid #1a5c38;
        white-space: normal;
        word-break: break-word;
        font-weight: 600;
        font-size: 11px;
        text-align: center;
        vertical-align: middle;
    }

    table.excel-table thead th .btn-fill-col {
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.35);
        margin-left: 4px;
        padding: 0 4px;
        font-size: 10px;
        border-radius: 2px;
        cursor: pointer;
        line-height: 1.5;
    }

    table.excel-table thead th .btn-fill-col:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    table.excel-table tbody td {
        padding: 1px 4px;
        border: 1px solid #d0d7de;
        vertical-align: middle;
        height: 24px;
    }

    table.excel-table tbody tr:nth-child(even) td {
        background-color: #f7f7f7;
    }

    table.excel-table tbody tr:hover td {
        background-color: #edf5fb;
    }

    /* Columna de folio (primera col) */
    table.excel-table tbody td:first-child {
        background: #f0f0f0 !important;
        font-weight: bold;
        text-align: center;
        color: #555;
        border-right: 2px solid #bbb;
        width: 60px;
    }

    /* Celda editable */
    td[contenteditable="true"] {
        cursor: text;
    }

    /* Inputs/selects dentro de celdas */
    table.excel-table td input.form-control,
    table.excel-table td select.form-control {
        border: none;
        box-shadow: none;
        padding: 0 2px;
        height: 22px;
        font-size: 12px;
        background: transparent;
        width: 100%;
    }

    table.excel-table td input.form-control:focus,
    table.excel-table td select.form-control:focus {
        outline: none;
        box-shadow: none;
    }

    /* Celda activa - borde azul tipo Excel */
    td.cell-active {
        box-shadow: inset 0 0 0 2px #1a73e8 !important;
        background-color: #e8f0fe !important;
        position: relative;
        z-index: 1;
    }

    /* Feedback de guardado */
    td.cell-saving {
        background-color: #fff3cd !important;
    }

    td.cell-saved {
        background-color: #d4edda !important;
    }

    td.cell-error {
        background-color: #f8d7da !important;
    }

    .btn-fill-col {
        margin-left: 4px;
        padding: 1px 5px;
        font-size: 11px;
        line-height: 1.4;
        cursor: pointer;
    }

    /* === Filtros por columna === */
    .excel-filter-bar {
        display: flex;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        padding: 6px 10px;
        background: #f0f0f0;
        border: 1px solid #ccc;
        border-bottom: none;
    }

    .excel-filter-group {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .excel-filter-group>label {
        font-size: 10px;
        font-weight: 700;
        color: #555;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .excel-filter-group .form-control {
        height: 28px;
        font-size: 12px;
        padding: 2px 6px;
        min-width: 90px;
        max-width: 200px;
    }

    .excel-filter-group.filtro-fecha .form-control {
        min-width: 120px;
    }

    .excel-filter-group.filtro-tipo .form-control {
        min-width: 150px;
    }

    #excel-search-count {
        font-size: 12px;
        color: #666;
        align-self: center;
    }

    tr.fila-oculta {
        display: none;
    }

    tr.fila-resaltada td {
        background-color: #fffde7 !important;
    }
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
                    <select id="selector-rango" class="form-control"
                        style="display:inline-block;width:auto;margin-right:6px;">
                        <?php foreach ($all_ranges as $r):
                          $es_activo  = $r['restantes'] > 0;
                          $seleccionado = ($r['ra1_entr'] == $inicio && $r['ra2_entr'] == $fin);
                          $etiqueta   = $r['ra1_entr'] . ' - ' . $r['ra2_entr'] . ($es_activo ? ' (activo)' : ' (completo)');
                        ?>
                        <option value="<?= $r['ra1_entr'] ?>-<?= $r['ra2_entr'] ?>"
                            <?= $seleccionado ? 'selected' : '' ?>>
                            <?= htmlspecialchars($etiqueta) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php endif; ?>
                    <?php if($select_type === '1'): ?>
                    <a href="10-doc_add_many?select_type=2" class="btn btn-success"><span
                            class='glyphicon glyphicon-retweet'> </span> Cambiar Formato</a>

                    <?php elseif($select_type === '2'): ?>
                    <a href="10-doc_add_many?select_type=1" class="btn btn-success"><span
                            class='glyphicon glyphicon-retweet'> </span> Cambiar Formato</a>

                    <?php endif ?>

                    <a href="10-control_reception_neo?select_type=<?php echo $select_type ?>"
                        class="btn btn-danger"><span class='glyphicon glyphicon-circle-arrow-left'></span> Regresar </a>
                    <a href="10-doc_add_many?select_type=<?php echo $select_type ?>" class="btn btn-success"><span
                            class='glyphicon glyphicon-refresh'></span> Recargar Pagina </a>
                </div>
            </div>

            <div class="mb-3 text-center">
                <form method="post" action="10-doc_add_many?select_type=<?php echo $select_type ?>"
                    enctype="multipart/form-data" class="form-inline data-no-loader">
                    <label>Desde:</label>
                    <input type="number" name="inicio" class="mx-2 form-control text-center" value="<?= $inicio ?>"
                        required>
                    <label>Hasta:</label>
                    <input type="number" name="fin" class="mx-2 form-control text-center" value="<?= $fin ?>" required>
                    <input type="hidden" name="select_type" value="<?php echo $select_type; ?>">
                    <button type="submit" name="10-doc_add_many" class="btn btn-primary btn-sm data-no-loader"><span
                            class='glyphicon glyphicon-search'></span> Buscar</button>

                </form>
            </div>

            <div class="excel-filter-bar">
                <div class="excel-filter-group">
                    <label>Folio</label>
                    <input type="text" id="filtro-folio" class="form-control" placeholder="Ej: 1234">
                </div>
                <div class="excel-filter-group filtro-fecha">
                    <label>Fecha de Registro</label>
                    <select id="filtro-fecha" class="form-control">
                        <option value="">-- Todas --</option>
                    </select>
                </div>
                <div class="excel-filter-group filtro-tipo">
                    <label>Tipo de Formato</label>
                    <select id="filtro-tipo" class="form-control">
                        <option value="">-- Todos --</option>
                    </select>
                </div>
                <div class="excel-filter-group">
                    <label>Banca</label>
                    <select id="filtro-banca" class="form-control">
                        <option value="">-- Todas --</option>
                    </select>
                </div>
                <div class="excel-filter-group">
                    <label>&nbsp;</label>
                    <button id="filtro-limpiar" class="btn btn-danger">
                        <span class="glyphicon-btn-xl glyphicon-remove"></span>
                    </button>

                </div>
                <span id="excel-search-count"></span>
            </div>

            <div class="excel-scroll-wrap">
                <table class="table table-bordered excel-table">
                    <thead>
                        <tr>
                            <?php if($select_type === '1'): ?>
                            <th>Numero de Folio</th>
                            <th>Fecha de Registro <button class="btn btn-xs btn-default btn-fill-col"
                                    data-campo="date_reg" title="Rellenar celdas vacías">↓</button></th>
                            <th>Tipo de Formato <button class="btn btn-xs btn-default btn-fill-col"
                                    data-campo="registro" title="Rellenar celdas vacías">↓</button></th>
                            <th>Banca <button class="btn btn-xs btn-default btn-fill-col" data-campo="banca"
                                    title="Rellenar celdas vacías">↓</button></th>
                            <th>Referencia Bancaria <button class="btn btn-xs btn-default btn-fill-col"
                                    data-campo="Ref_Banca" title="Rellenar celdas vacías">↓</button></th>
                            <th>Fecha de Transferencia <button class="btn btn-xs btn-default btn-fill-col"
                                    data-campo="date_dept" title="Rellenar celdas vacías">↓</button></th>
                            <?php elseif($select_type === '2'): ?>
                            <th>Numero de Folio</th>
                            <th>Fecha de Registro <button class="btn btn-xs btn-default btn-fill-col"
                                    data-campo="date_reg" title="Rellenar celdas vacías">↓</button></th>
                            <th>Folio Sistema <button class="btn btn-xs btn-default btn-fill-col" data-campo="fo_sis"
                                    title="Rellenar celdas vacías">↓</button></th>
                            <th>Folio Unico (Para nacimento EXENTO)</th>
                            <th>Tipo de Formato <button class="btn btn-xs btn-default btn-fill-col"
                                    data-campo="registro" title="Rellenar celdas vacías">↓</button></th>
                            <th>Precio</th>
                            <th>Banca <button class="btn btn-xs btn-default btn-fill-col" data-campo="banca"
                                    title="Rellenar celdas vacías">↓</button></th>
                            <th>Referencia Bancaria <button class="btn btn-xs btn-default btn-fill-col"
                                    data-campo="Ref_Banca" title="Rellenar celdas vacías">↓</button></th>
                            <th>Fecha de Transferencia <button class="btn btn-xs btn-default btn-fill-col"
                                    data-campo="date_dept" title="Rellenar celdas vacías">↓</button></th>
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
                                <input value="<?php echo $fech_dato ?>" type="date" data-campo="date_reg"
                                    data-reg="<?= $i ?>" data-numb="<?= $dato['registro']?>"
                                    class="form-control fecha-registro" min="2010-01-01" max="2050-12-31"
                                    class="form-control form-number text-center" required>
                            </td>
                            <td>

                                <select class="form-control registro-select" data-campo="registro" data-reg="<?= $i ?>"
                                    date-reg="<?= $fech_dato ?>">
                                    <option value="">-- Seleccionar --</option>
                                    <?php 
                  $n = 0;
                  foreach ($unic_format as $op): ?>
                                    <option value="<?= $n ?>" <?= ($dato['registro'] ?? '') == $n? 'selected' : '' ?>>
                                        <?= htmlspecialchars($op['name']) ?>
                                    </option>
                                    <?php 
                  $n = $n + 1;
                endforeach; ?>
                                </select>
                            </td>
                            <td contenteditable="true" data-campo="banca" data-reg="<?= $i ?>">
                                <?= $dato['banca'] ?? '' ?></td>
                            <td contenteditable="true" data-campo="Ref_Banca" data-reg="<?= $i ?>">
                                <?= $dato['Ref_Banca'] ?? '' ?></td>
                            <!-- <td contenteditable="true" data-campo="date_dept" data-reg="<?= $i ?>"><?= $dato['date_dept'] ?? 'AAAA-MM-DD' ?></td> -->
                            <td>
                                <input value="<?php echo $dato['date_dept'] ?>" type="date" data-campo="date_dept"
                                    data-reg="<?= $i ?>" class="form-control registro-fecha" min="2010-01-01"
                                    max="2050-12-31" required>
                            </td>
                        </tr>
                        <?php elseif($select_type === '1' && $dato['registro'] === '2'):
              $fech_dato = substr( $dato['date_reg'], 0, 10);
              ?>
                        <td>
                            <input value="<?php echo $fech_dato ?>" type="date" data-campo="date_reg"
                                data-reg="<?= $i ?>" data-numb="<?= $dato['registro']?>"
                                class="form-control fecha-registro" min="2010-01-01" max="2050-12-31"
                                class="form-control form-number text-center" required>
                        </td>
                        <td>

                            <select class="form-control registro-select" data-campo="registro" data-reg="<?= $i ?>"
                                date-reg="<?= $fech_dato ?>">
                                <option value="">-- Seleccionar --</option>
                                <?php 
                  $n = 0;
                  foreach ($unic_format as $op): ?>
                                <option value="<?= $n ?>" <?= ($dato['registro'] ?? '') == $n? 'selected' : '' ?>>
                                    <?= htmlspecialchars($op['name']) ?>
                                </option>
                                <?php 
                  $n = $n + 1;
                endforeach; ?>
                            </select>
                        </td>
                        <td contenteditable="false" data-campo="banca" data-reg="<?= $i ?>"><?= $dato['banca'] ?? '' ?>
                        </td>
                        <td contenteditable="false" data-campo="Ref_Banca" data-reg="<?= $i ?>">
                            <?= $dato['Ref_Banca'] ?? '' ?></td>
                        <!-- <td contenteditable="true" data-campo="date_dept" data-reg="<?= $i ?>"><?= $dato['date_dept'] ?? 'AAAA-MM-DD' ?></td> -->
                        <td>
                            <input value="<?php echo $dato['date_dept'] ?>" type="date" data-campo="date_dept"
                                data-reg="<?= $i ?>" class="form-control registro-fecha" min="2010-01-01"
                                max="2050-12-31" required>
                        </td>
                        </tr>
                        <?php endif;?>

                        <?php if($select_type === '2' && $dato['registro'] != '22'): 
                $fech_dato = substr( $dato['date_reg'], 0, 10);
                ?>
                        <td>
                            <input value="<?php echo $fech_dato ?>" type="date" data-campo="date_reg"
                                data-reg="<?= $i ?>" data-numb="<?= $dato['registro']?>"
                                class="form-control fecha-registro" min="2010-01-01" max="2050-12-31"
                                class="form-control form-number text-center" required>
                        </td>
                        <td contenteditable="true" data-campo="fo_sis" data-reg="<?= $i ?>"><?= $dato['fo_sis'] ?? '' ?>
                        </td>
                        <td contenteditable="true" data-campo="fo_uni" data-reg="<?= $i ?>"><?= $dato['fo_uni'] ?? '' ?>
                        </td>
                        <td>
                            <select class="form-control registro-select" data-campo="registro" data-reg="<?= $i ?>"
                                data-date="<?= $fech_dato ?>">
                                <option value="">-- Seleccionar --</option>
                                <?php foreach ($registros_posibles as $op): ?>
                                <option value="<?= $op['id'] ?>"
                                    <?= ($dato['registro'] ?? '') == $op['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($op['Name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td contenteditable="true" data-campo="precio" data-reg="<?= $i ?>"><?= $dato['precio'] ?? '' ?>
                        </td>
                        <td contenteditable="true" data-campo="banca" data-reg="<?= $i ?>"><?= $dato['banca'] ?? '' ?>
                        </td>
                        <td contenteditable="true" data-campo="Ref_Banca" data-reg="<?= $i ?>">
                            <?= $dato['Ref_Banca'] ?? '' ?></td>
                        <!-- <td contenteditable="true" data-campo="date_dept" data-reg="<?= $i ?>"><?= $dato['date_dept'] ?? 'AAAA-MM-DD' ?></td> -->
                        <td>
                            <input value="<?php echo $dato['date_dept'] ?>" type="date" data-campo="date_dept"
                                data-reg="<?= $i ?>" class="form-control registro-fecha" min="2010-01-01"
                                max="2050-12-31" required>
                        </td>
                        </tr>
                        <?php elseif($select_type === '2' && $dato['registro'] == '22'):
              $fech_dato = substr($dato['date_reg'], 0, 10);
              ?>
                        <!-- else for cancaled -->
                        <td>
                            <input value="<?php echo $fech_dato ?>" type="date" data-campo="date_reg"
                                data-reg="<?= $i ?>" data-numb="<?= $dato['registro']?>"
                                class="form-control fecha-registro" min="2010-01-01" max="2050-12-31"
                                class="form-control form-number text-center" required>
                        </td>
                        <td contenteditable="false" data-campo="fo_sis" data-reg="<?= $i ?>">
                            <?= $dato['fo_sis'] ?? '' ?></td>
                        <td contenteditable="false" data-campo="fo_uni" data-reg="<?= $i ?>">
                            <?= $dato['fo_uni'] ?? '' ?></td>
                        <td>
                            <select class="form-control registro-select" data-campo="registro" data-reg="<?= $i ?>"
                                data-date="<?= $fech_dato ?>">
                                <option value="">-- Seleccionar --</option>
                                <?php foreach ($registros_posibles as $op): ?>
                                <option value="<?= $op['id'] ?>"
                                    <?= ($dato['registro'] ?? '') == $op['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($op['Name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td contenteditable="false" data-campo="precio" data-reg="<?= $i ?>">
                            <?= $dato['precio'] ?? '' ?></td>
                        <td contenteditable="false" data-campo="banca" data-reg="<?= $i ?>"><?= $dato['banca'] ?? '' ?>
                        </td>
                        <td contenteditable="false" data-campo="Ref_Banca" data-reg="<?= $i ?>">
                            <?= $dato['Ref_Banca'] ?? '' ?></td>
                        <!-- <td contenteditable="true" data-campo="date_dept" data-reg="<?= $i ?>"><?= $dato['date_dept'] ?? 'AAAA-MM-DD' ?></td> -->
                        <td>
                            <input value="<?php echo $dato['date_dept'] ?>" type="date" data-campo="date_dept"
                                data-reg="<?= $i ?>" class="form-control registro-fecha" min="2010-01-01"
                                max="2050-12-31" required>
                        </td>
                        </tr>
                        <?php endif;?>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div><!-- /excel-scroll-wrap -->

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

                                    <option
                                        value="?pagina=<?= $p ?>&por_pagina=<?= $por_pagina ?>&inicio=<?= $inicio ?>&fin=<?= $fin ?>&select_type=<?= $select_type ?>"
                                        class="btn btn-sm btn-outline-primary" selected>
                                        <?= $p ?>
                                    </option>
                                    <?php else: ?>
                                    <option
                                        value="?pagina=<?= $p ?>&por_pagina=<?= $por_pagina ?>&inicio=<?= $inicio ?>&fin=<?= $fin ?>&select_type=<?= $select_type ?>"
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
// === Guardado AJAX con reintento automático y cola de concurrencia limitada ===
// "Rellenar columna" puede generar decenas de guardados a la vez; antes se
// disparaban todos en paralelo (una transacción con SELECT ... FOR UPDATE por
// celda, todas al mismo tiempo). Ahora se encolan y solo corren
// MAX_GUARDADOS_SIMULTANEOS a la vez, evitando saturar la base de datos.
var pendingSaves = 0; // operaciones de guardado en curso o en cola (incluye reintentos)
var saveQueue = [];
var activeSaves = 0;
var MAX_GUARDADOS_SIMULTANEOS = 3;
var celdasFallidas = {}; // clave "campo|fo_homo" -> true, para el resumen visible de errores

function saveField(data, element, retries) {
    var esInicial = (retries === undefined);
    retries = esInicial ? 3 : retries;
    if (esInicial) pendingSaves++;

    var $td = element.is('td') ? element : element.closest('td');
    $td.addClass('cell-saving').removeClass('cell-saved cell-error');

    saveQueue.push({
        data: data,
        element: element,
        $td: $td,
        retries: retries
    });
    procesarColaGuardado();
}

function procesarColaGuardado() {
    while (activeSaves < MAX_GUARDADOS_SIMULTANEOS && saveQueue.length > 0) {
        ejecutarGuardado(saveQueue.shift());
    }
}

function ejecutarGuardado(job) {
    activeSaves++;
    $.ajax({
        url: '',
        type: 'POST',
        data: $.extend({
            action: 'save'
        }, job.data),
        timeout: 12000,
        success: function(res) {
            activeSaves--;
            var trimmed = res.trim();
            var parsed = null;
            try {
                parsed = JSON.parse(trimmed);
            } catch (e) {}

            if (trimmed === 'ok' || (parsed && parsed.status === 'ok')) {
                pendingSaves--;
                job.$td.addClass('cell-saved').removeClass('cell-saving');
                marcarCeldaResuelta(job.data);
                setTimeout(function() {
                    job.$td.removeClass('cell-saved');
                }, 12000);
                if (parsed && parsed.precio !== undefined) {
                    $('td[data-campo="precio"][data-reg="' + job.data.fo_homo + '"]').text(parsed.precio);
                }
            } else {
                reintentarGuardado(job, 'Error: ' + res);
            }
            procesarColaGuardado();
        },
        error: function() {
            activeSaves--;
            reintentarGuardado(job, 'Error de conexión');
            procesarColaGuardado();
        }
    });
}

function reintentarGuardado(job, msg) {
    if (job.retries > 0) {
        job.$td.css('background', '#ffe0a0');
        job.retries--;
        setTimeout(function() {
            saveQueue.push(job);
            procesarColaGuardado();
        }, 3000);
    } else {
        pendingSaves--;
        job.$td.addClass('cell-error').removeClass('cell-saving');
        console.log(msg + ' (fo_homo=' + job.data.fo_homo + ', campo=' + job.data.campo + ')');
        marcarCeldaFallida(job.data);
    }
}

// ── Resumen visible de celdas que no se pudieron guardar ──────────────────
// Antes, una celda que agotaba los 3 reintentos solo cambiaba de color; si el
// usuario no revisaba la tabla completa podía no darse cuenta de que algo
// quedó sin guardar. Este aviso hace ese estado imposible de ignorar.
function claveCeldaGuardado(data) {
    return data.campo + '|' + data.fo_homo;
}

function marcarCeldaFallida(data) {
    celdasFallidas[claveCeldaGuardado(data)] = true;
    actualizarResumenFallosGuardado();
}

function marcarCeldaResuelta(data) {
    var clave = claveCeldaGuardado(data);
    if (celdasFallidas[clave]) {
        delete celdasFallidas[clave];
        actualizarResumenFallosGuardado();
    }
}

function actualizarResumenFallosGuardado() {
    var n = Object.keys(celdasFallidas).length;
    var $banner = $('#save-fail-banner');
    if (n === 0) {
        $banner.remove();
        return;
    }
    if ($banner.length === 0) {
        $banner = $('<div id="save-fail-banner"></div>').css({
            position: 'fixed',
            bottom: '20px',
            right: '20px',
            zIndex: 9999,
            background: '#fdf0f0',
            border: '1px solid #e05252',
            borderLeft: '4px solid #e05252',
            color: '#8b1c1c',
            borderRadius: '6px',
            padding: '12px 16px',
            boxShadow: '0 4px 12px rgba(0,0,0,.15)',
            fontSize: '13px',
            maxWidth: '320px'
        }).appendTo('body');
    }
    $banner.text(n + (n === 1 ? ' celda no se pudo guardar.' : ' celdas no se pudieron guardar.') +
        ' Revisa las celdas en rojo e inténtalo de nuevo.');
}

// Evita que el usuario salga mientras haya guardados en curso o en cola (red lenta / reintentos)
window.addEventListener('beforeunload', function(e) {
    if (pendingSaves > 0) {
        e.preventDefault();
        e.returnValue = '';
        return '';
    }
});

// Le dice al loader global (layouts/header.php) cuándo puede aparecer el
// diálogo de confirmación, para que sepa distinguir "permanecer" de "salir".
window.__loaderCancelGuard = function() {
    return pendingSaves > 0;
};

// Recuerda el valor original de cada celda para no volver a guardar si el
// usuario sólo entró y salió sin cambiar nada (blur/change se disparan igual).
$('td[contenteditable="true"]').each(function() {
    $(this).data('orig', $(this).text().trim());
});
$('.registro-select, .registro-fecha, .fecha-registro').each(function() {
    $(this).data('orig', $(this).val());
});

// El evento "input" sólo ocurre cuando el usuario realmente edita (tecleo,
// pegado, borrado, IME). Enfocar y salir de una celda sin tocar nada NUNCA
// dispara "input", así que usamos esta bandera como el único disparador real
// de guardado: evita el viaje al servidor por completo cuando no hubo edición
// (a diferencia de comparar texto en el blur, que puede dar falsos positivos
// por normalización interna del navegador al enfocar una celda ya llena).
$(document).on('input', 'td[contenteditable="true"]', function() {
    $(this).data('dirty', true);
});

$('td[contenteditable="true"]').on('blur', function() {
    var td = $(this);
    var valor = td.text().trim();
    var dirty = !!td.data('dirty');
    td.data('dirty', false);
    if (!dirty || valor === '' || valor === td.data('orig')) return;
    td.data('orig', valor);
    saveField({
        campo: td.data('campo'),
        valor: valor,
        fo_homo: td.data('reg'),
        numb: td.data('numb')
    }, td);
});

$('.registro-select').on('change', function() {
    var select = $(this);
    var valor = select.val();
    if (valor === select.data('orig')) return;
    select.data('orig', valor);
    saveField({
        campo: select.data('campo'),
        valor: valor,
        fo_homo: select.data('reg'),
        date_reg: select.data('date')
    }, select);
});

$('.registro-fecha').on('change', function() {
    var fecha = $(this);
    var valor = fecha.val();
    if (valor === fecha.data('orig')) return;
    fecha.data('orig', valor);
    saveField({
        campo: fecha.data('campo'),
        valor: valor,
        fo_homo: fecha.data('reg'),
        numb: fecha.data('numb')
    }, fecha);
});

$('.fecha-registro').on('change', function() {
    var fecha = $(this);
    var valor = fecha.val();
    if (valor === fecha.data('orig')) return;
    fecha.data('orig', valor);
    saveField({
        campo: fecha.data('campo'),
        valor: valor,
        fo_homo: fecha.data('reg'),
        numb: fecha.data('numb')
    }, fecha);
});

$('#por_pagina').on('change', function() {
    window.location = '?pagina=1&por_pagina=' + $(this).val() +
        '&inicio=<?= $inicio ?>&fin=<?= $fin ?>&select_type=<?= $select_type ?>';
});

$('#selector-rango').on('change', function() {
    var partes = $(this).val().split('-');
    window.location = '10-doc_add_many?select_type=<?= $select_type ?>&inicio=' + partes[0] + '&fin=' + partes[
        1] + '&pagina=1&por_pagina=<?= $por_pagina ?>';
});

// ── Rellenar columna vacía ────────────────────────────────────────
$('.btn-fill-col').on('click', function() {
    var campo = $(this).data('campo');
    var $celdas = allEditables().filter('[data-campo="' + campo + '"]');

    var refVal = null;
    $celdas.each(function() {
        var v = $(this).is('td') ? $(this).text().trim() : $(this).val();
        if (v) {
            refVal = v;
            return false;
        }
    });
    if (!refVal) {
        alert('No hay ningún valor de referencia en esta columna.');
        return;
    }

    var vacias = $celdas.filter(function() {
        var v = $(this).is('td') ? $(this).text().trim() : $(this).val();
        return !v;
    }).length;
    if (vacias === 0) {
        alert('Todas las celdas de esta columna ya tienen valor.');
        return;
    }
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
        $el.data('orig', refVal);
        saveField({
            campo: campo,
            valor: refVal,
            fo_homo: $el.data('reg'),
            date_reg: $el.data('date'),
            numb: $el.data('numb')
        }, $el);
    });
});

// ── Navegación tipo Excel ─────────────────────────────────────────
function allEditables() {
    return $('td[contenteditable="true"], select.registro-select, input.fecha-registro, input.registro-fecha').filter(
        ':visible');
}

function goToEl($el) {
    if (!$el || !$el.length) return;
    $el[0].focus();
    if ($el.is('td[contenteditable]')) {
        var r = document.createRange(),
            s = window.getSelection();
        r.selectNodeContents($el[0]);
        r.collapse(false);
        s.removeAllRanges();
        s.addRange(r);
    }
}

function updateNameBox($el) {
    var campo = $el.data('campo');
    var reg = $el.data('reg');
    var val = $el.is('td') ? $el.text().trim() : $el.val();
    var labels = {
        date_reg: 'Fecha Reg.',
        registro: 'Tipo',
        fo_sis: 'Folio Sis.',
        fo_uni: 'Folio Único',
        precio: 'Precio',
        banca: 'Banca',
        Ref_Banca: 'Ref. Bancaria',
        date_dept: 'Fecha Transf.'
    };
    $('#cell-ref').text(reg ? 'Folio ' + reg : '--');
    $('#cell-val-preview').text((labels[campo] || campo || '') + (val ? ':  ' + val : ''));
}

$(document)
    .on('focus', 'td[contenteditable="true"], select.registro-select, input.fecha-registro, input.registro-fecha',
        function() {
            var $el = $(this);
            var $td = $el.is('td') ? $el : $el.closest('td');
            $('.cell-active').removeClass('cell-active');
            $td.addClass('cell-active');
            updateNameBox($el);
        })
    .on('keydown', 'td[contenteditable="true"], select.registro-select, input.fecha-registro, input.registro-fecha',
        function(e) {
            var $el = $(this);
            var $all = allEditables();
            var idx = $all.index(this);
            var campo = $el.data('campo');
            var reg = parseInt($el.data('reg'));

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
                    $el.data('dirty', true).text(val).trigger('blur');
                } else {
                    $el.val(val).trigger('change');
                }
                var $next = $all.filter('[data-campo="' + campo + '"][data-reg="' + (reg + 1) + '"]');
                if ($next.length) setTimeout(function() {
                    goToEl($next.first());
                }, 150);
            }
        });

// ── Filtros tipo Excel — SELECT DISTINCT con cascada ─────────────
function getFilters() {
    return {
        folio: $('#filtro-folio').val().trim().toLowerCase(),
        fecha: $('#filtro-fecha').val(),
        tipo: $('#filtro-tipo').val(),
        banca: $('#filtro-banca').val()
    };
}

function rowPassesFolio(tr, folio) {
    if (!folio) return true;
    return $(tr).find('td:first-child').text().trim().toLowerCase().indexOf(folio) >= 0;
}

function rowPassesFilter(tr, type, val) {
    if (!val) return true;
    var $tr = $(tr);
    switch (type) {
        case 'fecha':
            return ($tr.find('input[data-campo="date_reg"]').val() || '') === val;
        case 'tipo':
            return ($tr.find('select[data-campo="registro"]').val() || '') === val;
        case 'banca':
            return $tr.find('td[data-campo="banca"]').text().trim() === val;
    }
    return true;
}

function rowPassesAll(tr, f, except) {
    if (except !== 'folio' && !rowPassesFolio(tr, f.folio)) return false;
    if (except !== 'fecha' && !rowPassesFilter(tr, 'fecha', f.fecha)) return false;
    if (except !== 'tipo' && !rowPassesFilter(tr, 'tipo', f.tipo)) return false;
    if (except !== 'banca' && !rowPassesFilter(tr, 'banca', f.banca)) return false;
    return true;
}

function rebuildSelect(id, type, f) {
    var $sel = $('#' + id);
    var prevVal = $sel.val();
    var seen = {},
        entries = [];

    $('table.excel-table tbody tr').each(function() {
        if (!rowPassesAll(this, f, type)) return;
        var $tr = $(this),
            val, text;

        switch (type) {
            case 'fecha':
                val = $tr.find('input[data-campo="date_reg"]').val() || '';
                if (!val) return;
                text = val.split('-').reverse().join('/'); // DD/MM/YYYY
                break;
            case 'tipo':
                val = $tr.find('select[data-campo="registro"]').val() || '';
                text = $tr.find('select[data-campo="registro"] option:selected').text().trim();
                if (!val || text === '-- Seleccionar --') return;
                break;
            case 'banca':
                val = $tr.find('td[data-campo="banca"]').text().trim();
                text = val;
                if (!val) return;
                break;
        }

        if (!seen[val]) {
            seen[val] = true;
            entries.push({
                v: val,
                t: text
            });
        }
    });

    entries.sort(function(a, b) {
        return a.v.localeCompare(b.v);
    });

    $sel.empty().append('<option value="">-- Todos --</option>');
    entries.forEach(function(e) {
        $sel.append($('<option>').val(e.v).text(e.t));
    });

    $sel.val((prevVal && seen[prevVal]) ? prevVal : '');
}

function filtrarTabla() {
    var f = getFilters();
    var hayF = f.folio || f.fecha || f.tipo || f.banca;
    var $rows = $('table.excel-table tbody tr');
    var total = $rows.length,
        visibles = 0;

    $rows.each(function() {
        var $tr = $(this);
        $tr.removeClass('fila-resaltada');
        var ok = rowPassesFolio(this, f.folio) &&
            rowPassesFilter(this, 'fecha', f.fecha) &&
            rowPassesFilter(this, 'tipo', f.tipo) &&
            rowPassesFilter(this, 'banca', f.banca);

        if (ok) {
            $tr.removeClass('fila-oculta');
            if (hayF) $tr.addClass('fila-resaltada');
            visibles++;
        } else {
            $tr.addClass('fila-oculta').removeClass('fila-resaltada');
        }
    });

    $('#excel-search-count').text(hayF ? visibles + ' de ' + total + ' filas' : '');

    // Reconstruir cada select con valores distintos (excluyendo su propio filtro = cascada)
    rebuildSelect('filtro-fecha', 'fecha', f);
    rebuildSelect('filtro-tipo', 'tipo', f);
    rebuildSelect('filtro-banca', 'banca', f);
}

$(function() {
    filtrarTabla();
}); // poblar al cargar página

$('#filtro-folio').on('input', filtrarTabla);
$('#filtro-fecha, #filtro-tipo, #filtro-banca').on('change', filtrarTabla);

$('#filtro-limpiar').on('click', function() {
    $('#filtro-folio').val('');
    $('#filtro-fecha, #filtro-tipo, #filtro-banca').val('');
    filtrarTabla();
});
</script>

<?php include_once('layouts/footer.php'); ?>

</html>