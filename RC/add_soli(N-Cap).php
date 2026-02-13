<?php
  $page_title = 'Capturar Nacimiento';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $facto = find_acto(1);
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));

?>

<script src="libs/js/Button.js" type="text/javascript"></script>

<?php if(isset($_POST['add_soli(N-Cap)'])){
  sleep(2);
  $req_fields = array('act-nom','act-appat','act-apmat','act-fnac','act-nact','act-lib','act-fechreg','act-ofi','act-mun','act-det','act-ori' );
   validate_fields($req_fields);
  
  if(empty($errors)){
    $a_nom     = remove_junk($db->escape($_POST['act-nom']));
    $a_appat   = remove_junk($db->escape($_POST['act-appat']));
    $a_apmat   = remove_junk($db->escape($_POST['act-apmat']));
    $a_fechnac = remove_junk($db->escape($_POST['act-fnac']));
    $a_nact    = remove_junk($db->escape($_POST['act-nact']));
    $a_libact  = remove_junk($db->escape($_POST['act-lib']));
    $a_fechreg = remove_junk($db->escape($_POST['act-fechreg']));
    $a_anreg   = date('Y', strtotime($a_fechreg));
    $a_ofi     = remove_junk($db->escape($_POST['act-ofi']));
    $a_mun     = remove_junk($db->escape($_POST['act-mun']));
    $p_det     = remove_junk($db->escape($_POST['act-det']));
    $a_ori     = remove_junk($db->escape($_POST['act-ori']));
    $a_acto     = remove_junk($db->escape($_POST['act-acto']));

    if($a_ori === '4'){
      $a_acto_sign = '20'; //Actualizar a 33
    }
    else{
      if($area === '6' || $area === '25' || $area === '33'){
        $a_acto_sign = '25'; //Actualizar a 33
      }
      else{
        $a_acto_sign = '20';
      }
    }

    $all_uscap = find_allactivecapt('users');
    $id_user = $all_uscap[0]['id'];
    $dateassign    = make_date();

    // $query           = "UPDATE act_process SET";
    // $query          .=" us_assign ='{$us_assign}',prio_act='{$a_prio}',assign_mov='{$dateassign}',us_assign_mov='{$useradd}'";
    // $query          .=" WHERE (id ='{$act_sol['id']}' and solu_act IN (1,2,3,6,7) and active = '1');";

      $date    = make_date();
      $query  = "INSERT INTO act_process (";
      $query .=" tip_acto,tip_det_act,tip_act,nom_reg,apepat_reg,apemat_reg,fechnac_reg,no_act,lib_act,fechreg_act,anreg_act,ofi_act,mun_act,rep_act,us_add,us_mod,first_mov,urank,us_are,tip_enc,prio_act,us_enc,are_assign, us_assign, assign_mov, us_assign_mov";
      $query .=") VALUES (";
      $query .=" '{$a_acto}','2','1','{$a_nom}', '{$a_appat}', '{$a_apmat}', '{$a_fechnac}','{$a_nact}','{$a_libact}','{$a_fechreg}','{$a_anreg}','{$a_ofi}','{$a_mun}','{$p_det}','{$useradd}','0','{$date}','{$urank}','{$area}','{$a_ori}','1','{$encus}','{$a_acto_sign}', '{$id_user}', '{$dateassign}', '{$useradd}'";
      $query .=")";  
     if($db->query($query)){
       $berry2 = log_solcapnac('Nacimiento',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
       $session->msg('s',"Solicitud Agregado Correctamente");
       redirect('add_solitip.php', false);

     } else {
       $session->msg('d',' Lo siento, registro falló.');
       redirect('add_solitip.php', false);
     }
   } else{
    $session->msg("d", $errors);
     redirect('add_solitip.php',false);
   } }
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg); ?>
</div></div></div>

