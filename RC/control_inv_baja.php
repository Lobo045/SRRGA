<?php
  $page_title = 'Lista Equipos ya de baja';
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
      <span>Registro Ingreso de Usuarios</span>
    </strong>
    <div class="pull-right">
    <form class="clearfix" method="post" action="report_baja_b.php?fech=<?php echo $fecha_baja;?>" target="_blank">
    <div class="panel-body">
    <div class="col-md-5">
    <div class="input-group">
    <button href="report_baja_b.php?fech=<?php echo $fecha_baja;?>" type="submit" class="btn btn-primary" target="_blank"><img class="img-botton" src=".\libs\css\img\W\printer.png">Imprimir</button>
    </div>
    </div>
    </div>
    </form>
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
              $Continentqry   =   $db->query('SELECT DISTINCT DATE_FORMAT(baja_fech,"%d/%m/%Y") AS baja_fech
                                                        FROM products p
                                                        ORDER BY DATE_FORMAT(p.baja_fech,"%Y/%m/%d") DESC');
                while($crow = $Continentqry->fetch_assoc()) {
                echo "<option";
                if(isset($_REQUEST['RC']) and $_REQUEST['RC']==$crow['baja_fech']) echo ' selected="selected"';
                echo ">{$crow['baja_fech']}</option>\n";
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
          $condition		.=	"AND DATE_FORMAT(p.baja_fech,'%d/%m/%Y') ='".$_GET['RC']."'";
        }
        
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query(
                "SELECT DATE_FORMAT(p.baja_fech,'%d/%m/%Y')
                FROM products p
                WHERE 1 ".$condition." ORDER BY p.baja_fech DESC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query(
                "SELECT p.id,c.name_cat,k.name_mark,f.name_mod,p.pro_ser,p.pro_des,f.file_des,
                s.name_sta,p.date,f.file_name,p.pro_code,u.name AS 'usname',u.ap_mat,u.ap_pat, u.user_dept 
                FROM products p
                LEFT JOIN categories c ON c.id = p.categorie_id
                LEFT JOIN media m ON m.id = p.media_id
                LEFT JOIN model f ON f.id = p.pro_mod
                LEFT JOIN mark k ON k.id = p.pro_mark
                LEFT JOIN status s ON s.id = p.pro_stat
                LEFT JOIN users u ON u.id = p.pro_asign 
                WHERE 1 ".$condition." ORDER BY p.baja_fech DESC ".$pages->limit."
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
          <th class="text-center" style="width: 1%;">Codigo:</th>
          <th class="text-center" style="width: 10%;">Estado:</th>
          <th class="text-center" style="width: 5%;">Imagen:</th>
          <th class="text-center" style="width: 10%;">Tipo:</th>
          <th class="text-center" style="width: 10%;">Marca:</th>
          <th class="text-center" style="width: 10%;">Modelo:</th>
          <th class="text-center" style="width: 10%;">N/S:</th>
          <th class="text-center" style="width: 5%;">Asignado:</th>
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
            <td class="text-center">  <?php echo mb_strtoupper($val['pro_code']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['name_sta']); ?></td>
            <td align="center">
            <?php if($val['media_id'] === '0'): ?>
            <img class="center zoomin-img img-circle" src="uploads/models/no_image.jpg" alt="">
            <?php else: ?>
            <img class="center zoomin-img img-circle" src="uploads/models/<?php echo $val['file_name']; ?>" alt="">
            <?php endif; ?>
            </td>
            <td class="text-center"> <?php echo mb_strtoupper($val['name_cat']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['name_mark']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['name_mod']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['pro_ser']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['usname']); ?> <?php echo mb_strtoupper($val['ap_pat']); ?> <?php echo mb_strtoupper($val['ap_mat']); ?></td>
            <td class="text-center">
            <div class="btn-group">
            <a href="view_product.php?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
            <img class="img-minbot" src=".\libs\css\img\W\magni.png">
            </a>
            <a href="edit_product.php?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
            <img class="img-minbot" src=".\libs\css\img\W\edit.png">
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
