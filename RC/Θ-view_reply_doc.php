<?php
  $page_title = 'Revision';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Θ-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<?php if($results['doc_sol'] == 1 || $results['doc_sol'] == 6 ): ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
    <div class="pull-right">
    <td class="text-center" style="width: 1%;"><a href="Θ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
      <td class="text-center" style="width: 1%;"><a href="Θ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
      </td>
    </table>
  </div></div></div>

<?php endif; ?>

<?php if($results['doc_sol'] == 2): ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
      <div class="pull-right">
        <td class="text-center" style="width: 1%;"><a href="Θ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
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
        <label>No Oficio:</label>
        <p class="form-view"><?php echo remove_junk($results['no_ofi_dep']);?></p>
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
                <a href="Θ-view_doc?doc=<?php echo remove_junk($results['id']); ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
              <?php endif; ?>
              <?php elseif (is_null($results['file_name_i'])):?>
                <?php if ($results['file_type_doc'] === '1'): // Boton Vista Subcidio?>
                <span class="glyphicon-table-xl glyphicon-floppy-remove" title="No Disponible" data-toggle="tooltip"></span>
                <?php endif; ?>
              <?php endif; ?>
          <?php endif; ?>

          <?php  if (!file_exists($dir_i)):?>
            <a href="Θ-edit_doc?data=<?php echo remove_junk($results['id']);?>&type=1"><span class="glyphicon-table-xl glyphicon-edit" title="Pendiente de guardar, datos faltantes" data-toggle="tooltip"></span></a>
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
        <tr><th class="text-center" style="width: 30%;">Tipos de Respuesta:</th></tr>
      </table>

      <Table class="table">
        <td class="text-center" style="width: 40%;"> </td>
        <td class="text-center" style="width: 1%;"><a href="Θ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
        <td class="text-center" style="width: 40%;"> </td>
      </Table>
  </div></div></div>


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
            <a href="Θ-sub_doc?doc=<?php echo remove_junk($inhum['id']); ?>">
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
