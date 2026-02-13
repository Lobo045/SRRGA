<?php defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Asignacion de Formatos';
  require_once('includes/load.php');
  page_require_level(9);
  $id               = $_GET['id'];
  $user             = current_user();
  $area             = remove_junk(ucfirst($user['user_dept']));
  $all_sta_form     = find_allactive('rc_status_delivery');
  $sup_rev          = assign_form_view('rc_format_process',(int)$_GET['id']);
  $sup_solu         = remove_junk(ucfirst($sup_rev['solu_ent']));
  $find_mail_one    = find_place_id((int)$sup_rev['ofi_sup'],(int)$sup_rev['mun_sup']);
  $usermod          = $_SESSION["user_id"];
  $usnamesoli       = remove_junk(ucfirst($sup_rev['us_soli']));
  $usnameatend      = remove_junk(ucfirst($sup_rev['us_atend']));
  $pla_ent          = remove_junk($db->escape($_POST['sup-pla']));
  $pla_ent          = place_inf($pla_ent);
  $view_form_1      = view_form_1(0);
  $useradd          = $_SESSION["user_id"];
  $code_dat         = remove_junk(ucfirst($sup_rev['code_dat']));

  //Definicion de Actas Entrega y Excluidas
  $condition    =  $_GET['id']; 
  $cont_form_1  =  count_forms_norm($condition);
  $result_1	    =  view_format_norm($condition);


  $result_2	    =  view_format_other($condition); //Borrado
  $cont_form_2  =  count_forms_other($condition); //Borrado
  $result_4	    =  sum_format_final($condition); //Borrado

  $cont_form_abn  =  count_forms_abn($condition);
  $result_abn	    =  view_format_abn($condition);
  $result_abn_2	  =  sum_format_final_abn($condition);

  foreach ($result_4 as $val):
  $tot_formats_d = remove_junk($val['Total']);
  endforeach;
  foreach ($result_abn_2 as $val_abn):
    $format_abn_d = remove_junk($val_abn['Total']);
  endforeach;
  $format_norm_d = $tot_formats_d-$format_abn_d;


  $result_3	    =  view_format_final($condition);


  if(!$sup_rev){
  $session->msg("d","No se Encuentran los datos.");
  redirect('10-control_ent');}

  if ($sup_solu === '1')
  echo'';
  elseif ($sup_solu === '2')
  echo'';
  elseif ($sup_solu === '3')
  echo'';
  elseif ($sup_solu === '4')
  redirect('10-view_forms?id='.$sup_rev['id'], false);

  if ($sup_rev['solu_ent'] === '1')
  $sup_est = '2';// Cambiar a en Proceos
  elseif ($sup_rev['solu_ent'] === '2')
  $sup_est = '4';// Cambiar a Entregado , Debe quedar en 2, se pone en 10 en lo que se arregla la 3° parte
  elseif ($sup_rev['solu_ent'] === '3')
  echo'';
  elseif ($sup_rev['solu_ent'] === '6')
  $sup_est = '2';// Cambiar a en Proceos
  elseif ($sup_rev['solu_ent'] === '4')
  redirect('10-view_forms?id='.$sup_rev['id'], false);
?>

