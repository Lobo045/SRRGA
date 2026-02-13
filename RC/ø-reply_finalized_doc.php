<?php
  $page_title = 'Finalizados';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));

  $place_equip = $_REQUEST['RC'];
  $inhumation_f = table_all_ø('va_doc',10);

?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-level-up"></span>
      <span>Documentos Finalizados</span>
    </strong>
    <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a href="ø-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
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
      ("SELECT DISTINCT id FROM va_doc WHERE ofi_ans = 10 ORDER BY fist_mov DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT * FROM va_doc a WHERE ofi_ans = 10 GROUP BY a.last_mov DESC".$pages->limit."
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
            <?php //<th class="text-center" style="width: 1%;">Oficio:</th> ?>
            <th class="text-center" style="width: 10%;">Ingresa:</th>
            <!-- <th class="text-center" style="width: 1%;">Tipo:</th> -->
            <th class="text-center" style="width: 20%;">Persona(s):</th>
            <th class="text-center" style="width: 20%;">Creado:</th>
            <!-- <th class="text-center" style="width: 10%;">Ingresa:</th> -->
          <?php if($vista === 'Si'):?>
            <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
          <?php endif;?>

            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 20%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          				<?php 
          if($pages->items_total>0){
          $n  =   1;
          while($val = $result->fetch_assoc()){ 
				?>

            <?php $user_in = find_user_ø(remove_junk($val['id_user'])) ?>
          <tr>
            <td class="text-center">  <?php echo remove_junk($val['id'])?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_ø($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php print_r($user_in[0]['name']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['ofi_per']); ?></td>

            <td class="text-center">  <?php echo remove_junk($val['fist_mov']); ?></td>
            <!-- <td class="text-center">  <?php echo remove_junk($val['data_id_int']); ?></td> -->
          <?php if($vista === 'Si'):?>
            <td class="text-center">  <?php echo read_date($val['first_mov']); ?></td>
          <?php endif;?>
            <td class="text-center">
              <span class="label label-warning">Finalizado</span>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="ø-finalized_doc?data=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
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