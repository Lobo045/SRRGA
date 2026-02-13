<?php
  $page_title = 'Agregar producto';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
  $all_categories   = find_all('categories');
  $all_photo        = find_all('media');
  //$recent_products = find_recent_product_added('4');
  $recent_products  = join_product_table_recent();
  $all_place        = find_all_place_active('places');
  $all_mark         = find_allmark('mark');
  $all_model        = find_allOrdmod('model');
  $all_stat         = find_allactive('status');
  $useradd          = $_SESSION["user_id"];
  $all_user         = users_equip_assign('users');
  $see_num          = see_numberequip();
  $all_munact       = find_allactive('municipality');
?>

<?php
  $pla_sup          = remove_junk($db->escape($_POST['sup-pla']));
  $pla_sub          = place_inf($pla_sup);
  $pla_mod          = remove_junk($db->escape($_POST['product-model']));
  $data_mark        = model_inf($pla_mod);
?>

<?php foreach ($data_mark as $pmark): //Indicacion Marca a partir de Modelo?>
  <?php 
    $p_mark  = remove_junk($pmark['mark_mod']);
  ?>
<?php endforeach; ?>

<?php foreach ($pla_sub as $plasub):?>
  <?php 
    $data_ofi = remove_junk($plasub['pla_ofi']);
    $data_mun = remove_junk($plasub['pla_mun_id']);
  ?>
<?php endforeach; ?>

<?php
    if(isset($_POST['add_product'])){
    $req_fields = array('product-title', 'product-code','product-categorie','product-model','product-serial','product-status','product-asig');
    validate_fields($req_fields);
    if(empty($errors)){
    $p_name  = remove_junk($db->escape($_POST['product-title']));
    $p_cat   = remove_junk($db->escape($_POST['product-categorie']));

    // $p_qty   = remove_junk($db->escape($_POST['product-quantity']));
    // $p_buy   = remove_junk($db->escape($_POST['buying-price']));
    // $p_sale  = remove_junk($db->escape($_POST['saleing-price']));
    $p_code  = remove_junk($db->escape($_POST['product-code']));
    $ndcode  = remove_junk($db->escape($_POST['product-code']));
    $p_ser   = remove_junk($db->escape($_POST['product-serial']));
    $ndser   = remove_junk($db->escape($_POST['product-serial']));
    // $p_mark  = remove_junk($db->escape($_POST['product-mark']));
    $p_mod   = remove_junk($db->escape($_POST['product-model']));
    $p_sta   = remove_junk($db->escape($_POST['product-status']));
    $p_asig  = remove_junk($db->escape($_POST['product-asig']));
    $codeint  = remove_junk($db->escape($_POST['product-ci']));
    $p_ofi   = $data_ofi;
    $p_mun   = $data_mun;

    if($_POST['product-ipactive'] === NULL):
    {
      $p_ip_active   = '0';
      $p_ip   = 'N/A';
    } 
    elseif ($_POST['product-ipactive'] === '1'):
    {
      $p_ip_active   = remove_junk($db->escape($_POST['product-ipactive']));
      $p_ip   = remove_junk($db->escape($_POST['product-ip']));
    }
    endif;

    if (is_null($_POST['product-photo']) || $_POST['product-photo'] === "") {
      $media_id = '0';
    }  else {
      $media_id = remove_junk($db->escape($_POST['product-photo']));
    }

// Revision No Duplicados Inicio
    if ($ndcode = findproduc($p_code)) {
    $session->msg("d","El Codigo de Barras: $p_code ya se encuentra Agregado");
    redirect('add_product', false);
    }
    else {
      $session->msg('s',' Codigo de barras Comprobado.');
    }
    
    if ($ndser = findnumser($p_ser)) {
    $session->msg("d","El Numero de Serie: $p_ser ya se encuentra Agregado");
    redirect('add_product', false);
    }
// Revision No Duplicados Fin

     $date    = make_date();
     $query  = "INSERT INTO products (";
     $query .="  pro_code_int,pro_ip,pro_ip_active,pla_sub,pro_code,pro_des,pro_mark,pro_mod,pro_ser,quantity,buy_price,sale_price,categorie_id,pro_stat,us_add,pro_asign,date,first_mov,last_mov,active,pro_ofi,pro_mun";
     $query .=") VALUES (";
     $query .=" '{$codeint}','{$p_ip}','{$p_ip_active}','{$pla_sup}','{$p_code}', '{$p_name}', '{$p_mark}', '{$p_mod}', '{$p_ser}', '1', '1', '1', '{$p_cat}','{$p_sta}','{$useradd}','{$p_asig}', '{$date}', '{$date}', '{$date}', '1','{$p_ofi}','{$p_mun}'";
     $query .=")";  
     if($db->query($query)){
       $berry2 = log_pro($p_code,$date,$p_name,$usermod);
       $session->msg('s',"Producto agregado exitosamente. ");
       redirect('add_product.php', false);
     } else {
       $session->msg('d',' Lo siento, registro falló.');
       redirect('product.php', false);
     }
   } else{
    $session->msg("d", $errors);
     redirect('add_product.php',false);
     //header("location:add_product.php");
   }
 }
