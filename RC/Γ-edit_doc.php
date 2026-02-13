<?php
  $page_title = 'Edición de Petición';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Γ-a-data.php');
  page_require_level(9);
?>

<?php 
$data_03_s = remove_junk($db->escape($_POST['data-03-s'])); //Departamento asignado del procedimiento a atender  
$data_acto = find_acto_Σ($data_03_s);
foreach ($data_acto as $dact):?>
  <?php $data_03 = remove_junk($dact['tip_acto']);?>
<?php endforeach; ?>

<?php 
  if(!$doc_edit || $doc_edit['check_inhab'] == '1'){
    $session->msg("d","No se encuentra la información solicitada.");
    redirect('Γ-control_data_requests',false);
  }

//$docs_count = join_Σ_sum_docs($doc_edit['id']);  foreach ($docs_count as $rdocs): if ($rdocs['docs'] === '0') echo '0'; elseif ($rdocs['docs'] > '0');  endforeach;
//if($rdocs['docs'] === '0' AND $doc_edit['us_add'] === $usdata){echo'';}

if ($doc_edit['us_add'] <> $usdata)
{$session->msg('d','No es el usuario que subio el archivo.'); 
redirect('Γ-control_data_requests',false);}


//elseif ($rdocs['docs'] > '0')
//{$session->msg('d','hay oficios presentados en la Solicitud, no se puede modificar.'); 
//  redirect('Γ-control_data_requests',false);}
?>

<?php
$record   = remove_junk($doc_edit['record']);
if($select_decry === '1'){
  if(isset($_POST['submit'])){
    $req_fields = array('data-01','data-02');
    validate_fields($req_fields);
    if(empty($errors)){
      $id_m     = $doc_edit['id'];
      $data_01  = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
      $data_02  = encri_d_form(remove_junk($db->escape($_POST['data-02'])));
      $data_03  = $usdata;
      $data_04  = $date;
      $data_05  = $area;
      $data_06  = $date;
      $data_07  = '1';
      if(update_docs_Γ($id_m,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07))
      {$log = log_Γ($id_decry,'2',encri_d_form('Se edita los datos.'),$usdata,$area,$date,$date,'1',$record); $session->msg('s',"datos editados. "); redirect('Γ-control_data_requests', true);}
      else {$session->msg('d',' Lo siento, registro falló.'); redirect('Γ-edit_doc?data='.$data_id.'&select='.$data_select.'', false);}
    }
  }
}

  if($select_decry === '3'){
    if(isset($_POST['submit'])){
      if(empty($errors)){
        $id_m     = encri_d_form($doc_edit['id']);
        $date     = make_date(); //Fecha
        $Month    = date('m');
        $Year     = date('Y');
        $name     = remove_junk($doc_edit['file_name_i']);
        $dir_i    = remove_junk($doc_edit['file_dir_i']);
        $docs     = new DocsΓ();
        $docs->edit_docs_Γ_i($id_m,$_FILES['file_upload'],$dir_i,$usdata,$area);
          if($docs->process_docs_update_Γ_i()){
            $log = log_Γ($id_decry,'3',encri_d_form('Se remplaza el archivo.'),$usdata,$area,$date,$date,'1',$record);
            $session->msg('s',"Archivo Remplazado.");
            redirect('Γ-edit_doc?data='.$data_id.'&select='.spec_cha_e('3').'', false);
          } else {
            $err = remove_junk($_FILES['file_upload']['error']);
            $session->msg('d',join($docs->errors));
            redirect('Γ-edit_doc?data='.$data_id.'&select='.spec_cha_e('3').'', false);
          }
      } else{
      $session->msg("d", $errors);
        redirect('Γ-edit_doc?data='.$data_id.'&select='.spec_cha_e('3').'',false);
      }
    }
  }
?>

<script>
	function habilitar1(value){
		if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-1").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-1").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-2").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-2").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-3").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-3").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-4").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-4").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-5").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-5").disabled=true;
		}
	}
