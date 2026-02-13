<?php
  $page_title = 'Archivo';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Π-a-data.php');
  page_require_level(9);
  $fdir_rev  = decri_d_form(remove_junk($doc_edit['file_dir_f']));
?>

<?php
$filt_01 = remove_junk($data_view['record']);
$filt_02 = remove_junk($data_view['id']);

$filter_perms_c = filt_sub_Π_perm_info_c($filt_01,$filt_02,$area,$usdata);
foreach ($filter_perms_c as $fipc):
$filter_us = $fipc['us_perm'];
endforeach;

if($usenc <> '3'){
  if($data_view['data_solu'] <> '2' AND $data_view['data_solu'] === '4' || $data_view['data_solu'] === '9' || $data_view['data_solu'] === '10'){
    $session->msg("w","Petición ya ha sido finalizado.");
    redirect('Π-control_data_requests');
  }
} 
if($usenc === '3'){
  if($filter_us <> $usdata){
    $session->msg("w","La peticion no le ha sido asignado.");
    redirect('Π-control_sub_data_requests');
  } 

  if($doc_edit['data_solu'] === '2'){
    foreach ($reply_log as $datec): $date_incert = read_date_24h($datec['last_mov']); endforeach;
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
  }

  if($data_view['data_solu'] <> '2' AND $data_view['data_solu'] === '4' || $data_view['data_solu'] === '9' || $data_view['data_solu'] === '10'){
    $session->msg("w","Petición ya ha sido finalizado.");
    redirect('Π-control_sub_data_requests');
  }
} 
?>

<?php
$record  = remove_junk($doc_edit['record']);
    if(isset($_POST['submit'])){
      if(empty($errors)){
        $id_m     = encri_d_form($doc_edit['id']);
        $date     = make_date(); //Fecha
        $Month    = date('m');
        $Year     = date('Y');
        $dir_rev  = decri_d_form(remove_junk($doc_edit['file_dir_f']));
        $fil_file = remove_junk($doc_edit['file_attach']);
        if($fil_file ==='0'){
          $dir_f = encri_d_form("uploads/docs/gene/F/".$area);
          $filter_log = '0';
        }
        else{$dir_f = encri_d_form($dir_rev); $filter_log = '1';}
        $a_see_users_2 = find_nameuser($usdata); foreach ($a_see_users_2 as $asu2): $user_log = remove_junk($asu2['name'].' '.$asu2['ap_pat'] .' '.$asu2['ap_mat']); endforeach;
        $findao  = find_tabla_id('users',$usdata); foreach ($findao as $are): $dept_log = remove_junk($are['user_dept']); endforeach;
        $find_area_one = find_tabla_id('user_area',$dept_log); foreach ($find_area_one as $aren): $dept_log_name = remove_junk($aren['area_name']); endforeach;
        $docs = new Docs_Π();
        $docs->edit_docs_Π_f($id_m,$_FILES['file_upload'],$dir_f,$usdata,$area,$fil_file);
          if($docs->process_docs_update_Π_f()){
            if($filter_log === '0'){
            $log = log_Π($id_decry,'11',encri_d_form('Se agrega archivo final por '.$user_log.' de '.$dept_log_name.'.'),$usdata,$area,$date,$date,'1',$record);
            }
            else{
              $log = log_Π($id_decry,'12',encri_d_form('Se remplaza archivo final por '.$user_log.' de '.$dept_log_name.'.'),$usdata,$area,$date,$date,'1',$record);
            }
            $session->msg('s',"Documento agregado.");
            redirect("Π-doc_attached_end?data=".$data_id, false);
          } else {
            $err = remove_junk($_FILES['file_upload']['error']);
            $session->msg('d',join($docs->errors));
            redirect("Π-doc_attached_end?data=".$data_id, false);
          }
      } else{
      $session->msg("d", $errors);
        redirect("Π-doc_attached_end?data=".$data_id, false);
      }
    }

?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>


