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


<?php if($area === '1' || $area === '20'): //24: Marginales - 25: Mostrar si el Departamento Captura?>
<div class="row"><div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-file"></span>
        <span>Solicitud de Documentos Atendidos</span>
      </strong>
      <div class="pull-right">
        <a href="Ψ-requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Solicitudes</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT id FROM p_archive WHERE (a_solu_req IN ('3','4','5','8') AND active='1')");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT a.id,a.id_sub,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',
        a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,
        s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',a.tip_det_act, i.name AS 'usassign',a.us_are,a.tip_enc,a.tip_act,a.a_first_mov,a_us_add,a_solu_req,a.a_det_req,a.a_check_disable
        FROM p_archive a
        LEFT JOIN municipality m ON m.id = a.mun_act
        LEFT JOIN users u ON u.id = a.us_add
        LEFT JOIN users h ON h.id = a.us_atend
        LEFT JOIN users i ON i.id = a.us_assign
        LEFT JOIN tip_act t ON t.id = a.tip_act
        LEFT JOIN tip_enc e ON e.id = a.tip_enc
        LEFT JOIN tip_det_act d ON d.id = a.tip_det_act
        LEFT JOIN priority p ON p.id = a.prio_act
        LEFT JOIN status_sol s ON s.id = a.a_solu_req
        LEFT JOIN users g ON g.id = a.us_assign_mov
        WHERE (a.a_solu_req IN ('3','4','5','8') AND a.active='1') ORDER BY last_mov DESC".$pages->limit." "); 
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
          <th class="text-center">Tipo:</th>
          <th class="text-center">Tipo de Acta:</th>
          <th class="text-center">Origen:</th>
          <th class="text-center">Nombre:</th>
          <th class="text-center">Fecha Ingreso:</th>
          <th class="text-center">Ingresa:</th>
          <th class="text-center">Solicitante documentación:</th>
          <th class="text-center">Depto:</th>
          <th class="text-center">Fecha de Solicitud:</th>
          <th class="text-center">Estado de Archivo:</th>
          <th class="text-center" style="width: 15%;">Acciones:</th>
				</tr>
			</thead>
			<tbody>
				<?php if($pages->items_total>0){$n=1; while($val = $result->fetch_assoc()){ 
          $ecry_id = spec_cha_e($val['id']);
        ?>
				
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($val['label_acto']); ?>"><?php echo remove_junk($val['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$val['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($val['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($val['name_tip']) <> 'Otros')
                echo remove_junk($val['name_tip']);
              ?>
            </td>
            <td class="text-center"> <?php echo remove_junk($val['nom_reg']); ?> <?php echo remove_junk($val['apepat_reg']); ?> <?php echo remove_junk($val['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($val['usname']); ?></td>
            <td class="text-center">
            <?php $a_see_users_2 = find_nameuser($val['a_us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center">
            <?php $a_see_depto_2 = find_namearea($asu2['user_dept']); foreach ($a_see_depto_2 as $asd2): echo remove_junk($asd2['area_name']); endforeach;?>
            </td>
            <td class="text-center"> <?php echo read_date($val['a_first_mov']);?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($val['label_status']); ?>"><?php echo remove_junk($val['name_tipo']); ?></span></td>
            <?php //Funcion de Botones?>
            <td class="text-center">
              <a href="Ψ-view_request?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($val['a_check_disable'] === '0' & $val['a_solu_req'] === '1'  OR $val['a_solu_req'] === '6'):?>
              <a href="Ψ-data_cancel?data=<?php echo spec_cha_e($val['id_sub']);?>&datab=<?php echo spec_cha_e($val['id']);?>" class="btn btn-danger btn-xs" title="Cancelar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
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


<?php if($area <> '1'): //24: Marginales - 25: Mostrar si el Departamento Captura?>
<div class="row"><div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-file"></span>
        <span>Solicitud de Documentos</span>
      </strong>
      <div class="pull-right">
        <a href="solicitud" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT id FROM p_archive WHERE active='1' AND us_are='$area'");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT a.id,a.id_sub,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname1',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',a.tip_det_act, i.name AS 'usassign',a.us_are,a.tip_enc,a.tip_act,a.a_first_mov,a.a_us_add,a.a_check_disable,a.a_solu_req FROM p_archive a 
        LEFT JOIN municipality m ON m.id = a.mun_act
        LEFT JOIN users u ON u.id = a.us_add
        LEFT JOIN users h ON h.id = a.us_atend
        LEFT JOIN users i ON i.id = a.us_assign
        LEFT JOIN tip_act t ON t.id = a.tip_act
        LEFT JOIN tip_enc e ON e.id = a.tip_enc
        LEFT JOIN tip_det_act d ON d.id = a.tip_det_act
        LEFT JOIN priority p ON p.id = a.prio_act
        LEFT JOIN status_sol s ON s.id = a.a_solu_req
        LEFT JOIN users g ON g.id = a.us_assign_mov
        WHERE a.active='1' AND us_are='$area' ORDER BY a.last_mov DESC".$pages->limit." "); 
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
          <th class="text-center">Tipo de Acta:</th>
          <th class="text-center">Origen:</th>
          <th class="text-center">Nombre:</th>
          <th class="text-center">Fecha Ingreso:</th>
          <th class="text-center">Ingresa:</th>
          <th class="text-center">Solicitante documentación:</th>
          <th class="text-center">Depto:</th>
          <th class="text-center">Fecha de Solicitud:</th>
          <th class="text-center">Estado de Archivo:</th>
          <th class="text-center" style="width: 15%;">Acciones:</th>
				</tr>
			</thead>
			<tbody>
				<?php if($pages->items_total>0){$n=1; while($val = $result->fetch_assoc()){ 
          $ecry_id = spec_cha_e($val['id']);

        ?>
				
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($val['label_acto']); ?>"><?php echo remove_junk($val['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$val['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($val['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($val['name_tip']) <> 'Otros')
                echo remove_junk($val['name_tip']);
              ?>
            </td>
            <td class="text-center"> <?php echo remove_junk($val['nom_reg']); ?> <?php echo remove_junk($val['apepat_reg']); ?> <?php echo remove_junk($val['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($val['usname1']); ?></td>
            <td class="text-center">
            <?php $a_see_users_2 = find_nameuser($val['a_us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center">
            <?php $a_see_depto_2 = find_namearea($asu2['user_dept']); foreach ($a_see_depto_2 as $asd2): echo remove_junk($asd2['area_name']); endforeach;?>
            </td>
            <td class="text-center"> <?php echo read_date($val['a_first_mov']);?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($val['label_status']); ?>"><?php echo remove_junk($val['name_tipo']); ?></span></td>
            <?php //Funcion de Botones?>
            <td class="text-center">
              <a href="Ψ-view_request?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($val['a_check_disable'] === '0' & $val['a_solu_req'] === '1'  OR $val['a_solu_req'] === '6'):?>
              <a href="Ψ-data_cancel?data=<?php echo spec_cha_e($val['id_sub']);?>&datab=<?php echo spec_cha_e($val['id']);?>" class="btn btn-danger btn-xs" title="Cancelar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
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
<?php endif;?>

<?php include_once('layouts/footer.php'); ?>
