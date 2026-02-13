<?php
  $page_title = 'Editar'; include_once('Ξ-a-data.php'); page_require_level(9);
  $data_d  = find_by_id('xi_time',$id_decry);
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
  if(isset($_POST['Ξ-edit_time'])){
    $req_fields = array('data-1','data-2','data-3','data-4','data-5','data-5');
    validate_fields($req_fields);
    if(empty($errors))
    {
      $record   = remove_junk($data_d['record']);
      $data_1   = encri_d_form(remove_junk($db->escape($_POST['data-1'])));
      $data_2   = encri_d_form(remove_junk($db->escape($_POST['data-2'])));
      $data_3   = encri_d_form(remove_junk($db->escape($_POST['data-3'])));
      $data_4   = encri_d_form(remove_junk($db->escape($_POST['data-4'])));
      $data_5   = encri_d_form(remove_junk($db->escape($_POST['data-5'])));
      $data_6   = encri_d_form(remove_junk($db->escape($_POST['data-6'])));

      $data_7   = remove_junk($db->escape($_POST['data-7']));

      $date     = make_date();
      if($data_7 === "0") {$tactive = 'Inactivo';}
      if($data_7 === "1") {$tactive = 'Activo';}
      $query    = "UPDATE xi_time SET";
      $query    .=" detail='{$data_1}',year='{$data_2}',month='{$data_3}',day='{$data_4}',hour='{$data_5}',minute='{$data_6}',us_mod='{$usdata}',active='{$data_7}',last_mov='{$date}'";
      $query    .=" WHERE id ='{$data_d['id']}'";
      $result   = $db->query($query);
        if($result && $db->affected_rows() === 1){
          $log = log_time_Ξ($id_decry,'2',encri_d_form('Se Edita tiempo a ('.decri_d_form($data_1).' A:'.decri_d_form($data_2).',M:'.decri_d_form($data_3).',D:'.decri_d_form($data_4).',h:'.decri_d_form($data_5).',m:'.decri_d_form($data_6).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
          $session->msg('s',"Dato Editado.");
          redirect('Ξ-control_time', false);
        } else {
          $session->msg('d','el dato no se puede editar.');
          redirect('Ξ-control_time', false);
        }
    } 
    else{
      $session->msg("d", $errors);
      redirect('Ξ-control_time', false);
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
        <a href="Ξ-control_time" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>

    <form method="post" action="Ξ-edit_time?data=<?php echo spec_cha_e($data_d['id']);?>" class="clearfix">
      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-1">No:</label>
          <p class="form-view"><?php echo remove_junk($data_d['id']);?></p>
        </td>
        <td class="text-center" style="width: 20%;">
          <label for="data-1">Detalle de Tiempo:</label>
          <input type="text" class="text-center form-control" name="data-1" minlength="0" maxlength="30" value="<?php echo decri_d_form(remove_junk($data_d['detail']));?>">
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-2">Año's:</label>
          <input type="number" onKeyUp="if(this.value>10){this.value='10';}else if(this.value<0){this.value='0';}" class="text-center form-control form-number" name="data-2" min="0" max="10" title="Poner año o años en numero." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($data_d['year']));?>" autocomplete="off">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-3">Mes:</label>
          <input type="number" onKeyUp="if(this.value>12){this.value='12';}else if(this.value<0){this.value='0';}" class="text-center form-control form-number-1" name="data-3" min="0" max="12" title="Poner mes o meses en numero." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($data_d['month']));?>" autocomplete="off">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4">Dia's:</label>
            <input type="number" onKeyUp="if(this.value>365){this.value='365';}else if(this.value<0){this.value='0';}" class="text-center form-control form-number-2" name="data-4" min="0" max="365" title="Poner dia o dias en numero." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($data_d['day']));?>" autocomplete="off">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5">Hora's:</label>
          <input type="number" onKeyUp="if(this.value>24){this.value='24';}else if(this.value<0){this.value='0';}" class="text-center form-control form-number-3" name="data-5" min="0" max="24" title="poner hora o horas en numero." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($data_d['hour']));?>" autocomplete="off">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-6">Minuto's:</label>
          <input type="number" onKeyUp="if(this.value>60){this.value='60';}else if(this.value<0){this.value='0';}" class="text-center form-control form-number-4" name="data-6" min="0" max="60" title="poner minuto o minutos en numero." data-toggle="tooltip" value="<?php echo decri_d_form(remove_junk($data_d['minute']));?>" autocomplete="off">
        </td>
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
            <input type="radio" name="data-7" value="1" <?php if($data_d['active'] === "1"): echo "checked"; endif; ?>>Activo
            <br>
            <input type="radio" name="data-7" value="0" <?php if($data_d['active'] === "0"): echo "checked"; endif; ?>>Oculto
          </p>
        </td>
        <td class="text-center" style="width: 30%;">
        </td>
        </tr>
      </table>
      
      <table class="table">
        <td>
          <div id="botton-right">
            <a href="Ξ-control_time" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <button class="btn btn-upgrade" type="submit" name="Ξ-edit_time"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
          </div>
        </td> 
      </table>
    </form>

</div>
</div>
</div>


<?php include_once('layouts/footer.php'); ?>
