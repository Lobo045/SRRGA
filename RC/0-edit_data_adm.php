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
  $data_2_f     = $_GET['data_2'];
  if($data_2_f === '0'){
    $data_i = find_by_id('0_table_menu',(int)$_GET['data']);
    if(!$data_i){
      $session->msg("d","No se encuentran los Datos Data 0.");
      redirect('0-data_formatos_adm?select=12');
    }
  }
  if($data_2_f === '1'){
    $data_i = find_by_id('rc_alm_form',(int)$_GET['data']);
    if(!$data_i){
      $session->msg("d","No se encuentran los Datos Data 1.");
      redirect('0-data_formatos_adm');
    }
  }
  if($data_2_f === '2'){
    $data_i    = find_by_id('rc_concept',(int)$_GET['data']);
    $data_i_X    = find_by_id('rc_status_format',(int)$_GET['data']);
    if(!$data_i){
    $session->msg("d","No se encuentran los Datos Data 2.");
    redirect('0-data_formatos_adm');
    }
  }
  $id = (int)$data_i['id']; //Modificador Global
?>

<?php
  //if ($data['pro_stat'] === '6'){
  //$session->msg("d","No se puede editar Equipos dados de Baja.");
  //redirect('view_product.php?id='.$data['id'], false);
  //}
  //elseif ($data['pro_stat'] <> '6')
  //echo'';
?>

<?php if($data_2_f === '0'): //Menu
  if(isset($_POST['0-edit_data_adm?data='.$id.'&data_2=0&select=12'])){
    $req_fields = array('data-3','data-4');
    validate_fields($req_fields);
    if(empty($errors)){

    $data_1 = remove_junk($db->escape($_POST['data-1']));//ID
    $data_2 = remove_junk($db->escape($_POST['data-2']));//Orden
    $data_3 = remove_junk($db->escape($_POST['data-3']));//Nombre
    $data_4 = remove_junk($db->escape($_POST['data-4']));//Color
    $data_5 = remove_junk($db->escape($_POST['data-5']));//Color Texto XX
    $data_6 = remove_junk($db->escape($_POST['data-6']));//Hypervinculo
    $data_7 = remove_junk($db->escape($_POST['data-7']));//Icono en Texto
    $data_8 = remove_junk($db->escape($_POST['data-8']));//Departamento
    $data_9 = remove_junk($db->escape($_POST['data-9']));//Detalle
    $data_10 = remove_junk($db->escape($_POST['data-10']));//Activo
    $date   = make_date();

    $query   = "UPDATE 0_table_menu SET";
    $query  .=" menu_ord='{$data_2}',menu_name='{$data_3}',menu_href='{$data_6}',menu_style='{$data_4}',menu_glyphicon='{$data_7}',menu_descript='{$data_9}',menu_dept='{$data_8}',active='{$data_10}',us_mod='{$usfix}',last_mov='{$date}'";
    $query  .=" WHERE id ='{$data_i['id']}'";
    $result = $db->query($query);
      if($result && $db->affected_rows() === 1){
      $session->msg('s',"El formato ha sido actualizado. ");
      redirect('0-data_formatos_adm?select=12', false);
      } else {
      $session->msg('d',' Lo siento, actualización falló.');
      redirect('0-data_formatos_adm?select=12', false);
      }
    } 
    else{
      $session->msg("d", $errors);
      redirect('0-data_formatos_adm', false);
    }
  }
  ?>
<?php endif;?>

<?php if($data_2_f === '1'): //formatos
  if(isset($_POST['0-edit_data_adm?data='.$id.'&data_2=1&select=1'])){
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
      redirect('0-data_formatos_adm?select=1', false);
      } else {
      $session->msg('d',' Lo siento, actualización falló.');
      redirect('0-data_formatos_adm?select=1', false);
      }
    } 
    else{
      $session->msg("d", $errors);
      redirect('0-data_formatos_adm', false);
    }
  }
  ?>
<?php endif;?>

<?php if($data_2_f === '2'): //formatos
  if(isset($_POST['0-edit_data_adm?data='.$id.'&data_2=2&select=2'])){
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
    $query  .=" WHERE id ='{$data_i['id']}'";
    $result = $db->query($query);
      if($result && $db->affected_rows() === 1){
      $session->msg('s',"El formato ha sido actualizado. ");
      redirect('0-edit_data_adm?data='.$data_i['id'].'&data_2='.$data_2_f, false);
      } else {
      $session->msg('d',' Lo siento, actualización falló.');
      redirect('0-edit_data_adm?data='.$data_i['id'].'&data_2='.$data_2_f, false);
      }
    } 
    else{
      $session->msg("d", $errors);
      redirect('0-data_formatos_adm', false);
    }
  }
  ?>
