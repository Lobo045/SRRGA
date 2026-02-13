<?php
  $page_title = 'Edicion';
  require_once('includes/load.php');
  include_once('layouts/header.php');

  // Checkin What level user has permission to view this page
  page_require_level(9);
  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);
  $data_page  = $_GET['page'];
  $page_decry = spec_cha_d($data_page);
  $data_edit  = Ψ_find_by_id('p_usupport',$id_decry);
?>
<?php
  //if(!$data_edit){
  //$session->msg("d","No se encuentran los datos.");
  //redirect('Ψ-request_au');
  //}

  //if($data_edit['solu_dept'] === '2'){
  //  $session->msg("w","ya se encuentra en Proceso.");
  //  redirect('Ψ-request_au');
  //}

  //if($data_edit['solu_dept'] === '4'){
  //  $session->msg("d","ya se encuentra en Finalizado.");
  //  redirect('Ψ-request_au');
  //}
?>
<?php
    if(isset($_POST['submit'])){
      if(empty($errors)){
        $id       = $data_edit['id'];
        $m_name   = remove_junk($data_edit['name_mod']);
        $m_tdoc   = remove_junk($data_edit['file_type_doc']);
        $m_filed  = remove_junk($data_edit['file_des']);
        $date     = make_date(); //Fecha
        $Month    = date('m');
        $Year     = date('Y');
        $name     = remove_junk($data_edit['file_name_a']);
      if(is_null($data_edit['file_name_a']))
      {
      $PathC      = $Year.'/'.$Month;
      $dir_i      = 'uploads/docs/Ψ/Arch';
      $dir_c      = $dir_i."/".$PathC;
      if (!file_exists($dir_c)) {
      mkdir($dir_c, 0777, true);
      }}
      else{
        $dir_c  = decri_d_form(remove_junk($data_edit['file_dir_a']));
      }
        $date   = make_date();
        $docs   = new doc_Ψ();
        $docs->edit_docs_Ψ_a($id,$_FILES['file_upload'],$dir_c);
          if($docs->process_docs_update_Ψ_a()){
            $session->msg('s',"Documento editado exitosamente. ");
            //redirect('Ψ-control_data_requests', false);
            redirect("Ψ-doc_attached_arch?data=".$data_id."&page=".$data_page, false);
          } else {
            $err = remove_junk($_FILES['file_upload']['error']);
            $session->msg('d',join($docs->errors));
            redirect("Ψ-doc_attached_arch?data=".$data_id."&page=".$data_page, false);
          }
      } else{
      $session->msg("d", $errors);
        redirect("Ψ-doc_attached_arch?data=".$data_id."&page=".$data_page, false);
      }
    }

?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Anexar Archivo</span></strong>
    </div>
    <form action="Ψ-doc_attached_arch?data=<?php echo $data_id;?>&page=<?php echo $data_page;?>" method="POST" enctype="multipart/form-data">
      <table class="table">
        <td class="text-center" style="width: 20%;"> 
          <div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar documento<input type="file" name="file_upload" style="display: none;"></label></span>
            <input type="text" class="form-control" value="<?php echo decri_d_form(remove_junk($data_edit['file_name_a']));?>" readonly>
          </div>
        </td>
      </table>
      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
          <a class="btn btn-danger" href="<?php echo $page_decry;?>?data=<?php echo $data_id;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Anexar</button>
        </td>
      </table>
    </form>
  </div></div></div>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-link"></span><span>Vista Documento Actual</span></strong>
        <div class="pull-right">
        </div>
    </div>
    <?php if(!$data_edit['file_name_a']): {?>
      <div class="panel-body">
        <table class="table">
          <td class="text-center" style="width: 30%;">
            <p class="form-view">Sin archivo Anexo</p>
          </td>
        </table>
      </div>
    <?php } else: {?>
      <div class="panel-body">
      <div class="pdf-view-div"><embed class="pdf-view" src= "<?php echo decri_d_form(remove_junk($data_edit['file_dir_a']));?>/<?php echo decri_d_form(remove_junk($data_edit['file_name_a']));?>"></div>
    </div>
      <?php } endif; ?>
  </div></div></div>

<?PHP//div Modal Carga?>
<div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
    <h3 class="modal-title" id="ModalbuttonLabel">
    <strong><span class="glyphicon glyphicon-alert"></span>  <span>Espere un Momento</span></strong>
    </h3>
  </div>
  <div class="modal-body">
  <div align="center"><h1>Generando Oficio</h1></div>
  <div align="center"><p><img src="libs\images\loader\preloader.gif" width="100" height="100" alt="Charge"></p></div>
  </div>
  <div class="modal-footer">
  </div>
</div></div></div>
<?php //Fin Modal ?>

<?php include_once('layouts/footer.php');?>