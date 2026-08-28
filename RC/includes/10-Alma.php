<?php
require_once('includes/load.php');

function prueba()
  {
    global $db;
    $sql ="show full columns from rc_status_format";
    return find_by_sql($sql);
  }


function control_box_1()
{
  global $db;
  $sql ="SELECT a.box_entr,f.format_name,SUM(DISTINCT(a.format_delive)) AS 'sumbox' ";
  $sql .="From rc_format_delivery a ";
  $sql .="LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
  $sql .="WHERE a.format_entr='1' ";
  $sql .="Group by a.box_entr ASC;";
  return find_by_sql($sql);
}

function control_box_2()
{
  global $db;
  $sql ="SELECT a.box_entr,f.format_name,SUM(DISTINCT(a.format_delive)) AS 'sumbox' ";
  $sql .="From rc_format_delivery a ";
  $sql .="LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
  $sql .="WHERE a.format_entr='2' ";
  $sql .="Group by a.box_entr ASC;";
  return find_by_sql($sql);
}

function control_box_3()
{
  global $db;
  $sql ="SELECT a.box_entr,f.format_name,SUM(DISTINCT(a.format_delive)) AS 'sumbox' ";
  $sql .="From rc_format_delivery a ";
  $sql .="LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
  $sql .="WHERE a.format_entr='3' ";
  $sql .="Group by a.box_entr ASC;";
  return find_by_sql($sql);
}

function control_box_4()
{
  global $db;
  $sql ="SELECT a.box_entr,f.format_name,SUM(DISTINCT(a.format_delive)) AS 'sumbox' ";
  $sql .="From rc_format_delivery a ";
  $sql .="LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
  $sql .="WHERE a.format_entr='4' ";
  $sql .="Group by a.box_entr ASC;";
  return find_by_sql($sql);
}

