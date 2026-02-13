<?php
  $page_title = 'Lista';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(3);
?>
<?php include_once('layouts/header.php'); ?>
  <div class="row">
     <div class="col-md-12">
       <?php echo display_msg($msg); ?>
     </div>



<!--X-->

<div  class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-user"></span>
          <span>Lista</span>
        </strong>
         <div class="pull-right">
           <a href="x" class="btn btn-primary">*</a>
         </div>
        </div>
        <div class="panel-body">

<div class="col-md-12">
    	<hr>
		<form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
			<select name="data" onchange="submit()" class="form-control">
				<option>Seleccione</option>
				<?php
					$Continentqry   =   $db->query('SELECT DISTINCT m.name FROM 32_services_health a
          LEFT JOIN 32_type_mortuary m ON m.id = a.pro_tip_mortuary
          ORDER BY pro_tip_mortuary ASC');
					while($crow = $Continentqry->fetch_assoc()) {
						echo "<option";
						if(isset($_REQUEST['data']) and $_REQUEST['data']==$crow['name']) echo ' selected="selected"';
						echo ">{$crow['name']}</option>\n";
					}
				?>
			</select>
		</form>
		<hr>
		<?php
		if(isset($_REQUEST['data'])) {
			$condition		=	"";
			if(isset($_GET['data']) and $_GET['data']!="")
			{
				$condition		.=	" AND m.name='".$_GET['data']."'";
			}
			
			//Main query
			$pages = new Paginator;
			$pages->default_ipp = 10;
			$sql_forms = $db->query("SELECT * FROM 32_services_health a
      LEFT JOIN 32_type_mortuary m ON m.id = a.pro_tip_mortuary 
      WHERE 1 ".$condition."");
			$pages->items_total = $sql_forms->num_rows;
			$pages->mid_range = 9;
			$pages->paginate();	
			
			$result	=	$db->query(
          "SELECT a.id,a.proceedings,a.name,a.active,a.last_mov,m.name AS 'typem'
          FROM 32_services_health a
          LEFT JOIN 32_type_mortuary m ON m.id = a.pro_tip_mortuary
          WHERE 1 ".$condition."
          ORDER BY a.name ASC ".$pages->limit."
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
                <th class="text-center" style="width: 1%;">No.</th>
                <th class="text-center" style="width: 1%;">Identificador</th>
                <th class="text-center" style="width: 10%;">Nombre</th>
                <th class="text-center" style="width: 1%;">Tipo</th>
                <th class="text-center" style="width: 5%;">Fecha</th>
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
          <td class="text-center">  <?php echo mb_strtoupper($val['id']); ?></td>
          <td class="text-center"> <?php echo mb_strtoupper($val['proceedings']); ?></td>
          <td class="text-center"> <?php echo mb_strtoupper($val['name']); ?></td>
          <td class="text-center"> <?php echo mb_strtoupper($val['typem']); ?></td>
          <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
				</tr>
				<?php 
					}
				}else{?>
				<tr>
					<td colspan="7" align="center"><strong>No Record(s) Found!</strong></td>
				</tr>
				<?php } ?>
			</tbody>
		</table> 

        </div>
      </div>
    </div>

<!--X-->

   
  <?php include_once('layouts/footer.php'); ?>
