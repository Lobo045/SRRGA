<?php //Configuracion y Datos
//Configuracion de la Pagina 
// alt 155 para el simbolo ø
$page_title = 'Control de Oficios';
require_once('includes/load.php');
include_once('layouts/header.php');
page_require_level(22);
//Configuracion de Datos Generales
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));


  $inhumation_i = table_some2_ø('va_doc',0,9); //control_data_requests select_type=0
  $inhumation_v = table_some_ø('va_doc',0); //control_data_requests select_type=1,2

  $inhumation_o = table_all_ø('va_doc',1);
  $inhumation_p = table_all_ø('va_doc',2);
  $inhumation_p2 = table_all_ø('va_doc',3);

  $inhumation_f = table_all_ø('va_doc',10);


  $select_typeList = ["Busqueda", "Cancelacion", "Habilitacion", "Revisión"];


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

<!-- //Sandra -->
<?php if($user['user_dept'] === '21' and $user['user_enc'] === '2' or $user['id'] === '1'):?> 
<?php // tabla solo para el area de Juridico?> 
<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
  <strong>
    <span class="glyphicon-panel glyphicon-th-list"></span>
    <span>Documentación ingresada <?php print_r()?></span>
  </strong>
    <div class="pull-right">
    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>

    <!-- <a href="ø-search_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Documentos</a> -->
     <?php if($user['user_enc'] === '2' or $user['id'] === '1'): ?>
      <a href="ø-add_doc_admin" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a>
     <?php else: ?>
      <a href="ø-add_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a>

     <?php endif ?>

    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <?php //<th class="text-center" style="width: 1%;">Oficio:</th> ?>
            <th class="text-center" style="width: 10%;">Ingresa:</th>
            <!-- <th class="text-center" style="width: 1%;">Tipo:</th> -->
            <th class="text-center" style="width: 20%;">Tipo de documento:</th>
            <th class="text-center" style="width: 20%;">Creado:</th>
            <!-- <th class="text-center" style="width: 10%;">Ingresa:</th> -->
          <?php if($vista === 'Si'):?>
            <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
          <?php endif;?>

            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 20%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($inhumation_i as $inhum):
            $user_in = find_user_ø(remove_junk($inhum['id_user']));
            $select_type = remove_junk($inhum['select_type']);
            $ofi_ans = remove_junk($inhum['ofi_ans']);?>
          <tr>
            <td class="text-center">  <?php echo remove_junk($inhum['id'])?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_ø($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php print_r($user_in[0]['name']); ?></td>
            <td class="text-center">  <?php echo remove_junk($select_typeList[$select_type]); ?></td>

            <td class="text-center">  <?php echo remove_junk($inhum['fist_mov']); ?></td>
            <!-- <td class="text-center">  <?php echo remove_junk($inhum['data_id_int']); ?></td> -->
          <?php if($vista === 'Si'):?>
            <td class="text-center">  <?php echo read_date($inhum['first_mov']); ?></td>
          <?php endif;?>
            <td class="text-center">
          <?php if($ofi_ans === '0'):?>
              <span class="label label-warning">Recien Creado</span>
          <?php elseif($ofi_ans === '2'):?>
              <span class="label label-info">En Revisión</span>
          <?php elseif($ofi_ans === '9'):?>
              <span class="label label-danger">Negado</span>
          <?php endif;?>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
            <?php if($inhum['id_user'] === $user['id'] && $inhum['ofi_ans'] !== '2'): ?>
              <a href="ø-delete_doc?data=<?php echo (int)$inhum['id'];?>" class="btn btn-danger  btn-xs"title="Borrar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
              <a href="ø-reply_doc_A?id=<?php echo (int)$inhum['id'];?>" class="btn btn-success btn-xs"  title="Validar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-ok"></span></a>
            <?php endif ?>
              <a href="ø-view_doc?data=<?php echo (int)$inhum['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>

            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
</div></div></div>
<?php endif ?>

<?php if($user['user_dept'] === '21' or $user['id'] === '1'):?>
  <?php // tabla solo para el area de Juridico?> 
<?php //Ventana Solicitudes Normales ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
  <strong>
    <span class="glyphicon-panel glyphicon-th-list"></span>
    <span>Documentación Pendiente</span>
  </strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      <!-- <a href="ø-reply_pending_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-level-up"></span>Ver Todos los Pendientes</a> -->
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <?php //<th class="text-center" style="width: 1%;">Oficio:</th> ?>
            <th class="text-center" style="width: 10%;">Ingresa:</th>
            <!-- <th class="text-center" style="width: 1%;">Tipo:</th> -->
            <th class="text-center" style="width: 20%;">Asunto:</th>
            <th class="text-center" style="width: 20%;">Creado:</th>
            <!-- <th class="text-center" style="width: 10%;">Ingresa:</th> -->
          <?php if($vista === 'Si'):?>
            <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
          <?php endif;?>

            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 20%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($inhumation_o as $inhum):
            $user_in = find_user_ø(remove_junk($inhum['id_user']));
            $select_type = remove_junk($inhum['select_type']);?>
          <tr>
            <td class="text-center">  <?php echo remove_junk($inhum['id'])?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_ø($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php print_r($user_in[0]['name']); ?></td>
            <td class="text-center">  <?php echo remove_junk($select_typeList[$select_type]); ?></td>


            <td class="text-center">  <?php echo remove_junk($inhum['fist_mov']); ?></td>
            <!-- <td class="text-center">  <?php echo remove_junk($inhum['data_id_int']); ?></td> -->
          <?php if($vista === 'Si'):?>
            <td class="text-center">  <?php echo read_date($inhum['first_mov']); ?></td>
          <?php endif;?>
            <td class="text-center">
              <span class="label label-warning">Pendiente</span>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="ø-view_doc?data=<?php echo (int)$inhum['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
</div></div></div>
<?php endif;?>

<?php if($user['user_dept'] === '1' or $user['id'] === '1'):?>
<?php //Ventana Solicitudes Normales ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
  <strong>
    <span class="glyphicon-panel glyphicon-th-list"></span>
    <span>Documentación Pendiente</span>
  </strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      <!-- <a href="ø-reply_pending_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-level-up"></span>Ver Todos los Pendientes</a> -->
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <?php //<th class="text-center" style="width: 1%;">Oficio:</th> ?>
            <th class="text-center" style="width: 10%;">Ingresa:</th>
            <!-- <th class="text-center" style="width: 1%;">Tipo:</th> -->
            <th class="text-center" style="width: 20%;">Asunto:</th>
            <th class="text-center" style="width: 20%;">Creado:</th>
            <!-- <th class="text-center" style="width: 10%;">Ingresa:</th> -->
          <?php if($vista === 'Si'):?>
            <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
          <?php endif;?>

            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 20%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($inhumation_o as $inhum):
            $user_in = find_user_ø(remove_junk($inhum['id_user']));
            $select_type = remove_junk($inhum['select_type']);?>
          <tr>
            <td class="text-center">  <?php echo remove_junk($inhum['id'])?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_ø($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php print_r($user_in[0]['name']); ?></td>
            <td class="text-center">  <?php echo remove_junk($select_typeList[$select_type]); ?></td>


            <td class="text-center">  <?php echo remove_junk($inhum['fist_mov']); ?></td>
            <!-- <td class="text-center">  <?php echo remove_junk($inhum['data_id_int']); ?></td> -->
          <?php if($vista === 'Si'):?>
            <td class="text-center">  <?php echo read_date($inhum['first_mov']); ?></td>
          <?php endif;?>
            <td class="text-center">
              <span class="label label-warning">Pendiente</span>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="ø-view_doc?data=<?php echo (int)$inhum['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($user['user_enc'] === '6' or $user['id'] === '1'): ?>
              <a href="ø-reply_doc?id=<?php echo (int)$inhum['id'];?>" class="btn btn-success btn-xs"  title="Firmar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-ok"></span></a>
              <?php endif ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
</div></div></div>
<?php endif;?>

<?php if($user['user_dept'] === '1' or $user['id'] === '1'):?>
  <?php // tabla solo para el area de Informatica?> 
<?php //Ventana Solicitudes Pendientes ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingwarn clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-th-list"></span>
  <span>Documentación Pendiente de Revisar</span>
  </strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      <!-- <a href="ø-reply_pending_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-level-up"></span>Ver Todos los Pendientes</a> -->
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <?php //<th class="text-center" style="width: 1%;">Oficio:</th> ?>
            <th class="text-center" style="width: 10%;">Ingresa:</th>            
            <th class="text-center" style="width: 10%;">Dirijido:</th>

            <!-- <th class="text-center" style="width: 1%;">Tipo:</th> -->
            <th class="text-center" style="width: 20%;">Asunto:</th>
            <th class="text-center" style="width: 20%;">Creado:</th>
            <!-- <th class="text-center" style="width: 10%;">Ingresa:</th> -->
          <?php if($vista === 'Si'):?>
            <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
          <?php endif;?>

            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 20%;">Acciones:</th>
          </tr>
        </thead>
      <tbody>
      <?php foreach ($inhumation_p as $inhum):
            $user_in = find_user_ø(remove_junk($inhum['id_user']));
            $user_atn = find_ans_doc_ø(remove_junk($inhum['id_atn']));
            $nameUser = find_user_ø($user_atn[0]['id_user']);
            $select_type = remove_junk($inhum['select_type']);?>

          <tr>
            <td class="text-center">  <?php echo remove_junk($inhum['id'])?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_ø($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php print_r($user_in[0]['name']); ?></td>
            <td class="text-center">  <?php print_r($nameUser[0]['name']); ?></td>

            <td class="text-center">  <?php echo remove_junk($select_typeList[$select_type]); ?></td>

            <td class="text-center">  <?php echo remove_junk($inhum['fist_mov']); ?></td>
            <!-- <td class="text-center">  <?php echo remove_junk($inhum['data_id_int']); ?></td> -->
          <?php if($vista === 'Si'):?>
            <td class="text-center">  <?php echo read_date($inhum['first_mov']); ?></td>
          <?php endif;?>
            <td class="text-center">
              <span class="label label-warning">En Revision</span>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="ø-view_doc?data=<?php echo (int)$inhum['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($user['id'] === $user_atn[0]['id_user'] or ($user['id'] === '1')): ?>
              <a href="ø-delete_doc_admin?data=<?php echo (int)$inhum['id'];?>" class="btn btn-danger  btn-xs"title="Borrar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
              <a href="ø-reply_doc_ans?id=<?php echo (int)$inhum['id'];?>" class="btn btn-success btn-xs"  title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-ok"></span></a>
              <?php endif ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>

</div></div></div>
<?php endif;?>

<?php if($user['user_dept'] === '1' or $user['id'] === '1'):?>
  <?php // tabla solo para el area de Informatica?> 
<?php //Ventana Solicitudes Pendientes ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingwarn clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-th-list"></span>
  <span>Documentación Pendiente de Revisar Paso 2</span>
  </strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      <!-- <a href="ø-reply_pending_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-level-up"></span>Ver Todos los Pendientes</a> -->
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <?php //<th class="text-center" style="width: 1%;">Oficio:</th> ?>
            <th class="text-center" style="width: 10%;">Ingresa:</th>            
            <th class="text-center" style="width: 10%;">Dirijido:</th>

            <!-- <th class="text-center" style="width: 1%;">Tipo:</th> -->
            <th class="text-center" style="width: 20%;">Asunto:</th>
            <th class="text-center" style="width: 20%;">Creado:</th>
            <!-- <th class="text-center" style="width: 10%;">Ingresa:</th> -->
          <?php if($vista === 'Si'):?>
            <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
          <?php endif;?>

            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 20%;">Acciones:</th>
          </tr>
        </thead>
      <tbody>
      <?php foreach ($inhumation_p2 as $inhum):
            $user_in = find_user_ø(remove_junk($inhum['id_user']));
            $user_atn = find_ans_doc_ø(remove_junk($inhum['id_atn']));
            $nameUser = find_user_ø($user_atn[0]['id_user']);
            $select_type = remove_junk($inhum['select_type']);
            ?>
          <tr>
            <td class="text-center">  <?php echo remove_junk($inhum['id'])?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_ø($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php print_r($user_in[0]['name']); ?></td>
            <td class="text-center">  <?php print_r($nameUser[0]['name']); ?></td>

            <td class="text-center">  <?php echo remove_junk($select_typeList[$select_type]); ?></td>
            <td class="text-center">  <?php echo remove_junk($inhum['fist_mov']); ?></td>
            <!-- <td class="text-center">  <?php echo remove_junk($inhum['data_id_int']); ?></td> -->
          <?php if($vista === 'Si'):?>
            <td class="text-center">  <?php echo read_date($inhum['first_mov']); ?></td>
          <?php endif;?>
            <td class="text-center">
              <span class="label label-warning">En Revision</span>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="ø-view_doc_done?data=<?php echo (int)$inhum['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($user['user_enc'] === '2' or ($user['id'] === '1')): ?>
              <a href="ø-reply_doc_ans2?data=<?php echo (int)$inhum['id'];?>" class="btn btn-success btn-xs"  title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-ok"></span></a>
              <?php endif ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>

</div></div></div>
<?php endif;?>


<?php //Funcion Solicitudes (Solucionadas) ?>
<div class="row"><div class="col-md-12"><!--Div Correcto -->
  <div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-check"></span>
      <span>Documentación Finalizada</span>
      </strong>
        <div class="pull-right">
          <a href="ø-reply_finalized_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-level-up"></span>Ver Todos los Finalizados</a>
        </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <?php //<th class="text-center" style="width: 1%;">Oficio:</th> ?>
            <th class="text-center" style="width: 10%;">Ingresa:</th>
            <th class="text-center" style="width: 10%;">Contestado:</th>

            <!-- <th class="text-center" style="width: 1%;">Tipo:</th> -->
            <th class="text-center" style="width: 20%;">Asunto:</th>
            <th class="text-center" style="width: 20%;">Creado:</th>
            <th class="text-center" style="width: 20%;">Contestado:</th>

            <!-- <th class="text-center" style="width: 10%;">Ingresa:</th> -->
          <?php if($vista === 'Si'):?>
            <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
          <?php endif;?>

            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 20%;">Acciones:</th>
          </tr>
      </thead>
      <tbody>
          <?php foreach ($inhumation_f as $inhum):
            $user_in = find_user_ø(remove_junk($inhum['id_user']));
            $user_atn = find_ans_doc_ø(remove_junk($inhum['id_atn']));
            $nameUser = find_user_ø($user_atn[0]['id_user']);
            $select_type = remove_junk($inhum['select_type']);
            ?>

          <tr>
            <td class="text-center">  <?php echo remove_junk($inhum['id'])?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_ø($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php print_r($user_in[0]['name']); ?></td>
            <td class="text-center">  <?php print_r($nameUser[0]['name']); ?></td>

            <td class="text-center">  <?php echo remove_junk($select_typeList[$select_type]); ?></td>
            <td class="text-center">  <?php echo remove_junk($inhum['fist_mov']); ?></td>
            <td class="text-center">  <?php echo remove_junk($user_atn[0]['last_mov']); ?></td>
            <!-- <td class="text-center">  <?php echo remove_junk($user_atn['last_mov']); ?></td> -->
          <?php if($vista === 'Si'):?>
            <td class="text-center">  <?php echo read_date($inhum['first_mov']); ?></td>
          <?php endif;?>
            <td class="text-center">
              <span class="label label-primary">Finalizado</span>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="ø-finalized_doc?data=<?php echo (int)$inhum['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>
</div></div></div>


<?php include_once('layouts/footer.php'); ?>
