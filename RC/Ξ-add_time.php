<?php
  $page_title = 'Agregar';
  include_once('Ξ-a-data.php');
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
  if(isset($_POST['Ξ-add_time'])){
  $req_fields = array('data-1','data-2','data-3','data-4','data-5','data-6');
  validate_fields($req_fields);
  
  if(empty($errors)){
    if (strlen($_POST['data-01']) > 50){
      $session->msg('d',"Error");
      redirect('Ξ-add_time', false);
    }
    elseif (strlen($_POST['data-02']) > 2){
      $session->msg('d',"Error.");
      redirect('Ξ-add_time', false);
    }
    elseif (strlen($_POST['data-03']) > 2){
      $session->msg('d',"Error.");
      redirect('Ξ-add_time', false);
    }
    elseif (strlen($_POST['data-04']) > 3){
      $session->msg('d',"Error.");
      redirect('Ξ-add_time', false);
    }
    elseif (strlen($_POST['data-05']) > 2){
      $session->msg('d',"Error.");
      redirect('Ξ-add_time', false);
    }
    elseif (strlen($_POST['data-06']) > 2){
      $session->msg('d',"Error.");
      redirect('Ξ-add_time', false);
    }
    $data_1   = encri_d_form(remove_junk($db->escape($_POST['data-1'])));
    $data_2   = encri_d_form(remove_junk($db->escape($_POST['data-2'])));
    $data_3   = encri_d_form(remove_junk($db->escape($_POST['data-3'])));
    $data_4   = encri_d_form(remove_junk($db->escape($_POST['data-4'])));
    $data_5   = encri_d_form(remove_junk($db->escape($_POST['data-5'])));
    $data_6   = encri_d_form(remove_junk($db->escape($_POST['data-6'])));

    $record   = encri_d_form(date("dmYgis"));
    $date     = make_date();
    $tactive  = 'Activo';
    $query    = "INSERT INTO xi_time (";
    $query    .="detail,year,month,day,hour,minute,dept,record,us_add,active,first_mov,last_mov";
    $query    .=") VALUES (";
    $query    .="'{$data_1}','{$data_2}','{$data_3}','{$data_4}','{$data_5}','{$data_6}','{$area}','{$record}','{$usdata}','1','{$date}','{$date}'";
    $query    .=")";  
    if($db->query($query)){
      $log = log_time_Ξ('0','1',encri_d_form('Se Agrega tiempo ('.decri_d_form($data_1).' A:'.decri_d_form($data_2).',M:'.decri_d_form($data_3).',D:'.decri_d_form($data_4).',h:'.decri_d_form($data_5).',m:'.decri_d_form($data_6).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
    $session->msg('s',"Agregado Correctamente");
    redirect('Ξ-control_time', false);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('Ξ-control_time', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Ξ-control_time',false);
   }
 }
?>

<div class="row"> <?PHP//class="col-md-12"?>
  <div class="col-md-12"> <?PHP//class="col-md-12"?>
    <div class="panel panel-default"> <?PHP//class="panel panel-default"?>
      <div class="panel-format-neutral clearfix"> <?PHP//class="panel-format-neutral clearfix"?>
        <strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Agregar</span></strong>
        <div class="pull-right"><?PHP//class="pull-right"?>
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>                  <?PHP//class="pull-right"?>
      </div>                                      <?PHP//class="panel-format-neutral clearfix"?>
        <form method="post" action="Ξ-add_time">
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

            <td class="text-center" style="width: 20%;">
              <label for="data-1">Detalle de Tiempo:</label>
              <input type="text" class="text-center form-control" name="data-1" minlength="0" maxlength="50" title="Poner 1 Dia, 1 Semana,1 Mes, 1 Año, Etc. en el siguiente cuadro ponga la cantidad aproximada de dias." data-toggle="tooltip" autocomplete="off">
            </td>

            <td class="text-center" style="width: 05%;">
              <label for="data-2">Año's:</label>
              <input type="number" onKeyUp="if(this.value>10){this.value='10';}else if(this.value<0){this.value='0';}" class="text-center form-control form-number" name="data-2" min="0" max="10" title="Poner año o años en numero." data-toggle="tooltip" autocomplete="off">
            </td>
            <td class="text-center" style="width: 05%;">
              <label for="data-3">Mes:</label>
              <input type="number" onKeyUp="if(this.value>12){this.value='12';}else if(this.value<0){this.value='0';}" class="text-center form-control form-number" name="data-3" min="0" max="12" title="Poner mes o meses en numero." data-toggle="tooltip" autocomplete="off">
            </td>
            <td class="text-center" style="width: 05%;">
              <label for="data-4">Dia's:</label>
              <input type="number" onKeyUp="if(this.value>365){this.value='365';}else if(this.value<0){this.value='0';}" class="text-center form-control form-number-1" name="data-4" min="0" max="365" title="Poner dia o dias en numero." data-toggle="tooltip" autocomplete="off">
            </td>
            <td class="text-center" style="width: 05%;">
              <label for="data-5">Hora's:</label>
              <input type="number" onKeyUp="if(this.value>24){this.value='24';}else if(this.value<0){this.value='0';}" class="text-center form-control form-number-2" name="data-5" min="0" max="24" title="poner hora o horas en numero." data-toggle="tooltip" autocomplete="off">
            </td>
            <td class="text-center" style="width: 05%;">
              <label for="data-6">Minuto's:</label>
              <input type="number" onKeyUp="if(this.value>60){this.value='60';}else if(this.value<0){this.value='0';}" class="text-center form-control form-number-3" name="data-6" min="0" max="60" title="poner minuto o minutos en numero." data-toggle="tooltip" autocomplete="off">
            </td>
          </table>

          <table class="table">
            <td>
              <div id="botton-right">
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                <button type="submit" name="Ξ-add_time" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
              </div>
            </td> 
          </table>
        </form>
    </div>                            <?PHP//class="panel panel-default"?>
  </div>                  <?PHP//class="col-md-12"?>
</div>            <?PHP//class="col-md-12"?>


<?php include_once('layouts/footer.php'); ?>
