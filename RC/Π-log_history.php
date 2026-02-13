<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Historial';
require_once('includes/load.php');
include_once('layouts/header.php');
include_once('Π-a-data.php');
page_require_level(9);
if($data_view['us_add'] === $usdata){echo'';}
  else
  {
    if($usenc === '1' || $usenc === '2' || $usenc === '6'){echo'';}
    else{$session->msg('d','No cuenta con el permiso.'); redirect('Π-control_data_requests',false);}
  }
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
        <span class="glyphicon-panel glyphicon-file"></span>
        <span>Historial de Archivo</span>
      </strong>
      <div class="pull-right">
        <a class="btn btn-danger" onclick="history.go(-1)"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $record  = remove_junk($data_view['record']);
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT id FROM pi_docs_log WHERE record='$record' AND active='1'");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT * FROM pi_docs_log a 
        WHERE record='$record' AND active='1' ORDER BY last_mov DESC".$pages->limit." "); 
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
          <th class="text-center">Tipo:</th>
          <th class="text-center">Detalles:</th>
          <th class="text-center">M. Usuario:</th>
          <th class="text-center">M. Depto:</th>
          <th class="text-center">Fecha:</th>
				</tr>
			</thead>
			<tbody>
				<?php if($pages->items_total>0){$n=1; while($val = $result->fetch_assoc()){ 
          $ecry_id = spec_cha_e($val['id']);
        ?>
          <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center"><?php 
                if ($val['tip_log'] === '0')
                echo '<span class="label label-danger">Error</span>';
                elseif ($val['tip_log'] === '1')
                echo '<span class="label label-info">Agrega</span>';
                elseif ($val['tip_log'] === '2')
                echo '<span class="label label-warning">Edita</span>';
                elseif ($val['tip_log'] === '3')
                echo '<span class="label label-warning">Edita</span>';
                elseif ($val['tip_log'] === '4')
                echo '<span class="label label-danger">Elimina</span>';
                elseif ($val['tip_log'] === '5')
                echo '<span class="label label-info">Asigna</span>';
                elseif ($val['tip_log'] === '6')
                echo '<span class="label label-info">Sub-Asigna</span>';
                elseif ($val['tip_log'] === '7')
                echo '<span class="label label-warning">Quita Asignado</span>';
                elseif ($val['tip_log'] === '8')
                echo '<span class="label label-warning">Quita Sub-Asignado</span>';
                elseif ($val['tip_log'] === '9')
                echo '<span class="label label-success">Acepta</span>';
                elseif ($val['tip_log'] === '10')
                echo '<span class="label label-danger">Rechaza</span>';
                elseif ($val['tip_log'] === '11')
                echo '<span class="label label-info">Agrega Archivo Final</span>';
                elseif ($val['tip_log'] === '12')
                echo '<span class="label label-info">Remplaza archivo final</span>';
                elseif ($val['tip_log'] === '13')
                echo '<span class="label label-warning">En Proceso</span>';
                elseif ($val['tip_log'] === '14')
                echo '<span class="label label-info">Finaliza la petición</span>';
                elseif ($val['tip_log'] === '15')
                echo '<span class="label label-danger">Cancelado</span>';
              ?>
            </td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($val['detail_log'])); ?></td>
            <td class="text-center">
            <?php $a_see_users_2 = find_nameuser($val['us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center">
            <?php $find_area_one = find_tabla_id('user_area',$val['us_are']);?>
              <?php foreach ($find_area_one as $are): ?>
              <?php echo remove_junk($are['area_name']);?>
            <?php endforeach; ?>
            </td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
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
