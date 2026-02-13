<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Solicitudes';
require_once('includes/load.php');
include_once('layouts/header.php');
page_require_level(9);
//Configuracion de Datos Generales
  $user         = current_user();
  $uaenc        = remove_junk(ucfirst($user['user_enc']));
  $area         = remove_junk(ucfirst($user['user_dept']));
  $userid       = $_SESSION["user_id"];
//Configuracion de los Datos del Area de Sistemas
  $docs_data_o  = table_all_sub_Δ('D_cont_doc',"2","1","500");//join_sub_Δ_table_o($us_dept);
  
  
  $docs_data_p1  = table_sub_p1_Δ($userid);



  //$docs_data_p  = join_sub_Δ_table_p($area,$userid);//join_sub_Δ_table_o($us_dept);
  $docs_data_c  = join_sub_Δ_table_c_s('1');//join_sub_Δ_table_c();

  $fecha        = date('Y-m-d');
  $fecha_mod    = date('Y-m-d H:i:s',strtotime($now.'-1 day,0 month,0 Year,0 hours,0 min'));
  $fecha_1      = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2      = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias   = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<?php //Ventana Solicitudes Pendientes ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingwarn clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-th-list"></span>
  <span>Documentación Pendiente</span>
  </strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      <a href="Δ-reply_sub_pending_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-level-up"></span>Ver todas las Respuestas con Oficio</a>
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <thead>
      <tr>
      <th class="text-center" style="width: 1%;">#</th>
      <th class="text-center" style="width: 1%;">ID:</th>
      <th class="text-center" style="width: 1%;">Tipo:</th>
      <th class="text-center" style="width: 10%;">No Interno:</th>
      <th class="text-center" style="width: 1%;">Concepto:</th>
      <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
    <?php if($vista === 'Si'):?>
      <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
    <?php endif;?>
      <th class="text-center" style="width: 1%;">Estado Dirección:</th>
      <th class="text-center" style="width: 1%;">Estado Propio:</th>
      <th class="text-center" style="width: 15%;">Acciones:</th>
      </tr>
      </thead>
      <tbody>
        <?php foreach ($docs_data_p1 as $inhum_1):
          $id_sub = $inhum_1['id_sub'];
          $docs_data_p2  = table_sub_p2_Δ($userid,$id_sub);//join_sub_Δ_table_o($us_dept);?>
         <?php foreach ($docs_data_p2 as $inhum): $id_reply =  $inhum['id']; $inhum_sub = find_sub_id((int)$id_reply)?>
          <?php if($inhum_sub['state_sub'] === '1' || $inhum_sub['state_sub'] === '2' || $inhum_sub['state_sub'] === '3'):?>
            <tr>
              <td class="text-center"> <?php echo count_id();?></td>
              <td class="text-center"><?php echo remove_junk($inhum_sub['id']); ?></td>
              <td class="text-center">
                <?php 
                  if ($inhum_sub['data_type'] === '1')
                  echo '<span class="label label-info">Particular</span>';
                  elseif ($inhum_sub['data_type'] === '2')
                  echo '<span class="label label-info">Dependencia</span>';
                  elseif ($inhum_sub['data_type'] === '3')
                  echo '<span class="label label-danger">COVID</span>';
                  elseif ($inhum_sub['data_type'] === '4')
                  echo '<span class="label label-info">Modulos</span>';
                  elseif ($inhum_sub['data_type'] === '5')
                  echo '<span class="label label-warning">Matrimonios .C</span>';
                  elseif ($inhum_sub['data_type'] === '6')
                  echo '<span class="label label-info">Organizacion Particular</span>';
                  elseif ($inhum_sub['data_type'] === '7')
                  echo '<span class="label label-info">Dependencia</span>';
                ?>
              </td>
              <td class="text-center"><?php echo remove_junk($inhum_sub['data_id_int']); ?></td>
              <td class="text-center"><?php $concept = find_concept_Δ($inhum_sub['concept']); foreach ($concept as $con): echo remove_junk($con['con_name']); endforeach;?></td>
              <td class="text-center"><?php echo remove_junk($inhum_sub['name_mod']); ?></td>
            <?php if($vista === 'Si'):?>
              <td class="text-center"><?php echo read_date($inhum_sub['first_mov']); ?></td>
            <?php endif;?>
              <td class="text-center">
                <?php if (remove_junk($inhum_sub['state_dir']) === '2')
                echo '<span class="label label-warning">En Proceso</span>';
                elseif (remove_junk($inhum_sub['state_dir']) === '1')
                echo '<span class="label label-Nuevo">Nuevo</span>';?>
              </td>
              <td class="text-center">
                <?php 
                  if ($inhum_sub['file_type_rep'] === NULL){
                    echo '<span class="label label-info">Sin Contestar</span>';
                    }
      
                    elseif ($inhum_sub['file_type_rep'] === '0'){
                    echo '<span class="label label-warning">Respuesta escrita</span>';
                    }
      
                    elseif ($inhum_sub['file_type_rep'] === '1'){
                    echo '<span class="label label-danger">Error en Oficio, Favor de Volver a Generar</span>';
                    }
      
                    elseif ($inhum_sub['file_type_rep'] === '2'){
                    echo '<span class="label label-danger">Pendiente validar Oficio</span>';
                    }
      
                    elseif ($inhum_sub['file_type_rep'] === '4'){
                    echo '<span class="label label-success">Respuesta con Oficio</span>';
                    }
                ?>
              </td>
              <td class="text-center" <?php //Funcion de Botones?>>
                <a href="Δ-rev_sub_data?data=<?php echo (int)$inhum_sub['id'];?>" class="btn btn-accept btn-xs"title="Contestar" data-toggle="tooltip">
                <span class="glyphicon-btn-s glyphicon-flag"></span>
                </a>
              </td>
            </tr>
          <?php endif ?>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>
