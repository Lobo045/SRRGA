<?php
require_once('includes/load.php');

class  Model_Ξ
{
  public $fileName;
  public $fileType;
  public $fileSize;
  public $fileTempPath;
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
  ('jpg','jpeg','png',);
  public function file_ext($filename)
  {
    $ext = strtolower(substr( $filename, strrpos( $filename, '.' ) + 1 ) );
    if(in_array($ext, $this->upload_extensions)){return true;}
  }

  public function upload_model_Ξ($file,$data_01,$data_02,$data_03,$data_04,$record,$usdata,$area,$date)
  {
    if(!empty($this->errors)): $this->errors[] = 'Error inesperado :('; return false;
    elseif(!$file || empty($file) || !is_array($file)): $this->errors[] = 'Debe seleccionar el archivo para subir.'; return false;
    elseif($file['error'] != 0): $this->errors[] = 'Debe seleccionar el archivo para subir.'; return false;
    elseif(!$this->file_ext($file['name'])): $this->errors[] = 'El archivo debe ser imagen.'; return false;
    elseif($file['size'] > 1200000000): $this->errors[] = 'El archivo imagen debe pesar menos de 150MB.'; return false;   //Limite de 150MB o 1200000000 Bits, el limite del servidor es de 200MB
    else:
      $datePathY  = date("Y", strtotime($date));
      $datePathM  = date("m", strtotime($date));
      $Path_04    = $data_04."/".$datePathY.'/'.$datePathM;
      if (!file_exists($Path_04)) {mkdir($Path_04, 0777, true);}
      $this->fileType     = mime_content_type($file['tmp_name']);
      $this->fileName     = basename($file['name']);
      $this->fileTempPath = $file['tmp_name'];
      $this->fileSize     = $file['size'];
      $this->data_01      = $data_01; //Nombre
      $this->data_02      = $data_02; //Marca
      $this->data_03      = $data_03; //Detalle
      $this->data_04      = $Path_04; //dir
      $this->record       = $record;
      $this->usdata       = $usdata;
      $this->area         = $area;
      $this->date         = $date;
     return true;
    endif;
  }

  public function process_X()
  {
    if(!empty($this->errors)): return false;
    elseif(empty($this->fileName) || empty($this->fileTempPath)): $this->errors[] = "La ubicación del archivo no esta disponible."; return false;
    elseif(!is_writable($this->data_04)): $this->errors[] = $this->data_04." Debe tener permisos de escritura!!!."; return false; //Prueba Guardado Documento
    elseif(file_exists($this->data_04."/".$this->fileName)): $this->errors[] = "El archivo {$this->fileName} realmente existe."; return false; //Prueba Guardado Documento
    else: return true; endif;
  }

  public function process_model_Ξ()
  {
    if(!empty($this->errors)){return false;}
    if(empty($this->fileName) || empty($this->fileTempPath)){$this->errors[] = "La ubicación del archivo no se encuenta disponible."; return false;}
    if(!is_writable($this->data_04)){$this->errors[] = $this->data_04." Debe tener permisos de escritura!!!."; return false;}
    $ext = explode(".",$this->fileName); $new_name = randString(8).'0'.'.' . end($ext); $this->fileName = $new_name;
    if(file_exists($this->data_04."/".$this->fileName)){$this->errors[] = "El archivo {$this->fileName} Realmente existe."; return false;}
    if(move_uploaded_file($this->fileTempPath,$this->data_04.'/'.$this->fileName)){if($this->insert_model_Ξ()){unset($this->fileTempPath); return true;}}
    else{$this->errors[] = "Error en la carga del archivo, posiblemente debido a permisos incorrectos en la carpeta de carga."; return false;}
  }

  private function insert_model_Ξ()
  {
    $data_fn  = encri_d_form($this->fileName); //Name
    $data_ft  = encri_d_form($this->fileType); //Type
    $data_fs  = encri_d_form($this->fileSize); //Size
    $data_fd  = encri_d_form($this->data_04); //Type
    global $db;
    $sql  = "INSERT INTO xi_model (detail,detail_mark,detail_description,dept,record,us_add,active,first_mov,last_mov,file_name,file_type,file_dir,file_size)";
    $sql .=" VALUES ";
    $sql .="(";
    $sql .="'{$db->escape($this->data_01)}','{$db->escape($this->data_02)}','{$db->escape($this->data_03)}','{$db->escape($this->area)}','{$db->escape($this->record)}','{$db->escape($this->usdata)}','1','{$db->escape($this->date)}','{$db->escape($this->date)}','{$data_fn}','{$data_ft}','{$data_fd}','{$data_fs}'";
    $sql .=")";
    return ($db->query($sql) ? true : false);
  }















