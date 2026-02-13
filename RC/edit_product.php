<?php
  $page_title = 'Editar Equipo';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
?>

<?php
  $product = find_by_id('products',(int)$_GET['id']);
  $products = join_product_tableALL('products',(int)$_GET['id']);
  $models = join_product_table('products',(int)$_GET['media_id']);
  $find_assign_one = find_tabla_id('users',(int)$product['pro_asign']);
  $find_mark_one = find_tabla_id('mark',(int)$product['pro_mark']);
  $all_place = find_all_place_active('places');
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $model = remove_junk($product['pro_mod']);
  $all_munact = find_allactive('municipality');
  $modelpro = find_image($model);
  $all_mark = find_all('mark');
  $all_model = find_allOrdmod('model');
  $all_stat = find_allactive('status');
  $all_user = users_equip_assign('users');
  $all_userar = find_all('user_area');
  $usermod = $_SESSION["user_id"];
  if(!$product){
  $session->msg("d","Missing product id.");
  redirect('product.php');
  }
?>

<?php
  $pla_sup    = remove_junk($db->escape($_POST['sup-pla']));
  $pla_sub    = place_inf($pla_sup);
  $pla_mod    = remove_junk($db->escape($_POST['product-model']));
  $data_mark  = model_inf($pla_mod);
?>

<?php foreach ($data_mark as $pmark): //Indicacion Marca a partir de Modelo?>
  <?php 
    $p_mark  = remove_junk($pmark['mark_mod']);
  ?>
<?php endforeach; ?>

<?php
  $pla_sup    = remove_junk($db->escape($_POST['sup-pla']));
  $pla_sub = place_inf($pla_sup);
?>

<?php foreach ($pla_sub as $plasub):?>
  <?php 
    $data_ofi = remove_junk($plasub['pla_ofi']);
    $data_mun = remove_junk($plasub['pla_mun_id']);
  ?>
<?php endforeach; ?>

<?php
  if ($product['pro_stat'] === '6'){
  $session->msg("d","No se puede editar Equipos dados de Baja.");
  redirect('view_product.php?id='.$product['id'], false);
  }
  elseif ($product['pro_stat'] <> '6')
  echo'';
?>

