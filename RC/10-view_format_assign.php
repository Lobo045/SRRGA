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
  $data_rem       = secure_rem_alm($_GET['remesa']);
  $box_rem        = box_alm_id((int)$_GET['remesa'],'10','DESC');
  $all_format     = find_all('rc_alm_form');
  $sup_rev        = view_data_edit_delivery_1((int)$_GET['delivery']);
  $secure_3       = remove_junk($sup_rev['format_entr']);
  $format_inf     = format_detail($sup_rev['format_entr']); //Muestra Tipo de Formato
  $format_panel   = remove_junk($format_inf['panel_type']);
  $rem_inf        = box_in_delivery('rc_alm_box',(int)$_GET['form']);
  $blbuc = block_button_cancel($sup_rev['contr_sol'],$secure_3); 
?>


<?php
  // Seguridad F-1
  //$id = $_GET['remesa'];
  //$secure = secure_rem_alm((int)$_GET['remesa']); 
  //$rem_inf = box_inf('rc_alm_rem',(int)$_GET['remesa']);
  //if(!$rem_inf)
  //{
    //$session->msg("d","No se encuentra los datos.");
    //redirect('10-control_rem');
  //}
?>


<?php //Datos de Cancelacion
$Box_cont     =  remove_junk($sup_rev['box_cont_sec']);
$Box_cont_f   = ($Box_cont + remove_junk($sup_rev['format_delive']));
$Forms_cont   = remove_junk($sup_rev['format_delive']);
$Ran2_cont    =  remove_junk($sup_rev['ra2_entr']);
$Ran2_cont_f  = ($Ran2_cont + 1); //Este sera el Rango 2 para el Anterior
$Ran_cont_f   = ($Ran2_cont - remove_junk($sup_rev['format_delive']));
$Ran_cont_f   = ($Ran_cont_f + 1); //Consecutivo Anterior de R1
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
        <h3 class="modal-title" id="ModalnoteLabel">Anotacion 10-edit_format_assign</h3>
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
  <?php if($secure_3 === '1'): //Formato Unico?>
    <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Datos de entrega formato unico</span></strong>
  <?php endif;?>

  <?php if($secure_3 === '2'): //Formato Unico Homologado?>
    <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Datos de entrega formato homologado</span></strong>
  <?php endif;?>

  <?php if($secure_3 === '3'): //Formato Orden Inhumacion?>
    <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Datos de entrega formato orden de inhumacion</span></strong>
  <?php endif;?>

  <?php if($secure_3 === '4'): //Formato Datos de Entrega de Matrimonio?>
    <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Datos de entrega formato solicitud de matrimonio</span></strong>
  <?php endif;?>

  <?php if($secure_3 === '5'): //Formato Datos de Entrega de Divorcio?>
    <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Datos de entrega formato solicitud de divorcio</span></strong>
  <?php endif;?>

  <?php if($secure_3 > '5'): //Formato ?>
    <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Formato no Configurado<?php echo remove_junk($rem['ord_alm']); ?></span></strong>
  <?php endif;?>
  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#Modalnote"><img class="img-botton" src=".\libs\css\img\W\note.png">Nota</button>
</div>

<form method="post" action="10-edit_format_assign?id=<?php echo (int)$_GET['id'];?>&delivery=<?php echo (int)$_GET['delivery'];?>" class="clearfix">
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
  <label for="fech-sol" class="control-label text-center">Datos de Entrega Ingresada el:</label>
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
<label for="box-alm" class="control-label">Total Asignado:</label>
<input type="text" class="text-center form-control" value="<?php echo remove_junk($sup_rev['format_delive']);?>" Disabled>
</td>

<td class="text-center" style="width: 5%;">
<label for="box-alm" class="control-label">Rango Ingresado:</label>
<input type="text" class="text-center form-control" value="<?php echo remove_junk($sup_rev['ra1_entr']);?> a <?php echo remove_junk($sup_rev['ra2_entr']);?>" Disabled>
</td>
</tr>
</table>

<table class="table">
<tbody>
<tr>
<td class="text-center" style="width: 5%;">
<label for="box-alm" class="control-label">Total en la Caja:</label>
<input type="text" class="text-center form-control" value="<?php echo remove_junk($sup_rev['box_cont_sec']);?>" Disabled>
</td>

<td class="text-center" style="width: 1%;"> 
<label for="box-alm" class="control-label">Estado de Formatos:</label>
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
<td class="text-center" style="width: 40%;">
</td>
<td class="text-center" style="width: 5%;">
<a href="10-assign_forms?id=<?php echo (int)$_GET['id'];?>" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
</td>


<?php foreach ($blbuc as $val_2): ?>
<?php if($_GET['delivery'] === remove_junk($val_2['id'])):?> 
<td class="text-center" style="width: 5%;">
<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#Modalbutton"><img class="img-botton" src=".\libs\css\img\W\accept.png">Cancelar Asignacion</button>
</td>
<?php endif;?>
<?php endforeach;?>

</tr>
</Table>

<?php foreach ($blbuc as $val_2): ?>
<?php if($_GET['delivery'] === remove_junk($val_2['id'])):?> 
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

<Table>
  <td>
  <label for="box-alm" class="control-label">Formatos:</label>
  <input type="text" class="text-center form-control" value="<?php echo remove_junk($Forms_cont);?>" Disabled>
  </td>  
</Table>

<Table>
  <td>
  <label for="box-alm" class="control-label">Contenido en Caja:</label>
  <input type="text" class="text-center form-control" value="<?php echo remove_junk($Box_cont);?>" Disabled>
  </td>

  <td>
  <label for="box-alm" class="control-label">Despues de Ajuste:</label>
  <input type="text" class="text-center form-control" value="<?php echo remove_junk($Box_cont_f);?>" Disabled>
  </td>  
</Table>

<Table>
  <td>
  <label for="box-alm" class="control-label">Consecutivo:</label>
  <input type="text" class="text-center form-control" value="<?php echo remove_junk($Ran2_cont_f);?>" Disabled>
  </td>

  <td>
  <label for="box-alm" class="control-label">Despues de Ajuste:</label>
  <input type="text" class="text-center form-control" value="<?php echo remove_junk($Ran_cont_f);?>" Disabled>
  </td>  
</Table>

<table class="table">
<tr>
<th class="text-center" style="width: 2%;">Detalle cancelacion de asignacion.</th>
</tr>
<tr>
<td>
<p>Maximo: 300 Caracteres:<span id="counted"></span></p>
<textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" name="det-can" placeholder="Escriba detalle de Cancelacion." rows="3" cols="130" maxlength="300" required></textarea>
</td>
</tr>
</table>

</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
<button type="sumit" class="btn btn-primary" name="10-edit_format_assign">Aceptar</button>
</div>
</div>
<?php endif;?>
<?php endforeach;?>

</div>
</div>
</div>
</div>
</form>


</div>
<!-- Modal-Nota -->
<div class="modal fade" id="Modalnote" tabindex="-1" role="dialog" aria-labelledby="ModalnoteLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
<h3 class="modal-title" id="ModalnoteLabel">Notas de Ventana</h3>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
</div>
<div class="modal-body">
<div style=display: block;>
<p>Esta ventana Muestra las entregas en global, este solo para la codificacion y seguimiento</p>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
</div>
</div>
</div>
</div>
</table>
</div>
</div>





</div>
<?php include_once('layouts/footer.php'); ?>
