<?php
  require_once('includes/load.php');
  /*----------------------------------------*/
  function table_all_Σ($data1,$data2,$data4){
    global $db;
    $sql   =" SELECT * FROM {$db->escape($data1)}";
    $sql  .=" WHERE (doc_sol IN ({$db->escape($data2)}) AND active='1')";
    $sql  .=" ORDER BY first_mov DESC LIMIT {$db->escape($data4)};";
    return find_by_sql($sql);
  }

  function table_inhab_Σ($data_1,$data_2){
    global $db;
    $sql   =" SELECT * FROM {$db->escape($data_1)}";
    $sql  .=" WHERE (check_inhab IN (1) AND active='0')";
    $sql  .=" ORDER BY inhab_mov DESC LIMIT {$db->escape($data_2)};";
    return find_by_sql($sql);
  }

  function find_user_Σ($id) {
    global $db;
    if(isset($id))
    {return find_by_sql("SELECT concat_ws(' ', user_per, name, ap_pat, ap_mat) AS 'usadd' FROM users WHERE id='{$db->escape($id)}' AND active='1'");}
  }

  function find_depto_Σ($id) {
    global $db;
    if(isset($id))
    {return find_by_sql("SELECT area_name FROM user_area WHERE id='{$db->escape($id)}' AND active='1'");}
  }

  function find_acto_Σ($id) {
    global $db;
    if(isset($id))
    {return find_by_sql("SELECT * FROM tip_acto WHERE id='{$db->escape($id)}' AND active='1'");}
  }

  function update_docs_Σ_a_1($id_m,$data_03_s,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09,$data_10,$data_11,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22,$data_23,$data_24,$data_32,$data_35,$data_39,$data_40,$name,$dir_01,$date,$check_name){
    global $db;
    $sql = "UPDATE s_binnacle_rc SET";
    $sql .=" tip_acto_s='{$data_03_s}',tip_acto='{$data_03}',nom_reg='{$data_04}',apepat_reg='{$data_05}',apemat_reg='{$data_06}',nom_act='{$data_07}',apepat_act='{$data_08}',apemat_act='{$data_09}',file_num_int='{$data_10}',file_num_jud='{$data_11}',ticket_num='{$data_15}',detail_incorrect='{$data_16}',detail_correct='{$data_17}',tel_cont='{$data_18}',cad_act='{$data_19}',ticket_pay='{$data_20}',ticket_check='{$data_21}',us_mod='{$data_22}',edit_mov='{$data_23}',edit_are='{$data_24}',last_mov='{$data_32}',are_assign='{$data_35}',active='{$data_39}',doc_sol='{$data_40}',check_name='{$check_name}'";
    $sql .="  WHERE id ='{$db->escape($id_m)}' AND active = '1'";
    $result = $db->query($sql);
    return ($result && $db->affected_rows() === 1 ? true : false);
  }

  function update_docs_Σ_a_2($data_1,$data_2,$data_3,$data_4,$data_5,$data_6){
    global $db;
    $sql = "UPDATE s_binnacle_rc SET";
    $sql .=" tip_process='{$data_2}',doc_sol='{$data_3}',us_mod='{$data_4}',edit_mov='{$data_5}',edit_are='{$data_6}',last_mov='{$data_5}',active = '1'";
    $sql .="  WHERE id ='{$db->escape($data_1)}' AND active = '1'";
    $result = $db->query($sql);
    return ($result && $db->affected_rows() === 1 ? true : false);
  }



  function log_Σ($data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09,$data_10){
    global $db;
    $sql  = "INSERT INTO s_binnacle_log (";
    $sql .=" sub_id,tip_log,detail_log,tip_acto,us_add,us_are,first_mov,last_mov,active,tip_process,record";
    $sql .=") VALUES (";
    $sql .=" '{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$data_07}','{$data_07}','{$data_08}','{$data_09}','{$data_10}'";
    $sql .=")"; 
    return find_by_sql($sql);
  }

  function update_process_Σ($data_01,$data_02,$data_03,$data_04,$data_05){
    global $db;
    $date = make_date();
    $sql = "UPDATE s_binnacle_rc SET";
    $sql .="  doc_sol='{$data_05}',last_mov='{$date}',assign_mov='{$date}',are_assign='{$data_03}',us_assign='{$data_04}',file_check_sent='1',active = '1'";
    $sql .="  WHERE id ='{$db->escape($data_01)}' AND active = '1'";
    $result = $db->query($sql);
    return ($result && $db->affected_rows() === 1 ? true : false);
  }

  /*----------------------------------------*/
  function find_rec($rec){
    global $db;
    $sql   =" SELECT * FROM s_binnacle_log";
    $sql  .=" WHERE (record='{$db->escape($rec)}' AND active='1')";
    $sql  .=" ORDER BY first_mov DESC LIMIT 15;";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
/*  filter_product_b
/*--------------------------------------------------------------*/
function Σ_find_filter_b($data_1,$data_2,$data_3){
  global $db;
  $sql =" SELECT * FROM s_binnacle_rc p";
  $sql .=" WHERE nom_reg LIKE '{$data_1}' AND apepat_reg LIKE '{$data_2}' AND apemat_reg LIKE '{$data_3}' LIMIT 10";
  return $db->query($sql);
  }


/*--------------------------------------------------------------*/
  /*  Conteo para 10-assign_forms
  /*--------------------------------------------------------------*/
  function Σ_count_find_filter_b($data_1,$data_2,$data_3) {
    global $db;
    $sql  ="SELECT COUNT(*) FROM s_binnacle_rc p
    WHERE nom_reg LIKE '{$data_1}' AND apepat_reg LIKE '{$data_2}' AND apemat_reg LIKE '{$data_3}' LIMIT 10;";
    return find_by_sql($sql);
  }
  
?>