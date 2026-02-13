<?php
  $page_title = 'Editar Cuenta';
  require_once('includes/load.php');
   page_require_level(10);
?>
<?php
//update user image
  if(isset($_POST['submit'])) {
  $photo = new Media();
  $user_id = (int)$_POST['user_id'];
  $photo->upload($_FILES['file_upload']);
  if($photo->process_user($user_id)){
    $session->msg('s','La foto fue subida al servidor.');
    redirect('edit_account.php');
    } else{
      $session->msg('d',join($photo->errors));
      redirect('edit_account.php');
    }
  }
?>
<?php
 //update user other info
  if(isset($_POST['update'])){
    $req_fields = array('name','username' );
    validate_fields($req_fields);
    if(empty($errors)){
             $id = (int)$_SESSION['user_id'];
           $name = remove_junk($db->escape($_POST['name']));
       $username = remove_junk($db->escape($_POST['username']));
            $sql = "UPDATE users SET name ='{$name}', username ='{$username}' WHERE id='{$id}'";
    $result = $db->query($sql);
          if($result && $db->affected_rows() === 1){
            $session->msg('s',"Cuenta actualizada. ");
            redirect('edit_account.php', false);
          } else {
            $session->msg('d',' Lo siento, actualización falló.');
            redirect('edit_account.php', false);
          }
    } else {
      $session->msg("d", $errors);
      redirect('edit_account.php',false);
    }
  }
?>
<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading">
      <div class="panel-heading clearfix">
      <strong>
        <span class="glyphicon glyphicon-cog"></span> <span>Configuracion</span>
      </strong>
      </div>
    </div>
    <div class="panel-body">
      <div class="row">
          <form class="form" action="edit_account.php" method="POST" enctype="multipart/form-data">
            <table class="table">
              <tr>
                <th class="text-center" style="width: 2%;">Cambiar Imagen.</th>
              </tr>
            </table>
            <table class="table">
              <tbody>
                <tr>
                  <td style="width: 5%;"> </td>
                  <td style="width: 10%;"><img class="img-circle img-size-2" src="uploads/users/<?php echo $user['image'];?>" alt=""></td>
                  <td style="width: 20%;">
                    <div class="input-group">
                      <span class="input-group-btn"><label class="btn btn-primary">Agregar Imagen&hellip;<input type="file" name="file_upload" multiple="multiple" style="display: none;" ></label></span><input type="text" class="form-control" readonly>
                    </div>
                  </td>
                </tr>
              <tbody>
            </table>

            <table class="table">
              <tr>
                <td style="width: 40%;"></td>
                <td style="width: 5%;"><input type="hidden" name="user_id" value="<?php echo $user['id'];?>"><button type="submit" name="submit" class="btn btn-warning">Remplazar Imagen</button></td>
              </tr>
            </table>
          </form>


          <form method="post" action="edit_account.php?id=<?php echo (int)$user['id'];?>" class="clearfix">
            <table class="table">
              <tr>
                <th class="text-center" style="width: 2%;">Cambiar Contraseña.</th>
              </tr>
            </table>
            <table class="table">
              <tbody>
                <tr>
                  <td style="width: 10%;"><label for="name" class="control-label">Nombre</label><input readonly="readonly" disabled="true" type="name" class="form-control" name="name" value="<?php echo remove_junk(ucwords($user['name'])); ?> <?php echo remove_junk(ucwords($user['ap_pat'])); ?> <?php echo remove_junk(ucwords($user['ap_mat'])); ?>"></td>
                  <td style="width: 10%;"><label for="username" class="control-label">Usuario</label><input readonly="readonly" disabled="true" type="text" class="form-control" name="username" value="<?php echo remove_junk(ucwords($user['username'])); ?>"></td>
                </tr>
            </table>
            <table class="table">
              <tr>
                <td style="width: 40%;"></td>
                <td style="width: 5%;"><a href="change_password.php" title="change password" class="btn btn-danger pull-right">Cambiar contraseña</a></td>
              </tr>
            </table>
          </form>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