<?php if($uaenc === '1' || $uaenc === '2' || $uaenc === '6'):?>
  <?php if($uaenc === '2' || $uaenc === '6'):?>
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
<?php endif;?>
<div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-link"></span><span>Vista de Petición</span></strong>
        <div class="pull-right">
          <?php if($uaenc === '1' || $uaenc === '2'|| $uaenc === '3'):?>
            <a class="btn btn-danger" onclick="history.go(-1)"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <?php endif;?>
          <?php if($uaenc === '6'):?>
            <a class="btn btn-danger" href="Π-control_sub_data_requests?superv=<?php echo $super;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <?php endif;?>
        </div>
    </div>

    <table class="table">
      <td class="text-center" style="width: 20%;">
      <label>Asunto:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['file_title']));?></p>
      </td>
      <td class="text-center" style="width: 20%;">
      <label>No. Oficio:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($data_view['no_ofi_dep']));?></p>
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
  </div></div></div>
<?php endif; ?>









<?php if($doc_edit['data_solu'] <> '2'):?>


  <?php if($uaenc === '3'):?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span><span>Acciones</span>
    </strong>
    <div class="pull-right">
      <td class="text-center" style="width: 5%;"><a class="btn btn-danger" href="Π-control_sub_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
    </div>
    </div>
    <div class="panel-body">
    <table class="table">
      <td class="text-center" style="width: 5%;">
        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton-3"><span class="glyphicon-btn-xl glyphicon-expand"></span>Poner la petición en proceso</button>
      </td>
      <td class="text-center" style="width: 30%;"></td>
    </table>
    </div>

    </div>
    </div>
  </div>
  <?php endif;?>



  
  <?php if($uaenc === '1' || $uaenc === '2'): $record   = remove_junk($doc_edit['record']);
      $securefp = filter_sub_Π_perms($record,$usdata);
      $securefp = remove_junk($securefp['filter']); 
      if($securefp === '0'): //Revisar?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span><span>Acciones</span>
    </strong>
    <div class="pull-right">
      <td class="text-center" style="width: 5%;"><a class="btn btn-danger" href="Π-control_sub_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
    </div>
    </div>
    <div class="panel-body">
    <table class="table">
      <td class="text-center" style="width: 5%;">
        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton-3"><span class="glyphicon-btn-xl glyphicon-expand"></span>Poner la petición en proceso</button>
      </td>
      <td class="text-center" style="width: 30%;"></td>
    </table>
    </div>

    </div>
    </div>
  </div>
  <?php endif; endif;?>




<form action="Π-end_sub_process_doc?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
  <div class="modal fade" id="Modalbutton-3" tabindex="-3" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
  <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong></h3>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  </div>
  <div class="modal-body">
  <h4>Poner en Proceso petición</h4>
  <p>La petición pasa a estar en proceso aclarando que ya se encuentra en trámite por <?php $a_see_users_2 = find_nameuser($usdata); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?></p>
  <table class="table table-striped">
  <tr>
  </tr>
  </table>
  </div>
  <div class="modal-footer">
  <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
  <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-expand"></span>En Proceso</button>
  </div>
  </div></div></div></div>
</form> 
<?php endif; ?>

