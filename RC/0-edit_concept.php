<?php
  $page_title = 'Editar';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);
  $user         = current_user();
  $area         = remove_junk(ucfirst($user['user_dept']));
  $usmod        = remove_junk(ucfirst($user['id']));
  $areas        = find_all_area('user_area');
  $level        = find_allactive('user_enc');
  $data_d       = find_by_id('d_type_concept',(int)$_GET['id']);
  $data_menu    = (int)$_GET['menu'];
  $data_depto   = $_GET['depto'];
?>

<?php 
  // Acceso
  if ($area === '1')//Sistemas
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
  if(isset($_POST['0-edit_concept'])){
    $req_fields = array('data-1','data-2','data-3');
    validate_fields($req_fields);
    if(empty($errors))
    {
      $data_1   = remove_junk($db->escape($_POST['data-1']));
      $data_2   = remove_junk($db->escape($_POST['data-2']));
      $data_3   = remove_junk($db->escape($_POST['data-3']));
      $data_4   = remove_junk($db->escape($_POST['data-4']));
      $data_5   = remove_junk($db->escape($_POST['data-5']));
      $date     = make_date();
      $query    = "UPDATE d_type_concept SET";
      $query   .=" con_name='{$data_1}',con_name_plural='{$data_2}',con_name_abb='{$data_3}',file_type_doc='{$data_4}',active='{$data_5}',last_mov='{$date}'";
      $query   .=" WHERE id ='{$data_d['id']}'";
      $result   = $db->query($query);
        if($result && $db->affected_rows() === 1){
          $session->msg('s',"Concepto Editada.");
          redirect('0-control_concept', false);
        } else {
          $session->msg('d','La Concepto no se puede editar.');
          redirect('0-control_concept', false);
        }
    } 
    else{
      $session->msg("d", $errors);
      redirect('0-control_concept', false);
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
        <a href="0-control_concept" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control Menu</a>
      </div>
    </div>

    <form method="post" action="0-edit_concept?id=<?php echo $data_d['id'];?>" class="clearfix">
      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="ID">No:</label>
          <p class="form-view"><?php echo remove_junk($data_d['id']);?></p>
        </td>

        <td class="text-center" style="width: 50%;">
          <label for="data-1">Concepto Singular:</label>
          <input type="text" class="text-center form-control" name="data-1" minlength="0" maxlength="150" value="<?php echo remove_junk($data_d['con_name']);?>">
        </td>

        <td class="text-center" style="width: 50%;">
          <label for="data-2">Concepto Plural:</label>
          <input type="text" class="text-center form-control" name="data-2" minlength="0" maxlength="150" value="<?php echo remove_junk($data_d['con_name_plural']);?>">
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-3">Abreviatura:</label>
          <input type="text" class="text-center form-control" name="data-3" minlength="0" maxlength="60" value="<?php echo remove_junk($data_d['con_name_abb']);?>">
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-4">Presentación:</label>
          <select class="form-control" name="data-4">
            <option value="">Seleccionar</option>
            <option value="1" <?php if($data_d['file_type_doc'] === "1"): echo "selected"; endif; ?>>Subsidios</option>
            <option value="2" <?php if($data_d['file_type_doc'] === "2"): echo "selected"; endif; ?>>Oficios</option>
          </select>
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
            <input type="radio" name="data-5" value="1" <?php if($data_d['active'] === "1"): echo "checked"; endif; ?>>Activo
            <br>
            <input type="radio" name="data-5" value="0" <?php if($data_d['active'] === "0"): echo "checked"; endif; ?>>Oculto
          </p>
        </td>
        <td class="text-center" style="width: 30%;">
        </td>
        </tr>
      </table>
      
      <table class="table">
        <td>
          <div id="botton-right">
            <a href="0-control_concept" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
            <button class="btn btn-upgrade" type="submit" name="0-edit_concept"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
          </div>
        </td> 
      </table>
    </form>

</div>
</div>
</div>


<?php include_once('layouts/footer.php'); ?>
