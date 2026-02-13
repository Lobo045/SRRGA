<?php
  $page_title = 'Finalizar Proceso';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $recent_doc = join_docs_table_recent_Δ();
  $usermod      = $_SESSION["user_id"];
  $usattend     = $_SESSION["user_id"];
  $id           = (int)$_GET['data'];
  $results      = join_Δ_table_o_view($id,'1');
  $reply_1      = join_Δ_table_reply_1($id,'1');
  $reply_2      = join_Δ_table_reply_2($id,'1');
  $reply_log    = join_Δ_table_log_View($id);
  $all_concept  = find_allactive('d_type_concept');
  $date_mouth   = date_mouth('2023-'.$results['mounth_doc'].'-01 12:00:00');

  $results_ofi  = Δ_ofi_num($results['no_ofi']);
  
?>

<?php
if(isset($_POST['submit'])){
  $req_fields = array('check');
  if(empty($errors)){
    if($results['doc_sol'] == 1 || $results['doc_sol'] == 6 ){
      $update = update_process($id,$usattend);
      if($update && $db->affected_rows() === 1){
        $session->msg('s',"Solicitud liberada.");
        redirect('Δ-control_data_requests', false);
      }else{
        $session->msg('d','Error, favor de revisar los datos.');
        redirect('Δ-control_data_requests', false);
      }
    }
    
    else if($results['doc_sol'] == 2){
        $req_fields = array('fileDes');
        validate_fields($req_fields);
        if(empty($errors)){
          $m_name   = '0';
          $m_filed  = remove_junk($db->escape($_POST['fileDes']));
          $m_user   = remove_junk($db->escape($_POST['useradd-mod']));
          $date     = make_date();
          $dir_B    = "uploads/docs/S/Data-B";
          $docs     = new Docs();
          $docs->upload_docs_Δ_b($id,$_FILES['file_upload'],$m_filed,$date,$usermod,$dir_B);
          if($docs->process_docs_Δ_b()){
            //$berry2 = log_promodel('0',$date,$m_name,$usermod);
            $session->msg('s',"Solicitud terminada. ");
            redirect('Δ-control_data_requests', false);
          } else {
            $session->msg('d',' Lo siento, registro falló.');
            redirect('Δ-reply_doc_end', false);
          }
        } else{
          $session->msg("d", $errors);
          redirect('Δ-reply_doc_end',false);
        }
    }

  }else{
    $session->msg("d", $errors);
    redirect('Δ-control_data_requests', false);
  }
}
?>

<?php include_once('layouts/header.php'); ?>
<script>
  function habilitar1(value){
		if(value==true)
		{
			// habilitamos
			document.getElementById("ipadm").disabled=false;
		}else if(value==false){
			// deshabilitamos
			document.getElementById("ipadm").disabled=true;
		}
	}
</script>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<?php if($results['doc_sol'] == 1 || $results['doc_sol'] == 6 ): ?>
  <form action="Δ-reply_doc_end?data=<?php echo $results['id']; ?>" method="POST" enctype="multipart/form-data">
    <?php if($results['data_type'] === '1'): ?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span>  Datos de Solicitud <?php print_r($results_ofi[0]['ofi_num']); ?> 
