<?php
  $page_title = 'Edición de Petición';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Π-a-data.php');
  page_require_level(9);
  $all_origin  = find_table_dept('pi_origin','list','ASC',$area);

  if ($doc_edit['us_add'] <> $usdata)
  {$session->msg('d','No es el usuario que subio el archivo.'); 
  redirect('Π-control_data_requests',false);}
  
  elseif($doc_edit['check_asign'] === '1'){
    $session->msg("d","La petición ya ha sido aceptado/a por la persona asignado/a.");
    redirect('Π-control_data_requests');
  }
  elseif($doc_edit['check_asign'] === '2'){
    $session->msg("d","La petición ya ha sido rechazado/a por la persona asignado/a.");
    redirect('Π-control_data_requests');
  }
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
    redirect('Π-control_data_requests',false);
  }

//$docs_count = join_Σ_sum_docs($doc_edit['id']);  foreach ($docs_count as $rdocs): if ($rdocs['docs'] === '0') echo '0'; elseif ($rdocs['docs'] > '0');  endforeach;
//if($rdocs['docs'] === '0' AND $doc_edit['us_add'] === $usdata){echo'';}

if ($doc_edit['us_add'] <> $usdata)
{$session->msg('d','No es el usuario que subio el archivo.'); 
redirect('Π-control_data_requests',false);}


//elseif ($rdocs['docs'] > '0')
//{$session->msg('d','hay oficios presentados en la Solicitud, no se puede modificar.'); 
//  redirect('Π-control_data_requests',false);}
?>

