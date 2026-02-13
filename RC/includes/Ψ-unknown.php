<?php
  require_once('includes/load.php');


  function auto_turn_Ψ($file_type){
    global $db;
    $fecha  = date('Y');
    $sql    = " SELECT MAX(data_turn) AS 'data_turn' FROM p_usupport";
    $sql   .= " WHERE first_mov BETWEEN '{$fecha}-01-01 00:00:00' AND '{$fecha}-12-31 23:59:59' AND active='{$file_type}'";
    $result = $db->query($sql);
    return($db->fetch_assoc($result));
  }
  
  function Ψ_find_by_id($table,$id)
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

  function Ψ_find_by_sub_id($table,$id)
  {
    global $db;
    $id = (int)$id;
      if(tableExists($table)){
            $sql = $db->query("SELECT * FROM {$db->escape($table)} WHERE id_sub='{$db->escape($id)}'");
            if($result = $db->fetch_assoc($sql))
              return $result;
            else
              return null;
       }
  }


  function Ψ_find_by_sub_id_2($table,$id)
  {
    global $db;
    $sql  =" SELECT * FROM {$db->escape($table)}";
    $sql  .=" WHERE (id_sub='{$db->escape($id)}')";
    $sql  .=" ORDER BY last_mov DESC limit 10;";
    return find_by_sql($sql);
  }


   /*--------------------------------------------------------------*/
  /* Solicitudes solo Abiertas
  /*--------------------------------------------------------------*/
  function Ψ_join_table($id)
  {
    global $db;
    $sql  =" SELECT a.id,a.id_sub,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
    $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname1',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',a.tip_det_act, i.name AS 'usassign',a.us_are,a.tip_enc,a.tip_act,a.a_first_mov,a.a_us_add,a.a_check_disable,a.a_solu_req";
    $sql  .=" FROM p_archive a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.a_solu_req";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" WHERE (a.id_sub='{$db->escape($id)}' AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov ASC;";
    return find_by_sql($sql);
  }

  function Ψ_join_table_1()
  {
    global $db;
    $sql  =" SELECT a.id,a.id_sub,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
    $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',a.tip_det_act, i.name AS 'usassign',a.us_are,a.tip_enc,a.tip_act,a.a_first_mov,a_us_add,a_solu_req,a.a_det_req,a.a_check_disable";
    $sql  .=" FROM p_archive a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.a_solu_req";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" WHERE (a.a_solu_req IN ('1','6') AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov ASC;";
    return find_by_sql($sql);
  }

  function Ψ_join_table_2()
  {
    global $db;
    $sql  =" SELECT a.id,a.id_sub,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
    $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',a.tip_det_act, i.name AS 'usassign',a.us_are,a.tip_enc,a.tip_act,a.a_first_mov,a_us_add,a_det_sol_req,a.a_us_atend,a.a_fech_atend,a.a_det_req,a.a_check_disable";
    $sql  .=" FROM p_archive a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.a_solu_req";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" WHERE (a.a_solu_req IN ('2') AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov ASC;";
    return find_by_sql($sql);
  }

  function Ψ_list_view()
  {
    global $db;
    $sql  =" SELECT *";
    $sql  .=" FROM p_archive a";
    $sql  .=" WHERE (a.a_solu_req IN ('2') AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov ASC;";
    return find_by_sql($sql);
  }

  function Ψ_join_table_3()
  {
    global $db;
    $sql  =" SELECT a.id,a.id_sub,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
    $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',a.tip_det_act, i.name AS 'usassign',a.us_are,a.tip_enc,a.tip_act,a.a_first_mov,a_us_add,a_solu_req,a.a_det_req,a.a_check_disable";
    $sql  .=" FROM p_archive a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.a_solu_req";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" WHERE (a.a_solu_req IN ('3','4','5','8') AND a.active='1')";
    $sql  .=" ORDER BY last_mov DESC limit 5;";
    return find_by_sql($sql);
  }

  function Ψ_p_table_all()
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.active='1')";
    $sql  .=" ORDER BY a.first_mov ASC;";
    return find_by_sql($sql);
  }

  function Ψ_p_table_open()
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_act IN ('1','6') AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov DESC;";
    return find_by_sql($sql);
  }

  function Ψ_p_table_pending()
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_act IN ('2') AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov DESC;";
    return find_by_sql($sql);
  }

  function Ψ_p_table_solved()
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_act IN ('4','9') AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov DESC limit 5;";
    return find_by_sql($sql);
  }

  function Ψ_p_table_open_sub($data)
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_dept IN ('1') AND dep_assign='{$db->escape($data)}' AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov DESC;";
    return find_by_sql($sql);
  }

  function Ψ_p_table_pending_sub()
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_dept IN ('2') AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov DESC;";
    return find_by_sql($sql);
  }

  function Ψ_p_table_solved_sub()
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_dept IN ('4','9') AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov DESC limit 5;";
    return find_by_sql($sql);
  }


