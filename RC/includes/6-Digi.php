<?php
require_once('includes/load.php');

/*--------------------------------------------------------------*/
/* Support Inf
/*--------------------------------------------------------------*/
function dig_join_table_0()
{
  global $db;
  $sql  =" SELECT a.id,a.year_dig,a.mounth_dig,f.place,";
  $sql  .=" a.ofi_dig,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
  $sql  .=" a.rep_dig,a.solu_dig,s.name_tipo,a.active,a.urank,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add,a.box_dig,a.box_indi,a.ra1_dig,a.ra2_dig";
  $sql  .=" FROM dig_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_dig";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
  $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
  $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_dig";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_dig";
  $sql  .=" LEFT JOIN places f ON f.id = a.pla_dig";
  $sql  .=" WHERE (a.solu_dig IN ('1','2','3','6') AND a.active='1')";
  $sql  .=" ORDER BY prio_dig,first_mov DESC LIMIT 20;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Support Open and Edit
/*--------------------------------------------------------------*/
function dig_join_table_1()
{
  global $db;
  $sql  =" SELECT a.id,a.year_dig,a.mounth_dig,f.place,";
  $sql  .=" a.ofi_dig,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
  $sql  .=" a.rep_dig,a.solu_dig,s.name_tipo,a.active,a.urank,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add,a.box_dig,a.box_indi,a.ra1_dig,a.ra2_dig";
  $sql  .=" FROM dig_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_dig";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
  $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
  $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_dig";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_dig";
  $sql  .=" LEFT JOIN places f ON f.id = a.pla_dig";
  $sql  .=" WHERE (a.solu_dig IN ('1','6') AND a.active='1')";
  $sql  .=" ORDER BY prio_dig,first_mov ASC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Support error and revisar
/*--------------------------------------------------------------*/
function dig_join_table_2()
{
  global $db;
  $sql  =" SELECT a.id,a.year_dig,a.mounth_dig,f.place,";
  $sql  .=" a.ofi_dig,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
  $sql  .=" a.rep_dig,a.solu_dig,s.name_tipo,a.active,a.urank,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add,a.box_dig,a.box_indi,a.ra1_dig,a.ra2_dig";
  $sql  .=" FROM dig_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_dig";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
  $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
  $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_dig";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_dig";
  $sql  .=" LEFT JOIN places f ON f.id = a.pla_dig";
  $sql  .=" WHERE (a.solu_dig IN ('3','7') AND a.active='1')";
  $sql  .=" ORDER BY prio_dig,first_mov ASC;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Support sol and close
/*--------------------------------------------------------------*/
function dig_join_table_3()
{
  global $db;
  $sql  =" SELECT a.id,a.year_dig,a.mounth_dig,f.place,";
  $sql  .=" a.ofi_dig,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
  $sql  .=" a.rep_dig,a.solu_dig,s.name_tipo,a.active,a.urank,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add,a.box_dig,a.box_indi,a.ra1_dig,a.ra2_dig";
  $sql  .=" FROM dig_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_dig";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
  $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
  $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_dig";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_dig";
  $sql  .=" LEFT JOIN places f ON f.id = a.pla_dig";
  $sql  .=" WHERE (a.solu_dig IN ('4','5') AND a.active='1')";
  $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Suport in Procces and edit
/*--------------------------------------------------------------*/
function dig_join_table_4()
{
  global $db;
  $sql  =" SELECT a.id,a.year_dig,a.mounth_dig,f.place,";
  $sql  .=" a.ofi_dig,m.name,a.us_assign,i.name AS 'usassign',m.name AS 'munic',g.name AS 'usasigmov',";
  $sql  .=" a.rep_dig,a.solu_dig,s.name_tipo,a.active,a.urank,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,are_assign,h.name AS 'usatend',us_add,a.box_dig,a.box_indi,a.ra1_dig,a.ra2_dig";
  $sql  .=" FROM dig_process a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_dig";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
  $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
  $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
  $sql  .=" LEFT JOIN priority p ON p.id = a.prio_dig";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_dig";
  $sql  .=" LEFT JOIN places f ON f.id = a.pla_dig";
  $sql  .=" WHERE (a.solu_dig IN ('2') AND a.active='1')";
  $sql  .=" ORDER BY prio_dig,first_mov ASC;";
  return find_by_sql($sql);
}

?>
