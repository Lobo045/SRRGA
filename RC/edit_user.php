<?php
  $page_title = 'Editar Usuario';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(2);
?>
<?php
  $userv      = $_SESSION["user_id"];
  $rev_user   = $_GET['id'];
  $e_user     = find_by_id('users',(int)$_GET['id']);
  $groups     = find_allactive('user_groups');
  $areas      = find_all_area();
  $encarg     = find_allactive('user_enc');
  $all_place  = find_all_place_active('places');
  $uscarg     = find_allactive('user_carg');
  if(!$e_user){
    $session->msg("d","Missing user id.");
    redirect('X');
  }
?>

<?php
//Update User basic info
  if(isset($_POST['update'])) {
    $req_fields = array('name','username','level','area','encarg');
    validate_fields($req_fields);
    if(empty($errors)){
      $id = (int)$e_user['id'];
      $u_per        = remove_junk($db->escape($_POST['user_per']));
      $name         = remove_junk($db->escape($_POST['name']));
      $ap_pat       = remove_junk($db->escape($_POST['ap_pat']));
      $ap_mat       = remove_junk($db->escape($_POST['ap_mat']));
      $cp_us        = remove_junk($db->escape($_POST['cp_us']));
      $username     = remove_junk($db->escape($_POST['username']));
      $level        = (int)$db->escape($_POST['level']);
      $area         = (int)$db->escape($_POST['area']);
      $user_enc     = (int)$db->escape($_POST['encarg']);
      $user_carg    = (int)$db->escape($_POST['user-carg']);
      $status       = remove_junk($db->escape($_POST['status']));
      $inhab        = remove_junk($db->escape($_POST['inhab']));
      $pla_us       = remove_junk($db->escape($_POST['pla-us']));
      $perusgene    = remove_junk($db->escape($_POST['per_gene']));
      $peruscap     = remove_junk($db->escape($_POST['per_cap']));
      $peruscorr    = remove_junk($db->escape($_POST['per_corr']));
      $perusbrig    = remove_junk($db->escape($_POST['per_brig']));
      $auth_brig    = remove_junk($db->escape($_POST['auth_brig']));
      $sign_ima     = remove_junk($db->escape($_POST['sign-ima']));
      $sql = "UPDATE users SET user_per ='{$u_per}',name ='{$name}',ap_pat ='{$ap_pat}',ap_mat ='{$ap_mat}', cp_inf='{$cp_us}',
              username ='{$username}',user_level='{$level}',user_dept='{$area}',user_enc='{$user_enc}',
              status='{$status}',user_inhab='{$inhab}',us_per_gene='{$perusgene}',us_per_cap='{$peruscap}',
              us_per_corr='{$peruscorr}',us_per_brig='{$perusbrig}',pla_us='{$pla_us}',user_carg='{$user_carg}',brig_active='{$auth_brig}',sign_image='{$sign_ima}'
              WHERE id='{$db->escape($id)}'";
      $result = $db->query($sql);
        if($result && $db->affected_rows() === 1){
        $session->msg('s',"Cuenta Actualizada");
        redirect('edit_user.php?id='.(int)$e_user['id'], false);
        } else {
        $session->msg('d',' Lo siento no se actualizó los datos.');
        redirect('edit_user.php?id='.(int)$e_user['id'], false);
        }
    } else {
      $session->msg("d", $errors);
      redirect('edit_user.php?id='.(int)$e_user['id'],false);
    }
  }
?>