</div></div></div>
<?php //Ventana Solicitudes Pendientes ?>

<?php //Ventana Solicitudes Normales ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingop clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-th-list"></span>
  <span>Documentación Nueva ingresada por dirección</span>
  </strong>
    <div class="pull-right">
    <a class="btn btn-primary" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-question-sign"></span>Ayuda</a>
    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    <a href="Δ-search_sub_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Documentos</a>
     <?PHP //<a href="Δ-add_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Documento</a> ?>
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <thead>
      <tr>
      <th class="text-center" style="width: 1%;">#</th>
      <th class="text-center" style="width: 1%;">Tipo:</th>
      <th class="text-center" style="width: 10%;">No Interno:</th>
      <th class="text-center" style="width: 1%;">Concepto:</th>
      <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
    <?php if($vista === 'Si'):?>
      <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
    <?php endif;?>
      <th class="text-center" style="width: 1%;">Estado Dirección:</th>
      <th class="text-center" style="width: 1%;">Estado Propio:</th>
      <th class="text-center" style="width: 15%;">Acciones:</th>
      </tr>
      </thead>
      <tbody>
        <?php foreach ($docs_data_o as $inhum): $block_button = count_block_rev_sub_data_1_Δ('d_sub_cont_doc',$inhum['id'],$area,$userid);?>
          <?php  if ($block_button['file_type_rep'] === NULL):?>
            <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center">
              <?php 
                if ($inhum['data_type'] === '1')
                echo '<span class="label label-info">Particular</span>';
                elseif ($inhum['data_type'] === '2')
                echo '<span class="label label-info">Dependencia</span>';
                elseif ($inhum['data_type'] === '3')
                echo '<span class="label label-danger">COVID</span>';
                elseif ($inhum['data_type'] === '4')
                echo '<span class="label label-info">Modulos</span>';
                elseif ($inhum['data_type'] === '5')
                echo '<span class="label label-warning">Matrimonios .C</span>';
                elseif ($inhum['data_type'] === '6')
                echo '<span class="label label-info">Organizacion Particular</span>';
                elseif ($inhum_sub['data_type'] === '7')
                echo '<span class="label label-info">Dependencia</span>';
              ?>
            </td>
            <td class="text-center"><?php echo remove_junk($inhum['data_id_int']); ?></td>
            <td class="text-center"><?php $concept = find_concept_Δ($inhum['concept']); foreach ($concept as $con): echo remove_junk($con['con_name']); endforeach;?></td>
            <td class="text-center"><?php echo remove_junk($inhum['name_mod']); ?></td>
          <?php if($vista === 'Si'):?>
            <td class="text-center"><?php echo read_date($inhum['first_mov']); ?></td>
          <?php endif;?>
            <td class="text-center">
              <?php if (remove_junk($inhum['doc_sol']) === '2')
              echo '<span class="label label-success">Nuevo</span>';
              elseif (remove_junk($inhum['doc_sol']) === '1')
              echo '<span class="label label-Nuevo">Nuevo</span>';?>
            </td>
            <td class="text-center">
              <?php 
                if ($inhum['file_type_rep'] === NULL){
                echo '<span class="label label-info">Sin Contestar</span>';
                }
                elseif ($block_button['file_type_rep'] === '0'){
                echo '<span class="label label-warning">Respuesta escrita</span>';
                }
                elseif ($block_button['file_type_rep'] === '1'){
                echo '<span class="label label-warning">Pendiente validar Oficio</span>';
                }
                elseif ($block_button['file_type_rep'] === '2'){
                echo '<span class="label label-success">Respuesta con Oficio</span>';
                }
              ?>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="Δ-rev_sub_data?data=<?php echo (int)$inhum['id'];?>" class="btn btn-accept btn-xs"title="Contestar" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-flag"></span>
              </a>
            </td>
          </tr>
        <?php endif; ?>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>
