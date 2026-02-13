<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $recent_doc = join_docs_table_recent_Δ();
  $usermod        = $_SESSION["user_id"];
  $usattend       = $_SESSION["user_id"];
  $user           = current_user();
  $area           = remove_junk(ucfirst($user['user_dept']));
  $id             = (int)$_GET['data'];
  $results_insert = data_Δ_incert((int)$_GET['data']);
  $reply_select   = (int)$_GET['reply'];
  $results        = join_Δ_table_o_view((int)$_GET['data'],'1');
  $reply_1        = join_Δ_table_reply_1((int)$_GET['data'],'1');
  $reply_2        = join_Δ_table_reply_2((int)$_GET['data']);
  $reply_log      = join_Δ_table_log_View((int)$_GET['data']);
  $all_concept    = find_allactive('d_type_concept');
  $date_mouth     = date_mouth('2023-'.$results['mounth_doc'].'-01 12:00:00');

  $sql_NoOficio = ["","DT-PF-55/2025","DT-PF-56/2025","DT-PF-57/2025","DT-PF-58/2025","DT-PF-59/2025","DT-PF-60/2025"];


  if($results['no_ofi'] <= 6){
    if($results['data_year'] === '2026'){
      $temp = get_sub_nums(remove_junk($results['no_ofi'])); 
      $NoSubsidio = $temp[0]['ofi_num'];
    }else{
      $NoSubsidio = $sql_NoOficio[$results['no_ofi']];
    }
  }else{
    $NoSubsidio = $results['no_ofi'];
  }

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
        $req_fields = array('data-2');
        validate_fields($req_fields);
        if(empty($errors)){
          //$data_01   = remove_junk($db->escape($_POST['data-1']));
          $type_doc       = remove_junk($results['file_type_doc']);             // Subsidios / Oficios
          $depto_assig    = remove_junk($results_insert['file_dept_assign']);   //Depto Asignado
          $data_02        = remove_junk($db->escape($_POST['data-2']));         //Descripcion de Respuesta
          $data_03        = remove_junk($results['id']);                        //Identificador
          $date           = make_date();                                        //Fecha

          //if($data_01 === '1'){//Rechazado Subsidios / Oficios
            //$data_04        = '5';
            //$data_15        = '5';//Solucion fuera de la copia
            //$depto_assig    = '0';
          //}
          //else{//Aceptado
            //$data_04        = '2';
            //$data_15        = '2';//Solucion fuera de la copia
            //$depto_assig    = remove_junk($results_insert['file_dept_assign']);
          //}

          $query  = "INSERT INTO d_sub_cont_doc (";
          $query .="id_sub,file_des_rep,doc_sol,us_add,first_mov,last_mov,file_dept_assign,file_type_doc,active,file_type_rep,visible";
          $query .=") VALUES ("; 
          $query .="'{$data_03}','{$data_02}','2','{$usattend}','{$date}','{$date}','{$area}','{$type_doc}','1','0','1'";
          $query .=")"; 
          if($db->query($query)){
            //$insert_data = insert_invalidate(($data_01,$data_02,$data_03,$data_04,$useradd,$date);
            $session->msg('s',"Respuesta Ingresada");
            redirect('Δ-reply_doc?data='.$id, false);
          } else {
            $session->msg('d',' Lo siento, falló el registro.');
            redirect('Δ-control_data_requests', false);
          }
          } else{
          $session->msg("d", $errors);
          redirect('Δ-control_data_requests',false);
        }
    }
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

