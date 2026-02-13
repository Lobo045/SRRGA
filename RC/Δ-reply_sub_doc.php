<?php
  $page_title = 'Contestar';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $recent_doc = join_docs_table_recent_Δ();
  $all_tip = find_all('tip_enc');
  $usermod = $_SESSION["user_id"];
  $id     = (int)$_GET['data'];
  $prueba = '1';
?>

<?php
    if(isset($_POST['submit'])){
    $req_fields = array('fileDes' );
    validate_fields($req_fields);
    if(empty($errors)){
    $m_name   = '0';
    $m_filed  = remove_junk($db->escape($_POST['fileDes']));
    $m_user   = remove_junk($db->escape($_POST['useradd-mod']));
    $date     = make_date();
    $dir      = "uploads/docs/O/Data-B"."/".$Year."/".$Month;
    $docs     = new Docs();
    $docs->upload_docs_Δ_c($id,$_FILES['file_upload'],$m_filed,$date,$usermod);
    if($docs->process_docs_Δ_c()){
      //$berry2 = log_promodel('0',$date,$m_name,$usermod);
      $session->msg('s',"Solicitud terminada. ");
      redirect('Δ-control_sub_data_requests', false);
    } else {
      $session->msg('d',' Lo siento, registro falló.');
      redirect('Δ-reply_sub_doc', false);
    }
  } else{
   $session->msg("d", $errors);
    redirect('Δ-reply_sub_doc',false);
  }
 }

?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
      <strong><span class="glyphicon glyphicon-flag"></span> <span>Contestar</span></strong>
      <div class="pull-right">
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#Modalnote"><span class="glyphicon-btn-xl glyphicon-exclamation-sign"></span><span>Ayuda para convertir PDF</button>
      </div>
    </div>


    <form action="Δ-reply_sub_doc?data=<?php echo $id;?>" method="POST" enctype="multipart/form-data">
      <table class="table">
          <td class="text-center"  style="width: 20%;">
            <div class="form-group"><div class="input-group">
              <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_upload" style="display: none;" ></label></span>
              <input type="text" class="form-control" readonly>
            </div>
          </td>
      </table> 

      <table class="table">
          <td class="text-center" style="width: 20%;">
            <Table class="table">
              <td class="text-center" style="width: 20%;">
                <label for="fileDes" class="control-label">Descripción de Finalizacion (Maximo 300 Caracteres): <span id="counted">Conteo</span></label>
                <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="fileDes" placeholder="Descripción Respuesta" rows="2" cols="120" maxlength="300" required><?php echo remove_junk($results['file_des_assign']);?></textarea>
              </td>
            </Table>

          </td> 
      </table>
      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
          <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>

        <td class="text-center" style="width: 5%;">
          <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Respuesta</button>
        </td>
      </table>
    </form>
</div></div></div></div>

<?php include_once('layouts/footer.php'); ?>
