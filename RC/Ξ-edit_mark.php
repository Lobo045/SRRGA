<?php
  $page_title = 'Editar'; include_once('Ξ-a-data.php'); page_require_level(9);
  $data_d  = find_by_id('xi_mark',$id_decry);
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
  if(isset($_POST['Ξ-edit_mark'])){
    $req_fields = array('data-1','data-2');
    validate_fields($req_fields);
    if(empty($errors))
    {
      $record   = remove_junk($data_d['record']);
      $data_1   = encri_d_form(remove_junk($db->escape($_POST['data-1'])));
      $data_2   = encri_d_form(remove_junk($db->escape($_POST['data-2'])));
      $data_3   = remove_junk($db->escape($_POST['data-3']));
      $date     = make_date();
      if($data_3 === "0") {$tactive = 'Inactivo';}
      if($data_3 === "1") {$tactive = 'Activo';}
      $query    = "UPDATE xi_mark SET";
      $query    .=" detail='{$data_1}',detail_description='{$data_2}',us_mod='{$usdata}',active='{$data_3}',last_mov='{$date}'";
      $query    .=" WHERE id ='{$data_d['id']}'";
      $result   = $db->query($query);
        if($result && $db->affected_rows() === 1){
          $log = log_mark_Ξ($id_decry,'2',encri_d_form('Se Edita marca a ('.decri_d_form($data_1).' con Descripción: '.decri_d_form($data_2).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
          $session->msg('s',"Marca Editado.");
          redirect('Ξ-control_mark', false);
        } else {
          $session->msg('d','el Marca no se puede editar.');
          redirect('Ξ-control_mark', false);
        }
    } 
    else{
      $session->msg("d", $errors);
      redirect('Ξ-control_mark', false);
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
        <a href="Ξ-control_mark" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>

    <form method="post" action="Ξ-edit_mark?data=<?php echo spec_cha_e($data_d['id']);?>" class="clearfix" autocomplete="off">
      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-1">No:</label>
          <p class="form-view"><?php echo remove_junk($data_d['id']);?></p>
        </td>

        <?php
        //<td class="text-center" style="width: 10%;">
          //<label for="data-1">Presentación:</label>
          //<select class="form-control" name="data-1">
            //<option value="">Seleccionar</option>
            //<option value="0" <X?php if($data_d['submitted'] === "0"): echo "selected"; endif; ?X>>N/A</option>
            //<option value="1" <X?php if($data_d['submitted'] === "1"): echo "selected"; endif; ?X>>Del</option>
            //<option value="2" <X?php if($data_d['submitted'] === "2"): echo "selected"; endif; ?X>>De la</option>
            //<option value="3" <X?php if($data_d['submitted'] === "3"): echo "selected"; endif; ?X>>En la</option>
          //</select>
        //</td>
        ?>
        <td class="text-center" style="width: 50%;">
          <label for="data-1">Nombre:</label>
          <input type="text" class="text-center form-control" name="data-1" minlength="0" maxlength="50" value="<?php echo decri_d_form(remove_junk($data_d['detail']));?>" autocomplete="off" required>
        </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><span id="counted">Detalle, Conteo:</span> (Limite de caracteres: 500)</th></tr>
        <td class="text-center" style="width: 30%;">
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Escriba aquí" rows="3" cols="120" maxlength="500" title="Detalle del objeto." data-toggle="tooltip" required><?php echo decri_d_form(remove_junk($data_d['detail_description']));?></textarea>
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
            <input type="radio" name="data-3" value="1" <?php if($data_d['active'] === "1"): echo "checked"; endif; ?>>Activo
            <br>
            <input type="radio" name="data-3" value="0" <?php if($data_d['active'] === "0"): echo "checked"; endif; ?>>Oculto
          </p>
        </td>
        <td class="text-center" style="width: 30%;">
        </td>
        </tr>
      </table>
      
      <table class="table">
        <td>
          <div id="botton-right">
            <a href="Ξ-control_mark" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <button class="btn btn-upgrade" type="submit" name="Ξ-edit_mark"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
          </div>
        </td> 
      </table>
    </form>

</div>
</div>
</div>


<?php include_once('layouts/footer.php'); ?>
