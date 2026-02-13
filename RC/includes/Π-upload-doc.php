<?php
require_once('includes/load.php');

class  Docs_Π
{
  public $imageInfo;
  public $fileName;
  public $fileNamemod;
  public $filedatefirst;
  public $fileType;
  public $fileSize;
  public $fileTempPath;
  public $fileuserm;
  //Destino de Documento
  //public $docPath = SITE_ROOT.DS.'..'.DS.'uploads/docs/Data';
  //public $docPathdata = 'uploads/docs/Data';
  public $errors = array();
  public $upload_errors = array
    (
      0 => 'There is no error, the file uploaded with success',
      1 => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
      2 => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
      3 => 'The uploaded file was only partially uploaded',
      4 => 'Ningun archivo fue subido',
      6 => 'Missing a temporary folder',
      7 => 'Failed to write file to disk.',
      8 => 'A PHP extension stopped the file upload.'
    );

  public $upload_extensions = array
  ('pdf',);
  public function file_ext($filename)
  {
    $ext = strtolower(substr( $filename, strrpos( $filename, '.' ) + 1 ) );
    if(in_array($ext, $this->upload_extensions)){return true;}
  }

// Subida documento A (Incertar y Modificar documeto Inicial)
  //public function upload_docs_Π_i($file,$data_01,$data_02,$data_03,$data_07,$data_08,$data_09,$data_10)
  public function upload_docs_Π_i($file,$data_01,$data_02,$data_19,$data_20,$data_22,$data_24,$data_25,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09,$data_int,$data_turn,$data_month,$data_year)
  {
    if(!empty($this->errors)): $this->errors[] = 'Error inesperado :('; return false;
    elseif(!$file || empty($file) || !is_array($file)): $this->errors[] = 'Debe seleccionar el archivo para subir.'; return false;
    elseif($file['error'] != 0): $this->errors[] = 'Debe seleccionar el archivo para subir.'; return false;
    elseif(!$this->file_ext($file['name'])): $this->errors[] = 'El archivo debe ser un PDF.'; return false;
    elseif($file['size'] > 1200000000): $this->errors[] = 'El archivo PDF debe pesar menos de 150MB.'; return false;   //Limite de 150MB o 1200000000 Bits, el limite del servidor es de 200MB
    else:
      $date = make_date();
      $datePathY  = date("Y", strtotime($date));
      $datePathM  = date("m", strtotime($date));
      $PathF  = $data_19."/".$datePathY.'/'.$datePathM;
      if (!file_exists($PathF)) {
      mkdir($PathF, 0777, true);
      }
      $this->fileType     = mime_content_type($file['tmp_name']);
      $this->fileName     = basename($file['name']);
      $this->fileTempPath = $file['tmp_name'];
      //$this->filedatesave = $PathF;
      $this->data_abb     = $data_id_int;
      $this->data_month   = $data_month; //Month
      $this->data_year    = $data_year; //Year
      $this->data_01      = $data_01; //name_mod
      $this->data_02      = $data_02; //file_des
      $this->data_19      = $PathF; //Dir_i
      $this->data_23      = $file['size'];
      $this->data_20      = $data_20;
      $this->data_22      = $data_22;
      $this->data_24      = $data_24;
      $this->data_25      = $data_25;

      $this->data_03      = $data_03; // No. Oficio
      $this->data_04      = $data_04; // Nombre Particular
      $this->data_05      = $data_05; // Nombre Particular
      $this->data_06      = $data_06; // Apellido Parterno Particular
      $this->data_07      = $data_07; // Apellido Materno Particular
      $this->data_08      = $data_08; // Dependencia
      $this->data_09      = $data_09; // Tiempo Limite

      $this->data_int     = $data_int;
      $this->data_turn    = $data_turn;
      $this->data_month   = $data_month;
      $this->data_year   = $data_year;
     return true;
    endif;
  }

  public function process_i()
  {
    if(!empty($this->errors)): return false;
    elseif(empty($this->fileName) || empty($this->fileTempPath)): $this->errors[] = "La ubicación del archivo no esta disponible."; return false;
    elseif(!is_writable($this->data_19)): $this->errors[] = $this->data_19." Debe tener permisos de escritura!!!."; return false; //Prueba Guardado Documento
    elseif(file_exists($this->data_19."/".$this->fileName)): $this->errors[] = "El archivo {$this->fileName} realmente existe."; return false; //Prueba Guardado Documento
    else: return true; endif;
  }