<?php
  if(isset($_POST['product'])){
  $req_fields = array('product-title','product-categorie','product-model','product-status','product-serial' );
  validate_fields($req_fields);
  if(empty($errors)){
  $p_name  = remove_junk($db->escape($_POST['product-title']));
  $p_cat   = (int)$_POST['product-categorie'];
  $p_code  = remove_junk($db->escape($_POST['product-code']));
  $ndcode  = remove_junk($db->escape($_POST['product-code']));
  $codeint  = remove_junk($db->escape($_POST['product-ci']));
  //$p_mark  = remove_junk($db->escape($_POST['product-mark']));
  $p_mod   = remove_junk($db->escape($_POST['product-model']));
  $p_ser   = remove_junk($db->escape($_POST['product-serial']));
  $ndser   = remove_junk($db->escape($_POST['product-serial']));
  $p_sta   = remove_junk($db->escape($_POST['product-status']));
  $p_asig  = remove_junk($db->escape($_POST['product-asig']));
  $p_ip_data = remove_junk($db->escape($_POST['product-ip']));
  
  if($_POST['product-ipactive'] === NULL):
  {
  $p_ip_active   = '0';
  $p_ip   = 'N/A';
  } 
  elseif ($_POST['product-ipactive'] === '1'):
  {
  $p_ip_active = remove_junk($db->escape($_POST['product-ipactive']));
  $p_ip = remove_junk($db->escape($_POST['product-ip']));
  }
  endif;

  if (is_null($_POST['product-photo']) || $_POST['product-photo'] === "") {
  $media_id = '0';} 
  else {
  $media_id = remove_junk($db->escape($_POST['product-photo']));
  }
  
  // Revision No Duplicados (Si es Diferente el Codigo)
  if ($p_code <> $product['pro_code']):
  {
    // Revision No Duplicados (Codigo) Inicio
    $search_code = findproduc($p_code);
    if ($p_code = $search_code):
      {
    $session->msg("d","El Codigo ingresado ya se encuentra Agregado");
    redirect('edit_product.php?id='.$product['id'], false);
    }
    endif;
  }
  endif;

  // Revision No Duplicados (Si es Diferente el Numero de Serie)
  if ($p_ser <> $product['pro_ser']):
  {
    //Revision No Duplicados (N/S) Inicio
    $search_ns = findnumser($p_ser);
    if ($p_ser = $search_ns):
    {
    $session->msg("d","El Numero de Serie ingresada ya se encuentra Agregado");
    redirect('edit_product.php?id='.$product['id'], false);
    }
    endif;
  }
  endif;

  //Si esta Habilitado el Cuadro
  if ($_POST['product-ipactive'] === '1'):
    {
    // Revision No Duplicados (Si es Diferente el IP)
    if ($p_ip_data <> $product['pro_ip']):
      {
        // Revision No Duplicados (IP) Inicio
        $search_ip = findnumip($p_ip_data);
        if ($p_ip_data = $search_ip):
          {
          $session->msg("d","La IP ingresada ya se encuentra Agregado");
          redirect('edit_product.php?id='.$product['id'], false);
          }
        endif;
      }
    endif;
    }
  endif;

  $query   = "UPDATE products SET";
  $query  .="  pro_code_int='{$codeint}',pro_ip='{$p_ip}',pro_ip_active='{$p_ip_active}',pla_sub ='{$pla_sup}',pro_code ='{$ndcode}',pro_des ='{$p_name}',categorie_id ='{$p_cat}',pro_mark ='{$p_mark}',pro_mod='{$p_mod}',pro_ser='{$ndser}',pro_stat='{$p_sta}',pro_asign='{$p_asig}',pro_mun='{$data_mun}',pro_ofi='{$data_ofi}',us_mod='{$usermod}'";
  $query  .=" WHERE id ='{$product['id']}'";
  $result = $db->query($query);
  if($result && $db->affected_rows() === 1){
  $session->msg('s',"Equipo ha sido actualizado. ");
  redirect('edit_product.php?id='.$product['id'], false);
  } else {
  $session->msg('d',' Lo siento, actualización falló.');
  redirect('edit_product.php?id='.$product['id'], false);
  }
  } 
  else{
  $session->msg("d", $errors);
  redirect('edit_product.php?id='.$product['id'], false);
  }
  }