function control_box_5()
{
  global $db;
  $sql ="SELECT a.box_entr,f.format_name,SUM(DISTINCT(a.format_delive)) AS 'sumbox' ";
  $sql .="From rc_format_delivery a ";
  $sql .="LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
  $sql .="WHERE a.format_entr='5' ";
  $sql .="Group by a.box_entr ASC;";
  return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
 /* Log Equipo
 /*--------------------------------------------------------------*/
 function log_alm($page,$table,$name_log,$a_id,$date,$log_data,$usermod,$solu,$f_mov,$code_dat){
  global $db;
  $sql  = "INSERT INTO rc_log_alm (";
  $sql .=" id_code,table_log,name_log,name_gene,last_log,us_log,solu_entr,first_mov_data,page_log,code_dat";
  $sql .=") VALUES (";
  $sql .=" '{$a_id}','{$table}','{$name_log}','{$log_data}','{$date}','{$usermod}','{$solu}','{$f_mov}','{$page}','{$code_dat}'";
  $sql .=")"; 
  return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
 /* Insert rc_format_oficialia
 /*--------------------------------------------------------------*/
 function add_data_ofi($X){
  global $db;
  $sql  = "INSERT INTO rc_format_oficialia (";
  $sql .=" id_rcfp,tip_ent,mounth_ent,year_ent,ofi_ent,mun_ent,pla_ent,delivery_tot,delivery_norm,delivery_abnorm,rep_ent,solu_ent,det_sol_prev,det_sol_ent,fech_atend,prio_ent,tip_enc,us_add,us_soli,us_enc,us_mod,us_atend,urank,us_are,us_assign_mov,firm_ent,active,first_mov,us_edit_delivery,fech_edit_mov,assign_mov,last_mov";
  $sql .=") VALUES (";
  $sql .=" '{$_1}','{$_2}','{$_3}','{$_4}','{$_5}','{$_6}','{$_7}','{$_8}','{$_9}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Grafica Cajas - Formatos (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
  function grafic_box($form)
  {
    global $db;
    $sql ="SELECT f.format_name AS 'tipo',SUM(b.box_pza) AS 'cajas',
    SUM(b.tot_alm) AS 'Formatos'
    FROM `rc_alm_box` b
    LEFT JOIN rc_alm_form f ON f.id = b.format_alm
    WHERE format_alm = '{$db->escape($form)}'
    GROUP BY format_alm;";
    return find_by_sql($sql);
  }

/*--------------------------------------------------------------*/
/* Grafica Cajas - Formatos (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function grafic_format_t()
{
  global $db;
  $sql ="SELECT f.format_name,SUM(b.tot_alm) AS 'Total',color_type
          FROM rc_alm_box b
          LEFT JOIN rc_alm_form f ON f.id = b.format_alm
          WHERE b.active='1'
          GROUP BY format_alm;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Grafica Cajas - Formatos (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function grafic_format_p()
{
  global $db;
  $sql ="SELECT f.format_name,SUM(b.box_cont_sec) AS 'Total',color_type
          FROM rc_alm_box b
          LEFT JOIN rc_alm_form f ON f.id = b.format_alm
          WHERE (b.solu_alm IN ('2') AND b.active='1')
          GROUP BY format_alm;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Grafica Cajas - Formatos (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function grafic_box_p()
{
  global $db;
  $sql ="SELECT f.format_name,SUM(b.box_pza) AS 'Total',color_type
          FROM rc_alm_box b
          LEFT JOIN rc_alm_form f ON f.id = b.format_alm
          WHERE (b.solu_alm IN ('2') AND b.active='1')
          GROUP BY format_alm;";
  return find_by_sql($sql);
}

/*----------Filtro Agregar Lote--------------
/*--------------------------------------------------------------------------------------------------------------------------------------------------------

/*--------------------------------------------------------------*/
/* Funcion Total de cajas ingresadas de Remesa
/*--------------------------------------------------------------*/
function secure_form_ar_5($form) {
  global $db;
  $sql  ="SELECT format_cant FROM `rc_alm_form` WHERE id='$form'; ";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Total de cajas ingresadas de Remesa para 10-add_rem
/*--------------------------------------------------------------*/
//function secure_alm_5_ar_a($ran1,$cant_form,$form) {
  //global $db;
  //$sql  ="SELECT * FROM `rc_alm_rem` WHERE ra1_alm >'$ran1'-'$cant_form'  AND ra2_alm < '$ran1'+'$cant_form'  AND format_alm='$form' ORDER BY 'ra1_alm' ASC; ";
  //return find_by_sql($sql);
//}

function secure_alm_5_ar_a($ran1,$ran2,$cant_form,$form) {
  global $db;
  $sql  ="SELECT * FROM `rc_alm_rem` WHERE (solu_alm IN ('1','2','3','4') AND ra1_alm BETWEEN '$ran1' AND '$ran2' AND format_alm='$form' AND active='1') ORDER BY 'ra1_alm' ASC; ";
  return find_by_sql($sql);
}

function secure_format_report($ran1,$ran2,$form) {
  global $db;
  $sql  ="SELECT * FROM `rc_format_delivery_abn` WHERE (solu_entr IN ('1','2','3','4') AND ra1_entr BETWEEN '$ran1' AND '$ran2' AND format_entr='$form') ORDER BY 'ra1_entr' ASC; ";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Total de cajas ingresadas de Remesa
/*--------------------------------------------------------------*/
//function secure_alm_5_ar_b($ran2,$cant_form ,$form) {
  //global $db;
  //$sql  ="SELECT * FROM `rc_alm_rem` WHERE ra1_alm >'$ran2'-'$cant_form'  AND ra2_alm < '$ran2'+'$cant_form'  AND format_alm='$form' ORDER BY 'ra1_alm' ASC; ";
  //return find_by_sql($sql);
//}


function secure_alm_5_ar_b($ran1,$ran2,$cant_form,$form) {
  global $db;
  $sql  ="SELECT * FROM `rc_alm_rem` WHERE (solu_alm IN ('1','2','3','4') AND ra2_alm BETWEEN '$ran1' AND '$ran2' AND format_alm='$form' AND active='1') ORDER BY 'ra1_alm' ASC; ";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------------------------------------------------------------------------------------------------

XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
/*--------------------------------------------------------------*/
  /* Funcion LLamar Encargado de Area
  /*--------------------------------------------------------------*/
  function inf_enc_place($place){
    global $db;
    $sql  =" SELECT concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'usenc'";
    $sql  .=" FROM places a";
    $sql  .=" LEFT JOIN users i ON i.id = a.pla_resp";
    $sql  .=" WHERE (a.id='{$place}' AND a.active='1')";
    $sql  .=" ORDER BY place ASC;";
    return find_by_sql($sql);
  }

/*--------------------------------------------------------------*/
/* Funcion Conteo de Formatos
/*--------------------------------------------------------------*/
function view_form_all($form) {
  global $db;
  $sql  ="SELECT a.format_name,a.id,a.btn_type
  FROM `rc_alm_form` a 
  WHERE a.active='1'
  ORDER BY a.id ASC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo de Formatos
/*--------------------------------------------------------------*/
function view_form_1($form) {
  global $db;
  $sql  ="SELECT a.format_name,a.id,a.btn_type
  FROM `rc_alm_form` a 
  WHERE a.active='1' AND a.format_intern='$form'
  ORDER BY a.id ASC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Funcion View Format One
/*--------------------------------------------------------------*/
function view_data_sol_form($sef)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("SELECT a.id,a.year_ent,a.mounth_ent,a.pla_ent,f.place,a.ofi_ent,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',
  m.name AS 'munic',a.mun_ent,g.name AS 'usasigmov',a.rep_ent,a.solu_ent,s.name_tipo,a.active,a.urank,
  e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',us_add,us_soli
  FROM rc_format_process a
  LEFT JOIN municipality m ON m.id = a.mun_ent
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN users h ON h.id = a.us_atend
  LEFT JOIN users i ON i.id = a.us_soli
  LEFT JOIN users g ON g.id = a.us_assign_mov
  LEFT JOIN tip_sup e ON e.id = a.tip_ent
  LEFT JOIN priority p ON p.id = a.prio_ent
  LEFT JOIN status_sol s ON s.id = a.solu_ent
  LEFT JOIN places f ON f.id = a.pla_ent
  WHERE a.id='{$db->escape($sef)}' AND a.active='1' LIMIT 0,1;
  ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}


/*--------------------------------------------------------------*/
/* Ver los Datos para Entregas (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function view_data_form_1($form)
  {
    global $db;
    $id = (int)$id;
    if(tableExists($table)){
    $sql = $db->query("SELECT a.id,a.rem_alm,a.year_alm,a.mounth_alm,f.place,a.box_ord,a.box_cont_sec,a.format_alm,
    a.ofi_alm,m.name,m.name AS 'munic',a.box_alm,a.ra1_alm,a.ra2_alm,a.tot_alm,
    a.solu_alm,s.name_tipo,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov
    FROM rc_alm_box a
    LEFT JOIN municipality m ON m.id = a.mun_alm
    LEFT JOIN users u ON u.id = a.us_add
    LEFT JOIN status_sol s ON s.id = a.solu_alm
    LEFT JOIN places f ON f.id = a.pla_alm
    WHERE a.format_alm ='{$db->escape($form)}' AND a.active='1'
    ORDER BY a.ra1_alm ASC LIMIT 0,1;");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
  }
  }

/*--------------------------------------------------------------*/
/* Ver los Datos para Entregas (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function view_data_form_2($form)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("SELECT a.id,a.rem_alm,a.year_alm,a.mounth_alm,f.place,a.box_ord,a.box_cont_sec,a.format_alm,
  a.ofi_alm,m.name,m.name AS 'munic',a.box_alm,a.ra1_alm,a.ra2_alm,a.tot_alm,
  a.solu_alm,s.name_tipo,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov
  FROM rc_alm_box a
  LEFT JOIN municipality m ON m.id = a.mun_alm
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN status_sol s ON s.id = a.solu_alm
  LEFT JOIN places f ON f.id = a.pla_alm
  WHERE a.format_alm ='{$db->escape($form)}' AND a.solu_alm='2' AND a.active='1'
  ORDER BY a.ra1_alm ASC LIMIT 0,1;");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}

/*--------------------------------------------------------------*/
  /* Ver los Datos para Entregas (Nota: Codigo Visible para Incertar)
  /*--------------------------------------------------------------*/
  function view_data_form_3($form){
    global $db;
    $id = (int)$id;
    if(tableExists($table)){
    $sql = $db->query("SELECT * FROM rc_format_delivery
    WHERE format_entr ='{$db->escape($form)}' AND can_del_pro='0' AND active='1'
    ORDER BY box_cont_sec ASC LIMIT 0,1;");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
    }
  }

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos Lugares
/*--------------------------------------------------------------*/
function find_all_place_active_ofi($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE pla_ofi_ubi='1' AND active='1' ORDER BY place ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Solo Oficiales
/*--------------------------------------------------------------*/
function find_all_ofi_active($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE user_carg='2' AND active='1' ORDER BY name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos Lugares
/*--------------------------------------------------------------*/
function find_user_place_active_ofi($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE pla_ofi_ubi='1' AND active='1' ORDER BY place ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Lugar
/*--------------------------------------------------------------*/
function format_inf($id){
  global $db;
  $sql  =" SELECT f.id,f.format_cant,f.panel_type";
 $sql  .=" FROM `rc_alm_form` f WHERE f.id='{$db->escape($id)}' ORDER BY f.id ASC";
 return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Funcion View Data 10-entrega_formato (Muestra en Pantalla)
/*--------------------------------------------------------------*/
  function format_detail($id){
    global $db;
    $id = (int)$id;
    if(tableExists($table)){
    $sql = $db->query("SELECT f.id,f.format_name,f.format_cant,f.format_min,f.format_max,f.panel_type FROM `rc_alm_form` f WHERE f.id='{$db->escape($id)}' ORDER BY f.id ASC;");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
    }
  }

/*--------------------------------------------------------------*/
/*  Funcion View Data 10-add_rem_formato (Codigo Para Incertar)
/*--------------------------------------------------------------*/
function format_detail_incert($id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("SELECT f.id,f.format_name,f.format_cant,f.panel_type FROM `rc_alm_form` f
  WHERE f.id='{$db->escape($id)}' and f.active='1' LIMIT 1 ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}


/*--------------------------------------------------------------*/
/* Function Actualizar Formatos de enrega sobre la solicitud
/*--------------------------------------------------------------*/

function rem_box_update($id,$useradd,$date)
{
  global $db;
    $sql = "UPDATE rc_alm_rem SET ";
    $sql .= " solu_alm = '2',active = '1',us_end_box='{$db->escape($useradd)}',last_mov='{$db->escape($date)}',fech_end_box='{$db->escape($date)}'";
    $sql .= " WHERE id= '{$db->escape($id)}'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}

function box_update($id,$useradd,$x)
{
  $date = make_date();
  global $db;
    $sql = "UPDATE rc_alm_box SET ";
    $sql .= " solu_alm = '2',active = '1',us_end_box='{$db->escape($useradd)}',last_mov='{$db->escape($date)}',fech_end_box='{$db->escape($date)}'";
    $sql .= " WHERE rem_alm= '{$db->escape($id)}' AND solu_alm='1'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}

function box_update_reme_edit($ord_alm,$id,$edit)
{
  $date = make_date();
  global $db;
    $sql = "UPDATE rc_alm_box SET";
    $sql .= " box_ord='{$db->escape($ord_alm)}',edit_alm_rem='{$db->escape($edit)}',active = '1',last_mov='{$db->escape($date)}'";
    $sql .= " WHERE rem_alm= '{$db->escape($id)}' AND solu_alm='1'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}

function box_update_reme_cancel($id)
{
  $date = make_date();
  global $db;
    $sql = "UPDATE rc_alm_box SET";
    $sql .= " solu_alm='5',active = '1',last_mov='{$db->escape($date)}'";
    $sql .= " WHERE rem_alm= '{$db->escape($id)}' AND solu_alm='1'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}

function box_update_delivery($id,$ra1_sec,$box_sec)
{
  $date = make_date();
  global $db;
    $sql = "UPDATE rc_alm_box SET ";
    $sql .= " ra1_alm_sec='{$db->escape($ra1_sec)}',box_cont_sec='{$db->escape($box_sec)}',fech_upd_delivery='{$db->escape($date)}'";
    $sql .= " WHERE id= '{$db->escape($id)}'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}

function box_update_empty($id,$ra1_sec,$box_sec,$user,$stat)
{
  $date = make_date();
  global $db;
    $sql = "UPDATE rc_alm_box SET ";
    $sql .= " ra1_alm_sec='{$db->escape($ra1_sec)}',box_cont_sec='{$db->escape($box_sec)}',us_empty_box='{$db->escape($user)}',solu_alm='{$db->escape($stat)}',fetch_empty_box='{$db->escape($date)}'";
    $sql .= " WHERE id= '{$db->escape($id)}'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}


function delivery_soli_update($a_id,$pla_ent,$a_ofi,$a_mun,$usermod,$ussoli,$urank,$area,$date)
{
  global $db;
    $sql = "UPDATE rc_format_delivery SET ";
    $sql .= " ofi_entr='{$db->escape($a_ofi)}',mun_entr='{$db->escape($a_mun)}',pla_entr='{$db->escape($pla_ent)}',us_soli='{$db->escape($ussoli)}',urank='{$db->escape($urank)}',us_are='{$db->escape($area)}',active = '1',last_mov='{$db->escape($date)}',us_edit_delivery='{$db->escape($usermod)}',fech_edit_mov='{$db->escape($date)}'";
    $sql .= " WHERE contr_sol= '{$db->escape($a_id)}'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}



function cancel_delivery_update($id,$fcount,$rangcon,$boxcon,$date)
{
  global $db;
    $sql = "UPDATE rc_alm_box SET ";
    $sql .= " box_cont_sec='{$db->escape($boxcon)}',ra1_alm_sec= '{$db->escape($rangcon)}',fetch_cancel_mov= '{$db->escape($date)}',solu_alm='2'";
    $sql .= " WHERE id= '{$db->escape($id)}' AND box_cont_sec= '{$db->escape($fcount)}'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}

function cancel_format_report_update($id,$user,$date)
{
  global $db;
    $sql = "UPDATE rc_format_delivery_abn SET ";
    $sql .= " can_del_pro ='1',descrip_cancel ='Cancelado por Usuario junto con lote.',solu_entr='5',us_cancel='{$user}',cancel_mov = '{$date}'";
    $sql .= " WHERE contr_deli='{$id}' AND solu_entr='1'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}

/*-----Funcion Actualizacion 10-assign_forms-----  */
function update_delivery_data($id,$sup_est,$us_afm)
{
  $date = make_date();
  global $db;
    $sql = "UPDATE rc_format_delivery SET ";
    $sql .= " solu_entr='{$db->escape($sup_est)}',us_assign_f_mov='{$db->escape($us_afm)}',us_assign_f_mov='{$db->escape($us_afm)}',assign_form_mov='{$db->escape($date)}'";
    $sql .= " WHERE contr_sol= '{$db->escape($id)}'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}





function update_delivery_to_receipt($id,$date,$us_afm)
{
  $date = make_date();
  global $db;
    $sql = "UPDATE rc_format_process SET ";
    $sql .= " solu_ent='8',us_recei_mov='{$db->escape($us_afm)}',fech_recei_mov='{$db->escape($date)}'";
    $sql .= " WHERE id= '{$db->escape($id)}'";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}







/*--------------------------------------------------------------*/
/* Funcion Conteo de Cajas Completas
/*--------------------------------------------------------------*/
function count_box_total_1($stat) {
  global $db;
  $sql  ="SELECT SUM(box_tot) AS 'totbox' FROM `rc_alm_rem` WHERE solu_alm='{$db->escape($stat)}' ORDER BY `id` ASC";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo de Cajas Completas
/*--------------------------------------------------------------*/
function count_box_incomplet() {
  global $db;
  $sql  ="SELECT SUM(box_pza) AS 'totbox' FROM `rc_alm_box` WHERE (solu_alm IN ('2','4') AND active='1') ORDER BY `id` ASC";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo de Cajas Completas
/*--------------------------------------------------------------*/
function count_box_total_2($stat) {
  global $db;
  $sql  ="SELECT SUM(box_pza) AS 'totbox' FROM `rc_alm_box` WHERE solu_alm='{$db->escape($stat)}' ORDER BY `id` ASC";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo de Formatos
/*--------------------------------------------------------------*/
function count_format_total() {
  global $db;
  $sql  ="SELECT f.format_name,SUM(r.format_cant) AS sform
  FROM rc_alm_rem r 
  LEFT JOIN rc_alm_form f ON f.id = r.format_alm 
  WHERE solu_alm='4'
  GROUP BY f.format_name 
  ORDER BY r.id ASC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo de Formatos
/*--------------------------------------------------------------*/
function count_box_total() {
  global $db;
  $sql  ="SELECT SUM(box_pza) AS 'totbox'
  FROM rc_alm_box r 
  LEFT JOIN rc_alm_form f ON f.id = r.format_alm 
  WHERE (r.solu_alm IN ('2','4') AND r.active='1')
  GROUP BY f.format_name 
  ORDER BY r.id ASC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo de Formatos
/*--------------------------------------------------------------*/
function count_box_new() {
  global $db;
  $sql  ="SELECT f.format_name,SUM(r.format_cant) AS sform
  FROM rc_alm_rem r 
  LEFT JOIN rc_alm_form f ON f.id = r.format_alm 
  WHERE solu_alm='4'
  GROUP BY f.format_name 
  ORDER BY r.id ASC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Total de cajas ingresadas de Remesa
/*--------------------------------------------------------------*/
function count_box_alm($here) {
  global $db;
  $sql  ="SELECT COUNT(*),sum(box_cont_sec) AS `totform` FROM `rc_alm_box` WHERE rem_alm ='$here' AND active='1' LIMIT 1 ";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Total de cajas ingresadas de Remesa
/*--------------------------------------------------------------*/
function secure_rem_alm($here) {
  global $db;
  $sql  ="SELECT * FROM `rc_alm_rem` WHERE (solu_alm IN ('1','2','3','4') AND id ='$here') LIMIT 1 ";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Total de cajas ingresadas de Remesa
/*--------------------------------------------------------------*/
function secure_form_5($form) {
  global $db;
  $sql  ="SELECT format_cant FROM `rc_alm_form` WHERE id='$form'; ";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Total de cajas ingresadas de Remesa
/*--------------------------------------------------------------*/
function secure_alm_5_a($ran1,$cant_form ,$form) {
  global $db;
  $sql  ="SELECT * FROM `rc_alm_box` WHERE (solu_alm IN ('1','2','3','4') AND ra1_alm >'$ran1'  AND ra2_alm < '$ran1'  AND format_alm='$form') ORDER BY 'ra1_alm' ASC; ";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Total de cajas ingresadas de Remesa
/*--------------------------------------------------------------*/
function secure_alm_5_b($ran1,$cant_form ,$form) {
  global $db;
  $sql  ="SELECT * FROM `rc_alm_box` WHERE (solu_alm IN ('1','2','3','4') AND ra1_alm >'$ran1'  AND ra2_alm < '$ran1'  AND format_alm='$form') ORDER BY 'ra1_alm' ASC; ";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Total de cajas ingresadas de Remesa
/*--------------------------------------------------------------*/
function secure_box_1($secure_3,$rem_idex) {
  global $db;
  $sql  ="SELECT ra2_alm FROM `rc_alm_box` WHERE format_alm='$secure_3' AND rem_alm='$rem_idex' ORDER BY Id DESC LIMIT 1; ";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Total de cajas ingresadas de Remesa
/*--------------------------------------------------------------*/
function secure_box_count($secure_3,$rem_idex) {
  global $db;
  $sql  ="SELECT COUNT(*) FROM `rc_alm_box` WHERE format_alm='$secure_3' AND rem_alm='$rem_idex' ORDER BY Id DESC LIMIT 1; ";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Total de cajas ingresadas de Remesa
/*--------------------------------------------------------------*/
function find_box_alm_id($here)
{
  global $db;
  $sql  =" SELECT a.id,a.year_alm,a.mounth_alm,f.place,";
  $sql  .=" a.ofi_alm,m.name,m.name AS 'munic',a.box_alm,a.ra1_alm,a.ra2_alm,a.tot_alm,";
  $sql  .=" a.solu_alm,s.name_tipo,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov";
  $sql  .=" FROM rc_alm_box a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_alm";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_alm";
  $sql  .=" LEFT JOIN places f ON f.id = a.pla_alm";
  $sql  .=" WHERE a.rem_alm ='$here' AND a.active='1'";
  $sql  .=" ORDER BY a.box_alm ASC LIMIT 20;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Total de cajas ingresadas de Remesa
/*--------------------------------------------------------------*/
function box_alm_id($here,$num,$filter)
{
  global $db;
  $sql  =" SELECT a.id,a.year_alm,a.mounth_alm,f.place,";
  $sql  .=" a.ofi_alm,m.name,m.name AS 'munic',a.box_alm,a.ra1_alm,a.ra2_alm,a.tot_alm,";
  $sql  .=" a.solu_alm,s.name_tipo,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov";
  $sql  .=" FROM rc_alm_box a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_alm";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_alm";
  $sql  .=" LEFT JOIN places f ON f.id = a.pla_alm";
  $sql  .=" WHERE a.rem_alm ='$here' AND a.active='1'";
  $sql  .=" ORDER BY a.box_alm $filter LIMIT $num;";
  return find_by_sql($sql);
}



/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos Lugares
/*--------------------------------------------------------------*/
function box_inf($table,$id) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT id,ord_alm,ra1_alm,ra2_alm,format_cant,box_tot FROM {$db->escape($table)} WHERE id='{$db->escape($id)}'  AND active='1'");
  }
}

/*--------------------------------------------------------------*/
/* Funcion llamar Caja Activ
/*--------------------------------------------------------------*/
function box_in_delivery($table,$format) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql(
    "SELECT a.id,a.year_alm,a.mounth_alm,f.place,a.box_ord,a.box_cont_sec,a.format_alm,
    a.ofi_alm,a.box_alm,a.ra1_alm,a.ra2_alm,a.tot_alm,a.ra1_alm_sec,
    a.solu_alm,s.name_tipo,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov
    FROM {$db->escape($table)} a 
    LEFT JOIN users u ON u.id = a.us_add
    LEFT JOIN status_sol s ON s.id = a.solu_alm
    LEFT JOIN places f ON f.id = a.pla_alm
    WHERE a.format_alm ='{$db->escape($format)}' AND solu_alm='2' AND a.active='1'
    ORDER BY a.ra1_alm ASC LIMIT 1");
  }
}

function report_ofi_data($id,$format) {
  global $db;
    return find_by_sql(
    "SELECT a.id,a.year_entr,a.mounth_entr,f.place,a.box_ord,a.box_cont_sec,a.format_entr,
    a.ofi_entr,a.mun_entr,a.pla_entr,a.box_entr,a.ra1_entr,a.ra2_entr,a.tot_entr,a.format_delive,a.rem_entr,
    a.solu_entr,s.name_tipo,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,a.can_del_pro,a.box_sta_form
    FROM rc_format_delivery a 
    LEFT JOIN users u ON u.id = a.us_add
    LEFT JOIN status_sol s ON s.id = a.solu_entr
    LEFT JOIN places f ON f.id = a.pla_entr
    WHERE a.id={$db->escape($id)} AND a.format_entr ='{$db->escape($format)}' AND a.active='1'
    ORDER BY a.ra1_entr ASC LIMIT 0,1");
}

/*--------------------------------------------------------------*/
  /*  Funcion View Data 10-entrega_formato_abn
  /*--------------------------------------------------------------*/
  function delivery_in_process($delivery){
    global $db;
    if(tableExists($table))
    {
    return find_by_sql(
      "SELECT a.id,a.pla_entr,f.place,a.ofi_entr,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',
    m.name AS 'munic',a.mun_entr,a.rem_entr,a.solu_entr,s.name_tipo,a.active,box_ord,a.format_delive,a.contr_sol,
    u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,us_add,us_soli,a.format_entr,a.box_entr,a.ra1_entr,a.ra2_entr,a.box_cont_sec,a.box_sta_form
    FROM rc_format_delivery a
    LEFT JOIN municipality m ON m.id = a.mun_entr
    LEFT JOIN users u ON u.id = a.us_add
    LEFT JOIN users i ON i.id = a.us_soli
    LEFT JOIN rc_status_format s ON s.id = a.box_sta_form
    LEFT JOIN places f ON f.id = a.pla_entr
    WHERE a.id='{$db->escape($delivery)}' AND a.active='1' LIMIT 0,1;
    ");
  }
}

/*--------------------------------------------------------------*/
/* 
/*--------------------------------------------------------------*/
function alm_join_table_1()
{
  global $db;
  $sql  =" SELECT a.id,a.year_alm,a.mounth_alm,f.place,g.format_name AS 'tformat',";
  $sql  .=" a.ofi_alm,m.name,m.name AS 'munic',ord_alm,box_tot,";
  $sql  .=" a.solu_alm,s.name_tipo,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov";
  $sql  .=" FROM rc_alm_rem a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_alm";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_alm";
  $sql  .=" LEFT JOIN places f ON f.id = a.pla_alm";
  $sql  .=" LEFT JOIN rc_alm_form g ON g.id = a.format_alm";
  $sql  .=" WHERE (a.solu_alm IN ('1','6') AND a.active='1')";
  $sql  .=" ORDER BY first_mov ASC;";
  return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
/* 
/*--------------------------------------------------------------*/
function consult_rem_alm($select)
{
  global $db;
  $sql  =" SELECT a.id,a.year_alm,a.mounth_alm,f.place,g.format_name AS 'tformat',concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'usmod',";
  $sql  .=" a.ofi_alm,m.name,m.name AS 'munic',ord_alm,box_tot,g.color_type,a.ra1_alm,a.ra2_alm,a.format_cant,a.format_one_box,";
  $sql  .=" a.solu_alm,s.name_tipo,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov";
  $sql  .=" FROM rc_alm_rem a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_alm";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN users i ON i.id = a.us_mod";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_alm";
  $sql  .=" LEFT JOIN places f ON f.id = a.pla_alm";
  $sql  .=" LEFT JOIN rc_alm_form g ON g.id = a.format_alm";
  $sql  .=" WHERE (a.solu_alm IN ('1','2','3','4') AND a.format_alm='$select' AND a.active='1')";
  $sql  .=" ORDER BY ra2_alm DESC LIMIT 10;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Funcion View Format One
/*--------------------------------------------------------------*/
function assign_form_view($table,$id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("
  SELECT a.id,a.year_ent,a.mounth_ent,a.pla_ent,f.place,a.ofi_ent,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',
  f.pla_ofi,m.name AS 'munic',a.mun_ent,g.name AS 'usasigmov',a.rep_ent,a.solu_ent,s.name_tipo,a.active,a.urank,f.pla_mod_ubi,a.code_dat,
  e.name_tip,p.prio_name,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usadd',concat_ws(' ', c.name,c.ap_pat, c.ap_mat) AS 'usenc',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',us_add,us_soli,a.det_sol_ent,a.det_sol_prev,a.fech_atend,a.us_atend
  FROM {$db->escape($table)}  a
  LEFT JOIN municipality m ON m.id = a.mun_ent
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN users h ON h.id = a.us_atend
  LEFT JOIN users i ON i.id = a.us_soli
  LEFT JOIN users g ON g.id = a.us_assign_mov
  LEFT JOIN tip_sup e ON e.id = a.tip_ent
  LEFT JOIN priority p ON p.id = a.prio_ent
  LEFT JOIN status_sol s ON s.id = a.solu_ent
  LEFT JOIN places f ON f.id = a.pla_ent
  LEFT JOIN users c ON c.id = f.pla_resp
  WHERE a.id='{$db->escape($id)}' and a.active='1' LIMIT 1
  ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}

/*--------------------------------------------------------------*/
  /* Funcion Total de cajas ingresadas de Remesa
  /*--------------------------------------------------------------*/
  //Arreglando
  function history_log_count($id){
    global $db;
    $sql  ="SELECT COUNT(*) FROM `rc_log_alm` WHERE code_dat='$id' LIMIT 1; ";
    return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
/*  Funcion Mostrar Formatos 10-assign_forms
/*--------------------------------------------------------------*/
function history_log($id)
{
  global $db;
  $sql  ="SELECT a.id_log,a.id_code,a.page_log,a.table_log,a.code_dat,a.name_log,";
  $sql  .="a.name_gene,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'uslog',";
  $sql  .="s.name_tipo AS 'sta_rem',s.label_type,a.first_mov_data,a.last_log";
  $sql  .=" FROM rc_log_alm a ";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_log ";
  $sql  .=" LEFT JOIN rc_status_delivery s ON s.id = a.solu_entr ";
  $sql  .=" WHERE a.code_dat='{$db->escape($id)}' ";
  $sql  .=" ORDER BY a.id_log DESC ";
  return find_by_sql($sql);
}



/*--------------------------------------------------------------*/
/*  Funcion View Format One
/*--------------------------------------------------------------*/
function assign_form_view_ofi($id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("
  SELECT a.id,a.id_rcfp,a.year_ent,a.mounth_ent,a.pla_ent,f.place,a.ofi_ent,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',
  m.name AS 'munic',a.mun_ent,g.name AS 'usasigmov',a.rep_ent,a.solu_ent,s.name_tipo,a.active,a.urank,a.id_rcfp,a.delivery_norm,f.pla_mod_ubi,
  e.name_tip,p.prio_name,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usadd',concat_ws(' ', c.name,c.ap_pat, c.ap_mat) AS 'usenc',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',us_add,us_soli,a.det_sol_ent
  FROM rc_format_oficialia a
  LEFT JOIN municipality m ON m.id = a.mun_ent
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN users h ON h.id = a.us_atend
  LEFT JOIN users i ON i.id = a.us_soli
  LEFT JOIN users g ON g.id = a.us_assign_mov
  LEFT JOIN tip_sup e ON e.id = a.tip_ent
  LEFT JOIN priority p ON p.id = a.prio_ent
  LEFT JOIN status_sol s ON s.id = a.solu_ent
  LEFT JOIN places f ON f.id = a.pla_ent
  LEFT JOIN users c ON c.id = f.pla_resp
  WHERE a.id='{$db->escape($id)}' and a.active='1' LIMIT 1
  ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}

/*--------------------------------------------------------------*/
/*  Funcion View Format One
/*--------------------------------------------------------------*/
function assign_form_view_ofi_sub($id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("
  SELECT a.id,a.pla_entr,f.place,a.ofi_entr,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',
  m.name AS 'munic',a.mun_entr,a.rem_entr,a.solu_entr,s.name_tipo,a.active,box_ord,a.format_delive,a.contr_sol,
  u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,us_add,us_soli,a.format_entr,a.box_entr,a.ra1_entr,a.ra2_entr,a.box_cont_sec,a.box_sta_form
  FROM rc_format_delivery a
  LEFT JOIN municipality m ON m.id = a.mun_entr
  LEFT JOIN users u ON u.id = a.us_add
  LEFT JOIN users i ON i.id = a.us_soli
  LEFT JOIN rc_status_format s ON s.id = a.box_sta_form
  LEFT JOIN places f ON f.id = a.pla_entr
  WHERE a.id='{$db->escape($id)}' and a.active='1' LIMIT 1
  ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}

/*--------------------------------------------------------------*/
/* Support Inf by user
/*--------------------------------------------------------------*/
function view_contact_user($ofi,$mun)
  {
  global $db;
  $sql  =" SELECT a.cont_cel,a.cont_mail,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',a.id,a.ref_dat";
  $sql  .=" FROM rc_user_data a";
  $sql  .=" LEFT JOIN users u ON u.id = a.ref_dat";
  $sql  .=" WHERE a.cont_mun='{$mun}' and a.cont_ofi='{$ofi}' AND a.active='1'";
  return find_by_sql($sql);
  }


/*----------rc_format_delivery-----------*/
  /*--------------------------------------------------------------*/
  /*  Funcion View Data 10-edit_format_assign
  /*--------------------------------------------------------------*/
  function view_data_edit_delivery_1($sef){
    global $db;
    $id = (int)$id;
    if(tableExists($table)){
    $sql = $db->query("SELECT a.id,a.pla_entr,f.place,a.ofi_entr,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',
    m.name AS 'munic',a.mun_entr,a.rem_entr,a.solu_entr,s.name_tipo,a.active,box_ord,a.format_delive,a.contr_sol,
    u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,us_add,us_soli,a.format_entr,a.box_entr,a.ra1_entr,a.ra2_entr,a.box_cont_sec,a.box_sta_form
    FROM rc_format_delivery a
    LEFT JOIN municipality m ON m.id = a.mun_entr
    LEFT JOIN users u ON u.id = a.us_add
    LEFT JOIN users i ON i.id = a.us_soli
    LEFT JOIN rc_status_format s ON s.id = a.box_sta_form
    LEFT JOIN places f ON f.id = a.pla_entr
    WHERE a.id='{$db->escape($sef)}' AND a.active='1' LIMIT 0,1;
    ");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
    }
  }

  /*--------------------------------------------------------------*/
  /* Funcion Total de cajas ingresadas de Remesa
  /*--------------------------------------------------------------*/
  //Arreglando
  function secure_format_delivery_count($form,$box){
    global $db;
    $sql  ="SELECT COUNT(*) FROM `rc_format_delivery` WHERE format_entr='$form' AND box_entr='$box' AND can_del_pro='0' AND active='1' ORDER BY Id DESC LIMIT 1; ";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /*  Conteo para 10-assign_forms
  /*--------------------------------------------------------------*/
  function count_forms_norm($condition){
    global $db;
    $sql  ="SELECT COUNT(*) FROM rc_format_delivery a
    WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4','10') AND a.can_del_pro='0' AND a.box_sta_form='1' AND a.active='1'
    ORDER BY a.last_mov ASC;";
    return find_by_sql($sql);
  }

/*--------------------------------------------------------------*/
/*  Conteo para 10-assign_forms
/*--------------------------------------------------------------*/
function count_forms_exc($condition){
  global $db;
  $sql  ="SELECT COUNT(*) FROM rc_format_delivery_abn a
  WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4','10') AND a.can_del_pro='0' AND a.active='1'
  ORDER BY a.last_mov ASC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Funcion Mostrar Formatos 10-assign_forms
/*--------------------------------------------------------------*/
function block_button_cancel($condition,$format)
{
  global $db;
  $sql  ="SELECT a.id,a.last_mov ";
  $sql  .="FROM rc_format_delivery a ";
  $sql  .="WHERE a.format_entr ='{$db->escape($format)}' AND a.solu_entr IN ('1','2','4') AND a.can_del_pro='0' AND a.active='1'";
  $sql  .="ORDER BY a.id DESC limit 1;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Funcion Mostrar Formatos 10-assign_forms
/*--------------------------------------------------------------*/
  function view_concept_report($condition)
  {
    global $db;
    $sql  ="SELECT a.id,a.format_name,a.format_desc";
    $sql  .=" FROM rc_concept a ";
    $sql  .=" WHERE a.active='1' ";
    $sql  .=" ORDER BY a.con_id ASC";
    return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Funcion Mostrar Formatos 10-assign_forms
/*--------------------------------------------------------------*/
  function view_format_norm($condition)
  {
    global $db;
    $sql  ="SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usadd',a.id,p.place,a.box_ord,a.box_cont_sec,a.format_entr,a.box_cont_sec,a.format_delive,b.name_tipo,a.box_sta_form,b.label_type AS 'label_status',a.box_sta_form,";
    $sql  .="a.box_entr,a.ra1_entr,a.ra2_entr,a.tot_entr,a.contr_sol, a.ofi_entr, a.mun_entr, pla_entr, a.format_delive,";
    $sql  .="a.solu_entr,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,f.format_name,f.color_type";
    $sql  .=" FROM rc_format_delivery a ";
    $sql  .=" LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add ";
    $sql  .=" LEFT JOIN places p ON p.id = a.pla_entr ";
    $sql  .=" LEFT JOIN rc_status_format b ON b.id = a.box_sta_form ";
    $sql  .=" WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4','10') AND a.can_del_pro='0' AND box_sta_form='1' AND a.active='1' ";
    $sql  .=" ORDER BY a.format_entr ASC, a.ra1_entr ASC";
    return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Funcion Mostrar Formatos 10-assign_forms
/*--------------------------------------------------------------*/
function view_format_report($condition)
{
  global $db;
  $sql  ="SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usadd',a.id,p.place,a.box_ord,a.box_cont_sec,a.format_entr,a.box_cont_sec,a.format_delive,b.name_tipo,a.box_sta_form,b.label_type AS 'label_status',a.box_sta_form,";
  $sql  .="a.box_entr,a.ra1_entr,a.ra2_entr,a.tot_entr,a.contr_sol,t.act_name,t.color_type AS 'color_act',a.rep_tip_act,";
  $sql  .="a.solu_entr,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,f.format_name,f.color_type,a.format_report";
  $sql  .=" FROM rc_format_report a ";
  $sql  .=" LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add ";
  $sql  .=" LEFT JOIN places p ON p.id = a.pla_entr ";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.rep_tip_act ";
  $sql  .=" LEFT JOIN rc_status_format b ON b.id = a.box_sta_form ";
  $sql  .=" WHERE a.control_rep ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4','10') AND a.can_del_pro='0' AND box_sta_form='1' AND a.active='1' ";
  $sql  .=" ORDER BY a.format_entr ASC, a.ra1_entr ASC";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Conteo para 10-assign_forms
/*--------------------------------------------------------------*/
function count_forms_report($condition){
  global $db;
  $sql  ="SELECT COUNT(*) FROM rc_format_report a
  WHERE a.control_rep ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4','10') AND a.can_del_pro='0' AND a.box_sta_form='1' AND a.active='1'
  ORDER BY a.last_mov ASC;";
  return find_by_sql($sql);
}



/*--------------------------------------------------------------*/
/*  Funcion Mostrar Formatos 10-assign_forms
/*--------------------------------------------------------------*/
function view_format_report_type($condition,$type)
{
  global $db;
  $sql  ="SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usadd',a.id,p.place,a.box_ord,a.box_cont_sec,a.format_entr,a.box_cont_sec,a.format_delive,b.name_tipo,a.box_sta_form,b.label_type AS 'label_status',a.box_sta_form,";
  $sql  .="a.box_entr,a.ra1_entr,a.ra2_entr,a.tot_entr,a.contr_sol,t.act_name,t.color_type AS 'color_act',a.rep_tip_act,";
  $sql  .="a.solu_entr,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,f.format_name,f.color_type,a.format_report,a.cad_entr,a.rep_tip";
  $sql  .=" FROM rc_format_report a ";
  $sql  .=" LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add ";
  $sql  .=" LEFT JOIN places p ON p.id = a.pla_entr ";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.rep_tip_act ";
  $sql  .=" LEFT JOIN rc_status_format b ON b.id = a.box_sta_form ";
  $sql  .=" WHERE a.control_rep ='{$db->escape($condition)}' AND format_entr ='{$db->escape($type)}' AND a.solu_entr IN ('1','2','4','10') AND a.can_del_pro='0' AND box_sta_form='1' AND a.active='1' ";
  $sql  .=" ORDER BY a.format_entr ASC, a.ra1_entr ASC";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Conteo para 10-assign_forms
/*--------------------------------------------------------------*/
function count_forms_report_type($condition,$type){
  global $db;
  $sql  ="SELECT COUNT(*) FROM rc_format_report a
  WHERE a.control_rep ='{$db->escape($condition)}' AND format_entr ='{$db->escape($type)}' AND a.solu_entr IN ('1','2','4','10') AND a.can_del_pro='0' AND a.box_sta_form='1' AND a.active='1'
  ORDER BY a.last_mov ASC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Funcion Mostrar Formatos 10-assign_forms EX
/*--------------------------------------------------------------*/
function view_format_exc($condition)
  {
    global $db;
    $sql  ="SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usadd',a.id,p.place,a.box_ord,a.box_cont_sec,a.format_entr,a.box_cont_sec,a.format_delive,b.name_tipo,a.box_sta_form,b.label_type AS 'label_status',a.box_sta_form,";
    $sql  .="a.box_entr,a.ra1_entr,a.ra2_entr,a.tot_entr,a.contr_sol,";
    $sql  .="a.solu_entr,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,f.format_name,f.color_type";
    $sql  .=" FROM rc_format_delivery_abn a ";
    $sql  .=" LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add ";
    $sql  .=" LEFT JOIN places p ON p.id = a.pla_entr ";
    $sql  .=" LEFT JOIN rc_status_format b ON b.id = a.box_sta_form ";
    $sql  .=" WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4') AND a.can_del_pro='0' AND a.active='1' ";
    $sql  .=" ORDER BY a.format_entr ASC, a.ra1_entr ASC";
    return find_by_sql($sql);
}


  /*--------------------------------------------------------------*/
  /*  Funcion Mostrar Formatos 10-assign_forms
  /*--------------------------------------------------------------*/
  function view_format_final($condition)
  {
    global $db;
    $sql  ="SELECT f.format_name,SUM(format_delive) AS 'Total',f.color_type,";
    $sql  .="a.solu_entr,a.active,a.first_mov,a.last_mov,a.last_mov";
    $sql  .=" FROM rc_format_delivery a ";
    $sql  .=" LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
    $sql  .=" WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4') AND a.can_del_pro='0' AND box_sta_form='1' AND a.active='1' ";
    $sql  .=" GROUP BY f.format_name ORDER BY a.last_mov ASC";
    return find_by_sql($sql);
  }

  


/*--------------------------------------------------------------*/
/*  Suma para el Rango o Resta del Resto (10-ofi_report_format)
/*--------------------------------------------------------------*/
function sum_entr_rest($condition)
{
  global $db;
  $sql  ="SELECT SUM(format_report) AS 'rest'";
  $sql  .=" FROM rc_format_report a ";
  $sql  .=" WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4') AND a.can_del_pro='0' AND a.active='1' ";
  return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
  /*  Suma para el Rango o Resta del Resto (10-ofi_report_format)
  /*--------------------------------------------------------------*/
  function sum_report_rest($condition)
  {
    global $db;
    $sql  ="SELECT SUM(format_report) AS 'report'";
    $sql  .=" FROM rc_format_report a ";
    $sql  .=" WHERE a.control_rep ='{$db->escape($condition)}' AND a.can_del_pro='0' AND a.active='1' ";
    return find_by_sql($sql);
  }


  /*--------------------------------------------------------------*/
  /*  Funcion Mostrar Formatos 10-assign_forms
  /*--------------------------------------------------------------*/
  function sum_format_final($condition)
  {
    global $db;
    $sql  ="SELECT f.format_name,SUM(format_delive) AS 'Total',";
    $sql  .="a.solu_entr,a.active,a.first_mov,a.last_mov,a.last_mov";
    $sql  .=" FROM rc_format_delivery a ";
    $sql  .=" LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
    $sql  .=" WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4','10') AND a.can_del_pro='0' AND box_sta_form='1' AND a.active='1' ";
    $sql  .=" GROUP BY a.contr_sol ORDER BY a.last_mov ASC";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /*  Funcion Mostrar Formatos 10-assign_forms
  /*--------------------------------------------------------------*/
  function sum_format_final_exc($condition)
  {
    global $db;
    $sql  ="SELECT f.format_name,SUM(format_delive) AS 'Total',";
    $sql  .="a.solu_entr,a.active,a.first_mov,a.last_mov,a.last_mov";
    $sql  .=" FROM rc_format_delivery_abn a ";
    $sql  .=" LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
    $sql  .=" WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4','10') AND a.can_del_pro='0' AND a.active='1' ";
    $sql  .=" GROUP BY a.contr_sol ORDER BY a.last_mov ASC";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /*  Conteo para 10-assign_forms
  /*--------------------------------------------------------------*/
  function count_forms_other($condition) // Borrado
  {
    global $db;
    $sql  ="SELECT COUNT(*) FROM rc_format_delivery a
    WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4') AND a.can_del_pro='0' AND box_sta_form IN ('2','3','4','5','6') AND a.active='1'
    ORDER BY a.last_mov ASC;";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /*  Funcion Mostrar Formatos 10-assign_forms
  /*--------------------------------------------------------------*/
  function view_format_other($condition)// Borrado
  {
    global $db;
    $sql  ="SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usadd',a.id,p.place,a.box_ord,a.box_cont_sec,a.format_entr,a.box_cont_sec,a.format_delive,b.name_tipo,a.box_sta_form,b.name_tipo,a.box_sta_form,";
    $sql  .="a.box_entr,a.ra1_entr,a.ra2_entr,a.tot_entr,f.color_type,";
    $sql  .="a.solu_entr,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,f.format_name";
    $sql  .=" FROM rc_format_delivery a ";
    $sql  .=" LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add ";
    $sql  .=" LEFT JOIN places p ON p.id = a.pla_entr ";
    $sql  .=" LEFT JOIN rc_status_format b ON b.id = a.box_sta_form ";
    $sql  .=" WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4') AND a.can_del_pro='0' AND box_sta_form IN ('2','3','4','5','6') AND a.active='1' ";
    $sql  .=" ORDER BY a.last_mov DESC";
    return find_by_sql($sql);
  }


/*--------------------------------------------------------------*/
  /*  Conteo para 10-assign_forms
  /*--------------------------------------------------------------*/
  function count_forms_abn($condition) {
    global $db;
    $sql  ="SELECT COUNT(*) FROM rc_format_delivery_abn a
    WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4') AND a.can_del_pro='0' AND box_sta_form IN ('2','3','4','5','6') AND a.active='1'
    ORDER BY a.last_mov ASC;";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /*  Funcion Mostrar Formatos 10-assign_forms
  /*--------------------------------------------------------------*/
  function sum_format_final_abn($condition) //Borrado
  {
    global $db;
    $sql  ="SELECT f.format_name,SUM(format_delive) AS 'Total',";
    $sql  .="a.solu_entr,a.active,a.first_mov,a.last_mov,a.last_mov";
    $sql  .=" FROM rc_format_delivery_abn a ";
    $sql  .=" LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
    $sql  .=" WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','4') AND a.can_del_pro='0' AND box_sta_form IN ('2','3','4','5','6') AND a.active='1' ";
    $sql  .=" GROUP BY a.contr_sol ORDER BY a.last_mov ASC";
    return find_by_sql($sql);
  }

 /*--------------------------------------------------------------*/
  /*  Funcion Mostrar Formatos 10-assign_forms
  /*--------------------------------------------------------------*/
  function view_format_abn($condition)
  {
    global $db;
    $sql  ="SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usadd',a.id,p.place,a.box_ord,a.box_cont_sec,a.format_entr,a.box_cont_sec,a.format_delive,b.name_tipo,a.box_sta_form,b.name_tipo,a.box_sta_form,";
    $sql  .="a.box_entr,a.ra1_entr,a.ra2_entr,a.tot_entr,f.color_type,";
    $sql  .="a.solu_entr,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,f.format_name";
    $sql  .=" FROM rc_format_delivery_abn a ";
    $sql  .=" LEFT JOIN rc_alm_form f ON f.id = a.format_entr ";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add ";
    $sql  .=" LEFT JOIN places p ON p.id = a.pla_entr ";
    $sql  .=" LEFT JOIN rc_status_format b ON b.id = a.box_sta_form ";
    $sql  .=" WHERE a.contr_sol ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','3','4') AND a.can_del_pro='0' AND box_sta_form IN ('2','3','4','5','6') AND a.active='1' ";
    $sql  .=" ORDER BY a.format_entr ASC, a.ra1_entr ASC";
    return find_by_sql($sql);
  }


  /*--------------------------------------------------------------*/
  /*  Funcion Mostrar Formatos 10-assign_forms
  /*--------------------------------------------------------------*/
  function view_format_abn_id($condition)
  {
    global $db;
    $id = (int)$id;
    if(tableExists($table)){
      $sql = $db->query("SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usadd',a.id,p.place,a.box_ord,a.box_cont_sec,a.format_entr,a.box_cont_sec,a.format_delive,b.name_tipo,a.box_sta_form,b.name_tipo,a.box_sta_form,
      a.box_entr,a.ra1_entr,a.ra2_entr,a.tot_entr,f.color_type,
      a.solu_entr,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,f.format_name
      FROM rc_format_delivery_abn a
      LEFT JOIN rc_alm_form f ON f.id = a.format_entr
      LEFT JOIN users u ON u.id = a.us_add
      LEFT JOIN places p ON p.id = a.pla_entr
      LEFT JOIN rc_status_format b ON b.id = a.box_sta_form
      WHERE a.id ='{$db->escape($condition)}' AND a.solu_entr IN ('1','2','3','4') AND a.can_del_pro='0' AND box_sta_form IN ('2','3','4','5','6') AND a.active='1'
      ORDER BY a.last_mov DESC
    ");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
    }
  }



/*----------rc_format_delivery-----------*/

/*----------rc_format_process------------*/
  /*--------------------------------------------------------------*/
  /* Support Inf
  /*--------------------------------------------------------------*/
  function ent_join_table_0(){
    global $db;
    $sql  =" SELECT a.id,a.year_ent,a.mounth_ent,f.place,";
    $sql  .=" a.ofi_ent,m.name,m.name AS 'munic',g.name AS 'usasigmov',";
    $sql  .=" a.rep_ent,a.solu_ent,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',us_add ";
    $sql  .=" FROM rc_format_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_ent";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_ent";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_ent";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_ent";
    $sql  .=" LEFT JOIN places f ON f.id = a.pla_ent";
    $sql  .=" WHERE (a.solu_ent IN ('1','2','3','6') AND a.active='1')";
    $sql  .=" ORDER BY prio_ent,first_mov DESC LIMIT 20;";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /* 
  /*--------------------------------------------------------------*/
  function ent_join_table_1(){
    global $db;
    $sql  =" SELECT a.id,a.year_ent,a.mounth_ent,f.place,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',";
    $sql  .=" a.ofi_ent,m.name,m.name AS 'munic',g.name AS 'usasigmov',p.label_type AS 'label_priority',";
    $sql  .=" a.rep_ent,a.solu_ent,s.name_tipo,s.label_type,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',a.us_add ";
    $sql  .=" FROM rc_format_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_ent";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_soli";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_ent";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_ent";
    $sql  .=" LEFT JOIN rc_status_delivery s ON s.id = a.solu_ent";
    $sql  .=" LEFT JOIN places f ON f.id = a.pla_ent";
    $sql  .=" WHERE (a.solu_ent IN ('1','6') AND a.active='1')";
    $sql  .=" ORDER BY prio_ent,first_mov ASC;";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /* Suport in Procces and edit rc_format_process
  /*--------------------------------------------------------------*/
  function ent_join_table_2(){
    global $db;
    $sql  =" SELECT a.id,a.year_ent,a.mounth_ent,f.place,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',";
    $sql  .=" a.ofi_ent,m.name,m.name AS 'munic',g.name AS 'usasigmov',p.label_type AS 'label_priority',";
    $sql  .=" a.rep_ent,a.solu_ent,s.name_tipo,s.label_type,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend' ";
    $sql  .=" FROM rc_format_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_ent";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_soli";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_ent";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_ent";
    $sql  .=" LEFT JOIN rc_status_delivery s ON s.id = a.solu_ent";
    $sql  .=" LEFT JOIN places f ON f.id = a.pla_ent";
    $sql  .=" WHERE (a.solu_ent IN ('2') AND a.active='1')";
    $sql  .=" ORDER BY prio_ent,first_mov ASC;";
    return find_by_sql($sql);
  }


  /*--------------------------------------------------------------*/
  /* Support sol and close
  /*--------------------------------------------------------------*/
  function ent_join_table_3(){
    global $db;
    $sql  =" SELECT a.id,a.year_ent,a.mounth_ent,f.place,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',";
    $sql  .=" a.ofi_ent,m.name,m.name AS 'munic',g.name AS 'usasigmov',p.label_type AS 'label_priority',";
    $sql  .=" a.rep_ent,a.solu_ent,s.name_tipo,s.label_type,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend',us_add ";
    $sql  .=" FROM rc_format_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_ent";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_soli";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_ent";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_ent";
    $sql  .=" LEFT JOIN rc_status_delivery s ON s.id = a.solu_ent";
    $sql  .=" LEFT JOIN places f ON f.id = a.pla_ent";
    $sql  .=" WHERE (a.solu_ent IN ('4','5','8','10') AND a.active='1')";
    $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
    return find_by_sql($sql);
  }


  /*--------------------------------------------------------------*/
  /* Suport in Procces and edit by user rc_format_process
  /*--------------------------------------------------------------*/
  function ent_join_table_4_user($user){
    global $db;
    $sql  =" SELECT a.id,a.id_rcfp,a.year_ent,a.mounth_ent,f.place,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',";
    $sql  .=" a.ofi_ent,m.name,m.name AS 'munic',g.name AS 'usasigmov',a.delivery_tot,";
    $sql  .=" a.rep_ent,a.solu_ent,s.name_tipo,s.label_type,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend' ";
    $sql  .=" FROM rc_format_oficialia a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_ent";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_soli";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_ent";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_ent";
    $sql  .=" LEFT JOIN rc_status_delivery s ON s.id = a.solu_ent";
    $sql  .=" LEFT JOIN places f ON f.id = a.pla_ent";
    $sql  .=" WHERE (a.us_soli='{$user}' and a.solu_ent IN ('2','6') AND a.active='1')";
    $sql  .=" ORDER BY prio_ent,first_mov ASC;";
    return find_by_sql($sql);
  }
/*----------rc_format_process------------*/

/*--------------------------------------------------------------*/
  /* Funcion mostrar informacion entregada Oficialia rc_format_process
  /*--------------------------------------------------------------*/
  function ent_join_table_1_delivery($user){
    global $db;
    $sql  =" SELECT a.id,a.year_ent,a.mounth_ent,f.place,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',";
    $sql  .=" a.ofi_ent,m.name,m.name AS 'munic',g.name AS 'usasigmov',";
    $sql  .=" a.rep_ent,a.solu_ent,s.name_tipo,s.label_type,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,h.name AS 'usatend' ";
    $sql  .=" FROM rc_format_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_ent";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_soli";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_ent";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_ent";
    $sql  .=" LEFT JOIN rc_status_delivery s ON s.id = a.solu_ent";
    $sql  .=" LEFT JOIN places f ON f.id = a.pla_ent";
    $sql  .=" WHERE (a.us_soli='{$user}' and a.solu_ent IN ('2','4','6') AND a.active='1')";
    $sql  .=" ORDER BY prio_ent,first_mov ASC;";
    return find_by_sql($sql);
  }

/*--------------------------------------------------------------*/
/*  Funcion View Format One (Codigo Para Incertar)
/*--------------------------------------------------------------*/
function data_ofi_form($id)
{
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query("SELECT* FROM rc_format_process
  WHERE id='{$db->escape($id)}' and active='1' LIMIT 1 ");
  if($result = $db->fetch_assoc($sql))
  return $result;
  else
  return null;
}
}


/*--------------------------------------------------------------*/
/* Funcion revision de duplicados o ya ingresados
/*--------------------------------------------------------------*/
function secure_rev_ra_1($ra1,$ra2) {
  global $db;
  $sql  ="SELECT COUNT(*) FROM rc_format_report a WHERE a.ra1_entr <= '$ra1' AND a.ra2_entr >= '$ra2' AND a.active='1' LIMIT 1 ";
  return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
/* Funcion revision de duplicados o ya ingresados
/*--------------------------------------------------------------*/
function secure_rev_ra_2($ra1,$ra2) {
  global $db;
  $sql  ="SELECT COUNT(*) FROM rc_format_report a WHERE a.ra1_entr >= '$ra1' AND a.ra2_entr <= '$ra2' AND a.active='1' LIMIT 1 ";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Busca precios y nombre de los tipos de tramites
/*--------------------------------------------------------------*/
  function tarifarioSQL(){
    global $db;
    $sql  =" SELECT price.id, name_doc.id, name_doc.Name ,price.price, price.first_mov
              FROM price LEFT JOIN name_doc ON price.item_id = name_doc.id 
              WHERE price.valido LIKE '2026-%-%' ORDER BY price.id;";
    return find_by_sql($sql);
  }

  function lookup_precio_homo($item_id, $date){
    global $db;
    $sql  ="  SELECT price from price 
              WHERE item_id = {$item_id} and valido <= '{$date}' 
              ORDER BY valido DESC LIMIT 1";
    return(find_by_sql($sql));
  }

    function lookup_precio_unic($item_id, $date){
    global $db;
    $sql  ="  SELECT price from price 
              WHERE item_id = {$item_id} and valido <= '{$date}' 
              ORDER BY valido DESC LIMIT 1";
    return(find_by_sql($sql));
  }

    function lookup_precio_2($item_id){
    global $db;
    $sql  =" SELECT price from price";
    $sql  .=" where item_id = {$item_id} and valido = 1";
$multiArray = [[10, 20, 30],[40, 50, 60]];
    return($db->num_rows($sql) === 0 ? $multiArray : find_by_sql($sql));
  }

  function lookup_name_doc($item_id){
    $sql  =" SELECT Name FROM name_doc";
    $sql  .=" WHERE id = {$item_id}";
  return find_by_sql($sql);
  }


function get_name_doc() {
  global $db;
  $sql  ="SELECT * FROM name_doc";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Busca los totales de cada registro dependiendo del usuario y del formato
/*--------------------------------------------------------------*/
function alm_1_select($user_location, $format){
    $sql  =" SELECT * FROM formato_almacen";
    $sql  .=" WHERE select_type = {$format} AND lugar = {$user_location}";
    $sql  .=" ORDER BY fo_homo DESC LIMIT 5";
    return find_by_sql($sql);
}
function alam_select($id){
    $sql  =" SELECT * FROM formato_almacen";
    $sql  .=" WHERE id = {$id}";
    return find_by_sql($sql);
}
function alm_1_select_anot($user_location, $format){
    $sql  =" SELECT * FROM formato_almacen";
    $sql  .=" WHERE select_type = {$format} AND lugar = {$user_location}";
    $sql  .=" ORDER BY id DESC LIMIT 5";
    return find_by_sql($sql);
}
/*--------------------------------------------------------------*/
/* Busca los si existen estas cosas 
/*--------------------------------------------------------------*/
function lookup_fosis($select_type, $data_2, $place){
    $sql  =" SELECT * FROM formato_almacen ";
    $sql  .=" WHERE fo_sis = {$data_2} and lugar = {$place}";
    return find_by_sql($sql);
}
/*--------------------------------------------------------------*/
/* Busca los si existen estas cosas 
/*--------------------------------------------------------------*/
function lookup_fohomo($select_type, $data_1, $place){
    $sql  =" SELECT * FROM formato_almacen ";
    $sql  .=" WHERE fo_homo = {$data_1} and lugar = {$place}";
    return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Geter para estados 
/*--------------------------------------------------------------*/
function lookup_municipios(){
    $sql  ="SELECT id, name FROM municipality";
    return find_by_sql($sql);
}

function lookup_places(){
    $sql  ="SELECT id, place, pla_mun_id FROM places";
    return find_by_sql($sql);
}

function prueba_lookup1($place, $select_type, $start, $end){
$sql  =" SELECT DISTINCT registro FROM formato_almacen
        WHERE lugar = {$place}
        AND select_type = {$select_type}
        AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
        ORDER BY date_reg DESC";
    return find_by_sql($sql);
}

function lookup_disc($registro, $place, $select_type, $start, $end){
$sql  =" SELECT COUNT(registro) as val FROM formato_almacen
        WHERE registro = {$registro} 
        AND lugar = {$place}
        AND select_type = {$select_type}
        AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
        ORDER BY date_reg DESC ";
    return find_by_sql($sql);
}

function lookup_disc_1($registro, $place, $select_type, $start, $end){
$sql  =" SELECT sum(precio) as total, count(registro) as pagado FROM formato_almacen
        WHERE registro = {$registro} 
        AND Ref_Banca <> ''
        AND lugar = {$place}
        AND select_type = {$select_type}
        AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
        ORDER BY date_reg DESC ";
    return find_by_sql($sql);
}

function lookup_disc_2($registro, $place, $select_type, $start, $end){
$sql  =" SELECT sum(precio) as total, count(registro) as pagado FROM formato_almacen
        WHERE registro = {$registro} 
        AND lugar = {$place}
        AND select_type = {$select_type}
        AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
        ORDER BY date_reg DESC ";
    return find_by_sql($sql);
}

function max_min_formatoAlamacen($place, $select_type, $start, $end){
$sql  =" SELECT max(id) AS maxId, min(id) AS minID FROM formato_almacen
         WHERE lugar = {$place} AND select_type = {$select_type} AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59';";
    return find_by_sql($sql);
}

function lookuplast_format_start($place, $select_type)
{
  global $db;
  $sql = "SELECT fo_homo, fo_sis, fo_uni FROM formato_almacen
        WHERE select_type = {$select_type} AND lugar = {$place}
        ORDER BY cancel DESC, fo_homo DESC  
        LIMIT 1 ";
  $result = $db->query($sql);
  return($db->num_rows($result) === 0 ? true : false);
}

function lookuplast_format($place, $select_type){
$sql  =" SELECT fo_homo, fo_sis, fo_uni, registro, date_reg, precio FROM formato_almacen
        WHERE select_type = {$select_type} AND lugar = {$place}
        ORDER BY cancel DESC, fo_homo DESC  
        LIMIT 1;";
    return find_by_sql($sql);
}

function lookuplast_format_end($place){
$sql  =" SELECT last_move, select_type FROM cierre_formato
        WHERE place = $place
        ORDER BY last_move DESC  
        LIMIT 1;";
    return find_by_sql($sql);
}

function total_keyFormat_end($place){
$sql  ="SELECT SUM(restantes) AS total FROM format_key
        WHERE pla_ent = {$place} and process = 1";
    return find_by_sql($sql);
}

function search_keyFormat($place, $select_type){
$sql  ="SELECT a.id, a.id_fo_pro , a.ofi_ent, a.mun_ent, a.pla_ent, a.restantes, a.process, a.select_type, a.last_move, f.ra1_entr, f.ra2_entr
        From format_key a 
        LEFT JOIN rc_format_delivery f ON f.id = a.id_fo_pro 
        WHERE a.select_type = {$select_type} and a.pla_ent = $place and a.restantes <> 0 and a.process = 1
        ORDER BY last_move ASC
        LIMIT 1;";
    return find_by_sql($sql);
}

function search_keyFormat_notCero($place, $select_type){
$sql  ="SELECT a.id, a.id_fo_pro , a.ofi_ent, a.mun_ent, a.pla_ent, a.restantes, a.process, a.select_type, a.last_move, f.ra1_entr, f.ra2_entr
        From format_key a 
        LEFT JOIN rc_format_delivery f ON f.id = a.id_fo_pro 
        WHERE a.select_type = {$select_type} and a.pla_ent = $place and a.process = 1
        ORDER BY last_move desc
        LIMIT 1;";
    return find_by_sql($sql);
}

function search_all_keyFormats($place, $select_type) {
  $sql = "SELECT a.id, a.restantes, f.ra1_entr, f.ra2_entr
          FROM format_key a
          LEFT JOIN rc_format_delivery f ON f.id = a.id_fo_pro
          WHERE a.select_type = {$select_type} AND a.pla_ent = {$place} AND a.process = 1
          ORDER BY f.ra1_entr desc limit 5";
  return find_by_sql($sql);
}

function search_keyFormat_total($place, $select_type){
$sql  ="SELECT sum(a.restantes) as Total
        From format_key a 
        WHERE a.select_type = {$select_type} and a.pla_ent = $place and a.restantes <> 0 and a.process = 1
        ORDER BY last_move ASC";
    return find_by_sql($sql);
}

function search_keyFormat_end($place){
$sql  ="SELECT a.id, a.id_fo_pro , a.ofi_ent, a.mun_ent, a.pla_ent, a.restantes, a.process, a.select_type, a.last_move, f.ra1_entr, f.ra2_entr
        From format_key a 
        LEFT JOIN rc_format_delivery f ON f.id = a.id_fo_pro 
        WHERE a.pla_ent = $place and a.restantes <> 0 and a.process = 1
        ORDER BY last_move ASC
        LIMIT 1;";
    return find_by_sql($sql);
}

function total_keyFormat($place, $select_type){
$sql  ="SELECT SUM(restantes) AS total FROM format_key
        WHERE select_type= {$select_type} AND pla_ent = {$place} and process = 1";
    return find_by_sql($sql);
}

function date_total_end($place, $date){
$sql  ="  SELECT COUNT(id) AS total FROM formato_almacen
          WHERE lugar = {$place}
          AND date_reg BETWEEN '{$date}-01 00:00:00' AND '{$date}-31 23:59:59';";
    return find_by_sql($sql);
}


function get_format_key($place, $select_type){
$sql  ="SELECT a.id, a.id_fo_pro , a.ofi_ent, a.mun_ent, a.pla_ent, a.restantes, a.process, a.select_type, a.last_move, f.ra1_entr, f.ra2_entr
        From format_key a 
        LEFT JOIN rc_format_delivery f ON f.id = a.id_fo_pro 
        WHERE a.select_type = 1 AND a.pla_ent = 56 AND id_fo_pro = 4107
        ORDER BY last_move ASC;";
    return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
/* Fuciones para tablero de Admin
/*--------------------------------------------------------------*/

function date_total_admin_day($date){
$sql  ="  SELECT COUNT(id) AS total, COUNT(CASE WHEN select_type = 1 THEN 1 END) AS unico, COUNT(CASE WHEN select_type = 2 THEN 1 END) AS homologado, COUNT(CASE WHEN select_type = 3 THEN 1 END) AS marginal,
          COUNT(CASE WHEN select_type = 1 AND registro = 2 THEN 1 END) AS unico_cancel, COUNT(CASE WHEN select_type = 2 AND registro = 21 THEN 1 END) AS homologado_cancel  
          FROM formato_almacen
          WHERE date_reg BETWEEN '{$date} 00:00:00' AND '{$date} 23:59:59';";
    return find_by_sql($sql);
}

function date_total_admin_day_select($date, $select_type){
$sql  ="  SELECT COUNT(id) AS total FROM formato_almacen
          WHERE select_type = {$select_type}
          AND date_reg BETWEEN '{$date} 00:00:00' AND '{$date} 23:59:59'
        ;";
    return find_by_sql($sql);
}

function date_total_admin_month($date){
$sql  ="  SELECT COUNT(id) AS total, COUNT(CASE WHEN select_type = 1 THEN 1 END) AS unico, COUNT(CASE WHEN select_type = 2 THEN 1 END) AS homologado, COUNT(CASE WHEN select_type = 3 THEN 1 END) AS marginal,
          COUNT(CASE WHEN select_type = 1 AND registro = 2 THEN 1 END) AS unico_cancel, COUNT(CASE WHEN select_type = 2 AND registro = 21 THEN 1 END) AS homologado_cancel  
          FROM formato_almacen
          WHERE date_reg BETWEEN '{$date}-01 00:00:00' AND '{$date}-31 23:59:59';";
    return find_by_sql($sql);
}

function date_total_admin_month_select($date, $select_type){
$sql  ="  SELECT COUNT(id) AS total FROM formato_almacen
          WHERE select_type = {$select_type}
          AND date_reg BETWEEN '{$date}-01 00:00:00' AND '{$date}-31 23:59:59';";
    return find_by_sql($sql);
}

function date_total_admin(){
$sql  ="  SELECT COUNT(id) AS total, COUNT(CASE WHEN select_type = 1 THEN 1 END) AS unico, COUNT(CASE WHEN select_type = 2 THEN 1 END) AS homologado, COUNT(CASE WHEN select_type = 3 THEN 1 END) AS marginal,
          COUNT(CASE WHEN select_type = 1 AND registro = 2 THEN 1 END) AS unico_cancel, COUNT(CASE WHEN select_type = 2 AND registro = 21 THEN 1 END) AS homologado_cancel  
          FROM formato_almacen";
    return find_by_sql($sql);
}

function date_total_admin_select($select_type){
$sql  ="  SELECT COUNT(id) AS total FROM formato_almacen
          WHERE select_type = {$select_type};";
    return find_by_sql($sql);
}

function lookup_cierre_admin(){
    $sql  ="  SELECT a.id, a.last_move, a.select_type ,p.place, a.place as place_id ,a.fecha_inicio, a.fecha_final, a.file_path1, a.file_path2 
              FROM cierre_formato a
              LEFT JOIN places p ON a.place = p.id
              limit 5";
    return find_by_sql($sql);
}
function lookup_cierre_admin_month($date){
    $sql  ="  SELECT a.id, a.last_move, a.select_type ,p.place, a.place as place_id ,a.fecha_inicio, a.fecha_final, a.file_path1, a.file_path2 
              FROM cierre_formato a
              LEFT JOIN places p ON a.place = p.id
              WHERE a.last_move BETWEEN '{$date}-01 00:00:00' AND '{$date}-31 23:59:59'
              limit 5";
    return find_by_sql($sql);
}
function lookup_cierre_admin_day($date){
    $sql  ="  SELECT a.id, a.last_move, a.select_type ,p.place, a.place as place_id ,a.fecha_inicio, a.fecha_final, a.file_path1, a.file_path2 
              FROM cierre_formato a
              LEFT JOIN places p ON a.place = p.id
              WHERE a.last_move BETWEEN '{$date} 00:00:00' AND '{$date} 23:59:59'
              limit 5";
    return find_by_sql($sql);
}



/*--------------------------------------------------------------*/
/* 
/*--------------------------------------------------------------*/

function date_total($place, $select_type, $date){
$sql  ="  SELECT COUNT(id) AS total FROM formato_almacen
          WHERE select_type = {$select_type} 
          AND lugar = {$place}
          AND date_reg BETWEEN '{$date}-01 00:00:00' AND '{$date}-31 23:59:59';";
    return find_by_sql($sql);
}

function date_total_by_unic($place, $select_type, $date){
$sql  ="  SELECT a.registro, count(a.id) as total
          FROM formato_almacen a 
          WHERE a.select_type = {$select_type} AND a.LUGAR = {$place}
          AND a.date_reg BETWEEN '{$date}-01 00:00:00' AND '{$date}-31 23:59:59'
          GROUP BY a.registro;";
    return find_by_sql($sql);
}

function search_betweenKeyFormat($place, $noFo, $select){
$sql  ="  SELECT * FROM rc_format_delivery
          WHERE ra1_entr <= {$noFo} 
          AND ra2_entr > {$noFo} 
          AND format_entr = {$select}
          AND pla_entr = {$place}
          AND us_cancel = 0;";
    return find_by_sql($sql);
}

function search_betweenKeyFormat_pt2($place, $select, $id_ref){
$sql  ="  SELECT id FROM format_key
          WHERE id_fo_pro = {$id_ref} 
          AND select_type = {$select}
          AND pla_ent = {$place}
          AND process = 0;";
    return find_by_sql($sql);
}

function search_fromKeyFormat($place, $select, $id_ref){
$sql  ="  SELECT id FROM format_key 
          WHERE pla_ent = $place AND select_type = $select
          AND id_fo_pro <= $id_ref";
    return find_by_sql($sql);
}

function get_keyFormat($place, $select_type, $process){
$sql  ="SELECT a.id, a.id_fo_pro, a.ofi_ent, a.mun_ent, a.pla_ent, a.restantes, a.process, a.select_type, a.last_move,
        f.ra1_entr, f.ra2_entr
        FROM format_key a
        LEFT JOIN rc_format_delivery f ON a.id_fo_pro = f.id
        WHERE a.process = {$process} and a.select_type = {$select_type} and a.pla_ent = {$place}
        ORDER BY a.id ASC;";
    return find_by_sql($sql);
}

function get_lowestkey($place, $select_type){
$sql  ="SELECT a.id, f.ra1_entr, f.ra2_entr
        From format_key a 
        LEFT JOIN rc_format_delivery f ON f.id = a.id_fo_pro 
        WHERE a.select_type = {$select_type} and a.pla_ent = {$place} and a.process = 0
        ORDER BY f.id ASC
        LIMIT 1;";
    return find_by_sql($sql);
}

function get_lowestkey_1($place, $select_type){
$sql  ="SELECT a.id, f.ra1_entr, f.ra2_entr
        From format_key a 
        LEFT JOIN rc_format_delivery f ON f.id = a.id_fo_pro 
        WHERE a.select_type = {$select_type} and a.pla_ent = {$place} and a.process = 1 and a.restantes != 0
        ORDER BY last_move ASC
        LIMIT 1;";
    return find_by_sql($sql);
}

  function lookup_Key($range)
  {
    global $db;
    $sql = "SELECT group_name FROM user_groups WHERE group_name = '{$db->escape($val)}' LIMIT 1 ";
    $result = $db->query($sql);
    return($db->num_rows($result) === 0 ? true : false);
  }

  function lookUp_keyValue($select_type, $place, $start, $end){
    global $db;
    $sql = "  SELECT a.id, f.ra1_entr, f.ra2_entr
              From format_key a 
              LEFT JOIN rc_format_delivery f ON f.id = a.id_fo_pro 
              WHERE a.select_type = {$select_type} and a.pla_ent = {$place} and a.process = 1
              AND {$start} >= f.ra1_entr
              AND {$start} <= f.ra2_entr
              AND {$end} <= f.ra2_entr
              AND {$end} >= f.ra1_entr
              ORDER BY last_move ASC  ";
    $result = $db->query($sql);
    return($db->num_rows($result) === 0 ? false : true);
  }

  function lookUp_keyValue_start($select_type, $place, $start){
    global $db;
    $sql = "  SELECT a.id, f.ra1_entr, f.ra2_entr
              From format_key a 
              LEFT JOIN rc_format_delivery f ON f.id = a.id_fo_pro 
              WHERE a.select_type = {$select_type} and a.pla_ent = {$place} and a.process = 1
              AND {$start} >= f.ra1_entr
              AND {$start} <= f.ra2_entr
              ORDER BY last_move ASC  ";
    $result = $db->query($sql);
    return($db->num_rows($result) === 0 ? false : true);
  }

  function lookUp_keyValue_end($select_type, $place, $end){
    global $db;
    $sql = "  SELECT a.id, f.ra1_entr, f.ra2_entr
              From format_key a 
              LEFT JOIN rc_format_delivery f ON f.id = a.id_fo_pro 
              WHERE a.select_type = {$select_type} and a.pla_ent = {$place} and a.process = 1
              AND {$end} <= f.ra2_entr
              AND {$end} >= f.ra1_entr
              ORDER BY last_move ASC";
    $result = $db->query($sql);
    return($db->num_rows($result) === 0 ? false : true);
  }


  
function lookup_cierre($place){
    $sql  ="  SELECT a.id, a.last_move, a.select_type, a.place as place_id ,p.place, a.fecha_inicio, a.fecha_final, a.file_path1, a.file_path2 
              FROM cierre_formato a
              LEFT JOIN places p ON a.place = p.id
              WHERE a.place = {$place} ORDER BY ID DESC
              limit 5";
    return find_by_sql($sql);
}
  
function lookup_cierre_byid($place, $id){
    $sql  ="  SELECT a.id, a.last_move, a.select_type, p.place, a.fecha_inicio, a.fecha_final, a.file_path1, a.file_path2 
              FROM cierre_formato a
              LEFT JOIN places p ON a.place = p.id
              WHERE a.id = {$id}";
    return find_by_sql($sql);
}

function get_unic_formats(){
    $sql  ="SELECT p.place, a.lugar, p.pla_mun_id, COUNT(CASE WHEN a.select_type = 1 THEN 1 END) AS unico, COUNT(CASE WHEN a.select_type = 2 THEN 1 END) AS homologado, COUNT(CASE WHEN select_type = 3 THEN 1 END) AS marginal,
            COUNT(CASE WHEN a.select_type = 1 and a.registro = 2 THEN 1 END) AS unico_cancel, COUNT(CASE WHEN a.select_type = 2 and a.registro = 21 THEN 1 END) AS homologado_cancel, 
            COUNT(a.id) AS total_registrados, (SELECT SUM(restantes) FROM format_key WHERE pla_ent = a.lugar  AND process = 1) AS total_restantes
            FROM formato_almacen a
            LEFT JOIN places p ON p.id = a.lugar 
            GROUP BY a.lugar
            ORDER BY total_registrados DESC
            LIMIT 20;";
    return find_by_sql($sql);
}
function get_unic_formats_month($date){
    $sql  ="SELECT p.place, a.lugar, p.pla_mun_id, COUNT(CASE WHEN a.select_type = 1 THEN 1 END) AS unico, COUNT(CASE WHEN a.select_type = 2 THEN 1 END) AS homologado, COUNT(CASE WHEN select_type = 3 THEN 1 END) AS marginal,
            COUNT(CASE WHEN a.select_type = 1 and a.registro = 2 THEN 1 END) AS unico_cancel, COUNT(CASE WHEN a.select_type = 2 and a.registro = 21 THEN 1 END) AS homologado_cancel, 
            COUNT(a.id) AS total_registrados, (SELECT SUM(restantes) FROM format_key WHERE pla_ent = a.lugar  AND process = 1) AS total_restantes
            FROM formato_almacen a
            LEFT JOIN places p ON p.id = a.lugar 
            WHERE a.date_reg BETWEEN '{$date}-01 00:00:00' AND '{$date}-31 23:59:59'
            GROUP BY a.lugar
            ORDER BY total_registrados DESC
            LIMIT 20;";
    return find_by_sql($sql);
}
function get_unic_formats_day($date){
    $sql  ="SELECT p.place, a.lugar, p.pla_mun_id, COUNT(CASE WHEN a.select_type = 1 THEN 1 END) AS unico, COUNT(CASE WHEN a.select_type = 2 THEN 1 END) AS homologado, COUNT(CASE WHEN select_type = 3 THEN 1 END) AS marginal,
            COUNT(CASE WHEN a.select_type = 1 and a.registro = 2 THEN 1 END) AS unico_cancel, COUNT(CASE WHEN a.select_type = 2 and a.registro = 21 THEN 1 END) AS homologado_cancel, 
            COUNT(a.id) AS total_registrados, (SELECT SUM(restantes) FROM format_key WHERE pla_ent = a.lugar  AND process = 1) AS total_restantes
            FROM formato_almacen a
            LEFT JOIN places p ON p.id = a.lugar 
            WHERE a.date_reg BETWEEN '{$date} 00:00:00' AND '{$date} 23:59:59'
            GROUP BY a.lugar
            ORDER BY total_registrados DESC
            LIMIT 20;";
    return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
/* Funcion para prediccion 
/*--------------------------------------------------------------*/
function obtenerDatosMensuales($select_type, $place){
      global $db;

    $sql  ="SELECT YEAR(date_reg) AS año, MONTH(date_reg) AS mes, COUNT(id) AS total_mes, select_type, lugar
            FROM formato_almacen 
            WHERE select_type = '{$select_type}' AND LUGAR = '{$place}'
            GROUP BY año, mes
            ORDER BY año, mes asc;";

    $res = $db->query($sql);
    $datos = [];
    while ($row = $res->fetch_assoc()) {
        $datos[] = intval($row['total_mes']);
    }
    return $datos;
  }

function grafic_by_formato($select_type, $place, $year){
    $sql  ="SELECT YEAR(date_reg) AS año, MONTH(date_reg) AS mes, COUNT(*) AS 'data_month' FROM formato_almacen
            WHERE lugar = {$place} AND select_type = {$select_type} AND YEAR(date_reg) = '{$year}' AND MONTH(date_reg)
            GROUP BY año, mes
            ORDER BY año, mes asc;";
    return find_by_sql($sql);
}

function lookup_formatokey($id){
  global $db;
  $sql = "  SELECT process FROM format_key
            WHERE id = {$id}  ";
    return find_by_sql($sql);
}

  function verify_range($id_fomat, $select_type, $place){
    global $db; 
    $sql = "  SELECT id FROM formato_almacen
              WHERE fo_homo = {$id_fomat} AND select_type = {$select_type} and lugar = {$place}; ";
    $result = $db->query($sql);
    return($db->num_rows($result) === 0 ? false : true);
  }


  function lookUp_name_place($place, $select_type){
    global $db; 
    $sql = " SELECT * FROM format_key WHERE pla_ent = $place and select_type = $select_type limit 1; ";
    return find_by_sql($sql);
  }

  function get_Municipio_Oficialia($place){
    global $db;
    $sql = "SELECT p.pla_ofi, m.name
            FROM places p
            LEFT JOIN municipality m ON m.id = p.pla_mun_id
            WHERE p.id = $place;";
    return find_by_sql($sql);
  }

  function find_all_sumados($select_type, $place, $start, $end){
    global $db;
    $sql = "SELECT registro, COUNT(DISTINCT id) AS totales, SUM(precio) as suma 
            FROM formato_almacen WHERE select_type = $select_type AND lugar = $place AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' 
            GROUP BY registro;";
    return find_by_sql($sql);
  }

  function get_folios_mes($select_type, $place, $start, $end)
  {
    global $db;
    $sql = "SELECT DISTINCT d.id as id_find, f.id, f.pla_ent, f.restantes, d.ra1_entr, d.ra2_entr, f.last_move, d.first_mov, d.format_delive, f.pla_ent, f.select_type, d.assign_form_mov
            FROM format_key f
            LEFT JOIN rc_format_delivery d ON d.id = f.id_fo_pro
            WHERE f.pla_ent = {$place} AND f.select_type = {$select_type} AND d.assign_form_mov <= '{$end} 00:00:00' AND f.restantes != 0 ORDER BY id_find LIMIT 4;";
    return find_by_sql($sql);
  }

  function get_delivered_mes($select_type, $place, $start, $end){
    global $db;
    $sql = "SELECT DISTINCT d.format_delive, d.id as id_find, d.first_mov, f.id
            FROM format_key f
            LEFT JOIN rc_format_delivery d ON d.id = f.id_fo_pro
            WHERE d.first_mov BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' AND f.pla_ent = $place AND f.select_type = $select_type AND f.last_move LIMIT 4;";
    return find_by_sql($sql);
  }

  function get_lastFolio_bydate($select_type, $place, $start, $end){
    global $db;
    $sql = "SELECT fo_homo FROM formato_almacen 
            WHERE select_type = $select_type AND lugar = $place AND date_reg 
            BETWEEN '$start 00:00:00' AND '$end 23:59:59' 
            ORDER BY fo_homo DESC LIMIT 1;";
    return find_by_sql($sql);
  }

  function get_first_bydate($select_type, $place, $start, $end){
    global $db;
    $sql = "SELECT fo_homo FROM formato_almacen 
            WHERE select_type = $select_type AND lugar = $place AND date_reg 
            BETWEEN '$start 00:00:00' AND '$end 23:59:59' 
            ORDER BY fo_homo ASC LIMIT 1;";
    return find_by_sql($sql);
  }
  
  function get_id_folio($folio_num){
    global $db;
    $sql = "SELECT id FROM rc_format_delivery WHERE $folio_num BETWEEN ra1_entr AND ra2_entr;";
    return find_by_sql($sql);
  }

  function get_folios_mes_full($select_type, $place, $start, $end)
  {
    global $db;
    // usados_en_mes/ultimo_usado son acumulados hasta el fin del mes ($end),
    // no solo lo registrado dentro del mes: un folio usado antes del mes ya
    // cuenta como consumido, y uno usado despues del mes todavia cuenta como restante.
    //
    // El remanente se calcula con "format_delive - usados_en_mes" (al corte
    // $end) en vez de leer "f.restantes": ese campo es un contador EN VIVO que
    // se sigue decrementando despues de $end, asi que un lote que si tenia
    // folios disponibles al cierre del mes puede aparecer con restantes = 0
    // para cuando se genera el reporte (si esos folios se usaron en un mes
    // posterior).
    //
    // NO se exige que una caja este aceptada (format_key.process = 1) para
    // que cuente como restante -- una caja ya entregada cuenta aunque la
    // oficialia todavia no le de "aceptar" en Control de Recepcion. La
    // regla de exclusion es distinta segun si la caja esta aceptada o no
    // (ver el HAVING mas abajo):
    //   - Caja ACEPTADA (process = 1), tenga o no folios usados: se excluye
    //     SOLO si una caja posterior tambien ACEPTADA ya tiene uso real
    //     registrado (evidencia de que la oficialia de verdad empezo a
    //     trabajar en una caja mas nueva). La sola EXISTENCIA de una caja
    //     mas nueva -- aceptada o no -- no basta para retirar a una caja
    //     aceptada; hace falta evidencia de uso real en ALGUNA caja
    //     posterior aceptada. Ej.: caja de enero sin usar, caja de abril
    //     con uso real -> la de enero se retira. Caja de mayo sin usar,
    //     caja de julio TAMBIEN sin usar -> la de mayo NO se retira,
    //     porque nadie mas nuevo ha empezado a usarse todavia.
    //   - Caja SIN ACEPTAR (process = 0): se retira por CUALQUIER caja de
    //     un MES posterior (aceptada o no). O sea, una caja sin aceptar
    //     solo cuenta mientras sea la mas reciente que existe para ese
    //     lugar/formato.
    // Limitacion conocida y aceptada: en un lugar que JAMAS ha usado nada
    // de un formato, nunca hay "evidencia de uso real" que retire a nada,
    // asi que TODAS sus cajas aceptadas historicas se acumulan como
    // remanente (caso real: un lugar con 21 cajas viejas sumando 34,300
    // folios). Es un problema de datos de ese lugar en particular, a
    // revisar aparte -- este query ya no intenta adivinarlo.
    //
    // El LIMIT 50 de abajo es solo un tope de seguridad, no una regla de
    // negocio: la plantilla de Excel unicamente tiene espacio fijo para
    // mostrar 4 cajas en "RELACION DE FOLIOS SOBRANTES", asi que quien
    // arme el reporte debe mostrar nada mas las primeras 4 filas de este
    // resultado -- pero sumar el remanente de TODAS las filas devueltas
    // (no solo las 4 que se alcanzan a listar) para que el total nunca
    // quede corto.
    $sql = "SELECT d.id as id_find, d.ra1_entr, d.ra2_entr, d.format_delive, f.restantes,
                   d.mounth_entr, d.year_entr, d.assign_form_mov AS lote_assign_mov,
                   d.mounth_entr AS lote_mounth_entr, d.year_entr AS lote_year_entr,
                   f.process       AS lote_process,
                   COUNT(DISTINCT a.fo_homo) AS usados_en_mes,
                   MAX(a.fo_homo)   AS ultimo_usado,
                   MIN(a.fo_homo)   AS primero_usado,
                   (d.format_delive - COUNT(DISTINCT a.fo_homo)) AS remanente_hist
            FROM format_key f
            LEFT JOIN rc_format_delivery d ON d.id = f.id_fo_pro
            LEFT JOIN formato_almacen a
              ON  a.fo_homo BETWEEN d.ra1_entr AND d.ra2_entr
              AND a.select_type = f.select_type
              AND a.lugar       = f.pla_ent
              AND a.date_reg    <= '{$end} 23:59:59'
            WHERE f.pla_ent = {$place} AND f.select_type = {$select_type}
              AND d.assign_form_mov <= '{$end} 23:59:59'
            GROUP BY d.id
            HAVING remanente_hist > 0
              AND (
                    (lote_process = 1 AND NOT EXISTS (
                          SELECT 1
                          FROM format_key f2
                          JOIN rc_format_delivery d2 ON d2.id = f2.id_fo_pro
                          JOIN formato_almacen a2
                            ON  a2.fo_homo BETWEEN d2.ra1_entr AND d2.ra2_entr
                            AND a2.select_type = f2.select_type
                            AND a2.lugar       = f2.pla_ent
                            AND a2.date_reg   <= '{$end} 23:59:59'
                          WHERE f2.pla_ent = {$place} AND f2.select_type = {$select_type}
                            AND f2.process = 1
                            AND d2.assign_form_mov <= '{$end} 23:59:59'
                            AND d2.assign_form_mov > lote_assign_mov
                        ))
                    OR
                    (lote_process = 0 AND NOT EXISTS (
                          SELECT 1
                          FROM format_key f4
                          JOIN rc_format_delivery d4 ON d4.id = f4.id_fo_pro
                          WHERE f4.pla_ent = {$place} AND f4.select_type = {$select_type}
                            AND d4.assign_form_mov <= '{$end} 23:59:59'
                            AND (d4.year_entr > lote_year_entr
                                 OR (d4.year_entr = lote_year_entr AND d4.mounth_entr > lote_mounth_entr))
                        ))
                  )
            ORDER BY d.id
            LIMIT 50";
    return find_by_sql($sql);
  }

  // Encuentra el folio disponible mas bajo dentro de un lote (ra1..ra2) que no
  // se haya usado hasta la fecha de corte. A diferencia de "ultimo_usado + 1",
  // esto detecta folios saltados (ej. el 31 no registrado aunque ya se uso el 40).
  // Tambien regresa "hasta_hueco": donde termina ESE primer hueco especificamente
  // (el folio justo antes de que el uso se reanude), por si el uso continua
  // despues del hueco en vez de llegar hasta el final del lote.
  function get_primer_folio_restante($select_type, $place, $ra1, $ra2, $end)
  {
    global $db;
    $ra1 = (int)$ra1;
    $ra2 = (int)$ra2;
    $sql = "
      SELECT MIN(candidato) AS primer_restante
      FROM (
        SELECT
          CASE
            WHEN fila = 1 AND fo_homo > {$ra1} THEN {$ra1}
            WHEN fo_homo - anterior > 1 THEN anterior + 1
          END AS candidato
        FROM (
          SELECT
            fo_homo,
            LAG(fo_homo) OVER (ORDER BY fo_homo)        AS anterior,
            ROW_NUMBER()  OVER (ORDER BY fo_homo)        AS fila
          FROM (
            SELECT DISTINCT fo_homo
            FROM formato_almacen
            WHERE fo_homo BETWEEN {$ra1} AND {$ra2}
              AND select_type = {$select_type}
              AND lugar       = {$place}
              AND date_reg   <= '{$end} 23:59:59'
          ) usados
        ) huecos
        UNION ALL
        SELECT
          CASE
            WHEN MAX(fo_homo) IS NULL THEN {$ra1}
            WHEN MAX(fo_homo) < {$ra2} THEN MAX(fo_homo) + 1
          END AS candidato
        FROM formato_almacen
        WHERE fo_homo BETWEEN {$ra1} AND {$ra2}
          AND select_type = {$select_type}
          AND lugar       = {$place}
          AND date_reg   <= '{$end} 23:59:59'
      ) todos
      WHERE candidato IS NOT NULL";
    $resultado = find_by_sql($sql);
    $primer = isset($resultado[0]['primer_restante']) ? (int)$resultado[0]['primer_restante'] : null;

    $hasta_hueco = $ra2;
    if ($primer !== null) {
      $sql_siguiente = "SELECT MIN(fo_homo) AS siguiente_usado
                         FROM formato_almacen
                         WHERE fo_homo > {$primer} AND fo_homo <= {$ra2}
                           AND select_type = {$select_type}
                           AND lugar       = {$place}
                           AND date_reg   <= '{$end} 23:59:59'";
      $siguiente = find_by_sql($sql_siguiente);
      if (isset($siguiente[0]['siguiente_usado']) && $siguiente[0]['siguiente_usado'] !== null) {
        $hasta_hueco = (int)$siguiente[0]['siguiente_usado'] - 1;
      }
    }

    return [['primer_restante' => $primer, 'hasta_hueco' => $hasta_hueco]];
  }

  // Encuentra TODOS los huecos de folios sin usar dentro de un lote
  // (ra1..ra2), no solo el primero como get_primer_folio_restante(). Regresa
  // un array de ['desde' => int, 'hasta' => int] ordenado por desde.
  //
  // Necesario porque un lote puede tener uso intermitente (ej. folios 1-18
  // usados, 19 saltado, 20-23 usados, 24 saltado, 25-29 usados, el resto sin
  // tocar): ahi hay TRES huecos separados, no uno solo. Mostrar solo el
  // primero con la cantidad TOTAL de folios sin usar (como hacia el codigo
  // viejo) da un rango que no corresponde a la cantidad mostrada.
  //
  // Mismo patron de LAG() OVER que get_primer_folio_restante, pero en vez de
  // quedarse con el primer candidato, arma los 4 tipos de hueco posibles en
  // una sola consulta:
  //   1) hueco inicial (antes del primer folio usado, si empieza despues de ra1)
  //   2) huecos internos (entre un folio usado y el anterior, si la
  //      diferencia es mayor a 1)
  //   3) hueco final (despues del ultimo folio usado, si termina antes de ra2)
  //   4) caso sin ningun uso: todo el rango es un solo hueco (caso borde;
  //      en la practica calc_restante_lote() no llega a llamar esta funcion
  //      cuando usados = 0, pero se cubre por si se usa en otro contexto).
  function get_todos_los_huecos($select_type, $place, $ra1, $ra2, $end)
  {
    global $db;
    $ra1 = (int)$ra1;
    $ra2 = (int)$ra2;
    $sql = "
      SELECT desde, hasta FROM (
        SELECT {$ra1} AS desde, MIN(fo_homo) - 1 AS hasta
        FROM formato_almacen
        WHERE fo_homo BETWEEN {$ra1} AND {$ra2}
          AND select_type = {$select_type}
          AND lugar       = {$place}
          AND date_reg   <= '{$end} 23:59:59'
        HAVING MIN(fo_homo) > {$ra1}

        UNION ALL

        SELECT anterior + 1 AS desde, fo_homo - 1 AS hasta
        FROM (
          SELECT
            fo_homo,
            LAG(fo_homo) OVER (ORDER BY fo_homo) AS anterior
          FROM (
            SELECT DISTINCT fo_homo
            FROM formato_almacen
            WHERE fo_homo BETWEEN {$ra1} AND {$ra2}
              AND select_type = {$select_type}
              AND lugar       = {$place}
              AND date_reg   <= '{$end} 23:59:59'
          ) usados
        ) marcados
        WHERE fo_homo - anterior > 1

        UNION ALL

        SELECT MAX(fo_homo) + 1 AS desde, {$ra2} AS hasta
        FROM formato_almacen
        WHERE fo_homo BETWEEN {$ra1} AND {$ra2}
          AND select_type = {$select_type}
          AND lugar       = {$place}
          AND date_reg   <= '{$end} 23:59:59'
        HAVING MAX(fo_homo) < {$ra2}

        UNION ALL

        SELECT {$ra1} AS desde, {$ra2} AS hasta
        FROM DUAL
        WHERE NOT EXISTS (
          SELECT 1 FROM formato_almacen
          WHERE fo_homo BETWEEN {$ra1} AND {$ra2}
            AND select_type = {$select_type}
            AND lugar       = {$place}
            AND date_reg   <= '{$end} 23:59:59'
        )
      ) todos
      ORDER BY desde";
    return find_by_sql($sql);
  }

  // Fecha (año/mes) del primer folio que un lugar ALGUNA VEZ registro para
  // un formato dado, hasta el corte $end. Es el punto de referencia real de
  // "cuando esta oficina empezo a usar el sistema de verdad" -- reemplaza
  // una fecha fija, porque cada lugar empezo a capturar en un momento
  // distinto.
  function get_primer_ingreso($select_type, $place, $end)
  {
    $sql = "SELECT MIN(date_reg) AS primer_ingreso
            FROM formato_almacen
            WHERE select_type = {$select_type} AND lugar = {$place}
              AND date_reg <= '{$end} 23:59:59'";
    $resultado = find_by_sql($sql);
    return isset($resultado[0]['primer_ingreso']) ? $resultado[0]['primer_ingreso'] : null;
  }

  // Calcula los segmentos de folios sin usar y el restante total de un lote
  // (fila de get_folios_mes_full). Regresa ['segmentos' => [...], 'restante'
  // => int], donde cada segmento es ['desde', 'hasta', 'cantidad'] -- un
  // lote puede tener VARIOS segmentos separados si el uso fue intermitente
  // (ver get_todos_los_huecos), no solo uno.
  //
  // Regla de "remesa vieja": si el lote se entrego ANTES del mes en que ese
  // lugar registro su primer folio de verdad (get_primer_ingreso) Y ya
  // tiene folios usados, se asume que los folios ANTES del primer folio
  // realmente capturado ya se usaron por fuera del sistema (folios
  // salteados al inicio de una caja vieja) -- no cuentan como restante. Los
  // folios DESPUES del ultimo folio usado si cuentan como restante siempre,
  // sin importar que tan vieja sea la remesa. Ese remanente final es, por
  // definicion, un solo tramo continuo (nada se usa despues del ultimo
  // folio usado, no puede haber huecos ahi), asi que sigue siendo un solo
  // segmento en esta rama.
  //
  // Si el lote no tiene ningun folio usado (usados_en_mes = 0) esta regla
  // no aplica: se sigue considerando reserva abierta completa (ver el
  // filtro "NOT EXISTS" de get_folios_mes_full, que ya decide si una caja
  // sin tocar todavia cuenta como vigente) -- un solo segmento, el lote
  // entero.
  function calc_restante_lote($lote, $select_type, $place, $end)
  {
    $ra1           = (int)$lote['ra1_entr'];
    $format_delive = (int)$lote['format_delive'];
    $hasta_lote    = $ra1 + $format_delive - 1;
    $usados        = (int)$lote['usados_en_mes'];

    if ($usados > 0) {
      $year_entr   = (int)$lote['year_entr'];
      $mounth_entr = (int)$lote['mounth_entr'];

      $remesa_vieja   = false;
      $primer_ingreso = get_primer_ingreso($select_type, $place, $end);
      if ($primer_ingreso !== null) {
        $ref_year  = (int)date('Y', strtotime($primer_ingreso));
        $ref_month = (int)date('m', strtotime($primer_ingreso));
        $remesa_vieja = ($year_entr < $ref_year) || ($year_entr === $ref_year && $mounth_entr < $ref_month);
      }

      if ($remesa_vieja) {
        $ultimo_usado = (int)$lote['ultimo_usado'];
        $desde    = $ultimo_usado + 1;
        $hasta    = $hasta_lote;
        $restante = max(0, $hasta_lote - $ultimo_usado);
        $segmentos = [['desde' => $desde, 'hasta' => $hasta, 'cantidad' => $restante]];
      } else {
        $restante  = max(0, $format_delive - $usados);
        $segmentos = [];
        foreach (get_todos_los_huecos($select_type, $place, $ra1, $hasta_lote, $end) as $hueco) {
          $desde = (int)$hueco['desde'];
          $hasta = (int)$hueco['hasta'];
          $segmentos[] = ['desde' => $desde, 'hasta' => $hasta, 'cantidad' => $hasta - $desde + 1];
        }
      }
    } else {
      $restante  = $format_delive;
      $segmentos = [['desde' => $ra1, 'hasta' => $hasta_lote, 'cantidad' => $format_delive]];
    }

    return ['segmentos' => $segmentos, 'restante' => $restante];
  }

  function get_name_doc_anot($place){
  global $db;
  $sql  ="SELECT * FROM name_doc_anot WHERE pla_us = 0 or pla_us = $place";
  return find_by_sql($sql);
  }
  function get_name_doc_anot_true(){
    global $db;
    $sql  ="SELECT * FROM name_doc_anot;";
    return find_by_sql($sql);
  }


  function get_id_folios_by_date($select_type, $place, $start, $end){
  global $db;
  $sql  ="SELECT id FROM formato_almacen WHERE select_type = '{$select_type}' AND lugar = '{$place}' AND date_reg 
          BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' ORDER BY id ASC;";
  return find_by_sql($sql);
  }

  function get_newest_idticket(){
  global $db;
  $sql  ="SELECT id FROM cierre_formato ORDER BY id DESC LIMIT 1;";
  return find_by_sql($sql);
  }

  function get_last_ticket_number($select_type, $place){
  global $db;
  $sql  ="SELECT id, fecha_final FROM cierre_formato WHERE select_type = '{$select_type}' AND place = '{$place}' ORDER BY id DESC LIMIT 1";
  return find_by_sql($sql);
  }

  function find_nom_oficial($place){
  global $db;
  $sql  ="SELECT a.place, u.name, u.ap_pat, u.ap_mat FROM places a
          LEFT JOIN users u on u.id = a.pla_resp
          WHERE a.id=$place and a.active='1' LIMIT 1;";
  return find_by_sql($sql);
  }

  function get_name_doc_unic(){
  global $db;
  $sql  ="SELECT name,id FROM name_doc_unic";
  return find_by_sql($sql);
  }

?>