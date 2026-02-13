<?php
  defined('SITE_ROOT');
  $page_title = 'Editar de Caja';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user           = current_user();
  $all_ussup      = find_allactivesuport('users');
  $all_user       = find_allOrdus('users');
  $useradd        = $_SESSION["user_id"];
  $data_box       = secure_rem_alm($_GET['box']);
  //Revision View
  $data_rem       = secure_rem_alm($_GET['remesa']);
  $box_view       = find_by_id('rc_alm_box',(int)$_GET['box']);
  $secure = secure_rem_alm((int)$_GET['remesa']); 
  //Vista de Ultimas cajas Registradas en Remesa
  $box_rem        = box_alm_id((int)$_GET['remesa'],'10','DESC');
  //Datos Vista
  $depto  = remove_junk(ucfirst($user['user_dept']));
  $info   = '1';
?>

<?php
  // Vista Informacion
  $id = $_GET['remesa'];
  $id_box = $_GET['box'];
  $secure = secure_rem_alm((int)$_GET['remesa']); 
  $rem_inf = box_inf('rc_alm_rem',(int)$_GET['remesa']);
  //Si no se encuentra el Dato Redirigir
  if(!$box_view)
  {
    $session->msg("d","No se encuentra la Caja.");
    redirect('10-control_rem');
  }
?>

<?php foreach ($secure as $sec):?>
  <?php
  $secure_3 = remove_junk($sec['format_alm']);
  ?>
<?php endforeach; ?>

<?php foreach ($rem_inf as $box):?>
  <?php //Datos de Inicio de Form
  $rem_alm        = remove_junk($box['id']);
  $ra1_alm_b      = remove_junk($box['ra1_alm']);
  $ra2_alm_b      = remove_junk($box['ra2_alm']);
  $ord_alm        = remove_junk($box['ord_alm']);
  $cant_box       = remove_junk($box['box_tot']);
  $format_cant_b  = remove_junk($box['format_cant']);
  $box_secure     = remove_junk($box['id']);
  $edit_alm       = remove_junk($box['edit_alm']);
  ?>
<?php endforeach; ?>

<?php
  if($depto === $info){ //1: Mostrar si el Departamento Sistemas
    $data_2 = remove_junk($db->escape($_POST['data-2'])); //Identificador Orden
    $data_3 = remove_junk($db->escape($_POST['data-3'])); //Identificador Caja
    $data_4 = remove_junk($db->escape($_POST['data-4'])); //Identificador Detalle
  }
  else {
    $data_2 = remove_junk($db->escape($_POST['data-2'])); //Identificador Orden
    $data_3 = remove_junk($db->escape($_POST['data-3'])); //Identificador Caja
    $data_4 = remove_junk($db->escape($_POST['data-4'])); //Identificador Detalle
  }
  //Suma de Edicion
  $edit_5 = remove_junk($edit_alm); //Edicion
  $data_5 = ($edit_5 + 1);
?>

