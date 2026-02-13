<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Control de Oficios';
require_once('includes/load.php');
include_once('layouts/header.php');
page_require_level(9);
//Configuracion de Datos Generales
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
//Configuracion de los Datos del Area de Sistemas
  $inhumation_o = table_all_Δ('D_cont_doc',"1,6","1","100");
  $inhumation_p = table_all_Δ('D_cont_doc',"2","1","10");
  $inhumation_c = table_all_Δ('D_cont_doc',"4","1","10");

  $fecha = date('Y-m-d');
  $fecha_mod = date('Y-m-d H:i:s',strtotime($now.'-1 day,0 month,0 Year,0 hours,0 min'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
?>


<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>


<?php //Ventana Solicitudes Normales ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
  <strong>
    <span class="glyphicon-panel glyphicon-th-list"></span>
    <span>Documentación ingresada</span>
  </strong>
    <div class="pull-right">
    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>

    <a href="Δ-search_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Documentos</a>

    <a href="Δ-group" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-file"></span>Numero de Subsidios</a>

    <a href="Δ-add_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a>

    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <?php //<th class="text-center" style="width: 1%;">Oficio:</th> ?>
            <th class="text-center" style="width: 10%;">No Interno:</th>
            <th class="text-center" style="width: 1%;">Tipo:</th>
            <th class="text-center" style="width: 20%;">Concepto:</th>
            <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
            <th class="text-center" style="width: 10%;">Ingresa:</th>
          <?php if($vista === 'Si'):?>
            <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
          <?php endif;?>

            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 20%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($inhumation_o as $inhum): 
          $file_dir_i   = remove_junk($inhum['file_dir_i']);
          $file_name_i  = remove_junk($inhum['file_name_i']);
          $dir_i        = $file_dir_i.'/'.$file_name_i;?>
          <tr>
            <td class="text-center">  <?php echo count_id_1();?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_Δ($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php echo remove_junk($inhum['data_id_int']); ?></td>
            <td class="text-center">
              <?php 
                if ($inhum['data_type'] === '1')
                echo '<span class="label label-info">Particular</span>';
                elseif ($inhum['data_type'] === '2' || $inhum['data_type'] === '7')
                echo '<span class="label label-info">Dependencia</span>';
                elseif ($inhum['data_type'] === '3')
                echo '<span class="label label-danger">COVID</span>';
                elseif ($inhum['data_type'] === '4')
                echo '<span class="label label-info">Modulos</span>';
                elseif ($inhum['data_type'] === '5')
                echo '<span class="label label-warning">Matrimonios Colectivos</span>';
              ?>
            </td>
            <td class="text-center">  <?php $concept = find_concept_Δ($inhum['concept']); foreach ($concept as $con): echo remove_junk($con['con_name']); endforeach;?></td>
            <td class="text-center">  <?php echo remove_junk($inhum['name_mod']); ?></td>
            <td class="text-center">  <?php $usadd = find_user_Δ($inhum['us_add']); foreach ($usadd as $usera): echo remove_junk($usera['usadd']); endforeach;?></td>
          <?php if($vista === 'Si'):?>
            <td class="text-center">  <?php echo read_date($inhum['first_mov']); ?></td>
          <?php endif;?>
            <td class="text-center">
              <span class="label label-warning">Pendiente de Liberar</span>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="Δ-view_reply_doc?data=<?php echo (int)$inhum['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            <?php if(remove_junk($inhum['us_add']) === $usfix): ?> 
              <a href="Δ-edit_doc?id=<?php echo (int)$inhum['id'];?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <a href="Δ-delete_doc?data=<?php echo (int)$inhum['id'];?>" class="btn btn-danger btn-xs"title="Inhabilitar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
              <?php if ($inhum['file_type_doc'] === '2'): // Boton Vista Subcidio/Oficios?>
              <a href="Δ-rev_data?data=<?php echo (int)$inhum['id'];?>" class="btn btn-accept btn-xs" title="Asignar Departamento" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-random"></span>
              </a>
              <?php endif; ?>
              <a href="Δ-reply_doc?data=<?php echo (int)$inhum['id'];?>" class="btn btn-accept btn-xs"title="Ver o Liberar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-flag"></span></a>
            <?php endif;?>
            <?php if(remove_junk($inhum['us_add']) <> $usfix): ?> 
              <a href="Δ-edit_doc?id=<?php echo (int)$inhum['id'];?>" class="btn btn-disabled btn-xs"  title="No es el usuario que agrego la solicitud." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-info-sign"></span></a>
            <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
</div></div></div>


<?php //Ventana Solicitudes Pendientes ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingwarn clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-th-list"></span>
  <span>Documentación pendiente</span>
  </strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      <a href="Δ-reply_pending_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-level-up"></span>Ver Todos los Pendientes</a>
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <thead>
      <tr>
        <th class="text-center" style="width: 1%;">#</th>
        <?php //<th class="text-center" style="width: 10%;">Oficio:</th> ?>
        <th class="text-center" style="width: 10%;">No Interno:</th>
        <th class="text-center" style="width: 1%;">Tipo:</th>
        <th class="text-center" style="width: 30%;">Concepto:</th>
        <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
        <th class="text-center" style="width: 10%;">Ingresa:</th>
      <?php if($vista === 'Si'):?>
        <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
      <?php endif;?>
        <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-eye-open" title="Cantidad de vistas de los Coordinadores" data-toggle="tooltip"></span></th>
        <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-send" title="Respuestas enviadas por los Coordinadores" data-toggle="tooltip"></span></th>
        <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-save-file" title="Oficios pendientes de validar Coordinadores" data-toggle="tooltip"></span></th>
        <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-file" title="Oficios presentados por los Coordinadores" data-toggle="tooltip"></span></th>
        <th class="text-center" style="width: 20%;">Acciones:</th>
      </tr>
      </thead>
      <tbody>
      <?php foreach ($inhumation_p as $inhum):
        $file_dir_i   = remove_junk($inhum['file_dir_i']);
        $file_name_i  = remove_junk($inhum['file_name_i']);
        $dir_i        = $file_dir_i.'/'.$file_name_i;?>
          <tr>
            <td class="text-center">  <?php echo count_id_2();?></td>
            <?php //<td class="text-center"><span class="label <x?php $typedoc = find_t_doc_Δ($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php echo remove_junk($inhum['data_id_int']); ?></td>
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
                echo '<span class="label label-warning">Matrimonios Colectivos</span>';
                elseif ($inhum['data_type'] === '6')
                echo '<span class="label label-info">Organizacion Particular</span>';
                elseif ($inhum['data_type'] === '7')
                echo '<span class="label label-info">Dependencia</span>';
              ?>
            </td>
            <td class="text-center">  <?php $concept = find_concept_Δ($inhum['concept']); foreach ($concept as $con): echo remove_junk($con['con_name']); endforeach;?></td>
            <td class="text-center">  <?php echo remove_junk($inhum['name_mod']); ?></td>
            <td class="text-center">  <?php $usadd = find_user_Δ($inhum['us_add']); foreach ($usadd as $usera): echo remove_junk($usera['usadd']); endforeach;?></td>
          <?php if($vista === 'Si'):?>
            <td class="text-center">  <?php echo read_date($inhum['first_mov']); ?></td>
          <?php endif;?>
            <td class="text-center">  <?php $views_count  = join_Δ_sum_views($inhum['id']); foreach ($views_count as $vcount):  if ($vcount['views'] === NULL)  echo '0'; elseif ($vcount['views'] > '0') echo remove_junk($vcount['views']); endforeach;?></td>
            <td class="text-center">  <?php $reply_count  = join_Δ_sum_reply($inhum['id']); foreach ($reply_count as $rcount):  if ($rcount['reply'] === '0')   echo '0'; elseif ($rcount['reply'] > '0') echo remove_junk($rcount['reply']); endforeach;?></td>
            <td class="text-center">  <?php $docs_count   = join_Δ_sum_docs_nv($inhum['id']);  foreach ($docs_count as $rdocs): if ($rdocs['docs'] === '0')     echo '0'; elseif ($rdocs['docs'] > '0')   echo remove_junk($rdocs['docs']); endforeach;?></td>
            <td class="text-center">  <?php $docs_count   = join_Δ_sum_docs($inhum['id']);  foreach ($docs_count as $rdocs):    if ($rdocs['docs'] === '0')     echo '0'; elseif ($rdocs['docs'] > '0')   echo remove_junk($rdocs['docs']);   endforeach;?></td>
            <td class="text-center" <?php //Funcion de Botones?>>
            <?php if ($rdocs['docs'] === '0'): // Mostrar si no hay Oficios?>
              <a href="Δ-edit_doc?id=<?php echo (int)$inhum['id'];?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
            <?php endif; ?>
            <?php if ($rdocs['docs'] > '0'): // Mostrar si no hay Oficios?>
              <a class="btn btn-disabled btn-xs"  title="No se puede editar con oficios en la solicitud." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
            <?php endif; ?>
            <?php //  <a href="Δ-view_data?data=<X?php echo (int)$inhum['id'];?X>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>?>
              <?php if ($inhum['file_type_doc'] === '2'): // Boton Vista Subcidio/Oficios?>
              <a href="Δ-rev_data?data=<?php echo (int)$inhum['id'];?>" class="btn btn-accept btn-xs" title="Asignar Departamento" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-random"></span>
              </a>
              <?php endif; ?>
              <a href="Δ-reply_doc?data=<?php echo (int)$inhum['id'];?>" class="btn btn-accept btn-xs" title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-flag"></span></a>
            </td>
          </tr>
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
      <span class="glyphicon-panel glyphicon-check"></span>
      <span>Documentación Finalizada</span>
      </strong>
        <div class="pull-right">
          <a href="Δ-reply_finalized_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-level-up"></span>Ver Todos los Finalizados</a>
        </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <thead>
      <tr>
      <th class="text-center" style="width: 1%;">#</th>
      <th class="text-center" style="width: 10%;">No Interno:</th>
      <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
    <?php if($vista === 'Si'):?>
      <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
    <?php endif;?>
      <th class="text-center" style="width: 1%;">Estado:</th>
      <th class="text-center" style="width: 15%;">Acciones:</th>
      </tr>
      </thead>
      <tbody>
          <?php foreach ($inhumation_c as $inhum):?>
          <tr>
          <td class="text-center"> <?php echo count_id_3();?></td>
          <td class="text-center">  <?php echo remove_junk($inhum['data_id_int']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['name_mod']); ?></td>

<?php if('View' === 'Disabled'): ?>
          <td class="text-center">
              <h4 class="list-group-item-heading">
              <?php if($inhum['file_type_a'] === '0'): ?>
              <img class="img" src="libs/images/doc_type/NA.png" width="35" height="35" alt="">
              <?php endif; ?>

              <?php if($inhum['file_type_a'] === 'application/pdf'): ?>
              <a href="Δ-add_doc-b?doc=<?php echo remove_junk($inhum['id']); ?>">
                <img class="img" src="libs/images/doc_type/PDF.png" width="35" height="35" alt="">
              </a>
            <?php endif; ?>
<?php endif; ?>
        <?php if($vista === 'Si'):?>
          <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
        <?php endif;?>
          <td class="text-center">
            <span class="label label-success">Finalizado</span>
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
</div></div></div>


<?php include_once('layouts/footer.php'); ?>
