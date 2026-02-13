<?php //Configuracion y Datos
  //Configuracion de la Pagina
  $page_title = 'Control de Oficios';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Λ-a-data.php');
  page_require_level(9);
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>
<?php //Ventana Solicitudes Normales ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-th-list"></span>
      <span>Documentación Ingresada</span>
    </strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      <a href="Λ-control_sub_data_requests" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-download-alt"></span>Recibidos</a>
      <a href="Λ-search_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar</a>
      <a href="Λ-add_doc" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar</a>
    </div>
  </div>
  <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <?php //<th class="text-center" style="width: 1%;">Oficio:</th> ?>
            <th class="text-center" style="width: 10%;">No Interno:</th>
            <th class="text-center" style="width: 20%;">Nombre de documentación:</th>
            <th class="text-center" style="width: 10%;">Ingresa:</th>
            <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 20%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          
          <?php if(!$inhumation_o){?>
              <tr>
                <td colspan="13" align="center"><strong>No hay Archivos disponibles.</strong></td>
              </tr>
            <?php }else{?>
          <?php foreach ($inhumation_o as $inhum):?>
    
          <tr>
            <td class="text-center">  <?php echo count_id_1();?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_Λ($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php echo remove_junk($inhum['data_id_int']); ?></td>
            <td class="text-center">  <?php echo remove_junk($inhum['name_mod']); ?></td>
            <td class="text-center">  <?php $usadd = find_user_Λ($inhum['us_add']); foreach ($usadd as $usera): echo remove_junk($usera['usadd']); endforeach;?></td>
            <td class="text-center">  <?php echo read_date($inhum['first_mov']); ?></td>

            <td class="text-center">
              <span class="label label-warning">Pendiente de Liberar</span>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="Λ-view_reply_doc?data=<?php echo spec_cha_e($inhum['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            <?php if(remove_junk($inhum['us_add']) === $usfix): ?> 
              <a href="Λ-edit_doc?data=<?php echo spec_cha_e((int)$inhum['id']);?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <a href="Λ-delete_doc?data=<?php echo spec_cha_e(($inhum['id']));?>" class="btn btn-danger btn-xs"title="Inhabilitar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
              <?php if ($inhum['file_type_doc'] === '2'): // Boton Vista Subcidio/Oficios?>
              <a href="Λ-rev_data?data=<?php echo spec_cha_e($inhum['id']);?>" class="btn btn-accept btn-xs" title="Asignar Departamento" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-random"></span>
              </a>
              <?php endif; ?>
              <a href="Λ-reply_doc?data=<?php echo spec_cha_e($inhum['id']);?>" class="btn btn-accept btn-xs"title="Ver o Liberar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-flag"></span></a>
            <?php endif;?>
            <?php if(remove_junk($inhum['us_add']) <> $usfix): ?> 
              <a href="Λ-edit_doc?data=<?php echo spec_cha_e($inhum['id']);?>" class="btn btn-disabled btn-xs"  title="No es el usuario que agrego la solicitud." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-info-sign"></span></a>
            <?php endif;?>
            </td>
          </tr>

          <?php endforeach; ?>
          <?php } ?>
        </tbody>
      </table>
    </div>
</div></div></div>


<div class="row"><div  class="col-md-12"><div class="panel panel-default">
  <div class="panel-headingop clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span>
      <span>Archivos</span>
    </strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
    </div>   
    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $box_rem = $db->query
        ("SELECT DISTINCT id FROM l_cont_doc WHERE active ='".$condition."' AND us_add ='".$usfix."' AND doc_sol IN ('4') ORDER BY id DESC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query
        ("SELECT * FROM l_cont_doc a
        WHERE a.active ='".$condition."' AND us_add ='".$usfix."' AND doc_sol IN ('4') GROUP BY a.id DESC".$pages->limit."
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
        <?php //<th class="text-center" style="width: 10%;">Oficio:</th> ?>
        <th class="text-center" style="width: 10%;">No Interno:</th>
        <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
        <th class="text-center" style="width: 10%;">Ingresa:</th>
        <th class="text-center" style="width: 10%;">Area Asignada:</th>
        <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
        <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-eye-open" title="Cantidad de vistas de los Coordinadores" data-toggle="tooltip"></span></th>
        <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-send" title="Respuestas enviadas por los Coordinadores" data-toggle="tooltip"></span></th>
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
        <td class="text-center">  <?php echo count_id_2();?></td>
        <td class="text-center">  <?php echo remove_junk($val['data_id_int']); ?></td>
        <td class="text-center">  <?php echo remove_junk($val['name_mod']); ?></td>
        <td class="text-center">  <?php $usadd = find_user_Λ($val['us_add']); foreach ($usadd as $usera): echo remove_junk($usera['usadd']); endforeach;?></td>
        <td class="text-center">  <?php $area = find_area_Λ($val['dept_assign']); foreach ($area as $are): echo remove_junk($are['area_name']); endforeach;?></td>
        <td class="text-center">  <?php echo read_date($val['first_mov']); ?></td>
        <td class="text-center">  <?php $views_count  = join_Λ_sum_views($val['id']); foreach ($views_count as $vcount):  if ($vcount['views'] === NULL)  echo '0'; elseif ($vcount['views'] > '0') echo remove_junk($vcount['views']); endforeach;?></td>
        <td class="text-center">  <?php $reply_count  = join_Λ_sum_reply($val['id']); foreach ($reply_count as $rcount):  if ($rcount['reply'] === '0')   echo '0'; elseif ($rcount['reply'] > '0') echo remove_junk($rcount['reply']); endforeach;?></td>
        <td class="text-center" <?php //Funcion de Botones?>>
        <?php if ($rdocs['docs'] === '0'): // Mostrar si no hay Oficios?>
          <a href="Λ-edit_doc?data=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
        <?php endif; ?>
        <?php if ($rdocs['docs'] > '0'): // Mostrar si no hay Oficios?>
          <a class="btn btn-disabled btn-xs"  title="No se puede editar con oficios en la solicitud." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
        <?php endif; ?>
        <?php //  <a href="Λ-view_data?data=<X?php echo (int)$inhum['id'];?X>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>?>
        <?php if ($val['file_type_doc'] === '2'): // Boton Vista Subcidio/Oficios?>
          <a href="Λ-rev_data?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-accept btn-xs" title="Asignar Departamento" data-toggle="tooltip">
          <span class="glyphicon-btn-s glyphicon-random"></span>
          </a>
        <?php endif; ?>
        <a href="Λ-edit_doc?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
        <a href="Λ-rev_sub_data?data=<?php echo spec_cha_e($inhum['id']);?>" class="btn btn-accept btn-xs"title="Ver o Liberar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-flag"></span></a>
        </td>
			</tr>
			<?php } }else{?>
        <tr>
					<td colspan="13" align="center"><strong>No hay Archivos disponibles.</strong></td>
				</tr>
			<?php } ?>
		</tbody>
	</table>
</div></div></div>
<?php include_once('layouts/footer.php'); ?>
