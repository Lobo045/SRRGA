<?php
require_once('includes/load.php');

class  Docs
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
  public $docPath = SITE_ROOT.DS.'..'.DS.'uploads/docs/Data';
  public $docPathdata = 'uploads/docs/Data';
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
  //public function upload_docs_Δ_a($file,$m_name,$date,$usermod)
  public function upload_docs_Δ_a($file,$data_id_int,$data_month,$data_year,$data_1,$data_2,$data_3,$data_4,$data_5,$data_6,$data_7,$data_8,$data_9,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22,$data_23,$data_24,$data_25,$data_26,$data_27,$data_28,$data_29,$data_30,$data_31,$data_32,$data_33,$data_34,$data_35,$data_36,$idpdf)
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
      $datePathY  = date("Y", strtotime($data_12)); //Prueba para agregar carpeta con año de registro
      $datePathM  = date("m", strtotime($data_12));
      $PathC  = $datePathY.'/'.$datePathM;
      // if (!file_exists($data_34."/".$PathC)) {
      // mkdir($data_34."/".$PathC, 0777, true);
      // }
      //OLD
      //$this->imageInfo      = getimagesize($file['tmp_name']);
      //$this->fileType       = $this->imageInfo['mime'];
      $this->fileType       = mime_content_type($file['tmp_name']);
      $this->fileName       = basename($file['name']);
      $this->fileTempPath   = $file['tmp_name'];
      //$this->fileTypeDoc    = remove_junk($_POST['data-2']);
      //$this->fileTypeDoc    = '1';
      //$this->fileDes        = remove_junk($_POST['data-3']);
      //$this->fileDesmod     = $m_name;
      //$this->filedatefirst  = $date;
      $this->filedatesave   = $PathC;
      //$this->fileuserm      = $usermod;
      $this->data_abb     =   $data_id_int;
      $this->data_month   =   $data_month;   //Month
      $this->data_year    =   $data_year;    //Year
      $this->data_1       =   $data_1;  //name_mod
      $this->data_2       =   $data_2;  //file_des
      $this->data_3       =   $data_3;  //no_ofi
      $this->data_4       =   $data_4;  //concept
      $this->data_5       =   $data_5;  //data_per
      $this->data_6       =   $data_6;  //data_name
      $this->data_7       =   $data_7;  //data_appat
      $this->data_8       =   $data_8;  //data_apmat
      $this->data_9       =   $data_9;  //active
      $this->data_10      =   $data_10; //file_type_doc
      $this->data_11      =   $data_11; //us_add
      $this->data_12      =   $data_12; //first_mov
      $this->data_13      =   $data_13; //doc_sol
      $this->data_14      =   $data_14; //file_dir_i
      $this->data_15      =   $data_15; //file_name_i
      $this->data_16      =   $data_16; //file_type_i
      $this->data_17      =   $data_17; //data_position
      $this->data_18      =   $data_18; //data_type
      $this->data_19      =   $data_19; //Area
      $this->data_20      =   $data_20; //Si se coloca fecha
      $this->data_21      =   $data_21; //El o La
      $this->data_22      =   $data_22; //Numero de Oficio dependencia
      $this->data_23      =   $data_23; //Mes en Oficio
      $this->data_24      =   $data_24; //Año en Oficio
      $this->data_25      =   $data_25; // El o LA Sub
      $this->data_26      =   $data_26; // Titulo Sub
      $this->data_27      =   $data_27; // Nombre Sub
      $this->data_28      =   $data_28; // Apellido Pat Sub
      $this->data_29      =   $data_29; // Apellido Mat Sub
      $this->data_30      =   $data_30; // Cantidad Subsidios
      $this->data_31      =   $data_31; // Dependencias
      $this->data_32      =   $data_32; // Check 1
      $this->data_33      =   $data_33; // Turn
      $this->data_34      =   $data_34; // Dir A
      $this->data_35      =   $data_35; // Cadena 1
      $this->data_36      =   $data_36; // Cadena 2
      $this->idpdf        =   $idpdf;   //Id de PDF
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
      elseif(!is_writable($this->data_34."/".$this->filedatesave)): //Prueba Guardado Documento
        $this->errors[] = $this->data_34." Debe tener permisos de escritura!!!.";
        return false;
      elseif(file_exists($this->data_34."/".$this->filedatesave."/".$this->fileName)): //Prueba Guardado Documento
        $this->errors[] = "El archivo {$this->fileName} realmente existe.";
        return false;
      else:
      return true;
      endif;
  }

  /*--------------------------------------------------------------*/
  /* Funcion para Subir Documento (Documento)
  /*--------------------------------------------------------------*/
  public function process_docs_Δ_a()
  {
    if(!empty($this->errors)){
        return false;
      }
    if(empty($this->fileName) || empty($this->fileTempPath)){
        $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
        return false;
      }

    if(!is_writable($this->data_34."/".$this->filedatesave)){ //Prueba Guardado Documento
        $this->errors[] = $this->data_34." Debe tener permisos de escritura!!!.";
        return false;
      }
      $ext = explode(".",$this->fileName);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName = $new_name;


    if(file_exists($this->data_34."/".$this->filedatesave."/".$this->fileName)){ //Prueba Guardado Documento
      $this->errors[] = "El archivo {$this->fileName} Realmente existe.";
      return false;
    }

    if(move_uploaded_file($this->fileTempPath,$this->data_34.'/'.$this->filedatesave.'/'.$this->fileName)) //Prueba Guardado Documento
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
    global $db;
    
    $sql  = "INSERT INTO d_cont_doc (data_id_int,data_mounth,data_year,name_mod,file_des,no_ofi,concept,data_per,data_name,data_appat,data_apmat,active,file_type_doc,us_add,first_mov,doc_sol,file_dir_i,file_name_i,file_type_i,data_position,data_type,dept_assign,active_f,file_dir_a,file_name_a,file_type_a,data_submitted,no_ofi_dep,mounth_doc,year_doc,data_submitted_sub,data_per_sub,data_name_sub,data_appat_sub,data_apmat_sub,data_service_n,data_depen,data_check_1,data_turn,cad_01,cad_02,pdf_id)";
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
      '{$db->escape($this->data_34)}/{$db->escape($this->filedatesave)}',
      '{$db->escape($this->fileName)}',
      '{$db->escape($this->fileType)}',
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
      '{$db->escape($this->data_33)}',
      '{$db->escape($this->data_35)}',
      '{$db->escape($this->data_36)}',
      '{$db->escape($this->idpdf)}')";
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
    if(delete_by_id('D_cont_doc',$id)){
      unlink($this->docPath.'/'.$this->fileName);
      return true;
    } else {
    $this->error[] = "Se ha producido un error en la eliminación de fotografías.";
    return false;
    }

  }



  public function edit_docs_Δ_a($id_ae,$file,$dir)// Actualizando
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
      $id_ae  = $id_ae;
      $dir    = $dir;
      mkdir($this->$dir, 0777, true);
      $this->fileType       = mime_content_type($file['tmp_name']);
      $this->fileName       = basename($file['name']);
      $this->fileTempPath   = $file['tmp_name'];
      $this->filedir_a      = $dir;
      $this->fileid         = $id_ae;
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
  public function process_docs_update_Δ_a()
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
    if($this->docs_destroy_Δ_a($this->fileid))
    {
      if(move_uploaded_file($this->fileTempPath,$this->filedir_a.'/'.$this->fileName)) //Prueba Guardado Documento
      {

        if($this->update_docs_Δ_a()){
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
  private function update_docs_Δ_a()
  {
     global $db;
      $sql = "UPDATE D_cont_doc SET";
      $sql .="
                file_name_a     = '{$db->escape($this->fileName)}',
                file_type_a     = '{$db->escape($this->fileType)}',
                file_dir_a     = '{$db->escape($this->filedir_a)}',
                doc_sol         = '6',
                active          = '1'";
      $sql .="  WHERE id        = '{$db->escape($this->fileid)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_destroy_Δ_a($id_ae)
  {
      $doc = find_by_id('D_cont_doc',$id_ae);
      if($doc['file_name_a'] === 'no_image.jpg')
      {
        return true;
      } else {
        //unlink($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$image['file_name_a']); //OLD
        unlink($doc['file_dir_a'].'/'.$doc['file_name_a']);
        return true;
      }

  }
// Subida documento A (Incertar y Modificar documeto Inicial)

// Subida documento B (Subir Documento Final)
  public function upload_docs_Δ_b($id_b,$file,$m_filed,$date,$usermod,$dir_B)
  {
    $id_b = $id_b;
    $datePathY  = date("Y", strtotime($date)); //Prueba para agregar carpeta con año de registro
    $datePathM  = date("m", strtotime($date));
    $PathC  = $datePathY.'/'.$datePathM;
    if (!file_exists($dir_B."/".$PathC)) {
    mkdir($dir_B."/".$PathC, 0777, true);
    }

    if(!$file || empty($file) || !is_array($file)):
      $this->errors[] = "Ningún archivo subido.";
      return false;
    elseif($file['error'] != 0):
      $this->errors[] = $this->upload_errors[$file['error']];
      return false;
    elseif(!$this->file_ext($file['name'])):
      $this->errors[] = 'Formato de archivo incorrecto ';
      return false;
    else:
      //OLD
      //$this->imageInfo      = getimagesize($file['tmp_name']);
      //$this->fileType       = $this->imageInfo['mime'];

      $this->fileType       = mime_content_type($file['tmp_name']);
      $this->fileName       = basename($file['name']);
      $this->fileTempPath   = $file['tmp_name'];
      $this->fileDes        = $m_filed;
      $this->fileDesmod     = $m_name;
      $this->filedatefirst  = $date;
      $this->filedatesave   = $PathC;
      $this->fileuserm      = $usermod;
      $this->fileid         = $id_b;
      $this->dir_B         = $dir_B;
     return true;
    endif;
  }

  public function process_b()
  {
      if(!empty($this->errors)):
        return false;
      elseif(empty($this->fileName) || empty($this->fileTempPath)):
        $this->errors[] = "La ubicación del archivo no esta disponible.";
        return false;
      elseif(!is_writable($this->dir_B."/".$this->filedatesave)): //Prueba Guardado Documento
        $this->errors[] = $this->dir_B." Debe tener permisos de escritura!!!.";
        return false;
      elseif(file_exists($this->dir_B."/".$this->filedatesave."/".$this->fileName)): //Prueba Guardado Documento
        $this->errors[] = "El archivo {$this->fileName} realmente existe.";
        return false;
      else:
      return true;
      endif;
  }

  /*--------------------------------------------------------------*/
  /* Funcion para Subir Documento (Documento)
  /*--------------------------------------------------------------*/
  public function process_docs_Δ_b()
  {
    if(!empty($this->errors)){
        return false;
      }
    if(empty($this->fileName) || empty($this->fileTempPath)){
        $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
        return false;
      }

    if(!is_writable($this->dir_B."/".$this->filedatesave)){ //Prueba Guardado Documento
        $this->errors[] = $this->dir_B." Debe tener permisos de escritura!!!.";
        return false;
      }
      $ext = explode(".",$this->fileName);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName = $new_name;

    if(file_exists($this->dir_B."/".$this->filedatesave."/".$this->fileName)){ //Prueba Guardado Documento
      $this->errors[] = "El archivo {$this->fileName} Realmente existe.";
      return false;
    }

    if(move_uploaded_file($this->fileTempPath,$this->dir_B.'/'.$this->filedatesave.'/'.$this->fileName)) //Prueba Guardado Documento
    {

      if($this->insert_docs_b()){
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
  private function insert_docs_b()
  {
    global $db;
     $sql = "UPDATE D_cont_doc SET";
     $sql .=" 
              file_dir_b     =  '{$db->escape($this->dir_B)}/{$db->escape($this->filedatesave)}/',
              file_name_b    =  '{$db->escape($this->fileName)}',
              file_type_b    =  '{$db->escape($this->fileType)}',
              file_des_rep   =  '{$db->escape($this->fileDes)}',
              us_rep         =  '{$db->escape($this->fileuserm)}',
              rep_mov        =  '{$db->escape($this->filedatefirst)}',
              doc_sol        =  '4'";
     $sql .=" WHERE id='{$db->escape($this->fileid)}'";
     $result = $db->query($sql);
     return ($result && $db->affected_rows() === 1 ? true : false);

  }

  /*--------------------------------------------------------------*/
  /* Funcion para Borrar Documento
  /*--------------------------------------------------------------*/
  public function media_destroydocs_b($id,$file_name_b)
  {
    $this->fileName = $file_name_b;
    if(empty($this->fileName)){
      $this->errors[] = "Falta el archivo de foto.";
      return false;
    }
    if(!$id){
    $this->errors[] = "ID de foto ausente.";
    return false;
    }
    if(delete_by_id('D_cont_doc',$id)){
      unlink($this->dir_B.'/'.$this->fileName);
      return true;
    } else {
    $this->error[] = "Se ha producido un error en la eliminación de fotografías.";
    return false;
    }

  }

  /*--------------------------------------------------------------*/
  /* Function for Process user image (Imagenes)
  /*--------------------------------------------------------------*/
  public function process_docs_update_Δ_b($id,$file,$m_name,$date,$usermod)
  {

      if(!empty($this->errors)){
          return false;
        }
      if(empty($this->fileName) || empty($this->fileTempPath)){
          $this->errors[] = "La ubicación del archivo no estaba disponible.";
          return false;
        }
      if(!is_writable($this->docPath."/".$this->filedatesave)){
          $this->errors[] = $this->userPath." Debe tener permisos de escritura";
          return false;
        }
      if(!$id){
        $this->errors[] = " ID de usuario ausente.";
        return false;
      }
      $ext = explode(".",$this->fileName);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName = $new_name;
      if($this->docs_image_destroy_Δ_b($id))
      {
      if(move_uploaded_file($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$this->fileName))
        {
          if($this->update_docs_Δ_b($id,$file,$m_name,$date,$usermod)){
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
  private function update_docs_Δ_b($id,$file,$m_name,$date,$usermod)
  {
     global $db;
      $sql = "UPDATE d_sub_cont_doc SET";
      $sql .="  name_mod = '{$db->escape($this->fileDesmod)}',
                file_name_b = '{$db->escape($this->fileName)}',
                file_des = '{$db->escape($this->fileDes)}',
                file_type_b = '{$db->escape($this->fileType)}',
                us_mov = '{$db->escape($this->fileuserm)}',
                date_mod = '{$db->escape($this->filedatefirst)}',
                active = '1'";
      $sql .=" WHERE id='{$db->escape($id)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);

  }

  /*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_image_destroy_Δ_b($id)
  {
      $image = find_by_id('D_cont_doc',$id);
      if($image['file_name_b'] === 'no_image.jpg')
      {
        return true;
      } else {
        //unlink($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$image['file_name_b']); //OLD
        unlink($image['file_dir_b'].$image['file_name_b']);
        return true;
      }

  }
// Subida documento B (Subir Documento Final)

// Subida documento C (Subir Documento de contestacion)
  public function upload_docs_Δ_c($id_b,$file,$m_filed,$date,$usermod)
  {
    $id_b = $id_b;
    $datePathY  = date("Y", strtotime($date)); //Prueba para agregar carpeta con año de registro
    $datePathM  = date("m", strtotime($date));
    if (!file_exists($this->docPath."/".$datePathY)) {
    mkdir($this->docPath."/".$datePathY, 0777, true);
    }

    if(!$file || empty($file) || !is_array($file)):
      $this->errors[] = "Ningún archivo subido.";
      return false;
    elseif($file['error'] != 0):
      $this->errors[] = $this->upload_errors[$file['error']];
      return false;
    elseif(!$this->file_ext($file['name'])):
      $this->errors[] = 'Formato de archivo incorrecto ';
      return false;
    else:
      //OLD
      //$this->imageInfo      = getimagesize($file['tmp_name']);
      //$this->fileType       = $this->imageInfo['mime'];

      $this->fileType       = mime_content_type($file['tmp_name']);
      $this->fileName       = basename($file['name']);
      $this->fileTempPath   = $file['tmp_name'];
      $this->fileDes        = $m_filed;
      $this->fileDesmod     = $m_name;
      $this->filedatefirst  = $date;
      $this->filedatesave   = $datePathY;
      $this->fileuserm      = $usermod;
      $this->fileid         = $id_b;
    return true;
    endif;
  }

  public function process_c()
  {
      if(!empty($this->errors)):
        return false;
      elseif(empty($this->fileName) || empty($this->fileTempPath)):
        $this->errors[] = "La ubicación del archivo no esta disponible.";
        return false;
      elseif(!is_writable($this->docPath."/".$this->filedatesave)): //Prueba Guardado Documento
        $this->errors[] = $this->docPath." Debe tener permisos de escritura!!!.";
        return false;
      elseif(file_exists($this->docPath."/".$this->filedatesave."/".$this->fileName)): //Prueba Guardado Documento
        $this->errors[] = "El archivo {$this->fileName} realmente existe.";
        return false;
      else:
      return true;
      endif;
  }


  public function process_docs_Δ_c()
  {
    if(!empty($this->errors)){
        return false;
      }
    if(empty($this->fileName) || empty($this->fileTempPath)){
        $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
        return false;
      }

    if(!is_writable($this->docPath."/".$this->filedatesave)){ //Prueba Guardado Documento
        $this->errors[] = $this->docPath." Debe tener permisos de escritura!!!.";
        return false;
      }
      $ext = explode(".",$this->fileName);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName = $new_name;

    if(file_exists($this->docPath."/".$this->filedatesave."/".$this->fileName)){ //Prueba Guardado Documento
      $this->errors[] = "El archivo {$this->fileName} Realmente existe.";
      return false;
    }

    if(move_uploaded_file($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$this->fileName)) //Prueba Guardado Documento
    {

      if($this->insert_docs_c()){
        unset($this->fileTempPath);
        return true;
      }

    } else {

      $this->errors[] = "Error en la carga del archivo, posiblemente debido a permisos incorrectos en la carpeta de carga.";
      return false;
    }

  }

  private function insert_docs_c()
  {
    global $db;
    $sql = "UPDATE D_cont_doc SET";
    $sql .=" 
              file_dir_b     =  '{$db->escape($this->docPathdata)}/{$db->escape($this->filedatesave)}/',
              file_name_b    =  '{$db->escape($this->fileName)}',
              file_type_b    =  '{$db->escape($this->fileType)}',
              file_des_rep   =  '{$db->escape($this->fileDes)}',
              us_rep         =  '{$db->escape($this->fileuserm)}',
              rep_mov        =  '{$db->escape($this->filedatefirst)}',
              doc_sol        =  '4'";
    $sql .=" WHERE id='{$db->escape($this->fileid)}'";
    $result = $db->query($sql);
    return ($result && $db->affected_rows() === 1 ? true : false);

  }

  public function media_destroydocs_c($id,$file_name_b)
  {
    $this->fileName = $file_name_b;
    if(empty($this->fileName)){
      $this->errors[] = "Falta el archivo de foto.";
      return false;
    }
    if(!$id){
    $this->errors[] = "ID de foto ausente.";
    return false;
    }
    if(delete_by_id('D_cont_doc',$id)){
      unlink($this->docPath.'/'.$this->fileName);
      return true;
    } else {
    $this->error[] = "Se ha producido un error en la eliminación de fotografías.";
    return false;
    }
  }

  public function process_docs_update_Δ_c($id,$file,$m_name,$date,$usermod)
  {

      if(!empty($this->errors)){
          return false;
        }
      if(empty($this->fileName) || empty($this->fileTempPath)){
          $this->errors[] = "La ubicación del archivo no estaba disponible.";
          return false;
        }
      if(!is_writable($this->docPath."/".$this->filedatesave)){
          $this->errors[] = $this->userPath." Debe tener permisos de escritura";
          return false;
        }
      if(!$id){
        $this->errors[] = " ID de usuario ausente.";
        return false;
      }
      $ext = explode(".",$this->fileName);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName = $new_name;
      if($this->docs_image_destroy_Δ_c($id))
      {
      if(move_uploaded_file($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$this->fileName))
        {
          if($this->update_docs_Δ_c($id,$file,$m_name,$date,$usermod)){
            unset($this->fileTempPath);
            return true;
          }

        } else {
          $this->errors[] = "Error en la carga del archivo, posiblemente debido a permisos incorrectos en la carpeta de carga.";
          return false;
        }
      }
  }

  private function update_docs_Δ_c($id,$file,$m_name,$date,$usermod)
  {
    global $db;
      $sql = "UPDATE D_cont_doc SET";
      $sql .="  name_mod = '{$db->escape($this->fileDesmod)}',
                file_name_b = '{$db->escape($this->fileName)}',
                file_des = '{$db->escape($this->fileDes)}',
                file_type_b = '{$db->escape($this->fileType)}',
                us_mov = '{$db->escape($this->fileuserm)}',
                date_mod = '{$db->escape($this->filedatefirst)}',
                active = '1'";
      $sql .=" WHERE id='{$db->escape($id)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);

  }

  public function docs_image_destroy_Δ_c($id)
  {
      $image = find_by_id('D_cont_doc',$id);
      if($image['file_name_b'] === 'no_image.jpg')
      {
        return true;
      } else {
        //unlink($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$image['file_name_b']); //OLD
        unlink($image['file_dir_b'].$image['file_name_b']);
        return true;
      }

  }
// Subida documento C (Subir Documento de contestacion)





// Documento I-Act----------------------------
public function insert_docs_Δ_i_act($id_sub,$file,$dir,$useradd,$area,$type_doc)// Actualizando id_ae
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
    // $id_ae  = $id_ae;
    $dir    = $dir;
    mkdir($this->$dir, 0777, true);
    $this->fileType       = mime_content_type($file['tmp_name']);
    $this->fileName       = basename($file['name']);
    $this->fileTempPath   = $file['tmp_name'];
    $this->filedir      = $dir;
    $this->fileid_sub     = $id_sub;

    $this->fileuseradd     = $useradd;
    $this->filearea        = $area;
    $this->filetype_doc     = $type_doc;
    return true;
  endif;

}

public function edit_process_i_act()
{
    if(!empty($this->errors)):
      return false;
    elseif(empty($this->fileName) || empty($this->fileTempPath)):
      $this->errors[] = "La ubicación del archivo no esta disponible.";
      return false;
    elseif(!is_writable($this->filedir_i)): //Prueba Guardado Documento
      $this->errors[] = $this->filedir_i." Debe tener permisos de escritura!!!.";
      return false;
    
    else:
    return true;
    endif;
}

/*--------------------------------------------------------------*/
/* Function for Process user image (Imagenes)
/*--------------------------------------------------------------*/
public function process_docs_update_Δ_i_act()
{
  if(!empty($this->errors)){
      return false;
    }
  if(empty($this->fileName) || empty($this->fileTempPath)){
      $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
      return false;
    }

  if(!is_writable($this->filedir)){ //Prueba Guardado Documento
      $this->errors[] = $this->filedir." Debe tener permisos de escritura!!!.";
      return false;
    }
    $ext = explode(".",$this->fileName);
    $new_name = randString(8).'0'.'.' . end($ext);
    $this->fileName = $new_name;

  if(file_exists($this->filedir."/".$this->fileName)){ //Prueba Guardado Documento
    $this->errors[] = "El archivo {$this->fileName} Realmente existe.";
    return false;
  }
    if(move_uploaded_file($this->fileTempPath,$this->filedir.'/'.$this->fileName)) //Prueba Guardado Documento
    {

      if($this->ins_docs_Δ_i_act()){
        unset($this->fileTempPath);
        return true;
      }

    } else {
      $this->errors[] = "Error en la carga del archivo, posiblemente debido a permisos incorrectos en la carpeta de carga.";
      return false;
    }
}


/*--------------------------------------------------------------*/
/* Function for Update user image
/*--------------------------------------------------------------*/
private function ins_docs_Δ_i_act()
{
  $file_dir           = ($this->filedir);
  $us_add             = ($this->fileuseradd);
  $date               = date("Y-m-d H:i:s",$_SERVER['REQUEST_TIME']);
  $file_dept_assign   =($this->filearea);
  $file_type_doc      =($this->filetype_doc);
  $id_subs            =($this->fileid_sub);
  $new_name           =$this->fileName;
  
  $data_02 = NULL;
  $data_04 = NULL;
  $visible_doc = "0";
   global $db;
    $sql  = "INSERT INTO d_sub_cont_doc (";
    $sql .="id_sub, file_des_rep, doc_sol,  us_add, first_mov,  last_mov, file_dept_assign, file_type_doc,  active, file_name,  file_type,  file_dir, file_name_int,  file_type_rep,  visible";
    $sql .=") VALUES ("; 
    $sql .="'{$id_subs}','{$data_02}','2','{$us_add}','{$date}','{$date}','{$file_dept_assign}','{$file_type_doc}','1','{$new_name}','application/pdf','{$file_dir}','{$data_04}','2','{$visible_doc}'";
    $sql .=")"; 

    $result = $db->query($sql);
    return ($result && $db->affected_rows() === 1 ? true : false);
}

/*--------------------------------------------------------------*/
/* Function for Delete old image
/*--------------------------------------------------------------*/
// public function docs_destroy_Δ_i_act($id_ae)
// {
//     $doc = find_by_id('p_archive',$id_ae);
//     if(decri_d_form($doc['file_name_i']) === 'no_image.jpg')
//     {
//       return true;
//     } else {
//       //unlink($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$image['file_name_a']); //OLD
//       unlink(decri_d_form($doc['file_dir_i']).'/'.decri_d_form($doc['file_name_i']));
//       return true;
//     }

// }
// Documento I-Act---------------------------

public function insert_pdf_Δ($doc_id,$table_data,$last_download,$user_move){
  global $db;
  $sql ="INSERT INTO d_pdf_data (";
  $sql .="doc_id,table_data,tabla_format,last_download,user_move,isActive";
  $sql .=") VALUES (";
  $sql .="'{$doc_id}','{$table_data}','1','{$last_download}','{$user_move}',TRUE";
  $sql .=")";  
  $result = $db->query($sql);
  return ($result && $db->affected_rows() === 1 ? true : false);
}

}

?>
