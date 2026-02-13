<?php
  require_once('includes/load.php');


/*--Funciones Conexion 2--*/
  function real_escape_2($str_2){
    global $con_2;
    $escape_2 = mysqli_real_escape_string($con_2,$str_2);
    return $escape_2;
  }

  function remove_junk_2($str_2){
    $str_2 = nl2br($str_2);
    $str_2 = htmlspecialchars(strip_tags($str_2, ENT_QUOTES));
    return $str_2;
  }

  function first_character_2($str_2){
    $val_2 = str_replace('-'," ",$str_2);
    $val_2 = ucfirst($val_2);
    return $val_2;
  }
/*--Funciones Conexion 2--*/


/*--Consultas Conexion 2--*/
  function find_by_id_2($table,$id){
    global $db_2; $id = (int)$id;
      if(tableExists($table)){
        $sql = $db_2->query("SELECT * FROM {$table} WHERE id='{$id}' LIMIT 1");
          if($result = $db_2->fetch_assoc($sql))return $result;
          else return null;
      }
  }
/*--Consultas Conexion 2--*/
?>
