<?php
require_once('includes/load.php');

/*--------------------------------------------------------------*/
/* 
/*--------------------------------------------------------------*/
function join_32_table_o()
{
  global $db;
  $sql  =" SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',";
  $sql  .=" a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.us_add,a.first_mov,a.last_mov,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',a.fetch_delivery,a.pro_turn,a.pro_section";
  $sql  .=" FROM 32_pro_ord_inu a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.pro_mun";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.pro_solu";
  $sql  .=" WHERE (a.pro_solu IN ('1','6') AND a.active='1')";
  $sql  .=" ORDER BY first_mov DESC LIMIT 20;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* 
/*--------------------------------------------------------------*/
function join_32_table_c()
{
  global $db;
  $sql  =" SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',";
  $sql  .=" a.pro_death,a.pro_folio,a.pro_tip_mortuary,a.pro_cert,a.first_mov,a.last_mov,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',concat_ws(' ', i.name,i.ap_pat,i.ap_mat) AS 'usatend',a.us_attend,a.pro_turn,a.pro_section";
  $sql  .=" FROM 32_pro_ord_inu a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.pro_mun";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN users i ON i.id = a.us_attend";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.pro_solu";
  $sql  .=" WHERE (a.pro_solu IN ('4') AND a.active='1')";
  $sql  .=" ORDER BY a.last_mov Desc LIMIT 10;";
  return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
/*  Funcion Hoja 1 Equipo
/*--------------------------------------------------------------*/
function join_32_table_o_print($table,$id)
{
    global $db;
    $id = (int)$id;
    if(tableExists($table)){
    $sql = $db->query(
    "SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',
    m.name AS 'munic',a.pro_death,a.pro_name_pantheon,a.pro_mortuary,a.pro_tip_mortuary,a.pro_cert,a.first_mov,a.last_mov ,a.pro_price,a.fetch_delivery,a.pro_turn,a.pro_section,a.check_delivery
    FROM {$db->escape($table)} a
    LEFT JOIN municipality m ON m.id = a.pro_mun
    LEFT JOIN users u ON u.id = a.us_add
    LEFT JOIN status_sol s ON s.id = a.pro_solu
    WHERE (a.id='{$db->escape($id)}' AND a.pro_solu IN ('1','6') AND a.active='1') LIMIT 1");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
  }
}

function join_32_table_o2_print($table,$id)
{
    global $db;
    $id = (int)$id;
    if(tableExists($table)){
    $sql = $db->query(
    "SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',
    m.municipio AS 'munic', n.state_name AS 'state',a.pro_death,a.pro_name_pantheon,a.pro_mortuary,a.pro_tip_mortuary,a.pro_cert,a.first_mov,a.last_mov ,a.pro_price,a.fetch_delivery,a.pro_turn,a.pro_section,a.check_delivery
    FROM {$db->escape($table)} a
    LEFT JOIN state_municipality m ON m.id = a.pro_mun
    LEFT JOIN state n ON n.id = a.pro_state
    LEFT JOIN users u ON u.id = a.us_add
    LEFT JOIN status_sol s ON s.id = a.pro_solu
    WHERE (a.id='{$db->escape($id)}' AND a.pro_solu IN ('1','6') AND a.active='1') LIMIT 1");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
  }
}

function join_32_table_o3_print($table,$id)
{
    global $db;
    $id = (int)$id;
    if(tableExists($table)){
    $sql = $db->query(
    "SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',
    m.country_name AS 'state', n.estado AS 'pais',a.pro_death,a.pro_name_pantheon,a.pro_mortuary,a.pro_tip_mortuary,a.pro_cert,a.first_mov,a.last_mov ,a.pro_price,a.fetch_delivery,a.pro_turn,a.pro_section,a.check_delivery
    FROM {$db->escape($table)} a
    LEFT JOIN country m ON m.id = a.pro_mun
    LEFT JOIN 32_help_estado n ON n.id = a.pro_state
    LEFT JOIN users u ON u.id = a.us_add
    LEFT JOIN status_sol s ON s.id = a.pro_solu
    WHERE (a.id='{$db->escape($id)}' AND a.pro_solu IN ('1','6') AND a.active='1') LIMIT 1");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
  }
}


function log_register_32($table,$id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT * FROM {$db->escape($table)}
  WHERE (id='{$db->escape($id)}') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

function log_mirrow_32($data_0,$data_1,$data_2,$data_3,$data_4,$data_5,$data_6,$data_7,$data_8,$data_9,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22,$data_23,$data_24,$data_25,$data_26,$data_27,$data_28,$data_29,$data_30,$data_31,$data_32,$data_33,$data_34,$data_35,$data_36,$data_37,$data_38){
  global $db;
  $sql  = "INSERT INTO `32_pro_ord_inu_mod` (";
  $sql .="sub_edit,sub_id,pro_tip,pro_death,pro_type_procedure,pro_section,pro_turn,pro_nom,pro_apepat,pro_apemat,data_check_1,pro_nom_dif,pro_apepat_dif,pro_apemat_dif,pro_nom_fam,pro_apepat_fam,pro_apemat_fam,pro_parent_fam,pro_folio,pro_cert,pro_price,pro_mun,pro_mortuary,pro_tip_mortuary,pro_name_pantheon,pro_solu,us_add,us_mod,us_attend,urank,us_are,check_delivery,fetch_delivery,active,first_mov,attend_mov,mod_mov,mod_count,last_mov";
  $sql .=") VALUES (";
  $sql .=" '{$data_0}','{$data_1}','{$data_2}','{$data_3}','{$data_4}','{$data_5}','{$data_6}','{$data_7}','{$data_8}','{$data_9}','{$data_10}','{$data_11}','{$data_12}','{$data_13}','{$data_14}','{$data_15}','{$data_16}','{$data_17}','{$data_18}','{$data_19}','{$data_20}','{$data_21}','{$data_22}','{$data_23}','{$data_24}','{$data_25}','{$data_26}','{$data_27}','{$data_28}','{$data_29}','{$data_30}','{$data_31}','{$data_32}','{$data_33}','{$data_34}','{$data_35}','{$data_36}','{$data_37}','{$data_38}'";
  $sql .=")"; 
  return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
/*  Funcion Hoja 1 Equipo
/*--------------------------------------------------------------*/
function join_32_table_o_edit($table,$id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',a.pro_nom,a.pro_apemat,a.pro_apepat,concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif,a.pro_mun,
  m.name AS 'munic',a.pro_parent_fam,a.pro_name_pantheon,a.pro_mortuary,a.pro_tip_mortuary,a.pro_cert,a.first_mov,a.last_mov ,a.pro_price,a.pro_death,a.us_add,a.fetch_delivery,a.pro_turn,a.pro_section,a.check_delivery,a.pro_type_procedure,a.data_check_1,mod_count,us_attend,attend_mov,pro_folio
  FROM {$db->escape($table)} a
  LEFT JOIN municipality m ON m.id = a.pro_mun
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN status_sol s ON s.id = a.pro_solu
  WHERE (a.id='{$db->escape($id)}' AND a.pro_solu IN ('1','2','4','6') AND a.active='1') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

function join_32_table_o2_edit($table,$id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',a.pro_nom,a.pro_apemat,a.pro_apepat,concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif,a.pro_mun,
  m.municipio AS 'munic', n.state_name AS 'state', a.pro_state, a.pro_parent_fam,a.pro_name_pantheon,a.pro_mortuary,a.pro_tip_mortuary,a.pro_cert,a.first_mov,a.last_mov ,a.pro_price,a.pro_death,a.us_add,a.fetch_delivery,a.pro_turn,a.pro_section,a.check_delivery,a.pro_type_procedure,a.data_check_1,mod_count,us_attend,attend_mov,pro_folio
  FROM {$db->escape($table)} a
  LEFT JOIN state n ON n.id = a.pro_state 
  LEFT JOIN state_municipality m ON m.id = a.pro_mun
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN status_sol s ON s.id = a.pro_solu
  WHERE (a.id='{$db->escape($id)}' AND a.pro_solu IN ('1','2','4','6') AND a.active='1') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}
/*--------------------------------------------------------------*/
/*  Funcion Hoja 1 Equipo
/*--------------------------------------------------------------*/
function join_32_table_end_edit($table,$id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',a.pro_nom,a.pro_apemat,a.pro_apepat,concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif,a.pro_mun,
  a.pro_folio,m.name AS 'munic',a.pro_parent_fam,a.pro_name_pantheon,a.pro_mortuary,a.pro_tip_mortuary,a.pro_cert,a.first_mov,a.last_mov,a.pro_price,a.pro_death,a.mod_count,a.us_attend
  FROM {$db->escape($table)} a
  LEFT JOIN municipality m ON m.id = a.pro_mun
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN status_sol s ON s.id = a.pro_solu
  WHERE (a.id='{$db->escape($id)}' AND a.pro_solu IN ('4') AND a.active='1') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

/*--------------------------------------------------------------*/
/*  Funcion Hoja 1 Equipo
/*--------------------------------------------------------------*/
function join_32_table_view($table,$id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',a.pro_nom,a.pro_apemat,a.pro_apepat,concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif,a.pro_mun,
  m.name AS 'munic',a.pro_parent_fam,a.pro_name_pantheon,a.pro_mortuary,a.pro_tip_mortuary,a.pro_cert,a.first_mov,a.last_mov ,a.pro_price,a.us_add,a.pro_folio,a.fetch_delivery,a.pro_turn,a.pro_section,a.pro_type_procedure,a.pro_death
  FROM {$db->escape($table)} a
  LEFT JOIN municipality m ON m.id = a.pro_mun
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN status_sol s ON s.id = a.pro_solu
  WHERE (a.id='{$db->escape($id)}' AND a.active='1') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}

function join_32_table_view2($table,$id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',a.pro_nom,a.pro_apemat,a.pro_apepat,concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif,a.pro_mun,
  m.municipio AS 'munic', n.state_name AS 'state', a.pro_state, a.pro_parent_fam,a.pro_name_pantheon,a.pro_mortuary,a.pro_tip_mortuary,a.pro_cert,a.first_mov,a.last_mov ,a.pro_price,a.pro_death,a.us_add,a.fetch_delivery,a.pro_turn,a.pro_section,a.check_delivery,a.pro_type_procedure,a.data_check_1,mod_count,us_attend,attend_mov,pro_folio
  FROM {$db->escape($table)} a
  LEFT JOIN state n ON n.id = a.pro_state 
  LEFT JOIN state_municipality m ON m.id = a.pro_mun  
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN status_sol s ON s.id = a.pro_solu
  WHERE (a.id='{$db->escape($id)}' AND a.active='1') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}


/*--------------------------------------------------------------*/
/*  Funcion Hoja 1 Equipo
/*--------------------------------------------------------------*/
function view_log_edit_32($table,$id,$data_01,$data_02)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(
  "SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',a.pro_nom,a.pro_apemat,a.pro_apepat,concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif,a.pro_mun,
  m.name AS 'munic',a.pro_parent_fam,a.pro_name_pantheon,a.pro_mortuary,a.pro_tip_mortuary,a.pro_cert,a.first_mov,a.last_mov ,a.pro_price,a.us_add,a.pro_folio,a.fetch_delivery,a.pro_turn,a.pro_section,a.pro_type_procedure,a.pro_death,a.mod_mov,a.us_mod
  FROM {$db->escape($table)} a
  LEFT JOIN municipality m ON m.id = a.pro_mun
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN status_sol s ON s.id = a.pro_solu
  WHERE (a.sub_id='{$db->escape($id)}' AND a.last_mov='{$db->escape($data_01)}' AND sub_edit='{$db->escape($data_02)}' AND a.active='1') LIMIT 1");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
  }
}


/*--------------------------------------------------------------*/
/* Function para encontrar Solicitudes por Nombre
/*--------------------------------------------------------------*/

  function find_ord_by_name($sol_name){
  global $db;
  $nom_reg = remove_junk($db->escape($sol_name));
  $sql = "SELECT DISTINCT concat_ws(' ', a.pro_nom_dif, a.pro_apepat_dif, a.pro_apepat_dif) AS regname ";
  $sql .= " FROM 32_pro_ord_inu a";
  $sql .= " WHERE concat_ws(' ', a.pro_nom_dif, a.pro_apepat_dif, a.pro_apepat_dif) like '%$nom_reg%' LIMIT 5";
  $result = find_by_sql($sql);
  return $result;
}

/*--------------------------------------------------------------*/
/* Function for Finding all product info by product title
/* Request coming from ajax.php
/*--------------------------------------------------------------*/
  function find_all_order_info_by_name($title){
  global $db;
  $sql  = "SELECT a.id,concat_ws(' ', a.pro_nom_dif, a.pro_apepat_dif, a.pro_apepat_dif) AS regname,a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif,a.pro_cert,a.pro_folio,a.first_mov";
  $sql .= " FROM 32_pro_ord_inu a";
  $sql .= " WHERE concat_ws(' ', a.pro_nom_dif, a.pro_apepat_dif, a.pro_apepat_dif) like '%$title%'";
  $sql .=" LIMIT 20";
  return find_by_sql($sql);
}

function count_inhu_global($solu){
  global $db;
    $sql    = "SELECT COUNT(*) AS 'total' FROM 32_pro_ord_inu";
    $sql   .= " WHERE pro_solu='{$solu}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
}

function count_per_day_add($table){
  global $db;
  if(tableExists($table))
  {
    $fecha  = date('Y-m-d');
    $sql    = "SELECT COUNT(*) AS 'total' FROM ".$db->escape($table);
    $sql   .= " WHERE first_mov BETWEEN '{$fecha} 00:00:00' AND '{$fecha} 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_per_day_pending_fol($table){
  global $db;
  if(tableExists($table))
  {
    $fecha  = date('Y-m-d');
    $sql    = "SELECT COUNT(*) AS 'total' FROM ".$db->escape($table);
    $sql   .= " WHERE pro_solu IN ('1','6') AND first_mov BETWEEN '{$fecha} 00:00:00' AND '{$fecha} 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_per_day_aggregate_fol($table){
  global $db;
  if(tableExists($table))
  {
    $fecha  = date('Y-m-d');
    $sql    = "SELECT COUNT(*) AS 'total' FROM ".$db->escape($table);
    $sql   .= " WHERE pro_solu IN ('4') AND first_mov BETWEEN '{$fecha} 00:00:00' AND '{$fecha} 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_per_month_add($table){
  global $db;
  if(tableExists($table))
  {
    $fecha = date('Y-m');
    $sql    = "SELECT COUNT(*) AS 'total' FROM ".$db->escape($table);
    $sql .= " WHERE first_mov BETWEEN '{$fecha}-01 00:00:00' AND '{$fecha}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_per_month_pending_fol($table){
  global $db;
  if(tableExists($table))
  {
    $fecha = date('Y-m');
    $sql    = "SELECT COUNT(*) AS 'total' FROM ".$db->escape($table);
    $sql .= " WHERE pro_solu IN ('1','6') AND first_mov BETWEEN '{$fecha}-01 00:00:00' AND '{$fecha}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_per_month_aggregate_fol($table){
  global $db;
  if(tableExists($table))
  {
    $fecha = date('Y-m');
    $sql    = "SELECT COUNT(*) AS 'total' FROM ".$db->escape($table);
    $sql .= " WHERE pro_solu IN ('4') AND first_mov BETWEEN '{$fecha}-01 00:00:00' AND '{$fecha}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Function para encontrar Solicitudes por Nombre fns.php
/*--------------------------------------------------------------*/
function find_ord_by_cert($sol_name){
  global $db;
  $ser_pro = remove_junk($db->escape($sol_name));
  $sql = "SELECT * ";
  $sql .= " FROM 32_pro_ord_inu a";
  $sql .= " WHERE a.pro_cert like '%$ser_pro%' LIMIT 5";
  $result = find_by_sql($sql);
  return $result;
}

/*--------------------------------------------------------------*/
/* Function for Finding all product info by product title
/* Request coming from fns.php
/*--------------------------------------------------------------*/
function find_all_ord_info_by_cert($code){
  global $db;
  $sql  = "SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.pro_folio,a.pro_solu,a.us_add,a.first_mov,a.last_mov,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',concat_ws(' ', i.name,i.ap_pat,i.ap_mat) AS 'usatend',a.us_attend,a.attend_mov,a.fetch_delivery";
  $sql .= " FROM 32_pro_ord_inu a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.pro_mun";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN users i ON i.id = a.us_attend";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.pro_solu";
  $sql .= " WHERE a.pro_cert ='{$code}'";
  $sql .=" LIMIT 10";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Reporte
/*--------------------------------------------------------------*/

function find_user_for_report_inhuma($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE (user_dept IN ('32') AND status='1' and active='1') ORDER BY name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos en equipos Agregados (543)
/*--------------------------------------------------------------*/

function count_by_inhuma_add($date1,$date2,$us_add,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_add='{$us_add}' and active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_inhuma_add_b($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos en equipos Agregados (543)
/*--------------------------------------------------------------*/

function count_by_inhuma_atend($date1,$date2,$us_attend,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_attend='{$us_attend}' and active='1' and last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}


/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos en equipos Agregados (32-report_user_vista_b)
/*--------------------------------------------------------------*/

function count_by_total($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_0($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='0' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_0_1($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='0' AND pro_death='1' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_0_2($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='0' AND pro_death='2' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_0_3($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='0' AND pro_death='3' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_1($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_death < 5 and pro_type_procedure='1' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_1_1($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='1' AND pro_death='1' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_1_2($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='1' AND pro_death='2' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_1_3($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='1' AND pro_death='3' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_2($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE (pro_type_procedure='1' OR pro_type_procedure='3') AND (pro_death = '5' or pro_death = '6') AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_2_1($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='2' AND pro_death='1' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_2_2($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='1' AND (pro_death='5' or pro_death='6') AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_2_3($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='2' AND pro_death='3' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_3($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='3' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_3_1($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='3' AND pro_death='1' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_3_2($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='3' AND pro_death='2' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_3_3($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='3' AND pro_death='3' AND active='1' and first_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}





function count_by_total_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1' AND pro_solu IN ('4') AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_0_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='0' AND active='1' AND pro_solu='4' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_0_1_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='0' AND pro_death='1' AND active='1' AND pro_solu='4' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_0_2_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='0' AND pro_death='2' AND active='1' AND pro_solu='4' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_1_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_death != '5' and pro_type_procedure='1' AND active='1' AND pro_solu='4' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}


function count_by_type_1_1_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='1' AND pro_death='1' AND active='1' AND pro_solu='4' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_1_2_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='1' AND pro_death='2' AND active='1' AND pro_solu='4' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}


function count_by_type_2_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE (pro_type_procedure='1' OR pro_type_procedure='3') AND (pro_death = '5' OR pro_death = '6') AND active='1' AND pro_solu='4' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_2_1_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='2' AND pro_death='1' AND active='1' AND pro_solu='4' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_2_2_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='1' AND pro_death='5' AND active='1' AND pro_solu='4' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_3_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='3' AND active='1' AND pro_solu='4' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_3_1_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='3' AND pro_death='1' AND active='1' AND pro_solu='4' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_type_3_2_end($date1,$date2,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE pro_type_procedure='3' AND pro_death='2' AND active='1' AND pro_solu='4' AND last_mov BETWEEN '{$date1}' AND '{$date2}'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/*  filter_product_b
/*--------------------------------------------------------------*/
function find_32_filter_b($data_1,$data_2,$data_3,$data_4){
  global $db;
  $sql =" SELECT * FROM 32_pro_ord_inu p WHERE (p.pro_cert LIKE '{$data_4}' OR p.pro_folio LIKE '{$data_4}') AND (p.pro_nom LIKE '{$data_1}' OR p.pro_nom_dif LIKE '{$data_1}') AND (p.pro_apepat LIKE '{$data_2}' OR p.pro_apepat_dif LIKE '{$data_2}') AND (p.pro_apemat LIKE '{$data_3}' OR p.pro_apemat_dif LIKE '{$data_3}') LIMIT 30";
  return $db->query($sql);
  }


/*--------------------------------------------------------------*/
/*  Conteo
/*--------------------------------------------------------------*/
  function count_32_find_filter_b($data_1,$data_2,$data_3,$data_4) {
    global $db;
    $sql  ="SELECT COUNT(*) FROM 32_pro_ord_inu p WHERE (p.pro_cert LIKE '{$data_4}' OR p.pro_folio LIKE '{$data_4}') AND (p.pro_nom LIKE '{$data_1}' OR p.pro_nom_dif LIKE '{$data_1}' OR p.pro_cert LIKE '{$data_1}') AND (p.pro_apepat LIKE '{$data_2}' OR p.pro_apepat_dif LIKE '{$data_2}') AND (p.pro_apemat LIKE '{$data_3}' OR p.pro_apemat_dif LIKE '{$data_3}') LIMIT 30;";
    return find_by_sql($sql);
  }






































/*--------------------------------------------------------------*/
  /* Funcion de Reportes por Fecha (Mes) Administrador/Operador y Usuario (Completo)
  /*--------------------------------------------------------------*/
  function find_report_data_inhuma_open_print($date1,$date2,$us_assign){
    global $db;
    $date1  = date("Y-m-d", strtotime($date1));
    $date2    = date("Y-m-d", strtotime($date2));
    $sql  =" SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',";
    $sql  .=" a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.us_add,a.first_mov,a.last_mov";
    $sql  .=" FROM 32_pro_ord_inu a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.pro_mun";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.pro_solu";
    $sql  .=" WHERE (a.active='1' AND a.us_add='{$us_assign}' AND a.first_mov BETWEEN '{$date1} 00:00:00' AND '{$date2} 23:59:59')";
    $sql  .=" ORDER BY a.first_mov DESC;";
    return $db->query($sql);
  }

  function find_report_data_inhuma_open_print_b($date1,$date2){
    global $db;
    $date1  = date("Y-m-d", strtotime($date1));
    $date2  = date("Y-m-d", strtotime($date2));
    $sql    =" SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',";
    $sql   .=" a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.us_add,a.first_mov,a.last_mov,a.pro_type_procedure,a.pro_folio";
    $sql   .=" FROM 32_pro_ord_inu a";
    $sql   .=" LEFT JOIN municipality m ON m.id = a.pro_mun";
    $sql   .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql   .=" LEFT JOIN status_sol s ON s.id = a.pro_solu";
    $sql   .=" WHERE (a.active='1' AND a.first_mov BETWEEN '{$date1} 00:00:00' AND '{$date2} 23:59:59')";
    $sql   .=" ORDER BY a.first_mov DESC;";
    return $db->query($sql);
  }

/*--------------------------------------------------------------*/
/* Funcion de Reportes por Fecha (Mes) Administrador/Operador y Usuario (Completo)
/*--------------------------------------------------------------*/
  function find_report_data_inhuma_atend_print($date1,$date2,$us_assign){
    global $db;
    $date1  = date("Y-m-d", strtotime($date1));
    $date2    = date("Y-m-d", strtotime($date2));
    $sql  =" SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',";
    $sql  .=" a.pro_folio,a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.us_add,a.first_mov,a.last_mov";
    $sql  .=" FROM 32_pro_ord_inu a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.pro_mun";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.pro_solu";
    $sql  .=" WHERE (a.active='1' AND a.us_attend='{$us_assign}' AND a.first_mov BETWEEN '{$date1} 00:00:00' AND '{$date2} 23:59:59')";
    $sql  .=" ORDER BY a.last_mov DESC;";
    return $db->query($sql);
}

function auto_turn(){
  global $db;
    $fecha  = date('Y-m-d');
    $sql    = " SELECT MAX(pro_turn) AS 'pro_turn' FROM 32_pro_ord_inu";
    $sql   .= " WHERE first_mov BETWEEN '{$fecha} 00:00:00' AND '{$fecha} 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
}

function grafic_def_1($date_def){
  global $db;
    $date_def  = date("Y-m", strtotime($date_def));
    $sql    = " SELECT COUNT(*) AS 'data_mouth' FROM 32_pro_ord_inu";
    $sql   .= " WHERE first_mov BETWEEN '{$date_def}-01 00:00:00' AND '{$date_def}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
}

function grafic_def_2($date_def_1,$date_def_2){
  global $db;
    $date_def_1  = date("Y-m-d", strtotime($date_def_1));
    $date_def_2  = date("Y-m-d", strtotime($date_def_2));
    $sql    = " SELECT COUNT(*) AS 'data_mouth' FROM 32_pro_ord_inu";
    $sql   .= " WHERE first_mov BETWEEN '{$date_def_1} 00:00:00' AND '{$date_def_2} 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
}


/*--------------------------------------------------------------*/
 /* Log Solicitud Captura Nacimiento
 /*--------------------------------------------------------------*/
 function log_edit_32($id,$us_add,$us_mov,$count,$date_01,$date_02,$us_attend,$fetch_attend){
  global $db;
  $sql  = "INSERT INTO `32_log_edit` (";
  $sql .="sub_id,us_add,us_mod,mod_count,first_mov,last_mov,us_attend,attend_mov";
  $sql .=") VALUES (";
  $sql .="'{$id}','{$us_add}','{$us_mov}','{$count}','{$date_01}','{$date_02}','{$us_attend}','{$fetch_attend}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

 function find_allMunicipios(){
  global $db;
  $sql  = "SELECT id,id_estado,municipio FROM state_municipality ORDER BY municipio ASC";
  return find_by_sql($sql);
}

 function find_allMunicipios_where(){
  global $db;
  $sql  = "SELECT id, id_estado, municipio FROM state_municipality WHERE id_estado = $id" ;
  return find_by_sql($sql);
}

 function get_32_help_estado_new(){
  global $db;
  $sql  = "SELECT * FROM 32_help_estado
            ORDER BY id DESC 
            LIMIT 1;";   
  return find_by_sql($sql);
}

 function find_estado_32_help_estado($id){
  global $db;
  $sql  = "SELECT estado FROM 32_help_estado
            where id = {$id}";   
  return find_by_sql($sql);
}

?>