<?php
  $page_title = 'Agregar';
  include_once('Ξ-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $mark = find_all_mark_Ξ();
?>

<?php
  //if(isset($_POST['Ξ-add_model'])){
  //$req_fields = array('data-01','data-02','data-03');
  //validate_fields($req_fields);
  //if(empty($errors)){
  //  if (strlen($_POST['data-01']) > 50){
  //    $session->msg('d',"Error");
  //    redirect('Ξ-add_model', false);
  //  }
  //  elseif (strlen($_POST['data-02']) > 3){
  //    $session->msg('d',"Error");
  //    redirect('Ξ-add_model', false);
  //  }
  //  elseif (strlen($_POST['data-03']) > 500){
  //    $session->msg('d',"Error.");
  //    redirect('Ξ-add_model', false);
  //  }
  //  $data_01 = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
  //  $data_02 = remove_junk($db->escape($_POST['data-02']));
  //  $data_03 = encri_d_form(remove_junk($db->escape($_POST['data-03'])));
  //  $mark    = find_mark_Ξ($data_02); $mark_name = decri_d_form(remove_junk($mark['detail']));
  //  $record  = encri_d_form(date("dmYgis"));
  //  $date    = make_date();
  //  $tactive = 'Activo';
  //  $query   = "INSERT INTO xi_model (";
  //  $query   .="detail,detail_mark,detail_description,dept,record,us_add,active,first_mov,last_mov";
  //  $query   .=") VALUES (";
  //  $query   .="'{$data_01}','{$data_02}','{$data_03}','{$area}','{$record}','{$usdata}','1','{$date}','{$date}'";
  //  $query   .=")";  
  //  if($db->query($query)){
  //    $log = log_model_Ξ('0','1',encri_d_form('Se Agrega modelo (Nombre: '.decri_d_form($data_01).', Marca: '.$mark_name.', con descripción: '.decri_d_form($data_03).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
  //  $session->msg('s',"Agregado Correctamente");
  //  redirect('Ξ-control_model', false);
  //  } else {
  //  $session->msg('d','Lo siento, Registro falló.');
  //  redirect('Ξ-control_model', false);
  //  }
  //  } else{
  //  $session->msg("d", $errors);
  //  redirect('Ξ-control_model',false);
  // }
  //}
?>

<?php
  //if(isset($_POST['Ξ-add_model'])){
  //  $req_fields = array('data-01','data-02');
  //  validate_fields($req_fields);
  //  if(empty($errors))
  //  {
  //    if (strlen($_POST['data-01']) > 50){$session->msg('d',"Error"); redirect('Ξ-add_model', false);}
  //    elseif (strlen($_POST['data-02']) > 3){$session->msg('d',"Error");redirect('Ξ-add_model', false);}
  //    elseif (strlen($_POST['data-03']) > 500){$session->msg('d',"Error.");redirect('Ξ-add_model', false);}
  //    $record   = remove_junk($data_d['record']);
  //    $data_01   = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
  //    $data_02   = remove_junk($db->escape($_POST['data-02']));
  //    $data_03   = encri_d_form(remove_junk($db->escape($_POST['data-03'])));
  //    $data_04   = remove_junk($db->escape($_POST['data-04']));
  //    $mark     = find_mark_Ξ($data_02); $mark_name = decri_d_form(remove_junk($mark['detail']));
  //    $date     = make_date();
  //    if($data_04 === "0") {$tactive = 'Inactivo';}
  //    if($data_04 === "1") {$tactive = 'Activo';}
  //    $query    = "UPDATE xi_model SET";
  //    $query    .=" detail='{$data_01}',detail_description='{$data_03}',detail_mark='{$data_02}',us_mod='{$usdata}',active='{$data_04}',last_mov='{$date}'";
  //    $query    .=" WHERE id ='{$data_d['id']}'";
  //    $result   = $db->query($query);
  //      if($result && $db->affected_rows() === 1){
  //        $log = log_model_Ξ($id_decry,'2',encri_d_form('Se Edita modelo a ('.decri_d_form($data_01).', Marca: '.$mark_name.' con Descripción: '.decri_d_form($data_03).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
  //        $session->msg('s',"Modelo Editado.");
  //        redirect('Ξ-control_model', false);
  //      } else {
  //        $session->msg('d','el Modelo no se puede editar.');
  //        redirect('Ξ-control_model', false);
  //      }
  //  } 
  //  else{
  //    $session->msg("d", $errors);
  //    redirect('Ξ-control_model', false);
  //  }
  //}
?>




<?php
  if(isset($_POST['Ξ-add_model'])){
  $req_fields = array('data-01','data-02','data-03');
  validate_fields($req_fields);
  if(empty($errors)){
    if (strlen($_POST['data-01']) > 50){$session->msg('d',"Error"); redirect('Ξ-add_model', false);}
    elseif (strlen($_POST['data-02']) > 3){$session->msg('d',"Error");redirect('Ξ-add_model', false);}
    elseif (strlen($_POST['data-03']) > 500){$session->msg('d',"Error.");redirect('Ξ-add_model', false);}
    $data_01 = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
    $data_02 = remove_junk($db->escape($_POST['data-02']));
    $data_03 = encri_d_form(remove_junk($db->escape($_POST['data-03'])));
    $mark    = find_mark_Ξ($data_02); $mark_name = decri_d_form(remove_junk($mark['detail']));
    $record  = encri_d_form(date("dmYgis"));
    $date    = make_date();
    $tactive = 'Activo';
    $data_04 = "uploads/xi/model";

    $fmodel = new Model_Ξ();
    $fmodel->upload_model_Ξ($_FILES['file_upload'],$data_01,$data_02,$data_03,$data_04,$record,$usdata,$area,$date);
    if($fmodel->process_model_Ξ()){
      $log = log_model_Ξ('0','1',encri_d_form('Se Agrega modelo (Nombre: '.decri_d_form($data_01).', Marca: '.$mark_name.', con descripción: '.decri_d_form($data_03).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
      $session->msg('s',"Agregado Correctamente");
      redirect('Ξ-control_model', false);
    } else {
      $session->msg('d',' Lo siento, registro falló. '.join($fmodel->errors).' ');
      redirect('Ξ-add_model', false);
    }
  } else{
    $session->msg("d", $errors);
    redirect('Ξ-control_model',false);
  }
 }

?>


<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Agregar Modelo</span></strong>
        <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
          <a href="Ξ-control_mark" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Marca</a>
        </div>
      </div> 
        <form method="post" action="Ξ-add_model" enctype="multipart/form-data" class="clearfix" autocomplete="off">
          <table class="table">
            <td class="text-center" style="width: 50%;">
              <label for="data-01">Nombre:</label>
              <input type="text" class="text-center form-control" name="data-01" minlength="0" maxlength="50" autocomplete="off" title="Nombre del Modelo" data-toggle="tooltip" required>
            </td>
            <td class="text-center" style="width: 40%;">
              <label for="data-02" class="control-label">Marca</label>
              <select class="form-control" name="data-02" placeholder="Seleccionar" placeholder="Marca" title="Lista Marca." autocomplete="off" data-toggle="tooltip" required>
              <option value="">[Seleccionar]</option>
              <?php  foreach ($mark as $mrk): ?>
              <option value="<?php echo (int)$mrk['id']?>" <?php if($doc_edit['data_dep'] === $mrk['id']): echo "Selected"; endif; ?>>
              <?php echo decri_d_form($mrk['detail'])?></option>
              <?php endforeach; ?>
              </select>
            </td>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;"><span id="counted">Detalle, Conteo:</span> (Limite de caracteres: 500)</th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-03" placeholder="Escriba aquí" rows="3" cols="120" maxlength="500" title="Detalle del objeto." autocomplete="off" data-toggle="tooltip" required></textarea>
            </td>
            </tr>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;">Adjuntar imagen: (Debe ser Documento PNG o JPEG y menos de 150MB de peso)</th></tr>
          </table>
          <table class="table">
          <td class="text-center" style="width: 20%;"></td>
            <td class="text-center"  style="width: 30%;">
              <div class="form-group"><div class="input-group">
                  <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar Imagen <input type="file" name="file_upload" style="display: none;" ></label></span>
                  <input type="text" class="form-control" disabled readonly>
              </div>
            </td>
            <td class="text-center" style="width: 20%;"></td>
          </table> 

          <table class="table">
            <td>
              <div id="botton-right">
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                <button type="submit" name="Ξ-add_model" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
              </div>
            </td> 
          </table>
        </form>
    </div>
  </div>
</div>


<?php include_once('layouts/footer.php'); ?>
