<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Edicion Orden';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page

  page_require_level(9);
  $user       = current_user();
  $all_rela   = find_allactive('32_pro_relationship');
  $us_data    = $_SESSION["user_id"];
  $urank      = remove_junk(ucfirst($user['user_level']));
  $area       = remove_junk(ucfirst($user['user_dept']));
  $uaenc      = remove_junk(ucfirst($user['user_enc']));
  $results    = join_32_table_end_edit('32_pro_ord_inu',(int)$_GET['data']);
  $id         = remove_junk($results['id']);
  $last_mov   = remove_junk($results['last_mov']);
  $us_attend  = remove_junk($results['us_attend']);
  $fecha      = date('Y-m-d');
  $fecha_mod  = date('Y-m-d H:i:s',strtotime($now.'-1 day,0 month,0 Year,0 hours,0 min'));
?>

<?php 
  if($us_data <> $us_attend){
    $session->msg('d','No tiene permiso para modificar, no es el usuario que ingreso.');
    redirect('32-control_data_inhumation',false);
  }
  elseif((read_date_24h($last_mov)) < $fecha_mod){
    $session->msg('d','No tiene permiso para modificar, se encuentra fuera de tiempo.');
    redirect('32-control_data_inhumation',false);
  }
  elseif((read_date_24h($last_mov)) > $fecha_mod){
  echo'';
  }
  elseif($us_data === $us_attend){
  echo'';
  }
?>


<?php
  if(isset($_POST['32-edit_rev_data_def'])){
  $req_fields = array('data-21');
   validate_fields($req_fields);
  if(empty($errors)){
    $data_1   = remove_junk($db->escape($_POST['data-1']));//Folio Orden Inumacion X
    $data_2   = remove_junk($db->escape($_POST['data-2']));//No. Certificacion
    $data_3   = remove_junk($db->escape($_POST['data-3']));//Costo o precio
    $data_4   = remove_junk($db->escape($_POST['data-4']));//Nombre de Suscrito
    $data_5   = remove_junk($db->escape($_POST['data-5']));//APP Sus
    $data_6   = remove_junk($db->escape($_POST['data-6']));//APM Sus
    $data_7   = remove_junk($db->escape($_POST['data-7']));//Nombre Difunto
    $data_8   = remove_junk($db->escape($_POST['data-8']));//APP Dif
    $data_9   = remove_junk($db->escape($_POST['data-9']));//APM Dif
    $data_10  = remove_junk($db->escape($_POST['data-10']));//Nombre Familiar X
    $data_11  = remove_junk($db->escape($_POST['data-11']));//APP Fam X
    $data_12  = remove_junk($db->escape($_POST['data-12']));//APM Fam X
    $data_13  = remove_junk($db->escape($_POST['data-13']));//Telefono
    $data_14  = remove_junk($db->escape($_POST['data-14']));//Celular
    $data_15  = remove_junk($db->escape($_POST['data-15']));//Parentesco
    $data_16  = remove_junk($db->escape($_POST['data-16']));//Nombre Funeraria
    $data_17  = remove_junk($db->escape($_POST['data-17']));//Lugar 0 y 1
    $data_18  = remove_junk($db->escape($_POST['data-18']));//Nombre de Lugar
    $data_19  = remove_junk($db->escape($_POST['data-19']));//Municipio
    $data_20  = remove_junk($db->escape($_POST['data-20']));//Correo
    $data_21  = remove_junk($db->escape($_POST['data-21']));//Folio de Formato
    $data_MC  = remove_junk($results['mod_count']);
    $data_MCI  = ($data_MC + 1);
    $date     = make_date();


    $query  = "UPDATE 32_pro_ord_inu SET";
    $query .=" pro_folio='{$data_21}',us_attend='{$us_data}',mod_mov='{$date}',last_mov='{$date}',us_are='32',pro_solu='4',active='1',mod_count='{$data_MCI}' WHERE id ='{$id}' AND pro_solu IN ('4') AND active = '1'"; 
    if($db->query($query)){
      //$berry2 = log_solcapdef('Defuncion',$a_nom,$a_appat,$a_apmat,'1900-01-01',$a_fechreg,$date,$us_data);
      $session->msg('s',"Datos de orden editados");
      redirect('32-control_data_inhumation', false);
    } else {
      $session->msg('d',' Lo siento, falló el registro.');
      redirect('32-control_data_inhumation', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('32-control_data_inhumation',false);
  }
 }
?>
<?php include_once('layouts/header.php'); ?>

<script>
	function habilitar1(value){
		if(value==true)
		{// habilitamos
    document.getElementById("ipadm").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("ipadm").disabled=true;
		}
	}
</script>

<div class="panel-body">
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>
  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default" style="background-color: #afadb7;">
  <div class="panel-heading">
  <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Agregar datos de Orden</span></strong>
</div>


<form method="post" action="32-edit_rev_data_def?data=<?php echo $id?>" class="clearfix">
<table class="table"><?php//Titulo de Suscrito"?>
 <tr>
  <th class="text-center" style="width: 2%;">Nombre de el Suscrito.</th>
 </tr>
</table>

<table class="table"><?PHP//Nombre Suscrito"?>
 <tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Nombre:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_nom']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-5" class="control-label">Apellido Paterno:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apepat']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-6" class="control-label">Apellido Materno:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apemat']);?></p>
  </td>
 </tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 10%;">
      <label for="data-13" class="control-label">Telefono: (Con Lada)</label>
      <p class="form-view"><?php echo remove_junk($results['pro_tel_fam']);?></p>
    </td>

    <td class="text-center" style="width: 10%;">
      <label for="data-14" class="control-label">Celular:</label>
      <p class="form-view"><?php echo remove_junk($results['pro_cel_fam']);?></p>
    </td>

    <td class="text-center" style="width: 10%;">
      <label for="data-20" class="control-label">Correo:</label>
      <p class="form-view"><?php echo remove_junk($results['pro_mail_fam']);?></p>
    </td>

    <td class="text-center" style="width: 10%;">
      <label for="data-15" class="control-label">Parentesco:</label>
      <?php $parent = find_by_id('32_pro_relationship',$results['pro_parent_fam']); ?>
      <p class="form-view"><?php echo remove_junk($parent['name']);?></p>
    </td>
  </tr>
</table>

<table class="table"><?php//Titulo de Difunto"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos de Difunto.</th>
 </tr>
</table>

<table class="table"><?PHP//Nombre Difunto"?>
 <tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-7" class="control-label">Nombre:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_nom_dif']);?></p>
  </td>
    <td class="text-center" style="width: 10%;">
    <label for="data-8" class="control-label">Apellido Paterno:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apepat_dif']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-9" class="control-label">Apellido Materno:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apemat_dif']);?></p>
  </td>
 </tr>
