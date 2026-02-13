<?php
  require_once('includes/load.php');

function log_dep_Ξ($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
  global $db;
  $sql  = "INSERT INTO xi_type_log (";
  $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
  $sql .=") VALUES (";
  $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

function log_time_Ξ($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
    global $db;
    $sql  = "INSERT INTO xi_time_log (";
    $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
    $sql .=") VALUES (";
    $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
    $sql .=")"; 
    return find_by_sql($sql);
  }

  function log_objet_Ξ($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
    global $db;
    $sql  = "INSERT INTO xi_objet_log (";
    $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
    $sql .=") VALUES (";
    $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
    $sql .=")"; 
    return find_by_sql($sql);
  }

  function log_model_Ξ($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
    global $db;
    $sql  = "INSERT INTO xi_model_log (";
    $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
    $sql .=") VALUES (";
    $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
    $sql .=")"; 
    return find_by_sql($sql);
  }

  function log_mark_Ξ($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
    global $db;
    $sql  = "INSERT INTO xi_mark_log (";
    $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
    $sql .=") VALUES (";
    $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
    $sql .=")"; 
    return find_by_sql($sql);
  }

  function log_type_Ξ($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
    global $db;
    $sql  = "INSERT INTO xi_type_log (";
    $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
    $sql .=") VALUES (";
    $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
    $sql .=")"; 
    return find_by_sql($sql);
  }
  function log_situation_Ξ($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
    global $db;
    $sql  = "INSERT INTO xi_situation_log (";
    $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
    $sql .=") VALUES (";
    $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
    $sql .=")"; 
    return find_by_sql($sql);
  }
  function log_register_m_Ξ($data_00,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08){
    global $db;
    $sql  = "INSERT INTO xi_record_m_log (";
    $sql .=" sub_id,tip_log,detail_log,us_add,us_are,first_mov,last_mov,active,record";
    $sql .=") VALUES (";
    $sql .="'{$data_00}','{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_08}'";
    $sql .=")"; 
    return find_by_sql($sql);
  }

  function find_all_mark_Ξ(){
    global $db;
    if(tableExists($table))
    {return find_by_sql("SELECT * FROM xi_mark  WHERE active='1' ORDER BY detail ASC");}
  }
  function find_all_model_Ξ(){
    global $db;
    if(tableExists($table))
    {return find_by_sql("SELECT * FROM xi_model  WHERE active='1' ORDER BY detail ASC");}
  }
  function find_all_objet_Ξ(){
    global $db;
    if(tableExists($table))
    {return find_by_sql("SELECT * FROM xi_objet WHERE active='1' ORDER BY detail ASC");}
  }

  function find_all_type_Ξ(){
    global $db;
    if(tableExists($table))
    {return find_by_sql("SELECT * FROM xi_type WHERE active='1' ORDER BY detail ASC");}
  }
  function find_all_time_Ξ(){
    global $db;
    if(tableExists($table))
    {return find_by_sql("SELECT * FROM xi_time WHERE active='1' ORDER BY detail ASC");}
  }
  function find_all_situation_Ξ(){
    global $db;
    if(tableExists($table))
    {return find_by_sql("SELECT * FROM xi_situation WHERE active='1' ORDER BY detail ASC");}
  }

  function find_mark_Ξ($id){
    global $db;
    $id = (int)$id;
    if(tableExists('xi_mark')){
    $sql = $db->query("SELECT * FROM xi_mark WHERE id='{$db->escape($id)}' LIMIT 1");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
    }
  }
  function find_model_Ξ($id){
    global $db;
    $id = (int)$id;
    if(tableExists('xi_model')){
    $sql = $db->query(
    "SELECT * FROM xi_model WHERE id='{$db->escape($id)}' LIMIT 1");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
    }
  }
  function find_situation_Ξ($id){
    global $db;
    $id = (int)$id;
    if(tableExists('xi_situation')){
    $sql = $db->query(
    "SELECT * FROM xi_situation WHERE id='{$db->escape($id)}' LIMIT 1");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
    }
  }
  function find_time_Ξ($id){
    global $db;
    $id = (int)$id;
    if(tableExists('xi_time')){
    $sql = $db->query(
    "SELECT * FROM xi_time WHERE id='{$db->escape($id)}' LIMIT 1");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
    }
  }
  function find_main_Ξ($id){
    global $db;
    $id = (int)$id;
    if(tableExists('xi_type')){
    $sql = $db->query(
    "SELECT * FROM xi_type WHERE id='{$db->escape($id)}' LIMIT 1");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
    }
  }
  function find_obj_Ξ($id){
    global $db;
    $id = (int)$id;
    if(tableExists('xi_objet')){
    $sql = $db->query(
    "SELECT * FROM xi_objet WHERE id='{$db->escape($id)}' LIMIT 1");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
    }
  }