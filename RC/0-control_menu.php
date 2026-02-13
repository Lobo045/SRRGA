<?php
  $page_title = 'Informacion de Ubicaciones';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);
  $user = current_user();
  $all_munact = find_allactive('municipality');
?>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Configuracion de menu</span></strong>
      <div class="pull-right">
        <a href="0-add_menu" value="Reload Page" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
      </div>               
  </div>                              
  <div class="panel-body"><div class="col-md-12">
      <hr><label>Departamentos Habilitados:</label>
        <form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
          <select name="depto" onchange="submit()" class="form-control">
          <option>Seleccionar</option>
          <?php $Continentqry = $db->
            query("SELECT DISTINCT a.area_name FROM `user_area` a ORDER BY a.area_name ASC");
            while($crow = $Continentqry->fetch_assoc()){ echo "<option";
            if(isset($_REQUEST['depto']) and $_REQUEST['depto']==$crow['area_name']) echo ' selected="selected"';
            echo ">{$crow['area_name']}</option>\n"; }?>
          </select>
        </form>
		  <hr>

    <?php
      if(isset($_REQUEST['depto'])) {
      $condition		=	"";
      if(isset($_GET['depto']) and $_GET['depto']!="")
      {$condition		.=	"AND b.area_name='".$_GET['depto']."'";}
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $db->
      query("SELECT a.id,a.menu_ord,a.menu_style,a.menu_glyphicon,a.menu_name,a.menu_href,a.menu_descript,a.menu_dept,b.area_name,a.menu_level,a.active FROM `0_table_menu` a LEFT JOIN user_area b ON b.id = a.menu_dept WHERE 1 ".$condition." ORDER BY b.area_name ASC, a.menu_level ASC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->
      query("SELECT a.id,a.menu_ord,a.menu_style,a.menu_glyphicon,a.menu_name,a.menu_href,a.menu_descript,a.menu_dept,b.area_name,a.menu_level,a.active FROM `0_table_menu` a LEFT JOIN user_area b ON b.id = a.menu_dept WHERE 1 ".$condition." ORDER BY a.menu_level ASC,a.menu_ord ASC,a.active DESC".$pages->limit."");
      }
    ?>
    <?php if($pages->items_total > 0) { ?>
    <?php echo $pages->display_pages();?>
    <?php echo $pages->display_items_per_page();?>
    <?php echo $pages->display_jump_menu(); ?>
    <?php }?>
  </div></div>
		
		<table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 1%;">No Orden:</th>
          <th class="text-center" style="width: 1%;">Color:</th>
          <th class="text-center" style="width: 10%;">Color Texto:</th>
          <th class="text-center" style="width: 1%;">Icono:</th>
          <th class="text-center" style="width: 10%;">Icono Texto:</th>
          <th class="text-center" style="width: 10%;">Nombre:</th>
          <th class="text-center" style="width: 10%;">link:</th>
          <th class="text-center" style="width: 20%;">Descripcion:</th>
          <th class="text-center" style="width: 5%;">Depto. Habilitado:</th>
          <th class="text-center" style="width: 5%;">Permiso:</th>
          <th class="text-center" style="width: 5%;">Vista:</th>
          <th class="text-center" style="width: 1%;">Acciones:</th>
        </tr>
      </thead>
		  <tbody>
			  <?php if($pages->items_total>0){ $n = 1; while($val = $result->fetch_assoc()){?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_ord']);?></td>
          <td class="text-center"><input disabled type="color" value="<?php echo remove_junk($val['menu_style']);?>"></td>
          <td class="text-center"><?php echo remove_junk($val['menu_style']);?></td>
          <td class="text-center"><span style="text-shadow: 1px 1px 1px #454545; color:<?php echo remove_junk($val['menu_style']);?>" class="glyphicon-panel <?php echo remove_junk($val['menu_glyphicon']);?>"></span></td>
          <td class="text-center"><?php echo remove_junk($val['menu_glyphicon']);?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_name']);?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_href']);?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_descript']);?></td>
          <?php $dept = remove_junk($val['menu_dept']); $data_dept = find_by_id('user_area',$dept); ?>
          <td class="text-center"><?php echo remove_junk($data_dept['area_name']);?></td>
          <?php $level = remove_junk($val['menu_level']); $data_level = find_by_id('user_enc',$level); ?>
          <td class="text-center"><?php echo remove_junk($data_level['enc_name']);?></td>
          <td class="text-center">
            <?php if($val['active'] === '1'): ?>
            <span class="label label-success"><?php echo "Activo"; ?></span>
            <?php else: ?>
            <span class="label label-danger"><?php echo "Inactivo"; ?></span>
            <?php endif;?>
          </td>

          <td class="text-center">
          <a href="0-edit_menu?menu=<?php echo (int)$val['id'];?>&depto=<?php echo $_GET['depto'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
          <span class="glyphicon-btn-s glyphicon-pencil"></span>
          </a>
          </td>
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
  </div>
  </div>


<?php include_once('layouts/footer.php'); ?>