</div></div></div>

<?php //Funcion Solicitudes (Solucionadas) ?>
<div class="row"><div class="col-md-12"><!--Div Correcto -->
  <div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-th-list"></span>
      <span>Documentación finalizada por dirección</span>
      </strong>
      <div class="pull-right">
        <td style="width: 5%;">
          <a href="Δ-reply_all" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-level-up"></span>Ver mis respuestas</a>
        </td>
      </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <thead>
      <tr>
      <th class="text-center" style="width: 1%;">#</th>
      <th class="text-center" style="width: 1%;">Tipo:</th>
      <th class="text-center" style="width: 10%;">No Interno:</th>
      <th class="text-center" style="width: 10%;">Concepto:</th>
      <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
    <?php if($vista === 'Si'):?>
      <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
      <th class="text-center" style="width: 10%;">Fecha Finalizacion:</th>
    <?php endif;?>
      <th class="text-center" style="width: 5%;">Estado Dirección:</th>
      <th class="text-center" style="width: 15%;">Acciones:</th>
      </tr>
      </thead>
      <tbody>
          <?php foreach ($docs_data_c as $inhum):?>
          <tr>
          <td class="text-center"> <?php echo count_id_3();?></td>
          <td class="text-center">
              <?php 
                if ($inhum['data_type'] === '1')
                echo '<span class="label label-info">Particular</span>';
                elseif ($inhum['data_type'] === '2')
                echo '<span class="label label-info">Dependencia</span>';
                elseif ($inhum['data_type'] === '3')
                echo '<span class="label label-danger">COVID</span>';
                elseif ($inhum['data_type'] === '4')
                echo '<span class="label label-info">Modulos</span>';
                elseif ($inhum['data_type'] === '5')
                echo '<span class="label label-info">Matrimonio .C</span>';
                elseif ($inhum['data_type'] === '6')
                echo '<span class="label label-info">Organizacion Particular</span>';
                elseif ($inhum_sub['data_type'] === '7')
                echo '<span class="label label-info">Dependencia</span>';
              ?>
          </td>
          <td class="text-center"><?php echo remove_junk($inhum['data_id_int']); ?></td>
          <td class="text-center"><?php $concept = find_concept_Δ($inhum['concept']); foreach ($concept as $con): echo remove_junk($con['con_name']); endforeach;?></td>
          <td class="text-center"><?php echo remove_junk($inhum['name_mod']); ?></td>
        <?php if($vista === 'Si'):?>
          <td class="text-center"><?php echo read_date($inhum['first_mov']); ?></td>
          <td class="text-center"><?php echo read_date($inhum['last_mov']); ?></td>
        <?php endif;?>
          <td class="text-center">
            <?php if (remove_junk($inhum['doc_sol']) === '4')
            echo '<span class="label label-success">Finalizado</span>';
            elseif (remove_junk($inhum['doc_sol']) === '2')
            echo '<span class="label label-danger">Pendiente</span>';?>
          </td>
          <td class="text-center" <?php //Funcion de Botones?>>
            <a href="Δ-view_data?data=<?php echo (int)$inhum['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>
  </div>
</div></div>