</span></strong>
      <div class="pull-right">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
      </div>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 30%;">
        <label>Asunto:</label>
          <p class="form-view"><?php echo remove_junk($results['name_mod']);?></p>
        </td>
        <td class="text-center" style="width: 20%;"><label>Tipo:</label><p class="form-view">
          <?php if ($results['data_type'] === '1')
            echo '<span class="label label-info">Particular</span>';
            elseif ($results['data_type'] === '2')
            echo '<span class="label label-info">Dependencia</span>';
            elseif ($results['data_type'] === '3')
            echo '<span class="label label-danger">COVID</span>';
            elseif ($results['data_type'] === '4')
            echo '<span class="label label-info">Modulos</span>';?>
        </p></td>
      </table> 

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Descripcion:</th></tr>
        <td class="text-center" style="width: 30%;">
          <p class="form-view"><?php echo remove_junk($results['file_des']);?></p>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
      </table>

      <table class="table">
        <?php if(!is_null($results_ofi[0]['ofi_num'])): ?>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php print_r($results_ofi[0]['ofi_num']);?></p>
        </td>
        <?php else: ?>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php print_r($results['no_ofi']);?></p>
        </td>
        <?php endif ?>
        

        <td class="text-center" style="width: 10%;">
        <label class="control-label">Concepto:</label>
          <p class="form-view"><?php echo remove_junk($results['data_service_n']);?> 
          <?php $f_concept = find_connect_active('d_type_concept',$results['concept']); foreach ($f_concept as $con):
          if($results['data_service_n'] <= '1'){ echo remove_junk($con['con_name']);}
          if($results['data_service_n'] > '1'){ echo remove_junk($con['con_name_plural']);}
          endforeach;?></p>
        </td>

        <td class="text-center" style="width: 10%;">
          <label>En la Fecha:</label>
          <p class="form-view">Del Mes: <?php echo $date_mouth;?> del Año: <?php echo remove_junk($results['year_doc']);?></p>
        </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Usuario:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Particular:</label>
        <p class="form-view"><?php echo remove_junk($results['data_per']);?> <?php echo remove_junk($results['part']);?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio:</label>
        <p class="form-view">
          <?php 
          $file_dir_i   = remove_junk($results['file_dir_i']);
          $file_name_i  = remove_junk($results['file_name_i']);
          $dir_i        = $file_dir_i.'/'.$file_name_i;
          
          if (file_exists($dir_i)):?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
              <?php endif; ?>
          <?php endif; ?>

          <?php  if (!file_exists($dir_i)):?>
            <a href="Δ-edit_doc?id=<?php echo remove_junk($results['id']);?>&type=1"><span class="glyphicon-table-xl glyphicon-edit" title="Pendiente de guardar, datos faltantes" data-toggle="tooltip"></span></a>
          <?php endif; ?>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Documento Anexo:</th></tr>
      </table>

      <table class="table">
        <div class="pdf-view-div">
        <embed src= "<?php echo remove_junk($results['file_dir_a']);?>/<?php echo remove_junk($results['file_name_a']);?>">
        </div>
      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-eye-open"></span>Liberar</button>
        </td>
      </table>
      </div></div></div></div>
    <?php endif;?>

    <?php if($results['data_type'] === '2'): ?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span> Datos de Solicitud </span></strong>
      <div class="pull-right">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
      </div>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 30%;">
        <label>Asunto:</label>
          <p class="form-view"><?php echo remove_junk($results['name_mod']);?></p>
        </td>
        <td class="text-center" style="width: 20%;"><label>Tipo:</label><p class="form-view">
          <?php if ($results['data_type'] === '1')
            echo '<span class="label label-info">Particular</span>';
            elseif ($results['data_type'] === '2')
            echo '<span class="label label-info">Dependencia</span>';
            elseif ($results['data_type'] === '3')
            echo '<span class="label label-danger">COVID</span>';
            elseif ($results['data_type'] === '4')
            echo '<span class="label label-info">Modulos</span>';?>
        </p></td>
      </table> 

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Descripcion:</th></tr>
        <td class="text-center" style="width: 30%;">
          <p class="form-view"><?php echo remove_junk($results['file_des']);?></p>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
      </table>

      <table class="table">
        <?php if(!is_null($results_ofi[0]['ofi_num'])): ?>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php print_r($results_ofi[0]['ofi_num']);?></p>
        </td>
        <?php else: ?>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php print_r($results['no_ofi']);?></p>
        </td>
        <?php endif ?>

        <td class="text-center" style="width: 10%;">
        <label>No Oficio Dependencia:</label>
        <p class="form-view"><?php echo remove_junk($results['no_ofi_dep']);?></p>
        </td>

        <td class="text-center" style="width: 10%;">
        <label class="control-label">Concepto:</label>
          <p class="form-view"><?php echo remove_junk($results['data_service_n']);?> 
          <?php $f_concept = find_connect_active('d_type_concept',$results['concept']); foreach ($f_concept as $con):
          if($results['data_service_n'] <= '1'){ echo remove_junk($con['con_name']);}
          if($results['data_service_n'] > '1'){ echo remove_junk($con['con_name_plural']);}
          endforeach;?></p>
        </td>
    

        <td class="text-center" style="width: 10%;">
          <label>En la Fecha:</label>
          <p class="form-view">Del Mes: <?php echo $date_mouth;?> del Año: <?php echo remove_junk($results['year_doc']);?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Dependencia:</label>
          <p class="form-view"><?php echo remove_junk($results['dep_name']);?></p>
        </td>
      </table>

      <table class="table">

        <td class="text-center" style="width: 10%;">
        <label>Particular:</label>
        <p class="form-view"><?php echo remove_junk($results['data_per']);?> <?php echo remove_junk($results['part']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label>Puesto:</label>
          <p class="form-view"><?php echo remove_junk($results['data_position']);?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Dependencia:</label>
          <p class="form-view"><?php echo remove_junk($results['dep_name']);?></p>
        </td>
      </table>


      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Usuario:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Particular:</label>
        <p class="form-view"><?php echo remove_junk($results['part_sub']);?></p>
        </td>
      </table>


      <table class="table">
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio:</label>
        <p class="form-view">
          <?php 
          $file_dir_i   = remove_junk($results['file_dir_i']);
          $file_name_i  = remove_junk($results['file_name_i']);
          $dir_i        = $file_dir_i.'/'.$file_name_i;
          
          if (file_exists($dir_i)):?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
              <?php endif; ?>
          <?php endif; ?>

          <?php  if (!file_exists($dir_i)):?>
            <a href="Δ-edit_doc?id=<?php echo remove_junk($results['id']);?>&type=1"><span class="glyphicon-table-xl glyphicon-edit" title="Pendiente de guardar, datos faltantes" data-toggle="tooltip"></span></a>
          <?php endif; ?>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Documento Anexo:</th></tr>
      </table>

      <table class="table">
        <div class="pdf-view-div">
        <embed src= "<?php echo remove_junk($results['file_dir_a']);?>/<?php echo remove_junk($results['file_name_a']);?>">
        </div>
      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-eye-open"></span>Liberar</button>
        </td>
      </table>
      </div></div></div></div>
    <?php endif;?>

    <?php if($results['data_type'] === '3'): ?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span> Datos de Solicitud </span></strong>
      <div class="pull-right">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
      </div>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 30%;">
        <label>Asunto:</label>
          <p class="form-view"><?php echo remove_junk($results['name_mod']);?></p>
        </td>
        <td class="text-center" style="width: 20%;"><label>Tipo:</label><p class="form-view">
          <?php if ($results['data_type'] === '1')
            echo '<span class="label label-info">Particular</span>';
            elseif ($results['data_type'] === '2')
            echo '<span class="label label-info">Dependencia</span>';
            elseif ($results['data_type'] === '3')
            echo '<span class="label label-danger">COVID</span>';
            elseif ($results['data_type'] === '4')
            echo '<span class="label label-info">Modulos</span>';?>
        </p></td>
      </table> 

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Descripcion:</th></tr>
        <td class="text-center" style="width: 30%;">
          <p class="form-view"><?php echo remove_junk($results['file_des']);?></p>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
      </table>

      <table class="table">
        <?php if(!is_null($results_ofi[0]['ofi_num'])): ?>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php print_r($results_ofi[0]['ofi_num']);?></p>
        </td>
        <?php else: ?>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php print_r($results['no_ofi']);?></p>
        </td>
        <?php endif ?>

        <td class="text-center" style="width: 10%;">
        <label class="control-label">Concepto:</label>
          <p class="form-view"><?php $f_concept = find_connect_active('d_type_concept',$results['concept']); foreach ($f_concept as $con): echo remove_junk($con['con_name']); endforeach;?></p>
        </td>
      </table> 

      <table class="table">

        <td class="text-center" style="width: 10%;">
        <label>Particular:</label>
        <p class="form-view"><?php echo remove_junk($results['data_per']);?> <?php echo remove_junk($results['part']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
        <label>Puesto:</label>
          <p class="form-view"><?php echo remove_junk($results['data_position']);?></p>
        </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Usuario:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Particular:</label>
        <p class="form-view"><?php echo remove_junk($results['part_sub']);?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio:</label>
        <p class="form-view">
          <?php 
          $file_dir_i   = remove_junk($results['file_dir_i']);
          $file_name_i  = remove_junk($results['file_name_i']);
          $dir_i        = $file_dir_i.'/'.$file_name_i;
          
          if (file_exists($dir_i)):?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
              <?php endif; ?>
          <?php endif; ?>

          <?php  if (!file_exists($dir_i)):?>
            <a href="Δ-edit_doc?id=<?php echo remove_junk($results['id']);?>&type=1"><span class="glyphicon-table-xl glyphicon-edit" title="Pendiente de guardar, datos faltantes" data-toggle="tooltip"></span></a>
          <?php endif; ?>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Documento Anexo:</th></tr>
      </table>

      <table class="table">
        <div class="pdf-view-div">
        <embed src= "<?php echo remove_junk($results['file_dir_a']);?>/<?php echo remove_junk($results['file_name_a']);?>">
        </div>
      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-eye-open"></span>Liberar</button>
        </td>
      </table>
      </div></div></div></div>
    <?php endif;?>

    <?php if($results['data_type'] === '4'): ?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span> Datos de Solicitud </span></strong>
      <div class="pull-right">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
      </div>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 30%;">
        <label>Asunto:</label>
          <p class="form-view"><?php echo remove_junk($results['name_mod']);?></p>
        </td>
        <td class="text-center" style="width: 20%;"><label>Tipo:</label><p class="form-view">
          <?php if ($results['data_type'] === '1')
            echo '<span class="label label-info">Particular</span>';
            elseif ($results['data_type'] === '2')
            echo '<span class="label label-info">Dependencia</span>';
            elseif ($results['data_type'] === '3')
            echo '<span class="label label-danger">COVID</span>';
            elseif ($results['data_type'] === '4')
            echo '<span class="label label-info">Modulos</span>';?>
        </p></td>
      </table> 

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Descripcion:</th></tr>
        <td class="text-center" style="width: 30%;">
          <p class="form-view"><?php echo remove_junk($results['file_des']);?></p>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
      </table>

      <table class="table">
        <?php if(!is_null($results_ofi[0]['ofi_num'])): ?>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php print_r($results_ofi[0]['ofi_num']);?></p>
        </td>
        <?php else: ?>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php print_r($results['no_ofi']);?></p>
        </td>
        <?php endif ?>

        <td class="text-center" style="width: 10%;">
        <label>No Oficio Dependencia:</label>
        <p class="form-view"><?php echo remove_junk($results['no_ofi_dep']);?></p>
        </td>

        <td class="text-center" style="width: 10%;">
        <label class="control-label">Concepto:</label>
          <p class="form-view"><?php echo remove_junk($results['data_service_n']);?> 
          <?php $f_concept = find_connect_active('d_type_concept',$results['concept']); foreach ($f_concept as $con):
          if($results['data_service_n'] <= '1'){ echo remove_junk($con['con_name']);}
          if($results['data_service_n'] > '1'){ echo remove_junk($con['con_name_plural']);}
          endforeach;?></p>
        </td>
    

        <td class="text-center" style="width: 10%;">
          <label>En la Fecha:</label>
          <p class="form-view">Del Mes: <?php echo $date_mouth;?> del Año: <?php echo remove_junk($results['year_doc']);?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Dependencia:</label>
          <p class="form-view"><?php echo remove_junk($results['dep_name']);?></p>
        </td>
      </table>

      <table class="table">

        <td class="text-center" style="width: 10%;">
        <label>Particular:</label>
        <p class="form-view"><?php echo remove_junk($results['data_per']);?> <?php echo remove_junk($results['part']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label>Puesto:</label>
          <p class="form-view"><?php echo remove_junk($results['data_position']);?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Dependencia:</label>
          <p class="form-view"><?php echo remove_junk($results['dep_name']);?></p>
        </td>
      </table>


      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Usuario:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Particular:</label>
        <p class="form-view"><?php echo remove_junk($results['part_sub']);?></p>
        </td>
      </table>


      <table class="table">
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio:</label>
        <p class="form-view">
          <?php 
          $file_dir_i   = remove_junk($results['file_dir_i']);
          $file_name_i  = remove_junk($results['file_name_i']);
          $dir_i        = $file_dir_i.'/'.$file_name_i;
          
          if (file_exists($dir_i)):?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
              <?php endif; ?>
          <?php endif; ?>

          <?php  if (!file_exists($dir_i)):?>
            <a href="Δ-edit_doc?id=<?php echo remove_junk($results['id']);?>&type=1"><span class="glyphicon-table-xl glyphicon-edit" title="Pendiente de guardar, datos faltantes" data-toggle="tooltip"></span></a>
          <?php endif; ?>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Documento Anexo:</th></tr>
      </table>

      <table class="table">
        <div class="pdf-view-div">
        <embed src= "<?php echo remove_junk($results['file_dir_a']);?>/<?php echo remove_junk($results['file_name_a']);?>">
        </div>
      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-eye-open"></span>Liberar</button>
        </td>
      </table>
      </div></div></div></div>
    <?php endif;?>

    <?PHP//div Modal Entrega?>
          <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
            <div class="modal-header">
              <h3 class="modal-title" id="ModalbuttonLabel">
              <strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong>
              </h3>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <h4>Es correcta esta informacion?</h4>
              <p>Tome en cuenta que los deptos podran Visualizar, Contestar, Copiar y Almacenar la informacion presentada.</p>
              <table class="table table-striped">
                <tr>
                  <td class="text-center" style="width: 5%;">
                    <label for="check" class="control-label">Si es correcta:</u></label>
                    <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="check" value='1'>
                  </td>
                </tr>
              </table>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
              <button type="submit" name="submit" id="ipadm" disabled class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-send"></span>Publicar</button>
            </div>

          </div></div></div></div>
    <?php //Fin Modal ?>
  </form>
<?php endif; ?>

<?php if($results['doc_sol'] == 2): ?>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span> Datos de Solicitud </span></strong>
      <div class="pull-right">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
      </div>


      <form action="Δ-reply_doc_end?data=<?php echo $id;?>" method="POST" enctype="multipart/form-data">
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Finalizacion de Documento:</th></tr>
      </table>
      <table class="table">
          <td class="text-center"  style="width: 20%;">
            <div class="form-group"><div class="input-group">
              <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_upload" style="display: none;" ></label></span>
              <input type="text" class="form-control" readonly>
            </div>
          </td>
          <td class="text-center"  style="width: 20%;"></td>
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
          <button type="submit" name="Δ-reply_doc_end" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Respuesta</button>
        </td>
      </table>
    </form>


      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 30%;">
        <label>Asunto:</label>
          <p class="form-view"><?php echo remove_junk($results['name_mod']);?></p>
        </td>
        <td class="text-center" style="width: 20%;"><label>Tipo:</label><p class="form-view">
          <?php if ($results['data_type'] === '1')
            echo '<span class="label label-info">Particular</span>';
            elseif ($results['data_type'] === '2')
            echo '<span class="label label-info">Dependencia</span>';
            elseif ($results['data_type'] === '3')
            echo '<span class="label label-danger">COVID</span>';
            elseif ($results['data_type'] === '4')
            echo '<span class="label label-info">Modulos</span>';?>
        </p></td>
      </table> 

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Descripcion:</th></tr>
        <td class="text-center" style="width: 30%;">
          <p class="form-view"><?php echo remove_junk($results['file_des']);?></p>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
      </table>

      <table class="table">
        <?php if(!is_null($results_ofi[0]['ofi_num'])): ?>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php print_r($results_ofi[0]['ofi_num']);?></p>
        </td>
        <?php else: ?>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php print_r($results['no_ofi']);?></p>
        </td>
        <?php endif ?>

        <td class="text-center" style="width: 10%;">
        <label>No Oficio Dependencia:</label>
        <p class="form-view"><?php echo remove_junk($results['no_ofi_dep']);?></p>
        </td>

        <td class="text-center" style="width: 10%;">
        <label class="control-label">Concepto:</label>
          <p class="form-view"><?php echo remove_junk($results['data_service_n']);?> 
          <?php $f_concept = find_connect_active('d_type_concept',$results['concept']); foreach ($f_concept as $con):
          if($results['data_service_n'] <= '1'){ echo remove_junk($con['con_name']);}
          if($results['data_service_n'] > '1'){ echo remove_junk($con['con_name_plural']);}
          endforeach;?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label>En la Fecha:</label>
          <p class="form-view">Del Mes: <?php echo $date_mouth;?> del Año: <?php echo remove_junk($results['year_doc']);?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Dependencia:</label>
          <p class="form-view"><?php echo remove_junk($results['dep_name']);?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Particular:</label>
        <p class="form-view"><?php echo remove_junk($results['data_per']);?> <?php echo remove_junk($results['part']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label>Puesto:</label>
          <p class="form-view"><?php echo remove_junk($results['data_position']);?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Dependencia:</label>
          <p class="form-view"><?php echo remove_junk($results['dep_name']);?></p>
        </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Usuario:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
        <label>Particular:</label>
        <p class="form-view"><?php echo remove_junk($results['part_sub']);?></p>
        </td>
      </table>
      </div></div></div></div>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
      <strong><span class="glyphicon  glyphicon-edit"></span> <span>Respuestas</span></strong>
      <div class="pull-right">
      </div>
    </div>
    <table class="table"><?php//Titulo"?>
      <tr>
        <th class="text-center" style="width: 2%;">Oficios de Contestación:</th>
      </tr>
    </table>

    <?php if ($results['file_type_doc'] === '1'): ?>
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 50%;">Respuesta:</th>
          <th class="text-center" style="width: 5%;">Usuario Contesta:</th>
          <th class="text-center" style="width: 5%;">Depto:</th>
          <th class="text-center" style="width: 5%;">Documento:</th>
          <th class="text-center" style="width: 20%;">Fecha de Respuesta:</th>
          </tr>
        </thead>
        <tbody>


        <?php foreach ($reply_1 as $inhum):?>
          <?php if ($inhum['file_type_rep'] === '1' || $inhum['file_type_rep'] === '2'): //Mostrar contestación con Oficio?>
          <tr>
          <td class="text-center"> <?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['file_des_rep']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['usadd']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['area_name']); ?></td>
          <td class="text-center">
            <a href="Δ-sub_doc?doc=<?php echo remove_junk($inhum['id']); ?>">
              <span class="glyphicon-table-m glyphicon-file" title="Archivo oficio de respuesta." data-toggle="tooltip"></span>
            </a>
          </td>
          <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
          </tr>
        <?php endif; ?>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

    <table class="table"><?php//Titulo"?>
    <tr>
      <th class="text-center" style="width: 2%;">Respuestas Recientes:</th>
    </tr>
    </table>

    <?php if ($results['file_type_doc'] === '1'): ?>
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 50%;">Respuesta:</th>
          <th class="text-center" style="width: 5%;">Usuario Contesta:</th>
          <th class="text-center" style="width: 5%;">Depto:</th>
          <th class="text-center" style="width: 10%;">Fecha de Respuesta:</th>
          </tr>
        </thead>
        <tbody>


        <?php foreach ($reply_1 as $inhum):?>
        <?php if ($inhum['file_type_rep'] === '0'): //Mostrar contestación Sin oficio?>
          <tr>
          <td class="text-center"> <?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['file_des_rep']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['usadd']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['area_name']); ?></td>
          <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
          </tr>
        <?php endif; ?>
        <?php endforeach; ?>


        </tbody>
      </table>
    <?php endif; ?>

    <?php if ($results['file_type_doc'] === '2'):?>
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
          <th class="text-center" style="width: 30%;">Respuesta:</th>
          <th class="text-center" style="width: 5%;">Respuesta Depto:</th>
          <th class="text-center" style="width: 5%;">Solicitud:</th>
          <th class="text-center" style="width: 10%;">Depto:</th>
          <th class="text-center" style="width: 10%;">Fecha de Respuesta:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($reply_2 as $inhum):?>
          <tr>
          <td class="text-center"> <?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['name_mod']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['dept_des_reply']); ?></td>
          <td class="text-center">
            <?php 
            if (remove_junk($inhum['dept_reply']) === '2')
            echo '<span class="label label-success">Aceptado</span>';
            elseif (remove_junk($inhum['dept_reply']) === '1')
            echo '<span class="label label-danger">Rechazado</span>';
            ?>
          </td>
          <td class="text-center"><span class="label <?php echo remove_junk($inhum['label_type']); ?>"><?php echo remove_junk($inhum['name_tipo']); ?></span></td>
          <td class="text-center"><?php echo remove_junk($inhum['area_name']); ?></td>
          <td class="text-center"> <?php echo read_date($inhum['dept_fech_attend']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

  </div></div></div></div>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
      <strong><span class="glyphicon glyphicon-eye-open"></span> <span>Visto</span></strong>
      <div class="pull-right">
      </div>
    </div>
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 10%;">Visto por:</th>
          <th class="text-center" style="width: 10%;">Depto:</th>
          <th class="text-center" style="width: 10%;">Cantidad Vistas:</th>
          <th class="text-center" style="width: 10%;">Visto Inicial:</th>
          <th class="text-center" style="width: 10%;">Ultima Vista:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($reply_log as $inhum):?>
          <tr>
          <td class="text-center"><?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['uslog']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['area_name']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['count_log']); ?></td>
          <td class="text-center"><?php echo read_date($inhum['first_mov']); ?></td>
          <td class="text-center"><?php echo read_date($inhum['last_mov']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
  </div></div></div></div>
<?php endif; ?>




<?php include_once('layouts/footer.php'); ?>
