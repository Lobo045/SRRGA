<?php
  $page_title = 'Atender Solicitud';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ψ-a-data.php');

  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);
  $data_page  = $_GET['page'];
  $page_decry = spec_cha_d($data_page);

  page_require_level(9);
  $user       = current_user();
  $act_rev    = find_by_idact('p_usupport',$id_decry);
  $all_tact   = find_allactive('tip_act');
  $all_munact = find_allactive('municipality');
  $all_oact   = find_allactive('tip_enc');
  $all_eact   = find_allactive('status_sol');
  $all_pact   = find_allactive('priority');
  $all_user   = find_allactive('users');
  $usname     = remove_junk(ucfirst($act_rev['us_add']));
  $see_users  = find_nameuser($usname);
  $usname2    = remove_junk(ucfirst($act_rev['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3    = remove_junk(ucfirst($act_rev['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $useradd    = $_SESSION["user_id"];
  $urank      = remove_junk(ucfirst($user['user_level']));
  $area       = remove_junk(ucfirst($user['user_dept']));
  $id_sol     =  remove_junk(ucfirst($act_rev['id']));
?>

<?php
  $d_tenc = $act_rev['tip_enc'];
  $f_tenc = find_tabla_id('tip_enc',$d_tenc); 

  $d_tact = $act_rev['tip_act'];
  $f_tact = find_tabla_id('tip_act',$d_tact); 

  $d_acto = $act_rev['tip_acto'];
  $f_acto = find_tabla_id('tip_acto',$d_acto); 

  $d_prio = $act_rev['prio_act'];
  $f_prio = find_tabla_id('priority',$d_prio); 

  $d_munic = $act_rev['mun_act'];
  $f_munic = find_tabla_id('municipality',$d_munic); 

  $d_stat = $act_rev['solu_act'];
  $f_stat = find_tabla_id('status_sol',$d_stat); 
?>

<?php
$solu_rep  = remove_junk($db->escape($act_rev['solu_act']));

  if(isset($_POST['Ψ-add_request_gen'])){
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


    $turn         = auto_turn_Ψ('1');
    $trn          = $turn['data_turn'];
    $data_23      = ($trn+1);//Turno
    $Month        = date('m');
    $Year         = date('Y');
    $data_id_int  = encri_d_form("DUP/".$data_23."/".$Month."/".$Year); //Numero de Oficio Automatico



    $date    = make_date();
    $query   = "INSERT INTO p_usupport (";
    $query .="tip_act,nom_reg,apepat_reg,apemat_reg,active,i_nom_1,i_appp_1,i_appm_1,i_acr_1,i_na_1,i_boo_1,i_fr_1,i_ofi_1,i_mun_1,i_nom_2,i_appp_2,i_appm_2,i_acr_2,i_na_2 ,i_boo_2,i_fr_2,i_ofi_2,i_mun_2,rep_act,dep_assign,data_id_int,data_turn,cad_01,cad_02,us_are,us_add,first_mov";
    $query .=") VALUES (";
    $query .="'{$data_05}','{$a_nom}','{$a_appat}','{$a_apmat}','1','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}','{$data_09}','{$data_10}','{$data_11}','{$data_12}','{$data_13}','{$data_05}','{$data_15}','{$data_16}','{$data_17}','{$data_18}','{$data_19}','{$data_20}','0','{$data_id_int}','{$data_23}','{$dcad01}','{$dcad02}','{$area}','{$useradd}','{$date}'";
    $query  .=")";
    $result = $db->query($query);
    if($result && $db->affected_rows() === 1){
      $session->msg('s',"Solicitud Agregado"); redirect('Ψ-request_au', false);} 
    else {$session->msg('d',' Lo siento, Actualización falló.'); redirect('Ψ-request_au');}

} else{$session->msg("d", $errors); redirect('Ψ-request_au',false);}
  }

?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Agregar Solicitud:</span></strong>
    <div class="pull-right">
    <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div>
  <form method="post" action="Ψ-add_request_gen">

  <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos</th></tr>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
        <label for="act-nom" class="control-label">Nombre de usuario de petición:</u></label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-nom" placeholder="Nombre" maxlength="40" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="act-appat" class="control-label">Apellido Paterno:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-appat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="act-apmat" class="control-label">Apellido Materno:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-apmat" placeholder="En Caso de no tener poner '0'" maxlength="40" autocomplete="off" required>
        </td>
      </tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label for="data-05" class="control-label">Tipo de Actas:</label>
        <select class="form-control" name="data-05" autocomplete="off" required>
        <option value="">Tipo de Acta</option>
        <?php  foreach ($all_tact as $tact): ?>
        <option value="<?php echo (int)$tact['id']; ?>" <?php if(decri_d_form($act_rev['i_acr_1']) === $tact['id']): echo "Selected"; endif; ?>>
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
        <input type="text" class="form-control form-number" name="data-cad01" placeholder="Cadena 1" maxlength="20" autocomplete="off" required>
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-02" class="control-label">Nombre del Registrado:</u></label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-02" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_nom_1']));?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-03" class="control-label">Apellido Paterno:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-03" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_appp_1']));?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-04" class="control-label">Apellido Materno:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-04" placeholder="En Caso de no tener poner '0'" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_appm_1']));?>" required>
        </td>
      </tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label for="data-06" class="control-label">No Acta:</label>
        <input type="text" class="form-control form-number-1" name="data-06" placeholder="No Acta" maxlength="5" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_appm_1']));?>" required>
      </td>
      <td class="text-center" style="width: 20%;">
        <label for="data-07" class="control-label">Libro: </label>
        <input type="text" class="form-control form-number-2" name="data-07" placeholder="Libro" maxlength="3" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_boo_1']));?>" required>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 5%;">
      <label for="data-08" class="control-label">Fecha de Registro:</label>
      <input type="date" class="form-control form-number-3" name="data-08" placeholder="Fecha de Registro" min="1800-01-01" max="2050-01-01" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_fr_1']));?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <label for="data-09" class="control-label">Oficialía:</label>
      <input type="text" class="form-control form-number-4" name="data-09" placeholder="Numero de Oficialía" maxlength="2" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_ofi_1']));?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
        <label for="data-10" class="control-label">Municipio de Registro:</label>
        <select type="number" class="form-control" name="data-10" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
        <option value="">Seleccionar Municipio</option>
        <?php  foreach ($all_munact as $munact): ?>
        <option value="<?php echo (int)$munact['id'] ?>" <?php if(decri_d_form($act_rev['i_mun_1']) === $munact['id']): echo "Selected"; endif; ?>>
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
        <input type="text" class="form-control form-number-5" name="data-cad02" placeholder="Cadena 2" maxlength="20" autocomplete="off" required>
      </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-11" class="control-label">Nombre del Registrado:</u></label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-11" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_nom_2']));?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-12" class="control-label">Apellido Paterno:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-12" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_appp_2']));?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-13" class="control-label">Apellido Materno:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-13" placeholder="En Caso de no tener poner '0'" maxlength="40" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_appm_2']));?>" required>
        </td>
      </tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;">
      <label for="data-15" class="control-label">No Acta:</label>
      <input type="text" class="form-control form-number-6" name="data-15" placeholder="No Acta" maxlength="5" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_appm_2']));?>" required>
      </td>
      <td class="text-center" style="width: 20%;">
        <label for="data-16" class="control-label">Libro: </label>
        <input type="text" class="form-control form-number-7" name="data-16" placeholder="Libro" maxlength="3" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_boo_2']));?>" required>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 5%;">
      <label for="data-17" class="control-label">Fecha de Registro:</label>
      <input type="date" class="form-control form-number-8" name="data-17" placeholder="Fecha de Registro" min="1800-01-01" max="2050-01-01" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_fr_2']));?>"required>
      </td>
      <td class="text-center" style="width: 5%;">
      <label for="data-18" class="control-label">Oficialía:</label>
      <input type="text" class="form-control form-number-9" name="data-18" placeholder="Numero de Oficialía" maxlength="2" autocomplete="off" value="<?php echo decri_d_form(remove_junk($act_rev['i_ofi_2']));?>" required>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-19" class="control-label">Municipio de Registro:</label>
        <select type="number" class="form-control" name="data-19" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
        <option value="">Seleccionar Municipio</option>
        <?php  foreach ($all_munact as $munact): ?>
        <option value="<?php echo (int)$munact['id'] ?>" <?php if(decri_d_form($act_rev['i_mun_2']) === $munact['id']): echo "Selected"; endif; ?>>
        <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
        <?php endforeach; ?>
        </select>
      </td>
    </table>
    
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Observaciónes:</th></tr>
      <tr>
      <td align = "center">
      <p><span id="counted"></span></p>
      <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-20" placeholder="Observaciónes" rows="3" cols="120" maxlength="300" autocomplete="off" required></textarea>
      </td>
      </tr>
    </table>
    <table class="table">
      <td class="text-center">
      <div class="pull-right">
        <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        <button type="submit" name="Ψ-add_request_gen" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Agregar</button>
      </div>
      </td>
    </table>
  </form>
</div></div>



<?php include_once('layouts/footer.php'); ?>