<?php if($vista === 'No'): //Funcion Solicitudes (Solucionadas) ?>
<div class="row"><div class="col-md-12"><!--Div Correcto -->
  <div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-th-list"></span>
      <span>Documentación finalizada por dirección</span>
      </strong>
      <div class="pull-right">
        <td style="width: 5%;">
          <a href="Δ-reply_all" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-level-up"></span>Ver msi respuestas</a>
        </td>
      </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <thead>
      <tr>
      <th class="text-center" style="width: 1%;">#</th>
      <th class="text-center" style="width: 1%;">Tipo:</th>
      <th class="text-center" style="width: 10%;">Concepto:</th>
      <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
      <?php //<th class="text-center" style="width: 5%;">Respuesta Depto:</th> ?>
      <th class="text-center" style="width: 5%;">Peticion:</th>
      <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
      <th class="text-center" style="width: 15%;">Acciones:</th>
      </tr>
      </thead>
      <tbody>
          <?php foreach ($docs_data_c as $inhum):?>
            <?php
                $docs_data_view = find_table_n_foreach('d_cont_doc',$inhum['id_sub']);?>
          <tr>
          <td class="text-center"> <?php echo count_id_3();?></td>
          <td class="text-center">
              <?php 
                if ($docs_data_view['data_type'] === '1')
                echo '<span class="label label-info">Particular</span>';
                elseif ($docs_data_view['data_type'] === '2')
                echo '<span class="label label-info">Dependencia</span>';
                elseif ($docs_data_view['data_type'] === '3')
                echo '<span class="label label-danger">COVID</span>';
                elseif ($docs_data_view['data_type'] === '4')
                echo '<span class="label label-info">Modulos</span>';
                elseif ($inhum['data_type'] === '5')
                echo '<span class="label label-info">Matrimonio .C</span>';
                elseif ($inhum['data_type'] === '6')
                echo '<span class="label label-info">Organizacion Particular</span>';
                elseif ($inhum_sub['data_type'] === '7')
                echo '<span class="label label-info">Dependencia</span>';
              ?>
            </td>
          <td class="text-center">  <?php $concept = find_concept_Δ($docs_data_view['concept']); foreach ($concept as $con): echo remove_junk($con['con_name']); endforeach;?></td>
          <?php $id_data = remove_junk($inhum['id_sub']);
                $data_name = find_connect_active('d_cont_doc',$id_data);
                foreach ($data_name as $dname):?>
            <td class="text-center"><?php echo remove_junk($dname['name_mod']); ?></td>
          <?php endforeach; ?>

          <td class="text-center">
          <?php if (remove_junk($inhum['doc_sol']) === '4')
          echo '<span class="label label-success">Respuesta</span>';
          elseif (remove_junk($inhum['doc_sol']) === '2')
          echo '<span class="label label-danger">Error</span>';?>
          </td>
         
          <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
          <td class="text-center" <?php //Funcion de Botones?>>
            <a href="Δ-view_data?data=<?php echo (int)$inhum['id_sub'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>
  </div>
</div></div>
<?php endif ?>


<?PHP//div Modal ?>
  <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
    <div class="modal-header">
      <h3 class="modal-title" id="ModalbuttonLabel">
      <strong><span class="glyphicon glyphicon-info-sign"></span> <span>Información</span></strong>
      </h3>
    </div>
    <div class="modal-body">
    <table class="table">
    <tr>
      <th class="text-center" style="width: 2%;">Documentos Ingresados.</th>
    </tr>
  </table>
  <Table class="table">
    <td class="text-center" style="width: 20%;">
      <p>Los documentos ingresados por direccion apareceran "Sin contestar" listo para poner una respuesta escrita o generar el oficio de respuesta, se requiere validar el oficio de contestacion para que le aparezca la respuesta a dirección.</p>
    </td>
  </Table>
  <table class="table">
    <tr>
      <th class="text-center" style="width: 2%;">Documentos Pendientes.</th>
    </tr>
  </table>
  <Table class="table">
    <td class="text-center" style="width: 20%;">
      <p>Los documento pendientes son por parte de dirección, hasta que no se resuelva el Subsidio por parte de dirección seguira en la lista para estar al pendiente de algun proceso pendiente, el caso se finaliza teniendo como final el documento firmado por el Director, los estados pueden ser "Respuesta Escrita", "Pendiente de Validar Oficio" este el oficio esta como solo Vista previa y no es una respuesta por oficio y "Respuesta con Oficio" ya se mando la respuesta por oficio en este caso no se quita de la lista ya que el Subsidio esta pendiente por Dirección.</p>
    </td>
  </Table>

  <table class="table">
    <tr>
      <th class="text-center" style="width: 2%;">Documentos Finalizados.</th>
    </tr>
  </table>
  <Table class="table">
    <td class="text-center" style="width: 20%;">
      <p>En este caso Dirección ya finalizo el Subsidio o ya se concreto, en esta opcion o con el boton "Ver todo" podra ver totas las respuestas de su Depto.</p>
    </td>
  </Table>

  <table class="table">
    <tr>
      <th class="text-center" style="width: 2%;">Oficios Generados.</th>
    </tr>
  </table>
  <Table class="table">
    <td class="text-center" style="width: 20%;">
      <p>Los oficios son generados en el sistema con respuestas proporcionada por los Deptos por los diferentes casos para la contestacion de los Subsidios, en caso de ver algun error en el oficio de vista previa o el oficio de contestacion final favor de escribir una respuesta escrita en el mismo sistema para aclarar que el "Oficio de respuesta del sistema" esta incorrecto para dejar constancia que no puede mandar el oficio pero que si esta participando en la resolucion y ponerse en contacto con dirección.</p>
    </td>
  </Table>

    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove"></span>Cerrar</button>
    </div>
  </div></div></div></div>
<?php //Fin Modal ?>


<?php include_once('layouts/footer.php'); ?>
