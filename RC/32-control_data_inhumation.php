<script language="JavaScript" type="text/javascript" src=".\libs\css\ajax.js"></script>

<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Solicitudes';
require_once('includes/load.php');
include_once('layouts/header.php');
page_require_level(9);
//Configuracion de Datos Generales
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk(ucfirst($user['id']));
  $urank = remove_junk(ucfirst($user['user_level']));
  $area= remove_junk(ucfirst($user['user_dept']));
  $uarea = remove_junk(ucfirst($user['user_dept']));
  $uaenc2 = remove_junk(ucfirst($user['user_level']));
  $userid = remove_junk(ucfirst($user['id']));

//Configuracion de los Datos del Area de Sistemas

  $inhumation_o = join_32_table_o();
  $inhumation_c = join_32_table_c();

  $count_global_new     = count_inhu_global('1');
  $count_global_edit    = count_inhu_global('6');
  $count_global_solved  = count_inhu_global('4');

  $count_pd_add     = count_per_day_add('32_pro_ord_inu');
  $count_pd_pfol    = count_per_day_pending_fol('32_pro_ord_inu');
  $count_pd_agrefol = count_per_day_aggregate_fol('32_pro_ord_inu');

  $count_md_add     = count_per_month_add('32_pro_ord_inu');
  $count_md_pfol    =  count_per_month_pending_fol('32_pro_ord_inu');
  $count_md_agrefol = count_per_month_aggregate_fol('32_pro_ord_inu');

  $fecha_view = date('d/m/Y');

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
        <a href="32-report_inhu" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-equalizer"></span>Reportes</a>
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
          <label for="data-4" class="control-label">Total ingresados hoy:</label>
          <p class="form-view"><?php echo $count_pd_add['total'];?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Pendientes de folio hoy:</label>
          <p class="form-view"><?php echo $count_pd_pfol['total'];?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Con folio ingresado hoy:</label>
          <p class="form-view"><?php echo $count_pd_agrefol['total'];?></p>
        </td>
      </tr>
    </table>
    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Conteos de Mes de <?php echo date_mouth($fecha);?>.</th>
      </tr>
    </table>
    <table class="table">
      <tr>
          <td class="text-center" style="width: 10%;">
            <label for="data-4" class="control-label">Total ingresados en el Mes:</label>
            <p class="form-view"><?php echo $count_md_add['total'];?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="data-4" class="control-label">Pendientes de Folio en el Mes:</label>
            <p class="form-view"><?php echo $count_md_pfol['total'];?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="data-5" class="control-label">Con folio ingresado en el Mes:</label>
            <p class="form-view"><?php echo $count_md_agrefol['total'];?></p>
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
          <label for="data-4" class="control-label">Nuevas Pendientes sin Folio:</label>
          <p class="form-view"><?php echo $count_global_new['total'];?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Editadas Pendientes sin Folio:</label>
          <p class="form-view"><?php echo $count_global_edit['total'];?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Solucionadas con Folio:</label>
          <p class="form-view"><?php echo $count_global_solved['total'];?></p>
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
  <span>20 Ultimos Ingresados</span>
  </strong>
    <div class="pull-right">
    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    <a href="32-search_application_a" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Busqueda</a>
    <a href="32-add_data_menu" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Orden</a>
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <thead>
      <tr>
      <th class="text-center">#</th>
      <th class="text-center">Turno</th>
      <th class="text-center">Nombre Ingresado:</th>
      <th class="text-center">Nombre Difunto:</th>
      <th class="text-center">Tipo Difunto:</th>
      <th class="text-center">Certificado:</th>
      <th class="text-center">Alerta:</th>
      <th class="text-center">Tipo Lugar:</th>
      <th class="text-center">Usuario que Ingresa:</th>
      <th class="text-center">Fecha de Ingreso:</th>
      <th class="text-center" style="width: 15%;">Acciones:</th>
      </tr>
      </thead>
      <tbody>
          <?php foreach ($inhumation_o as $inhum):?>
          <tr>
          <td class="text-center"> <?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_section']); ?>-<?php echo remove_junk($inhum['pro_turn']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['namereg']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['namedif']); ?></td>
          <td class="text-center"> 
            <?php 
            if (remove_junk($inhum['pro_death']) === '0')
            echo'<span class="label label-danger">(N/A)</span>';
            if (remove_junk($inhum['pro_death']) === '1')
            echo'<span class="label label-danger">Muerte Fetal</span>';
            if (remove_junk($inhum['pro_death']) === '2')
            echo'<span class="label label-info">Fallecimiento</span>';
            if (remove_junk($inhum['pro_death']) === '3')
            echo'<span class="label label-info">Miembro Corporal</span>';
            if (remove_junk($inhum['pro_death']) === '5')
            echo'<span class="label label-info">Fallecimiento Nacional</span>';
            if (remove_junk($inhum['pro_death']) === '6')
            echo'<span class="label label-info">Fallecimiento Internacional</span>';
            ?>
          </td>
          <td class="text-center"> <?php echo remove_junk($inhum['pro_cert']); ?></td>
          <td class="text-center">
            <?php 
            if (dateofftime($inhum['first_mov']) === $fecha)
            echo '<span class="label label-success">OK</span>';
            elseif (dateofftime($inhum['first_mov']) === $fecha_1)
            echo '<span class="label label-success">OK</span>';
            elseif (dateofftime($inhum['first_mov']) === $fecha_2)
            echo '<span class="label label-success">OK</span>';
            elseif (dateofftime($inhum['first_mov']) === '')
            echo '<span class="label label-danger">*ERROR*</span>';
            elseif (dateofftime($inhum['first_mov']) <= $mascincodias)
            echo'<span class="label label-danger">7 Dias</span>';
            elseif (dateofftime($inhum['first_mov']) <= $masdosdias)
            echo'<span class="label label-ref">3 Dias</span>';
            elseif (dateofftime($inhum['first_mov']) <> 'Otro')
            echo '<span class="label label-danger">**ERROR**</span>';
            ?>
          </td>

          <td class="text-center"> 
            <?php if (remove_junk($inhum['pro_tip_mortuary']) === '1')
            echo'<span class="label label-info">Panteón</span>';
            if (remove_junk($inhum['pro_tip_mortuary']) === '2')
            echo'<span class="label label-danger">Crematorio</span>';?>
          </td>
          <td class="text-center"><?php echo remove_junk($inhum['usadd']); ?></td>
          <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
          <td class="text-center" <?php //Funcion de Botones?>>
          <?php if(remove_junk($inhum['us_add']) === $usfix): //persona que agrega?>
            <a href="32-print_menu?data=<?php echo spec_cha_e((int)$inhum['id']);?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-print"></span>
            </a>

              <a href="32-edit_data_def?data=<?php echo spec_cha_e((int)$inhum['id']);?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-pencil"></span>
              </a>
            <?php endif;?>

            <a href="32-view_data_def?data=<?php echo spec_cha_e((int)$inhum['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
            </a>


            <a href="32-rev_data_def?data=<?php echo spec_cha_e((int)$inhum['id']);?>" class="btn btn-accept btn-xs"title="Agregar Folio" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-th"></span>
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
      <span>10 Ultimas ordenes con folio agregado</span>
      </strong>
      <div class="pull-right">
          <td style="width: 5%;">
          <a href="32-search_application_a" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Busqueda</a>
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
      <th class="text-center">Usuario que Atendio:</th>
      <th class="text-center">Fecha de Atendido:</th>
      <th class="text-center" style="width: 10%;">Acciones:</th>
      </tr>
      </thead>
      <tbody>
          <?php foreach ($inhumation_c as $inhum):?>
          <tr>
          <td class="text-center"> <?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['namedif']); ?></td>
          <td class="text-center"> <?php echo remove_junk($inhum['pro_cert']); ?></td>
          <td class="text-center"> <?php echo remove_junk($inhum['pro_folio']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['usadd']); ?></td>
          <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['usatend']); ?></td>
          <td class="text-center"> <?php echo read_date($inhum['last_mov']); ?></td>
          <td class="text-center" <?php //Funcion de Botones?>>
          <?php if(remove_junk($inhum['us_attend']) === $usfix): //persona que agrega?>
            <?php if((read_date_24h($inhum['last_mov'])) > $fecha_mod):?>
              <a href="32-rev_data_def_edit?data=<?php echo spec_cha_e((int)$inhum['id']);?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-pencil"></span>
              </a>
            <?php endif;?>
          <?php endif;?>
            <a href="32-view_data_def?data=<?php echo spec_cha_e((int)$inhum['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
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


<?php include_once('layouts/footer.php'); ?>
