<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registro de Solicitud';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_categories = find_all('categories');
  $all_place = find_all_place_active('places');
  $all_tact = find_allactive('tip_ent');
  $all_oact = find_allactive('tip_ent');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $all_user = find_user_contact('users');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<?php 
  //if ($uaenc === '3')
  //echo'';
  //elseif ($uaenc === '2')
  //redirect('add_solicitud+.php',false);
  //elseif ($uaenc === '1')
  //redirect('add_solicitud+.php',false);
  //elseif ($uaenc === '')
  //redirect('home.php',false);
?>

<?php
  if(isset($_POST['add_entport'])){
  $req_fields = array('us-contact','cel-use');
   validate_fields($req_fields);
  
  if(empty($errors)){
    $a_ofi      =  $data_ofi;
    $a_mun      =  $data_mun;
    $date       = make_date();
    $mounth     = date('m');
    $year       = date('Y');
    $con_us     = consult_user($db->escape($_POST['us-contact']));
    $data_carg   = remove_junk($con_us['user_carg']);
    $data_pla   = remove_junk($con_us['pla_us']);
    $pla_cons   = consult_place($data_pla);
    $pla_ofi    = remove_junk($pla_cons['pla_ofi']);
    $pla_mun    = remove_junk($pla_cons['pla_mun_id']);
    $ussoli     = remove_junk($db->escape($_POST['us-contact']));
    $uscel      = remove_junk($db->escape($_POST['cel-use']));
    $ustel      = remove_junk($db->escape($_POST['tel-use']));
    $usmail     = remove_junk($db->escape($_POST['mail-use']));
    $query      = "INSERT INTO rc_user_data (";
    $query    .=" ref_dat,first_mov,active,place,cont_cel,cont_tel,cont_mail,cont_ofi,cont_mun,ref_car";
    $query    .=") VALUES (";
    $query    .=" '{$ussoli}','{$date}','1','{$data_pla}','{$uscel}','{$ustel}','{$usmail}','{$pla_ofi}','{$pla_mun}','{$data_carg}'";
    $query    .=")";  
    if($db->query($query)){
    $update = rem_contact($ussoli);
    $session->msg('s',"Registro de Solicitud Agregado Correctamente");
    redirect('0-add_contact', false);
    } else {
    $session->msg('d',' Lo siento, Registro de Solicitud falló.');
    redirect('0-add_contact', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('0-add_contact',false);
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
          <strong><img class="img-tittle" src=".\libs\css\img\B\note.png"><span>Agregar Contacto Nuevo</span></strong>
        </div>

    <form method="post" action="0-add_contact" id="GeneForm" class="clearfix">
    <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
        <tr>
          <th class="text-center" style="width: 2%;">Registro de Contacto RC.</th>
        </tr>
      </table>

  <table class="table" style="border-collapse: collapse; width: 100%; display:block;">
  <tr>
  <td class="text-center" style="width: 10%;">
  <label for="Usuario">Usuario:</label>
  <select class="form-control" name="us-contact" required>
  <div class="row">
  <span class="col-md-6">
  <i class="glyphicon glyphicon-th-large"></i>
  </span>
  <option value="">Seleccionar usuario:</option>
  <?php  foreach ($all_user as $use): 
    $con_us = consult_user($use['id']);
    $pla_cons   = consult_place($con_us['pla_us']);?>
  <option value="<?php echo (int)$use['id']; ?>">
  <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']); ?> (<?php echo $con_us['usenc']; ?> - <?php echo $pla_cons['place'] ?>)</option>
  <?php endforeach; ?>
  </select>
  </td>

  <td class="text-center" style="width: 10%;">
  <label for="act-nom" class="control-label">Telefono opcional: (Con Lada)</label>
  <input type="text" class="form-control text-center" id="phonetel" name="tel-use" placeholder="(00) 00-00-00-00" maxlength="40">
  </td>

  <td class="text-center" style="width: 10%;">
  <label for="act-nom" class="control-label">Celular:</label>
  <input type="text" class="form-control text-center" id="phonecel-1" name="cel-use" placeholder="00-00-00-00-00" maxlength="40" required>
  </td>

  <td class="text-center" style="width: 10%;">
  <label for="act-nom" class="control-label">Correo:</label>
  <input type="text" class="form-control text-center" name="mail-use" placeholder="@nuevoleon.gob.mx" maxlength="60">
  </td>

        </tr>
      </table>

  <table class="table" style="border-collapse: collapse; width: 100%;">
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
  <button class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-share-alt glyphicon-flipped"></span>Regresar</button>
  </td>
  <td class="text-center" style="width: 5%;">
  <button class="btn btn-info" type="submit" name="add_entport"><span class="glyphicon-btn-xl glyphicon-plus-sign  glyphicon-flipped"></span>Aceptar</button>
  </td>
  </tr>
  </Table>
  </form>

</div>
</div>
</div>
         
<?php include_once('layouts/footer.php'); ?>
