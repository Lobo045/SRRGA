<?php
  require_once('includes/load.php');

/*--------------------------------------------------------------*/
/* Solicitudes Cualquiera Exepto Abiertas (Block-Op)
/*--------------------------------------------------------------*/
function join_act_block_op()
{
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
   $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.assign_mov,a.us_add,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,a.are_assign,h.name AS 'usatend',a.tip_det_act,a.us_assign";
   $sql  .=" FROM act_block a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
   $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
   $sql  .=" WHERE (a.solu_act IN ('1','6','7') AND a.active='1' AND a.alt_act='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Solicitudes Cualquiera Exepto Abiertas (Block-Pen)
/*--------------------------------------------------------------*/
function join_act_block_pen()
{
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
   $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.assign_mov,a.us_add,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,a.are_assign,h.name AS 'usatend',a.tip_det_act,a.us_assign";
   $sql  .=" FROM act_block a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
   $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
   $sql  .=" WHERE (a.solu_act IN ('2') AND a.active='1' AND a.alt_act='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC;";
   return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Solicitudes Cualquiera Exepto Abiertas (Block-Pen)
/*--------------------------------------------------------------*/
function join_act_block_sol()
{
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
   $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.assign_mov,a.us_add,";
   $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,a.are_assign,h.name AS 'usatend',a.tip_det_act,a.us_assign";
   $sql  .=" FROM act_block a";
   $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
   $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
   $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
   $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
   $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
   $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
   $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
   $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
   $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
   $sql  .=" WHERE (a.solu_act IN ('4','5') AND a.active='1' AND a.alt_act='1')";
   $sql  .=" ORDER BY prio_act,first_mov ASC LIMIT 15;";
   return find_by_sql($sql);
}

?>
