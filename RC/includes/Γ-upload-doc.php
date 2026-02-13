<?php
require_once('includes/load.php');

class  DocsΓ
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
  (
   'pdf',
  );

  public function file_ext($filename)
  {
     $ext = strtolower(substr( $filename, strrpos( $filename, '.' ) + 1 ) );
     if(in_array($ext, $this->upload_extensions)){
       return true;
     }
  }

// Subida documento A (Incertar y Modificar documeto Inicial)
  public function upload_docs_Γ_i($file,$data_01,$data_02,$data_03,$data_07,$data_08,$data_09,$data_10)
  {
    if(!empty($this->errors)):
      $this->errors[] = 'Error inesperado :(';
    return false;

    elseif(!$file || empty($file) || !is_array($file)):
      $this->errors[] = 'Debe seleccionar el archivo para subir.';
      return false;
    elseif($file['error'] != 0):
      $this->errors[] = 'Debe seleccionar el archivo para subir.';
      return false;
    //Solo Extencion PDF.
    elseif(!$this->file_ext($file['name'])):
      $this->errors[] = 'El archivo debe ser un PDF.';
      return false;
      //Limite de 150MB o 1200000000 Bits, el limite del servidor es de 200MB
    elseif($file['size'] > 1200000000):
      $this->errors[] = 'El archivo PDF debe pesar menos de 150MB.';
    return false;  
    else:
      $date = make_date();
      $datePathY  = date("Y", strtotime($date));
      $datePathM  = date("m", strtotime($date));
      $PathF  = $data_03."/".$datePathY.'/'.$datePathM;
      if (!file_exists($PathF)) {
      mkdir($PathF, 0777, true);
      }
      $this->fileType     = mime_content_type($file['tmp_name']);
      $this->fileName     = basename($file['name']);
      $this->fileTempPath = $file['tmp_name'];
      //$this->filedatesave = $PathF;
      $this->data_abb     = $data_id_int;
      $this->data_month   = $data_month;   //Month
      $this->data_year    = $data_year;    //Year
      $this->data_01      = $data_01;  //name_mod
      $this->data_02      = $data_02;  //file_des
      $this->data_03      = $PathF;  //Dir_i
      $this->data_06      = $file['size'];
      $this->data_07      = $data_07;
      $this->data_08      = $data_08;
      $this->data_09      = $data_09;
      $this->data_10      = $data_10;
     return true;
    endif;
  }

  public function process_a()
  {
      if(!empty($this->errors)):
        return false;
      elseif(empty($this->fileName) || empty($this->fileTempPath)):
        $this->errors[] = "La ubicación del archivo no esta disponible.";
        return false;
      elseif(!is_writable($this->data_03)): //Prueba Guardado Documento
        $this->errors[] = $this->data_03." Debe tener permisos de escritura!!!.";
        return false;
      elseif(file_exists($this->data_03."/".$this->fileName)): //Prueba Guardado Documento
        $this->errors[] = "El archivo {$this->fileName} realmente existe.";
        return false;
      else:
      return true;
      endif;
  }

  /*--------------------------------------------------------------*/
  /* Funcion para Subir Documento (Documento)
  /*--------------------------------------------------------------*/
  public function process_docs_Γ_i()
  {
    if(!empty($this->errors)){
        return false;
      }
    if(empty($this->fileName) || empty($this->fileTempPath)){
        $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
        return false;
      }

    if(!is_writable($this->data_03)){ //Prueba Guardado Documento
        $this->errors[] = $this->data_03." Debe tener permisos de escritura!!!.";
        return false;
      }
      $ext = explode(".",$this->fileName);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName = $new_name;

    if(file_exists($this->data_03."/".$this->fileName)){ //Prueba Guardado Documento
      $this->errors[] = "El archivo {$this->fileName} Realmente existe.";
      return false;
    }

    if(move_uploaded_file($this->fileTempPath,$this->data_03.'/'.$this->fileName)) //Prueba Guardado Documento
    {

      if($this->insert_docs_a()){
        unset($this->fileTempPath);
        return true;
      }

    } else {

      $this->errors[] = "Error en la carga del archivo, posiblemente debido a permisos incorrectos en la carpeta de carga.";
      return false;
    }

  }

