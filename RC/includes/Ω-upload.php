<?php
require_once('includes/load.php');

class  Arch
{
  public $imageInfo;
  public $fileNamemod;
  public $filedatefirst;
  public $fileSize;
  public $fileuserm;


  public $fileType_1;
  public $fileName_1;
  public $fileTempPath_1;


  public $fileType_2;
  public $fileName_2;
  public $fileTempPath_2;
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
  ('7z');

  public $upload_extensions_ima = array
  ('png','jpg','gif','tif','bmp');

  public $upload_extensions_arc = array
  ('7z');

  public function file_ext($filename)
  {$ext = strtolower(substr( $filename, strrpos( $filename, '.' ) + 1 ) );
    if(in_array($ext, $this->upload_extensions)){return true;}
  }

  public function file_ext_ima($filename)
  {$ext = strtolower(substr( $filename, strrpos( $filename, '.' ) + 1 ) );
    if(in_array($ext, $this->upload_extensions_ima)){return true;}
  }

  public function file_ext_arc($filename)
  {$ext = strtolower(substr( $filename, strrpos( $filename, '.' ) + 1 ) );
    if(in_array($ext, $this->upload_extensions_arc)){return true;}
  }

// Subida documento A (Incertar y Modificar documeto Inicial)
  public function upload_docs_Ω($file_1,$file_2,$data_id_int,$data_month,$data_year,$data_1,$data_2,$data_3,$data_4,$data_5,$data_6,$data_7,$data_8,$data_9,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22,$data_23,$data_24,$data_25,$data_26,$data_27,$data_28,$data_29,$data_30,$data_31,$data_32,$data_33,$data_34,$data_35)
  {
    if(!empty($this->errors)):
      $this->errors[] = 'Error inesperado :(';
    return false;

    elseif(!$file_1 || empty($file_1) || !is_array($file_1) || !$file_2 || empty($file_2) || !is_array($file_2)):
      $this->errors[] = 'Debe seleccionar el archivo para subir.';
      return false;
    elseif($file_1['error'] != 0 || $file_2['error'] != 0):
      $this->errors[] = 'Debe seleccionar el archivo para subir.';
      return false;
    //Solo Extencion PDF.
    elseif(!$this->file_ext($file_1['name']) || !$this->file_ext($file_2['name'])):
      $this->errors[] = 'El archivo es incompatible.';
      return false;
      //Limite de 150MB o 1200000000 Bits, el limite del servidor es de 200MB
    elseif($file_1['size'] > 1200000000 || $file_2['size'] > 1200000000):
      $this->errors[] = 'El archivo PDF debe pesar menos de 150MB.';
    return false;  
    else:
      $datePathY  = date("Y", strtotime($data_12)); //Prueba para agregar carpeta con año de registro
      $datePathM  = date("m", strtotime($data_12));
      $datePathD  = date("d", strtotime($data_12));
      $PathC  = $datePathY.'/'.$datePathM.'/'.$datePathD;
      if (!file_exists($data_35."/".$PathC)) {
      mkdir($data_35."/".$PathC, 0777, true);
      }
      if (!file_exists($data_34."/".$PathC)) {
        mkdir($data_34."/".$PathC, 0777, true);
        }
      //$this->imageInfo      = getimagesize($file['tmp_name']);
      //$this->fileType       = $this->imageInfo['mime'];
      $this->fileType_1       = mime_content_type($file_1['tmp_name']);
      $this->fileName_1       = basename($file_1['name']);
      $this->fileTempPath_1   = $file_1['tmp_name'];
      $this->filedatesave_1   = $PathC;
      $this->fileType_2       = mime_content_type($file_2['tmp_name']);
      $this->fileName_2       = basename($file_2['name']);
      $this->fileTempPath_2   = $file_2['tmp_name'];
      $this->filedatesave_2   = $PathC;
      //$this->fileuserm      = $usermod;
      $this->data_abb         =   $data_id_int;
      $this->data_month       =   $data_month;  //Month
      $this->data_year        =   $data_year;   //Year
      $this->data_1           =   $data_1;      //name_mod
      $this->data_2           =   $data_2;      //file_des
      $this->data_3           =   $data_3;      //no_ofi
      $this->data_4           =   $data_4;      //concept
      $this->data_5           =   $data_5;      //data_per
      $this->data_6           =   $data_6;      //data_name
      $this->data_7           =   $data_7;      //data_appat
      $this->data_8           =   $data_8;      //data_apmat
      $this->data_9           =   $data_9;      //active
      $this->data_10          =   $data_10;     //file_type_doc
      $this->data_11          =   $data_11;     //us_add
      $this->data_12          =   $data_12;     //first_mov
      $this->data_13          =   $data_13;     //doc_sol
      $this->data_14          =   $data_14;     //file_dir_i
      $this->data_15          =   $data_15;     //file_name_i
      $this->data_16          =   $data_16;     //file_type_i
      $this->data_17          =   $data_17;     //data_position
      $this->data_18          =   $data_18;     //data_type
      $this->data_19          =   $data_19;     //Area
      $this->data_20          =   $data_20;     //Si se coloca fecha
      $this->data_21          =   $data_21;     //El o La
      $this->data_22          =   $data_22;     //Numero de Oficio dependencia
      $this->data_23          =   $data_23;     //Mes en Oficio
      $this->data_24          =   $data_24;     //Año en Oficio
      $this->data_25          =   $data_25;     // El o LA Sub
      $this->data_26          =   $data_26;     // Titulo Sub
      $this->data_27          =   $data_27;     // Nombre Sub
      $this->data_28          =   $data_28;     // Apellido Pat Sub
      $this->data_29          =   $data_29;     // Apellido Mat Sub
      $this->data_30          =   $data_30;     // Cantidad Subsidios
      $this->data_31          =   $data_31;     // Dependencias
      $this->data_32          =   $data_32;     // Check 1
      $this->data_33          =   $data_33;     // Turn
      $this->data_34          =   $data_34;     // Dir A Imagen
      $this->data_35          =   $data_35;     // Dir B Documento
     return true;
    endif;
  }

