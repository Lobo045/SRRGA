<?php defined('SITE_ROOT'); ?>
<?php
  $page_title = 'Agregar Formato';
  require_once('includes/load.php');
  $user             = current_user();
  $useradd          = $_SESSION["user_id"];
  $select_type      = $_GET['select'];
  $area             = remove_junk(ucfirst($user['user_dept']));
  $place            = remove_junk(ucfirst($user['pla_us']));

  $formatoHomologado = get_name_doc();

  $formatoUnico= ["","FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO", "FORMATO ÚNICO EXENTO"];

  $antacionesNames = get_name_doc_anot($place);

  $unic_info = search_keyFormat($user['pla_us'], $select_type);
  $noFolio = (int)$unic_info[0]['ra2_entr'] - (int)$unic_info[0]['restantes'] + 1;
  $newNum = (int)$unic_info[0]['restantes'] - 1;
  $idFormatKey = $unic_info[0]['id']
?>

<?php
  if(isset($_POST['10-add_registry'])){
    $data_1 = remove_junk($db->escape($_POST['data-1'])); //No. DE FOLIO HOMOLOGADO:
    $data_2 = remove_junk($db->escape($_POST['data-2'])); // FOLIO SISTEMA: 
    $data_3 = remove_junk($db->escape($_POST['data-3'])); //FOLIO FORMATO ÚNICO (NAC):

    $data_4 = remove_junk($db->escape($_POST['data-4']));// INSTITUCIÓN BANCARIA:
    $data_5 = remove_junk($db->escape($_POST['data-5'])); // No. De Referencia Bancaria y/o Oficio:
    $data_6 = remove_junk($db->escape($_POST['data-6'])); //  Fecha de Deposito:


    $data_10 = remove_junk($db->escape($_POST['data-10'])); //  Fecha de Registro:
    $data_23_raw = $_POST['data-23'] ?? '';
    $data_23 = remove_junk($db->escape(is_array($data_23_raw) ? ($data_23_raw[0] ?? '') : $data_23_raw));//Registro
    $place = $user['pla_us'];
    $precio = 0;


    if($data_23 === '1' and $select_type === '1'){
      $precio = 70;
    }else if($select_type === '2'){
      $price = lookup_precio($data_23);
      $precio = $price[0]['price'];
    }elseif($select_type === '3'){
      $precio = 216;
    }


    if($select_type === '1' || $select_type === '2'){
    if($select_type === '1' && $data_23 === '2'){

        $res_now = lookup_fohomo($select_type, $data_1, $place);
        $id_res = $res_now[0]['id'];

        if($res_now[0]['fo_homo'] === $data_1){
          
          global $db;
          $sql  = "UPDATE formato_almacen";
          $sql .=" SET fo_sis = NULL, registro = 2, precio = 0, banca = NULL, Ref_Banca = NULL, date_dept = NULL, cancel = CURRENT_TIMESTAMP";  
          $sql .=" WHERE fo_homo = {$data_1} and lugar = {$place} and id = {$id_res};";
          $db->query($sql);

          $session->msg("s", "El documento con el folio {$data_1} ha sido cancelado");
          redirect('10-control_reception_neo?select_type='.$select_type);

        }else{
          $session->msg("s", "No se encotro el numero de folio");
          redirect('10-control_reception_neo?select_type='.$select_type);
        }

    }else if ($select_type === '2' and $data_23 === '22'){
        $res_now = lookup_fohomo($select_type,$data_1, $place);
        $id_res = $res_now[0]['id'];

        if($res_now[0]['fo_homo'] === $data_1){
          
          global $db;
          $sql  = "UPDATE formato_almacen";
          $sql .=" SET fo_sis = NULL, fo_uni = NULL, registro = 22, precio = 0, banca = NULL, Ref_Banca = NULL, date_dept = NULL, cancel = CURRENT_TIMESTAMP";  
          $sql .=" WHERE fo_homo = {$data_1} and lugar = {$place} and id = {$id_res};";
          $db->query($sql);

          $session->msg("s", "El documento con el folio {$data_1} ha sido cancelado");
          redirect('10-control_reception_neo?select_type='.$select_type);

        }else{
          $session->msg("s", "No se encotro el numero de folio");
          redirect('10-control_reception_neo?select_type='.$select_type);
        }
    }
    else{
      
    global $db;
    $sql  = "INSERT INTO formato_almacen (select_type,lugar,date_reg, cancel ,fo_homo,fo_sis,fo_uni,registro,precio,banca,Ref_Banca, date_dept";
    $sql .=") VALUES (";  
    $sql .=" '{$select_type}', '{$place}', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP,'{$data_1}', '{$data_2}','{$data_3}', {$data_23},'{$precio}','{$data_4}', '{$data_5}', '{$data_6}');";
    $db->query($sql);

    $sql1  = "UPDATE format_key";
    $sql1 .=" SET restantes = {$newNum}";  
    $sql1 .=" WHERE id = {$idFormatKey};";
    $db->query($sql1);

    $session->msg("s", "Agregado Correcto");

    redirect('10-control_reception_neo?select_type='.$select_type);
    }
  }elseif($select_type === '3'){
    global $db;
    $num_anot = max(1, min(10, intval($_POST['num-anotaciones'] ?? 1)));
    for ($n = 0; $n < $num_anot; $n++) {
      $sql  = "INSERT INTO formato_almacen (select_type,lugar,date_reg,cancel,registro,precio,banca,Ref_Banca,date_dept)";
      $sql .= " VALUES ('{$select_type}','{$place}','{$data_10}',CURRENT_TIMESTAMP,{$data_23},'{$precio}','{$data_4}','{$data_5}','{$data_6}')";
      $db->query($sql);
    }
    $msg_txt = $num_anot > 1 ? "Se agregaron {$num_anot} anotaciones correctamente." : "Agregado Correcto";
    $session->msg("s", $msg_txt);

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
  <form method="post" action="10-add_registry?select=<?php echo remove_junk($select_type); ?>" enctype="multipart/form-data" class="clearfix">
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
        <label for="data-1">No. folio:</label>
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
        <label for="data-6" class="control-label">Fecha De Registro:</label><br>
        <input id="data-06" type="date" id="start" name="data-6" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" title="Fecha en la que se realizo el deposito" data-toggle="tooltip">
      </td>
    </table> 


    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="10-add_registry" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
      </td>
    </table> 



    </div></div></div></div>
    </form>
  <?php endif;?>

<?php if($select_type === '2'): ?>
  <form id='form2' method="post" action="10-add_registry?select=<?php echo remove_junk($select_type); ?>" enctype="multipart/form-data" class="clearfix">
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
        <select class="form-control" name="data-23" placeholder="Seleccionar" max="200" id='menuSelector' onchange="showSelectedMenu1()" required>
        <option value="">[Seleccionar]</option>
        <?php $i = 1  ; while ($i <= count($formatoHomologado)):?>
          <option value="<?php echo $i ?>">
            <?php print_r($formatoHomologado[$i]['Name']);  
            $i++?>
          </option>
        <?php endwhile; ?>
        ?>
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
          <label for="data-1">NO. DE FOLIO HOMOLOGADO:</label>
          <input value='<?php echo $noFolio ?>' id="data-1" type="text" class="form-control text-center" name="data-1" placeholder="No." title="Folio Homologado:" data-toggle="tooltip" >
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-2">FOLIO SISTEMA:</label>
          <input id="data-2" type="text" class="form-control form-number text-center" name="data-2" placeholder="Numero de Folo de Sistema" title="Numero de Acta" data-toggle="tooltip" required>
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-3"> FOLIO FORMATO ÚNICO (NAC):</label>
          <input id="data-3" type="text" class="form-control form-number text-center" name="data-3" placeholder="" title="(Solo nacimento)" data-toggle="tooltip" disabled>
        </td>
          </table> 

      <table class="table"> 

        <td class="text-center" style="width: 10%;">
          <label for="data-4">INSTITUCIÓN BANCARIA:</label>
          <input id="data-4" type="text" class="form-control form-number text-center" name="data-4" placeholder="Afirme, Banamex, etc" title="Lugar Donde se Realizo el Deposito" data-toggle="tooltip" >
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-6">No. De Referencia Bancaria y/o Oficio:</label>
          <input id="data-5" type="text" class="form-control form-number text-center" name="data-5" placeholder="No." title="Numero de Referencia Bancaria y/o Oficio" data-toggle="tooltip" >
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-6" class="control-label">Fecha de Deposito:</label><br>
          <input id="data-6" name="data-6" type="date" id="end" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center">
        </td>

      </table> 
    </div>

    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="10-add_registry" class="btn btn-accept"  <?php //id="waside" onclick="button_add(true)"?>><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
      </td>
    </table> 
    </div></div></div></div>
    </form>
  <?php endif;?>

<?php if($select_type === '3'): ?>
  <form method="post" action="10-add_registry?select=<?php echo remove_junk($select_type); ?>" enctype="multipart/form-data" class="clearfix">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix" >
      <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24">
        <path fill="currentColor" d="M19 13a1 1 0 0 0-1 1v7a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1h7a1 1 0 0 0 0-2H3a3 3 0 0 0-3 3v18a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3v-7a1 1 0 0 0-1-1" stroke-width="0.4" stroke="currentColor"/>
        <path fill="currentColor" d="M8.73 12.52a.51.51 0 0 0-.35.36l-.56 2.24l-1.25 1.25a.74.74 0 0 0 0 1.06a.75.75 0 0 0 1.06 0l1.26-1.26l2.21-.55a.52.52 0 0 0 .36-.36a.48.48 0 0 0-.13-.48l-2.11-2.13a.5.5 0 0 0-.49-.13M23.71.29a1 1 0 0 0-1.42 0l-.89.9a2 2 0 0 0-1.54.21h-.05a3 3 0 0 0-4.23 0L12 5a1 1 0 1 0 1.41 1.42L17 2.76a1 1 0 0 1 1.4 0l-.7.7a.5.5 0 0 0 0 .71l2.12 2.13a.5.5 0 0 0 .35.15a.47.47 0 0 0 .35-.15l1.77-1.76a2 2 0 0 0 .52-1.94l.9-.89a1 1 0 0 0 0-1.42" stroke-width="0.4" stroke="currentColor"/>
        <path fill="currentColor" d="M12.4 14.22a.5.5 0 0 0 .36-.15l6.35-6.35a.5.5 0 0 0 0-.71L17 4.89a.51.51 0 0 0-.71 0l-6.36 6.36a.48.48 0 0 0 0 .7l2.12 2.12a.5.5 0 0 0 .35.15" stroke-width="0.4" stroke="currentColor"/>
      </svg> <strong><span>Inicio de Solicitud</span></strong>
    <div class="pull-right">

    </div>
    </div>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Formato:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 5%;"></td>
      <td class="text-center" style="width: 10%;">
        <label for="num-anotaciones">Número de anotaciones marginales:</label>
        <input type="number" id="num-anotaciones" name="num-anotaciones" class="form-control text-center"
               min="1" max="10" value="1">
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 10%;">
        <label for="data-23">Anotaciones Marginales:</label>
        <select class="form-control" name="data-23" placeholder="Seleccionar" max="200" id='menuSelector'>
          <option value="">[Seleccionar]</option>
          <?php $i = 0; while ($i < count($antacionesNames)): ?>
            <option value="<?php echo $antacionesNames[$i]['id'] ?>">
              <?php
              $excent_type = $antacionesNames[$i]['is_excent'];
              if($excent_type == 0){
                $excent = "(Pagado)";
              }elseif($excent_type == 1){
                $excent = "(Excento)";
              } 
              $name = ($antacionesNames[$i]['name_doc']);
              ?>

              <?php echo "$name $excent"; $i++; ?>
            </option>
          <?php endwhile; ?>
        </select>
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 5%;">
        <label for="data-10" class="control-label">Fecha De Registro:</label><br>
        <input id="data-10" type="date" id="start" name="data-10" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" title="Fecha en la que se realizo el deposito" data-toggle="tooltip">
      </td>
      <td class="text-center" style="width: 5%;"></td>

    </table>

    <table class="table">
    <tr><th class="text-center" style="width: 30%;">Datos de Formato Pagado:</th></tr>
    </table>

    <table class="table menu-content">


      <td class="text-center" style="width: 10%;">
        <label for="data-4">INSTITUCION BANCARIA:</label>
          <input id="data-04" type="text" class="form-control" name="data-4" placeholder="Ej. Afirme, Banamex, etc." title="Insititucion bancaria donde se realizo el pago" data-toggle="tooltip" >
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-5">REFERENCIA DEPÓSITO:</label>
          <input id="data-05" type="text" class="form-control" name="data-5" placeholder="#" title="Numero de referencia del depósito" data-toggle="tooltip" >
      </td>
      <td class="text-center" style="width: 5%;">
        <label for="data-6" class="control-label">Fecha De Deposito:</label><br>
        <input id="data-06" type="date" id="start" name="data-6" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" title="Fecha en la que se realizo el deposito" data-toggle="tooltip">
      </td>
    </table> 

    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <a class="btn btn-primary"href="10-add_anot">           
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 17">

            <path fill="currentColor" d="M7.007 12a.75.75 0 0 1 .75-.75h3.493V7.757a.75.75 0 0 1 1.5 0v3.493h3.493a.75.75 0 1 1 0 1.5H12.75v3.493a.75.75 0 0 1-1.5 0V12.75H7.757a.75.75 0 0 1-.75-.75" stroke-width="0.4" stroke="currentColor"/>
            <path fill="currentColor" fill-rule="evenodd" d="M7.317 3.769a42.5 42.5 0 0 1 9.366 0c1.827.204 3.302 1.643 3.516 3.48c.37 3.157.37 6.346 0 9.503c-.215 1.837-1.69 3.275-3.516 3.48a42.5 42.5 0 0 1-9.366 0c-1.827-.205-3.302-1.643-3.516-3.48a41 41 0 0 1 0-9.503c.214-1.837 1.69-3.276 3.516-3.48m9.2 1.49a41 41 0 0 0-9.034 0A2.486 2.486 0 0 0 5.29 7.424a39.4 39.4 0 0 0 0 9.154a2.486 2.486 0 0 0 2.193 2.164c2.977.332 6.057.332 9.034 0a2.486 2.486 0 0 0 2.192-2.164a39.4 39.4 0 0 0 0-9.154a2.486 2.486 0 0 0-2.192-2.163" clip-rule="evenodd" stroke-width="0.4" stroke="currentColor"/>
          </svg> Agregar tipo de Marignal</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="10-add_registry" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
      </td>
    </table> 

    </div></div></div></div>
    </form>
  <?php endif;?>


<?php include_once('layouts/footer.php'); ?>