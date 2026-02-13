<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Asignacion';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page

  page_require_level(9);
  $user             = current_user();
  $useradd          = $_SESSION["user_id"];
  $urank            = remove_junk(ucfirst($user['user_level']));
  $area             = remove_junk(ucfirst($user['user_dept']));
  $uaenc            = remove_junk(ucfirst($user['user_enc']));
  $reply_1          = join_Δ_table_reply_sub_1((int)$_GET['data'],"1");
  $reply_ofi        = join_Δ_table_reply_sub_ofi((int)$_GET['data'],"1");
  $results          = join_Δ_table_o_edit('D_cont_doc',(int)$_GET['data'],"1");
  $results_insert   = data_Δ_incert((int)$_GET['data']);
  $id               = remove_junk($results['id']);
  $all_depto        = find_allactive('user_area');
  $block_button     = count_block_rev_sub_data_Δ('d_sub_cont_doc',$id,$area,$useradd);

  $area_visible     = remove_junk(ucfirst($user['user_dept']));
  $reply_log        = join_Δ_table_log_contr((int)$_GET['data']);
  $fecha_mod        = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-15 min'));
  $date_mouth       = date_mouth('2023-'.$results['mounth_doc'].'-01 12:00:00');

  $pdf_id_get           = sub_pdf_id_ø((int)$_GET['data']);
  $pdf_id           = $pdf_id_get[0]["pdf_id"];

  $sql_NoOficio = ["","DT-PF-55/2025","DT-PF-56/2025","DT-PF-57/2025","DT-PF-58/2025","DT-PF-59/2025","DT-PF-60/2025"];
  $sql_NameOfi = ["","AUTORIDADES","DIRECCIÓN","DIF","BRIGADAS Y MATRIMONIOS COLECTIVOS","AUSENCIA POR DESAPARICION","SEMEFO"];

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

<?php foreach ($reply_log as $datec): $date_incert = read_date_24h($datec['last_mov']); endforeach;
  $log_secure = join_Δ_log_table((int)$_GET['data'],$useradd,$area);
  $date_log   = make_date();
  if($log_secure['COUNT(*)'] === '0'){
    $log_view = insert_log_Δ($id,$useradd,$area,'1',$date_log);
  }
  else{
    if($date_incert < $fecha_mod){
      $count_add  = ($log_secure['count_log'] + 1); 
      $log_view   = update_log_Δ($id,$useradd,$area,$count_add,'1',$date_log);}
  }
?>

