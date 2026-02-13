<?php
session_start();
require_once('includes/load.php');
?>

<?php
use_offline($_SESSION["user_id"]);
unset($_SESSION["user_id"]);
session_destroy();
session_commit();
  if(!$session->logout()) {redirect("../");}

  if(isset($_GET["session_expired"])) {
    $url .= "?session_expired=" . $_GET["session_expired"];
  }
?>
  
