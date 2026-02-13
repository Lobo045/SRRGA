<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Vista de Solicitud';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user         = current_user();
  $useradd      = $_SESSION["user_id"];
  $urank        = remove_junk(ucfirst($user['user_level']));
  $area         = remove_junk(ucfirst($user['user_dept']));
  $uaenc        = remove_junk(ucfirst($user['user_enc']));
  $results      = join_Δ_table_o_view((int)$_GET['data'],'1');
  $reply_1      = join_Δ_table_reply_1((int)$_GET['data'],'1');
  $reply_2      = join_Δ_table_reply_2((int)$_GET['data'],'1');
  $id           = remove_junk($results['id']);
  $all_depto    = find_allactive('user_area');
  $reply_log    = join_Δ_table_log_contr((int)$_GET['data']);
  $fecha_mod    = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-15 min'));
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


<?php include_once('layouts/header.php'); ?>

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
  <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Datos de Archivos</span></strong>
  <div class="pull-right">
    <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
  </div>
</div>




<?php if(empty($results['active'])):?>
  <table class="table"><?php//Titulo?>
  <tr>
    <th class="text-center" style="width: 2%; background-color:#dd9287;">Los datos no existen o se encuentran en revision.</th>
  </tr>
  </table>
<?php endif?>



<?php if($results['active'] === '1'):?>
  <table class="table"><?php//Titulo?>
  <tr>
    <th class="text-center" style="width: 2%;">Datos de Archivo.</th>
  </tr>
  </table>

  <table class="table"><?PHP//Nombre?>
  <tr>
    <td class="text-center" style="width: 10%;">
      <label for="data-4" class="control-label">Nombre de documento:</label>
      <p class="form-view"><?php echo remove_junk($results['name_mod']);?></p>
    </td>
<?php if($vista === 'Si'):?>
    <td class="text-center" style="width: 10%;">
      <label for="data-4" class="control-label">Fecha de Ingreso:</label>
      <p class="form-view"><?php echo read_date($results['first_mov']);?></p>
    </td>
<?php endif;?>
  </tr>
  </table>

  <table class="table">
    <tr>
      <td class="text-center" style="width: 10%;">
        <label for="data-13" class="control-label">Descripcion</label>
        <p class="form-view"><?php echo remove_junk($results['file_des']);?></p>
      </td>
    </tr>
  </table>

  <table class="table">
    <tr><th class="text-center" style="width: 30%;">Datos Usuario:</th></tr>
  </table>
      
  <table class="table">
    <td class="text-center" style="width: 10%;">
    <label for="data-17">Nombre del Usuario:</label>
    <p class="form-view"><?php echo remove_junk($results['part_sub']);?></p>
    </td>
  </table>

  <?php if($results['file_type_doc'] === '2'):?>
    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Asignacion.</th>
      </tr>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-13" class="control-label">Depto Asignado:</label>
          <p class="form-view"><?php echo remove_junk($results['area_name']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
        </td>
      </tr>
    </table>

    <table class="table">
      <tr>
      <td class="text-center" style="width: 10%;">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-13" class="control-label">Descripcion de Asignacion:</label>
          <?php if($results['file_dept_assign'] === '0'):?>
            <p class="form-view">Sin Respuesta</p>
          <?php endif?>

          <?php if($results['file_dept_assign'] <> '0'):?>
            <p class="form-view"><?php echo remove_junk($results['file_des_assign']);?></p>
          <?php endif?>
        </td>
        <td class="text-center" style="width: 10%;">
        </td>
      </tr>
    </table>
  <?php endif;?>

  <table class="table"><?php//Titulo"?>
  <tr>
    <th class="text-center" style="width: 2%;">Documento adjunto.</th>
  </tr>
  </table>

  <?php if($results['doc_sol'] === '4'):?>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-13" class="control-label">Detalles de Respuesta.</label>
          <p class="form-view"><?php echo remove_junk($results['file_des_rep']);?></p>
        </td>
      </tr>
    </table>
  <?php endif?>

  <table class="table">
    <tr>
      <td class="text-center" style="width: 20%;"></td>
      <td class="text-center" style="width: 5%;">
          <p class="form-view">
          <label for="data-13" class="control-label">Archivo Inicial:</label>
          <a href="Δ-add_doc-b?doc=<?php echo remove_junk($results['id']);?>&sub=a">
          <span class="glyphicon-table-xl glyphicon-file" title="Archivo PDF escaneado con la documentacion inicial para la solicitud." data-toggle="tooltip"></span>
          </a>
          </p>
        </td>

        <td class="text-center" style="width: 5%;">
        <p class="form-view">
        <label for="data-13" class="control-label">Oficio Solicitud:</label>
          <a href="Δ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-file" title="Archivo Oficio de peticion enviado por direccion" data-toggle="tooltip"></span></a></td>
        </p>

        <?php if($results['doc_sol'] === '4'):?>
          <td class="text-center" style="width: 5%;">
            <p class="form-view">
            <label for="data-13" class="control-label">Archivo Final:</label>
            <a href="Δ-add_doc-b?doc=<?php echo remove_junk($results['id']); ?>&sub=b">
            <span class="glyphicon-table-xl glyphicon-file" title="Archivo PDF escaneado final." data-toggle="tooltip"></span>
            </a>
            </p>
          </td>
        <?php endif?>
        <td class="text-center" style="width: 20%;"></td>
    </tr>
  </table>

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
      <?php if($vista === 'Si'):?>
        <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
      <?php endif;?>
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
      <?php if($vista === 'Si'):?> 
        <th class="text-center" style="width: 10%;">Fecha de Respuesta:</th>
      <?php endif;?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reply_2 as $inhum):?>
        <tr>
        <td class="text-center"> <?php echo count_id_1();?></td>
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
      <?php if($vista === 'Si'):?>
        <td class="text-center"> <?php echo read_date($inhum['dept_fech_attend']); ?></td>
      <?php endif;?>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
<?php endif?>









<Table class="table">
  <tr>
    <td class="text-center" style="width: 40%;">
    </td>
    <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </td>
  </tr>
</Table>


        </c>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
