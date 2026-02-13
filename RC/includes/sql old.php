<?php
  require_once('includes/load.php');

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
/* Funcion Llamar Datos Activos
/*--------------------------------------------------------------*/
function find_allactive($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1'");
  }
}


/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos
/*--------------------------------------------------------------*/
function find_allactivedesc($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1' ORDER BY id DESC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos
/*--------------------------------------------------------------*/
function find_allactivecapt($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE user_dept='20' AND active='1' ORDER BY id DESC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Brigada List
/*--------------------------------------------------------------*/
function find_allactivebrig($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1' and `brig_dat` <= NOW() - 1 ORDER BY `brig_dat` DESC LIMIT 7");
  }
}


/*--------------------------------------------------------------*/
/* Funcion Total de Capturas
/*--------------------------------------------------------------*/
function count_capt($table) {
  global $db;
  $date1 = make_date("Y-m-d");
  $date2 = make_date("Y-m-d");
  $date1  = date("Y-m-d", strtotime($date1));
  $date2  = date("Y-m-d", strtotime($date2));
  if(tableExists($table))
  {
    return find_by_sql("SELECT u.name, COUNT(*) FROM {$db->escape($table)} a LEFT JOIN users u ON u.id = a.us_assign WHERE a.us_assign <> '0' AND a.last_mov BETWEEN '{$date1} 00:00:00' AND '{$date2} 23:59:59' AND a.are_assign = '20' AND a.active='1' GROUP BY `us_assign`");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Total de Capturas
/*--------------------------------------------------------------*/
function count_capt2($table) {
  global $db;
  $date1 = make_date("Y-m-d");
  $date2 = make_date("Y-m-d");
  $date1  = date("Y-m-d", strtotime($date1));
  $date2  = date("Y-m-d", strtotime($date2));
  if(tableExists($table))
  {
    return find_by_sql("SELECT u.name, COUNT(*) FROM {$db->escape($table)} a LEFT JOIN users u ON u.id = a.us_assign WHERE a.us_assign <> '0' AND a.are_assign = '20' AND a.active='1' GROUP BY `us_assign`");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Por Orden en Nombre
/*--------------------------------------------------------------*/
function find_allOrdus($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1' ORDER BY name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Por Orden en Nombre
/*--------------------------------------------------------------*/
function find_allOrdmod($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1' ORDER BY name_mod ASC");
  }
}

/*--------------------------------------------------------------*/
/* Function for Perform queries
/*--------------------------------------------------------------*/
function find_by_sql($sql)
{
  global $db;
  $result = $db->query($sql);
  $result_set = $db->while_loop($result);
 return $result_set;
}
/*--------------------------------------------------------------*/
/*  Function for Find data from table by id
/*--------------------------------------------------------------*/
function find_by_id($table,$id)
{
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
/*  Funcion Tabla act_process
/*--------------------------------------------------------------*/
function find_by_idact($table,$id)
{
  global $db;
  $id = (int)$id;
    if(tableExists($table)){
          $sql = $db->query("SELECT * FROM {$db->escape($table)} WHERE id='{$db->escape($id)}' and active='1' LIMIT 1");
          if($result = $db->fetch_assoc($sql))
            return $result;
          else
            return null;
     }
}

/*--------------------------------------------------------------*/
/* Function for Delete data from table by id
/*--------------------------------------------------------------*/
function delete_by_id($table,$id)
{
  global $db;
  if(tableExists($table))
   {
    $sql = "DELETE FROM ".$db->escape($table);
    $sql .= " WHERE id=". $db->escape($id);
    $sql .= " LIMIT 1";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
   }
}

/*--------------------------------------------------------------*/
/* Function for Delete data from table by id
/*--------------------------------------------------------------*/
function add_fol($dept_asist,$us_asist,$brigada,$brig_dat,$brig_mun,$useradd,$date)
{
  global $db;
    $sql = "INSERT INTO brig_asist (";
    $sql .= " `us_asist`,`brigada`,`brig_dat`,`brig_mun`,`us_dept`,`active`,`us_add`,`us_mod`,`first_mov`,`last_mov`";
    $sql .= " ) VALUES (";
    $sql .= " '{$db->escape($us_asist)}','$brigada','{$db->escape($brig_dat)}','{$db->escape($brig_mun)}','{$db->escape($dept_asist)}','1','{$db->escape($useradd)}','0','{$db->escape($date)}','{$db->escape($date)}'";
    $sql .= " )";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}


/*--------------------------------------------------------------*/
/* Function for Count id  By table name
/*--------------------------------------------------------------*/

function count_by_id($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM ".$db->escape($table);
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos
/*--------------------------------------------------------------*/

function count_by_idact($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Actas en Fichas Nacimiento, Matrimonio, Defuncion
/*--------------------------------------------------------------*/

/*---Ficha Nacimiento-----------------------------------------------------*/
function count_by_idfichnac1($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_1` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichnac2($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_2` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichnac3($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_3` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*---Ficha Matrimonio-----------------------------------------------------*/

function count_by_idfichmat1($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_1` = '3' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichmat2($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_2` = '3' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichmat3($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_3` = '3' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*---Ficha Defuncion-----------------------------------------------------*/

function count_by_idfichdef1($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_1` = '2' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichdef2($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_2` = '2' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichdef3($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_3` = '2' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}


/*---Ficha Total Activas-----------------------------------------------------*/
function count_by_idfichactive1($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_activeact_1` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichactive2($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_activeact_2` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichactive3($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_activeact_3` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}


/*--------------------------------------------------------------*/
/* Function for Count id  By table name
/*--------------------------------------------------------------*/

function count_by_idfech($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos
/*--------------------------------------------------------------*/

function count_by_idactfetch($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Function for Count id  By table name
/*--------------------------------------------------------------*/

function count_by_daylog($date1,$date2,$table){
  global $db;
  $date1 = make_date("Y-m-d");
  $date2 = make_date("Y-m-d");
  $date1  = date("Y-m-d", strtotime($date1));
  $date2  = date("Y-m-d", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m-d", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE last_mov BETWEEN '{$date1} 00:00:00' AND '{$date2} 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos
/*--------------------------------------------------------------*/

function count_by_mouthlog($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Llamadas
/*--------------------------------------------------------------*/

function count_by_sol1($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '1' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Usuario Presente
/*--------------------------------------------------------------*/

function count_by_sol2($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '2' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Oficialia
/*--------------------------------------------------------------*/

function count_by_sol3($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '3' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Relaciones Exteriores
/*--------------------------------------------------------------*/

function count_by_sol4($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '4' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por ACTAMEX
/*--------------------------------------------------------------*/

function count_by_sol5($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '5' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Interno
/*--------------------------------------------------------------*/

function count_by_sol6($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '6' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Otros
/*--------------------------------------------------------------*/

function count_by_sol10($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '10' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}



/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Abiertos
/*--------------------------------------------------------------*/

function count_by_idopen($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}


/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Para Captura Hoy
/*--------------------------------------------------------------*/

function count_by_nowcap($usid,$date1,$date2,$table){
  global $db;
  $date1  = date("Y-m-d", strtotime($date1));
  $date2  = date("Y-m-d", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_assign='{$usid}' and last_mov BETWEEN '{$date1} 00:00:00' AND '{$date2} 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Para Captura Total
/*--------------------------------------------------------------*/

function count_by_totalcap($usid,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_assign='{$usid}' ";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Abiertos Para Captura
/*--------------------------------------------------------------*/

function count_by_opencap($usid,$date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE (solu_act IN ('1','6') AND us_assign='{$usid}' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59' AND active='1') ";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Abiertos Activos
/*--------------------------------------------------------------*/

function count_by_idactopen($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='1' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos En Proceso
/*--------------------------------------------------------------*/

function count_by_idproc($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='2' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos En Proceso Activos
/*--------------------------------------------------------------*/

function count_by_idactproc($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='2' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos
/*--------------------------------------------------------------*/

function count_by_idres($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='4' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos Activos
/*--------------------------------------------------------------*/

function count_by_idactres($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='4' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos
/*--------------------------------------------------------------*/

function count_by_iderr($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='3' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos Activos
/*--------------------------------------------------------------*/

function count_by_idacterr($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='3' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Cerrados
/*--------------------------------------------------------------*/

function count_by_idcerr($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='5' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Cerrados Activos
/*--------------------------------------------------------------*/

function count_by_idactcerr($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='5' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Nacimiento
/*--------------------------------------------------------------*/

function count_by_idnac($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Nacimiento Activo
/*--------------------------------------------------------------*/

function count_by_idnacact($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='1' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Defuncion
/*--------------------------------------------------------------*/

function count_by_iddef($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='2' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Defuncion Activo
/*--------------------------------------------------------------*/

function count_by_iddefact($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='2' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Matrimonio
/*--------------------------------------------------------------*/

function count_by_idmatri($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='3' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Matrimonio Activo
/*--------------------------------------------------------------*/

function count_by_idmatriact($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='3' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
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
    $sql  = sprintf("SELECT id,username,password,user_level FROM users WHERE username ='%s' LIMIT 1", $username);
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
  /* Muestra Todos los Usuarios Activos (No Desabilitados)
  /* Unido con la Tabla de Grupos
  /*--------------------------------------------------------------*/
  function find_all_user(){
      global $db;
      $results = array();
      $sql = "SELECT u.id,u.name,u.username,u.user_level,u.status,u.user_enc,e.enc_name,u.last_login,";
      $sql .="g.group_name,a.area_name ";
      $sql .="FROM users u ";
      $sql .="LEFT JOIN user_groups g ON g.group_level=u.user_level ";
      $sql .="LEFT JOIN user_area a ON a.area_asig=u.user_dept ";
      $sql .="LEFT JOIN user_enc e ON e.enc_asig=u.user_enc ";
      $sql .="WHERE (u.active = '1')";
      $sql .="ORDER BY u.name ASC";
      $result = find_by_sql($sql);
      return $result;
  }
  /*--------------------------------------------------------------*/
  /* Function to update the last log in of a user
  /*--------------------------------------------------------------*/

 function updateLastLogIn($user_id)
	{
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
  $sql = "UPDATE users SET us_online = '1' WHERE id ='$user_id'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

/*--------------------------------------------------------------*/
 /* Offline User
 /*--------------------------------------------------------------*/
 function use_offline($user_id)
 {
   global $db;
   $sql = "UPDATE users SET us_online = '0' WHERE id ='$user_id'";
   $result = $db->query($sql);
   return ($result && $db->affected_rows() === 1 ? true : false);
 }


/*--------------------------------------------------------------*/
 /* Log Users In
 /*--------------------------------------------------------------*/
 function use_login($user_id,$username,$osname,$browser,$sessionlog)
 {
  global $db;
  $sql  = "INSERT INTO user_log (";
  $sql .=" id_user,ip,log,os_log,bro_log,agent_log,session";
  $sql .=") VALUES (";
  $sql .=" '{$user_id}','{$_SERVER['REMOTE_ADDR']}','Ingresa: {$username}','{$osname}','{$browser}','{$_SERVER['HTTP_USER_AGENT']}','{$sessionlog}'";
  $sql .=")"; 
  return find_by_sql($sql);

}/*--------------------------------------------------------------*/
 /* Log Users In
 /*--------------------------------------------------------------*/
 function use_logerr($username,$osname,$browser,$sessionlog)
 {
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
  function find_by_groupName($val)
  {
    global $db;
    $sql = "SELECT group_name FROM user_groups WHERE group_name = '{$db->escape($val)}' LIMIT 1 ";
    $result = $db->query($sql);
    return($db->num_rows($result) === 0 ? true : false);
  }
  /*--------------------------------------------------------------*/
  /* Find group level
  /*--------------------------------------------------------------*/
  function find_by_groupLevel($level)
  {
    global $db;
    $sql = "SELECT group_level FROM user_groups WHERE group_level = '{$db->escape($level)}' LIMIT 1 ";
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
     //if user not login
     if (!$session->isUserLoggedIn(true)):
            $session->msg('d','Por favor Iniciar sesión...');
            redirect('index.php', false);
      //if Group status Deactive
     elseif($login_level['group_status'] === '0'):
           $session->msg('d','Este nivel de usaurio esta inactivo!');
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
   /* Function for Finding all product name
   /* JOIN with categorie  and media database table
   /*--------------------------------------------------------------*/
   function join_product_table(){
    global $db;
    $sql  =" SELECT p.id AS '1025RGA',c.name_cat AS '4257RGA',k.name_mark AS '5782RGA',p.buy_price 'Precio Compra',";
   $sql  .=" g.name_mod AS '6971RGA',p.pro_ser AS '7818RGA',p.pro_des AS '11764RGA',p.quantity AS 'Cantidad-Remover',";
   $sql  .=" p.sale_price 'Precio Venta',x.num_ip AS '9578RGA',f.file_des AS '12364RGA',";
   $sql  .=" s.name_sta AS '10358RGA',p.date,f.file_name AS '2048RGA',p.pro_code AS '3357RGA',u.name AS '12853RGA', u.user_dept AS '13742RGA' ";
   $sql  .=" FROM products p";
   $sql  .=" LEFT JOIN categories c ON c.id = p.categorie_id";
   $sql  .=" LEFT JOIN media m ON m.id = p.media_id";
   $sql  .=" LEFT JOIN model f ON f.id = p.pro_mod";
   $sql  .=" LEFT JOIN mark k ON k.id = p.pro_mark";
   $sql  .=" LEFT JOIN ip x ON x.id_ip = p.pro_ip";
   $sql  .=" LEFT JOIN status s ON s.id_sta = p.pro_stat";
   $sql  .=" LEFT JOIN model g ON g.id = p.pro_mod";
   $sql  .=" LEFT JOIN users u ON u.id = p.pro_asign";
   $sql  .=" ORDER BY p.id ASC";
   return find_by_sql($sql);

  }

  function join_product_tableALL($table,$id){
   global $db;
   $sql  =" SELECT p.id AS '1025RGA',c.name_cat AS '4257RGA',k.name_mark AS '5782RGA',p.buy_price 'Precio Compra',";
  $sql  .=" g.name_mod AS '6971RGA',p.pro_ser AS '7818RGA',p.pro_des AS '11764RGA',p.quantity AS 'Cantidad-Remover',";
  $sql  .=" p.sale_price 'Precio Venta',x.num_ip AS '9578RGA',f.file_des AS '12364RGA',";
  $sql  .=" s.name_sta AS '10358RGA',p.date,f.file_name AS '2048RGA',p.pro_code AS '3357RGA',u.name AS '12853RGA', u.user_dept AS '13742RGA' ";
  $sql  .=" FROM products p";
  $sql  .=" LEFT JOIN categories c ON c.id = p.categorie_id";
  $sql  .=" LEFT JOIN media m ON m.id = p.media_id";
  $sql  .=" LEFT JOIN model f ON f.id = p.pro_mod";
  $sql  .=" LEFT JOIN mark k ON k.id = p.pro_mark";
  $sql  .=" LEFT JOIN ip x ON x.id_ip = p.pro_ip";
  $sql  .=" LEFT JOIN status s ON s.id_sta = p.pro_stat";
  $sql  .=" LEFT JOIN model g ON g.id = p.pro_mod";
  $sql  .=" LEFT JOIN users u ON u.id = p.pro_asign";
  $sql  .=" WHERE p.id='$id' LIMIT 1";
  return find_by_sql($sql);

 }

 /*--------------------------------------------------------------*/
   /* Numero maximo de Codigo 
  /*--------------------------------------------------------------*/

   function see_numberequip(){
    global $db;
    $sql  =" SELECT `pro_code` FROM products";
    $sql  .=" WHERE `pro_code` BETWEEN '0' AND '1000'";
    $sql  .=" ORDER BY pro_code DESC LIMIT 1";
   return find_by_sql($sql);
 
  }

  /*--------------------------------------------------------------*/
   /* Numero maximo de Codigo 
  /*--------------------------------------------------------------*/

  function see_asist($asist){
    global $db;
    $sql  =" SELECT * FROM brig_asist";
    $sql  .=" WHERE `us_asist` = $asist";
    $sql  .=" ORDER BY brig_dat DESC LIMIT 10";
   return find_by_sql($sql);
 
  }

   /*--------------------------------------------------------------*/
/* Funcion de Reporte Equipos por Fecha Administrador/Operador
/*--------------------------------------------------------------*/
function find_equipfilter($start_date,$end_date,$status){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $status    =  $db->escape($status);
  $sql  =" SELECT p.id AS '1025RGA',c.name_cat AS '4257RGA',k.name_mark AS '5782RGA',p.buy_price 'Precio Compra',";
   $sql  .=" g.name_mod AS '6971RGA',p.pro_ser AS '7818RGA',p.pro_des AS '11764RGA',p.quantity AS 'Cantidad-Remover',";
   $sql  .=" p.sale_price 'Precio Venta',x.num_ip AS '9578RGA',f.file_des AS '12364RGA',";
   $sql  .=" s.name_sta AS '10358RGA',p.date,f.file_name AS '2048RGA',p.pro_code AS '3357RGA',u.name AS '12853RGA', u.user_dept AS '13742RGA', p.pro_stat ";
   $sql  .=" FROM products p";
   $sql  .=" LEFT JOIN categories c ON c.id = p.categorie_id";
   $sql  .=" LEFT JOIN media m ON m.id = p.media_id";
   $sql  .=" LEFT JOIN model f ON f.id = p.pro_mod";
   $sql  .=" LEFT JOIN mark k ON k.id = p.pro_mark";
   $sql  .=" LEFT JOIN ip x ON x.id_ip = p.pro_ip";
   $sql  .=" LEFT JOIN status s ON s.id_sta = p.pro_stat";
   $sql  .=" LEFT JOIN model g ON g.id = p.pro_mod";
   $sql  .=" LEFT JOIN users u ON u.id = p.pro_asign";
  $sql  .=" WHERE (p.active='1' and p.pro_stat='{$status}' and p.last_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " ORDER BY p.pro_code, p.last_mov ASC";
  return $db->query($sql);
}

   /*--------------------------------------------------------------*/
   /* Function for Finding all product name
   /* JOIN with categorie  and media database table
   /*--------------------------------------------------------------*/
  function join_product_table_recent(){
    global $db;
    $sql  =" SELECT p.id AS '1025RGA',c.name_cat AS '4257RGA',k.name_mark AS '5782RGA',p.buy_price 'Precio Compra',";
   $sql  .=" g.name_mod AS '6971RGA',p.pro_ser AS '7818RGA',p.pro_des AS '11764RGA',p.quantity AS 'Cantidad-Remover',";
   $sql  .=" p.sale_price 'Precio Venta',x.num_ip AS '9578RGA',f.file_des AS '12364RGA',";
   $sql  .=" s.name_sta AS '10358RGA',p.date,f.file_name AS '2048RGA',p.pro_code AS '3357RGA'";
   $sql  .=" FROM products p";
   $sql  .=" LEFT JOIN categories c ON c.id = p.categorie_id";
   $sql  .=" LEFT JOIN media m ON m.id = p.media_id";
   $sql  .=" LEFT JOIN model f ON f.id = p.pro_mod";
   $sql  .=" LEFT JOIN mark k ON k.id = p.pro_mark";
   $sql  .=" LEFT JOIN ip x ON x.id_ip = p.pro_ip";
   $sql  .=" LEFT JOIN status s ON s.id_sta = p.pro_stat";
   $sql  .=" LEFT JOIN model g ON g.id = p.pro_mod";
   $sql  .=" ORDER BY p.first_mov DESC LIMIT 10;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Comentarios
   /* JOIN 
   /*--------------------------------------------------------------*/
   function join_comment(){
    global $db;
    $sql  =" SELECT a.id,a.rep_act,a.solu_act,a.det_sol_act,a.fech_atend,a.prio_act,a.tip_enc,a.solu_act,s.name_tipo,";
   $sql  .=" a.us_add,a.us_enc,a.us_mod,a.us_atend,a.urank,a.us_are,a.active,a.first_mov,a.last_mov,u.name AS 'usname',p.prio_name";
   $sql  .=" FROM com_rep a";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" WHERE (a.solu_act IN ('1','2','3','4','5','6') AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov DESC;";
   return find_by_sql($sql);

  }

   /*--------------------------------------------------------------*/
   /* Solicitudes (PLUS)
   /* JOIN 
   /*--------------------------------------------------------------*/
  function join_act_table(){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" WHERE (a.solu_act IN ('1','2','3','6') AND a.us_assign ='0' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov DESC;";
   return find_by_sql($sql);

  }

   /*--------------------------------------------------------------*/
   /* Solicitudes solo Abiertas (PLUS)
   /*--------------------------------------------------------------*/
   function join_act_table1(){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" WHERE (a.solu_act IN ('1','6') AND a.us_assign ='0' AND a.are_assign ='0' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);

  }

    /*--------------------------------------------------------------*/
   /* Solicitudes Cualquiera Exepto Abiertas (PLUS)
   /*--------------------------------------------------------------*/
   function join_act_table2(){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" WHERE (a.solu_act IN ('3','7') AND a.us_assign ='0' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);

  }

   /*--------------------------------------------------------------*/
   /* Solicitudes Cualquiera Exepto Abiertas (PLUS)
   /*--------------------------------------------------------------*/
   function join_act_table4(){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" WHERE (a.solu_act IN ('2','6') AND a.us_assign ='0' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);

  }

      /*--------------------------------------------------------------*/
   /* Solicitudes Cualquiera Exepto Abiertas (PLUS)
   /*--------------------------------------------------------------*/
   function join_act_table3(){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" WHERE (a.solu_act IN ('4','5') AND a.active='1')";
   $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (PLUS)
   /* JOIN FILTRO Solucionados Plus
   /*--------------------------------------------------------------*/
   function join_act_tablesolplus(){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',l.name AS 'usate',a.fech_atend,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users l ON l.id = a.us_atend";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" WHERE (a.solu_act IN (4,5) AND a.active='1')";
   $sql  .=" ORDER BY first_mov DESC;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario Con Privilegio
   /*--------------------------------------------------------------*/
   function join_act_tablesolmas($usrankup,$uarea){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" WHERE (a.solu_act='4' AND a.urank > '{$usrankup}' AND a.us_are ='{$uarea}' AND a.active='1')";
   $sql  .=" ORDER BY first_mov DESC;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario sin Privilegio
   /*--------------------------------------------------------------*/
   function join_act_tablesol($urank,$uarea){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,a.us_are,p.prio_name,a.fech_atend,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" WHERE (a.solu_act IN (4,5) AND a.urank = '{$urank}' AND a.us_are ='{$uarea}' AND a.active='1')";
   $sql  .=" ORDER BY first_mov DESC;";
   return find_by_sql($sql);

  }


/*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario Con Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_tablepenmas1($urank,$uarea,$usrankdown){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" WHERE (a.solu_act IN ('1') AND a.us_are ='{$uarea}' AND a.us_enc IN ('2','3') AND a.us_assign ='0' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);

  }


  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario Con Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_tablepenmas2($urank,$uarea,$usrankdown){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,a.fech_atend,s.name_tipo,a.active,a.urank,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" WHERE (a.solu_act IN ('4','5') AND a.us_are ='{$uarea}' AND a.us_enc IN ('2','3') AND a.us_assign ='0' AND a.active='1')";
   $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario Con Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_tablepenmas3($urank,$uarea,$usrankdown){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,a.fech_atend,s.name_tipo,a.active,a.urank,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" WHERE (a.solu_act IN ('2','6') AND a.us_are ='{$uarea}' AND a.us_enc IN ('2','3') AND a.us_assign ='0' AND a.active='1')";
   $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario Con Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_tablepenmas4($urank,$uarea,$usrankdown){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,a.fech_atend,s.name_tipo,a.active,a.urank,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" WHERE (a.solu_act IN ('3') AND a.us_are ='{$uarea}' AND a.us_enc IN ('2','3') AND a.active='1')";
   $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
   return find_by_sql($sql);

  }

   /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario sin Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_tablesolic1($urank,$uarea,$userid){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" WHERE (a.solu_act IN ('1') AND a.urank = '{$urank}' AND a.us_are ='{$uarea}'  AND a.us_add ='{$userid}' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario sin Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_tablesolic2($urank,$uarea,$userid){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.fech_atend,a.active,a.urank,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" WHERE (a.solu_act IN ('2','6') AND a.urank = '{$urank}' AND a.us_are ='{$uarea}' AND a.us_add ='{$userid}' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario sin Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_tablesolic3($urank,$uarea,$userid){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.fech_atend,a.active,a.urank,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" WHERE (a.solu_act IN ('3') AND a.urank = '{$urank}' AND a.us_are ='{$uarea}' AND a.us_add ='{$userid}' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario sin Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_tablesolic4($urank,$uarea,$userid){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.fech_atend,a.active,a.urank,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" WHERE (a.solu_act IN ('4','5') AND a.urank = '{$urank}' AND a.us_are ='{$uarea}' AND a.us_add ='{$userid}' AND a.active='1')";
   $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Captura)
   /* JOIN FILTRO Solucionados Usuario sin Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_cap1($urank,$uarea,$userid){
    global $db;
    $sql  =" SELECT a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov,a.are_assign, i.name AS 'usassign'";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" WHERE (a.solu_act IN ('1','6') AND a.are_assign = '{$uarea}' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov DESC;";
   return find_by_sql($sql);
  }

 /*--------------------------------------------------------------*/
   /* Solicitudes (Captura)
   /* JOIN FILTRO Solucionados Usuario sin Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_capus($urank,$uarea,$userid){
    global $db;
    $sql  =" SELECT a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov,a.are_assign, i.name AS 'usassign'";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" WHERE (a.solu_act IN ('1','6') AND a.are_assign = '{$uarea}' AND a.us_assign ='{$userid}' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov DESC;";
   return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Captura)
   /* JOIN FILTRO Solucionados Usuario sin Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_cap2($urank,$uarea,$userid){
    global $db;
    $sql  =" SELECT a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov,a.are_assign ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" WHERE (a.solu_act IN ('2') AND a.are_assign = '{$uarea}' AND a.us_assign ='{$userid}' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Captura)
   /* JOIN FILTRO Solucionados Usuario sin Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_cap3($urank,$uarea,$userid){
    global $db;
    $sql  =" SELECT a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov,a.are_assign ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" WHERE (a.solu_act IN ('3') AND a.are_assign = '{$uarea}' AND a.us_assign ='{$userid}' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Captura)
   /* JOIN FILTRO Solucionados Usuario sin Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_cap4($urank,$uarea,$userid){
    global $db;
    $sql  =" SELECT a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov,a.are_assign ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" WHERE (a.solu_act IN ('4','5') AND a.are_assign = '{$uarea}' AND a.us_assign ='{$userid}' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);
  }

    /*--------------------------------------------------------------*/
   /* Solicitudes
   /* JOIN Filtro
   /*--------------------------------------------------------------*/
   function join_act_tablefilt($area){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,s.name_tipo,a.cad_act,a.active,e.name_tip,a.urank,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" WHERE (a.us_are = '{$area}' and a.active='1')";
   $sql  .=" ORDER BY first_mov DESC LIMIT 15;";
   return find_by_sql($sql);

  }

   /*--------------------------------------------------------------*/
   /* Solicitudes Fichas
   /* JOIN 
   /*--------------------------------------------------------------*/
   function join_actfich_table(){
    global $db;
    $sql  =" SELECT `id`,`sagreg_dep`,`sagreg_pro`,`sagreg_an`,`sagreg_act`,`sagreg_desc`,`sagreg_prov`,`sagreg_ben`,`sagreg_ide`,`sagreg_nom`,`sagreg_appat`,`sagreg_apmat`,";
   $sql  .=" `sagreg_fechnac`,`sagreg_ed`,`sagreg_gend`,`sagreg_estciv`,`sagreg_ocup`,`sagreg_esco`,`sagreg_nation`,`sagreg_caracter`,`sagreg_ent`,`sagreg_domic`,`sagreg_nuex`,";
   $sql  .=" `sagreg_inter1`,`sagreg_inter2`,`sagreg_col`,`sagreg_muni`,`sagreg_feching`,`sagreg_usactive`,`sagreg_fechingserv`,`sagreg_fechtermserv`,`sagreg_fechbaja`,";
   $sql  .=" `sagreg_period`,`sagreg_cantserv`,`sagreg_unidserv`,`sagreg_activeact_1`,`sagreg_activeact_2`,`sagreg_activeact_3`,`us_add`,`us_enc`,`us_mod`,`us_atend`,`urank`,`us_are`,`active`,`first_mov`,`last_mov`";
   $sql  .=" FROM `sagreg`";
   $sql  .=" WHERE active='1'";
   $sql  .=" ORDER BY `id` DESC;";
   return find_by_sql($sql);

  }


  function join_brig_info(){
    global $db;
    $sql  =" SELECT b.id,b.brig_descrip,b.brig_dat,m.name AS 'municip',b.active,u.name AS 'username',b.us_mod,b.first_mov,b.last_mov";
   $sql  .=" FROM `brigada` b";
   $sql  .=" LEFT JOIN municipality m ON m.id = b.brig_mun";
   $sql  .=" LEFT JOIN users u ON u.id = b.us_add";
   $sql  .=" WHERE b.active='1'";
   $sql  .=" ORDER BY b.brig_dat DESC LIMIT 15;";
   return find_by_sql($sql);

  }

  function join_brigasist_info($brigada){
    global $db;
    $sql  =" SELECT b.id,b.brigada,b.brig_dat,m.name AS 'munic',b.active,a.name AS 'userasist',u.name AS 'username',b.us_mod,b.first_mov,b.last_mov";
   $sql  .=" FROM `brig_asist` b";
   $sql  .=" LEFT JOIN municipality m ON m.id = b.brig_mun";
   $sql  .=" LEFT JOIN users u ON u.id = b.us_add";
   $sql  .=" LEFT JOIN users a ON a.id = b.us_asist";
   $sql  .=" WHERE b.active='1' and brigada='$brigada'";
   $sql  .=" ORDER BY b.brig_dat DESC LIMIT 15;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
  /* Function for Finding all product name
  /* Request coming from ajax.php for auto suggest
  /*--------------------------------------------------------------*/

   function find_product_by_title($product_name){
     global $db;
     $p_name = remove_junk($db->escape($product_name));
     $sql = "SELECT name FROM products WHERE name like '%$p_name%' LIMIT 5";
     $result = find_by_sql($sql);
     return $result;
   }


 /*--------------------------------------------------------------*/
  /* Function for Finding all product name
  /* Request coming from ajax.php for auto suggest
  /*--------------------------------------------------------------*/

  function find_productcode_by_title($product_code){
    global $db;
    $p_code = remove_junk($db->escape($product_code));
    $sql = "SELECT name FROM products WHERE name like '%$p_code%' LIMIT 5";
    $result = find_by_sql($sql);
    return $result;
  }




  /*--------------------------------------------------------------*/
  /* Function for Finding all product info by product title
  /* Request coming from ajax.php
  /*--------------------------------------------------------------*/
  function find_all_product_info_by_title($title){
    global $db;
    $sql  = "SELECT * FROM products ";
    $sql .= " WHERE pro_des ='{$title}'";
    $sql .=" LIMIT 1";
    return find_by_sql($sql);
  }

 /*--------------------------------------------------------------*/
  /* Function for Finding all product info by product title
  /* Request coming from ajax.php
  /*--------------------------------------------------------------*/
  function findproduc($coder){
    global $db;
    $sql  = "SELECT * FROM products ";
    $sql .= " WHERE pro_code ='{$coder}'";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /* Function para encontrar Solicitudes por Nombre
  /*--------------------------------------------------------------*/

  function find_solicitud_by_title($sol_name){
    global $db;
    $nom_reg = remove_junk($db->escape($sol_name));
    $sql = "SELECT * ";
    $sql .= " FROM act_process ";
    $sql .= " WHERE nom_reg like '%$nom_reg%' LIMIT 5";
    $result = find_by_sql($sql);
    return $result;
  }

  /*--------------------------------------------------------------*/
  /* Function for Finding all product info by product title
  /* Request coming from ajax.php
  /*--------------------------------------------------------------*/
  function find_all_solicitud_info_by_title($title){
    global $db;
    $sql  = "SELECT a.id,a.nom_reg,a.apepat_reg,a.apemat_reg,a.cad_act,t.act_name,a.first_mov,a.fechnac_reg,s.name_tipo ";
    $sql .= " FROM act_process a";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql .= " WHERE nom_reg ='{$title}'";
    $sql .=" LIMIT 10";
    return find_by_sql($sql);
  }


  /*--------------------------------------------------------------*/
  /* Function for Update product quantity
  /*--------------------------------------------------------------*/
  function update_product_qty($qty,$p_id){
    global $db;
    $qty = (int) $qty;
    $id  = (int)$p_id;
    $sql = "UPDATE products SET quantity=quantity -'{$qty}' WHERE id = '{$id}'";
    $result = $db->query($sql);
    return($db->affected_rows() === 1 ? true : false);

  }
  /*--------------------------------------------------------------*/
  /* Function for Display Recent product Added
  /*--------------------------------------------------------------*/
 function find_recent_product_added($limit){
   global $db;
   $sql   = " SELECT p.id,p.pro_des,p.pro_code,k.name_mark,p.sale_price,pro_mod,pro_ser,date,p.media_id,c.name_cat AS categorie,";
   $sql  .= "m.file_name AS image FROM products p";
   $sql  .= " LEFT JOIN categories c ON c.id = p.categorie_id";
   $sql  .= " LEFT JOIN media m ON m.id = p.media_id";
   $sql  .= " LEFT JOIN mark k ON k.id = p.pro_mark";
   $sql  .= " ORDER BY p.id DESC LIMIT ".$db->escape((int)$limit);
   return find_by_sql($sql);
 }




 /*--------------------------------------------------------------*/
 /* Function for Find Highest saleing Product
 /*--------------------------------------------------------------*/
 function find_higest_product($limit){
   global $db;
   $sql  = "SELECT p.pro_des, COUNT(s.product_id) AS totalSold, SUM(s.qty) AS totalQty";
   $sql .= " FROM sales s";
   $sql .= " LEFT JOIN products p ON p.id = s.product_id ";
   $sql .= " GROUP BY s.product_id";
   $sql .= " ORDER BY SUM(s.qty) DESC LIMIT ".$db->escape((int)$limit);
   return $db->query($sql);
 }
 /*--------------------------------------------------------------*/
 /* Function for find all sales
 /*--------------------------------------------------------------*/
 function find_all_sale(){
   global $db;
   $sql  = "SELECT s.id,s.qty,s.price,s.date,p.pro_des";
   $sql .= " FROM sales s";
   $sql .= " LEFT JOIN products p ON s.product_id = p.id";
   $sql .= " ORDER BY s.date DESC";
   return find_by_sql($sql);
 }
 /*--------------------------------------------------------------*/
 /* Function for Display Recent sale
 /*--------------------------------------------------------------*/
function find_recent_sale_added($limit){
  global $db;
  $sql  = "SELECT s.id,s.qty,s.price,s.date,p.pro_des";
  $sql .= " FROM sales s";
  $sql .= " LEFT JOIN products p ON s.product_id = p.id";
  $sql .= " ORDER BY s.date DESC LIMIT ".$db->escape((int)$limit);
  return find_by_sql($sql);
}
/*--------------------------------------------------------------*/
/* Function for Generate sales report by two dates
/*--------------------------------------------------------------*/
function find_sale_by_dates($start_date,$end_date){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $sql  = "SELECT s.date, p.pro_des,p.sale_price,p.buy_price,";
  $sql .= "COUNT(s.product_id) AS total_records,";
  $sql .= "SUM(s.qty) AS total_sales,";
  $sql .= "SUM(p.sale_price * s.qty) AS total_saleing_price,";
  $sql .= "SUM(p.buy_price * s.qty) AS total_buying_price ";
  $sql .= "FROM sales s ";
  $sql .= "LEFT JOIN products p ON s.product_id = p.id";
  $sql .= " WHERE s.date BETWEEN '{$start_date}' AND '{$end_date}'";
  $sql .= " GROUP BY DATE(s.date),p.pro_des";
  $sql .= " ORDER BY DATE(s.date) DESC";
  return $db->query($sql);
}
/*--------------------------------------------------------------*/
/* Function for Generate Daily sales report
/*--------------------------------------------------------------*/
function  dailySales($year,$month){
  global $db;
  $sql  = "SELECT s.qty,";
  $sql .= " DATE_FORMAT(s.date, '%Y-%m-%e') AS date,p.name,";
  $sql .= "SUM(p.sale_price * s.qty) AS total_saleing_price";
  $sql .= " FROM sales s";
  $sql .= " LEFT JOIN products p ON s.product_id = p.id";
  $sql .= " WHERE DATE_FORMAT(s.date, '%Y-%m' ) = '{$year}-{$month}'";
  $sql .= " GROUP BY DATE_FORMAT( s.date,  '%e' ),s.product_id";
  return find_by_sql($sql);
}
/*--------------------------------------------------------------*/
/* Function for Generate Monthly sales report
/*--------------------------------------------------------------*/
function  monthlySales($year){
  global $db;
  $sql  = "SELECT s.qty,";
  $sql .= " DATE_FORMAT(s.date, '%Y-%m-%e') AS date,p.name,";
  $sql .= "SUM(p.sale_price * s.qty) AS total_saleing_price";
  $sql .= " FROM sales s";
  $sql .= " LEFT JOIN products p ON s.product_id = p.id";
  $sql .= " WHERE DATE_FORMAT(s.date, '%Y' ) = '{$year}'";
  $sql .= " GROUP BY DATE_FORMAT( s.date,  '%c' ),s.product_id";
  $sql .= " ORDER BY date_format(s.date, '%c' ) ASC";
  return find_by_sql($sql);
}



/*--------------------------------------------------------------*/
 /* Funcion de Nombre
 /*--------------------------------------------------------------*/
 function find_name($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM conf_inv s where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Funcion Mostrar Area por Nombre
 /*--------------------------------------------------------------*/
 function find_namearea($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM user_area s where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Funcion Mostrar Grupo o Rango por Nombre
 /*--------------------------------------------------------------*/
 function find_namegroup($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM user_groups s where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Funcion Mostrar Tipo por Nombre (Encargado o No)
 /*--------------------------------------------------------------*/
 function find_nametype($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM user_enc s where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Funcion Mostrar Usuarios
 /*--------------------------------------------------------------*/
 function find_nameuser($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM users u where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Funcion Mostrar Imagenes
 /*--------------------------------------------------------------*/
 function find_image($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM model f where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
 /* Log Marca
 /*--------------------------------------------------------------*/
function log_mark($cat_name,$date,$usermod){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .= "name_gene,last_log,us_log,name_log";
  $sql .= ") VALUES ('{$cat_name}','{$date}','{$usermod}','Se Agrega Marca')";
  return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
 /* Log Equipo
 /*--------------------------------------------------------------*/
 function log_pro($p_code,$date,$p_name,$usermod){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$p_code}', 'Se Agrega Equipo', '{$p_name}', '{$date}', '{$usermod}'";
  $sql .=")"; 
  return find_by_sql($sql);

  
}


function log_prodel($pro_code,$pro_id,$date,$usermod,$pro_ser){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$pro_code}','Se Borra Equipo', 'No: {$pro_id}, N/S:{$pro_ser}', '{$date}', '{$usermod}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

function log_brigdel($brigada,$bri_des,$bri_date,$usermod){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$brigada}','Se Borra Brigada', 'No: {$brigada}, Descripcion:{$bri_des}', '{$bri_date}', '{$usermod}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Log Modelo
 /*--------------------------------------------------------------*/
 function log_promodel($p_code,$date,$p_name,$usermod){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$p_code}', 'Se Agrega Modelo', '{$p_name}', '{$date}', '{$usermod}'";
  $sql .=")"; 
  return find_by_sql($sql);

  
}

/*--------------------------------------------------------------*/
 /* Log Solicitud
 /*--------------------------------------------------------------*/
 function log_sol($a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0', 'Se Agrega Solicitud','Tipo:{$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}, Fecha Nacimiento:{$a_fechnac}, Fecha Registro: {$a_fechreg}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);

  
}

/*--------------------------------------------------------------*/
 /* Log Solicitud Captura Nacimiento
 /*--------------------------------------------------------------*/
 function log_solcapnac($a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0', 'Captura de Nacimiento','Tipo:{$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}, Fecha Nacimiento:{$a_fechnac}, Fecha Registro: {$a_fechreg}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Log Solicitud Captura Matrimonio
 /*--------------------------------------------------------------*/
 function log_solcapmatr($a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0', 'Captura de Matrimonio','Tipo:{$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}, Fecha Nacimiento:{$a_fechnac}, Fecha Registro: {$a_fechreg}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Log Solicitud Captura Defuncion
 /*--------------------------------------------------------------*/
 function log_solcapdef($a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0', 'Captura de Defuncion','Tipo:{$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}, Fecha Nacimiento:{$a_fechnac}, Fecha Registro: {$a_fechreg}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Log Solicitud Commentarios
 /*--------------------------------------------------------------*/
 function log_solcom($a_tact,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0', 'Se Agrega Comentario','Tipo: {$a_tact}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);

  
}

/*--------------------------------------------------------------*/
 /* Log Atend Solicitud
 /*--------------------------------------------------------------*/
 function log_atend($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$a_id}', 'Se Atiende','No: {$a_id}, Tipo: {$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);

}

/*--------------------------------------------------------------*/
 /* Log Atend Solicitud
 /*--------------------------------------------------------------*/
 function log_atendassign($a_id,$date,$useradd,$us_assign){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$a_id}','Se Asigna','No: {$a_id}, Tipo: Captura, Asignado a {$us_assign} por {$useradd}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);

}

/*--------------------------------------------------------------*/
 /* Log Edit Solicitud Usuario
 /*--------------------------------------------------------------*/
 function log_edit($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$a_id}', 'Se Edita Solicitud','No:{$a_id}, Tipo: {$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}, Fecha Nacimiento:{$a_fechnac}, Fecha Registro: {$a_fechreg}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);

  
}

/*--------------------------------------------------------------
function log_soldel($pro_code,$pro_id,$date,$pro_ser,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0','Se Borra Solicitud','No: {$pro_id}, N/S:{$pro_ser}', '{$date}', '{$usermod}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

--------------------------------------------------------------*/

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
/* Funcion de Reporte Solicitudes por Fecha Usuario
/*--------------------------------------------------------------*/
function find_solrep_dates($urank,$usfix,$uarea,$start_date,$end_date){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
  $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
  $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov ";
  $sql  .=" FROM act_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
  $sql  .=" WHERE (a.urank = '{$urank}' and a.us_add = '{$usfix}' and a.us_are ='{$uarea}' and a.active='1' and a.first_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " ORDER BY prio_act,first_mov ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Reporte Solicitudes de Captura por Fecha y Usuario
/*--------------------------------------------------------------*/
function find_solcaprep_dates($urank,$usfix,$uarea,$start_date,$end_date){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
  $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
  $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,a.us_assign,a.are_assign,s.name_tipo ";
  $sql  .=" FROM act_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
  $sql  .=" WHERE (a.solu_act IN ('4','5') AND a.us_assign = '{$usfix}' and a.are_assign ='{$uarea}' and a.active='1' and a.last_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " ORDER BY last_mov ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Reporte Solicitudes por Fecha Usuario Elevado
/*--------------------------------------------------------------*/
function find_solrep_dateselevado($area,$start_date,$end_date){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
  $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
  $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,solu_act,cad_act,s.name_tipo";
  $sql  .=" FROM act_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
  $sql  .=" WHERE (us_enc IN ('2','3') and us_are = '{$area}' and a.active='1' and a.first_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " ORDER BY prio_act,first_mov ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Reporte Solicitudes por Fecha Administrador/Operador
/*--------------------------------------------------------------*/
function find_solrep_dateadm($start_date,$end_date){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
  $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
  $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,solu_act,a.fech_atend,cad_act,s.name_tipo";
  $sql  .=" FROM act_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
  $sql  .=" WHERE (a.active='1' and a.first_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " ORDER BY prio_act,first_mov ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Reporte Solicitudes por Dia Administrador/Operador
/*--------------------------------------------------------------*/
function find_solrep_dayadm($date){
  global $db;
  $date  = date("Y-m-d", strtotime($date));
  $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
  $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
  $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,solu_act,cad_act,s.name_tipo";
  $sql  .=" FROM act_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
  $sql  .=" WHERE (a.active='1' and a.first_mov BETWEEN '{$date} 00:00:00' AND '{$date} 23:59:59')";
  $sql .= " ORDER BY prio_act,first_mov ASC";
  return $db->query($sql);
}
?>





