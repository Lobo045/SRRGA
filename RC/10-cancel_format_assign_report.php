<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registro de Cajas';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user           = current_user();
  $all_ussup      = find_allactivesuport('users');
  $all_user       = find_allOrdus('users');
  $all_sform      = find_allactive('rc_status_format');
  $data_rem       = secure_rem_alm($_GET['report']);
  $box_rem        = box_alm_id((int)$_GET['report'],'10','DESC');
  $all_format     = find_all('rc_alm_form');

  $sup_rev        = view_format_abn_id((int)$_GET['report']);

  $sup_solu       = remove_junk(ucfirst($sup_rev['solu_entr']));


  $secure_3       = remove_junk($sup_rev['format_entr']);//Tipo de Formato
  $format_inf     = format_detail($sup_rev['format_entr']); //Muestra Tipo de Formato
  $format_panel   = remove_junk($format_inf['panel_type']);

?>

<?php //Si esta Solucionado no permitir actualizar
if ($sup_solu === '5')
{
$session->msg('d',' Ya se encuentra Cancelado.');
redirect('10-control_ent', false);
}
?>

<?php
 //Update Assign
  if(isset($_POST['10-cancel_format_assign_report'])){
    if(empty($errors)){
    $id = (int)$_SESSION['user_id'];
    $detail         = remove_junk($db->escape($_POST['det-can']));
    $id             = remove_junk((int)$_GET['report']);
    $box_delivery   = remove_junk($sup_rev['box_entr']);
    $usercancel     = $_SESSION["user_id"]; //Usuario que Cancela
    $date           = make_date(); //Fecha que cancela
    $sql = "UPDATE rc_format_delivery_abn SET can_del_pro ='1',descrip_cancel ='Cancelado por Usuario',solu_entr='5',us_cancel = '{$usercancel}',cancel_mov = '{$date}' WHERE id='{$id}'";
    $result = $db->query($sql);
    if($result && $db->affected_rows() === 1){
    //$update_cancel = cancel_delivery_update($box_delivery,$Box_cont,$Ran_cont_f,$Box_cont_f,$date);
    $session->msg('s',"Formatos Actualizado. ");
    redirect('10-assign_forms?id='.$_GET['id'], false);
    } else {
    $session->msg('d',' Lo siento, Registro falló.');
    redirect('10-assign_forms', false);
    }
    } else {
      $session->msg("d", $errors);
      redirect('10-cancel_format_assign_report?id='.$_GET['id'].'&report='.$_GET['report'], false);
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

<!-- Modal-Nota -->
<div class="modal fade" id="Modalnote" tabindex="-1" role="dialog" aria-labelledby="ModalnoteLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title" id="ModalnoteLabel">Anotacion 10-cancel_format_assign_report</h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>1-Habilitar el funcionamiento del Boton Cancelar Asignacion.</p>
        <p>2-Pendiente de Modificar el Modal para informacion y advertencias.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
 
<div class="col-md-12">
<div class="panel panel-default">
<div class="<?php echo $format_panel;?> clearfix">
<strong><span class="glyphicon-panel glyphicon-file"></span>
  <span>Cancelacion de reporte</span></strong>
  <div class="pull-right">
  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#Modalnote"><img class="img-botton" src=".\libs\css\img\W\note.png">Nota</button>
  </div>
</div>

<form method="post" action="10-cancel_format_assign_report?id=<?php echo (int)$_GET['id'];?>&report=<?php echo (int)$_GET['report'];?>" class="clearfix">
<table class="table">
  <tr><th class="text-center">Datos de la Asignacion:</th></tr>
  </table>

  <table class="table">
  <td class="text-center" style="width: 15%;">
  <label class="control-label">Ubicacion:</label>
  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Ubicacion" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['place']);?>" required>
  </td>
  <td class="text-center" style="width: 20%;">
  <label class="control-label">Solicitado por:</label>
  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Solicitante" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['ussoli']);?>" required>
  </td>
  <td class="text-center" style="width: 15%;">
  <label for="fech-sol" class="control-label text-center">Edicion de Entrega Ingresada el:</label>
  <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($sup_rev['first_mov']);?>">
  </td>
  </tr>
  </table>
  
  <table class="table">
    <thead>
    <tr>
    <th class="text-center" style="width: 40%;">Datos de Formatos</th>
    </tr>
  </thead>
</table>

<table class="table">
<tbody>
  <tr>

  <td class="text-center" style="width: 5%;">
<label for="box-alm" class="control-label">Identificador Caja:</label>
<input type="text" class="text-center form-control" value="<?php echo remove_junk($sup_rev['box_entr']);?>" Disabled>
</td>

<td class="text-center" style="width: 5%;">
<label for="box-alm" class="control-label">Orden en Caja:</label>
<input type="text" class="text-center form-control" value="<?php echo remove_junk($sup_rev['box_ord']);?>" Disabled>
</td>

<td class="text-center" style="width: 5%;">
<label for="box-alm" class="control-label">Folio de Formato:</label>
<input type="text" class="text-center form-control" value="<?php echo remove_junk($sup_rev['ra1_entr']);?>" Disabled>
</td>
</tr>
</table>

<table class="table">
<tbody>
<tr>

<td class="text-center" style="width: 1%;"> 
<label for="box-alm" class="control-label">Estado de Formato:</label>
<?php 
  if (remove_junk($sup_rev['box_sta_form']) === '1')
  echo'<span class="label label-success">'.$sup_rev['name_tipo'].'</span>';
  elseif (remove_junk($sup_rev['box_sta_form']) === '2')
  echo'<span class="label label-warning">'.$sup_rev['name_tipo'].'</span>';
  elseif (remove_junk($sup_rev['box_sta_form']) === '3')
  echo'<span class="label label-warning">'.$sup_rev['name_tipo'].'</span>';
  elseif (remove_junk($sup_rev['box_sta_form']) === '4')
  echo'<span class="label label-danger">'.$sup_rev['name_tipo'].'</span>';
  elseif (remove_junk($sup_rev['box_sta_form']) === '')
  echo '<span class="label label-danger">ERROR</span>';
  elseif (remove_junk($sup_rev['box_sta_form']) <> 'Otro')
  echo remove_junk($sup_rev['name_tipo']);;
  ?>
</td>

</table>

<table>
<div class="pull-right">
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
  <a href="10-assign_forms?id=<?php echo (int)$_GET['id'];?>" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
  </td>
  <td class="text-center" style="width: 5%;">
  <!-- Button trigger modal -->
  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#Modalbutton"><img class="img-botton" src=".\libs\css\img\W\accept.png">Cancelar Formato con Reporte</button>
  </td>
</div>
</Table>


<!-- Modal -->
<div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
  <div class="modal-content">
  <div class="modal-header">
  <h3 class="modal-title" id="ModalbuttonLabel">Atencion!</h3>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
  <span aria-hidden="true">&times;</span>
  </button>
  </div>
  <div class="modal-body">
  <p>Esta seguro de realizar la cancelacion de la asignacion?</p>

</div>
<div class="modal-footer">
<button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
<button type="sumit" class="btn btn-accept" name="10-cancel_format_assign_report">Aceptar</button>
</div>
</div>


</div>
</div>
</div>
</div>

</form>



</div>
<?php include_once('layouts/footer.php'); ?>
