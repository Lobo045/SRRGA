<?php
  $page_title = 'Archivo';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Π-a-data.php');
  page_require_level(9);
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
    redirect('Π-control_data_requests_sup');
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
            redirect("Π-doc_attached_end_sup?data=".$data_id, false);
          } else {
            $err = remove_junk($_FILES['file_upload']['error']);
            $session->msg('d',join($docs->errors));
            redirect("Π-doc_attached_end_sup?data=".$data_id, false);
          }
      } else{
      $session->msg("d", $errors);
        redirect("Π-doc_attached_end_sup?data=".$data_id, false);
      }
    }

?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php if($doc_edit['data_solu'] <> '2'):?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span><span>Acciones</span>
    </strong>
    <div class="pull-right">
      <td class="text-center" style="width: 5%;"><a class="btn btn-danger" href="Π-control_sub_data_requests_sup"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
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



  <form action="Π-end_sub_process_doc_sup?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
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


<?php if($doc_edit['data_solu'] === '2'):?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Anexar Archivo</span></strong>
    </div>
    <form action="Π-doc_attached_end_sup?data=<?php echo $data_id;?>" method="POST" enctype="multipart/form-data">
      <table class="table">
        <td class="text-center" style="width: 20%;"> 
          <div class="input-group">
          <?php if(!$dir_rev) {?>
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar documento<input type="file" name="file_upload" style="display: none;"></label></span>
            <input type="text" class="form-control" value="<?php echo decri_d_form(remove_junk($data_view['file_name_f']));?>   <?php echo decri_d_form(remove_junk($data_view['file_dir_f']));?>" readonly>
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
          <a class="btn btn-danger" href="Π-control_sub_data_requests_sup"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="submit" name="submit" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-paperclip"></span>Anexar</button>
        </td>
      </table>
    </form>
  </div></div></div>

<?php if(!$dir_rev) {?>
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
        <a href="Π-view_sub_attached_sup?data=<?php echo $data_id;?>" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver Información</button>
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
  <form action="Π-end_sub_solved_doc_sup?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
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


  <form action="Π-end_sub_cancel_doc_sup?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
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
        <a href="Π-view_sub_attached_sup?data=<?php echo $data_id;?>" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver Información</button>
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



<?php if(!$dir_rev) {?>

<?php } else{?>
<form action="Π-end_sub_solved_doc_sup?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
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

<form action="Π-end_sub_cancel_doc_sup?data=<?php echo spec_cha_e($data_view['id']);?>" method="POST" enctype="multipart/form-data">   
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

<?php include_once('layouts/footer.php');?>