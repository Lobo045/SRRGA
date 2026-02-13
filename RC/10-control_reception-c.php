<?php defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Asignacion de Formatos';
  require_once('includes/load.php');
  page_require_level(9);
  $user             = current_user();
  $all_sta_form     = find_allactive('rc_status_delivery');
  $usermod          = $_SESSION["user_id"];
  $see_usersatend   = find_nameuser($usnameatend);
  $pla_ent          = remove_junk($db->escape($_POST['sup-pla']));
  $pla_ent          = place_inf($pla_ent);
  $view_form_1      = view_form_1(1);
  $useradd          = $_SESSION["user_id"];


  $data_id        = $_GET['data'];
  $id_decry       = spec_cha_d($data_id);


  $sup_rev          = assign_form_view_ofi($id_decry);
  $sup_solu         = remove_junk(ucfirst($sup_rev['solu_ent']));
  $sup_ofi          = remove_junk(ucfirst($sup_rev['id_rcfp']));//Encontrar Registros de rc_format_oficialia a rc_format_delivery 
  $find_mail_one    = find_place_id((int)$sup_rev['ofi_sup'],(int)$sup_rev['mun_sup']);
  $usnamesoli       = remove_junk(ucfirst($sup_rev['us_soli']));
  $usnameatend      = remove_junk(ucfirst($sup_rev['us_atend']));


  if(!$sup_rev){
  $session->msg("d","No se Encuentran los datos.");
  redirect('10-control_reception');}
?>

<?php
  //if ($sup_solu === '1')
  //echo'';
  //elseif ($sup_solu === '2')
  //echo'';
  //elseif ($sup_solu === '3')
  //echo'';
  //elseif ($sup_solu === '4')
  //redirect('10-view_forms?id='.$sup_rev['id'], false);
?>

<?php foreach ($pla_ent as $plasub):?>
  <?php 
    $data_ofi = remove_junk($plasub['pla_ofi']);
    $data_mun = remove_junk($plasub['pla_mun_id']);
  ?>
<?php endforeach; ?>

