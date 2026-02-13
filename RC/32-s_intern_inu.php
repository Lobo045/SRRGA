<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Agregar Datos';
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
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $all_user_32  = find_user_for_report_inhuma('users');
  $tip_select = '4';
  $pro_select = '1';

  $results = join_32_table_view('32_pro_ord_inu',$id_decry);
?>

<?php
  if(isset($_POST['32-s_intern_inu'])){
  $req_fields = array('data-33','data-35');
   validate_fields($req_fields);
  $validate_data  = find_by_id_sub('32_pro_ord_inu_2',$results['id']); $data_v = $validate_data['id'];
  if (empty($data_v)){}
  else{$session->msg('d',' Ya se encuentra ingresado.'); redirect('32-control_intern_inu', false);}
  if(empty($errors)){
    $data_1     = NULL;//Folio Orden inhumación X
    $data_2     = remove_junk($results['pro_cert']);//No. Certificacion
    $data_3     = NULL; //remove_junk($db->escape($_POST['data-3']));//Costo o precio
    $data_4     = NULL; //remove_junk($db->escape($_POST['data-4']));//Nombre de Suscrito
    $data_5     = NULL; //remove_junk($db->escape($_POST['data-5']));//APP Sus
    $data_6     = NULL; //remove_junk($db->escape($_POST['data-6']));//APM Sus
    $data_check = '0';
    $data_7     = remove_junk($results['pro_nom_dif']); //remove_junk($db->escape($_POST['data-7'])); //Nombre Difunto
    $data_8     = remove_junk($results['pro_apepat_dif']); //remove_junk($db->escape($_POST['data-8']));//APP Dif
    $data_9     = remove_junk($results['pro_apemat_dif']); //remove_junk($db->escape($_POST['data-9']));//APM Dif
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
    $turn       = auto_turn();
    $trn        = $turn['pro_turn'];
    $sec        = 'D';
    $data_22    = ($trn+1);//Turno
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

    $data_fetch  = remove_junk($results['first_mov']);
    $userintern  = remove_junk($results['us_add']);

    $date     = make_date();
    $query  = "INSERT INTO 32_pro_ord_inu_2 (";
    $query .=" pro_type_procedure,pro_death,pro_cert,pro_price,pro_nom,pro_apepat,pro_apemat,pro_nom_dif,pro_apepat_dif,pro_apemat_dif,pro_parent_fam,pro_mortuary,pro_tip_mortuary,pro_name_pantheon,pro_mun,us_add,us_are,pro_solu,active,fetch_delivery,pro_turn,pro_section,check_delivery,data_check_1,id_sub,pro_foja,pro_nacta,pro_sex,pro_ec,pro_code,pro_us_attend,first_mov,us_asign,pro_fol_int,pro_algo ";
    $query .=") VALUES (";
    $query .="'{$data_25}','{$tip_select}','{$data_2}','{$data_3}','{$data_4}','{$data_5}','{$data_6}','{$data_7}','{$data_8}','{$data_9}','{$data_15}','{$data_16}','{$data_17}','{$data_18}','{$data_19}','{$userintern}','32','1','1','{$data_21}','{$data_22}','{$data_23}','{$data_24_in}','{$data_check}','{$sub_id}','{$data_30}','{$data_31}','{$data_32}','{$data_33}','{$data_34}','{$data_35}','{$data_fetch}','{$useradd}','{$data_36}','{$data_37}'";
    $query .=")";  
    if($db->query($query)){$session->msg('s',"Datos de orden agregado"); redirect('32-control_intern_inu', false);} 
    else{$session->msg('d',' Lo siento, falló el registro.'); redirect('32-control_intern_inu', false);}
    } else{$session->msg("d", $errors); redirect('32-control_intern_inu',false);}
 }
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
  <div class="row"><div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div></div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-headingop clearfix"><strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Agregar Datos</span></strong></div>
  <form method="post" action="32-s_intern_inu?data=<?php echo $data_id;?>" class="clearfix">
    <?php if($tip_select === '4'): ?>
      <table class="table"><?php//Titulo de Difunto"?><tr><th class="text-center" style="width: 2%;">Datos para agregar</th></tr></table>
    <?php endif; ?>

    <?php if($tip_select === '4'): ?>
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

    <?php if($tip_select === '4'): ?>

      <?php if($vista === 'NO'): ?>
      <table class="table"><tr>
        <td class="text-center" style="width: 10%;">
        <label for="data-36" class="control-label">No. Certificado:</label>
        <input type="text" class="form-control form-number" name="data-36" placeholder="No. Certificado:" maxlength="40" autocomplete="on" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-30" class="control-label">Foja:</label>
        <input type="text" class="form-control form-number-1" name="data-30" placeholder="Foja" maxlength="40" autocomplete="on" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-31" class="control-label">No. Acta:</label>
        <input type="text" class="form-control form-number-2" name="data-31" placeholder="No. Acta" maxlength="40" autocomplete="on" required>
        </td>

        <td class="text-center" style="width: 10%;">
        <label for="data-32" class="control-label">Sexo:</label>
        <select type="number" class="form-control" name="data-32" placeholder="Sexo" autocomplete="on" required>
        <option value="">Seleccionar</option>
        <option value="1">Hombre</option>
        <option value="2">Mujer</option>
        </select>
        </td>
        </tr>
      </table>
  <?php endif; ?>

  <?php if($vista === 'NO'): ?>
    <table class="table"><tr>
    <td class="text-center" style="width: 10%;"></td>
   
        <td class="text-center" style="width: 10%;">
        <label for="data-34" class="control-label">CODE o Traslado:</label>
        <input type="text" class="form-control" name="data-34" placeholder="CODE o Traslado" maxlength="30" autocomplete="on" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-37" class="control-label">Exento:</label>
        <input type="text" class="form-control" name="data-37" placeholder="Exento" maxlength="30" autocomplete="on" required>
        </td>
        <td class="text-center" style="width: 10%;"></td>
      </tr>
    </table>
    <?php endif; ?>
  <?php endif; ?>

      <table>
        <td class="text-center" style="width: 40%;">
          <label for="data-33" class="control-label">Estado Civil:</label>
          <select type="number" class="form-control" name="data-33" placeholder="Estado Civil" autocomplete="on" required>
          <option value="">Seleccionar</option>
          <option value="1">Soltero/a</option>
          <option value="2">Casado/a</option>
          <option value="3">Divorciado/a</option>
          <option value="4">Separado/a</option>
          <option value="5">Viudo/a</option>
          <option value="6">Concubinato</option>
          <option value="7">Unión Libre</option>
          </select>
        </td>
        <td class="text-center" style="width: 05%;"></td>
        <td class="text-center" style="width: 40%;">
          <label class="control-label">Usuario Asignado:</label>
          <select class="form-control" name="data-35" required>
          <option value="">Seleccionar usuario activo en el depto</option>
          <?php  foreach ($all_user_32 as $capt): ?>
          <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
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
            <button type="submit" name="32-s_intern_inu" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-saved"></span>Guardar</button>
          </td>
        </tr>
      </Table>
  </form>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
