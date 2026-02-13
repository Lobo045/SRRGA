<?php
  $page_title = 'Lista Equipos Impresion';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(3);
  $logs = log_table_us($condition);
  $fecha = date('Y-m-d');
  $fecha_baja = $_REQUEST['RC'];

?>
<?php include_once('layouts/header.php'); ?>

  <div class="row">

  <div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading clearfix">
    <strong>
      <img class="img-tittle" src=".\libs\css\img\B\user.png">
      <span>Listados de Impresion de Equipos</span>
    </strong>
    <div class="pull-right">
  </div>
</div>
              
<div class="panel-body">
  <div class="col-md-12">
    	<hr>
        <form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
        <h4>Seleccionar fecha Impresion de equipos</h4>
          <select name="RC" onchange="submit()" class="form-control">
          <option>Seleccionar Fecha</option>
            <?php
              $Continentqry   =   $db->query('SELECT DISTINCT DATE_FORMAT(first_mov,"%d/%m/%Y") AS first_mov
                                                        FROM pro_imp_1 p
                                                        ORDER BY DATE_FORMAT(p.first_mov,"%Y/%m/%d") DESC');
                while($crow = $Continentqry->fetch_assoc()) {
                echo "<option";
                if(isset($_REQUEST['RC']) and $_REQUEST['RC']==$crow['first_mov']) echo ' selected="selected"';
                echo ">{$crow['first_mov']}</option>\n";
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
          $condition		.=	"AND DATE_FORMAT(p.first_mov,'%d/%m/%Y') ='".$_GET['RC']."'";
        }
        
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query(
                "SELECT DATE_FORMAT(p.first_mov,'%d/%m/%Y')
                FROM pro_imp_1 p
                WHERE 1 ".$condition." ORDER BY p.first_mov DESC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query(
                "SELECT p.id,p.pro_imp_descrip,u.name AS 'usname',u.ap_pat,u.ap_mat
                FROM pro_imp_1 p
                LEFT JOIN users u ON u.id = p.us_add 
                WHERE 1 ".$condition." ORDER BY p.first_mov DESC ".$pages->limit."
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
        <th class="text-center" style="width: 1%;">#:</th>
          <th class="text-center" style="width: 20%;">Descripcion:</th>
          <th class="text-center" style="width: 5%;">Ingresado:</th>
          <th class="text-center" style="width: 10%;">Acciones:</th>
				</tr>
			</thead>
			<tbody>
				<?php 
          if($pages->items_total>0){
            $n  =   1;
            while($val  =   $result->fetch_assoc()){ 
				?>
				<tr>
          <td><?php echo $n++; ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['pro_imp_descrip']); ?></td>
            
            <td class="text-center"> <?php echo mb_strtoupper($val['usname']); ?> <?php echo mb_strtoupper($val['ap_pat']); ?> <?php echo mb_strtoupper($val['ap_mat']); ?></td>
            <td class="text-center">
            <div class="btn-group">
            <a href="1-control_inv_imp_b?list=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
            <img class="img-minbot" src=".\libs\css\img\W\magni.png">
            </a>

            <a hidden href="edit_product.php?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
            <img class="img-minbot" src=".\libs\css\img\W\edit.png" >
            </a>
            
          </td>
				</tr>
				<?php 
					}
				}else{?>
				
        <tr>
					<td colspan="12" align="center"><strong>No se Encontraron Resultados!</strong></td>
				</tr>
				<?php } ?>
			</tbody>
		</table> 

  </div>
</div>

  <?php include_once('layouts/footer.php'); ?>
