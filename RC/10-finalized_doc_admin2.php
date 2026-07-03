<?php
  $page_title = 'Finalizados';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $place = $user['pla_us'];

  $place_equip = $_REQUEST['RC'];
  $search      = isset($_GET['search']) ? $db->escape(trim($_GET['search'])) : '';
  $where       = $search !== '' ? "WHERE p.place LIKE '%{$search}%'" : '';

  $fecha_view = date('d/m/Y');
  $fecha = date('Y-m-d');
  $month = date('Y-m');
  $only_month = date('m');
  $year = date('Y');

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

?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-level-up"></span>
      <span>Documentos Finalizados</span>
    </strong>
    <div class="pull-right">
      <a href="10-control_data_admin_area?instance=1" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>

      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
    </div>   

    <div class="panel-body">

    <form method="get" action="" class="form-inline" style="margin-bottom:12px;">
      <div class="input-group" style="max-width:350px;">
        <input type="text" name="search" class="form-control" placeholder="Buscar oficialía..." value="<?php echo htmlspecialchars($search); ?>">
        <span class="input-group-btn">
          <button class="btn btn-primary" type="submit" hidden></button>
          <?php if($search !== ''): ?>
          <a href="10-finalized_doc_admin2" class="btn btn-default" title="Limpiar"><span class="glyphicon glyphicon-remove"></span></a>
          <?php endif; ?>
        </span>
      </div>
    </form>

    <?php
      $condition		.=	"1";
      $area  = remove_junk(ucfirst($user['user_dept']));
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $db->query
      ("SELECT p.place
            FROM formato_almacen a
            LEFT JOIN places p ON p.id = a.lugar
            {$where}
            GROUP BY a.lugar
            ORDER BY COUNT(a.id) DESC");

      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();
      $result = $db->query
      ("SELECT p.place, a.lugar, p.pla_mun_id, COUNT(CASE WHEN a.select_type = 1 THEN 1 END) AS unico, COUNT(CASE WHEN a.select_type = 2 THEN 1 END) AS homologado, COUNT(CASE WHEN select_type = 3 THEN 1 END) AS marginal,
            COUNT(CASE WHEN a.select_type = 1 and a.registro = 2 THEN 1 END) AS unico_cancel, COUNT(CASE WHEN a.select_type = 2 and a.registro = 21 THEN 1 END) AS homologado_cancel,
            COUNT(a.id) AS total_registrados, (SELECT SUM(restantes) FROM format_key WHERE pla_ent = a.lugar  AND process = 1) AS total_restantes
            FROM formato_almacen a
            LEFT JOIN places p ON p.id = a.lugar
            {$where}
            GROUP BY a.lugar
            ORDER BY total_registrados DESC".$pages->limit."");
    ?>
    <div>
      <div>
        <?php if($pages->items_total > 0) { ?>
        <?php echo $pages->display_pages();?>
        <?php echo $pages->display_items_per_page();?>
        <?php echo $pages->display_jump_menu(); ?>
        <?php }?>
      </div>
    </div>
		<table class="table table-bordered table-striped">
        <thead>
          <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Formatos Unicos:</th>
                <th class="text-center" style="width: 5%;">Cancelados Unicos:</th>
                <th class="text-center" style="width: 5%;">Formatos Homologados:</th>
                <th class="text-center" style="width: 5%;">Cancelados Homologados:</th>
                <th class="text-center" style="width: 2%;">Total Registrados:</th>
                <th class="text-center" style="width: 2%;">Total Restantes:</th>
          </tr>
        </thead>
        <tbody>
          				<?php 
          if($pages->items_total>0){
          $n  =   1;
          while($alm = $result->fetch_assoc()){ ?>

          <tr>
                <td class="text-center"> <?php echo $n?></td>
                <td class="text-center"><a href="10-doc_ver_admin?select_type=0&data30=<?php echo remove_junk($alm['pla_mun_id']); ?>&data19=<?php echo remove_junk($alm['lugar']); ?>&start_date=<?php echo $fecha1 ?>&end_date=<?php echo $fecha2 ?>"  title="Desglose" data-toggle="tooltip" style="color: black;">
                  <?php echo remove_junk($alm['place']); ?>
                </a></td>
                <td class="text-center"> <?php echo remove_junk($alm['unico'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['unico_cancel'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['homologado'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['homologado_cancel'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['total_registrados']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['total_restantes']); ?></td>
          </tr>


          				<?php 
					}
				}else{?>
        <tr>
					<td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
				</tr>
				<?php } ?>
        </tbody>
		</table>
    </div>
    </div>

  <?php include_once('layouts/footer.php'); ?>