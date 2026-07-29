<?php defined('SITE_ROOT'); ?>
<?php
  $page_title = 'Agregar Formato';
  require_once('includes/load.php');
  $user             = current_user();
  $all_categories   = find_all('categories');
  $all_photo        = find_all('media');
  $useradd          = $_SESSION["user_id"];
  $place = remove_junk(ucfirst($user['pla_us'])); 
  $usposition       = remove_junk(ucfirst($user['user_carg']));
  $select_type      = $_GET['select'];
  $area             = remove_junk(ucfirst($user['user_dept']));
  $id               = remove_junk(ucfirst($_GET['id']));

  $formatoHomologado = get_name_doc();

  $alam = alam_select($id);
  $alamid = $alam[0]['id'];

  $formatoUnico= ["","FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO", "FORMATO EXENTO"];
  $formatoUnicoPrecio = ["",70, NULL, 70];

  $anotacionMarignal= get_name_doc_anot($place);
  $anotacionMarignalPrecio = 216;
  // $formatoHomologado= ["NAC EXTEMPORANEO", "MATRIMONIO OFICIALÍA", "MATRIMONIO DOMICILIO","DEFUNCIÓN SOLTERO","DEFUNCIÓN CASADO","DIVORCIO","RECONOCIMIENTO","ADOPCIÓN Y TUTELA","INSCRIPCIÓN SENTENCIA","INSCRIPCIÓN EXTRANJERO","NACIMIENTO EXENTO","NAC EXTEMPORANEO EXENTO","MATRIMONIO OFICIALÍA EXENTO","MATRIMONIO DOMICILIO EXENTO","DEFUNCIÓN SOLTERO EXENTO","DEFUNCIÓN CASADO EXENTO","DIVORCIO EXENTO","RECONOCIMIENTO EXENTO","ADOPCIÓN Y TUTELA EXENTO","INSCRIPCIÓN SENTENCIA EXENTO","INSCRIPCIÓN EXTRANJERO EXENTO","CANCELADO","STOCK"];

?>

