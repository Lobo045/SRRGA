<?php
require_once(LIB_PATH_INC.DS."config.php");

class MySqli_DB {
    private $con;
    public $query_id;

    function __construct() {
      $this->db_connect();
    }

/*--------------------------------------------------------------*/
/* Función para inicializar la conexión a la Base de Datos
/*--------------------------------------------------------------*/

public function db_connect() // Conexión a la BD. 
{                            // Se le agrego try & catch para el manejo de errores
    // Habilitar el manejo de excepciones para errores de MySQLi
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    
    try {
        // Establecer la conexión con la base de datos
        $this->con = new mysqli(DB_HOST, DB_USER, DB_PASS);
        
        // Seleccionar la base de datos
        if (!$this->con->select_db(DB_NAME)) {
            throw new Exception("Error al seleccionar la base de datos" . 
            $this->con->error);
        }
    } catch (Exception $e) {
        //  Capturar cualquier excepción y mostrar el mensaje de error
        die("Fallo en la conexión a la base de datos:  " . $e->getMessage());
    }
}



/*--------------------------------------------------------------*/
/* Función para Cerrar la Base de Datos
/*--------------------------------------------------------------*/

public function db_disconnect()
{
  if(isset($this->con))
  {
    mysqli_close($this->con);
    unset($this->con);
  }
}

/*--------------------------------------------------------------*/
/* Función para Query en mysqli
/*--------------------------------------------------------------*/
public function query($sql)
   {

      if (trim($sql != "")) {
          $this->query_id = $this->con->query($sql);
      }
      if (!$this->query_id)
        // only for Develope mode
              die("Error en esta consulta :<pre> " . $sql ."</pre>");
       // For production mode
          //die("Error en Servicio, Contactar a Administrador (55)");
        
       return $this->query_id;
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
  return mysqli_insert_id($this->con);
}
public function affected_rows()
{
  return mysqli_affected_rows($this->con);
}
/*--------------------------------------------------------------*/
 /* Function for Remove escapes special
 /* characters in a string for use in an SQL statement
 /*--------------------------------------------------------------*/
 public function escape($str){
   return $this->con->real_escape_string($str);
 }
/*--------------------------------------------------------------*/
/* Function for while loop
/*--------------------------------------------------------------*/
public function while_loop($loop){
 global $db;
   $results = array();
   while ($result = $this->fetch_array($loop)) {
      $results[] = $result;
   }
 return $results;
}

}

$db = new MySqli_DB();

?>
