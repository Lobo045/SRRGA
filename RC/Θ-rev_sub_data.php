<?php
  defined('SITE_ROOT');
  $page_title = 'Asignacion';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Θ-a-sub-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>
<?php
  foreach ($reply_log as $datec): $date_incert = read_date_24h($datec['last_mov']); endforeach;
  $log_secure = join_Θ_log_table($id_decry,$useradd,$area);
  $date_log   = make_date();
  if($log_secure['COUNT(*)'] === '0'){
    $log_view = insert_log_Θ($id,$useradd,$area,'1',$date_log);
    //$session->msg('d',' Lo siento, falló el registro.');
    //header("location:Θ-rev_sub_data");
  }
  else{
    if($date_incert < $fecha_mod){
      $count_add  = ($log_secure['count_log'] + 1); 
      $log_view   = update_log_Θ($id,$useradd,$area,$count_add,'1',$date_log);
      //$session->msg('d',' Lo siento, falló el registro.');
      //header("location:Θ-rev_sub_data");
    }
  }
?>
<?php
  if(isset($_POST['Θ-rev_sub_data'])){
  $req_fields = array('data-2');
   validate_fields($req_fields);
  if(empty($errors)){
    //$data_01   = remove_junk($db->escape($_POST['data-1']));
    $data_02        = remove_junk($db->escape($_POST['data-2']));         //Descripcion de Respuesta
    $data_03        = remove_junk($results['id']);  
    $type_doc       = remove_junk($results['file_type_doc']);             //Oficios
    $depto_assig    = remove_junk($results_insert['file_dept_assign']);   //Depto Asignado
    $date           = make_date();                                        //Fecha
    $query          ="INSERT INTO z_sub_cont_doc (";
    $query         .="id_sub,file_des_rep,doc_sol,us_add,first_mov,last_mov,file_dept_assign,file_type_doc,active,file_type_rep,visible";
    $query         .=") VALUES ("; 
    $query         .="'{$data_03}','{$data_02}','2','{$useradd}','{$date}','{$date}','{$area}','{$type_doc}','1','0','1'";
    $query         .=")"; 
    if($db->query($query)){
      //$insert_data = insert_data_Θ($data_01,$data_02,$data_03,$data_04,$useradd,$date);
      $session->msg('s',"Respuesta Ingresada");
      redirect('Θ-rev_sub_data?data='.$data_id, false);
    } else {
      $session->msg('d',' Lo siento, falló el registro.');
      redirect('Θ-control_sub_data_requests', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Θ-control_sub_data_requests',false);
  }
 }
?>
<script>
	function habilitar1(value){
		if(value==true)
		{// habilitamos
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
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-edit"></span><span>Archivo</span></strong>
    <div class="pull-right">
      <a href="Θ-control_sub_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a>
    </div>
  </div>
  <form method="post" action="Θ-rev_sub_data?data=<?php echo $data_id?>" class="clearfix">
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
    </table>
    <table class="table">
      <td class="text-center" style="width: 20%;"><label>Asunto:</label>
        <p class="form-view"><?php echo remove_junk($results['name_mod']);?></p>
      </td>
      <td class="text-center" style="width: 20%;">
        <label for="data-4" class="control-label">Fecha de Ingreso:</label>
        <p class="form-view"><?php echo read_date($results['first_mov']);?></p>
      </td>
    </table> 
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Descripcion:</th></tr>
      <tr>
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
    </table>
    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label for="data-4" class="control-label">Nombre de solicitante:</label>
        <p class="form-view"><?php echo remove_junk($results['data_per']);?> <?php echo remove_junk($results['data_name']);?> <?php echo remove_junk($results['data_appat']);?> <?php echo remove_junk($results['data_apmat']);?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label>Dependencia:</label>
        <p class="form-view"><?php echo remove_junk($results['data_depen']);?></p>
      </td>
    </table>
    <Table class="table">
      <td class="text-center" style="width: 20%;">
        <embed src= "<?php echo remove_junk($results['file_dir_a']);?><?php echo remove_junk($results['file_name_a']);?>">
      </td>
    </Table>
    <?php if($results['doc_sol'] === '1' || $results['doc_sol'] === '2' || $results['doc_sol'] === '6'):?>
      <table class="table"><?php//Titulo de documento de Ingreso"?>
        <tr><th class="text-center" style="width: 2%;">Documento de Ingreso.</th></tr>
      </table>
      <table class="table"><?php//Documento de Ingreso"?>
        <td class="text-center" style="width: 5%;">
        <p class="form-view">
          <embed src= "<?php echo remove_junk($results['file_dir_a']);?>/<?php echo remove_junk($results['file_name_a']);?>">
        </p>
        </td>
      </table>
    <?php endif?>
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
            <td class="text-center"> <?php echo count_id_1();?></td>
            <td class="text-center"><?php echo remove_junk($inhum['file_des_rep']); ?></td>
            <td class="text-center"><?php echo remove_junk($inhum['usadd']); ?></td>
            <td class="text-center"><?php echo remove_junk($inhum['area_name']); ?></td>
            <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
            </tr>
          <?php endif; ?>
          <?php endforeach;?>
        </tbody>
      </table>
    <?php endif;?>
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
    <?php endif;?>
    <table class="table"><?php//Titulo de Familiar"?>
      <tr>
        <th class="text-center" style="width: 2%;">Tipos de Respuestas.</th>
      </tr>
    </table>
    <Table class="table">
      <td class="text-center" style="width: 40%;"> </td>
      <td class="text-center" style="width: 1%;"><a href="Θ-control_sub_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
      <td class="text-center" style="width: 1%;"><a class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-share-alt"></span>Enviar respuesta escrita</a></td>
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
          <button type="submit" name="Θ-rev_sub_data" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-share-alt"></span>Enviar respuesta escrita</button>
        </div>
      </div></div></div>
    <?php //Fin Modal ?>
  </form>
</div></div></div>
<?php include_once('layouts/footer.php');?>
