<?php
require_once('includes/load.php');

class  DocsΣ
{
  public $imageInfo;
  public $fileName;
  public $fileNamemod;
  public $filedatefirst;
  public $fileType;
  public $fileSize;
  public $fileTempPath;
  public $fileuserm;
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
  //public function upload_docs_Σ_a($file,$data_id_int,$data_month,$data_year,$data_1,$data_2,$data_3,$data_4,$data_5,$data_6,$data_7,$data_8,$data_9,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22,$data_23,$data_24,$data_25,$data_26,$data_27,$data_28,$data_29,$data_30,$data_31,$data_32,$data_33,$data_34,$data_35,$data_36)
  
  public function upload_docs_Σ_a($file,$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22,$data_23,$data_24,$data_25,$data_26,$data_27,$data_28,$data_29,$data_30,$data_31,$data_32,$data_33,$data_34,$data_35,$data_36,$data_37,$data_38,$data_39,$data_40,$name,$dir_01,$date,$check_name,$record)
  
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
      $datePathY  = date("Y", strtotime($date));
      $datePathM  = date("m", strtotime($date));
      $PathC  = $datePathY.'/'.$datePathM;
      if (!file_exists($dir_01."/".$PathC)) {
      mkdir($dir_01."/".$PathC, 0777, true);
      }
      $this->fileType       = mime_content_type($file['tmp_name']);
      $this->fileName       = basename($file['name']);
      $this->fileTempPath   = $file['tmp_name'];
      $this->filedatesave   = $PathC;
      $this->fileSize       = $file['size'];
      $this->cname   = $check_name;
      $this->data_01 = $data_01;
      $this->data_02 = $data_02;
      $this->data_03 = $data_03;
      $this->data_04 = $data_04;
      $this->data_05 = $data_05;
      $this->data_06 = $data_06;
      $this->data_07 = $data_07;
      $this->data_08 = $data_08;
      $this->data_09 = $data_09;
      $this->data_10 = $data_10;
      $this->data_11 = $data_11;
      $this->data_12 = $data_12;
      $this->data_13 = $data_13;
      $this->data_14 = $data_14;
      $this->data_15 = $data_15;
      $this->data_16 = $data_16;
      $this->data_17 = $data_17;
      $this->data_18 = $data_18;
      $this->data_19 = $data_19;
      $this->data_20 = $data_20;
      $this->data_21 = $data_21;
      $this->data_22 = $data_22;
      $this->data_23 = $data_23;
      $this->data_24 = $data_24;
      $this->data_25 = $data_25;
      $this->data_26 = $data_26;
      $this->data_27 = $data_27;
      $this->data_28 = $data_28;
      $this->data_29 = $data_29;
      $this->data_30 = $data_30;
      $this->data_31 = $data_31;
      $this->data_32 = $data_32;
      $this->data_33 = $data_33;
      $this->data_34 = $data_34;
      $this->data_35 = $data_35;
      $this->data_36 = $data_36;
      $this->data_37 = $data_37;
      $this->data_38 = $data_38;
      $this->data_39 = $data_39;
      $this->data_40 = $data_40;
      $this->dir_01  = $dir_01;
      $this->crec    = $record;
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
      elseif(!is_writable($this->dir_01."/".$this->filedatesave)): //Prueba Guardado Documento
        $this->errors[] = $this->dir_01." Debe tener permisos de escritura!!!.";
        return false;
      elseif(file_exists($this->dir_01."/".$this->filedatesave."/".$this->fileName)): //Prueba Guardado Documento
        $this->errors[] = "El archivo {$this->fileName} realmente existe.";
        return false;
      else:
      return true;
      endif;
  }

  /*--------------------------------------------------------------*/
  /* Funcion para Subir Documento (Documento)
  /*--------------------------------------------------------------*/
  public function process_docs_Σ_a()
  {
    if(!empty($this->errors)){
        return false;
      }
    if(empty($this->fileName) || empty($this->fileTempPath)){
        $this->errors[] = "La ubicación del archivo no se encuenta disponible.";
        return false;
      }

    if(!is_writable($this->dir_01."/".$this->filedatesave)){ //Prueba Guardado Documento
        $this->errors[] = $this->dir_01." Debe tener permisos de escritura!!!.";
        return false;
      }
      $ext = explode(".",$this->fileName);
      $new_name = randString(8).'0'.'.' . end($ext);
      $this->fileName = $new_name;

    if(file_exists($this->dir_01."/".$this->filedatesave."/".$this->fileName)){ //Prueba Guardado Documento
      $this->errors[] = "El archivo {$this->fileName} Realmente existe.";
      return false;
    }

    if(move_uploaded_file($this->fileTempPath,$this->dir_01.'/'.$this->filedatesave.'/'.$this->fileName)) //Prueba Guardado Documento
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
    $data_04  = encri_d_form($this->data_04); //Nombre Sol
    $data_05  = encri_d_form($this->data_05); //Apellido Pat Sol
    $data_06  = encri_d_form($this->data_06); //Apellido Mat Sol
    $data_07  = encri_d_form($this->data_07); //Nombre Documento
    $data_08  = encri_d_form($this->data_08); //Apellido Pat Doc
    $data_09  = encri_d_form($this->data_09); //Apellido Mat Doc
    $data_10  = encri_d_form($this->data_10); //Numero de Expediente
    if($data_10 === encri_d_form(NULL)){$data_10 = NULL;}
    $data_11  = encri_d_form($this->data_11); //Numero de Jud
    if($data_11 === encri_d_form(NULL)){$data_11 = NULL;}
    $data_12  = encri_d_form($this->fileName); //Nombre
    $data_13  = encri_d_form($this->fileType); //Tipo
    $data_14  = encri_d_form($this->dir_01.'/'.$this->filedatesave); //Direccion


    $data_16  = encri_d_form($this->data_16); //Detalle explicado que esta Incorrecto
    $data_17  = encri_d_form($this->data_17); //Detalle explicado que esta Correcto
    $data_18  = encri_d_form($this->data_18); //Tel
    $data_19  = encri_d_form($this->data_19); //Cadena
    if($data_19 === encri_d_form(NULL)){$data_19 = NULL;}
    $data_20  = encri_d_form($this->data_20); //Folio Boleta
    if($data_20 === encri_d_form(NULL)){$data_20 = NULL;}
    $data_21  = encri_d_form($this->data_21); //Folio de Verificacion de Pago
    if($data_21 === encri_d_form(NULL)){$data_21 = NULL;}
    $creco    = encri_d_form($this->crec);
    global $db;
    $sql  = "INSERT INTO s_binnacle_rc (tip_process,tip_acto,nom_reg,apepat_reg,apemat_reg,nom_act,apepat_act,apemat_act,file_num_int,file_num_jud,file_name_i,file_type_i,file_dir_i,file_size_i,ticket_num,detail_incorrect,detail_correct,tel_cont,cad_act,ticket_pay,ticket_check,us_mod,edit_mov,edit_are,us_atend,atend_mov,atend_are,detail_atend,us_add,us_are,first_mov,last_mov,assign_mov,us_assign,are_assign,check_inhab,detail_inhab,inhab_mov,active,doc_sol,check_name,record)";
    $sql .=" VALUES ";
    $sql .="(
      '{$db->escape($this->data_02)}','{$db->escape($this->data_03)}','$data_04','$data_05','$data_06',
      '$data_07','$data_08','$data_09','$data_10','$data_11',
      '$data_12','$data_13','$data_14','{$db->escape($this->fileSize)}','{$db->escape($this->data_15)}',
      '$data_16','$data_17','$data_18','$data_19','$data_20',
      '$data_21','{$db->escape($this->data_22)}','{$db->escape($this->data_23)}','{$db->escape($this->data_24)}','{$db->escape($this->data_25)}',
      '{$db->escape($this->data_26)}','{$db->escape($this->data_27)}','{$db->escape($this->data_28)}','{$db->escape($this->data_29)}','{$db->escape($this->data_30)}',
      '{$db->escape($this->data_31)}','{$db->escape($this->data_32)}','{$db->escape($this->data_33)}','{$db->escape($this->data_34)}','{$db->escape($this->data_35)}',
      '{$db->escape($this->data_36)}','{$db->escape($this->data_37)}','{$db->escape($this->data_38)}','{$db->escape($this->data_39)}','{$db->escape($this->data_40)}','{$db->escape($this->cname)}','$creco'
      )";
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
    if(delete_by_id('s_binnacle_rc',$id)){
      unlink($this->docPath.'/'.$this->fileName);
      return true;
    } else {
    $this->error[] = "Se ha producido un error en la eliminación de los arfchivos.";
    return false;
    }

  }



  public function edit_docs_Σ_i($id_ae,$file,$dir)// Actualizando
  {
    $id_ae  = spec_cha_d($id_ae);
    $dir    = decri_d_form($dir);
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
      $dir    = $dir;
      mkdir($this->$dir, 0777, true);
      $this->fileType       = mime_content_type($file['tmp_name']);
      $this->fileName       = basename($file['name']);
      $this->fileTempPath   = $file['tmp_name'];
      $this->fileSize       = $file['size'];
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

  public function process_docs_update_Σ_i()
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
    if($this->docs_destroy_Σ_i($this->fileid))
    {
      if(move_uploaded_file($this->fileTempPath,$this->filedir_i.'/'.$this->fileName)) //Prueba Guardado Documento
      {

        if($this->update_docs_Σ_i()){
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
  private function update_docs_Σ_i()
  {

    $data_12  = encri_d_form($this->fileName); //Nombre
    $data_13  = encri_d_form($this->fileType); //Tipo
    $data_14  = encri_d_form($this->filedir_i); //Direccion


     global $db;
      $sql = "UPDATE s_binnacle_rc SET";
      $sql .=" file_name_i = '$data_12',file_type_i = '$data_13',file_dir_i = '$data_14',file_size_i = '{$db->escape($this->fileSize)}',doc_sol = '2',active = '1'";
      $sql .=" WHERE id = '{$db->escape($this->fileid)}'";
      $result = $db->query($sql);
      return ($result && $db->affected_rows() === 1 ? true : false);
  }

  /*--------------------------------------------------------------*/
  /* Function for Delete old image
  /*--------------------------------------------------------------*/
  public function docs_destroy_Σ_i($id_ae)
  {
      $doc = find_by_id('s_binnacle_rc',$id_ae);
      if($doc['file_name_i'] === 'empty')
      {
        return true;
      } else {
        unlink(decri_d_form($doc['file_dir_i']).'/'.decri_d_form($doc['file_name_i']));
        return true;
      }

  }










}
?>
