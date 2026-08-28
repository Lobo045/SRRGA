<?php
  $page_title = 'Finalizados';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $place = $user['pla_us'];

  $place_equip = $_REQUEST['RC'];

  $inhumation_f = table_all_ø('va_doc',10);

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
    <?php
      $condition		.=	"1"; 
      $area  = remove_junk(ucfirst($user['user_dept']));
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT id FROM cierre_formato WHERE place = '{$place}' ORDER BY last_move DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT a.id, a.last_move, a.select_type, p.place, a.fecha_inicio, a.fecha_final, a.file_path1, a.file_path2 
        FROM cierre_formato a
        LEFT JOIN places p ON a.place = p.id
        WHERE a.place = {$place} 
        GROUP BY a.last_move DESC".$pages->limit.""); 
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
                <th class="text-center" style="width: 1%;">id del sistema</th>
                <th class="text-center" style="width: 5%;">Fecha de Registro:</th>
                <th class="text-center" style="width: 5%;">Tipo de formato:</th>
                <th class="text-center" style="width: 5%;">Lugar de registro:</th>
                <th class="text-center" style="width: 2%;">Folio Inicio:</th>
                <th class="text-center" style="width: 2%;">Folio Final:</th>
                <th class="text-center" style="width: 2%;">Archivo de corte:</th>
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
                  <a href="10-edit_pay?id=<?php echo (int)$alm['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                  <a href="10-view_doc_end?id=<?php echo (int)$alm['id'];?>&instance=2" class="btn btn-warning btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-file"></span></a>
                  <a href="10-doc_ver_range?start_date=<?php  print_r($alm['fecha_inicio']); ?>&end_date=<?php  print_r($alm['fecha_final']); ?>&select_type=<?php  print_r($alm['select_type']); ?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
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