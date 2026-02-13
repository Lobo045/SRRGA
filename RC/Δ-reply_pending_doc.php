<?php
  $page_title = 'Pendientes';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));

  $place_equip = $_REQUEST['RC'];

?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingwarn clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-level-up"></span>
      <span>Documentos Pendientes</span>
    </strong>
    <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a href="Δ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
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
      ("SELECT DISTINCT id FROM d_cont_doc WHERE doc_sol IN ('2') AND active='1' ORDER BY last_mov DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT * FROM d_cont_doc a WHERE doc_sol IN ('2') AND active='1' GROUP BY a.last_mov DESC".$pages->limit."
      "); 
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
          <th class="text-center" style="width: 10%;">No Interno:</th>
          <th class="text-center" style="width: 1%;">Tipo:</th>
          <th class="text-center" style="width: 20%;">Concepto:</th>
          <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
          <th class="text-center" style="width: 10%;">Ingresa:</th>
        <?php if($vista === 'Si'):?>
          <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
        <?php endif;?>
          <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-eye-open" title="Cantidad de vistas de los Coordinadores" data-toggle="tooltip"></span></th>
          <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-send" title="Respuestas enviadas por los Coordinadores" data-toggle="tooltip"></span></th>
          <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-save-file" title="Oficios pendientes de validar Coordinadores" data-toggle="tooltip"></span></th>
          <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-file" title="Oficios presentados por los Coordinadores" data-toggle="tooltip"></span></th>
          <th class="text-center" style="width: 20%;">Acciones:</th>
				</tr>
			</thead>
			<tbody>
				<?php 
          if($pages->items_total>0){
          $n  =   1;
          while($val = $result->fetch_assoc()){ 
				?>
				<tr>
					
        <td class="text-center">  <?php echo count_id();?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_Δ($val['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php echo remove_junk($val['data_id_int']); ?></td>
            <td class="text-center">
              <?php 
                if ($val['data_type'] === '1')
                echo '<span class="label label-info">Particular</span>';
                elseif ($val['data_type'] === '2')
                echo '<span class="label label-info">Dependencia</span>';
                elseif ($val['data_type'] === '3')
                echo '<span class="label label-danger">COVID</span>';
                elseif ($val['data_type'] === '4')
                echo '<span class="label label-info">Modulos</span>';
                elseif ($val['data_type'] === '5')
                echo '<span class="label label-warning">Matrimonios Colectivos</span>';
                elseif ($val['data_type'] === '6')
                echo '<span class="label label-info">Organizacion Particular</span>';
              ?>
            </td>
            <td class="text-center">  <?php $concept = find_concept_Δ($val['concept']); foreach ($concept as $con): echo remove_junk($con['con_name']); endforeach;?></td>
            <td class="text-center">  <?php echo remove_junk($val['name_mod']); ?></td>
            <td class="text-center">  <?php $usadd = find_user_Δ($val['us_add']); foreach ($usadd as $usera): echo remove_junk($usera['usadd']); endforeach;?></td>
          <?php if($vista === 'Si'):?>
            <td class="text-center">  <?php echo read_date($val['first_mov']); ?></td>
          <?php endif;?>
            <td class="text-center">  <?php $views_count  = join_Δ_sum_views($val['id']); foreach ($views_count as $vcount):  if ($vcount['views'] === NULL)  echo '0'; elseif ($vcount['views'] > '0') echo remove_junk($vcount['views']); endforeach;?></td>
            <td class="text-center">  <?php $reply_count  = join_Δ_sum_reply($val['id']); foreach ($reply_count as $rcount):  if ($rcount['reply'] === '0')   echo '0'; elseif ($rcount['reply'] > '0') echo remove_junk($rcount['reply']); endforeach;?></td>
            <td class="text-center">  <?php $docs_count   = join_Δ_sum_docs_nv($inhum['id']);  foreach ($docs_count as $rdocs): if ($rdocs['docs'] === '0')     echo '0'; elseif ($rdocs['docs'] > '0')   echo remove_junk($rdocs['docs']); endforeach;?></td>
            <td class="text-center">  <?php $docs_count   = join_Δ_sum_docs($val['id']);  foreach ($docs_count as $rdocs):    if ($rdocs['docs'] === '0')     echo '0'; elseif ($rdocs['docs'] > '0')   echo remove_junk($rdocs['docs']);   endforeach;?></td>
            <td class="text-center" <?php //Funcion de Botones?>>
            <?php if ($rdocs['docs'] === '0'): // Mostrar si no hay Oficios?>
              <a href="Δ-edit_doc?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
            <?php endif; ?>
            <?php if ($rdocs['docs'] > '0'): // Mostrar si no hay Oficios?>
              <a class="btn btn-disabled btn-xs"  title="No se puede editar con oficios en la solicitud." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
            <?php endif; ?>
              <a href="Δ-reply_doc?data=<?php echo (int)$val['id'];?>" class="btn btn-accept btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-flag"></span></a>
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