<?php if($uaenc === '3'):?>
  <?php if($doc_edit['data_solu'] === '2'):?>
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Anexar Archivo</span></strong>
      </div>
      <form action="Π-doc_attached_end?data=<?php echo $data_id;?>" method="POST" enctype="multipart/form-data">
        <table class="table">
          <td class="text-center" style="width: 20%;"> 
            <div class="input-group">
            <?php if(!$fdir_rev) {?>
              <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar documento<input type="file" name="file_upload" style="display: none;"></label></span>
              <input type="text" class="form-control" value="<?php echo decri_d_form(remove_junk($data_view['file_name_f']));?> <?php echo $fdir_rev;?>" readonly>
            <?php } else{?>
              <span class="input-group-btn"><label class="btn-search btn-warning"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar nuevo documento<input type="file" name="file_upload" style="display: none;"></label></span>
              <input type="text" class="form-control" value="<?php echo decri_d_form(remove_junk($data_view['file_name_f']));?>" readonly>
            <?php }?>

            </div>
          </td>
        </table>
        <table class="table">
          <td class="text-center" style="width: 40%;"></td>
          <td class="text-center" style="width: 5%;">
            <a class="btn btn-danger" href="Π-control_sub_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          </td>
          <td class="text-center" style="width: 5%;">
            <button type="submit" name="submit" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-paperclip"></span>Anexar</button>
          </td>
        </table>
      </form>
    </div></div></div>

  <?php if(!$fdir_rev) {?>
    <div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-list-alt"></span><span>Acciones</span>
      </strong>
      <div class="pull-right">
      </div>
      </div>
      <div class="panel-body">

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <p class="form-view">Revise los datos y la documentación antes de concluir la petición.</p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <a href="Π-view_sub_attached?data=<?php echo $data_id;?>" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver Información</button>
        </td>

        <?php if($uaenc === '1' || $uaenc === '2' || $uaenc === '6'):?>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton-1"><span class="glyphicon-btn-xl glyphicon-ok"></span>Finalizar petición</button>
        </td>
        <?php endif;?>

        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#Modalbutton-2"><span class="glyphicon-btn-xl glyphicon-remove"></span>Cancelar petición</button>
        </td>
        <td class="text-center" style="width: 30%;"></td>
      </table>
      </div>
      </div>
      </div>


    <?php if($uaenc === '1' || $uaenc === '2' || $uaenc === '6'):?>
    <form action="Π-end_sub_solved_doc?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
      <div class="modal fade" id="Modalbutton-1" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
      <div class="modal-header">
      <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong></h3>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
      <h4>Finalizar petición</h4>
      <p>La petición será finalizada como "Solucionado", afirma que los datos son correctos, desea finalizar? <p><u style="color: #B22222">Nota: No hay archivo anexo no se podrá adjuntar después.</u></p></p>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 1000)</p></th></tr>
        <td class="text-center" style="width: 30%;">
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-01" placeholder="Escriba la descripción de solución." rows="2" cols="120" maxlength="300" title="Descripción." data-toggle="tooltip" required></textarea>
        </td>
        </tr>
      </table>
      <table class="table table-striped">
      <tr>
      </tr>
      </table>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
      <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok"></span>Si, Solucionar sin archivo</button>
      </div>
      </div></div></div></div>
    </form>
    <?php endif;?>


    <form action="Π-end_sub_cancel_doc?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
      <div class="modal fade" id="Modalbutton-2" tabindex="-2" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
      <div class="modal-header">
      <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong></h3>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
      <h4>Cancelar petición</h4>
      <p>La petición será marcada como "Cerrado" finalizando el proceso como atendido pero “no solucionado”. <p><u style="color: #B22222">Nota: No hay archivo anexo no se podrá adjuntar después.</u></p></p>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 1000)</p></th></tr>
        <td class="text-center" style="width: 30%;">
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-01" placeholder="Escriba la descripción de la cancelación de la petición por lo que no fue solucionado." rows="2" cols="120" maxlength="300" title="Descripción." data-toggle="tooltip" required></textarea>
        </td>
        </tr>
      </table>
      <table class="table table-striped">
      <tr>
      </tr>
      </table>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
      <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-remove"></span>Si, Cancelar petición</button>
      </div>
      </div></div></div></div>
    </form>

  <?php } else{?>

    <div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-list-alt"></span><span>Acciones</span>
      </strong>
      <div class="pull-right">
      </div>
      </div>
      <div class="panel-body">

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <p class="form-view">Revise los datos y la documentación antes de concluir la petición.</p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <a href="Π-view_sub_attached?data=<?php echo $data_id;?>" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver Información</button>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton-1"><span class="glyphicon-btn-xl glyphicon-ok"></span>Finalizar petición</button>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton-2"><span class="glyphicon-btn-xl glyphicon-remove"></span>Cancelar petición</button>
        </td>
        <td class="text-center" style="width: 30%;"></td>
      </table>
      </div>

      </div>
      </div>
    </div>

  <?php }?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-link"></span><span>Vista Documento Actual</span></strong>
        <div class="pull-right">
        </div>
    </div>
    <?php if(!$data_view['file_name_f']): {?>
      <div class="panel-body">
        <table class="table">
          <td class="text-center" style="width: 30%;">
            <p class="form-view">Sin archivo Anexo</p>
          </td>
        </table>
      </div>
    <?php } else: {?>
      <div class="panel-body">
      <div class="pdf-view-div"><embed class="pdf-view" src= "<?php echo decri_d_form(remove_junk($data_view['file_dir_f']));?>/<?php echo decri_d_form(remove_junk($data_view['file_name_f']));?>"></div>
    </div>
      <?php } endif; ?>
  </div></div></div>
