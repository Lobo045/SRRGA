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

  $formatoHomologado = get_name_doc();

  $formatoUnico= ["","FORMATO ÚNICO PAGADO"];

  $unic_info = search_keyFormat($user['pla_us'], $select_type);
  $noFolio = (int)$unic_info[0]['ra2_entr'] - (int)$unic_info[0]['restantes']+1;

  $idFormatKey = $unic_info[0]['id']

  // $formatoHomologado= ["NAC EXTEMPORANEO", "MATRIMONIO OFICIALÍA", "MATRIMONIO DOMICILIO","DEFUNCIÓN SOLTERO","DEFUNCIÓN CASADO","DIVORCIO","RECONOCIMIENTO","ADOPCIÓN Y TUTELA","INSCRIPCIÓN SENTENCIA","INSCRIPCIÓN EXTRANJERO","NACIMIENTO EXENTO","NAC EXTEMPORANEO EXENTO","MATRIMONIO OFICIALÍA EXENTO","MATRIMONIO DOMICILIO EXENTO","DEFUNCIÓN SOLTERO EXENTO","DEFUNCIÓN CASADO EXENTO","DIVORCIO EXENTO","RECONOCIMIENTO EXENTO","ADOPCIÓN Y TUTELA EXENTO","INSCRIPCIÓN SENTENCIA EXENTO","INSCRIPCIÓN EXTRANJERO EXENTO","CANCELADO","STOCK"];

?>

