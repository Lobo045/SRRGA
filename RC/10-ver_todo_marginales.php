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
  $totalDocName = get_name_doc_anot_true();
  $totalDocNameById = [];
  foreach ($totalDocName as $docAnot) {
    $totalDocNameById[$docAnot['id']] = $docAnot;
  }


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
      ("SELECT id FROM formato_almacen WHERE lugar = '{$place}' AND select_type = '3' ORDER BY cancel DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT a.id, a.cancel, a.date_reg ,a.select_type ,a.select_type, p.place, a.registro FROM formato_almacen a LEFT JOIN places p ON a.lugar = p.id WHERE a.lugar = {$place} and a.select_type = '3' GROUP BY a.id DESC".$pages->limit.""); 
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
                <th class="text-center" style="width: 1%;">ID Sistema</th>
                <th class="text-center" style="width: 5%;">Fecha de Sistema:</th>
                <th class="text-center" style="width: 5%;">Fecha de Registro:</th>
                <th class="text-center" style="width: 5%;">Tipo de formato:</th>
                <th class="text-center" style="width: 5%;">Tipo de Registro:</th>

                <th class="text-center" style="width: 5%;">Lugar de registro:</th>
                <th class="text-center" style="width: 2%;">Editar Anotacion:</th>
          </tr>
        </thead>
        <tbody>
          				<?php 
          if($pages->items_total>0){
          $n  =   1;
          while($alm = $result->fetch_assoc()){ 
                  $con = 'ANOTACION MARGINAL';
                  $registro = $totalDocNameById[$alm['registro']]['name_doc'] ?? '';
				?>

          <tr>
                <td class="text-center"> <?php echo remove_junk($alm['id'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['cancel']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['date_reg']); ?></td>
                <td class="text-center"> <?php echo $con; ?></td>
                <td class="text-center"> <?php print_r($registro) ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['place'])?></td>
                <td class="text-center" <?php //Funcion de Botones?>>
                  <a href="10-edit_registry?select=3&id=<?php echo (int)$alm['id'];?>" class="btn btn-warning btn-xs"  title="Editar Registro" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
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