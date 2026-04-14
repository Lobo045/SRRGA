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


$ult_res = lookuplast_format($place, $select_type);

$format_info = search_keyFormat($user['pla_us'], $select_type);
if($format_info[0] === NULL){
    $session->msg("d", "NO TIENE NUMEROS DE FOLIO PARA ");
    redirect('10-control_reception_neo?select_type='.$select_type);
}
// $ult_res = lookuplast_format($place, $select_type);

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


if($ult_res[0]['fo_homo'] > $inicio or $ult_res[0]['fo_homo'] > $fin){
  $session->msg("d", "Folio Emepezar: ".$ult_res[0]['fo_homo']." Folio Inicio: ".$inicio." Folio Final: ".$fin);
  redirect('10-control_reception_neo?select_type='.$select_type);
}

$offset = ($pagina - 1) * $por_pagina;

// ====== GUARDADO AJAX ======
if (isset($_POST['action']) && $_POST['action'] === 'bulk_save') {

  $rows = json_decode($_POST['rows'], true);

  foreach ($rows as $row) {

    $fo_homo = intval($row['fo_homo']);

    $date_reg = $row['date_reg'] ?? null;
    $registro = $row['registro'] ?? null;
    $precio = $row['precio'] ?? null;
    $banca = $row['banca'] ?? null;
    $ref = $row['Ref_Banca'] ?? null;
    $date_dept = $row['date_dept'] ?? null;
    $fo_sis = $row['fo_sis'] ?? null;
    $fo_uni = $row['fo_uni'] ?? null;

    if($fo_homo != NULL){
      echo"<script>console.log('".$date_reg."')</script>\n";
      if($row)
        $db->query("
          INSERT INTO formato_almacen
          (fo_homo, select_type, lugar, date_reg, registro, precio, banca, Ref_Banca, date_dept, fo_sis, fo_uni)
          VALUES
          ($fo_homo, $select_type, $place,
          '{$db->escape($date_reg)}',
          '{$db->escape($registro)}',
           {$db->escape($precio)},
          '{$db->escape($banca)}',
          '{$db->escape($ref)}',
          '{$db->escape($date_dept)}',
          '{$db->escape($fo_sis)}',
          '{$db->escape($fo_uni)}')
        ");

      $db->query("UPDATE format_key SET restantes = restantes - 1 WHERE id = $id_key_format;");
    }

  }

  echo "ok";
  exit;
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
          <th>Precio</th>
          <th>Banca</th>
          <th>Referencia Bancaria</th>
          <th>Fecha de Transferencia</th>
        </tr>
      </thead>
      <tbody>
        <?php for ($i = $inicio; $i <= $fin; $i++): 
          $dato = $datos[$i] ?? [];
        ?>
          <tr>
            <td contenteditable="false" data-campo="fo_homo" data-reg="<?= $i ?>"><?= $i ?? '' ?></td>

            <?php if($select_type === '1' && $dato['registro'] != '2'):?>
              <td>
                <input value="<?php echo $data_16 ?>" type="date" data-campo="date_reg" data-reg="<?= $i ?> name="start_date" class="form-control fecha-registro" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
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
                <td contenteditable="true" data-campo="precio" data-reg="<?= $i ?>"><?= $formatoUnicoPrecio[$data_23] ?? '' ?></td>
                <td contenteditable="true" data-campo="banca" data-reg="<?= $i ?>"><?= $data_4 ?? '' ?></td>
                <td contenteditable="true" data-campo="Ref_Banca" data-reg="<?= $i ?>"><?= $data_5 ?? '' ?></td>
                <td>
                  <input value="<?php echo $data_6 ?>" type="date" data-campo="date_dept" data-reg="<?= $i ?> name="start_date" class="form-control registro-fecha" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
                </td>
                </tr>
            <?php elseif($select_type === '1' && $dato['registro'] === '2'):
              $fech_dato = substr( $dato['date_reg'], 0, 10);
              ?>
              <td>
                <input value="<?php echo $fech_dato ?>" type="date" data-campo="date_reg" data-reg="<?= $i ?> name="start_date" class="form-control fecha-registro" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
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
                <td contenteditable="false" data-campo="precio" data-reg="<?= $i ?>"><?= $formatoUnicoPrecio[$data_23] ?? '' ?></td>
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

  </div>
</div>
</div>

<script>
$('#guardarTodo').on('click', function(e){
  e.preventDefault();

  let data = [];

  $('tbody tr').each(function(){
    let row = {};
    let tr = $(this);

    // folio
    row.fo_homo = tr.find('[data-campo="fo_homo"]').text().trim();

    // contenteditable fields
    tr.find('[contenteditable="true"]').each(function(){
      let campo = $(this).data('campo');
      let valor = $(this).text().trim();
      row[campo] = valor;
    });

    // inputs (date)
    tr.find('input').each(function(){
      let campo = $(this).data('campo');
      if(campo){
        row[campo] = $(this).val();
      }
    });

    // selects
    tr.find('select').each(function(){
      let campo = $(this).data('campo');
      row[campo] = $(this).val();
    });

    data.push(row);
  });

  console.log(data);

  $.ajax({
    url: '',
    method: 'POST',
    data: {
      action: 'bulk_save',
      rows: JSON.stringify(data)
    },
    success: function(res){
      console.log(res);
      window.location.href = "10-control_reception_neo?select_type=<?= $select_type ?>";
    },
    error: function(err){
      console.log(err);
      alert("Error al guardar ❌");
    }
  });
});

</script>

<?php include_once('layouts/footer.php'); ?>
</html>
