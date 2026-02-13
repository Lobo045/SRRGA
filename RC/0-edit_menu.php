<?php
  $page_title = 'Editar Menu';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);
  $user         = current_user();
  $usmod        = remove_junk(ucfirst($user['id']));
  $areas        = find_all_area('user_area');
  $level        = find_allactive('user_enc');
  $data_i       = find_by_id('0_table_menu',(int)$_GET['menu']);
  $data_menu    = (int)$_GET['menu'];
  $data_depto   = $_GET['depto'];
?>

<?php
  if(isset($_POST['0-edit_menu'])){
    $req_fields = array('data-2','data-3','data-4','data-6','data-8','data-9','data-10');
    validate_fields($req_fields);
    if(empty($errors))
    {
      $data_1     = remove_junk($db->escape($_POST['data-1']));//ID
      $data_2     = remove_junk($db->escape($_POST['data-2']));//Orden
      $data_3     = remove_junk($db->escape($_POST['data-3']));//Nombre
      $data_4     = remove_junk($db->escape($_POST['data-4']));//Color
      $data_5     = remove_junk($db->escape($_POST['data-5']));//Color Texto XX
      $data_6     = remove_junk($db->escape($_POST['data-6']));//Hypervinculo
      $data_7     = remove_junk($db->escape($_POST['data-7']));//Icono en Texto
      $data_8     = remove_junk($db->escape($_POST['data-8']));//Departamento
      $data_9     = remove_junk($db->escape($_POST['data-9']));//Detalle
      $data_10    = remove_junk($db->escape($_POST['data-10']));//Activo
      $data_11    = remove_junk($db->escape($_POST['data-11']));//Nivel
      $date       = make_date();
      $query      = "UPDATE 0_table_menu SET";
      $query     .=" menu_ord='{$data_2}',menu_name='{$data_3}',menu_href='{$data_6}',menu_style='{$data_4}',menu_glyphicon='{$data_7}',menu_descript='{$data_9}',menu_dept='{$data_8}',menu_level='{$data_11}',active='{$data_10}',us_mod='{$usmod}',last_mov='{$date}'";
      $query     .=" WHERE id ='{$data_i['id']}'";
      $result     = $db->query($query);
        if($result && $db->affected_rows() === 1){
          $session->msg('s',"Menu editado.");
          redirect('0-control_menu?depto='.$data_depto.'', false);
        } else {
          $session->msg('d','El menu no se puede editar.');
          redirect('0-edit_menu?menu='.$data_menu.'&depto='.$data_depto.'', false);
        }
    } 
    else{
      $session->msg("d", $errors);
      redirect('home', false);
    }
  }
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
  <?php echo display_msg($msg); ?>
  </div>
</div>


