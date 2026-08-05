<?php
  require_once('includes/load.php');




/*--------------------------------------------------------------*/
/* Function for find all database table rows by table name
/*--------------------------------------------------------------*/
function check($code) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT pro_code FROM `products` WHERE pro_code='{$db->escape($code)}'");
  }
}


/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos Lugares
/*--------------------------------------------------------------*/
function find_all_place_active($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1' ORDER BY place ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos Lugares
/*--------------------------------------------------------------*/
function find_ofi_place_active($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE pla_ofi_ubi='1' AND active='1' ORDER BY place ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos para Brigadas
/*--------------------------------------------------------------*/
function find_inst_brig($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE dep_active_brig='1' AND active='1'");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos Ocupacion
/*--------------------------------------------------------------*/
function find_allactiveocupasc($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1' ORDER BY ocupa_name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos Escolaridad
/*--------------------------------------------------------------*/
function find_allactivesholasc($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1' ORDER BY schol_name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos de Captura
/*--------------------------------------------------------------*/
function find_allactivecapt($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE user_dept='20' AND active='1' ORDER BY id DESC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos tipo de Acta Captura de Libro
/*--------------------------------------------------------------*/
function find_capbookactive($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE act_cap='1' and active='1'");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos de Soporte
/*--------------------------------------------------------------*/
function find_allactivesuport($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE user_dept='1' AND active='1' ORDER BY id DESC");
  }
}

function find_us_oper($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE user_dept='1' AND user_enc='5' AND active='1' ORDER BY id DESC");
  }
}


function find_alluserinsol($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1' ORDER BY name ASC");
  }
}

function find_alluserinsolstatus($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE status='1' and active='1' ORDER BY name ASC");
  }
}


/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos
/*--------------------------------------------------------------*/

function find_user_for_report_cap($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE (user_dept IN ('1','20') AND status='1' and active='1') ORDER BY name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Brigada List
/*--------------------------------------------------------------*/
function find_allactivebrig($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT a.id,a.brig_descrip,a.brig_dat,a.brig_depend,a.active,m.name AS 'munic'
     FROM {$db->escape($table)} a LEFT JOIN municipality m ON m.id = a.brig_mun WHERE a.active='1' and a.brig_dat <= NOW() - 1 ORDER BY a.brig_dat DESC LIMIT 7");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Brigada List
/*--------------------------------------------------------------*/
function find_allactivebrighistoric($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT a.id,a.brig_descrip,a.brig_dat,a.brig_depend,a.active,m.name AS 'munic',a.brig_hist
     FROM {$db->escape($table)} a LEFT JOIN municipality m ON m.id = a.brig_mun WHERE a.active='1' and a.brig_hist='1' ORDER BY a.brig_dat ASC LIMIT 7");
  }
}


/*--------------------------------------------------------------*/
/* Funcion Total de Capturas
/*--------------------------------------------------------------*/
function count_capt($table) {
  global $db;
  $date1 = make_date("Y-m-d");
  $date2 = make_date("Y-m-d");
  $date1  = date("Y-m-d", strtotime($date1));
  $date2  = date("Y-m-d", strtotime($date2));
  if(tableExists($table))
  {
    return find_by_sql("SELECT u.name, COUNT(*) FROM {$db->escape($table)} a LEFT JOIN users u ON u.id = a.us_assign WHERE a.us_assign <> '0' AND a.last_mov BETWEEN '{$date1} 00:00:00' AND '{$date2} 23:59:59' AND a.are_assign = '20' AND a.active='1' GROUP BY `us_assign`");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Total de Capturas
/*--------------------------------------------------------------*/
function count_capt2($table) {
  global $db;
  $date1 = make_date("Y-m-d");
  $date2 = make_date("Y-m-d");
  $date1  = date("Y-m-d", strtotime($date1));
  $date2  = date("Y-m-d", strtotime($date2));
  if(tableExists($table))
  {
    return find_by_sql("SELECT u.name, COUNT(*) FROM {$db->escape($table)} a LEFT JOIN users u ON u.id = a.us_assign WHERE a.us_assign <> '0' AND a.are_assign = '20' AND a.active='1' GROUP BY `us_assign`");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Por Orden en Nombre
/*--------------------------------------------------------------*/
function find_allOrdus($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE user_inhab='1' AND active='1' ORDER BY name ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Por Orden en Nombre
/*--------------------------------------------------------------*/
function find_allOrdmod($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} WHERE active='1' ORDER BY name_mod ASC");
  }
}

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Marca por Orden
/*--------------------------------------------------------------*/
function find_allmark($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM {$db->escape($table)} ORDER BY name_mark ASC");
  }
}

/*--------------------------------------------------------------*/
/* Function for Perform queries
/*--------------------------------------------------------------*/
function find_by_sql($sql)
{
  global $db;
  $result = $db->query($sql);
  $result_set = $db->while_loop($result);
 return $result_set;
}
/*--------------------------------------------------------------*/
/*  Function for Find data from table by id
/*--------------------------------------------------------------*/
function find_by_id($table,$id)
{
  global $db;
  $id = (int)$id;
    if(tableExists($table)){
          $sql = $db->query("SELECT * FROM {$db->escape($table)} WHERE id='{$db->escape($id)}' LIMIT 1");
          if($result = $db->fetch_assoc($sql))
            return $result;
          else
            return null;
     }
}


function find_by_id_sub($table,$id)
{
  global $db;
  $id = (int)$id;
    if(tableExists($table)){
          $sql = $db->query("SELECT * FROM {$db->escape($table)} WHERE id_sub='{$db->escape($id)}' LIMIT 1");
          if($result = $db->fetch_assoc($sql))
            return $result;
          else
            return null;
     }
}

function find_by_id_sub_no_Limit($table,$id)
{
  global $db;
  $sql   =" SELECT * FROM $table";
  $sql  .=" WHERE id_sub= $id";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/*  Funcion Tabla place
/*--------------------------------------------------------------*/
function find_by_place($ofi,$muni)
{
  global $db;
  $id = (int)$id;
    if(tableExists($table)){
          $sql = $db->query("SELECT * FROM places WHERE pla_ofi='$ofi' and pla_mun_id='$muni' and active='1' LIMIT 1");
          if($result = $db->fetch_assoc($sql))
            return $result;
          else
            return null;
     }
}

/*--------------------------------------------------------------*/
/*  Funcion Tabla ip_ofi
/*--------------------------------------------------------------*/
function find_by_ip($ofi,$muni)
{
  global $db;
  $id = (int)$id;
    if(tableExists($table)){
          $sql = $db->query("SELECT * FROM ip_ofi WHERE ip_ofi='$ofi' and ip_mun='$muni' and active='1' LIMIT 1");
          if($result = $db->fetch_assoc($sql))
            return $result;
          else
            return null;
     }
}

/*--------------------------------------------------------------*/
/* Function Agregar Asistencia de Asistencia de Brigada 
/*--------------------------------------------------------------*/
function add_fol($dept_asist,$us_asist,$brigada,$brig_dat,$brig_mun,$useradd,$date)
{
  global $db;
    $sql = "INSERT INTO brig_asist (";
    $sql .= " `us_asist`,`brigada`,`brig_dat`,`brig_mun`,`us_dept`,`active`,`us_add`,`us_mod`,`first_mov`,`last_mov`";
    $sql .= " ) VALUES (";
    $sql .= " '{$db->escape($us_asist)}','$brigada','{$db->escape($brig_dat)}','{$db->escape($brig_mun)}','{$db->escape($dept_asist)}','1','{$db->escape($useradd)}','0','{$db->escape($date)}','{$db->escape($date)}'";
    $sql .= " )";
    $db->query($sql);
    return ($db->affected_rows() === 1) ? true : false;
}


/*--------------------------------------------------------------*/
/* Function for Count id  By table name
/*--------------------------------------------------------------*/

function count_by_id($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM ".$db->escape($table);
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}


/*--------------------------------------------------------------*/
/* Fichas de Brigadas
/*--------------------------------------------------------------*/

/*--------------------------------------------------------------*/
   /* Function for Finding all product name
   /* JOIN with categorie  and media database table
   /*--------------------------------------------------------------*/
   function join_service_table(){
    global $db;
    $sql  =" SELECT s.id,s.service_descrip,u.area_name,s.active";
   $sql  .=" FROM service s";
   $sql  .=" LEFT JOIN user_area u ON u.id = s.dept_tram";
   $sql  .=" WHERE s.active='1'";
   $sql  .=" ORDER BY s.id ASC";
   return find_by_sql($sql);

  }

/*---Ficha Nacimiento-----------------------------------------------------*/
function count_by_idfichnac1($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_1` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichnac2($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_2` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichnac3($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_3` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*---Ficha Matrimonio-----------------------------------------------------*/

function count_by_idfichmat1($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_1` = '3' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichmat2($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_2` = '3' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichmat3($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_3` = '3' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*---Ficha Defuncion-----------------------------------------------------*/

function count_by_idfichdef1($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_1` = '2' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichdef2($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_2` = '2' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichdef3($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_tipact_3` = '2' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}


/*---Ficha Total Activas-----------------------------------------------------*/
function count_by_idfichactive1($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_activeact_1` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichactive2($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_activeact_2` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichactive3($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_activeact_3` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichactive4($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_activeact_4` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_by_idfichactive5($table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE `sagreg_activeact_5` = '1' and active='1'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}


/*--------------------------------------------------------------*/
/* Function for Count id  By table name
/*--------------------------------------------------------------*/

function count_by_idfech($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos
/*--------------------------------------------------------------*/

function count_by_idactfetch($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Llamadas
/*--------------------------------------------------------------*/

function count_by_sol1($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '1' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Usuario Presente
/*--------------------------------------------------------------*/

function count_by_sol2($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '2' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Oficialia
/*--------------------------------------------------------------*/

function count_by_sol3($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '3' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Relaciones Exteriores
/*--------------------------------------------------------------*/

function count_by_sol4($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '4' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por ACTAMEX
/*--------------------------------------------------------------*/

function count_by_sol5($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '5' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Interno
/*--------------------------------------------------------------*/

function count_by_sol6($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '6' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Activos Por Otros
/*--------------------------------------------------------------*/

function count_by_sol10($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $date  = date("Y-m", strtotime($date));
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_enc = '10' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}



/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Abiertos
/*--------------------------------------------------------------*/

function count_by_idopen($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Para Captura Hoy para Administracion
/*--------------------------------------------------------------*/

function count_by_nowcapadmin($uarea,$date1,$date2,$table){
  global $db;
  $date1  = date("Y-m-d", strtotime($date1));
  $date2  = date("Y-m-d", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE  (are_assign = '{$uarea}' AND active='1' AND last_mov BETWEEN '{$date1} 00:00:00' AND '{$date2} 23:59:59') ";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Para Captura Total para Administracion
/*--------------------------------------------------------------*/

function count_by_totalcapadmin($uarea,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE  (are_assign = '{$uarea}' AND active='1') ";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Para Captura No Asignados para Administracion
/*--------------------------------------------------------------*/

function count_by_noassigncapadmin($uarea,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE  (solu_act IN ('1','6') AND are_assign = '{$uarea}' AND us_assign = '0' AND active='1') ";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Para Captura Asignados para Administracion
/*--------------------------------------------------------------*/

function count_by_assigncapadmin($uarea,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE  (solu_act IN ('1','6') AND are_assign = '{$uarea}' AND us_assign <> '0' AND active='1') ";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}


/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Para Captura Hoy
/*--------------------------------------------------------------*/

function count_by_nowcap($usid,$date1,$date2,$table){
  global $db;
  $date1  = date("Y-m-d", strtotime($date1));
  $date2  = date("Y-m-d", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_assign='{$usid}' and last_mov BETWEEN '{$date1} 00:00:00' AND '{$date2} 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Para Captura Total
/*--------------------------------------------------------------*/

function count_by_totalcap($usid,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_assign='{$usid}' ";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Abiertos Para Captura
/*--------------------------------------------------------------*/

function count_by_opencap($usid,$date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE (solu_act IN ('1','6') AND us_assign='{$usid}' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59' AND active='1') ";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Abiertos Activos
/*--------------------------------------------------------------*/

function count_by_idactopen($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='1' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos En Proceso
/*--------------------------------------------------------------*/

function count_by_idproc($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='2' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos En Proceso Activos
/*--------------------------------------------------------------*/

function count_by_idactproc($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='2' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos
/*--------------------------------------------------------------*/

function count_by_idres($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='4' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos Activos
/*--------------------------------------------------------------*/

function count_by_idactres($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='4' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos
/*--------------------------------------------------------------*/

function count_by_iderr($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='3' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos Activos
/*--------------------------------------------------------------*/

function count_by_idacterr($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='3' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Cerrados
/*--------------------------------------------------------------*/

function count_by_idcerr($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='5' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Cerrados Activos
/*--------------------------------------------------------------*/

function count_by_idactcerr($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='5' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Nacimiento
/*--------------------------------------------------------------*/

function count_by_idnac($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Nacimiento Activo
/*--------------------------------------------------------------*/

function count_by_idnacact($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='1' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Defuncion
/*--------------------------------------------------------------*/

function count_by_iddef($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='2' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Defuncion Activo
/*--------------------------------------------------------------*/

function count_by_iddefact($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='2' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Matrimonio
/*--------------------------------------------------------------*/

function count_by_idmatri($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='3' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Matrimonio Activo
/*--------------------------------------------------------------*/

function count_by_idmatriact($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='3' and active='1' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}


/*--------------------------------------------------------------*/
/* Determine if database table exists
/*--------------------------------------------------------------*/
function tableExists($table){
  static $cache = array();
  if(array_key_exists($table, $cache))
      return $cache[$table];

  global $db;
  $table_exit = $db->query('SHOW TABLES FROM '.DB_NAME.' LIKE "'.$db->escape($table).'"');
      if($table_exit) {
        if($db->num_rows($table_exit) > 0)
              return $cache[$table] = true;
         else
              return $cache[$table] = false;
      }
  }
 /*--------------------------------------------------------------*/
 /* Login with the data provided in $_POST,
 /* coming from the login form.
/*--------------------------------------------------------------*/
  function authenticate($username='', $password='') {
    global $db;
    $username = $db->escape($username);
    $password = $db->escape($password);
    $sql  = sprintf("SELECT id,username,password,user_level FROM users WHERE username ='%s' LIMIT 1", $username);
    $result = $db->query($sql);
    if($db->num_rows($result)){
      $user = $db->fetch_assoc($result);
      $password_request = sha1($password);
      if($password_request === $user['password'] ){
        return $user['id'];
      }
    }
   return false;
  }
  /*--------------------------------------------------------------*/
  /* Login with the data provided in $_POST,
  /* coming from the login_v2.php form.
  /* If you used this method then remove authenticate function.
 /*--------------------------------------------------------------*/
   function authenticate_v2($username='', $password='') {
     global $db;
     $username = $db->escape($username);
     $password = $db->escape($password);
     $sql  = sprintf("SELECT id,username,password,user_level FROM users WHERE username ='%s' LIMIT 1", $username);
     $result = $db->query($sql);
     if($db->num_rows($result)){
       $user = $db->fetch_assoc($result);
       $password_request = sha1($password);
       if($password_request === $user['password'] ){
         return $user;
       }
     }
    return false;
   }


  /*--------------------------------------------------------------*/
  /* Find current log in user by session id
  /*--------------------------------------------------------------*/
  function current_user(){
      static $current_user;
      global $db;
      if(!$current_user){
         if(isset($_SESSION['user_id'])):
             $user_id = intval($_SESSION['user_id']);
             $current_user = find_by_id('users',$user_id);
        endif;
      }
    return $current_user;
  }

  /*--------------------------------------------------------------*/
  /* Muestra Todos los Usuarios Activos (No Desabilitados)
  /* Unido con la Tabla de Grupos
  /*--------------------------------------------------------------*/
  function find_all_user(){
      global $db;
      $results = array();
      $sql = "SELECT u.id,u.name,u.ap_pat,u.ap_mat,u.username,u.user_level,u.status,u.user_enc,e.enc_name,u.last_login,";
      $sql .="g.group_name,a.area_name ";
      $sql .="FROM users u ";
      $sql .="LEFT JOIN user_groups g ON g.group_level=u.user_level ";
      $sql .="LEFT JOIN user_area a ON a.area_asig=u.user_dept ";
      $sql .="LEFT JOIN user_enc e ON e.enc_asig=u.user_enc ";
      $sql .="WHERE (u.active = '1')";
      $sql .="ORDER BY u.name ASC";
      $result = find_by_sql($sql);
      return $result;
  }

  /*--------------------------------------------------------------*/
  /* Usuarios Incompletos
  /*--------------------------------------------------------------*/
  function find_all_user_inc(){
    global $db;
    $results = array();
    $sql = "SELECT u.id,u.name,u.ap_pat,u.ap_mat,u.cp_inf,u.username,u.user_level,u.status,u.user_enc,e.enc_name,u.last_login,";
    $sql .="g.group_name,a.area_name,p.place AS 'us_place' ";
    $sql .="FROM users u ";
    $sql .="LEFT JOIN user_groups g ON g.group_level=u.user_level ";
    $sql .="LEFT JOIN user_area a ON a.area_asig=u.user_dept ";
    $sql .="LEFT JOIN user_enc e ON e.enc_asig=u.user_enc ";
    $sql .="LEFT JOIN places p ON p.id = u.pla_us ";
    $sql .="WHERE (u.active = '1')";
    $sql .="ORDER BY u.cp_inf ASC";
    $result = find_by_sql($sql);
    return $result;
}
  /*--------------------------------------------------------------*/
  /* Function to update the last log in of a user
  /*--------------------------------------------------------------*/

 function updateLastLogIn($user_id)
	{
		global $db;
    $date = make_date();
    $sql = "UPDATE users SET last_login='{$date}' WHERE id ='{$user_id}' LIMIT 1";
    $result = $db->query($sql);
    return ($result && $db->affected_rows() === 1 ? true : false);
  }
  
 /*--------------------------------------------------------------*/
 /* Online User
 /*--------------------------------------------------------------*/
function use_online($user_id)
{
  global $db;
  $sql = "UPDATE users SET us_online = '1' WHERE id ='$user_id'";
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

/*--------------------------------------------------------------*/
 /* Offline User
 /*--------------------------------------------------------------*/
 function use_offline($user_id)
 {
   global $db;
   $sql = "UPDATE users SET us_online = '0' WHERE id ='$user_id'";
   $result = $db->query($sql);
   return ($result && $db->affected_rows() === 1 ? true : false);
 }


/*--------------------------------------------------------------*/
 /* Log Users In
 /*--------------------------------------------------------------*/
 function use_login($user_id,$username,$osname,$browser,$sessionlog)
 {
  global $db;
  $sql  = "INSERT INTO user_log (";
  $sql .=" id_user,ip,log,os_log,bro_log,agent_log,session";
  $sql .=") VALUES (";
  $sql .=" '{$user_id}','{$_SERVER['REMOTE_ADDR']}','Ingresa: {$username}','{$osname}','{$browser}','{$_SERVER['HTTP_USER_AGENT']}','{$sessionlog}'";
  $sql .=")"; 
  return find_by_sql($sql);

}/*--------------------------------------------------------------*/
 /* Log Users In
 /*--------------------------------------------------------------*/
 function use_logerr($username,$osname,$browser,$sessionlog)
 {
  global $db;
  $sql  = "INSERT INTO user_log (";
  $sql .=" id_user,ip,log,os_log,bro_log,agent_log,session";
  $sql .=") VALUES (";
  $sql .=" '0','{$_SERVER['REMOTE_ADDR']}','Error: Usuario: {$username}','{$osname}','{$browser}','{$_SERVER['HTTP_USER_AGENT']}','{$sessionlog}'";
  $sql .=")";
  return find_by_sql($sql);

}

  /*--------------------------------------------------------------*/
  /* Find all Group name
  /*--------------------------------------------------------------*/
  function find_by_groupName($val)
  {
    global $db;
    $sql = "SELECT group_name FROM user_groups WHERE group_name = '{$db->escape($val)}' LIMIT 1 ";
    $result = $db->query($sql);
    return($db->num_rows($result) === 0 ? true : false);
  }
  /*--------------------------------------------------------------*/
  /* Find group level
  /*--------------------------------------------------------------*/
  function find_by_groupLevel($level)
  {
    global $db;
    $sql = "SELECT group_level FROM user_groups WHERE group_level = '{$db->escape($level)}' LIMIT 1 ";
    $result = $db->query($sql);
    return($db->num_rows($result) === 0 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Find Status Active
  /*--------------------------------------------------------------*/
  function find_by_statususer($status)
  {
    global $db;
    $sql = "SELECT * FROM users WHERE id = '{$db->escape($status)}' LIMIT 1 ";
    $result = $db->query($sql);
    return($db->num_rows($result) === 0 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Function for cheaking which user level has access to page
  /*--------------------------------------------------------------*/
   function page_require_level($require_level){
     global $session;
     $current_user = current_user();
     $login_level = find_by_groupLevel($current_user['user_level']);
    //if Usuario Inactivo
     if($current_user['status'] === '0'):
            $session->msg('d','Este Usurio esta inactivo! Favor de Contactar al Administrador');
            redirect('home.php',false);
    //if user not login
     elseif (!$session->isUserLoggedIn(true)):
          $session->msg('d','Por favor Iniciar sesión...');
          redirect('index.php', false);
      //if Group status Deactive
     elseif($login_level['group_status'] === '0'):
           $session->msg('d','Este nivel de Usuario esta inactivo!');
           redirect('home.php',false);
      //cheackin log in User level and Require level is Less than or equal to
     elseif($current_user['user_level'] <= (int)$require_level):
              return true;
    else:
            $session->msg("d", "¡Lo siento!  no tienes permiso para ver la página.");
            redirect('home.php', false);
        endif;
     }

  /*--------------------------------------------------------------*/
  /* Function for Finding all product name
  /* JOIN with categorie  and media database table
  /*--------------------------------------------------------------*/
  function join_procesequipdown_table(){
  global $db;
  $sql  =" SELECT p.id AS '1025RGA',c.name_cat AS '4257RGA',k.name_mark AS '5782RGA',p.buy_price 'Precio Compra',p.pro_mun,y.name AS 'munic',p.pro_ofi,";
  $sql  .=" g.name_mod AS '6971RGA',p.pro_ser AS '7818RGA',p.pro_des AS '11764RGA',p.quantity AS 'Cantidad-Remover',";
  $sql  .=" p.sale_price 'Precio Venta',f.file_des AS '12364RGA',p.pro_code_int,";
  $sql  .=" s.name_sta AS '10358RGA',p.date,f.file_name AS '2048RGA',p.pro_code AS '3357RGA',u.name AS '12853RGA', u.user_dept AS '13742RGA',p.bajapro_fech ";
  $sql  .=" FROM products p";
  $sql  .=" LEFT JOIN categories c ON c.id = p.categorie_id";
  $sql  .=" LEFT JOIN media m ON m.id = p.media_id";
  $sql  .=" LEFT JOIN model f ON f.id = p.pro_mod";
  $sql  .=" LEFT JOIN mark k ON k.id = p.pro_mark";
  $sql  .=" LEFT JOIN status s ON s.id = p.pro_stat";
  $sql  .=" LEFT JOIN model g ON g.id = p.pro_mod";
  $sql  .=" LEFT JOIN users u ON u.id = p.pro_asign";
  $sql  .=" LEFT JOIN municipality y ON m.id = p.pro_mun";
  $sql  .=" WHERE pro_stat='10'";
  $sql  .=" ORDER BY 3357RGA ASC";
  return find_by_sql($sql);
  }

  function join_product_tableALL($table,$id){
   global $db;
   $sql  =" SELECT p.id AS '1025RGA',c.name_cat AS '4257RGA',k.name_mark AS '5782RGA',p.buy_price 'Precio Compra',p.pro_mun,y.name AS 'munic',p.pro_ofi,";
  $sql  .=" g.name_mod AS '6971RGA',p.pro_ser AS '7818RGA',p.pro_des AS '11764RGA',p.quantity AS 'Cantidad-Remover',";
  $sql  .=" p.sale_price 'Precio Venta',f.file_des AS '12364RGA',";
  $sql  .=" s.name_sta AS '10358RGA',p.date,f.file_name AS '2048RGA',p.pro_code AS '3357RGA',u.name AS '12853RGA', u.user_dept AS '13742RGA' ";
  $sql  .=" FROM products p";
  $sql  .=" LEFT JOIN categories c ON c.id = p.categorie_id";
  $sql  .=" LEFT JOIN media m ON m.id = p.media_id";
  $sql  .=" LEFT JOIN model f ON f.id = p.pro_mod";
  $sql  .=" LEFT JOIN mark k ON k.id = p.pro_mark";
  $sql  .=" LEFT JOIN status s ON s.id = p.pro_stat";
  $sql  .=" LEFT JOIN model g ON g.id = p.pro_mod";
  $sql  .=" LEFT JOIN users u ON u.id = p.pro_asign";
  $sql  .=" LEFT JOIN municipality y ON m.id = p.pro_mun";
  $sql  .=" WHERE p.id='$id' LIMIT 1";
  return find_by_sql($sql);

 }

 /*--------------------------------------------------------------*/
   /* Numero maximo de Codigo 
  /*--------------------------------------------------------------*/

   function see_numberequip(){
    global $db;
    $sql  =" SELECT `pro_code` FROM products";
    $sql  .=" WHERE `pro_code` BETWEEN '1000' AND '9000'";
    $sql  .=" ORDER BY pro_code DESC LIMIT 1";
   return find_by_sql($sql);
 
  }

  /*--------------------------------------------------------------*/
   /* Numero maximo de Codigo 
  /*--------------------------------------------------------------*/

  function see_asist($asist){
    global $db;
    $sql  =" SELECT * FROM brig_asist";
    $sql  .=" WHERE `us_asist` = $asist";
    $sql  .=" ORDER BY brig_dat DESC LIMIT 10";
   return find_by_sql($sql);
 
  }

   /*--------------------------------------------------------------*/
   /* Function for Finding all product name
   /* JOIN with categorie  and media database table
   /*--------------------------------------------------------------*/
  function join_product_table_recent(){
    global $db;
    $sql  =" SELECT p.id AS '1025RGA',c.name_cat AS '4257RGA',k.name_mark AS '5782RGA',p.buy_price 'Precio Compra',";
   $sql  .=" g.name_mod AS '6971RGA',p.pro_ser AS '7818RGA',p.pro_des AS '11764RGA',p.quantity AS 'Cantidad-Remover',";
   $sql  .=" p.sale_price 'Precio Venta',f.file_des AS '12364RGA',";
   $sql  .=" s.name_sta AS '10358RGA',p.date,f.file_name AS '2048RGA',p.pro_code AS '3357RGA',p.pro_code_int";
   $sql  .=" FROM products p";
   $sql  .=" LEFT JOIN categories c ON c.id = p.categorie_id";
   $sql  .=" LEFT JOIN media m ON m.id = p.media_id";
   $sql  .=" LEFT JOIN model f ON f.id = p.pro_mod";
   $sql  .=" LEFT JOIN mark k ON k.id = p.pro_mark";
   
   $sql  .=" LEFT JOIN status s ON s.id = p.pro_stat";
   $sql  .=" LEFT JOIN model g ON g.id = p.pro_mod";
   $sql  .=" ORDER BY p.first_mov DESC LIMIT 10;";
   return find_by_sql($sql);

  }


  /*--------------------------------------------------------------*/
   /* Function for Finding all Model name
   /* JOIN with categorie  and media database table
   /*--------------------------------------------------------------*/
   function join_model_table_recent(){
    global $db;
    $sql    =" SELECT x.id,k.name_mark,x.name_mod,x.file_des,x.file_name FROM model x";
    $sql  .= " LEFT JOIN mark k ON k.id = x.mark_mod";
    $sql  .="  ORDER BY x.last_mov DESC LIMIT 10;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Function for Finding all Model name
   /* JOIN with categorie  and media database table
   /*--------------------------------------------------------------*/
   function join_docs_table_recent(){
    global $db;
    $sql    =" SELECT x.id,k.name_mark,x.name_mod,x.file_des,x.file_name,x.file_type,x.file_dir FROM cont_doc x";
    $sql  .= " LEFT JOIN mark k ON k.id = x.mark_mod";
    $sql  .="  ORDER BY x.last_mov DESC LIMIT 10;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Comentarios
   /* JOIN 
   /*--------------------------------------------------------------*/
   function join_comment(){
    global $db;
    $sql  =" SELECT a.id,a.rep_act,a.solu_act,a.det_sol_act,a.fech_atend,a.prio_act,a.tip_enc,a.solu_act,s.name_tipo,a.are_assign";
   $sql  .=" a.us_add,a.us_enc,a.us_mod,a.us_atend,a.urank,a.us_are,a.active,a.first_mov,a.last_mov,u.name AS 'usname',p.prio_name";
   $sql  .=" FROM com_rep a";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" WHERE (a.are_assign IN ('1','2','3','4','5','6') AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov DESC;";
   return find_by_sql($sql);

  }


  /*--------------------------------------------------------------*/
   /* Solicitudes (PLUS)
   /* JOIN FILTRO Solucionados Plus
   /*--------------------------------------------------------------*/
   function join_act_tablesolplus(){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.assign_mov,a.us_add,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',l.name AS 'usate',a.fech_atend,a.first_mov,a.last_mov,a.tip_det_act,a.us_assign";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users l ON l.id = a.us_atend";
   $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
   $sql  .=" WHERE (a.solu_act IN (4,5) AND a.active='1')";
   $sql  .=" ORDER BY first_mov DESC;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario Con Privilegio
   /*--------------------------------------------------------------*/
   function join_act_tablesolmas($usrankup,$uarea){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
   $sql  .=" WHERE (a.solu_act='4' AND a.urank > '{$usrankup}' AND a.us_are ='{$uarea}' AND a.active='1')";
   $sql  .=" ORDER BY first_mov DESC;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario sin Privilegio
   /*--------------------------------------------------------------*/
   function join_act_tablesol($urank,$uarea){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,a.us_are,p.prio_name,a.fech_atend,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
   $sql  .=" WHERE (a.solu_act IN (4,5) AND a.urank = '{$urank}' AND a.us_are ='{$uarea}' AND a.active='1')";
   $sql  .=" ORDER BY first_mov DESC;";
   return find_by_sql($sql);

  }


/*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario Con Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_tablepenmas1($urank,$uarea,$usrankdown){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
   $sql  .=" WHERE (a.solu_act IN ('1') AND a.us_are ='{$uarea}' AND a.us_enc IN ('2','3') AND a.us_assign ='0' AND a.active='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);

  }


  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario Con Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_tablepenmas2($urank,$uarea,$usrankdown){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,a.fech_atend,s.name_tipo,a.active,a.urank,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
   $sql  .=" WHERE (a.solu_act IN ('4','5') AND a.us_are ='{$uarea}' AND a.us_enc IN ('2','3') AND a.us_assign ='0' AND a.active='1')";
   $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario Con Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_tablepenmas3($urank,$uarea,$usrankdown){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,a.fech_atend,s.name_tipo,a.active,a.urank,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
   $sql  .=" WHERE (a.solu_act IN ('2','6') AND a.us_are ='{$uarea}' AND a.us_enc IN ('2','3') AND a.us_assign ='0' AND a.active='1')";
   $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Filtro por Rango y Area)
   /* JOIN FILTRO Solucionados Usuario Con Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_tablepenmas4($urank,$uarea,$usrankdown){
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,a.fech_atend,s.name_tipo,a.active,a.urank,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.last_mov ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
   $sql  .=" WHERE (a.solu_act IN ('3') AND a.us_are ='{$uarea}' AND a.us_enc IN ('2','3') AND a.active='1')";
   $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
   /* Solicitudes (Captura)
   /* JOIN FILTRO Solucionados Usuario sin Privilegio 
   /*--------------------------------------------------------------*/
   function join_act_cap1($urank,$uarea,$userid){
    global $db;
  $sql  =" SELECT a.tip_det_act,a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
  $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,";
  $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign'";
  $sql  .=" FROM act_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
  $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
  $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
  $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
  $sql  .=" WHERE (a.solu_act IN ('1','6') AND a.are_assign = '{$uarea}' AND a.active='1')";
  $sql  .=" ORDER BY prio_act,first_mov DESC;";
   return find_by_sql($sql);
  }

    /*--------------------------------------------------------------*/
   /* Solicitudes
   /* JOIN Filtro
   /*--------------------------------------------------------------*/
   function join_act_tablefilt($area){
    global $db;
    $sql  =" SELECT a.tip_det_act,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign',a.fech_atend ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
   $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" WHERE (a.us_are = '{$area}' and a.active='1')";
   $sql  .=" ORDER BY first_mov DESC LIMIT 15;";
   return find_by_sql($sql);

  }

     function join_act_tablefilt_NOAREA(){
    global $db;
    $sql  =" SELECT a.tip_det_act,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
   $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign',a.fech_atend ";
   $sql  .=" FROM act_process a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
   $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" WHERE (a.active='1')";
   $sql  .=" ORDER BY first_mov DESC LIMIT 15;";
   return find_by_sql($sql);

  }

   /*--------------------------------------------------------------*/
   /* Solicitudes Fichas
   /* JOIN 
   /*--------------------------------------------------------------*/
   function join_actfich_table(){
    global $db;
    $sql  =" SELECT `id`,`sagreg_dep`,`sagreg_pro`,`sagreg_an`,`sagreg_act`,`sagreg_desc`,`sagreg_prov`,`sagreg_ben`,`sagreg_ide`,`sagreg_nom`,`sagreg_appat`,`sagreg_apmat`,";
   $sql  .=" `sagreg_fechnac`,`sagreg_ed`,`sagreg_gend`,`sagreg_estciv`,`sagreg_ocup`,`sagreg_esco`,`sagreg_nation`,`sagreg_caracter`,`sagreg_ent`,`sagreg_domic`,`sagreg_nuex`,";
   $sql  .=" `sagreg_inter1`,`sagreg_inter2`,`sagreg_col`,`sagreg_muni`,`sagreg_feching`,`sagreg_usactive`,`sagreg_fechingserv`,`sagreg_fechtermserv`,`sagreg_fechbaja`,";
   $sql  .=" `sagreg_period`,`sagreg_cantserv`,`sagreg_unidserv`,`sagreg_activeact_1`,`sagreg_activeact_2`,`sagreg_activeact_3`,`us_add`,`us_enc`,`us_mod`,`us_atend`,`urank`,`us_are`,`active`,`first_mov`,`last_mov`";
   $sql  .=" FROM `sagreg`";
   $sql  .=" WHERE active='1'";
   $sql  .=" ORDER BY `id` DESC;";
   return find_by_sql($sql);

  }

  /*--------------------------------------------------------------*/
  /* Function for Finding all product name
  /* Request coming from ajax.php for auto suggest
  /*--------------------------------------------------------------*/

   function find_product_by_title($product_name){
     global $db;
     $p_name = remove_junk($db->escape($product_name));
     $sql = "SELECT name FROM products WHERE name like '%$p_name%' LIMIT 5";
     $result = find_by_sql($sql);
     return $result;
   }


 /*--------------------------------------------------------------*/
  /* Function for Finding all product name
  /* Request coming from ajax.php for auto suggest
  /*--------------------------------------------------------------*/

  function find_productcode_by_title($product_code){
    global $db;
    $p_code = remove_junk($db->escape($product_code));
    $sql = "SELECT name FROM products WHERE name like '%$p_code%' LIMIT 5";
    $result = find_by_sql($sql);
    return $result;
  }




  /*--------------------------------------------------------------*/
  /* Function for Finding all product info by product title
  /* Request coming from ajax.php
  /*--------------------------------------------------------------*/
  function find_all_product_info_by_title($title){
    global $db;
    $sql  = "SELECT * FROM products ";
    $sql .= " WHERE pro_des ='{$title}'";
    $sql .=" LIMIT 1";
    return find_by_sql($sql);
  }

 /*--------------------------------------------------------------*/
  /* Function for Finding all product info by product title
  /* Request coming from ajax.php
  /*--------------------------------------------------------------*/
  function findproduc($coder){
    global $db;
    $sql  = "SELECT pro_code FROM products ";
    $sql .= " WHERE pro_code ='{$coder}'";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /* Function for Finding all product info by product title
  /* Request coming from ajax.php
  /*--------------------------------------------------------------*/
  function findnumser($numser){
    global $db;
    $sql  = "SELECT pro_ser FROM products ";
    $sql .= " WHERE pro_ser ='{$numser}'";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /* Function for Finding all product info by product title
  /* Request coming from ajax.php
  /*--------------------------------------------------------------*/
  function findnumip($search_ip){
    global $db;
    $sql  = "SELECT pro_ip FROM products ";
    $sql .= " WHERE pro_ip ='{$search_ip}' Limit 1";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /* Function para encontrar Solicitudes por Nombre
  /*--------------------------------------------------------------*/

  function find_solicitud_by_title($sol_name){
    global $db;
    $nom_reg = remove_junk($db->escape($sol_name));
    $sql = "SELECT DISTINCT concat_ws(' ', a.nom_reg, a.apepat_reg, a.apemat_reg) AS regname, a.nom_reg ";
    $sql .= " FROM act_process a";
    $sql .= " WHERE concat_ws(' ', a.nom_reg, a.apepat_reg, a.apemat_reg) like '%$nom_reg%'ñ";
    $result = find_by_sql($sql);
    return $result;
  }

  /*--------------------------------------------------------------*/
  /* Function for Finding all product info by product title
  /* Request coming from ajax.php
  /*--------------------------------------------------------------*/
  function find_all_solicitud_info_by_title($title){
    global $db;
    $sql  = "SELECT concat_ws(' ', a.nom_reg, a.apepat_reg, a.apemat_reg) AS regname,a.id,a.nom_reg,a.apepat_reg,a.apemat_reg,a.cad_act,t.act_name,a.first_mov,a.fechnac_reg,s.name_tipo ";
    $sql .= " FROM act_process a";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql .= " WHERE concat_ws(' ', a.nom_reg, a.apepat_reg, a.apemat_reg) like '%$title%'";
    $sql .=" ORDER BY a.id DESC LIMIT 20";
    return find_by_sql($sql);
  }


  /*--------------------------------------------------------------*/
  /* Function para encontrar Solicitudes por Nombre fns.php
  /*--------------------------------------------------------------*/

  function find_equip_by_code($sol_name){
    global $db;
    $ser_pro = remove_junk($db->escape($sol_name));
    $sql = "SELECT * ";
    $sql .= " FROM products a";
    $sql .= " WHERE a.pro_code like '%$ser_pro%' LIMIT 5";
    $result = find_by_sql($sql);
    return $result;
  }

  function find_equip_by_serie($ser_pro){
    global $db;
    $sql = "SELECT * ";
    $sql .= " FROM products a";
    $sql .= " WHERE a.pro_ser like '%$ser_pro%' LIMIT 5";
    $result = find_by_sql($sql);
    return $result;
  }

  /*--------------------------------------------------------------*/
  /* Function for Finding all product info by product title
  /* Request coming from fns.php
  /*--------------------------------------------------------------*/
  function find_all_equip_info_by_code($code){
    global $db;
    $sql  = "SELECT a.id,a.pro_code,a.pro_des,a.pro_ser,a.pro_ip,a.first_mov,a.last_mov,u.name AS 'asignpro',u.ap_pat,u.ap_mat,s.name_sta AS 'stat_pro',a.pro_code_int, f.place";
    $sql .= " FROM products a";
    $sql  .=" LEFT JOIN users u ON u.id = a.pro_asign";
    $sql  .=" LEFT JOIN status s ON s.id = a.pro_stat";
    $sql  .=" LEFT JOIN places f ON f.id = a.pla_sub";
    $sql .= " WHERE a.pro_code ='{$code}'";
    $sql .=" LIMIT 10";
    return find_by_sql($sql);
  }

   /*--------------------------------------------------------------*/
  /* Function for Finding all product info by product title
  /* Request coming from fns.php
  /*--------------------------------------------------------------*/
  function find_all_equip_info_by_serie($ser){
    global $db;
    $sql  = "SELECT a.id,a.pro_code,a.pro_des,a.pro_ser,a.pro_ip,a.first_mov,a.last_mov,u.name AS 'asignpro',u.ap_pat,u.ap_mat,a.pro_code_int, f.place";
    $sql .= " FROM products a";
    $sql  .=" LEFT JOIN users u ON u.id = a.pro_asign";
    $sql  .=" LEFT JOIN places f ON f.id = a.pla_sub";
    $sql .= " WHERE a.pro_ser ='{$ser}'";
    $sql .=" LIMIT 10";
    return find_by_sql($sql);
  }

/*--------------------------------------------------------------*/
  /* Function para encontrar Solicitudes por Nombre Search_user_2.php
  /*--------------------------------------------------------------*/

  function find_user_by_name($name){
    global $db;
    $us_name = remove_junk($db->escape($name));
    $sql = "SELECT DISTINCT concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS usname, u.name,u.ap_pat,u.ap_mat,u.cp_inf";
    $sql .=" FROM users u ";
    $sql .="WHERE (concat_ws(' ', u.name, u.ap_pat, u.ap_mat) like '%$us_name%' OR u.cp_inf like '%$us_name%')";
    $sql .="ORDER BY u.name ASC LIMIT 5";
    $result = find_by_sql($sql);
    return $result;
  }

  /*--------------------------------------------------------------*/
  /* Function for Finding all product info by product title
  /* Request coming from Search_user_2.php
  /*--------------------------------------------------------------*/
  function find_all_user_info_by_name($title){
    global $db;
    $sql = "SELECT concat_ws(' ', u.user_per, u.name, u.ap_pat, u.ap_mat) AS usname,u.user_inhab,f.place,c.us_enc,u.cp_inf,u.id,u.name,u.ap_pat,u.ap_mat,u.username,u.user_level,u.status,u.user_enc,e.enc_name,u.last_login,";
    $sql .="g.group_name,a.area_name,u.last_ip ";
    $sql .="FROM users u ";
    $sql .="LEFT JOIN user_groups g ON g.group_level=u.user_level ";
    $sql .="LEFT JOIN user_area a ON a.area_asig=u.user_dept ";
    $sql .="LEFT JOIN user_enc e ON e.enc_asig=u.user_enc ";
    $sql .="LEFT JOIN places f ON f.id = u.pla_us ";
    $sql .="LEFT JOIN user_carg c ON c.id = u.user_carg ";
    $sql .="WHERE (concat_ws(' ', u.name, u.ap_pat, u.ap_mat) like '%$title%' OR u.cp_inf like '%$title%')";
    $sql .="ORDER BY u.name ASC LIMIT 10";
    return find_by_sql($sql);
  }


  /*--------------------------------------------------------------*/
  /* Function for Update product quantity
  /*--------------------------------------------------------------*/
  function update_product_qty($qty,$p_id){
    global $db;
    $qty = (int) $qty;
    $id  = (int)$p_id;
    $sql = "UPDATE products SET quantity=quantity -'{$qty}' WHERE id = '{$id}'";
    $result = $db->query($sql);
    return($db->affected_rows() === 1 ? true : false);

  }
  /*--------------------------------------------------------------*/
  /* Function for Display Recent product Added
  /*--------------------------------------------------------------*/
 function find_recent_product_added($limit){
   global $db;
   $sql   = " SELECT p.id,p.pro_des,p.pro_code,k.name_mark,p.sale_price,pro_mod,pro_ser,date,p.media_id,c.name_cat AS categorie,";
   $sql  .= "m.file_name AS image FROM products p";
   $sql  .= " LEFT JOIN categories c ON c.id = p.categorie_id";
   $sql  .= " LEFT JOIN media m ON m.id = p.media_id";
   $sql  .= " LEFT JOIN mark k ON k.id = p.pro_mark";
   $sql  .= " ORDER BY p.id DESC LIMIT ".$db->escape((int)$limit);
   return find_by_sql($sql);
 }




 /*--------------------------------------------------------------*/
 /* Function for Find Highest saleing Product
 /*--------------------------------------------------------------*/
 function find_higest_product($limit){
   global $db;
   $sql  = "SELECT p.pro_des, COUNT(s.product_id) AS totalSold, SUM(s.qty) AS totalQty";
   $sql .= " FROM sales s";
   $sql .= " LEFT JOIN products p ON p.id = s.product_id ";
   $sql .= " GROUP BY s.product_id";
   $sql .= " ORDER BY SUM(s.qty) DESC LIMIT ".$db->escape((int)$limit);
   return $db->query($sql);
 }
 /*--------------------------------------------------------------*/
 /* Function for find all sales
 /*--------------------------------------------------------------*/
 function find_all_sale(){
   global $db;
   $sql  = "SELECT s.id,s.qty,s.price,s.date,p.pro_des";
   $sql .= " FROM sales s";
   $sql .= " LEFT JOIN products p ON s.product_id = p.id";
   $sql .= " ORDER BY s.date DESC";
   return find_by_sql($sql);
 }
 /*--------------------------------------------------------------*/
 /* Function for Display Recent sale
 /*--------------------------------------------------------------*/
function find_recent_sale_added($limit){
  global $db;
  $sql  = "SELECT s.id,s.qty,s.price,s.date,p.pro_des";
  $sql .= " FROM sales s";
  $sql .= " LEFT JOIN products p ON s.product_id = p.id";
  $sql .= " ORDER BY s.date DESC LIMIT ".$db->escape((int)$limit);
  return find_by_sql($sql);
}
/*--------------------------------------------------------------*/
/* Function for Generate sales report by two dates
/*--------------------------------------------------------------*/
function find_sale_by_dates($start_date,$end_date){
  global $db;
  $start_date  = date("Y-m-d", strtotime($start_date));
  $end_date    = date("Y-m-d", strtotime($end_date));
  $sql  = "SELECT s.date, p.pro_des,p.sale_price,p.buy_price,";
  $sql .= "COUNT(s.product_id) AS total_records,";
  $sql .= "SUM(s.qty) AS total_sales,";
  $sql .= "SUM(p.sale_price * s.qty) AS total_saleing_price,";
  $sql .= "SUM(p.buy_price * s.qty) AS total_buying_price ";
  $sql .= "FROM sales s ";
  $sql .= "LEFT JOIN products p ON s.product_id = p.id";
  $sql .= " WHERE s.date BETWEEN '{$start_date}' AND '{$end_date}'";
  $sql .= " GROUP BY DATE(s.date),p.pro_des";
  $sql .= " ORDER BY DATE(s.date) DESC";
  return $db->query($sql);
}
/*--------------------------------------------------------------*/
/* Function for Generate Daily sales report
/*--------------------------------------------------------------*/
function  dailySales($year,$month){
  global $db;
  $sql  = "SELECT s.qty,";
  $sql .= " DATE_FORMAT(s.date, '%Y-%m-%e') AS date,p.name,";
  $sql .= "SUM(p.sale_price * s.qty) AS total_saleing_price";
  $sql .= " FROM sales s";
  $sql .= " LEFT JOIN products p ON s.product_id = p.id";
  $sql .= " WHERE DATE_FORMAT(s.date, '%Y-%m' ) = '{$year}-{$month}'";
  $sql .= " GROUP BY DATE_FORMAT( s.date,  '%e' ),s.product_id";
  return find_by_sql($sql);
}
/*--------------------------------------------------------------*/
/* Function for Generate Monthly sales report
/*--------------------------------------------------------------*/
function  monthlySales($year){
  global $db;
  $sql  = "SELECT s.qty,";
  $sql .= " DATE_FORMAT(s.date, '%Y-%m-%e') AS date,p.name,";
  $sql .= "SUM(p.sale_price * s.qty) AS total_saleing_price";
  $sql .= " FROM sales s";
  $sql .= " LEFT JOIN products p ON s.product_id = p.id";
  $sql .= " WHERE DATE_FORMAT(s.date, '%Y' ) = '{$year}'";
  $sql .= " GROUP BY DATE_FORMAT( s.date,  '%c' ),s.product_id";
  $sql .= " ORDER BY date_format(s.date, '%c' ) ASC";
  return find_by_sql($sql);
}



/*--------------------------------------------------------------*/
 /* Funcion de Nombre
 /*--------------------------------------------------------------*/
 function find_name($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM conf_inv s where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Funcion Mostrar Area por Nombre
 /*--------------------------------------------------------------*/
 function find_namearea($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM user_area s where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Funcion Mostrar Grupo o Rango por Nombre
 /*--------------------------------------------------------------*/
 function find_namegroup($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM user_groups s where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Funcion Mostrar Tipo por Nombre (Encargado o No)
 /*--------------------------------------------------------------*/
 function find_nametype($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM user_enc s where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Funcion Mostrar Usuarios
 /*--------------------------------------------------------------*/
 function find_nameuser($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM users u where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Funcion Mostrar Imagenes
 /*--------------------------------------------------------------*/
 function find_image($limit){
  global $db;
  $sql  = "SELECT *";
  $sql .= " FROM model f where id =".$db->escape((int)$limit);
  return find_by_sql($sql);
}


/*--------------------------------------------------------------*/
 /* Log Marca
 /*--------------------------------------------------------------*/
function log_mark($cat_name,$date,$usermod){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .= "name_gene,last_log,us_log,name_log";
  $sql .= ") VALUES ('{$cat_name}','{$date}','{$usermod}','Se Agrega Marca')";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Log Equipo
 /*--------------------------------------------------------------*/
 function log_pro($p_code,$date,$p_name,$usermod){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$p_code}', 'Se Agrega Equipo', '{$p_name}', '{$date}', '{$usermod}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

function log_prodel($pro_code,$pro_id,$date,$usermod,$pro_ser){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$pro_code}','Se Borra Equipo', 'No: {$pro_id}, N/S:{$pro_ser}', '{$date}', '{$usermod}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Log Modelo
 /*--------------------------------------------------------------*/
 function log_promodel($p_code,$date,$p_name,$usermod){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$p_code}', 'Se Agrega Modelo', '{$p_name}', '{$date}', '{$usermod}'";
  $sql .=")"; 
  return find_by_sql($sql);

  
}

/*--------------------------------------------------------------*/
 /* Log Solicitud
 /*--------------------------------------------------------------*/
 function log_sol($a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0', 'Se Agrega Solicitud','Tipo:{$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}, Fecha Nacimiento:{$a_fechnac}, Fecha Registro: {$a_fechreg}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Log Solicitud Captura Nacimiento
 /*--------------------------------------------------------------*/
 function log_solcapnac($a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0', 'Captura de Nacimiento','Tipo:{$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}, Fecha Nacimiento:{$a_fechnac}, Fecha Registro: {$a_fechreg}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Log Solicitud Captura Matrimonio
 /*--------------------------------------------------------------*/
 function log_solcapmatr($a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0', 'Captura de Matrimonio','Tipo:{$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}, Fecha Nacimiento:{$a_fechnac}, Fecha Registro: {$a_fechreg}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Log Solicitud Captura Divorcio
 /*--------------------------------------------------------------*/
 function log_solcapdiv($a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0', 'Captura de Divorcio','Tipo:{$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}, Fecha Nacimiento:{$a_fechnac}, Fecha Registro: {$a_fechreg}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Log Solicitud Captura Defuncion
 /*--------------------------------------------------------------*/
 function log_solcapdef($a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0', 'Captura de Defuncion','Tipo:{$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}, Fecha Nacimiento:{$a_fechnac}, Fecha Registro: {$a_fechreg}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
 /* Log Solicitud Commentarios
 /*--------------------------------------------------------------*/
 function log_solcom($a_tact,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0', 'Se Agrega Comentario','Tipo: {$a_tact}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);

  
}

/*--------------------------------------------------------------*/
 /* Log Atend Solicitud
 /*--------------------------------------------------------------*/
 function log_atend($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$a_id}', 'Se Atiende','No: {$a_id}, Tipo: {$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);

}

/*--------------------------------------------------------------*/
 /* Log Atend Solicitud
 /*--------------------------------------------------------------*/
 function log_atendassign($a_id,$date,$useradd,$us_assign){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$a_id}','Se Asigna','No: {$a_id}, Tipo: Captura, Asignado a {$us_assign} por {$useradd}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);

}

/*--------------------------------------------------------------*/
 /* Log Edit Solicitud Usuario
 /*--------------------------------------------------------------*/
 function log_edit($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '{$a_id}', 'Se Edita Solicitud','No:{$a_id}, Tipo: {$a_tact}, Nombre: {$a_nom}, {$a_appat}, {$a_apmat}, Fecha Nacimiento:{$a_fechnac}, Fecha Registro: {$a_fechreg}','{$date}','{$useradd}'";
  $sql .=")"; 
  return find_by_sql($sql);

  
}

/*--------------------------------------------------------------*/
 /* Historial de Editado
 /*--------------------------------------------------------------*/
 function log_edit_history($h_id,$h_tact,$h_nom,$h_appat,$h_apmat,$h_nom2,$h_appat2,$h_apmat2,
                          $h_fechnac,$h_nact,$h_libact,$h_fechreg,$h_anreg,$h_ofi,$h_mun,$h_cur,
                          $h_cur_2,$h_det,$h_solu_act,$h_det_sol,$h_fech_atend,$h_cadena,$h_prio_act,
                          $h_ori,$h_us_add,$h_us_enc,$h_us_mod,$h_us_atend,$h_urank,$h_us_are,
                          $h_us_assign,$h_us_assign_mov,$h_are_assign,$h_active,$h_first_mov,$h_assign_mov,
                          $h_last_mov,$date){
  global $db;
  $sql ="INSERT INTO act_edit_log (";
  $sql .="id_soli_act,tip_act,nom_reg,apepat_reg,apemat_reg,nom_reg2,apepat_reg2,apemat_reg2,";
  $sql .="fechnac_reg,no_act,lib_act,fechreg_act,anreg_act,ofi_act,mun_act,";
  $sql .="curp_act,curp_act_2,rep_act,solu_act,det_sol_act,fech_atend,cad_act,prio_act,";
  $sql .="tip_enc,us_add,us_enc,us_mod,us_atend,urank,us_are,us_assign,us_assign_mov,are_assign,";
  $sql .="active,first_mov,assign_mov,last_mov,first_mov_log,last_mov_log";
  $sql .=") VALUES ('{$h_id}','{$h_tact}','{$h_nom}','{$h_appat}','{$h_apmat}','{$h_nom2}',";
  $sql .="'{$h_appat2}','{$h_apmat2}','{$h_fechnac}','{$h_nact}','{$h_libact}','{$h_fechreg}','{$h_anreg}','{$h_ofi}','{$h_mun}',"; 
  $sql .="'{$h_cur}','{$h_cur_2}','{$h_det}','{$h_solu_act}','{$h_det_sol}','{$h_fech_atend}','{$h_cadena}','{$h_prio_act}','{$h_ori}','{$h_us_add}',"; 
  $sql .="'{$h_us_enc}','{$h_us_mod}','{$h_us_atend}','{$h_urank}','{$h_us_are}','{$h_us_assign}','{$h_us_assign_mov}','{$h_are_assign}','{$h_active}',"; 
  $sql .="'{$h_first_mov}','{$h_assign_mov}','{$h_last_mov}','{$date}','{$date}'";
  $sql .=")";  
  return find_by_sql($sql);

}

/*--------------------------------------------------------------
function log_soldel($pro_code,$pro_id,$date,$pro_ser,$date,$useradd){
  global $db;
  $sql  = "INSERT INTO log_db (";
  $sql .=" pro_code,name_log,name_gene,last_log,us_log";
  $sql .=") VALUES (";
  $sql .=" '0','Se Borra Solicitud','No: {$pro_id}, N/S:{$pro_ser}', '{$date}', '{$usermod}'";
  $sql .=")"; 
  return find_by_sql($sql);
}

--------------------------------------------------------------*/

   /*--------------------------------------------------------------*/
   /* Function Mostrar Logs
   /* 
   /*--------------------------------------------------------------*/
   function join_log_table(){
    global $db;
    $sql  =" SELECT l.id_log,l.name_log,l.name_gene,l.pro_code,l.us_log,u.name as us_name,l.last_log";
   $sql  .=" FROM log_db l";
   $sql  .=" LEFT JOIN users u ON u.id = l.us_log";
   $sql  .=" ORDER BY l.last_log DESC";
   return find_by_sql($sql);

  }


/*--------------------------------------------------------------*/
/* Function Mostrar Logs
/* 
/*--------------------------------------------------------------*/
  function log_table_us(){
  global $db;
  $sql  =" SELECT l.id,l.log,u.username,o.os_name,b.brow_name,l.ip,l.last_mov";
  $sql  .=" FROM user_log l";
  $sql  .=" LEFT JOIN users u ON u.id = l.id_user";
  $sql  .=" LEFT JOIN os_list o ON o.id = l.os_log";
  $sql  .=" LEFT JOIN brow_list b ON b.id = l.bro_log";
  $sql  .=" ORDER BY l.last_mov DESC";
  return find_by_sql($sql);

  }

/*--------------------------------------------------------------*/
 /* Funcion para Editar Asistencia si la Brigada es Cancelada
 /*--------------------------------------------------------------*/
 function edit_assist_brig($brigada,$user){
  global $db;
  $sql  = "UPDATE brig_asist SET";
  $sql .=" us_asist='0',us_mod='{$user}',observ='Brigada Cancelada'";
  $sql .=" WHERE (brigada ='$brigada' and active = '1');"; 
  return find_by_sql($sql);

  
}


/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Abiertos
/*--------------------------------------------------------------*/

function count_by_idopenus($date1,$date2,$us_assign,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_atend='{$us_atend}' AND solu_act='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

function count_book_actsfech($date1,$date2,$us_atend,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM book_acts WHERE us_add='{$us_atend}' and active='1' and first_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

    /*--------------------------------------------------------------*/
    /* Support Inf Inicio
    /*--------------------------------------------------------------*/

        /*--------------------------------------------------------------*/
        /* Funcion para mostrar Conteo de Soporte por Usuario
        /*--------------------------------------------------------------*/

        function count_supportus($user,$table){
          global $db;
          if(tableExists($table))
          {
            $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE (solu_sup IN ('4','5') and us_atend='{$user}')";
            $result = $db->query($sql);
            return($db->fetch_assoc($result));
          }
        }

        function count_supportusact($user,$table){
          global $db;
          if(tableExists($table))
          {
            $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE (solu_sup IN ('4','5') and us_atend='{$user}' and active='1')";
            $result = $db->query($sql);
            return($db->fetch_assoc($result));
          }
        }

      /*--------------------------------------------------------------*/
      /* Support Inf
      /*--------------------------------------------------------------*/
      function sup_join_table_0()
      {
        global $db;
        $sql  =" SELECT a.id,a.year_sup,a.mounth_sup,f.place,";
        $sql  .=" a.ofi_sup,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',";
        $sql  .=" a.rep_sup,a.solu_sup,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add ";
        $sql  .=" FROM support_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_sup";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_sup";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_sup";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_sup";
        $sql  .=" LEFT JOIN places f ON f.id = a.pla_sub";
        $sql  .=" WHERE (a.solu_sup IN ('1','2','3','6') AND a.active='1')";
        $sql  .=" ORDER BY prio_sup,first_mov DESC LIMIT 20;";
        return find_by_sql($sql);
      }

      /*--------------------------------------------------------------*/
      /* Support Open and Edit
      /*--------------------------------------------------------------*/
      function sup_join_table_1()
      {
        global $db;
        $sql  =" SELECT a.id,a.year_sup,a.mounth_sup,f.place,";
        $sql  .=" a.ofi_sup,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',";
        $sql  .=" a.rep_sup,a.solu_sup,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add ";
        $sql  .=" FROM support_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_sup";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_sup";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_sup";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_sup";
        $sql  .=" LEFT JOIN places f ON f.id = a.pla_sub";
        $sql  .=" WHERE (a.solu_sup IN ('1','6') AND a.active='1')";
        $sql  .=" ORDER BY prio_sup,first_mov ASC;";
        return find_by_sql($sql);
      }

      /*--------------------------------------------------------------*/
      /* Support error and revisar
      /*--------------------------------------------------------------*/
      function sup_join_table_2()
      {
        global $db;
        $sql  =" SELECT a.id,a.year_sup,a.mounth_sup,f.place,";
        $sql  .=" a.ofi_sup,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',";
        $sql  .=" a.rep_sup,a.solu_sup,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add ";
        $sql  .=" FROM support_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_sup";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_sup";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_sup";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_sup";
        $sql  .=" LEFT JOIN places f ON f.id = a.pla_sub";
        $sql  .=" WHERE (a.solu_sup IN ('3','7') AND a.active='1')";
        $sql  .=" ORDER BY prio_sup,first_mov ASC;";
        return find_by_sql($sql);
      }


      /*--------------------------------------------------------------*/
      /* Support sol and close
      /*--------------------------------------------------------------*/
      function sup_join_table_3()
      {
        global $db;
        $sql  =" SELECT a.id,a.year_sup,a.mounth_sup,f.place,";
        $sql  .=" a.ofi_sup,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',";
        $sql  .=" a.rep_sup,a.solu_sup,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add ";
        $sql  .=" FROM support_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_sup";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_sup";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_sup";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_sup";
        $sql  .=" LEFT JOIN places f ON f.id = a.pla_sub";
        $sql  .=" WHERE (a.solu_sup IN ('4','5') AND a.active='1')";
        $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
        return find_by_sql($sql);
      }

      /*--------------------------------------------------------------*/
      /* Suport in Procces and edit
      /*--------------------------------------------------------------*/
      function sup_join_table_4()
      {
        global $db;
        $sql  =" SELECT a.id,a.year_sup,a.mounth_sup,f.place,";
        $sql  .=" a.ofi_sup,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',";
        $sql  .=" a.rep_sup,a.solu_sup,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add ";
        $sql  .=" FROM support_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_sup";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_sup";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_sup";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_sup";
        $sql  .=" LEFT JOIN places f ON f.id = a.pla_sub";
        $sql  .=" WHERE (a.solu_sup IN ('2') AND a.active='1')";
        $sql  .=" ORDER BY prio_sup,first_mov ASC;";
        return find_by_sql($sql);

      }

      /*--------------------------------------------------------------*/
      /* Support Inf by user
      /*--------------------------------------------------------------*/
      function sup_join_table_0_user($user)
      {
        global $db;
        $sql  =" SELECT a.id,a.year_sup,a.mounth_sup,f.place,";
        $sql  .=" a.ofi_sup,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',";
        $sql  .=" a.rep_sup,a.solu_sup,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add ";
        $sql  .=" FROM support_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_sup";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_sup";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_sup";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_sup";
        $sql  .=" LEFT JOIN places f ON f.id = a.pla_sub";
        $sql  .=" WHERE (a.us_assign='{$user}' and a.solu_sup IN ('1','2','3','6') AND a.active='1')";
        $sql  .=" ORDER BY prio_sup,first_mov DESC;";
        return find_by_sql($sql);
      }

      /*--------------------------------------------------------------*/
      /* Support Open and Edit by user
      /*--------------------------------------------------------------*/
      function sup_join_table_1_user($user)
      {
        global $db;
        $sql  =" SELECT a.id,a.year_sup,a.mounth_sup,f.place,";
        $sql  .=" a.ofi_sup,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',";
        $sql  .=" a.rep_sup,a.solu_sup,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add ";
        $sql  .=" FROM support_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_sup";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_sup";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_sup";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_sup";
        $sql  .=" LEFT JOIN places f ON f.id = a.pla_sub";
        $sql  .=" WHERE (a.us_assign IN ('0','{$user}') and a.solu_sup IN ('1','6') AND a.active='1')";
        $sql  .=" ORDER BY prio_sup,first_mov ASC;";
        return find_by_sql($sql);
      }

      /*--------------------------------------------------------------*/
      /* Support error and revisar by user
      /*--------------------------------------------------------------*/
      function sup_join_table_2_user($user)
      {
        global $db;
        $sql  =" SELECT a.id,a.year_sup,a.mounth_sup,f.place,";
        $sql  .=" a.ofi_sup,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',";
        $sql  .=" a.rep_sup,a.solu_sup,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add ";
        $sql  .=" FROM support_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_sup";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_sup";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_sup";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_sup";
        $sql  .=" LEFT JOIN places f ON f.id = a.pla_sub";
        $sql  .=" WHERE (a.us_assign='{$user}' and a.solu_sup IN ('3','7') AND a.active='1')";
        $sql  .=" ORDER BY prio_sup,first_mov ASC;";
        return find_by_sql($sql);
      }


      /*--------------------------------------------------------------*/
      /* Support sol and close by user
      /*--------------------------------------------------------------*/
      function sup_join_table_3_user($user)
      {
        global $db;
        $sql  =" SELECT a.id,a.year_sup,a.mounth_sup,f.place,";
        $sql  .=" a.ofi_sup,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',";
        $sql  .=" a.rep_sup,a.solu_sup,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add ";
        $sql  .=" FROM support_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_sup";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_sup";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_sup";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_sup";
        $sql  .=" LEFT JOIN places f ON f.id = a.pla_sub";
        $sql  .=" WHERE (a.solu_sup IN ('4','5') AND a.active='1')";
        $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
        return find_by_sql($sql);
      }

      /*--------------------------------------------------------------*/
      /* Suport in Procces and edit by user
      /*--------------------------------------------------------------*/
      function sup_join_table_4_user($user)
      {
        global $db;
        $sql  =" SELECT a.id,a.year_sup,a.mounth_sup,f.place,";
        $sql  .=" a.ofi_sup,m.name,a.us_assign, i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',";
        $sql  .=" a.rep_sup,a.solu_sup,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
        $sql  .=" FROM support_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_sup";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_sup e ON e.id = a.tip_sup";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_sup";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_sup";
        $sql  .=" LEFT JOIN places f ON f.id = a.pla_sub";
        $sql  .=" WHERE (a.us_assign='{$user}' and a.solu_sup IN ('2','6') AND a.active='1')";
        $sql  .=" ORDER BY prio_sup,first_mov ASC;";
        return find_by_sql($sql);

      }



/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Para Soporte Hoy
/*--------------------------------------------------------------*/

function count_by_nowsupport($usid,$date1,$date2,$table){
  global $db;
  $date1  = date("Y-m-d", strtotime($date1));
  $date2  = date("Y-m-d", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE us_assign='{$usid}' and last_mov BETWEEN '{$date1} 00:00:00' AND '{$date2} 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Para Soporte Total
/*--------------------------------------------------------------*/

function count_by_totalsupport($usid,$table){
  global $db;
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)}";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Abiertos Para Soporte
/*--------------------------------------------------------------*/

function count_by_opensupport($usid,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE (solu_sup IN ('1','6') AND us_assign='{$usid}' AND active='1') ";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para Mostrar Solicitudes atendidas por Mes
/*--------------------------------------------------------------*/

function count_by_totalsupportadmin($usid,$date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE  (us_assign = '{$usid}' and last_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59' AND active='1') ";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

    /*--------------------------------------------------------------*/
    /* Support Inf Fin
    /*--------------------------------------------------------------*/

    /*--------------------------------------------------------------*/
    /* Llamadas Inf Inicio
    /*--------------------------------------------------------------*/
    
    
    function count_sup_total()
    {
      global $db;
      $sql  =" SELECT id, COUNT(*)FROM support_process";
    return find_by_sql($sql);
    }
    
    /*--------------------------------------------------------------*/
      /* Informacion de Llamadas
      /*--------------------------------------------------------------*/
      function call_join_table_0()
      {
        global $db;
        $sql  =" SELECT a.id,a.year_call,a.mounth_call,a.us_add,";
        $sql  .=" a.ofi_call,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
        $sql  .=" a.rep_call,a.solu_call,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
        $sql  .=" FROM call_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_call";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_call e ON e.id = a.tip_call";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_call";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_call";
        $sql  .=" WHERE (a.solu_call IN ('1','2','3','6') AND a.active='1')";
        $sql  .=" ORDER BY prio_call,first_mov DESC;";
        return find_by_sql($sql);
      }

      /*--------------------------------------------------------------*/
      /* Support Open and Edit
      /*--------------------------------------------------------------*/
      function call_join_table_1()
      {
        global $db;
        $sql  =" SELECT a.id,a.year_call,a.mounth_call,a.us_add,";
        $sql  .=" a.ofi_call,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
        $sql  .=" a.rep_call,a.solu_call,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
        $sql  .=" FROM call_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_call";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_call e ON e.id = a.tip_call";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_call";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_call";
        $sql  .=" WHERE (a.solu_call IN ('1','6') AND a.active='1')";
        $sql  .=" ORDER BY prio_call,first_mov ASC;";
        return find_by_sql($sql);
      }

      /*--------------------------------------------------------------*/
      /* Support error and revisar
      /*--------------------------------------------------------------*/
      function call_join_table_2()
      {
        global $db;
        $sql  =" SELECT a.id,a.year_call,a.mounth_call,a.us_add,";
        $sql  .=" a.ofi_call,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
        $sql  .=" a.rep_call,a.solu_call,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
        $sql  .=" FROM call_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_call";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_call e ON e.id = a.tip_call";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_call";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_call";
        $sql  .=" WHERE (a.solu_call IN ('3','7') AND a.active='1')";
        $sql  .=" ORDER BY prio_call,first_mov ASC;";
        return find_by_sql($sql);
      }


      /*--------------------------------------------------------------*/
      /* Support sol and close
      /*--------------------------------------------------------------*/
      function call_join_table_3()
      {
        global $db;
        $sql  =" SELECT a.id,a.year_call,a.mounth_call,a.us_add,";
        $sql  .=" a.ofi_call,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
        $sql  .=" a.rep_call,a.solu_call,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
        $sql  .=" FROM call_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_call";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_call e ON e.id = a.tip_call";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_call";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_call";
        $sql  .=" WHERE (a.solu_call IN ('4','5','6') AND a.active='1')";
        $sql  .=" ORDER BY fech_atend DESC LIMIT 20;";
        return find_by_sql($sql);
      }

      /*--------------------------------------------------------------*/
      /* Suport in Procces and edit
      /*--------------------------------------------------------------*/
      function call_join_table_4()
      {
        global $db;
        $sql  =" SELECT a.id,a.year_call,a.mounth_call,a.us_add,";
        $sql  .=" a.ofi_call,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
        $sql  .=" a.rep_call,a.solu_call,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
        $sql  .=" FROM call_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_call";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_call e ON e.id = a.tip_call";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_call";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_call";
        $sql  .=" WHERE (a.solu_call IN ('2','6') AND a.active='1')";
        $sql  .=" ORDER BY prio_call,first_mov ASC;";
        return find_by_sql($sql);

      }

      /*--------------------------------------------------------------*/
      /* Support Inf by user
      /*--------------------------------------------------------------*/
      function call_join_table_0_user($user)
      {
        global $db;
        $sql  =" SELECT a.id,a.year_call,a.mounth_call,a.us_add,";
        $sql  .=" a.ofi_call,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
        $sql  .=" a.rep_call,a.solu_call,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
        $sql  .=" FROM call_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_call";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_call e ON e.id = a.tip_call";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_call";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_call";
        $sql  .=" WHERE (a.us_assign='{$user}' and a.solu_call IN ('1','2','3','6') AND a.active='1')";
        $sql  .=" ORDER BY prio_call,first_mov DESC;";
        return find_by_sql($sql);
      }

      /*--------------------------------------------------------------*/
      /* Support Open and Edit by user
      /*--------------------------------------------------------------*/
      function call_join_table_1_user($user)
      {
        global $db;
        $sql  =" SELECT a.id,a.year_call,a.mounth_call,a.us_add,";
        $sql  .=" a.ofi_call,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
        $sql  .=" a.rep_call,a.solu_call,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
        $sql  .=" FROM call_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_call";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_call e ON e.id = a.tip_call";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_call";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_call";
        $sql  .=" WHERE (a.us_assign='{$user}' and a.solu_call IN ('1','6') AND a.active='1')";
        $sql  .=" ORDER BY prio_call,first_mov ASC;";
        return find_by_sql($sql);
      }

      /*--------------------------------------------------------------*/
      /* Support error and revisar by user
      /*--------------------------------------------------------------*/
      function call_join_table_2_user($user)
      {
        global $db;
        $sql  =" SELECT a.id,a.year_call,a.mounth_call,a.us_add,";
        $sql  .=" a.ofi_call,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
        $sql  .=" a.rep_call,a.solu_call,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
        $sql  .=" FROM call_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_call";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_call e ON e.id = a.tip_call";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_call";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_call";
        $sql  .=" WHERE (a.us_assign='{$user}' and a.solu_call IN ('3','7') AND a.active='1')";
        $sql  .=" ORDER BY prio_call,first_mov ASC;";
        return find_by_sql($sql);
      }


      /*--------------------------------------------------------------*/
      /* Support sol and close by user
      /*--------------------------------------------------------------*/
      function call_join_table_3_user($user)
      {
        global $db;
        $sql  =" SELECT a.id,a.year_call,a.mounth_call,a.us_add,";
        $sql  .=" a.ofi_call,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
        $sql  .=" a.rep_call,a.solu_call,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
        $sql  .=" FROM call_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_call";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_call e ON e.id = a.tip_call";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_call";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_call";
        $sql  .=" WHERE (a.solu_call IN ('4','5','6') AND a.active='1')";
        $sql  .=" ORDER BY fech_atend DESC LIMIT 20;";
        return find_by_sql($sql);
      }

      /*--------------------------------------------------------------*/
      /* Suport in Procces and edit by user
      /*--------------------------------------------------------------*/
      function call_join_table_4_user($user)
      {
        global $db;
        $sql  =" SELECT a.id,a.year_call,a.mounth_call,a.us_add,";
        $sql  .=" a.ofi_call,m.name,a.us_assign, i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
        $sql  .=" a.rep_call,a.solu_call,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
        $sql  .=" FROM call_process a";
        $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_call";
        $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
        $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
        $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
        $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
        $sql  .=" LEFT JOIN tip_call e ON e.id = a.tip_call";
        $sql  .=" LEFT JOIN priority p ON p.id = a.prio_call";
        $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_call";
        $sql  .=" WHERE (a.us_assign='{$user}' and a.solu_call IN ('2','6') AND a.active='1')";
        $sql  .=" ORDER BY prio_call,first_mov ASC;";
        return find_by_sql($sql);

      }
    /*--------------------------------------------------------------*/
    /* INF
    /*--------------------------------------------------------------*/

    function join_info_place(){
      global $db;
      $sql  =" SELECT p.id,p.place,p.pla_tel_conta,p.pla_tel,p.pla_cel_conta,p.pla_cel,p.pla_cel_conta_2,p.pla_cel_2,m.name AS 'munic',pla_mail";
     $sql  .=" FROM `places` p";
     $sql  .=" LEFT JOIN municipality m ON m.id = p.pla_mun_id";
     $sql  .=" WHERE p.active='1'";
     $sql  .=" ORDER BY munic ASC;";
     return find_by_sql($sql);
  
    }

    /*--------------------------------------------------------------*/
    /* CONSULTA PARA MOSTRAR TODOS LOS 51 MUNICIPIOS DISPONIBLES ALFABETICAMENTE
    /*--------------------------------------------------------------*/
    function mostrar_municipios(){
      global $db;
      $sql = "select * from municipality order by name ASC;";
      return find_by_sql($sql);
    }

    function const_supervision_add($oficialia,$municipio,$hora,
                                   $firma,$dia,$mes,$anio,$pastmonth)
    {
     global $db;
     $sql  = "INSERT INTO ofi_consuper (consuper_oficialia, 
                                        consuper_municipio, 
                                        consuper_con,
                                        consuper_firma,
                                        consuper_chat,
                                        consuper_mes, 
                                        consuper_anio, 
                                        consuper_dia,
                                        consuper_state,
                                        consuper_inicio,
                                        consuper_mespast)
                                VALUES ('$oficialia',
                                        '$municipio',
                                        '0',
                                        '$firma',
                                        'En revision...',
                                        '$mes',
                                        '$anio',
                                        '$dia',
                                        '4',
                                        '$hora',
                                        '$pastmonth');";
     return find_by_sql($sql);  
     //consuper_state = 0 //devuelto
     //consuper_state = 1 // Aceptado
     //consuper_state = 2 // En Espera
     //consuper_state = 3 // En Proceso
     //consuper_state = 4 // En Proceso de autorización interna
     //conssuper_state = 5 // Rechazado 
   }

   function acepar_oficonsuper($id,$hora,$comentario){
    global $db;
    $sql = "UPDATE ofi_consuper 
            SET   consuper_state= '2',
                  consuper_chat = '$comentario',
                  consuper_fin = '$hora'
            where consuper_id = '$id';";
    return find_by_sql($sql);
   }

   function autorizar_oficonsuper($id){
    global $db;
    $sql = "UPDATE ofi_consuper 
            SET   consuper_state= '3',
                  consuper_chat = 'En proceso...',
                  consuper_alstate = '1'
            where consuper_id = '$id';";
    return find_by_sql($sql);
   }

   function rechazar_oficonsuper($id,$date,$hora){
    global $db;
    $sql = "UPDATE ofi_consuper 
            SET   consuper_state= '5',
                  consuper_fin = '$hora',
                  consuper_chat = 'Constancia de Proceso',
                  consuper_rejdate = '$date'
            where consuper_id = '$id';";
    return find_by_sql($sql);
   }

   function mostrar_cosupervision(){
    global $db;
    $sql = "select * from ofi_consuper";
    return find_by_sql($sql);
  }
  function mostrar_cosupervision_alm($id){
    global $db;
    $sql = "select * from ofi_consuper where consuper_id = '$id';";
    return find_by_sql($sql);
  }

  function enviar_comentario($id,$comentario){
    global $db;
    $sql = "UPDATE ofi_consuper 
            SET consuper_chat= '$comentario',
                consuper_state= '0'
            where consuper_id = '$id';";
    return find_by_sql($sql);
  }

  function editar_cosupervision($oficialia,$municipio,$conclusion,
                                $firma,$dia,$mes,$anio,$id){
    global $db;
    $sql = "UPDATE ofi_consuper 
    SET consuper_oficialia = '$oficialia',
        consuper_municipio = '$municipio',
        consuper_con = '$conclusion',
        consuper_firma = '$firma',
        consuper_chat = 'Pendiente de revisión...',
        consuper_mes = '$mes',
        consuper_anio = '$anio',
        consuper_dia = '$dia',
        consuper_state = '3'
    WHERE consuper_id = '$id'";
    return find_by_sql($sql);
  }

  function aceptar_constancia($id){
    global $db;
    $sql = "UPDATE ofi_consuper 
            SET   consuper_state= '1',
                  consuper_chat = ' Se autorizo la constancia '
            where consuper_id = '$id';";
    return find_by_sql($sql);
  }

  function eliminar_constancia($id){
    global $db;
    $sql = "DELETE FROM ofi_consuper
            WHERE consuper_id = '$id';";
    return find_by_sql($sql);
  }

  function almacen_checkin($id,$hour,$user){
    global $db;
    $sql = "UPDATE ofi_consuper 
            SET   consuper_alstate= '2',
                  consuper_chat = ' Se Registro la Hora de Entrada ',
                  consuper_checkin = '$hour',
                  consuper_useral = '$user'
            where consuper_id = '$id';";
    return find_by_sql($sql);
  }

  function almacen_checkout($id,$hour){
    global $db;
    $sql = "UPDATE ofi_consuper 
            SET   consuper_alstate= '3',
                  consuper_chat = ' Se Registro la Hora de Salida ',
                  consuper_checkout = '$hour'
            where consuper_id = '$id';";
    return find_by_sql($sql);
  }

  function show_allofi(){
    global $db;
    /*SELECT * FROM ofi_loc ORDER BY of_mun ASC, of_num ASC;*/ 
    $sql = "SELECT * FROM ofi_loc ORDER BY of_mun ASC, of_num ASC;";
    return find_by_sql($sql);
  }

  function show_allofi_byid($id){
    global $db;
    $sql = "select * from ofi_loc where id '$id';";
    return find_by_sql($sql);
  }

  function sendformats_ofi($id){
    global $db;
    $sql = "SELECT 
            CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS 'usadd',
            a.id,
            p.place,p.id as 'oficialia_id',
            a.box_ord,
            a.box_cont_sec,
            a.format_entr,
            a.box_cont_sec,
            a.format_delive,
            b.name_tipo,
            a.box_sta_form,
            b.label_type AS 'label_status',
            a.box_sta_form,
            a.box_entr,
            a.ra1_entr,
            a.ra2_entr,
            a.tot_entr,
            a.contr_sol,
            a.solu_entr,
            a.active,
            a.urank,
            u.name AS 'usname',
            a.first_mov,
            a.last_mov,
            a.last_mov,
            f.format_name,
            f.color_type
            FROM rc_format_delivery a
            LEFT JOIN rc_alm_form f ON f.id = a.format_entr
            LEFT JOIN users u ON u.id = a.us_add
            LEFT JOIN places p ON p.id = a.pla_entr
            LEFT JOIN rc_status_format b ON b.id = a.box_sta_form
            WHERE 
            a.contr_sol = '$id' 
            AND a.solu_entr IN ('1','2','4','10')
            AND a.can_del_pro = '0'
            AND a.box_sta_form = '1'
            AND a.active = '1'
            ORDER BY 
            a.format_entr ASC,
            a.ra1_entr ASC;";
            return find_by_sql($sql);
  } //1776

/*--------------------------------------------------------------*/
/* Motor genérico de contenido automático para el tablón de /home.
   Cachea 1 fila por $tipo en la tabla `contenido_automatico`;
   a lo más un intento a la API externa por período (éxito o falla),
   sin llamadas externas en cada visita. $fetch_callback regresa
   un array con las llaves que haya podido obtener (titulo,
   contenido, url, imagen_url, credito_texto, credito_url) o null
   si la llamada externa falló. $granularidad='diaria' compara la
   fecha completa; 'anual' solo compara el año (para datos que no
   cambian día a día, como los festivos oficiales del año).
/*--------------------------------------------------------------*/
function obtener_contenido_automatico($tipo, $fetch_callback, $granularidad = 'diaria')
{
  global $db;
  if (!tableExists('contenido_automatico')) return null;

  $row = find_by_sql("SELECT * FROM contenido_automatico WHERE tipo='" . $db->escape($tipo) . "' LIMIT 1");
  if (empty($row)) return null;
  $c = $row[0];

  if (intval($c['activo']) !== 1) return null;

  $vigente = ($granularidad === 'anual')
      ? (substr((string)$c['fecha'], 0, 4) === date('Y'))
      : ($c['fecha'] == date('Y-m-d'));
  if ($vigente) {
    return empty($c['titulo']) ? null : $c;
  }

  $resultado = _guardar_fetch_contenido_automatico($tipo, $fetch_callback, $c);
  return $resultado['valores'];
}

/*--------------------------------------------------------------*/
/* Llama a $fetch_callback, mezcla lo que regresó con los valores
   previos de $fila_actual (sin pisar con vacío lo que ya había),
   y guarda el resultado. Usada tanto por el refresco perezoso
   normal (obtener_contenido_automatico) como por el refresco
   forzado desde el admin (forzar_refresco_contenido_automatico).
/*--------------------------------------------------------------*/
function _guardar_fetch_contenido_automatico($tipo, $fetch_callback, $fila_actual)
{
  global $db;
  $campos = ['titulo', 'contenido', 'url', 'imagen_url', 'credito_texto', 'credito_url'];
  $nuevo  = call_user_func($fetch_callback);

  $valores = [];
  foreach ($campos as $campo) {
    $valores[$campo] = ($nuevo !== null && array_key_exists($campo, $nuevo)) ? $nuevo[$campo] : $fila_actual[$campo];
  }

  $set_sql = "fecha='" . $db->escape(date('Y-m-d')) . "'";
  foreach ($campos as $campo) {
    $v = $valores[$campo];
    $set_sql .= ", {$campo}=" . (is_null($v) ? 'NULL' : "'" . $db->escape($v) . "'");
  }
  $db->query("UPDATE contenido_automatico SET {$set_sql}, updated_at=NOW() WHERE tipo='" . $db->escape($tipo) . "'");

  return [
      'ok'      => ($nuevo !== null),
      'valores' => empty($valores['titulo']) ? null : $valores,
  ];
}

/*--------------------------------------------------------------*/
/* Refresco forzado (botón "Actualizar ahora" del admin): ignora
   activo y vigencia de caché, siempre vuelve a llamar la fuente
   externa. Regresa 'ok' (¿el fetch en sí tuvo éxito?) y 'valores'
   (contenido final, nuevo o heredado) para que el admin sepa si
   de verdad cambió algo.
/*--------------------------------------------------------------*/
function forzar_refresco_contenido_automatico($tipo, $fetch_callback)
{
  global $db;
  if (!tableExists('contenido_automatico')) return ['ok' => false, 'valores' => null];

  $row = find_by_sql("SELECT * FROM contenido_automatico WHERE tipo='" . $db->escape($tipo) . "' LIMIT 1");
  if (empty($row)) return ['ok' => false, 'valores' => null];

  return _guardar_fetch_contenido_automatico($tipo, $fetch_callback, $row[0]);
}

/*--------------------------------------------------------------*/
/* Fetch: efeméride del día (Wikimedia "on this day", en español)
/*--------------------------------------------------------------*/
function fetch_efemeride_wikimedia()
{
  $url_api = 'https://es.wikipedia.org/api/rest_v1/feed/onthisday/events/' . date('n') . '/' . date('j');
  $ch = curl_init($url_api);
  curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_TIMEOUT        => 3,
      CURLOPT_CONNECTTIMEOUT => 3,
      CURLOPT_HTTPHEADER     => ['User-Agent: SRRGA-intranet/1.0 (tablon de anuncios)'],
  ]);
  $resp      = curl_exec($ch);
  $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);

  if ($resp === false || $http_code !== 200) return null;

  $data   = json_decode($resp, true);
  $events = $data['events'] ?? [];
  if (empty($events)) return null;

  // Evento al azar (no siempre el mismo) — así el refresco perezoso da
  // variedad día a día, y el botón "Actualizar ahora" del admin sirve
  // de verdad para rerolear en vez de regresar siempre lo mismo.
  $evento = $events[array_rand($events)];
  $texto  = trim($evento['text'] ?? '');
  if ($texto === '') return null;

  return [
      'titulo'    => 'Un día como hoy',
      'contenido' => (mb_strlen($texto) > 300) ? (mb_substr($texto, 0, 300) . '…') : $texto,
      'url'       => $evento['pages'][0]['content_urls']['desktop']['page'] ?? null,
  ];
}

/*--------------------------------------------------------------*/
/* Fetch: imagen del día (Wikimedia Commons Picture of the Day,
   vía el feed "featured" de Wikipedia en español)
/*--------------------------------------------------------------*/
function fetch_imagen_del_dia_wikimedia()
{
  $hoy = new DateTime();
  $url_api = 'https://es.wikipedia.org/api/rest_v1/feed/featured/' . $hoy->format('Y/m/d');
  $ch = curl_init($url_api);
  curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_TIMEOUT        => 3,
      CURLOPT_CONNECTTIMEOUT => 3,
      CURLOPT_HTTPHEADER     => ['User-Agent: SRRGA-intranet/1.0 (tablon de anuncios)'],
  ]);
  $resp      = curl_exec($ch);
  $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);

  if ($resp === false || $http_code !== 200) return null;

  $data  = json_decode($resp, true);
  $image = $data['image'] ?? null;
  if (empty($image['thumbnail']['source'])) return null;

  $texto = trim($image['description']['text'] ?? '');
  $commons_url = 'https://commons.wikimedia.org/wiki/' . rawurlencode($image['title'] ?? '');

  return [
      'titulo'        => 'Imagen del día',
      'contenido'     => (mb_strlen($texto) > 300) ? (mb_substr($texto, 0, 300) . '…') : $texto,
      'url'           => $commons_url,
      'imagen_url'    => $image['thumbnail']['source'],
      'credito_texto' => 'Wikimedia Commons',
      'credito_url'   => $commons_url,
  ];
}

/*--------------------------------------------------------------*/
/* Fetch: festivos oficiales de México del año en curso
   (date.nager.at, sin API key). Se cachea con granularidad
   'anual' — no cambia día a día.
/*--------------------------------------------------------------*/
function fetch_dias_festivos_mx()
{
  $url_api = 'https://date.nager.at/api/v3/PublicHolidays/' . date('Y') . '/MX';
  $ch = curl_init($url_api);
  curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_TIMEOUT        => 3,
      CURLOPT_CONNECTTIMEOUT => 3,
      CURLOPT_HTTPHEADER     => ['User-Agent: SRRGA-intranet/1.0 (tablon de anuncios)'],
  ]);
  $resp      = curl_exec($ch);
  $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);

  if ($resp === false || $http_code !== 200) return null;

  $data = json_decode($resp, true);
  if (empty($data)) return null;

  $festivos = array_map(function ($f) {
      return ['fecha' => $f['date'] ?? '', 'nombre' => $f['localName'] ?? ''];
  }, $data);

  return [
      'titulo'    => 'Festivos ' . date('Y'),
      'contenido' => json_encode($festivos),
  ];
}

/*--------------------------------------------------------------*/
/* ¿Hay algo que avisar hoy sobre días festivos? Regresa null si
   no aplica (ni hoy ni el siguiente día hábil son festivo).
/*--------------------------------------------------------------*/
function dia_festivo_relevante_hoy()
{
  $cache = obtener_contenido_automatico('dias_festivos', 'fetch_dias_festivos_mx', 'anual');
  if (empty($cache['contenido'])) return null;

  $festivos = json_decode($cache['contenido'], true);
  if (empty($festivos)) return null;

  $hoy = date('Y-m-d');
  foreach ($festivos as $f) {
    if ($f['fecha'] === $hoy) {
      return ['cuando' => 'hoy', 'nombre' => $f['nombre'], 'fecha' => $hoy];
    }
  }

  $cursor = new DateTime();
  do {
    $cursor->modify('+1 day');
  } while (in_array($cursor->format('N'), [6, 7]));
  $siguiente = $cursor->format('Y-m-d');

  foreach ($festivos as $f) {
    if ($f['fecha'] === $siguiente) {
      return ['cuando' => 'proximo', 'nombre' => $f['nombre'], 'fecha' => $siguiente];
    }
  }

  return null;
}

/*--------------------------------------------------------------*/
/* Helper: GET + json_decode con el mismo timeout/User-Agent que
   ya usan las demás fuentes. Evita repetir el bloque curl_init 2
   veces dentro de fetch_arte_del_dia_met().
/*--------------------------------------------------------------*/
function _met_curl_json($url)
{
  $ch = curl_init($url);
  curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_TIMEOUT        => 3,
      CURLOPT_CONNECTTIMEOUT => 3,
      CURLOPT_HTTPHEADER     => ['User-Agent: SRRGA-intranet/1.0 (tablon de anuncios)'],
  ]);
  $resp      = curl_exec($ch);
  $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);

  if ($resp === false || $http_code !== 200) return null;
  return json_decode($resp, true);
}

/*--------------------------------------------------------------*/
/* Fetch: obra de arte del día (Metropolitan Museum of Art, sin
   API key). Elige una obra al azar entre las destacadas, con
   imagen y de dominio público — hasta 3 intentos si el objeto
   elegido no trae imagen a pesar del filtro hasImages=true.
/*--------------------------------------------------------------*/
function fetch_arte_del_dia_met()
{
  $url_search = 'https://collectionapi.metmuseum.org/public/collection/v1/search?hasImages=true&isHighlight=true&isPublicDomain=true&q=*';
  $ids = _met_curl_json($url_search);
  if (empty($ids['objectIDs'])) return null;

  for ($intento = 0; $intento < 3; $intento++) {
    $id     = $ids['objectIDs'][array_rand($ids['objectIDs'])];
    $objeto = _met_curl_json('https://collectionapi.metmuseum.org/public/collection/v1/objects/' . intval($id));
    if (empty($objeto) || empty($objeto['primaryImage'])) continue;

    $autor      = trim($objeto['artistDisplayName'] ?? '');
    $fecha_obra = trim($objeto['objectDate'] ?? '');
    $subtitulo  = trim($autor . ($fecha_obra !== '' ? ", {$fecha_obra}" : ''));

    return [
        'titulo'        => $objeto['title'] ?: 'Obra de arte del día',
        'contenido'     => $subtitulo !== '' ? $subtitulo : ($objeto['medium'] ?? ''),
        'url'           => $objeto['objectURL'] ?? null,
        'imagen_url'    => $objeto['primaryImage'],
        'credito_texto' => 'The Metropolitan Museum of Art',
        'credito_url'   => $objeto['objectURL'] ?? null,
    ];
  }

  return null;
}

/*--------------------------------------------------------------*/
/* Wrappers públicos usados en RC/home.php
/*--------------------------------------------------------------*/
function obtener_efemeride_hoy()
{
  return obtener_contenido_automatico('efemeride', 'fetch_efemeride_wikimedia');
}

function obtener_imagen_del_dia()
{
  return obtener_contenido_automatico('imagen', 'fetch_imagen_del_dia_wikimedia');
}

function obtener_arte_del_dia()
{
  return obtener_contenido_automatico('arte', 'fetch_arte_del_dia_met');
}

?>