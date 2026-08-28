<?php
 $errors = array();
  setlocale(LC_ALL, 'en_GB.UTF-8');

  function bytes($bytes, $decimals = 2) {
    $unit_list = array('B', 'KB', 'MB', 'GB', 'PB');
    if ($bytes == 0) {
      return $bytes . ' ' . $unit_list[0];
    }
    $unit_count = count($unit_list);
    for ($i = $unit_count - 1; $i >= 0; $i--) {
      $power = $i * 10;
      if (($bytes >> $power) >= 1)
        return round($bytes / (1 << $power), $decimals) . ' ' . $unit_list[$i];
    }
  }


function encri_d_block($str){
  $str = openssl_encrypt($str,CIPV_C_4,ENCK_C_4);
  return $str;
}

function decri_d_block($str){
  $str = openssl_decrypt($str,CIPV_C_4,ENCK_C_4);
  return $str;
}  
  
/*--------------------------------------------------------------*/
/* Function for Remove escapes special
/*--------------------------------------------------------------*/
 function spec_cha_e($str){
  $str = openssl_encrypt($str,CIPV_C_2,ENCK_C_2);
  $str = str_replace(array( '+', '=', '/' ),array( '-', ',', '_' ), $str);
  return $str;
}

/*--------------------------------------------------------------*/
/* Function for Remove escapes special
/*--------------------------------------------------------------*/
function spec_cha_d($str){
  $str = str_replace(array( '-', ',', '_' ),array( '+', '=', '/' ), $str);
  $str = openssl_decrypt($str,CIPV_C_2,ENCK_C_2);
  return $str;
}

/*--------------------------------------------------------------*/
/* Function for Remove escapes special
/*--------------------------------------------------------------*/
function encri_d_form($str){
  $str = openssl_encrypt($str,CIPV_C_3,ENCK_C_3);
  return $str;
}