<?php
  if(isset($_POST['10-add_registry_multiple'])){
    $data_1 = remove_junk($db->escape($_POST['data-1'])); //No. DE FOLIO HOMOLOGADO:
    $data_2 = remove_junk($db->escape($_POST['data-2'])); // FOLIO SISTEMA: 
    $data_3 = remove_junk($db->escape($_POST['data-3'])); //FOLIO FORMATO ÚNICO (NAC):

    $data_4 = remove_junk($db->escape($_POST['data-4']));// INSTITUCIÓN BANCARIA:
    $data_5 = remove_junk($db->escape($_POST['data-5'])); // No. De Referencia Bancaria y/o Oficio:
    $data_6 = remove_junk($db->escape($_POST['data-6'])); //  Fecha de Deposito:

    $data_7 = remove_junk($db->escape($_POST['data-7'])); // Fecha del dia
    $data_8 = remove_junk($db->escape($_POST['data-8'])); // Numero de formatos ingresados

    $data_23 = remove_junk($db->escape($_POST['data-23']));//Registro
    $place = $user['pla_us'];
    $precio = 0;

    if($data_23 === '1' and $select_type === '1'){
    $precio = 68;
    }
 
    $high = (int)$unic_info[0]['ra2_entr'];
    $low =(int)$unic_info[0]['ra2_entr'] - (int)$unic_info[0]['restantes']+1;
    
    if($noFolio + $data_8-1 > $high){
      $session->msg("d", "Favor de ingresar docuemtos con el rango entre {$low} y {$high}");

      redirect('10-control_reception');
    }
    $i = 0;


    global $db;
    $sql  = "INSERT INTO formato_almacen (select_type,lugar,date_reg, cancel ,fo_homo,fo_sis,fo_uni,registro,precio,banca,Ref_Banca, date_dept";
    $sql .=") VALUES ";  
    while($i < $data_8-1){
    $sql .=" ('{$select_type}', '{$place}', '{$data_7} 00:00:00', CURRENT_TIMESTAMP,'{$data_1}', '{$data_2}','{$data_3}', {$data_23},'{$precio}','{$data_4}', '{$data_5}', '{$data_6}'),";
    $i = $i + 1;
    (int)$data_1 = (int)$data_1 + 1;
    }
    $sql .=" ('{$select_type}', '{$place}', '{$data_7} 00:00:00', CURRENT_TIMESTAMP,'{$data_1}', '{$data_2}','{$data_3}', {$data_23},'{$precio}','{$data_4}', '{$data_5}', '{$data_6}');";
    $db->query($sql);

    $newNum = (int)$unic_info[0]['restantes'] - $data_8 ;


    $sql1  = "UPDATE format_key";
    $sql1 .=" SET restantes = {$newNum}";  
    $sql1 .=" WHERE id = {$idFormatKey};";
    $db->query($sql1);

    $session->msg("s", "Agregado Correcto");

    redirect('10-control_reception');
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
    data_3.disabled  = false
    data_4.disabled  = false
    data_5.disabled  = false
    data_6.disabled  = false 

  }else if(valueSelected >= 10 && valueSelected <= 20){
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
      <a href="10-add_registry_multiple?select=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span></span> Formato Unico</a>

      <a class="btn btn-danger" href="10-control_reception"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div></div></div></div>
<?php endif; ?>


<?php if($select_type === '1'): ?>
  <form method="post" action="10-add_registry_multiple?select=<?php echo remove_junk($select_type); ?>" enctype="multipart/form-data" class="clearfix">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon glyphicon-home"></span> <span>Inicio de Solicitud </span></strong>
    <div class="pull-right">

    </div>
    </div>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Formato:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label for="data-23">FORMATO ÚNICO:</label>
        <!-- <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio de subsidio." data-toggle="tooltip" > -->
        <select class="form-control" name="data-23" placeholder="Seleccionar" max="200" id='menuSelector' onchange="showSelectedMenu()" >
        <option value="">[Seleccionar]</option>
        <?php $i = 1; while ($i < count($formatoUnico)):?>
          <option value="<?php echo $i ?>">
            <?php print_r($formatoUnico[$i]);  
            $i++?>
          </option>
        <?php endwhile; ?>
        ?>
        </select>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table>

    <table class="table">
    <tr><th class="text-center" style="width: 30%;">Datos de Formato Pagado:</th></tr>
    </table>

    <table class="table menu-content">
      <td class="text-center" style="width: 5%;">
        <label for="data-1">No. folio inicial:</label>
          <input value="<?php echo $noFolio ?>" id="data-01" type="text" class="form-control" name="data-1" placeholder="#" title="Numero de folio" data-toggle="tooltip" >
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-3" class="control-label">No. Cadena de acta:</label><br>
          <input id="data-03" type="text" class="form-control" name="data-3" placeholder="(opcional)" title="Numero de cadena de acta" data-toggle="tooltip" >
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="data-4">INSTITUCION BANCARIA:</label>
          <input id="data-04" type="text" class="form-control" name="data-4" placeholder="Ej. Afirme, Banamex, etc." title="Insititucion bancaria donde se realizo el pago" data-toggle="tooltip" >
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-5">REFERENCIA DEPÓSITO:</label>
          <input id="data-05" type="text" class="form-control" name="data-5" placeholder="#" title="Numero de referencia del depósito" data-toggle="tooltip" >
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-6" class="control-label">Fecha De Registro (Bancario):</label><br>
        <input id="data-06" type="date" id="start" name="data-6" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" title="Fecha en la que se realizo el deposito" data-toggle="tooltip">
      </td>
    </table> 

        <table class="table menu-content">
      <td class="text-center" style="width: 5%;">
        <label for="data-7" class="control-label">Dia que Se hizo el registro:</label><br>
        <input id="data-07" type="date" id="start" name="data-7" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" title="Fecha en la que se realizaron los registros" data-toggle="tooltip">
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-8" class="control-label">No. de Actas que se registraron:</label><br>
          <input id="data-08" type="text" class="form-control" name="data-8" placeholder="Cuantos numero de folios se utilizaron" title="No. de Folios que se usaron" data-toggle="tooltip" >
      </td>

    </table> 


    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="10-add_registry_multiple" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
      </td>
    </table> 



    </div></div></div></div>
    </form>
  <?php endif;?>

<?php include_once('layouts/footer.php'); ?>