  /*--------------------------------------------------------------*/
  /* Funcion para Subir Documento (Documento)
  /*--------------------------------------------------------------*/
  public function process_docs_Ω()
  {
    if(!empty($this->errors)){
        return false;
      }
    if(empty($this->fileName_1) || empty($this->fileTempPath_1 || $this->fileName_2) || empty($this->fileTempPath_2)){
        $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
        return false;
      }

    if(!is_writable($this->data_34."/".$this->filedatesave_1)){ //Prueba Guardado Documento
        $this->errors[] = $this->data_34." Debe tener permisos de escritura!!!.";
        return false;
      }
      $ext = explode(".",$this->fileName_1);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName_1 = $new_name;

    if(!is_writable($this->data_35."/".$this->filedatesave_2)){ //Prueba Guardado Documento
      $this->errors[] = $this->data_35." Debe tener permisos de escritura!!!.";
      return false;
    }
    $ext = explode(".",$this->fileName_2);
    $new_name = randString(8).'0'.'.' . end($ext);
    $this->fileName_2 = $new_name;


    if(file_exists($this->data_34."/".$this->filedatesave_1."/".$this->fileName_1) || file_exists($this->data_35."/".$this->filedatesave_2."/".$this->fileName_2)){ //Prueba Guardado Documento
      $this->errors[] = "El archivo {$this->fileName_1} Realmente existe.";
      return false;
    }

    if(move_uploaded_file($this->fileTempPath_1,$this->data_34.'/'.$this->filedatesave_1.'/'.$this->fileName_1) & move_uploaded_file($this->fileTempPath_2,$this->data_35.'/'.$this->filedatesave_2.'/'.$this->fileName_2)) //Prueba Guardado Documento
    {

      if($this->insert_docs_Ω()){
        unset($this->fileTempPath_1);
        unset($this->fileTempPath_2);
        return true;
      }

    } else {

      $this->errors[] = "Error en la carga del archivo, posiblemente debido a permisos incorrectos en la carpeta de carga.";
      return false;
    }

  }

