<?php defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Vista de datos de formatos';
  require_once('includes/load.php');
  page_require_level(9);
  $user             = current_user();
  $secure_dep       = remove_junk(ucfirst($user['user_dept']));
  $all_sta_form     = find_allactive('rc_status_delivery');
  $sup_rev          = assign_form_view('rc_format_process',(int)$_GET['id']);
  $code_dat         = remove_junk(ucfirst($sup_rev['code_dat']));

  $find_mail_one    = find_place_id((int)$sup_rev['ofi_sup'],(int)$sup_rev['mun_sup']);
  $usermod          = $_SESSION["user_id"];
  $usnamesoli       = remove_junk(ucfirst($sup_rev['us_soli']));
  $usnameatend      = remove_junk(ucfirst($sup_rev['us_atend']));
  $see_usersatend   = find_nameuser($usnameatend);
  $useradd          = $_SESSION["user_id"];
  if(!$sup_rev){
  $session->msg("d","No se Encuentran los datos.");
  redirect('10-control_ent');}

  //Bloqueo de permisos por Usuarios
  $perm = '1';
?>

<?php foreach ($pla_ent as $plasub):?>
  <?php 
    $data_ofi = remove_junk($plasub['pla_ofi']);
    $data_mun = remove_junk($plasub['pla_mun_id']);
  ?>
<?php endforeach; ?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
<div class="col-md-12">
<?php echo display_msg($msg); ?>
</div>
</div>



<div class="col-md-12"><div class="panel panel-default"><div class="panel-headingop clearfix">
  <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Detalles de entrega de Formato</span></strong>
<?PHP//div pull-right?>
  <div class="pull-right">
    <a onclick="history.back()" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    <a href="10-receipt_format_c?id=<?php echo (int)$_GET['id'];?>" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Impresión Reporte</a>
    <a class="btn btn-primary" href="10-control_ent"><img class="img-botton" src=".\libs\css\img\W\back.png">Entregas</a>
  </div>
<?PHP//div pull-right?>
  </div>

<?PHP//Form?>
  <form method="post" action="10-assign_forms.php?id=<?php echo (int)$sup_rev['id'] ?>" class="clearfix" >
  <table class="table">
  <tr><th class="text-center">Datos para Asignacion:</th></tr>
  </table>

  <table class="table">
  <td class="text-center" style="width: 7%;">
  <label class="control-label">Solicitud:</label>
  <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Numero de Solicitud" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['id']);?>" required>
  </td>

  <td class="text-center" style="width: 15%;">
  <label class="control-label">Ubicacion:</label>
  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Ubicacion" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['place']);?>" required>
  </td>

  <td class="text-center" style="width: 20%;">
  <label class="control-label">Solicitado por:</label>
  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Solicitante" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['ussoli']);?>" required>
  </td>

  <td class="text-center" style="width: 15%;">
  <label for="fech-sol" class="control-label text-center">Solicitud Ingresada el:</label>
  <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($sup_rev['first_mov']);?>">
  </td>

  </tr>
  </table>

<?php if($perm === '0'):?>
  <table class="table">
  <tr><th class="text-center">Datos de Contacto:</th></tr>
  <?php $contact = view_contact_user($sup_rev['ofi_ent'],$sup_rev['mun_ent']);?>
  </table>

  <table class="table">
  <thead>
    <tr>
    <th class="text-center" style="width: 1%;">#</th>
    <th class="text-center" style="width: 10%;">Contacto:</th>
    <th class="text-center" style="width: 5%;">Celular:</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($contact as $cus):
    $con_us     = consult_user($cus['ref_dat']);
    $pla_cons   = consult_place($con_us['pla_us']);?>
  <tr>
  <td class="text-center"> <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Contacto" value="<?php echo count_id();?>"></td>
  <td class="text-center"> <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Contacto" value="<?php echo remove_junk($cus['usname']); ?> (<?php echo $con_us['usenc']; ?> - <?php echo $pla_cons['place']?>)" required></td>
  <td class="text-center"> <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Contacto" value="<?php echo remove_junk($cus['cont_cel']); ?>"></td>
  <?php endforeach; ?>
  </tr>
  </tbody>
  </table>

  <table class="table">
  <td class="text-center" style="width: 20%;">
  <?php  foreach ($find_mail_one as $mai): ?>
  <label class="control-label">Correo Oficialia:</label>
  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Correo" maxlength="40" autocomplete="off" value="<?php echo remove_junk($mai['pla_mail']);?>" required>
  <?php endforeach; ?>
  </td>

  <td class="text-center" style="width: 20%;">
  <?php  foreach ($find_mail_one as $mai): ?>
  <label class="control-label">Correo Titular:</label>
  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Correo" maxlength="40" autocomplete="off" value="<?php echo remove_junk($mai['pla_mailofi']);?>" required>
  <?php endforeach; ?>
  </td>
  </tr>
  </table>
