<?php
  $page_title = 'Pendientes';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<div class="row"><div  class="col-md-12">
<div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-file"></span>
        <span>Datos de Boletas verificadas</span>
      </strong>
      <div class="pull-right">
        <a href="g-control_data" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar al inicio</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT id FROM g_table WHERE g_stat_v='1'");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT * FROM g_table WHERE g_stat_v='1' ORDER BY g_data_v DESC".$pages->limit." "); 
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
          <?php //<th class="text-center" style="width: 5%;">Marca Temp:</th> ?>
          <?php //<th class="text-center" style="width: 5%;">Correo</th>?>
          <th class="text-center" style="width: 5%;">El Cuerpo sera</th>
          <th class="text-center" style="width: 5%;">Finado</th>
          <?php //<th class="text-center" style="width: 5%;">Apellido paterno Finado</th>?>
          <?php //<th class="text-center" style="width: 5%;">Apellido materno Finado</th>?>
          <th class="text-center" style="width: 5%;">Situacion</th>
          <th class="text-center" style="width: 5%;">Fecha de Defuncion</th>
          <th class="text-center" style="width: 5%;">Certificado</th>
          <?php //<th class="text-center" style="width: 5%;">Foto</th> ?>
          <?php //<th class="text-center" style="width: 5%;">Nombre Familiar</th>?>
          <?php //<th class="text-center" style="width: 5%;">Apellido Paterno</th>?>
          <?php //<th class="text-center" style="width: 5%;">Apellido Materno</th>?>
          <?php //<th class="text-center" style="width: 5%;">Telefono</th>?>
          <?php //<th class="text-center" style="width: 5%;">Comentarios</th>?>
          <?php //<th class="text-center" style="width: 5%;">Termino 1</th>?>
          <?php //<th class="text-center" style="width: 5%;">Termino 2</th>?>
          <?php //<th class="text-center" style="width: 5%;">Parentesco</th>?>
          <th class="text-center" style="width: 5%;">Fecha Verificado</th>
          <th class="text-center" style="width: 5%;">Tipo</th>
          <th class="text-center" style="width: 10%;">Botones</th>
				</tr>
			</thead>
			<tbody>
				<?php if($pages->items_total>0){$n=1; while($val = $result->fetch_assoc()){ 
          $ecry_id = spec_cha_e($val['id']);
        ?>
				<tr>
          <td class="text-center">  <?php echo count_id();?></td>
          <?php //<td class="text-center"><X?php echo remove_junk($val['g_m_temp']); ?X></td> ?>
          <?php //<td class="text-center"><?php echo remove_junk($val['g_mail']);?x></td> ?>
          <td class="text-center"><?php echo remove_junk($val['g_tinhu']);?></td>
          <td class="text-center"><?php echo remove_junk($val['g_name_f']);?> <?php echo remove_junk($val['g_appat_f']);?> <?php echo remove_junk($val['g_apmat_f']);?></td>
          <td class="text-center"><?php echo remove_junk($val['g_marital_f']);?></td>
          <td class="text-center"><?php echo date("d/m/Y", strtotime($val["g_date_def"]));?></td>
          <td class="text-center"><?php echo remove_junk($val['g_cert']);?></td>
          <?php //<td class="text-center"><x?php echo remove_junk($val['g_photo']);?x></td>?>
          <?php //<td class="text-center"><?php echo remove_junk($val['g_name']);?x> <x?php echo remove_junk($val['g_appat']);?x> <x?php echo remove_junk($val['g_apmat']);?x></td>?>
          <?php //<td class="text-center"><x?php echo remove_junk($val['g_phone']);?x></td>?>
          <?php //<td class="text-center"><x?php echo remove_junk($val['g_coment']);?x></td>?>
          <?php //<td class="text-center"><x?php echo remove_junk($val['g_term_1']);?x></td>?>
          <?php //<td class="text-center"><x?php echo remove_junk($val['g_term_2']);?x></td>?>
          <?php //<td class="text-center"><x?php echo remove_junk($val['g_relationship']);?x></td>?>
          <td class="text-center"><?php echo read_date($val['g_data_v']);?></td>
          <td class="text-center"><?php if($val['g_transfer'] === '0')  {echo 'Normal';} elseif(is_null($val['g_transfer']))  {echo 'Normal';} elseif($val['g_transfer'] === '1'){echo 'Traslado';}?></td>
          <td class="text-center" <?php //Funcion de Botones?>>
          <?php if ($rdocs['docs'] === '0'): // Mostrar si no hay Oficios?>
          <a href="Δ-edit_doc?id=<?php echo $ecry_id;?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <?php endif; ?>
          <?php if ($rdocs['docs'] > '0'): // Mostrar si no hay Oficios?>
          <a class="btn btn-disabled btn-xs"  title="No se puede editar con oficios en la solicitud." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <?php endif; ?>
          <a href="g-view_doc_local?data=<?php echo $ecry_id;?>" class="btn btn-accept btn-xs" title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
          
          <?php  if($vista === 'x'): ?>
          <a href="g-edit_data?data=<?php echo $ecry_id;?>" class="btn btn-warning btn-xs" title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <a href="g-data_print?data=<?php echo $ecry_id;?>" type="submit" name="submitsol" class="btn btn-primary" target="_blank" title="Imprimir Boleta" data-toggle="tooltip"><span class="glyphicon-btn-xl glyphicon-print"></span></a>
          <?php  endif ?>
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