/*--------------------------------------------------------------*/
/* Function for Remove escapes special
/*--------------------------------------------------------------*/
function decri_d_form($str){
  $str = openssl_decrypt($str,CIPV_C_3,ENCK_C_3);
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
/* Function to log an admin physical delete (folios/remesas/pagos) */
/*--------------------------------------------------------------*/
function log_admin_delete($tabla, $record_id, $detail, $us_add){
  global $db;
  $tabla  = $db->escape($tabla);
  $detail = $db->escape($detail);
  $us_add = $db->escape($us_add);
  $db->query("INSERT INTO admin_delete_log (tabla, record_id, detail_log, us_add) VALUES ('{$tabla}', ".(int)$record_id.", '{$detail}', '{$us_add}')");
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
         $output .= "<a href=\"#\" class=\"close\" data-dismiss=\"alert\">&times;</a>";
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
/* Function for find out total saleing price, buying price and profit
/*--------------------------------------------------------------*/
function total_price($totals){
   $sum = 0;
   $sub = 0;
   foreach($totals as $total ){
     $sum += $total['total_saleing_price'];
     $sub += $total['total_buying_price'];
     $profit = $sum - $sub;
   }
   return array($sum,$profit);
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
/* Function for Readable date time 24 para Filtro 
/*--------------------------------------------------------------*/
function read_date_24h($str){
  if($str)
   return date('Y-m-d H:i:s', strtotime($str));
  else
   return null;
}

/*--------------------------------------------------------------*/
/* Function Codigo por fecha
/*--------------------------------------------------------------*/
function code_data($str){
  if($str)
   return date('YmdHis', strtotime($str));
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
/* Function for Readable date
/*--------------------------------------------------------------*/
function read_dateyear($str){
  if($str)
   return date('Y', strtotime($str));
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
/* Function
/*--------------------------------------------------------------*/
function count_id(){
  static $count = 1;
  return $count++;
}

/*--------------------------------------------------------------*/
/* Function
/*--------------------------------------------------------------*/
function count_id_1(){
  static $count = 1;
  return $count++;
}

/*--------------------------------------------------------------*/
/* Function
/*--------------------------------------------------------------*/
function count_id_2(){
  static $count = 1;
  return $count++;
}

/*--------------------------------------------------------------*/
/* Function
/*--------------------------------------------------------------*/
function count_id_3(){
  static $count = 1;
  return $count++;
}

/*--------------------------------------------------------------*/
/* Function
/*--------------------------------------------------------------*/
function count_id_4(){
  static $count = 1;
  return $count++;
}

/*--------------------------------------------------------------*/
/* Function
/*--------------------------------------------------------------*/
function count_id_5(){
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

/*--------------------------------------------------------------*/
/* Function Fecha Completa
/*--------------------------------------------------------------*/
function date_full($fecha){
  $dia= date_dayabc($fecha);
  $num = date("j", strtotime($fecha));
  $anno = date("Y", strtotime($fecha));
  $mes = array('Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
  $mes = $mes[(date('m', strtotime($fecha))*1)-1];
  return $dia.', '.$num.' de '.$mes.' del '.$anno;

}

/*--------------------------------------------------------------*/
/* Function for  Time
/*--------------------------------------------------------------*/
function date_time($str){
  if($str)
   return date('h:i a', strtotime($str));
  else
   return null;
}

/*--------------------------------------------------------------*/
/* Function Fecha por Mes
/*--------------------------------------------------------------*/
function date_mouth($fecha){
    $dia= date_dayabc($fecha);
    $num = date("j", strtotime($fecha));
    $anno = date("Y", strtotime($fecha));
    $mes = array('Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
    $mes = $mes[(date('m', strtotime($fecha))*1)-1];
    return $mes;
    //return $dia.', '.$num.' de '.$mes.' del '.$anno;
}

function date_dayabc($fecha) {
    $dias = array('Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado');
    $dia = $dias[date('w', strtotime($fecha))];
    return $dia;

}

function date_anio($fecha) {
    $split_fecha = explode("-", $fecha);
    $anio = $split_fecha[0];
    return $anio;
}
/*--------------------------------------------------------------*/
/* Function para Predicion
/*--------------------------------------------------------------*/

function holtWintersForecast($data, $alpha = 0.3, $beta = 0.1, $gamma = 0.4, $seasonLength = 12) {
    $n = count($data);

    if ($n < $seasonLength) {
        return false; // Se necesitan al menos 12 meses
    }

    // --- Inicialización ---
    $seasonal = [];
    $level = [];
    $trend = [];

    // Promedio de la primera temporada
    $seasonAvg = array_sum(array_slice($data, 0, $seasonLength)) / $seasonLength;

    // Indices estacionales iniciales
    for ($i = 0; $i < $seasonLength; $i++) {
        $seasonal[$i] = $data[$i] / $seasonAvg;
        if ($seasonal[$i] == 0) $seasonal[$i] = 0.0001; // Evitar ceros
        
    }

    $level[0] = $data[0] / $seasonal[0];
    $trend[0] = ($data[1] / $seasonal[1]) - $level[0];

    // --- Entrenamiento Holt-Winters ---
    for ($t = 1; $t < $n; $t++) {
        $index = $t % $seasonLength;
        $lastSeason = $seasonal[$index];

        if ($lastSeason == 0) $lastSeason = 0.0001;

        $level[$t] = $alpha * ($data[$t] / $lastSeason)
                   + (1 - $alpha) * ($level[$t - 1] + $trend[$t - 1]);

        $trend[$t] = $beta * ($level[$t] - $level[$t - 1])
                   + (1 - $beta) * $trend[$t - 1];

        $seasonal[$index] = $gamma * ($data[$t] / $level[$t])
                          + (1 - $gamma) * $lastSeason;
    }

    // --- Predicción próximo mes ---
    $nextIndex = $n % $seasonLength;

    return round(($level[$n - 1] + $trend[$n - 1]) * $seasonal[$nextIndex], 2);
}

function tendenciaLineal($data) {
    $n = count($data);
    $x = range(1, $n);

    // Calcular regresión lineal
    $sumX = array_sum($x);
    $sumY = array_sum($data);
    $sumXY = 0;
    $sumX2 = 0;

    for ($i = 0; $i < $n; $i++) {
        $sumXY += $x[$i] * $data[$i];
        $sumX2 += $x[$i] * $x[$i];
    }

    // Pendiente (m) y intercepto (b)
    $m = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
    $b = ($sumY - $m * $sumX) / $n;

    // Predicción del siguiente mes (x = n+1)
    return round($m * ($n + 1) + $b, 2);
}

  function predecirSiguienteMes($data) {
    $n = count($data);

    // Muy pocos datos (< 4 meses) promedio simple
    if ($n < 4) {
        return round(array_sum($data) / max(1, $n), 2); 
    }

    // 4 a 11 meses tendencia lineal
    if ($n < 12) {
        return tendenciaLineal($data);
    }

    // 12 meses o más Holt-Winters
    return holtWintersForecast($data);
}

function get_phone($user_id){
  global $db;
  $sql   ="SELECT telefono  FROM user_phone WHERE id_user = {$user_id}";
  return find_by_sql($sql);
}