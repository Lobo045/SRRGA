<?php
  $page_title = 'Editar Menu';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);
  $user           = current_user();
  $usmod          = remove_junk(ucfirst($user['id']));
  $areas          = find_allactive('user_area');
  $level          = find_allactive('user_enc');
  $data_i         = find_by_id('0_table_submenu',(int)$_GET['submenu']);
  $data_menu      = (int)$_GET['menu'];
  $data_sub_menu  = (int)$_GET['submenu'];
  $data_depto     = $_GET['depto'];
?>

<?php
  if(isset($_POST['0-edit_sub_menu'])){
    $req_fields = array('data-2','data-3','data-4','data-6','data-8','data-9','data-10');
    validate_fields($req_fields);
    if(empty($errors))
    {
      $data_1     = remove_junk($db->escape($_POST['data-1']));//ID
      $data_2     = remove_junk($db->escape($_POST['data-2']));//Orden
      $data_3     = remove_junk($db->escape($_POST['data-3']));//Nombre
      $data_4     = remove_junk($db->escape($_POST['data-4']));//Color
      $data_5     = remove_junk($db->escape($_POST['data-5']));//Color Texto XX
      $data_6     = remove_junk($db->escape($_POST['data-6']));//Hypervinculo
      $data_8     = remove_junk($db->escape($_POST['data-8']));//Departamento
      $data_9     = remove_junk($db->escape($_POST['data-9']));//Detalle
      $data_10    = remove_junk($db->escape($_POST['data-10']));//Activo
      $data_11    = remove_junk($db->escape($_POST['data-11']));//Nivel
      $date       = make_date();
      $query      = "UPDATE 0_table_submenu SET";
      $query     .=" menu_ord='{$data_2}',menu_name='{$data_3}',menu_href='{$data_6}',menu_style='{$data_4}',menu_descript='{$data_9}',menu_dept='{$data_8}',menu_level='{$data_11}',active='{$data_10}',us_mod='{$usmod}',last_mov='{$date}'";
      $query     .=" WHERE id ='{$data_i['id']}'";
      $result     = $db->query($query);
        if($result && $db->affected_rows() === 1){
          $session->msg('s',"Menu editado. ");
          redirect('0-edit_menu?menu='.$data_menu.'&depto='.$data_depto.'', false);
        } else {
          $session->msg('d',' El menu no se puede editar.');
          redirect('0-edit_menu?menu='.$data_menu.'&depto='.$data_depto.'', false);
        }
    } 
    else{
      $session->msg("d", $errors);
      redirect('home', false);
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
      <span>Editar Menu.</span>
      </strong>
      <div class="pull-right">
      <a href="0-edit_menu?menu=<?php echo $data_menu?>&depto=<?php echo $data_depto?>" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Cancelar</a>
      </div>
    </div>

    <form method="post" action="0-edit_sub_menu?menu=<?php echo $data_menu?>&submenu=<?php echo $data_sub_menu?>&depto=<?php echo $data_depto?>" class="clearfix">
      <table class="table">
        <td class="text-center" style="width: 2%;">
          <label for="data-1">No:</label>
          <p class="form-view"><?php echo remove_junk($data_i['id']);?></p>
        </td>
        <td class="text-center" style="width: 2%;">
          <label for="data-2">Orden:</label>
          <input type="text" class="text-center form-control form-number" name="data-2" minlength="0" maxlength="1" value="<?php echo remove_junk($data_i['menu_ord']);?>">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-3">Nombre:</label>
          <input type="text" class="text-center form-control" name="data-3" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['menu_name']);?>">
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="data-4">Color:</label>
          <p class="form-view"><input type="color" name="data-4" value="<?php echo remove_junk($data_i['menu_style']);?>"></p>
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="data-5">Color en texto:</label>
          <p class="form-view"><?php echo remove_junk($data_i['menu_style']);?></p>
        </td>
      </table>
      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-6">Hypervinculo:</label>
          <input type="text" class="text-center form-control" name="data-6" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['menu_href']);?>">
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-8">Departamento:</label>
          <select class="form-control" name="data-8">
          <option value="">Seleccionar</option>
          <?php foreach ($areas as $area ):?>
          <option value="<?php echo $area['area_asig'];?>" <?php if($data_i['menu_dept'] === $area['id']): echo "selected"; endif; ?>>
          <?php echo ucwords($area['area_name']);?></option>
          <?php endforeach;?>
          </select>
        </td>

        <td class="text-center" style="width: 10%;">
            <label for="data-11">Nivel de Menu:</label>
            <select class="form-control" name="data-11">
            <option value="">Seleccionar</option>
            <?php foreach ($level as $lvl):?>
            <option value="<?php echo $lvl['id'];?>" <?php if($data_i['menu_level'] === $lvl['id']): echo "selected"; endif; ?>>
            <?php echo ucwords($lvl['enc_name']);?></option>
            <?php endforeach;?>
            </select>
          </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Detalle de Menu:</th></tr>
        <tr>
          <td align = "center">
            <textarea name="data-9" placeholder="detalle de Menu" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($data_i['menu_descript']);?></textarea>
          </td>
        </tr>
      </table>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 30%;" colspan = "3">Vista y seleccion en ventanas:</th>
        </tr>
        <tr>
        <td class="text-center" style="width: 30%;">
        </td>
        <td class="text-center" style="width: 10%;">
        <p class="form-view">
          <?php if($data_i['active'] === '0'):?>
          <input type="radio" name="data-10" value="1">Activo
          <br>
          <input type="radio" name="data-10" value="0" checked>Oculto
          <?php endif;?>
          <?php if($data_i['active'] === '1'):?>
          <input type="radio" name="data-10" value="1" checked>Activo
          <br>
          <input type="radio" name="data-10" value="0">Oculto
          <?php endif;?>
        </p>
        </td>
        <td class="text-center" style="width: 30%;">
        </td>
        </tr>
      </table>

      </table> 

      <table class="table">
        <td>
          <div id="botton-right">
            <a href="0-edit_menu?menu=<?php echo $data_menu?>&depto=<?php echo $data_depto?>" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Cancelar</a>
          <button class="btn btn-upgrade" type="submit" name="0-edit_sub_menu"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
          </div>
        </td> 
      </table>
    </form>

</div>
</div>
</div>

<?php include_once('layouts/footer.php'); ?>
