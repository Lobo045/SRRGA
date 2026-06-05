<?php
  require_once('includes/load.php');

function ¤_view_open_table(){
  global $db;
  $sql   =" SELECT id,id_binnacle_rc,id_user_reg,acto,acta,curp,nom,ap_pat,ap_mat,last_move,fech_reg,first_move FROM rc_jucio WHERE time_type = 0 LIMIT 10 ORDER BY id ASC";
  return find_by_sql($sql);
}

function ¤_view_close_table(){
  global $db;
  $sql   =" SELECT id,id_user_reg,acto,acta,curp,nom,ap_pat,ap_mat,last_move,fech_reg,first_move FROM rc_jucio WHERE time_type = 1 LIMIT 5";
  return find_by_sql($sql);
}

function ¤_view_one_data(){
  global $db;
  $sql   =" SELECT curp,acta,nom,ap_pat,ap_mat,acto FROM rc_jucio";
  return find_by_sql($sql);
}

function ¤_view_one_data_by_id($id){
  global $db;
  $sql   =" SELECT curp,acta,nom,ap_pat,ap_mat,acto FROM rc_jucio WHERE id = $id";
  return find_by_sql($sql);
}

function ¤_view_total_data($id){
  global $db;
  $sql   =" SELECT * FROM rc_jucio WHERE id= $id";
  return find_by_sql($sql);
}

function ¤_table_all($stance){
  global $db;
  $sql   =" SELECT * FROM rc_jucio WHERE time_type = $stance;";
  return find_by_sql($sql);
}

function ¤_view_total_comp($id){
  global $db;
  $sql   =" SELECT * FROM rc_jucio_compa WHERE id_juico= $id";
  return find_by_sql($sql);
}


function ¤_lookup_user_by_id($id){
  global $db;
  $sql   =" SELECT username, user_per, name, ap_pat, ap_mat FROM users WHERE id = $id";
  return find_by_sql($sql);
}

// function ¤_get_all_from_sec_table($tabla,$id){
//   global $db;
//   $sql   =" SELECT * FROM '{$tabla}' WHERE id_juico = $id;";
//   return find_by_sql($sql);
// }

function ¤_get_all_from_nac_table($id){
  global $db;
  $sql   =" SELECT * FROM rc_jucio_nac WHERE id_juico = $id;";
  return find_by_sql($sql);
}

function ¤_get_all_from_tes_table($id){
  global $db;
  $sql   =" SELECT * FROM rc_jucio_testigo WHERE id_juico = $id;";
  return find_by_sql($sql);
}

function ¤_get_by_binnacle($id){
  global $db;
  $sql   =" SELECT * FROM rc_jucio WHERE id_binnacle_rc = {$id};";
  return find_by_sql($sql);
}

function get_newst_binnacle_rc(){
  global $db;
  $sql   =" SELECT id FROM s_binnacle_rc ORDER BY id DESC LIMIT 1;";
  return find_by_sql($sql);

}
function get_newst_judge_rc(){
  global $db;
  $sql   =" SELECT id FROM rc_jucio ORDER BY id DESC LIMIT 1;";
  return find_by_sql($sql);
}

function ¤_correcion_by_ids($doc_id, $s_type){
  global $db;
  $sql   =" SELECT id_juico, s_type, colum,tipo, quedo, error, decir, correcion  FROM rc_jucio_corr WHERE id_juico = {$doc_id} AND s_type = {$s_type};";
  return find_by_sql($sql);
}

// function ¤_get_correcion($doc_id){
//   global $db;
//   $sql   =" SELECT id, id_juico, s_type, colum,tipo, quedo, error, decir, correcion  FROM rc_jucio_corr WHERE id_juico = {$doc_id}";
//   return find_by_sql($sql);
// }

function ¤_get_correcion($doc_id){
  global $db;
  $sql   =" SELECT id, id_juico, s_type, colum,tipo, quedo, error, decir, correcion  FROM rc_jucio_corr WHERE id_juico = {$doc_id}";
  return find_by_sql($sql);
}