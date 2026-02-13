<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Control de Bitacoras';
require_once('includes/load.php');
include_once('layouts/header.php');
include_once('Γ-a-data.php');
page_require_level(9);
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row"><div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-inbox"></span>
        <span>Compartido</span>
      </strong>
      <div class="pull-right">
        <a class="btn btn-danger" href="Γ-control_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT id FROM gene_docs_perm a WHERE a.us_perm='$usdata' AND a.perm='1' AND a.active='1'");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT p.id,p.file_title,p.file_detail,p.us_add,a.us_perm,a.perm,p.file_size_i,a.first_mov,p.last_mov,p.check_disable FROM gene_docs_perm a
        LEFT JOIN gene_docs_rc p ON p.id = a.sub_id
        WHERE a.us_perm='$usdata' AND a.perm='1' AND a.active='1' ORDER BY a.last_mov DESC".$pages->limit." "); 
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
          <th class="text-center">#</th>
          <th class="text-center">Identificador:</th>
          <th class="text-center">U.Ingresa:</th>
          <th class="text-center">Fecha Compartido:</th>
          <th class="text-center">Peso de Archivo:</th>
          <th class="text-center">Permisos habilitados:</th>
          <th class="text-center">Vistas general:</th>
          <th class="text-center">Visto por mi:</th>
          <th class="text-center">Archivo:</th>
          <th class="text-center" style="width: 15%;">Acciones:</th>
				</tr>
			</thead>
			<tbody>
				<?php if($pages->items_total>0){$n=1; while($val = $result->fetch_assoc()){ 
          $ecry_id = spec_cha_e($val['id']);
        ?>
          <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($val['file_title'])); ?></td>
            <td class="text-center">
            <?php $a_see_users_2 = find_nameuser($val['us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>

            <td class="text-center"><?php echo bytes(remove_junk($val['file_size_i'])); ?></td>
            <td class="text-center">  <?php $docs_count = join_Γ_sum_sub_perms($val['id'],$usdata);  foreach ($docs_count as $rdocs):    if ($rdocs['perm'] === '0')     echo '0'; elseif ($rdocs['perm'] > '0')   echo remove_junk($rdocs['perm']);   endforeach;?></td>
            <td class="text-center">  <?php $views_count  = join_Γ_sum_sub_views($val['id'],$area); foreach ($views_count as $vcount):  if ($vcount['views'] === NULL)  echo '0'; elseif ($vcount['views'] > '0') echo remove_junk($vcount['views']); endforeach;?></td>
            <td class="text-center">  <?php $views_count  = join_Γ_sum_sub_my_views($val['id'],$area,$usdata); foreach ($views_count as $vcount):  if ($vcount['views'] === NULL)  echo '<span class="label label-danger">No</span>'; elseif ($vcount['views'] > '0') echo '<span class="label label-success">Si</span>'; endforeach;?></td>
            <td class="text-center"><?php 
                if ($val['check_disable'] === '0' OR $val['check_disable'] === NULL)
                echo '<span class="label label-info">Disponible</span>';
                elseif ($val['check_disable'] === '1')
                echo '<span class="label label-danger">Eliminado</span>';
            ?></td>
            <?php //Funcion de Botones?>
            <td class="text-center">
              <a href="Γ-view_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Γ-view_sub_history?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Vistas" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-eye-open"></span></a>
              <?php if($val['check_disable'] === '0' OR $val['check_disable'] === NULL):?>
              <a href="Γ-perms_sub_doc?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs"  title="Permisos" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-user"></span></a>
              <?php endif;?>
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
  </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
