<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Editar Datos';
  require_once('includes/load.php');
  page_require_level(9);
  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);


  $user = current_user();
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $all_tact = find_allactive('tip_act');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $all_contry = find_all_A_O('country','country_name','ASC');
  $all_state = find_all_A_O('state','state_name','ASC');
  $all_rela= find_allactive('32_pro_relationship');
  $usermod = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $all_user_32  = find_user_for_report_inhuma('users');
  $tip_select = '4';
  $pro_select = '1';

  $results = find_by_id('32_pro_ord_inu_2',$id_decry);
?>

<?php
  if(isset($_POST['32-edit_intern_inu'])){
  $req_fields = array('data-30','data-31','data-32');
   validate_fields($req_fields);
  
  if(empty($errors)){
    $data_1     = NULL;//Folio Orden inhumación X
    $data_2     = remove_junk($db->escape($_POST['data-36'])); //No. Certificacion
    $data_3     = NULL; //remove_junk($db->escape($_POST['data-3']));//Costo o precio
    $data_4     = NULL; //remove_junk($db->escape($_POST['data-4']));//Nombre de Suscrito
    $data_5     = NULL; //remove_junk($db->escape($_POST['data-5']));//APP Sus
    $data_6     = NULL; //remove_junk($db->escape($_POST['data-6']));//APM Sus
    $data_check = '0';

    if($results['pro_type_procedure'] === '1' || $results['pro_type_procedure'] === '2'){
    $data_7     = remove_junk($results['pro_nom_dif']); //remove_junk($db->escape($_POST['data-7'])); //Nombre Difunto
    $data_8     = remove_junk($results['pro_apepat_dif']); //remove_junk($db->escape($_POST['data-8']));//APP Dif
    $data_9     = remove_junk($results['pro_apemat_dif']); //remove_junk($db->escape($_POST['data-9']));//APM Dif
    }

    if($results['pro_type_procedure'] === '3'){
      $data_7   = remove_junk($db->escape($_POST['data-7'])); //remove_junk($db->escape($_POST['data-7'])); //Nombre Difunto
      $data_8   = remove_junk($db->escape($_POST['data-8'])); //remove_junk($db->escape($_POST['data-8']));//APP Dif
      $data_9   = remove_junk($db->escape($_POST['data-9'])); //remove_junk($db->escape($_POST['data-9']));//APM Dif
    }

    $data_10    = NULL; //remove_junk($db->escape($_POST['data-10']));//Nombre Familiar X
    $data_11    = NULL; //remove_junk($db->escape($_POST['data-11']));//APP Fam X
    $data_12    = NULL; //remove_junk($db->escape($_POST['data-12']));//APM Fam X
    $data_13    = NULL; //'0';// remove_junk($db->escape($_POST['data-13']));//Telefono Prueba
    $data_14    = NULL; //'0';// remove_junk($db->escape($_POST['data-14']));//Celular Prueba
    $data_15    = NULL; //remove_junk($db->escape($_POST['data-15']));//Parentesco
    $data_16    = NULL; //remove_junk($db->escape($_POST['data-16']));//Nombre Funeraria
    $data_17    = NULL; //remove_junk($db->escape($_POST['data-17']));//Lugar 0 y 1
    $data_18    = NULL; //remove_junk($db->escape($_POST['data-18']));//Nombre de Lugar
    $data_19    = NULL; //remove_junk($db->escape($_POST['data-19']));//Municipio
    $data_20    = NULL; //'0';//remove_junk($db->escape($_POST['data-20']));//Correo Prueba
    $data_22    = remove_junk($results['pro_turn']);//Turno
    $data_23    = 'D';//Seccion

    $data_21    = date('Y-m-d');//Fecha de entrega
    $data_24_in = '0';
    $data_25    = remove_junk($results['pro_type_procedure']);

    $sub_id      = remove_junk($results['id']);//Sub ID
    $data_30     = remove_junk($db->escape($_POST['data-30']));//Foja
    $data_31     = remove_junk($db->escape($_POST['data-31']));//No. Acta
    $data_32     = remove_junk($db->escape($_POST['data-32']));//Sexo
    $data_33     = remove_junk($db->escape($_POST['data-33']));//Estado Civil
    $data_34     = remove_junk($db->escape($_POST['data-34']));//Code
    $data_35     = remove_junk($db->escape($_POST['data-35']));//Usuario Asignado
    $data_36     = remove_junk($db->escape($_POST['data-36']));//Folio
    $data_37     = remove_junk($db->escape($_POST['data-37']));//?
    $data_MC     = remove_junk($results['mod_count']);
    $data_MCI    = ($data_MC + 1);
    $date        = make_date();

    $query  = "UPDATE 32_pro_ord_inu_2 SET ";
    $query .="pro_cert='{$data_2}',pro_nom_dif='{$data_7}',pro_apepat_dif='{$data_8}',pro_apemat_dif='{$data_9}',us_mod='{$usermod}',us_are='{$area}',pro_foja='{$data_30}',pro_nacta='{$data_31}',pro_sex='{$data_32}',pro_ec='{$data_33}',pro_code='{$data_34}',pro_us_attend='{$data_35}',last_mov='{$date}',mod_mov='{$date}',pro_solu='6',mod_count='{$data_MCI}',pro_fol_int='{$data_36}',pro_algo='{$data_37}' WHERE id ='{$id_decry}' AND active = '1'"; 
    if($db->query($query)){$session->msg('s',"Datos de orden agregado"); redirect('32-control_intern_inu', false);}
    else{$session->msg('d',' Lo siento, falló el registro.'); redirect('32-control_intern_inu', false);}
    } else{$session->msg("d", $errors); redirect('32-control_intern_inu',false);}
 }
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-headingop clearfix"><strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Agregar Datos</span></strong></div>
  <form method="post" action="32-edit_intern_inu?data=<?php echo $data_id;?>" class="clearfix">
    <?php if($tip_select === '4'): ?>
      <table class="table"><?php//Titulo de Difunto"?><tr><th class="text-center" style="width: 2%;">Datos para agregar</th></tr></table>
    <?php endif; ?>

  <?php if($tip_select === '4'): ?>
      <?php if($results['pro_type_procedure'] === '1' || $results['pro_type_procedure'] === '2'): ?>
      <table class="table">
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
      <?php endif; ?>

      <?php if($results['pro_type_procedure'] === '3'): ?>
      <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-7" class="control-label">Nombre:</label>
          <input type="text" class="form-control" name="data-7" placeholder="Nombre" maxlength="40" value="<?php echo remove_junk($results['pro_nom_dif']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-8" class="control-label">Apellido Paterno:</label>
          <input type="text" class="form-control" name="data-8" placeholder="Apellido M" maxlength="40" value="<?php echo remove_junk($results['pro_apepat_dif']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-9" class="control-label">Nombre:</label>
          <input type="text" class="form-control" name="data-9" placeholder="Apellido P" maxlength="40" value="<?php echo remove_junk($results['pro_apemat_dif']);?>" required>
        </td>
      </tr>
    </table>
    <?php endif; ?>
  <?php endif; ?>



    <?php if($tip_select === '4'): ?>
      <?php if($vista === 'NO'): ?>
      <table class="table"><tr>
        <td class="text-center" style="width: 10%;">
        <label for="data-36" class="control-label">No. Certificado:</label>
        <input type="text" class="form-control form-number" name="data-36" placeholder="No. Certificado" maxlength="10" autocomplete="on" value="<?php echo remove_junk($results['pro_cert']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-30" class="control-label">Foja:</label>
        <input type="text" class="form-control form-number-1" name="data-30" placeholder="Foja" maxlength="40" autocomplete="on" value="<?php echo remove_junk($results['pro_foja']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-31" class="control-label">No. Acta:</label>
        <input type="text" class="form-control form-number-2" name="data-31" placeholder="No. Acta" maxlength="40" autocomplete="on" value="<?php echo remove_junk($results['pro_nacta']);?>" required>
        </td>

        <td class="text-center" style="width: 10%;">
        <label for="data-32" class="control-label">Sexo:</label>
        <select type="number" class="form-control" name="data-32" placeholder="Sexo" autocomplete="on" required>
        <option <?php if($results['pro_sex'] === '') echo"selected"; ?> value="">Seleccionar</option>
        <option <?php if($results['pro_sex'] === '1') echo"selected"; ?> value="1">Hombre</option>
        <option <?php if($results['pro_sex'] === '2') echo"selected"; ?> value="2">Mujer</option>
        </select>
        </td>

        </tr>
      </table>
      <?php endif; ?>

      <?php if($vista === 'NO'): ?>
      <table class="table">
        <tr>
        <td class="text-center" style="width: 10%;">
        <label for="data-34" class="control-label">CODE o Traslado:</label>
        <input type="text" class="form-control" name="data-34" placeholder="CODE o Traslado" maxlength="30" autocomplete="on" value="<?php echo remove_junk($results['pro_code']);?>" required>
        </td>
          <td class="text-center" style="width: 10%;">
            <label for="data-37" class="control-label">Exento:</label>
            <input type="text" class="form-control" name="data-37" placeholder="Exento" maxlength="30" autocomplete="on" value="<?php echo remove_junk($results['pro_algo']);?>" required>
          </td>
      
        </tr>
      </table>
      <?php endif; ?>
    <?php endif; ?>

      <table>
        <td class="text-center" style="width: 30%;">
          <label for="data-33" class="control-label">Estado Civil:</label>
          <select type="number" class="form-control" name="data-33" placeholder="Estado Civil" autocomplete="on" required>
          <option <?php if($results['pro_ec'] === '') echo"selected"; ?> value="">Seleccionar</option>
          <option <?php if($results['pro_ec'] === '1') echo"selected"; ?> value="1">Soltero/a</option>
          <option <?php if($results['pro_ec'] === '2') echo"selected"; ?> value="2">Casado/a</option>
          <option <?php if($results['pro_ec'] === '3') echo"selected"; ?> value="3">Divorciado/a</option>
          <option <?php if($results['pro_ec'] === '4') echo"selected"; ?> value="4">Separado/a</option>
          <option <?php if($results['pro_ec'] === '5') echo"selected"; ?> value="5">Viudo/a</option>
          <option <?php if($results['pro_ec'] === '6') echo"selected"; ?> value="6">Concubinato</option>
          <option <?php if($results['pro_ec'] === '7') echo"selected"; ?> value="7">Unión Libre</option>
          </select>
        </td>
        <td class="text-center" style="width: 05%;"></td>
        <td class="text-center" style="width: 30%;">
          <label class="control-label">Usuario Asignado:</label>
          <select class="form-control" name="data-35" required>
          <option value="">Seleccionar usuario activo en el depto</option>
          <?php  foreach ($all_user_32 as $capt): ?>
          <option  value="<?php echo (int)$capt['id']; ?>" <?php if($results['pro_us_attend'] === $capt['id']): echo "Selected"; endif; ?> >
          <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
          <?php endforeach; ?>
          </select>
        </td>
      </table>

      <Table class="table">
        <tr>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          </td>
          <td class="text-center" style="width: 5%;">
            <button type="submit" name="32-edit_intern_inu" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-floppy-saved"></span>Editar</button>
          </td>
        </tr>
      </Table>
  </form>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
