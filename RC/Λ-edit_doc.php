<?php
  $page_title = 'Edicion';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Λ-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>
<?php
  if(!$doc_edit){
  $session->msg("d","No se encuentran los datos.");
  redirect('Λ-control_data_requests');
  }
?>
<?php
  if($type_decry === 'MDI'){
      if(isset($_POST['submit'])){
      $req_fields   = array('data-1','data-2','data-3');
      validate_fields($req_fields);
      if(empty($errors)){
      $id           = $doc_edit['id'];
      $data_1       = remove_junk($db->escape($_POST['data-1']));   //Asunto
      $data_2       = remove_junk($db->escape($_POST['data-2']));   //Descripcion
      $data_3       = remove_junk($db->escape($_POST['data-3']));   //No Oficio
      $data_22      = '1'; // Data Check 1
      $data_4       = NULL; //Concepto
      $data_5       = remove_junk($db->escape($_POST['data-5']));   //Titulo
      $data_6       = remove_junk($db->escape($_POST['data-6']));   //Nombre del Particula
      $data_7       = remove_junk($db->escape($_POST['data-7']));   //Apellido Paterno
      $data_8       = remove_junk($db->escape($_POST['data-8']));   //Apellido Materno
      $data_9       = NULL;
      $data_12      = NULL;
      $data_13      = NULL; // Mes
      $data_14      = NULL; // Año
      $data_15      = NULL; // El o LA Sub
      $data_16      = NULL; // Titulo Sub
      $data_17      = NULL; // Nombre Sub
      $data_18      = NULL; // Apellido Pat Sub
      $data_19      = NULL; // Apellido Mat Sub
      $data_20      = NULL; // Cantidad
      $data_21      = remove_junk($db->escape($_POST['data-21'])); // Dependencias
      $data_23      = ($trn);//Turno
      $date_year    = remove_junk($doc_edit['data_year']);
      $date_turn    = remove_junk($doc_edit['data_turn']);
      $data_dept    = remove_junk($db->escape($_POST['data-area'])); // Dependencias
      $data_id_int  = remove_junk($doc_edit['data_id_int']); //Numero de Oficio
      $data_10      = '0';  //  poner Fecha
      $data_11      = NULL;  //  El o La
        if(update_docs_Λ_a_1($id,$data_id_int,$date_turn,$data_1,$data_2,$data_3,$data_4,$data_5,$data_6,$data_7,$data_8,$data_9,$us_edit,$date,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22,$data_dept)){
          $type_decry = $doc_edit['data_type'];
          $session->msg('s',"Datos editados exitosamente. ");
          redirect('Λ-control_data_requests', false);
        } else {
          $session->msg('d',' Lo siento, registro falló.');
          redirect("Λ-edit_doc?data=".$data_id."&type=".$data_type."", false);
        }
      } else{
      $session->msg("d", $errors);
        redirect("Λ-edit_doc?data=".$data_id."&type=".$data_type."",false);
      }
    }
  }
  if($type_decry === 'MAI'){
    if(isset($_POST['submit'])){
      if(empty($errors)){
        $id       = $doc_edit['id'];
        $m_name   = remove_junk($doc_edit['name_mod']);
        $m_tdoc   = remove_junk($doc_edit['file_type_doc']);
        $m_filed  = remove_junk($doc_edit['file_des']);
        $date     = make_date(); //Fecha
        $Month    = date('m');
        $Year     = date('Y');
        $name     = remove_junk($doc_edit['file_name_a']);
        $dir_a    = remove_junk($doc_edit['file_dir_a']);
        $m_fir    = remove_junk($doc_edit['file_des']);
        $date     = make_date();
        $docs     = new doc_Λ();
        $docs->edit_docs_Λ_a($id,$_FILES['file_upload'],$dir_a);
          if($docs->process_docs_update_Λ_a()){
            $session->msg('s',"Documento editado exitosamente. ");
            //redirect('Λ-control_data_requests', false);
            redirect("Λ-edit_doc?data=".$data_id."&type=".$data_type."", false);
          } else {
            $err = remove_junk($_FILES['file_upload']['error']);
            $session->msg('d',join($docs->errors));
              redirect("Λ-edit_doc?data=".$data_id."&type=".$data_type."", false);
          }
      } else{
      $session->msg("d", $errors);
        redirect("Λ-edit_doc?data=".$data_id."&type=".$data_type."",false);
      }
    }
  }
?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>
<?php if(empty($type_decry)): ?><?php // Botones ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-th-list"></span>
      <span>Seleccionar:</span>
      </strong>
    </div>
    <div class="panel-body">
      <a href="Λ-edit_doc?data=<?php echo remove_junk($data_id);?>&type=<?php echo spec_cha_e('MDI');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Datos</a>
      <a href="Λ-edit_doc?data=<?php echo remove_junk($data_id);?>&type=<?php echo spec_cha_e('MAI');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Archivo</a>
      <a class="btn btn-danger" href="Λ-control_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Solicitudes</a>
    </div>
  </div></div></div>