  /*--------------------------------------------------------------*/
  /* Funcion para Subir Documento (Documento)
  /*--------------------------------------------------------------*/
  public function process_docs_Π_i()
  {
    if(!empty($this->errors)){return false;}
    if(empty($this->fileName) || empty($this->fileTempPath)){$this->errors[] = "La ubicación del archivo no se encuenta disponible."; return false;}
    if(!is_writable($this->data_19)){$this->errors[] = $this->data_19." Debe tener permisos de escritura!!!."; return false;}
    $ext = explode(".",$this->fileName);
    $new_name = randString(8).'0'.'.' . end($ext);
    $this->fileName = $new_name;
    if(file_exists($this->data_19."/".$this->fileName)){$this->errors[] = "El archivo {$this->fileName} Realmente existe."; return false;}
    if(move_uploaded_file($this->fileTempPath,$this->data_19.'/'.$this->fileName)){if($this->insert_docs_i()){unset($this->fileTempPath); return true;}}
    else{$this->errors[] = "Error en la carga del archivo, posiblemente debido a permisos incorrectos en la carpeta de carga."; return false;}
  }

/*--------------------------------------------------------------*/
  /* Funcion Insertar Docuemnto en Base
  /*--------------------------------------------------------------*/
  private function insert_docs_i()
  {
    //$data_01  = encri_d_form($this->data_01); //Nombre Sol
    $data_01  = encri_d_form($this->data_01); //Nombre Sol
    $data_02  = encri_d_form($this->data_02); //Apellido Pat Sol
    $data_19  = encri_d_form($this->data_19); //Direccion
    $data_fn  = encri_d_form($this->fileName); //Name
    $data_ft  = encri_d_form($this->fileType); //Type
    $data_fs  = $this->data_23; //Size
    $data_co  = encri_d_form(date("dmYgis"));
    $date     = make_date();
    $data_03  = encri_d_form($this->data_03); // No. Oficio

    $data_04  = encri_d_form($this->data_04); // Titulo
    $data_05  = encri_d_form($this->data_05); // Nombre Particular
    $data_06  = encri_d_form($this->data_06); // Apellido Parterno Particular
    $data_07  = encri_d_form($this->data_07); // Apellido Materno Particular
    $data_08  = $this->data_08; // Dependencia
    $data_09  = $this->data_09; // T.Limite
    $data_int  = encri_d_form($this->data_int); // Apellido Parterno Particular
    global $db;
    $sql  = "INSERT INTO pi_docs_rc (record,data_id_int,data_turn,data_mounth,data_year,file_title,file_detail,file_name_i,file_type_i,file_dir_i,file_size_i,us_add,us_dept,first_mov,active,data_per,data_name,data_appat,data_apmat,no_ofi_dep,data_dep,data_flimit,data_solu,us_enc_assign,us_enc_dep,check_asign)";
    $sql .=" VALUES ";
    $sql .="(";
    $sql .="'{$db->escape($this->data_25)}','$data_int','{$db->escape($this->data_turn)}','{$db->escape($this->data_month)}','{$db->escape($this->data_year)}','$data_01','$data_02','$data_fn','$data_ft','$data_19','$data_fs','{$db->escape($this->data_22)}','{$db->escape($this->data_24)}','$date','1','$data_04','$data_05','$data_06','$data_07','$data_03','$data_08','$data_09','1','0','0','0'";
    $sql .=")";
    return ($db->query($sql) ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Funcion para Borrar Documento
  /*--------------------------------------------------------------*/
  public function media_destroydocs_i($id,$file_name_i)
  {
    $this->fileName = $file_name_i;
    if(empty($this->fileName)){$this->errors[] = "Falta el archivo de foto."; return false;}
    if(!$id){$this->errors[] = "ID de foto ausente."; return false;}
    if(delete_by_id('pi_docs_rc',$id)){unlink($this->docPath.'/'.$this->fileName); return true;} 
    else{$this->error[] = "Se ha producido un error en la eliminación de fotografías."; return false;}
  }







  public function edit_docs_Π_i($id_ae,$file,$dir,$data_01,$data_02)// Actualizando
  {
    if(!empty($this->errors)): $this->errors[] = 'Error inesperado :('; return false;
    elseif(!$file || empty($file) || !is_array($file)): $this->errors[] = 'Debe seleccionar el archivo para subir.'; return false;
    elseif($file['error'] != 0): $this->errors[] = 'Debe seleccionar el archivo para subir.'; return false;
    elseif(!$this->file_ext($file['name'])): $this->errors[] = 'El archivo debe ser un PDF.'; return false;
    elseif($file['size'] > 1200000000): $this->errors[] = 'El archivo PDF debe pesar menos de 150MB.'; return false;  //Limite de 150MB o 1200000000 Bits, el limite del servidor es de 200MB
    else:
    $id_ae  = decri_d_form($id_ae);
    $dir    = decri_d_form($dir);
    mkdir($this->$dir, 0777, true);
    $this->fileType     = mime_content_type($file['tmp_name']);
    $this->fileName     = basename($file['name']);
    $this->fileTempPath = $file['tmp_name'];
    $this->filedir_i    = $dir;
    $this->fileid       = $id_ae;
    $this->data_01      = $data_01;
    $this->data_02      = $data_02;
    $this->data_06      = $file['size'];
    return true;
    endif;
  }

  public function edit_process_i()
  {
    if(!empty($this->errors)): return false;
    elseif(empty($this->fileName) || empty($this->fileTempPath)): $this->errors[] = "La ubicación del archivo no esta disponible."; return false;
    elseif(!is_writable($this->filedir_i)): $this->errors[] = $this->filedir_i." Debe tener permisos de escritura!!!."; return false; //Prueba Guardado Documento
    else: return true; endif;
  }

  /*--------------------------------------------------------------*/
  /* Function for Process user image (Imagenes)
  /*--------------------------------------------------------------*/
  public function process_docs_update_Π_i()
  {
    if(!empty($this->errors)){return false;}
    if(empty($this->fileName) || empty($this->fileTempPath)){$this->errors[] = "La ubicación del archivo no se encuenta disponible."; return false;}
    if(!is_writable($this->filedir_i)){$this->errors[] = $this->filedir_i." Debe tener permisos de escritura!!!."; return false;} //Prueba Guardado Documento
    $ext = explode(".",$this->fileName);
    $new_name = randString(8).'0'.'.' . end($ext);
    $this->fileName = $new_name;
    if(file_exists($this->filedir_i."/".$this->fileName)){$this->errors[] = "El archivo {$this->fileName} Realmente existe."; return false;}//Prueba Guardado Documento
    if($this->docs_destroy_Π_i($this->fileid))
    {
      if(move_uploaded_file($this->fileTempPath,$this->filedir_i.'/'.$this->fileName)) //Prueba Guardado Documento
      {if($this->update_docs_Π_i()){unset($this->fileTempPath); return true;}} 
      else {$this->errors[] = "Error en la carga del archivo, posiblemente debido a permisos incorrectos en la carpeta de carga."; return false;}
    }
  }

  /*--------------------------------------------------------------*/
  /* Function for Update user image
  /*--------------------------------------------------------------*/
  private function update_docs_Π_i()
  {
    $data_fn   = encri_d_form($this->fileName);
    $data_fda  = encri_d_form($this->filedir_i);
    $data_ft   = encri_d_form($this->fileType);
    $date      = make_date();
     global $db;
      $sql = "UPDATE pi_docs_rc SET";
      $sql .="
                file_name_i   = '{$data_fn}',
                file_type_i   = '{$data_ft}',
                file_dir_i    = '{$data_fda}',
                file_size_i   = '{$db->escape($this->data_06)}',
                us_mod        = '{$db->escape($this->data_01)}',
                us_dept       = '{$db->escape($this->data_02)}',
                edit_mov      = '{$date}',
                data_solu     = '6', 
                active        = '1'";
      $sql .="  WHERE id      = '{$db->escape($this->fileid)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_destroy_Π_i($id_ae)
  {
    $doc = find_by_id('pi_docs_rc',$id_ae);
    if(decri_d_form($doc['file_name_i']) === 'no_image.jpg'){return true;} 
    else {unlink(decri_d_form($doc['file_dir_i']).'/'.decri_d_form($doc['file_name_i'])); return true;}
  }

















  public function edit_docs_Π_f($id_ae,$file,$dir,$data_01,$data_02,$data_03)// Actualizando
  {
    $id_ae  = decri_d_form($id_ae);
    $dir    = decri_d_form($dir);
    if ($data_03 === '0'){
      $date = make_date();
      $datePathY  = date("Y", strtotime($date));
      $datePathM  = date("m", strtotime($date));
      $dir  = $dir."/".$datePathY.'/'.$datePathM;
      mkdir($dir, 0777, true);
    }
    else{$dir  = $dir;}
    if(!empty($this->errors)): $this->errors[] = 'Error inesperado :('; return false;
    elseif(!$file || empty($file) || !is_array($file)): $this->errors[] = 'Debe seleccionar el archivo para subir.'; return false;
    elseif($file['error'] != 0): $this->errors[] = 'Debe seleccionar el archivo para subir.'; return false;
    elseif(!$this->file_ext($file['name'])): $this->errors[] = 'El archivo debe ser un PDF.'; return false;
    elseif($file['size'] > 1200000000): $this->errors[] = 'El archivo PDF debe pesar menos de 150MB.'; return false;  //Limite de 150MB o 1200000000 Bits, el limite del servidor es de 200MB
    else:
    mkdir($this->$dir, 0777, true);
    $this->fileType     = mime_content_type($file['tmp_name']);
    $this->fileName     = basename($file['name']);
    $this->fileTempPath = $file['tmp_name'];
    $this->filedir_f    = $dir;
    $this->fileid       = $id_ae;
    $this->data_01      = $data_01;
    $this->data_02      = $data_02;
    $this->data_06      = $file['size'];
    return true;
    endif;
  }

  public function edit_process_f()
  {
    if(!empty($this->errors)): return false;
    elseif(empty($this->fileName) || empty($this->fileTempPath)): $this->errors[] = "La ubicación del archivo no esta disponible."; return false;
    elseif(!is_writable($this->filedir_f)): $this->errors[] = $this->filedir_f." Debe tener permisos de escritura!!!."; return false; //Prueba Guardado Documento
    else: return true; endif;
  }

  /*--------------------------------------------------------------*/
  /* Function for Process user image (Imagenes)
  /*--------------------------------------------------------------*/
  public function process_docs_update_Π_f()
  {
    if(!empty($this->errors)){return false;}
    if(empty($this->fileName) || empty($this->fileTempPath)){$this->errors[] = "La ubicación del archivo no se encuenta disponible."; return false;}
    if(!is_writable($this->filedir_f)){$this->errors[] = $this->filedir_f." Debe tener permisos de escritura!!!."; return false;} //Prueba Guardado Documento
    $ext = explode(".",$this->fileName);
    $new_name = randString(8).'0'.'.' . end($ext);
    $this->fileName = $new_name;
    if(file_exists($this->filedir_f."/".$this->fileName)){$this->errors[] = "El archivo {$this->fileName} Realmente existe."; return false;}//Prueba Guardado Documento
    if($this->docs_destroy_Π_f($this->fileid))
    {
      if(move_uploaded_file($this->fileTempPath,$this->filedir_f.'/'.$this->fileName)) //Prueba Guardado Documento
      {if($this->update_docs_Π_f()){unset($this->fileTempPath); return true;}} 
      else {$this->errors[] = "Error en la carga del archivo, posiblemente debido a permisos incorrectos en la carpeta de carga."; return false;}
    }
  }

  /*--------------------------------------------------------------*/
  /* Function for Update user image
  /*--------------------------------------------------------------*/
  private function update_docs_Π_f()
  {
    $data_fn   = encri_d_form($this->fileName);
    $data_fda  = encri_d_form($this->filedir_f);
    $data_ft   = encri_d_form($this->fileType);
    $date      = make_date();
     global $db;
      $sql = "UPDATE pi_docs_rc SET";
      $sql .="
                file_name_f   = '{$data_fn}',
                file_type_f   = '{$data_ft}',
                file_dir_f    = '{$data_fda}',
                file_size_f   = '{$db->escape($this->data_06)}',
                atta_us       = '{$db->escape($this->data_01)}',
                atta_dept     = '{$db->escape($this->data_02)}',
                atta_fetch    = '{$date}',
                data_solu     = '2',
                file_attach   = '1',
                active        = '1'";
      $sql .="  WHERE id = '{$db->escape($this->fileid)}' AND data_solu IN ('2','6') AND  active = '1'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_destroy_Π_f($id_ae)
  {
    $doc = find_by_id('pi_docs_rc',$id_ae);
    if(decri_d_form($doc['file_name_f']) === 'no_image.jpg'){return true;} 
    else {unlink(decri_d_form($doc['file_dir_f']).'/'.decri_d_form($doc['file_name_f'])); return true;}
  }
















  

}
?>
