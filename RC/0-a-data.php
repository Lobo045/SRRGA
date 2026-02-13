<?php
  $all_tact = find_allactive('tip_act');
  $all_acs  = find_allactive('tip_acto');
  $all_dept = find_allactive('user_area');
  $user     = current_user();
  $usid     = remove_junk(ucfirst($user['id']));
  $depto    = remove_junk(ucfirst($user['user_dept']));
  $uspos    = remove_junk(ucfirst($user['user_carg']));
  $date     = make_date(); //Fecha
  $date_g   = date_full($date);
  $Month    = date('m');
  $Year     = date('Y');
  $rec_add  = date('YmdHis');

  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);

  $docs_view = find_select_block($id_decry);

  function find_select_block($id)
  {
    global $db;
    $id = (int)$id;
    if(tableExists("0_block_log")){
      $sql = $db->query("SELECT * FROM 0_block_log WHERE id='{$db->escape($id)}' and active='1' LIMIT 1");
      if($result = $db->fetch_assoc($sql))
      return $result;
      else return null;
    }
  }
?>
