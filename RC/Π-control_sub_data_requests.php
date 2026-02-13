<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Control de Bitacoras';
require_once('includes/load.php');
include_once('layouts/header.php');
include_once('Π-a-data.php');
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
        <span>Archivos Recibidos</span>
      </strong>
      <div class="pull-right">
        <?php if($uaenc === '1' || $uaenc === '2' || $uaenc === '6'):?>
          <a class="btn btn-danger" href="Π-control_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <a class="btn btn-info" href="Π-control_sub_data_assign"><span class="glyphicon-btn-xl glyphicon-random"></span>Asignados</a>
        <?php endif;?>
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT id FROM pi_docs_perm a WHERE a.us_perm='$usdata' AND a.us_dept='$area' AND a.perm='1' AND a.active='1'");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT p.id,p.file_title,p.file_detail,p.us_add,a.us_perm,a.perm,a.first_mov,p.last_mov,p.check_disable,p.data_solu,p.data_flimit,p.check_asign,p.data_id_int,p.no_ofi_dep FROM pi_docs_perm a
        LEFT JOIN pi_docs_rc p ON p.id = a.sub_id
        WHERE a.us_perm='$usdata' AND a.us_dept='$area' AND a.perm='1' AND a.active='1' ORDER BY p.check_asign ASC,p.data_solu ASC,a.last_mov DESC".$pages->limit." "); 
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
          <th class="text-center">No. Interno:</th>
          <th class="text-center">No. Oficio:</th>
          <th class="text-center">U.Ingresa:</th>
          <th class="text-center">F. Ingreso:</th>
          <th class="text-center">Limite:</th>
          <th class="text-center">Advertencia:</th>
          <th class="text-center">Vistas general:</th>
          <th class="text-center">Visto por mi:</th>
          <th class="text-center">Entrada:</th>
          <th class="text-center">Estado:</th>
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
            <td class="text-center"><?php echo decri_d_form(remove_junk($val['data_id_int'])); ?></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($val['no_ofi_dep'])); ?></td>
            <td class="text-center">
            <?php $a_see_users_2 = find_nameuser($val['us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>

            <td class="text-center"><?php echo read_dateofftime($val['data_flimit']);?></td>
            <?php if($val['data_solu'] <> '4' AND $val['data_solu'] <> '10'):?>
            <td class="text-center">
              <?php 
                if (dateofftime($val['data_flimit']) === NULL)         echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($val['data_flimit']) === '')       echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($val['data_flimit']) <= $fecha && dateofftime($val['data_flimit']) <= $fecha_1)  echo '<span class="label label-danger-2">Vencido</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha)   echo '<span class="label label-danger">Fecha Limite</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_2) echo '<span class="label label-warning">Vence en 1 Dia</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_3) echo '<span class="label label-warning">Vence en 2 Dias</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_4) echo '<span class="label label-warning">Vence en 3 Dias</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_5) echo '<span class="label label-warning">Vence en 4 Dias</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_6) echo '<span class="label label-warning">Vence en 5 Dias</span>';
                elseif (dateofftime($val['data_flimit']) <= $fecha_7)  echo '<span class="label label-warning">Vence en 6 Dias</span>';
                elseif (dateofftime($val['data_flimit']) <= $fecha_8)  echo '<span class="label label-ref">Vence en 7 Dias</span>';
                elseif (dateofftime($val['data_flimit']) >= $fecha && dateofftime($val['data_flimit']) <= $fecha_9)  echo '<span class="label label-success">En Tiempo</span>';
              ?>
            </td>
            <?php elseif($val['data_solu'] === '4' || $val['data_solu'] === '10'):?>
              <td class="text-center"><span class="label label-warning">N/A</span></td>
            <?php endif?>
            <td class="text-center">  <?php $views_count  = join_Π_sum_sub_views($val['id'],$area); foreach ($views_count as $vcount):  if ($vcount['views'] === NULL)  echo '0'; elseif ($vcount['views'] > '0') echo remove_junk($vcount['views']); endforeach;?></td>
            <td class="text-center">  <?php $views_count  = join_Π_sum_sub_my_views($val['id'],$area,$usdata); foreach ($views_count as $vcount):  if ($vcount['views'] === NULL)  echo '<span class="label label-danger">No</span>'; elseif ($vcount['views'] > '0') echo '<span class="label label-success">Si</span>'; endforeach;?></td>
            <td class="text-center"><?php 
              if ($val['check_asign'] === '0')echo '<span class="label label-info">Nuevo</span>';
              elseif ($val['check_asign'] === NULL)echo '<span class="label label-danger">Error</span>';
              elseif ($val['check_asign'] === '1')echo '<span class="label label-success">Aceptado</span>';
              elseif ($val['check_asign'] === '2')echo '<span class="label label-danger">Rechazado</span>';
              elseif ($val['check_asign'] === '3')echo '<span class="label label-danger">Eliminado</span>';
              ?>
            </td>
            <td class="text-center"><?php 
              if (remove_junk($val['data_solu']) === '4')
              echo'<span class="label label-success">Solucionado</span>';
              elseif (remove_junk($val['data_solu']) === '2')
              echo'<span class="label label-warning">En Proceso</span>';
              elseif (remove_junk($val['data_solu']) === '1')
              echo '<span class="label label-info">Abierto</span>';
              elseif (remove_junk($val['name_tipo']) === '5')
              echo '<span class="label label-danger">Cerrado</span>';
              elseif (remove_junk($val['data_solu']) === '6')
              echo '<span class="label label-info">Editado</span>';
              elseif (remove_junk($val['data_solu']) === '7')
              echo '<span class="label label-danger">Revisar</span>';
              elseif (remove_junk($val['data_solu']) === '9')
              echo '<span class="label label-danger">Cerrado</span>';
              elseif (remove_junk($val['data_solu']) === '10')
              echo '<span class="label label-danger">Rechazado</span>';
              elseif (remove_junk($val['data_solu']) === 'Revisar')
              echo '<span class="label label-danger">*ERROR*</span>';
              elseif (remove_junk($val['data_solu']) === '3')
              echo '<span class="label label-danger">Error</span>';
              elseif (remove_junk($val['data_solu']) <> 'Otro')
              echo remove_junk($val['data_solu']);?>
            </td>
            <td class="text-center"><?php 
              if ($val['check_disable'] === '0' OR $val['check_disable'] === NULL)
              echo '<span class="label label-info">Disponible</span>';
              elseif ($val['check_disable'] === '1')
              echo '<span class="label label-danger">Eliminado</span>';
            ?></td>
            <?php //Funcion de Botones?>

            <td class="text-center">
              <?php if($usenc === '1' || $usenc === '2' || $usenc === '6'):?>
                <a href="Π-log_history?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="historial" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-calendar"></span></a>
                <?php if($val['check_asign'] === '1' || $val['check_asign'] === '2'):?>
                  <a href="Π-view_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                  <a href="Π-view_sub_history?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Vistas" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-eye-open"></span></a>
                <?php endif;?>
                <?php if($val['check_disable'] === '0' OR $val['check_disable'] === NULL):?>
                  <?php if($val['check_asign'] === '1'):?>
                    <?php if($val['data_solu'] <> '2' AND $val['data_solu'] <> '4' AND $val['data_solu'] <> '9' AND $val['data_solu'] <> '10'):?>
                      <?php if($vista === 'No'):?><a href="Π-perms_sub_doc?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs"  title="Sub-Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a><?php endif;?>
                    <a href="Π-reject_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-danger btn-xs"title="Rechazar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove-sign"></span></a>
                    <a href="Π-doc_attached_end?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
                    <?php endif;?>

                    <?php if($val['data_solu'] === '2'):?>
                      <a href="Π-doc_attached_end?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
                    <?php endif;?>

                    <?php elseif($val['check_asign'] === '0'):?>
                    <a href="Π-rev_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>
                <?php endif;?>
              <?php endif;?>

              <?php if($usenc === '3'): //Permiso Usuarios?>
                <?php if($val['check_disable'] === '0' OR $val['check_disable'] === NULL):?>
                  <?php if($val['check_asign'] === '1'):?>
                    <?php if($val['data_solu'] <> '2' AND $val['data_solu'] <> '4' AND $val['data_solu'] <> '9' AND $val['data_solu'] <> '10'):?>
                    <a href="Π-doc_attached_end?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
                    <?php endif;?>

                    <?php if($val['data_solu'] === '2'):?>
                      <a href="Π-doc_attached_end?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
                    <?php endif;?>

                    <?php if($val['data_solu'] === '4' || $val['data_solu'] === '9' || $val['data_solu'] === '10'):?>
                      <a href="Π-view_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                    <?php endif;?>


                    <?php elseif($val['check_asign'] === '0'):?>
                      <a href="Π-rev_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>
                <?php endif;?>
                
              <?php endif;?>
            </td>


          </tr>
				<?php } }else{?>
        <tr>
					<td colspan="15" align="center"><strong>No se Encontraron Resultados!</strong></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
  </div>
  </div>
</div>
</div>


<div class="row"><div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-inbox"></span>
        <span>Ultimos Archivos Solucionados</span>
      </strong>
      <div class="pull-right">
        <?php if($uaenc === '1' || $uaenc === '2' || $uaenc === '6'):?>
          <a class="btn btn-danger" href="Π-control_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        <?php endif;?>
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT id FROM pi_docs_perm a WHERE a.us_perm='$usdata' AND a.us_dept='$area' AND a.perm='1' AND a.active='1'");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT p.id,p.file_title,p.file_detail,p.us_add,a.us_perm,a.perm,a.first_mov,p.last_mov,p.check_disable,p.data_solu,p.data_flimit,p.check_asign,p.data_id_int,p.no_ofi_dep FROM pi_docs_perm a
        LEFT JOIN pi_docs_rc p ON p.id = a.sub_id
        WHERE a.us_perm='$usdata' AND data_solu IN ('4','9') AND check_asign IN ('1') AND a.us_dept='$area' AND a.perm='1' AND a.active='1' ORDER BY p.check_asign ASC,p.data_solu ASC,a.last_mov DESC limit 20"); 
      ?>
    <div>

    </div>
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
          <th class="text-center">#</th>
          <th class="text-center">Identificador:</th>
          <th class="text-center">No. Interno:</th>
          <th class="text-center">No. Oficio:</th>
          <th class="text-center">U.Ingresa:</th>
          <th class="text-center">F. Ingreso:</th>
          <th class="text-center">Limite:</th>
          <th class="text-center">Advertencia:</th>
          <th class="text-center">Vistas general:</th>
          <th class="text-center">Visto por mi:</th>
          <th class="text-center">Entrada:</th>
          <th class="text-center">Estado:</th>
          <th class="text-center">Archivo:</th>
          <th class="text-center" style="width: 15%;">Acciones:</th>
				</tr>
			</thead>
			<tbody>
				<?php $n=1; while($val = $result->fetch_assoc()){ $ecry_id = spec_cha_e($val['id']);
        ?>
          <tr>
            <td class="text-center"><?php echo count_id_1();?></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($val['file_title'])); ?></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($val['data_id_int'])); ?></td>
            <td class="text-center"><?php echo decri_d_form(remove_junk($val['no_ofi_dep'])); ?></td>
            <td class="text-center">
            <?php $a_see_users_2 = find_nameuser($val['us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>

            <td class="text-center"><?php echo read_dateofftime($val['data_flimit']);?></td>
            <?php if($val['data_solu'] <> '4' AND $val['data_solu'] <> '10'):?>
            <td class="text-center">
              <?php 
                if (dateofftime($val['data_flimit']) === NULL)         echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($val['data_flimit']) === '')       echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($val['data_flimit']) <= $fecha && dateofftime($val['data_flimit']) <= $fecha_1)  echo '<span class="label label-danger-2">Vencido</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha)   echo '<span class="label label-danger">Fecha Limite</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_2) echo '<span class="label label-warning">Vence en 1 Dia</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_3) echo '<span class="label label-warning">Vence en 2 Dias</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_4) echo '<span class="label label-warning">Vence en 3 Dias</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_5) echo '<span class="label label-warning">Vence en 4 Dias</span>';
                elseif (dateofftime($val['data_flimit']) === $fecha_6) echo '<span class="label label-warning">Vence en 5 Dias</span>';
                elseif (dateofftime($val['data_flimit']) <= $fecha_7)  echo '<span class="label label-warning">Vence en 6 Dias</span>';
                elseif (dateofftime($val['data_flimit']) <= $fecha_8)  echo '<span class="label label-ref">Vence en 7 Dias</span>';
                elseif (dateofftime($val['data_flimit']) >= $fecha && dateofftime($val['data_flimit']) <= $fecha_9)  echo '<span class="label label-success">En Tiempo</span>';
              ?>
            </td>
            <?php elseif($val['data_solu'] === '4' || $val['data_solu'] === '10'):?>
              <td class="text-center"><span class="label label-warning">N/A</span></td>
            <?php endif?>
            <td class="text-center">  <?php $views_count  = join_Π_sum_sub_views($val['id'],$area); foreach ($views_count as $vcount):  if ($vcount['views'] === NULL)  echo '0'; elseif ($vcount['views'] > '0') echo remove_junk($vcount['views']); endforeach;?></td>
            <td class="text-center">  <?php $views_count  = join_Π_sum_sub_my_views($val['id'],$area,$usdata); foreach ($views_count as $vcount):  if ($vcount['views'] === NULL)  echo '<span class="label label-danger">No</span>'; elseif ($vcount['views'] > '0') echo '<span class="label label-success">Si</span>'; endforeach;?></td>
            <td class="text-center"><?php 
              if ($val['check_asign'] === '0')echo '<span class="label label-info">Nuevo</span>';
              elseif ($val['check_asign'] === NULL)echo '<span class="label label-danger">Error</span>';
              elseif ($val['check_asign'] === '1')echo '<span class="label label-success">Aceptado</span>';
              elseif ($val['check_asign'] === '2')echo '<span class="label label-danger">Rechazado</span>';
              elseif ($val['check_asign'] === '3')echo '<span class="label label-danger">Eliminado</span>';
              ?>
            </td>
            <td class="text-center"><?php 
              if (remove_junk($val['data_solu']) === '4')
              echo'<span class="label label-success">Solucionado</span>';
              elseif (remove_junk($val['data_solu']) === '2')
              echo'<span class="label label-warning">En Proceso</span>';
              elseif (remove_junk($val['data_solu']) === '1')
              echo '<span class="label label-info">Abierto</span>';
              elseif (remove_junk($val['name_tipo']) === '5')
              echo '<span class="label label-danger">Cerrado</span>';
              elseif (remove_junk($val['data_solu']) === '6')
              echo '<span class="label label-info">Editado</span>';
              elseif (remove_junk($val['data_solu']) === '7')
              echo '<span class="label label-danger">Revisar</span>';
              elseif (remove_junk($val['data_solu']) === '9')
              echo '<span class="label label-danger">Cerrado</span>';
              elseif (remove_junk($val['data_solu']) === '10')
              echo '<span class="label label-danger">Rechazado</span>';
              elseif (remove_junk($val['data_solu']) === 'Revisar')
              echo '<span class="label label-danger">*ERROR*</span>';
              elseif (remove_junk($val['data_solu']) === '3')
              echo '<span class="label label-danger">Error</span>';
              elseif (remove_junk($val['data_solu']) <> 'Otro')
              echo remove_junk($val['data_solu']);?>
            </td>
            <td class="text-center"><?php 
              if ($val['check_disable'] === '0' OR $val['check_disable'] === NULL)
              echo '<span class="label label-info">Disponible</span>';
              elseif ($val['check_disable'] === '1')
              echo '<span class="label label-danger">Eliminado</span>';
            ?></td>
            <?php //Funcion de Botones?>

            <td class="text-center">
              <?php if($usenc === '1' || $usenc === '2' || $usenc === '6'):?>
                <a href="Π-log_history?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="historial" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-calendar"></span></a>
                <?php if($val['check_asign'] === '1' || $val['check_asign'] === '2'):?>
                  <a href="Π-view_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                  <a href="Π-view_sub_history?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Vistas" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-eye-open"></span></a>
                <?php endif;?>
                <?php if($val['check_disable'] === '0' OR $val['check_disable'] === NULL):?>
                  <?php if($val['check_asign'] === '1'):?>
                    <?php if($val['data_solu'] <> '2' AND $val['data_solu'] <> '4' AND $val['data_solu'] <> '9' AND $val['data_solu'] <> '10'):?>
                    <a href="Π-perms_sub_doc?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs"  title="Sub-Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                    <a href="Π-reject_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-danger btn-xs"title="Rechazar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove-sign"></span></a>
                    <a href="Π-doc_attached_end?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
                    <?php endif;?>

                    <?php if($val['data_solu'] === '2'):?>
                      <a href="Π-doc_attached_end?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
                    <?php endif;?>

                    <?php elseif($val['check_asign'] === '0'):?>
                    <a href="Π-rev_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>
                <?php endif;?>
              <?php endif;?>

              <?php if($usenc === '3'): //Permiso Usuarios?>
                <?php if($val['check_disable'] === '0' OR $val['check_disable'] === NULL):?>
                  <?php if($val['check_asign'] === '1'):?>
                    <?php if($val['data_solu'] <> '2' AND $val['data_solu'] <> '4' AND $val['data_solu'] <> '9' AND $val['data_solu'] <> '10'):?>
                    <a href="Π-doc_attached_end?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
                    <?php endif;?>

                    <?php if($val['data_solu'] === '2'):?>
                      <a href="Π-doc_attached_end?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
                    <?php endif;?>

                    <?php if($val['data_solu'] === '4' || $val['data_solu'] === '9' || $val['data_solu'] === '10'):?>
                      <a href="Π-view_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                    <?php endif;?>


                    <?php elseif($val['check_asign'] === '0'):?>
                      <a href="Π-rev_sub_attached?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>
                <?php endif;?>
                
              <?php endif;?>
            </td>
          </tr>
				<?php } ?>
			</tbody>
		</table>
  </div>
  </div>
</div>

</div>
















<?php include_once('layouts/footer.php'); ?>
