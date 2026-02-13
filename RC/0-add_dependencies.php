<?php
  $page_title = 'Agregar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);
  $user         = current_user();
  $area  = remove_junk(ucfirst($user['user_dept']));
  $usadd        = remove_junk(ucfirst($user['id']));
?>

<?php 
  // Acceso
    if ($area === '1')  //Sistemas
    {
    echo'';
    }
    elseif ($area <> '1')
    {
      $session->msg('d','No cuenta con el permiso para esta pagina.');
      redirect('home',false);
    }
?>

<?php
  if(isset($_POST['0-add_dependencies'])){
  $req_fields = array('data-1','data-2');
  validate_fields($req_fields);
  
  if(empty($errors)){
    $data_1   = remove_junk($db->escape($_POST['data-1']));//Presentación
    $data_2   = remove_junk($db->escape($_POST['data-2']));//Dependencia
    $date     = make_date();
    $query    = "INSERT INTO d_dependencies (";
    $query    .="submitted,dep_name,us_add,active,first_mov,last_mov";
    $query    .=") VALUES (";
    $query    .="'{$data_1}','{$data_2}','{$usadd}','1','{$date}','{$date}'";
    $query    .=")";  
    if($db->query($query)){
    //$berry2 = log_sol('Digitalizacion',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
    $session->msg('s',"Dependencia Agregado Correctamente");
    redirect('0-control_dependencies', false);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('0-control_dependencies', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('0-control_dependencies',false);
   }
 }
?>

<div class="row"> <?PHP//class="col-md-12"?>
  <div class="col-md-12"> <?PHP//class="col-md-12"?>
    <div class="panel panel-default"> <?PHP//class="panel panel-default"?>
      <div class="panel-format-neutral clearfix"> <?PHP//class="panel-format-neutral clearfix"?>
        <strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Agregar Dependencia</span></strong>
        <div class="pull-right"><?PHP//class="pull-right"?>
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>                  <?PHP//class="pull-right"?>
      </div>                                      <?PHP//class="panel-format-neutral clearfix"?>
        <form method="post" action="0-add_dependencies">
          <table class="table">
            <td class="text-center" style="width: 10%;">
              <label for="data-1">Presentación:</label>
              <select class="form-control" name="data-1" title="Presentación que sera mostrado en los Oficios para la dependencia (Oficio entregado 'en la' Dirección Estatal)" data-toggle="tooltip">
              <option value="">Seleccionar</option>
              <option value="0">N/A</option>
              <option value="1">Del</option>
              <option value="2">De la</option>
              <option value="3">En la</option>
              </select>
            </td>

            <td class="text-center" style="width: 50%;">
              <label for="data-2">Nombre de la Dependencia:</label>
              <input type="text" class="text-center form-control" name="data-2" minlength="0" maxlength="100" value="<?php echo remove_junk($data_i['menu_name']);?>">
            </td>
          </table>

          <table class="table">
            <td>
              <div id="botton-right">
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                <button type="submit" name="0-add_dependencies" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
              </div>
            </td> 
          </table>
        </form>
    </div>                            <?PHP//class="panel panel-default"?>
  </div>                  <?PHP//class="col-md-12"?>
</div>            <?PHP//class="col-md-12"?>


<?php include_once('layouts/footer.php'); ?>
