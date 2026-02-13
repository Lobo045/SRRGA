
<?php
  $page_title = 'Editar Solicitud';
  require_once('includes/load.php');
  include_once('layouts/header.php');

  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);

  page_require_level(9);
  $user = current_user();
  $act_edit = Ψ_find_by_id('p_usupport',$id_decry);
  $all_categories = find_all('categories');
  $all_munact = find_allactive('municipality');
  $usermod = $_SESSION["user_id"];
  $all_oact = find_allactive('tip_enc');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $all_pact = find_allactive('priority');
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_eact = find_allactive('status_sol');
  $all_tda = find_allactive('tip_det_act');
  if(!$act_edit){
    $session->msg("d","No Se Encuentra la Solicitud.");
    redirect('Ψ-request_au');
  }
?>

<?php 
if($area === '1' || $area == '4'){echo'';} //Informatica y Oficialia de Partes
else
{
  $session->msg('d','No tiene permiso para esta ventana.'); redirect('home',false);
}
?>

<?php
 if(isset($_POST['Ψ-edit_request_au'])){
   $req_fields = array('data-cad01','data-cad02');
   validate_fields($req_fields);
   if(empty($errors)){
    

    $a_nom     = encri_d_form(remove_junk($db->escape($_POST['act-nom'])));
    $a_appat   = encri_d_form(remove_junk($db->escape($_POST['act-appat'])));
    $a_apmat   = encri_d_form(remove_junk($db->escape($_POST['act-apmat'])));
    $dcad01   = encri_d_form(remove_junk($db->escape($_POST['data-cad01']))); // Cadena Correcta
    $data_02 = encri_d_form(remove_junk($db->escape($_POST['data-02']))); //Nombre 1
    $data_03 = encri_d_form(remove_junk($db->escape($_POST['data-03']))); //Apellido Paterno 1
    $data_04 = encri_d_form(remove_junk($db->escape($_POST['data-04']))); //Apellido Materno 1
    $data_05 = encri_d_form(remove_junk($db->escape($_POST['data-05']))); //Tipo de acta 1
    $data_06 = encri_d_form(remove_junk($db->escape($_POST['data-06']))); //No Acta 1
    $data_07 = encri_d_form(remove_junk($db->escape($_POST['data-07']))); //Libro 1
    $data_08 = encri_d_form(remove_junk($db->escape($_POST['data-08']))); //Fecha de Registro 1
    $data_09 = encri_d_form(remove_junk($db->escape($_POST['data-09']))); //Oficialía 1
    $data_10 = encri_d_form(remove_junk($db->escape($_POST['data-10']))); //Municipio 1

    $dcad02 = encri_d_form(remove_junk($db->escape($_POST['data-cad02']))); // Cadena Correcta
    $data_11 = encri_d_form(remove_junk($db->escape($_POST['data-11']))); //Nombre 2
    $data_12 = encri_d_form(remove_junk($db->escape($_POST['data-12']))); //Apellido Paterno 2
    $data_13 = encri_d_form(remove_junk($db->escape($_POST['data-13']))); //Apellido Materno 2

    $data_14 = encri_d_form(remove_junk($db->escape($_POST['data-14']))); //Tipo de acta 2
    $data_15 = encri_d_form(remove_junk($db->escape($_POST['data-15']))); //No Acta 2
    $data_16 = encri_d_form(remove_junk($db->escape($_POST['data-16']))); //Libro 2
    $data_17 = encri_d_form(remove_junk($db->escape($_POST['data-17']))); //Fecha de Registro 2
    $data_18 = encri_d_form(remove_junk($db->escape($_POST['data-18']))); //Oficialía 2
    $data_19 = encri_d_form(remove_junk($db->escape($_POST['data-19']))); //Municipio 2
    $data_20 = encri_d_form(remove_junk($db->escape($_POST['data-20']))); //Observacion


    $date     = make_date();
    $query    = "UPDATE p_usupport SET";
    $query .=" solu_act='6',tip_act='{$data_05}',nom_reg='{$a_nom}',apepat_reg='{$a_appat}',apemat_reg='{$a_apmat}',active='1',i_nom_1='{$data_02}',i_appp_1='{$data_03}',i_appm_1='{$data_04}',i_acr_1='{$data_05}',i_na_1='{$data_06}',i_boo_1='{$data_07}',i_fr_1='{$data_08}',i_ofi_1='{$data_09}',i_mun_1='{$data_10}',i_nom_2='{$data_11}',i_appp_2='{$data_12}',i_appm_2='{$data_13}',i_acr_2='{$data_05}',i_na_2='{$data_15}',i_boo_2='{$data_16}',i_fr_2='{$data_17}',i_ofi_2='{$data_18}',i_mun_2='{$data_19}',rep_act='{$data_20}',dep_assign='0',cad_01='{$dcad01}',cad_02='{$dcad01}',us_are='{$area}',us_mod='{$useradd}',first_mov='{$date}'";
    $query  .=" WHERE (id ='{$act_edit['id']}' and solu_act IN (1,2,3,6,7) and active = '1');";
    $result = $db->query($query);
    if($result && $db->affected_rows() === 1){
      $session->msg('s',"La Solicitud ha sido Actualizado. ");
      redirect('Ψ-request_au', false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('Ψ-request_au', false);
    }
  } else{
  $session->msg("d", $errors);
  redirect('Ψ-edit_request_au?data='.$act_edit['id'], false);
  }
  }
?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row"><div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-format-neutral"><strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Editar Solicitud</span></strong>
  <div class="pull-right">
    
  </div>
</div>

<form method="post" action="Ψ-edit_request_au?data=<?php echo $data_id?>" class="clearfix" >
  <table class="table">
    <thead>
      <td class="text-center" style="width: 20%;">
        <label class="control-label">Numero de Solicitud:</label>
        <p class="form-view"><?php echo remove_junk($act_edit['id']);?></p>
      </td>
      <td class="text-center" style="width: 20%;">
        <label for="fech-reg" class="control-label">Ingresado:</label>
        <p class="form-view"><?php echo read_date($act_edit['first_mov']);?></p>
      </td>
    </thead>
  </table>

<table class="table">
 <tr>
  <td style="width: 10%;">
    <label for="act-nom" class="control-label">Nombre de registrado:</label>
    <input  onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-nom" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['nom_reg']));?>" required>
  </td>
  <td  style="width: 10%;">
    <label for="act-appat" class="control-label">Apellido Paterno:</label>
    <input  onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-appat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['apepat_reg']));?>" required>
  </td>
  <td style="width: 10%;">
    <label for="act-apmat" class="control-label">Apellido Materno:</label>
    <input  onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-apmat" placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['apemat_reg']));?>" required>
  </td>
