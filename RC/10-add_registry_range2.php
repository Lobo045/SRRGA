<?php defined('SITE_ROOT'); ?>
<?php
  $page_title = 'Agregar Formato';
  require_once('includes/load.php');
  $user             = current_user();
  $all_categories   = find_all('categories');
  $all_photo        = find_all('media');
  $useradd          = $_SESSION["user_id"];
  $usposition       = remove_junk(ucfirst($user['user_carg']));
  $select_type      = $_GET['select'];
  $area             = remove_junk(ucfirst($user['user_dept']));
  $place          = $user['pla_us'];
  $format_info = search_keyFormat($user['pla_us'], $select_type);


  $formatoHomologado = get_name_doc();

  $formatoUnico= ["","FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO", "FORMATO ÚNICO EXCENTO"];
  $formatoUnicoPrecio = ["",70, NULL, 117];


  $unic_info = search_keyFormat($user['pla_us'], $select_type);
  $noFolio = (int)$unic_info[0]['ra2_entr'] - (int)$unic_info[0]['restantes'] + 1;
  $newNum = (int)$unic_info[0]['restantes'];
  $idFormatKey = $unic_info[0]['id'];

  // $formatoHomologado= ["NAC EXTEMPORANEO", "MATRIMONIO OFICIALÍA", "MATRIMONIO DOMICILIO","DEFUNCIÓN SOLTERO","DEFUNCIÓN CASADO","DIVORCIO","RECONOCIMIENTO","ADOPCIÓN Y TUTELA","INSCRIPCIÓN SENTENCIA","INSCRIPCIÓN EXTRANJERO","NACIMIENTO EXENTO","NAC EXTEMPORANEO EXENTO","MATRIMONIO OFICIALÍA EXENTO","MATRIMONIO DOMICILIO EXENTO","DEFUNCIÓN SOLTERO EXENTO","DEFUNCIÓN CASADO EXENTO","DIVORCIO EXENTO","RECONOCIMIENTO EXENTO","ADOPCIÓN Y TUTELA EXENTO","INSCRIPCIÓN SENTENCIA EXENTO","INSCRIPCIÓN EXTRANJERO EXENTO","CANCELADO","STOCK"];

?>

