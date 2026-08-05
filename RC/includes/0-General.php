<?php
  require_once('includes/load.php');

//encontrar tabla generica sin usar foreach
function find_table_n_foreach($table,$id){
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT *
  FROM {$db->escape($table)}
  WHERE id='{$db->escape($id)}' LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

/*--------------------------------------------------------------*/
/*  Funcion Menu-1
/*--------------------------------------------------------------*/
function menu_view_1($table,$condition_1,$condition_2)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("
  SELECT * FROM {$db->escape($table)}  a
  WHERE a.menu_dept ='{$db->escape($condition_1)}' AND a.menu_level ='{$db->escape($condition_2)}' AND a.active='1'
  ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}

/*--------------------------------------------------------------*/
/*  Funcion Menu-2
/*--------------------------------------------------------------*/
function menu_view_2($condition_1,$condition_2)
{
  global $db;
  $sql  ="SELECT *";
  $sql  .=" FROM 0_table_menu a ";
  $sql  .=" WHERE a.menu_dept ='{$db->escape($condition_1)}' AND a.menu_level ='{$db->escape($condition_2)}' AND a.active='1' ";
  $sql  .=" ORDER BY menu_ord ASC";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
  /*  Conteo para 10-assign_forms
  /*--------------------------------------------------------------*/
  function count_submenu($condition) // Borrado
  {
    global $db;
    $sql  ="SELECT COUNT(*) FROM 0_table_submenu a
    WHERE a.menu_id ='{$db->escape($condition)}' AND a.active='1';";
    return find_by_sql($sql);
  }

/*--------------------------------------------------------------*/
/*  Conteo para 10-assign_forms
/*--------------------------------------------------------------*/
  function count_inmenu_submenu($condition,$lvl) // Borrado
  {
    global $db;
    $sql  ="SELECT COUNT(*) FROM 0_table_submenu a
    WHERE a.menu_id ='{$db->escape($condition)}' AND a.menu_level ='{$db->escape($lvl)}' AND a.active='1';";
    return find_by_sql($sql);
  }

/*--------------------------------------------------------------*/
/*  Funcion Menu-2
/*--------------------------------------------------------------*/
function menu_view_3($condition)
{
  global $db;
  $sql  ="SELECT *";
  $sql  .=" FROM 0_table_submenu a ";
  $sql  .=" WHERE a.menu_id ='{$db->escape($condition)}' ";
  $sql  .=" ORDER BY menu_ord ASC";
  return find_by_sql($sql);
}

  /*--------------------------------------------------------------*/
/*  Funcion Menu-2
/*--------------------------------------------------------------*/
function menu_view_4($condition)
{
  global $db;
  $sql  ="SELECT *";
  $sql  .=" FROM 0_table_submenu a ";
  $sql  .=" WHERE a.menu_id ='{$db->escape($condition)}' AND a.active='1'";
  $sql  .=" ORDER BY menu_ord ASC";
  return find_by_sql($sql);
}


  /*--------------------------------------------------------------*/
/*  Funcion Menu-2
/*--------------------------------------------------------------*/
function menu_inmenu_4($condition,$lvl)
{
  global $db;
  $sql  ="SELECT *";
  $sql  .=" FROM 0_table_submenu a ";
  $sql  .=" WHERE a.menu_id ='{$db->escape($condition)}' AND a.menu_level ='{$db->escape($lvl)}' AND a.active='1'";
  $sql  .=" ORDER BY menu_ord ASC";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Igual que menu_inmenu_4, pero para varios menu_id en 1 sola
    consulta (usada por layouts/menu.php para no hacer una consulta
    por cada item del menu). Regresa un array [menu_id => filas].
/*--------------------------------------------------------------*/
function menu_inmenu_4_batch($ids,$lvl)
{
  global $db;
  $ids_int = array_map('intval', $ids);
  if(empty($ids_int)) return array();

  $sql  ="SELECT *";
  $sql  .=" FROM 0_table_submenu a ";
  $sql  .=" WHERE a.menu_id IN (".implode(',', $ids_int).") AND a.menu_level ='{$db->escape($lvl)}' AND a.active='1'";
  $sql  .=" ORDER BY a.menu_id ASC, a.menu_ord ASC";

  $grouped = array();
  foreach(find_by_sql($sql) as $row){
    $grouped[$row['menu_id']][] = $row;
  }
  return $grouped;
}


/*--------------------------------------------------------------*/
/* Remove List Contact
/*--------------------------------------------------------------*/
function rem_contact($data){
global $db;
$date    = make_date();
$sql  = "UPDATE users SET";
$sql .=" data_conta='1', conta_mov='$date' ";
$sql .=" WHERE id ='{$data}'";
return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Funcion Consult User
/*--------------------------------------------------------------*/
function consult_user($id)
{
  global $db;
  $id = (int)$id;
  $sql = $db->query("
  SELECT concat_ws(' ', a.name,a.ap_pat,a.ap_mat) AS 'usname',a.name,a.ap_pat,a.ap_mat,g.us_enc AS 'usenc',a.pla_us,a.user_dept
  FROM users a
  LEFT JOIN user_carg g ON g.id = a.user_carg
  WHERE a.id='{$db->escape($id)}' and a.active='1' LIMIT 1
  ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}

/*--------------------------------------------------------------*/
/*  Funcion Consult User
/*--------------------------------------------------------------*/
function consult_place($id)
{
  global $db;
  $id = (int)$id;
  $sql = $db->query("
  SELECT * FROM places a
  WHERE a.id='{$db->escape($id)}' and a.active='1' LIMIT 1
  ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}

/*--------------------------------------------------------------*/
/*  Funcion Consult User
/*--------------------------------------------------------------*/
function consult_area($id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("
  SELECT * FROM user_area a
  WHERE a.id='{$db->escape($id)}' and a.active='1' LIMIT 1
  ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}

/*--------------------------------------------------------------*/
/*  Funcion Consult User
/*--------------------------------------------------------------*/
function consult_tip_sup($id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("
  SELECT * FROM tip_sup a
  WHERE a.id='{$db->escape($id)}' and a.active='1' LIMIT 1
  ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}

/*--------------------------------------------------------------*/
/*  Funcion Consult User
/*--------------------------------------------------------------*/
function consult_status_sol($id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("
  SELECT * FROM status_sol a
  WHERE a.id='{$db->escape($id)}' and a.active='1' LIMIT 1
  ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}

/*--------------------------------------------------------------*/
/*  Funcion Consult User
/*--------------------------------------------------------------*/
function consult_mark($id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("
  SELECT * FROM mark a
  WHERE a.id='{$db->escape($id)}' and a.active='1' LIMIT 1
  ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}

/*--------------------------------------------------------------*/
/* Funcion Generica Encontrar Datos
/*--------------------------------------------------------------*/
function find_all($table) {
    global $db;
    if(tableExists($table))
    {
      return find_by_sql("SELECT * FROM ".$db->escape($table));
    }
 }

/*--------------------------------------------------------------*/
/* Funcion Generica Llamar Datos Activos
/*--------------------------------------------------------------*/
function find_allactive($table) {
    global $db;
    if(tableExists($table))
    {
      return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1'");
    }
  }

function find_all_A_O($table,$data,$order) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1' ORDER BY {$db->escape($data)} {$db->escape($order)}");
  }
}


/*--------------------------------------------------------------*/
/* Funcion llamar datos de Area
/*--------------------------------------------------------------*/
function find_all_area() {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM user_area WHERE active='1' ORDER BY area_name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion llamar datos de Area
/*--------------------------------------------------------------*/
function find_all_place() {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM user_area WHERE active='1' ORDER BY area_name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Generica Llamar Datos Activos Descendente
/*--------------------------------------------------------------*/
function find_allactivedesc($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1' ORDER BY id DESC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Por Orden en Nombre y Empleado
/*--------------------------------------------------------------*/
function find_user_habi($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE user_inhab='1' AND active='1' ORDER BY name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Por Orden en Nombre y Empleado
/*--------------------------------------------------------------*/
function find_user_contact($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE user_inhab='1' AND data_conta='0' AND active='1' ORDER BY name ASC");
  }
}

/*--------------------------------------------------------------*/
 /* Funcion Mostrar Area por Nombre
 /*--------------------------------------------------------------*/
 function find_stat($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM status_sol s where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}

?>