<?php
  // Update user password
  if(isset($_POST['update-pass'])) {
    $req_fields = array('password');
    validate_fields($req_fields);
    if(empty($errors)){
            $id = (int)$e_user['id'];
      $password = remove_junk($db->escape($_POST['password']));
      $h_pass   = sha1($password);
            $sql = "UPDATE users SET password='{$h_pass}' WHERE id='{$db->escape($id)}'";
        $result = $db->query($sql);
          if($result && $db->affected_rows() === 1){
            $session->msg('s',"Se ha actualizado la contraseña del usuario. ");
            redirect('edit_user.php?id='.(int)$e_user['id'], false);
          } else {
            $session->msg('d','No se pudo actualizar la contraseña de usuario..');
            redirect('edit_user.php?id='.(int)$e_user['id'], false);
          }
    } else {
      $session->msg("d", $errors);
      redirect('edit_user.php?id='.(int)$e_user['id'],false);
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
        <span class="glyphicon-panel glyphicon-user"></span>
          Restablecer Contraseña de: <?php echo remove_junk(ucwords($e_user['name'])); ?>
        </strong>
      </div>
      <div class="panel-body">
        <form action="edit_user?id=<?php echo (int)$e_user['id'];?>" method="post" class="clearfix">
          <div class="form-group">
          <table class="table">
          <td class="text-center"><label for="password" class="control-label">Contraseña:</label></td>
          <td class="text-center"><input type="password" class="form-control" name="password" placeholder="Ingresa la nueva contraseña" required></td>
          </table>
          </div>
          <div class="form-group clearfix">
          <table class="table">
          <td class="text-center">
          <div id="botton-right">
          <button type="submit" name="update-pass" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\edit.png">Restablecer</button>
          </div>  
        </td>
          </table>
          </div>
        </form>
      </div>
    </div>
  </div>


<div class="col-md-12">
<div class="panel panel-default">
  <div class="panel-heading clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-user"></span>
      Actualiza cuenta de: <?php echo remove_junk(ucwords($e_user['name'])); ?>
    </strong>
    <div id="botton-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
    </div>
  </div>

<div class="panel-body">
<form method="post" action="edit_user.php?id=<?php echo (int)$e_user['id'];?>" class="clearfix">

<table class="table">
<tr>
  <th class="text-center"></th>
  <th class="text-center"><h4>Datos del Usuario</h4></th>
  <th class="text-center"></th>
</tr>
</table>

<table class="table">
  <tr>

  <td class="text-center" style="width: 20%;">
      <label for="user_per" class="control-label">Titulo:</label>
      <input type="text" class="form-control" name="user_per" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo remove_junk(ucwords($e_user['user_per'])); ?>">
    </td>
    <td class="text-center" style="width: 20%;">
      <label for="name" class="control-label">Nombre:</label>
      <input type="text" class="form-control" name="name" value="<?php echo remove_junk(ucwords($e_user['name'])); ?>">
    </td>
    <td class="text-center" style="width: 20%;">
      <label for="name" class="control-label">Apellido Pat:</label>
      <input type="text" class="form-control" name="ap_pat" value="<?php echo remove_junk(ucwords($e_user['ap_pat'])); ?>">
    </td>
    <td class="text-center" style="width: 20%;">
      <label for="name" class="control-label">Apellido Mat:</label>
      <input type="text" class="form-control" name="ap_mat" value="<?php echo remove_junk(ucwords($e_user['ap_mat'])); ?>">
    </td>
  </tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 20%;">
      <label for="name" class="control-label">CURP:</label>
      <input type="cp_us" class="form-control" name="cp_us" maxlength="18" value="<?php echo remove_junk(ucwords($e_user['cp_inf'])); ?>">
    </td>
    <td class="text-center" style="width: 20%;">
      <label for="username" class="control-label">Usuario:</label>
      <input type="text" class="form-control" name="username" value="<?php echo remove_junk(ucwords($e_user['username'])); ?>">
    </td>
  </tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 20%;">
      <label for="pla-us" class="control-label">Ubicacion del Usuario:</label>
      <select class="form-control" name="pla-us" required>
      <option value="">Ubicacion</option>
      <?php  foreach ($all_place as $apla):?>
      <option value="<?php echo (int)$apla['id'];?>" <?php if($e_user['pla_us'] === $apla['id']): echo "selected"; endif; ?>>
      <?php echo $apla['place'] ?></option>
      <?php endforeach; ?>
      </select>
    </td>
    <td class="text-center" style="width: 20%;">
      <label for="inhab">Estado de Trabajo:</label>
      <select class="form-control" name="inhab">
      <option <?php if($e_user['user_inhab'] === '1') echo 'selected="selected"';?>value="1">Empleado</option>
      <option <?php if($e_user['user_inhab'] === '0') echo 'selected="selected"';?> value="0">Desocupado</option>
      </select>
    </td>
  </tr>
</table>

<table class="table">
<tr>
  <th class="text-center"></th>
  <th class="text-center"><h4>Datos de Sistema</h4></th>
  <th class="text-center"></th>
</tr>
</table>

<table class="table">
<tr>
  <td class="text-center" style="width: 20%;">
    <label for="area">Area Asignada:</label>
    <select class="form-control" name="area">
    <?php foreach ($areas as $area ):?>
    <option <?php if($area['area_asig'] === $e_user['user_dept']) echo 'selected="selected"';?> value="<?php echo $area['area_asig'];?>"><?php echo ucwords($area['area_name']);?></option>
    <?php endforeach;?></td>
    </select>
  </td>
  <td class="text-center" style="width: 20%;">
    <label for="user-carg" class="control-label">Cargo en Area:</label>
    <select class="form-control" name="user-carg" required>
    <option value="">Seleccionar</option>
    <?php  foreach ($uscarg as $carg):?>
    <option value="<?php echo (int)$carg['id'];?>" <?php if($e_user['user_carg'] === $carg['id']): echo "selected"; endif; ?>>
    <?php echo $carg['us_enc'] ?></option>
    <?php endforeach; ?>
    </select>
  </td>
  <td class="text-center" style="width: 20%;">
    <label for="status">Acceso al Sistema:</label>
    <select class="form-control" name="status">
    <option <?php if($e_user['status'] === '1') echo 'selected="selected"';?>value="1">Activo</option>
    <option <?php if($e_user['status'] === '0') echo 'selected="selected"';?> value="0">Inactivo</option>
    </select>
  </td>
</tr>
</table>

<table class="table">
<tr>
  <td class="text-center" style="width: 20%;">
    <label for="level">Vista Paginas: (No definido Correctamente)</label>
    <select class="form-control" name="level">
    <?php foreach ($groups as $group ):?>
    <option <?php if($group['group_level'] === $e_user['user_level']) echo 'selected="selected"';?> value="<?php echo $group['group_level'];?>"><?php echo ucwords($group['group_name']);?></option>
    <?php endforeach;?>
    </select>
  </td>
  <td class="text-center" style="width: 20%;">
    <label for="encarg">Nivel de Cargo en Sistema: (No definido Correctamente)</label>
    <select class="form-control" name="encarg">
    <?php foreach ($encarg as $encar ):?>
    <option <?php if($encar['enc_asig'] === $e_user['user_enc']) echo 'selected="selected"';?> value="<?php echo $encar['enc_asig'];?>"><?php echo ucwords($encar['enc_name']);?></option>
    <?php endforeach;?>
    </select>
  </td>
</tr>
</table>

<table class="table">
<tr>
  <th class="text-center"></th>
  <th class="text-center"><h4>Firma</h4></th>
  <th class="text-center"></th>
</tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 20%;">
      <label for="sign-ima" class="control-label">Direccion Firma: (a partir de libs)</label>
      <input type="text" class="form-control" name="sign-ima" value="<?php echo remove_junk($e_user['sign_image']); ?>">
    </td>
  </tr>
  <td class="text-center" style="width: 20%;">
    <?php
    $sign       = remove_junk(ucfirst($e_user['sign_image']));
    $sign       = $sign.'.png';
    ?>
  <p class='text-center'><img src='<?php echo $sign?>' alt='N/A'></p>
  </tr>
</table>

            
<table class="table">
  <tr>
    <th class="text-center"></th>
    <th class="text-center"><h4>Permisos Especiales</h4></th>
    <th class="text-center"></th>
  </tr>
</table>

            <table class="table table-bordered">
            <tr>
            <td class="text-center" style="width: 20%;">
              <?php if($e_user['us_per_gene'] === '0'):?>
                <label for="per_gene" class="control-label">Botones Consultas:</u></label>
                <br>
                <input type="radio" name="per_gene" value="1">Activos
                <br>
                <input type="radio" name="per_gene" value="0" checked>Desabilitados
              <?php endif;?>

              <?php if($e_user['us_per_gene'] === '1'):?>
                      <label for="per_gene" class="control-label">Botones Consultas:</u></label>
                      <br>
                      <input type="radio" name="per_gene" value="1" checked>Activos
                      <br>
                      <input type="radio" name="per_gene" value="0">Desabilitados
              <?php endif;?>
            </td>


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
              <?php if($e_user['us_per_corr'] === '0'):?>
                <label for="per_corr" class="control-label">Botones Corrección:</u></label>
                <br>
                <input type="radio" name="per_corr" value="1">Activos
                <br>
                <input type="radio" name="per_corr" value="0" checked>Desabilitados
              <?php endif;?>

              <?php if($e_user['us_per_corr'] === '1'):?>
                      <label for="per_corr" class="control-label">Botones Corrección:</u></label>
                      <br>
                      <input type="radio" name="per_corr" value="1" checked>Activos
                      <br>
                      <input type="radio" name="per_corr" value="0">Desabilitados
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

            <td class="text-center" style="width: 20%;">
              <?php if($e_user['brig_active'] === '0'):?>
                <label for="auth_brig" class="control-label">Autorizado asistir a brigadas:</u></label>
                <br>
                <input type="radio" name="auth_brig" value="1">Autorizado
                <br>
                <input type="radio" name="auth_brig" value="0" checked>No Autorizado
              <?php endif;?>

              <?php if($e_user['brig_active'] === '1'):?>
                      <label for="auth_brig" class="control-label">Autorizado asistir a brigadas:</u></label>
                      <br>
                      <input type="radio" name="auth_brig" value="1" checked>Autorizado
                      <br>
                      <input type="radio" name="auth_brig" value="0">No Autorizado
              <?php endif;?>
            </td>
            </tr>
            </table>

<table class="table" style="border-collapse: collapse; width: 100%;">
<td class="text-center" style="width: 40%;">
</td>
<td class="text-center" style="width: 5%;">
<button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
</td>
<td class="text-center" style="width: 5%;">
<button class="btn btn-accept" type="submit" name="update"><img class="img-botton" src=".\libs\css\img\W\accept.png">Actualizar</button>
</td>
</tr>
</Table>


        </form>
       </div>
     </div>
  </div>

<?php include_once('layouts/footer.php'); ?>
