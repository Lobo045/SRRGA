<?php
  $page_title = 'Agregar';
  include_once('Ξ-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>

<?php
  if(isset($_POST['Ξ-add_mark'])){
  $req_fields = array('data-01','data-02');
  validate_fields($req_fields);
  if(empty($errors)){
    if (strlen($_POST['data-01']) > 50){
      $session->msg('d',"Error");
      redirect('Ξ-add_mark', false);
    }
    elseif (strlen($_POST['data-05']) > 500){
      $session->msg('d',"Error.");
      redirect('Ξ-add_mark', false);
    }
    $data_01 = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
    $data_02 = encri_d_form(remove_junk($db->escape($_POST['data-02'])));
    $record  = encri_d_form(date("dmYgis"));
    $date    = make_date();
    $tactive = 'Activo';
    $query   = "INSERT INTO xi_mark (";
    $query   .="detail,detail_description,dept,record,us_add,active,first_mov,last_mov";
    $query   .=") VALUES (";
    $query   .="'{$data_01}','{$data_02}','{$area}','{$record}','{$usdata}','1','{$date}','{$date}'";
    $query   .=")";  
    if($db->query($query)){
      $log = log_mark_Ξ('0','1',encri_d_form('Se Agrega marca (Nombre: '.decri_d_form($data_01).', con Descripción: '.decri_d_form($data_02).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
    $session->msg('s',"Agregado Correctamente");
    redirect('Ξ-control_mark', false);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('Ξ-control_mark', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Ξ-control_mark',false);
   }
 }
?>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Agregar Marca</span></strong>
        <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>
      </div> 
        <form method="post" action="Ξ-add_mark" autocomplete="off">
          <table class="table">
            <td class="text-center" style="width: 50%;">
              <label for="data-01">Nombre:</label>
              <input type="text" class="text-center form-control" name="data-01" minlength="0" maxlength="50" autocomplete="off" title="Nombre del Marca" data-toggle="tooltip" required>
            </td>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;"><span id="counted">Detalle, Conteo:</span> (Limite de caracteres: 500)</th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-02" placeholder="Escriba aquí" rows="3" cols="120" maxlength="500" title="Detalle del Marca." data-toggle="tooltip" autocomplete="off" required></textarea>
            </td>
            </tr>
          </table>

          <table class="table">
            <td>
              <div id="botton-right">
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                <button type="submit" name="Ξ-add_mark" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
              </div>
            </td> 
          </table>
        </form>
    </div>
  </div>
</div>


<?php include_once('layouts/footer.php'); ?>
