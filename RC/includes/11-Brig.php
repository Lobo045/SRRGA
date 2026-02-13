<?php
require_once('includes/load.php');


/*--------------------------------------------------------------*/
/* Function for Delete data from table by id
/*--------------------------------------------------------------*/
/*function delete_by_brigasist($table,$id)
{
  global $db;
  if(tableExists($table))
   {
    $sql = "DELETE FROM ".$db->escape($table);
    $sql .= " WHERE brigada=". $db->escape($id);
    $sql .= " LIMIT 1";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
   }
}*/

/*--------------------------------------------------------------*/
/* Function for Delete data from table by id
/*--------------------------------------------------------------*/
/*function delete_by_id($table,$id)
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
}*/

/*--------------------------------------------------------------*/
/* Function for Delete data from table by id
/*--------------------------------------------------------------*/
function delete_by_id($table,$id)
{
  global $db;
  if(tableExists($table))
   {
    $sql = "UPDATE ".$db->escape($table);
    $sql .= " SET";
    $sql .= " active='0'";
    $sql .= " WHERE id=". $db->escape($id);
    $sql .= " LIMIT 1";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
   }
}

function delete_by_brigasist($table,$id)
{
  global $db;
  if(tableExists($table))
   {
    $sql = "UPDATE ".$db->escape($table);
    $sql .= " SET";
    $sql .= " active='0'";
    $sql .= " WHERE brigada=". $db->escape($id);
    $sql .= " LIMIT 1";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
   }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Por Orden en Nombre Solo Brigadas
/*--------------------------------------------------------------*/
function find_allusactbrig($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE brig_active='1' AND active='1' ORDER BY name ASC");
  }
}

/*--------------------------------------------------------------*/
/*  Funcion Tabla act_process
/*--------------------------------------------------------------*/
  function find_by_brigaid($table,$id)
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


// -----------------------------------------------------------------------
// Consulta de Brigadas.
// -----------------------------------------------------------------------  
  function join_brigasist_info($brigada)
  {
    global $db;
    $sql  =" SELECT concat_ws(' ', a.name,a.ap_pat, a.ap_mat) AS 'userasist',concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'username', b.id,b.brigada,b.brig_dat,m.name AS 'munic',b.active,b.us_mod,b.first_mov,b.last_mov";
    $sql  .=" FROM `brig_asist` b";
    $sql  .=" LEFT JOIN municipality m ON m.id = b.brig_mun";
    $sql  .=" LEFT JOIN users u ON u.id = b.us_add";
    $sql  .=" LEFT JOIN users a ON a.id = b.us_asist";
    $sql  .=" WHERE b.active='1' and brigada='$brigada'";
    $sql  .=" ORDER BY b.brig_dat DESC LIMIT 15;";
    return find_by_sql($sql);
  }

// -----------------------------------------------------------------------
// Consulta de Brigadas.
// -----------------------------------------------------------------------  
  function join_brig_info_asist($brigada)
  {
    global $db;
    $sql  =" SELECT b.id,b.brig_descrip,b.brig_dat,m.name AS 'municip',b.active,u.name AS 'username',b.us_mod,b.first_mov,b.last_mov,b.brig_hist,b.brig_active";
    $sql  .=" FROM `brigada` b";
    $sql  .=" LEFT JOIN municipality m ON m.id = b.brig_mun";
    $sql  .=" LEFT JOIN users u ON u.id = b.us_add";
    $sql  .=" WHERE b.active='1' AND b.id='$brigada'";
    $sql  .=" ORDER BY b.brig_dat DESC LIMIT 1;";
    return find_by_sql($sql);
  }

/*--------------------------------------------------------------*/
// Filtro captura usuarios asignados de Brigadas. (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function filt_brig_info_asist($user,$brigada)
{
  global $db;
  $sql ="SELECT b.us_asist
  FROM `brig_asist` b
  WHERE b.us_asist='$user' AND b.active='1' and brigada='$brigada' ORDER BY b.brig_dat DESC LIMIT 1;";
  return find_by_sql($sql);
}

// -----------------------------------------------------------------------
// Consulta de Brigadas.
// -----------------------------------------------------------------------
  function join_brig_info()
  {
    global $db;
    $sql  =" SELECT b.id,b.brig_descrip,b.brig_dat,m.name AS 'municip',b.active,u.name AS 'username',b.us_mod,b.first_mov,b.last_mov,b.brig_hist,b.brig_active";
    $sql  .=" FROM `brigada` b";
    $sql  .=" LEFT JOIN municipality m ON m.id = b.brig_mun";
    $sql  .=" LEFT JOIN users u ON u.id = b.us_add";
    $sql  .=" WHERE b.active='1'";
    $sql  .=" ORDER BY b.brig_dat DESC LIMIT 10;";
    return find_by_sql($sql);
  }

// -----------------------------------------------------------------------
// Consulta de Brigadas Historicas.
// -----------------------------------------------------------------------
  function join_brig_infohist()
  {
    global $db;
    $sql  =" SELECT b.id,b.brig_descrip,b.brig_dat,m.name AS 'municip',b.brig_hist,b.active,u.name AS 'username',b.us_mod,b.first_mov,b.last_mov,b.brig_active";
    $sql  .=" FROM `brigada` b";
    $sql  .=" LEFT JOIN municipality m ON m.id = b.brig_mun";
    $sql  .=" LEFT JOIN users u ON u.id = b.us_add";
    $sql  .=" WHERE b.active='1' AND brig_hist = '1'";
    $sql  .=" ORDER BY b.brig_dat ASC LIMIT 15;";
    return find_by_sql($sql);
  }

// -----------------------------------------------------------------------
// Registro de Guardado de Brigadas.
// -----------------------------------------------------------------------
  function log_brigdel($brigada,$bri_des,$bri_date,$usermod)
  {
    global $db;
    $sql  = "INSERT INTO log_db (";
    $sql .=" pro_code,name_log,name_gene,last_log,us_log";
    $sql .=") VALUES (";
    $sql .=" '{$brigada}','Se Borra Brigada', 'No: {$brigada}, Descripcion:{$bri_des}', '{$bri_date}', '{$usermod}'";
    $sql .=")"; 
    return find_by_sql($sql);
  }

?>