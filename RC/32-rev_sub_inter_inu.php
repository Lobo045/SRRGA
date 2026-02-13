<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Finalizar';
  require_once('includes/load.php');
  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);

  page_require_level(9);
  $user     = current_user();
  $all_rela = find_allactive('32_pro_relationship');
  $useradd  = $_SESSION["user_id"];
  $urank    = remove_junk(ucfirst($user['user_level']));
  $area     = remove_junk(ucfirst($user['user_dept']));
  $uaenc    = remove_junk(ucfirst($user['user_enc']));
  $results  = table_intern_d('32_pro_ord_inu_2',$id_decry);

  function table_intern_d($table,$id_decry)
{
  global $db;
  $id_decry = (int)$id_decry;
  if(tableExists($table)){
    $sql = $db->query(
    "SELECT * FROM {$db->escape($table)} a
    WHERE (a.id='{$db->escape($id_decry)}' AND a.active='1') LIMIT 1");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
  }
}

if($results['pro_solu'] === '4'){
  $session->msg('d',"La solicitud ya se encuentra finalizada");
  redirect('32-control_sub_intern_inu', false);
}

?>

<?php
  if(isset($_POST['32-rev_sub_inter_inu'])){
    $req_fields = array('data-22');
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
    $data_22  = remove_junk($db->escape($_POST['data-22']));//Modulo
    $date    = make_date();

    $data_30     = remove_junk($db->escape($_POST['data-30']));//Foja
    $data_31     = remove_junk($db->escape($_POST['data-31']));//No. Acta

    $query  = "UPDATE 32_pro_ord_inu_2 SET";
    $query .=" us_attend='{$useradd}',attend_mov='{$date}',last_mov='{$date}',us_are='32',pro_solu='4',active='1',pro_mod_delivery='{$data_22}' WHERE id ='{$id_decry}' AND pro_solu IN ('1','6') AND active = '1'"; 
    if($db->query($query)){
      //$berry2 = log_solcapdef('Defuncion',$a_nom,$a_appat,$a_apmat,'1900-01-01',$a_fechreg,$date,$useradd);
      $session->msg('s',"Finalizado.");
      redirect('32-control_sub_intern_inu', false);
    } else {
      $session->msg('d',' Lo siento, falló.');
      redirect('32-control_sub_intern_inu', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('32-control_sub_intern_inu',false);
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

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>


<form method="post" action="32-rev_sub_inter_inu?data=<?php echo $data_id?>" class="clearfix">
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-headingop clearfix">
    <strong><span class="glyphicon-panel glyphicon-ok"></span><span>Finalizar</span></strong>
  </div>
    <table class="table">

  <table class="table"><?php//Titulo de Suscrito"?>
    <tr>
      <th class="text-center" style="width: 2%;">Datos Internos.</th>
    </tr>
  </table>

  <table class="table"><?PHP//Fecha entrega"?>
    <tr>
      <td class="text-center" style="width: 20%;"></td>
      <td class="text-center" style="width: 10%;">
        <label for="data-4" class="control-label">Ingreso:</label>
        <p class="form-view"><?php echo date_full($results['first_mov']);?></p>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="data-7" class="control-label">Nombre:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_solu']);?></p>
      </td>
    </tr>
  </table>

  <table class="table"><?php//Titulo de Difunto"?>
    <tr>
      <th class="text-center" style="width: 2%;">Datos</th>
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

  <?php if($vista === 'NO'): ?>
  <table class="table">
    <tr>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Folio:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_fol_int']);?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Foja:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_foja']);?></p>
      </td>
        <td class="text-center" style="width: 10%;">
        <label class="control-label">No. Acta:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_nacta']);?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Sexo:</label>
        <?php if($results['pro_sex'] === '') echo"<p class='form-view'>N/A</p>"; ?>
        <?php if($results['pro_sex'] === '1') echo "<p class='form-view'>Hombre</p>"; ?>
        <?php if($results['pro_sex'] === '2') echo "<p class='form-view'>Mujer</p>"; ?>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Estado Civil:</label>
        <?php if($results['pro_ec'] === '') echo"<p class='form-view'>N/A</p>"; ?>
        <?php if($results['pro_ec'] === '1') echo "<p class='form-view'>Soltero/a</p>"; ?>
        <?php if($results['pro_ec'] === '2') echo "<p class='form-view'>Casado/a</p>"; ?>
        <?php if($results['pro_ec'] === '3') echo "<p class='form-view'>Divorciado/a</p>"; ?>
        <?php if($results['pro_ec'] === '4') echo "<p class='form-view'>Separado/a</p>"; ?>
        <?php if($results['pro_ec'] === '5') echo "<p class='form-view'>Viudo/a</p>"; ?>
        <?php if($results['pro_ec'] === '6') echo "<p class='form-view'>Concubinato</p>"; ?>
        <?php if($results['pro_ec'] === '7') echo "<p class='form-view'>Unión Libre</p>"; ?>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Code:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_code']);?></p>
      </td>
    </tr>
  </table>
<?php endif; ?>

  <table class="table">
    <tr>
      <td class="text-center" style="width: 10%;">
        <label for="data-7" class="control-label">Usuario Agrega:</label>
        <p class="form-view"><?php $user_act = find_table_n_foreach('users',$results['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></p>
      </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-8" class="control-label">Usuario que Captura:</label>
        <p class="form-view"><?php $user_act = find_table_n_foreach('users',$results['pro_us_attend']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></p>
      </td>
    </tr>
  </table>

  <table class="table"><?php//Datos Principales"?>
    <td class="text-center" style="width: 20%;">
      <label for="data-2" class="control-label">No. Certificado:</label>
      <p class="form-view"><?php echo remove_junk($results['pro_cert']);?></p>
    </td>
  </table>

  <table class="table">
    <tr>
    <td class="text-center" style="width: 05%;"></td>
    <?php if($vista === 'NO'): ?>
    <td class="text-center" style="width: 05%;"></td>
    <td class="text-center" style="width: 10%;">
      <label for="data-30" class="control-label">Foja:</label>
      <input type="text" class="form-control form-number" name="data-30" placeholder="Foja" maxlength="40" autocomplete="on" value="<?php echo remove_junk($results['pro_foja']);?>" required>
    </td>
    <td class="text-center" style="width: 10%;">
      <label for="data-31" class="control-label">No. Acta:</label>
      <input type="text" class="form-control form-number-1" name="data-31" placeholder="No. Acta" maxlength="40" autocomplete="on" value="<?php echo remove_junk($results['pro_nacta']);?>" required>
    </td>
    <?php endif; ?>
    <td class="text-center" style="width: 10%;">
      <label class="control-label">Lugar de entrega:</label>
      <select class="form-control" name="data-22" required>
        <option value="">Seleccionar Modulo</option>
        <option  value="1">Modulo 1</option>
        <option  value="2">Modulo 2</option>
        <option  value="3">Modulo 3</option>
        <option  value="4">Modulo 4</option>
        <option  value="5">Modulo 5</option>
      </select>
    </td>
    <td class="text-center" style="width: 05%;"></td>
    </tr>
  </table>

  <Table class="table">
    <tr>
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="32-rev_sub_inter_inu" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-triangle-bottom"></span>Finalizar</button>
      </td>
    </tr>
  </Table>

</div></div></div>
</form>



<?php include_once('layouts/footer.php'); ?>
