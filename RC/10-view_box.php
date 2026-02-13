<?php
  defined('SITE_ROOT');
  $page_title = 'Observación de Cajas';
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
?>

<?php
  // Vista Informacion
  $id = $_GET['remesa'];
  $secure = secure_rem_alm((int)$_GET['remesa']); 
  $rem_inf = box_inf('rc_alm_rem',(int)$_GET['remesa']);
  //Si no se encuentra el Dato Redirigir
  if(!$rem_inf)
  {
    $session->msg("d","No se encuentra la remesa.");
    redirect('10-control_rem');
  }
?>  

<?php foreach ($secure as $sec):?>
  <?php 
  $secure_2 = count_box_alm($_GET['remesa']); 
  $secure_3 = remove_junk($sec['format_alm']);
  ?>
<?php endforeach; ?>

<?php foreach ($rem_inf as $box):?>
  <?php //Datos de Inicio de Form
  $rem_alm      = remove_junk($box['id']);
  $ra1_alm_b     = remove_junk($box['ra1_alm']);
  $ra2_alm_b      = remove_junk($box['ra2_alm']);
  $ord_alm      = remove_junk($box['ord_alm']);
  $cant_box      = remove_junk($box['box_tot']);
  $format_cant_b      = remove_junk($box['format_cant']);
  $box_secure   = remove_junk($box['id']);
  ?>
<?php endforeach; ?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<div class="col-md-12">
  <div class="panel panel-default">
    <?php if($secure_3 === '1'): //Formato Unico?>
      <div class="panel-format-green clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Observación de caja de formato unico en la orden</span></strong>
        <?php endforeach; ?>
    <?php endif;?>

    <?php if($secure_3 === '2'): //Formato Unico Homologado?>
      <div class="panel-format-brown clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
        <span class="glyphicon-panel glyphicon-file"></span>
        <span>Observación de caja de formato unico homologado en la orden: <?php echo remove_junk($rem['ord_alm']); ?></span></strong>
        <?php endforeach; ?>
    <?php endif;?>

    <?php if($secure_3 === '3'): //Formato Orden Inhumacion?>
      <div class="panel-format-pink clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Observación de caja de formato orden de inhumacion en la orden: <?php echo remove_junk($rem['ord_alm']); ?></span></strong>
        <?php endforeach; ?>
    <?php endif;?>

    <?php if($secure_3 === '4'): //Formato Solicitud de Matrimonio?>
      <div class="panel-format-yellow clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Observación de caja de formato solicitud de matrimonio en la orden: <?php echo remove_junk($rem['ord_alm']); ?></span></strong>
        <?php endforeach; ?>
    <?php endif;?>

    <?php if($secure_3 === '5'): //Formato Solicitud de Divorcio?>
      <div class="panel-format-lemon clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Observación de caja de formato solicitud de divorcio en la orden: <?php echo remove_junk($rem['ord_alm']); ?></span></strong>
        <?php endforeach; ?>
    <?php endif;?>

    <?php if($secure_3 === '6'): //X?>
      <div class="panel-format-neutral clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Observación de caja de formato solicitud de Constancia de Inexistencia en la orden: <?php echo remove_junk($rem['ord_alm']); ?></span></strong>
        <?php endforeach; ?>
    <?php endif;?>

    <?php if($secure_3 === '7'): //X?>
      <div class="panel-format-neutral clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Observación de caja de formato solicitud de Constancia de Aclaracion en la orden: <?php echo remove_junk($rem['ord_alm']); ?></span></strong>
        <?php endforeach; ?>
    <?php endif;?>

    <?php if($secure_3 === '8'): //X?>
      <div class="panel-format-neutral clearfix">
        <?php foreach ($data_rem as $rem):?>
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <span>Observación de caja de formato solicitud de Constancia de Solteria en la orden: <?php echo remove_junk($rem['ord_alm']); ?></span></strong>
        <?php endforeach; ?>
    <?php endif;?>

      <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>
    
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
        <p class="form-view"><?php echo remove_junk(ucwords($format_cant_b)); ?></p>
        </td>

        <td class="text-center" style="width: 5%;">
        <label class="control-label">Rango en el Lote:</label>
        <p class="form-view"><?php echo remove_junk($ra1_alm_b);?> a <?php echo remove_junk($ra2_alm_b); ?></p>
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
        <td class="text-center" style="width: 5%;">
        <label class="control-label">Identificador Orden:</label>
        <p class="form-view"><?php echo remove_junk(ucwords($box_view['box_ord']));?></p>
        </td>

        <td class="text-center" style="width: 5%;">
        <label class="control-label">Identificador Caja:</label>
        <p class="form-view"><?php echo remove_junk(ucwords($box_view['box_alm']));?></p>
        </td>

        <td class="text-center" style="width: 5%;">
        <label class="control-label">Cantidad Formatos:</label>
        <p class="form-view"><?php echo remove_junk(ucwords($box_view['tot_alm']));?></p>
        </td>

        <td class="text-center" style="width: 10%;">
        <label class="control-label">Usuario Ingresa:</label>
        <?php $user_adds = consult_user($box_view['us_add']); //Consulta Usuario?>
        <p class="form-view"><?php echo remove_junk(ucwords($user_adds['usname']));?></p>
        </td>

        <td class="text-center" style="width: 10%;">
        <label class="control-label">Fecha de Ingreso:</label>
        <p class="form-view"><?php echo read_date(ucwords($box_view['first_mov']));?></p>
        </td>
      </tr>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
        <label class="control-label">Rango Inicial:</label>
        <p class="form-view"><?php echo remove_junk(ucwords($box_view['ra1_alm']));?></p>
        </td>
        <td class="text-center" style="width: 10%;">
        <label class="control-label">Rango Final:</label>
        <p class="form-view"><?php echo remove_junk(ucwords($box_view['ra2_alm']));?></p>
        </td>
      </tr>
    </table>

        </td>
        </tr>
      </tbody>
    </table>

    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Detalle del la Caja.</th>
      </tr>
      <tr>
        <td>
        <textarea placeholder="Sin Datos" Disabled><?php echo remove_junk(ucwords($box_view['descrip_alm'])); ?></textarea>
        </td>
      </tr>
    </table>

    <table>
      <td class="text-center" style="width: 40%;">
      </td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
    </Table>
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
