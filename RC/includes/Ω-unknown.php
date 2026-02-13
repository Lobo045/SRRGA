<?php
  require_once('includes/load.php');


function find_table_Ω($table,$data,$order) {
  global $db;
  if(tableExists($table))
  {return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1' ORDER BY {$db->escape($data)} {$db->escape($order)}");}
}

function find_by_id_Ω($table,$id)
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

function auto_turn_Ω(){
  global $db;
  $fecha  = date('Y');
  $sql    = " SELECT MAX(data_turn) AS 'data_turn' FROM pi_docs_rc";
  $sql   .= " WHERE first_mov BETWEEN '{$fecha}-01-01 00:00:00' AND '{$fecha}-12-31 23:59:59'";
  $result = $db->query($sql);
  return($db->fetch_assoc($result));
}

  /* ------ respuestas-------*/
function join_Ω_sum_weight($us){
  global $db;
  $sql  =" SELECT SUM(file_size_i) AS 'views'";
  $sql  .=" FROM pi_docs_rc";
  $sql  .=" WHERE us_add='{$us}' AND active='1'";
  return find_by_sql($sql);
}

function update_docs_Ω($id_m,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09,$data_20,$data_21,$data_22,$data_23,$data_24){
  global $db;
  $sql = "UPDATE pi_docs_rc SET";
  $sql .=" file_title='{$data_01}',file_detail='{$data_02}',no_ofi_dep='{$data_03}',data_per='{$data_04}',data_name='{$data_05}',data_appat='{$data_06}',data_apmat='{$data_07}',data_dep='{$data_08}',data_flimit='{$data_09}',us_mod='{$data_20}',edit_mov='{$data_21}',edit_are='{$data_22}',last_mov='{$data_23}',active='{$data_24}',data_solu='6'";
  $sql .="  WHERE id ='{$db->escape($id_m)}' AND data_solu IN ('1','2','6') AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

/*--------------------------------------------------------------*/
// Filtro
/*--------------------------------------------------------------*/
function filt_Ω_perm_info_a($user,$record,$depto)// Cambio
{
  global $db;
  $sql ="SELECT b.us_perm
  FROM `pi_docs_perm` b
  WHERE b.us_perm='$user' AND us_dept='$depto' AND b.perm='1' and b.record='$record' ORDER BY b.last_mov DESC LIMIT 1;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
// Filtro (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function filt_Ω_perm_info_b($user,$record,$depto,$id)// Cambio
{
  global $db;
  if(tableExists('pi_docs_perm')){
   $sql = $db->query("SELECT COUNT(*) AS 'filter' FROM `pi_docs_perm` b WHERE b.us_perm='$user' AND us_dept='$depto' AND sub_id='$id' AND b.record='$record' ORDER BY b.last_mov DESC LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
else
  return null;
}
}

/*--------------------------------------------------------------*/
// Filtro (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function filter_Ω_perms($record)// Cambio
{
  global $db;
  if(tableExists('pi_docs_perm')){
   $sql = $db->query("SELECT COUNT(*) AS 'filter' FROM `pi_docs_perm` WHERE record='$record' AND perm='1' AND active='1'");
  if($result = $db->fetch_assoc($sql))
  return $result;
else
  return null;
}
}

/*--------------------------------------------------------------*/
// Filtro
/*--------------------------------------------------------------*/
function filt_sub_Ω_perm_info_a($user,$record,$depto,$usdata)// Cambio
{
  global $db;
  $sql ="SELECT b.us_perm
  FROM `pi_docs_perm` b
  WHERE us_add='$usdata' AND b.us_perm='$user' AND us_dept='$depto' AND b.perm='1' and b.record='$record' ORDER BY b.last_mov DESC LIMIT 1;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
// Filtro (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function filt_sub_Ω_perm_info_b($user,$record,$depto,$id,$usdata)// Cambio
{
  global $db;
  if(tableExists('pi_docs_perm')){
   $sql = $db->query("SELECT COUNT(*) AS 'filter' FROM `pi_docs_perm` b WHERE us_add='$usdata' AND b.us_perm='$user' AND us_dept='$depto' AND sub_id='$id' AND b.record='$record' ORDER BY b.last_mov DESC LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
else
  return null;
}
}

function filt_sub_Ω_perm_info_c($record,$subid,$depto,$usdata)// Cambio
{
  global $db;
  $sql ="SELECT *
  FROM pi_docs_perm
  WHERE us_perm='$usdata' AND sub_id='$subid' AND us_dept='$depto' AND perm='1' and record='$record' ORDER BY last_mov DESC LIMIT 1;";
  return find_by_sql($sql);
}

function filter_sub_Ω_perms($record,$usdata)// Cambio
{
  global $db;
  if(tableExists('pi_docs_perm')){
   $sql = $db->query("SELECT COUNT(*) AS 'filter' FROM `pi_docs_perm` WHERE us_add='$usdata' AND record='$record' AND perm='1' AND active='1'");
  if($result = $db->fetch_assoc($sql))
  return $result;
else
  return null;
}
}

function delete_docs_Ω($id_m,$data_02){
  global $db;
  $sql = "UPDATE pi_docs_perm SET";
  $sql .=" perm='{$data_02}'";
  $sql .=" WHERE id ='{$db->escape($id_m)}' AND perm='1' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function delete_request_docs_Ω($id_m,$data_01,$data_02,$data_03,$data_04){
  global $db;
  $sql = "UPDATE pi_docs_rc SET";
  $sql .=" us_inhab='{$data_01}',are_inhab='{$data_02}',inhab_mov='{$data_03}',last_mov='{$data_03}',check_disable = '1',file_name_i='{$data_04}',file_dir_i='{$data_04}',file_size_i='0',data_solu='9'";
  $sql .=" WHERE id ='{$db->escape($id_m)}' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function delete_perm_docs_Ω($record,$data_01){
  global $db;
  $sql = "UPDATE pi_docs_perm  SET";
  $sql .=" perm='0',last_mov='{$data_01}'";
  $sql .=" WHERE record ='{$db->escape($record)}' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function delete_view_docs_Ω($id_m,$data_01){
  global $db;
  $sql = "UPDATE pi_docs_view  SET";
  $sql .=" perm='0',last_mov='{$data_01}'";
  $sql .=" WHERE id_sub ='{$db->escape($id_m)}' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function accept_request_docs_Ω($id_m,$data_01,$data_02,$data_03){
  global $db;
  $sql = "UPDATE pi_docs_rc SET";
  $sql .=" us_enc_assign='{$data_01}',us_enc_dep='{$data_02}',data_solu='1',check_asign='1',last_mov='{$data_03}'";
  $sql .=" WHERE id ='{$db->escape($id_m)}' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function reject_request_docs_Ω($id_m,$data_01,$data_02,$data_03,$data_04){
  global $db;
  $sql = "UPDATE pi_docs_rc SET";
  $sql .=" us_enc_assign='{$data_01}',us_enc_dep='{$data_02}',us_attend='{$data_01}',dep_attend='{$data_02}',fetch_attend='{$data_03}',data_solu='10',check_asign='2',last_mov='{$data_03}',reject_detail='{$data_04}'";
  $sql .=" WHERE id ='{$db->escape($id_m)}' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function end_sub_process_docs_Ω($id_m,$data_01,$data_02,$data_03,$data_04){
  global $db;
  $sql = "UPDATE pi_docs_rc SET";
  $sql .=" us_attend='{$data_01}',fetch_attend='{$data_02}',dep_attend='{$data_03}',data_solu='2'";
  $sql .=" WHERE id ='{$db->escape($id_m)}' AND data_solu IN ('1','2','6') AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function end_sub_success_docs_Ω($id_m,$data_01,$data_02,$data_03,$data_04){
  global $db;
  $sql = "UPDATE pi_docs_rc SET";
  $sql .=" file_detail_f='{$data_04}',end_us='{$data_01}',end_fetch='{$data_02}',end_dept='{$data_03}',data_solu='4'";
  $sql .=" WHERE id ='{$db->escape($id_m)}' AND data_solu='2' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function end_sub_cancel_docs_Ω($id_m,$data_01,$data_02,$data_03,$data_04){
  global $db;
  $sql = "UPDATE pi_docs_rc SET";
  $sql .=" file_detail_f='{$data_04}',end_us='{$data_01}',end_fetch='{$data_02}',end_dept='{$data_03}',data_solu='9'";
  $sql .=" WHERE id ='{$db->escape($id_m)}' AND data_solu='2' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function log_Ω($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
  global $db;
  $sql  = "INSERT INTO pi_docs_log (";
  $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
  $sql .=") VALUES (";
  $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

function log_item_Ω($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
  global $db;
  $sql  = "INSERT INTO om_item_log (";
  $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
  $sql .=") VALUES (";
  $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

function log_mark_Ω($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
  global $db;
  $sql  = "INSERT INTO om_mark_log (";
  $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
  $sql .=") VALUES (";
  $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

function log_unit_Ω($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
  global $db;
  $sql  = "INSERT INTO om_unit_log (";
  $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
  $sql .=") VALUES (";
  $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

function log_unit_adjus_Ω($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
  global $db;
  $sql  = "INSERT INTO om_unit_adjus_log (";
  $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
  $sql .=") VALUES (";
  $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Function Agregar Asistencia de Asistencia de Brigada 
/*--------------------------------------------------------------*/
function permissions_Ω_view($data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09)// Cambio
{
  global $db;
    $sql = "INSERT INTO pi_docs_perm (";
    $sql .= " `record`,`sub_id`,`us_perm`,`us_dept`,`us_add`,`active`,`first_mov`,`last_mov`,`perm`";
    $sql .= " ) VALUES (";
    $sql .= " '{$db->escape($data_01)}','{$db->escape($data_02)}','{$db->escape($data_03)}','{$db->escape($data_04)}','{$db->escape($data_05)}','{$db->escape($data_06)}','{$db->escape($data_07)}','{$db->escape($data_08)}','{$db->escape($data_09)}'";
    $sql .= " )";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}

function permissions_Ω_view_update($data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09)// Cambio
{
  global $db;

  $sql = "UPDATE pi_docs_perm SET";
  $sql .=" perm='{$data_09}',last_mov='{$data_08}'";
  $sql .=" WHERE record ='{$db->escape($data_01)}' AND sub_id ='{$db->escape($data_02)}' AND us_perm ='{$db->escape($data_03)}' AND us_dept = '{$db->escape($data_04)}' AND active = '1'";
  $db->query($sql);
  return ($db->affected_rows() === 1) ? true : false;
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Por Orden en Nombre
/*--------------------------------------------------------------*/
function users_doc_perm_Ω($table) // Cambio
{
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT u.id,u.name,u.ap_pat,u.ap_mat,p.place,u.pla_us,u.user_dept,c.us_enc
    FROM {$db->escape($table)} u 
    LEFT JOIN places p ON p.id = u.pla_us
    LEFT JOIN user_carg c ON c.id = u.user_carg
    WHERE u.user_inhab='1' AND u.active='1' AND user_enc IN ('2') AND pla_us='56' ORDER BY u.name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion llamar datos de Area
/*--------------------------------------------------------------*/
function find_all_area_Ω() {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM user_area WHERE active='1' ORDER BY area_name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Por Orden en Nombre
/*--------------------------------------------------------------*/
function users_sub_doc_perm_Ω($table,$depto)// Cambio
{
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT u.id,u.name,u.ap_pat,u.ap_mat,p.place,u.pla_us,u.user_dept,c.us_enc
    FROM {$db->escape($table)} u 
    LEFT JOIN places p ON p.id = u.pla_us
    LEFT JOIN user_carg c ON c.id = u.user_carg
    WHERE u.user_inhab='1' AND u.user_enc IN ('3','6') AND user_dept={$db->escape($depto)} AND u.active='1' ORDER BY u.name ASC");
  }
}

function users_sub_doc_perm_sup_Ω($table,$depto)// Cambio
{
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT u.id,u.name,u.ap_pat,u.ap_mat,p.place,u.pla_us,u.user_dept,c.us_enc
    FROM {$db->escape($table)} u 
    LEFT JOIN places p ON p.id = u.pla_us
    LEFT JOIN user_carg c ON c.id = u.user_carg
    WHERE u.user_inhab='1' AND u.user_enc='3' AND user_dept={$db->escape($depto)} AND u.active='1' ORDER BY u.name ASC");
  }
}

function join_Ω_sum_perms($id){
  global $db;
  $sql  =" SELECT COUNT(sub_id) AS 'perm'";
  $sql  .=" FROM pi_docs_perm ";
  $sql  .=" WHERE sub_id='{$id}' AND perm='1' AND active='1'";
  return find_by_sql($sql);
}

function join_Ω_view_comp_a($usdata,$depto)// Cambio
{
  global $db;
  $sql  =" SELECT COUNT(*) AS 'perm'";
  $sql  .=" FROM pi_docs_perm ";
  $sql  .=" WHERE us_dept='{$depto}' AND us_perm='{$usdata}' AND perm='1' AND active='1'";
  return find_by_sql($sql);
}

function join_Ω_view_comp_b($usdata,$depto)// Cambio
{
  global $db;
  $sql  =" SELECT COUNT(*) AS 'view'";
  $sql  .=" FROM pi_docs_view";
  $sql  .=" WHERE dept_log='{$depto}' AND us_log='{$usdata}' AND perm='1' AND active='1'";
  return find_by_sql($sql);
}


function join_Ω_view_comp_supervisor_a($depto)// Cambio
{
  global $db;
  $sql  =" SELECT COUNT(*) AS 'perm'";
  $sql  .=" FROM pi_docs_perm ";
  $sql  .=" WHERE us_dept='{$depto}' AND perm='1' AND active='1'";
  return find_by_sql($sql);
}

function join_Ω_view_comp_supervisor_b($usdata,$depto)// Cambio
{
  global $db;
  $sql  =" SELECT COUNT(*) AS 'view'";
  $sql  .=" FROM pi_docs_view";
  $sql  .=" WHERE dept_log='{$depto}' AND us_log='{$usdata}' AND perm='1' AND active='1'";
  return find_by_sql($sql);
}

function join_Ω_sum_sub_perms($id,$usdata){
  global $db;
  $sql  =" SELECT COUNT(sub_id) AS 'perm'";
  $sql  .=" FROM pi_docs_perm ";
  $sql  .=" WHERE sub_id='{$id}' AND us_add='{$usdata}' AND perm='1' AND active='1'";
  return find_by_sql($sql);
}

/* ------------Log Vistas------------*/
function join_Ω_table_log_contr($id){
  global $db;
  $sql  =" SELECT l.last_mov";
  $sql  .=" FROM pi_docs_view l";
  $sql  .=" WHERE l.id_sub='{$id}' AND l.active='1'";
  $sql  .=" ORDER BY l.first_mov DESC LIMIT 1;";
  return find_by_sql($sql);
}

function insert_log_a_Ω($id,$user,$area,$active,$date_log){
  global $db;
  $sql ="INSERT INTO pi_docs_view (";
  $sql .="id_sub,us_log,dept_log,active,count_log,first_mov,last_mov";
  $sql .=") VALUES (";
  $sql .="'{$id}','{$user}','{$area}','{$active}','1','{$date_log}','{$date_log}'";
  $sql .=")";  
  return find_by_sql($sql);
}

function insert_log_b_Ω($id,$user,$area,$active,$date_log,$perm){
  global $db;
  $sql ="INSERT INTO pi_docs_view (";
  $sql .="id_sub,us_log,dept_log,active,count_log,first_mov,last_mov,perm";
  $sql .=") VALUES (";
  $sql .="'{$id}','{$user}','{$area}','{$active}','1','{$date_log}','{$date_log}','{$perm}'";
  $sql .=")";  
  return find_by_sql($sql);
}

function update_log_a_Ω($id,$user,$area,$count,$active,$date_log){
  global $db;
  $sql = "UPDATE pi_docs_view SET";
  $sql .=" count_log = '{$count}',last_mov='{$date_log}',active='{$active}'";
  $sql .="  WHERE id_sub ='{$db->escape($id)}' AND dept_log='{$area}' AND us_log='{$user}' AND active='1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function update_log_b_Ω($id,$user,$area,$count,$active,$date_log,$perm){
  global $db;
  $sql = "UPDATE pi_docs_view SET";
  $sql .=" count_log = '{$count}',last_mov='{$date_log}',active='{$active}',perm='{$perm}'";
  $sql .="  WHERE id_sub ='{$db->escape($id)}' AND dept_log='{$area}' AND us_log='{$user}' AND active='1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function update_perm_log_Ω($id,$user,$area,$active,$date_log,$perm){
  global $db;
  $sql = "UPDATE pi_docs_view SET";
  $sql .=" last_mov='{$date_log}',active='{$active}',perm='{$perm}'";
  $sql .="  WHERE id_sub ='{$db->escape($id)}' AND dept_log='{$area}' AND perm='1' AND active='1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

/* -----------------Log Vista--------------------*/
function join_Ω_log_table($id,$user,$depto){ //oficios
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("SELECT COUNT(*),count_log FROM pi_docs_view
  WHERE id_sub='{$id}' AND us_log='{$user}' AND dept_log='{$depto}' AND active='1'
  ORDER BY id_sub ASC LIMIT 0,1;");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

/* ------ respuestas-------*/
function join_Ω_sum_views($id){
  global $db;
  $sql  =" SELECT SUM(count_log) AS 'views'";
  $sql  .=" FROM pi_docs_view ";
  $sql  .=" WHERE id_sub='{$id}' AND active='1'";
  return find_by_sql($sql);
}

/* ------ respuestas-------*/
function join_Ω_sum_sub_views($id,$area){
  global $db;
  $sql  =" SELECT SUM(count_log) AS 'views'";
  $sql  .=" FROM pi_docs_view ";
  $sql  .=" WHERE id_sub='{$id}' AND dept_log='{$area}' AND active='1'";
  return find_by_sql($sql);
}

/* ------ respuestas-------*/
function join_Ω_sum_sub_my_views($id,$area,$usdata){
  global $db;
  $sql  =" SELECT SUM(count_log) AS 'views'";
  $sql  .=" FROM pi_docs_view ";
  $sql  .=" WHERE id_sub='{$id}' AND dept_log='{$area}' AND us_log='{$usdata}' AND perm='1'  AND active='1'";
  return find_by_sql($sql);
}

function consult_user_Ω($id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("
  SELECT concat_ws(' ', a.name,a.ap_pat,a.ap_mat) AS 'usname',a.name,a.ap_pat,a.ap_mat,g.us_enc AS 'usenc',a.pla_us,a.user_dept
  FROM users a
  LEFT JOIN user_carg g ON g.id = a.user_carg
  WHERE a.id='{$db->escape($id)}' and user_inhab='0' and a.active='1' LIMIT 1
  ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}

/*--------------------------------------------------------------*/
/*  filter
/*--------------------------------------------------------------*/
function Ω_find_filter_b($data_1,$data_2,$data_3,$data_4,$dept){
  global $db;
  $sql =" SELECT * FROM pi_docs_rc p";
  $sql .=" WHERE $data_1$data_2$data_3$data_4 us_dept='{$dept}' LIMIT 10";
  return $db->query($sql);
  }


/*--------------------------------------------------------------*/
  /* 
  /*--------------------------------------------------------------*/
  function Ω_count_find_filter_b($data_1,$data_2,$data_3,$data_4,$dept) {
    global $db;
    $sql  ="SELECT COUNT(*) FROM pi_docs_rc p
    WHERE $data_1$data_2$data_3$data_4 us_dept='{$dept}' LIMIT 10;";
    return find_by_sql($sql);
  }


/*--------------------------------------------------------------*/
  /* Funcion de Reportes por Fecha (Mes) Administrador/Operador y Usuario (Completo)
  /*--------------------------------------------------------------*/
  function Ω_find_assign($us_atend,$us_are){
    global $db;
    $sql  =" SELECT concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS namecom, p.id,p.file_title,p.file_detail,p.us_add,p.last_mov,p.check_disable,p.data_solu,p.data_flimit,p.check_asign,p.data_id_int,p.no_ofi_dep,p.first_mov FROM pi_docs_rc p";
    $sql  .=" LEFT JOIN users u ON u.id = p.us_attend ";
    $sql  .=" WHERE {$us_atend} AND us_enc_dep='{$us_are}'";
    $sql .= " ORDER BY last_mov ASC";
    return $db->query($sql);
}


function Ω_find_us_assign($us_are) {
  global $db;
  if(tableExists('pi_docs_perm'))
  {
    return find_by_sql("SELECT DISTINCT concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS namecom,u.id FROM pi_docs_perm p LEFT JOIN users u ON u.id = p.us_perm WHERE p.perm='1' AND us_dept='{$us_are}'");
  }
}

function find_item_Ω($id){
  global $db;
  $id = (int)$id;
  if(tableExists('om_item')){
  $sql = $db->query("SELECT * FROM om_item WHERE id='{$db->escape($id)}' LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

function find_item_app_Ω($id){
  global $db;
  if(tableExists('om_item'))
  {
    return find_by_sql("SELECT * FROM om_item WHERE id='{$db->escape($id)}' LIMIT 1");
  }
}

function edit_item_Ω($data_02,$data_03,$data_04,$date){
  global $db;
  $sql  = "UPDATE om_item SET";
  $sql .=" unit='{$data_03}',remaining='{$data_04}',last_mov='{$date}'";
  $sql .=" WHERE id ='{$data_02}'";
  return find_by_sql($sql);
}






/*----------Prueba------------*/
  function ent_join_table_0_Ω(){
    global $db;
    $sql  =" SELECT a.id,a.year_ent,a.mounth_ent,f.place,";
    $sql  .=" a.ofi_ent,m.name,m.name AS 'munic',g.name AS 'usasigmov',";
    $sql  .=" a.rep_ent,a.solu_ent,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',us_add ";
    $sql  .=" FROM om_delivery a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_ent";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_ent";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_ent";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_ent";
    $sql  .=" LEFT JOIN places f ON f.id = a.pla_ent";
    $sql  .=" WHERE (a.solu_ent IN ('1','2','3','6') AND a.active='1')";
    $sql  .=" ORDER BY prio_ent,first_mov DESC LIMIT 20;";
    return find_by_sql($sql);
  }

  function ent_join_table_1_Ω(){
    global $db;
    $sql  =" SELECT a.id,a.year_ent,a.mounth_ent,f.place,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',";
    $sql  .=" a.ofi_ent,m.name,m.name AS 'munic',g.name AS 'usasigmov',p.label_type AS 'label_priority',";
    $sql  .=" a.rep_ent,a.solu_ent,s.name_tipo,s.label_type,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',a.us_add ";
    $sql  .=" FROM om_delivery a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_ent";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_soli";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_ent";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_ent";
    $sql  .=" LEFT JOIN rc_status_delivery s ON s.id = a.solu_ent";
    $sql  .=" LEFT JOIN places f ON f.id = a.pla_ent";
    $sql  .=" WHERE (a.solu_ent IN ('1','6') AND a.active='1')";
    $sql  .=" ORDER BY prio_ent,first_mov ASC;";
    return find_by_sql($sql);
  }

  function ent_join_table_2_Ω(){
    global $db;
    $sql  =" SELECT a.id,a.year_ent,a.mounth_ent,f.place,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',";
    $sql  .=" a.ofi_ent,m.name,m.name AS 'munic',g.name AS 'usasigmov',p.label_type AS 'label_priority',";
    $sql  .=" a.rep_ent,a.solu_ent,s.name_tipo,s.label_type,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend' ";
    $sql  .=" FROM om_delivery a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_ent";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_soli";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_ent";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_ent";
    $sql  .=" LEFT JOIN rc_status_delivery s ON s.id = a.solu_ent";
    $sql  .=" LEFT JOIN places f ON f.id = a.pla_ent";
    $sql  .=" WHERE (a.solu_ent IN ('2') AND a.active='1')";
    $sql  .=" ORDER BY prio_ent,first_mov ASC;";
    return find_by_sql($sql);
  }

  function ent_join_table_3_Ω(){
    global $db;
    $sql  =" SELECT a.id,a.year_ent,a.mounth_ent,f.place,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',";
    $sql  .=" a.ofi_ent,m.name,m.name AS 'munic',g.name AS 'usasigmov',p.label_type AS 'label_priority',";
    $sql  .=" a.rep_ent,a.solu_ent,s.name_tipo,s.label_type,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',us_add ";
    $sql  .=" FROM om_delivery a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_ent";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_soli";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_ent";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_ent";
    $sql  .=" LEFT JOIN rc_status_delivery s ON s.id = a.solu_ent";
    $sql  .=" LEFT JOIN places f ON f.id = a.pla_ent";
    $sql  .=" WHERE (a.solu_ent IN ('4','5','8','10') AND a.active='1')";
    $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
    return find_by_sql($sql);
  }
/*----------Prueba------------*/