<?php endif;?>

<table class="table">
  <tr><th class="text-center" style="width: 30%;">Detalles Solicitud:</th></tr>
  <tr>
  <td align = "center">
  <textarea style="color:red" name="sup-det" readonly="readonly" disabled placeholder="Sin detalles" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['rep_ent']);?></textarea>
  </td>
  </tr>
  </table>


  <?php //Definicion de Actas Entrega y Excluidas
    $condition    =  $_GET['id']; 
    $cont_form_1  =  count_forms_norm($condition);
    $cont_form_2  =  count_forms_other($condition);
    $result_1	  =  view_format_norm($condition);
    $result_exc	  =  view_format_exc($condition);
    $result_2	    =  view_format_other($condition);
    $result_3	    =  view_format_final($condition);
    $result_4	    =  sum_format_final($condition);
    $result_4_exc	    =  sum_format_final_exc($condition);

    $cont_form_abn  =  count_forms_abn($condition);
    $result_abn	    =  view_format_abn($condition);
    $result_abn_2	  =  sum_format_final_abn($condition);
  ?>

  <table class="table">
  <tr><th class="text-center">Actas de Entrega:</th></tr>
  </table>
  </tr>
  </table>

  <table class="table table-bordered table-striped">
    <thead>
    <tr>
    <th class="text-center" style="width: 1%;">#</th>
    <th class="text-center" style="width: 5%;">Orden:</th>
    <th class="text-center" style="width: 5%;">T. Formato:</th>
    <th class="text-center" style="width: 5%;">Rango de Formatos:</th>
    <th class="text-center" style="width: 5%;">Total:</th>
    <th class="text-center" style="width: 5%;">Estado:</th>
    <th class="text-center" style="width: 5%;">Ingreso:</th>
    <th class="text-center" style="width: 5%;">Ingreso:</th>
    </tr>
    </thead>
    <tbody>
    <?php 
    foreach ($cont_form_1 as $cont):
    $cont_data = remove_junk($cont['COUNT(*)']);
    endforeach;
    if($cont_data > 0){
    $n =  1;
    foreach ($result_1 as $val):
    ?>
    <?php 
    $format     = remove_junk($val['format_entr']);
    $blbuc      = block_button_cancel($condition,$format); 
    ?>

    <tr>
    <td class="text-center"><?php echo $n++; ?></td>
    <td class="text-center"> <?php echo remove_junk($val['box_ord']); ?></td>
    <td class="text-center">
      <span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['format_name'])?></span>
    </td>
    <td class="text-center"> <?php echo remove_junk($val['ra1_entr']); ?> a <?php echo remove_junk($val['ra2_entr']); ?></td>
    <td class="text-center"> <?php echo remove_junk($val['format_delive']); ?></td>
    <td class="text-center"> 
      <?php 
      if (remove_junk($val['box_sta_form']) === '1')
      echo'<span class="label label-success">'.$val['name_tipo'].'</span>';
      elseif (remove_junk($val['box_sta_form']) === '2')
      echo'<span class="label label-warning">'.$val['name_tipo'].'</span>';
      elseif (remove_junk($val['box_sta_form']) === '3')
      echo'<span class="label label-warning">'.$val['name_tipo'].'</span>';
      elseif (remove_junk($val['box_sta_form']) === '4')
      echo'<span class="label label-danger">'.$val['name_tipo'].'</span>';
      elseif (remove_junk($val['box_sta_form']) === '')
      echo '<span class="label label-danger">ERROR</span>';
      elseif (remove_junk($val['box_sta_form']) <> 'Otro')
      echo remove_junk($val['name_tipo']);
      ?>
    </td>
    <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
    <td class="text-center"> <?php echo remove_junk($val['usadd']); ?></td>
    </td>
    </tr>

    </tr>
    <?php endforeach;?>		

    <?php 
    }else{?>

    <tr>
    <td colspan="13" align="center"><strong>No se han asignado formatos</strong></td>
    </tr>
    <?php } ?>
    </tbody>
  </table> 

