<?php
require_once('includes/load.php');

class  doc_Ψ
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



// Documento I----------------------------
  public function edit_docs_Ψ_i($id_ae,$file,$dir)// Actualizando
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
      $this->filedir_i      = $dir;
      $this->fileid         = $id_ae;
      return true;
    endif;
  
  }

  public function edit_process_i()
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
  public function process_docs_update_Ψ_i()
  {
    if(!empty($this->errors)){
        return false;
      }
    if(empty($this->fileName) || empty($this->fileTempPath)){
        $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
        return false;
      }

    if(!is_writable($this->filedir_i)){ //Prueba Guardado Documento
        $this->errors[] = $this->filedir_i." Debe tener permisos de escritura!!!.";
        return false;
      }
      $ext = explode(".",$this->fileName);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName = $new_name;

    if(file_exists($this->filedir_i."/".$this->fileName)){ //Prueba Guardado Documento
      $this->errors[] = "El archivo {$this->fileName} Realmente existe.";
      return false;
    }
    if($this->docs_destroy_Ψ_i($this->fileid))
    {
      if(move_uploaded_file($this->fileTempPath,$this->filedir_i.'/'.$this->fileName)) //Prueba Guardado Documento
      {

        if($this->update_docs_Ψ_i()){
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
  private function update_docs_Ψ_i()
  {

    $fileName   = encri_d_form($this->fileName);
    $fileType   = encri_d_form($this->fileType);
    $filedir_i  = encri_d_form($this->filedir_i);
     global $db;
      $sql = "UPDATE p_usupport SET";
      $sql .="
                file_name_i     = '{$fileName}',
                file_type_i     = '{$fileType}',
                file_dir_i      = '{$filedir_i}',
                solu_act        = '1',
                active          = '1'";
      $sql .="  WHERE id        = '{$db->escape($this->fileid)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_destroy_Ψ_i($id_ae)
  {
      $doc = find_by_id('p_usupport',$id_ae);
      if(decri_d_form($doc['file_name_i']) === 'no_image.jpg')
      {
        return true;
      } else {
        //unlink($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$image['file_name_a']); //OLD
        unlink(decri_d_form($doc['file_dir_i']).'/'.decri_d_form($doc['file_name_i']));
        return true;
      }

  }
// Documento I---------------------------


// Documento A---------------------------
  public function edit_docs_Ψ_a($id_ae,$file,$dir)// Actualizando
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
  public function process_docs_update_Ψ_a()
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
    if($this->docs_destroy_Ψ_a($this->fileid))
    {
      if(move_uploaded_file($this->fileTempPath,$this->filedir_a.'/'.$this->fileName)) //Prueba Guardado Documento
      {

        if($this->update_docs_Ψ_a()){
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
  private function update_docs_Ψ_a()
  {

    $fileName   = encri_d_form($this->fileName);
    $fileType   = encri_d_form($this->fileType);
    $filedir_a  = encri_d_form($this->filedir_a);
    global $db;
      $sql = "UPDATE p_usupport SET";
      $sql .="
                file_name_a     = '{$fileName}',
                file_type_a     = '{$fileType}',
                file_dir_a      = '{$filedir_a}',
                active          = '1'";
      $sql .="  WHERE id        = '{$db->escape($this->fileid)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_destroy_Ψ_a($id_ae)
  {
      $doc = find_by_id('p_usupport',$id_ae);
      if(decri_d_form($doc['file_name_a']) === 'no_image.jpg')
      {
        return true;
      } else {
        //unlink($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$image['file_name_a']); //OLD
        unlink(decri_d_form($doc['file_dir_a']).'/'.decri_d_form($doc['file_name_a']));
        return true;
      }

  }
// Documento A---------------------------





// Documento B---------------------------
  public function edit_docs_Ψ_b($id_ae,$file,$dir)// Actualizando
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
      $this->filedir_b      = $dir;
      $this->fileid         = $id_ae;
      return true;
    endif;

  }

  public function edit_process_b()
  {
      if(!empty($this->errors)):
        return false;
      elseif(empty($this->fileName) || empty($this->fileTempPath)):
        $this->errors[] = "La ubicación del archivo no esta disponible.";
        return false;
      elseif(!is_writable($this->filedir_b)): //Prueba Guardado Documento
        $this->errors[] = $this->filedir_b." Debe tener permisos de escritura!!!.";
        return false;
      
      else:
      return true;
      endif;
  }

  /*--------------------------------------------------------------*/
  /* Function for Process user image (Imagenes)
  /*--------------------------------------------------------------*/
  public function process_docs_update_Ψ_b()
  {
    if(!empty($this->errors)){
        return false;
      }
    if(empty($this->fileName) || empty($this->fileTempPath)){
        $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
        return false;
      }

    if(!is_writable($this->filedir_b)){ //Prueba Guardado Documento
        $this->errors[] = $this->filedir_b." Debe tener permisos de escritura!!!.";
        return false;
      }
      $ext = explode(".",$this->fileName);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName = $new_name;

    if(file_exists($this->filedir_b."/".$this->fileName)){ //Prueba Guardado Documento
      $this->errors[] = "El archivo {$this->fileName} Realmente existe.";
      return false;
    }
    if($this->docs_destroy_Ψ_b($this->fileid))
    {
      if(move_uploaded_file($this->fileTempPath,$this->filedir_b.'/'.$this->fileName)) //Prueba Guardado Documento
      {

        if($this->update_docs_Ψ_b()){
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
  private function update_docs_Ψ_b()
  {

    $fileName   = encri_d_form($this->fileName);
    $fileType   = encri_d_form($this->fileType);
    $filedir_b  = encri_d_form($this->filedir_b);
    global $db;
      $sql = "UPDATE p_usupport SET";
      $sql .="
                file_name_b     = '{$fileName}',
                file_type_b     = '{$fileType}',
                file_dir_b      = '{$filedir_b}',
                active          = '1'";
      $sql .="  WHERE id        = '{$db->escape($this->fileid)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_destroy_Ψ_b($id_ae)
  {
      $doc = find_by_id('p_usupport',$id_ae);
      if(decri_d_form($doc['file_name_b']) === 'no_image.jpg')
      {
        return true;
      } else {
        //unlink($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$image['file_name_b']); //OLD
        unlink(decri_d_form($doc['file_dir_b']).'/'.decri_d_form($doc['file_name_b']));
        return true;
      }

  }
// Documento B---------------------------




// Documento I-Act----------------------------
public function edit_docs_Ψ_i_act($id_ae,$file,$dir)// Actualizando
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
    $this->filedir_i      = $dir;
    $this->fileid         = $id_ae;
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
public function process_docs_update_Ψ_i_act()
{
  if(!empty($this->errors)){
      return false;
    }
  if(empty($this->fileName) || empty($this->fileTempPath)){
      $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
      return false;
    }

  if(!is_writable($this->filedir_i)){ //Prueba Guardado Documento
      $this->errors[] = $this->filedir_i." Debe tener permisos de escritura!!!.";
      return false;
    }
    $ext = explode(".",$this->fileName);
    $new_name = randString(8).'0'.'.' . end($ext);
    $this->fileName = $new_name;

  if(file_exists($this->filedir_i."/".$this->fileName)){ //Prueba Guardado Documento
    $this->errors[] = "El archivo {$this->fileName} Realmente existe.";
    return false;
  }
  if($this->docs_destroy_Ψ_i_act($this->fileid))
  {
    if(move_uploaded_file($this->fileTempPath,$this->filedir_i.'/'.$this->fileName)) //Prueba Guardado Documento
    {

      if($this->update_docs_Ψ_i_act()){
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
private function update_docs_Ψ_i_act()
{

  $fileName   = encri_d_form($this->fileName);
  $fileType   = encri_d_form($this->fileType);
  $filedir_i  = encri_d_form($this->filedir_i);
   global $db;
    $sql = "UPDATE p_archive SET";
    $sql .="
              file_name_i     = '{$fileName}',
              file_type_i     = '{$fileType}',
              file_dir_i      = '{$filedir_i}',
              active          = '1'";
    $sql .="  WHERE id        = '{$db->escape($this->fileid)}'";
    $result = $db->query($sql);
    return ($result && $db->affected_rows() === 1 ? true : false);
}

/*--------------------------------------------------------------*/
/* Function for Delete old image
/*--------------------------------------------------------------*/
public function docs_destroy_Ψ_i_act($id_ae)
{
    $doc = find_by_id('p_archive',$id_ae);
    if(decri_d_form($doc['file_name_i']) === 'no_image.jpg')
    {
      return true;
    } else {
      //unlink($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$image['file_name_a']); //OLD
      unlink(decri_d_form($doc['file_dir_i']).'/'.decri_d_form($doc['file_name_i']));
      return true;
    }

}
// Documento I-Act---------------------------










// Subida documento B (Subir Documento Final)
  public function upload_docs_Ψ_b($id_b,$file,$m_filed,$date,$usermod,$dir_B)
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
  public function process_docs_Ψ_b()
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
     $sql = "UPDATE z_cont_doc SET";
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
    if(delete_by_id('z_cont_doc',$id)){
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
  public function process_docs_update_Ψ_bX($id,$file,$m_name,$date,$usermod)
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
      if($this->docs_image_destroy_Ψ_b($id))
      {
      if(move_uploaded_file($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$this->fileName))
        {
          if($this->update_docs_Ψ_b($id,$file,$m_name,$date,$usermod)){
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
  private function update_docs_Ψ_bX($id,$file,$m_name,$date,$usermod)
  {
     global $db;
      $sql = "UPDATE z_cont_doc SET";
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
  public function docs_image_destroy_Ψ_b($id)
  {
      $image = find_by_id('z_cont_doc',$id);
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
  public function upload_docs_Ψ_c($id_b,$file,$m_filed,$date,$usermod)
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


  public function process_docs_Ψ_c()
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
    $sql = "UPDATE z_cont_doc SET";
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
    if(delete_by_id('z_cont_doc',$id)){
      unlink($this->docPath.'/'.$this->fileName);
      return true;
    } else {
    $this->error[] = "Se ha producido un error en la eliminación de fotografías.";
    return false;
    }
  }

  public function process_docs_update_Ψ_c($id,$file,$m_name,$date,$usermod)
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
      if($this->docs_image_destroy_Ψ_c($id))
      {
      if(move_uploaded_file($this->fileTempPath,$this->docPath.'/'.$this->filedatesave.'/'.$this->fileName))
        {
          if($this->update_docs_Ψ_c($id,$file,$m_name,$date,$usermod)){
            unset($this->fileTempPath);
            return true;
          }

        } else {
          $this->errors[] = "Error en la carga del archivo, posiblemente debido a permisos incorrectos en la carpeta de carga.";
          return false;
        }
      }
  }

  private function update_docs_Ψ_c($id,$file,$m_name,$date,$usermod)
  {
    global $db;
      $sql = "UPDATE z_cont_doc SET";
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

  public function docs_image_destroy_Ψ_c($id)
  {
      $image = find_by_id('z_cont_doc',$id);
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


}

?>