<form method="post" action="add_soli(N-Cap)" class="clearfix">
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-list"></span><span>Solicitud para Captura de Acta de Nacimiento</span></strong>
    </div>
    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label for="act-ori" class="control-label">Seleccionar Origen:</label>
        <select class="form-control" id="data-01" name="act-ori" autocomplete="off" required>
        <option value="">Origen</option>
        <?php  foreach ($all_oact as $oact): ?>
        <option value="<?php echo (int)$oact['id'] ?>">
        <?php echo $oact['name_tip'] ?></option>
        <?php endforeach; ?>
        </select>
      </td>
      <td class="text-center" style="width: 20%;">
        <label for="act-acto" class="control-label">Seleccionar Acto:</label>
        <select class="form-control" id="data-02" name="act-acto" autocomplete="off" required>
        <option value="">Seleccionar Acto</option>
        <?php  foreach ($facto as $acto): ?>
        <option value="<?php echo (int)$acto['id'] ?>">
        <?php echo $acto['tip_toname'] ?></option>
        <?php endforeach; ?>
        </select>
      </td>
    </table>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="act-nom" class="control-label">Nombre del Registrado:</u></label>
          <input onKeyUp="this.value = this.value.toUpperCase();" id="data-03" type="text" class="form-control" name="act-nom" id="act-nom"  placeholder="Nombre" maxlength="40" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="act-appat" class="control-label">Apellido Paterno:</label>
          <input onKeyUp="this.value = this.value.toUpperCase();" id="data-04" type="text" class="form-control" name="act-appat" id="act-appat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="act-apmat" class="control-label">Apellido Materno: (En Caso de no Tener poner "0")</label>
          <input onKeyUp="this.value = this.value.toUpperCase();" id="data-05" type="text" class="form-control" name="act-apmat" placeholder="Apellido Materno" maxlength="40" autocomplete="off" required>
        </td>
      </tr>
    </table>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="act-fnac" class="control-label">Fecha de Nacimiento:</label>
          <input onkeyup="validar()" type="date" class="form-control" id="data-06" name="act-fnac" placeholder="Fecha de Nacimiento"  min="1800-01-01" max="2050-01-01" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="act-nact" class="control-label">No Acta:</label>
          <input type="text" class="form-control form-number" id="data-07" name="act-nact" placeholder="No Acta" minlength="1" maxlength="5" autocomplete="off" required>
          </td>
          <td class="text-center" style="width: 10%;">
          <label for="act-lib" class="control-label">Libro:</label>
          <input type="text" class="form-control form-number-1" id="data-08" name="act-lib" placeholder="Libro"  minlength="1" maxlength="5" autocomplete="off" required>
        </td>
      </tr>
    </table>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="act-fechreg" class="control-label">Fecha de Registro:</label>
          <input type="date" class="form-control" id="data-09" name="act-fechreg" placeholder="Fecha de Registro" min="1800-01-01" max="2050-01-01" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="act-ofi" class="control-label">Oficialía:</label>
          <input type="text" class="form-control form-number-2" id="data-10" name="act-ofi" placeholder="Numero de Oficialía"  minlength="1" maxlength="2" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="act-ofi" class="control-label">Municipio de Registro:</label>
          <select type="number" class="form-control" id="data-11" name="act-mun" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
        <option value="">Seleccionar Municipio</option>
        <?php  foreach ($all_munact as $munact): ?>
        <option value="<?php echo (int)$munact['id'] ?>">
        <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
        <?php endforeach; ?>
        </select>
        </td>
      </tr>
    </table>
    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Detalle de Solicitud.</th>
      </tr>
      <tr>
        <td>
          <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" name="act-det" id="data-12" placeholder="Escriba su Solicitud." rows="3" cols="130" maxlength="300" autocomplete="off" autocomplete="off" required></textarea>
          <p id="message"></p>
        </td>
      </tr>
    </table>
    <Table>
      <tr>
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
          <button class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar</button>
        </td>
        <td class="text-center" style="width: 5%;">
          <button onclick="Validator_NCap()" type="submit" name="add_soli(N-Cap)" id="waside" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-s glyphicon-floppy-disk"></span> Guardar</button>
      </tr>
    </Table>
  </div></div></div>
</form>

<div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
    <h3 class="modal-title" id="ModalbuttonLabel">
    <strong><span class="glyphicon glyphicon-alert"></span>  <span>Espere un Momento</span></strong>
    </h3>
  </div>
  <div class="modal-body">
  <div align="center"><h1>Solicitud Enviada</h1></div>
  <div align="center"><h4>Si tarda en generar su solicitud favor de contactar con el Administrador.</h4></div>
  <div align="center"><p><img src="libs\images\loader\preloader.gif" width="100" height="100" alt="Charge"></p></div>
  </div>
  <div class="modal-footer">
  </div>
</div></div></div></div>

<?php include_once('layouts/footer.php'); ?>





