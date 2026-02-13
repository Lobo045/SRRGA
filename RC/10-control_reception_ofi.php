<?php defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Vista de datos de formatos';
  require_once('includes/load.php');
  page_require_level(9);
  $user             = current_user();
  $all_sta_form     = find_allactive('rc_status_delivery');
  $usermod          = $_SESSION["user_id"];
  $useradd          = $_SESSION["user_id"];

  $data_id        = $_GET['data'];
  $id_decry       = spec_cha_d($data_id);
  $data_int       = data_ofi_form($id_decry);
  $sup_rev        = assign_form_view('rc_format_process',$id_decry);
  $usnamesoli     = remove_junk(ucfirst($sup_rev['us_soli']));
  $usnameatend    = remove_junk(ucfirst($sup_rev['us_atend']));
  $see_usersatend = find_nameuser($usnameatend);
  $find_mail_one  = find_place_id((int)$sup_rev['ofi_sup'],(int)$sup_rev['mun_sup']);
  if(!$sup_rev){
  $session->msg("d","No se Encuentran los datos.");
  redirect('10-control_reception');}
?>

<?php foreach ($pla_ent as $plasub):?>
  <?php 
    $data_ofi = remove_junk($plasub['pla_ofi']);
    $data_mun = remove_junk($plasub['pla_mun_id']);
  ?>