function Ψ_p_table_open_sub_2($data)
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_dept_2 IN ('1') AND dep_assign='{$db->escape($data)}' AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov DESC;";
    return find_by_sql($sql);
  }

  function Ψ_p_table_pending_sub_2()
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_dept_2 IN ('2') AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov ASC;";
    return find_by_sql($sql);
  }

  function Ψ_p_table_solved_sub_2()
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_dept_2 IN ('4','9') AND a.active='1')";
    $sql  .=" ORDER BY a.last_mov DESC limit 5;";
    return find_by_sql($sql);
  }



  function Ψ_p_table_open_sub_2_us($useras)
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_dept_2 IN ('1') AND us_assign='{$db->escape($useras)}' AND dep_assign='u9fP6TgDDzqsCQM3ItLtlw==' AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov DESC;";
    return find_by_sql($sql);
  }

  function Ψ_p_table_pending_sub_2_us($useras)
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_dept_2 IN ('2') AND us_assign='{$db->escape($useras)}' AND dep_assign='u9fP6TgDDzqsCQM3ItLtlw==' AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov ASC;";
    return find_by_sql($sql);
  }

  function Ψ_p_table_solved_sub_2_us($data)
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_dept_2 IN ('4','9') AND a.active='1')";
    $sql  .=" ORDER BY a.last_mov DESC;";
    return find_by_sql($sql);
  }


/*--------------------------------------------------------------*/
/* Alerta
/*--------------------------------------------------------------*/

function Ψ_alert_arch($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} a WHERE a.a_solu_req IN ('1,6')";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function Ψ_alert_arch_2($data,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} a WHERE a.solu_dept IN ('1') AND dep_assign='{$db->escape($data)}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function Ψ_alert_inf($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} a WHERE (a.solu_dept_2 IN ('1') AND us_assign='0' AND dep_assign='u9fP6TgDDzqsCQM3ItLtlw==' AND a.active='1')";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function Ψ_p_table_open_sub_2_alert($data)
  {
    global $db;
    $sql  =" SELECT * FROM p_usupport a";
    $sql  .=" WHERE (a.solu_dept_2 IN ('1') AND dep_assign='{$db->escape($data)}' AND us_assign='0' AND a.active='1')";
    $sql  .=" ORDER BY a.first_mov DESC;";
    return find_by_sql($sql);
  }