<?php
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

    // check if exists
    $check = $db->query("SELECT id FROM formato_almacen WHERE fo_homo = $fo_homo");

    if ($check->num_rows > 0) {

      $db->query("
        UPDATE formato_almacen SET
          date_reg = '{$db->escape($date_reg)}',
          registro = '{$db->escape($registro)}',
          precio = '{$db->escape($precio)}',
          banca = '{$db->escape($banca)}',
          Ref_Banca = '{$db->escape($ref)}',
          date_dept = '{$db->escape($date_dept)}',
          fo_sis = '{$db->escape($fo_sis)}',
          fo_uni = '{$db->escape($fo_uni)}'
        WHERE fo_homo = $fo_homo AND lugar = $place AND select_type = $select_type
      ");

    } else {

      $db->query("
        INSERT INTO formato_almacen
        (fo_homo, select_type, lugar, date_reg, registro, precio, banca, Ref_Banca, date_dept, fo_sis, fo_uni)
        VALUES
        ($fo_homo, $select_type, $place,
        '{$db->escape($date_reg)}',
        '{$db->escape($registro)}',
        '{$db->escape($precio)}',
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

<?php include_once('layouts/header.php'); ?>

<script>
function showSelectedMenu() {
  const selector = document.getElementById('menuSelector');
  const selectedValue = selector.value;


  const data_1 = document.getElementById("data-01")
  const data_3 = document.getElementById("data-03")
  const data_4 = document.getElementById("data-04")
  const data_5 = document.getElementById("data-05")
  const data_6 = document.getElementById("data-06")
  valueSelected = parseInt(selectedValue)

  if(selectedValue == 1){
    data_1.disabled  = false
    data_3.disabled  = false
    data_4.disabled  = false
    data_5.disabled  = false
    data_6.disabled  = false 

  }else if(valueSelected == 2){
    data_3.disabled  = true
    data_4.disabled  = true
    data_5.disabled  = true
    data_6.disabled  = true 

  }
  data_3.value = "";
  data_4.value = "";
  data_5.value = "";
  data_6.value = "";

}


function showSelectedMenu1() {
  const selector = document.getElementById('menuSelector');
  const selectedValue = selector.value;
  const selectedOption = selector.options[selector.selectedIndex];
  const selectedText = selectedOption.text;

  const data_1 = document.getElementById("data-1")
  const data_2 = document.getElementById("data-2")
  const data_3 = document.getElementById("data-3")
  const data_4 = document.getElementById("data-4")
  const data_5 = document.getElementById("data-5")
  const data_6 = document.getElementById("data-6")


  valueSelected = parseInt(selectedValue)
  if(valueSelected <= 9){
    data_1.disabled  = false
    data_2.disabled  = false
    data_3.disabled  = true
    data_4.disabled  = false
    data_5.disabled  = false
    data_6.disabled  = false 

  }else if(valueSelected >= 10 && valueSelected <= 20){
    if(valueSelected == 11){
    data_3.disabled  = false 
    }
    data_4.disabled  = true
  }else if(valueSelected == 22){
    data_2.disabled  = true
    data_3.disabled  = true
    data_4.disabled  = true
    data_5.disabled  = true  
  }
  data_2.value = "";
  data_3.value = "";
  data_4.value = "";
  data_5.value = "";
  data_6.value = "";

}

</script>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<?php if(IS_NULL($select_type)): ?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-th-list"></span>
      <span>Seleccionar Tipo: <?php echo remove_junk($date_complet); ?></span>
      </strong>
    </div>
    <div class="panel-body">
      <a href="10-add_registry?select=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span></span> Formato Unico</a>
      <a href="10-add_registry?select=2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Formato Homologado</a>

      <a class="btn btn-danger" href="10-control_reception"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div></div></div></div>
<?php endif; ?>


<?php if($select_type === '1'): ?>
<form method="POST" action="">
  <input type="hidden" name="bulk_save" value="1">    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon glyphicon-home"></span> <span>Ingresar Folios por Rango</span></strong>
    <div class="pull-right">
    <div class="pull-right">
        <a href="10-doc_add_many?select_type=1" class="btn btn-danger"><span class='glyphicon glyphicon-circle-arrow-left'></span> Regresar </a>
    </div>

    </div>
    </div>

    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Folio Inicio</th>
          <th>Folio Final</th>
          <th>Fecha de Registro</th>
          <th>Tipo de Formato</th>
          <th>Precio</th>
          <th>Banca</th>
          <th>Referencia Bancaria</th>
          <th>Fecha de Transferencia</th>
        </tr>
      </thead>
      <tbody>
          <tr>
            <td contenteditable="false" data-campo="fo_homo_inicio" data-reg="<?= $i ?>"><?= $noFolio ?? '' ?></td>
            <td contenteditable="true" data-campo="fo_homo_final" data-reg="<?= $i ?>"><?= '' ?></td>

              <td>
                <input value="<?php echo $fech_dato ?>" type="date" data-campo="date_reg" data-reg="<?= $i ?>" name="start_date" class="form-control fecha-registro" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
              </td>       
              <td>
                
                <select class="form-control registro-select" data-campo="registro" data-reg="<?= $i ?>" date-reg="<?= $fech_dato ?>">
                  <option value="">-- Seleccionar --</option>
                  <?php $n = 1; while ($n < count($formatoUnico)):?>
                    <option value="<?php echo $n ?>">
                      <?php print_r($formatoUnico[$n]);  
                      $n++?>
                    </option>
                  <?php endwhile; ?>
                </select>
                </td>
                <td contenteditable="false" data-campo="precio" data-reg="<?= $i ?>"><?= $dato['precio'] ?? '' ?></td>
                <td contenteditable="true" data-campo="banca" data-reg="<?= $i ?>"><?= $dato['banca'] ?? '' ?></td>
                <td contenteditable="true" data-campo="Ref_Banca" data-reg="<?= $i ?>"><?= $dato['Ref_Banca'] ?? '' ?></td>
                <td>
                  <input value="<?php echo $dato['date_dept'] ?>" type="date" data-campo="date_dept" data-reg="<?= $i ?>" name="start_date" class="form-control registro-fecha" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
                </td>
                </tr>
      </tbody>
    </table>
    
    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
        <button id="guardarTodo" class="btn btn-success"><span class='glyphicon glyphicon-save'></span> Guardar</button>
      </td>
    </table> 



    </div></div></div></div>
    </form>
  <?php endif;?>
<script>
$('#guardarTodo').on('click', function(e){
  e.preventDefault();

  let data = [];

  $('tbody tr').each(function(){
    let row = {};
    let tr = $(this);

    // folio
    row.fo_homo = tr.find('[data-campo="fo_homo_inicio"]').text().trim();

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
      alert("Guardado correctamente ✅");
    },
    error: function(err){
      console.log(err);
      alert("Error al guardar ❌");
    }
  });
});

</script>

<?php include_once('layouts/footer.php'); ?>