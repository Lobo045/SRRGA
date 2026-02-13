<?php
  $page_title = 'Lista de Equipos';
  require_once('includes/load.php');
  page_require_level(2);
  $products = join_product_table();
  $all_user = find_allactive('users');
  $usname = remove_junk(ucfirst($act_sol['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($act_sol['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3 = remove_junk(ucfirst($act_sol['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $id_sol =  remove_junk(ucfirst($act_sol['id']));
  $all_user = find_all('users');
  $counteqdu = count_equip_dup();
  $totalequip = count_equip_total();
  $statequip = count_equip_stat();
?>

<?php include_once('layouts/header.php'); ?>


<?php // Conteo N/S ?>
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
          <div class="panel-format-neutral clearfix">
          <strong>
          <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Equipos con Numero de Serie Duplicados:</span>
          </strong>
        </div>
        <div class="panel-body">

      <table class="table table-bordered table-striped" >
        <thead>
        <tr>
        <th class="text-center" style="width: 1%;">#</th>
        <th class="text-center" style="width: 5%;">N/S:</th>
        <th class="text-center" style="width: 5%;">Numero:</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($counteqdu as $cotg):?>
        <tr>
        <td class="text-center"> <?php echo count_id();?></td>
        <td class="text-center"> <?php echo remove_junk($cotg['pro_ser']); ?></td>
        <td class="text-center"> <?php echo remove_junk($cotg['Total']); ?></td>
        </tr>
        <?php endforeach; ?>
          </tbody>
      </table>
    </div>
  </div>
</div>
</div>

<?php // Botones ?>
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Menu</span></strong>
      </div>
      <div class="panel-body">
        <a href="control_inv_place" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-map-marker"></span>Equipos por Ubicacion</a>
        <a href="control_inv_user" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-user"></span>Equipos por Usuarios</a>
        <a href="control_inv_model" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-tasks"></span>Equipos por Modelo</a>
        <a href="control_inv_status" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-object-align-horizontal"></span>Equipos por Condicion</a>
        <a href="control_inv_ip" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-option-horizontal"></span>Equipos por IP</a>
        <a href="control_inv_count" type="submit" class="btn btn-accept"><span class="glyphicon-btn-xl  glyphicon-indent-left"></span>Conteo</a>
        <a href="filter_product_a" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl  glyphicon-filter"></span>Filtro de Equipos</a>
        <a href="control_inv_umod" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-export"></span>Equipo Ultima Mod</a>
      </div>
    </div>
  </div>
</div>

<div class="row"><div  class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Informacion de Equipo</span></strong>
      <div class="pull-right">
        <a href="search_equip_code" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Equipo</a>
        <a href="add_product" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Equipo</a>
      </div>
    </div>
        
      <div class="panel-body">
        <form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
          <select name="RC" onchange="submit()" class="form-control"><option>Seleccionar Estado del Equipo</option>
            <?php
              $Continentqry = $db->query('SELECT DISTINCT s.name_sta FROM products p LEFT JOIN status s ON s.id = p.pro_stat ORDER BY s.name_sta ASC');
              while($crow = $Continentqry->fetch_assoc()) {
                echo "<option";
              if(isset($_REQUEST['RC']) and $_REQUEST['RC']==$crow['name_sta']) echo ' selected="selected"';
                echo ">{$crow['name_sta']}</option>\n";
              }
            ?>
          </select>
        </form>
          <?php
            if(isset($_REQUEST['RC'])) {
            $condition		=	"";
            if(isset($_GET['RC']) and $_GET['RC']!="")
              {$condition		.=	"AND s.name_sta='".$_GET['RC']."'";}
            //Main query
            $pages = new Paginator;
            $pages->default_ipp = 10;
            $sql_forms = $db->query("SELECT s.name_sta FROM products p
            LEFT JOIN status s ON s.id = p.pro_stat
            WHERE 1 ".$condition." ORDER BY p.pro_code ASC");
            $pages->items_total = $sql_forms->num_rows;
            $pages->mid_range = 9;
            $pages->paginate();	     
            $result	=	$db->query("SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',
                    p.id,c.name_cat,k.name_mark,f.name_mod,p.pro_ser,p.pro_des,f.file_des,
                    s.name_sta,p.date,f.file_name,p.pro_code, u.user_dept,p.last_mov,p.pro_ip,p.pro_code_int
                    FROM products p
                    LEFT JOIN categories c ON c.id = p.categorie_id
                    LEFT JOIN media m ON m.id = p.media_id
                    LEFT JOIN model f ON f.id = p.pro_mod
                    LEFT JOIN mark k ON k.id = p.pro_mark
                    LEFT JOIN status s ON s.id = p.pro_stat
                    LEFT JOIN model g ON g.id = p.pro_mod
                    LEFT JOIN users u ON u.id = p.pro_asign
                    LEFT JOIN municipality y ON m.id = p.pro_mun 
                    LEFT JOIN places t ON t.id = p.pla_sub
                    WHERE 1 ".$condition."
                    ORDER BY p.pro_code ASC ".$pages->limit."
                    ");
              }
          ?>
          <?php if($pages->items_total > 0) { ?>
          <?php echo $pages->display_pages();?>
          <?php echo $pages->display_items_per_page();?>
          <?php echo $pages->display_jump_menu(); ?>
          <?php }?>

        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center" style="width: 1%;">#:</th>
              <th class="text-center" style="width: 1%;">C.B:</th>
              <th class="text-center" style="width: 1%;">C.I:</th>
              <th class="text-center" style="width: 10%;">Estado:</th>
              <th class="text-center" style="width: 5%;">Imagen:</th>
              <th class="text-center" style="width: 10%;">Tipo:</th>
              <th class="text-center" style="width: 10%;">Marca:</th>
              <th class="text-center" style="width: 10%;">Modelo:</th>
              <th class="text-center" style="width: 10%;">N/S:</th>
              <th class="text-center" style="width: 10%;">IP:</th>
              <th class="text-center" style="width: 5%;">Asignado:</th>
              <th class="text-center" style="width: 5%;">Ultimo Movimiento:</th>
              <th class="text-center" style="width: 10%;">Acciones:</th>
            </tr>
          </thead>
          <tbody>
            <?php 
              if($pages->items_total>0){
              $n  =   1;
              while($val = $result->fetch_assoc()){ 
            ?>
            <tr>
              <td><?php echo $n++; ?></td>
              <td class="text-center">  <?php echo mb_strtoupper($val['pro_code']); ?></td>
              <td class="text-center">  <?php echo mb_strtoupper($val['pro_code_int']); ?></td>
              <td class="text-center"> <?php echo mb_strtoupper($val['name_sta']); ?></td>
              <td align="center">
                <?php if($val['media_id'] === '0'): ?>
                  <img class="zoomin-img img-circle-equip" src="uploads/models/no_image.jpg" alt="">
                <?php else: ?>
                <img class="zoomin-img img-circle-equip" src="uploads/models/<?php echo $val['file_name']; ?>" alt="">
                <?php endif; ?>
              </td>
              <td class="text-center"> <?php echo mb_strtoupper($val['name_cat']); ?></td>
              <td class="text-center"> <?php echo mb_strtoupper($val['name_mark']); ?></td>
              <td class="text-center"> <?php echo mb_strtoupper($val['name_mod']); ?></td>
              <td class="text-center"> <?php echo mb_strtoupper($val['pro_ser']); ?></td>
              <td class="text-center"> <?php echo mb_strtoupper($val['pro_ip']); ?></td>
              <td class="text-center"> <?php echo mb_strtoupper($val['usname']); ?> <?php echo mb_strtoupper($val['ap_pat']); ?> <?php echo mb_strtoupper($val['ap_mat']); ?></td>
              <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
              <td class="text-center">
                <a href="view_product.php?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                </a>
                <a href="edit_product.php?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                </a>
              </td>
            </tr>
            <?php } }else{?>
            <tr>
              <td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
            </tr>
            <?php } ?>
          </tbody>
        </table> 
      </div>
</div></div></div></div>

<?php include_once('layouts/footer.php'); ?>
