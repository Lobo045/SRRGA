<?php
  $page_title = 'Edicion de Remesa';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user           = current_user();
  $all_categories = find_all('categories');
  $all_place      = find_ofi_place_active('places');
  $all_form       = find_allactive('rc_alm_form');
  $all_pact       = find_allactivedesc('priority');
  $all_munact     = find_allactive('municipality');
  $all_user       = find_all_ofi_active('users');
  $useradd        = $_SESSION["user_id"];
  $usermod        = $_SESSION["user_id"];
  $urank          = remove_junk(ucfirst($user['user_level']));
  $area           = remove_junk(ucfirst($user['user_dept']));
  $encus          = remove_junk(ucfirst($user['user_enc']));
  $uaenc          = remove_junk(ucfirst($user['user_enc']));
  $all_format = find_all('rc_alm_form');
  $remesa         = find_by_id('rc_alm_rem',(int)$_GET['id']);
  if(!$remesa){
    $session->msg("d","No se encuentra la Remesa.");
    redirect('10-control_rem');
  }
?>


<?php
  $rem_alm    = remove_junk($db->escape($_POST['rem-alm']));
  $ord_alm    = remove_junk($db->escape($_POST['ord-alm']));
  $rang1_alm  = remove_junk($db->escape($_POST['ra1-alm']));
  $rang2_alm  = remove_junk($db->escape($_POST['ra2-alm']));
  $boxt_alm   = remove_junk($db->escape($_POST['boxt-alm']));
  $form_alm   = remove_junk($db->escape($_POST['for-alm']));
  $form_fix    = remove_junk($db->escape($_POST['for-alm']));
  $det_alm    = remove_junk($db->escape($_POST['det-alm']));
  $data_form  = format_inf($form_fix);

  //Comprueba la Cantidad de formatos de formato
  $sec_f_5  = secure_form_ar_5($form_fix);
  foreach ($sec_f_5 as $sf5):
  $cant_form   = remove_junk($sf5['format_cant']);
  endforeach;

  $cant_form_rem =($cant_form * $boxt_alm);
  $secure_rang_1  = remove_junk($db->escape($_POST['ra1-alm']));
  $sec_alm_5_a   = secure_alm_5_ar_a($secure_rang_1,$cant_form_rem,$form_fix);
  foreach ($sec_alm_5_a as $sa5_a):
  $sec_a_5_a = remove_junk($sa5_a['id']); 
  endforeach;

  $secure_rang_2 = remove_junk($db->escape($_POST['ra2-alm']));
  $sec_alm_5_b   = secure_alm_5_ar_b($secure_rang_2,$cant_form ,$secure_3);
  foreach ($sec_alm_5_b as $sa5_b):
  $sec_a_5_b = remove_junk($sa5_b['id']); 
  endforeach;

  $secure_rang_tot = (($secure_rang_1 -1) + $cant_form_rem);
?>

<?php foreach ($data_form as $dform): //Indicacion?>
  <?php 
    $d_form   = remove_junk($dform['format_cant']);
    $t_form   = ($boxt_alm * $d_form);
  ?>
<?php endforeach; ?>

