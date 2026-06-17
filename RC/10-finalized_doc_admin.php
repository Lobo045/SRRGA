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
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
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
          <a href="10-finalized_doc_admin" class="btn btn-default" title="Limpiar"><span class="glyphicon glyphicon-remove"></span></a>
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
      ("SELECT DISTINCT a.id FROM cierre_formato a
        LEFT JOIN places p ON a.place = p.id
        {$where}
        ORDER BY a.last_move DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();
      $result = $db->query
      ("SELECT a.id, a.last_move, a.select_type, p.place, a.place as place_id, a.fecha_inicio, a.fecha_final, a.file_path1, a.file_path2
        FROM cierre_formato a
        LEFT JOIN places p ON a.place = p.id
        {$where}
        GROUP BY a.id DESC".$pages->limit."");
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
                <th class="text-center" style="width: 5%;">Fecha de Registro:</th>
                <th class="text-center" style="width: 5%;">Tipo de formato:</th>
                <th class="text-center" style="width: 5%;">Lugar de registro:</th>
                <th class="text-center" style="width: 2%;">Fecha Inicio:</th>
                <th class="text-center" style="width: 2%;">Fecha Final:</th>
                <th class="text-center" style="width: 5%;">Archivo de corte:</th>
          </tr>
        </thead>
        <tbody>
          				<?php 
          if($pages->items_total>0){
          $n  =   1;
          while($alm = $result->fetch_assoc()){ 
                if($alm['select_type'] === '1'){
                  $con = 'FORMATO ÚNICO';
                }elseif($alm['select_type'] === '2'){
                  $con = 'FORMATO HOMOLOGADO';
                }elseif($alm['select_type'] === '3'){
                  $con = 'ANOTACIONES MARGINALES';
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
                  <a href="10-view_doc_end?id=<?php echo (int)$alm['id'];?>&instance=2"  title="ver Archivo" data-toggle="tooltip" class="btn btn-danger btn-xs"><span class="glyphicon glyphicon-file"></span></a>
                  <a href="10-doc_ver_admin_range?select_type=<?php echo (int)$alm['select_type'];?>&data19=<?php echo (int)$alm['place_id'];?>&start_date=<?php print_r($alm['fecha_inicio'])?>&end_date=<?php print_r($alm['fecha_final'])?>"  title="Ver Folios" data-toggle="tooltip" class="btn btn-info btn-xs"><span class="glyphicon glyphicon-search"></span></a>  

                </td>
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