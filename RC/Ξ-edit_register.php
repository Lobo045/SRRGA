<?php
  $page_title = 'Editar'; include_once('Ξ-a-data.php'); page_require_level(9);
  $data_d  = find_by_id('xi_record_m',$id_decry);
  $objet_r = find_all_objet_Ξ();
  $type_r  = find_all_type_Ξ();
  $time_r  = find_all_time_Ξ();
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
  if(isset($_POST['Ξ-edit_register'])){
    $req_fields = array('data-01','data-02');
    validate_fields($req_fields);
    if(empty($errors))
    {
      if (strlen($_POST['data-01']) > 50){
        $session->msg('d',"Error");
        redirect('Ξ-control_inicio', false);
      }
      elseif (strlen($_POST['data-02']) > 3){
        $session->msg('d',"Error.");
        redirect('Ξ-control_inicio', false);
      }
      elseif (strlen($_POST['data-03']) > 3){
        $session->msg('d',"Error.");
        redirect('Ξ-control_inicio', false);
      }
      elseif (strlen($_POST['data-04']) > 3){
        $session->msg('d',"Error.");
        redirect('Ξ-control_inicio', false);
      }
      elseif (strlen($_POST['data-05']) > 500){
        $session->msg('d',"Error.");
        redirect('Ξ-control_inicio', false);
      }
      elseif (strlen($_POST['data-06']) > 1){
        $session->msg('d',"Error.");
        redirect('Ξ-control_inicio', false);
      }
      $record  = remove_junk($data_d['record']);
      $data_01 = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
      $data_02 = encri_d_form(remove_junk($db->escape($_POST['data-02'])));
      $data_03 = encri_d_form(remove_junk($db->escape($_POST['data-03'])));
      $data_04 = encri_d_form(remove_junk($db->escape($_POST['data-04'])));
      $data_05 = encri_d_form(remove_junk($db->escape($_POST['data-05'])));
      $data_06   = remove_junk($db->escape($_POST['data-06']));

      $time_d   = find_time_Ξ(decri_d_form($data_04)); 
      $DT_1     = remove_junk($time_d['year']); 
      $DT_2     = remove_junk($time_d['month']);
      $DT_3     = remove_junk($time_d['day']);
      $DT_4     = remove_junk($time_d['hour']);
      $DT_5     = remove_junk($time_d['minute']);

      $time_v   = find_time_Ξ(remove_junk(decri_d_form($data_04)));
      $main_v   = find_main_Ξ(remove_junk(decri_d_form($data_03)));
      $objet_v  = find_obj_Ξ(remove_junk(decri_d_form($data_02)));

      $objet_r  = remove_junk($objet_v['detail']);
      $main_r   = remove_junk($main_v['detail']);
      $time_r   = remove_junk($time_v['detail']);

      $date    = make_date();
      if($data_06 === "0") {$tactive = 'Inactivo';}
      if($data_06 === "1") {$tactive = 'Activo';}
      $query    = "UPDATE xi_record_m SET";
      $query    .=" detail='{$data_01}',detail_obj='{$data_02}',detail_mai='{$data_03}',detail_tim='{$data_04}',detail_description='{$data_05}',year='{$DT_1}',month='{$DT_2}',day='{$DT_3}',hour='{$DT_4}',minute='{$DT_5}',us_mod='{$usdata}',active='{$data_06}',last_mov='{$date}'";
      $query    .=" WHERE id ='{$data_d['id']}'";
      $result   = $db->query($query);
        if($result && $db->affected_rows() === 1){
          $log = log_register_m_Ξ($id_decry,'2',encri_d_form('Se Edita el registro a (Nombre: '.decri_d_form($data_01).', Objeto: '.decri_d_form($objet_r).', Mantenimiento: '.decri_d_form($main_r).', Tiempo: '.decri_d_form($time_r).' con Descripción: '.decri_d_form($data_05).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
          $session->msg('s',"Registro Editado.");
          redirect('Ξ-control_inicio', false);
        } else {
          $session->msg('d','El Registro no se puede editar.');
          redirect('Ξ-control_inicio', false);
        }
    } 
    else{
      $session->msg("d", $errors);
      redirect('Ξ-control_inicio', false);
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
        <a href="Ξ-control_inicio" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>

    <form method="post" action="Ξ-edit_register?data=<?php echo spec_cha_e($data_d['id']);?>" autocomplete="off" class="clearfix">
      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-01">No:</label>
          <p class="form-view"><?php echo remove_junk($data_d['id']);?></p>
        </td>
        <td class="text-center" style="width: 50%;">
          <label for="data-01">Nombre:</label>
          <input type="text" class="text-center form-control" name="data-01" minlength="0" maxlength="50" autocomplete="off" value="<?php echo decri_d_form(remove_junk($data_d['detail']));?>">
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-02" class="control-label">Objeto</label>
          <select class="form-control" name="data-02" placeholder="Seleccionar" placeholder="Modelo" title="Lista de objetos registrados." data-toggle="tooltip" autocomplete="off" required>
          <option value="">[Seleccionar]</option>
          <?php  foreach ($objet_r as $obr):?>
          <option value="<?php echo (int)$obr['id']?>" <?php if($data_d['detail_obj'] === encri_d_form($obr['id'])): echo "Selected"; endif; ?>>
          <?php echo decri_d_form($obr['detail'])?></option>
          <?php endforeach; ?>
          </select>
        </td>
        <td class="text-center" style="width: 20%;">
          <label for="data-03" class="control-label">Tipo de Mantenimiento</label>
          <select class="form-control" name="data-03" placeholder="Seleccionar" placeholder="Modelo" title="Lista de Mantenimientos." data-toggle="tooltip" autocomplete="off" required>
          <option value="">[Seleccionar]</option>
          <?php  foreach ($type_r as $tyr):?>
          <option value="<?php echo (int)$tyr['id']?>" <?php if($data_d['detail_mai'] === encri_d_form($tyr['id'])): echo "Selected"; endif; ?>>
          <?php echo decri_d_form($tyr['detail'])?></option>
          <?php endforeach; ?>
          </select>
        </td>
        <td class="text-center" style="width: 20%;">
          <label for="data-04" class="control-label">Tiempo del próximo mantenimiento</label>
          <select class="form-control" name="data-04" placeholder="Seleccionar" placeholder="Modelo" title="Lista de Tiempos." data-toggle="tooltip" autocomplete="off" required>
          <option value="">[Seleccionar]</option>
          <?php  foreach ($time_r as $tir):?>
          <option value="<?php echo (int)$tir['id']?>" <?php if($data_d['detail_tim'] === encri_d_form($tir['id'])): echo "Selected"; endif; ?>>
          <?php echo decri_d_form($tir['detail'])?></option>
          <?php endforeach; ?>
          </select>
        </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><span id="counted">Detalle, Conteo:</span> (Limite de caracteres: 500)</th></tr>
        <td class="text-center" style="width: 30%;">
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-05" placeholder="Escriba aquí" rows="3" cols="120" maxlength="500" title="Detalle del registro." data-toggle="tooltip" autocomplete="off" required><?php echo decri_d_form(remove_junk($data_d['detail_description']));?></textarea>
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
            <input type="radio" name="data-06" value="1" <?php if($data_d['active'] === "1"): echo "checked"; endif; ?>>Activo
            <br>
            <input type="radio" name="data-06" value="0" <?php if($data_d['active'] === "0"): echo "checked"; endif; ?>>Oculto
          </p>
        </td>
        <td class="text-center" style="width: 30%;">
        </td>
        </tr>
      </table>
      
      <table class="table">
        <td>
          <div id="botton-right">
            <a href="Ξ-control_inicio" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <button class="btn btn-upgrade" type="submit" name="Ξ-edit_register"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
          </div>
        </td> 
      </table>
    </form>

</div>
</div>
</div>


<?php include_once('layouts/footer.php'); ?>
