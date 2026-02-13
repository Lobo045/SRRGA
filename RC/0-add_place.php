<?php
  $page_title = 'Agregar Ubicación';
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
?>

<?php
  if(isset($_POST['0-add_place'])){
  $req_fields = array('ubi-name');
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

  //$query   = "UPDATE places SET";
  //$query  .=" place='{$ubiname}',pla_mun_id='{$munubi}',pla_ofi='{$ofiubi}',pla_tel_conta='{$ubicontact}',pla_resp ='{$p_resp}',pla_tel ='{$c_tel}',pla_cel_conta ='{$c_ccel}',pla_cel ='{$p_cel}',pla_cel_conta_2 ='{$c_ccel2}',pla_cel_2 ='{$p_cel2}',pla_mail ='{$p_mail}',pla_mail ='{$p_mail}',pla_mailofi='{$p_mailtitu}',pla_dir='{$p_ubi}',pla_ofi_ubi='{$pla_of_ub}',pla_mod_ubi='{$pla_mod_ub}',active='{$activo}'";
  //$query  .=" WHERE id ='{$contact['id']}'";
  //$result = $db->query($query);
  //if($result && $db->affected_rows() === 1){


  $date    = make_date();
  $query  = "INSERT INTO places (";
  $query .=" place,pla_mun_id,pla_ofi,pla_tel_conta,pla_resp,pla_tel,pla_cel_conta,pla_cel,pla_cel_conta_2,pla_cel_2,pla_mail,pla_mailofi,pla_dir,pla_ofi_ubi,pla_mod_ubi,active,first_mov,last_mov";
  $query .=") VALUES (";
  $query .=" '{$ubiname}','{$munubi}','{$ofiubi}','{$ubicontact}','{$p_resp}','{$c_tel}','{$c_ccel}','{$p_cel}','{$c_ccel2}','{$p_cel2}','{$p_mail}','{$p_mailtitu}','{$p_ubi}','{$pla_of_ub}','{$pla_mod_ub}','{$activo}','{$date}','{$date}'";
  $query .=")";  
  if($db->query($query)){

  $session->msg('s',"Ubicacion Agregada. ");
  redirect('0-control_place', true);
  } else {
  $session->msg('d',' Lo siento, falló el ingreso.');
  redirect('0-add_place', false);
  }
  } 
  else{
  $session->msg("d", $errors);
  redirect('0-add_place', false);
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
          <span class="glyphicon-panel glyphicon-globe"></span><span>Agregar Ubicacion</span>
        </strong>
          <div class="pull-right">
            <a href="0-control_place" class="btn btn-danger btn-xs"  title="Regresar" data-toggle="tooltip"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <a class="btn btn-primary" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-exclamation-sign"></span>Información</a>
          </div>
      </div>
      <form method="post" action="0-add_place">
        <table style="width: 100%;">
          <td class="text-center" style="width: 20%;">
            <h2> <?php echo remove_junk($contact['place']);?></h2>
          </td>
        </table>

        <table class="table">
          <td class="text-center" style="width: 20%;">
            <label for="Contacto">Ubicacion:</label>
            <input type="text" class="form-control" name="ubi-name" placeholder="Nombre de Ubicacion" title="Nombre de ubicación que aparecera en los listados." data-toggle="tooltip" required>
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="mun-ubi" class="control-label">Municipio de Lugar:</label>
            <select type="number" class="form-control" name="mun-ubi" title="Municipio a la cual pertenece la ubicación." data-toggle="tooltip" max="200" autocomplete="off" required>
            <option value="">Seleccionar Municipio</option>
            <?php  foreach ($all_munact as $munact): ?>
            <option value="<?php echo (int)$munact['id'] ?>">
            <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
            <?php endforeach; ?>
            </select>
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="ofi-ubi">Numero de Oficialia:</label>
            <input type="text" class="form-control form-number" name="ofi-ubi" placeholder="Numero de Oficialía" title="Numero de oficialía a la cual pertenece del municipio (Monterrey y 0 se toma como Pabellon)." data-toggle="tooltip" value="<?php echo remove_junk($contact['pla_ofi']);?>">
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="Mark">Responsable de Ubicacion:</label>
            <select class="text-center form-control" name="ubi-asig" title="Usuario responsable de la ubicación." data-toggle="tooltip" required>
            <div class="row">
            <span class="col-md-6"><i class="glyphicon glyphicon-th-large"></i></span>
            <option value="">Asignado:</option>
            <?php  foreach ($all_user as $use): 
            $con_us = consult_user($use['id']);
            $pla_cons   = consult_place($con_us['pla_us']);?>
            <option value="<?php echo (int)$use['id']; ?>">
            <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']); ?> - (<?php echo $con_us['usenc']; ?>)</option>
            <?php endforeach; ?>
            </select>
          </td>
        </table>

        <table class="table">
          <td class="text-center" style="width: 20%;">
            <label for="Contacto">Contacto:</label>
            <input type="text" class="form-control" name="ubi-contact" placeholder="Nombre de contacto" title="Nombre del contacto que está en la ubicación." data-toggle="tooltip">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="Tel Ofi">Número de teléfono:</label>
            <input type="text" class="form-control" id="phonetel" name="contact-tel" placeholder="Telefono" title="telefono del contacto que está en la ubicación." data-toggle="tooltip">
          </td>
        </table>
        <table class="table">
          <td class="text-center" style="width: 90%;">
            <label for="Contacto">Ubicacion:</label>
            <textarea cols="130" maxlength="300" autocomplete="off" name="contact-ubi" placeholder="Ubicacion" title="Dirección, coordenadas o Link de Ubicación." data-toggle="tooltip"></textarea>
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
            <p class="form-view" title="Maque la opción sí o no es una oficialía la ubicación que se está agregando." data-toggle="tooltip">
              <label for="pla_of_ub" class="control-label">Es Oficialia?:</u></label>
              <br><input type="radio" name="pla_of_ub" value="1" required>Si &nbsp; &nbsp; &nbsp;<input type="radio" name="pla_of_ub" value="0">No
            </p>
            </td>
            <td class="text-center" style="width: 20%;">
            <p class="form-view" title="Maque la opción sí o no es un Modulo la ubicación que se está agregando." data-toggle="tooltip">
              <label for="pla_mod_ub" class="control-label">Es Modulo?:</u></label>
              <br><input type="radio" name="pla_mod_ub" value="1" required>Si&nbsp; &nbsp; &nbsp;<input type="radio" name="pla_mod_ub" value="0">No
            </p>
            </td>
            <td class="text-center" style="width: 20%;">
              <p class="form-view" title="Maque la opción sí o no se va a mostrar en los listados, en caso de no, estará oculto en las listas desplegables." data-toggle="tooltip">
              <label for="activo" class="control-label">Activo o Visible?:</u></label>
              <br><input type="radio" name="activo" value="1" required>Si&nbsp; &nbsp; &nbsp;<input type="radio" name="activo" value="0">No
              </p>
            </td>
            <td class="text-center" style="width: 5%;"></td>
            </td>
          </tr>
        </table>
        <table class="table">
          <td>
            <div id="botton-right">
            <a href="0-control_place" class="btn btn-danger btn-xs" title="Regresar" data-toggle="tooltip"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <button type="submit" name="0-add_place" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-share-alt"></span>Guardar</button>
            </div>
          </td>
        </table>
      </form>
    </div>
  </div>
</div>





<?PHP//div Modal ?>
  <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
    <div class="modal-header">
      <h3 class="modal-title" id="ModalbuttonLabel">
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span>Información</span></strong>
      </h3>
    </div>
    <div class="modal-body">
    <table class="table">
    <tr>
      <th class="text-center" style="width: 2%;">Lista de Ubicación.</th>
    </tr>
  </table>
  <Table class="table">
    <td class="text-center" style="width: 20%;">
      <p>Las ubicaciones ingresadas afectan a los módulos del sistema a Inventarios, Soportes, Almacén (Entrega de formatos) por lo que no se pueden eliminar, se debe tener cuidado en editarlos ya que afecta a los reportes generados posterior a las ediciones.</p>
    </td>
  </Table>

  <table class="table">
    <tr>
      <th class="text-center" style="width: 2%;">Datos que afectan.</th>
    </tr>
  </table>
  <Table class="table">
    <td class="text-center" style="width: 20%;">
      <p>Favor de ingresar de manera correcta el nombre de la Ubicación, Municipio, Numero de la oficialía, Responsable de la ubicación listado por los usuarios ingresados en el sistema, si no se encuentra el usuario, favor de agregarlo en el módulo de control de usuarios, la Dirección si se cuenta con ella y las preguntas finales, cada uno cuentan con ayudas aparte de este, solo pase el cursor  por encima de las mismas.</p>
    </td>
  </Table>

    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove"></span>Cerrar</button>
    </div>
  </div></div></div></div>
<?php //Fin Modal ?>

<?php include_once('layouts/footer.php'); ?>