  /*--------------------------------------------------------------*/
  /* Funcion Insertar Docuemnto e Imagen
  /*--------------------------------------------------------------*/
  private function insert_docs_Ω()
  { 
    $save_1     = encri_d_form($this->data_34."/".$this->filedatesave_1);
    $fileName_1 = encri_d_form($this->fileName_1);
    $fileType_1 = encri_d_form($this->fileType_1);
    $save_2     = encri_d_form($this->data_35."/".$this->filedatesave_2);
    $fileName_2 = encri_d_form($this->fileName_2);
    $fileType_2 = encri_d_form($this->fileType_2);
  
    global $db;
    $sql  = "INSERT INTO o_mod_sto (data_id_int,data_mounth,data_year,name_mod,file_des,no_ofi,concept,data_per,data_name,data_appat,data_apmat,active,file_type_doc,us_add,first_mov,doc_sol,file_dir_i,file_name_i,file_type_i,data_position,data_type,dept_assign,active_f,file_dir_a,file_name_a,file_type_a,file_dir_b,file_name_b,file_type_b,data_submitted,no_ofi_dep,mounth_doc,year_doc,data_submitted_sub,data_per_sub,data_name_sub,data_appat_sub,data_apmat_sub,data_service_n,data_depen,data_check_1,data_turn)";
    $sql .=" VALUES ";
    $sql .="(
      '{$db->escape($this->data_abb)}',
      '{$db->escape($this->data_month)}',
      '{$db->escape($this->data_year)}',
      '{$db->escape($this->data_1)}',
      '{$db->escape($this->data_2)}',
      '{$db->escape($this->data_3)}',
      '{$db->escape($this->data_4)}',
      '{$db->escape($this->data_5)}',
      '{$db->escape($this->data_6)}',
      '{$db->escape($this->data_7)}',
      '{$db->escape($this->data_8)}',
      '{$db->escape($this->data_9)}',
      '{$db->escape($this->data_10)}',
      '{$db->escape($this->data_11)}',
      '{$db->escape($this->data_12)}',
      '{$db->escape($this->data_13)}',
      '{$db->escape($this->data_14)}',
      '{$db->escape($this->data_15)}',
      '{$db->escape($this->data_16)}',
      '{$db->escape($this->data_17)}',
      '{$db->escape($this->data_18)}',
      '{$db->escape($this->data_19)}',
      '{$db->escape($this->data_20)}',
      '{$save_1}',
      '{$fileName_1}',
      '{$fileType_1}',
      '{$save_2}',
      '{$fileName_2}',
      '{$fileType_2}',
      '{$db->escape($this->data_21)}',
      '{$db->escape($this->data_22)}',
      '{$db->escape($this->data_23)}',
      '{$db->escape($this->data_24)}',
      '{$db->escape($this->data_25)}',
      '{$db->escape($this->data_26)}',
      '{$db->escape($this->data_27)}',
      '{$db->escape($this->data_28)}',
      '{$db->escape($this->data_29)}',
      '{$db->escape($this->data_30)}',
      '{$db->escape($this->data_31)}',
      '{$db->escape($this->data_32)}',
      '{$db->escape($this->data_33)}')";
    return ($db->query($sql) ? true : false);
  }




