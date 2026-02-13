<?php
  $page_title = 'Editar Contacto';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $area  = remove_junk(ucfirst($user['user_dept']));
?>


<?php 
  // Acceso
    if ($area === '1')  //Sistemas
    {
    echo'';
    }
    elseif ($area <> '1')
    {
      $session->msg('d','No cuenta con el permiso para esta pagina.');
      redirect('home',false);
    }
?>

<?php
  $contact = find_by_id('places',(int)$_GET['id']);
  $RC = $_GET['RC'];
  $all_munact = find_allactive('municipality');
  $all_user = find_allOrdus('users');
  if(!$contact){
  $session->msg("d","No se encuentra el Contacto.");
  redirect('inf_place');
  }
?>

<?php
  if(isset($_POST['0-edit_place'])){
  $req_fields = array('contact-tel');
  validate_fields($req_fields);
  if(empty($errors)){
  $c_tel        = remove_junk($db->escape($_POST['contact-tel']));
  $c_ccel       = remove_junk($db->escape($_POST['contact-concel']));
  $p_cel        = remove_junk($db->escape($_POST['contact-cel']));
  $c_ccel2      = remove_junk($db->escape($_POST['contact-concel2']));
  $p_cel2       = remove_junk($db->escape($_POST['contact-cel2']));
  $p_mail       = remove_junk($db->escape($_POST['mail-ofi']));
  $p_mailtitu   = remove_junk($db->escape($_POST['mail-titular']));
  $p_ubi        = remove_junk($db->escape($_POST['contact-ubi']));
  $p_resp       = remove_junk($db->escape($_POST['ubi-asig']));
  $pla_of_ub    = remove_junk($db->escape($_POST['pla_of_ub']));
  $pla_mod_ub   = remove_junk($db->escape($_POST['pla_mod_ub']));
  $activo       = remove_junk($db->escape($_POST['activo']));
  $ubiname      = remove_junk($db->escape($_POST['ubi-name']));
  $ubicontact   = remove_junk($db->escape($_POST['ubi-contact']));
  $munubi       = remove_junk($db->escape($_POST['mun-ubi']));
  $ofiubi       = remove_junk($db->escape($_POST['ofi-ubi']));

  $query   = "UPDATE places SET";
  $query  .=" place='{$ubiname}',pla_mun_id='{$munubi}',pla_ofi='{$ofiubi}',pla_tel_conta='{$ubicontact}',pla_resp ='{$p_resp}',pla_tel ='{$c_tel}',pla_cel_conta ='{$c_ccel}',pla_cel ='{$p_cel}',pla_cel_conta_2 ='{$c_ccel2}',pla_cel_2 ='{$p_cel2}',pla_mail ='{$p_mail}',pla_mail ='{$p_mail}',pla_mailofi='{$p_mailtitu}',pla_dir='{$p_ubi}',pla_ofi_ubi='{$pla_of_ub}',pla_mod_ubi='{$pla_mod_ub}',active='{$activo}'";
  $query  .=" WHERE id ='{$contact['id']}'";
  $result = $db->query($query);
  if($result && $db->affected_rows() === 1){
  $session->msg('s',"Contacto ha sido actualizado. ");
  redirect('0-edit_place?id='.$contact['id'].'&RC='.$RC, false);
  } else {
  $session->msg('d',' Lo siento, la Edicion falló.');
  redirect('0-edit_place?id='.$contact['id'].'&RC='.$RC, false);
  }
  } 
  else{
  $session->msg("d", $errors);
  redirect('0-edit_place?id='.$contact['id'].'&RC='.$RC, false);
  }
  }
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-globe"></span><span>Editar Ubicacion</span>
        </strong>
          <div class="pull-right">
            <a href="0-control_place?RC=<?php echo $RC; ?>" class="btn btn-danger btn-xs"  title="Regresar" data-toggle="tooltip"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          </div>
      </div>
      <form method="post" action="0-edit_place?id=<?php echo (int)$contact['id'] ?>&RC=<?php echo $RC ?>">
        <table style="width: 100%;">
          <td class="text-center" style="width: 20%;">
            <h2> <?php echo remove_junk($contact['place']);?></h2>
          </td>
        </table>

        <table class="table">
          <td class="text-center" style="width: 20%;">
            <label for="Contacto">Ubicacion:</label>
            <input type="text" class="form-control" name="ubi-name" placeholder="Sin Nombre" value="<?php echo remove_junk($contact['place']);?>">
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="mun-ubi" class="control-label">Municipio de Lugar:</label>
            <select type="number" class="form-control" name="mun-ubi" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
            <option value="">Seleccionar Municipio</option>
            <?php  foreach ($all_munact as $munact): ?>
            <option value="<?php echo (int)$munact['id'] ?>"  <?php if($contact['pla_mun_id'] === $munact['id']): echo "selected"; endif; ?>>
            <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
            <?php endforeach; ?>
            </select>
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="ofi-ubi">Numero de Oficialia:</label>
            <input type="text" class="form-control form-number" name="ofi-ubi" placeholder="Sin Numero" value="<?php echo remove_junk($contact['pla_ofi']);?>">
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="Mark">Responsable de Ubicacion:</label>
            <select class="text-center form-control" name="ubi-asig" required>
            <div class="row">
            <span class="col-md-6">
            <i class="glyphicon glyphicon-th-large"></i>
            </span>
            <option value="">Asignado:</option>
            <?php  foreach ($all_user as $use): 
            $con_us = consult_user($use['id']);
            $pla_cons   = consult_place($con_us['pla_us']);?>
            <option value="<?php echo (int)$use['id']; ?>" <?php if($contact['pla_resp'] === $use['id']): echo "selected"; endif; ?>>
            <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']); ?> - (<?php echo $con_us['usenc']; ?>)</option>
            <?php endforeach; ?>
            </select>
          </td>
        </table>

        <table class="table">
          <td class="text-center" style="width: 20%;">
            <label for="Contacto">Contacto:</label>
            <input type="text" class="form-control" name="ubi-contact" placeholder="Sin Contacto" value="<?php echo remove_junk($contact['pla_tel_conta']);?>">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="Tel Ofi">Numero de Oficialia:</label>
            <input type="text" class="form-control" id="phonetel" name="contact-tel" placeholder="Sin Telefono" value="<?php echo remove_junk($contact['pla_tel']);?>">
          </td>
        </table>
        <table class="table">
          <td class="text-center" style="width: 90%;">
            <label for="Contacto">Ubicacion:</label>
            <textarea cols="130" maxlength="300" autocomplete="off" name="contact-ubi" placeholder="Sin Ubicacion"><?php echo remove_junk($contact['pla_dir']);?></textarea>
          </td>
        </table>
        <table class="table">
          <td class="text-center" style="width: 20%;">
            <label for="Contacto">Contacto Auxiliar:</label>
            <input type="text" class="form-control" name="contact-concel" placeholder="Sin Contacto" value="<?php echo remove_junk($contact['pla_cel_conta']);?>">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="No. Celular">Numero Celular de Auxiliar:</label>
            <input  type="text" class="form-control" id="phonecel-1" name="contact-cel" placeholder="Sin Celular" value="<?php echo remove_junk($contact['pla_cel']);?>">
          </td>
        </table>
        <table class="table">
          <td class="text-center" style="width: 20%;">
            <label for="Contacto">Contacto Titular:</label>
            <input type="text" class="form-control" name="contact-concel2" placeholder="Sin Contacto" value="<?php echo remove_junk($contact['pla_cel_conta_2']);?>">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="No. Celular">Numero Celular de Titular:</label>
            <input  type="text" class="form-control" id="phonecel-2" name="contact-cel2" placeholder="Sin Celular" value="<?php echo remove_junk($contact['pla_cel_2']);?>">
          </td>
        </table>
        <table class="table">
          <td class="text-center" style="width: 20%;">
            <label for="Correo">Correo Oficialia:</label>
            <input  type="text" class="form-control" name="mail-ofi" placeholder="Sin Correo" value="<?php echo remove_junk($contact['pla_mail']);?>">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="Correo">Correo Titular:</label>
            <input  type="text" class="form-control" name="mail-titular" placeholder="Sin Correo" value="<?php echo remove_junk($contact['pla_mailofi']);?>">
          </td>
        </table>
        <table class="table">
          <tr>
            <td class="text-center" style="width: 5%;"></td>
            <td class="text-center" style="width: 20%;">
            <?php if($contact['pla_ofi_ubi'] === '0'):?>
            <label for="pla_of_ub" class="control-label">Es Oficialia?:</u></label>
            <br>
            <input type="radio" name="pla_of_ub" value="1">Si
            <br>
            <input type="radio" name="pla_of_ub" value="0" checked>No
            <?php endif;?>
            <?php if($contact['pla_ofi_ubi'] === '1'):?>
            <label for="pla_of_ub" class="control-label">Es Oficialia?:</u></label>
            <br>
            <input type="radio" name="pla_of_ub" value="1" checked>Si
            <br>
            <input type="radio" name="pla_of_ub" value="0">No
            <?php endif;?>
            </td>
            <td class="text-center" style="width: 20%;">
              <?php if($contact['pla_mod_ubi'] === '0'):?>
              <label for="pla_mod_ub" class="control-label">Es Modulo?:</u></label>
              <br>
              <input type="radio" name="pla_mod_ub" value="1">Si
              <br>
              <input type="radio" name="pla_mod_ub" value="0" checked>No
              <?php endif;?>
              <?php if($contact['pla_mod_ubi'] === '1'):?>
              <label for="pla_mod_ub" class="control-label">Es Modulo?:</u></label>
              <br>
              <input type="radio" name="pla_mod_ub" value="1" checked>Si
              <br>
              <input type="radio" name="pla_mod_ub" value="0">No
              <?php endif;?>
            </td>
            <td class="text-center" style="width: 20%;">
              <?php if($contact['active'] === '0'):?>
              <label for="activo" class="control-label">Activo:</u></label>
              <br>
              <input type="radio" name="activo" value="1">Si
              <br>
              <input type="radio" name="activo" value="0" checked>No
              <?php endif;?>
              <?php if($contact['active'] === '1'):?>
              <label for="activo" class="control-label">Activo:</u></label>
              <br>
              <input type="radio" name="activo" value="1" checked>Si
              <br>
              <input type="radio" name="activo" value="0">No
              <?php endif;?>
            </td>
            <td class="text-center" style="width: 5%;"></td>
            </td>
          </tr>
        </table>
        <table class="table">
          <td>
            <div id="botton-right">
            <a href="0-control_place?RC=<?php echo $RC; ?>" class="btn btn-danger btn-xs"  title="Regresar" data-toggle="tooltip"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <button type="submit" name="0-edit_place" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-share-alt"></span>Actualizar</button>
            </div>
          </td>
        </table>
      </form>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
