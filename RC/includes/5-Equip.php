<?php
require_once('includes/load.php');

/*--------------------------------------------------------------*/
  /*  Funcion Hoja 1 Equipo
  /*--------------------------------------------------------------*/
  function find_by_idequip($table,$id)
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

/*--------------------------------------------------------------*/
/* Mostrar los Equipos Ingresados
/* en uso: control_inventory
/*--------------------------------------------------------------*/
function join_product_table_solicitud($plaequi)
{
  global $db;
  $sql  =" SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',";
  $sql  .=" p.id,c.name_cat,k.name_mark,f.name_mod,p.pro_ser,p.pro_des,f.file_des,";
  $sql  .=" s.name_sta,p.date,f.file_name,p.pro_code, u.user_dept,p.last_mov,p.pro_ip,p.pla_sub";
  $sql  .=" FROM products p";
  $sql  .=" LEFT JOIN categories c ON c.id = p.categorie_id";
  $sql  .=" LEFT JOIN media m ON m.id = p.media_id";
  $sql  .=" LEFT JOIN model f ON f.id = p.pro_mod";
  $sql  .=" LEFT JOIN mark k ON k.id = p.pro_mark";
  $sql  .=" LEFT JOIN status s ON s.id = p.pro_stat";
  $sql  .=" LEFT JOIN model g ON g.id = p.pro_mod";
  $sql  .=" LEFT JOIN users u ON u.id = p.pro_asign";
  $sql  .=" LEFT JOIN municipality y ON m.id = p.pro_mun";
  $sql  .=" WHERE p.pla_sub= '$plaequi'";
  $sql  .=" ORDER BY p.id ASC";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Mostrar los Equipos Ingresados
/* en uso: control_inventory
/*--------------------------------------------------------------*/
function join_product_table()
{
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
  $sql  .=" ORDER BY p.id ASC";
  return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo equipos Duplicados
/* en uso: control_inventory
/*--------------------------------------------------------------*/
function count_equip_dup(){
  global $db;
  $sql  =" SELECT pro_code,pro_ser,COUNT(*) Total ";
  $sql  .=" FROM products ";
  $sql  .=" GROUP BY pro_ser ";
  $sql  .=" HAVING COUNT(*) > 1 ";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo Total equipos
/* en uso: control_inv_count
/*--------------------------------------------------------------*/
function count_equip_total(){
  global $db;
  $sql  =" SELECT COUNT(*) Total FROM products ";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo equipos Agregados
/* en uso: control_inv_count
/*--------------------------------------------------------------*/
function count_equip_usadd(){
  global $db;
  $sql  =" SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',COUNT(*) Total   ";
  $sql  .=" FROM products p ";
  $sql  .=" LEFT JOIN users u ON u.id = p.us_add ";
  $sql  .=" GROUP BY concat_ws(' ', u.name,u.ap_pat, u.ap_mat) ";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo equipos editados
/* en uso: control_inv_count
/*--------------------------------------------------------------*/
function count_equip_usmod(){
  global $db;
  $sql  =" SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',COUNT(*) Total   ";
  $sql  .=" FROM products p ";
  $sql  .=" LEFT JOIN users u ON u.id = p.us_mod ";
  $sql  .=" GROUP BY concat_ws(' ', u.name,u.ap_pat, u.ap_mat) ";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo equipos por Condicion
/* en uso:control_inv_count
/*--------------------------------------------------------------*/
function count_equip_stat(){
  global $db;
  $sql  =" SELECT s.name_sta,COUNT(*) Total ";
  $sql  .=" FROM products p ";
  $sql  .=" LEFT JOIN status s ON s.id = p.pro_stat ";
  $sql  .=" GROUP BY s.name_sta ";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo equipos por Condicion No Baja
/* en uso: control_inv_count
/*--------------------------------------------------------------*/
function count_equip_cat(){
  global $db;
  $sql  =" SELECT c.name_cat,COUNT(*) Total  ";
  $sql  .=" FROM products p ";
  $sql  .=" LEFT JOIN categories c ON c.id = p.categorie_id ";
  $sql  .=" WHERE p.pro_stat IN ('1','2','7','8','11','12') ";
  $sql  .=" GROUP BY c.name_cat ";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion Conteo equipos por Condicion de Baja
/* en uso: control_inv_count
/*--------------------------------------------------------------*/
function count_equip_cat_baja(){
  global $db;
  $sql  =" SELECT c.name_cat,COUNT(*) Total  ";
  $sql  .=" FROM products p ";
  $sql  .=" LEFT JOIN categories c ON c.id = p.categorie_id ";
  $sql  .=" WHERE p.pro_stat IN ('5','6','9','10') ";
  $sql  .=" GROUP BY c.name_cat ";
  return $db->query($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Baja
/*--------------------------------------------------------------*/
function join_equipdown_table(){
  global $db;
  $sql  =" SELECT p.id AS '1025RGA',c.name_cat AS '4257RGA',k.name_mark AS '5782RGA',p.buy_price 'Precio Compra',p.pro_mun,y.name AS 'munic',p.pro_ofi,";
   $sql  .=" g.name_mod AS '6971RGA',p.pro_ser AS '7818RGA',p.pro_des AS '11764RGA',p.quantity AS 'Cantidad-Remover',";
   $sql  .=" p.sale_price 'Precio Venta',f.file_des AS '12364RGA',";
   $sql  .=" s.name_sta AS '10358RGA',p.date,f.file_name AS '2048RGA',p.pro_code AS '3357RGA',u.name AS '12853RGA', u.user_dept AS '13742RGA',p.bajapro_fech,p.pro_code_int ";
   $sql  .=" FROM products p";
   $sql  .=" LEFT JOIN categories c ON c.id = p.categorie_id";
   $sql  .=" LEFT JOIN media m ON m.id = p.media_id";
   $sql  .=" LEFT JOIN model f ON f.id = p.pro_mod";
   $sql  .=" LEFT JOIN mark k ON k.id = p.pro_mark";
   $sql  .=" LEFT JOIN status s ON s.id = p.pro_stat";
   $sql  .=" LEFT JOIN model g ON g.id = p.pro_mod";
   $sql  .=" LEFT JOIN users u ON u.id = p.pro_asign";
   $sql  .=" LEFT JOIN municipality y ON m.id = p.pro_mun";
   $sql  .=" WHERE pro_stat='5'";
   $sql  .=" ORDER BY 3357RGA ASC";
   return find_by_sql($sql);
}

/*--------------------------------------------------------------*/
/* Funcion de Baja
/*--------------------------------------------------------------*/
function join_equipdown_10(){
  global $db;
  $sql  =" SELECT p.id AS '1025RGA',c.name_cat AS '4257RGA',k.name_mark AS '5782RGA',p.buy_price 'Precio Compra',p.pro_mun,y.name AS 'munic',p.pro_ofi,";
   $sql  .=" g.name_mod AS '6971RGA',p.pro_ser AS '7818RGA',p.pro_des AS '11764RGA',p.quantity AS 'Cantidad-Remover',";
   $sql  .=" p.sale_price 'Precio Venta',f.file_des AS '12364RGA',";
   $sql  .=" s.name_sta AS '10358RGA',p.date,f.file_name AS '2048RGA',p.pro_code AS '3357RGA',u.name AS '12853RGA', u.user_dept AS '13742RGA',p.bajapro_fech,p.pro_code_int ";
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

/*--------------------------------------------------------------*/
/*  Encontrar Impresiones
/*--------------------------------------------------------------*/
function find_by_imp($pro_imp){
  global $db;
  $sql =" SELECT pro_imp_2.id ,pro_imp_2.pro_code_imp,pro_imp_2.pro_code_int,products.pro_ser,g.name_mod,f.file_name,u.name AS 'usname',u.ap_mat,u.ap_pat,k.name_mark,c.name_cat,s.name_sta ";
  $sql .=" FROM pro_imp_2";
  $sql .=" INNER JOIN products ON products.pro_code=pro_imp_2.pro_code_imp ";
  $sql .=" LEFT JOIN model g ON g.id = products.pro_mod";
  $sql .=" LEFT JOIN model f ON f.id = products.pro_mod";
  $sql .=" LEFT JOIN mark k ON k.id = products.pro_mark";
  $sql .=" LEFT JOIN users u ON u.id = products.us_add";
  $sql .=" LEFT JOIN status s ON s.id = products.pro_stat";
  $sql .=" LEFT JOIN categories c ON c.id = products.categorie_id";
  $sql .=" WHERE pro_imp_2.pro_code_int ='$pro_imp' and pro_imp_2.active='1' ORDER BY pro_imp_2.pro_code_imp ASC";
  return $db->query($sql);
  } 



/*--------------------------------------------------------------*/
/*  filter_product_b
/*--------------------------------------------------------------*/
function find_filter_b($p_mod,$p_cat,$p_sta,$p_asig,$p_sup,$p_mark){
  global $db;
  $sql =" SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',p.pro_code_int,";
  $sql .=" p.id,c.name_cat,k.name_mark,f.name_mod,p.pro_ser,p.pro_des,f.file_des,";
  $sql .=" s.name_sta,p.date,f.file_name,p.pro_code, u.user_dept,p.last_mov,p.pro_ip,t.place,p.pro_mark";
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
  $sql .=" WHERE pro_mod LIKE '{$p_mod}' AND categorie_id LIKE '{$p_cat}' AND pro_stat LIKE '{$p_sta}' AND pro_asign LIKE '{$p_asig}' AND pla_sub LIKE '{$p_sup}' AND pro_mark LIKE '{$p_mark}' AND p.active = '1' ORDER BY pro_code ASC";
  return $db->query($sql);
  }


/*--------------------------------------------------------------*/
  /*  Conteo para 10-assign_forms
  /*--------------------------------------------------------------*/
  function count_find_filter_b($p_mod,$p_cat,$p_sta,$p_asig,$p_sup,$p_mark) {
    global $db;
    $sql  ="SELECT COUNT(*) FROM products p
    WHERE pro_mod LIKE '{$db->escape($p_mod)}' AND categorie_id LIKE '{$db->escape($p_cat)}' AND pro_stat LIKE '{$db->escape($p_sta)}' AND pro_asign LIKE '{$db->escape($p_asig)}' AND pla_sub LIKE '{$db->escape($p_sup)}' AND pro_mark LIKE '{$db->escape($p_mark)}' AND p.active = '1' ORDER BY pro_code ASC;";
    return find_by_sql($sql);
  }

/*--------------------------------------------------------------*/
/* Funcion Llamar Datos Por Orden en Nombre
/*--------------------------------------------------------------*/
function users_equip_assign($table) {
  global $db;
  if(tableExists($table))
  {
    return find_by_sql("SELECT u.id,u.name,u.ap_pat,u.ap_mat,p.place,u.pla_us,u.user_dept,c.us_enc
    FROM {$db->escape($table)} u 
    LEFT JOIN places p ON p.id = u.pla_us
    LEFT JOIN user_carg c ON c.id = u.user_carg
    WHERE u.user_inhab='1' AND u.active='1' ORDER BY u.name ASC");
  }
}

?>
