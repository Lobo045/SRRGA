<?php
  require_once('includes/load.php');

function find_by_id_Γ($table,$id)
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

  /* ------ respuestas-------*/
function join_Γ_sum_weight($us){
  global $db;
  $sql  =" SELECT SUM(file_size_i) AS 'views'";
  $sql  .=" FROM gene_docs_rc";
  $sql  .=" WHERE us_add='{$us}' AND active='1'";
  return find_by_sql($sql);
}

function update_docs_Γ($id_m,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07){
  global $db;
  $sql = "UPDATE gene_docs_rc SET";
  $sql .=" file_title='{$data_01}',file_detail='{$data_02}',us_mod='{$data_03}',edit_mov='{$data_04}',edit_are='{$data_05}',last_mov='{$data_06}',active='{$data_07}'";
  $sql .="  WHERE id ='{$db->escape($id_m)}' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

/*--------------------------------------------------------------*/
// Filtro
/*--------------------------------------------------------------*/
function filt_perm_info_a($user,$record,$depto)
{
  global $db;
  $sql ="SELECT b.us_perm
  FROM `gene_docs_perm` b
  WHERE b.us_perm='$user' AND us_dept='$depto' AND b.perm='1' and b.record='$record' ORDER BY b.last_mov DESC LIMIT 1;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
// Filtro (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function filt_perm_info_b($user,$record,$depto,$id)
{
  global $db;
  if(tableExists('gene_docs_perm')){
   $sql = $db->query("SELECT COUNT(*) AS 'filter' FROM `gene_docs_perm` b WHERE b.us_perm='$user' AND us_dept='$depto' AND sub_id='$id' AND b.record='$record' ORDER BY b.last_mov DESC LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
else
  return null;
}
}

function delete_docs_Γ($id_m,$data_02){
  global $db;
  $sql = "UPDATE gene_docs_perm SET";
  $sql .=" perm='{$data_02}'";
  $sql .=" WHERE id ='{$db->escape($id_m)}' AND perm='1' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function delete_request_docs_Γ($id_m,$data_01,$data_02,$data_03,$data_04){
  global $db;
  $sql = "UPDATE gene_docs_rc SET";
  $sql .=" us_inhab='{$data_01}',are_inhab='{$data_02}',inhab_mov='{$data_03}',last_mov='{$data_03}',check_disable = '1',file_name_i='{$data_04}',file_dir_i='{$data_04}',file_size_i='0'";
  $sql .=" WHERE id ='{$db->escape($id_m)}' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function log_Γ($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
  global $db;
  $sql  = "INSERT INTO gene_docs_log (";
  $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
  $sql .=") VALUES (";
  $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Function Agregar Asistencia de Asistencia de Brigada 
/*--------------------------------------------------------------*/
function permissions_view($data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09)
{
  global $db;
    $sql = "INSERT INTO gene_docs_perm (";
    $sql .= " `record`,`sub_id`,`us_perm`,`us_dept`,`us_add`,`active`,`first_mov`,`last_mov`,`perm`";
    $sql .= " ) VALUES (";
    $sql .= " '{$db->escape($data_01)}','{$db->escape($data_02)}','{$db->escape($data_03)}','{$db->escape($data_04)}','{$db->escape($data_05)}','{$db->escape($data_06)}','{$db->escape($data_07)}','{$db->escape($data_08)}','{$db->escape($data_09)}'";
    $sql .= " )";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}

function permissions_view_update($data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09)
{
  global $db;

  $sql = "UPDATE gene_docs_perm SET";
  $sql .=" perm='{$data_09}',last_mov='{$data_08}'";
  $sql .=" WHERE record ='{$db->escape($data_01)}' AND sub_id ='{$db->escape($data_02)}' AND us_perm ='{$db->escape($data_03)}' AND us_dept = '{$db->escape($data_04)}' AND active = '1'";
  $db->query($sql);
  return ($db->affected_rows() === 1) ? true : false;
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Por Orden en Nombre
/*--------------------------------------------------------------*/
function users_doc_perm($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT u.id,u.name,u.ap_pat,u.ap_mat,p.place,u.pla_us,u.user_dept,c.us_enc
    FROM {$db->escape($table)} u 
    LEFT JOIN places p ON p.id = u.pla_us
    LEFT JOIN user_carg c ON c.id = u.user_carg
    WHERE u.user_inhab='1' AND u.active='1' ORDER BY u.name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Por Orden en Nombre
/*--------------------------------------------------------------*/
function users_sub_doc_perm($table,$depto) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT u.id,u.name,u.ap_pat,u.ap_mat,p.place,u.pla_us,u.user_dept,c.us_enc
    FROM {$db->escape($table)} u 
    LEFT JOIN places p ON p.id = u.pla_us
    LEFT JOIN user_carg c ON c.id = u.user_carg
    WHERE u.user_inhab='1' AND user_dept={$db->escape($depto)} AND u.active='1' ORDER BY u.name ASC");
  }
}

function join_Γ_sum_perms($id){
  global $db;
  $sql  =" SELECT COUNT(sub_id) AS 'perm'";
  $sql  .=" FROM gene_docs_perm ";
  $sql  .=" WHERE sub_id='{$id}' AND perm='1' AND active='1'";
  return find_by_sql($sql);
}

function join_view_comp_a($usdata,$depto){
  global $db;
  $sql  =" SELECT COUNT(*) AS 'perm'";
  $sql  .=" FROM gene_docs_perm ";
  $sql  .=" WHERE us_dept='{$depto}' AND us_perm='{$usdata}' AND perm='1' AND active='1'";
  return find_by_sql($sql);
}

function join_view_comp_b($usdata,$depto){
  global $db;
  $sql  =" SELECT COUNT(*) AS 'view'";
  $sql  .=" FROM gene_docs_view";
  $sql  .=" WHERE dept_log='{$depto}' AND us_log='{$usdata}' AND perm='1' AND active='1'";
  return find_by_sql($sql);
}

function join_Γ_sum_sub_perms($id,$usdata){
  global $db;
  $sql  =" SELECT COUNT(sub_id) AS 'perm'";
  $sql  .=" FROM gene_docs_perm ";
  $sql  .=" WHERE sub_id='{$id}' AND us_add='{$usdata}' AND perm='1' AND active='1'";
  return find_by_sql($sql);
}

/* ------------Log Vistas------------*/
function join_Γ_table_log_contr($id){
  global $db;
  $sql  =" SELECT l.last_mov";
  $sql  .=" FROM gene_docs_view l";
  $sql  .=" WHERE l.id_sub='{$id}' AND l.active='1'";
  $sql  .=" ORDER BY l.first_mov DESC LIMIT 1;";
  return find_by_sql($sql);
}

function insert_log_a_Γ($id,$user,$area,$active,$date_log){
  global $db;
  $sql ="INSERT INTO gene_docs_view (";
  $sql .="id_sub,us_log,dept_log,active,count_log,first_mov,last_mov";
  $sql .=") VALUES (";
  $sql .="'{$id}','{$user}','{$area}','{$active}','1','{$date_log}','{$date_log}'";
  $sql .=")";  
  return find_by_sql($sql);
}

function insert_log_b_Γ($id,$user,$area,$active,$date_log,$perm){
  global $db;
  $sql ="INSERT INTO gene_docs_view (";
  $sql .="id_sub,us_log,dept_log,active,count_log,first_mov,last_mov,perm";
  $sql .=") VALUES (";
  $sql .="'{$id}','{$user}','{$area}','{$active}','1','{$date_log}','{$date_log}','{$perm}'";
  $sql .=")";  
  return find_by_sql($sql);
}

function update_log_a_Γ($id,$user,$area,$count,$active,$date_log){
  global $db;
  $sql = "UPDATE gene_docs_view SET";
  $sql .=" count_log = '{$count}',last_mov='{$date_log}',active='{$active}'";
  $sql .="  WHERE id_sub ='{$db->escape($id)}' AND dept_log='{$area}' AND us_log='{$user}' AND active='1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function update_log_b_Γ($id,$user,$area,$count,$active,$date_log,$perm){
  global $db;
  $sql = "UPDATE gene_docs_view SET";
  $sql .=" count_log = '{$count}',last_mov='{$date_log}',active='{$active}',perm='{$perm}'";
  $sql .="  WHERE id_sub ='{$db->escape($id)}' AND dept_log='{$area}' AND us_log='{$user}' AND active='1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function update_perm_log_Γ($id,$user,$area,$active,$date_log,$perm){
  global $db;
  $sql = "UPDATE gene_docs_view SET";
  $sql .=" last_mov='{$date_log}',active='{$active}',perm='{$perm}'";
  $sql .="  WHERE id_sub ='{$db->escape($id)}' AND dept_log='{$area}' AND us_log='{$user}' AND perm='1' AND active='1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

/* -----------------Log Vista--------------------*/
function join_Γ_log_table($id,$user,$depto){ //oficios
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("SELECT COUNT(*),count_log FROM gene_docs_view
  WHERE id_sub='{$id}' AND us_log='{$user}' AND dept_log='{$depto}' AND active='1'
  ORDER BY id_sub ASC LIMIT 0,1;");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

/* ------ respuestas-------*/
function join_Γ_sum_views($id){
  global $db;
  $sql  =" SELECT SUM(count_log) AS 'views'";
  $sql  .=" FROM gene_docs_view ";
  $sql  .=" WHERE id_sub='{$id}' AND active='1'";
  return find_by_sql($sql);
}

/* ------ respuestas-------*/
function join_Γ_sum_sub_views($id,$area){
  global $db;
  $sql  =" SELECT SUM(count_log) AS 'views'";
  $sql  .=" FROM gene_docs_view ";
  $sql  .=" WHERE id_sub='{$id}' AND dept_log='{$area}' AND active='1'";
  return find_by_sql($sql);
}

/* ------ respuestas-------*/
function join_Γ_sum_sub_my_views($id,$area,$usdata){
  global $db;
  $sql  =" SELECT SUM(count_log) AS 'views'";
  $sql  .=" FROM gene_docs_view ";
  $sql  .=" WHERE id_sub='{$id}' AND dept_log='{$area}' AND us_log='{$usdata}' AND perm='1'  AND active='1'";
  return find_by_sql($sql);
}