<?php
  if(isset($_POST['10-edit_rem'])){
  $req_fields = array('ord-alm','ra1-alm','ra2-alm');
  validate_fields($req_fields);
  
  if(empty($errors)){
    $format_cant = $find_format_one;
    $a_ofi    =  $data_ofi;
    $a_mun    =  $data_mun;
    $date     = make_date();
    $mounth   = date('m');
    $year     = date('Y');
    $usasign  = $useradd;
    $ussoli   = $useradd;

    //Identifica si el Rango 1 ya esta Ingresado (Buscado en Rango pror la cantidad de cajas)
    if ($sec_a_5_a > 0) //IF A
    {
      $session->msg('d','El folio: '.$rang1_alm.' en el rango ya esta ingresado en el Lote');
      redirect('10-control_rem', false);
    } 
      else{
        if ($sec_a_5_b > 0){
        $session->msg('d','El folio: '.$rang2_alm.' en el rango rango ya esta ingresado');
        redirect('10-control_rem', false);
      }
      if ($rang2_alm <> $secure_rang_tot){
        $session->msg('d','Favor de revisar, El rango de folio no coincide con la cantidad de cajas, Rango Inicial Ingresado= '.$rang1_alm.', Rango Final Ingresado= '.$rang2_alm);
        redirect('10-control_rem', false);
      }
    }//IF A

    $query    = "UPDATE rc_alm_rem SET";
    $query    .=" pla_alm='56',mounth_alm='{$mounth}',year_alm='{$year}',ofi_alm='0',mun_alm='39',fech_mod='{$date}'";
    $query    .=" ,urank='{$urank}',us_are='{$area}',us_enc='{$encus}',format_one_box='{$d_form}'";
    $query    .=" ,us_soli='{$ussoli}',ord_alm='{$ord_alm}',box_tot='{$boxt_alm}',format_alm='{$form_alm}',format_cant='{$t_form}',";
    $query    .=" ra1_alm='{$rang1_alm}',ra2_alm='{$rang2_alm}',us_delivery='114',descrip_alm='{$det_alm}',us_mod='{$usermod}'.";
    $query    .=" WHERE id='{$remesa['id']}'";
    if($db->query($query)){
    //$berry2 = log_sol('Digitalizacion',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
    $session->msg('s',"Registro editado correctamente");
    redirect('10-edit_rem?id='.$remesa['id'], false);
    } else {
    $session->msg('d',' Lo siento, registro no se edito, falló.');
    redirect('10-control_rem', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('10-control_rem',false);
   }
 }
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>


<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-heading">
          <strong><img class="img-tittle" src=".\libs\css\img\B\remes.png"><span>Registro de Lote (Solo para Entrada de Stock en Almacen)</span></strong>
        </div>

<form method="post" action="10-edit_rem?id=<?php echo (int)$remesa['id'] ?>" id="GeneForm" class="clearfix">
<table class="table">
<tr>
<th class="text-center">Registro de orden recibida para el ingreso de cajas.</th>
</tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 50%;">
    <label for="ord-alm">Numero de Orden: (5)</div></label>
    <input type="text" class="text-center form-number" id="order-X" name="ord-alm" minlength="4" maxlength="6" placeholder="Codigo de la Orden" value="<?php echo remove_junk(ucwords($remesa['ord_alm'])); ?>" required>
    </td>

    <td class="text-center" style="width: 50%;">
    <div id="result-order"></div>
    </td>
  </tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 10%;">
    <label for="boxt-alm" class="control-label">Cantidad de Cajas en Total:</label>
    <input type="text" class="text-center form-control form-number-1" name="boxt-alm" placeholder="Cantidad de Cajas" value="<?php echo remove_junk(ucwords($remesa['box_tot'])); ?>" required>
    </td>
    <td class="text-center" style="width: 10%;">
      <label for="for-alm" class="control-label">Seleccionar Tipo de Formato:</label>
      <select class="form-control" name="for-alm" required>
      <option value="">Formato:</option>
      <?php  foreach ($all_form as $form): ?>
      <option value="<?php echo (int)$form['id'] ?>" <?php if($remesa['format_alm'] === $form['id']): echo "selected"; endif; ?>>
      <?php echo $form['format_name'] ?></option>
      <?php endforeach; ?>
      </select>
    </td>
  </tr>
</table>

<table class="table">
  <tbody>
  <tr>
  <th class="text-center" style="width: 20%;">
  </th>
  <th class="text-center" style="width: 20%;">
  <label for="control-label" class="control-label">Rango Folios:</label>
  </th>
  <th class="text-center" style="width: 20%;">
  </th>
  <tr>
  </tbody>
  </table>

  <table>
  <thead>
  <tr>
  <th class="text-center" style="width: 20%;"></th>
  <th class="text-center" style="width: 20%;"></th>
  <th class="text-center" style="width: 1%;"></th>
  <th class="text-center" style="width: 20%;"></th>
  <th class="text-center" style="width: 20%;"></th>
  <tr>
  </thead>
  <tbody>
  <td class="text-center">
  <input type="number" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" / class="text-center form-control form-number-2" id="ran1" name="ra1-alm" placeholder="Folio Inicial Primera Caja" min="9999999" max="9999999999" value="<?php echo remove_junk(ucwords($remesa['ra1_alm'])); ?>" required>
  </td>
  <td class="text-center" style="width: 5%;">
  <div id="result-ran1"></div>
  </td>
  <td class="text-center" style="width: 1%;"><b>a</b></td>
  <td class="text-center" style="width: 10%;">
  <input type="number" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" / class="text-center form-control form-number-3" id="ran2" name="ra2-alm" placeholder="Folio Final de Ultima Caja"min="9999999" max="9999999999" value="<?php echo remove_junk(ucwords($remesa['ra2_alm'])); ?>" required>
  </td>
  <td class="text-center" style="width: 5%;">
  <div id="result-ran2"></div>
  </td>
  </table>
  </td>
  </tr>
  </tbody>
  </table>

<table class="table">
<tr>
<th class="text-center" style="width: 2%;">Detalle del lote. (Opcional)</th>
</tr>
<tr>
<td>
<p>Maximo: 300 Caracteres:<span id="counted"></span></p>
<textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" name="det-alm" placeholder="Escriba los detalles del lote." rows="3" cols="130" maxlength="300" value="<?php echo remove_junk(ucwords($remesa['descrip_alm'])); ?>"></textarea>
</td>
</tr>
</table>

<table class="table">
<td class="text-center" style="width: 40%;">
</td>
<td class="text-center" style="width: 5%;">
<button class="btn btn-danger" onclick="history.go(-1); return false;"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
</td>
<td class="text-center" style="width: 5%;">
<button class="btn btn-warning" type="submit" name="10-edit_rem"><img class="img-botton" src=".\libs\css\img\W\Edit.png">Editar</button>
</td>
</tr>
</Table>
</form>

</div>
</div>
</div>


<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-heading">
          <strong><img class="img-tittle" src=".\libs\css\img\B\note.png"><span>Tipo de Formatos</span></strong>
        </div>

<table class="table table-bordered table-striped">
<thead>
  <tr>
    <th class="text-center" style="width: 1%;">#</th>
    <th class="text-center" style="width: 5%;">Nombre de Formato:</th>
    <th class="text-center" style="width: 20%;">Descripcion:</th>
  </tr>
</thead>
<tbody>
<?php foreach ($all_format as $form):?>
<tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($form['format_name']); ?></td>
  <td class="text-center"> <?php echo remove_junk($form['format_desc']); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
    </div>
  </div>
</div>
  
<?php include_once('layouts/footer.php'); ?>