</table>


    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label for="data-05" class="control-label">Tipo de Actas:</label>
        <select class="form-control" name="data-05" autocomplete="off" required>
        <option value="">Tipo de Acta</option>
        <?php  foreach ($all_tact as $tact): ?>
        <option value="<?php echo (int)$tact['id']; ?>" <?php if(decri_d_form($act_edit['i_acr_1']) === $tact['id']): echo "Selected"; endif; ?>>
        <?php echo $tact['act_name'] ?></option>
        <?php endforeach; ?>
        </select>
      </td>
      <td class="text-center" style="width: 30%;"></td>
    </table>


    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Detalle Acta 1</th></tr>
    </table>

    <table class="table">
      <tr>
      <td class="text-center" style="width: 10%;">
        <label for="act-ofi" class="control-label">Cadena 1:</label>
        <input type="text" class="form-control form-number" name="data-cad01" placeholder="Cadena 1" maxlength="20" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['cad_01']));?>" required>
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-02" class="control-label">Nombre del Registrado:</u></label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-02" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_nom_1']));?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-03" class="control-label">Apellido Paterno:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-03" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_appp_1']));?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-04" class="control-label">Apellido Materno:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-04" placeholder="En Caso de no tener poner '0'" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_appm_1']));?>" required>
        </td>
      </tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label for="data-06" class="control-label">No Acta:</label>
        <input type="text" class="form-control form-number-1" name="data-06" placeholder="No Acta" maxlength="5" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_appm_1']));?>" required>
      </td>
      <td class="text-center" style="width: 20%;">
        <label for="data-07" class="control-label">Libro: </label>
        <input type="text" class="form-control form-number-2" name="data-07" placeholder="Libro" maxlength="3" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_boo_1']));?>" required>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 5%;">
      <label for="data-08" class="control-label">Fecha de Registro:</label>
      <input type="date" class="form-control form-number-3" name="data-08" placeholder="Fecha de Registro" min="1800-01-01" max="2050-01-01" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_fr_1']));?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <label for="data-09" class="control-label">Oficialía:</label>
      <input type="text" class="form-control form-number-4" name="data-09" placeholder="Numero de Oficialía" maxlength="2" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_ofi_1']));?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
        <label for="data-10" class="control-label">Municipio de Registro:</label>
        <select type="number" class="form-control" name="data-10" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
        <option value="">Seleccionar Municipio</option>
        <?php  foreach ($all_munact as $munact): ?>
        <option value="<?php echo (int)$munact['id'] ?>" <?php if(decri_d_form($act_edit['i_mun_1']) === $munact['id']): echo "Selected"; endif; ?>>
        <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
        <?php endforeach; ?>
        </select>
      </td>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Detalle Acta 2</th></tr>
    </table>

    <table class="table">
      <tr>
      <td class="text-center" style="width: 10%;">
        <label for="act-ofi" class="control-label">Cadena 2</label>
        <input type="text" class="form-control form-number-5" name="data-cad02" placeholder="Cadena 2" maxlength="20" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['cad_02']));?>" required>
      </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-11" class="control-label">Nombre del Registrado:</u></label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-11" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_nom_2']));?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-12" class="control-label">Apellido Paterno:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-12" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_appp_2']));?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-13" class="control-label">Apellido Materno:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-13" placeholder="En Caso de no tener poner '0'" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_appm_2']));?>" required>
        </td>
      </tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;">
      <label for="data-15" class="control-label">No Acta:</label>
      <input type="text" class="form-control form-number-6" name="data-15" placeholder="No Acta" maxlength="5" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_appm_2']));?>" required>
      </td>
      <td class="text-center" style="width: 20%;">
        <label for="data-16" class="control-label">Libro: </label>
        <input type="text" class="form-control form-number-7" name="data-16" placeholder="Libro" maxlength="3" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_boo_2']));?>" required>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 5%;">
      <label for="data-17" class="control-label">Fecha de Registro:</label>
      <input type="date" class="form-control form-number-8" name="data-17" placeholder="Fecha de Registro" min="1800-01-01" max="2050-01-01" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_fr_2']));?>"required>
      </td>
      <td class="text-center" style="width: 5%;">
      <label for="data-18" class="control-label">Oficialía:</label>
      <input type="text" class="form-control form-number-9" name="data-18" placeholder="Numero de Oficialía" maxlength="2" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_edit['i_ofi_2']));?>" required>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-19" class="control-label">Municipio de Registro:</label>
        <select type="number" class="form-control" name="data-19" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
        <option value="">Seleccionar Municipio</option>
        <?php  foreach ($all_munact as $munact): ?>
        <option value="<?php echo (int)$munact['id'] ?>" <?php if(decri_d_form($act_edit['i_mun_2']) === $munact['id']): echo "Selected"; endif; ?>>
        <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
        <?php endforeach; ?>
        </select>
      </td>
    </table>














  <table class="table">
    <tr><th class="text-center" style="width: 30%;">Detalle de Solicitud</u></th></tr>
    <tr>
    <td align = "center">
    <textarea name="data-20" placeholder="Escriba el Detalle de la Solicitud" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo decri_d_form(remove_junk($act_edit['rep_act']));?></textarea>
    </td>
    </tr>
  </table>

  <Table class="table">
    <tr>
      <td class="text-center" style="width: 40%;">
      </td>

      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>

      <td class="text-center" style="width: 5%;">
      <button type="submit" name="Ψ-edit_request_au" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-edit"></span>Editar</button>
      </td>
    </tr>
  </Table>

</form>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
