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
  $sup_solu       = remove_junk(ucfirst($sup_rev['solu_entr']));

  $secure_3       = remove_junk($sup_rev['format_entr']);
  $format_inf     = format_detail($sup_rev['format_entr']); //Muestra Tipo de Formato
  $format_panel   = remove_junk($format_inf['panel_type']);
  $rem_inf        = box_in_delivery('rc_alm_box',(int)$_GET['form']);
  $blbuc          = block_button_cancel($sup_rev['contr_sol'],$secure_3); 
?>

<?php //Si esta Solucionado no permitir actualizar
if ($sup_solu === '4')
{
$session->msg('d',' no se puede Actualizar.');
redirect('10-control_ent', false);
}
?>

<?php foreach ($blbuc as $val_s): ?>
<?php // Si hay entregas Superiores no permitir actualizar
  if($_GET['delivery'] <> remove_junk($val_s['id']))
  {
  $session->msg('d',' Ya ha sido asignado folio o folios superior a esta entrega.');
  redirect('10-assign_forms?id='.$_GET['id'], false);
  }
?>
<?php endforeach;?>

<?php //Datos de Cancelacion
$Box_cont     =  remove_junk($sup_rev['box_cont_sec']);
$Box_cont_f   = ($Box_cont + remove_junk($sup_rev['format_delive']));
$Forms_cont   = remove_junk($sup_rev['format_delive']);
$Ran2_cont    =  remove_junk($sup_rev['ra2_entr']);
$Ran2_cont_f  = ($Ran2_cont + 1); //Este sera el Rango 2 para el Anterior
$Ran_cont_f   = ($Ran2_cont - remove_junk($sup_rev['format_delive']));
$Ran_cont_f   = ($Ran_cont_f + 1); //Consecutivo Anterior de R1
?>

<?php
 //Update Assign
  if(isset($_POST['10-edit_format_assign'])){
    $req_fields = array('det-can');
    validate_fields($req_fields);
    if(empty($errors)){
    $id = (int)$_SESSION['user_id'];
    $detail         = remove_junk($db->escape($_POST['det-can']));
    $id             = remove_junk((int)$_GET['delivery']);
    $box_delivery   = remove_junk($sup_rev['box_entr']);
    $usercancel     = $_SESSION["user_id"]; //Usuario que Cancela
    $date           = make_date(); //Fecha que cancela
    $sql = "UPDATE rc_format_delivery SET can_del_pro ='1',descrip_cancel ='{$detail}',solu_entr='5',us_cancel = '{$usercancel}',cancel_mov = '{$date}' WHERE id='{$id}' AND box_cont_sec='{$Box_cont}'";
    $result = $db->query($sql);
    if($result && $db->affected_rows() === 1){
    $update_cancel        = cancel_delivery_update($box_delivery,$Box_cont,$Ran_cont_f,$Box_cont_f,$date);
    $update_cancel_report = cancel_format_report_update($id,$usercancel,$date);
    $session->msg('s',"Formatos Actualizado. ");
    redirect('10-assign_forms?id='.$_GET['id'], false);
    } else {
    $session->msg('d',' Lo siento, Registro falló.');
    redirect('10-assign_forms', false);
    }
    } else {
      $session->msg("d", $errors);
      redirect('10-edit_format_assign?id='.$_GET['id'].'&delivery='.$_GET['delivery'], false);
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
<strong><span class="glyphicon-panel glyphicon-file"></span>
<span>Cancelacion de Entrega</span></strong>
<div class="pull-right">
  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#Modalnote"><img class="img-botton" src=".\libs\css\img\W\note.png">Nota</button>
</div>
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

<?php //Ventana Seguimiento ?>
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-headingop clearfix">
<strong>
<img class="img-tittle" src=".\libs\css\img\B\note.png">
<span>Seguimiento de Conteo</span>
</strong>
<div class="pull-right">
<td style="width: 5%;">
<!-- Modal-Nota -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#Modalnote"><img class="img-botton" src=".\libs\css\img\W\note.png">Nota</button>
</td>
</div>
</div>
<div class="panel-body">
<table class="table table-bordered table-striped" >

<div class="panel-body">
	<?php
    $condition		.=	"".$sup_rev['box_entr'].""; 
    //Main query
    $pages = new Paginator;
    $pages->default_ipp = 10;
    $sql_forms = $box_rem = $db->query
    ("SELECT DISTINCT a.id
    FROM rc_format_delivery a
    WHERE a.box_entr ='".$condition."' AND a.active='1'
    ORDER BY a.box_cont_sec ASC");
    $pages->items_total = $sql_forms->num_rows;
    $pages->mid_range = 9;
    $pages->paginate();	     
    $result	=	$db->query
    ("SELECT * FROM rc_format_delivery a
    WHERE a.box_entr ='".$condition."' AND a.active='1'
    ORDER BY a.box_cont_sec ASC".$pages->limit."
    "); 
	?>
    <div>
      <div>
        <?php if($pages->items_total > 0) { ?>
        <?php echo $pages->display_pages();?>
        <?php echo $pages->display_items_per_page();?>
        <?php echo $pages->display_jump_menu(); ?>
        <?php }?>
      </div>
    </div>
	
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 5%;">Formatos Entregados:</th>
          <th class="text-center" style="width: 5%;">Consecutivo:</th>
          <th class="text-center" style="width: 5%;">Rango de Entrega:</th>
          <th class="text-center" style="width: 5%;">Consecutivo:</th>
          <th class="text-center" style="width: 5%;">Estado de Proceso:</th>
          <th class="text-center" style="width: 5%;">Fecha de Ingreso:</th>

				</tr>
			</thead>
			<tbody>
				<?php 
          if($pages->items_total>0){
          $n  =   1;
          while($val = $result->fetch_assoc()){ 
				?>
				<tr>
					<td class="text-center"><?php echo $n++; ?></td>
          <td class="text-center"> <?php echo remove_junk($val['format_delive']); ?></td>
          <td class="text-center"> <?php echo remove_junk($val['box_cont_sec']); ?></td>
          <td class="text-center"> <?php echo remove_junk($val['ra1_entr']); ?> a <?php echo remove_junk($val['ra2_entr']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['ra2_entr']); ?></td>
          <td class="text-center">
            <?php 
            if(remove_junk($val['can_del_pro']) === '0'){
              echo'<span class="label label-success">Sin Cancelar</span>';
              }
              else{
              echo'<span class="label label-danger">Cancelado</span>';
              }
            ?>
            </td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
          </td>
				</tr>

				<?php 
					}
				}else{?>
				
        <tr>
					<td colspan="13" align="center"><strong>No se encontraron cajas: <a href="10-add_box?remesa=<?php echo (int)$_GET['remesa'];?>" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\add.png">Agregar Cajas</a></strong></td>
				</tr>
				<?php } ?>
			</tbody>
		</table> 
  </div>
</div>
</div>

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
