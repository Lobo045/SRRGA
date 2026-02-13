<?php
  $errors = array();

function encri_d_block($str){
  $str = openssl_encrypt($str,CIPV_C_4,ENCK_C_4);
  return $str;
}

 /*--------------------------------------------------------------*/
 /* Function for Remove escapes special
 /* characters in a string for use in an SQL statement
 /*--------------------------------------------------------------*/
function real_escape($str){
  global $con;
  $escape = mysqli_real_escape_string($con,$str);
  return $escape;
}
/*--------------------------------------------------------------*/
/* Function for Remove html characters
/*--------------------------------------------------------------*/
function remove_junk($str){
  $str = nl2br($str);
  $str = htmlspecialchars(strip_tags($str, ENT_QUOTES));
  return $str;
}
/*--------------------------------------------------------------*/
/* Function for Uppercase first character
/*--------------------------------------------------------------*/
function first_character($str){
  $val = str_replace('-'," ",$str);
  $val = ucfirst($val);
  return $val;
}
/*--------------------------------------------------------------*/
/* Function for Checking input fields not empty
/*--------------------------------------------------------------*/
function validate_fields($var){
  global $errors;
  foreach ($var as $field) {
    $val = remove_junk($_POST[$field]);
    if(isset($val) && $val==''){
      $errors = $field ." No puede estar en blanco.";
      return $errors;
    }
  }
}
/*--------------------------------------------------------------*/
/* Function for Display Session Message
   Ex echo displayt_msg($message);
/*--------------------------------------------------------------*/
function display_msg($msg =''){
   $output = array();
   if(!empty($msg)) {
      foreach ($msg as $key => $value) {
         $output  = "<div class=\"alert alert-{$key}\">";
         //$output .= "<a href=\"#\" class=\"close\" data-dismiss=\"alert\">&times;</a>";//
         $output .= remove_junk(first_character($value));
         $output .= "</div>";
      }
      return $output;
   } else {
     return "" ;
   }
}
/*--------------------------------------------------------------*/
/* Function for redirect
/*--------------------------------------------------------------*/
function redirect($url, $permanent = false)
{
  if (headers_sent() === false)
  {
    header('Location: ' . $url, true, ($permanent === true) ? 301 : 302);
    }
    exit();
}

/*--------------------------------------------------------------*/
 /* Funcion para Detectar Explorador
 /*--------------------------------------------------------------*/
 function get_browser_name($user_agent)
 {
     if (strpos($user_agent, 'MSIE') || strpos($user_agent, 'Trident/7')) return '1';
     elseif (strpos($user_agent, 'Mobile Safari/')) return '7';
     elseif (strpos($user_agent, 'Opera') || strpos($user_agent, 'OPR/')) return '6';
     elseif (strpos($user_agent, 'Edge')) return '2';
     elseif (strpos($user_agent, 'Firefox')) return '5';
     elseif (strpos($user_agent, 'Chrome')) return '3';
     elseif (strpos($user_agent, 'Safari')) return '4';
     return '0';
 }
 
 /*--------------------------------------------------------------*/
 /* Funcion para detectar Sistema Operativo
 /*--------------------------------------------------------------*/
 
 function get_os_name($user_agent)
 {
     if (strpos($user_agent, 'Windows NT 5.1')) return '2';
     elseif (strpos($user_agent, 'Windows NT 6.0')) return '3';
     elseif (strpos($user_agent, 'Windows NT 6.1')) return '4';
     elseif (strpos($user_agent, 'Windows NT 6.2')) return '5';
     elseif (strpos($user_agent, 'Windows NT 6.3')) return '6';
     elseif (strpos($user_agent, 'Windows NT 10.0')) return '7';
     elseif (strpos($user_agent, 'Windows')) return '1';
     elseif (strpos($user_agent, 'Ubuntu')) return '51';
     elseif (strpos($user_agent, 'Macintosh')) return '100';
     elseif (strpos($user_agent, 'iPhone')) return '150';
     elseif (strpos($user_agent, 'iPad')) return '200';
     elseif (strpos($user_agent, 'iPod')) return '250';
     elseif (strpos($user_agent, 'Android')) return '300';
     elseif (strpos($user_agent, 'Linux')) return '50';
     return '0';
 }


/*--------------------------------------------------------------*/
/* Function for Readable date time
/*--------------------------------------------------------------*/
function read_date($str){
     if($str)
      return date('d/m/Y g:i:s a', strtotime($str));
     else
      return null;
  }

/*--------------------------------------------------------------*/
/* Function for Readable date
/*--------------------------------------------------------------*/
function read_dateofftime($str){
  if($str)
   return date('d/m/Y', strtotime($str));
  else
   return null;
}

/*--------------------------------------------------------------*/
/* Function for solicitud.php (Date Off time)
/*--------------------------------------------------------------*/
function dateofftime($str){
  if($str)
   return date('Y-m-d', strtotime($str));
  else
   return null;
}

/*--------------------------------------------------------------*/
/* Funcion de Advertencia
/*--------------------------------------------------------------*/
function read_dateadv($str){
  if($str)
   return date('d/m/Y', strtotime($str));
  else
   return null;
}

/*--------------------------------------------------------------*/
/* Function for  Readable Make date time
/*--------------------------------------------------------------*/
function make_date(){
  return strftime("%Y-%m-%d %H:%M:%S", time());
}
/*--------------------------------------------------------------*/
/* Function for  Readable date time
/*--------------------------------------------------------------*/
function count_id(){
  static $count = 1;
  return $count++;
}
/*--------------------------------------------------------------*/
/* Function for Creting random string
/*--------------------------------------------------------------*/
function randString($length = 1)
{
  $str='';
  $cha = "0123456789abcdefghijklmnopqrstuvwxyz";

  for($x=0; $x<$length; $x++)
   $str .= $cha[mt_rand(0,strlen($cha))];
  return $str;
}


/*--------------------------------------------------------------*/
/* Function Logout
/*--------------------------------------------------------------*/

function isLoginSessionExpired() {
	$login_session_duration = 5; 
	$current_time = time(); 
	if(isset($_SESSION['loggedin_time']) and isset($_SESSION["user_id"])){  
		if(((time() - $_SESSION['loggedin_time']) > $login_session_duration)){ 
			return true; 
		} 
	}
	return false;
}









