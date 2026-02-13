<?php
  $page_title = 'Vista previa';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Γ-a-data.php');
  page_require_level(9);
?>
<?php
  if(!$data_view){
  $session->msg("d","No se encuentran los datos.");
  redirect('Γ-control_data_requests');
  }

  //if($data_view['solu_dept'] === '2'){
  //  $session->msg("w","ya se encuentra en Proceso.");
  //  redirect('Ψ-request_au');
  //}

  //if($data_view['solu_dept'] === '4'){
  //  $session->msg("d","ya se encuentra en Finalizado.");
  //  redirect('Ψ-request_au');
  //}
  $reply_log  = join_Γ_table_log_contr($id_decry);
?>




<?php foreach ($reply_log as $datec): $date_incert = read_date_24h($datec['last_mov']); endforeach;
  $log_secure = join_Γ_log_table($id_decry,$usdata,$area);
  $us_filter = remove_junk($data_view['us_add']);
  $date_log  = make_date();
  if($usdata <> $us_filter){
    if($log_secure['COUNT(*)'] === '0'){
      $log_view = insert_log_b_Γ($id_decry,$usdata,$area,'1',$date_log,'1');
    }
    else{
      if($date_incert < $fechavm){
        $count_add  = ($log_secure['count_log'] + 1); 
        $log_view   = update_log_b_Γ($id_decry,$usdata,$area,$count_add,'1',$date_log,'1');}
    }
  }
  else{
    if($log_secure['COUNT(*)'] === '0'){
      $log_view = insert_log_b_Γ($id_decry,$usdata,$area,'1',$date_log,'1');
    }
    else{
      if($date_incert < $fechavm_us){
        $count_add  = ($log_secure['count_log'] + 1); 
        $log_view   = update_log_b_Γ($id_decry,$usdata,$area,$count_add,'1',$date_log,'1');}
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
          <a class="btn btn-danger" href="Γ-control_sub_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
    </div>

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label>No. Oficio:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['file_title']));?></p>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label>Detalle:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['file_detail']));?></p>
      </td>
    </table>

    <?php if(($data_view['file_name_i'] === '9wBD31HKnteQrfM267/WhA==')): {?>
      <div class="panel-body">
        <table class="table">
          <td class="text-center" style="width: 30%;">
            <p class="form-view">El archivo no exite o fue eliminado.</p>
          </td>
        </table>
      </div>
    <?php } else: {?>
      <div class="panel-body">
      <div class="pdf-view-div"><embed class="pdf-view" src= "<?php echo decri_d_form(remove_junk($data_view['file_dir_i']));?>/<?php echo decri_d_form(remove_junk($data_view['file_name_i']));?>"></div>
    </div>
      <?php } endif; ?>
  </div></div></div>

<?php include_once('layouts/footer.php');?>