/*--------------------------------------------------------------*/
 /* Log Solicitud Captura Nacimiento
 /*--------------------------------------------------------------*/
 function msg_int($id,$act_revt,$us_add,$area,$date){
  global $db;
  $sql  = "INSERT INTO p_usupport_rep (";
  $sql .=" id_sub,msg,us_add,us_are,first_mov";
  $sql .=") VALUES (";
  $sql .=" '{$id}','{$act_revt}','{$us_add}','{$area}','{$date}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

function Ψ_find_user() {
  global $db;
  if(tableExists('p_archive'))
  {
    return find_by_sql("SELECT DISTINCT p.a_us_atend,concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS 'us_report'  FROM p_archive p 
    LEFT JOIN users u ON u.id = p.a_us_atend
    WHERE (p.active='1') ORDER BY us_report ASC");
  }
}

function Ψ_find_user_2() {
  global $db;
  if(tableExists('p_usupport_rep'))
  {
    return find_by_sql("SELECT DISTINCT p.us_add,concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS 'us_report'  FROM p_usupport_rep p 
    LEFT JOIN users u ON u.id = p.us_add
    LEFT JOIN p_usupport  f ON f.id = p.id_sub
    WHERE (p.active='1' AND f.solu_act IN ('1','4') AND p.us_are='13') ORDER BY p.us_add ASC");
  }
}

  function Ψ_find_user_3() {
    global $db;
    if(tableExists('p_usupport'))
    {
      return find_by_sql("SELECT DISTINCT p.us_assign,concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS 'us_report'  FROM p_usupport p 
      LEFT JOIN users u ON u.id = p.us_assign
      WHERE (p.active='1' AND p.solu_act IN ('4','9') AND p.us_are='1') ORDER BY p.us_add ASC");
    }
}


function Ψ_report_mov_perday($date1,$date2,$us_atend){
  global $db;
  $start_date  = date("Y-m-d", strtotime($date1));
  $end_date    = date("Y-m-d", strtotime($date2));
  $sql    =" SELECT *";
  $sql  .=" FROM p_archive a";
  $sql  .=" WHERE (a.a_us_atend LIKE '{$us_atend}' and a.active='1' and a.a_fech_atend BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " ORDER BY a.a_fech_atend ASC";
  return $db->query($sql);
}

function Ψ_report_mov_perday_2($date1,$date2,$us_atend){
  global $db;
  $start_date  = date("Y-m-d", strtotime($date1));
  $end_date    = date("Y-m-d", strtotime($date2));
  $sql    =" SELECT DISTINCT a.id_sub,f.tip_act,a.us_add,f.nom_reg,f.apepat_reg,f.apemat_reg,f.solu_act,f.cad_select,f.cad_01,f.cad_02,a.first_mov FROM p_usupport_rep a";
  $sql  .=" LEFT JOIN p_usupport  f ON f.id = a.id_sub";
  $sql  .=" WHERE (a.us_add LIKE '{$us_atend}' AND f.solu_act IN ('1','4') AND a.solu_act IN ('1') AND a.active='1' AND a.us_are='13' AND a.first_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " GROUP BY id_sub ORDER BY a.id_sub ASC";
  return $db->query($sql);
}

function Ψ_report_mov_perday_3($date1,$date2,$us_atend){
  global $db;
  $start_date  = date("Y-m-d", strtotime($date1));
  $end_date    = date("Y-m-d", strtotime($date2));
  $sql    =" SELECT * FROM p_usupport a";
  $sql  .=" WHERE (a.solu_us LIKE '{$us_atend}' AND a.solu_dept_2 IN ('1','4','9') AND a.active='1' AND a.us_are='1' AND a.first_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " ORDER BY a.us_assign ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/*  filter_product_b
/*--------------------------------------------------------------*/
function Ψ_find_filter_b($data_1,$data_2,$data_3){
  global $db;
  $sql =" SELECT * FROM p_archive p";
  $sql .=" WHERE p.nom_reg LIKE '{$data_1}' AND p.apepat_reg LIKE '{$data_2}' AND p.apemat_reg LIKE '{$data_3}' LIMIT 10";
  return $db->query($sql);
  }


/*--------------------------------------------------------------*/
/*  Conteo
/*--------------------------------------------------------------*/
  function Ψ_count_find_filter_b($data_1,$data_2,$data_3) {
    global $db;
    $sql  ="SELECT COUNT(*) FROM p_archive p
    WHERE p.nom_reg LIKE '{$data_1}' AND p.apepat_reg LIKE '{$data_2}' AND p.apemat_reg LIKE '{$data_3}' LIMIT 10;";
    return find_by_sql($sql);
  }

?>