  public function edit_docs_Ξ($id_ae,$file,$dir,$data_01)// Actualizando
  {
    if(!empty($this->errors)): $this->errors[] = 'Error inesperado :('; return false;
    elseif(!$file || empty($file) || !is_array($file)): $this->errors[] = 'Debe seleccionar el archivo para subir.'; return false;
    elseif($file['error'] != 0): $this->errors[] = 'Debe seleccionar el archivo para subir.'; return false;
    elseif(!$this->file_ext($file['name'])): $this->errors[] = 'El archivo debe ser un PDF.'; return false;
    elseif($file['size'] > 1200000000): $this->errors[] = 'El archivo PDF debe pesar menos de 150MB.'; return false;  //Limite de 150MB o 1200000000 Bits, el limite del servidor es de 200MB
    else:
    $id_ae  = $id_ae;
    $dir    = decri_d_form($dir);
    mkdir($this->$dir, 0777, true);
    $this->fileType     = mime_content_type($file['tmp_name']);
    $this->fileName     = basename($file['name']);
    $this->fileTempPath = $file['tmp_name'];
    $this->filedir    = $dir;
    $this->fileid       = $id_ae;
    $this->data_01      = $data_01;
    $this->data_06      = $file['size'];
    return true;
    endif;
  }

  public function edit_process()
  {
    if(!empty($this->errors)): return false;
    elseif(empty($this->fileName) || empty($this->fileTempPath)): $this->errors[] = "La ubicación del archivo no esta disponible."; return false;
    elseif(!is_writable($this->filedir)): $this->errors[] = $this->filedir." Debe tener permisos de escritura!!!."; return false; //Prueba Guardado Documento
    else: return true; endif;
  }

  /*--------------------------------------------------------------*/
  /* Function for Process user image (Imagenes)
  /*--------------------------------------------------------------*/
  public function process_docs_update_Ξ()
  {
    if(!empty($this->errors)){return false;}
    if(empty($this->fileName) || empty($this->fileTempPath)){$this->errors[] = "La ubicación del archivo no se encuenta disponible."; return false;}
    if(!is_writable($this->filedir)){$this->errors[] = $this->filedir." Debe tener permisos de escritura!!!."; return false;} //Prueba Guardado Documento
    $ext = explode(".",$this->fileName);
    $new_name = randString(8).'0'.'.' . end($ext);
    $this->fileName = $new_name;
    if(file_exists($this->filedir."/".$this->fileName)){$this->errors[] = "El archivo {$this->fileName} Realmente existe."; return false;}//Prueba Guardado Documento
    if($this->docs_destroy_Ξ($this->fileid))
    {
      if(move_uploaded_file($this->fileTempPath,$this->filedir.'/'.$this->fileName)) //Prueba Guardado Documento
      {if($this->update_docs_Ξ()){unset($this->fileTempPath); return true;}} 
      else {$this->errors[] = "Error en la carga del archivo, posiblemente debido a permisos incorrectos en la carpeta de carga."; return false;}
    }
  }

  /*--------------------------------------------------------------*/
  /* Function for Update user image
  /*--------------------------------------------------------------*/
  private function update_docs_Ξ()
  {
    $data_fn   = encri_d_form($this->fileName);
    $data_fda  = encri_d_form($this->filedir);
    $data_ft   = encri_d_form($this->fileType);
    $data_fs   = encri_d_form($this->data_06);
    $date      = make_date();
     global $db;
      $sql = "UPDATE xi_model SET";
      $sql .="
                file_name   = '{$data_fn}',
                file_type   = '{$data_ft}',
                file_dir    = '{$data_fda}',
                file_size   = '{$data_fs}',
                us_mod      = '{$db->escape($this->data_01)}',
                last_mov    = '{$date}',
                active        = '1'";
      $sql .="  WHERE id      = '{$db->escape($this->fileid)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_destroy_Ξ($id_ae)
  {
    $doc = find_by_id('xi_model',$id_ae);
    if(decri_d_form($doc['file_name']) === 'no_image.jpg'){return true;} 
    else {unlink(decri_d_form($doc['file_dir']).'/'.decri_d_form($doc['file_name'])); return true;}
  }












}

?>
