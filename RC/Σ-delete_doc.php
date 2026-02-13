<?php
  $page_title = 'Inhabilitar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Σ-a-data.php');
  page_require_level(9);
?>

<?php 
if($docs_view['doc_sol'] == 1 || $docs_view['doc_sol'] == 6 ){echo'';}
elseif ($docs_view['doc_sol'] <> 1 || $docs_view['doc_sol'] <> 6 )
{$session->msg('d','No se puede Inhabilitar ya que esta Publicada.'); 
  redirect('Σ-control_data_requests',false);}

elseif(!$docs_view){
  $session->msg("d","No se encuentra la información solicitada.");
  redirect('Σ-control_data_requests',false);
}
?>

<?php // Update
if(isset($_POST['Σ-delete_doc?data='.$data_id.''])){
  if(empty($errors)){
    if(file_exists($dir_i)){unlink($dir_i); $file_name_i = 'empty'; $file_type_i = NULL; $file_dir_i = NULL;}
    $req_fields     = array('data-01','check');
    $data_01        = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
    $check          = remove_junk($db->escape($_POST['check']));
    $m_tact         = remove_junk($docs_view['tip_acto']);
    $m_tproc        = remove_junk($docs_view['tip_process']);
    $date           = make_date();
    $query          = "UPDATE  s_binnacle_rc SET";
    $query         .=" file_name_i='{$file_name_i}',us_inhab='{$usid}',inhab_mov='{$date}',are_inhab='{$depto}',detail_inhab='{$data_01}',file_type_i='{$file_type_i}',file_dir_i='{$file_dir_i}',check_inhab='{$check}',file_size_i='0',last_mov='{$date}',doc_sol='9',active='0'";
    $query         .=" WHERE id ='{$id_decry}' AND active='1' AND doc_sol IN ('1','6')";
    $result         = $db->query($query);
    if($result && $db->affected_rows() === 1){
        $log = log_Σ($id_decry,'3',encri_d_form('Se inhabilita la peticion, se borra el archivo adjunto.'),$m_tact,$usid,$depto,$date,'1',$m_tproc,$record);
        $session->msg('s',"Solicitud Inhabilitada.");
        redirect('Σ-control_data_requests', false);
        } else {
          $session->msg('d','Error en Inhabilitar.');
          redirect('Σ-control_data_requests', false);
        }
    } else{
      $session->msg("d", $errors);
      redirect('Σ-control_data_requests',false);
  }
}
?>

<script>
	function habilitar1(value)
	{
		if(value==true)
		{document.getElementById("ipadm").disabled=false;}
    else if(value==false){document.getElementById("ipadm").disabled=true;}
	}
</script>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Editar Documento</span></strong>
  </div>

  <form action="Σ-delete_doc?data=<?php echo $data_id; ?>" method="POST" enctype="multipart/form-data">   
    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label class="control-label text-center">Ingresado el Día:</label>
        <p class="form-view"><?php echo read_date($docs_view['first_mov']);?></p>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label class="control-label text-center">Nombre Solicitante:</label>
        <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['nom_reg']).' '.decri_d_form($docs_view['apepat_reg']).' '.decri_d_form($docs_view['apemat_reg']));?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label text-center">Nombre en el Documento:</label>
        <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['nom_act']).' '.decri_d_form($docs_view['apepat_act']).' '.decri_d_form($docs_view['apemat_act']));?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label text-center">Peso de Documento:</label>
        <p class="form-view"><?php echo bytes(remove_junk($docs_view['file_size_i']));?></p>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-alert"></span>inhabilitar</button>
      </td>
    </table>

    <?PHP//div Modal Entrega?>
    <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title" id="ModalbuttonLabel">
        <strong><span class="glyphicon glyphicon-alert"></span>  <span>Atencion!</span></strong>
        </h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <h4>Desea inhabilitar esta entrada?</h4>
        <p>Tome en cuenta que la solicitud y datos no van a eliminarse, en cambio se eliminaran los archivo PDF almacenados, este paso solo puede realizarse antes de publicarlo o ponerlo en proceso.</p>
        <table class="table">
          <tr><th class="text-center" style="width: 30%;"><span id="counted_1">Detalle o razon para inhabilitar:</span> (Limite de caracteres: 300)</th></tr>
          <td class="text-center" style="width: 30%;">
          <textarea onkeyup="wordcounter_1(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-01" placeholder="Escriba aquí" rows="2" cols="120" maxlength="300" title="Detalle de la razon para inhabilitar esta entrada." data-toggle="tooltip" required></textarea>
          </td>
          </tr>
        </table>
        <table class="table table-striped">
          <tr>
            <td class="text-center" style="width: 5%;">
              <label for="check" class="control-label">Si, inhabilitar la entrada:</u></label>
              <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="check" value='1'>
            </td>
          </tr>
        </table>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Cancelar</button>
        <button type="submit" name="Σ-delete_doc?data=<?php echo $data_id;?>" id="ipadm" disabled class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-arrow-right"></span>Continuar</button>
      </div>

    </div></div></div></div>
    <?php //Fin Modal ?>
  </form>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
