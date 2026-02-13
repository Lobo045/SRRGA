<?php
  session_start();
  require_once('0-includes_login/load.php');
  use_offline($_SESSION["user_id"]);

  if(isset($_SESSION["32_info"])){
    unset($_SESSION["32_info"]);
  }

  unset($_SESSION["user_id"]);
  session_destroy();
  session_commit();


  if(empty($_GET['data'])){
    if(!$session->logout()) 
    {redirect("../");}
  }
  if($_GET['data'] === 'logout'){
    if(!$session->logout()) 
    {$session->msg('w','Expulsado por inactividad.'); redirect('index?data=logout',false);}
  }
?>
  