?>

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

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row">
<div class="col-md-12">
<div class="panel panel-default">

  <div class="panel-format-neutral clearfix">
    <td class="text-center" style="width: 25%;">
    <strong><span class="glyphicon-panel glyphicon-globe"></span><span>Editar Equipo</span></strong>
    <div class="pull-right">
    <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </table>
  </div>

  <form method="post" action="edit_product.php?id=<?php echo (int)$product['id'] ?>">
    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label for="qty">N.o ID:</label>
        <p class="form-view"><?php echo (int)$product['id'] ?></p>
      </td>

      <td class="text-center" style="width: 20%;">
        <label for="Code Bar">Codigo de Barras: (Minimo: 4)</label>
        <input type="text" class="text-center form-control form-number" name="product-code" minlength="4" maxlength="6" value="<?php echo remove_junk($product['pro_code']);?>">
      </td>

      <td class="text-center" style="width: 20%;">
        <label for="product-c.i">Codigo Interno:</label>
        <input type="text" class="text-center form-control form-number-1" name="product-ci" minlength="0" maxlength="5" value="<?php echo remove_junk($product['pro_code_int']);?>">
      </td>

      <td class="text-center" style="width: 25%;">
        <label for="qty">Tipo de Equipo:</label>
        <select class="text-center form-control" name="product-categorie" required>
        <option value="">Selecciona una categoría</option>
        <?php  foreach ($all_categories as $cat): ?>
        <option value="<?php echo (int)$cat['id']; ?>" <?php if($product['categorie_id'] === $cat['id']): echo "selected"; endif; ?> >
        <?php echo remove_junk($cat['name_cat']); ?></option>
        <?php endforeach; ?>
        </select>
      </td>
    </table>

    <table class="table">
        <tr>
        <th class="text-center" style="width: 2%;">Detalle equipo.</th>
        </tr>
        <tr>
        <td>
          <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
          <form method="post" action="edit_product.php?id=<?php echo (int)$product['id'] ?>">
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" name="product-title" placeholder="Detalle equipo." rows="3" cols="130" maxlength="300" required><?php echo remove_junk($product['pro_des']);?></textarea>
        </td>
      </tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label for="product-model">Modelo:</label>
        <select class="text-center form-control" name="product-model" required>
        <option value="">Selecciona el Modelo</option>
        <?php  foreach ($all_model as $mod): 
          $pla_cons   = consult_mark($mod['mark_mod']);?>
        <option value="<?php echo (int)$mod['id']; ?>" <?php if($product['pro_mod'] === $mod['id']): echo "selected"; endif; ?> >
        <?php echo remove_junk($mod['name_mod']);?> - (<?php echo $pla_cons['name_mark'] ?>)</option>
        <?php endforeach; ?>
        </select>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="product-mark">Marca: <a style="color:#b52512";>(Editable cambiando Modelo)</a></label>
          <?php  foreach ($find_mark_one as $mar): ?>
          <p class="form-view"><?php echo remove_junk($mar['name_mark']);?></p>
          <?php endforeach; ?>
      </td>

      <td class="text-center" style="width: 10%;">
          <label for="product-serial">N/S:</label>
          <input type="text" class="text-center form-control" name="product-serial" value="<?php echo remove_junk($product['pro_ser']);?>" required>
      </td>
    </table>



<?php if($product['pro_ip_active'] === '0'): //Mostrar si no cuenta con IP?>
  <table class="table">
    <tr>
       <td class="text-center" style="width: 5%;">
         <label for="sagreg_activeact_1" class="control-label">Cuenta con IP?:</u></label>
         <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="product-ipactive" value='1'>
       </td>

      <td class="text-center" style="width: 10%;">
        <label for="product-serial">IP Asignado:</label>
        <input type="text" class="text-center form-control" id="ipadm" name="product-ip" required disabled placeholder="N/A" autocomplete="off" value="">
      </td>

      <td class="text-center" style="width: 10%;">
        <div id="result-ipadm"></div>
      </td>

      </tr>
  </table>
<?php endif;?>


<?php if($product['pro_ip_active'] === '1'): //Mostrar si no cuenta con IP?>
  <table class="table">
    <tr>
       <td class="text-center" style="width: 5%;">
         <label for="sagreg_activeact_1" class="control-label">Cuenta con IP?:</u></label>
         <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="product-ipactive" value='1' checked='True' autocomplete="off">
       </td>

      <td class="text-center" style="width: 10%;">
        <label for="product-serial">IP Asignado:</label>
        <input type="text" class="text-center form-control" name="product-ip" required autocomplete="off" value="<?php echo remove_junk($product['pro_ip']);?>">
      </td>

      </tr>
  </table>
<?php endif;?>
      

