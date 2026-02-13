<?php
  $page_title = 'Control Formatos (Oficialia)';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user = current_user();
  $place = remove_junk(ucfirst($user['pla_us']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk(ucfirst($user['id']));
  $config = find_by_id('user_conf',$usfix);
  $month = Date('20y-m');
  $select_type      = '2';


  $cerredemes = lookup_cierre($user['pla_us']);
  $ult_cierre = lookuplast_format_end($user['pla_us']);
  // //delete this one
  // // $homo_info = search_keyFormat_end($user['pla_us']);
  $folio_total = total_keyFormat_end($user['pla_us']);
  $homo_mes = date_total_end($user['pla_us'], $month);

  $unic_total = total_keyFormat($user['pla_us'], 1);
  $homo_total = total_keyFormat($user['pla_us'], 2);


  $fecha = date('Y-m-d');
  $fecha_mod = date('d/m/Y g:i:s a',strtotime($now.'-0 day,-0 month,-0 Year,-5 hours'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));

  $initialQuery = " SELECT a.id, f.fo_uni, a.fo_homo 
                  From formato_almacen a 
                  LEFT JOIN formato_almacen f ON f.fo_uni = a.fo_homo 
                  where f.fo_uni = a.fo_homo and a.lugar = {$place}";

  $results = $db->query($initialQuery);

  foreach ($results as $res) {
  $selector = $res['id'];

  $sql  = "UPDATE formato_almacen";
  $sql .=" SET registro = 3, precio = 113";  
  $sql .=" WHERE id = {$selector};";
  $db->query($sql);
  }

?>
<?php include_once('layouts/header.php'); ?>
  
<div class="row">
  <div>
  <?php echo display_msg($msg); ?>
  </div>
</div>


<?PHP//div Modal Nota?>
  <div class="modal fade" id="Modalnote" tabindex="-1" role="dialog" aria-labelledby="ModalnoteLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h3 class="modal-title" id="ModalnoteLabel">Anotacion 10-assign_forms</h3>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>1-Ajustes de declaraciones por parte de oficialias.</p>
          <p>2-Pendiente conexion completa con Usuarios.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
<?PHP//div Modal Nota?>

    <div class="panel-body">


<div class="row">
<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-dashboard"></span>
      <span>Informacion sobre los Folios</span>
      </strong>
      <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <!-- <a href="32-report_inhu" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-equalizer"></span>Reportes</a> -->
    </div>
    </div>
    <div class="panel-body">

    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;"><h3> Infomacion sobre Folios </h3></th>
      </tr>


    </table>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Ultimo corte</label>
          <p class="form-view"><?php print_r($ult_cierre[0]['last_move'])?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios restantes</label>
          <p class="form-view"><?php print_r($folio_total[0]['total']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Ingresos del Mes</label>
          <p class="form-view"><?php echo $homo_mes[0]['total'];?></p>
        </td>
      </tr>
      </table>

          <table class="table">
      <tr>
        <td class="text-center" style="width: 3%;"></td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios de Formato Unico</label>
          <p class="form-view"><?php print_r($unic_total[0]['total'])?></p>
        </td>
        <td class="text-center" style="width: 3%;"></td>

        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios de Formato Homologado</label>
          <p class="form-view"><?php echo $homo_total[0]['total'];?></p>
        </td>
        <td class="text-center" style="width: 3%;"></td>

      </tr>
      </table>

    </div>
  </div>
</div>
</div>

    <?php // Entrega para Formatos en Abiertas Usuario ?>

<?php // Entrega para Formatos en En Proceso Usuario ?>
<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-headingwarn clearfix">
  <strong>
    <span class="glyphicon-panel glyphicon-file"></span>Ultimos Cortes Hechos 
  </strong>
  <div class="pull-right">
  <a href="10-finalized_doc" class="btn btn-primary" name="10-finalized_doc"><span class="glyphicon glyphicon-list-alt"></span> Ver todo </a>

  <a href="10-cut_month" class="btn btn-primary" name="10-add_registry "><span class="glyphicon glyphicon-plus-sign"></span> Agregar </a>
  </div>
</div>

        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Fecha de Registro:</th>
                <th class="text-center" style="width: 10%;">Tipo de Formato:</th>
                <th class="text-center" style="width: 10%;">Lugar:</th>
                <th class="text-center" style="width: 3%;">Fecha de Inicio:</th>
                <th class="text-center" style="width: 3%;">Fecha de Final:</th>
                <th class="text-center" style="width: 2%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($cerredemes as $alm):
                if($alm['select_type'] === '1'){
                  $con = 'FORMATO ÚNICO';
                }elseif($alm['select_type'] === '2'){
                  $con = 'FORMATO HOMOLOGADO';
                }
                ?>

              <tr>
                <td class="text-center"> <?php echo remove_junk($alm['id'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['last_move']); ?></td>
                <td class="text-center"> <?php echo $con; ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['place'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['fecha_inicio'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['fecha_final']); ?></td>
                <td class="text-center" <?php //Funcion de Botones?>>
                  <a href="10-view_doc_end?id=<?php echo (int)$alm['id'];?>&instance=1"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon glyphicon-file"></span></a>
                  <a href="10-view_doc_end?id=<?php echo (int)$alm['id'];?>&instance=2"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon glyphicon-file"></span></a>
                  <a href="10-doc_ver?start_date=<?php  print_r($alm['fecha_inicio']); ?>&end_date=<?php  print_r($alm['fecha_final']); ?>&select_type=<?php  print_r($alm['select_type']); ?>"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon glyphicon-search"></span></a>

                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>

        </div>


</div>
</div>
</div>  
  
<?php include_once('layouts/footer.php'); ?>