<?php if($perm === '0'):?>
  <table class="table">
  <tr><th class="text-center">Actas Excluidas:</th></tr>
  </table>
  </tr>
  </table>

  <table class="table table-bordered table-striped">
    <thead>
    <tr>
    <th class="text-center" style="width: 1%;">#</th>
    <th class="text-center" style="width: 5%;">Orden:</th>
    <th class="text-center" style="width: 5%;">T. Formato:</th>
    <th class="text-center" style="width: 5%;">Rango de Formatos:</th>
    <th class="text-center" style="width: 5%;">Total:</th>
    <th class="text-center" style="width: 5%;">Estado:</th>
    <th class="text-center" style="width: 5%;">Ingreso:</th>
    <th class="text-center" style="width: 5%;">Ingreso:</th>
    </tr>
    </thead>
    <tbody>
    <?php 
    foreach ($cont_form_2 as $cont):
    $cont_data = remove_junk($cont['COUNT(*)']);
    endforeach;
    if($cont_data > 0){
    $n =  1;
    foreach ($result_2 as $val):
    ?>
    <tr>
    <td class="text-center"><?php echo $n++; ?></td>
    <td class="text-center"> <?php echo remove_junk($val['box_ord']); ?></td>
    <td class="text-center">
      <span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['format_name'])?></span>
    </td>
    <td class="text-center"> <?php echo remove_junk($val['ra1_entr']); ?> a <?php echo remove_junk($val['ra2_entr']); ?></td>
    <td class="text-center"> <?php echo remove_junk($val['format_delive']); ?></td>
    <td class="text-center"> 
      <?php 
      if (remove_junk($val['box_sta_form']) === '1')
      echo'<span class="label label-success">'.$val['name_tipo'].'</span>';
      elseif (remove_junk($val['box_sta_form']) === '2')
      echo'<span class="label label-warning">'.$val['name_tipo'].'</span>';
      elseif (remove_junk($val['box_sta_form']) === '3')
      echo'<span class="label label-warning">'.$val['name_tipo'].'</span>';
      elseif (remove_junk($val['box_sta_form']) === '4')
      echo'<span class="label label-danger">'.$val['name_tipo'].'</span>';
      elseif (remove_junk($val['box_sta_form']) === '')
      echo '<span class="label label-danger">ERROR</span>';
      elseif (remove_junk($val['box_sta_form']) <> 'Otro')
      echo remove_junk($val['name_tipo']);;
      ?>
    </td>
    <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
    <td class="text-center"> <?php echo remove_junk($val['usadd']); ?></td>
    </td>
    </tr>
    <?php endforeach;?>		

    <?php 
    }else{?>

    <tr>
    <td colspan="13" align="center"><strong>No se han excluido formatos</strong></td>
    </tr>
    <?php } ?>
    </tbody>
  </table>
<?php endif;?>

<?php if($perm === '0'):?>
  <table class="table">
  <tr><th class="text-center" style="width: 30%;">Respuesta</th></tr>
  <tr>
  <td align = "center">
  <textarea style="color:red" name="sup-det" readonly="readonly" disabled placeholder="Escriba el Detalle de la Solicitud" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['det_sol_ent']);?></textarea>
  </td>
  </tr>
  </table>
<?php endif;?>

<table class="table table-bordered table-striped">
    <thead>
    <tr>
    <th class="text-center" style="width: 5%;">Total de folios:</th>
    </tr>
    </thead>
    <tbody>
    <?php 
    foreach ($cont_form_1 as $cont):
    $cont_data = remove_junk($cont['COUNT(*)']);
    endforeach;
    if($cont_data > 0){
    $n =  1;
    foreach ($result_4 as $val):
    ?>
    <tr>
    <td class="text-center"> <?php echo remove_junk($val['Total']); ?></td>
    </td>
    </tr>
    </tr>
    <?php endforeach;?>		
    <?php 
    }else{?>
    <tr>
    <td colspan="13" align="center"><strong>No se han Asignado Formatos</strong></td>
    </tr>
    <?php } ?>
    </tbody>
  </table> 