<?php
  if(isset($_POST['Δ-rev_sub_data'])){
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
    $query .="'{$data_03}','{$data_02}','2','{$useradd}','{$date}','{$date}','{$area}','{$type_doc}','1','0','1'";
    $query .=")"; 
    if($db->query($query)){
      //$insert_data = insert_data_Δ($data_01,$data_02,$data_03,$data_04,$useradd,$date);
      $session->msg('s',"Respuesta Ingresada");
      redirect('Δ-control_sub_data_requests', false);
    } else {
      $session->msg('d',' Lo siento, falló el registro.');
      redirect('Δ-control_sub_data_requests', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Δ-control_sub_data_requests',false);
  }
 }
?>

<?php include_once('layouts/header.php'); ?>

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

<div class="panel-body">
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>

</div>
  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-heading">
  <strong><span class="glyphicon-panel glyphicon-edit"></span><span>Respuesta</span></strong>
  <div class="pull-right">
  <a href="Δ-control_sub_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a>
  </div>
</div>


<form method="post" action="Δ-rev_sub_data?data=<?php echo $id?>" class="clearfix">


<table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
        <label>Asunto:</label>
          <p class="form-view"><?php echo remove_junk($results['name_mod']);?></p>
        </td>
        <td class="text-center" style="width: 20%;"><label>Tipo:</label><p class="form-view">
          <?php if ($results['data_type'] === '1')
            echo '<span class="label label-info">Particular</span>';
            elseif ($results['data_type'] === '2' ||$results['data_type'] === '7' )
            echo '<span class="label label-info">Dependencia</span>';
            elseif ($results['data_type'] === '3')
            echo '<span class="label label-danger">COVID</span>';
            elseif ($results['data_type'] === '4')
            echo '<span class="label label-info">Modulos</span>';
            elseif ($results['data_type'] === '5')
            echo '<span class="label label-warning">Matrimonios .C</span>';
            elseif ($results['data_type'] === '6')
            echo '<span class="label label-info">Organizacion Particular</span>';?>
        </p></td>
      <?php if($vista === 'Si'):?>
        <td class="text-center" style="width: 20%;">
          <label for="data-4" class="control-label">Fecha de Ingreso:</label>
          <p class="form-view"><?php echo read_date($results['first_mov']);?></p>
        </td>
      <?php endif;?>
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
        <label>Tipo de subsidio:</label>
        <p class="form-view"><?php if($sql_NoOficio[remove_junk($results['no_ofi'])] === NULL){
          foreach ($sql_NoOficio as $idOficio => $numOficio) {
            if($results['no_ofi'] === $numOficio){
              echo $sql_NameOfi[$idOficio];
            }
          }
        }else{
          echo $sql_NameOfi[remove_junk($results['no_ofi'])]; 
        }
        ?></p>

        </td>
        <td class="text-center" style="width: 10%;">
        <label>No Oficio Subsidio:</label>
        <p class="form-view"><?php echo $NoSubsidio ?></p>

        </td>

        <td class="text-center" style="width: 10%;">
        <label>No Oficio Dependencia:</label>
        <p class="form-view" placeholder="Ejemplo: Lic./C./Ing."><?php echo remove_junk($results['no_ofi_dep']);?></p>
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
          <label for="data-4" class="control-label">Nombre de solicitante:</label>
          <p class="form-view"><?php echo remove_junk($results['data_per']);?> <?php echo remove_junk($results['data_name']);?> <?php echo remove_junk($results['data_appat']);?> <?php echo remove_junk($results['data_apmat']);?></p>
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




<Table class="table">
  <td class="text-center" style="width: 20%;">
    <embed src= "<?php echo remove_junk($results['file_dir_a']);?><?php echo remove_junk($results['file_name_a']);?>">
  </td>
</Table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 20%;"></td>
    <?php if($results['doc_sol'] === '0' || $results['doc_sol'] === '0' || $results['doc_sol'] === '0'):?>
    <td class="text-center" style="width: 5%;">
        <p class="form-view">
        <label for="data-13" class="control-label">Archivo Inicial:</label>
        <a href="Δ-add_doc-b?doc=<?php echo remove_junk($results['id']);?>&sub=a">
        <span class="glyphicon-table-xl glyphicon-file" title="Archivo PDF escaneado con la documentacion inicial para la solicitud." data-toggle="tooltip"></span>
        </a>
        </p>
      </td>
    <?php endif?>


      <td class="text-center" style="width: 5%;">
      <p class="form-view">
      <label for="data-13" class="control-label">Oficio Solicitud:</label>
        <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-file" title="Archivo Oficio de peticion enviado por direccion" data-toggle="tooltip"></span></a></td>
      </p>

      <?php if($results['doc_sol'] === '4'):?>
        <td class="text-center" style="width: 5%;">
          <p class="form-view">
          <label for="data-13" class="control-label">Ver Documento Final:</label>
          <a href="Δ-add_doc-b?doc=<?php echo remove_junk($results['id']); ?>&sub=b">
            <img class="img" src="libs/images/doc_type/PDF.png" width="60" height="60" alt="" title="Ver Archivo" data-toggle="tooltip">
          </a>
          </p>
        </td>
      <?php endif?>
      <td class="text-center" style="width: 20%;"></td>
  </tr>
</table>

<?php if($results['doc_sol'] === '1' || $results['doc_sol'] === '2' || $results['doc_sol'] === '6'):?>
  <table class="table"><?php//Titulo de documento de Ingreso"?>
  <tr>
    <th class="text-center" style="width: 2%;">Documento de Ingreso.</th>
  </tr>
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
  <th class="text-center" style="width: 2%;">Oficios de Contestación:</th>
 </tr>
</table>

<?php if ($results['file_type_doc'] === '1'): ?>
  <?php foreach ($reply_ofi as $vis): $visible = $vis['file_dept_assign']; endforeach;?>
  <table class="table table-bordered table-striped" >
    <thead>
      <tr>
      <th class="text-center" style="width: 1%;">#</th>
      <th class="text-center" style="width: 50%;">Respuesta:</th>
      <th class="text-center" style="width: 5%;">Usuario Contesta:</th>
      <th class="text-center" style="width: 5%;">Depto:</th>
      <th class="text-center" style="width: 5%;">Documento:</th>
      <?php if ($area_visible === $visible): //Mostrar solo al area?>
      <th class="text-center" style="width: 1%;">Visible:</th>
      <?php endif; ?>
    <?php if($vista === 'Si'):?>
      <th class="text-center" style="width: 20%;">Fecha de Respuesta:</th>
    <?php endif;?>
      <th class="text-center" style="width: 1%;">Acciones:  </th>
      </tr>
    </thead>
    <tbody>


<?php foreach ($reply_ofi as $inhum):?>

  <?php if ($inhum['us_add'] === $useradd && $inhum['file_dept_assign'] === $area_visible && $inhum['visible'] === '0'): //Vista si ?>
    <?php if ($inhum['file_type_rep'] === '1' || $inhum['file_type_rep'] === '2' || $inhum['file_type_rep'] === '4'): //Mostrar contestación con Oficio?>
      <tr>
        <td class="text-center"><?php echo count_id();?></td>
        <td class="text-center"><?php echo remove_junk($inhum['file_des_rep']); ?></td>
        <td class="text-center"><?php echo remove_junk($inhum['usadd']); ?></td>
        <td class="text-center"><?php echo remove_junk($inhum['area_name']); ?></td>
        <td class="text-center">
          <a href="Δ-sub_doc?doc=<?php echo remove_junk($inhum['id']); ?>">
            <span class="glyphicon-table-m glyphicon-file" title="Archivo oficio de respuesta." data-toggle="tooltip"></span>
          </a>
        </td>
        <?php if ($area_visible === $visible): //Mostrar solo al area?>
          <td class="text-center">
          <?php if (remove_junk($inhum['visible']) === '0')
          echo '<span class="glyphicon-table-m glyphicon-eye-close" title="Respuesta no es visible para los demas." data-toggle="tooltip"></span>';
          elseif (remove_junk($inhum['visible']) === '1')
          echo '<span class="glyphicon-table-m glyphicon-eye-open" title="Respuesta es visible para los demas." data-toggle="tooltip"></span>';
          ?>
          </td>
        <?php endif; ?>
      <?php if($vista === 'Si'):?>
        <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
      <?php endif;?>
        <td class="text-center">
          <?php
          if ($inhum['visible'] === '0'){
            if ($inhum['us_add'] === $useradd && $inhum['file_dept_assign'] === $area_visible && $pdf_id === NULL){
            echo '
            <a href="Δ-delete_sub_doc?data='.(int)$inhum['id'].'" class="btn btn-danger btn-xs" title="Esta opcion es para Inhabilitar el oficio vista previa si es incorrecta la informacion" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
            <a href="Δ-sub_doc_validate?doc='.(int)$inhum['id'].'&data='.(int)$_GET['data'].'" class="btn btn-accept btn-xs" title="Revisar Vista Previa." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            ';}
            else if($inhum['us_add'] === $useradd && $inhum['file_dept_assign'] === $area_visible && $pdf_id !== NULL){
            echo '
            <a href="Δ-delete_sub_doc?data='.(int)$inhum['id'].'" class="btn btn-danger btn-xs" title="Esta opcion es para Inhabilitar el oficio vista previa si es incorrecta la informacion" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
            <a href="Δ-sub_doc_validate?doc='.(int)$inhum['id'].'&data='.(int)$_GET['data'].'" class="btn btn-accept btn-xs" title="Revisar Vista Previa." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            ';}
            else{
            echo '<a class="btn btn-disabled btn-xs" title="No es el usuario y el area que contesto en esta solicitud" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-ban-circle"></span></a>';
            }
          }
          else{
            if ($inhum['us_add'] === $useradd && $inhum['file_dept_assign'] === $area_visible){
              echo '<a class="btn btn-danger btn-xs" title="No puede modificar, la solicitud ya ha sido validada." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-ban-circle"></span></a>';}
              else{
              echo '<a class="btn btn-disabled btn-xs" title="No es el usuario y el area que contesto en esta solicitud" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-ban-circle"></span></a>';
              }
          }?>
        </td>
        </td>
      </tr>
    <?php endif; ?>
  <?php endif; ?>

  <?php if ( $inhum['visible'] === '1'): //Ver todo lo Visible?>
    <?php if ($inhum['file_type_rep'] === '1' || $inhum['file_type_rep'] === '2' || $inhum['file_type_rep'] === '4'): //Mostrar contestación con Oficio?>
      <tr>
        <td class="text-center"><?php echo count_id();?></td>
        <td class="text-center"><?php echo remove_junk($inhum['file_des_rep']); ?></td>
        <td class="text-center"><?php echo remove_junk($inhum['usadd']); ?></td>
        <td class="text-center"><?php echo remove_junk($inhum['area_name']); ?></td>
        <td class="text-center">
          <a href="Δ-sub_doc?doc=<?php echo remove_junk($inhum['id']); ?>">
          <span class="glyphicon-table-m glyphicon-file" title="Archivo oficio de respuesta." data-toggle="tooltip"></span>
          </a>
        </td>
        <?php if ($area_visible === $visible): //Mostrar solo al area?>
          <td class="text-center">
            <?php 
            if (remove_junk($inhum['visible']) === '0')
            echo '<span class="glyphicon-table-m glyphicon-eye-close" title="Respuesta no es visible para los demas." data-toggle="tooltip"></span>';
            elseif (remove_junk($inhum['visible']) === '1')
            echo '<span class="glyphicon-table-m glyphicon-eye-open" title="Respuesta es visible para los demas." data-toggle="tooltip"></span>';
            ?>
          </td>
        <?php endif; ?>
      <?php if($vista === 'Si'):?>
        <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
      <?php endif;?>
        <td class="text-center">
          <?php if ($inhum['visible'] === '0'){
            if ($inhum['us_add'] === $useradd && $inhum['file_dept_assign'] === $area_visible){
            echo '
            <a href="Δ-delete_sub_doc?data='.(int)$inhum['id'].'" class="btn btn-danger btn-xs" title="Esta opcion es para Inhabilitar el oficio vista previa si es incorrecta la informacion" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
            <a href="Δ-sub_doc_validate?doc='.(int)$inhum['id'].'&data='.(int)$_GET['data'].'" class="btn btn-accept btn-xs" title="Revisar Vista Previa." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            ';}
            else{
            echo '<a class="btn btn-disabled btn-xs" title="No es el usuario y el area que contesto en esta solicitud" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-ban-circle"></span></a>';
            }
          }
          else{
            if ($inhum['us_add'] === $useradd && $inhum['file_dept_assign'] === $area_visible){
              echo '<a class="btn btn-danger btn-xs" title="No puede modificar, la solicitud ya ha sido validada." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-ban-circle"></span></a>';}
              else{
              echo '<a class="btn btn-disabled btn-xs" title="No es el usuario y el area que contesto en esta solicitud" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-ban-circle"></span></a>';
              }
          }?>
        </td>
        </td>
      </tr>
    <?php endif; ?>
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
      <td class="text-center"> <?php echo count_id_1();?></td>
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

<table class="table"><?php//Titulo de Familiar"?>
  <tr>
    <th class="text-center" style="width: 2%;">Tipos de Respuestas.</th>
  </tr>
</table>

<Table class="table">
  <td class="text-center" style="width: 40%;"> </td>
  <td class="text-center" style="width: 1%;"><a href="Δ-control_sub_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
  <td class="text-center" style="width: 1%;"><a class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-share-alt"></span>Enviar respuesta escrita</a></td>
  <?php if ($block_button['file_type_rep'] === NULL || $block_button['file_type_rep'] === '0'):?>
  <td class="text-center" style="width: 1%;">
    <a href="Δ-rev_sub_doc_data?data=<?php echo $id;?>" type="submit" name="Generar Oficio" class="btn btn-info" title="Se genera una Vista Previa para su revision." data-toggle="tooltip"><span class="glyphicon-btn-xl glyphicon-bullhorn"></span>Generar oficio vista previa</a>
    </td>
      <td class="text-center" style="width: 1%;">
    <a href="Δ-rev_sub_doc_data_upload?data=<?php echo $id;?>" type="submit" name="Generar Oficio" class="btn btn-primary" title="Se genera una Vista Previa para su revision." data-toggle="tooltip"><span class="glyphicon-btn-xl glyphicon-upload"></span>Subir oficio</a>
    </td>
  <?php endif; ?>
  <?php if ($block_button['file_type_rep'] === '1'):?>
    <td class="text-center" style="width: 1%;">
    <a type="submit" name="Oficio Generado" class="btn btn-warning" title="El oficio ya se ha generado, no se puede presentar otro para esta solicitud." data-toggle="tooltip"><span class="glyphicon-btn-xl  glyphicon-saved"></span>Oficio Generado</a>
    </td>
  <?php endif; ?>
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
      <button type="submit" name="Δ-rev_sub_data" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-share-alt"></span>Enviar respuesta escrita</button>
    </div>
  </div></div></div></div>
<?php //Fin Modal ?>

</form>
</div>
</div>
</div>

<?php include_once('layouts/footer.php'); ?>