public function edit_docs_Ω_ima($id_ae,$file_1,$dir)// Actualizando
  {
    if(!empty($this->errors)):
      $this->errors[] = 'Error inesperado :(';
    return false;

    elseif(!$file_1 || empty($file_1) || !is_array($file_1)):
      $this->errors[] = 'Debe seleccionar el archivo para subir.';
      return false;
    elseif($file_1['error'] != 0):
      $this->errors[] = 'Debe seleccionar el archivo para subir.';
    return false;
    //Solo Extencion PDF.
    elseif(!$this->file_ext_ima($file_1['name'])):
      $this->errors[] = 'El archivo debe ser una imagen.';
    return false;
    //Limite de 150MB o 1200000000 Bits, el limite del servidor es de 200MB
    elseif($file_1['size'] > 1200000000):
      $this->errors[] = 'El archivo PDF debe pesar menos de 150MB.';
    return false;

    else:
      $id_ae  = $id_ae;
      $dir    = $dir;
      mkdir($this->$dir, 0777, true);
      $this->fileType_1       = mime_content_type($file_1['tmp_name']);
      $this->fileName_1       = basename($file_1['name']);
      $this->fileTempPath_1   = $file_1['tmp_name'];
      $this->filedir_1        = $dir;
      $this->fileid           = $id_ae;
      return true;
    endif;
  
  }

  public function edit_process_a()
  {
      if(!empty($this->errors)):
        return false;
      elseif(empty($this->fileName_1) || empty($this->fileTempPath_1)):
        $this->errors[] = "La ubicación del archivo no esta disponible.";
        return false;
      elseif(!is_writable($this->filedir_1)): //Prueba Guardado Documento
        $this->errors[] = $this->filedir_1." Debe tener permisos de escritura!!!.";
        return false;
      
      else:
      return true;
      endif;
  }

  /*--------------------------------------------------------------*/
  /* Function for Process user image (Imagenes)
  /*--------------------------------------------------------------*/
  public function process_docs_update_Ω_ima()
  {
    if(!empty($this->errors)){
        return false;
      }
    if(empty($this->fileName_1) || empty($this->fileTempPath_1)){
        $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
        return false;
      }

    if(!is_writable($this->filedir_1)){ //Prueba Guardado Documento
        $this->errors[] = $this->filedir_1." Debe tener permisos de escritura!!!.";
        return false;
      }
      $ext = explode(".",$this->fileName_1);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName_1 = $new_name;

    if(file_exists($this->filedir_1."/".$this->fileName_1)){ //Prueba Guardado Documento
      $this->errors[] = "El archivo {$this->fileName_1} Realmente existe.";
      return false;
    }
    if($this->docs_destroy_Ω_ima($this->fileid))
    {
      if(move_uploaded_file($this->fileTempPath_1,$this->filedir_1.'/'.$this->fileName_1)) //Prueba Guardado Documento
      {

        if($this->update_docs_Ω_ima()){
          unset($this->fileTempPath_1);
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
  private function update_docs_Ω_ima()
  {
    $save_1     = encri_d_form($this->filedir_1);
    $fileName_1 = encri_d_form($this->fileName_1);
    $fileType_1 = encri_d_form($this->fileType_1);
    global $db;
    $sql = "UPDATE o_mod_sto SET";
    $sql .="
              file_name_a     = '{$fileName_1}',
              file_type_a     = '{$fileType_1}',
              file_dir_a      = '{$save_1}',
              doc_sol         = '6',
              active          = '1'";
      $sql .="WHERE id        = '{$db->escape($this->fileid)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_destroy_Ω_ima($id_ae)
  {
      $doc = find_by_id('o_mod_sto',$id_ae);
      if($doc['file_name_a'] === 'no_image.jpg')
      {
        return true;
      } else {
        //unlink($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$image['file_name_a']); //OLD
        unlink($doc['file_dir_a'].'/'.$doc['file_name_a']);
        return true;
      }
}

public function edit_docs_Ω_arc($id_ae,$file_2,$dir_2)// Actualizando
  {
    if(!empty($this->errors)):
      $this->errors[] = 'Error inesperado :(';
    return false;

    elseif(!$file_2 || empty($file_2) || !is_array($file_2)):
      $this->errors[] = 'Debe seleccionar el archivo para subir.';
      return false;
    elseif($file_2['error'] != 0):
      $this->errors[] = 'Debe seleccionar el archivo para subir.';
    return false;
    //Solo Extencion PDF.
    elseif(!$this->file_ext_arc($file_2['name'])):
      $this->errors[] = 'El archivo debe ser 7z.';
    return false;
    //Limite de 150MB o 1200000000 Bits, el limite del servidor es de 200MB
    elseif($file_2['size'] > 1200000000):
      $this->errors[] = 'El archivo PDF debe pesar menos de 150MB.';
    return false;

    else:
      $id_ae  = $id_ae;
      $dir_2    = $dir_2;
      mkdir($this->$dir, 0777, true);
      $this->fileType_2       = mime_content_type($file_2['tmp_name']);
      $this->fileName_2       = basename($file_2['name']);
      $this->fileTempPath_2   = $file_1['tmp_name'];
      $this->filedir_2        = $dir_2;
      $this->fileid           = $id_ae;
      return true;
    endif;
  
  }

  public function edit_process_arc()
  {
      if(!empty($this->errors)):
        return false;
      elseif(empty($this->fileName_2) || empty($this->fileTempPath_2)):
        $this->errors[] = "La ubicación del archivo no esta disponible.";
        return false;
      elseif(!is_writable($this->filedir_2)): //Prueba Guardado Documento
        $this->errors[] = $this->filedir_2." Debe tener permisos de escritura!!!.";
        return false;
      
      else:
      return true;
      endif;
  }

  /*--------------------------------------------------------------*/
  /* Function for Process user image (Imagenes)
  /*--------------------------------------------------------------*/
  public function process_docs_update_Ω_arc()
  {
    if(!empty($this->errors)){
        return false;
      }
    if(empty($this->fileName_2) || empty($this->fileTempPath_2)){
        $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
        return false;
      }

    if(!is_writable($this->filedir_2)){ //Prueba Guardado Documento
        $this->errors[] = $this->filedir_2." Debe tener permisos de escritura!!!.";
        return false;
      }
      $ext = explode(".",$this->fileName_2);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName_2 = $new_name;

    if(file_exists($this->filedir_2."/".$this->fileName_2)){ //Prueba Guardado Documento
      $this->errors[] = "El archivo {$this->fileName_2} Realmente existe.";
      return false;
    }
    if($this->docs_destroy_Ω_arc($this->fileid))
    {
      if(move_uploaded_file($this->fileTempPath_2,$this->filedir_2.'/'.$this->fileName_2)) //Prueba Guardado Documento
      {

        if($this->update_docs_Ω_arc()){
          unset($this->fileTempPath_2);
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
  private function update_docs_Ω_arc()
  {
    $save_2     = encri_d_form($this->filedir_2);
    $fileName_2 = encri_d_form($this->fileName_2);
    $fileType_2 = encri_d_form($this->fileType_2);
    global $db;
    $sql = "UPDATE o_mod_sto SET";
    $sql .="
              file_name_b     = '{$fileName_2}',
              file_type_b     = '{$fileType_2}',
              file_dir_b      = '{$save_2}',
              doc_sol         = '6',
              active          = '1'";
      $sql .="WHERE id        = '{$db->escape($this->fileid)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_destroy_Ω_arc($id_ae)
  {
      $doc = find_by_id('o_mod_sto',$id_ae);
      if($doc['file_name_b'] === 'no_image.jpg')
      {
        return true;
      } else {
        //unlink($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$image['file_name_b']); //OLD
        unlink($doc['file_dir_b'].'/'.$doc['file_name_b']);
        return true;
      }
}







}
?>
