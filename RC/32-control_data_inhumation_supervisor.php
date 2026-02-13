<script language="JavaScript" type="text/javascript" src=".\libs\css\ajax.js"></script>
<script src="../RC/libs/js/chart.js"></script>

<?php //Configuracion y Datos
  //Configuracion de la Pagina Inicio
    $page_title = 'Solicitudes';
    require_once('includes/load.php');
    include_once('layouts/header.php');
    page_require_level(9);
  //Configuracion de la Pagina Fin

  //Configuracion de Datos Generales Inicio
    $user = current_user();
    $uaenc = remove_junk(ucfirst($user['user_enc']));
    $usfix = remove_junk(ucfirst($user['id']));
    $urank = remove_junk(ucfirst($user['user_level']));
    $area= remove_junk(ucfirst($user['user_dept']));
    $uarea = remove_junk(ucfirst($user['user_dept']));
    $uaenc2 = remove_junk(ucfirst($user['user_level']));
    $userid = remove_junk(ucfirst($user['id']));
  //Configuracion de Datos Generales Fin

  //Configuracion de los Datos del Area de Sistemas Inicio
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
  //Configuracion de los Datos del Area de Sistemas Fin

  // Graficas 3 y 4 Inicio
    $YEAR_MONTH = date('Y-m-d');
    $YEAR = date('Y');
    $YEAR_ant = date('Y');
    $YEAR_ant = ($YEAR_ant-1);
    $Enero_ant        = grafic_def_1(''.$YEAR_ant.'-01-01 00:00:00');
    $Febrero_ant      = grafic_def_1(''.$YEAR_ant.'-02-01 00:00:00');
    $Marzo_ant        = grafic_def_1(''.$YEAR_ant.'-03-01 00:00:00');
    $Abril_ant        = grafic_def_1(''.$YEAR_ant.'-04-01 00:00:00');
    $Mayo_ant         = grafic_def_1(''.$YEAR_ant.'-05-01 00:00:00');
    $Junio_ant        = grafic_def_1(''.$YEAR_ant.'-06-01 00:00:00');
    $Julio_ant        = grafic_def_1(''.$YEAR_ant.'-07-01 00:00:00');
    $Agosto_ant       = grafic_def_1(''.$YEAR_ant.'-08-01 00:00:00');
    $Septiembre_ant   = grafic_def_1(''.$YEAR_ant.'-09-01 00:00:00');
    $Octubre_ant      = grafic_def_1(''.$YEAR_ant.'-10-01 00:00:00');
    $Noviembre_ant    = grafic_def_1(''.$YEAR_ant.'-11-01 00:00:00');
    $Diciembre_ant    = grafic_def_1(''.$YEAR_ant.'-12-01 00:00:00');

    $Enero        = grafic_def_1(''.$YEAR.'-01-01 00:00:00');
    $Febrero      = grafic_def_1(''.$YEAR.'-02-01 00:00:00');
    $Marzo        = grafic_def_1(''.$YEAR.'-03-01 00:00:00');
    $Abril        = grafic_def_1(''.$YEAR.'-04-01 00:00:00');
    $Mayo         = grafic_def_1(''.$YEAR.'-05-01 00:00:00');
    $Junio        = grafic_def_1(''.$YEAR.'-06-01 00:00:00');
    $Julio        = grafic_def_1(''.$YEAR.'-07-01 00:00:00');
    $Agosto       = grafic_def_1(''.$YEAR.'-08-01 00:00:00');
    $Septiembre   = grafic_def_1(''.$YEAR.'-09-01 00:00:00');
    $Octubre      = grafic_def_1(''.$YEAR.'-10-01 00:00:00');
    $Noviembre    = grafic_def_1(''.$YEAR.'-11-01 00:00:00');
    $Diciembre    = grafic_def_1(''.$YEAR.'-12-01 00:00:00'); 
    
    $MONTH     = date('m');
    $MONTH_ant =($MONTH-1);
    $MONTH_ant_v =(''.$YEAR.'-'.$MONTH_ant.'');
    $Semana_1       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-01 00:00:00',''.$YEAR.'-'.$MONTH.'-10 00:00:00');
    $Semana_2       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-11 00:00:00',''.$YEAR.'-'.$MONTH.'-20 00:00:00');
    $Semana_3       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-21 00:00:00',''.$YEAR.'-'.$MONTH.'-31 00:00:00');


    $Dia_1        = grafic_def_2(''.$YEAR.'-'.$MONTH.'-01 00:00:00',''.$YEAR.'-'.$MONTH.'-01 00:00:00');
    $Dia_2        = grafic_def_2(''.$YEAR.'-'.$MONTH.'-02 00:00:00',''.$YEAR.'-'.$MONTH.'-02 00:00:00');
    $Dia_3        = grafic_def_2(''.$YEAR.'-'.$MONTH.'-03 00:00:00',''.$YEAR.'-'.$MONTH.'-03 00:00:00');
    $Dia_4        = grafic_def_2(''.$YEAR.'-'.$MONTH.'-04 00:00:00',''.$YEAR.'-'.$MONTH.'-04 00:00:00');
    $Dia_5        = grafic_def_2(''.$YEAR.'-'.$MONTH.'-05 00:00:00',''.$YEAR.'-'.$MONTH.'-05 00:00:00');
    $Dia_6        = grafic_def_2(''.$YEAR.'-'.$MONTH.'-06 00:00:00',''.$YEAR.'-'.$MONTH.'-06 00:00:00');
    $Dia_7        = grafic_def_2(''.$YEAR.'-'.$MONTH.'-07 00:00:00',''.$YEAR.'-'.$MONTH.'-07 00:00:00');
    $Dia_8        = grafic_def_2(''.$YEAR.'-'.$MONTH.'-08 00:00:00',''.$YEAR.'-'.$MONTH.'-08 00:00:00');
    $Dia_9        = grafic_def_2(''.$YEAR.'-'.$MONTH.'-09 00:00:00',''.$YEAR.'-'.$MONTH.'-09 00:00:00');
    $Dia_10       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-10 00:00:00',''.$YEAR.'-'.$MONTH.'-10 00:00:00');
    $Dia_11       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-11 00:00:00',''.$YEAR.'-'.$MONTH.'-11 00:00:00');
    $Dia_12       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-12 00:00:00',''.$YEAR.'-'.$MONTH.'-12 00:00:00');
    $Dia_13       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-13 00:00:00',''.$YEAR.'-'.$MONTH.'-13 00:00:00');
    $Dia_14       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-14 00:00:00',''.$YEAR.'-'.$MONTH.'-14 00:00:00');
    $Dia_15       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-15 00:00:00',''.$YEAR.'-'.$MONTH.'-15 00:00:00');
    $Dia_16       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-16 00:00:00',''.$YEAR.'-'.$MONTH.'-16 00:00:00');
    $Dia_17       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-17 00:00:00',''.$YEAR.'-'.$MONTH.'-17 00:00:00');
    $Dia_18       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-18 00:00:00',''.$YEAR.'-'.$MONTH.'-18 00:00:00');
    $Dia_19       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-19 00:00:00',''.$YEAR.'-'.$MONTH.'-19 00:00:00');
    $Dia_20       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-20 00:00:00',''.$YEAR.'-'.$MONTH.'-20 00:00:00');
    $Dia_21       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-21 00:00:00',''.$YEAR.'-'.$MONTH.'-21 00:00:00');
    $Dia_22       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-22 00:00:00',''.$YEAR.'-'.$MONTH.'-22 00:00:00');
    $Dia_23       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-23 00:00:00',''.$YEAR.'-'.$MONTH.'-23 00:00:00');
    $Dia_24       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-24 00:00:00',''.$YEAR.'-'.$MONTH.'-24 00:00:00');
    $Dia_25       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-25 00:00:00',''.$YEAR.'-'.$MONTH.'-25 00:00:00');
    $Dia_26       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-26 00:00:00',''.$YEAR.'-'.$MONTH.'-26 00:00:00');
    $Dia_27       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-27 00:00:00',''.$YEAR.'-'.$MONTH.'-27 00:00:00');
    $Dia_28       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-28 00:00:00',''.$YEAR.'-'.$MONTH.'-28 00:00:00');
    $Dia_29       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-29 00:00:00',''.$YEAR.'-'.$MONTH.'-29 00:00:00');
    $Dia_30       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-30 00:00:00',''.$YEAR.'-'.$MONTH.'-30 00:00:00');
    $Dia_31       = grafic_def_2(''.$YEAR.'-'.$MONTH.'-31 00:00:00',''.$YEAR.'-'.$MONTH.'-31 00:00:00');


    $Dia_ant_1        = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-01 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-01 00:00:00');
    $Dia_ant_2        = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-02 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-02 00:00:00');
    $Dia_ant_3        = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-03 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-03 00:00:00');
    $Dia_ant_4        = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-04 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-04 00:00:00');
    $Dia_ant_5        = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-05 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-05 00:00:00');
    $Dia_ant_6        = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-06 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-06 00:00:00');
    $Dia_ant_7        = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-07 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-07 00:00:00');
    $Dia_ant_8        = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-08 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-08 00:00:00');
    $Dia_ant_9        = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-09 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-09 00:00:00');
    $Dia_ant_10       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-10 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-10 00:00:00');
    $Dia_ant_11       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-11 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-11 00:00:00');
    $Dia_ant_12       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-12 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-12 00:00:00');
    $Dia_ant_13       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-13 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-13 00:00:00');
    $Dia_ant_14       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-14 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-14 00:00:00');
    $Dia_ant_15       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-15 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-15 00:00:00');
    $Dia_ant_16       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-16 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-16 00:00:00');
    $Dia_ant_17       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-17 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-17 00:00:00');
    $Dia_ant_18       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-18 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-18 00:00:00');
    $Dia_ant_19       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-19 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-19 00:00:00');
    $Dia_ant_20       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-20 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-20 00:00:00');
    $Dia_ant_21       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-21 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-21 00:00:00');
    $Dia_ant_22       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-22 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-22 00:00:00');
    $Dia_ant_23       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-23 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-23 00:00:00');
    $Dia_ant_24       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-24 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-24 00:00:00');
    $Dia_ant_25       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-25 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-25 00:00:00');
    $Dia_ant_26       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-26 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-26 00:00:00');
    $Dia_ant_27       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-27 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-27 00:00:00');
    $Dia_ant_28       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-28 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-28 00:00:00');
    $Dia_ant_29       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-29 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-29 00:00:00');
    $Dia_ant_30       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-30 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-30 00:00:00');
    $Dia_ant_31       = grafic_def_2(''.$YEAR.'-'.$MONTH_ant.'-31 00:00:00',''.$YEAR.'-'.$MONTH_ant.'-31 00:00:00');
    
  // Graficas 3 y 4 Fin
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<div class="row"><div  class="col-md-12"><div class="panel panel-default">
  <div class="panel-headingop clearfix">
    <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Control Inhumacion</span></strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      <a href="32_search_order" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Orden</a>
    </div>
  </div>   
  <div class="panel-body"><div class="col-md-12">
    <hr>
      <form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
        <select name="RC" onchange="submit()" class="form-control">
          <option>Seleccione</option>
          <?php $Continentqry   =   $db->query
          ('SELECT DISTINCT a.pro_solu, b.name_tipo
          FROM 32_pro_ord_inu a
          LEFT JOIN status_sol b ON b.id = a.pro_solu
          ORDER BY a.pro_solu ASC');
          while($crow = $Continentqry->fetch_assoc()) 
          {
          echo "<option";
          if(isset($_REQUEST['RC']) and $_REQUEST['RC']==$crow['name_tipo']) echo ' selected="selected"';
          echo ">{$crow['name_tipo']}</option>\n";
          }?>
        </select>
      </form>
    </hr>
      <?php
        if(isset($_REQUEST['RC'])) {$condition		=	"";
          if(isset($_GET['RC']) and $_GET['RC']!="")
          {$condition		.=	"b.name_tipo='".$_GET['RC']."'";}
            //Main query
            $pages = new Paginator;
            $pages->default_ipp = 10;
            $sql_forms = $db->query
            ("SELECT a.pro_solu
            FROM 32_pro_ord_inu a
            LEFT JOIN status_sol b ON b.id = a.pro_solu
            WHERE ".$condition." AND a.active='1' 
            ORDER BY a.pro_solu ASC ");
            $pages->items_total = $sql_forms->num_rows;
            $pages->mid_range = 9;
            $pages->paginate();	     
            $result	=	$db->query(
            "SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',
              a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.pro_tel_fam,a.pro_cel_fam,a.pro_mail_fam,a.us_add,a.first_mov,a.last_mov,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',a.fetch_delivery,b.name_tipo,a.pro_folio
              FROM 32_pro_ord_inu a
              LEFT JOIN municipality m ON m.id = a.pro_mun
              LEFT JOIN users u ON u.id = a.us_add
              LEFT JOIN status_sol b ON b.id = a.pro_solu
            WHERE ".$condition." AND a.active='1'
            ORDER BY a.last_mov DESC".$pages->limit." ");
        }
      ?>  
      <?php if($pages->items_total > 0) { ?>
      <?php echo $pages->display_pages();?>
      <?php echo $pages->display_items_per_page();?>
      <?php echo $pages->display_jump_menu(); ?>
      <?php }?>
  </div></div>
        
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th class="text-center">#</th>
        <th class="text-center">Nombre Ingresado:</th>
        <th class="text-center">Nombre Difunto:</th>
        <th class="text-center">Tipo Difunto:</th>
        <th class="text-center">Certificado:</th>
        <th class="text-center">Folio Formato Inhumacion:</th>
        <th class="text-center">Tipo Lugar:</th>
        <th class="text-center">Usuario que Ingresa:</th>
        <th class="text-center">Fecha de Ingreso:</th>
        <th class="text-center">Fecha de Entrega:</th>
        <th class="text-center" style="width: 15%;">Acciones:</th>
      </tr>
    </thead>
    <tbody>
      <?php if($pages->items_total>0){$n = 1; while($val = $result->fetch_assoc()){ ?>
        <tr>
          <td class="text-center"> <?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($val['namereg']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['namedif']); ?></td>
          <td class="text-center"> 
            <?php 
            if (remove_junk($val['pro_death']) === '0')
            echo'<span class="label label-danger">(N/A)</span>';
            if (remove_junk($val['pro_death']) === '1')
            echo'<span class="label label-danger">Muerte Fetal</span>';
            if (remove_junk($val['pro_death']) === '2')
            echo'<span class="label label-info">Fallecimiento</span>';
            ?>
          </td>
          <td class="text-center"> <?php echo remove_junk($val['pro_cert']); ?></td>
          <td class="text-center"> <?php echo remove_junk($val['pro_folio']); ?></td>
          <td class="text-center"> 
            <?php if (remove_junk($val['pro_tip_mortuary']) === '1')
            echo'<span class="label label-info">Panteón</span>';
            if (remove_junk($val['pro_tip_mortuary']) === '2')
            echo'<span class="label label-danger">Crematorio</span>';?>
          </td>
          <td class="text-center"><?php echo remove_junk($val['usadd']); ?></td>
          <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"> <?php echo date_full($val['fetch_delivery']); ?></td>
          <td class="text-center" <?php //Funcion de Botones?>>
          <?php if(remove_junk($val['us_add']) === $usfix): //persona que agrega?>
            <a href="32-print_receipt?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-print"></span>
            </a>

              <a href="32-edit_data_def?data=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-pencil"></span>
              </a>
            <?php endif;?>

            <a href="32-view_data_def?data=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
            </a>

          </td>
        </tr>
          <?php 
            }
          }else{?>
          <tr>
            <td colspan="15" align="center"><strong>No se Encontraron Resultados!</strong></td>
          </tr>
          <?php } ?>
    </tbody>
  </table> 
</div></div></div>

<?php // Conteos ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-headingop clearfix">
    <strong><span class="glyphicon-panel glyphicon-dashboard"></span><span>Conteos</span></strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      <a href="32-services" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-alert"></span>Listado Prueba</a>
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
          <label for="data-4" class="control-label">Nuevas o sin resolver:</label>
          <p class="form-view"><?php echo $count_global_new['total'];?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Editadas Nuevas:</label>
          <p class="form-view"><?php echo $count_global_edit['total'];?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Solucionadas con folio:</label>
          <p class="form-view"><?php echo $count_global_solved['total'];?></p>
        </td>
      </tr>
    </table>
    <table class="table">
      <td>
        <table style="width: 100%;" class="table table-grafic">
          <thead>
            <tr><th class="text-center" style="width: 50%;">Grafica del mes <?php echo date_mouth($fecha);?>: (Total: <?php echo $count_md_add['total'];?>)</th></tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-center">
              <table>
                <td class="text-center" style="width: 100%;">
                <canvas id="myChart-2"></canvas>
                <script>
                  var ctx = document.getElementById('myChart-2').getContext('2d');
                  var chart = new Chart(ctx, {
                  type: 'pie',
                  data:{
                  datasets: [{
                  data:             ['<?php echo $count_md_pfol['total'];?>','<?php echo $count_md_agrefol['total'];?>'],
                  backgroundColor:  ['#c6c174','#53a46f'],
                  label: 'Datos'}],
                  labels:           ['Pendiente de Folio','Con Folio']},
                  options: {responsive: false}
                  });
                </script>
                </td>
                <td class="text-center" style="width: 40%;"></td>
                <td class="text-center" style="width: 1%;"></td>
              </table>
              </td>
            </tr>
          </tbody>
        </table>
      </td>
      <td>
        <table style="width: 100%;" class="table table-grafic">
          <thead>
            <tr><th class="text-center" style="width: 50%;">Grafica con Total Global Ingresado: (Total:<?php echo $count_global_new['total'] + $count_global_edit['total'] + $count_global_solved['total'];?>)</th></tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-center">
                <table>
                  <td class="text-center" style="width: 100%;">
                    <canvas id="myChart-1"></canvas>
                    <script>
                      var ctx = document.getElementById('myChart-1').getContext('2d');
                      var chart = new Chart(ctx, {
                      type: 'doughnut',
                      data:{
                      datasets: [{
                      data:             ['<?php echo $count_global_new['total'];?>','<?php echo $count_global_edit['total'];?>','<?php echo $count_global_solved['total'];?>'],
                      backgroundColor:  ['#c6c174','#74b0c6','#53a46f'],
                      label: 'Datos'}],
                      labels:           ['Nuevas','Editadas','Solucionadas']},
                      options: {responsive: false}
                      });
                    </script>
                  </td>
                  <td class="text-center" style="width: 40%;"></td>
                  <td class="text-center" style="width: 1%;"></td>
                </table>
              </td>
            </tr>
          </tbody>
        </table>
      </td>
    </table>
    <table class="table">
      <td>
        <table style="width: 100%;" class="table table-grafic">
          <thead>
            <tr><th class="text-center" style="width: 50%;">Grafica por Año:</th></tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-center">
                <table>
                  <td class="text-center" style="width: 100%;">
                    <canvas id="myChart-3"></canvas>
                      <script>
                        var ctx = document.getElementById('myChart-3').getContext('2d');
                        var chart = new Chart(ctx, 
                        {
                        type: 'line',
                        data:{
                        datasets: [{label: 'Defunciones por el Año <?php echo $YEAR_ant;?>',
                                    data:  ['<?php echo $Enero_ant['data_mouth'];?>','<?php echo $Febrero_ant['data_mouth'];?>','<?php echo $Marzo_ant['data_mouth'];?>','<?php echo $Abril_ant['data_mouth'];?>','<?php echo $Mayo_ant['data_mouth'];?>','<?php echo $Junio_ant['data_mouth'];?>','<?php echo $Julio_ant['data_mouth'];?>','<?php echo $Agosto_ant['data_mouth'];?>','<?php echo $Septiembre_ant['data_mouth'];?>','<?php echo $Octubre_ant['data_mouth'];?>','<?php echo $Noviembre_ant['data_mouth'];?>','<?php echo $Diciembre_ant['data_mouth'];?>'],
                                    backgroundColor:  ['#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9'],
                                    borderColor: '#ab5952',
                                    fill: false,},
                                    {label: 'Defunciones por el Año <?php echo $YEAR;?>',
                                    data:  ['<?php echo $Enero['data_mouth'];?>','<?php echo $Febrero['data_mouth'];?>','<?php echo $Marzo['data_mouth'];?>','<?php echo $Abril['data_mouth'];?>','<?php echo $Mayo['data_mouth'];?>','<?php echo $Junio['data_mouth'];?>','<?php echo $Julio['data_mouth'];?>','<?php echo $Agosto['data_mouth'];?>','<?php echo $Septiembre['data_mouth'];?>','<?php echo $Octubre['data_mouth'];?>','<?php echo $Noviembre['data_mouth'];?>','<?php echo $Diciembre['data_mouth'];?>'],
                                    backgroundColor:  ['#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6'],
                                    borderColor: '#528bab',
                                    fill: false,}
                                  ],
                        labels:           ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre']},
                        options: {responsive: false}
                        });
                      </script>
                  </td>
                  <td class="text-center" style="width: 40%;"></td>
                  <td class="text-center" style="width: 1%;"></td>
                </table>
              </td>
            </tr>
          </tbody>
        </table>
      </td>
      <td>
        <table style="width: 100%;" class="table table-grafic">
          <thead>
            <tr><th class="text-center" style="width: 50%;">Grafica del Mes:</th></tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-center">
              <table>
                <td class="text-center" style="width: 100%;">
                  <canvas id="myChart-4"></canvas>
                  <script>
                    var ctx = document.getElementById('myChart-4').getContext('2d');
                    var chart = new Chart(ctx, {
                    type: 'bar',
                    data:{
                    datasets: [{
                    data:             ['<?php echo $Semana_1['data_mouth'];?>','<?php echo $Semana_2['data_mouth'];?>','<?php echo $Semana_3['data_mouth'];?>'],
                    backgroundColor:  ['#9873b6','9873b6','#9873b6','#9873b6'],
                    label: 'Defunciones por mes de <?php echo date_mouth($YEAR_MONTH);?> del año <?php echo read_dateyear($YEAR_MONTH);?>'}],
                    labels:           ['Dias de 1 a 10','Dias de 11 a 20','Dias de 21 a 31']},
                    options: {responsive: false}
                    });
                  </script>
                </td>
                <td class="text-center" style="width: 40%;"></td>
                <td class="text-center" style="width: 1%;"></td>
              </table>
              </td>
            </tr>
          </tbody>
        </table>
      </td>
    </table>
    <table class="table">
      <td>
        <table style="width: 100%;" class="table table-grafic">
          <thead>
            <tr><th class="text-center" style="width: 50%;">Grafica del Año <?php echo $YEAR;?> por el Mes:</th></tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-center">
                <table>
                  <td class="text-center" style="width: 100%;">
                    <canvas class="canvas-grafic-xl" id="myChart-5"></canvas>
                      <script>
                        
                        var ctx = document.getElementById('myChart-5').getContext('2d');
                        var chart = new Chart(ctx,
                        {
                          type: 'line',
                          data:{
                          datasets: [{label: 'Defunciones por el mes <?php echo date_mouth($MONTH_ant_v);?>',
                                      data:  ['<?php echo $Dia_ant_1['data_mouth'];?>','<?php echo $Dia_ant_2['data_mouth'];?>','<?php echo $Dia_ant_3['data_mouth'];?>','<?php echo $Dia_ant_4['data_mouth'];?>','<?php echo $Dia_ant_5['data_mouth'];?>','<?php echo $Dia_ant_6['data_mouth'];?>','<?php echo $Dia_ant_7['data_mouth'];?>','<?php echo $Dia_ant_8['data_mouth'];?>','<?php echo $Dia_ant_9['data_mouth'];?>','<?php echo $Dia_ant_10['data_mouth'];?>','<?php echo $Dia_ant_11['data_mouth'];?>','<?php echo $Dia_ant_12['data_mouth'];?>','<?php echo $Dia_ant_13['data_mouth'];?>','<?php echo $Dia_ant_14['data_mouth'];?>','<?php echo $Dia_ant_15['data_mouth'];?>','<?php echo $Dia_ant_16['data_mouth'];?>','<?php echo $Dia_ant_17['data_mouth'];?>','<?php echo $Dia_ant_18['data_mouth'];?>','<?php echo $Dia_ant_19['data_mouth'];?>','<?php echo $Dia_ant_20['data_mouth'];?>','<?php echo $Dia_ant_21['data_mouth'];?>','<?php echo $Dia_ant_22['data_mouth'];?>','<?php echo $Dia_ant_23['data_mouth'];?>','<?php echo $Dia_ant_24['data_mouth'];?>','<?php echo $Dia_ant_25['data_mouth'];?>','<?php echo $Dia_ant_26['data_mouth'];?>','<?php echo $Dia_ant_27['data_mouth'];?>','<?php echo $Dia_ant_28['data_mouth'];?>','<?php echo $Dia_ant_29['data_mouth'];?>','<?php echo $Dia_ant_30['data_mouth'];?>','<?php echo $Dia_ant_31['data_mouth'];?>'],
                                      backgroundColor:  ['#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9'],
                                      borderColor: '#ab5952',
                                      fill: false,},

                                    {label: 'Defunciones por el mes <?php echo date_mouth($YEAR_MONTH);?>',
                                      data:  ['<?php echo $Dia_1['data_mouth'];?>','<?php echo $Dia_2['data_mouth'];?>','<?php echo $Dia_3['data_mouth'];?>','<?php echo $Dia_4['data_mouth'];?>','<?php echo $Dia_5['data_mouth'];?>','<?php echo $Dia_6['data_mouth'];?>','<?php echo $Dia_7['data_mouth'];?>','<?php echo $Dia_8['data_mouth'];?>','<?php echo $Dia_9['data_mouth'];?>','<?php echo $Dia_10['data_mouth'];?>','<?php echo $Dia_11['data_mouth'];?>','<?php echo $Dia_12['data_mouth'];?>',      '<?php echo $Dia_13['data_mouth'];?>','<?php echo $Dia_14['data_mouth'];?>','<?php echo $Dia_15['data_mouth'];?>','<?php echo $Dia_16['data_mouth'];?>','<?php echo $Dia_17['data_mouth'];?>','<?php echo $Dia_18['data_mouth'];?>','<?php echo $Dia_19['data_mouth'];?>','<?php echo $Dia_20['data_mouth'];?>','<?php echo $Dia_21['data_mouth'];?>','<?php echo $Dia_22['data_mouth'];?>','<?php echo $Dia_23['data_mouth'];?>','<?php echo $Dia_24['data_mouth'];?>','<?php echo $Dia_25['data_mouth'];?>','<?php echo $Dia_26['data_mouth'];?>','<?php echo $Dia_27['data_mouth'];?>','<?php echo $Dia_28['data_mouth'];?>','<?php echo $Dia_29['data_mouth'];?>','<?php echo $Dia_30['data_mouth'];?>','<?php echo $Dia_31['data_mouth'];?>'],
                                      backgroundColor:  ['#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6'],
                                      borderColor: '#528bab',
                                      fill: false,}
                                    ],
                          labels: ['Dia 01','Dia 02','Dia 03','Dia 04','Dia 05','Dia 06','Dia 07','Dia 08','Dia 09','Dia 10','Dia 11','Dia 12','Dia 13','Dia 14','Dia 15','Dia 16','Dia 17','Dia 18','Dia 19','Dia 20','Dia 21','Dia 22','Dia 23','Dia 24','Dia 25','Dia 26','Dia 27','Dia 28','Dia 29','Dia 30','Dia 31']},
                          options: {responsive: false}
                        });
                      </script>
                  </td>
                  <td class="text-center" style="width: 40%;"></td>
                  <td class="text-center" style="width: 1%;"></td>
                </table>
              </td>
            </tr>
          </tbody>
        </table>
      </td>
      <td>
        <table style="width: 100%;" class="table table-grafic">

        </table>
      </td>
    </table>
  </div>
</div></div></div>
<?php include_once('layouts/footer.php'); ?>
