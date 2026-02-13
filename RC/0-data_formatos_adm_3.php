<?php
  $page_title = 'DATA';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user   = current_user();
  $uaenc  = remove_junk(ucfirst($user['user_enc']));
  $usfix  = remove_junk(ucfirst($user['id']));
  $config = find_by_id('user_conf',$usfix);
  $select = $_GET['select'];
  $depto  = remove_junk(ucfirst($user['user_dept']));
  $info   = '1';
?>

<?php include_once('layouts/header.php'); ?>
  
<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-heading">
    <strong>
    <span class="glyphicon-panel glyphicon-inbox"></span>
    <span>Control de Entrega de Logs</span>
    </strong>
    <div id="botton-right">
    <a href="0-data_formatos_adm" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
    </div>
    </div>
                  
    <div class="panel-body">
    <div class="col-md-12">
    <hr>
    <form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
    <select name="Log" onchange="submit()" class="form-control">
    <option>Seleccione Log</option>
    <?php $Continentqry   =   $db->query
    ('SELECT DISTINCT a.name_log
      FROM rc_log_alm a
      ORDER BY a.name_log DESC');
      while($crow = $Continentqry->fetch_assoc()) 
        {
        echo "<option";
        if(isset($_REQUEST['Log']) and $_REQUEST['Log']==$crow['name_log']) echo ' selected="selected"';
        echo ">{$crow['name_log']}</option>\n";
        }
      ?>
      </select>
      </form>
      <hr>
	    <?php
      if(isset($_REQUEST['Log'])) {
        $condition		=	"";
        if(isset($_GET['Log']) and $_GET['Log']!="")
        {
          $condition		.=	"a.name_log='".$_GET['Log']."'";
        }
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query
        ("SELECT DISTINCT a.id_log
          FROM rc_log_alm a
          WHERE ".$condition."
          ORDER BY a.name_log DESC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query
        ("SELECT a.id_log,a.id_code,a.page_log,a.table_log,a.name_gene,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'uslog',s.name_tipo AS 'sta_rem',s.label_type,a.first_mov_data,a.last_log
          FROM rc_log_alm a
          LEFT JOIN users u ON u.id = a.us_log
          LEFT JOIN rc_status_delivery s ON s.id = a.solu_entr
          WHERE ".$condition."
          ORDER BY a.id_log DESC".$pages->limit."
          "); 
      }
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
          <th class="text-center" style="width: 1%;">N.o:</th>
          <th class="text-center" style="width: 1%;">identificador:</th>
          <th class="text-center" style="width: 10%;">Pagina:</th>
          <th class="text-center" style="width: 10%;">Tabla:</th>
          <th class="text-center" style="width: 20%;">Datos:</th>
          <th class="text-center" style="width: 1%;">Estado:</th>
          <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
          <th class="text-center" style="width: 10%;">Fecha Log:</th>
          <th class="text-center" style="width: 10%;">Usuario:</th>
				</tr>
			</thead>
			<tbody>
				<?php 
          if($pages->items_total>0){
          $n  =   1;
          while($val = $result->fetch_assoc()){ 
				?>
				<tr>
					<td class="text-center"><?php echo $n++; ?></td>
          <td class="text-center"><?php echo remove_junk($val['id_log']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['id_code']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['page_log']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['table_log']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['name_gene']); ?></td>
          <td class="text-center"><span class="label <?php echo $val['label_type'];?>"><?php echo $val['sta_rem'];?></span></td>
          <td class="text-center"><?php echo date_dayabc($val['first_mov_data']); ?> <?php echo read_date($val['first_mov_data']); ?></td>
          <td class="text-center"><?php echo date_dayabc($val['last_log']); ?> <?php echo read_date($val['last_log']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['uslog']); ?></td>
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
    </div>

    </div>





<?php include_once('layouts/footer.php'); ?>