<table class="table"> <?php //Separador de Actas Excluidas o Dañadas ?>
    <tr><th class="text-center">Formatos excluidos:</th></tr>
    </table>
    </tr>
  </table>

  <?php //Actas Excluidas o Dañadas Parte mod ?>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
      <th class="text-center" style="width: 1%;">#</th>
      <th class="text-center" style="width: 5%;">Orden:</th>
      <th class="text-center" style="width: 5%;">T. Formato:</th>
      <th class="text-center" style="width: 5%;">Folio:</th>
      <th class="text-center" style="width: 5%;">Total:</th>
      <th class="text-center" style="width: 5%;">Estado:</th>
      <th class="text-center" style="width: 5%;">Ingreso:</th>
      <th class="text-center" style="width: 5%;">Ingreso:</th>
      <?php if($sup_rev['solu_ent'] === '1'):?>
      <th class="text-center" style="width: 1%;">Acciones:</th>
      <?php endif;?>
      </tr>
    </thead>
    <tbody>
      <?php 
      foreach ($cont_form_abn as $cont):
      $cont_data = remove_junk($cont['COUNT(*)']);
      endforeach;
      if($cont_data > 0){
      $n =  1;
      foreach ($result_abn as $val):
      ?>
      <tr>
      <td class="text-center"><?php echo $n++; ?></td>
      <td class="text-center"> <?php echo remove_junk($val['box_ord']); ?></td>
      <td class="text-center">
        <span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['format_name'])?></span>
      </td>
      <td class="text-center"> <?php echo remove_junk($val['ra1_entr']); ?></td>
      <td class="text-center"> <?php echo remove_junk($val['format_delive']); ?></td>
      <td class="text-center"> 
        <?php 
        if (remove_junk($val['box_sta_form']) === '1')
        echo'<span class="label label-success">'.$val['name_tipo'].'</span>';
        elseif (remove_junk($val['box_sta_form']) === '2')
        echo'<span class="label label-warning">'.$val['name_tipo'].'</span>';
        elseif (remove_junk($val['box_sta_form']) === '3')
        echo'<span class="label label-warning">'.$val['name_tipo'].'</span>';
        elseif (remove_junk($val['box_sta_form']) === '4')
        echo'<span class="label label-danger">'.$val['name_tipo'].'</span>';
        elseif (remove_junk($val['box_sta_form']) === '')
        echo '<span class="label label-danger">ERROR</span>';
        elseif (remove_junk($val['box_sta_form']) <> 'Otro')
        echo remove_junk($val['name_tipo']);;
        ?>
      </td>
      <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
      <td class="text-center"> <?php echo remove_junk($val['usadd']); ?></td>
      </td>

      <?php if($sup_rev['solu_ent'] === '1'):?>
        <td class="text-center">
        <a href="10-cancel_format_assign_report?id=<?php echo (int)$_GET['id'];?>&report=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Cancelar" data-toggle="tooltip">
        <span class="glyphicon-btn-s glyphicon-remove-circle"></span>
        </a>
        </td>
      </tr>
      <?php endif;?>
      <?php endforeach;?>		

      <?php 
      }else{?>
      <tr>
      <td colspan="13" align="center"><strong>No se han excluido formatos</strong></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>

<div class="div-contents">
  <table class="table table-bordered table-striped">
  <thead>
  <tr>
  <th class="text-center" style="width: 5%;">Total de folios excluidos:</th>
  </tr>
  </thead>
  <tbody>
  <?php 
  foreach ($cont_form_1 as $cont):
  $cont_data = remove_junk($cont['COUNT(*)']);
  endforeach;
  if($cont_data > 0){
  $n =  1;
    foreach ($result_4_exc as $val_2):
  ?>
  <tr>
  <td class="text-center"> <?php echo remove_junk($val_2['Total']); ?></td>
  </td>
  </tr>
  </tr>
  <?php endforeach;?>		
  <?php 
  }else{?>
  <tr>
  <td colspan="13" align="center"><strong>No se han Asignado folios</strong></td>
  </tr>
  <?php } ?>
  </tbody>
  </table> 
</div > <!-- div-contents -->

  <div class="div-contents">
  <table class="table table-bordered table-striped">
  <thead>
  <tr>
  <th class="text-center" style="width: 5%;">Total de folios para entrega:</th>
  </tr>
  </thead>
  <tbody>
  <?php 
  foreach ($cont_form_1 as $cont):
  $cont_data = remove_junk($cont['COUNT(*)']);
  endforeach;
  if($cont_data > 0){
  $n =  1;
  foreach ($result_4 as $val):
    foreach ($result_4_exc as $val_2):
  ?>
  <tr>
  <td class="text-center"> <?php echo remove_junk($val['Total']-$val_2['Total']); ?></td>
  </td>
  </tr>
  </tr>
  <?php endforeach;?>	
  <?php endforeach;?>		
  <?php 
  }else{?>
  <tr>
  <td colspan="13" align="center"><strong>No se han Asignado Formatos</strong></td>
  </tr>
  <?php } ?>
  </tbody>
  </table> 
</div > <!-- div-contents -->

  <?php if($perm === '0'):?>
  <table class="table">
  <td class="text-center" style="width: 10%;">
  <label for="fech-sol" class="control-label">Atendido el:</label>
  <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($sup_rev['fech_atend']);?>">
  </td>

  <td class="text-center" style="width: 10%;">
  <label for="fech-sol" class="control-label">Atendio:</label>
  <?php foreach ($see_usersatend as $see_atend): ?>
  <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php if (remove_junk(ucfirst($sup_rev['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($sup_rev['us_atend'])) <> '') echo remove_junk($see_atend['name']);?>">
  <?php endforeach; ?>
  </td>
  </table>
  <?php endif;?>

  <table class="table">
  <tr><th class="text-center" style="width: 30%;">Detalles antes de la entrega:</th></tr>
  <tr>
  <td align = "center">
  <textarea style="color:red" name="sup-det" readonly="readonly" disabled placeholder="Sin detalles" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['det_sol_prev']);?></textarea>
  </td>
  </tr>
  </table>

  <?php if($sup_rev['solu_ent'] === '4'): //Mostrar si esta entregado?>
  <table class="table">
  <tr><th class="text-center" style="width: 30%;">Detalles de la Entrega:</th></tr>
  <tr>
  <td align = "center">
  <textarea style="color:red" name="sup-det" readonly="readonly" disabled placeholder="Sin detalles" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['det_sol_ent']);?></textarea>
  </td>
  </tr>
  </table>
  <?php endif?>

  <table class="table">
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
  <a onclick="history.back()" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
  </td>
  <td class="text-center" style="width: 5%;">
  <a href="10-receipt_format_c?id=<?php echo (int)$_GET['id'];?>" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Impresión Reporte</a>
  </td>
  <td class="text-center" style="width: 5%;">
  <a class="btn btn-primary" href="10-control_ent"><img class="img-botton" src=".\libs\css\img\W\back.png">Entregas</a>
  </td>
    </tr>
  </Table>

</div>
</div>


<?php if($secure_dep === '1'): //1: Mostrar si el Departamento Sistemas o Encargado?>

  <?php //llamar Historial
    $count_log    = history_log_count($code_dat);
    $result_log   = history_log($code_dat);

    foreach ($count_log as $clog):
      $c_result = $clog['COUNT(*)'];
    endforeach;
  ?>

  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span>
      <span>Historial</span>
      </strong>
      </div>
      <div class="panel-body">
      

      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 1%;">N.o:</th>
            <th class="text-center" style="width: 1%;">identificador:</th>
            <th class="text-center" style="width: 10%;">Pagina:</th>
            <th class="text-center" style="width: 10%;">Tabla:</th>
            <th class="text-center" style="width: 10%;">Nombre clave:</th>
            <th class="text-center" style="width: 20%;">Datos:</th>
            <th class="text-center" style="width: 5%;">Codigo Seguimiento:</th>
            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
            <th class="text-center" style="width: 10%;">Fecha Log:</th>
            <th class="text-center" style="width: 10%;">Usuario:</th>
          </tr>
        </thead>
        <tbody>
          <?php 
            if($c_result > 0){
              $n =  1;
              foreach ($result_log as $res):
          ?>
          <tr>
            <td class="text-center"><?php echo $n++; ?></td>
            <td class="text-center"><?php echo remove_junk($res['id_log']); ?></td>
            <td class="text-center"><?php echo remove_junk($res['id_code']); ?></td>
            <td class="text-center"><?php echo remove_junk($res['page_log']); ?></td>
            <td class="text-center"><?php echo remove_junk($res['table_log']); ?></td>
            <td class="text-center"><?php echo remove_junk($res['name_log']); ?></td>
            <td class="text-center"><?php echo remove_junk($res['name_gene']); ?></td>
            <td class="text-center"><?php echo remove_junk($res['code_dat']); ?></td>
            <td class="text-center"><span class="label <?php echo $res['label_type'];?>"><?php echo $res['sta_rem'];?></span></td>
            <td class="text-center"><?php echo date_dayabc($res['first_mov_data']); ?> <?php echo read_date($res['first_mov_data']); ?></td>
            <td class="text-center"><?php echo date_dayabc($res['last_log']); ?> <?php echo read_date($res['last_log']); ?></td>
            <td class="text-center"><?php echo remove_junk($res['uslog']); ?></td>
          </tr>
          <?php endforeach; ?>
          <?php 
            
          }else{?>
          
          <tr>
            <td colspan="13" align="center"><strong>No cuenta con datos de historial</strong></td>
          </tr>
          <?php } ?>
        </tbody>
      </table> 


      </div>
    </div>
  </div>

<?php endif;?>



<?php include_once('layouts/footer.php'); ?>
