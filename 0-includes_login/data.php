<?php
  require_once('0-includes_login/load.php');

/*--------------------------------------------------------------*/
/* Function for find all database table rows by table name
/*--------------------------------------------------------------*/
function find_all($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM ".$db->escape($table));
  }
}

/*--------------------------------------------------------------*/
/* Function for Perform queries
/*--------------------------------------------------------------*/
function find_by_sql($sql){
  global $db;
  $result = $db->query($sql);
  $result_set = $db->while_loop($result);
  return $result_set;
}

/*--------------------------------------------------------------*/
/*  Function for Find data from table by id
/*--------------------------------------------------------------*/
function find_by_id($table,$id){
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("SELECT * FROM {$db->escape($table)} WHERE id='{$db->escape($id)}' LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

/*--------------------------------------------------------------*/
/* Determine if database table exists
/*--------------------------------------------------------------*/
function tableExists($table){
  global $db;
  $table_exit = $db->query('SHOW TABLES FROM '.DB_NAME.' LIKE "'.$db->escape($table).'"');
  if($table_exit) {
  if($db->num_rows($table_exit) > 0)
  return true;
  else
  return false;
  }
}

/*--------------------------------------------------------------*/
/* Login with the data provided in $_POST,
/* coming from the login form.
/*--------------------------------------------------------------*/
function authenticate($username='', $password='') {
  global $db;
  $username = $db->escape($username);
  $password = $db->escape($password);
  $sql  = sprintf("SELECT id,username,password,user_level FROM users WHERE username LIKE BINARY '%s' LIMIT 1", $username);
  $result = $db->query($sql);
  if($db->num_rows($result)){
  $user = $db->fetch_assoc($result);
  $password_request = sha1($password);
  if($password_request === $user['password'] ){
  return $user['id'];
  }
  }
  return false;
}

/*--------------------------------------------------------------*/
/* Login with the data provided in $_POST,
/* coming from the login form.
/*--------------------------------------------------------------*/
function validate($user_id) {
  global $db;
  $sql  = sprintf("SELECT status FROM users WHERE  id='$user_id' LIMIT 1");
  $result = $db->query($sql);
  if($db->num_rows($result)){
  $user = $db->fetch_assoc($result);
  return $user['status'];
  }
  return false;
}

/*--------------------------------------------------------------*/
/* Login with the data provided in $_POST,
/* coming from the login_v2.php form.
/* If you used this method then remove authenticate function.
/*--------------------------------------------------------------*/
function authenticate_v2($username='', $password='') {
  global $db;
  $username = $db->escape($username);
  $password = $db->escape($password);
  $sql  = sprintf("SELECT id,username,password,user_level FROM users WHERE username ='%s' LIMIT 1", $username);
  $result = $db->query($sql);
  if($db->num_rows($result)){
  $user = $db->fetch_assoc($result);
  $password_request = sha1($password);
  if($password_request === $user['password'] ){
  return $user;
  }
  }
  return false;
}

/*--------------------------------------------------------------*/
/* Find current log in user by session id
/*--------------------------------------------------------------*/
function current_user(){
  static $current_user;
  global $db;
  if(!$current_user){
  if(isset($_SESSION['user_id'])):
  $user_id = intval($_SESSION['user_id']);
  $current_user = find_by_id('users',$user_id);
  endif;
  }
  return $current_user;
}

/*--------------------------------------------------------------*/
/* Function to update the last log in of a user
/*--------------------------------------------------------------*/
function updateLastLogIn($user_id){
	global $db;
  $date = make_date();
  $sql = "UPDATE users SET last_login='{$date}' WHERE id ='{$user_id}' LIMIT 1";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}
  
/*--------------------------------------------------------------*/
/* Online User
/*--------------------------------------------------------------*/
function use_online($user_id)
{
  global $db;
  $sql = "UPDATE users SET us_online = '1',last_ip = '{$_SERVER['REMOTE_ADDR']}' WHERE id ='$user_id'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

/*--------------------------------------------------------------*/
/* Offline User
/*--------------------------------------------------------------*/
function use_offline($user_id){
  global $db;
  $sql = "UPDATE users SET us_online = '0' WHERE id ='$user_id'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

/*--------------------------------------------------------------*/
/* Log Users In
/*--------------------------------------------------------------*/
function use_login($user_id,$username,$osname,$browser,$sessionlog){
  global $db;
  $sql  = "INSERT INTO user_log (";
  $sql .=" id_user,ip,log,os_log,bro_log,agent_log,session";
  $sql .=") VALUES (";
  $sql .=" '{$user_id}','{$_SERVER['REMOTE_ADDR']}','Ingresa: {$username}','{$osname}','{$browser}','{$_SERVER['HTTP_USER_AGENT']}','{$sessionlog}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Log Users In
/*--------------------------------------------------------------*/
function use_logerr($username,$osname,$browser,$sessionlog){
  global $db;
  $sql  = "INSERT INTO user_log (";
  $sql .=" id_user,ip,log,os_log,bro_log,agent_log,session";
  $sql .=") VALUES (";
  $sql .=" '0','{$_SERVER['REMOTE_ADDR']}','Error: Usuario: {$username}','{$osname}','{$browser}','{$_SERVER['HTTP_USER_AGENT']}','{$sessionlog}'";
  $sql .=")";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Find all Group name
/*--------------------------------------------------------------*/
function find_by_groupName($val){
  global $db;
  $sql = "SELECT group_name FROM user_groups WHERE group_name = '{$db->escape($val)}' LIMIT 1 ";
  $result = $db->query($sql);
  return($db->num_rows($result) === 0 ? true : false);
}

/*--------------------------------------------------------------*/
/* Function for cheaking which user level has access to page
/*--------------------------------------------------------------*/
function page_require_level($require_level){
    global $session;
    $current_user = current_user();
    $login_level = find_by_groupLevel($current_user['user_level']);
   //if Usuario Inactivo
    if($current_user['status'] === '0'):
      $session->msg('d','Este usaurio esta inactivo! Favor de Contactar al Administrador');
      redirect('index.php',false);
   //if user not login
    elseif (!$session->isUserLoggedIn(true)):
      $session->msg('d','Por favor Iniciar sesión...');
      redirect('index.php', false);
    //if Group status Deactive
    elseif($login_level['group_status'] === '0'):
      $session->msg('d','Este nivel de Usuario esta inactivo!');
    redirect('home.php',false);
    //cheackin log in User level and Require level is Less than or equal to
    elseif($current_user['user_level'] <= (int)$require_level):
    return true;
    else:
    $session->msg("d", "¡Lo siento!  no tienes permiso para ver la página.");
    redirect('home.php', false);
  endif;
}

/*--------------------------------------------------------------*/
/* Function Mostrar Logs
/* 
/*--------------------------------------------------------------*/
function join_log_table(){
  global $db;
  $sql  =" SELECT l.id_log,l.name_log,l.name_gene,l.pro_code,l.us_log,u.name as us_name,l.last_log";
  $sql  .=" FROM log_db l";
  $sql  .=" LEFT JOIN users u ON u.id = l.us_log";
  $sql  .=" ORDER BY l.last_log DESC";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Function Mostrar Logs
/* 
/*--------------------------------------------------------------*/
function log_table_us(){
  global $db;
  $sql  =" SELECT l.id,l.log,u.username,o.os_name,b.brow_name,l.ip,l.last_mov";
  $sql  .=" FROM user_log l";
  $sql  .=" LEFT JOIN users u ON u.id = l.id_user";
  $sql  .=" LEFT JOIN os_list o ON o.id = l.os_log";
  $sql  .=" LEFT JOIN brow_list b ON b.id = l.bro_log";
  $sql  .=" ORDER BY l.last_mov DESC";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Reporte Log por Fecha
/*--------------------------------------------------------------*/
function find_log_dates($start_date,$end_date){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $sql  = " SELECT * FROM log_db s";
  $sql .= " WHERE s.last_log BETWEEN '{$start_date}  00:00:00' AND '{$end_date}  23:59:59'";
  $sql .= " ORDER BY s.last_log ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Block
/*--------------------------------------------------------------*/
function block_log($IP,$data_01,$data_02){
  global $db;
  $date = make_date();
  $sql  = "INSERT INTO 0_block_log (";
  $sql .=" ip,doc_01,doc_02,block,first_mov,last_mov";
  $sql .=") VALUES (";
  $sql .=" '{$IP}','{$data_01}','{$data_02}','1','{$date}','{$date}'";
  $sql .=")"; 
  return find_by_sql($sql);
}
?>
