<?php
  $page_title = 'Vista previa';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Π-a-data.php');
  page_require_level(9);
?>
<?php
  if(!$data_view){
  $session->msg("d","No se encuentran los datos.");
  redirect('Π-control_data_requests');
  }

  if($usenc === '3'){if($data_view['data_solu'] <> '2' AND $data_view['data_solu'] <> '4' AND $data_view['data_solu'] <> '9' AND $data_view['data_solu'] <> '10'){
    $session->msg("w","No puede ver la petición si no está En Proceso.");
    redirect('Π-control_sub_data_requests');
  }}
  //if($data_view['solu_dept'] === '2'){
  //  $session->msg("w","ya se encuentra en Proceso.");
  //  redirect('Ψ-request_au');
  //}

  //if($data_view['solu_dept'] === '4'){
  //  $session->msg("d","ya se encuentra en Finalizado.");
  //  redirect('Ψ-request_au');
  //}
  $reply_log  = join_Π_table_log_contr($id_decry);
?>




<?php foreach ($reply_log as $datec): $date_incert = read_date_24h($datec['last_mov']); endforeach;
  $log_secure = join_Π_log_table($id_decry,$usdata,$area);
  $us_filter = remove_junk($data_view['us_add']);
  $date_log  = make_date();
  if($usdata <> $us_filter){
    if($log_secure['COUNT(*)'] === '0'){
      $log_view = insert_log_b_Π($id_decry,$usdata,$area,'1',$date_log,'1');
    }
    else{
      if($date_incert < $fechavm){
        $count_add  = ($log_secure['count_log'] + 1); 
        $log_view   = update_log_b_Π($id_decry,$usdata,$area,$count_add,'1',$date_log,'1');}
    }
  }
  else{
    if($log_secure['COUNT(*)'] === '0'){
      $log_view = insert_log_b_Π($id_decry,$usdata,$area,'1',$date_log,'1');
    }
    else{
      if($date_incert < $fechavm_us){
        $count_add  = ($log_secure['count_log'] + 1); 
        $log_view   = update_log_b_Π($id_decry,$usdata,$area,$count_add,'1',$date_log,'1');}
    }
  }
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-link"></span><span>Vista Documento Actual</span></strong>
        <div class="pull-right">
        <?php if($data_view['data_solu'] === '1' || $data_view['data_solu'] === '6'):?>
          <?php  if($usenc === '2' || $usenc === '6'): ?>
            <a class="btn btn-danger" onclick="history.go(-1)"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <?php endif;?>
          <?php endif;?>
          <?php if($data_view['data_solu'] === '2'):?>
            <?php  if($usenc <> '3'): ?>
              <a class="btn btn-danger" onclick="history.go(-1)"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <?php  elseif($usenc === '3'): ?>
              <a class="btn btn-danger" href="Π-doc_attached_end?data=<?php echo $data_id;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <?php endif;?>
          <?php endif;?>


          <?php if($data_view['data_solu'] === '4' || $data_view['data_solu'] === '9' || $data_view['data_solu'] === '10'): ?>
            <?php  if($usenc <> '3'): ?>
              <a class="btn btn-danger" onclick="history.go(-1)"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <?php  elseif($usenc === '3'): ?>
              <a class="btn btn-danger" href="Π-control_sub_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <?php endif;?>
          <?php  endif; ?>
        </div>
    </div>

    <table class="table">
      <td class="text-center" style="width: 20%;">
      <label>Asunto:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['file_title']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
      <label>Origen:</label>
        <p class="form-view"><?php if($data_view['data_dep'] <> '0'){$find_area_one = find_tabla_id('pi_origin',$data_view['data_dep']); foreach ($find_area_one as $aren): echo decri_d_form(remove_junk($aren['dep_name'])); endforeach;} else {echo 'Sin Origen';}?> </p>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;">
      <label>Oficio:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['no_ofi_dep']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
      <label>No. Interno:</label>
      <p class="form-view" title="Numero generado por el sistema para su identificación única." data-toggle="tooltip"><?php echo remove_junk(decri_d_form($data_view['data_id_int']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
        <label>Estado:</label>
        <p class="form-view"><?php 
          if (remove_junk($data_view['data_solu']) === '4')
          echo'<span class="label label-success">Solucionado</span>';
          elseif (remove_junk($data_view['data_solu']) === '2')
          echo'<span class="label label-warning">En Proceso</span>';
          elseif (remove_junk($data_view['data_solu']) === '1')
          echo '<span class="label label-info">Abierto</span>';
          elseif (remove_junk($data_view['name_tipo']) === '5')
          echo '<span class="label label-danger">Cerrado</span>';
          elseif (remove_junk($data_view['data_solu']) === '6')
          echo '<span class="label label-info">Editado</span>';
          elseif (remove_junk($data_view['data_solu']) === '7')
          echo '<span class="label label-danger">Revisar</span>';
          elseif (remove_junk($data_view['data_solu']) === '9')
          echo '<span class="label label-danger">Cancelado</span>';
          elseif (remove_junk($data_view['data_solu']) === '10')
          echo '<span class="label label-danger">Rechazado</span>';
          elseif (remove_junk($data_view['data_solu']) === 'Revisar')
          echo '<span class="label label-danger">*ERROR*</span>';
          elseif (remove_junk($data_view['data_solu']) === '3')
          echo '<span class="label label-danger">Error</span>';
          elseif (remove_junk($data_view['data_solu']) <> 'Otro')
          echo remove_junk($data_view['data_solu']);?>
        </td></p>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 40%;">
      <label>Nombre Particular:</label>
      <p class="form-view" title="Nombre de la persona que viene en el documento y firma." data-toggle="tooltip"><?php echo remove_junk(decri_d_form($data_view['data_per']));?> <?php echo remove_junk(decri_d_form($data_view['data_name']));?> <?php echo remove_junk(decri_d_form($data_view['data_appat']));?> <?php echo remove_junk(decri_d_form($data_view['data_apmat']));?></p>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label>Detalle:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['file_detail']));?></p>
      </td>
    </table>

    <?php if(remove_junk($data_view['data_solu'] === '10')): {?>
      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Detalle Rechazo:</label>
        <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['reject_detail']));?></p>
        </td>
      </table>
    <?php } endif; ?>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Archivo Inicial:</th></tr>
    </table>

    <?php if(($data_view['file_name_i'] === '9wBD31HKnteQrfM267/WhA==' || $data_view['file_name_i'] === NULL)): {?>
      <div class="panel-body">
        <table class="table">
          <td class="text-center" style="width: 30%;">
            <p class="form-view">Sin Archivo.</p>
          </td>
        </table>
      </div>
    <?php } else: {?>
      <div class="panel-body">
      <div class="pdf-view-div"><embed class="pdf-view" src= "<?php echo decri_d_form(remove_junk($data_view['file_dir_i']));?>/<?php echo decri_d_form(remove_junk($data_view['file_name_i']));?>"></div>
    </div>
      <?php } endif; ?>


      <?php if($data_view['data_solu'] === '4'): //Solucionado?>
      <table class="table"><tr><th class="text-center" style="width: 30%;">Soluciono:</th></tr></table>
      <table class="table">
        <table class="table">
          <td class="text-center" style="width: 10%;">
          <label>Usuario:</label>
          <p class="form-view">
          <?php $see_users = find_nameuser($data_view['us_attend']); foreach ($see_users as $asu): echo remove_junk($asu['name'].' '.$asu['ap_pat']); endforeach;?>  </p>
          </td>
          <td class="text-center" style="width: 10%;">
          <label>Departamento:</label>
          <p class="form-view"><?php $find_area_one = find_tabla_id('user_area',$data_view['dep_attend']); foreach ($find_area_one as $aren): echo remove_junk($aren['area_name']); endforeach;?> </p>
          </td>
          <td class="text-center" style="width: 10%;">
          <label>Fecha:</label>
          <p class="form-view"><?php echo read_date($data_view['fetch_attend']);?></p>
          </td>
        </table>

        <table class="table">
          <td class="text-center" style="width: 10%;">
          <label>Detalle Solución:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['file_detail_f']));?></p>
          </td>
        </table>

    <?php elseif($data_view['data_solu'] === '9'): //Cancelacion?>
      <table class="table"><tr><th class="text-center" style="width: 30%;">Cancelo:</th></tr></table>
        <table class="table">
           <td class="text-center" style="width: 10%;">
          <label>Usuario:</label>
          <p class="form-view">
          <?php $see_users = find_nameuser($data_view['end_us']); foreach ($see_users as $asu): echo remove_junk($asu['name'].' '.$asu['ap_pat']); endforeach;?>  </p>
          </td>
          <td class="text-center" style="width: 10%;">
          <label>Departamento:</label>
          <p class="form-view"><?php $find_area_one = find_tabla_id('user_area',$data_view['end_dept']); foreach ($find_area_one as $aren): echo remove_junk($aren['area_name']); endforeach;?> </p>
          </td>
          <td class="text-center" style="width: 10%;">
          <label>Fecha:</label>
          <p class="form-view"><?php echo read_date($data_view['end_fetch']);?></p>
          </td>
        </table>

        <table class="table">
          <td class="text-center" style="width: 10%;">
          <label>Detalle Cancelado:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['file_detail_f']));?></p>
          </td>
        </table>
    <?php elseif($data_view['data_solu'] === '10'): //Rechazado?>
      <table class="table"><tr><th class="text-center" style="width: 30%;">Rechaza:</th></tr></table>
        <table class="table">
          <td class="text-center" style="width: 10%;">
          <label>Usuario:</label>
          <p class="form-view">
          <?php $see_users = find_nameuser($data_view['us_attend']); foreach ($see_users as $asu): echo remove_junk($asu['name'].' '.$asu['ap_pat']); endforeach;?>  </p>
          </td>
          <td class="text-center" style="width: 10%;">
          <label>Departamento:</label>
          <p class="form-view"><?php $find_area_one = find_tabla_id('user_area',$data_view['dep_attend']); foreach ($find_area_one as $aren): echo remove_junk($aren['area_name']); endforeach;?> </p>
          </td>
          <td class="text-center" style="width: 10%;">
          <label>Fecha:</label>
          <p class="form-view"><?php echo read_date($data_view['fetch_attend']);?></p>
          </td>
        </table>
        <table class="table">
          <td class="text-center" style="width: 10%;">
          <label>Detalle Rechazo:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['reject_detail']));?></p>
          </td>
        </table>
    <?php  endif; ?>

    <?php if($data_view['data_solu'] === '4' || $data_view['data_solu'] === '10'): ?>
    <table class="table"><tr><th class="text-center" style="width: 30%;">Archivo Final:</th></tr></table>
      <?php if(($data_view['file_name_f'] === '9wBD31HKnteQrfM267/WhA==' || $data_view['file_name_f'] === NULL)): {?>
        <div class="panel-body"><table class="table"><td class="text-center" style="width: 30%;"><p class="form-view">Sin Archivo.</p></td></table></div>
        <?php } else: {?>
          <div class="panel-body">
          <div class="pdf-view-div"><embed class="pdf-view" src= "<?php echo decri_d_form(remove_junk($data_view['file_dir_f']));?>/<?php echo decri_d_form(remove_junk($data_view['file_name_f']));?>"></div>
        </div>
      <?php } endif; ?>
      </div></div></div>
      <?php endif; ?>

<?php include_once('layouts/footer.php');?>