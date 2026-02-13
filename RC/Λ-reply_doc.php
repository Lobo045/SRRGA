<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Λ-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>

<?php
  if($results['doc_sol'] == 4){
    $session->msg('d','Error');
    redirect('Λ-control_data_requests', false);
  }
?>

<?php
if(isset($_POST['submit'])){
  $req_fields = array('check');
  if(empty($errors)){
    if($results['doc_sol'] == 1 || $results['doc_sol'] == 6 ){
      $update = update_process_Λ($id_decry,$usattend);
      if($update && $db->affected_rows() === 1){
        $session->msg('s',"Solicitud liberada.");
        redirect('Λ-control_data_requests', false);
      }else{
        $session->msg('d','Error, favor de revisar los datos.');
        redirect('Λ-control_data_requests', false);
      }
    }

    else if($results['doc_sol'] == 2){  
        $req_fields = array('data-2');
        validate_fields($req_fields);
        if(empty($errors)){
          //$data_01   = remove_junk($db->escape($_POST['data-1']));
          $type_doc     = remove_junk($results['file_type_doc']);     //Oficios
          $depto_assig  = remove_junk($res_ins['file_dept_assign']);  //Depto Asignado
          $data_02      = remove_junk($db->escape($_POST['data-2'])); //Descripcion de Respuesta
          $data_03      = remove_junk($results['id']);                //Identificador
          $date         = make_date();                                //Fechaddd

          $query  = "INSERT INTO l_sub_cont_doc (";
          $query .="id_sub,file_des_rep,doc_sol,us_add,first_mov,last_mov,file_dept_assign,file_type_doc,active,file_type_rep,visible";
          $query .=") VALUES ("; 
          $query .="'{$data_03}','{$data_02}','2','{$usattend}','{$date}','{$date}','{$area}','{$type_doc}','1','0','1'";
          $query .=")"; 
          if($db->query($query)){
            //$insert_data = insert_invalidate(($data_01,$data_02,$data_03,$data_04,$useradd,$date);
            $session->msg('s',"Respuesta Ingresada");
            redirect('Λ-reply_doc?data='.$data_id, false);
          } else {
            $session->msg('d',' Lo siento, falló el registro.');
            redirect('Λ-control_data_requests', false);
          }
          } else{
          $session->msg("d", $errors);
          redirect('Λ-control_data_requests',false);
        }
    }
  }
}
?>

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
  <form action="Λ-reply_doc?data=<?php echo $data_id; ?>" method="POST" enctype="multipart/form-data">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong><span class="glyphicon-panel glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
        <div class="pull-right">
          <td class="text-center" style="width: 1%;"><a href="Λ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
        <label>No Oficio:</label>
        <p class="form-view"><?php echo remove_junk($results['no_ofi']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
        <label>Dependencia:</label>
        <p class="form-view"><?php echo remove_junk($results['data_depen']);?></p>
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
        <td class="text-center" style="width: 1%;"><a href="Λ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-eye-open"></span>Liberar</button>
        </td>
      </table>
    </div></div></div>

    <?PHP//div Modal Entrega?>
    <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong></h3>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <h4>Es correcta esta informacion?</h4><p>El archivo estara disponible para el depto asignado.</p>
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
      </div>
    </div></div>
    <?php //Fin Modal ?>
  </form>
<?php endif; ?>

<?php if($results['doc_sol'] == 2): ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
      <div class="pull-right">
        <td class="text-center" style="width: 1%;"><a href="Λ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
      <label>No Oficio:</label>
      <p class="form-view"><?php echo remove_junk($results['no_ofi']);?></p>
      </td>
      <td class="text-center" style="width: 10%;">
      <label>Dependencia:</label>
        <p class="form-view"><?php echo remove_junk($results['data_depen']);?></p>
      </td>
    </table>
    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label>Persona que trae el archivo:</label>
      <p class="form-view"><?php echo remove_junk($results['data_per']);?> <?php echo remove_junk($results['part']);?></p>
      </td>
    </table>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Documento Anexo:</th></tr>
    </table>
    <table class="table">
      <div class="pdf-view-div">
      <embed src= "<?php echo remove_junk($results['file_dir_a']);?>/<?php echo remove_junk($results['file_name_a']);?>">
      </div>
    </table>
    <form action="Λ-reply_doc?data=<?php echo $data_id;?>" method="POST" enctype="multipart/form-data">
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Tipos de Respuesta:</th></tr>
      </table>
      <Table class="table">
        <td class="text-center" style="width: 40%;"> </td>
        <td class="text-center" style="width: 1%;"><a href="Λ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
        <td class="text-center" style="width: 1%;"><a class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-share-alt"></span>Enviar respuesta escrita</a></td>
        <td class="text-center" style="width: 40%;"> </td>
      </Table>
      <?PHP//div Modal ?>
      <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
        <div class="modal-header">
          <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-edit"></span> <span>Respuesta</span></strong></h3>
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
      </div></div></div>
      <?php //Fin Modal ?>
    </form>
  </div></div></div>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-edit"></span> <span>Respuestas</span></strong>
      <div class="pull-right">
      </div>
    </div>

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
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-eye-open"></span> <span>Visto</span></strong>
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
