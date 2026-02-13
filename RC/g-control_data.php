<?php
  $page_title = 'Pendientes';
  require_once('includes/load.php');
  require_once(LIB_PATH_INC.'connect_2.php');
  require_once(LIB_PATH_INC.'database-2.php');
  page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $g_area  = remove_junk(ucfirst($user['user_dept']));
?>

 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<?php include_once('layouts/header.php'); ?>


<?php if ($g_area === 'x'): // No Mostrar?>
<div class="row"><div  class="col-md-12">
<div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-file"></span>
        <span>Datos de Boletas</span>
      </strong>
      <div class="pull-right">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span> Regresar</a>
        <a href="g-control_data_local" class="btn btn-accept"title="datos validados" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span> Validados</a>
        <a href="g-add_data" class="btn btn-info"title="Agregar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-plus-sign"></span> Agregar</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span> Recargar Datos</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db_2->query("SELECT DISTINCT id FROM servi559_registrocivil.g_table");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db_2->query("SELECT * FROM servi559_registrocivil.g_table ORDER BY id DESC".$pages->limit." "); 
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
          <?php //<th class="text-center" style="width: 5%;">Correo</th> ?>
          <th class="text-center" style="width: 5%;">El Cuerpo sera</th>
          <th class="text-center" style="width: 5%;">Finado</th>
          <?php //<th class="text-center" style="width: 5%;">Apellido paterno Finado</th>?>
          <?php //<th class="text-center" style="width: 5%;">Apellido materno Finado</th>?>
          <th class="text-center" style="width: 5%;">Situacion</th>
          <th class="text-center" style="width: 5%;">Fecha de Defuncion</th>
          <th class="text-center" style="width: 5%;">Certificado</th>
          <?php //<th class="text-center" style="width: 5%;">Foto</th> ?>
          <th class="text-center" style="width: 5%;">Nombre Familiar</th>
          <?php //<th class="text-center" style="width: 5%;">Apellido Paterno</th>?>
          <?php //<th class="text-center" style="width: 5%;">Apellido Materno</th>?>
          <?php //<th class="text-center" style="width: 5%;">teléfono</th>?>
          <?php //<th class="text-center" style="width: 5%;">Comentarios</th>?>
          <?php //<th class="text-center" style="width: 5%;">Termino 1</th>?>
          <?php //<th class="text-center" style="width: 5%;">Termino 2</th>?>
          <th class="text-center" style="width: 5%;">Parentesco</th>
          <th class="text-center" style="width: 10%;">Botones</th>
				</tr>
			</thead>
			<tbody>
				<?php if($pages->items_total>0){$n=1; while($val_2 = $result->fetch_assoc()){?>
				<tr>
        <?php 
          $validate_data  = find_by_id('g_table',(int)$val_2['id']);  $data_v = $validate_data['id'];
          $ecry_id = spec_cha_e($val_2['id']);?>
          <?php if (empty($data_v)): // Mostrar si no se encuentra el dato?> 
          <td class="text-center">  <?php echo count_id();?></td>
          <?php //<td class="text-center"><X?php echo remove_junk($val_2['g_m_temp']); ?X></td> ?>
          <?php //<td class="text-center"><?php echo remove_junk_2($val_2['g_mail']);?x></td>?>
          <td class="text-center"><?php echo remove_junk_2($val_2['g_tinhu']);?></td>
          <td class="text-center"><?php echo remove_junk_2($val_2['g_name_f']);?> <?php echo remove_junk_2($val_2['g_appat_f']);?> <?php echo remove_junk_2($val_2['g_apmat_f']);?></td>
          <td class="text-center"><?php echo remove_junk_2($val_2['g_marital_f']);?></td>
          <td class="text-center"><?php echo date("d/m/Y", strtotime($val_2["g_date_def"]));?></td>
          <td class="text-center"><?php echo remove_junk_2($val_2['g_cert']);?></td>
          <?php //<td class="text-center"><x?php echo remove_junk($val_2['g_photo']);?x></td>?>
          <td class="text-center"><?php echo remove_junk_2($val_2['g_name']);?> <?php echo remove_junk_2($val_2['g_appat']);?> <?php echo remove_junk_2($val_2['g_apmat']);?></td>
          <?php //<td class="text-center"><x?php echo remove_junk($val_2['g_phone']);?x></td>?>
          <?php //<td class="text-center"><x?php echo remove_junk($val_2['g_coment']);?x></td>?>
          <?php //<td class="text-center"><x?php echo remove_junk($val_2['g_term_1']);?x></td>?>
          <?php //<td class="text-center"><x?php echo remove_junk($val_2['g_term_2']);?x></td>?>
          <td class="text-center"><?php echo remove_junk_2($val_2['g_relationship']);?></td>
          <td class="text-center" <?php //Funcion de Botones?>>
          <?php if ($rdocs['docs'] === '0'): // Mostrar si no hay Oficios?>
          <a href="Δ-edit_doc?id=<?php echo $ecry_id;?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <?php endif; ?>
          <?php if ($rdocs['docs'] > '0'): // Mostrar si no hay Oficios?>
          <a class="btn btn-disabled btn-xs"  title="No se puede editar con oficios en la solicitud." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <?php endif; ?>
          <a href="g-generate_doc?data=<?php echo $ecry_id;?>" class="btn btn-info btn-xs"title="ver datos" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>

          <?php if (empty($data_v)): // Mostrar si no se encuentra el dato?> 
          <a href="g-validate_data?data=<?php echo $ecry_id;?>" class="btn btn-accept btn-xs"title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s  glyphicon-check"></span></a>
          <?php endif; ?>

          <?php if (isset($data_v)): // Mostrar si no se encuentra el dato?> 
            <a class="btn btn-disabled btn-xs"  title="La solicitud ya se encuentra Validada, para imprimir o Editar ingrese en Validados." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
          <?php endif; ?>
          <?php // <a href="g-data_print?data=<x?php echo $ecry_id;?x>" type="submit" name="submitsol" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span></a>?>
          </td>
				</tr>
        <?php endif; ?>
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
</div></div>
<?php endif ?>

<div class="row"><div  class="col-md-12">
<div class="panel panel-default"> 
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-file"></span>
        <span>Datos de Boletas</span>
      </strong>
      <div class="pull-right">
        <a href="g-control_data_local" class="btn btn-accept"title="datos validados" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span> Validados</a>

        <?php if ($g_area === '1'): // Mostrar si es informatica?> 
          <a href="g-control_data_local_inv" class="btn btn-danger"title="Datos Rechazados por Duplicados, Pruebas, Etc" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span> Rechazados</a>
        <?php endif ?>

        <a href="g-add_data" class="btn btn-info"title="Agregar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-plus-sign"></span> Agregar</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span> Recargar Datos</a>
      </div>
    </div>   

    <?php if ($vista === 'X'):?>
    <link rel="stylesheet" href="libs/css/style.css">
      <script src="libs/js/script.js" defer></script>
      <div class="popup">
      <div class="icon"><i class=""></i></div>
      <div class="details"><h2 class="title"></h2><p class="desc"></p><?php //<button class="reconnect">Verificar</button> ?>
      </div>
      </div>
    
    <?php endif ?>

    
<?php if ($msg_data_error <> '1'):?>

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db_2->query("SELECT DISTINCT id FROM servi559_registrocivil.g_table");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db_2->query("SELECT * FROM servi559_registrocivil.g_table ORDER BY id DESC "); 
      ?>
    <div>

    </div>

		<table class="table table-bordered table-striped">
			<thead>
				<tr>
          <th class="text-center" style="width: 1%;">#</th>
          <?php //<th class="text-center" style="width: 5%;">Marca Temp:</th> ?>
          <?php //<th class="text-center" style="width: 5%;">Correo</th> ?>
          <th class="text-center" style="width: 5%;">El Cuerpo sera</th>
          <th class="text-center" style="width: 5%;">Finado</th>
          <?php //<th class="text-center" style="width: 5%;">Apellido paterno Finado</th>?>
          <?php //<th class="text-center" style="width: 5%;">Apellido materno Finado</th>?>
          <th class="text-center" style="width: 5%;">Situacion</th>
          <th class="text-center" style="width: 5%;">Fecha de Defuncion</th>
          <th class="text-center" style="width: 5%;">Certificado</th>
          <?php //<th class="text-center" style="width: 5%;">Foto</th> ?>
          <th class="text-center" style="width: 5%;">Nombre Familiar</th>
          <?php //<th class="text-center" style="width: 5%;">Apellido Paterno</th>?>
          <?php //<th class="text-center" style="width: 5%;">Apellido Materno</th>?>
          <?php //<th class="text-center" style="width: 5%;">teléfono</th>?>
          <?php //<th class="text-center" style="width: 5%;">Comentarios</th>?>
          <?php //<th class="text-center" style="width: 5%;">Termino 1</th>?>
          <?php //<th class="text-center" style="width: 5%;">Termino 2</th>?>
          <th class="text-center" style="width: 5%;">Parentesco</th>
          <th class="text-center" style="width: 5%;">Situación</th>
          <th class="text-center" style="width: 10%;">Botones</th>
				</tr>
			</thead>
			<tbody>
				<?php if($pages->items_total>0){$n=1; while($val_2 = $result->fetch_assoc()){?>
				<tr>
        <?php $validate_data  = find_by_id('g_table',(int)$val_2['id']);  $data_v = $validate_data['id'];
          $ecry_id = spec_cha_e($val_2['id']);?>
          <?php if (empty($data_v)): // Mostrar si no se encuentra el dato?> 
          <td class="text-center">  <?php echo count_id();?></td>
          <?php //<td class="text-center"><X?php echo remove_junk($val_2['g_m_temp']); ?X></td> ?>
          <?php //<td class="text-center"><?php echo remove_junk_2($val_2['g_mail']);?x></td> ?>
          <td class="text-center"><?php echo remove_junk_2($val_2['g_tinhu']);?></td>
          <td class="text-center"><?php echo remove_junk_2($val_2['g_name_f']);?> <?php echo remove_junk_2($val_2['g_appat_f']);?> <?php echo remove_junk_2($val_2['g_apmat_f']);?></td>
          <td class="text-center"><?php echo remove_junk_2($val_2['g_marital_f']);?></td>
          <td class="text-center"><?php echo date("d/m/Y", strtotime($val_2["g_date_def"]));?></td>
          <td class="text-center"><?php echo remove_junk_2($val_2['g_cert']);?></td>
          <?php //<td class="text-center"><x?php echo remove_junk($val_2['g_photo']);?x></td>?>
          <td class="text-center"><?php echo remove_junk_2($val_2['g_name']);?> <?php echo remove_junk_2($val_2['g_appat']);?> <?php echo remove_junk_2($val_2['g_apmat']);?></td>
          <?php //<td class="text-center"><x?php echo remove_junk($val_2['g_phone']);?x></td>?>
          <?php //<td class="text-center"><x?php echo remove_junk($val_2['g_coment']);?x></td>?>
          <?php //<td class="text-center"><x?php echo remove_junk($val_2['g_term_1']);?x></td>?>
          <?php //<td class="text-center"><x?php echo remove_junk($val_2['g_term_2']);?x></td>?>
          <td class="text-center"><?php echo remove_junk_2($val_2['g_relationship']);?></td>
          
          <?php if (empty($data_v)): // Mostrar si no se encuentra el dato?>
          <td class="text-center"><span class="label label-info">Nuevo</span></td>
          <?php endif; ?>

          <?php if (isset($data_v)): // Mostrar si no se encuentra el dato?>
          <td class="text-center"><span class="label label-success">Validado</span></td>
          <?php endif; ?>

          <td class="text-center" <?php //Funcion de Botones?>>
          <?php if ($rdocs['docs'] === '0'): // Mostrar si no hay Oficios?>
          <a href="Δ-edit_doc?id=<?php echo $ecry_id;?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <?php endif; ?>
          <?php if ($rdocs['docs'] > '0'): // Mostrar si no hay Oficios?>
          <a class="btn btn-disabled btn-xs"  title="No se puede editar con oficios en la solicitud." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <?php endif; ?>
          <a href="g-generate_doc?data=<?php echo $ecry_id;?>" class="btn btn-info btn-xs"title="ver datos" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>

          <?php if (empty($data_v)): // Mostrar si no se encuentra el dato?> 
            <a href="g-validate_data?data=<?php echo $ecry_id;?>" class="btn btn-accept btn-xs"title="Revisar y validar la documentación" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
          
            <?php if ($g_area === '1'): // Mostrar si es informatica?> 
            <a href="g-invalidate_data?data=<?php echo $ecry_id;?>" class="btn btn-danger btn-xs"title="Rechazar la documentación" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
            <?php endif; ?>
          <?php endif; ?>

          <?php if (isset($data_v)): // Mostrar si no se encuentra el dato?> 
            <a class="btn btn-disabled btn-xs"  title="La solicitud ya se encuentra Validada, para imprimir o Editar ingrese en Validados." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
          <?php endif; ?>
          <?php // <a href="g-data_print?data=<x?php echo $ecry_id;?x>" type="submit" name="submitsol" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span></a>?>
          </td>
				</tr>
        <?php endif; ?>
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



<?php endif ?>

<?php if ($msg_data_error === '1'):?>
<table class="table table-bordered table-striped">
	<thead>

	</thead>
	<tbody>
    <tr>
			<td colspan="15" align="center"><strong>Error de conexión remota, favor de contactar a informatica</strong>
      </td>
		</tr>
	</tbody>
</table> 
<?php endif ?>


<?php include_once('layouts/footer.php'); ?>