<?php if($results['doc_sol'] == 1 || $results['doc_sol'] == 6): ?>
  <form action="Δ-reply_doc?data=<?php echo $results['id']; ?>" method="POST" enctype="multipart/form-data">
    <?php if($results['data_type'] === '1'): ?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
      <div class="pull-right">
      <td class="text-center" style="width: 1%;"><a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
        <td class="text-center" style="width: 30%;">
          <label>Identificador Interno:</label>
          <p class="form-view"><?php echo remove_junk($results['data_id_int']);?></p>
        </td>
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
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php echo $NoSubsidio;?></p>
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
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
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
        <td class="text-center" style="width: 1%;"><a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
      <div class="pull-right">
      <td class="text-center" style="width: 1%;"><a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
        <td class="text-center" style="width: 30%;">
          <label>Identificador Interno:</label>
          <p class="form-view"><?php echo remove_junk($results['data_id_int']);?></p>
        </td>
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
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php echo $NoSubsidio;?></p>
        </td>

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
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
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
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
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
        <td class="text-center" style="width: 30%;">
          <label>Identificador Interno:</label>
          <p class="form-view"><?php echo remove_junk($results['data_id_int']);?></p>
        </td>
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
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php echo $NoSubsidio;?></p>
        </td>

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
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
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
          <td class="text-center" style="width: 1%;"><a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
      <div class="pull-right">
      <td class="text-center" style="width: 1%;"><a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
        <td class="text-center" style="width: 30%;">
          <label>Identificador Interno:</label>
          <p class="form-view"><?php echo remove_junk($results['data_id_int']);?></p>
        </td>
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
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php echo $NoSubsidio;?></p>
        </td>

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
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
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
        <td class="text-center" style="width: 1%;"><a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-eye-open"></span>Liberar</button>
        </td>
      </table>
      </div></div></div></div>
    <?php endif;?>

    <?php if($results['data_type'] === '5'): ?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
      <div class="pull-right">
      <td class="text-center" style="width: 1%;"><a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
            echo '<span class="label label-info">Modulos</span>';
            elseif ($results['data_type'] === '5')
            echo '<span class="label label-info">Matrimonios Colectivos</span>';?>
        </p></td>
        <td class="text-center" style="width: 30%;">
          <label>Identificador Interno:</label>
          <p class="form-view"><?php echo remove_junk($results['data_id_int']);?></p>
        </td>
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
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php echo $NoSubsidio;?></p>
        </td>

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
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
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

    <?php if($results['data_type'] === '6'): ?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
      <div class="pull-right">
      <td class="text-center" style="width: 1%;"><a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
            echo '<span class="label label-info">Usuario Particular</span>';
            elseif ($results['data_type'] === '2' || $results['data_type'] === '7')
            echo '<span class="label label-info">Dependencia</span>';
            elseif ($results['data_type'] === '3')
            echo '<span class="label label-danger">COVID</span>';
            elseif ($results['data_type'] === '4')
            echo '<span class="label label-info">Modulos</span>';
            elseif ($results['data_type'] === '5')
            echo '<span class="label label-warning">Matrimonio Colectivo</span>';
            elseif ($results['data_type'] === '6')
            echo '<span class="label label-info">Organizacion Particular</span>';?>
        </p></td>
        <td class="text-center" style="width: 30%;">
          <label>Identificador Interno:</label>
          <p class="form-view"><?php echo remove_junk($results['data_id_int']);?></p>
        </td>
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
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php echo $NoSubsidio;?></p>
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
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio:</label>
        <p class="form-view">
          <?php 
          $file_dir_i   = remove_junk($results['file_dir_i']);
          $file_name_i  = remove_junk($results['file_name_i']);
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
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

    <?php if($results['data_type'] === '7'): ?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
      <div class="pull-right">
      <td class="text-center" style="width: 1%;"><a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
            echo '<span class="label label-info">Modulos</span>';
            elseif ($results['data_type'] === '7')
            echo '<span class="label label-info">Dependencia</span>';?>
            
        </p></td>
        <td class="text-center" style="width: 30%;">
          <label>Identificador Interno:</label>
          <p class="form-view"><?php echo remove_junk($results['data_id_int']);?></p>
        </td>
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
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php echo $NoSubsidio;?></p>
        </td>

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
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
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
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
      <div class="pull-right">
      <td class="text-center" style="width: 1%;"><a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
            echo '<span class="label label-info">Modulos</span>';
            elseif ($results['data_type'] === '5')
            echo '<span class="label label-warning">Matrimonios .C</span>';
            elseif ($results['data_type'] === '6')
            echo '<span class="label label-info">Particular Organizacion</span>';
            elseif ($results['data_type'] === '7')
            echo '<span class="label label-info">Dependencia</span>';
          ?>
            
            
        </p></td>
        <td class="text-center" style="width: 30%;">
          <label>Identificador Interno:</label>
          <p class="form-view"><?php echo remove_junk($results['data_id_int']);?></p>
        </td>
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
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php echo $NoSubsidio;?></p>
        </td>

        <?php if($results['data_type'] === '2' || $results['data_type'] === '3'|| $results['data_type'] === '4'|| $results['data_type'] === '5'):?>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Dependencia:</label>
        <p class="form-view"><?php echo remove_junk($results['no_ofi_dep']);?></p>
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

      <?php if($results['data_type'] === '2' || $results['data_type'] === '3'|| $results['data_type'] === '4'|| $results['data_type'] === '5'):?>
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
      <?php endif ?>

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
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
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



      <form action="Δ-reply_doc?data=<?php echo $id;?>" method="POST" enctype="multipart/form-data">
    
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Tipos de Respuesta:</th></tr>
      </table>

      <Table class="table">
        <td class="text-center" style="width: 40%;"> </td>
        <td class="text-center" style="width: 1%;"><a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
        <td class="text-center" style="width: 1%;"><a class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-share-alt"></span>Enviar respuesta escrita</a></td>
        <td class="text-center" style="width: 1%;"><a href="Δ-reply_doc_end?data=<?php echo $id;?>" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-thumbs-up"></span>Finalizar Solicitud</a></td>
        <td class="text-center" style="width: 40%;"> </td>
      </Table>


      <?PHP//div Modal ?>
        <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
          <div class="modal-header">
            <h3 class="modal-title" id="ModalbuttonLabel">
            <strong><span class="glyphicon glyphicon-edit"></span> <span>Respuesta</span></strong>
            </h3>
          </div>
          <div class="modal-body">
          <table class="table">
          <tr>
            <th class="text-center" style="width: 2%;">Respuesta escrita.</th>
          </tr>
        </table>
        <Table class="table">
          <td class="text-center" style="width: 20%;">
            <label for="data-2" class="control-label">Descripción de respuesta (Maximo 300 Caracteres): <span id="counted">Conteo</span></label>
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Sin datos." rows="2" cols="120" maxlength="300" autocomplete="off" required></textarea>
          </td>
        </Table>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Cancelar</button>
            <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-share-alt"></span>Enviar respuesta escrita</button>
          </div>
        </div></div></div></div>
      <?php //Fin Modal ?>

    </form>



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
        <?php if($vista === 'Si'):?>
          <th class="text-center" style="width: 20%;">Fecha de Respuesta:</th>
        <?php endif;?>
          <th class="text-center" style="width: 5%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>


        <?php foreach ($reply_1 as $inhum):?>
          <?php if ($inhum['file_type_rep'] === '4'): //Mostrar contestación con Oficio?>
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
        <?php if($vista === 'Si'):?>
          <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
        <?php endif;?>
          <td class="text-center"> <a href="Δ-invalidate_doc?data=<?php echo (int)$id;?>&doc=<?php echo (int)$inhum['id'];?>" class="btn btn-danger btn-xs"title="Invalidar Documento" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a></td>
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
        <?php if($vista === 'Si'):?>
          <th class="text-center" style="width: 10%;">Fecha de Respuesta:</th>
        <?php endif;?>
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
        <?php if($vista === 'Si'):?>
          <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
        <?php endif;?>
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
        <?php if($vista === 'Si'):?>
          <th class="text-center" style="width: 10%;">Visto Inicial:</th>
          <th class="text-center" style="width: 10%;">Ultima Vista:</th>
        <?php endif;?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($reply_log as $inhum):?>
          <tr>
          <td class="text-center"><?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['uslog']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['area_name']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['count_log']); ?></td>
        <?php if($vista === 'Si'):?>
          <td class="text-center"><?php echo read_date($inhum['first_mov']); ?></td>
          <td class="text-center"><?php echo read_date($inhum['last_mov']); ?></td>
        <?php endif;?>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
  </div></div></div></div>
