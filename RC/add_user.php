<?php
  $page_title = 'Agregar usuarios';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
  $groups       = find_allactive('user_groups');
  $encarg       = find_allactive('user_enc');
  $uscarg       = find_allactive('user_carg');
  $all_place    = find_all_place_active('places');
  $areas  = find_allactive('user_area');
?>
<?php
  if(isset($_POST['add_user'])){

   $req_fields = array('name-in','app-pat','app-mat','cur_us','username','password','level','area','encarg' );
   validate_fields($req_fields);

   if(empty($errors)){
      $user_per   = remove_junk($db->escape($_POST['user_per']));
      $name       = remove_junk($db->escape($_POST['name-in']));
      $apppat     = remove_junk($db->escape($_POST['app-pat']));
      $appmat     = remove_junk($db->escape($_POST['app-mat']));
      $cp_us      = remove_junk($db->escape($_POST['cur_us']));
      $username   = remove_junk($db->escape($_POST['username']));
      $password   = remove_junk($db->escape($_POST['password']));
      $user_level = (int)$db->escape($_POST['level']);
      $user_area  = (int)$db->escape($_POST['area']);
      $user_enc   = (int)$db->escape($_POST['encarg']);
      $password = sha1($password);
      $status   = remove_junk($db->escape($_POST['status']));
      $user_pla = remove_junk($db->escape($_POST['user-pla']));
      $user_carg   = (int)$db->escape($_POST['user-carg']);
      $inhab   = remove_junk($db->escape($_POST['inhab']));
      $query = "INSERT INTO users (";
      $query .="user_per,name,ap_pat,ap_mat,cp_inf,username,password,user_level,user_enc,user_dept,status,pla_us,user_carg,user_inhab";
      $query .=") VALUES (";
      $query .=" '{$user_per}','{$name}','{$apppat}','{$appmat}','{$cp_us}','{$username}','{$password}','{$user_level}','{$user_enc}','{$user_area}','{$status}','{$user_pla}','{$user_carg}','{$inhab}'";
      $query .=")";
      if($db->query($query)){
        $addconf = us_conf();
        //sucess
        $session->msg('s'," Cuenta de usuario ha sido creada");
        redirect('add_user.php', false);
        } else {
        //failed
        $session->msg('d',' No se pudo crear la cuenta.');
        redirect('add_user.php', false);
      }
   } else {
     $session->msg("d", $errors);
      redirect('add_user.php',false);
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

    <div class="panel-heading clearfix">
      <strong><span class="glyphicon glyphicon-th"></span><span>Agregar usuario</span></strong>
    </div>

    <div class="panel-body">

        <form method="post" action="add_user.php">
            <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
             <tr>

             <td class="text-center" style="width: 10%;">
             <label for="user_per" class="control-label">Titulo:</label>
              <input type="text" class="form-control" name="user_per" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip">
              </td>

              <td class="text-center" style="width: 10%;">
                <label for="name">Nombre:</label>
                <input type="text" class="form-control" name="name-in" placeholder="Nombre" required>
                </td>

                <td class="text-center" style="width: 10%;">
                <label for="name">Apellido Paterno:</label>
                <input type="text" class="form-control" name="app-pat" placeholder="Apellido Pat" required>
                </td>

                <td class="text-center" style="width: 10%;">
                <label for="name">Apellido Materno:</label>
                <input type="text" class="form-control" name="app-mat" placeholder="Apellido Mat" required>
                </td>
        
                <td class="text-center" style="width: 10%;">
                <label for="username">CURP:</label>
                <input type="text" class="form-control" name="cur_us" placeholder="CURP" maxlength="18" required>
                </td>
              </tr>
            </table>

            <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
              <tr>
                <td class="text-center" style="width: 10%;">
                <label for="username">Usuario:</label>
                <input type="text" class="form-control" name="username" placeholder="Nombre de usuario">
                </td>

                <td class="text-center" style="width: 10%;">
                <label for="password">Contraseña</label>
                <input type="password" class="form-control" name ="password"  placeholder="Contraseña" required>
                </td>
              </tr>
            </table>

            <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
              <tr>
                <td class="text-center" style="width: 10%;">
                <label for="user-pla" class="control-label">Seleccionar Lugar:</label>
                <select class="form-control" name="user-pla" required>
                <option value="">Ubicacion</option>
                <?php  foreach ($all_place as $apla): // Prueba?>
                <option value="<?php echo (int)$apla['id'] //Prueba?>">
                <?php echo $apla['place'] ?></option>
                <?php endforeach; ?>
                </select>
                </td>


                <td class="text-center" style="width: 10%;">
                <label for="user-carg" class="control-label">Seleccionar Cargo:</label>
                <select class="form-control" name="user-carg" required>
                <option value="">Cargo</option>
                <?php  foreach ($uscarg as $carg): // Prueba?>
                <option value="<?php echo (int)$carg['id'] //Prueba?>">
                <?php echo $carg['us_enc'] ?></option>
                <?php endforeach; ?>
                </select>
                </td>

                <td class="text-center" style="width: 10%;">
                <label for="area">Área:</label>
                <select class="form-control" name="area">
                <option value="">Seleccionar</option>
                <?php foreach ($areas as $area ):?>
                <option value="<?php echo $area['area_asig'];?>"><?php echo ucwords($area['area_name']);?></option>
                <?php endforeach;?>
                </select>
                </td>

                <td class="text-center" style="width: 10%;">
                <label for="encarg">Asignación de Área:</label>
                <select class="form-control" name="encarg">
                <option value="">Seleccionar</option>
                <?php foreach ($encarg as $encar):?>
                <option value="<?php echo $encar['enc_asig'];?>"><?php echo ucwords($encar['enc_name']);?></option>
                <?php endforeach;?>
                </select>
                </td>
              </tr>
            </table>

            <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
              <tr>
              <td class="text-center" style="width: 10%;">
              <label for="inhab">Estado de Trabajo:</label>
              <select class="form-control" name="inhab">
              <option value="">Seleccionar</option>
              <option value="1">Empleado</option>
              <option value="0">Desocupado</option>
              </select>
            </td>

                <td class="text-center" style="width: 10%;">
                <label for="level">Nivel Menú:</label>
                <select class="form-control" name="level">
                <option value="">Seleccionar</option>
                <?php foreach ($groups as $group ):?>
                <option value="<?php echo $group['group_level'];?>"><?php echo ucwords($group['group_name']);?></option>
                <?php endforeach;?>
                </select>
                </td>
    
                <td class="text-center" style="width: 10%;">
                <label for="level">Estado:</label>
                <select class="form-control" name="status">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
                </select>
                </td>

                <td class="text-center" style="width: 5%;">
                </td>
              </tr>
            </table>
          
            <table class="table">
                <td class="text-center" style="width: 40%;">
                </td>
                <td class="text-center" style="width: 5%;">
                  <button class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</button>
                </td>
                <td class="text-center" style="width: 5%;">
              <button type="submit" name="add_user" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Guardar</button>
            </table>
        </form>
    </div>


  </div>
</div></div>

<?php include_once('layouts/footer.php'); ?>
