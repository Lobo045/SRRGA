<?php
  $page_title = 'Subir Documento';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Γ-a-data.php');
  page_require_level(9);
  $user         = current_user();
  $usdata       = remove_junk(ucfirst($user['id']));
  $usposition   = remove_junk(ucfirst($user['user_carg']));
  $area         = remove_junk(ucfirst($user['user_dept']));
?>

<?php
    if(isset($_POST['submit'])){
    $req_fields   = array('data-01','data-02');
    validate_fields($req_fields);
    if(empty($errors)){
    $data_01 = remove_junk($db->escape($_POST['data-01'])); //Nombre de Asunto
    $data_02 = remove_junk($db->escape($_POST['data-02'])); //Descripción
    $data_03 = "uploads/docs/Pi/".$usdata;
    $data_07 = make_date(); //Fecha
    $record  = encri_d_form(date("dmYgis"));
    $docs = new DocsΓ();
    $docs->upload_docs_Γ_i($_FILES['file_upload'],$data_01,$data_02,$data_03,$data_07,$usdata,$area,$record);
    if($docs->process_docs_Γ_i()){
      $log = log_Γ($id_decry,'1',encri_d_form('Se Agrega archivo.'),$usdata,$area,$date,$date,'1',$record);
      $session->msg('s',"Documento agregado exitosamente. ");
      redirect('Γ-control_data_requests', false);
    } else {
      $session->msg('d',' Lo siento, registro falló. '.join($docs->errors).' ');
      redirect('Γ-add_doc', false);
    }
  } else{
   $session->msg("d", $errors);
    redirect('Γ-add_doc',false);
  }
 }

?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<form method="post" action="Γ-add_doc" enctype="multipart/form-data" class="clearfix">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-envelope"></span> <span>Subir</span></strong>
    <div class="pull-right">

    </div>
    </div>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
    </table>
    <table class="table">
      <td class="text-center" style="width: 30%;">
        <label for="data-01">No. Oficio o Asunto:</label>
        <input type="text" class="form-control" name="data-01" placeholder="No. Oficio o Asunto" title="Numero de Oficio o asunto del documento (Limite 40 caracteres)." data-toggle="tooltip" maxlength="40" required>
        </td>
        <td class="text-center" style="width: 5%;">
        <div id="result-data-01"></div>
      </td>

      <td class="text-center" style="width: 20%;"></td>
    </table> 

    <table class="table">
      <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
      <td class="text-center" style="width: 30%;">
      <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-02" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripción." data-toggle="tooltip" required></textarea>
      </td>
      </tr>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y menos de 150MB de peso)</th></tr>
    </table>
    <table class="table">
    <td class="text-center" style="width: 20%;"></td>
      <td class="text-center"  style="width: 30%;">
        <div class="form-group"><div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_upload" style="display: none;" required></label></span>
            <input type="text" class="form-control" disabled readonly>
        </div>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table> 

    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Guardar</button>
      </td>
    </table>

    </div></div></div></div>
    </form>


<?php include_once('layouts/footer.php'); ?>