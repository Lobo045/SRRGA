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
  if(isset($_POST['Ξ-add_type'])){
  $req_fields = array('data-01');
  validate_fields($req_fields);
  
  if(empty($errors)){
    if (strlen($_POST['data-01']) > 50){
      $session->msg('d',"Error");
      redirect('Ξ-add_type', false);
    }
    elseif (strlen($_POST['data-02']) > 500){
      $session->msg('d',"Error.");
      redirect('Ξ-add_type', false);
    }
    $data_01   = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
    $data_02   = encri_d_form(remove_junk($db->escape($_POST['data-02'])));
    $record   = encri_d_form(date("dmYgis"));
    $date     = make_date();
    $tactive  = 'Activo';
    $query    = "INSERT INTO xi_type (";
    $query    .="detail,detail_description,dept,record,us_add,active,first_mov,last_mov";
    $query    .=") VALUES (";
    $query    .="'{$data_01}','{$data_02}','{$area}','{$record}','{$usdata}','1','{$date}','{$date}'";
    $query    .=")";  
    if($db->query($query)){
      $log = log_type_Ξ('0','1',encri_d_form('Se Agrega mantenimiento ('.decri_d_form($data_01).', con Descripción: '.decri_d_form($data_02).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
    $session->msg('s',"Agregado Correctamente");
    redirect('Ξ-control_type', false);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('Ξ-control_type', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Ξ-control_type',false);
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
        <form method="post" action="Ξ-add_type">
          <table class="table">
          <?PHP
            //<td class="text-center" style="width: 10%;">
            //  <label for="data-01">Presentación:</label>
            //  <select class="form-control" name="data-01" title="Presentación que sera mostrado en los Oficios para la Origen (Oficio entregado 'en la' Dirección Estatal)" data-toggle="tooltip">
            //  <option value="">Seleccionar</option>
            //  <option value="0">N/A</option>
            //  <option value="1">Del</option>
            //  <option value="2">De la</option>
            //  <option value="3">En la</option>
            //  </select>
            //</td>
          ?>

            <td class="text-center" style="width: 50%;">
              <label for="data-01">Tipo de Mantenimiento:</label>
              <input type="text" class="text-center form-control" name="data-01" minlength="0" maxlength="50" autocomplete="off">
            </td>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;"><span id="counted">Detalle, Conteo:</span> (Limite de caracteres: 500)</th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-02" placeholder="Escriba aquí" rows="3" cols="120" maxlength="500" title="Detalle del objeto." data-toggle="tooltip" required></textarea>
            </td>
            </tr>
          </table>

          <table class="table">
            <td>
              <div id="botton-right">
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                <button type="submit" name="Ξ-add_type" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
              </div>
            </td> 
          </table>
        </form>
    </div>                            <?PHP//class="panel panel-default"?>
  </div>                  <?PHP//class="col-md-12"?>
</div>            <?PHP//class="col-md-12"?>


<?php include_once('layouts/footer.php'); ?>
