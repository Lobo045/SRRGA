<?php
require_once('includes/load.php');


class  Docs
{
  public $imageInfo;
  public $fileName;
  public $fileNamemod;
  public $filedatefirst;
  public $fileType;
  public $fileTempPath;
  public $fileuserm;
  //Destino de Documento
  public $docPath = SITE_ROOT.DS.'..'.DS.'uploads/docs';
  public $docPathdata = 'uploads/docs';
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
   'gif',
   'jpg',
   'jpeg',
   'png',
   'pdf',
  );

  public function file_ext($filename)
  {
     $ext = strtolower(substr( $filename, strrpos( $filename, '.' ) + 1 ) );
     if(in_array($ext, $this->upload_extensions)){
       return true;
     }
  }

  public function upload_docs($file,$m_name,$date,$usermod,$p_mark)
  {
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
      $this->fileDes        = remove_junk($_POST['fileDes']);
      $this->fileDesmod     = $m_name;
      $this->filedatefirst  = $date;
      $this->filedatesave   = $datePathY;
      $this->fileuserm      = $usermod;
      $this->filemark       = $p_mark;
     return true;
    endif;
  }

  public function process()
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

  /*--------------------------------------------------------------*/
  /* Funcion para Subir Documento (Documento)
  /*--------------------------------------------------------------*/
  public function process_docs()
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

      if($this->insert_docs()){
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
  private function insert_docs()
  {

    global $db;
    $sql  = "INSERT INTO cont_doc (name_mod,file_name,file_des,file_type,us_add,first_mov,active,mark_mod,file_dir)";
    $sql .=" VALUES ";
    $sql .="(
            '{$db->escape($this->fileDesmod)}',
            '{$db->escape($this->fileName)}',
            '{$db->escape($this->fileDes)}',
            '{$db->escape($this->fileType)}',
            '{$db->escape($this->fileuserm)}',
            '{$db->escape($this->filedatefirst)}',
            '1',
            '{$db->escape($this->filemark)}',
            '{$db->escape($this->docPathdata)}/{$db->escape($this->filedatesave)}/'
              )";
    return ($db->query($sql) ? true : false);

  }

  /*--------------------------------------------------------------*/
  /* Funcion para Borrar Documento
  /*--------------------------------------------------------------*/
  public function media_destroydocs($id,$file_name)
  {
    $this->fileName = $file_name;
    if(empty($this->fileName)){
      $this->errors[] = "Falta el archivo de foto.";
      return false;
    }
    if(!$id){
    $this->errors[] = "ID de foto ausente.";
    return false;
    }
    if(delete_by_id('cont_doc',$id)){
      unlink($this->docPath.'/'.$this->fileName);
      return true;
    } else {
    $this->error[] = "Se ha producido un error en la eliminación de fotografías.";
    return false;
    }

  }

/*--------------------------------------------------------------*/
  /* Function for Process user image (Imagenes)
  /*--------------------------------------------------------------*/
  public function process_docs_update($id)
  {

      if(!empty($this->errors)){
          return false;
        }
      if(empty($this->fileName) || empty($this->fileTempPath)){
          $this->errors[] = "La ubicación del archivo no estaba disponible.";
          return false;
        }
      if(!is_writable($this->userPath)){
          $this->errors[] = $this->userPath." Debe tener permisos de escritura";
          return false;
        }
      if(!$id){
        $this->errors[] = " ID de usuario ausente.";
        return false;
      }
      $ext = explode(".",$this->fileName);
      $new_name = randString(8).$id.'.' . end($ext);
      $this->fileName = $new_name;
      if($this->docs_image_destroy($id))
      {
      if(move_uploaded_file($this->fileTempPath,$this->userPath.'/'.$this->fileName))
        {

          if($this->update_docs($id)){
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
  private function update_docs($id,$file,$m_name,$date,$usermod,$p_mark)
  {
     global $db;
      $sql = "UPDATE cont_doc SET";
      $sql .="  name_mod = '{$db->escape($this->fileDesmod)}',
                file_name = '{$db->escape($this->fileName)}',
                file_des = '{$db->escape($this->fileDes)}',
                file_type = '{$db->escape($this->fileType)}',
                us_mov = '{$db->escape($this->fileuserm)}',
                date_mod = '{$db->escape($this->filedatefirst)}',
                active = '1',
                mark_mod='{$db->escape($this->filemark)}'";
      $sql .=" WHERE id='{$db->escape($id)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);

   }


/*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_image_destroy($id)
  {
      $image = find_by_id('cont_doc',$id);
      if($image['file_name'] === 'no_image.jpg')
      {
        return true;
      } else {
        unlink($this->userPath.'/'.$image['file_name']);
        return true;
      }

  }

}


?>
