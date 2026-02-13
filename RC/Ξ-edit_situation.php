<?php
  $page_title = 'Editar'; include_once('Ξ-a-data.php'); page_require_level(9);
  $data_d  = find_by_id('xi_situation',$id_decry);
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
  if(isset($_POST['Ξ-edit_type'])){
    $req_fields = array('data-01','data-02');
    validate_fields($req_fields);
    if(empty($errors))
    {
      if (strlen($_POST['data-01']) > 50){
        $session->msg('d',"Error");
        redirect('Ξ-control_situation', false);
      }
      elseif (strlen($_POST['data-03']) > 500){
        $session->msg('d',"Error.");
        redirect('Ξ-control_situation', false);
      }
      elseif (strlen($_POST['data-03']) > 1){
        $session->msg('d',"Error");
        redirect('Ξ-control_situation', false);
      }
      $record   = remove_junk($data_d['record']);
      $data_01   = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
      $data_02   = encri_d_form(remove_junk($db->escape($_POST['data-02'])));
      $data_03   = remove_junk($db->escape($_POST['data-03']));
      $date     = make_date();
      if($data_03 === "0") {$tactive = 'Inactivo';}
      if($data_03 === "1") {$tactive = 'Activo';}
      $query    = "UPDATE xi_situation SET";
      $query    .=" detail='{$data_01}',detail_description='{$data_02}',us_mod='{$usdata}',active='{$data_03}',last_mov='{$date}'";
      $query    .=" WHERE id ='{$data_d['id']}'";
      $result   = $db->query($query);
        if($result && $db->affected_rows() === 1){
          $log = log_situation_Ξ($id_decry,'2',encri_d_form('Se Edita situación a ('.decri_d_form($data_01).' con Descripción: '.decri_d_form($data_02).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
          $session->msg('s',"Dato Editado.");
          redirect('Ξ-control_situation', false);
        } else {
          $session->msg('d','el dato no se puede editar.');
          redirect('Ξ-control_situation', false);
        }
    } 
    else{
      $session->msg("d", $errors);
      redirect('Ξ-control_situation', false);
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
      <span>Editar Situación</span>
      </strong>
      <div class="pull-right">
        <a href="Ξ-control_situation" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>

    <form method="post" action="Ξ-edit_situation?data=<?php echo spec_cha_e($data_d['id']);?>" class="clearfix">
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
        <tr><th class="text-center" style="width: 30%;"><span id="counted">Detalle, Conteo:</span> (Limite de caracteres: 500)</th></tr>
        <td class="text-center" style="width: 30%;">
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-02" placeholder="Escriba aquí" rows="3" cols="120" maxlength="500" title="Detalle del objeto." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($data_d['detail_description']));?></textarea>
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
            <input type="radio" name="data-03" value="1" <?php if($data_d['active'] === "1"): echo "checked"; endif; ?>>Activo
            <br>
            <input type="radio" name="data-03" value="0" <?php if($data_d['active'] === "0"): echo "checked"; endif; ?>>Oculto
          </p>
        </td>
        <td class="text-center" style="width: 30%;">
        </td>
        </tr>
      </table>
      
      <table class="table">
        <td>
          <div id="botton-right">
            <a href="Ξ-control_situation" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <button class="btn btn-upgrade" type="submit" name="Ξ-edit_type"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
          </div>
        </td> 
      </table>
    </form>

</div>
</div>
</div>


<?php include_once('layouts/footer.php'); ?>
