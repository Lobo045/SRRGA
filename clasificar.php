<?php
// NOTA: Se debe Revisar si algun Firewall en maquina o Modem no trae Habilitado bloquear Cookies
    require_once('0-includes_login/load.php');
    $userlogin  = current_user();
    $usarea     = remove_junk(ucfirst($userlogin['user_dept']));
?>

<?php 
  // Area Sistemas
  if (empty($usarea)){
    redirect('logout',false);
  }
  elseif ($usarea === '0'){
    redirect('logout',false);
  }
  elseif ($inhab  === '0'){
    $session->msg('d',"El usuario no se encuentra Empleado. ");
    redirect('logout',false);
  }
  elseif ($status  === '0'){
    $session->msg('d',"El usuario no se encuentra Habilitado. ");
    redirect('logout',false);
  }
  else{
    redirect('./RC',false);
  }
?>