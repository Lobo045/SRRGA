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

  $formatoUnico= ["FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO"];

  $formatoHomologado= ["NAC EXTEMPORANEO", "MATRIMONIO OFICIALÍA", "MATRIMONIO DOMICILIO","DEFUNCIÓN SOLTERO","DEFUNCIÓN CASADO","DIVORCIO","RECONOCIMIENTO","ADOPCIÓN Y TUTELA","INSCRIPCIÓN SENTENCIA","INSCRIPCIÓN EXTRANJERO","NACIMIENTO EXENTO","NAC EXTEMPORANEO EXENTO","MATRIMONIO OFICIALÍA EXENTO","MATRIMONIO DOMICILIO EXENTO","DEFUNCIÓN SOLTERO EXENTO","DEFUNCIÓN CASADO EXENTO","DIVORCIO EXENTO","RECONOCIMIENTO EXENTO","ADOPCIÓN Y TUTELA EXENTO","INSCRIPCIÓN SENTENCIA EXENTO","INSCRIPCIÓN EXTRANJERO EXENTO","CANCELADO","STOCK"
];

?>

<?php
  if(isset($_POST['10-add_registry'])){
    $data_1 = remove_junk($db->escape($_POST['data-1'])); //No. DE FOLIO HOMOLOGADO:
    $data_2 = remove_junk($db->escape($_POST['data-2'])); // FOLIO SISTEMA: 
    $data_3 = remove_junk($db->escape($_POST['data-3'])); //FOLIO FORMATO ÚNICO (NAC):
    $data_4 = remove_junk($db->escape($_POST['data-4']));// INSTITUCIÓN BANCARIA:
    $data_5 = remove_junk($db->escape($_POST['data-5'])); // No. De Referencia Bancaria y/o Oficio:
    $data_6 = remove_junk($db->escape($_POST['data-6'])); //  Fecha de Deposito:

    $userId = $user["id"];



    global $db;
    $sql  = "INSERT INTO formato_almacen (select_type,id_per,date_reg,fo_homo,fo_sis,fo_uni,registro,precio,banca,Ref_Banca, date_dept";
    $sql .=") VALUES (";  
    $sql .=" '{$select_type}', '{$userId}', CURRENT_TIMESTAMP, '{$data_1}', '{$data_2}','{$data_3}', 0,0,'{$data_4}', '{$data_5}', '{$data_6}');";
    $db->query($sql);
?>
<script>console.log("<?php echo $data_1; echo $data_2; echo $data_3; echo $data_4; echo $data_5; echo $data_6; ?>")</script>
<?php

    $session->msg("s", "Todo correcto !!!!");

    // redirect('10-add_registry');
 }

?>

<?php include_once('layouts/header.php'); ?>