<?php endif; ?>

<?php if($results['doc_sol'] == 4): ?>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
      <div class="pull-right">
      <td class="text-center" style="width: 1%;"><a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
            echo '<span class="label label-info">Modulos</span>';
            elseif ($results['data_type'] === '5')
            echo '<span class="label label-warning">Matrimonios .C</span>';
            elseif ($results['data_type'] === '6')
            echo '<span class="label label-info">Particular Organizacion</span>';
            elseif ($results['data_type'] === '7')
            echo '<span class="label label-info">Dependencia</span>';
          ?>
            
            
        </p></td>
        <td class="text-center" style="width: 30%;">
          <label>Identificador Interno:</label>
          <p class="form-view"><?php echo remove_junk($results['data_id_int']);?></p>
        </td>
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
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php echo $NoSubsidio;?></p>
        </td>

        <?php if($results['data_type'] === '2' || $results['data_type'] === '3'|| $results['data_type'] === '4'|| $results['data_type'] === '5'):?>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Dependencia:</label>
        <p class="form-view"><?php echo remove_junk($results['no_ofi_dep']);?></p>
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

      <?php if($results['data_type'] === '2' || $results['data_type'] === '3'|| $results['data_type'] === '4'|| $results['data_type'] === '5'):?>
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
      <?php endif ?>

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
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
            <?php if (isset($results['file_name_i'])):?>
              <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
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



      <form action="Δ-reply_doc?data=<?php echo $id;?>" method="POST" enctype="multipart/form-data">

      <?PHP//div Modal ?>
        <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
          <div class="modal-header">
            <h3 class="modal-title" id="ModalbuttonLabel">
            <strong><span class="glyphicon glyphicon-edit"></span> <span>Respuesta</span></strong>
            </h3>
          </div>
          <div class="modal-body">
          <table class="table">
          <tr>
            <th class="text-center" style="width: 2%;">Respuesta escrita.</th>
          </tr>
        </table>
        <Table class="table">
          <td class="text-center" style="width: 20%;">
            <label for="data-2" class="control-label">Descripción de respuesta (Maximo 300 Caracteres): <span id="counted">Conteo</span></label>
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Sin datos." rows="2" cols="120" maxlength="300" autocomplete="off" required></textarea>
          </td>
        </Table>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Cancelar</button>
            <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-share-alt"></span>Enviar respuesta escrita</button>
          </div>
        </div></div></div></div>
      <?php //Fin Modal ?>

    </form>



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
        <?php if($vista === 'Si'):?>
          <th class="text-center" style="width: 20%;">Fecha de Respuesta:</th>
        <?php endif;?>
          </tr>
        </thead>
        <tbody>


        <?php foreach ($reply_1 as $inhum):?>
          <?php if ($inhum['file_type_rep'] === '4'): //Mostrar contestación con Oficio?>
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
        <?php if($vista === 'Si'):?>
          <th class="text-center" style="width: 10%;">Fecha de Respuesta:</th>
        <?php endif;?>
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
        <?php if($vista === 'Si'):?>
          <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
        <?php endif;?>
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
        <?php if($vista === 'Si'):?>
          <th class="text-center" style="width: 10%;">Visto Inicial:</th>
          <th class="text-center" style="width: 10%;">Ultima Vista:</th>
        <?php endif;?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($reply_log as $inhum):?>
          <tr>
          <td class="text-center"><?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['uslog']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['area_name']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['count_log']); ?></td>
        <?php if($vista === 'Si'):?>
          <td class="text-center"><?php echo read_date($inhum['first_mov']); ?></td>
          <td class="text-center"><?php echo read_date($inhum['last_mov']); ?></td>
        <?php endif;?>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
  </div></div></div></div>
<?php endif; ?>



<?php include_once('layouts/footer.php'); ?>
