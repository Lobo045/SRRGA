<?php
  require_once('includes/load.php');

/*--------------------------------------------------------------*/
/* Funcion Agregar COnfiguracion de Usuario al agregar Usuario
/*--------------------------------------------------------------*/
 function us_conf(){
  global $db;
  $sql  = "INSERT INTO user_conf (";
  $sql .=" status,active";
  $sql .=") VALUES (";
  $sql .=" '1','1'";
  $sql .=")"; 
  return find_by_sql($sql);

  
}

/*--------------------------------------------------------------*/
/* Funcion Lugar
/*--------------------------------------------------------------*/
function place_inf($id){
  global $db;
  $sql  =" SELECT v.id,v.place,v.pla_mun_id,v.pla_ofi,v.pla_resp";
 $sql  .=" FROM `places` v WHERE v.id='{$db->escape($id)}' ORDER BY v.id ASC";
 return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Lugar
/*--------------------------------------------------------------*/
function model_inf($id){
  global $db;
  $sql  =" SELECT m.id,m.mark_mod";
 $sql  .=" FROM `model` m WHERE m.id='{$db->escape($id)}' ORDER BY m.id ASC";
 return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
  /* Funcion Conteo de Abiertos Global
  /*--------------------------------------------------------------*/
  function count_sup_open(){
    global $db;
    $sql  =" SELECT u.name AS 'uscount',s.name_tipo AS 'tipsol',COUNT(*) FROM support_process c";
    $sql  .=" LEFT JOIN users u ON u.id = c.us_assign";
    $sql  .=" LEFT JOIN status_sol s ON s.id = c.solu_sup";
    $sql  .=" WHERE c.solu_sup IN ('1','2','3','6')";
    $sql  .=" GROUP BY u.name,s.name_tipo";
    return $db->query($sql);
  }

  /*--------------------------------------------------------------*/
  /* Funcion Conteo de Abiertos Global
  /*--------------------------------------------------------------*/
  function fetch_rep(){
    global $db;
    $sql  =" SELECT DISTINCT DATE_FORMAT(l.last_mov, '%Y') AS 'yearfech'";
    $sql  .=" FROM user_log l";
    $sql  .=" WHERE l.active='1'";
    $sql  .=" ORDER BY l.last_mov ASC";
    return $db->query($sql);
  }

/*--------------------------------------------------------------*/
  /* Funcion Fecha reportes Actas
  /*--------------------------------------------------------------*/
  function fetch_rep_act(){
    global $db;
    $sql  =" SELECT DISTINCT DATE_FORMAT(l.last_mov, '%Y') AS 'yearfech'";
    $sql  .=" FROM act_process l";
    $sql  .=" WHERE l.active='1'";
    $sql  .=" ORDER BY l.last_mov ASC";
    return $db->query($sql);
  }

function find_tabla_id_view($table,$id)
{
  global $db;
          $sql = "SELECT * FROM {$db->escape($table)} WHERE id='{$db->escape($id)}'";
          return find_by_sql($sql);
}   

function find_place_id($ofi,$muni)
{
  global $db;
          $sql = "SELECT * FROM places WHERE pla_ofi='{$db->escape($ofi)}' and pla_mun_id='{$db->escape($muni)}' and active='1' limit 1";
          return find_by_sql($sql);
}   

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Activos
/*--------------------------------------------------------------*/
function find_acto($type) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT * FROM tip_acto WHERE tip_acto ={$db->escape($type)} and active='1'");
  }
}


/*--------------------------------------------------------------*/
/* Function for Finding all product name
/* JOIN with categorie  and media database table
/*--------------------------------------------------------------*/
  function join_findsanpedro_table(){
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
  $sql  .=" WHERE pro_ofi='1' AND pro_mun='19'";
  $sql  .=" ORDER BY 3357RGA ASC";
  return find_by_sql($sql);
  }