</table>

<table class="table"><?php//Datos Principales"?>

  <td class="text-center" style="width: 20%;">
    <label for="data-2" class="control-label">No. Certificado:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_cert']);?></p>
  </td>

  <td class="text-center" style="width: 20%;">
    <label for="data-3">Costo (Sin agregar coma o punto):</label>
    <p class="form-view"><?php echo remove_junk($results['pro_price']);?></p>
  </td>
</table>

<table class="table"><?php//Titulo de Familiar"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos Funeraria.</th>
 </tr>
</table>

<table class="table">
<tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-16" class="control-label">Nombre de Funeraria:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_mortuary']);?></p>
  </td>

  <?php if($results['pro_tip_mortuary'] === '1'):?>
    <td class="text-center" style="width: 5%;">
    <label for="data-16" class="control-label">Lugar:</label>
      <p class="form-view">Panteón</p>
    </td>
  <?php endif;?>

  <?php if($results['pro_tip_mortuary'] === '2'):?>
    <td class="text-center" style="width: 5%;">
    <label for="data-16" class="control-label">Lugar:</label>
      <p class="form-view">Crematorio</p>
    </td>
  <?php endif;?>

  <td class="text-center" style="width: 10%;">
    <label for="data-18" class="control-label">Nombre Lugar:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_name_pantheon']);?></p>
  </td>


  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Parentesco:</label>
    <?php $parent = find_by_id('municipality',$results['pro_mun']); ?>
    <p class="form-view"><?php echo remove_junk($parent['name']);?></p>
  </td>
</tr>
</table>

<table class="table"><?php//Titulo de Familiar"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos de Formato de Orden de Inhumacion.</th>
 </tr>
</table>

<Table class="table">
  <td class="text-center" style="width: 20%;">
    <label for="data-2" class="control-label">Folio de Formato:</label>
    <input type="text" class="form-control form-number" name="data-21" placeholder="Ingresar Folio de Formato de Inhumacion" maxlength="40" autocomplete="on" value="<?php echo remove_junk($results['pro_folio']);?>" required>
  </td>
</Table>

<Table class="table">
<tr>
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
    <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
  </td>

  <td class="text-center" style="width: 5%;">
      <button type="submit" name="32-edit_rev_data_def" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-triangle-bottom"></span>Editar Folio</button>
  </td>

</tr>
</Table>


          </form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