<?php // Actualizacion
 if(isset($_POST['10-assign_forms'])){

  if($sup_rev['solu_ent'] === '1'){//Si es Nuevo Ingreso
    $req_fields = array('sup-prev');
    validate_fields($req_fields);
    if(empty($errors)){
      $sup_prev     = remove_junk($db->escape($_POST['sup-prev']));
      $a_id         = remove_junk($db->escape($sup_rev['id']));
      $f_mov         = remove_junk($db->escape($sup_rev['first_mov']));
      $date         = make_date();
      $log_data = ("$sup_prev/$sup_est/$useradd/$date/$tot_formats_d/$format_norm_d/$format_abn_d/Proceso atendido./$code_dat");
      $query        = "UPDATE rc_format_process SET";
      $query        .=" det_sol_prev ='{$sup_prev}',solu_ent ='{$sup_est}',us_atend ='{$useradd}',fech_atend ='{$date}',delivery_tot ='{$tot_formats_d}',delivery_norm ='{$format_norm_d}',delivery_abnorm ='{$format_abn_d}',code_dat='{$code_dat}',last_mov='{$date}'";
      $query        .=" WHERE (id ='{$sup_rev['id']}' and solu_ent IN (1,2,3,6) and active = '1');";
      $result       = $db->query($query);
      if($result && $db->affected_rows() === 1){
        $update_delivery = update_delivery_data($a_id,$sup_est,$useradd);
        $log = log_alm('rc_format_process','10-assign_forms','Proceso atendido (Normal)',$a_id,$date,$log_data,$useradd,$sup_est,$f_mov,$code_dat);
        $session->msg('s',"El Registro se Actualizo. ");
        redirect('10-control_ent.php', false);
      } else {
        $session->msg('d',' Lo siento, Actualización falló.');
        redirect('10-assign_forms.php?id='.$sup_rev['id'], false);
      }
    } else{
    $session->msg("d", $errors);
    redirect('10-assign_forms.php?id='.$sup_rev['id'], false);
    }
  }

 if($sup_rev['solu_ent'] === '2'){//Si esta en Proceso
    $req_fields = array('sup-sol','sup-ipactive');
    validate_fields($req_fields);
    if(empty($errors)){
    foreach ($result_1 as $val):
      $select_type = $val['format_entr'];
      if($select_type === '1' or $select_type === '2'){

        $ofi_ent = $val['ofi_entr'];
        $mun_ent = $val['mun_entr'];
        $pla_ent = $val['pla_entr'];
        $restantes = $val['format_delive'];
        $id_now = $val['id'];
        $process = 0;
        
        $query2        = "INSERT INTO format_key (id_fo_pro, ofi_ent, mun_ent, pla_ent, restantes, process, select_type , last_move)";
        $query2        .=" VALUES ";
        $query2        .=" ('{$id_now}', '{$ofi_ent}', '{$mun_ent}', '{$pla_ent}', '{$restantes}', '{$process}', '{$select_type}', CURRENT_TIMESTAMP);";
        $result2       = $db->query($query2);
              ?>
      <?php
      }
    endforeach;
    $sup_revt     = remove_junk($db->escape($_POST['sup-sol']));
    $a_id         = remove_junk($db->escape($sup_rev['id']));
    $f_mov         = remove_junk($db->escape($sup_rev['first_mov']));
    $sup_firm     = remove_junk($db->escape($_POST['sup-ipactive']));
    $date         = make_date();
    $log_data = ("$sup_revt/$sup_est/$useradd/$date/$sup_firm/Proceso de Entrega Completa/$code_dat");
    $query        = "UPDATE rc_format_process SET";
    $query        .=" det_sol_ent ='{$sup_revt}',solu_ent ='{$sup_est}',us_atend ='{$useradd}',fech_atend ='{$date}',firm_ent='{$sup_firm}',code_dat='{$code_dat}',last_mov='{$date}'";
    $query        .=" WHERE (id ='{$sup_rev['id']}' and solu_ent IN (1,2,3) and active = '1');";
    $result       = $db->query($query);
  

    if($result && $db->affected_rows() === 1){
      $update_delivery = update_delivery_data($a_id,$sup_est,$useradd);
      $log = log_alm('rc_format_process','10-assign_forms','Proceso de Entrega Completa',$a_id,$date,$log_data,$useradd,$sup_est,$f_mov,$code_dat);
      $session->msg('s',"El Registro se Actualizo. ");
      redirect('10-control_ent.php', false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('10-assign_forms.php?id='.$sup_rev['id'], false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('10-assign_forms.php?id='.$sup_rev['id'], false);
    }
  }

  if($sup_rev['solu_ent'] === '6'){//Si fue editado
    $req_fields = array('sup-prev');
    validate_fields($req_fields);
    if(empty($errors)){
      $sup_prev     = remove_junk($db->escape($_POST['sup-prev']));
      $a_id         = remove_junk($db->escape($sup_rev['id']));
      $f_mov         = remove_junk($db->escape($sup_rev['first_mov']));
      $date         = make_date();
      $log_data = ("$sup_prev/$sup_est/$useradd/$date/$tot_formats_d/$format_norm_d/$format_abn_d/Proceso atendido (Editado)./$code_dat");
      $query        = "UPDATE rc_format_process SET";
      $query        .=" det_sol_prev ='{$sup_prev}',solu_ent ='{$sup_est}',us_atend ='{$useradd}',fech_atend ='{$date}',delivery_tot ='{$tot_formats_d}',delivery_norm ='{$format_norm_d}',delivery_abnorm ='{$format_abn_d}',code_dat='{$code_dat}',last_mov='{$date}'";
      $query        .=" WHERE (id ='{$sup_rev['id']}' and solu_ent IN (6) and active = '1');";
      $result       = $db->query($query);
      if($result && $db->affected_rows() === 1){
        $update_delivery = update_delivery_data($a_id,$sup_est,$useradd);
        $log = log_alm('rc_format_process','10-assign_forms','Proceso atendido (Editado)',$a_id,$date,$log_data,$useradd,$sup_est,$f_mov,$code_dat);
        $session->msg('s',"El Registro se Actualizo. ");
        redirect('10-control_ent.php', false);
      } else {
        $session->msg('d',' Lo siento, Actualización falló.');
        redirect('10-assign_forms.php?id='.$sup_rev['id'], false);
      }
    } else{
    $session->msg("d", $errors);
    redirect('10-assign_forms.php?id='.$sup_rev['id'], false);
    }
  }

}
?>

<?php include_once('layouts/header.php'); ?>
<script>
		function habilitar1(value)
		{
			if(value==true)
			{
				// habilitamos
				document.getElementById("ipadm").disabled=false;
			}else if(value==false){
				// deshabilitamos
				document.getElementById("ipadm").disabled=true;
			}
		}
</script>

<div class="row">
  <div class="col-md-12">
  <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-heading">
<strong>
<span class="glyphicon-panel glyphicon-list-alt"></span>
<span>Solicitud entrega de Formato</span>
</strong>
<?PHP//div pull-right?>
<div class="pull-right">
    <td style="width: 5%;">
    <a href="10-control_ent" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Entregas</a>
    </td>
  </div>
<?PHP//div pull-right?>
</div>

<?PHP//Form?>
  <form method="post" action="10-assign_forms.php?id=<?php echo (int)$sup_rev['id'] ?>" class="clearfix" >
  <table class="table">
  <tr><th class="text-center">Datos para Asignacion:</th></tr>
  </table>

  <table class="table"><?PHP//Tabla con Solicitud, Ubicacion Encargado de Lugar y Solicitado?>
  </tr>
    <td class="text-center" style="width: 7%;">
    <label class="control-label">Solicitud:</label>
    <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Numero de Solicitud" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['id']);?>" required>
    </td>

    <td class="text-center" style="width: 15%;">
    <label class="control-label">Ubicacion:</label>
    <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Ubicacion" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['place']);?>" required>
    </td>

    <td class="text-center" style="width: 15%;">
    <label class="control-label">Encargado de Lugar:</label>
    <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Ubicacion" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['usenc']);?>" required>
    </td>

    <td class="text-center" style="width: 20%;">
    <label class="control-label">Solicitado por:</label>
    <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Solicitante" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['ussoli']);?>" required>
    </td>
  </tr>
  </table>

  <table class="table"><?PHP//Tabla con Fecha de Ingreso y Ingreso Usuario?>
  <tr>
    <td class="text-center" style="width: 15%;">
    <label for="fech-sol" class="control-label text-center">Fecha de Ingreso:</label>
    <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($sup_rev['first_mov']);?>">
    </td>

    <td class="text-center" style="width: 10%;">
    <label for="fech-sol" class="control-label">Ingreso:</label>
      <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo remove_junk($sup_rev['usadd']);?>">
    </td>
  </tr>
  </table>

  <table class="table"><?PHP//Tabla Separacion de datos de contacto en Ubicacion?>
  <tr><th class="text-center">Datos de Contacto:</th></tr>
  <?php $contact = view_contact_user($sup_rev['ofi_ent'],$sup_rev['mun_ent']);?>
  </table>

  <table class="table"><?PHP//Tabla Contactos de las Ubicaciones.?>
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

  <table class="table"><?PHP//Tabla con Correo, Correo de Titular?>
  <tr>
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

  <table class="table"><?PHP//Tabla Con separador Detalles o Extras?>
    <tr><th class="text-center" style="width: 30%;">Detalles o extras:</th></tr>
    <tr>
    <td align = "center">
    <textarea style="color:red" name="sup-det" readonly="readonly" disabled placeholder="Escriba el Detalle de la Solicitud" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['rep_ent']);?></textarea>
    </td>
    </tr>
  </table>

  <?php if($sup_rev['solu_ent'] === '1'):?><?PHP// Botones de Formatos si es Nuevo?>
    <table class="table">
      <tr>
      <th class="text-center" style="width: 10%;">Formatos</th>
      </tr>
    </table>
    <table class="table">
      <td class="text-center">
      <?php foreach ($view_form_1 as $vform):?>
      <a href="10-entrega_formato?sef=<?php echo (int)$_GET['id'];?>&form=<?php echo (int)$vform['id'];?>" class="btn <?php echo $vform['btn_type'];?>"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span><?php echo remove_junk($vform['format_name']);?></a>
      <?php endforeach; ?>
      </td>
    </table>
  <?php endif?>

  <?php if($sup_rev['solu_ent'] === '6'):?><?PHP// Botones de Formatos si es Editado?>
    <table class="table">
      <tr>
      <th class="text-center" style="width: 10%;">Formatos</th>
      </tr>
    </table>
    <table class="table">
      <td class="text-center">
      <?php foreach ($view_form_1 as $vform):?>
      <a href="10-entrega_formato?sef=<?php echo (int)$_GET['id'];?>&form=<?php echo (int)$vform['id'];?>" class="btn <?php echo $vform['btn_type'];?>"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span><?php echo remove_junk($vform['format_name']);?></a>
      <?php endforeach; ?>
      </td>
    </table>
  <?php endif?>

  <table class="table"> <?php //Tabla Separador Actas Entrega ?>
  <tr><th class="text-center">Actas de Entrega:</th></tr>
  </table>
  </tr>
  </table>

  <?php //Actas de Entrega ?>
  <table class="table table-bordered table-striped">
    <thead>
    <tr>
    <th class="text-center" style="width: 1%;">#</th>
    <th class="text-center" style="width: 5%;">Orden:</th>
    <th class="text-center" style="width: 5%;">Caja:</th>
    <th class="text-center" style="width: 5%;">T. Formato:</th>
    <th class="text-center" style="width: 5%;">Rango de Formatos:</th>
    <th class="text-center" style="width: 5%;">Total:</th>
    <th class="text-center" style="width: 5%;">Estado:</th>
    <th class="text-center" style="width: 5%;">Ingreso:</th>
    <th class="text-center" style="width: 5%;">Ingreso:</th>
    <?php if($sup_rev['solu_ent'] === '1'):?>
    <th class="text-center" style="width: 1%;">Acciones:</th>
    <?php endif;?>
    <?php if($sup_rev['solu_ent'] === '6'):?>
    <th class="text-center" style="width: 1%;">Acciones:</th>
    <?php endif;?>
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
    <td class="text-center"> <?php echo remove_junk($val['box_entr']); ?></td>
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

    <?php if($sup_rev['solu_ent'] === '1'):?>
      <td class="text-center">
      <?php foreach ($blbuc as $val_2): ?>
        <?php if(remove_junk($val['id']) === remove_junk($val_2['id'])):?> 
          <a href="10-edit_format_assign?id=<?php echo (int)$_GET['id'];?>&delivery=<?php echo (int)$val['id'];?>" class="btn btn-danger btn-xs"  title="Cancelar" data-toggle="tooltip">
          <span class="glyphicon-btn-s glyphicon-remove-circle"></span>
          </a>
        <?php endif;?>
        <?php if(remove_junk($val['id']) <> remove_junk($val_2['id'])):?> 
          <a href="10-view_format_assign.php?id=<?php echo (int)$_GET['id'];?>&delivery=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="ver" data-toggle="tooltip">
          <span class="glyphicon-btn-s glyphicon-search"></span>
          </a>
        <?php endif;?>

        <a href="10-entrega_formato_abn?sef=<?php echo (int)$_GET['id'];?>&form=<?php echo (int)$val['format_entr'];?>&delivery=<?php echo (int)$val['id'];?>" class="btn btn-danger btn-xs"  title="Reporte Anomalia" data-toggle="tooltip">
        <span class="glyphicon-btn-s glyphicon-minus"></span>
        </a>

      <?php endforeach;?>
      </td>
    <?php endif;?>


    <?php if($sup_rev['solu_ent'] === '6'):?>
      <td class="text-center">
      <?php foreach ($blbuc as $val_2): ?>
        <?php if(remove_junk($val['id']) === remove_junk($val_2['id'])):?> 
          <a href="10-edit_format_assign?id=<?php echo (int)$_GET['id'];?>&delivery=<?php echo (int)$val['id'];?>" class="btn btn-danger btn-xs"  title="Cancelar" data-toggle="tooltip">
          <span class="glyphicon-btn-s glyphicon-remove-circle"></span>
          </a>
        <?php endif;?>
        <?php if(remove_junk($val['id']) <> remove_junk($val_2['id'])):?> 
          <a href="10-view_format_assign.php?id=<?php echo (int)$_GET['id'];?>&delivery=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="ver" data-toggle="tooltip">
          <span class="glyphicon-btn-s glyphicon-search"></span>
          </a>
        <?php endif;?>

        <a href="10-entrega_formato_abn?sef=<?php echo (int)$_GET['id'];?>&form=<?php echo (int)$val['format_entr'];?>&delivery=<?php echo (int)$val['id'];?>" class="btn btn-danger btn-xs"  title="Reporte Anomalia" data-toggle="tooltip">
        <span class="glyphicon-btn-s glyphicon-minus"></span>
        </a>

      <?php endforeach;?>
      </td>
    <?php endif;?>


    <?php endforeach;?>		

    <?php }else{ ?>
      <tr>
      <td colspan="13" align="center"><strong>No se han asignado formatos</strong></td>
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
      <th class="text-center" style="width: 5%;">Caja:</th>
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
      <td class="text-center"> <?php echo remove_junk($val['box_entr']); ?></td>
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

  <?php //Tabla Botones ?>
  <table class="table">
  <td class="text-center" style="width: 40%;">
  </td>

  <td class="text-center" style="width: 5%;">
    <a href="10-control_ent" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Entregas</a>
  </td>

  <?php if($sup_rev['solu_ent'] === '1'): ?> <?php //Mostrar si esta en Abierto ?>
  <td class="text-center" style="width: 5%;">
  <a href="10-receipt_format_a?id=<?php echo (int)$_GET['id'];?>" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Impresión de revision para oficial</a>
  </td>
  <?php endif?>

  <?php if($sup_rev['solu_ent'] === '6'): ?> <?php //Mostrar si esta en Abierto ?>
  <td class="text-center" style="width: 5%;">
  <a href="10-receipt_format_a?id=<?php echo (int)$_GET['id'];?>" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Impresión para Revision</a>
  </td>
  <?php endif?>

  <?php if($sup_rev['solu_ent'] === '2'): ?> <?php //Mostrar si esta en Proceso ?>
    <?php if($sup_rev['solu_ent'] === '0'): //Bloqueo Boton?>
    <td class="text-center" style="width: 5%;">
  <a class="btn btn-danger" href="x"><span class="glyphicon-btn-xl glyphicon-remove-circle"></span>Cancelar Entrega (En Proceso)</a>
  </td>
  <?php endif?>

  <td class="text-center" style="width: 5%;">
  <a href="10-receipt_format_b?id=<?php echo (int)$_GET['id'];?>" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Impresión para Firma</a>
  </td>
  <?php endif?>

  <td class="text-center" style="width: 5%;">
  <?PHP//Botton Modal?>
  <?php if($sup_rev['solu_ent'] === '1'): //Mostrar si esta abierto?>
    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Guardar datos de entrega</button>
  <?php endif?>

  <?php if($sup_rev['solu_ent'] === '6'): //Mostrar si esta en proceso?>
    <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Procesar</button>
  <?php endif?>

  <?php if($sup_rev['solu_ent'] === '2'): //Mostrar si esta en proceso?>
    <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Finalizar</button>
  <?php endif?>
  </td>
  </tr>
  </Table>

  <?PHP//div Modal Entrega?>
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
    <?php if($sup_rev['solu_ent'] === '1'): //Mostrar si esta abierto?>
    <h4>Es la informacion Correcta?, se procedera a poner la entrega en Proceso.</h4>
    <?php endif?>
    <?php if($sup_rev['solu_ent'] === '6'): //Mostrar si esta Editado?>
    <h4>Es la informacion Correcta?, se procedera a poner la entrega en Proceso. (EDITADO)</h4>
    <?php endif?>
    <?php if($sup_rev['solu_ent'] === '2'): //Mostrar si esta en proceso?>
    <h4>Es la informacion Correcta?, se procedera a Completar la Entrega.</h4>
    <?php endif?>
    </tr>
    </table>

    <table class="table table-bordered table-striped">
    
      <?php 
      foreach ($cont_form_1 as $cont):
      $cont_data = remove_junk($cont['COUNT(*)']);
      endforeach;
      if($cont_data > 0){
      $n =  1;
      foreach ($result_3 as $val):?>
      <?php endforeach;?>
      <thead>
      <tr>
      <th class="text-center" style="width: 1%;">#</th>
      <th class="text-center" style="width: 5%;">T. Formato:</th>
      <th class="text-center" style="width: 5%;">Total:</th>
      </tr>
      </thead>
      <?php foreach ($result_3 as $val):?>
      <tbody>
      <tr>
      <td class="text-center" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo $n++; ?></td>
      <td class="text-center" style="background-color:<?php echo remove_junk($val['color_type'])?>;"> <?php echo remove_junk($val['format_name']); ?></td>
      <td class="text-center" style="background-color:<?php echo remove_junk($val['color_type'])?>;"> <?php echo remove_junk($val['Total']); ?></td>
      </td>
      </tr>
      </tr>
      </tbody>
      <?php endforeach;?>		

      <?php 
      }else{?>
      <thead>
      <tr>
      <th class="text-center" style="width: 5%;">Sin Asignar:</th>
      </tr>
      </thead>
      <td class="text-center"><strong>No se han Asignado Formatos</strong></td>

      <?php } ?>
    </table> 

    <table class="table table-bordered table-striped">
    <?php 
        foreach ($cont_form_1 as $cont):
        $cont_data = remove_junk($cont['COUNT(*)']);
        endforeach;
        if($cont_data > 0){
        $n =  1;
        foreach ($result_4 as $val):
        $format_norm = remove_junk($val['Total']);
      ?>
      <thead>
      <tr>
      <th class="text-center" style="width: 5%;">Total de Formatos Asignados:</th>
      <th class="text-center" style="width: 5%;">Formatos Excluidos:</th>
      </tr>
      </thead>
      <tbody>
      <td class="text-center"> <?php echo remove_junk($val['Total']); ?></td>
      <?php endforeach;?>		
      <?php 
      }else{?>
      <td colspan="13" align="center"><strong>No se han Asignado Formatos</strong></td>
      <?php } ?>

      <?php 
        foreach ($cont_form_abn as $cont):
        $cont_data = remove_junk($cont['COUNT(*)']);
        endforeach;
        if($cont_data > 0){
        $n =  1;
        foreach ($result_abn_2 as $val_abn):
        $format_abn = remove_junk($val_abn['Total']);
      ?>
      <td class="text-center"> <?php echo remove_junk($val_abn['Total']); ?></td>
      </td>
      </tr>
      </tr>
      <?php endforeach;?>		
      <?php 
      }else{?>
      <td class="text-center"><strong>No se han Asignado Formatos</strong></td>
      </td>
      </tr>
      </tr>
      <?php } ?>
      </tbody>
    </table> 

    <table class="table table-bordered table-striped">
      <thead>
      <tr>
      <th class="text-center" style="width: 5%;">Total de Formatos para Entregar:</th>
      </tr>
      </thead>
      <tbody>
      <?php 
      $tot_formats = $format_norm-$format_abn;
      if($tot_formats > 0){
      $n =  1;
      ?>
      <tr>
      <td class="text-center"> <?php echo $format_norm-$format_abn; ?></td>
      </td>
      </tr>
      </tr>
      <?php 
      }else{?>
      <tr>
      <td colspan="13" align="center"><strong>No se han Asignado Formatos</strong></td>
      </tr>
      <?php } ?>
      </tbody>
    </table> 

    <?php if($sup_rev['solu_ent'] === '1'): ?>
      <table class="table">
    <tr><th class="text-center" style="width: 30%;">Anotaciones Pre-Entrega:</th></tr>
    <tr>
    <td align = "center">
    <p><span id="counted"></span></p>
    <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-prev" placeholder="Anote detalles para Pre-Entrega" rows="2" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['det_sol_prev']);?></textarea>
    </td>
    </tr>
    </table>
    <?php endif?>

    <?php if($sup_rev['solu_ent'] === '6'): ?>
      <table class="table">
    <tr><th class="text-center" style="width: 30%;">Anotaciones Pre-Entrega:</th></tr>
    <tr>
    <td align = "center">
    <p><span id="counted"></span></p>
    <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-prev" placeholder="Anote detalles para Pre-Entrega" rows="2" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['det_sol_prev']);?></textarea>
    </td>
    </tr>
    </table>
    <?php endif?>
  </div>

    <?php if($sup_rev['solu_ent'] === '2'):?>
      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Anotaciones Pre-Entrega:</th></tr>
      <tr>
      <td align = "center">
      <textarea type="text" name="sup-view" placeholder="Sin anotaciónes de pre-entrega" rows="2" cols="120" maxlength="300" autocomplete="off" Disabled><?php echo remove_junk($sup_rev['det_sol_prev']);?></textarea>
      </td>
      </tr>
      </table>

      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Anotaciones de Entrega:</th></tr>
      <tr>
      <td align = "center">
      <p><span id="counted"></span></p>
      <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-sol" placeholder="Detalles de entrega" rows="2" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['det_sol_ent']);?></textarea>
      </td>
      </tr>
      </table>
    <?php endif?>

    <?php if($sup_rev['solu_ent'] === '1'):?>
      <div class="modal-footer">
      <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove-circle"></span>Cancelar</button>
      <button type="submit" name="10-assign_forms" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Procesar para Firma</button>
      </div>
    <?php endif?>

    <?php if($sup_rev['solu_ent'] === '6'):?>
      <div class="modal-footer">
      <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove-circle"></span>Cancelar</button>
      <button type="submit" name="10-assign_forms" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Procesar para Firma</button>
      </div>
    <?php endif?>

    <?php if($sup_rev['solu_ent'] === '2'):?>
    <table class="table">
    <tr><th  class="text-center" style="width: 30%; background-color:#f1e781;"><h3>Cuenta con la Hoja Firmada?</h3>
      <h4 style="color:#b1413f";>Nota: recuerde que para finalizar la entrega se requiere la hoja firmada por el responsable.</h4>
        <a href="10-receipt_format_b?id=<?php echo (int)$_GET['id'];?>" class="btn btn-danger" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Impresión para Firma</a>
    </th>
    </tr>


      <tr>
        <td class="text-center" style="width: 5%;">
          <label for="sagreg_activeact_1" class="control-label">Si, cuento con la hoja firmada:</u></label>
          <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="sup-ipactive" value='1'>
        </td>
      </tr>
    </table>

    <div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove-circle"></span>Cancelar</button>
    <button type="submit" name="10-assign_forms" id="ipadm" disabled class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Finalizar Entrega</button>
    </div>
    <?php endif?>

    </div>
    </div>
    </div>
  <?php //Fin Modal ?>
  </form>
<?PHP//Form?>

</div>
</div>

<?php include_once('layouts/footer.php'); ?>