/*--------------------------------------------------------------*/
/* Reportes Inicio                                              */


  /*--------------------------------------------------------------*/
  /* Funcion de Reporte Solicitudes por Fecha y Usuario que soluciono
  /*--------------------------------------------------------------*/
  function find_solrep_dates($urank,$usfix,$uarea,$start_date,$end_date){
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
    $sql  .=" WHERE (a.us_atend = '{$usfix}' and a.active='1' and a.first_mov BETWEEN '{$start_date} 00:00:00' AND '{$end_date} 23:59:59')";
    $sql .= " ORDER BY prio_act,first_mov ASC";
    return $db->query($sql);
  }

/*--------------------------------------------------------------*/
  /* Funcion de Reporte Solicitudes por Fecha y Usuario que soluciono
  /*--------------------------------------------------------------*/
  function find_ing_acts($urank,$usfix,$uarea,$start_date,$end_date){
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
/* Funcion de Reporte Solicitudes por Fecha y Usuario que soluciono
/*--------------------------------------------------------------*/
  function find_details_ofi($plasub)
{
  global $db;
  $sql  =" SELECT a.id,a.year_sup,a.mounth_sup,f.place,a.fech_atend,";
  $sql  .=" a.ofi_sup,m.name,a.us_assign, i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
  $sql  .=" a.rep_sup,a.solu_sup,a.det_sol_sup,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend' ";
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
  $sql  .=" WHERE pla_sub='{$db->escape($plasub)}'";
  $sql  .=" and a.active='1' ORDER BY ID DESC limit 10";
          return find_by_sql($sql);
}   

/* Reportes Fin                                                 */
/*--------------------------------------------------------------*/


/*--------------------------------------------------------------*/
/* Lamada Datos Libros Inicio                                   */

// Muestra 20 ultimos Datos
function find_books_20($usfix){
  global $db;
  $sql  =" SELECT b.id,b.tip_book,m.name,t.act_name,b.no_book,b.ofi_book,b.year_book,b.ran1_act_book,b.ran2_act_book,u.name as 'usadd',u.ap_pat,b.first_mov";
  $sql  .=" FROM book b";
  $sql  .=" LEFT JOIN municipality m ON m.id = b.mun_book";
  $sql  .=" LEFT JOIN users u ON u.id = b.us_add";
  $sql  .=" LEFT JOIN tip_act t ON t.id = b.tip_book";
  $sql  .=" WHERE (b.us_add = '{$usfix}' and b.active='1')";
  $sql .= " ORDER BY b.first_mov DESC limit 20";
  return $db->query($sql);
}

function find_books($usfix){
  global $db;
  $sql  =" SELECT b.id,b.tip_book,m.name,t.act_name,b.no_book,b.ofi_book,b.year_book,b.ran1_act_book,b.ran2_act_book,b.us_add,b.first_mov";
  $sql  .=" FROM book b";
  $sql  .=" LEFT JOIN municipality m ON m.id = b.mun_book";
  $sql  .=" LEFT JOIN users u ON u.id = b.us_add";
  $sql  .=" LEFT JOIN tip_act t ON t.id = b.tip_book";
  $sql  .=" WHERE (b.us_add = '{$usfix}' and b.active='1')";
  $sql .= " ORDER BY b.first_mov DESC limit 10";
  return $db->query($sql);
}

function find_acts_book($id,$usfix){
  global $db;
  $sql  =" SELECT b.id,b.id_act_book,b.nom_reg,b.apepat_reg,b.apemat_reg,b.fechnac_reg,b.act_book as 'noact',m.name,b.no_book,b.ofi_book,b.year_book,b.us_add,b.first_mov";
  $sql  .=" FROM book_acts b";
  $sql  .=" LEFT JOIN municipality m ON m.id = b.mun_book";
  $sql  .=" LEFT JOIN users u ON u.id = b.us_add";
  $sql  .=" WHERE (b.id_act_book='{$id}' and b.us_add = '{$usfix}' and b.active='1')";
  $sql .= " ORDER BY b.first_mov DESC";
  return $db->query($sql);
}

  function count_book_acts($id,$usfix){
    global $db;
    $sql  =" SELECT COUNT(id) AS total FROM book_acts";
    $sql  .=" WHERE (id_act_book='{$id}' and us_add = '{$usfix}' and active='1')";
    $sql .= " limit 1";
    return $db->query($sql);
}

//
function find_by_books($table,$id){
  global $db;
  $id = (int)$id;
  if(tableExists($table)){
  $sql = $db->query(" SELECT b.id,t.act_name,b.mun_book,b.tip_book,b.no_book,b.ofi_book,b.year_book,b.ran1_act_book,b.ran2_act_book,b.us_add,b.first_mov,b.obs_book,m.name as 'muniname','b.act_book' 
                      FROM {$db->escape($table)} b
                      LEFT JOIN municipality m ON m.id = b.mun_book
                      LEFT JOIN users u ON u.id = b.us_add
                      LEFT JOIN tip_act t ON t.id = b.tip_book
                      WHERE (b.id = '{$db->escape($id)}' and b.active='1')
                      limit 1");
  if($result = $db->fetch_assoc($sql))
            return $result;
          else
            return null;
     }
}


/* Lamada Datos Libros Fin                                      */
/*--------------------------------------------------------------*/





/* Reportes */
  
  /*--------------------------------------------------------------*/
  /* Funcion de Reportes por Fecha (Mes) Administrador/Operador y Usuario (Completo)
  /*--------------------------------------------------------------*/
    function find_report_fechuser($start_date,$end_date,$us_assign){
    global $db;
    $start_date  = date("Y-m", strtotime($start_date));
    $end_date    = date("Y-m", strtotime("$end_date +1 month"));
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,solu_act,a.fech_atend,cad_act,s.name_tipo,a.us_atend";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" WHERE (a.active='1'  and a.us_atend LIKE '{$us_assign}' AND a.first_mov BETWEEN '{$start_date}-01 00:00:00' AND '{$end_date}-01 00:00:00')";
    $sql .= " ORDER BY first_mov ASC";
    return $db->query($sql);
  }


/*--------------------------------------------------------------*/
/* Reportes report_global_a y b
/*--------------------------------------------------------------*/

/*--------------------------------------------------------------*/
  /* Funcion de Reportes por Fecha (Mes) Administrador/Operador y Usuario (Completo)
  /*--------------------------------------------------------------*/
  function find_report_fechuserglob($start_date,$end_date){
    global $db;
    $start_date  = date("Y-m", strtotime($start_date));
    $end_date    = date("Y-m", strtotime("$end_date +1 month"));
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name AS 'namemuni',a.cert_act,a.curp_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,u.name AS 'nameus',a.us_add,a.active,a.urank,p.prio_name,a.first_mov,a.last_mov,solu_act,a.fech_atend,cad_act,s.name_tipo,a.us_atend";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" WHERE (a.active='1' and a.first_mov BETWEEN '{$start_date}-01 00:00:00' AND '{$end_date}-01 00:00:00')";
    $sql .= " ORDER BY prio_act,first_mov ASC";
    return $db->query($sql);
  }


function count_by_idfechusrepglob($date1,$date2,$table){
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

function count_by_idactfetchusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act IN ('4','5') AND active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
    return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Abiertos
/*--------------------------------------------------------------*/

function count_by_idopenusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Abiertos Activos
/*--------------------------------------------------------------*/

function count_by_idactopenusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='1' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos En Proceso
/*--------------------------------------------------------------*/

function count_by_idprocusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='2' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos En Proceso Activos
/*--------------------------------------------------------------*/

function count_by_idactprocusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='2' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos
/*--------------------------------------------------------------*/

function count_by_idresusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='4' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos Activos
/*--------------------------------------------------------------*/

function count_by_idactresusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='4' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos
/*--------------------------------------------------------------*/

function count_by_iderrusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='3' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Resueltos Activos
/*--------------------------------------------------------------*/

function count_by_idacterrusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='3' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Cerrados
/*--------------------------------------------------------------*/

function count_by_idcerrusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='5' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Cerrados Activos
/*--------------------------------------------------------------*/

function count_by_idactcerrusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE solu_act='5' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Nacimiento
/*--------------------------------------------------------------*/

function count_by_idnacusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Nacimiento Activo
/*--------------------------------------------------------------*/

function count_by_idnacactusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='1' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Defuncion
/*--------------------------------------------------------------*/

function count_by_iddefusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='2' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Defuncion Activo
/*--------------------------------------------------------------*/

function count_by_iddefactusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='2' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Matrimonio
/*--------------------------------------------------------------*/

function count_by_idmatriusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='3' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Matrimonio Activo
/*--------------------------------------------------------------*/

function count_by_idmatriactusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='3' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Divorcio
/*--------------------------------------------------------------*/

function count_by_iddivorusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='3' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Divorcio Activo
/*--------------------------------------------------------------*/

function count_by_iddivoractusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='4' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Reconocimiento Activo
/*--------------------------------------------------------------*/

function count_by_idrecoactusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='5' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Adopcion Activo
/*--------------------------------------------------------------*/

function count_by_idadopactusrepglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_act='6' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Asistencia de Brigadas Activo
/*--------------------------------------------------------------*/

function count_by_idbrigasistglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1' and brig_dat BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Asistencia de Brigadas Activo
/*--------------------------------------------------------------*/

function count_by_idcallglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Soportes Activo
/*--------------------------------------------------------------*/

function count_by_idsupportglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Soportes Llamada Oficialia  Activo
/*--------------------------------------------------------------*/

function count_by_idsupport_1glob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_sup='1' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Soportes Llamada Interna  Activo
/*--------------------------------------------------------------*/

function count_by_idsupport_2glob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_sup='2' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Soportes Presencial Oficialia  Activo
/*--------------------------------------------------------------*/

function count_by_idsupport_3glob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_sup='3' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos Soportes Presencial Interno  Activo
/*--------------------------------------------------------------*/

function count_by_idsupport_4glob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE tip_sup='4' and active='1' and fech_atend BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}



/*--------------------------------------------------------------*/
/* Funcion para mostrar total de Datos en equipos Agregados (543)
/*--------------------------------------------------------------*/

function count_by_equipfechglob($date1,$date2,$table){
  global $db;
  $date1  = date("Y-m", strtotime($date1));
  $date2  = date("Y-m", strtotime($date2));
  if(tableExists($table))
  {
    $sql    = "SELECT COUNT(id) AS total FROM {$db->escape($table)} WHERE active='1' and first_mov BETWEEN '{$date1}-01 00:00:00' AND '{$date2}-31 23:59:59'";
    $result = $db->query($sql);
     return($db->fetch_assoc($result));
  }
}

/*--------------------------------------------------------------*/
/*  Encontrar por Fecha de Baja
/*--------------------------------------------------------------*/
function find_by_baja($bajafech){
  global $db;
  $sql =" SELECT DATE_FORMAT(p.baja_fech,'%d/%m/%Y') AS baja_fech,p.id,c.name_cat,k.name_mark,f.name_mod,p.pro_ser,p.pro_des,f.file_des,";
  $sql .=" s.name_sta,p.date,f.file_name,p.pro_code,u.name AS 'usname',u.ap_mat,u.ap_pat, u.user_dept";
  $sql .=" FROM products p";
  $sql .=" LEFT JOIN categories c ON c.id = p.categorie_id";
  $sql .=" LEFT JOIN media m ON m.id = p.media_id";
  $sql .=" LEFT JOIN model f ON f.id = p.pro_mod";
  $sql .=" LEFT JOIN mark k ON k.id = p.pro_mark";
  $sql .=" LEFT JOIN status s ON s.id = p.pro_stat";
  $sql .=" LEFT JOIN users u ON u.id = p.pro_asign";
  $sql .=" WHERE DATE_FORMAT(p.baja_fech,'%d/%m/%Y') ='$bajafech' and p.active='1' ORDER BY p.pro_code ASC";
  return $db->query($sql);
  } 

?>
