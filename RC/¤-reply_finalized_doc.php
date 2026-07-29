<?php
  $page_title = 'Finalizados';
  require_once('includes/load.php');
  
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));

  $place_equip = $_REQUEST['RC'];
  $inhumation_f = ¤_table_all(1);

  $search = isset($_GET['search']) ? $db->escape(trim($_GET['search'])) : '';
  $where  = $search !== '' ? "AND (a.curp LIKE '%{$search}%' OR a.acta LIKE '%{$search}%' OR a.nom LIKE '%{$search}%' OR a.ap_pat LIKE '%{$search}%' OR a.ap_mat LIKE '%{$search}%')" : '';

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
      <!-- <a href="ø-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a> -->
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
    </div>   

    <div class="panel-body">

    <form method="get" action="" class="form-inline" style="margin-bottom:12px;">
      <div class="input-group" style="max-width:350px;">
        <input type="text" name="search" class="form-control" placeholder="Buscar por CURP, acta o nombre..." value="<?php echo htmlspecialchars($search); ?>">
        <span class="input-group-btn">
          <button class="btn btn-primary" type="submit" hidden></button>
          <?php if($search !== ''): ?>
          <a href="¤-reply_finalized_doc" class="btn btn-default" title="Limpiar"><span class="glyphicon glyphicon-remove"></span></a>
          <?php endif; ?>
        </span>
      </div>
    </form>

    <?php
      $condition		.=	"1";
      $area  = remove_junk(ucfirst($user['user_dept']));
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id FROM rc_jucio a WHERE a.time_type = 1 {$where} ORDER BY a.last_move DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();
      $result	=	$db->query
      ("SELECT * FROM rc_jucio a WHERE a.time_type = 1 {$where} GROUP BY a.last_move DESC".$pages->limit."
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
            <th class="text-center">No:</th>
            <th class="text-center">No. Acta:</th>
            <th class="text-center">Tipo de Acto:</th>
            <th class="text-center">CURP:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Fecha de Registro:</th>
            <th class="text-center">Fecha de registo(Acto):</th>
            <th class="text-center">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          				<?php 
          if($pages->items_total>0){
          $n  =   1;
          while($val = $result->fetch_assoc()){ 
            $user_info = ¤_lookup_user_by_id($val['id_user_reg']);
            $user_name =  $user_info[0]['name'].' '.$user_info[0]['ap_pat'].' '.$user_info[0]['ap_mat'];
				?>
          <tr>
            <td class="text-center">  <?php echo remove_junk($val['id'])?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_ø($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center"> <?php echo remove_junk($val['acta']);?></td>

            <td class="text-center">
              <?php 
                if (remove_junk($val['acto']) === '1')
                echo '<span class="label label-info">Nacimiento</span>';
                elseif (remove_junk($val['acto']) === '2' || remove_junk($val['acto']) === '7')
                echo '<span class="label label-warning">Matrimonio</span>';
                elseif (remove_junk($val['acto']) === '3')
                echo '<span class="label label-danger">Divorcio</span>';
                elseif (remove_junk($val['acto']) === '4')
                echo '<span class="label label-info">Defuncion</span>';
                elseif (remove_junk($val['acto']) === '5')
                echo '<span class="label label-warning">Reconociminetos</span>';
              ?>
            </td>

            <td class="text-center"> <?php echo remove_junk($val['curp']);?></td>

            <td class="text-center"> <?php echo remove_junk($val['nom'])." ".remove_junk($val['ap_pat'])." ".remove_junk($val['ap_mat']);?></td>
            <td class="text-center"> <?php print_r($user_name);?></td>
            <td class="text-center"> <?php echo remove_junk($val['last_move']);?></td>
            <td class="text-center"> <?php echo remove_junk($val['fech_reg']);?></td>
            <td class="text-center" <?php //Funcion de Botones?>>

              <a href="¤-view_begin?id=<?php echo ((int)remove_junk($val['id']));?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-eye-open"></span>
              </a>

              <a href="¤-view_doc?select_type=1&id=<?php echo ((int)remove_junk($val['id']));?>" class="btn btn-info btn-xs"title="Ver documentos" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-file"></span>
              </a>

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