<?php endif;?>
<?php endif;?>


<?php if($uaenc === '1' || $uaenc === '2'):?>
<?php if($usdata === $data_view['us_attend']): ?>
  <?php if($doc_edit['data_solu'] === '2'):?>
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Anexar Archivo</span></strong>
      </div>
      <form action="Π-doc_attached_end?data=<?php echo $data_id;?>" method="POST" enctype="multipart/form-data">
        <table class="table">
          <td class="text-center" style="width: 20%;"> 
            <div class="input-group">
            <?php if(!$fdir_rev) {?>
              <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar documento<input type="file" name="file_upload" style="display: none;"></label></span>
              <input type="text" class="form-control" value="<?php echo decri_d_form(remove_junk($data_view['file_name_f']));?> <?php echo $fdir_rev;?>" readonly>
            <?php } else{?>
              <span class="input-group-btn"><label class="btn-search btn-warning"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar nuevo documento<input type="file" name="file_upload" style="display: none;"></label></span>
              <input type="text" class="form-control" value="<?php echo decri_d_form(remove_junk($data_view['file_name_f']));?>" readonly>
            <?php }?>

            </div>
          </td>
        </table>
        <table class="table">
          <td class="text-center" style="width: 40%;"></td>
          <td class="text-center" style="width: 5%;">
         
          </td>
          <td class="text-center" style="width: 5%;">
            <button type="submit" name="submit" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-paperclip"></span>Anexar</button>
          </td>
        </table>
      </form>
    </div></div></div>

  <?php if(!$fdir_rev) {?>
    <div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-list-alt"></span><span>Acciones</span>
      </strong>
      <div class="pull-right">
      </div>
      </div>
      <div class="panel-body">

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <p class="form-view">Revise los datos y la documentación antes de concluir la petición.</p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <a href="Π-view_sub_attached?data=<?php echo $data_id;?>" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver Información</button>
        </td>

        <?php if($uaenc === '1' || $uaenc === '2' || $uaenc === '6'):?>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton-1"><span class="glyphicon-btn-xl glyphicon-ok"></span>Finalizar petición</button>
        </td>
        <?php endif;?>

        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#Modalbutton-2"><span class="glyphicon-btn-xl glyphicon-remove"></span>Cancelar petición</button>
        </td>
        <td class="text-center" style="width: 30%;"></td>
      </table>
      </div>
      </div>
      </div>


    <?php if($uaenc === '1' || $uaenc === '2' || $uaenc === '6'):?>
    <form action="Π-end_sub_solved_doc?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
      <div class="modal fade" id="Modalbutton-1" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
      <div class="modal-header">
      <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong></h3>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
      <h4>Finalizar petición</h4>
      <p>La petición será finalizada como "Solucionado", afirma que los datos son correctos, desea finalizar? <p><u style="color: #B22222">Nota: No hay archivo anexo no se podrá adjuntar después.</u></p></p>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 1000)</p></th></tr>
        <td class="text-center" style="width: 30%;">
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-01" placeholder="Escriba la descripción de solución." rows="2" cols="120" maxlength="300" title="Descripción." data-toggle="tooltip" required></textarea>
        </td>
        </tr>
      </table>
      <table class="table table-striped">
      <tr>
      </tr>
      </table>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
      <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok"></span>Si, Solucionar sin archivo</button>
      </div>
      </div></div></div></div>
    </form>
    <?php endif;?>


    <form action="Π-end_sub_cancel_doc?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
      <div class="modal fade" id="Modalbutton-2" tabindex="-2" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
      <div class="modal-header">
      <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong></h3>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
      <h4>Cancelar petición</h4>
      <p>La petición será marcada como "Cerrado" finalizando el proceso como atendido pero “no solucionado”. <p><u style="color: #B22222">Nota: No hay archivo anexo no se podrá adjuntar después.</u></p></p>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 1000)</p></th></tr>
        <td class="text-center" style="width: 30%;">
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-01" placeholder="Escriba la descripción de la cancelación de la petición por lo que no fue solucionado." rows="2" cols="120" maxlength="300" title="Descripción." data-toggle="tooltip" required></textarea>
        </td>
        </tr>
      </table>
      <table class="table table-striped">
      <tr>
      </tr>
      </table>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
      <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-remove"></span>Si, Cancelar petición</button>
      </div>
      </div></div></div></div>
    </form>

  <?php } else{?>

    <div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-list-alt"></span><span>Acciones</span>
      </strong>
      <div class="pull-right">
      </div>
      </div>
      <div class="panel-body">

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <p class="form-view">Revise los datos y la documentación antes de concluir la petición.</p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <a href="Π-view_sub_attached?data=<?php echo $data_id;?>" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver Información</button>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton-1"><span class="glyphicon-btn-xl glyphicon-ok"></span>Finalizar petición</button>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton-2"><span class="glyphicon-btn-xl glyphicon-remove"></span>Cancelar petición</button>
        </td>
        <td class="text-center" style="width: 30%;"></td>
      </table>
      </div>

      </div>
      </div>
    </div>

  <?php }?>

  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-link"></span><span>Vista Documento Actual</span></strong>
        <div class="pull-right">
        </div>
    </div>
    <?php if(!$data_view['file_name_f']): {?>
      <div class="panel-body">
        <table class="table">
          <td class="text-center" style="width: 30%;">
            <p class="form-view">Sin archivo Anexo</p>
          </td>
        </table>
      </div>
    <?php } else: {?>
      <div class="panel-body">
      <div class="pdf-view-div"><embed class="pdf-view" src= "<?php echo decri_d_form(remove_junk($data_view['file_dir_f']));?>/<?php echo decri_d_form(remove_junk($data_view['file_name_f']));?>"></div>
    </div>
      <?php } endif; ?>
  </div></div></div>