<table class="table">
  <td class="text-center" style="width: 20%;">
    <label for="sup-pla" class="control-label">Ubicación del equipo:</label>
    <select class="text-center form-control" name="sup-pla" title="Ubicacion que muestra el encargado del area, el sistema toma en cuenta la ubicacion en este campo." data-toggle="tooltip" required>
    <option value="">Ubicacion</option>
    <?php  foreach ($all_place as $apla): $con_us = consult_user($apla['pla_resp']);?>
    <option value="<?php echo (int)$apla['id']?>" <?php if($product['pla_sub'] === $apla['id']): echo "selected"; endif; ?>>
    <?php echo $apla['place'] ?> - Encargado: (<?php echo remove_junk($con_us['name']);?> <?php echo remove_junk($con_us['ap_pat']);?> <?php echo remove_junk($con_us['ap_mat']);?>)</option>
    <?php endforeach; ?>
    </select>
  </td>

  <td class="text-center" style="width: 20%;">
    <label for="Mark">Equipo Asignado:</label>
    <select class="text-center form-control" name="product-asig" title="Usuarios ordenados por nombre." data-toggle="tooltip" required>
    <option value="">Seleccionar:</option>
    <option value="0">Sin Asignar</option>
    <?php  foreach ($all_user as $use):?>
    <option value="<?php echo (int)$use['id']; ?>" <?php if($product['pro_asign'] === $use['id']): echo "selected"; endif; ?> >
    <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']);?> - (<?php echo $use['us_enc'];?>)</option>
    <?php endforeach; ?>
    </select>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="Area">Area: <a style="color:#b52512";>(Solo editable en Asignado)</a></label>
    <?php foreach ($find_assign_one as $asi): ?>
    <?php $find_area_one = find_tabla_id('user_area',(int)$asi['user_dept']);?>
    <?php foreach ($find_area_one as $are): ?>
    <p class="form-view" title="Modifique el Equipo asignado (Usuario) y el sistema modificara este dato automatico." data-toggle="tooltip"><?php echo remove_junk($are['area_name']);?></p>
    <?php endforeach; ?>
    <?php endforeach; ?>
  </td>
</table>

<table class="table">
<td class="text-center" style="width: 20%;">
</td>
<td class="text-center" style="width: 15%;">
  <label for="product-status">Estado del Equipo:</label>
  <select class="text-center form-control" name="product-status" required>
  <option value="">Estado del Equipo</option>
  <?php  foreach ($all_stat as $sta): ?>
  <option value="<?php echo (int)$sta['id'] ?>"  <?php if($product['pro_stat'] === $sta['id']): echo "selected"; endif; ?>>
  <?php echo $sta['name_sta'] ?></option>
  <?php endforeach; ?>
  </select>
</td>
<td class="text-center" style="width: 20%;">
</td>
</table>
    

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <?php foreach ($modelpro as $pro):?>
            <?php if($pro['media_id'] === '0'): ?>
            <img  class="img-circle-equip img-equip" src="uploads/models/no_image.jpg" alt="">
            <?php else: ?>
            <img class="img-circle-equip img-equip" src="uploads/models/<?php echo ($pro['file_name']); ?>" alt="">
            <?php endif; ?>
            <?php endforeach; ?>
      </td>
    </table>

                      <!--

                  <div class="form-group">
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="qty">Cantidad</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                          <i class="glyphicon glyphicon-shopping-cart"></i>
                          </span>
                          <input type="number" class="text-center form-control" name="product-quantity" required value= "<X?php echo remove_junk($product['quantity']); ?>">
                      </div>
                      </div>
                    </div>



                    
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="qty">Precio de compra</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="glyphicon glyphicon-usd"></i>
                          </span>
                          <input type="number" class="text-center form-control" name="buying-price" required value="<X?php echo remove_junk($product['buy_price']);?>">
                          <span class="input-group-addon">.00</span>
                      </div>
                      </div>
                    </div>

                    
                    
                        
                        <div class="col-md-4">
                      <div class="form-group">
                        <label for="qty">Precio de venta</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="glyphicon glyphicon-usd"></i>
                          </span>
                          <input type="number" class="text-center form-control" name="saleing-price" required value="<X?php echo remove_junk($product['sale_price']);?>">
                          <span class="input-group-addon">.00</span>
                        </div>
                      </div>
                      </div>
                  </div>
                  </div>
                  </div>

                    -->
    <table class="table">
    <td>
    <div id="botton-right">

    <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    <a href="imp_one_equip.php?id=<?php echo (int)$product['id'];?>" type="submit" class="btn btn-primary" target="_blank"><img class="img-botton" src=".\libs\css\img\W\printer.png">Imprimir</a>

    <button type="submit" name="product" class="btn btn-upgrade"><img class="img-botton" src=".\libs\css\img\W\accept.png">Actualizar</button>
    </div>
    </td> 
    </table>

  </form>

</div>
</div>
</div>

<?php include_once('layouts/footer.php'); ?>
