<?php
  $page_title = 'Log';
  require_once('includes/load.php');
  include_once('layouts/header.php');

  page_require_level(9);
  $data_id  = $_GET['data'];
  $id_decry = spec_cha_d($data_id);
  $user     = current_user();
  $area     = remove_junk(ucfirst($user['user_dept']));
?>


<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php if($area === '1'):?>
<div class="row"><div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-file"></span>
        <span>Logs</span>
      </strong>
      <div class="pull-right">
        <a href="32-data_log_mod_a" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT id FROM 32_log_edit a WHERE a.sub_id='$id_decry'AND active='1'");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT * FROM 32_log_edit a 
        WHERE a.sub_id='$id_decry' AND a.active='1' ORDER BY a.last_mov DESC".$pages->limit." "); 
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
          <th class="text-center">Identificador</th>
          <th class="text-center">Usuario que Modifica</th>

          <th class="text-center">Ultimo Movimiento</th>
          <th class="text-center">Acciones:</th>
				</tr>
			</thead>
			<tbody>
				<?php if($pages->items_total>0){$n=1; while($val = $result->fetch_assoc()){$ecry_id = spec_cha_e($val['id']);?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"> <?php echo remove_junk($val['id']); ?></td>
            <td class="text-center"><?php $a_see_users_2 = find_nameuser($val['us_mod']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?></td>
            <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
           

            <td class="text-center">
            <a href="32-view_data_log_mod?data=<?php echo spec_cha_e((int)$val['sub_id']);?>&data_2=<?php echo spec_cha_e($val['last_mov']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
            </a>
          </td>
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