<?php endif;?>
<?php endif;?>


<?php if(!$fdir_rev) {?>

<?php } else{?>
<form action="Π-end_sub_solved_doc?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
  <div class="modal fade" id="Modalbutton-1" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
  <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong></h3>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  </div>
  <div class="modal-body">
  <h4>Finalizar petición</h4>
  <p>La petición será finalizada como "Solucionado", afirma que el archivo anexo y los datos son correctos, desea finalizar?</p>
  <table class="table">
    <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 1000)</p></th></tr>
    <td class="text-center" style="width: 30%;">
    <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-01" placeholder="Escriba la descripción de solución." rows="2" cols="120" maxlength="300" title="Descripción." data-toggle="tooltip" required></textarea>
    </td>
    </tr>
  </table>
  <table class="table table-striped">
  <tr>
  </tr>
  </table>
  </div>
  <div class="modal-footer">
  <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
  <button type="submit" name="submit" class="btn btn-success"><span class="glyphicon-btn-xl glyphicon-ok"></span>Si, Solucionar</button>
  </div>
  </div></div></div></div>
</form>

<form action="Π-end_sub_cancel_doc?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
  <div class="modal fade" id="Modalbutton-2" tabindex="-2" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
  <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong></h3>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  </div>
  <div class="modal-body">
  <h4>Cancelar petición</h4>
  <p>La petición será marcada como "Cerrado" finalizando el proceso como atendido pero “no solucionado”.</p>
  <table class="table">
    <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 1000)</p></th></tr>
    <td class="text-center" style="width: 30%;">
    <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-01" placeholder="Escriba la descripción de la cancelación de la petición por lo que no fue solucionado." rows="2" cols="120" maxlength="300" title="Descripción." data-toggle="tooltip" required></textarea>
    </td>
    </tr>
  </table>
  <table class="table table-striped">
  <tr>
  </tr>
  </table>
  </div>
  <div class="modal-footer">
  <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
  <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-remove"></span>Si, Cancelar petición</button>
  </div>
  </div></div></div></div>
</form>
<?php }?>

<?php endif; ?>