<?php
$record   = remove_junk($doc_edit['record']);
if($select_decry === '1'){
  if(isset($_POST['submit'])){
    $req_fields = array('data-01','data-02');
    validate_fields($req_fields);
    if(empty($errors)){
      $id_m     = $doc_edit['id'];
      $data_01  = encri_d_form(remove_junk($db->escape($_POST['data-01']))); //Nombre de Asunto
      $data_02  = encri_d_form(remove_junk($db->escape($_POST['data-02']))); //Descripción



      $data_03 = encri_d_form(remove_junk($db->escape($_POST['data-03']))); // No. Oficio
      $data_04 = encri_d_form(remove_junk($db->escape($_POST['data-04']))); // Titular
      $data_05 = encri_d_form(remove_junk($db->escape($_POST['data-05']))); // Nombre Particular
      $data_06 = encri_d_form(remove_junk($db->escape($_POST['data-06']))); // Apellido Parterno Particular
      $data_07 = encri_d_form(remove_junk($db->escape($_POST['data-07']))); // Apellido Materno Particular
      $data_08 = remove_junk($db->escape($_POST['data-08'])); // Dependencia
      $data_09 = remove_junk($db->escape($_POST['data-09'])); // Limite





      $data_20  = $usdata;
      $data_21  = $date;
      $data_22  = $area;
      $data_23  = $date;
      $data_24  = '1';
      if(update_docs_Π($id_m,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09,$data_20,$data_21,$data_22,$data_23,$data_24))
      {$log = log_Π($id_decry,'2',encri_d_form('Se edita los datos.'),$usdata,$area,$date,$date,'1',$record); $session->msg('s',"datos editados. "); redirect('Π-control_data_requests', true);}
      else {$session->msg('d',' Lo siento, registro falló.'); redirect('Π-edit_doc?data='.$data_id.'&select='.$data_select.'', false);}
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
        $docs     = new Docs_Π();
        $docs->edit_docs_Π_i($id_m,$_FILES['file_upload'],$dir_i,$usdata,$area);
          if($docs->process_docs_update_Π_i()){
            $log = log_Π($id_decry,'3',encri_d_form('Se remplaza el archivo.'),$usdata,$area,$date,$date,'1',$record);
            $session->msg('s',"Archivo Remplazado.");
            redirect('Π-edit_doc?data='.$data_id.'&select='.spec_cha_e('3').'', false);
          } else {
            $err = remove_junk($_FILES['file_upload']['error']);
            $session->msg('d',join($docs->errors));
            redirect('Π-edit_doc?data='.$data_id.'&select='.spec_cha_e('3').'', false);
          }
      } else{
      $session->msg("d", $errors);
        redirect('Π-edit_doc?data='.$data_id.'&select='.spec_cha_e('3').'',false);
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
        <a href="Π-edit_doc?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('1');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Datos</a>
        <a href="Π-edit_doc?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('3');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Archivo</a>
        <a class="btn btn-danger" href="Π-control_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Solicitudes</a>
      </div>
    </div>
  </div>
  </div>
<?php endif; ?>

<?php if($select_decry === '1'):
  if ($doc_edit['us_add'] <> $usdata){$session->msg('d','No es el usuario que solicita.'); redirect('Π-control_data_requests',false);} //Solo Vista Seleccion 1 Edicion Datos?>
    <form action="Π-edit_doc?data=<?php echo $data_id;?>&select=<?php echo $data_select;?>" method="POST" enctype="multipart/form-data">
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
        <div class="panel-format-neutral">
          <strong><strong><span class="glyphicon-panel glyphicon-pencil"></span> <span>Editar</span></strong>
          <div class="pull-right"></div>
        </div>
          <table class="table">
            <td class="text-center" style="width: 5%;"></td>
            <td class="text-center" style="width: 30%;">
              <label for="data-01">Asunto:</label>
              <input type="text" class="form-control" name="data-01" placeholder="Nombre" title="Nombre de la persona que solicita el tramite." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['file_title']));?>" maxlength="40" autocomplete="off" required>
            </td>
            <td class="text-center" style="width: 30%;">
              <label for="data-03">Oficio:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-03" placeholder="No. Oficio" title="Numero de Oficio (Limite 40 caracteres)." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['no_ofi_dep']));?>" maxlength="40" required>
            </td>
            <td class="text-center" style="width: 5%;"></td>
          </table>


          <table class="table">
            <tr><th class="text-center" style="width: 30%;">Datos 2:</th></tr>
          </table>
          <table class="table">
          <td class="text-center" style="width: 10%;">
            <label for="data-04">Titulo:</label>
            <input type="text" class="form-control" name="data-04" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['data_per']));?>" maxlength="10" required>
            </td>
            <td class="text-center" style="width: 20%;">
              <label for="data-05">Nombre Particular:</label>
              <input type="text" class="form-control" name="data-05" placeholder="Nombre" title="Limite 40 caracteres" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['data_name']));?>" maxlength="40" required>
            </td>
            <td class="text-center" style="width: 20%;">
              <label for="data-06">Apellido Parterno Particular:</label>
              <input type="text" class="form-control" name="data-06" placeholder="Apellido Paterno" title="Limite 40 caracteres" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['data_appat']));?>" maxlength="40" required>
            </td>
            <td class="text-center" style="width: 20%;">
              <label for="data-07">Apellido Materno Particular:</label>
              <input type="text" class="form-control" name="data-07" placeholder="Apellido Materno" title="Limite 40 caracteres" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($doc_edit['data_apmat']));?>" maxlength="40" required>
            </td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 20%;"></td>
            <td class="text-center" style="width: 40%;">
              <label for="data-08" class="control-label">Origen</label>
              <select class="form-control" name="data-08" placeholder="Seleccionar" placeholder="Dependencia" title="Dependencia a la que pertenece el documento." data-toggle="tooltip" required> <?PHP //required?>
              <option value="">[Seleccionar]</option>
              <option value="0">N/A</option>
              <?php  foreach ($all_origin as $depend): ?>
              <option value="<?php echo (int)$depend['id']?>" <?php if($doc_edit['data_dep'] === $depend['id']): echo "Selected"; endif; ?>>
              <?php echo decri_d_form($depend['dep_name'])?></option>
              <?php endforeach; ?>
              </select>
            </td>
            <td class="text-center" style="width: 20%;"></td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 20%;"></td>
            <td class="text-center" style="width: 20%;">
            <label for="data-09" class="control-label">Fecha Limite:</label>
            <input type="date" class="form-control" name="data-09" placeholder="Fecha límite de Atención" title="Fecha límite de Atención" data-toggle="tooltip" min="1800-01-01" max="2050-01-01" autocomplete="off" value="<?php echo remove_junk($doc_edit['data_flimit']);?>" required>
            </td>
            <td class="text-center" style="width: 20%;"></td>
          </table>


          <table class="table">
            <tr><th class="text-center" style="width: 30%;"><span id="counted">Detalle, Conteo:</span> (Limite de caracteres: 1000)</th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-02" placeholder="Escriba aquí" rows="3" cols="120" maxlength="1000" title="Detalle explicado de lo incorrecto en la documentación." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($doc_edit['file_detail']));?></textarea>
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

    <form action="Π-edit_doc?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('3');?>" method="POST" enctype="multipart/form-data">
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
          <a class="btn btn-danger" href="Π-control_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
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