</script>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php if($select_decry === '0'): ?>
  <?php // Botones ?>
  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-th-list"></span>
        <span>Seleccionar:</span>
        </strong>
      </div>
      <div class="panel-body">
        <a href="Γ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('1');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Datos</a>
        <a href="Γ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('3');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Archivo</a>
        <a class="btn btn-danger" href="Γ-control_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Solicitudes</a>
      </div>
    </div>
  </div>
  </div>
<?php endif; ?>

<?php if($select_decry === '1'):
  if ($doc_edit['us_add'] <> $usdata){$session->msg('d','No es el usuario que solicita.'); redirect('Γ-control_data_requests',false);} //Solo Vista Seleccion 1 Edicion Datos?>
    <form action="Γ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo $data_select;?>" method="POST" enctype="multipart/form-data">
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
        <div class="panel-format-neutral">
          <strong><strong><span class="glyphicon-panel glyphicon-pencil"></span> <span>Editar</span></strong>
          <div class="pull-right"></div>
        </div>
          <table class="table">
            <td class="text-center" style="width: 10%;">
              <label for="data-01">Asunto:</label>
              <input type="text" class="form-control" name="data-01" placeholder="Nombre" title="Nombre de la persona que solicita el tramite." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['file_title']));?>" maxlength="40" autocomplete="off" required>
            </td>
            <td class="text-center" style="width: 10%;">
            </td>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;"><span id="counted_1">Detalle, Conteo:</span> (Limite de caracteres: 1000)</th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter_1(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-02" placeholder="Escriba aquí" rows="3" cols="120" maxlength="1000" title="Detalle explicado de lo incorrecto en la documentación." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($doc_edit['file_detail']));?></textarea>
            </td>
            </tr>
          </table>

        <table class="table">
          <td class="text-center" style="width: 40%;"></td>
          <td class="text-center" style="width: 5%;"><a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
          <td class="text-center" style="width: 5%;"><button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button></td>
        </table>
      </div></div></div></div>
    </form>
<?php endif; ?>

<?php if($select_decry === '3'):?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Editar Archivo</span></strong>
    </div>

    <form action="Γ-edit_doc?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('3');?>" method="POST" enctype="multipart/form-data">
      <table class="table">
        <td class="text-center" style="width: 20%;"> 
          <div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar nuevo documento<input type="file" name="file_upload" style="display: none;"></label></span>
            <input type="text" class="form-control" value="<?php echo decri_d_form(remove_junk($doc_edit['file_name_i']));?>" readonly>
          </div>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>

        <td class="text-center" style="width: 5%;">
          <a class="btn btn-danger" href="Γ-control_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>

        <td class="text-center" style="width: 5%;">
        <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Remplazar</button>
        </td>
      </table>
    </form>
  </div></div></div></div>

  <?php if($doc_edit['file_size_i'] <> '0'):{?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
        <strong><span class="glyphicon-panel glyphicon-link"></span><span>Vista Documento</span></strong>
        <div class="pull-right">
        </div>
      </div>
      <div class="panel-body">

      <?php if(file_exists($dir_i)):{?>
      <div class="pdf-view-div">
          <embed class="pdf-view" src= "<?php echo remove_junk($dir_i);?>">
      </div>
      <?php } ?>

      <?php else:{?>
        <table class="table">
          <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Vista de Documento:</label>
            <p class="form-view">Documento Dañado o no es Visible</p>
          </td>
        </table>
      <?php } ?>
      <?php endif;?>
    </div>
  </div></div></div></div>
  <?php } ?>
  <?php endif; ?>


<?php endif; ?>

<?PHP//div Modal Carga?>
<div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
    <h3 class="modal-title" id="ModalbuttonLabel">
    <strong><span class="glyphicon glyphicon-alert"></span><span>Espere un Momento</span></strong>
    </h3>
  </div>
  <div class="modal-body">
  <div align="center"><h1>Actualizando</h1></div>
  <div align="center"><p><img src="libs\images\loader\preloader.gif" width="100" height="100" alt="Charge"></p></div>
  </div>

  <div class="modal-footer">

  </div>

</div></div></div></div>
<?php //Fin Modal ?>

<?php include_once('layouts/footer.php'); ?>