<?php // Actualizacion
 if(isset($_POST['10-control_reception-b'])){
   $req_fields = array('sup-sol','sup-est');
   validate_fields($req_fields);
   if(empty($errors)){
    $sup_revt     = remove_junk($db->escape($_POST['sup-sol']));
    $sup_est      = remove_junk($db->escape($_POST['sup-est']));
    $a_id         = remove_junk($db->escape($sup_rev['id']));
    $date         = make_date();
    $query        = "UPDATE x SET";
    $query        .=" det_sol_ent ='{$sup_revt}',solu_ent ='{$sup_est}',us_atend ='{$useradd}',fech_atend ='{$date}'";
    $query        .=" WHERE (id ='{$sup_rev['id']}' and solu_ent IN (2,3,4,6,7) and active = '1');";
    $result       = $db->query($query);
    if($result && $db->affected_rows() === 1){
      $update_delivery = update_delivery_data($a_id,$sup_est,$useradd);
      $session->msg('s',"El Registro se Actualizo. ");
      redirect('10-control_reception', false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('10-control_reception-b.php?data='.$data_id, false);
    }
  } else{
  $session->msg("d", $errors);
  redirect('10-control_reception-b.php?data='.$data_id, false);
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
    <div class="panel-format-neutral clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span>
      <span>Formatos</span>
      </strong>

      <?PHP//div pull-right?>
        <div class="pull-right">
          <td style="width: 5%;">
          <a href="10-control_reception" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Recepción</a>
          </td>
        </div>
      <?PHP//div pull-right?>
    </div>

    <?PHP//Form?>
    <form method="post" action="10-control_reception-b.php?data=<?php echo (int)$sup_rev['id'] ?>" class="clearfix" >
      <table class="table">
        <tr><th class="text-center">Datos para Asignacion:</th></tr>
      </table>
      <table class="table">
        </tr>
          <td class="text-center" style="width: 7%;">
          <label class="control-label">Solicitud:</label>
            <p class="form-view"><?php echo remove_junk($sup_rev['id']);?></p>
          </td>
          <td class="text-center" style="width: 15%;">
          <label class="control-label">Ubicacion:</label>
            <p class="form-view"><?php echo remove_junk($sup_rev['place']);?></p>
          </td>
          <td class="text-center" style="width: 20%;">
          <label class="control-label">Solicitado por:</label>
            <p class="form-view"><?php echo remove_junk($sup_rev['ussoli']);?></p>
          </td>
          <td class="text-center" style="width: 15%;">
          <label for="fech-sol" class="control-label text-center">Solicitud Ingresada el:</label>
            <p class="form-view"><?php echo read_date($sup_rev['first_mov']);?></p>
          </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center">Datos de entrega:</th></tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 7%;">
            <label class="control-label">Identificador:</label>
            <p class="form-view"><?php echo remove_junk($sup_rev['id']);?></p>
          </td>
          <td class="text-center" style="width: 7%;">
          <label class="control-label">Sub-Solicitud:</label>
            <p class="form-view"><?php echo remove_junk($sup_rev['id_rcfp']);?></p>
          </td>
        </tr>
      </table>

      <?php //Definicion de Actas Entrega y Excluidas
        $condition   = $sup_ofi; 
        $cont_form_1 = count_forms_norm($condition);
        $cont_form_2 = count_forms_other($condition);
        $result_1	   = view_format_norm($condition);
        $result_2	   = view_format_other($condition);
        $result_3	   = view_format_final($condition);
        $result_4	   = sum_format_final($condition);

        //$result_concept	  =  view_concept_report($condition);
      ?>

      <table class="table">
        <tr><th class="text-center">Formatos Asignados:</th></tr>
        </table>
        </tr>
      </table>

      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 1%;">Id:</th>
            <th class="text-center" style="width: 1%;">Orden:</th>
            <th class="text-center" style="width: 1%;">T. Formato:</th>
            <th class="text-center" style="width: 10%;">Rango de Formatos:</th>
            <th class="text-center" style="width: 1%;">Total:</th>
            <th class="text-center" style="width: 1%;">Restante:</th>
            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
            <th class="text-center" style="width: 10%;">Usuario Ingreso:</th>
            <th class="text-center" style="width: 5%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($cont_form_1 as $cont):
            $cont_data = remove_junk($cont['COUNT(*)']);
            endforeach;
            if($cont_data > 0){
            $n =  1;
            foreach ($result_1 as $val):
            $rest_tot_a     = sum_entr_rest($val['id']); //Suma menos
                foreach ($rest_tot_a as $tot_a):
                  $rest_tot_b     = remove_junk($tot_a['rest']); //Resta de lo Reportado
                  $format_sec_b  = ($val['format_delive'] - $rest_tot_b);
                endforeach;
            ?>
            <?php $format = remove_junk($val['format_entr']); $blbuc = block_button_cancel($condition,$format); ?>
            <tr>
              <td class="text-center"><?php echo count_id_2();?></td>
              <td class="text-center"><?php echo remove_junk($val['id']); ?></td>
              <td class="text-center"><?php echo remove_junk($val['box_ord']); ?></td>
              <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['format_name'])?></span></td>
              <td class="text-center"><?php echo remove_junk($val['ra1_entr']); ?> a <?php echo remove_junk($val['ra2_entr']); ?></td>
              <td class="text-center"><?php echo remove_junk($val['format_delive']); ?></td>
              <td class="text-center"><?php echo remove_junk($format_sec_b); ?></td>
              <td class="text-center"><span class="label <?php echo remove_junk($val['label_status']); ?>"><?php echo remove_junk($val['name_tipo']); ?></span></td>
              <td class="text-center"><?php echo read_date($val['last_mov']); ?></td>
              <td class="text-center"><?php echo remove_junk($val['usadd']); ?></td>
              <td class="text-center">
                <a href="10-ofi_report_format?data=<?php echo $data_id;?>&sef=<?php echo spec_cha_e($val['id']);?>&form=<?php echo spec_cha_e($val['format_entr']);?>" class="btn btn-info btn-xs"  title="reporte" data-toggle="tooltip">
                <span class="glyphicon-btn-s glyphicon-remove-circle"></span>
                </a>
              </td>
            </tr>
          <?php endforeach;?>		
          <?php }else{?>
          <tr>
          <td colspan="13" align="center"><strong>No se han asignado formatos</strong></td>
          </tr>
          <?php } ?>
        </tbody>
      </table> 

      <table class="table">
        <tr>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
            <a href="10-control_reception" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Recepción</a>
          </td>
          <td class="text-center" style="width: 5%;">
          <?PHP//Botton Modal?>
          <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton">
          <span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Aceptar</button>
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
              <h4>Formatos Asignados para la oficialia, desea aceptar la entrega?</h4>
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
                <td class="text-center" style="background-color:<?php echo remove_junk($val['color_type'])?>;"> <?php echo remove_junk($val['format_name']); ?></td>
                <td class="text-center" style="background-color:<?php echo remove_junk($val['color_type'])?>;"> <?php echo remove_junk($val['Total']); ?></td>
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
                <th class="text-center" style="width: 5%;">Total de Formatos:</th>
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
                <label for="sup-est" class="control-label">Seleccionar Estado:</label>
                <select class="form-control" name="sup-est" required>
                <option value="">Sin Estado</option>
                <?php  foreach ($all_sta_form as $eact): ?>
                <option  value="<?php echo (int)$eact['id']; ?>" <?php if($sup_rev['solu_ent'] === $eact['id']): echo "Selected"; endif; ?> >
                <?php echo $eact['name_tipo'] ?></option>
                <?php endforeach; ?>
                </select>
                </td>
              </table>

              <table class="table">
                <tr><th class="text-center" style="width: 30%;">Anotaciones de entrega:</th></tr>
                <tr>
                <td align = "center">
                <p><span id="counted"></span></p>
                <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-sol" placeholder="Detalles de entrega" rows="2" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['det_sol_ent']);?></textarea>
                </td>
                </tr>
              </table>
            </div><?php //Modal body ?>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal"><img class="img-botton" src=".\libs\css\img\W\cancel.png">Cancelar</button>
              <button type="submit" name="10-control_reception-b" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
            </div><?php //Modal footer ?>
          </div><?php //Modal content ?>
        </div><?php //Modal dialog ?>
      </div>
    </form>
    <?PHP//Form?>
  </div><?php //panel default ?>
</div>
</div>

<?php if($Vista === 'X'):?>
<div class="row">
<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span>
      <span>Formatos Reportados</span>
      </strong>

      <?PHP//div pull-right?>
        <div class="pull-right">
          <td style="width: 5%;">
          </td>
        </div>
      <?PHP//div pull-right?>
    </div>

    <?PHP//Form?>

      <?php //Definicion de Actas Entrega y Excluidas
        $condition        = $sup_ofi; 
        $cont_form_rep    = count_forms_report($id_decry);
        $result_1_rep	    = view_format_report($id_decry);
        //$result_concept	  =  view_concept_report($condition);
      ?>

      <table class="table">
        <tr><th class="text-center">Formatos Reportados:</th></tr>
        </table>
        </tr>
      </table>

      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 1%;">T. Formato:</th>
            <th class="text-center" style="width: 1%;">Acto Reporte:</th>
            <th class="text-center" style="width: 10%;">Rango de Formatos:</th>
            <th class="text-center" style="width: 1%;">Total Reportado:</th>
            <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
            <th class="text-center" style="width: 10%;">Usuario Ingreso:</th>
            <th class="text-center" style="width: 5%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($cont_form_rep as $cont):
            $cont_data = remove_junk($cont['COUNT(*)']);
            endforeach;
            if($cont_data > 0){
            $n =  1;
            foreach ($result_1_rep as $val):?>
            <?php $format = remove_junk($val['format_entr']); $blbuc = block_button_cancel($condition,$format); ?>
            <tr>
              <td class="text-center"><?php echo count_id_2();?></td>
              <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['format_name'])?></span></td>
              <?php if (empty($val['rep_tip_act'])): ?>
                <td class="text-center"><span class="label" style="background-color:#993b38;">Sin Acto</span></td>
              <?php elseif ($val['rep_tip_act'] === '0'): ?>
              <td class="text-center"><span class="label" style="background-color:#993b38;">Sin Acto</span></td>
              <?php elseif ($val['rep_tip_act'] <> '0'): ?>
                <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_act'])?>;"><?php echo remove_junk($val['act_name'])?></span></td>
              <?php endif; ?>

              <?php if ($val['ra1_entr'] <> $val['ra2_entr']): ?>
                <td class="text-center"><?php echo remove_junk($val['ra1_entr']); ?> a <?php echo remove_junk($val['ra2_entr']); ?></td>
              <?php elseif ($val['ra1_entr'] === $val['ra2_entr']): ?>
                <td class="text-center"><?php echo remove_junk($val['ra1_entr']); ?></td>
              <?php endif; ?>

              <td class="text-center"><?php echo remove_junk($val['format_report']); ?></td>
              <td class="text-center"><?php echo read_date($val['last_mov']); ?></td>
              <td class="text-center"><?php echo remove_junk($val['usadd']); ?></td>
              <td class="text-center"><a></a></td>
            </tr>
          <?php endforeach;?>		
          <?php }else{?>
          <tr>
          <td colspan="13" align="center"><strong>No se han asignado formatos</strong></td>
          </tr>
          <?php } ?>
        </tbody>
      </table> 


    <?PHP//Form?>
  </div><?php //panel default ?>
</div>
</div>
<?php endif;?>

<?php include_once('layouts/footer.php'); ?>
