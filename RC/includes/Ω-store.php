<?php
  require_once('includes/load.php');

  /*----------------------------------------*/
  function table_all_Ω($data1,$data2,$data3,$data4){
    global $db;
    $sql   =" SELECT * FROM {$db->escape($data1)}";
    $sql  .=" WHERE (doc_sol IN ({$db->escape($data2)}) AND file_type_doc='{$db->escape($data3)}' AND active='1')";
    $sql  .=" ORDER BY first_mov DESC LIMIT {$db->escape($data4)};";
    return find_by_sql($sql);
  }

  /*----------------------------------------*/
  function auto_turn_Ω($file_type){
    global $db;
    $fecha  = date('Y');
    $sql    = " SELECT MAX(data_turn) AS 'data_turn' FROM o_mod_sto";
    $sql   .= " WHERE first_mov BETWEEN '{$fecha}-01-01 00:00:00' AND '{$fecha}-12-31 23:59:59' AND file_type_doc='{$file_type}' AND check_disable='0'";
    $result = $db->query($sql);
    return($db->fetch_assoc($result));
  }

  /*----------------------------------------*/
  function join_docs_table_recent_Ω(){
    global $db;
    $sql    =" SELECT x.id,x.name_mod,x.file_des,x.file_name_a,x.file_type_a,x.file_dir_a FROM o_mod_sto x";
    $sql  .=" WHERE file_type_doc='1' AND active='1'";
    $sql  .=" ORDER BY x.last_mov DESC LIMIT 10;";
    return find_by_sql($sql);
  }

  /* ----------Δ-rev_sub_data (Nota: Codigo Visible para Incertar)-----------*/
  function data_Ω_incert($id){
    global $db;
    $id = (int)$id;
    if(tableExists($table)){
    $sql = $db->query("SELECT * FROM o_mod_sto
    WHERE id ='{$db->escape($id)}' AND file_type_doc='1' AND active='1'
    ORDER BY id ASC LIMIT 0,1;");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
    }
  }

  /*------------------Funcion Hoja 1 Equipo-----------------*/
  function join_Ω_table_o_view($id,$type){
    global $db;
    $sql = $db->query(
    "SELECT a.id,concat_ws(' ', a.data_name, a.data_appat, a.data_apmat) AS 'part',concat_ws(' ', data_per_sub, a.data_name_sub, a.data_appat_sub, a.data_apmat_sub) AS 'part_sub',a.data_per_sub,a.file_type_doc,a.name_mod,a.file_des,a.first_mov,a.file_type_a,a.us_add,a.file_des_assign,d.area_name,a.file_dir_a,a.file_name_a,a.file_type_a,a.file_dir_b,a.file_name_b,a.file_type_b,a.file_dept_assign,a.doc_sol,a.file_des_rep,a.data_type,a.no_ofi,a.concept,a.data_per,a.data_position,a.file_dir_i,a.file_name_i,a.no_ofi_dep,h.dep_name,a.data_service_n,a.mounth_doc,a.year_doc,a.active,a.data_id_int,a.cad_01,a.cad_02
    FROM o_mod_sto a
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
  function join_Ω_table_reply_1($id,$type){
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

  /* ------ respuestas-------*/
  function join_Ω_table_reply_2($id){ //oficios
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

  function join_Ω_table_log_View($id){ //Log Vista
    global $db;
    $sql  =" SELECT l.id,concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS 'uslog',d.area_name,l.count_log,l.first_mov,l.last_mov";
    $sql  .=" FROM d_log_view l";
    $sql  .=" LEFT JOIN users u ON u.id = l.us_log";
    $sql  .=" LEFT JOIN user_area d ON d.id = l.dept_log";
    $sql  .=" WHERE l.id_sub='{$id}' AND l.active='1'";
    $sql  .=" ORDER BY l.first_mov DESC;";
    return find_by_sql($sql);
  }

  function find_user_Ω($id) {
    global $db;
    if(isset($id))
    {return find_by_sql("SELECT concat_ws(' ', user_per, name, ap_pat, ap_mat) AS 'usadd' FROM users WHERE id='{$db->escape($id)}' AND active='1'");}
  }

  function find_t_doc_Ω($id) {
    global $db;
    if(isset($id))
    {return find_by_sql("SELECT name_tipo,label_type FROM d_type_doc WHERE id='{$db->escape($id)}'");}
  }
  
  function find_concept_Ω($id){
    global $db;
    if(isset($id))
    {return find_by_sql("SELECT con_name,color_type,con_name_plural FROM d_type_concept WHERE id='{$db->escape($id)}'");}
  }
  
  function find_position_Ω($id) {
    global $db;
    if(isset($id))
    {return find_by_sql("SELECT us_enc FROM user_carg WHERE id='{$db->escape($id)}' AND active='1'");}
  }
?>