?>

<!-- Codigo Revision Inicio 04/10/2018 Boton Regresar-->
<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['Back'])) {
    redirect('product.php',false);
    }
    else {
    redirect('product.php',false);
    }
    }
?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>

<script>
		function habilitar1(value)
		{
			if(value==true)
			{
				// habilitamos
				document.getElementById("ipadm").disabled=false;
			}else if(value==false){
				// deshabilitamos
				document.getElementById("ipadm").disabled=true;
			}
		}
	</script>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-hdd"></span><span>Agregar Equipo</span></strong>
    <div class="pull-right">
      <a href="search_equip_code" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Equipo Ingresado</a>
      <a class="btn btn-info" href="mark"><span class="glyphicon-btn-xl glyphicon-certificate"></span>Agregar Marca</a>
      <a class="btn btn-info" href="model"><span class="glyphicon-btn-xl glyphicon-barcode"></span>Agregar Modelo</a>
    </div>
  </div>
  <form method="post" action="add_product.php" id="GeneForm" >
    <table class="table">
      <td class="text-center" style="width: 15%;"><label for="product-code">Numero Consecutivo:</label>
        <?php  foreach ($see_num as $num):?>
        <p class="form-view"><?php echo $num['pro_code'] +1 ; ?></p>
        <?php endforeach; ?>
      </td>
      <td class="text-center" style="width: 15%;"><label for="product-code">Codigo de Barras:</div></label>
        <input type="text" class="text-center form-control form-number" id="code" name="product-code" minlength="4" maxlength="6" placeholder="C.B" required>
      </td>
      <td class="text-center" style="width: 15%;"><div id="result-code"></div></td>
      <td class="text-center" style="width: 20%;"><label for="product-c.i">Codigo Interno:</label>
        <input type="text" class="text-center form-control form-number-1" name="product-ci" minlength="0" maxlength="5" placeholder="Esta en la misma etiqueta" value="<?php echo remove_junk($product['pro_code_int']);?>">
      </td>
      <td class="text-center" style="width: 20%;"><label for="product-categorie">Tipo de Equipo:</label>
        <select class="form-control" name="product-categorie" required>
        <option value="">Selecciona una categoría</option>
        <?php  foreach ($all_categories as $cat): ?>
        <option value="<?php echo (int)$cat['id'] ?>">
        <?php echo $cat['name_cat'] ?></option>
        <?php endforeach; ?>
        </select>
      </td>
    </table>
    <table class="table">
      <td class="text-center" style="width: 1%;"></td>
      <td class="text-center" style="width: 20%;">
        <div class="panel-body"><label for="product-title">Descripcion Extra:</label>
          <div class="form-group"><div class="input-group">
            <span class="input-group-addon"><span class="glyphicon-btn-s glyphicon-menu-hamburger"></span></span>
            <input type="text" class="form-control" name="product-title" placeholder="Descripción" required>
          </div></div></div>
      </td>
      <td class="text-center" style="width: 1%;"></td>
    </table>
    <table class="table">
      <td class="text-center" style="width: 20%;"><label for="product-model">Modelo del Equipo:</label>
        <select class="form-control" name="product-model" required>
        <option value="">Selecciona El Modelo</option>
        <?php  foreach ($all_model as $mod): $pla_cons   = consult_mark($mod['mark_mod']);?>
        <option value="<?php echo (int)$mod['id'] ?>">
        <?php echo $mod['name_mod'] ?> - (<?php echo $pla_cons['name_mark'] ?>)</option>
        <?php endforeach; ?>
        </select>
      </td>
      <td class="text-center" style="width: 20%;"><label for="product-serial">Numero de Serie del Equipo:</label>
        <input type="text" class="form-control" id="nser" name="product-serial" placeholder="Numero de Serie:" required>
      </td>
      <td class="text-center" style="width: 20%;"><div id="result-nser"></div></td>
    </table>
    <table class="table">
      <td class="text-center" style="width: 20%;"><label for="sagreg_activeact_1" class="control-label">Cuenta con IP?:</u></label>
        <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="product-ipactive" value='1'>
      </td>
      <td class="text-center" style="width: 20%;"><label for="product-serial">IP Asignado:</label>
        <input type="text" class="text-center form-control" id="ipadm" name="product-ip" required disabled autocomplete="off" value="">
      
      </td>
      <td class="text-center" style="width: 20%;"><div id="result-ipadm"></div></td>
    </table>
    <table class="table">

      <td class="text-center" style="width: 15%;"><label for="sup-pla" class="control-label">Ubicación del Equipo:</label>
        <select class="form-control" name="sup-pla" title="Ubicacion que muestra el encargado del area, el sistema toma en cuenta la ubicacion en este campo." data-toggle="tooltip" required>
        <option value="">Seleccionar:</option>
        <?php  foreach ($all_place as $apla): $con_us = consult_user($apla['pla_resp']);?>
        <option value="<?php echo (int)$apla['id'] //Prueba?>">
        <?php echo $apla['place'] ?> - Encargado: (<?php echo remove_junk($con_us['name']);?> <?php echo remove_junk($con_us['ap_pat']);?> <?php echo remove_junk($con_us['ap_mat']);?>)</option>
        <?php endforeach; ?>
        </select>
      </td>
      <td class="text-center" style="width: 20%;"><label for="Asign">Equipo Asignado:</label>
        <select class="form-control" name="product-asig" title="Usuarios ordenados por nombre." data-toggle="tooltip" required>
        <option value="">Seleccionar:</option>
        <option value="0">Sin Asignar</option>
        <?php  foreach ($all_user as $use): $con_us = consult_user($use['id']); $pla_cons   = consult_place($con_us['pla_us']);?>
        <option value="<?php echo (int)$use['id']; ?>" <?php if($product['pro_asign'] === $use['id']): echo "selected"; endif; ?> >
        <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']);?> - (<?php echo $use['us_enc'];?>)</option>
        <?php endforeach; ?>
        </select>
      </td>
      <td class="text-center" style="width: 10%;"><label for="Estado">Estado del Equipo:</label>
        <select class="form-control" name="product-status" required>
        <option value="">Seleccionar:</option>
        <?php  foreach ($all_stat as $sta): ?>
        <option value="<?php echo (int)$sta['id'] ?>">
        <?php echo $sta['name_sta'] ?></option>
        <?php endforeach; ?>
        </select>
      </td>

    </table>
    <table class="table"><td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
        <a href="control_inventory" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="add_product" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar producto</button>
      </td>

    </table>
  </form>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-hdd"></span><span>Ultimos 10 Equipos Agregados</span></strong>
  </div>
  <div class="panel-body">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th class="text-center" style="width: 1%;">No.</th>
          <th class="text-center" style="width: 1%;">C.B:</th>
          <th class="text-center" style="width: 1%;">C.I:</th>
          <th class="text-center" style="width: 10%;">Estado:</th>
          <th class="text-center" style="width: 1%;">Imagen:</th>
          <th class="text-center" style="width: 10%;">Categoria:</th>
          <th class="text-center" style="width: 1%;">Marca:</th>
          <th class="text-center" style="width: 10%;">Modelo:</th>
          <th class="text-center" style="width: 10px;">N/S:</th>
          <th class="text-center" style="width: 20px;">Fecha:</th>
          <th class="text-center" style="width: 10px;">Acciones:</th>
        </tr>
      </thead>
      <tbody>
      <?php  foreach ($recent_products as  $recent_product): ?>
        <tr>
          <td class="text-center"> <?php echo count_id();?></td>
          <td class="text-center"> <?php echo remove_junk($recent_product['3357RGA']); ?></td>
          <td class="text-center"> <?php echo remove_junk($recent_product['pro_code_int']); ?></td>
          <td class="text-center"> <?php echo remove_junk($recent_product['10358RGA']); ?></td>
          <td class="text-center"><h4 class="list-group-item-heading"><?php if($recent_product['media_id'] === '0'): ?>
            <img class="img-avatar img-circle" src="uploads/models/no_image.jpg" alt="">
            <?php else: ?>
            <img class="img-avatar img-circle" src="uploads/models/<?php echo $recent_product['2048RGA']; ?>" alt="">
            <?php endif; ?>
          </td>
          <td class="text-center"> <?php echo remove_junk($recent_product['4257RGA']); ?></td>
          <td class="text-center"> <?php echo remove_junk($recent_product['5782RGA']); ?></td>
          <td class="text-center"> <?php echo remove_junk($recent_product['6971RGA']); ?></td>
          <td class="text-center"> <?php echo remove_junk($recent_product['7818RGA']); ?></td>
          <td class="text-center"> <?php echo read_date($recent_product['date']); ?></td>
          <td class="text-center">
            <a href="view_product.php?id=<?php echo (int)$recent_product['1025RGA'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            <a href="edit_product.php?id=<?php echo (int)$recent_product['1025RGA'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></div></div>



      


  <!-- Codigo Revision Fin 04/10/2018-->

<?php include_once('layouts/footer.php'); ?>
