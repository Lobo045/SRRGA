<?php
  require_once('includes/load.php');

/*--------------------------------------------------------------*/
  /* 
  Lista de ventanas Conectadas
  Principal:
    Δ-add_doc-a
    Δ-add_doc-b
    Δ-add_doc   (Selectores)
    Δ-control_data_requests
    Δ-delete_doc
    Δ-edit_doc (Selectores)
    Δ-reply_doc
    Δ-view_data
    Δ-view_doc (Visor de documetos)
    Δ-view_doc
    Δ-view_reply_doc

  Secundaria:
    Δ-add_doc-a
    Δ-add_doc-b
    Δ-control_sub_data_requests
    Δ-rev_sub_data
    Δ-rev_sub_doc_data
    Δ-reply_all
    Δ-view_data
    Δ-view_doc

  Tablas relacionadas
    D_cont_doc
    d_type_concept
    d_sub_cont_doc
    d_type_doc
    d_dependencies
    d_log_view
  
  Tablas usadas
    user_carg
    status_sol
    user_area
    users
  */
/*--------------------------------------------------------------*/

// Funciones para el documento Δ-add_group.php
function find_by_groupName_Δ($val){
  global $db;
  $sql = "SELECT ofi_name FROM d_ofi_type WHERE ofi_name = '{$db->escape($val)}' LIMIT 1 ";
  $result = $db->query($sql);
  return($db->num_rows($result) === 0 ? true : false);
}

function find_by_groupLevel_Δ($level){
  global $db;
  $sql = "SELECT ofi_num FROM d_ofi_type WHERE ofi_num = '{$db->escape($level)}' LIMIT 1 ";
  $result = $db->query($sql);
  return($db->num_rows($result) === 0 ? true : false);
}

function check_oficio_Δ($oficio, $db_Oficio){
  global $db;
  $sql = "SELECT ofi_num FROM d_ofi_type WHERE ofi_num = '{$db->escape($db_Oficio)}'";
  $result = $db->query($sql);

  $sql2 = "SELECT ofi_num FROM d_ofi_type WHERE ofi_num = '{$db->escape($db_Oficio)}'";
  $result2 = $db->query($sql2);

  if($result == $result2){
    return TRUE;
  }else{
    return FALSE;}
}

function func_oficio_Δ($oficio, $db_Oficio){
  global $db;
  $sql = "SELECT ofi_num FROM d_ofi_type WHERE ofi_num = '{$db->escape($db_Oficio)}'";
  $result = $db->query($sql);

  $sql2 = "SELECT ofi_num FROM d_ofi_type WHERE ofi_num = '{$db->escape($db_Oficio)}'";
  $result2 = $db->query($sql2);

  // if($result == $result2){
  //   return TRUE;
  // }else{
  //   return FALSE;}
  return $result;
}

//Chekar si el oficio hace match
function lookUp_oficio_Δ($id){
  global $db;
  return find_by_sql("SELECT ofi_num FROM d_ofi_type WHERE id='$id'");
  // $sql = "SELECT * FROM d_ofi_type WHERE id='$id'";
  // $result = $db->query($sql);
  // return ($result);
}

/*--------------Funcion Generica Llamar Datos Activos Descendente-----------*/
function find_d_type_concept($data_1) {
  global $db;
  return find_by_sql("SELECT * FROM d_type_concept WHERE file_type_doc='{$db->escape($data_1)}' AND active='1' ORDER BY con_name ASC");
}

/*--------------Funcion Generica Llamar Datos Activos Descendente-----------*/
function find_d_type_ofi() {
  global $db;
  return find_by_sql("SELECT * FROM d_ofi_type WHERE ofi_status='1'");
}

