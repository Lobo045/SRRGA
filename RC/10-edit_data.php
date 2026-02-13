<?php
  $page_title = 'Editar Datos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk(ucfirst($user['id']));
  $config = find_by_id('user_conf',$usfix);
  $depto  = remove_junk(ucfirst($user['user_dept']));
  $info   = '1';
?>

<?php
  $data_i       = find_by_id('rc_alm_form',(int)$_GET['data']);
  $data_i_2     = find_by_id('rc_concept',(int)$_GET['data']);
  $data_2_f   = $_GET['data_2'];
  $id_1        = (int)$data_i['id'];
  $id_2        = (int)$data_i_2['id'];
  if($data_2_f === '1'){
    if(!$data_i){
    $session->msg("d","No se encuentran los Datos Data 1.");
    redirect('10-data_formatos');
    }
  }
  if($data_2_f === '2'){
    if(!$data_i_2){
    $session->msg("d","No se encuentran los Datos Data 2.");
    redirect('10-data_formatos');
    }
  }

  if(!$data_2_f){
    $session->msg("d","No se encuentran los Datos.");
    redirect('10-data_formatos');
  }
?>

<?php
  //if ($data['pro_stat'] === '6'){
  //$session->msg("d","No se puede editar Equipos dados de Baja.");
  //redirect('view_product.php?id='.$data['id'], false);
  //}
  //elseif ($data['pro_stat'] <> '6')
  //echo'';
?>



<?php if($data_2_f === '1'): //formatos
  if(isset($_POST['10-edit_data?data='.$id_1.'&data_2=1'])){
    $req_fields = array('data-3','data-4');
    validate_fields($req_fields);
    if(empty($errors)){


    if($depto === $info) //1: Mostrar si el Departamento Sistemas
    {
      $data_2 = remove_junk($db->escape($_POST['data-2']));
      $data_5 = remove_junk($db->escape($_POST['data-5']));
      $data_6 = remove_junk($db->escape($_POST['data-6']));
      $data_7 = remove_junk($db->escape($_POST['data-7']));
      $data_8 = remove_junk($db->escape($_POST['data-7']));
      $data_8 = ($data_8 + 1);
      $data_9 = remove_junk($data_i['format_min_2']);
    }
    else {
      $data_2 = remove_junk($data_i['format_name']);
      $data_5 = remove_junk($data_i['format_intern']);
      $data_6 = remove_junk($data_i['active']);
      $data_7 = remove_junk($data_i['format_min']);
      $data_8 = remove_junk($data_i['format_max']);
    } 

    $data_3 = remove_junk($db->escape($_POST['data-3']));
    $data_4 = remove_junk($db->escape($_POST['data-4']));
    $date   = make_date();

    $query   = "UPDATE rc_alm_form SET";
    $query  .=" format_name='{$data_2}',format_cant='{$data_3}',format_desc='{$data_4}',format_intern='{$data_5}',format_min='{$data_7}',format_max='{$data_8}',format_min_2='{$data_9}',active='{$data_6}',us_mod='{$usfix}',last_mov='{$date}'";
    $query  .=" WHERE id ='{$data_i['id']}'";
    $result = $db->query($query);
      if($result && $db->affected_rows() === 1){
      $session->msg('s',"El formato ha sido actualizado. ");
      redirect('10-add_rem', false);
      } else {
      $session->msg('d',' Lo siento, actualización falló.');
      redirect('10-data_formatos?select=1', false);
      }
    } 
    else{
      $session->msg("d", $errors);
      redirect('10-data_formatos', false);
    }
  }
  ?>
<?php endif;?>

