<?php
require_once(LIB_PATH_INC.DS."config.php");

class MySqli_DB_2 {

    private $con_2;
    public $query_id_2;

    function __construct() {
      $this->db_connect_2();
    }

/*--------------------------------------------------------------*/
/* Function for Open database connection
/*--------------------------------------------------------------*/
public function db_connect_2()
{
  $this->$con_2 = mysqli_connect(DB_HOST_2,DB_USER_2,DB_PASS_2);
  $this->$con_2->set_charset("utf8");
  if(!$this->$con_2) {die(" Database connection failed:". mysqli_connect_error());} 
  else  {$select_db_2 = $this->$con_2->select_db(DB_NAME_2);
          if(!$select_db_2){die("Failed to Select Database". mysqli_connect_error());}
        }
}
/*--------------------------------------------------------------*/
/* Function for Close database connection
/*--------------------------------------------------------------*/

public function db_disconnect()
{
  if(isset($this->$con_2))
  {
    mysqli_close($this->$con_2);
    unset($this->$con_2);
  }
}
/*--------------------------------------------------------------*/
/* Function for mysqli query
/*--------------------------------------------------------------*/
public function query($sql_2)
   {

      if (trim($sql_2 != "")) {
          $this->query_id_2 = $this->$con_2->query($sql_2);
      }
      if (!$this->query_id_2)
        // only for Develope mode
              //die("Error en esta consulta :<pre> " . $sql_2 ."</pre>");
       // For production mode
          die("Error en Servicio, Contactar a Administrador (55)");
        
       return $this->query_id_2;
   }

/*--------------------------------------------------------------*/
/* Function for Query Helper
/*--------------------------------------------------------------*/
public function fetch_array($statement)
{
  return mysqli_fetch_array($statement);
}
public function fetch_object($statement)
{
  return mysqli_fetch_object($statement);
}
public function fetch_assoc($statement)
{
  return mysqli_fetch_assoc($statement);
}
public function num_rows($statement)
{
  return mysqli_num_rows($statement);
}
public function insert_id()
{
  return mysqli_insert_id($this->$con_2);
}
public function affected_rows()
{
  return mysqli_affected_rows($this->$con_2);
}
/*--------------------------------------------------------------*/
 /* Function for Remove escapes special
 /* characters in a string for use in an SQL statement
 /*--------------------------------------------------------------*/
 public function escape($str_2){
   return $this->$con_2->real_escape_string($str_2);
 }
/*--------------------------------------------------------------*/
/* Function for while loop
/*--------------------------------------------------------------*/
public function while_loop($loop){
 global $db_2;
   $results = array();
   while ($result = $this->fetch_array($loop)) {
      $results[] = $result;
   }
 return $results;
}

}


$con_2 = mysqli_connect(DB_HOST_2,DB_USER_2,DB_PASS_2);
if(!$con_2){ mysqli_close($con_2); $msg_data_error = '1';} 
else {$msg_data_error = '0'; $db_2 = new MySqli_DB_2();}

?>
