<script language="JavaScript" type="text/javascript" src=".\libs\css\ajax.js"></script>

<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Solicitudes';
require_once('includes/load.php');
include_once('layouts/header.php');
page_require_level(9);
//Configuracion de Datos Generales
  $user = current_user();
//Configuracion de los Datos del Area de Sistemas

  $inhumation_o = get_unic_formats();
  $inhumation_c = lookup_cierre_admin();


  $fecha_view = date('d/m/Y');


  $fecha = date('Y-m-d');
  $month = date('Y-m');

  $count_dia = date_total_admin_day($fecha);
  $count_mes = date_total_admin_month($month);
  $count_tot = date_total_admin();

  $count_dia_unic = date_total_admin_day_select($fecha, 1);
  $count_mes_unic = date_total_admin_month_select($month, 1);
  $count_tot_unic = date_total_admin_select(1);

  $count_dia_homo = date_total_admin_day_select($fecha, 2);
  $count_mes_homo = date_total_admin_month_select($month, 2);
  $count_tot_homo = date_total_admin_select(2);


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
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-dashboard"></span>
      <span>Conteos</span>
      </strong>
      <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <a href="10-doc_ver_admin" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-equalizer"></span>Reportes</a>
    </div>
    </div>
    <div class="panel-body">


    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Conteos por el dia de hoy.</th>
      </tr>
    </table>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Unicos Usados</label>
          <p class="form-view"><?php print_r($count_dia_unic[0]['total'])?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Homologados Usados</label>
          <p class="form-view"><?php print_r($count_dia_homo[0]['total']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Total de Folios</label>
          <p class="form-view"><?php echo $count_dia[0]['total'];?></p>
        </td>
      </tr>
      </table>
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
          <p class="form-view"><?php print_r($count_mes_unic[0]['total'])?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Homologados Usados</label>
          <p class="form-view"><?php print_r($count_tot_homo[0]['total']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Total de Folios</label>
          <p class="form-view"><?php echo $count_mes[0]['total'];?></p>
        </td>
      </tr>
      </table>
    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Conteos Global.</th>
      </tr>
    </table>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Unicos Usados</label>
          <p class="form-view"><?php print_r($count_tot_unic[0]['total'])?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios Homologados Usados</label>
          <p class="form-view"><?php print_r($count_tot_homo[0]['total']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Total de Folios</label>
          <p class="form-view"><?php echo $count_tot[0]['total'];?></p>
        </td>
      </tr>
      </table>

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
    <!-- <a href="32-search_application_a" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Busqueda</a> -->
    <!-- <a href="32-add_data_menu" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Orden</a> -->
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <thead>
      <tr>
      <th class="text-center">#</th>
      <th class="text-center">Lugar</th>
      <th class="text-center">Folios Usados (Unicos):</th>
      <th class="text-center">Folios Usados (Homologados):</th>
      <th class="text-center">Folios Usados (total):</th>
      <th class="text-center">Folios restantes:</th>
      <th class="text-center">Folios restantes:</th>


      </tr>
      </thead>
      <tbody>
          <?php foreach ($inhumation_o as $inhum):?>
          <tr>
          <td class="text-center"> <?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['place']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['unico']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['homologado']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['total_registrados']); ?></td>
          <td class="text-center"> <?php echo remove_junk($inhum['total_restantes']); ?></td>
          <td class="text-center" <?php //Funcion de Botones?>>
            <a href="10-view_doc_end?id=<?php echo (int)$alm['id'];?>&instance=1"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon glyphicon-file"></span></a>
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
      <th class="text-center">#</th>
      <th class="text-center">Nombre Difunto:</th>
      <th class="text-center">Certificado:</th>
      <th class="text-center">Folio de Formato Inhumacion:</th>
      <th class="text-center">Usuario que Ingresa:</th>
      <th class="text-center">Fecha de Ingreso:</th>
      <th class="text-center" style="width: 10%;">Acciones:</th>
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
                  <a href="10-view_doc_end?id=<?php echo (int)$alm['id'];?>&instance=1"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon glyphicon-file"></span></a>
                  <a href="10-view_doc_end?id=<?php echo (int)$alm['id'];?>&instance=2"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon glyphicon-file"></span></a>
                  <a href="10-doc_ver_admin?select_type=<?php echo (int)$alm['select_type'];?>&data19=<?php echo (int)$alm['place_id'];?>&start_date=<?php print_r($alm['fecha_inicio'])?>&end_date=<?php print_r($alm['fecha_final'])?>"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon glyphicon-search"></span></a>  

                </td>
              </tr>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>
</div>
</div></div>


<?php include_once('layouts/footer.php'); ?>