<?php if($data_2_f === '2'): //formatos
  if(isset($_POST['10-edit_data?data='.$id_2.'&data_2=2'])){
    $req_fields = array('data-2','data-3','data-4');
    validate_fields($req_fields);
    if(empty($errors)){
    $data_2 = remove_junk($db->escape($_POST['data-2']));
    $data_3 = remove_junk($db->escape($_POST['data-3']));
    $data_4 = remove_junk($db->escape($_POST['data-4']));
    $data_6 = remove_junk($db->escape($_POST['data-6']));
    $date   = make_date();

    $query   = "UPDATE rc_concept SET";
    $query  .=" format_name='{$data_2}',format_pre='{$data_3}',format_desc='{$data_4}',active='{$data_6}',us_mod='{$usfix}',last_mov='{$date}'";
    $query  .=" WHERE id ='{$data_i_2['id']}'";
    $result = $db->query($query);
      if($result && $db->affected_rows() === 1){
      $session->msg('s',"El formato ha sido actualizado. ");
      redirect('10-edit_data?data='.$data_i_2['id'].'&data_2='.$data_2_f, false);
      } else {
      $session->msg('d',' Lo siento, actualización falló.');
      redirect('10-edit_data?data='.$data_i_2['id'].'&data_2='.$data_2_f, false);
      }
    } 
    else{
      $session->msg("d", $errors);
      redirect('10-data_formatos', false);
    }
  }
  ?>
<?php endif;?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
  <?php echo display_msg($msg); ?>
  </div>
</div>


<?php if($data_2_f === '1'): //formatos?> 
  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-heading">
    <strong>
    <span class="glyphicon-panel glyphicon-file"></span>
    <span>Editar Formatos asignados a Registro Civil.</span>
    </strong>
    <div class="pull-right">
    <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div>

  <form method="post" action="10-edit_data?data=<?php echo (int)$data_i['id']?>&data_2=<?php echo $data_2_f?>">
    <table class="table">
      <td class="text-center" style="width: 1%;">
        <label for="data-1">Identificador:</label>
        <input type="text" class="text-center form-control form-number" name="data-1" minlength="4" maxlength="6" value="<?php echo remove_junk($data_i['id']);?>" disabled>
      </td>

      <?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>
      <td class="text-center" style="width: 20%;">
        <label for="data-2">Nombre:</label>
        <input type="text" class="text-center form-control" name="data-2" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['format_name']);?>">
      </td>
      <?php endif;?>

      <?php if($depto <> $info): //1: Mostrar si el Departamento Sistemas?>
      <td class="text-center" style="width: 20%;">
        <label for="data-name">Nombre:</label>
        <input type="text" class="text-center form-control" name="data-name" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['format_name']);?>" disabled>
      </td>
      <?php endif;?>

      <td class="text-center" style="width: 20%;">
        <label for="data-3">Cantidad:</label>
        <input type="text" class="text-center form-control form-number" name="data-3" minlength="0" maxlength="30" value="<?php echo remove_junk($data_i['format_cant']);?>">
      </td>
    </table>

    <?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>
      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Longitud de folio en formatos :</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-7">Longitud Minimo de folio:</label>
          <input type="text" class="text-center form-control" name="data-7" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['format_min']);?>">
        </td>
        <td class="text-center" style="width: 20%;">
          <label for="data-8">Longitud Maximo de folio:</label>
          <input type="text" class="text-center form-control form-number" name="data-8" minlength="0" maxlength="30" value="<?php echo remove_junk($data_i['format_max']);?>" Disabled>
        </td>
      </table>
    <?php endif;?>

    <?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>
      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Formato minimo comprobación (99999999)</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-7">Longitud Minimo de folio:</label>
          <input type="text" class="text-center form-control" name="data-9" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['format_min_2']);?>" Disabled>
        </td>
      </table>
    <?php endif;?>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Descripción:</th></tr>
      <tr>
      <td align = "center">
      <p><span id="counted"></span></p>
      <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-4" placeholder="Descripción de formatos." rows="2" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($data_i['format_desc']);?></textarea>
      </td>
      </tr>
    </table>

    <?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 30%;">Este formato es solo para uso Interno? (Pabellon):</th>
          <th class="text-center" style="width: 30%;">Vista y seleccion en ventanas:</th>
        </tr>
        <tr>
        <td class="text-center" style="width: 20%;">
          <?php if($data_i['format_intern'] === '0'):?>
          <br>
          <input type="radio" name="data-5" value="1">Si
          <br>
          <input type="radio" name="data-5" value="0" checked>No
          <?php endif;?>
          <?php if($data_i['format_intern'] === '1'):?>
          <br>
          <input type="radio" name="data-5" value="1" checked>Si
          <br>
          <input type="radio" name="data-5" value="0">No
          <?php endif;?>
        </td>
        <td class="text-center" style="width: 20%;">
          <?php if($data_i['active'] === '0'):?>
          <br>
          <input type="radio" name="data-6" value="1">Activo
          <br>
          <input type="radio" name="data-6" value="0" checked>Oculto
          <?php endif;?>
          <?php if($data_i['active'] === '1'):?>
          <br>
          <input type="radio" name="data-6" value="1" checked>Activo
          <br>
          <input type="radio" name="data-6" value="0">Oculto
          <?php endif;?>
        </td>
        </tr>
      </table>
    <?php endif;?>

    <table class="table">
      <td>
      <div id="botton-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <button type="submit" name="10-edit_data?data=<?php echo (int)$data_i['id']?>&data_2=<?php echo $data_2_f?>" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
      </div>
      </td> 
    </table>
  </form>
  </div>
  </div>
  </div>
