<?php
  require_once('includes/load.php');


function table_all_ø($tabla,$id){
  global $db;
  $sql   =" SELECT * FROM {$tabla}";
  $sql  .=" WHERE ofi_ans = {$id}";
  $sql  .=" ORDER BY fist_mov DESC LIMIT 10;";
  return find_by_sql($sql);
}

function table_some_ø($tabla,$id){
  global $db;
  $sql   =" SELECT * FROM {$tabla}";
  $sql  .=" WHERE (ofi_ans = {$id} and select_type = 0)";
  $sql  .=" ORDER BY fist_mov DESC LIMIT 10;";
  return find_by_sql($sql);
}

function table_some_1_ø($tabla){
  global $db;
  $sql   =" SELECT * FROM {$tabla}";
  $sql  .=" WHERE (ofi_ans <> 10 and select_type = 0)";
  $sql  .=" ORDER BY fist_mov DESC LIMIT 10;";
  return find_by_sql($sql);
}

function table_some2_ø($tabla){
  global $db;
  $sql   =" SELECT * FROM {$tabla}";
  $sql  .=" WHERE ofi_ans <> 10";
  $sql  .=" ORDER BY fist_mov DESC LIMIT 10;";
  return find_by_sql($sql);
}

function find_user_ø($id){
  global $db;
  $sql   =" SELECT name, ap_pat, ap_mat FROM users";
  $sql  .=" WHERE id = {$id}";
  return find_by_sql($sql);
}

function find_by_id_ø($id){
  global $db;
  $sql   =" SELECT * FROM va_doc";
  $sql  .=" WHERE id = {$id}";
  return find_by_sql($sql);
}

function find_by_id_ans_ø($id){
  global $db;
  $sql   =" SELECT * FROM va_doc_ans";
  $sql  .=" WHERE id = {$id}";
  return find_by_sql($sql);
}

function search_informatica(){
  global $db;
  $sql   =" SELECT * FROM users";
  $sql  .=" where user_dept = 1 and user_enc = 5";
  return find_by_sql($sql);
}

function get_top_ø(){
  global $db;
  $sql   =" SELECT id FROM va_doc_ans";
  $sql  .=" ORDER BY id desc LIMIT 1;";
  return find_by_sql($sql);
 };

function find_ans_doc_ø($id){
  global $db;
  $sql   =" SELECT * FROM va_doc_ans";
  $sql  .=" WHERE id = {$id}";
  return find_by_sql($sql);
}

function user_info_ø($id){
  global $db;
  $sql   =" SELECT c.id, c.id_user, u.username, u.name, u.ap_mat, u.ap_pat, u.sign_image";
  $sql  .=" FROM va_doc_ans AS c";
  $sql  .=" LEFT JOIN users AS u ON c.id_user = u.id where c.id = {$id};";
  return find_by_sql($sql);
 };


function ø_table_sql_pdf($id){
  global $db;
  $sql   =" SELECT * FROM va_doc";
  $sql  .=" WHERE id = {$id}";
  return find_by_sql($sql);
}


function get_user_byid_ø($id){
  global $db;
  $sql   =" SELECT * FROM users";
  $sql  .=" WHERE id = {$id}";
  return find_by_sql($sql);
}