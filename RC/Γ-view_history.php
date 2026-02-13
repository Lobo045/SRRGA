<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Vistas';
require_once('includes/load.php');
include_once('layouts/header.php');
include_once('Γ-a-data.php');
page_require_level(9);
if($data_view['us_add'] === $usdata){echo'';}
  else
  {
    $session->msg('d','No cuenta con el permiso.'); redirect('Γ-control_data_requests',false);
  }
?>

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
        <span class="glyphicon-panel glyphicon-eye-open"></span>
        <span>Visualizaciones del usuario</span>
      </strong>
      <div class="pull-right">
        <a class="btn btn-danger" href="Γ-control_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $id_view  = remove_junk($data_view['id']);
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT id FROM gene_docs_view WHERE id_sub=' $id_view' AND active='1'");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT * FROM gene_docs_view a 
        WHERE id_sub='$id_view' AND active='1' ORDER BY last_mov DESC".$pages->limit." "); 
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
          <th class="text-center">Usuario que Vizualiza:</th>
          <th class="text-center">Depto:</th>
          <th class="text-center">Cantidad de vistas:</th>
          <th class="text-center">Ultima Vista:</th>
				</tr>
			</thead>
			<tbody>
				<?php if($pages->items_total>0){$n=1; while($val = $result->fetch_assoc()){ 
          $ecry_id = spec_cha_e($val['id']);
        ?>
          <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center">
            <?php $a_see_users_2 = find_nameuser($val['us_log']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center"><?php $a_see_users_3 = find_namearea($val['dept_log']); foreach ($a_see_users_3 as $asu3): echo remove_junk($asu3['area_name']); endforeach;?></td>
            <td class="text-center"><?php echo remove_junk($val['count_log']); ?></td>
            <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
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