<?php endif; ?>
<?php if($type_decry === 'MDI'): //Solo Vista Seleccion 1 Edicion Datos?>
  <form action="Λ-edit_doc?data=<?php echo $data_id;?>&type=<?php echo spec_cha_e('MDI');?>" method="POST" enctype="multipart/form-data">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
        <div class="panel-format-neutral clearfix">
          <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Editar Documento</span></strong>
          <div class="pull-right">
          </div>
        </div>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>
      <table class="table">
        <td class="text-center" style="width: 30%;">
          <label for="data-1">Asunto:</label>
          <input type="text" class="form-control" name="data-1" placeholder="asunto" title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40" value="<?php echo remove_junk($doc_edit['name_mod']);?>" required>
        </td>
        <td class="text-center" style="width: 20%;"></td>
      </table> 
      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
          <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio." data-toggle="tooltip" required><?php echo remove_junk($doc_edit['file_des']);?></textarea>
          </td>
        </tr>
      </table>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
      </table>
      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-3">No. Oficio:</label>
          <input type="text" class="form-control" name="data-3" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-21">Dependencia:</label>
          <input type="text" class="form-control" name="data-21" placeholder="Dependencia" title="Dependencia." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_depen']);?>" required>
        </td>
      </table>
      <table class="table">
        <td class="text-center" style="width: 5%;">
        <label for="data-5">Titulo:</label>
        <input type="text" class="form-control" id="data-u-2" name="data-5" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_per']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-6">Nombre del Particular:</label>
        <input type="text" class="form-control" id="data-u-3" name="data-6" placeholder="Nombre:" value="<?php echo remove_junk($doc_edit['data_name']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-7">Apellido Paterno:</label>
        <input type="text" class="form-control" id="data-u-4" name="data-7" placeholder="Apellido Paterno" value="<?php echo remove_junk($doc_edit['data_appat']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-8">Apellido Materno:</label>
        <input type="text" class="form-control" id="data-u-5" name="data-8" placeholder="Apellido Materno" value="<?php echo remove_junk($doc_edit['data_apmat']);?>" required>
        </td>
      </table>
      <table class="table">
        <td class="text-center" style="width: 20%;"></td>
        <td class="text-center" style="width: 20%;">
          <label for="data-area">Area de Asignacion:</label>
          <select class="form-control" name="data-area">
          <?php foreach ($areas as $area):?>
          <option <?php if($area['area_asig'] === $doc_edit['dept_assign']) echo 'selected="selected"';?> value="<?php echo $area['area_asig'];?>"><?php echo ucwords($area['area_name']);?></option>
          <?php endforeach;?></td>
          </select>
        </td>
        <td class="text-center" style="width: 20%;"></td>
      </table>
      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
          <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
          <button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button>
        </td>
      </table>
    </div></div></div>
  </form>
<?php endif; ?>
<?php if($type_decry === 'MAI'): //Solo Vista Seleccion 3?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Editar Archivo</span></strong>
    </div>
    <form action="Λ-edit_doc?data=<?php echo $data_id;?>&type=<?php echo spec_cha_e('MAI');?>" method="POST" enctype="multipart/form-data">
      <table class="table">
        <td class="text-center" style="width: 20%;"> 
          <div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar nuevo documento<input type="file" name="file_upload" style="display: none;"></label></span>
            <input type="text" class="form-control" value="<?php echo remove_junk($doc_edit['file_name_a']);?>" readonly>
          </div>
        </td>
      </table>
      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
          <a class="btn btn-danger" href="Λ-edit_doc?data=<?php echo $data_id;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Remplazar</button>
        </td>
      </table>
    </form>
  </div></div></div>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-link"></span><span>Vista Documento</span></strong>
        <div class="pull-right">
        </div>
    </div>
    <div class="panel-body">
      <div class="pdf-view-div"><embed class="pdf-view" src= "<?php echo remove_junk($doc_edit['file_dir_a']);?>/<?php echo remove_junk($doc_edit['file_name_a']);?>"></div>
    </div>
  </div></div></div>
<?php endif; ?>
<?PHP//div Modal Carga?>
<div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
    <h3 class="modal-title" id="ModalbuttonLabel">
    <strong><span class="glyphicon glyphicon-alert"></span>  <span>Espere un Momento</span></strong>
    </h3>
  </div>
  <div class="modal-body">
  <div align="center"><h1>Generando Oficio</h1></div>
  <div align="center"><p><img src="libs\images\loader\preloader.gif" width="100" height="100" alt="Charge"></p></div>
  </div>
  <div class="modal-footer">
  </div>
</div></div></div>
<?php //Fin Modal ?>

<?php include_once('layouts/footer.php');?>