/* ---------------Contador Bloqueo Boton--------------------*/
function count_block_rev_sub_data_1_Δ($table,$id,$dept,$user){
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT file_type_rep,doc_sol FROM {$db->escape($table)}
  WHERE id_sub ='{$db->escape($id)}' AND file_dept_assign='{$db->escape($dept)}' AND us_add='{$db->escape($user)}' AND active='1'  ORDER BY file_type_rep DESC,last_mov DESC");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

function count_block_rev_sub_data_Δ($table,$id,$dept,$user){
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT file_type_rep FROM {$db->escape($table)}
  WHERE id_sub ='{$db->escape($id)}' AND file_dept_assign='{$db->escape($dept)}' AND us_add='{$db->escape($user)}' AND active='1'  ORDER BY file_type_rep DESC,last_mov DESC");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

/*---------------Funcion Llamar Datos Activos Lugares---------*/
function find_connect_active($table,$id) {
  global $db;
  if(tableExists($table))
  {return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE id='{$db->escape($id)}'");}
}

function find_data_incert($table,$id){//If active use case
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("SELECT * FROM `{$db->escape($table)}`
  WHERE id ='{$db->escape($id)}' AND active='1'");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

function find_user_Δ($id) {
  global $db;
  if(isset($id))
  {return find_by_sql("SELECT concat_ws(' ', user_per, name, ap_pat, ap_mat) AS 'usadd' FROM users WHERE id='{$db->escape($id)}' AND active='1'");}
}

function find_t_doc_Δ($id) {
  global $db;
  if(isset($id))
  {return find_by_sql("SELECT name_tipo,label_type FROM d_type_doc WHERE id='{$db->escape($id)}'");}
}

function find_concept_Δ($id){
  global $db;
  if(isset($id))
  {return find_by_sql("SELECT con_name,color_type,con_name_plural FROM d_type_concept WHERE id='{$db->escape($id)}'");}
}

function find_position_Δ($id) {
  global $db;
  if(isset($id))
  {return find_by_sql("SELECT us_enc FROM user_carg WHERE id='{$db->escape($id)}' AND active='1'");}
}

/*------------Funcion ofcios---------------*/
function find_ofi_info_Δ($name){
  global $db;
  if(isset($name))
  {return find_by_sql("SELECT ofi_num FROM d_ofi_type WHERE ofi_name='{$db->escape($name)}'");}
}


/*------------Funcion Hoja 1 Equipo---------------*/
function docs_table_view_i($table,$id){
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT x.id,x.name_mod,x.file_des,x.file_name_i,x.file_type_i,x.file_dir_i
  FROM {$db->escape($table)} x
  WHERE (x.id='{$db->escape($id)}' AND x.active='1') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

function docs_table_view($table,$id){
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT x.id,x.name_mod,x.file_des,x.file_name_a,x.file_type_a,x.file_dir_a,x.file_type_b,x.file_dir_b,x.file_name_b
  FROM {$db->escape($table)} x
  WHERE (x.id='{$db->escape($id)}' AND x.active='1') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

function docs_sub_table_view($table,$id){
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT x.id,x.file_name,x.file_type,x.file_dir,x.id_sub
  FROM {$db->escape($table)} x
  WHERE (x.id='{$db->escape($id)}' AND x.active='1') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

function invalidate_doc_view($table,$id){
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT *
  FROM {$db->escape($table)} x
  WHERE (x.id='{$db->escape($id)}' AND x.active='1') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

/* Function for Finding all Model name JOIN with categorie  and media database table */
function join_docs_table_recent_Δ(){
  global $db;
  $sql    =" SELECT x.id,x.name_mod,x.file_des,x.file_name_a,x.file_type_a,x.file_dir_a FROM D_cont_doc x";
  $sql  .=" WHERE file_type_doc='1' AND active='1'";
  $sql  .=" ORDER BY x.last_mov DESC LIMIT 10;";
  return find_by_sql($sql);
}

/*----------------------------------------*/
function table_all_Δ($data1,$data2,$data3,$data4){
  global $db;
  $sql   =" SELECT * FROM {$db->escape($data1)}";
  $sql  .=" WHERE (doc_sol IN ({$db->escape($data2)}) AND file_type_doc='{$db->escape($data3)}' AND active='1')";
  $sql  .=" ORDER BY first_mov DESC LIMIT {$db->escape($data4)};";
  return find_by_sql($sql);
}

/*----------------------------------------*/
function table_all_sub_Δ($data1,$data2,$data3,$data4){
  global $db;
  $sql   =" SELECT * FROM {$db->escape($data1)}";
  $sql  .=" WHERE (doc_sol IN ({$db->escape($data2)}) AND file_type_doc='{$db->escape($data3)}' AND active='1')";
  $sql  .=" ORDER BY first_mov ASC LIMIT {$db->escape($data4)};";
  return find_by_sql($sql);
}


function table_sub_p1_Δ($data1){
  global $db;
  $sql   =" SELECT DISTINCT a.id_sub FROM d_sub_cont_doc a";
  $sql  .=" LEFT JOIN d_cont_doc d ON d.id = a.id_sub";
  $sql  .=" WHERE a.doc_sol IN ('1','2','4') AND d.doc_sol IN ('2','6')  AND a.us_add='$data1' AND a.active ='1' ORDER BY `id_sub` ASC;";
  return find_by_sql($sql);
}


function table_sub_p2_Δ($data1,$id_sub){
  global $db;
  $sql   =" SELECT a.id,a.id_sub,a.file_type_rep,a.doc_sol AS 'state_sub'FROM d_sub_cont_doc a";

  $sql  .=" WHERE a.doc_sol IN ('1','2','4') AND id_sub = '$id_sub' AND a.us_add='$data1' AND a.active ='1' 
  AND a.file_type_rep=(select MAX(a.file_type_rep) from d_sub_cont_doc  where a.doc_sol IN ('1','2','4') AND id_sub = '$id_sub' AND a.us_add='$data1' AND a.active ='1')";
  $sql  .=" GROUP BY a.file_type_rep DESC LIMIT 1;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Function for Find data from table by id
/*--------------------------------------------------------------*/
function find_sub_id($id)
{
  global $db;
  $id = (int)$id;
    if(tableExists($table)){
          $sql = $db->query("SELECT a.id,a.id_sub,a.file_type_rep,d.id,d.data_id_int,d.data_type,d.concept,d.name_mod,d.first_mov,a.doc_sol AS 'state_sub',d.doc_sol AS 'state_dir'
                            FROM d_sub_cont_doc a 
                            LEFT JOIN d_cont_doc d ON d.id = a.id_sub
                            WHERE a.id='{$db->escape($id)}' GROUP BY a.file_type_rep DESC LIMIT 1");
          if($result = $db->fetch_assoc($sql))
            return $result;
          else
            return null;
     }
}
/*--------------------------------------------------------------*/
/*  Funciones para numeros de oficio
/*--------------------------------------------------------------*/
function Δ_get_active_ofi(){
  global $db;
  $sql   ="SELECT * FROM d_ofi_type WHERE ofi_status = 1;";
  return find_by_sql($sql);
}

function Δ_getby_id($id){
  global $db;
  $sql   ="SELECT * FROM d_ofi_type WHERE id = {$id};";
  return find_by_sql($sql);
}

/*----------------------------------------*/
function join_sub_Δ_table_o($us_dept){
  global $db;
  $sql  =" SELECT a.id,a.name_mod,a.file_des,a.first_mov,a.file_type_a,a.us_add";
  $sql  .=" FROM D_cont_doc a";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.doc_sol";
  $sql  .=" WHERE (a.doc_sol IN ('1','6') AND a.file_type_doc='1' AND a.active='1')";
  $sql  .=" ORDER BY a.last_mov DESC LIMIT 10;";
  return find_by_sql($sql);
}

/*----------------------------------------*/
function consult_distinct_d_sub_cont_doc($area,$userid){
  global $db;
  $sql  =" SELECT DISTINCT(a.id_sub)";
  $sql  .=" FROM d_sub_cont_doc a";
  $sql  .=" WHERE (a.file_dept_assign = '{$db->escape($area)}' AND us_add = '{$db->escape($userid)}' AND a.active='1')";
  $sql  .=" ORDER BY file_type_rep DESC,a.last_mov DESC LIMIT 10;";
  return find_by_sql($sql);
}

/*------- encontrar tabla generica sin usar foreach----------*/
function consult_distinct_d_sub_cont_docx($area,$userid){
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("SELECT DISTINCT(a.id_sub) FROM d_sub_cont_doc a
    WHERE (a.file_dept_assign = '{$db->escape($area)}' AND us_add = '{$db->escape($userid)}' AND a.active='1')");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

/*---------------------------------------------*/
function join_sub_Δ_table_p($area,$userid){
  global $db;
  $sql  =" SELECT a.id_sub,a.id,a.first_mov,a.file_type,a.us_add,d.area_name,a.doc_sol,a.file_type_rep";
  $sql  .=" FROM d_sub_cont_doc a";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.doc_sol";
  $sql  .=" LEFT JOIN user_area d ON d.id = a.dept_reply";
  $sql  .=" WHERE (a.doc_sol IN ('2','4') AND a.file_dept_assign = '{$db->escape($area)}' AND us_add = '{$db->escape($userid)}' AND a.active='1')";
  $sql  .=" ORDER BY file_type_rep DESC,a.last_mov DESC LIMIT 10;";
  return find_by_sql($sql);
}

function join_sub_Δ_table_c_s($type){
  global $db;
  $sql  =" SELECT a.id,a.concept,a.data_id_int,a.name_mod,a.data_type,a.first_mov,a.doc_sol,a.last_mov";
  $sql  .=" FROM D_cont_doc a";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.doc_sol";
  $sql  .=" WHERE (a.doc_sol IN ('4','5') AND a.file_type_doc='{$db->escape($type)}' AND a.active='1')";
  $sql  .=" ORDER BY a.first_mov DESC LIMIT 10;";
  return find_by_sql($sql);
}

/*------------Funcion Hoja 1 Equipo------------*/
function join_Δ_table_o_edit($table,$id,$type){
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT a.id,no_ofi,a.name_mod,a.file_des,a.first_mov,a.file_type_doc,a.file_type_a,a.file_dir_a,a.file_name_a,a.us_add,a.file_dept_assign,a.file_des_assign,a.data_per,a.data_name,a.data_appat,a.data_apmat,d.con_name,a.doc_sol,a.data_type,a.data_service_n,a.no_ofi_dep,a.data_position,h.dep_name,concat_ws(' ', data_per_sub, a.data_name_sub, a.data_appat_sub, a.data_apmat_sub) AS 'part_sub',a.concept,a.mounth_doc,a.year_doc,a.data_id_int,a.cad_01,a.cad_02,o.ofi_num,a.data_year
  FROM {$db->escape($table)} a
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN status_sol s ON s.id = a.doc_sol
  LEFT JOIN d_type_concept d ON d.id = a.concept
  LEFT JOIN d_dependencies h ON h.id = a.data_depen
  LEFT JOIN d_ofi_type o ON o.id = a.no_ofi
  WHERE (a.id='{$db->escape($id)}' AND a.doc_sol IN ('1','2','4','6') AND a.file_type_doc='{$db->escape($type)}' AND a.active='1') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

/* ----------Δ-rev_sub_data (Nota: Codigo Visible para Incertar)-----------*/
function data_Δ_incert($id){
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("SELECT * FROM d_cont_doc
  WHERE id ='{$db->escape($id)}' AND file_type_doc='1' AND active='1'
  ORDER BY id ASC LIMIT 0,1;");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

/*------------------Funcion Hoja 1 Equipo-----------------*/
function join_Δ_table_o_view($id,$type){
  global $db;
  $sql = $db->query(
  "SELECT a.id,concat_ws(' ', a.data_name, a.data_appat, a.data_apmat) AS 'part',concat_ws(' ', data_per_sub, a.data_name_sub, a.data_appat_sub, a.data_apmat_sub) AS 'part_sub',a.data_per_sub,a.file_type_doc,a.name_mod,a.file_des,a.first_mov,a.file_type_a,a.us_add,a.file_des_assign,d.area_name,a.file_dir_a,a.file_name_a,a.file_dir_b,a.file_name_b,a.file_dept_assign,a.doc_sol,a.file_des_rep,a.data_type,a.no_ofi,a.concept,a.data_per,a.data_position,a.file_dir_i,a.file_name_i,a.no_ofi_dep,h.dep_name,a.data_service_n,a.mounth_doc,a.year_doc,a.active,a.data_id_int,a.cad_01,a.cad_02,a.data_year
  FROM D_cont_doc a
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN status_sol s ON s.id = a.doc_sol
  LEFT JOIN user_area d ON d.id = a.file_dept_assign
  LEFT JOIN d_dependencies h ON h.id = a.data_depen
  WHERE (a.id='{$db->escape($id)}' AND a.doc_sol IN ('1','2','4','6') AND a.file_type_doc='{$db->escape($type)}' AND a.active='1') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}

/* -----------------respuestas Subsidios----------------------*/
function join_Δ_table_reply_1($id,$type){
  global $db;
  $sql  =" SELECT a.id,concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS 'usadd',a.file_des_rep,a.first_mov,a.us_add,d.area_name,s.label_type,s.name_tipo,a.dept_sub_sol,a.dept_des_reply,a.dept_reply,a.file_name_int,a.file_type_rep,a.visible";
  $sql  .=" FROM d_sub_cont_doc a";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.doc_sol";
  $sql  .=" LEFT JOIN user_area d ON d.id = a.file_dept_assign";
  $sql  .=" WHERE a.id_sub='{$id}' AND a.file_type_doc='{$db->escape($type)}' AND a.active='1' AND a.visible='1'";
  $sql  .=" ORDER BY a.last_mov DESC LIMIT 20;";
  return find_by_sql($sql);
}

/* -----------------respuestas Subsidios----------------------*/
function join_Δ_table_reply_sub_1($id,$type){
  global $db;
  $sql  =" SELECT a.id,concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS 'usadd',a.file_des_rep,a.first_mov,a.us_add,d.area_name,s.label_type,s.name_tipo,dept_sub_sol,dept_des_reply,dept_reply,file_name_int,file_type_rep,file_dept_assign,visible";
  $sql  .=" FROM d_sub_cont_doc a";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.doc_sol";
  $sql  .=" LEFT JOIN user_area d ON d.id = a.file_dept_assign";
  $sql  .=" WHERE a.id_sub='{$id}' AND a.file_type_doc='{$db->escape($type)}' AND a.active='1' AND a.visible='1'";
  $sql  .=" ORDER BY a.last_mov DESC LIMIT 20;";
  return find_by_sql($sql);
}

/* -----------------respuestas Subsidios 28/08/2025----------------------*/
function latest_sub_pdf(){
  global $db;
  $sql  =" SELECT id FROM d_sub_cont_pdf";
  $sql  .=" ORDER BY id DESC";
  $sql  .=" LIMIT 1;";
  return find_by_sql($sql);
}

/* -----------------respuestas Subsidios 28/08/2025----------------------*/
function Δ_latest_pdf(){
  global $db;
  $sql  =" SELECT id FROM d_cont_pdf";
  $sql  .=" ORDER BY id DESC";
  $sql  .=" LIMIT 1;";
  return find_by_sql($sql);
}

function sub_pdf_id_ø($id){
  global $db;
  $sql  =" SELECT pdf_id FROM d_cont_doc";
  $sql  .=" WHERE id = {$id}";
  $sql  .=" LIMIT 1;";
  return find_by_sql($sql);
}

function Δ_latest_doc(){
  global $db;
  $sql  =" SELECT id FROM d_cont_doc";
  $sql  .=" ORDER BY id DESC";
  $sql  .=" LIMIT 1;";
  return find_by_sql($sql);
}

/* -----------------respuestas Subsidios----------------------*/
function Δ_table_sql($id){
  global $db;
  $sql  ="SELECT * FROM d_sub_cont_pdf";
  $sql  .="  WHERE id = {$id}";
  return find_by_sql($sql);
}

/* -----------------respuestas Subsidios----------------------*/
function Δ_table_sql_pdf($id){
  global $db;
  $sql  ="  SELECT * FROM d_cont_pdf";
  $sql  .="  WHERE ID = {$id}";
  return find_by_sql($sql);
}


function Δ_ofi_num($id){
  global $db;
  $sql  ="SELECT * FROM d_ofi_type";
  $sql  .=" WHERE id = $id";
  return find_by_sql($sql);
}

function join_Δ_table_reply_sub_ofi($id,$type){
  global $db;
  $sql  =" SELECT a.id,concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS 'usadd',a.file_des_rep,a.first_mov,a.us_add,d.area_name,s.label_type,s.name_tipo,dept_sub_sol,dept_des_reply,dept_reply,file_name_int,file_type_rep,file_dept_assign,visible,pdf_id";
  $sql  .=" FROM d_sub_cont_doc a";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.doc_sol";
  $sql  .=" LEFT JOIN user_area d ON d.id = a.file_dept_assign";
  $sql  .=" WHERE a.id_sub='{$id}' AND a.file_type_doc='{$type}' AND a.active='1'";
  $sql  .=" ORDER BY a.last_mov DESC LIMIT 20;";
  return find_by_sql($sql);
}

/* ------ respuestas-------*/
function join_Δ_sum_views($id){
  global $db;
  $sql  =" SELECT SUM(count_log) AS 'views'";
  $sql  .=" FROM d_log_view ";
  $sql  .=" WHERE id_sub='{$id}' AND active='1'";
  return find_by_sql($sql);
}

function join_Δ_sum_reply($id){
  global $db;
  $sql  =" SELECT COUNT(id_sub) AS 'reply'";
  $sql  .=" FROM d_sub_cont_doc ";
  $sql  .=" WHERE id_sub='{$id}' AND doc_sol IN ('1','2') AND file_type_doc='1' AND visible='1' AND active='1'";
  return find_by_sql($sql);
}

function join_Δ_sum_docs_nv($id){
  global $db;
  $sql  =" SELECT COUNT(id_sub) AS 'docs'";
  $sql  .=" FROM d_sub_cont_doc ";
  $sql  .=" WHERE id_sub='{$id}' AND file_type_rep IN ('1','2') AND file_type_doc='1'  AND doc_sol IN ('1','2') AND visible='0' AND active='1'";
  return find_by_sql($sql);
}

function join_Δ_sum_docs($id){
  global $db;
  $sql  =" SELECT COUNT(id_sub) AS 'docs'";
  $sql  .=" FROM d_sub_cont_doc ";
  $sql  .=" WHERE id_sub='{$id}' AND file_type_rep IN ('4') AND file_type_doc='1'  AND doc_sol='4' AND visible='1' AND active='1'";
  return find_by_sql($sql);
}

/* ------ respuestas-------*/
function join_Δ_table_reply_2($id){ //oficios
  global $db;
  $sql  =" SELECT a.id,a.first_mov,a.us_add,d.area_name,s.label_type,s.name_tipo,dept_sub_sol,dept_des_reply,dept_reply,file_des_rep";
  $sql  .=" FROM d_sub_cont_doc a";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.doc_sol";
  $sql  .=" LEFT JOIN user_area d ON d.id = a.file_dept_assign";
  $sql  .=" WHERE a.id_sub='{$id}' AND a.active='1'";
  $sql  .=" ORDER BY a.first_mov DESC LIMIT 10;";
  return find_by_sql($sql);
} 

/* ------------Log Vistas------------*/
function join_Δ_table_log_contr($id){ //Log Vista
  global $db;
  $sql  =" SELECT l.last_mov";
  $sql  .=" FROM d_log_view l";
  $sql  .=" WHERE l.id_sub='{$id}' AND l.active='1'";
  $sql  .=" ORDER BY l.first_mov DESC LIMIT 1;";
  return find_by_sql($sql);
}

function join_Δ_table_log_View($id){ //Log Vista
  global $db;
  $sql  =" SELECT l.id,concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS 'uslog',d.area_name,l.count_log,l.first_mov,l.last_mov";
  $sql  .=" FROM d_log_view l";
  $sql  .=" LEFT JOIN users u ON u.id = l.us_log";
  $sql  .=" LEFT JOIN user_area d ON d.id = l.dept_log";
  $sql  .=" WHERE l.id_sub='{$id}' AND l.active='1'";
  $sql  .=" ORDER BY l.first_mov DESC;";
  return find_by_sql($sql);
}

/* ----------Historial de Editado--------------*/
function insert_data_Δ($data_01,$data_02,$data_03,$data_4,$useradd,$date){
  global $db;
  $sql ="INSERT INTO d_sub_cont_doc (";
  $sql .="dept_reply,dept_des_reply,id_sub,dept_sub_sol,dept_us_attend,first_mov,dept_fech_attend,doc_sol,active";
  $sql .=") VALUES (";
  $sql .="'{$data_01}','{$data_02}','{$data_03}','{$data_4}','{$useradd}','{$date}','{$date}','{$data_4}','1'";
  $sql .=")";  
  return find_by_sql($sql);
}

function update_process($id,$us_attend){
  global $db;
  $date = make_date();
  $sql = "UPDATE D_cont_doc SET";
  $sql .="  doc_sol = '2',us_attend = '{$us_attend}',attend_mov ='{$date}',last_mov = '{$date}',active = '1'";
  $sql .="  WHERE id ='{$db->escape($id)}' AND file_type_doc='1' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function update_process_on($id,$us_attend){
  global $db;
  $date = make_date();
  $sql = "UPDATE D_cont_doc SET";
  $sql .="  doc_sol = '2',us_attend = '{$us_attend}',attend_mov ='{$date}',last_mov = '{$date}',active = '1'";
  $sql .="  WHERE id ='{$db->escape($id)}' AND file_type_doc='2' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function update_docs_Δ_a_1($id,$data_id_int,$date_turn,$data_1,$data_2,$data_3,$data_4,$data_5,$data_6,$data_7,$data_8,$data_9,$us_edit,$date,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22){
  global $db;
  $sql = "UPDATE D_cont_doc SET";
  $sql .=" data_id_int ='{$data_id_int}',data_turn ='{$date_turn}',name_mod='{$data_1}',file_des='{$data_2}',no_ofi= '{$data_3}',concept='{$data_4}',data_per='{$data_5}',data_name='{$data_6}',data_appat='{$data_7}',data_apmat='{$data_8}',data_position='{$data_9}',active_f='{$data_10}',data_submitted='{$data_11}',no_ofi_dep='{$data_12}',mounth_doc='{$data_13}',year_doc='{$data_14}',data_submitted_sub='{$data_15}',data_per_sub='{$data_16}',data_name_sub='{$data_17}',data_appat_sub='{$data_18}',data_apmat_sub='{$data_19}',data_service_n='{$data_20}',data_depen='{$data_21}',data_check_1='{$data_22}',doc_sol = '6',us_mov = '{$us_edit}',date_mod ='{$date}',last_mov = '{$date}',active = '1'";
  $sql .=" WHERE id ='{$db->escape($id)}' AND file_type_doc='1' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function get_pdf_id($id){
  global $db;
  $sql   ="SELECT * FROM d_cont_doc WHERE id = {$id};";
  return find_by_sql($sql);
}

function update_docs_Δ_a_2($id,$data_1,$data_9,$us_edit,$date,$data_10,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_4){
  global $db;
  $sql = "UPDATE D_cont_doc SET";
  $sql .=" data_type='{$data_1}',concept='{$data_4}',data_position='{$data_9}',active_f='{$data_10}',no_ofi_dep='{$data_12}',mounth_doc='{$data_13}',year_doc='{$data_14}',data_submitted_sub='{$data_15}',data_per_sub='{$data_16}',data_name_sub='{$data_17}',data_appat_sub='{$data_18}',data_apmat_sub='{$data_19}',data_service_n='{$data_20}',doc_sol = '6',us_mov = '{$us_edit}',date_mod ='{$date}',last_mov = '{$date}',active = '1'";
  $sql .="  WHERE id ='{$db->escape($id)}' AND file_type_doc='1' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function update_docs_Δ_of_1($id,$data_id_int,$date_turn,$data_1,$data_2,$data_3,$data_4,$data_5,$data_6,$data_7,$data_8,$data_9,$us_edit,$date,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22,$data_24,$data_25){
  global $db;
  $sql = "UPDATE D_cont_doc SET";
  $sql .=" data_id_int ='{$data_id_int}',data_turn ='{$date_turn}',name_mod='{$data_1}',file_des='{$data_2}',no_ofi= '{$data_3}',concept='{$data_4}',data_per='{$data_5}',data_name='{$data_6}',data_appat='{$data_7}',data_apmat='{$data_8}',data_position='{$data_9}',active_f='{$data_10}',data_submitted='{$data_11}',no_ofi_dep='{$data_12}',mounth_doc='{$data_13}',year_doc='{$data_14}',data_submitted_sub='{$data_15}',data_per_sub='{$data_16}',data_name_sub='{$data_17}',data_appat_sub='{$data_18}',data_apmat_sub='{$data_19}',data_service_n='{$data_20}',data_depen='{$data_21}',data_check_1='{$data_22}',doc_sol = '6',us_mov = '{$us_edit}',date_mod ='{$date}',last_mov = '{$date}',active = '1',cad_01 ='{$data_24}',cad_02 = '{$data_25}'";
  $sql .=" WHERE id ='{$db->escape($id)}' AND file_type_doc='2' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function update_docs_Δ_of_2($id,$data_1,$data_9,$us_edit,$date,$data_10,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_4){
  global $db;
  $sql = "UPDATE D_cont_doc SET";
  $sql .=" data_type='{$data_1}',concept='{$data_4}',data_position='{$data_9}',active_f='{$data_10}',no_ofi_dep='{$data_12}',mounth_doc='{$data_13}',year_doc='{$data_14}',data_submitted_sub='{$data_15}',data_per_sub='{$data_16}',data_name_sub='{$data_17}',data_appat_sub='{$data_18}',data_apmat_sub='{$data_19}',data_service_n='{$data_20}',doc_sol = '6',us_mov = '{$us_edit}',date_mod ='{$date}',last_mov = '{$date}',active = '1'";
  $sql .="  WHERE id ='{$db->escape($id)}' AND file_type_doc='2' AND active = '1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

/* -----------------Log Vista--------------------*/
function join_Δ_log_table($id,$user,$depto){ //oficios
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("SELECT COUNT(*),count_log FROM d_log_view
  WHERE id_sub='{$id}' AND us_log='{$user}' AND dept_log='{$depto}' AND active='1'
  ORDER BY id_sub ASC LIMIT 0,1;");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

function insert_log_Δ($id,$user,$area,$active,$date_log){
  global $db;
  $sql ="INSERT INTO d_log_view (";
  $sql .="id_sub,us_log,dept_log,active,count_log,first_mov,last_mov";
  $sql .=") VALUES (";
  $sql .="'{$id}','{$user}','{$area}','{$active}','1','{$date_log}','{$date_log}'";
  $sql .=")";  
  return find_by_sql($sql);
}

function update_log_Δ($id,$user,$area,$count,$active,$date_log){
  global $db;
  $sql = "UPDATE d_log_view SET";
  $sql .=" count_log = '{$count}',last_mov='{$date_log}',active='{$active}'";
  $sql .="  WHERE id_sub ='{$db->escape($id)}' AND dept_log='{$area}' AND us_log='{$user}' AND active='1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

function update_log_Δ_b($id,$user,$area,$count,$active,$date_log,$doc_2){
  global $db;
  $sql = "UPDATE d_log_view SET";
  $sql .=" count_log = '{$count}',last_mov='{$date_log}',active='{$active}'";
  $sql .="  WHERE id_sub ='{$db->escape($id)}' AND dept_log='{$area}' AND us_log='{$user}' AND doc_2_log='{$doc_2}' AND active='1'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

/* -------------------Function Buesqueda-1-------------------*/
function find_data_Δ($sol_name){
  global $db;
  $data = remove_junk($db->escape($sol_name));
  $sql = "SELECT * FROM d_sub_cont_doc a";
  $sql .= " WHERE a.file_name_int like '%$data%' LIMIT 5";
  $result = find_by_sql($sql);
  return $result;
}

/* ------------------Function Busqueda-2-------------------*/
function find_all_data_Δ($data_2){
  global $db;
  $sql  = "SELECT a.id,a.file_name_int,d.area_name,a.first_mov,a.last_mov,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd'";
  $sql .= " FROM d_sub_cont_doc a";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN user_area d ON d.id = a.file_dept_assign";
  $sql .= " WHERE a.file_name_int ='{$data_2}'";
  $sql .=" LIMIT 10";
  return find_by_sql($sql);
}

function auto_turn_Δ($file_type){
  global $db;
  $fecha  = date('Y');
  $sql    = " SELECT MAX(data_turn) AS 'data_turn' FROM d_cont_doc";
  $sql   .= " WHERE first_mov BETWEEN '{$fecha}-01-01 00:00:00' AND '{$fecha}-12-31 23:59:59' AND file_type_doc='{$file_type}' AND check_disable='0'";
  $result = $db->query($sql);
  return($db->fetch_assoc($result));
}

/* --------Function para encontrar Solicitudes por Nombre fns.php--------*/
function find_doc_by_control($sol_name){
  global $db;
  $ser_pro = remove_junk($db->escape($sol_name));
  $sql = "SELECT * ";
  $sql .= " FROM d_cont_doc a";
  $sql .= " WHERE a.data_id_int like '%$ser_pro%' AND active='1' LIMIT 5";
  $result = find_by_sql($sql);
  return $result;
}

function find_all_doc_info_by_control($code){
  global $db;
  $sql  = "SELECT * FROM D_cont_doc a WHERE a.data_id_int ='{$code}' AND active='1' LIMIT 10";
  return find_by_sql($sql);
}



function insert_invalidate($data_01,$data_02,$date,$useradd,$area,$type_doc)
{
  global $db;
    $sql = "INSERT INTO d_sub_cont_doc (";
    $sql .= "id_sub,file_des_rep,doc_sol,us_add,first_mov,last_mov,file_dept_assign,file_type_doc,active,file_type_rep,visible";
    $sql .= " ) VALUES (";
    $sql .= "'{$data_01}','{$data_02}','2','{$useradd}','{$date}','{$date}','{$area}','{$type_doc}','1','0','1'";
    $sql .= " )";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}

  function Δ_find_by_id($table,$id)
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

  function get_sub_nums($id){
  global $db;
  $sql   =" SELECT ofi_num FROM d_ofi_type WHERE id = $id;";
  return find_by_sql($sql);
}
?>