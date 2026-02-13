<?php
require_once('includes/load.php');

  ///////////////////////////////////////////////////////////////////////////////
    function ♤_select_all_pending()
  {
    global $db;
    $sql  = "SELECT * FROM 11_brig WHERE time_type = 0 LIMIT 5;"; 
    return find_by_sql($sql);
  }


  function ♤_select_all_pending_by_month($ym){
    global $db;
    $sql  = "SELECT id, id_user_reg, time_type,date_reg,date,start,end,place,asist,dep_conv,service,e_vobo,comment_reg,file_path_reg from 11_brig WHERE date LIKE '%$ym%' and time_type = 0 LIMIT 10  "; 
    return find_by_sql($sql);
  }

  
  function ♤_get_top_comment_id(){
    global $db;
    $sql  = "select id from 11_brig_comment order by id desc limit 1"; 
    return find_by_sql($sql);
  }

  function ♤_select_all_done()
  {
    global $db;
    $sql  = "SELECT * FROM 11_brig WHERE time_type = 10 LIMIT 5;"; 
    return find_by_sql($sql);
  }

  function ♤_get_by_id($id)
  {
    global $db;
    $sql  = "SELECT id_user_reg, time_type,date_reg,date,start,end,place,asist,dep_conv,service,e_vobo,comment_reg,file_path_reg,municipio FROM 11_brig WHERE id = $id;"; 
    return find_by_sql($sql);
  }
  function ♤_get_by_id_ans($id)
  {
    global $db;
    $sql  = "SELECT * FROM 11_brig_ans WHERE id_brige = $id;"; 
    return find_by_sql($sql);
  }

  function ♤_get_by_id_comment($id)
  {
    global $db;
    $sql  = "SELECT id,comment FROM 11_brig_comment WHERE id = $id;"; 
    return find_by_sql($sql);
  } 
    function ♤_find_dates($like)
  {
    global $db;
    $sql  = "SELECT date,count(id) as tot from 11_brig WHERE date LIKE '%$like%' GROUP BY date ASC"; 
    return find_by_sql($sql);
  }

  function ♤_select_pending_by_month($ym){
    global $db;
    $sql  = "SELECT id, id_user_reg, time_type,date_reg,date,start,end,place,asist,dep_conv,service,e_vobo,comment_reg,file_path_reg from 11_brig WHERE date LIKE '%$ym%' LIMIT 3"; 
    return find_by_sql($sql);
  }
  function ♤_select_pending_by_day($ym, $d){
    global $db;
    $date_new = $ym.'-'.$d;
    $sql  = "SELECT id, id_user_reg, time_type,date_reg,date,start,end,place,asist,dep_conv,service,e_vobo,comment_reg,file_path_reg from 11_brig WHERE date LIKE '%$date_new%' LIMIT 3"; 
    return find_by_sql($sql);
  }


  
?>