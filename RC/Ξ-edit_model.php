<?php
  $page_title = 'Editar'; include_once('Ξ-a-data.php'); page_require_level(9);
  $data_d  = find_by_id('xi_model',$id_decry);
  $mark = find_all_mark_Ξ();
?>

<?php 
  // Acceso
  //  if ($area === '1')  //Sistemas
  //  {
  //  echo'';
  //  }
  //  elseif ($area <> '1')
  //  {
  //    $session->msg('d','No cuenta con el permiso para esta pagina.');
  //    redirect('home',false);
  //  }
?>

<?php
if($select_decry === '1'){
  if(isset($_POST['Ξ-edit_model'])){
    $req_fields = array('data-01','data-02');
    validate_fields($req_fields);
    if(empty($errors))
    {
      if (strlen($_POST['data-01']) > 50){
        $session->msg('d',"Error");
        redirect('Ξ-control_model', false);
      }
      elseif (strlen($_POST['data-02']) > 3){
        $session->msg('d',"Error");
        redirect('Ξ-control_model', false);
      }
      elseif (strlen($_POST['data-03']) > 500){
        $session->msg('d',"Error.");
        redirect('Ξ-control_model', false);
      } 
      elseif (strlen($_POST['data-04']) > 1){
        $session->msg('d',"Error");
        redirect('Ξ-control_model', false);
      }
      $record   = remove_junk($data_d['record']);
      $data_01   = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
      $data_02   = remove_junk($db->escape($_POST['data-02']));
      $data_03   = encri_d_form(remove_junk($db->escape($_POST['data-03'])));

      $data_04   = remove_junk($db->escape($_POST['data-04']));
      $mark     = find_mark_Ξ($data_02); $mark_name = decri_d_form(remove_junk($mark['detail']));
      $date     = make_date();
      if($data_04 === "0") {$tactive = 'Inactivo';}
      if($data_04 === "1") {$tactive = 'Activo';}
      $query    = "UPDATE xi_model SET";
      $query    .=" detail='{$data_01}',detail_description='{$data_03}',detail_mark='{$data_02}',us_mod='{$usdata}',active='{$data_04}',last_mov='{$date}'";
      $query    .=" WHERE id ='{$data_d['id']}'";
      $result   = $db->query($query);
        if($result && $db->affected_rows() === 1){
          $log = log_model_Ξ($id_decry,'2',encri_d_form('Se Edita datos modelo a ('.decri_d_form($data_01).', Marca: '.$mark_name.' con Descripción: '.decri_d_form($data_03).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
          $session->msg('s',"Modelo Editado.");
          redirect('Ξ-control_model', false);
        } else {
          $session->msg('d','el Modelo no se puede editar.');
          redirect('Ξ-control_model', false);
        }
    } 
    else{
      $session->msg("d", $errors);
      redirect('Ξ-control_model', false);
    }
  }
}

if($select_decry === '3'){
  if(isset($_POST['Ξ-edit_model'])){
    if(empty($errors)){
      $id_m     = $data_d['id'];
      $date     = make_date(); //Fecha
      $dir_i    = remove_junk($data_d['file_dir']);
      $fmodel   = new Model_Ξ();
      $fmodel->edit_docs_Ξ($id_m,$_FILES['file_upload'],$dir_i,$usdata);
        if($fmodel->process_docs_update_Ξ()){
          $log = log_model_Ξ($id_decry,'2',encri_d_form('Se Edita imagen de modelo - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
          $session->msg('s',"Archivo Remplazado.");
          redirect('Ξ-edit_model?data='.$data_id.'&select='.spec_cha_e('3').'', false);
        } else {
          $err = remove_junk($_FILES['file_upload']['error']);
          $session->msg('d',join($docs->errors));
          redirect('Ξ-edit_model?data='.$data_id.'&select='.spec_cha_e('3').'', false);
        }
    } else{
    $session->msg("d", $errors);
      redirect('Ξ-edit_model?data='.$data_id.'&select='.spec_cha_e('3').'',false);
    }
  }
}
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php if($select_decry === '0'): ?>
  <?php // Botones ?>
  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-th-list"></span>
        <span>Seleccionar:</span>
        </strong>
      </div>
      <div class="panel-body">
        <a href="Ξ-edit_model?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('1');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Datos</a>
        <a href="Ξ-edit_model?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('3');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Imagen</a>
        <a class="btn btn-danger" href="Ξ-control_model"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Solicitudes</a>
      </div>
    </div>
  </div>
  </div>
<?php endif; ?>

<?php if($select_decry === '1'):?>
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-th"></span>
        <span>Editar Modelo</span>
        </strong>
        <div class="pull-right">
          <a href="Ξ-control_model" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>

      <form method="post" action="Ξ-edit_model?data=<?php echo spec_cha_e($data_d['id']);?>&select=<?php echo spec_cha_e('1');?>" class="clearfix">
        <table class="table">
          <td class="text-center" style="width: 10%;">
            <label for="data-00">No:</label>
            <p class="form-view"><?php echo remove_junk($data_d['id']);?></p>
          </td>
          <td class="text-center" style="width: 50%;">
            <label for="data-01">Nombre:</label>
            <input type="text" class="text-center form-control" name="data-01" minlength="0" maxlength="50" value="<?php echo decri_d_form(remove_junk($data_d['detail']));?>">
          </td>
        </table>

        <table class="table">
          <td class="text-center" style="width: 20%;"></td>
          <td class="text-center" style="width: 40%;">
            <label for="data-02" class="control-label">Marca</label>
            <select class="form-control" name="data-02" placeholder="Seleccionar" placeholder="Lista" title="Lista Marcas." data-toggle="tooltip" required>
            <option value="">[Seleccionar]</option>
            <?php  foreach ($mark as $mrk): ?>
            <option value="<?php echo (int)$mrk['id']?>" <?php if($data_d['detail_mark'] === $mrk['id']): echo "Selected"; endif; ?>>
            <?php echo decri_d_form($mrk['detail'])?></option>
            <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center" style="width: 20%;"></td>
        </table>

        <table class="table">
          <tr><th class="text-center" style="width: 30%;"><span id="counted">Detalle, Conteo:</span> (Limite de caracteres: 500)</th></tr>
          <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-03" placeholder="Escriba aquí" rows="3" cols="120" maxlength="500" title="Detalle del objeto." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($data_d['detail_description']));?></textarea>
          </td>
          </tr>
        </table>

        <table class="table">
          <tr>
            <th class="text-center" style="width: 30%;" colspan = "3">Vista:</th>
          </tr>
          <tr>
          <td class="text-center" style="width: 30%;">
          </td>
          <td class="text-center" style="width: 10%;">
            <p class="form-view">
              <input type="radio" name="data-04" value="1" <?php if($data_d['active'] === "1"): echo "checked"; endif; ?>>Activo
              <br>
              <input type="radio" name="data-04" value="0" <?php if($data_d['active'] === "0"): echo "checked"; endif; ?>>Oculto
            </p>
          </td>
          <td class="text-center" style="width: 30%;">
          </td>
          </tr>
        </table>
        
        <table class="table">
          <td>
            <div id="botton-right">
              <a href="Ξ-edit_model" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
              <button class="btn btn-upgrade" type="submit" name="Ξ-edit_model"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
            </div>
          </td> 
        </table>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if($select_decry === '3'):?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Editar Archivo</span></strong>
    </div>

    <form action="Ξ-edit_model?data=<?php echo $data_id;?>&select=<?php echo spec_cha_e('3');?>" method="POST" enctype="multipart/form-data">
      <table class="table">
        <td class="text-center" style="width: 20%;"> 
          <div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar nueva imagen<input type="file" name="file_upload" style="display: none;"></label></span>
            <input type="text" class="form-control" value="<?php echo decri_d_form(remove_junk($data_d['file_name']));?>" readonly>
          </div>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>

        <td class="text-center" style="width: 5%;">
          <a class="btn btn-danger" href="Ξ-edit_model"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>

        <td class="text-center" style="width: 5%;">
        <button type="submit" name="Ξ-edit_model" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Remplazar</button>
        </td>
      </table>
    </form>
  </div></div></div></div>

  <?php if(decri_d_form(remove_junk($data_d['file_size'])) <> '0'):{?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
        <strong><span class="glyphicon-panel glyphicon-link"></span><span>Vista Imagen Modelo</span></strong>
        <div class="pull-right">
        </div>
      </div>
      <div class="panel-body">

      <?php if(file_exists(decri_d_form(remove_junk($data_d['file_dir'])))):{?>
      <div class="pdf-view-div">
      <table style="border-collapse: collapse; width: 100%;">
      <td class="text-center" style="width: 10%;">
        <img class="img-circle img-equip" src="<?php echo remove_junk(decri_d_form($data_d['file_dir']));?>/<?php echo remove_junk(decri_d_form($data_d['file_name']));?>" alt="">
      </td>
    </table>
      </div>
      <?php } ?>

      <?php else:{?>
        <table class="table">
          <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Vista de Documento:</label>
            <p class="form-view">Documento Dañado o no es Visible</p>
          </td>
        </table>
      <?php } ?>
      <?php endif;?>
    </div>
  </div></div></div></div>
  <?php } ?>
  <?php endif; ?>


<?php endif; ?>

<?php include_once('layouts/footer.php'); ?>