<?php
 //Update Assign
  if(isset($_POST['10-edit_box'])){
    $req_fields = array('data-3');
    validate_fields($req_fields);
    if(empty($errors)){

    $date = make_date(); //Fecha que cancela
    $sql = "UPDATE rc_alm_box SET box_alm='{$data_3}',descrip_alm='{$data_4}',edit_alm_box='{$data_5}',last_mov = '{$date}' WHERE id='{$id_box}'";
    $result = $db->query($sql);
    if($result && $db->affected_rows() === 1){
    //$update_cancel = cancel_delivery_update($box_delivery,$Box_cont,$Ran_cont_f,$Box_cont_f,$date);
    $session->msg('s',"Actualizado. ");
    redirect('10-control_box?remesa='.$_GET['remesa'], false);
    } else {
    $session->msg('d',' Lo siento, Registro falló.');
    redirect('10-edit_box?id='.$_GET['id'].'&delivery='.$_GET['box'], false);
    }
    } else {
      $session->msg("d", $errors);
      redirect('10-edit_box?id='.$_GET['id'].'&delivery='.$_GET['box'], false);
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
</div>

<div class="row">
<div class="col-md-12">
  <div class="panel panel-default">
    <?php if($secure_3 === '1'): //Formato Unico?>
      <div class="panel-format-green clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Edicion de caja de formato unico:</span></strong>
        <?php endforeach; ?>
      </div>
    <?php endif;?>

    <?php if($secure_3 === '2'): //Formato Unico Homologado?>
      <div class="panel-format-brown clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
        <span class="glyphicon-panel glyphicon-file"></span>
        <span>Edicion de caja de formato unico homologado:</span></strong>
        <?php endforeach; ?>
      </div>
    <?php endif;?>

    <?php if($secure_3 === '3'): //Formato Orden Inhumacion?>
      <div class="panel-format-pink clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Edicion de caja de formato orden de inhumacion:</span></strong>
        <?php endforeach; ?>
      </div>
    <?php endif;?>

    <?php if($secure_3 === '4'): //Formato Solicitud de Matrimonio?>
      <div class="panel-format-yellow clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Edicion de caja de formato solicitud de matrimonio:</span></strong>
        <?php endforeach; ?>
      </div>
    <?php endif;?>

    <?php if($secure_3 === '5'): //Formato Solicitud de Divorcio?>
      <div class="panel-format-lemon clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Edicion de caja de formato solicitud de divorcio:</span></strong>
        <?php endforeach; ?>
      </div>
    <?php endif;?>

    <?php if($secure_3 === '5'): //Formato Solicitud de Divorcio?>
      <div class="panel-format-lemon clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Edicion de caja de formato solicitud de divorcio:</span></strong>
        <?php endforeach; ?>
      </div>
    <?php endif;?>

    <?php if($secure_3 === '5'): //Formato Solicitud de Divorcio?>
      <div class="panel-format-lemon clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Edicion de caja de formato solicitud de divorcio:</span></strong>
        <?php endforeach; ?>
      </div>
    <?php endif;?>
    
    <?php if($secure_3 === '6'): //X?>
      <div class="panel-format-neutral clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Observación de caja de formato solicitud de Constancia de Inexistencia en la orden: <?php echo remove_junk($rem['ord_alm']); ?></span></strong>
        <?php endforeach; ?>
        </div>
    <?php endif;?>

    <?php if($secure_3 === '7'): //X?>
      <div class="panel-format-neutral clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Observación de caja de formato solicitud de Constancia de Aclaracion en la orden: <?php echo remove_junk($rem['ord_alm']); ?></span></strong>
        <?php endforeach; ?>
        </div>
    <?php endif;?>

    <?php if($secure_3 === '8'): //X?>
      <div class="panel-format-neutral clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Observación de caja de formato solicitud de Constancia de Solteria en la orden: <?php echo remove_junk($rem['ord_alm']); ?></span></strong>
        <?php endforeach; ?>
        </div>
    <?php endif;?>
    


    <form method="post" action="10-edit_box?remesa=<?php echo (int)$_GET['remesa'];?>&box=<?php echo (int)$_GET['box'];?>" class="clearfix">
    <table class="table">
      <tr>
        <th class="text-center" style="width: 40%;">Datos de Lote</th>
      </tr>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 5%;">
        <label class="control-label">Orden en Lote:</label>
        <p class="form-view"><?php echo remove_junk(ucwords($ord_alm));?></p>
        </td>

        <td class="text-center" style="width: 5%;">
        <label class="control-label">Cajas en Lote:</label>
        <p class="form-view"><?php echo remove_junk(ucwords($cant_box));?></p>
        </td>

        <td class="text-center" style="width: 5%;">
        <label class="control-label">Total en el Lote:</label>
        <p class="form-view"><?php echo remove_junk(ucwords($format_cant_b));?></p>
        </td>

        <td class="text-center" style="width: 5%;">
        <label class="control-label">Rango en el Lote:</label>
        <p class="form-view"><?php echo remove_junk($ra1_alm_b);?> a <?php echo remove_junk($ra2_alm_b);?></p>
        </td>
      </tr>
    </table>

    <table  class="table">
      <tr>
        <th class="text-center" style="width: 20%;">
        </th>
        <th class="text-center" style="width: 20%;">
        <label for="control-label" class="control-label">Datos de la Caja:</label>
        </th>
        <th class="text-center" style="width: 20%;">
        </th>
      <tr>
    </table>

    <table class="table">
      <tr>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Total de Formatos:</label>
        <p class="form-view"><?php echo remove_junk(ucwords($box_view['tot_alm']));?></p>
        </td>
        <td class="text-center" style="width: 10%;">
        <label class="control-label">Rango de Folio de la Caja:</label>
        <p class="form-view"><?php echo remove_junk(ucwords($box_view['ra1_alm']));?> a <?php echo remove_junk(ucwords($box_view['ra2_alm']));?></p>
        </td>
        <td class="text-center" style="width: 10%;">
        <?php //Consulta Usuario
        $user_adds = consult_user($box_view['us_add']); ?>
        <label class="control-label">Usuario Ingresa:</label>
        <p class="form-view"><?php echo remove_junk(ucwords($user_adds['usname']));?></p>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="box-alm" class="control-label">Fecha de Ingreso:</label>
        <p class="form-view"><?php echo read_date(ucwords($box_view['first_mov']));?></p>
        </td>
      </tr>
    </table>

    <table  class="table">
      <tr>
        <th class="text-center" style="width: 20%;">
        </th>
        <th class="text-center" style="width: 20%;">
        <label for="control-label" class="control-label">Datos para editar:</label>
        </th>
        <th class="text-center" style="width: 20%;">
        </th>
      <tr>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 5%;">
        <label for="box-alm" class="control-label">Identificador Caja:</label>
        <input type="text" class="text-center form-control form-number" name="data-3" value="<?php echo remove_junk(ucwords($box_view['box_alm'])); ?>" required>
        </td>
      </tr>
    </table>

    <table class="table">
      <tr>
        <td>
        <label for="box-alm" class="control-label">Descripción o detalles de la caja (Maximo 300 Caracteres)</label>
        <p><span id="counted">Conteo</span></p>
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-4" placeholder="Sin datos." rows="2" cols="120" maxlength="300" autocomplete="off"><?php echo remove_junk(ucwords($box_view['descrip_alm'])); ?></textarea>
        </td>
      </tr>
    </table>

    <table>
      <td class="text-center" style="width: 40%;">
      </td>
      <td class="text-center" style="width: 5%;">
        <a href="10-control_box?remesa=<?php echo $_GET['remesa'];?>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-remove-circle"></span>Cancelar</a>
      </td>
      <td class="text-center" style="width: 5%;">
    <button class="btn btn-accept" type="submit" name="10-edit_box"><span class="glyphicon-btn-xl glyphicon-pencil"></span>Editar</button>
    </td>
    </Table>
    </form>
  </div>
</div>

<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span>
      <?php foreach ($data_rem as $rem):?>
      <span>Ultimas Caja Regitradas</span>
      <?php endforeach; ?>
      </strong>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 5%;">Num. Caja:</th>
          <th class="text-center" style="width: 5%;">Rango de Formatos:</th>
          <th class="text-center" style="width: 5%;">Total:</th>
          <th class="text-center" style="width: 5%;">Ingreso:</th>
          <th class="text-center" style="width: 5%;">Ingreso:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($box_rem as $box):?>
          <tr>
          <td class="text-center"> <?php echo count_id();?></td>
          <td class="text-center"> <?php echo remove_junk($box['box_alm']); ?></td>
          <td class="text-center"> <?php echo remove_junk($box['ra1_alm']); ?> a <?php echo remove_junk($box['ra2_alm']); ?></td>
          <td class="text-center"> <?php echo remove_junk($box['tot_alm']); ?></td>
          <td class="text-center"> <?php echo read_date($box['first_mov']); ?></td>
          <td class="text-center"> <?php echo remove_junk($box['usname']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
