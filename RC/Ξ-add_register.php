<?php
  $page_title = 'Agregar';
  include_once('Ξ-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $objet_r = find_all_objet_Ξ();
  $type_r = find_all_type_Ξ();
  $time_r = find_all_time_Ξ();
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
  if(isset($_POST['Ξ-add_register'])){
  $req_fields = array('data-01','data-02','data-03','data-04','data-05');
  validate_fields($req_fields);
  if(empty($errors)){
    if (strlen($_POST['data-01']) > 50){
      $session->msg('d',"Error");
      redirect('Ξ-add_register', false);
    }
    elseif (strlen($_POST['data-02']) > 3){
      $session->msg('d',"Error.");
      redirect('Ξ-add_register', false);
    }
    elseif (strlen($_POST['data-03']) > 3){
      $session->msg('d',"Error.");
      redirect('Ξ-add_register', false);
    }
    elseif (strlen($_POST['data-04']) > 3){
      $session->msg('d',"Error.");
      redirect('Ξ-add_register', false);
    }
    elseif (strlen($_POST['data-05']) > 500){
      $session->msg('d',"Error.");
      redirect('Ξ-add_register', false);
    }
    $data_01 = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
    $data_02  = encri_d_form(remove_junk($db->escape($_POST['data-02'])));
    $data_03  = encri_d_form(remove_junk($db->escape($_POST['data-03'])));
    $data_04  = encri_d_form(remove_junk($db->escape($_POST['data-04'])));
    $data_05  = encri_d_form(remove_junk($db->escape($_POST['data-05']))); //Detalle
    $time_d   = find_time_Ξ(decri_d_form($data_04)); 
    $DT_1     = remove_junk($time_d['year']); 
    $DT_2     = remove_junk($time_d['month']);
    $DT_3     = remove_junk($time_d['day']);
    $DT_4     = remove_junk($time_d['hour']);
    $DT_5     = remove_junk($time_d['minute']);

    $time_v   = find_time_Ξ(remove_junk(decri_d_form($data_04)));
    $main_v   = find_main_Ξ(remove_junk(decri_d_form($data_03)));
    $objet_v  = find_obj_Ξ(remove_junk(decri_d_form($data_02)));

    $objet_r  = remove_junk($objet_v['detail']);
    $main_r   = remove_junk($main_v['detail']);
    $time_r   = remove_junk($time_v['detail']);

    $record  = encri_d_form(date("dmYgis"));
    $date    = make_date();
    $tactive = 'Activo';
    $query   = "INSERT INTO xi_record_m (";
    $query   .="detail,detail_obj,detail_mai,detail_tim,detail_description,year,month,day,hour,minute,dept,record,us_add,active,first_mov,last_mov";
    $query   .=") VALUES (";
    $query   .="'{$data_01}','{$data_02}','{$data_03}','{$data_04}','{$data_05}','{$DT_1}','{$DT_2}','{$DT_3}','{$DT_4}','{$DT_5}','{$area}','{$record}','{$usdata}','1','{$date}','{$date}'";
    $query   .=")";  
    if($db->query($query)){
      $log = log_register_m_Ξ('0','1',encri_d_form('Se Agrega registro (Nombre: '.decri_d_form($data_01).', Objeto: '.decri_d_form($objet_r).', Mantenimiento: '.decri_d_form($main_r).', Tiempo: '.decri_d_form($time_r).' con Descripción: '.decri_d_form($data_05).') - ('.$tactive.').'),$usdata,$area,$date,$date,'1',$record);
    $session->msg('s',"Agregado Correctamente");
    redirect('Ξ-control_inicio', false);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('Ξ-control_inicio', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Ξ-control_inicio',false);
   }
 }
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Agregar Registro</span></strong>
        <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>
      </div> 
        <form method="post" action="Ξ-add_register" autocomplete="off">
          <table class="table">
            <td class="text-center" style="width: 50%;">
              <label for="data-01">Nombre Registro:</label>
              <input type="text" class="text-center form-control" name="data-01" minlength="0" maxlength="50" autocomplete="off" title="Nombre del Registro." data-toggle="tooltip" required>
            </td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 20%;">
              <label for="data-02" class="control-label">Objeto</label>
              <select class="form-control" name="data-02" placeholder="Seleccionar" placeholder="Modelo" title="Lista de objetos registrados." data-toggle="tooltip" autocomplete="off" required>
              <option value="">[Seleccionar]</option>
              <?php  foreach ($objet_r as $obr):?>
              <option value="<?php echo (int)$obr['id']?>">
              <?php echo decri_d_form($obr['detail'])?></option>
              <?php endforeach; ?>
              </select>
            </td>
            <td class="text-center" style="width: 20%;">
              <label for="data-03" class="control-label">Tipo de Mantenimiento</label>
              <select class="form-control" name="data-03" placeholder="Seleccionar" placeholder="Modelo" title="Lista de Mantenimientos." data-toggle="tooltip" autocomplete="off" required>
              <option value="">[Seleccionar]</option>
              <?php  foreach ($type_r as $tyr):?>
              <option value="<?php echo (int)$tyr['id']?>">
              <?php echo decri_d_form($tyr['detail'])?></option>
              <?php endforeach; ?>
              </select>
            </td>
            <td class="text-center" style="width: 20%;">
              <label for="data-04" class="control-label">Tiempo del próximo mantenimiento</label>
              <select class="form-control" name="data-04" placeholder="Seleccionar" placeholder="Modelo" title="Lista de Tiempos." data-toggle="tooltip" autocomplete="off" required>
              <option value="">[Seleccionar]</option>
              <?php  foreach ($time_r as $tir):?>
              <option value="<?php echo (int)$tir['id']?>">
              <?php echo decri_d_form($tir['detail'])?></option>
              <?php endforeach; ?>
              </select>
            </td>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;"><span id="counted">Detalle, Conteo:</span> (Limite de caracteres: 500)</th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-05" placeholder="Escriba aquí" rows="3" cols="120" maxlength="500" title="Detalle del objeto." data-toggle="tooltip" autocomplete="off" required></textarea>
            </td>
            </tr>
          </table>

          <table class="table">
            <td>
              <div id="botton-right">
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                <button type="submit" name="Ξ-add_register" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
              </div>
            </td> 
          </table>
        </form>
    </div>
  </div>
</div>


<?php include_once('layouts/footer.php'); ?>
