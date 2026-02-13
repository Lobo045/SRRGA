<?php
  $page_title = 'Log Llamadas por Fecha';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(3);

?>
<?php include_once('layouts/header.php'); ?>

<div class="row"><div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-earphone"></span>
        <span>Registro Ingreso de Llamadas</span>
      </strong>
      <div class="pull-right">
        <a href="" class="btn btn-primary">.</a>
      </div>
    </div>         
<div class="panel-body">
  <div class="col-md-12">
    <hr>
      <form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
      <h4>Seleccionar Fecha Log</h4>
        <select name="RC" onchange="submit()" class="form-control">
          <option>Seleccionar Fecha</option>
          <?php
            $Continentqry   =   $db->query('SELECT DISTINCT DATE_FORMAT(last_mov,"%d/%m/%Y") AS last_mov
                                            FROM call_process l ORDER BY DATE_FORMAT(l.last_mov,"%Y/%m/%d") DESC');
            while($crow = $Continentqry->fetch_assoc()) {
            echo "<option";
            if(isset($_REQUEST['RC']) and $_REQUEST['RC']==$crow['last_mov']) echo ' selected="selected"';
            echo ">{$crow['last_mov']}</option>\n";
            }
          ?>
        </select>
      </form>
		<hr>
		<?php
      if(isset($_REQUEST['RC'])) {
        $condition		=	"";
        if(isset($_GET['RC']) and $_GET['RC']!="")
        {
          $condition		.=	"AND DATE_FORMAT(l.last_mov,'%d/%m/%Y') ='".$_GET['RC']."'";
        }
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query(
                "SELECT DATE_FORMAT(l.last_mov,'%d/%m/%Y')
                FROM call_process l
                WHERE 1 ".$condition." ORDER BY l.last_mov DESC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query(
                "SELECT l.id,l.rep_call,l.det_sol_call,l.solu_call,l.ofi_call,m.name as 'munic',l.fech_atend,l.last_mov,u.name as 'usname'
                FROM call_process l
                LEFT JOIN users u ON u.id = l.us_atend
                LEFT JOIN municipality m ON m.id = l.mun_call
                WHERE 1 ".$condition." ORDER BY l.last_mov DESC ".$pages->limit."
                ");
      }
		?>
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
        <th class="text-center" style="width: 1%;">No:</th>
        <th class="text-center" style="width: 5%;">Lugar:</th>
        <th class="text-center" style="width: 5%;">Detalle:</th>
        <th class="text-center" style="width: 5%;">Solucion:</th>
        <th class="text-center" style="width: 1%;">Atendio:</th>
        <th class="text-center" style="width: 5%;">Fecha de Movimiento:</th>
        <th class="text-center" style="width: 2%;">Acciones:</th>
			</tr>
		</thead>
		<tbody>
			<?php 
        if($pages->items_total>0){
          $n  =   1;
          while($val  =   $result->fetch_assoc()){ 
			?>
			<tr>
		    <td class="text-center"><?php echo $n++; ?></td>
        <td class="text-center"> 
          <?php 
          if (remove_junk($val['ofi_call']) === '0')
          echo'<span class="label label-Info">Pabellón</span>';
          elseif (remove_junk($val['ofi_call']) <> '0')
          echo remove_junk($val['ofi_call']),"°", " ", remove_junk($val['munic']);
          ?>
        </td>
        <td class="text-center"> <?php echo mb_strtoupper($val['rep_call']); ?></td>
        <td class="text-center"> <?php echo mb_strtoupper($val['det_sol_call']); ?></td>
        <td class="text-center"> <?php echo mb_strtoupper($val['usname']); ?></td>
        <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
        <td class="text-center">
          <div class="btn-group">
            <a href="view_call.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
              <img class="img-minbot" src=".\libs\css\img\W\magni.png">
            </a>
            <?php if(remove_junk($supps['us_add']) === $usfix): //Solicitud Editar si es el que subio Usuario?>
            <?php if(dateofftime($supps['first_mov']) === $fecha):?>
            <a href="edit_call.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
              <img class="img-minbot" src=".\libs\css\img\W\edit.png">
            </a>
            <?php endif;?>
            <?php endif;?>
        </td>
				</tr>
				<?php } }else{?>
      <tr>
				<td colspan="12" align="center"><strong>No se Encontraron Resultados!</strong></td>
			</tr>
			<?php } ?>
		</tbody>
	</table>
</div>

  <?php include_once('layouts/footer.php'); ?>
