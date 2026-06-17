<script language="JavaScript" type="text/javascript" src=".\libs\css\ajax.js"></script>

<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Solicitudes';
require_once('includes/load.php');
include_once('layouts/header.php');
$instance     = $_GET['instance'];

page_require_level(9);
//Configuracion de Datos Generales
  $user = current_user();
//Configuracion de los Datos del Area de Sistemas

  $fecha_view = date('d/m/Y');
  $fecha = date('Y-m-d');
  $month = date('Y-m');
  $only_month = date('m');
  $year = date('Y');


  if($instance === '1'){
    $count_dia    = date_total_admin_day($fecha);
    $inhumation_o = get_unic_formats_day($fecha);
    $inhumation_c = lookup_cierre_admin_day($fecha);
    $fecha1 = $fecha;
    $fecha2 = $fecha;
    $total_folios = $count_dia[0]['total'] - $count_dia[0]['marginal'];
  }
  if($instance === '2'){
    $count_mes    = date_total_admin_month($month);
    $inhumation_o = get_unic_formats_month($month);
    $inhumation_c = lookup_cierre_admin_month($month);
    $fecha1 = $month.'-01';
    $day_end = '31';
    if($only_month === '01' || $only_month === '03' || $only_month === '05' || $only_month === '06' || $only_month === '07' || $only_month === '08' || $only_month === '10' || $only_month === '12'){
      $day_end = '31';
    }elseif($only_month === '04' || $only_month === '06' || $only_month === '09' || $only_month === '11'){
      $day_end = '30';
    }
    elseif($only_month === '02'){
      $day_end = '28';
    }
    $fecha2 = $month.'-'.$day_end;
    $total_folios = $count_mes[0]['total'] - $count_mes[0]['marginal'];
  }  
  if($instance === '3'){
    $count_tot    = date_total_admin();
    $inhumation_o = get_unic_formats();
    $inhumation_c = lookup_cierre_admin();
    $fecha1 = $year.'-01-01';
    $fecha2 = $year.'-12-31';
    $total_folios = $count_tot[0]['total'] - $count_tot[0]['marginal'];
  }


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

