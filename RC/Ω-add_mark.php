<?php
  $page_title = 'Agregar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ω-a-data.php');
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
  if(isset($_POST['Ω-add_mark'])){
  $req_fields = array('data-01');
  validate_fields($req_fields);
  
  if(empty($errors)){
    include_once('Ω-b-data.php');
    $data_01  = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
    $record   = encri_d_form(date("dmYgis"));
    $date     = make_date();
    $tactive  = 'Activo';
    $query    = "INSERT INTO om_mark (";
    $query    .="list,mark_name,dept,record,us_add,active,first_mov,last_mov";
    $query    .=") VALUES (";
    $query    .="'{$data_letter}','{$data_01}','{$area}','{$record}','{$usdata}','1','{$date}','{$date}'";
    $query    .=")";  
    if($db->query($query)){
      $log = log_mark_Ω('0','1',encri_d_form('Se Agrega marca '.decri_d_form($data_01).' - '.$tactive.'.'),$usdata,$area,$date,$date,'1',$record);
    $session->msg('s',"Marca agregado Correctamente");
    redirect('Ω-control_mark', false);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('Ω-control_mark', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Ω-control_mark',false);
   }
 }
?>

<div class="row"> <?PHP//class="col-md-12"?>
  <div class="col-md-12"> <?PHP//class="col-md-12"?>
    <div class="panel panel-default"> <?PHP//class="panel panel-default"?>
      <div class="panel-format-neutral clearfix"> <?PHP//class="panel-format-neutral clearfix"?>
        <strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Agregar Marca</span></strong>
        <div class="pull-right"><?PHP//class="pull-right"?>
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>                  <?PHP//class="pull-right"?>
      </div>                                      <?PHP//class="panel-format-neutral clearfix"?>
        <form method="post" action="Ω-add_mark" autocomplete="off">
          <table class="table">
            <td class="text-center" style="width: 10%;"></td>
            <td class="text-center" style="width: 30%;">
              <label for="data-01">Nombre de la Marca:</label>
              <input type="text" class="text-center form-control" name="data-01" minlength="0" maxlength="100" autocomplete="off">
            </td>
            <td class="text-center" style="width: 10%;"></td>
          </table>

          <table class="table">
            <td>
              <div id="botton-right">
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                <button type="submit" name="Ω-add_mark" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
              </div>
            </td> 
          </table>
        </form>
    </div>                            <?PHP//class="panel panel-default"?>
  </div>                  <?PHP//class="col-md-12"?>
</div>            <?PHP//class="col-md-12"?>


<?php include_once('layouts/footer.php'); ?>