<?php endif;?>

<?php if($data_2_f === '4'): //Status
  if(isset($_POST['0-edit_data_adm?data='.$id.'&data_2=4'])){
    $req_fields = array('data-2','data-3','data-4');
    validate_fields($req_fields);
    if(empty($errors)){
    $data_2 = remove_junk($db->escape($_POST['data-2']));
    $data_3 = remove_junk($db->escape($_POST['data-3']));
    $data_4 = remove_junk($db->escape($_POST['data-4']));
    $data_6 = remove_junk($db->escape($_POST['data-6']));
    $date   = make_date();
    $query   = "UPDATE rc_status_format SET";
    $query  .=" name_tipo='{$data_2}',color_type='{$data_3}',label_type='{$data_4}',active='{$data_6}',last_mov='{$date}'";
    $query  .=" WHERE id ='{$data_i['id']}'";
    $result = $db->query($query);
      if($result && $db->affected_rows() === 1){
      $session->msg('s',"El formato ha sido actualizado. ");
      redirect('0-edit_data_adm?data='.$data_i['id'].'&data_2='.$data_2_f, false);
      } else {
      $session->msg('d',' Lo siento, actualización falló.');
      redirect('0-edit_data_adm?data='.$data_i['id'].'&data_2='.$data_2_f, false);
      }
    } 
    else{
      $session->msg("d", $errors);
      redirect('0-data_formatos_adm', false);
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

  <form method="post" action="0-edit_data_adm?data=<?php echo (int)$data_i['id']?>&data_2=<?php echo $data_2_f?>&select=1">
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
<?php endif;?>

<?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>
  <?php if($data_2_f === '0'): //Menu?>
    <div class="row">
    <div class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-heading">
      <strong>
      <span class="glyphicon-panel glyphicon-th"></span>
      <span>Editar Menu.</span>
      </strong>
      <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>

    <form method="post" action="0-edit_data_adm?data=<?php echo (int)$data_i['id']?>&data_2=<?php echo $data_2_f?>&select=12">
      <table class="table">
        <td class="text-center" style="width: 2%;">
          <label for="data-1">No:</label>
          <input type="text" class="text-center form-control form-number" name="data-1" minlength="4" maxlength="6" value="<?php echo remove_junk($data_i['id']);?>" disabled>
        </td>
        <td class="text-center" style="width: 2%;">
          <label for="data-2">Orden:</label>
          <input type="text" class="text-center form-control form-number" name="data-2" minlength="4" maxlength="6" value="<?php echo remove_junk($data_i['menu_ord']);?>">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-3">Nombre:</label>
          <input type="text" class="text-center form-control" name="data-3" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['menu_name']);?>">
        </td>
        <td class="text-center" style="width: 1%;">
          <label for="data-4">Color:</label>
          <input type="color" name="data-4" value="<?php echo remove_junk($data_i['menu_style']);?>">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5">Color en texto:</label>
          <input type="text" class="text-center form-control form-number" name="data-5" minlength="4" maxlength="6" value="<?php echo remove_junk($data_i['menu_style']);?>" disabled>
        </td>
      </table>
      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-6">Hypervinculo:</label>
          <input type="text" class="text-center form-control" name="data-6" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['menu_href']);?>">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-7">Icono en Texto:</label>
          <input type="text" class="text-center form-control" name="data-7" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['menu_glyphicon']);?>">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-8">Departamento:</label>
          <input type="text" class="text-center form-control" name="data-8" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['menu_dept']);?>">
        </td>
      </table>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Detalle de Menu:</th></tr>
        <tr>
          <td align = "center">
            <textarea name="data-9" placeholder="detalle de Menu" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($data_i['menu_descript']);?></textarea>
          </td>
        </tr>
      </table>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 30%;">Vista y seleccion en ventanas:</th>
        </tr>
        <tr>
        <td class="text-center" style="width: 20%;">
          <?php if($data_i['active'] === '0'):?>
          <br>
          <input type="radio" name="data-10" value="1">Activo
          <br>
          <input type="radio" name="data-10" value="0" checked>Oculto
          <?php endif;?>
          <?php if($data_i['active'] === '1'):?>
          <br>
          <input type="radio" name="data-10" value="1" checked>Activo
          <br>
          <input type="radio" name="data-10" value="0">Oculto
          <?php endif;?>
        </td>
        </tr>
      </table>
      <table class="table"> <?php //Tabla Separador Actas Entrega ?>
        <tr><th class="text-center">Sub Menu:</th></tr>
        </table>
        </tr>
      </table>

      <?php //Actas de Entrega ?>
      <table class="table table-bordered table-striped">
        <thead>
        <tr>
        <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 1%;">No Orden:</th>
          <th class="text-center" style="width: 1%;">Color:</th>
          <th class="text-center" style="width: 10%;">Color Texto:</th>

          <th class="text-center" style="width: 10%;">Nombre:</th>
          <th class="text-center" style="width: 10%;">link:</th>
          <th class="text-center" style="width: 20%;">Descripcion:</th>
          <th class="text-center" style="width: 5%;">Depto. Habilitado:</th>
          <th class="text-center" style="width: 1%;">Acciones:</th>
        </tr>
        </thead>
        <tbody>
        <?php 
        $submenu        = count_submenu((int)$_GET['data']);
        $sub_menu_edit  = menu_view_3((int)$_GET['data']);
        foreach ($submenu as $cont):
        $cont_data = remove_junk($cont['COUNT(*)']);
        endforeach;
        if($cont_data > 0){
        $n =  1;
        foreach ($sub_menu_edit as $val):
        ?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_ord']);?></td>
          <td class="text-center"><input disabled type="color" value="<?php echo remove_junk($val['menu_style']);?>"></td>
          <td class="text-center"><?php echo remove_junk($val['menu_style']);?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_name']);?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_href']);?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_descript']);?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_dept']);?></td>

          <td class="text-center">
          <a href="X=<?php echo (int)$val['id'];?>&data_2=0&select=<?php echo (int)$_GET['select'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
          <span class="glyphicon-btn-s glyphicon-pencil"></span>
          </a>
          </td>

        <?php if($sup_rev['solu_ent'] === '1'):?>
          <td class="text-center">
          <?php foreach ($blbuc as $val_2): ?>
            <?php if(remove_junk($val['id']) === remove_junk($val_2['id'])):?> 
              <a href="10-edit_format_assign?id=<?php echo (int)$_GET['id'];?>&delivery=<?php echo (int)$val['id'];?>" class="btn btn-danger btn-xs"  title="Cancelar" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-remove-circle"></span>
              </a>
            <?php endif;?>
            <?php if(remove_junk($val['id']) <> remove_junk($val_2['id'])):?> 
              <a href="10-view_format_assign.php?id=<?php echo (int)$_GET['id'];?>&delivery=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="ver" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-search"></span>
              </a>
            <?php endif;?>

            <a href="10-entrega_formato_abn?sef=<?php echo (int)$_GET['id'];?>&form=<?php echo (int)$val['format_entr'];?>&delivery=<?php echo (int)$val['id'];?>" class="btn btn-danger btn-xs"  title="Reporte Anomalia" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-minus"></span>
            </a>

          <?php endforeach;?>
          </td>
        <?php endif;?>


        <?php if($sup_rev['solu_ent'] === '6'):?>
          <td class="text-center">
          <?php foreach ($blbuc as $val_2): ?>
            <?php if(remove_junk($val['id']) === remove_junk($val_2['id'])):?> 
              <a href="10-edit_format_assign?id=<?php echo (int)$_GET['id'];?>&delivery=<?php echo (int)$val['id'];?>" class="btn btn-danger btn-xs"  title="Cancelar" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-remove-circle"></span>
              </a>
            <?php endif;?>
            <?php if(remove_junk($val['id']) <> remove_junk($val_2['id'])):?> 
              <a href="10-view_format_assign.php?id=<?php echo (int)$_GET['id'];?>&delivery=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="ver" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-search"></span>
              </a>
            <?php endif;?>

            <a href="10-entrega_formato_abn?sef=<?php echo (int)$_GET['id'];?>&form=<?php echo (int)$val['format_entr'];?>&delivery=<?php echo (int)$val['id'];?>" class="btn btn-danger btn-xs"  title="Reporte Anomalia" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-minus"></span>
            </a>

          <?php endforeach;?>
          </td>
        <?php endif;?>


        <?php endforeach;?>		

        <?php }else{ ?>
          <tr>
          <td colspan="13" align="center"><strong>Sin Sub-menu</strong></td>
          </tr>
        <?php } ?>
        </tbody>
      </table> 

  <?php endif;?>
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

    <form method="post" action="0-edit_data_adm?data=<?php echo (int)$data_i['id']?>&data_2=<?php echo $data_2_f?>">
      <table class="table">
        <td class="text-center" style="width: 1%;">
          <label for="data-1">Identificador:</label>
          <input type="text" class="text-center form-control form-number" name="data-1" minlength="4" maxlength="6" value="<?php echo remove_junk($data_i['id']);?>" disabled>
        </td>
        <td class="text-center" style="width: 20%;">
          <label for="data-2">Nombre:</label>
          <input type="text" class="text-center form-control" name="data-2" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['format_name']);?>">
        </td>
        <td class="text-center" style="width: 20%;">
          <label for="data-3">Costo (editar sin el signo de pesos o coma):</label>
          <input type="text" class="text-center form-control form-number" name="data-3" minlength="0" maxlength="30" value="<?php echo remove_junk($data_i['format_pre']);?>">
        </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Descripción:</th></tr>
        <tr>
        <td align = "center">
        <p><span id="counted"></span></p>
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-4" placeholder="Descripción de formatos." rows="2" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($data_i['format_desc']);?></textarea>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr>
          <th class="text-center" style="width: 30%;">Vista y seleccion en ventanas:</th>
        </tr>
        <tr>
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
  <?php if($data_2_f === '4'): //Status?>
    <div class="row">
    <div class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-heading">
      <strong>
      <span class="glyphicon-panel glyphicon-th"></span>
      <span>Editar Status Format.</span>
      </strong>
      <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>

    <form method="post" action="0-edit_data_adm?data=<?php echo (int)$data_i['id']?>&data_2=<?php echo $data_2_f?>">
      <table class="table">
        <td class="text-center" style="width: 1%;">
          <label for="data-1">Identificador:</label>
          <input type="text" class="text-center form-control form-number" name="data-1" minlength="4" maxlength="6" value="<?php echo remove_junk($data_i['id']);?>" disabled>
        </td>
        <td class="text-center" style="width: 20%;">
          <label for="data-2">Nombre:</label>
          <input type="text" class="text-center form-control" name="data-2" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['name_tipo']);?>">
        </td>
        <td class="text-center" style="width: 1%;">
          <label for="data-3">Color:</label>
          <input type="color" name="data-3" value="<?php echo remove_junk($data_i['color_type']);?>">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-3">Color en texto:</label>
          <input type="text" class="text-center form-control form-number" name="data-x" minlength="4" maxlength="6" value="<?php echo remove_junk($data_i['color_type']);?>" disabled>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-3">Label:</label>
          <input type="text" class="text-center form-control form-number" name="data-4" minlength="4" maxlength="6" value="<?php echo remove_junk($data_i['label_type']);?>">
        </td>
      </table>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 30%;">Vista y seleccion en ventanas:</th>
        </tr>
        <tr>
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
      <table class="table">
        <tr>
        <th class="text-center" style="width: 30%;">Tabla: rc_status_format:</th>
        </tr>
        <tr>
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
              <th class="text-center" style="width: 1%;">No.:</th>
              <th class="text-center" style="width: 5%;">Nombre:</th>
              <th class="text-center" style="width: 5%;">Tipo:</th>
              <th class="text-center" style="width: 5%;">Nulo:</th>
              <th class="text-center" style="width: 20%;">Descripcion:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($prueba as $pru):?>
              <tr>
              <td class="text-center"> <?php echo count_id(); ?></td>
              <td class="text-center"> <?php echo remove_junk($pru['Field']); ?></td>
              <td class="text-center"> <?php echo remove_junk($pru['Type']); ?></td>
              <td class="text-center"> <?php echo remove_junk($pru['Null']); ?></td>
              <td class="text-center"> <?php echo remove_junk($pru['Comment']); ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>  
        </tr>
      </table>
  <?php endif;?>
<?php endif;?>

<?php $prueba = prueba() //Archivo 10-Alma.php?>


<table class="table">
  <td>
    <div id="botton-right">
    <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    <button type="submit" name="0-edit_data_adm?data=<?php echo (int)$data_i['id']?>&data_2=<?php echo $data_2_f?>&select=<?php echo (int)$_GET['select']?>" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
    </div>
  </td> 
</table>
</form>

</div>
</div>
</div>

<?php include_once('layouts/footer.php'); ?>