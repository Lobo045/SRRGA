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
$ult_res = lookuplast_format($place, $select_type);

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
  $fo_homo = intval($_POST['fo_homo']);
  $campo = $_POST['campo'];
  $valor = $_POST['valor'];
  $date_reg = !empty($_POST['date_reg']) ? $_POST['date_reg'] : $fecha;

  $check = $db->query("SELECT id, date_reg FROM formato_almacen WHERE fo_homo = $fo_homo");
  if ($check->num_rows > 0) {
    $db->query("UPDATE formato_almacen SET $campo = '{$db->escape($valor)}' WHERE fo_homo = $fo_homo AND lugar = $place AND select_type = $select_type");
  } else {
    $db->query("INSERT INTO formato_almacen (fo_homo, select_type, lugar, date_reg, $campo) VALUES ($fo_homo, $select_type, $place, CURRENT_TIMESTAMP, '{$db->escape($valor)}')");
    $db->query("UPDATE format_key SET restantes = restantes - 1 WHERE id = $id_key_format;");
  }
  if(($campo === 'registro' or $campo === 'date_reg') AND $select_type === '2'){
    if($campo === 'date_reg'){
      $valor = $_POST['numb'];
      $date_reg = $_POST['valor'];
    }
    $temp = lookup_precio_homo($valor, $date_reg);
    $precio = $temp[0][0];
    if($valor === '22'){
      $db->query("UPDATE formato_almacen SET precio = NUll, fo_sis = NULL, fo_uni = NULL, Banca = NULL, Ref_Banca = NULL, date_dept = NULL WHERE fo_homo = $fo_homo AND lugar = $place AND select_type = $select_type");
    }else{
      $db->query("UPDATE formato_almacen SET precio = $precio WHERE fo_homo = $fo_homo AND lugar = $place AND select_type = $select_type");
    }
  };
  if(($campo === 'registro' or $campo === 'date_reg') AND $select_type === '1'){
    if($campo === 'date_reg'){
      $valor = $_POST['numb'];
      }
    $precio = 0;
    if($valor === '1'){
      $precio = 70;
    }if($valor === '3'){
      $precio = 117;
    }
    if($valor === '2'){
      $db->query("UPDATE formato_almacen SET precio = NUll, fo_sis = NULL, fo_uni = NULL, Banca = NULL, Ref_Banca = NULL, date_dept = NULL WHERE fo_homo = $fo_homo AND lugar = $place AND select_type = $select_type");
    }else{
      $db->query("UPDATE formato_almacen SET precio = $precio WHERE fo_homo = $fo_homo AND lugar = $place AND select_type = $select_type");
    }
    
  };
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
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></scrip>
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
      <?php if($select_type === '1'): ?>
      <span>Folios de Formato Unico</span>
      <?php elseif($select_type === '2'): ?>
      <span>Folios de Formato Homologado</span>

      <?php endif ?>

      </strong>      
      <div class="pull-right">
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
    <form method="post" action="10-doc_add_many?select_type=<?php echo $select_type ?>" enctype="multipart/form-data" class="form-inline">
        <label>Desde:</label>
        <input type="number" name="inicio" class="mx-2 form-control text-center" value="<?= $inicio ?>" required> 
        <label>Hasta:</label>
        <input type="number" name="fin" class="mx-2 form-control text-center" value="<?= $fin ?>" required>
        <input type="hidden" name="select_type" value="<?php echo $select_type; ?>">   
        <button type="submit" name="10-doc_add_many" class="btn btn-primary btn-sm"><span class='glyphicon glyphicon-search'></span> Buscar</button>

      </form>
    </div>

    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <?php if($select_type === '1'): ?>
          <th>Numero de Folio</th>
          <th>Fecha de Registro</th>
          <th>Tipo de Formato</th>
          <th>Precio</th>
          <th>Banca</th>
          <th>Referencia Bancaria</th>
          <th>Fecha de Transferencia</th>
          <?php elseif($select_type === '2'): ?>
          <th>Numero de Folio</th>
          <th>Fecha de Registro</th>
          <th>Folio Sistema</th>
          <th>Folio Unico (Para nacimento EXCENTO)</th>
          <th>Tipo de Formato</th>
          <th>Precio</th>
          <th>Banca</th>
          <th>Referencia Bancaria</th>
          <th>Fecha de Transferencia</th>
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
                <td contenteditable="true" data-campo="precio" data-reg="<?= $i ?>"><?= $dato['precio'] ?? '' ?></td>
                <td contenteditable="true" data-campo="banca" data-reg="<?= $i ?>"><?= $dato['banca'] ?? '' ?></td>
                <td contenteditable="true" data-campo="Ref_Banca" data-reg="<?= $i ?>"><?= $dato['Ref_Banca'] ?? '' ?></td>
                <!-- <td contenteditable="true" data-campo="date_dept" data-reg="<?= $i ?>"><?= $dato['date_dept'] ?? 'AAAA-MM-DD' ?></td> -->
                <td>
                  <input value="<?php echo $dato['date_dept'] ?>" type="date" data-campo="date_dept" data-reg="<?= $i ?> name="start_date" class="form-control registro-fecha" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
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
                <td contenteditable="false" data-campo="precio" data-reg="<?= $i ?>"><?= $dato['precio'] ?? '' ?></td>
                <td contenteditable="false" data-campo="banca" data-reg="<?= $i ?>"><?= $dato['banca'] ?? '' ?></td>
                <td contenteditable="false" data-campo="Ref_Banca" data-reg="<?= $i ?>"><?= $dato['Ref_Banca'] ?? '' ?></td>
                <!-- <td contenteditable="true" data-campo="date_dept" data-reg="<?= $i ?>"><?= $dato['date_dept'] ?? 'AAAA-MM-DD' ?></td> -->
                <td>
                  <input value="<?php echo $dato['date_dept'] ?>" type="date" data-campo="date_dept" data-reg="<?= $i ?> name="start_date" class="form-control registro-fecha" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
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
                <input value="<?php echo $dato['date_dept'] ?>" type="date" data-campo="date_dept" data-reg="<?= $i ?> name="start_date" class="form-control registro-fecha" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
              </td>
              </tr>
            <?php elseif($select_type === '2' && $dato['registro'] == '22'): ?>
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
                <input value="<?php echo $dato['date_dept'] ?>" type="date" data-campo="date_dept" data-reg="<?= $i ?> name="start_date" class="form-control registro-fecha" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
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
// === Guardado AJAX al salir de celda ===
$('td[contenteditable="true"]').on('blur', function() {
  const td = $(this);
  const valor = td.text().trim();
  const campo = td.data('campo');
  const fo_homo = td.data('reg');
    const numb = td.data('numb');

  if(valor !== ''){
    $.post('', { action: 'save', campo, valor, fo_homo, numb}, function(res) {
      if (res.trim() === 'ok') {
        td.css('background', '#d4edda');
        setTimeout(() => td.css('background', '#fff'), 600);
      } else {
        td.css('background', '#f8d7da');
        console.log('Error:', res);
      }
    });
  }
});

