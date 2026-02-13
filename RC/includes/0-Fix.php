<?php
  require_once('includes/load.php');

/*--------------------------------------------------------------*/
/*  Function Mostrar Rev Fix
/*--------------------------------------------------------------*/
function find_rev_fix($id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT f.id,f.fix_name,f.fix_det,f.first_mov,s.name_tipo,f.fix_prio,f.fix_solu,
  s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',
  concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd' 
  FROM `0_program_fix` f
  LEFT JOIN users u ON u.id = f.us_add
  LEFT JOIN status_sol s ON s.id = f.fix_solu
  LEFT JOIN priority p ON p.id = f.fix_prio
  WHERE f.id='{$db->escape($id)}' LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

/*--------------------------------------------------------------*/
/*  Function Mostrar Rev Fix Historial
/*--------------------------------------------------------------*/
function find_rev_fix_h($id)
{
  global $db;
  $id = (int)$id;
  $sql  =" SELECT f.id,f.fix_name,f.fix_det,f.first_mov,s.name_tipo,s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd'";
  $sql  .=" FROM `0_pro_fix_h` f";
  $sql .=" LEFT JOIN users u ON u.id = f.us_add";
  $sql .=" LEFT JOIN status_sol s ON s.id = f.fix_solu";
  $sql .=" LEFT JOIN priority p ON p.id = f.fix_prio";
  $sql  .=" WHERE (f.id_control='{$db->escape($id)}' AND f.active='1')";
  $sql  .=" ORDER BY f.last_mov DESC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Consulta de Fix Abiertas
/*--------------------------------------------------------------*/
function fix_open()
{
  global $db;
  $sql  =" SELECT f.id,f.fix_name,f.fix_det,f.first_mov,s.name_tipo,s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',f.last_mov";
  $sql  .=" FROM `0_program_fix` f";
  $sql .=" LEFT JOIN users u ON u.id = f.us_add";
  $sql .=" LEFT JOIN status_sol s ON s.id = f.fix_solu";
  $sql .=" LEFT JOIN priority p ON p.id = f.fix_prio";
  $sql  .=" WHERE (f.fix_solu='1' AND f.active='1')";
  $sql  .=" ORDER BY f.first_mov DESC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Consulta de Fix Abiertas
/*--------------------------------------------------------------*/
function fix_process()
{
  global $db;
  $sql  =" SELECT f.id,f.fix_name,f.fix_det,f.first_mov,s.name_tipo,s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',f.last_mov";
  $sql  .=" FROM `0_program_fix` f";
  $sql .=" LEFT JOIN users u ON u.id = f.us_add";
  $sql .=" LEFT JOIN status_sol s ON s.id = f.fix_solu";
  $sql .=" LEFT JOIN priority p ON p.id = f.fix_prio";
  $sql  .=" WHERE (f.fix_solu='2' AND f.active='1')";
  $sql  .=" ORDER BY f.first_mov DESC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Consulta de Fix close
/*--------------------------------------------------------------*/
function fix_close()
{
  global $db;
  $sql  =" SELECT f.id,f.fix_name,f.fix_det,f.first_mov,s.name_tipo,s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',f.last_mov";
  $sql  .=" FROM `0_program_fix` f";
  $sql .=" LEFT JOIN users u ON u.id = f.us_add";
  $sql .=" LEFT JOIN status_sol s ON s.id = f.fix_solu";
  $sql .=" LEFT JOIN priority p ON p.id = f.fix_prio";
  $sql  .=" WHERE (f.fix_solu='4' AND f.active='1')";
  $sql  .=" ORDER BY f.last_mov DESC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Function FIX
/*--------------------------------------------------------------*/

function update_rev_fix($id,$userfix,$date)
{
  global $db;
    $sql = "UPDATE `0_program_fix` SET ";
    $sql .= " fix_solu = '2',us_atend='{$db->escape($userfix)}',active = '1',last_mov='{$db->escape($date)}'";
    $sql .= " WHERE id= '{$db->escape($id)}'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}

/*--------------------------------------------------------------*/
/* Function FIX 
/*--------------------------------------------------------------*/

function update_rev_fix_end($id,$userfix)
{
  global $db;
    $date    = make_date();
    $sql = "UPDATE `0_program_fix` SET ";
    $sql .= " fix_solu = '4',us_atend='{$db->escape($userfix)}',active = '1',last_mov='{$db->escape($date)}'";
    $sql .= " WHERE id= '{$db->escape($id)}'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}
?>
