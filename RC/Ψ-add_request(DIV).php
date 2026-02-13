<?php
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<?php
  if(isset($_POST['Ψ-add_request(DIV)'])){
  $req_fields = array('act-nom','act-appat','act-apmat','act-nom2','act-appat2','act-apmat2','act-nact','act-lib','act-fechreg','act-ofi','act-mun','act-ori' );
   validate_fields($req_fields);
  
  if(empty($errors)){
    $d_assi     = encri_d_form("13");
     $a_nom     = encri_d_form(remove_junk($db->escape($_POST['act-nom'])));
     $a_appat   = encri_d_form(remove_junk($db->escape($_POST['act-appat'])));
     $a_apmat   = encri_d_form(remove_junk($db->escape($_POST['act-apmat'])));
     $a_nom2    = encri_d_form(remove_junk($db->escape($_POST['act-nom2'])));
     $a_appat2  = encri_d_form(remove_junk($db->escape($_POST['act-appat2'])));
     $a_apmat2  = encri_d_form(remove_junk($db->escape($_POST['act-apmat2'])));
     $a_nact    = remove_junk($db->escape($_POST['act-nact']));
     $a_libact  = remove_junk($db->escape($_POST['act-lib']));
     $a_fechreg = remove_junk($db->escape($_POST['act-fechreg']));
     $a_anreg   = date('Y', strtotime($a_fechreg));
     $a_ofi     = remove_junk($db->escape($_POST['act-ofi']));
     $a_mun     = remove_junk($db->escape($_POST['act-mun']));
     $p_det     = NULL;
     $a_ori     = remove_junk($db->escape($_POST['act-ori']));
     $dcad01    = encri_d_form(remove_junk($db->escape($_POST['data-cad01'])));
     $dcad02    = encri_d_form(remove_junk($db->escape($_POST['data-cad02'])));

     $turn         = auto_turn_Ψ('1');
     $trn          = $turn['data_turn'];
     $data_23      = ($trn+1);//Turno
     $Month        = date('m');
     $Year        = date('Y');
     $data_id_int  = encri_d_form("DUP/".$data_23."/".$Month."/".$Year); //Numero de Oficio Automatico

     $date    = make_date();
     $query  = "INSERT INTO p_usupport (";
     $query .=" tip_act,nom_reg,apepat_reg,apemat_reg,nom_reg2,apepat_reg2,apemat_reg2,fechnac_reg,no_act,lib_act,fechreg_act,anreg_act,ofi_act,mun_act,curp_act,rep_act,us_add,us_mod,first_mov,urank,us_are,tip_enc,prio_act,us_enc,cad_01,cad_02,data_id_int,data_turn,dep_assign";
     $query .=") VALUES (";
     $query .=" '4','{$a_nom}','{$a_appat}','{$a_apmat}','{$a_nom2}', '{$a_appat2}','{$a_apmat2}','2030-01-01','{$a_nact}','{$a_libact}','{$a_fechreg}','{$a_anreg}','{$a_ofi}','{$a_mun}','0','{$p_det}','{$useradd}','0','{$date}','{$urank}','{$area}','{$a_ori}','3','{$encus}','{$dcad01}','{$dcad02}','{$data_id_int}','{$data_23}','{$d_assi}'";
     $query .=")";  
     if($db->query($query)){
       //$berry2 = log_sol('Matrimonio',$a_nom,$a_appat,$a_apmat,'2030-01-01',$a_fechreg,$date,$useradd);
       $session->msg('s',"Solicitud Agregado");
       redirect('Ψ-request_au', false);
     } else {
       $session->msg('d',' Lo siento, registro falló.');
       redirect('Ψ-request_au', false);
     }

   } else{
    $session->msg("d", $errors);
     redirect('Ψ-request_au',false);
   }
 }
