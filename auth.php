<?php include_once('0-includes_login/load.php'); ?>
<?php

$req_fields = array('username','password');
validate_fields($req_fields);
$username   = remove_junk($_POST['username']);
$password   = remove_junk($_POST['password']);
$userrol    = remove_junk($_POST['user_level']);
$osname     = get_os_name($_SERVER['HTTP_USER_AGENT']);
$browser    = get_browser_name($_SERVER['HTTP_USER_AGENT']);
$sessionlog = session_id();
$ip_now     = $_SERVER['REMOTE_ADDR'];
//$username   = preg_replace("/\s+/", "", trim($username)); //Quita espacios en blanco

if(empty($_POST['username'] && $_POST['password'])){
  include_once "0-libs_login/php/b_ip_data.php";
  //shell_exec("powershell.exe -c (New-Object Media.SoundPlayer C:\windows\Media\MBGO.wav).PlaySync();");
  $session->msg("w", "Intente de nuevo");
  //redirect('403',false);
  redirect('./',false);
}
else{
  if(strlen($username) < 6){
    $session->msg("d", "Nombre de usuario y/o contraseña incorrecto.");
    include_once "0-libs_login/php/count_v_err_user.php";
    redirect('./',false);
  }

  //Debe ser Menor que 19
  if(strlen($username) > 19){
    $session->msg("d", "Nombre de usuario y/o contraseña incorrecto.");
    include_once "0-libs_login/php/count_v_err_user.php";
    redirect('./',false);
  }

  //if (!preg_match("/^[a-zA-Z0-9-_-ñ]+$/",$username)){
  //  $session->msg("d", "Error, favor de contactar al administrador.");
    //include_once "0-libs_login/php/count_v_err.php";
  //  redirect('./',false);
  //}

  if (!preg_match("/^([a-zA-Z0-9áéíóúñÁÉÍÓÚÑ_@!#$%]+)$/i",$username)){
    $session->msg("d", "Nombre de usuario y/o contraseña incorrecto.");
    include_once "0-libs_login/php/count_v_err.php";
    redirect('./',false);
  }

  if (!preg_match("/^([a-zA-Z0-9áéíóúñÁÉÍÓÚÑ_@!#$%]+)$/i",$password)){
    $session->msg("d", "Nombre de usuario y/o contraseña incorrecto.");
    include_once "0-libs_login/php/count_v_err.php";
    redirect('./',false);
  }

  //---------  Permite Estas letras Incluyendo Acentos, ñÑ y Espacios--------------//
  //if (!preg_match("/^([a-zA-Z0-9\sáéíóúñÁÉÍÓÚÑ_]+)$/i",$username)){
  //  $session->msg("d", "Error, favor de contactar al administrador (No permitir Cararcter Extraños).");
  //  //include_once "0-libs_login/php/count_v_err.php";
  //  redirect('./',false);
  //}

  if(strlen($password) < 5){
    $session->msg("d", "Nombre de usuario y/o contraseña incorrecto.");
    //include_once "0-libs_login/php/count_v_err_user.php";
    redirect('./',false);
  }

  if(strlen($password) > 15){
    $session->msg("d", "Nombre de usuario y/o contraseña incorrecto.");
    //include_once "0-libs_login/php/count_v_err_user.php";
    redirect('./',false);
  }

  //if (!preg_match('`[a-z]`',$password)){
  //  $session->msg("d", "La clave debe tener al menos una letra minúscula.");
  //  redirect('./',false);
  //}

  //if (!preg_match('`[A-Z]`',$password)){
  //  $session->msg("d", "La clave debe tener al menos una letra mayúscula.");
  //  redirect('./',false);
  //}

  //if (!preg_match('`[0-9]`',$password)){
  //  $session->msg("d", "La clave debe tener al menos un caracter numérico.");
  //  redirect('./',false);
  //}

  else {
    if(empty($errors)){
      $user_id = authenticate($username, $password);
      $validator = validate($user_id);
      if($user_id){
        if($validator === '0'){
          $session->msg("d", "Nombre de usuario y/o contraseña incorrecto.");
          include_once "0-libs_login/php/count_v_Idle.php";
          include_once "0-libs_login/php/count_v_Idle_ip.php";
          redirect('./',false);
        }
        
        //create session with id
          $session->login($user_id);
          $user     = current_user();
          $online   = remove_junk(ucfirst($user['us_online']));
          $last_ip  = remove_junk(ucfirst($user['last_ip']));
          
          if($last_ip <> $ip_now){
            if($online === '1'){
              use_offline($_SESSION["user_id"]);
              unset($_SESSION["user_id"]);
              session_unset($_SESSION["user_id"]);
              session_destroy($_SESSION["user_id"]);
              $session->msg("d", "El usuario ya esta conectado, se esta cerrando la otra sesión, intente de nuevo.");
              redirect('./',false);
            }else{
              //Update Sign in time
              updateLastLogIn($user_id);
              use_login($user_id,$username,$osname,$browser,$sessionlog);
              use_online($user_id);
              $session->msg("s", "Bienvenido.");
              redirect('clasificar',false);
            }
          }
          else{
            //Update Sign in time
            updateLastLogIn($user_id);
            use_login($user_id,$username,$osname,$browser,$sessionlog);
            use_online($user_id);
            $session->msg("s", "Bienvenido.");
            redirect('clasificar',false);
          }
      } else {
        $session->msg("d", "Nombre de usuario y/o contraseña incorrecto.");
        include_once "0-libs_login/php/count_v_err_user.php";
        use_logerr($username,$osname,$browser,$sessionlog);
        redirect('./',false);
      }
    } else {
        $session->msg("d", $errors);
        redirect('./',false);
    }
  }
}
?>