/*--------------------------------------------------------------*/
  /* Funcion Insertar Docuemnto en Base
  /*--------------------------------------------------------------*/
  private function insert_docs_a()
  {
    //$data_01  = encri_d_form($this->data_01); //Nombre Sol

    $data_01  = encri_d_form($this->data_01); //Nombre Sol
    $data_02  = encri_d_form($this->data_02); //Apellido Pat Sol
    $data_03  = encri_d_form($this->data_03); //Direccion
    $data_06  = encri_d_form($this->data_06); //Direccion
    $data_fn  = encri_d_form($this->fileName); //Name
    $data_ft  = encri_d_form($this->fileType); //Type
    $data_fs  = $this->data_06; //Size
    $data_co  = encri_d_form(date("dmYgis"));
    $date     = make_date();
    global $db;
    $sql  = "INSERT INTO gene_docs_rc (record,file_title,file_detail,file_name_i,file_type_i,file_dir_i,file_size_i,us_add,us_dept,first_mov,active)";
    $sql .=" VALUES ";
    $sql .="(";
    $sql .="'{$db->escape($this->data_10)}','$data_01','$data_02','$data_fn','$data_ft','$data_03','$data_fs','{$db->escape($this->data_08)}','{$db->escape($this->data_09)}','$date','1'";
    $sql .=")";
    return ($db->query($sql) ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Funcion para Borrar Documento
  /*--------------------------------------------------------------*/
  public function media_destroydocs_a($id,$file_name_a)
  {
    $this->fileName = $file_name_a;
    if(empty($this->fileName)){
      $this->errors[] = "Falta el archivo de foto.";
      return false;
    }
    if(!$id){
    $this->errors[] = "ID de foto ausente.";
    return false;
    }
    if(delete_by_id('gene_docs_rc',$id)){
      unlink($this->docPath.'/'.$this->fileName);
      return true;
    } else {
    $this->error[] = "Se ha producido un error en la eliminación de fotografías.";
    return false;
    }

  }

  public function edit_docs_Γ_i($id_ae,$file,$dir,$data_01,$data_02)// Actualizando
  {
    if(!empty($this->errors)):
      $this->errors[] = 'Error inesperado :(';
    return false;

    elseif(!$file || empty($file) || !is_array($file)):
      $this->errors[] = 'Debe seleccionar el archivo para subir.';
      return false;
    elseif($file['error'] != 0):
      $this->errors[] = 'Debe seleccionar el archivo para subir.';
    return false;
    //Solo Extencion PDF.
    elseif(!$this->file_ext($file['name'])):
      $this->errors[] = 'El archivo debe ser un PDF.';
    return false;
    //Limite de 150MB o 1200000000 Bits, el limite del servidor es de 200MB
    elseif($file['size'] > 1200000000):
      $this->errors[] = 'El archivo PDF debe pesar menos de 150MB.';
    return false;

    else:
      $id_ae  = decri_d_form($id_ae);
      $dir    = decri_d_form($dir);
      mkdir($this->$dir, 0777, true);
      $this->fileType     = mime_content_type($file['tmp_name']);
      $this->fileName     = basename($file['name']);
      $this->fileTempPath = $file['tmp_name'];
      $this->filedir_a    = $dir;
      $this->fileid       = $id_ae;
      $this->data_01      = $data_01;
      $this->data_02      = $data_02;
      $this->data_06      = $file['size'];
      return true;
    endif;
  
  }


  public function edit_process_a()
  {
      if(!empty($this->errors)):
        return false;
      elseif(empty($this->fileName) || empty($this->fileTempPath)):
        $this->errors[] = "La ubicación del archivo no esta disponible.";
        return false;
      elseif(!is_writable($this->filedir_a)): //Prueba Guardado Documento
        $this->errors[] = $this->filedir_a." Debe tener permisos de escritura!!!.";
        return false;
      
      else:
      return true;
      endif;
  }

  /*--------------------------------------------------------------*/
  /* Function for Process user image (Imagenes)
  /*--------------------------------------------------------------*/
  public function process_docs_update_Γ_i()
  {
    if(!empty($this->errors)){
        return false;
      }
    if(empty($this->fileName) || empty($this->fileTempPath)){
        $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
        return false;
      }

    if(!is_writable($this->filedir_a)){ //Prueba Guardado Documento
        $this->errors[] = $this->filedir_a." Debe tener permisos de escritura!!!.";
        return false;
      }
      $ext = explode(".",$this->fileName);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName = $new_name;

    if(file_exists($this->filedir_a."/".$this->fileName)){ //Prueba Guardado Documento
      $this->errors[] = "El archivo {$this->fileName} Realmente existe.";
      return false;
    }
    if($this->docs_destroy_Γ_i($this->fileid))
    {
      if(move_uploaded_file($this->fileTempPath,$this->filedir_a.'/'.$this->fileName)) //Prueba Guardado Documento
      {

        if($this->update_docs_Γ_i()){
          unset($this->fileTempPath);
          return true;
        }

      } else {
        $this->errors[] = "Error en la carga del archivo, posiblemente debido a permisos incorrectos en la carpeta de carga.";
        return false;
      }
    }
  }


  /*--------------------------------------------------------------*/
  /* Function for Update user image
  /*--------------------------------------------------------------*/
  private function update_docs_Γ_i()
  {
    $data_fn   = encri_d_form($this->fileName);
    $data_fda  = encri_d_form($this->filedir_a);
    $data_ft   = encri_d_form($this->fileType);
    $date      = make_date();
     global $db;
      $sql = "UPDATE gene_docs_rc SET";
      $sql .="
                file_name_i   = '{$data_fn}',
                file_type_i   = '{$data_ft}',
                file_dir_i    = '{$data_fda}',
                file_size_i   = '{$db->escape($this->data_06)}',
                us_mod        = '{$db->escape($this->data_01)}',
                us_dept       = '{$db->escape($this->data_02)}',
                edit_mov      = '{$date}', 
                active        = '1'";
      $sql .="  WHERE id      = '{$db->escape($this->fileid)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_destroy_Γ_i($id_ae)
  {
      $doc = find_by_id('gene_docs_rc',$id_ae);
      if(decri_d_form($doc['file_name_i']) === 'no_image.jpg')
      {
        return true;
      } else {
        unlink(decri_d_form($doc['file_dir_i']).'/'.decri_d_form($doc['file_name_i']));
        return true;
      }

  }
















  

}
?>