<div class="row">
    <div class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-heading">
      <strong>
      <span class="glyphicon-panel glyphicon-th"></span>
      <span>Editar Menu.</span>
      </strong>
      <div class="pull-right">
        <a href="0-control_menu?depto=<?php echo $data_depto?>" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control Menu</a>
      </div>
    </div>

    <form method="post" action="0-edit_menu?menu=<?php echo $data_menu?>&depto=<?php echo $data_depto?>" class="clearfix">
      <table class="table">
        <td class="text-center" style="width: 2%;">
          <label for="data-1">No:</label>
          <p class="form-view"><?php echo remove_junk($data_i['id']);?></p>
        </td>
        <td class="text-center" style="width: 2%;">
          <label for="data-2">Orden:</label>
          <input type="text" class="text-center form-control form-number" name="data-2" minlength="0" maxlength="3" value="<?php echo remove_junk($data_i['menu_ord']);?>">
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-3">Nombre:</label>
          <input type="text" class="text-center form-control" name="data-3" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['menu_name']);?>">
        </td>
        <td class="text-center" style="width: 5%;">
        <label for="data-4">Elija el Color:</label>
        <p class="form-view"><input type="color" name="data-4" value="<?php echo remove_junk($data_i['menu_style']);?>"></p>
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="data-5">Color en texto:</label>
          <p class="form-view"><?php echo remove_junk($data_i['menu_style']);?></p>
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
          <select class="form-control" name="data-8">
          <option value="">Seleccionar</option>
          <?php foreach ($areas as $area ):?>
          <option value="<?php echo $area['area_asig'];?>" <?php if($data_i['menu_dept'] === $area['id']): echo "selected"; endif; ?>>
          <?php echo ucwords($area['area_name']);?></option>
          <?php endforeach;?>
          </select>
        </td>

        <td class="text-center" style="width: 10%;">
            <label for="data-11">Nivel de Menu:</label>
            <select class="form-control" name="data-11">
            <option value="">Seleccionar</option>
            <?php foreach ($level as $lvl):?>
            <option value="<?php echo $lvl['id'];?>" <?php if($data_i['menu_level'] === $lvl['id']): echo "selected"; endif; ?>>
            <?php echo ucwords($lvl['enc_name']);?></option>
            <?php endforeach;?>
            </select>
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
          <th class="text-center" style="width: 30%;" colspan = "3">Vista y seleccion en ventanas:</th>
        </tr>
        <tr>
        <td class="text-center" style="width: 30%;">
        </td>
        <td class="text-center" style="width: 10%;">
          <p class="form-view">
            <?php if($data_i['active'] === '0'):?>
            <input type="radio" name="data-10" value="1">Activo
            <br>
            <input type="radio" name="data-10" value="0" checked>Oculto
            <?php endif;?>
            <?php if($data_i['active'] === '1'):?>
            <input type="radio" name="data-10" value="1" checked>Activo
            <br>
            <input type="radio" name="data-10" value="0">Oculto
            <?php endif;?>
          </p>
        </td>
        <td class="text-center" style="width: 30%;">
        </td>
        </tr>
      </table>
      <table class="table"> <?php //Tabla Separador Actas Entrega ?>
        <tr><th class="text-center">Sub Menu:</th></tr>
        </table>
        </tr>
      </table>

      <?php //Actas de Entrega ?>
      <table class="table">
        <td class="text-center"><a href="0-add_submenu?menu=<?php echo $data_menu?>&depto=<?php echo $data_depto?>" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Sub Menu</a></td>
      </table>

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
            <th class="text-center" style="width: 5%;">Nivel:</th>
            <th class="text-center" style="width: 5%;">Vista:</th>
            <th class="text-center" style="width: 1%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php 
            $submenu        = count_submenu((int)$_GET['menu']);
            $sub_menu_edit  = menu_view_3((int)$_GET['menu']);
            foreach ($submenu as $cont):
            $cont_data = remove_junk($cont['COUNT(*)']);
            endforeach;
            if($cont_data >= 0){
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
            <?php $dept = remove_junk($val['menu_dept']); $data_dept = find_by_id('user_area',$dept); ?>
            <td class="text-center"><?php echo remove_junk($data_dept['area_name']);?></td>
            <?php $level = remove_junk($val['menu_level']); $data_level = find_by_id('user_enc',$level); ?>
            <td class="text-center"><?php echo remove_junk($data_level['enc_name']);?></td>
            <td class="text-center">
            <?php if($val['active'] === '1'): ?>
            <span class="label label-success"><?php echo "Activo"; ?></span>
            <?php else: ?>
            <span class="label label-danger"><?php echo "Inactivo"; ?></span>
            <?php endif;?>
          </td>
          <td class="text-center">
            <a href="0-edit_sub_menu?menu=<?php echo (int)$_GET['menu'];?>&submenu=<?php echo (int)$val['id'];?>&depto=<?php echo $data_depto;?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-pencil"></span>
            </a>
          </td>
          <?php endforeach;?>		

          <?php }else{ ?>
            <tr>
            <td colspan="13" align="center"><strong>Sin Sub-menu</strong></td>
            </tr>
          <?php } ?>
        </tbody>
      </table> 

      <table class="table">
        <td>
          <div id="botton-right">
            <a href="0-control_menu?depto=<?php echo $data_depto?>" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control Menu</a>
          <button class="btn btn-upgrade" type="submit" name="0-edit_menu"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
          </div>
        </td> 
      </table>
    </form>

