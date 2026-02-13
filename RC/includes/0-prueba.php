<?php
  require_once('includes/load.php');

  /*--------------------------------------------------------------*/
  /*  Funcion Hoja 1 Equipo
  /*--------------------------------------------------------------*/
  function docs_table_view_x($table,$id)
  {
    global $db;
    $id = (int)$id;
    if(tableExists($table)){
    $sql = $db->query(
    "SELECT x.id,k.name_mark,x.name_mod,x.file_des,x.file_name,x.file_type,x.file_dir
    FROM {$db->escape($table)} x
    LEFT JOIN mark k ON k.id = x.mark_mod
    WHERE (x.id='{$db->escape($id)}' AND x.active='1') LIMIT 1");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
    }
  }
  
  ?>