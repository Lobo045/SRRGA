<?php
  $page_title = 'Busqueda Usuario';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
  $user     = current_user();
  $useradd  = $_SESSION["user_id"];
  $urank    = remove_junk(ucfirst($user['user_level']));
  $area     = remove_junk(ucfirst($user['user_dept']));
  $encus    = remove_junk(ucfirst($user['user_enc']));
  $uaenc    = remove_junk(ucfirst($user['user_enc']));

  $data_cargo = find_all_A_O('user_carg','us_enc','ASC');
  $type_select = $_GET['type'];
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

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

  <!-- Botones -->
<div class="col-md-12"><div class="panel panel-default">

  <div class="panel-headingop clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-list-alt"></span>
    <span>Menu</span>
    </strong>
  </div>

  <div class="panel-body"> <!-- Este div contiene los botones -->
    <a href="0-control_user_dept" class="btn btn-primary">
    <span class="glyphicon-btn-xl glyphicon-book"></span>Usuarios por Departamento</a>

    <a href="area" class="btn btn-primary">
    <span class="glyphicon-btn-xl glyphicon-bookmark"></span>Departamentos</a>

    <a href="group" class="btn btn-primary">
    <span class="glyphicon-btn-xl glyphicon-tags"></span>Roles</a>

    <a href="users" type="submit" class="btn btn-primary">
    <span class="glyphicon-btn-xl glyphicon-user"></span>Lista Usuarios</a>
    
    <a href="0-control_user?type=5" class="btn btn-primary">
    <span class="glyphicon-btn-xl glyphicon-book"></span>Cargos</a>
    
    <a href="0-control_block" class="btn btn-danger">
    <span class="glyphicon-btn-xl glyphicon-remove-circle"></span>Bloqueos</a>

  </div>
</div>

<?php if (IS_Null($type_select)): ?>

<div class="row"><div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading clearfix">
      
      <strong><span class="glyphicon-panel glyphicon-search"></span>
      <span>Búsqueda de Usuario</span></strong>

      <div id="botton-right">
        <a href="add_user.php" class="btn btn-primary">
          <span class="glyphicon-btn-xl glyphicon-plus-sign">        
          </span>Agregar Usuario</a>
      </div>
  </div>

  <div class="panel-body">
    <form method="post" action="search_user_2.php" autocomplete="off" id="sug-form-us">
      <div class="form-group">

        <div class="input-group">
          <span class="input-group-btn">
          <button type="submit" class="btn-search btn-primary">
            <span class="glyphicon-btn-s glyphicon-search"></span>Buscar</button>
          </span>

          <input type="text" id="sug_input_us" class="form-control" 
          name="title"  placeholder="Buscar por Nombre o ingrese el CURP">

        </div>
        <div id="result_us" class="list-group"></div>
      </div>
    </form>

    <form method="post" action="0-control_user">
      <table class="table table-bordered">
        <thead>
        <tr>
        <th class="text-center" style="width: 1%;">No.</th>
        <th class="text-center" style="width: 20%;">Nombre</th>
        <th class="text-center" style="width: 10%;">Rol de usuario:</th>
        <th class="text-center" style="width: 10%;">Lugar:</th>
        <th class="text-center" style="width: 10%;">Area:</th>
        <th class="text-center" style="width: 10%;">Cargo:</th>
        <th class="text-center" style="width: 10%;">Asignacion:</th>
        <th class="text-center" style="width: 1%;">IP:</th>
        <th class="text-center" style="width: 10%;">Asignacion:</th>
        <th class="text-center" style="width: 5%;">Acciones:</th>
        </tr>
        </thead>
        <tbody  id="us_name_info"> </tbody>
      </table>
    </form>
  </div>
</div>
<?php endif;?>


<?php if ($type_select === '5'): ?>

<div class="row"><div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-list-alt"></span>
      <span>Cargos</span>
      </strong>
      <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary">
        <span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
      <a href="0-add_position.php" class="btn btn-primary">
        <span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Cargo</a>
      </div>
    </div>
    <div class="panel-body">
      
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
        <th class="text-center" style="width: 1%;">#</th>
        <th class="text-center" style="width: 1%;">ID:</th>
        <th class="text-center" style="width: 20%;">Cargo:</th>
        <th class="text-center" style="width: 5%;">Acciones:</th>

        </tr>
      </thead>
        <tbody>
        <?php foreach ($data_cargo as $dcs):?>
    <tr>
        <td class="text-center"><?php echo count_id(); ?></td>
        <td class="text-center"> <?php echo remove_junk($dcs['id']); ?></td>
        <td class="text-center"> <?php echo remove_junk($dcs['us_enc']); ?></td>
        <td class="text-center">
        <a href="0-edit_position?data=<?php echo (int)$dcs['id'];?>" 
        class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
        <span class="glyphicon-btn-s glyphicon-pencil"></span>
        </a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
      </table>

    </div>
  </div>
</div></div>
<?php endif;?>


<?php include_once('layouts/footer.php'); ?>
