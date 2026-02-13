<?php
  $page_title = 'Agregar';
  include_once('Ξ-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $model = find_all_model_Ξ();
  $situation  = find_all_situation_Ξ();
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
  if(isset($_POST['Ξ-add_objet'])){
  $req_fields = array('data-01','data-04','data-05','data-06');
  validate_fields($req_fields);
  if(empty($errors)){
    if (strlen($_POST['data-01']) > 50){
      $session->msg('d',"Error");
      redirect('Ξ-add_objet', false);
    }
    if (strlen($_POST['data-02']) > 1){
      $session->msg('d',"Error");
      redirect('Ξ-add_objet', false);
    }
    elseif (strlen($_POST['data-03']) > 50){
      $session->msg('d',"Error");
      redirect('Ξ-add_objet', false);
    }
    if (strlen($_POST['data-04']) > 3){
      $session->msg('d',"Error");
      redirect('Ξ-add_objet', false);
    }
    if (strlen($_POST['$data_05']) > 3){
      $session->msg('d',"Error");
      redirect('Ξ-add_objet', false);
    }
    elseif (strlen($_POST['data-06']) > 500){
      $session->msg('d',"Error.");
      redirect('Ξ-add_objet', false);
    }
    $data_01 = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
    $data_02 = encri_d_form(remove_junk($db->escape($_POST['data-02'])));
    if(empty($data_02)){
      $data_02_c = '0';
      $data_03 = encri_d_form('N/A');
    }
    if($data_02 = '1'){
      $data_02_c = '1';
      $data_03 = encri_d_form(remove_junk($db->escape($_POST['data-03'])));
    }
    $data_04 = remove_junk($db->escape($_POST['data-04']));
    $data_05 = remove_junk($db->escape($_POST['data-05']));
    $data_06 = encri_d_form(remove_junk($db->escape($_POST['data-06'])));
    $record  = encri_d_form(date("dmYgis"));
    $model   = find_model_Ξ($data_04); $model_name = decri_d_form(remove_junk($model['detail'])); $model_detail = remove_junk($model['detail_mark']);
    $mark    = find_mark_Ξ($model_detail); $mark_id = remove_junk($mark['id']); $mark_name = decri_d_form(remove_junk($mark['detail']));
    $situation   = find_situation_Ξ($data_05); $situation_name = decri_d_form(remove_junk($situation['detail']));
    $date    = make_date();
    $tactive = 'Activo';
    $query   = "INSERT INTO xi_objet (";
    $query   .="detail,detail_check,detail_ns,detail_ml,detail_st,detail_description,detail_mk,dept,record,us_add,active,first_mov,last_mov";
    $query   .=") VALUES (";
    $query   .="'{$data_01}','{$data_02_c}','{$data_03}','{$data_04}','{$data_05}','{$data_06}','{$mark_id}','{$area}','{$record}','{$usdata}','1','{$date}','{$date}'";
    $query   .=")";  
    if($db->query($query)){
      $log = log_objet_Ξ('0','1',encri_d_form('Se Agrega objeto (Nombre: '.decri_d_form($data_01).', Marca: '.$mark_name.', Modelo: '.$model_name.', N/S: '.decri_d_form($data_03).', Situación: '.$situation_name.' con Descripción: '.decri_d_form($data_06).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
      $session->msg('s',"Agregado Correctamente");
      $_POST = array();
      redirect('Ξ-control_objet', true);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('Ξ-control_objet', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Ξ-control_objet',false);
   }
 }
?>


<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Agregar Objeto</span></strong>
        <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>
      </div> 
        <form method="post" action="Ξ-add_objet" autocomplete="off">
          <table class="table">
            <td class="text-center" style="width: 50%;">
              <label for="data-01">Nombre:</label>
              <input type="text" class="text-center form-control" name="data-01" minlength="0" maxlength="50" autocomplete="off" title="Nombre del Objeto" data-toggle="tooltip">
            </td>
          </table>

          <script>function habilitar1(value){if(value==true){document.getElementById("ipadm").disabled=false;}else if(value==false){document.getElementById("ipadm").disabled=true;}}</script>

          <table class="table">
            <td class="text-center" style="width: 20%;"><label for="sagreg_activeact_1" class="control-label">Cuenta con N/S?:</u></label>
              <p class="form-view">Si: <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="data-02" title="Habilite si cuenta con Numero de Serie" data-toggle="tooltip" value='1'></p>
            </td>
            <td class="text-center" style="width: 20%;"><label for="product-serial">N/S:</label>
              <input type="text" class="text-center form-control" id="ipadm" name="data-03" required disabled autocomplete="off" minlength="0" maxlength="30" title="Número de Serie" data-toggle="tooltip">
            </td>
          </table>


          <table class="table">
            <td class="text-center" style="width: 10%;"></td>
            <td class="text-center" style="width: 40%;">
              <label for="data-04" class="control-label">Modelo - Marca</label>
              <select class="form-control" name="data-04" placeholder="Seleccionar" placeholder="Modelo" title="Lista Modelos con Marca." data-toggle="tooltip" required>
              <option value="">[Seleccionar]</option>
              <?php  foreach ($model as $mdl): $mark = find_mark_Ξ($mdl['detail_mark']);?>
              <option value="<?php echo (int)$mdl['id']?>">
              <?php echo decri_d_form($mdl['detail'])?> - <?php echo decri_d_form(remove_junk($mark['detail']));?></option>
              <?php endforeach; ?>
              </select>
            </td>
            <td class="text-center" style="width: 40%;">
              <label for="data-05" class="control-label">Situación</label>
              <select class="form-control" name="data-05" placeholder="Seleccionar" placeholder="Situación" title="Lista Situación." data-toggle="tooltip" required>
              <option value="">[Seleccionar]</option>
              <?php  foreach ($situation as $stn): ?>
              <option value="<?php echo (int)$stn['id']?>">
              <?php echo decri_d_form($stn['detail'])?></option>
              <?php endforeach; ?>
              </select>
            </td>
            <td class="text-center" style="width: 10%;"></td>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;"><span id="counted">Detalle, Conteo:</span> (Limite de caracteres: 500)</th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-06" placeholder="Escriba aquí" rows="3" cols="120" maxlength="500" title="Detalle del objeto." data-toggle="tooltip" required></textarea>
            </td>
            </tr>
          </table>

          <table class="table">
            <td>
              <div id="botton-right">
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                <button type="submit" name="Ξ-add_objet" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
              </div>
            </td> 
          </table>
        </form>
    </div>
  </div>
</div>


<?php include_once('layouts/footer.php'); ?>
