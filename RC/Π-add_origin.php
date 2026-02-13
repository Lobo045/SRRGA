<?php
  $page_title = 'Agregar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Π-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>

<?php 
  // Acceso
    //if ($area === '1')  //Sistemas
    //{
    //echo'';
    //}
    //elseif ($area <> '1')
    //{
      //$session->msg('d','No cuenta con el permiso para esta pagina.');
      //redirect('home',false);
    //}
?>

<?php
  if(isset($_POST['Π-add_origin'])){
  $req_fields = array('data-2');
  validate_fields($req_fields);
  
  if(empty($errors)){
    include_once('Π-b-data.php');
    $data_1   = remove_junk($db->escape($_POST['data-1']));//Presentación
    $data_2   = encri_d_form(remove_junk($db->escape($_POST['data-2'])));//origebn
    $record   = encri_d_form(date("dmYgis"));
    $date     = make_date();
    if($data_1 === NULL) {$summit = 'N/A';}
    if($data_1 === "0") {$summit = 'N/A';}
    if($data_1 === "1") {$summit = 'Del';}
    if($data_1 === "2") {$summit = 'De la';}
    if($data_1 === "3") {$summit = 'En la';}
    $tactive = 'Activo';
    $query    = "INSERT INTO pi_origin (";
    $query    .="list,submitted,dep_name,dept,record,us_add,active,first_mov,last_mov";
    $query    .=") VALUES (";
    $query    .="'{$data_letter}','{$data_1}','{$data_2}','{$area}','{$record}','{$usdata}','1','{$date}','{$date}'";
    $query    .=")";  
    if($db->query($query)){
      $log = log_dep_Π('0','1',encri_d_form('Se Agrega Origen '.$summit.' '.decri_d_form($data_2).' - '.$tactive.'.'),$usdata,$area,$date,$date,'1',$record);
    $session->msg('s',"Origen Agregado Correctamente");
    redirect('Π-control_origin', false);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('Π-control_origin', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Π-control_origin',false);
   }
 }
?>

<div class="row"> <?PHP//class="col-md-12"?>
  <div class="col-md-12"> <?PHP//class="col-md-12"?>
    <div class="panel panel-default"> <?PHP//class="panel panel-default"?>
      <div class="panel-format-neutral clearfix"> <?PHP//class="panel-format-neutral clearfix"?>
        <strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Agregar Origen</span></strong>
        <div class="pull-right"><?PHP//class="pull-right"?>
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>                  <?PHP//class="pull-right"?>
      </div>                                      <?PHP//class="panel-format-neutral clearfix"?>
        <form method="post" action="Π-add_origin">
          <table class="table">
          <?PHP
            //<td class="text-center" style="width: 10%;">
            //  <label for="data-1">Presentación:</label>
            //  <select class="form-control" name="data-1" title="Presentación que sera mostrado en los Oficios para la Origen (Oficio entregado 'en la' Dirección Estatal)" data-toggle="tooltip">
            //  <option value="">Seleccionar</option>
            //  <option value="0">N/A</option>
            //  <option value="1">Del</option>
            //  <option value="2">De la</option>
            //  <option value="3">En la</option>
            //  </select>
            //</td>
          ?>

            <td class="text-center" style="width: 50%;">
              <label for="data-2">Nombre de la Origen:</label>
              <input type="text" class="text-center form-control" name="data-2" minlength="0" maxlength="100" autocomplete="off">
            </td>
          </table>

          <table class="table">
            <td>
              <div id="botton-right">
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                <button type="submit" name="Π-add_origin" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
              </div>
            </td> 
          </table>
        </form>
    </div>                            <?PHP//class="panel panel-default"?>
  </div>                  <?PHP//class="col-md-12"?>
</div>            <?PHP//class="col-md-12"?>


<?php include_once('layouts/footer.php'); ?>
