<?php
  $page_title = 'Editar Menu';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);
  $user         = current_user();
  $area         = remove_junk(ucfirst($user['user_dept']));
  $usmod        = remove_junk(ucfirst($user['id']));
  $areas        = find_all_area('user_area');
  $level        = find_allactive('user_enc');
  $data_d       = find_by_id('d_dependencies',(int)$_GET['id']);
  $data_menu    = (int)$_GET['menu'];
  $data_depto   = $_GET['depto'];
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

<?php
  if(isset($_POST['0-edit_dependencies'])){
    $req_fields = array('data-1','data-2','data-3');
    validate_fields($req_fields);
    if(empty($errors))
    {
      $data_1   = remove_junk($db->escape($_POST['data-1']));//Presentación
      $data_2   = remove_junk($db->escape($_POST['data-2']));//Dependencia
      $data_3   = remove_junk($db->escape($_POST['data-3']));//Dependencia
      $date       = make_date();
      $query      = "UPDATE d_dependencies SET";
      $query     .=" submitted='{$data_1}',dep_name='{$data_2}',us_mod='{$usmod}',active='{$data_3}',last_mov='{$date}'";
      $query     .=" WHERE id ='{$data_d['id']}'";
      $result     = $db->query($query);
        if($result && $db->affected_rows() === 1){
          $session->msg('s',"Dependencia Editada.");
          redirect('0-control_dependencies', false);
        } else {
          $session->msg('d','La Dependencia no se puede editar.');
          redirect('0-control_dependencies', false);
        }
    } 
    else{
      $session->msg("d", $errors);
      redirect('0-control_dependencies', false);
    }
  }
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
  <?php echo display_msg($msg); ?>
  </div>
</div>


<div class="row">
    <div class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-heading">
      <strong>
      <span class="glyphicon-panel glyphicon-th"></span>
      <span>Editar Dependencias</span>
      </strong>
      <div class="pull-right">
        <a href="0-control_dependencies" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control Menu</a>
      </div>
    </div>

    <form method="post" action="0-edit_dependencies?id=<?php echo $data_d['id'];?>" class="clearfix">
      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-1">No:</label>
          <p class="form-view"><?php echo remove_junk($data_d['id']);?></p>
        </td>


        <td class="text-center" style="width: 10%;">
          <label for="data-1">Presentación:</label>
          <select class="form-control" name="data-1">
            <option value="">Seleccionar</option>
            <option value="0" <?php if($data_d['submitted'] === "0"): echo "selected"; endif; ?>>N/A</option>
            <option value="1" <?php if($data_d['submitted'] === "1"): echo "selected"; endif; ?>>Del</option>
            <option value="2" <?php if($data_d['submitted'] === "2"): echo "selected"; endif; ?>>De la</option>
            <option value="3" <?php if($data_d['submitted'] === "3"): echo "selected"; endif; ?>>En la</option>
          </select>
        </td>
        <td class="text-center" style="width: 50%;">
          <label for="data-2">Nombre:</label>
          <input type="text" class="text-center form-control" name="data-2" minlength="0" maxlength="100" value="<?php echo remove_junk($data_d['dep_name']);?>">
        </td>
      </table>

      <table class="table">
        <tr>
          <th class="text-center" style="width: 30%;" colspan = "3">Vista:</th>
        </tr>
        <tr>
        <td class="text-center" style="width: 30%;">
        </td>
        <td class="text-center" style="width: 10%;">
          <p class="form-view">
            <input type="radio" name="data-3" value="1" <?php if($data_d['active'] === "1"): echo "checked"; endif; ?>>Activo
            <br>
            <input type="radio" name="data-3" value="0" <?php if($data_d['active'] === "0"): echo "checked"; endif; ?>>Oculto
          </p>
        </td>
        <td class="text-center" style="width: 30%;">
        </td>
        </tr>
      </table>
      
      <table class="table">
        <td>
          <div id="botton-right">
            <a href="0-control_dependencies" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
            <button class="btn btn-upgrade" type="submit" name="0-edit_dependencies"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
          </div>
        </td> 
      </table>
    </form>

</div>
</div>
</div>


<?php include_once('layouts/footer.php'); ?>
