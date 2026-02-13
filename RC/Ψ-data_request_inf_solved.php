<?php
  $page_title = 'Solicitud a Archivo';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ψ-a-data.php');
  page_require_level(9);

  $user = current_user();
?>


<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>


<?php if($area === '1'): //1: infor?>
<div class="row"><div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-file"></span>
        <span>Documentos de duplicidad Atendidos</span>
      </strong>
      <div class="pull-right">
        <a href="Ψ-request_inf" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Solicitudes</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT a.id FROM p_usupport a WHERE (a.solu_dept_2 IN ('4','9') AND a.active='1')");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT * FROM p_usupport a
        WHERE (a.solu_dept_2 IN ('4','9') AND a.active='1') ORDER BY a.last_mov DESC".$pages->limit." "); 
      ?>

      <table >
      <td>
    <div>
      <div>
        <?php if($pages->items_total > 0) { ?>
        <?php echo $pages->display_pages();?>
        <?php echo $pages->display_items_per_page();?>
        <?php echo $pages->display_jump_menu(); ?>
        <?php }?>
        </div></div>
      </td>
      </table>
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
        <th class="text-center">#</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Finalizado:</th>
            <th class="text-center">Usuario que atendio:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center">Status:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
				</tr>
			</thead>
			<tbody>
				<?php if($pages->items_total>0){$n=1; while($val = $result->fetch_assoc()){ 
          $ecry_id = spec_cha_e($val['id']);
        ?>
				
        <tr>
          <td class="text-center"> <?php echo count_id_3();?></td>
          <td class="text-center"> <?php $type_act = find_table_n_foreach('tip_act',decri_d_form($val['tip_act'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
          <td class="text-center"> <?php echo decri_d_form(remove_junk($val['nom_reg'])); ?> <?php echo decri_d_form(remove_junk($val['apepat_reg'])); ?> <?php echo decri_d_form(remove_junk($val['apemat_reg'])); ?></td>
          <td class="text-center"> <?php echo read_date($val['solu_fetch']); ?></td>
          <td class="text-center"><?php $user_act = find_table_n_foreach('users',$val['solu_us']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
          <td class="text-center">
          <?php $us_assign = find_table_n_foreach('users',$val['us_assign']); ?><?php
            if (remove_junk($val['us_assign']) === '0' || IS_NULL($val['us_assign'])) echo'<span class="label label-danger">Sin Asignar</span>';
            elseif (remove_junk($val['us_assign']) <> '0') echo remove_junk($us_assign['name'].' '.$us_assign['ap_pat'].' '.$us_assign['ap_mat']);
          ?>
          </td>
          <td class="text-center">
          <?php
            if (remove_junk($val['us_assign']) === '0' || IS_NULL($val['us_assign'])) echo'<span class="label label-danger">Sin Asignar</span>';
            elseif (remove_junk($val['us_assign']) <> '0') echo read_date($val['assign_mov']);
          ?>
          </td>
          <td class="text-center"><?php $type_act = find_table_n_foreach('status_sol',$val['solu_dept_2']); ?><span class="label <?php echo remove_junk($type_act['label_type']); ?>"><?php echo remove_junk($type_act['name_tipo']); ?></span></td>
          <td class="text-center" <?php //Funcion de Botones?>>
            <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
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
      <table >
      <td>
        <div><div>
        <?php if($pages->items_total > 0) { ?>
        <?php echo $pages->display_pages();?>
        <?php }?>
        </div></div>
      </td>
      </table>
  </div>
  </div>
</div>
<?php endif;?>

<?php include_once('layouts/footer.php'); ?>
