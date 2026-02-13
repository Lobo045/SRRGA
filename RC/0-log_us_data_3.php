<?php
  $page_title = 'Log Usuarios';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(3);
  $user         = current_user();
  $area         = remove_junk(ucfirst($user['user_dept']));
  $logs = log_table_us($condition);
  $date = make_date(); //Fecha
  $date_1 = date('Y-m-d', strtotime($fecha. '-0 day -1 month -0 Year'));
  $date_2 = date('Y-m-d', strtotime($fecha. '-0 day -0 month -0 Year'));
  $date_spec_1 = date("Y-m", strtotime($date_1));
  $date_spec_2 = date("Y-m", strtotime($date_2));
?>

<?php 
  // Acceso
    if ($area === '1')  //Sistemas
    {
    echo'';
    }
    elseif ($area <> '1')
    {
      $session->msg('d','No cuenta con el permiso para esta pagina.');
      redirect('home',false);
    }
?>

<?php include_once('layouts/header.php'); ?>

<div class="row"><div  class="col-md-12"><div class="panel panel-default">
  <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-user"></span><span>Usuarios por IP De los meses <?php echo date_mouth($date_1);?> y <?php echo date_mouth($date_2);?></span></strong>
    <div class="pull-right">
    </div>
  </div>
              
  <div class="panel-body">
    <hr>
      <form method="get" action="<?php echo pathinfo($_SERVER['PHP_SELF'], PATHINFO_FILENAME);?>" class="form-inline">
        <h4>Seleccionar IP</h4><select name="RC" onchange="submit()" class="form-control">
        <option>Seleccionar:</option>
        <?php
          $Continentqry   =   $db->query("SELECT DISTINCT l.ip AS ip FROM user_log l LEFT JOIN users u ON u.id = l.id_user WHERE l.last_mov BETWEEN '".$date_spec_1."-01 00:00:00' AND '".$date_spec_2."-31 23:59:59' ORDER BY INET_ATON(l.ip) ASC");
          while($crow = $Continentqry->fetch_assoc()) {
          echo "<option";
          if(isset($_REQUEST['RC']) and $_REQUEST['RC']==$crow['ip']) echo ' selected="selected"';
          echo ">{$crow['ip']}</option>\n";}
        ?>
        </select>
        </form>
        <hr>
      <?php
        if(isset($_REQUEST['RC'])) {
          $condition		=	"";
          if(isset($_GET['RC']) and $_GET['RC']!="")
          {$condition .= "AND l.ip ='".$_GET['RC']."' AND l.last_mov BETWEEN '".$date_spec_1."-01 00:00:00' AND '".$date_spec_2."-31 23:59:59'";}
          //Main query
          $pages = new Paginator;
          $pages->default_ipp = 10;
          $sql_forms = $db->query("SELECT l.ip FROM user_log l LEFT JOIN users u ON u.id = l.id_user WHERE 1 ".$condition." ORDER BY l.ip DESC");
          $pages->items_total = $sql_forms->num_rows;
          $pages->mid_range = 9;
          $pages->paginate();	     
          $result	=	$db->query("SELECT l.id,l.log,u.username,o.os_name,b.brow_name,l.ip, l.last_mov FROM user_log l LEFT JOIN users u ON u.id = l.id_user LEFT JOIN os_list o ON o.id = l.os_log LEFT JOIN brow_list b ON b.id = l.bro_log WHERE 1 ".$condition." ORDER BY l.last_mov DESC ".$pages->limit." ");
        }
      ?>
      <div>
      <?php if($pages->items_total > 0) { ?>
      <?php echo $pages->display_pages();?>
      <?php echo $pages->display_items_per_page();?>
      <?php echo $pages->display_jump_menu(); ?>
      <?php }?>
  </div>
		
	<table class="table table-bordered table-striped">
		<thead>
			<tr>
        <th class="text-center" style="width: 1%;">No:</th>
        <th class="text-center" style="width: 5%;">Usuario:</th>
        <th class="text-center" style="width: 10%;">Log:</th>
        <th class="text-center" style="width: 5%;">Sistema:</th>
        <th class="text-center" style="width: 3%;">Navegador:</th>
        <th class="text-center" style="width: 5%;">IP:</th>
        <th class="text-center" style="width: 5%;">Fecha de Movimiento:</th>
			</tr>
		</thead>
		<tbody>
			<?php if($pages->items_total>0){$n = 1; while($val  =   $result->fetch_assoc()){ ?>
        <tr>
          <td class="text-center"><?php echo count_id();?></td>
          <td class="text-center"> <?php echo mb_strtoupper($val['username']); ?></td>
          <td class="text-center"> <?php echo mb_strtoupper($val['log']); ?></td>
          <td class="text-center"> <?php echo mb_strtoupper($val['os_name']); ?></td>
          <td class="text-center"> <?php echo mb_strtoupper($val['brow_name']); ?></td>
          <td class="text-center"> <?php echo mb_strtoupper($val['ip']); ?></td>
          <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
        </tr>
			<?php } }else{?>
        <tr>
					<td colspan="12" align="center"><strong>No se Encontraron Resultados!</strong></td>
				</tr>
			<?php } ?>
		</tbody>
	</table> 

</div></div></div>

  <?php include_once('layouts/footer.php'); ?>
