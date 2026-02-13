<?php
  $page_title = 'Agregar Sub-Menu';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);
  $user         = current_user();
  $usadd        = remove_junk(ucfirst($user['id']));
  $areas        = find_allactive('user_area');
  $level        = find_allactive('user_enc');
  $data_menu    = (int)$_GET['menu'];
  $data_depto   = $_GET['depto'];
  $data_i_2     = find_by_id('0_table_menu',(int)$_GET['menu']);
?>

<?php
  if(isset($_POST['0-add_submenu'])){
  $req_fields = array('data-2','data-3','data-4','data-6','data-9');
  validate_fields($req_fields);
  
  if(empty($errors)){
    $data_1   = remove_junk($db->escape($_POST['data-1']));//ID
    $data_2   = remove_junk($db->escape($_POST['data-2']));//Orden
    $data_3   = remove_junk($db->escape($_POST['data-3']));//Nombre
    $data_4   = remove_junk($db->escape($_POST['data-4']));//Color
    $data_6   = remove_junk($db->escape($_POST['data-6']));//Hypervinculo
    $data_8   = remove_junk($data_i_2['menu_dept']);//Departamento
    $data_9   = remove_junk($db->escape($_POST['data-9']));//Detalle
    $data_10  = remove_junk($db->escape($_POST['data-10']));//Activo
    $data_11   = remove_junk($data_i_2['menu_level']);//Nivel
    $date     = make_date();
    $query    = "INSERT INTO 0_table_submenu (";
    $query  .=" menu_id,menu_ord,menu_name,menu_href,menu_style,menu_descript,menu_dept,menu_level,active,us_add,last_mov";
    $query    .=") VALUES (";
    $query    .="'{$data_menu}','{$data_2}','{$data_3}','{$data_6}','{$data_4}','{$data_9}','{$data_8}','{$data_11}','{$data_10}','{$usadd}','{$date}'";
    $query    .=")";  
    if($db->query($query)){
    //$berry2 = log_sol('Digitalizacion',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
    $session->msg('s',"Registro de sub menu Agregado Correctamente");
    redirect('0-edit_menu?menu='.$data_menu.'&depto='.$data_depto.'', false);
    } else {
    $session->msg('d',' Lo siento, Registro falló.');
    redirect('0-edit_menu?menu='.$data_menu.'&depto='.$data_depto.'', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('0-edit_menu?menu='.$data_menu.'&depto='.$data_depto.'',false);
   }
 }
?>


<div class="row"> <?PHP//class="col-md-12"?>
  <div class="col-md-12"> <?PHP//class="col-md-12"?>
    <div class="panel panel-default"> <?PHP//class="panel panel-default"?>
      <div class="panel-format-neutral clearfix"> <?PHP//class="panel-format-neutral clearfix"?>
        <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Agregar de menu</span></strong>
        <div class="pull-right"><?PHP//class="pull-right"?>
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>                  <?PHP//class="pull-right"?>
      </div>                                      <?PHP//class="panel-format-neutral clearfix"?>

     
          <form method="post" action="0-add_submenu?menu=<?php echo remove_junk($data_menu);?>&depto=<?php echo remove_junk($data_depto);?>">
            <table class="table">
              <td class="text-center" style="width: 2%;">
                <label for="data-2">Orden:</label>
                <input type="text" class="text-center form-control form-number" name="data-2" minlength="1" maxlength="6" value="0">
              </td>
              <td class="text-center" style="width: 10%;">
                <label for="data-3">Nombre:</label>
                <input type="text" class="text-center form-control" name="data-3" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['menu_name']);?>">
              </td>
              <td class="text-center" style="width: 5%;">
                <label for="data-4">Color:</label>
                <input type="color" name="data-4" value="#c0c0c0">
              </td>
            </table>

            <table class="table">
              <td class="text-center" style="width: 10%;">
                <label for="data-6">Hypervinculo:</label>
                <input type="text" class="text-center form-control" name="data-6" minlength="0" maxlength="60" value="<?php echo remove_junk($data_i['menu_href']);?>">
              </td>
            </table>

            <table class="table">
              <tr><th class="text-center" style="width: 30%;">Detalle de Menu:</th></tr>
              <tr>
                <td align = "center">
                  <textarea name="data-9" placeholder="Descripción de menu" rows="2" cols="130" maxlength="300" required><?php echo remove_junk($data_i['menu_descript']);?></textarea>
                </td>
              </tr>
            </table>

            <table class="table">
              <tr>
                <th class="text-center" style="width: 30%;">Vista y seleccion en ventanas:</th>
              </tr>
              <tr>
                <td class="text-center" style="width: 20%;">
                  <br>
                  <input type="radio" name="data-10" value="1" required>Activo
                  <br>
                  <input type="radio" name="data-10" value="0">Oculto
                </td>
              </tr>
            </table>

            <table class="table">
              <td>
                <div id="botton-right">
                  <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                  <button type="submit" name="0-add_submenu" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
                </div>
              </td> 
            </table>
          </form>


    </div>                            <?PHP//class="panel panel-default"?>
  </div>                  <?PHP//class="col-md-12"?>
</div>            <?PHP//class="col-md-12"?>

<?php include_once('layouts/footer.php'); ?>