<script>
function showSelectedMenu() {
  const selector = document.getElementById('menuSelector');
  const selectedValue = selector.value;
  console.log(selectedValue)

  // Hide all menu content divs first
  const allMenus = document.getElementsByClassName('menu-content');
    console.log(allMenus)

  for (let i = 0; i < allMenus.length; i++) {
    console.log(i)
    allMenus[i].style.display = 'none';
  }

  // Show the selected menu content, if a value is chosen
  if (selectedValue) {
    const selectedMenu = document.getElementById(selectedValue);
        console.log(selectedMenu)

    if (selectedMenu) {
              console.log(selectedMenu)

      selectedMenu.style.display = 'block'; // or 'flex', 'grid', depending on your layout
    }
  }
}
function showSelectedMenu1() {
  const selector = document.getElementById('menuSelector');
  const selectedValue = selector.value;
  const selectedOption = selector.options[selector.selectedIndex];
  const selectedText = selectedOption.text; // "Banana"
  console.log(selectedText)
  const Nac = document.getElementById("nac")

  if(selectedText.startsWith('NACIMIENTO EXENTO')){
    Nac.disabled  = false
  }else{
      Nac.disabled  = true
    }

  if(selectedText.startsWith('CANCELADO')){
    Nac.disabled  = false
  }else{
      Nac.disabled  = true
    }

  // if(selectedValue < 21){
  // selectedValueMenu = "menu0"
  // const insitiucion_bancaria = document.getElementById("insitiucion")
  // console.log(insitiucion_bancaria)
  //   if(selectedValue < 9){
  //     insitiucion_bancaria.disabled  = false
  //   }else{
  //     insitiucion_bancaria.disabled  = true
  //   }
  // }else if(selectedValue == 21){
  // selectedValueMenu = "menu2"
  // }
    // console.log(selectedValue )

  // Hide all menu content divs first
  const allMenus = document.getElementsByClassName('menu-content');
    // console.log(allMenus)

  for (let i = 0; i < allMenus.length; i++) {
    console.log(i)
    allMenus[i].style.display = 'none';
  }

  // Show the selected menu content, if a value is chosen
  if (selectedValueMenu) {
    const selectedMenu = document.getElementById(selectedValueMenu);
        // console.log(selectedValueMenu)

    if (selectedMenu) {
              // console.log("Te amo <3")
      selectedMenu.style.display = 'block'; // or 'flex', 'grid', depending on your layout
    }
  }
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
    <strong><span class="glyphicon glyphicon-home"></span> <span>Inicio de Solicitud</span></strong>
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
        <?php $i = 0; while ($i < count($formatoUnico)):?>
          <option value="menu<?php echo $i ?>">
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

    <table class="table menu-content" id="menu0" style="display: none;">
      <td class="text-center" style="width: 5%;">
        <label for="data-2">No. folio:</label>
          <input type="text" class="form-control" name="data-2" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" >
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-3" class="control-label">No. Cadena de acta:</label><br>
          <input type="text" class="form-control" name="data-3" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" >
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="data-4">INSTITUCION BANCARIA:</label>
          <input type="text" class="form-control" name="data-4" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" >
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-5">REFERENCIA DEPÓSITO:</label>
          <input type="text" class="form-control" name="data-5" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" >
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-6" class="control-label">Fecha De Registro:</label><br>
        <input type="date" id="start" name="data-6" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center">
      </td>
    </table> 

    <table class="table">
    <tr><th class="text-center" style="width: 30%;">Datos de Formato Cancelado:</th></tr>
  </table>

    <table class="table menu-content" id="menu1" style="display: none;">
      <td class="text-center" style="width: 5%;">
        <label for="data-Day" class="control-label">Fecha De Registro:</label><br>
        <input type="date" id="start" name="data-Day" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" name="data-1" >
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-20">Cantdad Excenta:</label>
        <input type="text" class="form-control form-number text-center" name="data-2" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" >
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="data-6">Referencia de deposito:</label>
      <input type="text" class="form-control" name="data-3" placeholder="Nombre:" >
      </td>
      <td class="text-center" style="width: 5%;">
      <label for="data-7">Fecha de deposito:</label>
      <input type="text" class="form-control" name="data-4" placeholder="Apellido Paterno" >
      </td>
    </table>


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

<?php if($select_type === '2'): ?>
  <form method="post" action="10-add_registry?select=<?php echo remove_junk($select_type); ?>" enctype="multipart/form-data" class="clearfix">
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
        <label for="data-3">TIPO DE REGISTRO:</label>
        <!-- <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio de subsidio." data-toggle="tooltip" > -->
        <select class="form-control" name="data-23" placeholder="Seleccionar" max="200" id='menuSelector' onchange="showSelectedMenu1()" >
        <option value="">[Seleccionar]</option>
        <?php $i = 0; while ($i < count($formatoHomologado)):?>
          <option value="<?php echo $i ?>">
            <?php print_r($formatoHomologado[$i]);  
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
          <label for="data-1">No. DE FOLIO HOMOLOGADO:</label>
          <input type="text" class="form-control text-center" name="data-1" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" >
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-2">FOLIO SISTEMA:</label>
          <input type="text" class="form-control form-number text-center" name="data-2" placeholder="" title="Folio de sistema" data-toggle="tooltip" >
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-3"> FOLIO FORMATO ÚNICO (NAC):</label>
          <input id="nac" type="text" class="form-control form-number text-center" name="data-3" placeholder="" title="(Solo nacimento)" data-toggle="tooltip" >
        </td>
          </table> 

      <table class="table"> 

        <td class="text-center" style="width: 10%;">
          <label for="data-5">INSTITUCIÓN BANCARIA:</label>
          <input id="insitiucion" type="text" class="form-control form-number text-center" name="data-4" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" >
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-6">No. De Referencia Bancaria y/o Oficio:</label>
          <input type="text" class="form-control form-number text-center" name="data-5" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" >
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-6" class="control-label">Fecha de Deposito:</label><br>
          <input name="data-6" type="date" id="end" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center">
        </td>

      </table> 
    </div>

    </div></div></div></div>
    </form>
  <?php endif;?>


<?php include_once('layouts/footer.php'); ?>