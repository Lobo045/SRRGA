<?php
    $page_title = 'Lista de Usuarios';
    require_once('includes/load.php');
    page_require_level(2);
    $all_user = find_allactive('users');
    $usname = remove_junk(ucfirst($act_sol['us_add']));
    $see_users = find_nameuser($usname);
    $usname2 = remove_junk(ucfirst($act_sol['us_atend']));
    $see_users2 = find_nameuser($usname2);
    $usname3 = remove_junk(ucfirst($act_sol['us_mod']));
    $see_users3 = find_nameuser($usname3);
    $useradd = $_SESSION["user_id"];
    $urank = remove_junk(ucfirst($user['user_level']));
    $all_user = find_all('users');
    $user = current_user();
    $uaenc = remove_junk(ucfirst($user['user_enc']));

    $area  = remove_junk(ucfirst($user['user_dept']));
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

<?php // Botones ?>
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-headingop clearfix">
<strong>
<span class="glyphicon-panel glyphicon-list-alt"></span>
<span>Menu</span>
</strong>
</div>
<div class="panel-body">
  <a href="0-control_user_area" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-map-marker"></span>Usuarios por Area</a>
  <a href="area" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-bookmark"></span>Departamentos</a>
  <a href="group" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-tags"></span>Roles</a>
  <a href="users" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-user"></span>Lista Usuarios</a>
  <a href="0-control_user" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Busqueda</a>
</div>
</div>
</div>

<div  class="col-md-12"><div class="panel panel-default">
  <div class="panel-heading clearfix">
      <strong><span class="glyphicon-panel glyphicon-search"></span><span>Usuarios por Departamento</span></strong>
    <div id="botton-right">
      <a href="add_user.php" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Usuario</a>
    </div>
  </div>
        
  <div class="panel-body">
    <hr>
      <form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
        <select name="RC" onchange="submit()" class="form-control"><option>Seleccionar Departamento de Usuario</option>
          <?php $Continentqry   =   $db->query('SELECT DISTINCT a.area_name FROM users u LEFT JOIN user_area a ON a.area_asig=u.user_dept ORDER BY a.area_name ASC');
            while($crow = $Continentqry->fetch_assoc()) { echo "<option"; if(isset($_REQUEST['RC']) and $_REQUEST['RC']==$crow['area_name']) echo ' selected="selected"'; echo ">{$crow['area_name']}</option>\n";}
          ?>
        </select>
      </form>
    <hr>
    <?php
      if(isset($_REQUEST['RC'])) {$condition = "";
        if(isset($_GET['RC']) and $_GET['RC']!=""){$condition		.=	"AND a.area_name='".$_GET['RC']."'";}
          //Main query
          $pages = new Paginator;
          $pages->default_ipp = 10;
          $sql_forms = $db->query("SELECT a.area_name FROM users u LEFT JOIN user_area a ON a.area_asig=u.user_dept WHERE 1 ".$condition." ORDER BY u.name ASC");
          $pages->items_total = $sql_forms->num_rows;
          $pages->mid_range = 9;
          $pages->paginate();	
          $result	=	$db->query(
            "SELECT concat_ws(' ', u.user_per, u.name, u.ap_pat, u.ap_mat) AS usname,u.id,u.name,u.ap_pat,u.ap_mat,u.username,u.user_level,u.status,u.user_enc,e.enc_name,u.last_login,g.group_name,a.area_name,u.user_inhab,r.us_enc AS 'uscarg'
            FROM users u 
            LEFT JOIN user_groups g ON g.group_level=u.user_level 
            LEFT JOIN user_area a ON a.area_asig=u.user_dept
            LEFT JOIN user_enc e ON e.enc_asig=u.user_enc
            LEFT JOIN  user_carg r ON r.id=u.user_carg
            WHERE 1 ".$condition." AND u.active = '1'
            ORDER BY u.name ASC ".$pages->limit."");
      }
    ?>
    <div><div>
      <?php if($pages->items_total > 0) { ?>
      <?php echo $pages->display_pages();?>
      <?php echo $pages->display_items_per_page();?>
      <?php echo $pages->display_jump_menu(); ?>
      <?php }?>
    </div></div>
    <!--Tabla de Datos-->
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th class="text-center" style="width: 5px;">No.</th>
          <th class="text-center" style="width: 25%;">Nombre</th>
          <th class="text-center" style="width: 10%;">Usuario</th>
          <th class="text-center" style="width: 10%;">Rol de usuario:</th>
          <th class="text-center" style="width: 10%;">Area:</th>
          <th class="text-center" style="width: 10%;">Asignacion:</th>
          <th class="text-center" style="width: 10%;">Acceso a Paginas:</th>
          <th class="text-center" style="width: 10%;">Estado:</th>
          <th style="text-center" style="width: 5%;">Último login</th>
          <th class="text-center" style="width: 1px;">Acciones:</th>
        </tr>
      </thead>
      <tbody>
        <?php if($pages->items_total>0){$n = 1; while($val = $result->fetch_assoc()){ ?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td class="text-center"><?php echo mb_strtoupper($val['usname'])?></td>
          <td class="text-center"><?php echo mb_strtoupper($val['username'])?></td>
          <td class="text-center"><?php echo mb_strtoupper($val['group_name'])?></td>
          <td class="text-center"><?php echo mb_strtoupper($val['area_name'])?></td>
          <td class="text-center"><?php echo mb_strtoupper($val['uscarg'])?></td>
          <td class="text-center">
          <?php if($val['status'] === '1'): ?>
          <span class="label label-success"><?php echo "Activo"; ?></span>
          <?php else: ?>
          <span class="label label-danger"><?php echo "Inactivo"; ?></span>
          <?php endif;?>
          </td>
          <td class="text-center">
          <?php if($val['user_inhab'] === '1'): ?>
          <span class="label label-success"><?php echo "Empleado"; ?></span>
          <?php else: ?>
          <span class="label label-danger"><?php echo "Desocupado"; ?></span>
          <?php endif;?>
          </td>
          <td class="text-center"><?php echo read_date($val['last_login'])?></td>
          <td class="text-center">
          <div class="btn-group">
            <a href="edit_user.php?id=<?php echo (int)$val['id'];?>" class="btn btn-xs btn-info" data-toggle="tooltip" title="Editar">
              <span class="glyphicon-btn-s glyphicon-pencil"></span>
            </a>
          </div>
          </td>
        </tr>
        <?php }} else{?>
        <tr>
          <td colspan="12" align="center"><strong>Datos no Encontrados!</strong></td>
        </tr>
        <?php } ?>
      </tbody>
    </table> 
  </div>
</div></div>

  <?php include_once('layouts/footer.php'); ?>