// === Guardado AJAX para selects ===
$('.registro-select').on('change', function() {
  const select = $(this);
  const campo = select.data('campo');
  const valor = select.val();
  const fo_homo = select.data('reg');
  const date_reg = select.data('date');

  $.post('', { action: 'save', campo, valor, fo_homo, date_reg }, function(res) {
    if (res.trim() === 'ok') {
      select.css('background', '#d4edda');
      setTimeout(() => select.css('background', '#fff'), 600);
    } else {
      select.css('background', '#f8d7da');
      console.log('Error al guardar:', res);
    }
  });
});

$('.registro-fecha').on('change', function() {
  const fecha = $(this);
  const valor = fecha.val();
  const campo = fecha.data('campo');
  const fo_homo = fecha.data('reg');
  const numb = fecha.data('numb');


  $.post('', { action: 'save', campo, valor, fo_homo , numb}, function(res) {
    if (res.trim() === 'ok') {
      fecha.css('background', '#d4edda');
      setTimeout(() => fecha.css('background', '#fff'), 600);
    } else {
      fecha.css('background', '#f8d7da');
      console.log('Error al guardar:', res);
    }
  });
});

$('.fecha-registro').on('change', function() {
  const fecha = $(this);
  const valor = fecha.val();
  const campo = fecha.data('campo');
  const fo_homo = fecha.data('reg');
  const numb = fecha.data('numb');

  edited = fecha+" 00:00:00"

  $.post('', { action: 'save', campo, valor, fo_homo, numb }, function(res) {
    if (res.trim() === 'ok') {
      fecha.css('background', '#d4edda');
      setTimeout(() => fecha.css('background', '#fff'), 600);
    } else {
      fecha.css('background', '#f8d7da');
      console.log('Error al guardar:', res);
    }
  });
});

// === Cambiar cantidad de registros por página ===
$('#por_pagina').on('change', function() {
  const por_pagina = $(this).val();
  console.log(por_pagina)
  window.location = `?pagina=1&por_pagina=${por_pagina}&inicio=<?= $inicio ?>&fin=<?= $fin ?>&select_type=<?= $select_type ?>`;
});
</script>

<?php include_once('layouts/footer.php'); ?>
</html>