<?php endforeach; ?>
<?php // Actualizacion
 if(isset($_POST['10-control_reception_ofi'])){
    $sup_revt = remove_junk($db->escape($_POST['sup-sol']));
    $sup_est  = remove_junk($db->escape($_POST['sup-est']));
    $a_id     = remove_junk($db->escape($sup_rev['id']));
    $date     = make_date();
    $a_1      = remove_junk($data_int['id']);
    $a_2      = remove_junk($data_int['tip_ent']);
    $a_3      = remove_junk($data_int['mounth_ent']);
    $a_4      = remove_junk($data_int['year_ent']);
    $a_5      = remove_junk($data_int['ofi_ent']);
    $a_6      = remove_junk($data_int['mun_ent']);
    $a_7      = remove_junk($data_int['pla_ent']);
    $a_8      = remove_junk($data_int['rep_ent']);
    $a_9      = remove_junk($data_int['solu_ent']);
    $a_10     = remove_junk($data_int['det_sol_ent']);
    $a_11     = remove_junk($data_int['fech_atend']);
    $a_12     = remove_junk($data_int['prio_ent']);
    $a_13     = remove_junk($data_int['tip_enc']);
    $a_14     = remove_junk($data_int['us_add']);
    $a_15     = remove_junk($data_int['us_soli']);
    $a_16     = remove_junk($data_int['us_enc']);
    $a_17     = remove_junk($data_int['us_mod']);
    $a_18     = remove_junk($data_int['us_atend']);
    $a_19     = remove_junk($data_int['urank']);
    $a_20     = remove_junk($data_int['us_are']);
    $a_21     = remove_junk($data_int['us_assign_mov']);
    $a_22     = remove_junk($data_int['active']);
    $a_23     = remove_junk($data_int['first_mov']);
    $a_24     = remove_junk($data_int['us_edit_delivery']);
    $a_25     = remove_junk($data_int['fech_edit_mov']);
    $a_26     = remove_junk($data_int['assign_mov']);
    $a_27     = remove_junk($data_int['last_mov']);
    $a_28     = remove_junk($data_int['delivery_tot']);
    $a_29     = remove_junk($data_int['delivery_norm']);
    $a_30     = remove_junk($data_int['delivery_abnorm']);
    $query    = "INSERT INTO rc_format_oficialia (";
    $query  .="id_rcfp,tip_ent,mounth_ent,year_ent,ofi_ent,mun_ent,pla_ent,rep_ent,solu_ent,det_sol_ent,fech_atend,
              prio_ent,tip_enc,us_add,us_soli,us_enc,us_mod,us_atend,urank,us_are,us_assign_mov,active,first_mov,
              us_edit_delivery,fech_edit_mov,assign_mov,last_mov,delivery_tot,delivery_norm,delivery_abnorm";
    $query  .=") VALUES (";
    $query  .=" '{$a_1}','{$a_2}','{$a_3}','{$a_4}','{$a_5}','{$a_6}','{$a_7}','{$a_8}','2','{$a_10}','{$a_11}',
                '{$a_12}','{$a_13}','{$a_14}','{$a_15}','{$a_16}','{$a_17}','{$a_18}','{$a_19}','{$a_20}','{$a_21}','{$a_22}','{$a_23}',
                '{$a_24}','{$a_25}','{$a_26}','{$a_27}','{$a_28}','{$a_29}','{$a_30}'";
    $query  .=")";
    if($db->query($query)){
      $UDR = update_delivery_to_receipt($a_1,$date,$useradd);
      $session->msg('s',"Se acepto la entrega. ");
      redirect('10-control_reception', false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('10-control_reception_ofi?data='.$data_id, false);
    }
  } 
?>

<?php include_once('layouts/header.php'); ?>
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
  <img class="img-tittle" src=".\libs\css\img\B\note.png">
  <span>Detalles de entrega de Formato</span>
  </strong>
      <div class="pull-right">
        <td style="width: 5%;">
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#Modalnote"><img class="img-botton" src=".\libs\css\img\W\note.png">Nota</button>
        <a class="btn btn-danger" href="10-control_reception"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
        </td>
      </div>
</div>

<?PHP//div Modal Nota?>
  <div class="modal fade" id="Modalnote" tabindex="-1" role="dialog" aria-labelledby="ModalnoteLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h3 class="modal-title" id="ModalnoteLabel">Anotacion 10-assign_forms</h3>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>1-Esta pendiente la funcionalidad de Cancelacion de formatos, este debe cancelar solo si no tiene asignado adelante del folio que se quiere cancelar.</p>
          <p>2-Pendiente de Modificar el Modal para informacion y advertencias.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
<?PHP//div Modal Nota?>

<?PHP//Form?>
  <form method="post" action="10-control_reception_ofi?data=<?php echo $data_id?>" class="clearfix" >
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

  <table class="table">
  <tr><th class="text-center" style="width: 30%;">Detalles de Entrega</th></tr>
  <tr>
  <td align = "center">
  <textarea style="color:red" name="sup-det" readonly="readonly" disabled placeholder="Escriba el Detalle de la Solicitud" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['rep_ent']);?></textarea>
  </td>
  </tr>
  </table>

  <?php //Definicion de Actas Entrega y Excluidas
    $condition    =  $id_decry; 
    $cont_form_1  =  count_forms_norm($condition);
    $cont_form_2  =  count_forms_other($condition);
    $result_1	    =  view_format_norm($condition);
    $result_2	    =  view_format_other($condition);
    $result_3	    =  view_format_final($condition);
    $result_4	    =  sum_format_final($condition);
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
    <th class="text-center" style="width: 5%;">T. Formato:</th>
    <th class="text-center" style="width: 5%;">Rango de Formatos:</th>
    <th class="text-center" style="width: 5%;">Total:</th>
    <th class="text-center" style="width: 5%;">Estado:</th>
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

  <table class="table table-bordered table-striped">
    <thead>
    <tr>
    <th class="text-center" style="width: 5%;">Total de formatos Entregados:</th>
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

  <table class="table">
  <td class="text-center" style="width: 10%;">
  <label for="fech-sol" class="control-label">Atendido el:</label>
  <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($sup_rev['fech_atend']);?>">
  </td>

  <td class="text-center" style="width: 10%;">
  <label for="fech-sol" class="control-label">Atendio:</label>
  <?php foreach ($see_usersatend as $see_atend): ?>
  <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php if (remove_junk(ucfirst($sup_rev['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($sup_rev['us_atend'])) <> '') echo remove_junk($see_atend['name'].' '.$see_atend['ap_pat'].' '.$see_atend['ap_mat'] );?>">
  <?php endforeach; ?>
  </td>
  </table>


  <table class="table">
  <td class="text-center" style="width: 40%;">
  </td>

  <td class="text-center" style="width: 5%;">
  <a class="btn btn-danger" href="10-control_reception"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
  </td>

  <td class="text-center" style="width: 5%;">
  <?PHP//Botton Modal?>
  <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar Entrega</button>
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
  <h4>Es la informacion Correcta?</h4>
  </tr>
  </table>

  <table class="table table-bordered table-striped">
    <thead>
    <tr>
    <th class="text-center" style="width: 1%;">#</th>
    <th class="text-center" style="width: 5%;">T. Formato:</th>
    <th class="text-center" style="width: 5%;">Total:</th>
    </tr>
    </thead>
    <tbody>
    <?php 
    foreach ($cont_form_1 as $cont):
    $cont_data = remove_junk($cont['COUNT(*)']);
    endforeach;
    if($cont_data > 0){
    $n =  1;
    foreach ($result_3 as $val):
    ?>
    <tr>
    <td class="text-center" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo $n++; ?></td>
    <td class="text-center" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['format_name']); ?></td>
    <td class="text-center" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['Total']); ?></td>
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

  <table class="table table-bordered table-striped">
    <thead>
    <tr>
    <th class="text-center" style="width: 5%;">Total de formatos de entrega:</th>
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

  </div>
  <div class="modal-footer">
  <button type="button" class="btn btn-danger" data-dismiss="modal"><img class="img-botton" src=".\libs\css\img\W\cancel.png">Cancelar</button>
  <button type="submit" name="10-control_reception_ofi" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
  </div>
  </div>
  </div>
  </div>
  </form>
<?PHP//Form?>

</div>
</div>

<?php include_once('layouts/footer.php'); ?>