</div>
</div>
</div>

<div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-format-neutral clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-inbox"></span>
      <span>Iconos:</span>
      </strong>
        <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>
      </div>
<div class="panel-body"><?PHP //div panel body?>
  <div class="bs-glyphicons"> <?PHP //class="bs-glyphicons?> 

 <!-- Tab links -->
 <div class="tab">
      <button class="tablinks" onclick="opentab(event, '1-5')">Lista de 1 a 5</button>
      <button class="tablinks" onclick="opentab(event, '6-10')">Lista de 6 a 10</button>
      <button class="tablinks" onclick="opentab(event, '11-15')">Lista de 11 a 15</button>
      <button class="tablinks" onclick="opentab(event, '16-20')">Lista de 16 a 20</button>
    </div>

  <!-- Tab content -->
  <div id="1-5" class="tabcontent"><!-- Tab 1 -->
    <table class="table table-bordered table-striped">
      <thead>
        </tr>
          <th class="text-center" style="width: 5%;">Lista 1</th>
          <th class="text-center" style="width: 5%;">Lista 2</th>
          <th class="text-center" style="width: 5%;">Lista 3</th>
          <th class="text-center" style="width: 5%;">Lista 4</th>
          <th class="text-center" style="width: 5%;">Lista 5</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-asterisk" aria-hidden="true"></span> 
                <span class="glyphicon-class">glyphicon-asterisk</span> 
              </li>
              <li> 
                <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-plus</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-euro" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-euro</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-eur" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-eur</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-minus" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-minus</span>
              </li>
              <li> 
                <span class="glyphicon glyphicon-cloud" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-cloud</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-envelope" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-envelope</span>
              </li>
              <li> 
                <span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-pencil</span>
              </li>
              <li> 
                <span class="glyphicon glyphicon-glass" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-glass</span> 
              </li> 
              <li> 
                <span class="glyphicon glyphicon-music" aria-hidden="true"></span> 
                <span class="glyphicon-class">glyphicon-music</span> 
              </li> 
              <li> 
                <span class="glyphicon glyphicon-search" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-search</span> 
              </li> 
              <li> 
                <span class="glyphicon glyphicon-heart" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-heart</span> 
              </li>
              <li> 
                <span class="glyphicon glyphicon-star" aria-hidden="true"></span> 
                <span class="glyphicon-class">glyphicon-star</span> 
              </li> 
              <li> 
                <span class="glyphicon glyphicon-star-empty" aria-hidden="true"></span> 
                <span class="glyphicon-class">glyphicon-star-empty</span> 
              </li>
              <li> 
                <span class="glyphicon glyphicon-user" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-user</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li> 
                <span class="glyphicon glyphicon-film" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-film</span>
              </li>
              <li> 
                <span class="glyphicon glyphicon-th-large" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-th-large</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-th" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-th</span>
              </li> 
              <li> 
                <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-th-list</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-ok" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-ok</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-remove" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-remove</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-zoom-in" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-zoom-in</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-zoom-out" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-zoom-out</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-off</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-signal" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-signal</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-cog</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-trash</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-home" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-home</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-file" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-file</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-time" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-time</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-road" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-road</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-download-alt" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-download-alt</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-download" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-download</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-upload" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-upload</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-inbox" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-inbox</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-play-circle" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-play-circle</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-repeat" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-repeat</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-refresh" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-refresh</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-list-alt</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-lock" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-lock</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-flag" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-flag</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-headphones" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-headphones</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-volume-off" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-volume-off</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-volume-down" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-volume-down</span> 
              </li>
              <li>
                <span class="glyphicon glyphicon-volume-up" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-volume-up</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-qrcode" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-qrcode</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-barcode" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-barcode</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-tag" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-tag</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-tags" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-tags</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-book" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-book</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-bookmark" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-bookmark</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-print</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-camera" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-camera</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-font" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-font</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-bold" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-bold</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-italic" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-italic</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-text-height" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-text-height</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-text-width" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-text-width</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-align-left" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-align-left</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-align-center" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-align-center</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-align-right" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-align-right</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-align-justify" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-align-justify</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-list" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-list</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-indent-left" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-indent-left</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-indent-right" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-indent-right</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-facetime-video" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-facetime-video</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-picture" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-picture</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-map-marker" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-map-marker</span>
              </li>
              <li> 
                <span class="glyphicon glyphicon-adjust" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-adjust</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-tint" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-tint</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-edit</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-share" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-share</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-check</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-move" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-move</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-step-backward" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-step-backward</span>
              </li>
            </ul>
          </td>
        </tr>
      </tbody>
    </table>
  </div><!-- Tab 1 -->

  <div id="6-10" class="tabcontent"><!-- Tab 2 -->
    <table class="table table-bordered table-striped">
      <thead>
        </tr>
          <th class="text-center" style="width: 5%;">Lista 6</th>
          <th class="text-center" style="width: 5%;">Lista 7</th>
          <th class="text-center" style="width: 5%;">Lista 8</th>
          <th class="text-center" style="width: 5%;">Lista 9</th>
          <th class="text-center" style="width: 5%;">Lista 10</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-fast-backward" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-fast-backward</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-backward" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-backward</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-play" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-play</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-pause" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-pause</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-stop" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-stop</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-forward" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-forward</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-fast-forward" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-fast-forward</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-step-forward" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-step-forward</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-eject" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-eject</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-chevron-left</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-chevron-right</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-plus-sign" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-plus-sign</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-minus-sign" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-minus-sign</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-remove-sign</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-ok-sign" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-ok-sign</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-question-sign" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-question-sign</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-info-sign</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-screenshot" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-screenshot</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-remove-circle" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-remove-circle</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-ok-circle" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-ok-circle</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-ban-circle" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-ban-circle</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-arrow-left" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-arrow-left</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-arrow-right" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-arrow-right</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-arrow-up" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-arrow-up</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-arrow-down" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-arrow-down</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-share-alt" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-share-alt</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-resize-full" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-resize-full</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-resize-small" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-resize-small</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-exclamation-sign</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-gift" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-gift</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-leaf" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-leaf</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-fire" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-fire</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-eye-open</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-eye-close</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-warning-sign" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-warning-sign</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-plane" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-plane</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-calendar</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-random" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-random</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-comment" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-comment</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-magnet" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-magnet</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-chevron-up" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-chevron-up</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-chevron-down" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-chevron-down</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-retweet" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-retweet</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-shopping-cart" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-shopping-cart</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-folder-close" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-folder-close</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-folder-open" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-folder-open</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-resize-vertical" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-resize-vertical</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-resize-horizontal" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-resize-horizontal</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-hdd" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-hdd</span>
              </li>
              <li> 
                <span class="glyphicon glyphicon-bullhorn" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-bullhorn</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-bell" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-bell</span> 
              </li>
              <li>
                <span class="glyphicon glyphicon-certificate" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-certificate</span> 
              </li>
              <li>
                <span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-thumbs-up</span> 
              </li>
              <li>
                <span class="glyphicon glyphicon-thumbs-down" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-thumbs-down</span> 
              </li>
              <li>
                <span class="glyphicon glyphicon-hand-right" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-hand-right</span> 
              </li>
              <li>
                <span class="glyphicon glyphicon-hand-left" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-hand-left</span> 
              </li>
              <li>
                <span class="glyphicon glyphicon-hand-up" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-hand-up</span> 
              </li>
              <li>
                <span class="glyphicon glyphicon-hand-down" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-hand-down</span> 
              </li>
              <li>
                <span class="glyphicon glyphicon-circle-arrow-right" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-circle-arrow-right</span> 
              </li>
              <li>
                <span class="glyphicon glyphicon-circle-arrow-left" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-circle-arrow-left</span> 
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-circle-arrow-up" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-circle-arrow-up</span> 
              </li>
              <li>
                <span class="glyphicon glyphicon-circle-arrow-down" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-circle-arrow-down</span> 
              </li>
              <li>
                <span class="glyphicon glyphicon-globe" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-globe</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-wrench" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-wrench</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-tasks" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-tasks</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-filter" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-filter</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-briefcase" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-briefcase</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-fullscreen</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-dashboard" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-dashboard</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-paperclip" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-paperclip</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-heart-empty" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-heart-empty</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-link" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-link</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-phone" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-phone</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-pushpin" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-pushpin</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-usd" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-usd</span>
              </li>
            </ul>
          </td>
        </tr>
      </tbody>
    </table>
  </div><!-- Tab 2 -->

  <div id="11-15" class="tabcontent"><!-- Tab 3 -->
    <table class="table table-bordered table-striped">
      <thead>
        </tr>
          <th class="text-center" style="width: 7%;">Lista 11</th>
          <th class="text-center" style="width: 5%;">Lista 12</th>
          <th class="text-center" style="width: 5%;">Lista 13</th>
          <th class="text-center" style="width: 5%;">Lista 14</th>
          <th class="text-center" style="width: 5%;">Lista 15</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-gbp" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-gbp</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sort" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sort</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sort-by-alphabet" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sort-by-alphabet</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sort-by-alphabet-alt" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sort-by-alphabet-alt</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sort-by-order" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sort-by-order</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sort-by-order-alt" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sort-by-order-alt</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sort-by-attributes" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sort-by-attributes</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sort-by-attributes-alt" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sort-by-attributes-alt</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-unchecked" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-unchecked</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-expand" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-expand</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-collapse-down" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-collapse-down</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-collapse-up" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-collapse-up</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-log-in" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-log-in</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-flash" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-flash</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-log-out" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-log-out</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-new-window" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-new-window</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-record" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-record</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-save" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-save</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-open" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-open</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-saved" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-saved</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-import" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-import</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-export" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-export</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-send" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-send</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-floppy-disk</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-floppy-saved" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-floppy-saved</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-floppy-remove" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-floppy-remove</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-floppy-save" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-floppy-save</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-floppy-open" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-floppy-open</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-credit-card" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-credit-card</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-transfer" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-transfer</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-cutlery" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-cutlery</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-header" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-header</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-compressed" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-compressed</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-earphone" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-earphone</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-phone-alt" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-phone-alt</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-tower" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-tower</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-stats" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-stats</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sd-video" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sd-video</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-hd-video" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-hd-video</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-subtitles" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-subtitles</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sound-stereo" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sound-stereo</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sound-dolby" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sound-dolby</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sound-5-1" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sound-5-1</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sound-6-1" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sound-6-1</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sound-7-1" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sound-7-1</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-copyright-mark" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-copyright-mark</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-registration-mark" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-registration-mark</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-cloud-download" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-cloud-download</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-cloud-upload" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-cloud-upload</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-tree-conifer" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-tree-conifer</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-tree-deciduous" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-tree-deciduous</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-cd" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-cd</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-save-file" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-save-file</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-open-file" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-open-file</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-level-up" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-level-up</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-copy" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-copy</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-paste" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-paste</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-alert" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-alert</span>
              </li>
              <li> 
                <span class="glyphicon glyphicon-equalizer" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-equalizer</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-king" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-king</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-queen" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-queen</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-pawn" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-pawn</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-bishop" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-bishop</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-knight" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-knight</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-baby-formula" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-baby-formula</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-tent" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-tent</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-blackboard" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-blackboard</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-bed" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-bed</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-apple" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-apple</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-erase" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-erase</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-hourglass" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-hourglass</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-lamp" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-lamp</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-duplicate" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-duplicate</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-piggy-bank" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-piggy-bank</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-scissors" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-scissors</span>
              </li>
            </ul>
          </td>
        </tr>
      </tbody>
    </table>
  </div><!-- Tab 3 -->

  <div id="16-20" class="tabcontent"><!-- Tab 4 -->
    <table class="table table-bordered table-striped">
      <thead>
        </tr>
          <th class="text-center" style="width: 5%;">Lista 16</th>
          <th class="text-center" style="width: 5%;">Lista 17</th>
          <th class="text-center" style="width: 5%;">Lista 18</th>
          <th class="text-center" style="width: 5%;">Lista 19</th>
          <th class="text-center" style="width: 5%;">Lista 20</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-bitcoin" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-bitcoin</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-btc" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-btc</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-xbt" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-xbt</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-yen" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-yen</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-jpy" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-jpy</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-ruble" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-ruble</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-rub" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-rub</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-scale" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-scale</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-ice-lolly" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-ice-lolly</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-ice-lolly-tasted" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-ice-lolly-tasted</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-education" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-education</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-option-horizontal" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-option-horizontal</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-option-vertical" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-option-vertical</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-menu-hamburger" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-menu-hamburger</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-modal-window" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-modal-window</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-oil" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-oil</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-grain" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-grain</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sunglasses" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sunglasses</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-text-size" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-text-size</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-text-color" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-text-color</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-text-background" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-text-background</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-object-align-top" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-object-align-top</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-object-align-bottom" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-object-align-bottom</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-object-align-horizontal" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-object-align-horizontal</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-object-align-left" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-object-align-left</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-object-align-vertical" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-object-align-vertical</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-object-align-right" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-object-align-right</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-triangle-right" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-triangle-right</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-triangle-left" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-triangle-left</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-triangle-bottom" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-triangle-bottom</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-triangle-top" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-triangle-top</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-console" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-console</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-superscript" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-superscript</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-subscript" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-subscript</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-menu-left" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-menu-left</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-menu-right" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-menu-right</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-menu-down" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-menu-down</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-menu-up" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-menu-up</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="ch-icon ch-1" aria-hidden="true"></span> 
                <span class="glyphicon-class">Nuevo Icono 1</span> 
              </li>
              <li>
                <span class="ch-icon ch-2" aria-hidden="true"></span> 
                <span class="glyphicon-class">Nuevo Icono 2</span> 
              </li>
              <li>
                <span class="ch-icon ch-3" aria-hidden="true"></span> 
                <span class="glyphicon-class">Nuevo Icono 3</span> 
              </li>
              <li>
                <span class="ch-icon ch-4" aria-hidden="true"></span> 
                <span class="glyphicon-class">Nuevo Icono 4</span> 
              </li>
              <li>
                <span class="ch-icon ch-5" aria-hidden="true"></span> 
                <span class="glyphicon-class">Nuevo Icono 5</span> 
              </li>
              <li>
                <span class="ch-icon ch-6" aria-hidden="true"></span> 
                <span class="glyphicon-class">Nuevo Icono 6</span> 
              </li>
              <li>
                <span class="ch-icon ch-7" aria-hidden="true"></span> 
                <span class="glyphicon-class">Nuevo Icono 7</span> 
              </li>
              <li>
                <span class="ch-icon ch-8" aria-hidden="true"></span> 
                <span class="glyphicon-class">Nuevo Icono 8</span> 
              </li>
              <li>
                <span class="ch-icon ch-9" aria-hidden="true"></span> 
                <span class="glyphicon-class">Nuevo Icono 9</span> 
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
          </td>
        </tr>
      </tbody>
    </table>
  </div><!-- Tab 4 -->

  </div>                      <?PHP //class="bs-glyphicons?>
</div>                  <?PHP //div panel body?>

<?php include_once('layouts/footer.php'); ?>
