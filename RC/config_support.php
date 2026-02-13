<?php
  $page_title = 'Editar Usuario';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
?>
<?php
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $e_user = find_by_id('user_conf',(int)$usfix['id']);
  $groups  = find_allactive('user_groups');
  $areas  = find_allactive('user_area');
  $encarg = find_allactive('user_enc');
  if(!$e_user){
    $session->msg("d","Missing user id.");
    redirect('users.php');
  }
?>

<?php
//Update User basic info
  if(isset($_POST['update'])) {
    $req_fields = array();
    validate_fields($req_fields);
    if(empty($errors)){
        $id = (int)$e_user['id'];
        $configsupp = remove_junk($db->escape($_POST['conf_sup']));
        $peruscap = remove_junk($db->escape($_POST['per_cap']));
        $perusbrig = remove_junk($db->escape($_POST['per_brig']));
        $sql = "UPDATE user_conf SET conf_support ='{$configsupp}' WHERE id='{$usfix}'";
        $result = $db->query($sql);
          if($result && $db->affected_rows() === 1){
            $session->msg('s',"Configuracion Actualizada");
            redirect('support', false);
            //redirect('config_support.php?id='.(int)$e_user['id'], false);
          } else {
            $session->msg('d',' Lo siento no se actualizó los datos.');
            redirect('config_support.php', false);
          }
    } else {
      $session->msg("d", $errors);
      redirect('config_support.php?id='.(int)$e_user['id'],false);
    }
  }
?>

<?php include_once('layouts/header.php'); ?>
 <div class="row">
   <div class="col-md-12"> <?php echo display_msg($msg); ?> </div>
  <div class="col-md-12">
     <div class="panel panel-default">
       <div class="panel-heading">
        <strong>
        <img class="img-tittle" src=".\libs\css\img\B\user.png">
          Ajustes de Ventana Soportes
        </strong>
       </div>
       <div class="panel-body">
          <form method="post" action="config_support.php" class="clearfix">

            <div class="form-group">

            <table class="table">
            <tr>
            <td class="text-center" style="width: 7%;"><label for="status">Ajustes:</label></td>
            </tr>
            </table>

            <table class="table table-bordered">
            <tr>
            <td class="text-center" style="width: 5%;"></td>
            <td class="text-center" style="width: 20%;">
            <label for="per_gene" class="control-label">Mostrar Todas las Solicitudes de todos los Usuarios:</u></label>
              <?php if($e_user['conf_support'] === '0'):?>
                <br>
                <input type="radio" name="conf_sup" value="1">Activos
                <br>
                <input type="radio" name="conf_sup" value="0" checked>Desabilitados
              <?php endif;?>

              <?php if($e_user['conf_support'] === '1'):?>
                      <br>
                      <input type="radio" name="conf_sup" value="1" checked>Activos
                      <br>
                      <input type="radio" name="conf_sup" value="0">Desabilitados
              <?php endif;?>
            </td>

<?php if($uaenc === '0'): //No Mostrar?>
            <td class="text-center" style="width: 20%;">
              <?php if($e_user['us_per_cap'] === '0'):?>
                <label for="per_cap" class="control-label">Botones Captura:</u></label>
                <br>
                <input type="radio" name="per_cap" value="1">Activos
                <br>
                <input type="radio" name="per_cap" value="0" checked>Desabilitados
              <?php endif;?>

              <?php if($e_user['us_per_cap'] === '1'):?>
                      <label for="per_cap" class="control-label">Botones Captura:</u></label>
                      <br>
                      <input type="radio" name="per_cap" value="1" checked>Activos
                      <br>
                      <input type="radio" name="per_cap" value="0">Desabilitados
              <?php endif;?>
            </td>

            <td class="text-center" style="width: 20%;">
              <?php if($e_user['us_per_brig'] === '0'):?>
                <label for="per_brig" class="control-label">Botones Brigadas:</u></label>
                <br>
                <input type="radio" name="per_brig" value="1">Activos
                <br>
                <input type="radio" name="per_brig" value="0" checked>Desabilitados
              <?php endif;?>

              <?php if($e_user['us_per_brig'] === '1'):?>
                      <label for="per_brig" class="control-label">Botones Brigadas:</u></label>
                      <br>
                      <input type="radio" name="per_brig" value="1" checked>Activos
                      <br>
                      <input type="radio" name="per_brig" value="0">Desabilitados
              <?php endif;?>
            </td>

<?php endif;?>
             

            <td class="text-center" style="width: 5%;"></td>
            </td>
            </tr>
            </table>

            <table class="table">
            <tr>
            <td class="text-center" style="width: 5%;"></td>
            </td>

            </tr>
            </table>

            </div>

            <div class="form-group clearfix">
            <table class="table">
            <tr>
            <td>
            <div class="panel-body">
            <div class="col-md-10">
            <div class="input-group">
            <a class="btn btn-danger" href="support"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
            </div>
            </div>
            </div>
          </td>
            <td class="text-center" style="width: 5%;"></td>
            <td class="text-center" style="width: 5%;"><button type="submit" name="update" class="btn btn-info">Actualizar</button></td>
            <td class="text-center" style="width: 5%;"></td>
            </td>
            </tr>
            </table>
            </div>

        </form>
       </div>
     </div>
  </div>

 </div>
<?php include_once('layouts/footer.php'); ?>