<?php
  if(isset($_POST['10-edit_registry'])){

    $data_1 = remove_junk($db->escape($_POST['data-1'])); //No. DE FOLIO HOMOLOGADO:
    $data_2 = remove_junk($db->escape($_POST['data-2'])); // FOLIO SISTEMA: 
    $data_3 = remove_junk($db->escape($_POST['data-3'])); //FOLIO FORMATO ÚNICO (NAC):

    $data_4 = remove_junk($db->escape($_POST['data-4']));// INSTITUCIÓN BANCARIA:
    $data_5 = remove_junk($db->escape($_POST['data-5'])); // No. De Referencia Bancaria y/o Oficio:
    $data_6 = remove_junk($db->escape($_POST['data-6'])); //  Fecha de Deposito:
    $data_7 = remove_junk($db->escape($_POST['data-7'])); //  Precio del Registro:


    $data_23 = remove_junk($db->escape($_POST['data-23']));
    $data_10 = remove_junk($db->escape($_POST['data-10']));


    $place = $user['pla_us'];
    $precio = 0;
    $fech_dato = substr( $data_10, 0, 10);

    if($select_type === '1'){
      $precio = $formatoUnicoPrecio[$data_23];
    }else if($select_type === '2'){
      $price = lookup_precio_homo($data_23, $fech_dato);
      $precio = $price[0][0];
    }else if($select_type === '3'){
      $precio = $data_3;
    }
    ?>
    <script> console.log("<?php echo remove_junk($data_2); ?>")</script>
    <?php

    global $db;
    $sql  = "UPDATE formato_almacen";
    $sql .=" SET date_reg = '{$data_10}', select_type = '{$select_type}', fo_homo = '{$data_1}', fo_sis = '{$data_2}', fo_uni = '{$data_3}', registro = '{$data_23}', precio = '{$precio}', banca = '{$data_4}', Ref_Banca = '{$data_5}', date_dept = '{$data_6}'";  
    $sql .=" WHERE id = {$id};";
    $db->query($sql);


    $session->msg("s", "El registro ha sido editado");

    if($select_type !== '3'){
      redirect('10-control_reception_neo?select_type='.$select_type);

    }else{
      redirect('10-control_reception_evo?select_type='.$select_type);
    }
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
    data_1.disabled  = true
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


<?php if($select_type === '1'): ?>
  <form method="post" action="10-edit_registry?select=<?php echo remove_junk($select_type); ?>&id=<?php echo remove_junk($id); ?>" enctype="multipart/form-data" class="clearfix">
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
          <?php if($i == $alam[0]['registro']): ?>
          <option value="<?php echo $i ?>" selected>
          <?php else: ?>
            <option value="<?php echo $i ?>">
          <?php endif;?>
            <?php print_r($formatoUnico[$i]); $i++?>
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
        <label for="data-10">Fecha de Registro:</label>
          <input value="<?php print_r($alam[0]['date_reg'])?>" type="datetime-local" name="data-10" class="form-control registro-fecha" placeholder="#" title="Fecha de Registro" data-toggle="tooltip">
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-1">No. folio:</label>
          <input type="hidden" value="<?php print_r($alam[0]['fo_homo'])?>" id="data-01" type="text" class="form-control" name="data-1" placeholder="#" title="Numero de folio" data-toggle="tooltip">
          <input value="<?php print_r($alam[0]['fo_homo'])?>" type="text" class="form-control" placeholder="#" title="Numero de folio" data-toggle="tooltip" disabled>
      </td>

      <!-- <td class="text-center" style="width: 5%;">
        <label for="data-3" class="control-label">No. Cadena de acta:</label><br>
          <input value="<?php print_r($alam[0]['fo_uni'])?>" id="data-03" type="text" class="form-control" name="data-3" placeholder="(opcional)" title="Numero de cadena de acta" data-toggle="tooltip" >
      </td> -->

      <td class="text-center" style="width: 10%;">
        <label for="data-4">INSTITUCION BANCARIA:</label>
          <input value="<?php print_r($alam[0]['banca'])?>" id="data-04" type="text" class="form-control" name="data-4" placeholder="Ej. Afirme, Banamex, etc." title="Insititucion bancaria donde se realizo el pago" data-toggle="tooltip" >
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-5">REFERENCIA DEPÓSITO:</label>
          <input value="<?php print_r($alam[0]['Ref_Banca'])?>" id="data-05" type="text" class="form-control" name="data-5" placeholder="#" title="Numero de referencia del depósito" data-toggle="tooltip" >
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-6" class="control-label">Fecha De Registro:</label><br>
        <input value="<?php print_r($alam[0]['date_dept'])?>" id="data-06" type="date" id="start" name="data-6" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" title="Fecha en la que se realizo el deposito" data-toggle="tooltip">
      </td>
    </table> 


    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="10-edit_registry" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
      </td>
    </table> 



    </div></div></div></div>
    </form>
<?php endif;?>

<?php if($select_type === '2'): ?>
  <form method="post" action="10-edit_registry?select=<?php echo remove_junk($select_type); ?>&id=<?php echo remove_junk($id); ?>" enctype="multipart/form-data" class="clearfix">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon glyphicon-home"></span> <span>Inicio de Solicitud</span></strong>
    <div class="pull-right">

    </div>
    </div>


    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Formato:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label for="data-23">TIPO DE REGISTRO: </label>
        <!-- <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio de subsidio." data-toggle="tooltip" > -->
        <select class="form-control" name="data-23" placeholder="Seleccionar" max="200" id='menuSelector' onchange="showSelectedMenu1()" >
        <option value="">[Seleccionar]</option>
        <?php $i = 0  ; while ($i <= count($formatoHomologado)):?>
          <?php if($i == $alam[0]['registro']):?>
          <option value="<?php echo $i ?>" selected>
            <?php else: ?>
          <option value="<?php echo $i ?>">
            <?php endif; ?>
            <?php print_r($formatoHomologado[$i]['Name']);  
            $i++?>
            
          </option>
        <?php endwhile; ?>
        </select>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table>

    <table class="table">
    <tr><th class="text-center" style="width: 30%;">Datos de Formato:</th></tr>
    </table>

    <div class="menu-content">
      <table class="table">
        <td class="text-center" style="width: 5%;">
          <label for="data-10">Fecha de Registro:</label>
            <input value="<?php print_r($alam[0]['date_reg'])?>" type="datetime-local" name="data-10" class="form-control registro-fecha" placeholder="#" title="Fecha de Registro" data-toggle="tooltip">
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-1">No. DE FOLIO HOMOLOGADO:</label>
          <input type="hidden" value="<?php print_r($alam[0]['fo_homo'])?>" id="data-01" type="text" class="form-control" name="data-1" placeholder="#" title="Numero de folio" data-toggle="tooltip">
          <input value="<?php echo $alam[0]['fo_homo'] ?>" id="data-1" type="text" class="form-control text-center" name="data-1" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" disabled>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-2">FOLIO SISTEMA:</label>
          <input value="<?php echo $alam[0]['fo_sis'] ?>" id="data-2" type="text" class="form-control form-number text-center" name="data-2" placeholder="" title="Folio de sistema" data-toggle="tooltip" >
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-3"> FOLIO FORMATO ÚNICO (NAC):</label>
          <input value="<?php echo $alam[0]['fo_uni'] ?>" id="data-3" type="text" class="form-control form-number text-center" name="data-3" placeholder="" title="(Solo nacimento)" data-toggle="tooltip" >
        </td>
          </table> 

      <table class="table"> 

        <td class="text-center" style="width: 10%;">
          <label for="data-4">INSTITUCIÓN BANCARIA:</label>
          <input value="<?php echo $alam[0]['banca'] ?>" id="data-4" type="text" class="form-control form-number text-center" name="data-4" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" >
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-6">No. De Referencia Bancaria y/o Oficio:</label>
          <input value="<?php echo $alam[0]['Ref_Banca'] ?>" id="data-5" type="text" class="form-control form-number text-center" name="data-5" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" >
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-6" class="control-label">Fecha de Deposito:</label><br>
          <input value="<?php echo $alam[0]['date_dept'] ?>" id="data-6" name="data-6" type="date" id="end" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center">
        </td>

      </table> 
    </div>

    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="10-edit_registry" class="btn btn-accept"  <?php //id="waside" onclick="button_add(true)"?>><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
      </td>
    </table> 
    </div></div></div></div>
    </form>
<?php endif;?>

<?php if($select_type === '3'): ?>
  <form method="post" action="10-edit_registry?select=<?php echo remove_junk($select_type); ?>&id=<?php echo remove_junk($id); ?>" enctype="multipart/form-data" class="clearfix">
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
        <label for="data-23">ANOTACIONES MARGINALES:</label>
        <!-- <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio de subsidio." data-toggle="tooltip" > -->
        <select class="form-control" name="data-23" placeholder="Seleccionar" max="200" id='menuSelector' onchange="showSelectedMenu()" >
          <option value="">[Seleccionar]</option>
        <?php $i = 1; while ($i < count($anotacionMarignal)):?>
          <?php if($i == $alam[0]['registro']): ?>
          <option value="<?php echo $i ?>" selected>
          <?php else: ?>
            <option value="<?php echo $i ?>">
          <?php endif;?>
            <?php print_r($anotacionMarignal[$i]['name_doc']); $i++?>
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
        <label for="data-10">Fecha de Registro:</label>
        <?php $date_reg = substr($alam[0]['date_reg'], 0, 10) ?>
          <input value="<?php print_r($date_reg)?>" type="date" name="data-10" class="form-control registro-fecha" placeholder="#" title="Fecha de Registro" data-toggle="tooltip">
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-4">Precio:</label>
          <input value="<?php print_r($alam[0]['precio'])?>" id="data-03" type="text" class="form-control" name="data-3" placeholder="Ej. Afirme, Banamex, etc." title="Insititucion bancaria donde se realizo el pago" data-toggle="tooltip" >
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-4">INSTITUCION BANCARIA:</label>
          <input value="<?php print_r($alam[0]['banca'])?>" id="data-04" type="text" class="form-control" name="data-4" placeholder="Ej. Afirme, Banamex, etc." title="Insititucion bancaria donde se realizo el pago" data-toggle="tooltip" >
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-5">REFERENCIA DEPÓSITO:</label>
          <input value="<?php print_r($alam[0]['Ref_Banca'])?>" id="data-05" type="text" class="form-control" name="data-5" placeholder="#" title="Numero de referencia del depósito" data-toggle="tooltip" >
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-6" class="control-label">Fecha De Registro:</label><br>
        <input value="<?php print_r($alam[0]['date_dept'])?>" id="data-06" type="date" id="start" name="data-6" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" title="Fecha en la que se realizo el deposito" data-toggle="tooltip">
      </td>
    </table> 


    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="10-edit_registry" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
      </td>
    </table> 



    </div></div></div></div>
    </form>
<?php endif;?>
<?php include_once('layouts/footer.php'); ?>