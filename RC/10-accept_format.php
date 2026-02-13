<?php 
$page_title = 'Control de Oficios';
require_once('includes/load.php');
include_once('layouts/header.php');
//Configuracion de Datos Generales
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $place = remove_junk(ucfirst($user['pla_us']));
  $select_type     = $_GET['select_type'];




  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $tableinfo  = get_keyFormat($place, $select_type, 0);
  $firstkey   = get_lowestkey($place, $select_type);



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


<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
  <strong>
    <span class="glyphicon-panel glyphicon-th-list"></span>
    <span>Documentación ingresada <?php print_r()?></span>
  </strong>
    <div class="pull-right">
    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    <a href="10-control_reception_neo?select_type=<?php echo $select_type ?>" class="btn btn-danger"><span class='glyphicon glyphicon-circle-arrow-left'></span>Regresar</a>

    <!-- <a href="ø-search_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Documentos</a> -->
      <!-- <a href="ø-add_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a> -->
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 10%;">Id de entrega:</th>
            <th class="text-center" style="width: 20%;">Restantes:</th>
            <th class="text-center" style="width: 20%;">Fecha de Ingreso :</th>

            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 10%;">Acciones:</th>
            <th class="text-center" style="width: 5%;">Numero de inicio:</th>
            <th class="text-center" style="width: 5%;">Numero Final:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($tableinfo as $inhum):?>
          <tr>
            <td class="text-center">  <?php echo remove_junk($inhum['id'])?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_ø($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php print_r($inhum['restantes']); ?></td>
            <td class="text-center">  <?php echo remove_junk($inhum['restantes']); ?></td>

            <td class="text-center">  <?php echo remove_junk($inhum['last_move']); ?></td>
            <!-- <td class="text-center">  <?php echo remove_junk($inhum['data_id_int']); ?></td> -->
          <?php if($vista === 'Si'):?>
            <td class="text-center">  <?php echo read_date($inhum['first_mov']); ?></td>
          <?php endif;?>
            <td class="text-center">
              <span class="label label-warning">Recien Creado</span>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <?php if($firstkey[0]['id'] === $inhum['id']):?>
              <a href="10-helper_accpet?id=<?php echo (int)$inhum['id']; ?>" class="btn btn-warning btn-xs" title="Aceptar Folios" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-plus"></span></a>
              <?php endif?>
            </td>
            <td class="text-center">  <?php echo remove_junk($inhum['ra1_entr']); ?></td>
            <td class="text-center">  <?php echo remove_junk($inhum['ra2_entr']); ?></td>

          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
</div></div></div>



<?php include_once('layouts/footer.php'); ?>
