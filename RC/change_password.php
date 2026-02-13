<?php
  $page_title = 'Cambiar contraseña';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>
<?php $user = current_user(); ?>
<?php
  if(isset($_POST['update'])){

    $req_fields = array('new-password','old-password','id' );
    validate_fields($req_fields);

    if(empty($errors)){
            $pwdr = remove_junk($_POST['new-password']);
            if (!preg_match("/^([a-zA-Z0-9áéíóúñÁÉÍÓÚÑ_@!#$%]+)$/i",$pwdr)){
            $session->msg("d", "La contraseña no debe tener otros Carateres señalados de @ ! # $ % _.");
            redirect('change_password',false);
            }

            if(strlen($pwdr) < 5){
              $session->msg("d", "La contraseña debe ser mayor de 5.");
              redirect('change_password',false);
            }
            
            if(strlen($pwdr) > 15){
              $session->msg("d", "La contraseña debe ser menor de 15.");
              redirect('change_password',false);
            }

            if (!preg_match('`[A-Z]`',$pwdr)){
              $session->msg("d", "La contraseña debe tener al menos una letra mayúscula.");
              redirect('change_password',false);
            }

            if (!preg_match('`[a-z]`',$pwdr)){
              $session->msg("d", "La contraseña debe tener al menos una letra Minúscula.");
              redirect('change_password',false);
            }

            if (!preg_match('`[0-9]`',$pwdr)){
              $session->msg("d", "La contraseña debe tener al menos un caracter numérico.");
              redirect('change_password',false);
            }

             if(sha1($_POST['old-password']) !== current_user()['password'] ){
               $session->msg('d', "Tu antigua contraseña no coincide");
               redirect('change_password',false);
             }

            $id = (int)$_POST['id'];
            $new = remove_junk($db->escape(sha1($_POST['new-password'])));
            $sql = "UPDATE users SET password ='{$new}' WHERE id='{$db->escape($id)}'";
            $result = $db->query($sql);
                if($result && $db->affected_rows() === 1):
                  $session->logout();
                  $session->msg('s',"Inicia sesión con tu nueva contraseña.");
                  redirect('../index', false);
                else:
                  $session->msg('d',' Lo siento, actualización falló.');
                  redirect('change_password', false);
                endif;
    } else {
      $session->msg("d", $errors);
      redirect('change_password',false);
    }
  }
?>
<?php include_once('layouts/header.php'); ?>
<div class="login-page">
    <div class="text-center">
       <h3>Cambiar Contraseña</h3>
    </div>

     <p class="form-view text-center">
      <br>1: Debe ser Mayor de 5 caracteres y Menos de 15.</br>
      <br>2: Puede contener caracteres @ ! # $ % _. (Opcional)</br>
      <br>3: No puede tener espacios en blanco.</br>
      <br>4: Al menos una letra Mayúscula.</br>
      <br>5: Al menos una letra Minúscula.</br>
      <br>6: Al menos un Numero.</br>
    </p>

     <?php echo display_msg($msg); ?>
      <form method="post" action="change_password" class="clearfix">
        <div class="form-group">
              <label for="oldPassword" class="control-label">Contraseña Actual</label>
              <input type="password" class="form-control" name="old-password" placeholder="Ingrese contraseña con la que Ingreso" required>
        </div>
        <div class="form-group">
              <label for="newPassword" class="control-label">Nueva contraseña</label>
              <input type="password" class="form-control" name="new-password" placeholder="Ingrese la contraseña de su preferencia" required>
        </div>
        <div class="form-group clearfix">


        <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
          <a class="btn btn-danger" href="edit_account"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>

        <td class="text-center" style="width: 5%;">
          <input type="hidden" name="id" value="<?php echo (int)$user['id'];?>">
          <button type="submit" name="update" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-ok"></span>Cambiar</button>
        </td>
      </table>
        </div>
    </form>
</div>
<?php include_once('layouts/footer.php'); ?>
