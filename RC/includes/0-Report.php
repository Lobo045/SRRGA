<?php
require_once('includes/load.php');

/*--------------------------------------------------------------*/
/* Contador Soportes
/*--------------------------------------------------------------*/
function count_by_support_fech_perday($date1,$date2,$us_atend,$table)
{
  global $db;
  $date1  = date("Y-m-d", strtotime($date1));
  $date2  = date("Y-m-d", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' and active='1' and fech_atend BETWEEN '{$date1} 00:00:00' AND '{$date2} 23:59:59'";
    $result = $db->query($sql);
    return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Contador Soportes
/*--------------------------------------------------------------*/
function count_by_support_fech($date1,$date2,$us_atend,$table)
{
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend LIKE '{$us_atend}' AND active='1' AND first_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
    return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion de Datos
/*--------------------------------------------------------------*/
function find_support_fetch_perday($date1,$date2,$us_atend,$table){
  global $db;
  $start_date  = date("Y-m-d", strtotime($date1));
  $end_date    = date("Y-m-d", strtotime($date2));
  $sql    =" SELECT *";
  $sql  .=" FROM support_process a";
  $sql  .=" WHERE (a.us_atend='{$us_atend}' and a.active='1' and a.fech_atend BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " ORDER BY a.tip_sup ASC, a.fech_atend ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Datos
/*--------------------------------------------------------------*/
function find_support_fetch($date1,$date2,$us_atend,$table){
  global $db;
  $start_date  = date("Y-m", strtotime($date1));
  $end_date    = date("Y-m", strtotime($date2));
  $sql    =" SELECT *";
  $sql  .=" FROM support_process a";
  $sql  .=" WHERE (a.us_atend LIKE '{$us_atend}' and a.active='1' and a.first_mov BETWEEN '{$start_date}-01 00:00:00' AND '{$end_date}-31 23:59:59')";
  $sql .= " ORDER BY a.first_mov ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/*  Reporte en Uso: */
/*  rev_support.php,*/
/*--------------------------------------------------------------*/
function find_tabla_id($table,$id)
{
  global $db;
  $sql = "SELECT * FROM {$db->escape($table)} WHERE id='{$db->escape($id)}' and active='1'";
  return find_by_sql($sql);
}   

/*--------------------------------------------------------------*/
/*-Reportes por dia Desglose solo solucionados con Conexion report_global_user y report_globalfech_user -*/
/*--------------------------------------------------------------*/
function count_by_procces_d_perday($start_date,$end_date,$us_atend,$table)
{
  global $db;
  $sql    = "SELECT tip_det_act,COUNT(*) 
  FROM {$db->escape($table)} 
  WHERE us_atend='{$us_atend}' and active='1' and last_mov BETWEEN '{$start_date}' AND '{$end_date}'
  GROUP BY tip_det_act";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/*-Reportes por dia solo de Solucionados report_global_user y report_globalfech_user -*/
/*--------------------------------------------------------------*/
function count_by_procces_perday($start_date,$end_date,$us_atend,$table)
{
  global $db;
  $sql    = "SELECT tip_det_act,COUNT(*) 
  FROM {$db->escape($table)} 
  WHERE us_atend='{$us_atend}' and active='1' and last_mov BETWEEN '{$start_date}' AND '{$end_date}'";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
  /* Funcion de Reporte Solicitudes por Fecha y Usuario que soluciono en Captura
  /*--------------------------------------------------------------*/
  function find_ing_perday($urank,$usfix,$uarea,$start_date,$end_date){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,a.tip_det_act,a.fech_atend ";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" WHERE (a.us_atend = '{$usfix}' and a.active='1' and a.last_mov BETWEEN '{$start_date}' AND '{$end_date}')";
    $sql .= " ORDER BY prio_act,first_mov ASC";
    return $db->query($sql);
}

/*--------------------------------------------------------------*/
/*-Reportes con total report_global_user y report_globalfech_user -*/
/*--------------------------------------------------------------*/
function count_by_procces_total($start_date,$end_date,$us_atend,$table)
{
  global $db;
  $start_date  = date("Y-m", strtotime($start_date));
  $end_date    = date("Y-m", strtotime($end_date));
  $sql    = "SELECT tip_det_act,COUNT(*) 
  FROM {$db->escape($table)} 
  WHERE us_atend='{$us_atend}' and active='1' and first_mov BETWEEN '{$start_date}-01 00:00:00' AND '{$end_date}-31 23:59:59'";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
  /* Funcion de Reporte Solicitudes por Fecha y Usuario que soluciono por mes
  /*--------------------------------------------------------------*/
  function find_ing_cap($urank,$usfix,$uarea,$start_date,$end_date){
    global $db;
    $start_date  = date("Y-m-d", strtotime($start_date));
    $end_date    = date("Y-m-d", strtotime($end_date));
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,a.tip_det_act,a.fech_atend ";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" WHERE (a.us_atend = '{$usfix}' and a.active='1' and a.last_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
    $sql .= " ORDER BY prio_act,last_mov ASC";
    return $db->query($sql);
  }
  
/*--------------------------------------------------------------*/
/* Funcion Conteo de Procesos Global
/*--------------------------------------------------------------*/
function count_by_proccesglob($start_date,$end_date,$table)
{
  global $db;
  $start_date  = date("Y-m", strtotime($start_date));
  $end_date    = date("Y-m", strtotime($end_date));
  $sql    = "SELECT tip_det_act,COUNT(*) 
  FROM {$db->escape($table)} 
  WHERE active='1' and fech_atend BETWEEN '{$start_date}-01 00:00:00' AND '{$end_date}-31 23:59:59'
  GROUP BY tip_det_act";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/*  Reporte de Equipos por Lugar Modulo: 5
/*--------------------------------------------------------------*/
function find_by_place_rep($place_equip){
  global $db;
  $sql =" SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',";
  $sql .=" p.id,c.name_cat,k.name_mark,f.name_mod,p.pro_ser,p.pro_des,f.file_des,";
  $sql .=" s.name_sta,p.date,f.file_name,p.pro_code, u.user_dept,p.last_mov,p.pro_ip,t.place,p.pro_code_int";
  $sql .=" FROM products p";
  $sql .=" LEFT JOIN categories c ON c.id = p.categorie_id";
  $sql .=" LEFT JOIN media m ON m.id = p.media_id";
  $sql .=" LEFT JOIN model f ON f.id = p.pro_mod";
  $sql .=" LEFT JOIN mark k ON k.id = p.pro_mark";
  $sql .=" LEFT JOIN status s ON s.id = p.pro_stat";
  $sql .=" LEFT JOIN model g ON g.id = p.pro_mod";
  $sql .=" LEFT JOIN users u ON u.id = p.pro_asign";
  $sql .=" LEFT JOIN municipality y ON m.id = p.pro_mun";
  $sql .=" LEFT JOIN places t ON t.id = p.pla_sub";
  $sql .=" WHERE t.place='$place_equip' and p.active='1' ORDER BY p.pro_code ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/*  Reporte de Equipos por Usuario Modulo: 5
/*--------------------------------------------------------------*/
function find_by_user_rep($user_equip){
  global $db;
  $sql =" SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',";
  $sql .=" p.id,c.name_cat,k.name_mark,f.name_mod,p.pro_ser,p.pro_des,f.file_des,";
  $sql .=" s.name_sta,p.date,f.file_name,p.pro_code, u.user_dept,p.last_mov,p.pro_ip,t.place,p.pro_code_int";
  $sql .=" FROM products p";
  $sql .=" LEFT JOIN categories c ON c.id = p.categorie_id";
  $sql .=" LEFT JOIN media m ON m.id = p.media_id";
  $sql .=" LEFT JOIN model f ON f.id = p.pro_mod";
  $sql .=" LEFT JOIN mark k ON k.id = p.pro_mark";
  $sql .=" LEFT JOIN status s ON s.id = p.pro_stat";
  $sql .=" LEFT JOIN model g ON g.id = p.pro_mod";
  $sql .=" LEFT JOIN users u ON u.id = p.pro_asign";
  $sql .=" LEFT JOIN municipality y ON m.id = p.pro_mun";
  $sql .=" LEFT JOIN places t ON t.id = p.pla_sub";
  $sql .=" WHERE concat_ws(' ', u.name,u.ap_pat, u.ap_mat)='$user_equip' and p.active='1' ORDER BY p.pro_code ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/*  Reporte de Equipos por Modelo Modulo: 5
/*--------------------------------------------------------------*/
function find_by_model_rep($model_equip){
  global $db;
  $sql =" SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',";
  $sql .=" p.id,c.name_cat,k.name_mark,f.name_mod,p.pro_ser,p.pro_des,f.file_des,";
  $sql .=" s.name_sta,p.date,f.file_name,p.pro_code, u.user_dept,p.last_mov,p.pro_ip,t.place,p.pro_code_int";
  $sql .=" FROM products p";
  $sql .=" LEFT JOIN categories c ON c.id = p.categorie_id";
  $sql .=" LEFT JOIN media m ON m.id = p.media_id";
  $sql .=" LEFT JOIN model f ON f.id = p.pro_mod";
  $sql .=" LEFT JOIN mark k ON k.id = p.pro_mark";
  $sql .=" LEFT JOIN status s ON s.id = p.pro_stat";
  $sql .=" LEFT JOIN model g ON g.id = p.pro_mod";
  $sql .=" LEFT JOIN users u ON u.id = p.pro_asign";
  $sql .=" LEFT JOIN municipality y ON m.id = p.pro_mun";
  $sql .=" LEFT JOIN places t ON t.id = p.pla_sub";
  $sql .=" WHERE f.name_mod='$model_equip' and p.active='1' ORDER BY p.pro_code ASC";
  return $db->query($sql);
  }

/*--------------------------------------------------------------*/
/*  Reporte de Equipos por Condicion Modulo: 5
/*--------------------------------------------------------------*/
function find_by_status_rep($status_equip){
  global $db;
  $sql =" SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',";
  $sql .=" p.id,c.name_cat,k.name_mark,f.name_mod,p.pro_ser,p.pro_des,f.file_des,";
  $sql .=" s.name_sta,p.date,f.file_name,p.pro_code, u.user_dept,p.last_mov,p.pro_ip,t.place,p.pro_code_int";
  $sql .=" FROM products p";
  $sql .=" LEFT JOIN categories c ON c.id = p.categorie_id";
  $sql .=" LEFT JOIN media m ON m.id = p.media_id";
  $sql .=" LEFT JOIN model f ON f.id = p.pro_mod";
  $sql .=" LEFT JOIN mark k ON k.id = p.pro_mark";
  $sql .=" LEFT JOIN status s ON s.id = p.pro_stat";
  $sql .=" LEFT JOIN model g ON g.id = p.pro_mod";
  $sql .=" LEFT JOIN users u ON u.id = p.pro_asign";
  $sql .=" LEFT JOIN municipality y ON m.id = p.pro_mun";
  $sql .=" LEFT JOIN places t ON t.id = p.pla_sub";
  $sql .=" WHERE s.name_sta='$status_equip' and p.active='1' ORDER BY p.pro_code ASC";
  return $db->query($sql);
  }

  /*--------------------------------------------------------------*/
  /* Funcion de Reporte Solicitudes por Fecha y Usuario que Solicita
  /*--------------------------------------------------------------*/
  function find_act_ingres($urank,$usfix,$uarea,$start_date,$end_date){
    global $db;
    $start_date  = date("Y-m-d", strtotime($start_date));
    $end_date    = date("Y-m-d", strtotime($end_date));
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,a.tip_det_act,a.fech_atend ";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" WHERE (a.us_add = '{$usfix}' and a.active='1' and a.first_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
    $sql .= " ORDER BY prio_act,first_mov ASC";
    return $db->query($sql);
  }

/*--------------------------------------------------------------*/
/* Funcion de Reporte Log por Fecha
/*--------------------------------------------------------------*/
function find_log_dates($start_date,$end_date){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $sql  = " SELECT * FROM log_db s";
  $sql .= " WHERE s.last_log BETWEEN '{$start_date}  00:00:00' AND '{$end_date}  23:59:59'";
  $sql .= " ORDER BY s.last_log ASC";
  return $db->query($sql);
}


function count_by_ingres_glob($date1,$date2,$us_atend,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total 
                FROM {$db->escape($table)} a
                WHERE a.active='1' AND a.first_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Informacion de Conteo de Reportes por Oficialia
/*--------------------------------------------------------------*/
  function count_sup_mun_ofi()
  {
    global $db;
    $sql  =" SELECT s.ofi_sup,m.name, COUNT(*)FROM support_process s"; 
    $sql  .=" LEFT JOIN municipality m ON m.id = s.mun_sup";
    $sql  .=" GROUP BY s.ofi_sup, m.name ORDER BY COUNT(*) DESC";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
/* Reporte de Solicitudes por Fecha y Usuario
/*--------------------------------------------------------------*/






/*--------------------------------------------------------------*/
/* Function for Count id  By table name
/*--------------------------------------------------------------*/

function count_by_idfechusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos
/*--------------------------------------------------------------*/

function count_by_idactfetchusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND solu_act IN ('4','5') AND active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Abiertos
/*--------------------------------------------------------------*/

function count_by_idopenusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND solu_act='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Abiertos Activos
/*--------------------------------------------------------------*/

function count_by_idactopenusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND solu_act='1' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos En Proceso
/*--------------------------------------------------------------*/

function count_by_idprocusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND solu_act='2' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos En Proceso Activos
/*--------------------------------------------------------------*/

function count_by_idactprocusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND solu_act='2' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos
/*--------------------------------------------------------------*/

function count_by_idresusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND solu_act='4' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos Activos
/*--------------------------------------------------------------*/

function count_by_idactresusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND solu_act='4' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos
/*--------------------------------------------------------------*/

function count_by_iderrusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND solu_act='3' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos Activos
/*--------------------------------------------------------------*/

function count_by_idacterrusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND solu_act='3' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Cerrados
/*--------------------------------------------------------------*/

function count_by_idcerrusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND solu_act='5' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Cerrados Activos
/*--------------------------------------------------------------*/

function count_by_idactcerrusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND solu_act='5' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Nacimiento
/*--------------------------------------------------------------*/

function count_by_idnacusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_act='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Nacimiento Activo
/*--------------------------------------------------------------*/

function count_by_idnacactusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_act='1' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Defuncion
/*--------------------------------------------------------------*/

function count_by_iddefusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_act='2' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Defuncion Activo
/*--------------------------------------------------------------*/

function count_by_iddefactusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_act='2' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Matrimonio
/*--------------------------------------------------------------*/

function count_by_idmatriusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_act='3' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Matrimonio Activo
/*--------------------------------------------------------------*/

function count_by_idmatriactusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_act='3' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Divorcio
/*--------------------------------------------------------------*/

function count_by_iddivorusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_act='3' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Divorcio Activo
/*--------------------------------------------------------------*/

function count_by_iddivoractusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_act='4' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Reconocimiento Activo
/*--------------------------------------------------------------*/

function count_by_idrecoactusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_act='5' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Adopcion Activo
/*--------------------------------------------------------------*/

function count_by_idadopactusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_act='6' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Asistencia de Brigadas Activo
/*--------------------------------------------------------------*/

function count_by_idbrigasist($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_asist='{$us_atend}' and active='1' and brig_dat BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
  /* Funcion de Reportes por Fecha (Mes) Administrador/Operador y Usuario (Completo)
  /*--------------------------------------------------------------*/
  function find_report_data_brig_asist($date1,$us_assign){
    global $db;
    $date1  = date("Y-m", strtotime($date1));
    $sql   =" SELECT a.id,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usassign',m.name AS 'munic',b.brig_descrip,";
    $sql  .=" a.brigada,a.brig_dat,a.us_asist,a.brig_mun,a.first_mov,a.last_mov";
    $sql  .=" FROM brig_asist a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.brig_mun";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_asist";
    $sql  .=" LEFT JOIN brigada b ON b.id = a.brigada";
    $sql  .=" WHERE (a.active='1' AND a.us_asist='{$us_assign}' AND a.brig_dat BETWEEN '{$date1}-01 00:00:00' AND '{$date1}-31 23:59:59')";
    $sql  .=" ORDER BY a.brig_dat ASC;";
    return $db->query($sql);
  }

/*--------------------------------------------------------------*/
  /* Funcion de Reportes por Fecha (Mes) Administrador/Operador y Usuario (Completo)
  /*--------------------------------------------------------------*/
  function find_report_data_brig_asist_perday($date1,$date2,$us_assign){
    global $db;
    $date1  = date("Y-m-d", strtotime($date1));
    $date2  = date("Y-m-d", strtotime($date2));
    $sql   =" SELECT a.id,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usassign',m.name AS 'munic',b.brig_descrip,";
    $sql  .=" a.brigada,a.brig_dat,a.us_asist,a.brig_mun,a.first_mov,a.last_mov";
    $sql  .=" FROM brig_asist a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.brig_mun";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_asist";
    $sql  .=" LEFT JOIN brigada b ON b.id = a.brigada";
    $sql  .=" WHERE (a.active='1' AND a.us_asist='{$us_assign}' AND a.brig_dat BETWEEN '{$date1} 00:00:00' AND '{$date2} 23:59:59')";
    $sql  .=" ORDER BY a.brig_dat ASC;";
    return $db->query($sql);
}  

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Asistencia de Brigadas Activo
/*--------------------------------------------------------------*/

function count_by_idcall($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/*-Reportes con Conexion report_global_user y report_globalfech_user -*/
/*--------------------------------------------------------------*/
function count_by_procces($start_date,$end_date,$us_atend,$table)
{
  global $db;
  $sql    = "SELECT tip_det_act,COUNT(*) 
  FROM {$db->escape($table)} 
  WHERE us_atend='{$us_atend}' and active='1' and first_mov BETWEEN '{$start_date}' AND '{$end_date}'
  GROUP BY tip_det_act";
  return $db->query($sql);
}

function count_by_procces_add($start_date,$end_date,$us_atend,$table)
{
  global $db;
  $sql    = "SELECT tip_det_act,COUNT(*) 
  FROM {$db->escape($table)} 
  WHERE us_add='{$us_atend}' and active='1' and first_mov BETWEEN '{$start_date}' AND '{$end_date}'
  GROUP BY tip_det_act";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Soportes Activo
/*--------------------------------------------------------------*/

function count_by_idsupport($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Soportes Llamada Oficialia  Activo
/*--------------------------------------------------------------*/

function count_by_idsupport_1($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' and tip_sup='1' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Soportes Llamada Interna  Activo
/*--------------------------------------------------------------*/

function count_by_idsupport_2($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' and tip_sup='2' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Soportes Presencial Oficialia  Activo
/*--------------------------------------------------------------*/

function count_by_idsupport_3($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' and tip_sup='3' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Soportes Presencial Interno  Activo
/*--------------------------------------------------------------*/

function count_by_idsupport_4($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' and tip_sup='4' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Cerrados Activos
/*--------------------------------------------------------------*/

function count_by_ingres_a($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} a WHERE us_add='{$us_atend}' AND a.active='1' AND a.first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_ingres_b($date1,$date2,$us_atend,$table){
  global $db;
  $sql  =" SELECT t.act_name,d.name_tip_act,COUNT(*) Total";
  $sql  .=" FROM {$db->escape($table)} a";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
  $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
  $sql  .=" WHERE us_add='{$us_atend}' AND a.active='1' AND a.first_mov BETWEEN '{$date1}' AND '{$date2}'";
  $sql  .=" GROUP BY a.tip_act";
  $sql .= " ORDER BY d.name_tip_act";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos
/*--------------------------------------------------------------*/

function count_by_idact($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Function for Count id  By table name
/*--------------------------------------------------------------*/

function count_by_daylog($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos
/*--------------------------------------------------------------*/

function count_by_mouthlog($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1' and last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Function for Count id  By table name
/*--------------------------------------------------------------*/

function count_by_daylogusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos
/*--------------------------------------------------------------*/

function count_by_mouthlogusrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Llamadas
/*--------------------------------------------------------------*/

function count_by_sol1usrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_enc = '1' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Usuario Presente
/*--------------------------------------------------------------*/

function count_by_sol2usrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_enc = '2' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Oficialia
/*--------------------------------------------------------------*/

function count_by_sol3usrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_enc = '3' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Relaciones Exteriores
/*--------------------------------------------------------------*/

function count_by_sol4usrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_enc = '4' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por ACTAMEX
/*--------------------------------------------------------------*/

function count_by_sol5usrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_enc = '5' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Interno
/*--------------------------------------------------------------*/

function count_by_sol6usrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_enc = '6' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Otros
/*--------------------------------------------------------------*/

function count_by_sol10usrep($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND tip_enc = '10' and active='1' and fech_atend BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos en libros
/*--------------------------------------------------------------*/

function count_by_bookactsfech($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_add='{$us_atend}' and active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos en equipos Agregados (543)
/*--------------------------------------------------------------*/

function count_by_equipfech($date1,$date2,$us_atend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_add='{$us_atend}' and active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}



/*--------------------------------------------------------------*/
/* Funcion de Reporte Solicitudes por Dia Administrador/Operador
/*--------------------------------------------------------------*/
function find_solrep_dayadm($date){
  global $db;
  $date  = date("Y-m-d", strtotime($date));
  $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
  $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
  $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,solu_act,cad_act,s.name_tipo";
  $sql  .=" FROM act_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
  $sql  .=" WHERE (a.active='1' and a.first_mov BETWEEN '{$date} 00:00:00' AND '{$date} 23:59:59')";
  $sql .= " ORDER BY prio_act,first_mov ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Reporte Solicitudes por Fecha Administrador/Operador
/*--------------------------------------------------------------*/
function find_solrep_dateadm($start_date,$end_date){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
  $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
  $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,solu_act,a.fech_atend,cad_act,s.name_tipo";
  $sql  .=" FROM act_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
  $sql  .=" WHERE (a.active='1' and a.first_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " ORDER BY prio_act,first_mov ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Reporte Equipos por Fecha Administrador/Operador
/*--------------------------------------------------------------*/
function find_equipfilter($start_date,$end_date,$status){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $status    =  $db->escape($status);
  $sql  =" SELECT p.id AS '1025RGA',c.name_cat AS '4257RGA',k.name_mark AS '5782RGA',p.buy_price 'Precio Compra',";
   $sql  .=" g.name_mod AS '6971RGA',p.pro_ser AS '7818RGA',p.pro_des AS '11764RGA',p.quantity AS 'Cantidad-Remover',";
   $sql  .=" p.sale_price 'Precio Venta',f.file_des AS '12364RGA',";
   $sql  .=" s.name_sta AS '10358RGA',p.date,f.file_name AS '2048RGA',p.pro_code AS '3357RGA',u.name AS '12853RGA', u.user_dept AS '13742RGA', p.pro_stat ";
   $sql  .=" FROM products p";
   $sql  .=" LEFT JOIN categories c ON c.id = p.categorie_id";
   $sql  .=" LEFT JOIN media m ON m.id = p.media_id";
   $sql  .=" LEFT JOIN model f ON f.id = p.pro_mod";
   $sql  .=" LEFT JOIN mark k ON k.id = p.pro_mark";
   
   $sql  .=" LEFT JOIN status s ON s.id = p.pro_stat";
   $sql  .=" LEFT JOIN model g ON g.id = p.pro_mod";
   $sql  .=" LEFT JOIN users u ON u.id = p.pro_asign";
  $sql  .=" WHERE (p.active='1' and p.pro_stat='{$status}' and p.last_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " ORDER BY p.pro_code, p.last_mov ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Reporte Solicitudes de Captura por Fecha y Usuario
/*--------------------------------------------------------------*/
function find_solcaprep_dates($urank,$usfix,$uarea,$start_date,$end_date){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
  $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
  $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,a.us_assign,a.are_assign,s.name_tipo ";
  $sql  .=" FROM act_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
  $sql  .=" WHERE (a.solu_act IN ('4','5') AND a.us_assign = '{$usfix}' and a.are_assign ='{$uarea}' and a.active='1' and a.last_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " ORDER BY last_mov ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Reporte Solicitudes por Fecha Usuario Elevado
/*--------------------------------------------------------------*/
function find_solrep_dateselevado($area,$start_date,$end_date){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
  $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
  $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,solu_act,cad_act,s.name_tipo";
  $sql  .=" FROM act_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
  $sql  .=" WHERE (us_enc IN ('2','3') and us_are = '{$area}' and a.active='1' and a.first_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
  $sql .= " ORDER BY prio_act,first_mov ASC";
  return $db->query($sql);
}


/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Oficialia
/*--------------------------------------------------------------*/

function count_report_delivery_a($start_date,$end_date,$place){
  global $db;
  if(tableExists('rc_format_process'))
  {
    $sql    = "SELECT COUNT(id) AS total FROM rc_format_process WHERE (solu_ent IN ('4','5','10') AND pla_ent LIKE '{$place}' AND active='1' AND last_mov BETWEEN '{$start_date}' AND '{$end_date}')";
    $result = $db->query($sql);
    return($db->fetch_assoc($result));
  }
}

function count_report_format_one($start_date,$end_date,$format,$place){
  global $db;
  if(tableExists('rc_format_delivery'))
  {
    $sql    = "SELECT SUM(format_delive) AS total FROM rc_format_delivery WHERE (format_entr='{$format}' AND pla_entr LIKE '{$place}' AND can_del_pro='0' AND solu_entr IN ('4','5','10') AND active='1' AND last_mov BETWEEN '{$start_date}' AND '{$end_date}')";
    $result = $db->query($sql);
    return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion Vista formato 1
/*--------------------------------------------------------------*/

function count_report_format_1($id){
  global $db;
  $sql    =" SELECT SUM(format_delive) AS total ";
  $sql  .=" FROM rc_format_delivery ";
  $sql  .=" WHERE (format_entr='1' AND can_del_pro='0' AND solu_entr IN ('4','5','10') AND active='1' AND contr_sol='{$id}') ";
  return $db->query($sql);
}

function count_report_format_2($id){
  global $db;
  $sql    =" SELECT SUM(format_delive) AS total ";
  $sql  .=" FROM rc_format_delivery ";
  $sql  .=" WHERE (format_entr='2' AND can_del_pro='0' AND solu_entr IN ('4','5','10') AND active='1' AND contr_sol='{$id}') ";
  return $db->query($sql);
}

function count_report_format_3($id){
  global $db;
  $sql    =" SELECT SUM(format_delive) AS total ";
  $sql  .=" FROM rc_format_delivery ";
  $sql  .=" WHERE (format_entr='3' AND can_del_pro='0' AND solu_entr IN ('4','5','10') AND active='1' AND contr_sol='{$id}') ";
  return $db->query($sql);
}

function count_report_format_4($id){
  global $db;
  $sql    =" SELECT SUM(format_delive) AS total ";
  $sql  .=" FROM rc_format_delivery ";
  $sql  .=" WHERE (format_entr='4' AND can_del_pro='0' AND solu_entr IN ('4','5','10') AND active='1' AND contr_sol='{$id}') ";
  return $db->query($sql);
}

function count_report_format_5($id){
  global $db;
  $sql    =" SELECT SUM(format_delive) AS total ";
  $sql  .=" FROM rc_format_delivery ";
  $sql  .=" WHERE (format_entr='5' AND can_del_pro='0' AND solu_entr IN ('4','5','10') AND active='1' AND contr_sol='{$id}') ";
  return $db->query($sql);
}

function count_report_format_6($id){
  global $db;
  $sql    =" SELECT SUM(format_delive) AS total ";
  $sql  .=" FROM rc_format_delivery ";
  $sql  .=" WHERE (format_entr='6' AND can_del_pro='0' AND solu_entr IN ('4','5','10') AND active='1' AND contr_sol='{$id}') ";
  return $db->query($sql);
}

function count_report_format_7($id){
  global $db;
  $sql    =" SELECT SUM(format_delive) AS total ";
  $sql  .=" FROM rc_format_delivery ";
  $sql  .=" WHERE (format_entr='7' AND can_del_pro='0' AND solu_entr IN ('4','5','10') AND active='1' AND contr_sol='{$id}') ";
  return $db->query($sql);
}

function count_report_format_8($id){
  global $db;
  $sql    =" SELECT SUM(format_delive) AS total ";
  $sql  .=" FROM rc_format_delivery ";
  $sql  .=" WHERE (format_entr='8' AND can_del_pro='0' AND solu_entr IN ('4','5','10') AND active='1' AND contr_sol='{$id}') ";
  return $db->query($sql);
}

function count_report_format_t($id){
  global $db;
  $sql    =" SELECT SUM(format_delive) AS total ";
  $sql  .=" FROM rc_format_delivery ";
  $sql  .=" WHERE can_del_pro='0' AND contr_sol='{$id}'";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Reportes de entrega
/*--------------------------------------------------------------*/
function find_report_delivery_a($start_date,$end_date,$place){
  global $db;
  $sql    =" SELECT a.id,a.year_ent,a.mounth_ent,f.place,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli', a.ofi_ent,m.name,m.name AS 'munic' ";
  $sql  .=" ,g.name AS 'usasigmov',p.label_type AS 'label_priority', a.rep_ent,a.solu_ent,s.name_tipo,s.label_type,a.active,a.urank,e.name_tip,";
  $sql  .=" p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',a.us_add  ";
  $sql  .=" FROM rc_format_process a ";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_ent ";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add ";
  $sql  .=" LEFT JOIN users h ON h.id = a.us_atend ";
  $sql  .=" LEFT JOIN users i ON i.id = a.us_soli ";
  $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov ";
  $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_ent ";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_ent ";
  $sql  .=" LEFT JOIN rc_status_delivery s ON s.id = a.solu_ent ";
  $sql  .=" LEFT JOIN places f ON f.id = a.pla_ent ";
  $sql  .=" WHERE (a.solu_ent IN ('4','5','10') AND a.pla_ent LIKE '{$place}' AND a.active='1' AND a.last_mov BETWEEN '{$start_date}' AND '{$end_date}')";
  $sql .= " ORDER BY a.last_mov DESC,f.place ASC";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos Lugares
/*--------------------------------------------------------------*/
function find_place_active($x) {
  global $db;
  if(tableExists('rc_format_process'))
  {
    return find_by_sql("SELECT DISTINCT f.place,a.pla_ent,a.us_soli FROM rc_format_process a LEFT JOIN places f ON f.id = a.pla_ent ORDER BY f.place ASC");
  }
}

?>