<?php endif;?>

<?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>
  <?php if($data_2_f === '2'): //Servicios?>
    <div class="row">
    <div class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-heading">
      <strong>
      <span class="glyphicon-panel glyphicon-th"></span>
      <span>Editar Servisios prestados por Registro Civil.</span>
      </strong>
      <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>

    <form method="post" action="10-edit_data?data=<?php echo (int)$data_i_2['id']?>&data_2=<?php echo $data_2_f?>">
      <table class="table">
        <td class="text-center" style="width: 1%;">
          <label for="data-1">Identificador:</label>
          <input type="text" class="text-center form-control form-number" name="data-1" minlength="4" maxlength="6" value="<?php echo remove_junk($data_i_2['id']);?>" disabled>
        </td>
        <td class="text-center" style="width: 20%;">
          <label for="data-2">Nombre:</label>
          <input type="text" class="text-center form-control" name="data-2" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i_2['format_name']);?>">
        </td>
        <td class="text-center" style="width: 20%;">
          <label for="data-3">Costo (editar sin el signo de pesos o coma):</label>
          <input type="text" class="text-center form-control form-number" name="data-3" minlength="0" maxlength="30" value="<?php echo remove_junk($data_i_2['format_pre']);?>">
        </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Descripción:</th></tr>
        <tr>
        <td align = "center">
        <p><span id="counted"></span></p>
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-4" placeholder="Descripción de formatos." rows="2" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($data_i_2['format_desc']);?></textarea>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr>
          <th class="text-center" style="width: 30%;">Vista y seleccion en ventanas:</th>
        </tr>
        <tr>
        <td class="text-center" style="width: 20%;">
          <?php if($data_i_2['active'] === '0'):?>
          <br>
          <input type="radio" name="data-6" value="1">Activo
          <br>
          <input type="radio" name="data-6" value="0" checked>Oculto
          <?php endif;?>
          <?php if($data_i_2['active'] === '1'):?>
          <br>
          <input type="radio" name="data-6" value="1" checked>Activo
          <br>
          <input type="radio" name="data-6" value="0">Oculto
          <?php endif;?>
        </td>
        </tr>
      </table>

      <table class="table">
        <td>
        <div id="botton-right">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        <button type="submit" name="10-edit_data?data=<?php echo (int)$data_i_2['id']?>&data_2=<?php echo $data_2_f?>" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
      </div>
        </td> 
      </table>
    </form>
    </div>
    </div>
    </div>
  <?php endif;?>
<?php endif;?>

<?php include_once('layouts/footer.php'); ?>