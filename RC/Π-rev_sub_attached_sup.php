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
  redirect('Π-control_sub_data_requests_sup');
  }
  elseif($data_view['check_asign'] === '1'){
    $session->msg("d","Ya se aceptó la petición.");
    redirect('Π-control_sub_data_requests_sup');
  }
  elseif($data_view['check_disable'] === '1'){
    $session->msg("d","El propietario de la petición ha borrado el archivo, favor de contactar al propietario.");
    redirect('Π-control_sub_data_requests_sup');
  }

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
      if($date_incert < $finme){
        $count_add  = ($log_secure['count_log'] + 1); 
        $log_view   = update_log_b_Π($id_decry,$usdata,$area,$count_add,'1',$date_log,'1');}
    }
  }
  else{
    if($log_secure['COUNT(*)'] === '0'){
      $log_view = insert_log_b_Π($id_decry,$usdata,$area,'1',$date_log,'1');
    }
    else{
      if($date_incert < $finme){
        $count_add  = ($log_secure['count_log'] + 1); 
        $log_view   = update_log_b_Π($id_decry,$usdata,$area,$count_add,'1',$date_log,'1');}
    }
  }
?>

<?php
if(!$data_view){
  $session->msg("d","No se encuentra los datos");
  redirect('Π-control_data_requests_sup');
  }
  else {
    if(isset($_POST['submit'])){
      if(empty($errors)){
        $a_see_users_2 = find_nameuser($usdata); foreach ($a_see_users_2 as $asu2): $user_log = remove_junk($asu2['name'].' '.$asu2['ap_pat'] .' '.$asu2['ap_mat']); $dept_log = remove_junk($asu2['name'].' '.$asu2['ap_pat'] .' '.$asu2['ap_mat']); endforeach;
        $findao  = find_tabla_id('users',$usdata); foreach ($findao as $are): $dept_log = remove_junk($are['user_dept']); endforeach;
        $find_area_one = find_tabla_id('user_area',$dept_log); foreach ($find_area_one as $aren): $dept_log_name = remove_junk($aren['area_name']); endforeach;
            if(accept_request_docs_Π($id_decry,$usdata,$area,$date)){
                $record  = remove_junk($data_view['record']);
                $log = log_Π($id_decry,'9',encri_d_form('Se acepta la petición por '.$user_log.' de '.$dept_log_name.'.'),$usdata,$area,$date,$date,'1',$record);
                $session->msg('s',"Se acepta la petición.");
                redirect("Π-control_sub_data_requests_sup", false);}
            else {$session->msg('d',' Lo siento, registro falló.'); redirect('Π-control_sub_data_requests_sup', false);}
      }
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
      <strong><span class="glyphicon-panel glyphicon-link"></span><span>Vista de Petición</span></strong>
        <div class="pull-right">
          <?php if($uaenc === '1' || $uaenc === '2'|| $uaenc === '3'):?>
            <a class="btn btn-danger" href="Π-control_sub_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <?php endif;?>
          <?php if($uaenc === '6'):?>
            <a class="btn btn-danger" href="Π-control_sub_data_requests?superv=<?php echo $super;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <?php endif;?>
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
      <tr><th class="text-center" style="width: 30%;">Datos:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;">
      <label>Titulo:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['data_per']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
      <label>Nombre Particular:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['data_name']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
      <label>Apellido Paterno:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['data_appat']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
      <label>Apellido Materno:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['data_apmat']));?></p>
      </td>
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

      <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton-2"><span class="glyphicon-btn-xl glyphicon-remove"></span>Rechazar petición</button>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton-1"><span class="glyphicon-btn-xl glyphicon-ok"></span>Aceptar petición</button>
      </td>
    </table>
  </div></div></div>

<form action="Π-rev_sub_attached_sup?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
  <div class="modal fade" id="Modalbutton-1" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
  <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong></h3>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  </div>
  <div class="modal-body">
  <h4>Aceptar petición</h4>
  <p>Acepta que los datos son correctos y están completos, la petición será aceptada en su departamento para su atención, es correcto el movimiento?</p>
  <table class="table table-striped">
  <tr>
  </tr>
  </table>
  </div>
  <div class="modal-footer">
  <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
  <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok"></span>Aceptar</button>
  </div>
  </div></div></div></div>
</form>

<form action="Π-reject_sub_attached_sup?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
  <div class="modal fade" id="Modalbutton-2" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
  <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong></h3>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  </div>
  <div class="modal-body">
  <h4>Rechazar petición</h4>
  <p>La petición será rechazada en su departamento, escriba por que se rechaza.</p>
  <table class="table">
    <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 1000)</p></th></tr>
    <td class="text-center" style="width: 30%;">
    <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-01" placeholder="Escriba la descripción del rechazo de la petición." rows="2" cols="120" maxlength="300" title="Descripción." data-toggle="tooltip" required></textarea>
    </td>
    </tr>
  </table>
  <table class="table table-striped">
  <tr>
  </tr>
  </table>
  </div>
  <div class="modal-footer">
  <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
  <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok"></span>Rechazar</button>
  </div>
  </div></div></div></div>
</form>

<?php include_once('layouts/footer.php');?>