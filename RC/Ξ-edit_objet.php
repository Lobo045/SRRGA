<?php
  $page_title = 'Editar'; include_once('Ξ-a-data.php'); page_require_level(9);
  $data_d  = find_by_id('xi_objet',$id_decry);
  $model = find_all_model_Ξ();
  $situation  = find_all_situation_Ξ();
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
  if(isset($_POST['Ξ-edit_objet'])){
    $req_fields = array('data-01','data-04','data-05','data-06','data-07');
    validate_fields($req_fields);
    if(empty($errors))
    {
      $record   = remove_junk($data_d['record']);
      if (strlen($_POST['data-01']) > 50){
        $session->msg('d',"Error");
        redirect('Ξ-edit_objet?data='.$data_id, false);
      }
      elseif (strlen($_POST['data-03']) > 50){
        $session->msg('d',"Error");
        redirect('Ξ-edit_objet?data='.$data_id, false);
      }
      elseif (strlen($_POST['data-06']) > 500){
        $session->msg('d',"Error.");
        redirect('Ξ-edit_objet?data='.$data_id, false);
      }
      $data_01 = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
      $data_02 = remove_junk($db->escape($_POST['data-02']));
      if(empty($data_02)){
        $data_02_c = '0';
        $data_03 = encri_d_form('N/A');
      }
      elseif($data_02 === NULL){
        $data_02_c = '0';
        $data_03 = encri_d_form('N/A');
      }
      elseif($data_02 === '0'){
        $data_02_c = '0';
        $data_03 = encri_d_form('N/A');
      }
      elseif($data_02 === '1'){
        $data_02_c = '1';
        $data_03 = encri_d_form(remove_junk($db->escape($_POST['data-03'])));
      }
      $data_04 = remove_junk($db->escape($_POST['data-04']));
      $data_05 = remove_junk($db->escape($_POST['data-05']));

      $data_06 = encri_d_form(remove_junk($db->escape($_POST['data-06'])));
      $data_07 = remove_junk($db->escape($_POST['data-07']));
      $model   = find_model_Ξ($data_04); $model_name = decri_d_form(remove_junk($model['detail'])); $model_detail = remove_junk($model['detail_mark']);
      $mark    = find_mark_Ξ($model_detail); $mark_id = remove_junk($mark['id']); $mark_name = decri_d_form(remove_junk($mark['detail']));
      $situation   = find_situation_Ξ($data_05); $situation_name = decri_d_form(remove_junk($situation['detail']));
      $date     = make_date();
      if($data_07 === "0") {$tactive = 'Inactivo';}
      if($data_07 === "1") {$tactive = 'Activo';}
      $query    = "UPDATE xi_objet SET";
      $query    .=" detail='{$data_01}',detail_check='{$data_02_c}',detail_ns='{$data_03}',detail_ml='{$data_04}',detail_st='{$data_05}',detail_description='{$data_06}',detail_mk='{$mark_id}',us_mod='{$usdata}',active='{$data_07}',last_mov='{$date}'";
      $query    .=" WHERE id ='{$data_d['id']}'";
      $result   = $db->query($query);
        if($result && $db->affected_rows() === 1){
          $log = log_objet_Ξ($id_decry,'2',encri_d_form('Se Edita objeto a (Nombre: '.decri_d_form($data_01).', Marca: '.$mark_name.', Modelo: '.$model_name.', N/S: '.decri_d_form($data_03).', Situación: '.$situation_name.' con Descripción: '.decri_d_form($data_06).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
          $session->msg('s',"Dato Editado.");
          redirect('Ξ-control_objet', false);
        } else {
          $session->msg('d','el dato no se puede editar.');
          redirect('Ξ-control_objet', false);
        }
    } 
    else{
      $session->msg("d", $errors);
      redirect('Ξ-control_objet', false);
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
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-th"></span>
      <span>Editar Origens</span>
      </strong>
      <div class="pull-right">
        <a href="Ξ-control_objet" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>

    <form method="post" action="Ξ-edit_objet?data=<?php echo spec_cha_e($data_d['id']);?>" class="clearfix">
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

      <?php if(remove_junk($data_d['detail_check']) === '0'): ?>
        <script>function habilitar1(value){if(value==true){document.getElementById("ipadm").disabled=false;}else if(value==false){document.getElementById("ipadm").disabled=true;}}</script>

        <table class="table">
          <td class="text-center" style="width: 20%;"><label for="sagreg_activeact_1" class="control-label">Cuenta con N/S?:</u></label>
            <p class="form-view">Si: <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="data-02" title="Habilite si cuenta con Numero de Serie" data-toggle="tooltip" <?php if($data_d['detail_check'] === "1"): echo "value='1' checked"; endif; ?>></p>
          </td>
          <td class="text-center" style="width: 20%;"><label for="product-serial">N/S:</label>
            <input type="text" class="text-center form-control" id="ipadm" name="data-03" required disabled autocomplete="off" minlength="0" maxlength="30" title="Número de Serie" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($data_d['detail_ns']));?>">
          </td>
        </table>
      <?php endif;?>

      <?php if(remove_junk($data_d['detail_check']) === '1'): ?>
        <script>function habilitar1(value){if(value==true){document.getElementById("ipadm").disabled=false;}else if(value==false){document.getElementById("ipadm").disabled=true;}}</script>

        <table class="table">
          <td class="text-center" style="width: 20%;"><label for="sagreg_activeact_1" class="control-label">Cuenta con N/S?:</u></label>
            <p class="form-view">Si: <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="data-02" title="Desabilite si ya no cuenta con Numero de Serie" data-toggle="tooltip" <?php if($data_d['detail_check'] === "1"): echo "value='1' checked"; endif; ?>></p>
          </td>
          <td class="text-center" style="width: 20%;"><label for="product-serial">N/S:</label>
            <input type="text" class="text-center form-control" id="ipadm" name="data-03" required autocomplete="off" minlength="0" maxlength="30" title="Número de Serie" data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($data_d['detail_ns']));?>">
          </td>
        </table>
      <?php endif;?>

      <table class="table">
        <td class="text-center" style="width: 20%;"></td>
        <td class="text-center" style="width: 20%;">
          <label for="data-04" class="control-label">Modelo - Marca</label>
          <select class="form-control" name="data-04" placeholder="Seleccionar" placeholder="Modelo" title="Lista Modelos con Marca." data-toggle="tooltip" required>
          <option value="">[Seleccionar]</option>
          <?php  foreach ($model as $mdl): $mark = find_mark_Ξ($mdl['detail_mark']);?>
          <option value="<?php echo (int)$mdl['id']?>" <?php if($data_d['detail_ml'] === $mdl['id']): echo "Selected"; endif; ?>>
          <?php echo decri_d_form($mdl['detail'])?> - <?php echo decri_d_form(remove_junk($mark['detail']));?></option>
          <?php endforeach; ?>
          </select>
        </td>
        <td class="text-center" style="width: 20%;">
              <label for="data-05" class="control-label">Situación</label>
              <select class="form-control" name="data-05" placeholder="Seleccionar" placeholder="Situación" title="Lista Situación." data-toggle="tooltip" required>
              <option value="">[Seleccionar]</option>
              <?php  foreach ($situation as $stn): ?>
              <option value="<?php echo (int)$stn['id']?>" <?php if($data_d['detail_st'] === $stn['id']): echo "Selected"; endif; ?>>
              <?php echo decri_d_form($stn['detail'])?></option>
              <?php endforeach; ?>
              </select>
            </td>
        <td class="text-center" style="width: 20%;"></td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><span id="counted">Detalle, Conteo:</span> (Limite de caracteres: 500)</th></tr>
        <td class="text-center" style="width: 30%;">
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-06" placeholder="Escriba aquí" rows="3" cols="120" maxlength="500" title="Detalle del objeto." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($data_d['detail_description']));?></textarea>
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
            <input type="radio" name="data-07" value="1" <?php if($data_d['active'] === "1"): echo "checked"; endif; ?>>Activo
            <br>
            <input type="radio" name="data-07" value="0" <?php if($data_d['active'] === "0"): echo "checked"; endif; ?>>Oculto
          </p>
        </td>
        <td class="text-center" style="width: 30%;">
        </td>
        </tr>
      </table>
      
      <table class="table">
        <td>
          <div id="botton-right">
            <a href="Ξ-control_objet" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <button class="btn btn-upgrade" type="submit" name="Ξ-edit_objet"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
          </div>
        </td> 
      </table>
    </form>

</div>
</div>
</div>


<?php include_once('layouts/footer.php'); ?>