<?php if($uaenc === '1' || $uaenc === '2'):?>
    <?php
      $record   = remove_junk($doc_edit['record']);
      $securefp = filter_sub_Π_perms($record,$usdata);
      $securefp = remove_junk($securefp['filter']); 
      if($securefp === '0'): 
    ?>
    <?php if($usdata <> $data_view['us_attend']): ?>
    <?php // Botones ?>
    <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingop clearfix">
          <strong>
          <span class="glyphicon-panel glyphicon-th-list"></span>
          <span>Asignar:</span>
          </strong>
        </div>
        <div class="panel-body">
          <form action="Π-perms_sub_doc_end?data=<?php echo $data_id;?>" method="POST" enctype="multipart/form-data">   
            <table class="table">
              <td class="text-center" style="width: 10%;"></td>
              <td class="text-center" style="width: 20%;"><label for="Asign">Usuario para Asignar:</label>
                <select class="form-control" name="data_01" title="Usuarios ordenados por nombre." data-toggle="tooltip" required>
                <option value="">Seleccionar:</option>
                <?php if($uaenc === '1' || $uaenc === '2'):?>
                  <?php  foreach ($all_user_sub as $use): $con_us = consult_user_Π($use['id']); $pla_cons  = consult_place($con_us['pla_us']);?>
                  <option value="<?php echo (int)$use['id']; ?>">
                  <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']);?> - (<?php echo $use['us_enc'];?>)</option>
                  <?php endforeach; ?>
                <?php endif; ?>
                <?php if($uaenc === '6' || $uaenc === '3'):?>
                  <?php  foreach ($all_us_sub_sup as $use): $con_us = consult_user_Π($use['id']); $pla_cons  = consult_place($con_us['pla_us']);?>
                  <option value="<?php echo (int)$use['id']; ?>">
                  <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']);?> - (<?php echo $use['us_enc'];?>)</option>
                  <?php endforeach; ?>
                <?php endif; ?>
                </select>
              </td>
              <td class="text-center" style="width: 10%;">
              </td>
            </table>

            <table class="table">
              <td class="text-center" style="width: 40%;"></td>
              <td class="text-center" style="width: 5%;"><a class="btn btn-danger" href="Π-control_sub_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
              <td class="text-center" style="width: 5%;"><a type="submit" name="submit" class="btn btn-info" href="Π-perms_sub_dept?data=<?php echo $data_id;?>"><span class="glyphicon-btn-xl glyphicon-export"></span>Otro Depto</a></td>
              <td class="text-center" style="width: 5%;"><button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-random"></span>Asignar</button></td>
            </table>
          </form>
        </div>
      </div>
    </div>
    </div>
  <?php endif; ?><?php endif; ?>


<div class="row"><div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-random"></span>
        <span>Personas Asignadas</span>
      </strong>
      <div class="pull-right">
       
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT us_perm FROM pi_docs_perm WHERE us_add='$usdata' AND record='$record' AND perm='1' AND active='1'");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT * FROM pi_docs_perm a 
        WHERE us_add='$usdata' AND record='$record' AND perm='1' AND active='1' ORDER BY last_mov DESC".$pages->limit." "); 
      ?>

		<table class="table table-bordered table-striped">
			<thead>
				<tr>
          <th class="text-center">#</th>
          <th class="text-center">Usuario que puede ver:</th>
          <th class="text-center">Depto:</th>
          <th class="text-center">Usuario que agrega permiso:</th>
          <th class="text-center">Fecha de Compartido:</th>
          <th class="text-center" style="width: 15%;">Acciones:</th>
				</tr>
			</thead>
			<tbody>
				<?php if($pages->items_total>0){$n=1; while($val = $result->fetch_assoc()){ 
          $ecry_id = spec_cha_e($val['id']);
        ?>
				
          <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center"><?php $user_perm = find_nameuser($val['us_perm']); foreach ($user_perm as $usper): echo remove_junk($usper['name'].' '.$usper['ap_pat']); endforeach;?></td>
            <td class="text-center">
            <?php $findao = find_tabla_id('user_area',$val['us_dept']);?>
              <?php foreach ($findao as $are): ?>
              <?php echo remove_junk($are['area_name']);?>
            <?php endforeach; ?>
            </td>
            <td class="text-center">
            <?php $a_see_users_2 = find_nameuser($val['us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
            <?php //Funcion de Botones?>

            
            <td class="text-center">
              <a href="Π-delete_sub_perm_doc_end?data=<?php echo spec_cha_e($val['id']);?>&data2=<?php echo $data_id;?>" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Quitar"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
            </td>
          </tr>


				<?php 
					}
				}else{?>
        <tr>
					<td colspan="15" align="center"><strong>No hay permisos asignados</strong></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
  </div>
  </div>
</div>
<?php endif;?>

















<?php include_once('layouts/footer.php');?>