<?php // Conteos ?>
<div class="row">
<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix ">
      <strong>
      <span class="glyphicon-panel glyphicon-dashboard"></span>
      <span>Conteos</span>
      </strong> 

    <div class="pull-right">
      <a href="10-control_data_admin_area?instance=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-stop"></span>Dia</a>
      <a href="10-control_data_admin_area?instance=2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-th-large"></span>Mes</a>
      <a href="10-control_data_admin_area?instance=3" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon glyphicon-th"></span>Todo</a>

    </div>
    </div>
    <div class="panel-body">

    <?php if($instance === '1'): ?>
    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Conteos por el dia de hoy.</th>
      </tr>
    </table>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Unicos Usados</label>
          <p class="form-view"><?php print_r($count_dia[0]['unico'])?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Homologados Usados</label>
          <p class="form-view"><?php print_r($count_dia[0]['homologado']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Total de Folios</label>
          <p class="form-view"><?php echo $total_folios;?></p>
        </td>
      </tr>
      </table>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 2%;"> </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Unicos Cancelados</label>
          <p class="form-view"><?php echo $count_dia[0]['unico_cancel'];?></p>
        </td>
          <td class="text-center" style="width: 2%;"> </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Homologados Cancelados</label>
          <p class="form-view"><?php echo $count_dia[0]['homologado_cancel'];?></p>
        </td>
          <td class="text-center" style="width: 2%;"> </td>
        </tr>
        </table>


    <?php elseif($instance === '2'): ?>
    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Conteos de Mes de <?php echo date_mouth($fecha);?>.</th>
      </tr>
    </table>
    </table>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Unicos Usados</label>
          <p class="form-view"><?php print_r($count_mes[0]['unico'])?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Homologados Usados</label>
          <p class="form-view"><?php print_r($count_mes[0]['homologado']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Total de Folios</label>
          <p class="form-view"><?php echo $total_folios;?></p>
        </td>
      </tr>
      </table>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 2%;"> </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Unicos Cancelados</label>
          <p class="form-view"><?php echo $count_mes[0]['unico_cancel'];?></p>
        </td>
          <td class="text-center" style="width: 2%;"> </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Homologados Cancelados</label>
          <p class="form-view"><?php echo $count_mes[0]['homologado_cancel'];?></p>
        </td>
          <td class="text-center" style="width: 2%;"> </td>
        </tr>
        </table>

    <?php elseif($instance === '3'): ?>
    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Conteos Global.</th>
      </tr>
    </table>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Unicos Usados</label>
          <p class="form-view"><?php echo $count_tot[0]['unico'];?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Homologados Usados</label>
          <p class="form-view"><?php echo $count_tot[0]['homologado'];?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Total de Folios</label>
          <p class="form-view"><?php echo $total_folios;?></p>
        </td>
      </tr>
      </table>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 2%;"> </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Unicos Cancelados</label>
          <p class="form-view"><?php echo $count_tot[0]['unico_cancel'];?></p>
        </td>
          <td class="text-center" style="width: 2%;"> </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Homologados Cancelados</label>
          <p class="form-view"><?php echo $count_tot[0]['homologado_cancel'];?></p>
        </td>
          <td class="text-center" style="width: 2%;"> </td>
        </tr>
        </table>

    <?php endif;?>



    </div>
  </div>
</div>
</div>

<?php //Ventana Solicitudes Normales ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingop clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-th-list"></span>
  <span>Top 20 de Formatos usados</span>
  </strong>
    <div class="pull-right">
    <a href="10-finalized_doc_admin2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver todo</a>
    <a href="10-doc_ver_admin?select_type=0&data30=0&data19=0&start_date=0&end_date=0" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-equalizer"></span>Reportes</a>

    <!-- <a href="32-search_application_a" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Busqueda</a> -->
    <!-- <a href="32-add_data_menu" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Orden</a> -->
    </div>
    </div>
    <div class="panel-body">
      <div class="row" style="margin-bottom:10px;">
        <div class="col-md-4">
          <input type="text" id="filtro-oficalia" class="form-control" placeholder="Buscar oficialía...">
        </div>
      </div>
      <table class="table table-bordered table-striped" id="tabla-formatos">
      <thead>
      <tr>
      <th class="text-center">#</th>
      <th class="text-center">Lugar</th>
      <th class="text-center">Folios Usados (Unicos):</th>
      <th class="text-center">Folios Cancelados (Unicos):</th>

      <th class="text-center">Folios Usados (Homologados):</th>
      <th class="text-center">Folios Cancelados (Homologados):</th>

      <th class="text-center">Folios Usados (total):</th>
      <th class="text-center">Folios restantes:</th>
      <th class="text-center">Prediciones</th>


      </tr>
      </thead>
      <tbody>
          <?php foreach ($inhumation_o as $inhum):?>
          <tr>
          <td class="text-center"> <?php echo count_id();?></td>
          <td class="text-center">
          <a href="10-doc_ver_admin?select_type=0&data30=<?php echo remove_junk($inhum['pla_mun_id']); ?>&data19=<?php echo remove_junk($inhum['lugar']); ?>&start_date=<?php echo $fecha1 ?>&end_date=<?php echo $fecha2 ?>"  title="Desglose" data-toggle="tooltip" style="color: black;">
            <?php echo remove_junk($inhum['place']); 
            $total_folios = $inhum['total_registrados'] - $inhum['marginal']?>
          </a>
          </td>
          <td class="text-center"><?php echo remove_junk($inhum['unico']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['unico_cancel']); ?></td>

          <td class="text-center"><?php echo remove_junk($inhum['homologado']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['homologado_cancel']); ?></td>

          <td class="text-center"><?php echo $total_folios ?></td>
          <td class="text-center"> <?php echo remove_junk($inhum['total_restantes']); ?></td>

          <td class="text-center" <?php //Funcion de Botones?>>
          <a href="10-control_data_prediction?place=<?php echo remove_junk($inhum['lugar']); ?>"  title="Prediciones de Reportes" data-toggle="tooltip">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
              <path fill="currentColor" d="M4 19v1h18v2H2V2h2v15c3 0 6-2 8.1-5.6c3-5 6.3-7.4 9.9-7.4v2c-2.8 0-5.5 2.1-8.1 6.5C11.3 16.6 7.7 19 4 19"/>
            </svg>
          </a>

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
      <span class="glyphicon-panel glyphicon-th-list"></span>
      <span>10 Ultimos Cierres</span>
      </strong>
      <div class="pull-right">
          <td style="width: 5%;">
          <a href="10-finalized_doc_admin" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver todo</a>
          </td>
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
          <?php foreach ($inhumation_c as $alm):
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
                  <a href="10-view_doc_end?id=<?php echo (int)$alm['id'];?>&instance=2"  title="Ticket" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-file"></span></a>
                  <a href="10-doc_ver_admin_range?select_type=<?php echo (int)$alm['select_type'];?>&data19=<?php echo (int)$alm['place_id'];?>&start_date=<?php print_r($alm['fecha_inicio'])?>&end_date=<?php print_r($alm['fecha_final'])?>"  title="Buscar Info" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>  

                </td>
              </tr>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>
</div>
</div></div>


<script>
document.getElementById('filtro-oficalia').addEventListener('input', function() {
  var texto = this.value.toLowerCase();
  document.querySelectorAll('#tabla-formatos tbody tr').forEach(function(fila) {
    var lugar = fila.cells[1] ? fila.cells[1].textContent.toLowerCase() : '';
    fila.style.display = lugar.includes(texto) ? '' : 'none';
  });
});
</script>

<?php include_once('layouts/footer.php'); ?>
