<?php
require_once('includes/load.php');


/*--------------------------------------------------------------*/
/* Datos (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function data_act_1()
{
  global $db;
  $sql ="SELECT concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS 'Usuario',COUNT(a.id) AS 'Conteo'
  FROM act_process a
  LEFT JOIN users u ON u.id = a.us_add
  GROUP BY a.us_add;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Datos (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function data_act_2()
{
  global $db;
  $sql ="SELECT concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS 'Usuario',COUNT(a.id) AS 'Conteo'
  FROM act_process a
  LEFT JOIN users u ON u.id = a.us_atend
  WHERE solu_act='4'
  GROUP BY a.us_atend;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Datos (Nota: Codigo Visible para Incertar)
/*--------------------------------------------------------------*/
function data_act_3()
{
  global $db;
  $sql ="SELECT concat_ws(' ', u.name, u.ap_pat, u.ap_mat) AS 'Usuario',COUNT(a.id) AS 'Conteo'
  FROM act_process a
  LEFT JOIN users u ON u.id = a.us_atend
  WHERE solu_act='5'
  GROUP BY a.us_atend;";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Datos (Nota: Codigo Visible para Incertar)
contando Id's que vengan con el 'solu_act' de 4
/*--------------------------------------------------------------*/
function data_act_4()
{
  global $db;
  $sql ="SELECT t.act_name AS 'Tipo',t.color_type AS 'Color',COUNT(a.id) AS 'Conteo'
  FROM act_process a
  LEFT JOIN tip_act t ON t.id = a.tip_act
  WHERE a.solu_act='4'
  GROUP BY a.tip_act;";
  return find_by_sql($sql);
}

/*Funcion Mostrar Datos en actas (Inicio)*/

  /*--------------------------------------------------------------*/
  /* Solicitudes para Atencion al Usuario o Usuario General
  /*--------------------------------------------------------------*/
  function join_act_table()
  {
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
    $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.assign_mov,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,a.are_assign,h.name AS 'usatend',a.tip_det_act,a.us_assign,a.tip_act";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" WHERE (a.solu_act IN ('1','2','3','6') AND a.us_assign ='0' AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov DESC;";
    return find_by_sql($sql);
  }
    
  /*--------------------------------------------------------------*/
  /* Solicitudes solo Abiertas
  /*--------------------------------------------------------------*/
  function join_act_table1()
  {
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
    $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.assign_mov,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,a.are_assign,h.name AS 'usatend',a.tip_det_act,a.us_assign, i.name AS 'usassign',a.us_are,a.tip_enc,a.tip_act";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" WHERE (a.solu_act IN ('1','6') AND a.are_assign IN ('0','1','20') AND a.us_are IN ('1','4') AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov ASC;";
    return find_by_sql($sql);
  }
    
  /*--------------------------------------------------------------*/
  /* Solicitudes Cualquiera Exepto Abiertas
  /*--------------------------------------------------------------*/
  function join_act_table2()
  {
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
    $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.assign_mov,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,a.are_assign,h.name AS 'usatend',a.tip_det_act,a.us_assign,a.tip_act";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" WHERE (a.solu_act IN ('3','7') AND a.are_assign IN ('0','1','20') AND a.us_are IN ('1','4') AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov ASC;";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /* Solicitudes Cualquiera Exepto Abiertas
  /*--------------------------------------------------------------*/
    function join_act_table3()
  {
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
    $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.assign_mov,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.are_assign,h.name AS 'usatend',a.tip_det_act,a.us_assign,a.tip_act";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" WHERE (a.solu_act IN ('4','5') AND a.are_assign IN ('0','1','20') AND a.us_are IN ('1','4') AND a.active='1')";
    $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
    return find_by_sql($sql);
  }
    
  /*--------------------------------------------------------------*/
  /* Solicitudes Cualquiera Exepto Abiertas
  /*--------------------------------------------------------------*/
  function join_act_table4()
  {
    global $db;
    $sql  =" SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',";
    $sql  .=" a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.assign_mov,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,a.are_assign,h.name AS 'usatend',a.tip_det_act,i.name AS 'usassign',a.tip_act";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users h ON h.id = a.us_atend";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" WHERE (a.solu_act IN ('2','6') AND a.are_assign IN ('0','1','20') AND a.us_are IN ('1','4') AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov ASC;";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /*  Funcion Tabla act_process
  /*--------------------------------------------------------------*/
  function find_by_idact($table,$id)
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
/*Funcion Mostrar Datos en actas (Fin)*/

/*Captura (Inicio)*/
  /*--------------------------------------------------------------*/
  /* Solicitudes Solucionadas o Editadas (Captura)
  /*--------------------------------------------------------------*/
  function join_act_capus($urank,$uarea,$userid)
  {
    global $db;
    $sql  =" SELECT a.tip_det_act,a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign'";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" WHERE (a.solu_act IN ('1','6') AND a.are_assign = '{$uarea}' AND a.us_assign ='{$userid}' AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov DESC;";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /* Solicitudes (Captura)
  /*--------------------------------------------------------------*/
   function join_act_cap2($urank,$uarea,$userid)
  {
    global $db;
    $sql  =" SELECT a.tip_det_act,a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign'";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" WHERE (a.solu_act IN ('2') AND a.are_assign = '{$uarea}' AND a.us_assign ='{$userid}' AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov ASC;";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /* Solicitudes Solucionados (Captura)
  /*--------------------------------------------------------------*/
  function join_act_cap3($urank,$uarea,$userid)
  {
    global $db;
    $sql  =" SELECT a.tip_det_act,a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign'";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" WHERE (a.solu_act IN ('3') AND a.are_assign = '{$uarea}' AND a.us_assign ='{$userid}' AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov ASC;";
    return find_by_sql($sql);
  }

  /*--------------------------------------------------------------*/
  /* Solicitudes Solucionados o Cerradas  (Captura)
  /* JOIN FILTRO Solucionados Usuario sin Privilegio 
  /*--------------------------------------------------------------*/
  function join_act_cap4($urank,$uarea,$userid)
  {
    global $db;
    $sql  =" SELECT a.tip_det_act,a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,a.fech_atend,s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign'";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" WHERE (a.solu_act IN ('4','5') AND a.are_assign = '{$uarea}' AND a.us_assign ='{$userid}' AND a.active='1')";
    $sql  .=" ORDER BY fech_atend DESC LIMIT 15;";
    return find_by_sql($sql);
  }
/*Captura (Fin)*/



/*Correcion 25 (Inicio)*/
  /* --------Solicitudes Solucionadas o Editadas (Captura)-------*/
  function gene_table_corr($uarea,$solu){
    global $db;
    $sql  =" SELECT a.tip_det_act,a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign',tip_act";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" WHERE (a.solu_act IN ('{$solu}') AND a.are_assign = '{$uarea}' AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov DESC;";
    return find_by_sql($sql);
  }
/*Captura 32-Captura AAU (Fin)*/



/*Captura 32-Captura AAU (Inicio)*/
  /* --------Solicitudes Solucionadas o Editadas (Captura)-------*/
  function gene_table_cap($uarea,$solu){
    global $db;
    $sql  =" SELECT a.tip_det_act,a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,s.label_type AS 'label_status',p.prio_name,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign'";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" WHERE (a.solu_act IN ('{$solu}') AND a.are_assign = '{$uarea}' AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov DESC LIMIT 10;";
    return find_by_sql($sql);
  }
/*Captura 32-Captura AAU (Fin)*/

/* Atencion al Usuario (Inicio) */

  /*--------------------------------------------------------------*/
  /* Solicitudes (Filtro por Rango y Area)
  /*--------------------------------------------------------------*/
  function join_act_tablesolic1($uarea,$userid)
  {
    global $db;
    $sql  =" SELECT a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign',a.tip_det_act,a.tip_act";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" WHERE (a.solu_act IN ('1') AND a.us_are ='{$uarea}'  AND a.us_add ='{$userid}' AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov ASC;";
    return find_by_sql($sql);
  }
  
  /*--------------------------------------------------------------*/
  /* Solicitudes (Filtro por Rango y Area)
  /*--------------------------------------------------------------*/
  function join_act_tablesolic2($uarea,$userid)
  {
    global $db;
    $sql  =" SELECT a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign',a.tip_det_act,a.tip_act";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" WHERE (a.solu_act IN ('2','6') AND a.us_are ='{$uarea}' AND a.us_add ='{$userid}' AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov ASC;";
    return find_by_sql($sql);
  }
  
  /*--------------------------------------------------------------*/
  /* Solicitudes (Filtro por Rango y Area)
  /*--------------------------------------------------------------*/
  function join_act_tablesolic3($uarea,$userid)
  {
    global $db;
    $sql  =" SELECT a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign',a.tip_det_act,a.tip_act";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" WHERE (a.solu_act IN ('3') AND a.us_are ='{$uarea}' AND a.us_add ='{$userid}' AND a.active='1')";
    $sql  .=" ORDER BY prio_act,first_mov ASC;";
    return find_by_sql($sql);
  }
  
  /*--------------------------------------------------------------*/
  /* Solicitudes (Filtro por Rango y Area)
  /*--------------------------------------------------------------*/
  function join_act_tablesolic4($uarea,$userid)
  {
    global $db;
    $sql  =" SELECT a.us_assign,a.are_assign,a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,";
    $sql  .=" a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,";
    $sql  .=" a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,a.us_are,u.name AS 'usname',p.prio_name,a.first_mov,a.assign_mov,a.us_assign_mov,a.last_mov,a.are_assign, i.name AS 'usassign',a.tip_det_act,a.tip_act";
    $sql  .=" FROM act_process a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.mun_act";
    $sql  .=" LEFT JOIN tip_act t ON t.id = a.tip_act";
    $sql  .=" LEFT JOIN tip_det_act d ON d.id = a.tip_det_act";
    $sql  .=" LEFT JOIN priority p ON p.id = a.prio_act";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.solu_act";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN users i ON i.id = a.us_assign";
    $sql  .=" LEFT JOIN users g ON g.id = a.us_assign_mov";
    $sql  .=" LEFT JOIN tip_enc e ON e.id = a.tip_enc";
    $sql  .=" WHERE (a.solu_act IN ('4','5') AND a.us_are ='{$uarea}' AND a.us_add ='{$userid}' AND a.active='1')";
    $sql  .=" ORDER BY fech_atend DESC LIMIT 10;";
    return find_by_sql($sql);
  }
  
 
/* Atencion al Usuario (Fin)*/

?>