?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg); ?>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral">
    <strong><span class="glyphicon-panel glyphicon-list"></span><span>Agregar Solicitud de Divorcio</span></strong>
  </div>


  <form method="post" action="Ψ-add_request(DIV)" class="clearfix">
    <table class="table">
      <tr><th style="width: 2%;" class="text-center">Solicitud de detalles Actas de Divorcio.</th></tr>
    </table>

    <table class="table" style="border-collapse: collapse; width: 30%; display:block;">
      <td class="text-center" style="width: 20%;">
        <label for="act-ori" class="control-label">Seleccionar Origen:</label>
        <select class="form-control" name="act-ori" required>
        <option value="">Origen</option>
        <?php  foreach ($all_oact as $oact): ?>
        <option value="<?php echo (int)$oact['id'] ?>">
        <?php echo $oact['name_tip'] ?></option>
        <?php endforeach; ?>
        </select>
      </td>
    </table>

    <table class="table">
    <tr>
      <td class="text-center" style="width: 10%;">
      <label for="act-nom" class="control-label">Nombre de Cónyuge 1:</label>
            <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-nom" placeholder="Nombre Cónyuge 1" maxlength="40" autocomplete="off" required>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="act-appat" class="control-label">Apellido Paterno: (Poner '0' si no cuenta con Apellido)</label>
            <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-appat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" required>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="act-apmat" class="control-label">Apellido Materno: (Poner '0' si no cuenta con Apellido)</label>
            <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-apmat" placeholder="Apellido Materno" maxlength="40" autocomplete="off" required>
      </td>
    </tr>
    </table>

    <table class="table">
    <tr>
      <td class="text-center" style="width: 10%;">
      <label for="act-nom" class="control-label">Nombre de Cónyuge 2:</label>
            <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-nom2" placeholder="Nombre Cónyuge 2" maxlength="40" autocomplete="off" required>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="act-appat" class="control-label">Apellido Paterno: (Poner '0' si no cuenta con Apellido)</label>
            <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-appat2" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" required>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="act-apmat" class="control-label">Apellido Materno: (Poner '0' si no cuenta con Apellido)</label>
            <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-apmat2" placeholder="Apellido Materno" maxlength="40" autocomplete="off" required>
      </td>
    </tr>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 5%;">
          <label for="act-nact" class="control-label">No Acta:</label>
          <input type="text" class="form-control form-number" name="act-nact" placeholder="No Acta" maxlength="5" autocomplete="off" required>
        </td>

        <td class="text-center" style="width: 5%;">
        <label for="act-lib" class="control-label">Libro: </label>
        <input type="text" class="form-control form-number-1" name="act-lib" placeholder="Libro" maxlength="3" autocomplete="off" required>
        </td>

        <td class="text-center" style="width: 5%;">
        <label for="act-fechreg" class="control-label">Fecha de Registro:</label>
        <input type="date" class="form-control form-number-2" name="act-fechreg" placeholder="Fecha de Registro" min="1800-01-01" max="2050-01-01" autocomplete="off" required>
        </td>
      </tr>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 5%;"></td>
        <td class="text-center" style="width: 5%;">
          <label for="act-ofi" class="control-label">Oficialía:</label>
          <input type="text" class="form-control form-number-3" name="act-ofi" placeholder="Numero de Oficialía" maxlength="2" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="act-ofi" class="control-label">Municipio de Registro:</label>
          <select type="number" class="form-control" name="act-mun" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
          <option value="">Seleccionar Municipio</option>
          <?php  foreach ($all_munact as $munact): ?>
          <option value="<?php echo (int)$munact['id'] ?>">
          <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
          <?php endforeach; ?>
          </select>
        </td>
        <td class="text-center" style="width: 5%;"></td>
      </tr>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 2%;">
        <label for="act-ofi" class="control-label">Cadena 1:</label>
        <input type="text" class="form-control form-number-4" name="data-cad01" placeholder="Cadena 1" maxlength="20" autocomplete="off" required>
        </td>

        <td class="text-center" style="width: 2%;">
        <label for="act-ofi" class="control-label">Cadena 2</label>
        <input type="text" class="form-control form-number-5" name="data-cad02" placeholder="Cadena 2" maxlength="20" autocomplete="off" required>
        </td>
      </tr>
    </table>

    <Table>
      <tr>
        <td class="text-center" style="width: 40%;">
        </td>
        <td class="text-center" style="width: 5%;">
          <button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
        </td>
        <td class="text-center" style="width: 5%;">
            <button type="submit" name="Ψ-add_request(DIV)" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
        </td>
      </tr>
    </Table>
  </form>

</div></div></div>
<?php include_once('layouts/footer.php'); ?>
