<?php
  $page_title = 'Lista de Equipos por Modelo';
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
  $model_equip = $_REQUEST['model'];
?>

<?php include_once('layouts/header.php'); ?>

<?php // Botones ?>
<div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-list-alt"></span>
  <span>Menu</span>
  </strong>
  </div>
  <div class="panel-body">
    <a href="control_inv_place" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-map-marker"></span>Equipos por Ubicacion</a>
    <a href="control_inv_user" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-user"></span>Equipos por Usuarios</a>
    <a href="control_inv_status" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-object-align-horizontal"></span>Equipos por Condicion</a>
    <a href="control_inv_ip" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-option-horizontal"></span>Equipos por IP</a>
    <a href="control_inv_count" type="submit" class="btn btn-accept"><span class="glyphicon-btn-xl  glyphicon-indent-left"></span>Conteo</a>
    <a href="filter_product_a" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl  glyphicon-filter"></span>Filtro de Equipos</a>
    <a href="control_inv_umod" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-export"></span>Equipo Ultima Mod</a>
  </div>
  </div>
  </div>
</div>

<div class="row">
  <div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading clearfix">
      <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Informacion de Equipo por Modelo</span></strong>
      <div id="botton-right">
        <a href="search_equip_code" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Equipo</a>
        <a href="add_product" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Equipo</a>
        <a class="btn btn-accept" onclick="export_table_to_csv('Equipos.csv')"><span class="glyphicon-btn-xl glyphicon-list-alt"></span>Generar CSV</a>
        <a href="control_inv_model_rep.php?model=<?php echo $model_equip;?>" type="submit" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Imprimir</a>
      </div>
    </div>

  <div class="panel-body">
    <div class="col-md-12">
      <form method="get" action="
        <?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
        <select name="model" onchange="submit()" class="form-control">
        <option>Seleccione el Modelo del Equipo</option>
        <?php $Continentqry   =   $db->query('SELECT DISTINCT f.name_mod
                                                  FROM products p
                                                  LEFT JOIN model f ON f.id = p.pro_mod
                                                  ORDER BY f.name_mod ASC');
        while($crow = $Continentqry->fetch_assoc()) {
        echo "<option";
        if(isset($_REQUEST['model']) and $_REQUEST['model']==$crow['name_mod']) echo ' selected="selected"';
        echo ">{$crow['name_mod']}</option>\n";
        }
        ?>
        </select>
      </form>
      <?php
        if(isset($_REQUEST['model'])) {
          $condition		=	"";
          if(isset($_GET['model']) and $_GET['model']!="")
          {
            $condition		.=	"f.name_mod='".$_GET['model']."'";
          }
          
          //Main query
          $pages = new Paginator;
          $pages->default_ipp = 10;
          $sql_forms = $db->query("SELECT f.name_mod
                                      FROM products p
                                      LEFT JOIN model f ON f.id = p.pro_mod
                                      WHERE ".$condition." ORDER BY f.name_mod ASC");
          $pages->items_total = $sql_forms->num_rows;
          $pages->mid_range = 9;
          $pages->paginate();	     
          $result	=	$db->query(
                                        "SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',
                                        p.id,c.name_cat,k.name_mark,f.name_mod,p.pro_ser,p.pro_des,f.file_des,
                                        s.name_sta,p.date,f.file_name,p.pro_code, u.user_dept,p.last_mov,p.pro_ip,t.place,p.pro_code_int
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
                                        WHERE ".$condition."
                                        ORDER BY p.pro_code ASC ".$pages->limit."
                                        ");
        }
      ?>
      <?php if($pages->items_total > 0) { ?>
      <?php echo $pages->display_pages();?>
      <?php echo $pages->display_items_per_page();?>
      <?php echo $pages->display_jump_menu(); ?>
      <?php }?>
    </div>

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
          <th class="text-center" style="width: 5%;">Ubicacion:</th>
          <th class="text-center" style="width: 5%;">Ultimo Movimiento:</th>
          <th class="text-center" style="width: 10%;">Acciones:</th>
        </tr>
      </thead>
      <tbody>
        <?php if($pages->items_total>0){$n  =   1; while($val  =   $result->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $n++; ?></td>
            <td class="text-center">  <?php echo mb_strtoupper($val['pro_code']); ?></td>
            <td class="text-center">  <?php echo mb_strtoupper($val['pro_code_int']); ?></td>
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
            <td class="text-center"> <?php echo mb_strtoupper($val['pro_ip']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['usname']); ?> <?php echo mb_strtoupper($val['ap_pat']); ?> <?php echo mb_strtoupper($val['ap_mat']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['place']); ?></td>
            <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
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
            <td colspan="14" align="center"><strong>No se Encontraron Resultados!</strong></td>
          </tr>
          <?php } ?>
      </tbody>
    </table> 
</div>
</div>
</div>
</div>

<?php include_once('layouts/footer.php'); ?>
