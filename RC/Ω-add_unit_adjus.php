<?php
  $page_title = 'Agregar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ω-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $all_origin  = find_table_Ω('om_item','list','ASC');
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
  if(isset($_POST['Ω-add_unit_adjus'])){
  $req_fields = array('data-01','data-02','data-03');
  validate_fields($req_fields);
  
  if(empty($errors)){
    include_once('Ω-b-data.php');
    $data_01 = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
    $data_02 = remove_junk($db->escape($_POST['data-02']));
    $data_03 = encri_d_form(remove_junk($db->escape($_POST['data-03'])));
    $data_ma = find_by_id_Ω('om_mark',$data_02);
    $data_ma = decri_d_form($data_ma['mark_name']);
    $record  = encri_d_form(date("dmYgis"));
    $date    = make_date();
    $tactive = 'Activo';

    $data_it = find_by_id_Ω('om_item',$data_02);
    $data_it = decri_d_form($data_it['item_name']);

    $data_un = find_by_id('om_item',$data_02);
    $unit_e  = remove_junk($data_un['unit']);
    $rema_e  = remove_junk($data_un['remaining']);

    //if(decri_d_form($unit_e) < decri_d_form($data_01) || decri_d_form($rema_e) < decri_d_form($data_01)){
    if(decri_d_form($rema_e) < decri_d_form($data_01)){
      $session->msg('d','La cantidad a restar no puede ser mayor que el total del ítem.');
      redirect('Ω-control_unit_adjus',false);
    }

    if(decri_d_form($data_01) === '0'){
      $session->msg('d','La cantidad a restar no puede ser cero.');
      redirect('Ω-control_unit_adjus',false);
    }
    

    $query   = "INSERT INTO om_unit_adjus (";
    $query   .="appro,list,unit,remaining,detail_description,item,dept,record,us_add,active,first_mov,last_mov";
    $query   .=") VALUES (";
    $query   .="'0','{$data_letter}','{$data_01}','{$data_01}','{$data_03}','{$data_02}','{$area}','{$record}','{$usdata}','1','{$date}','{$date}'";
    $query   .=")";  
    if($db->query($query)){
      $log     = log_unit_adjus_Ω('0','1',encri_d_form('Se agrega la cantidad a restar '.decri_d_form($data_01).', ítem: '.$data_it.' y descripción '.decri_d_form($data_03).' - '.$tactive.'.'),$usdata,$area,$date,$date,'1',$record);
      $data_d  = find_by_id('om_item',$data_02);
      $unit_e  = remove_junk($data_d['unit']);
      $rema_e  = remove_junk($data_d['remaining']);
      $unit_f  = (decri_d_form($data_01) + decri_d_form($unit_e));
      $rema_f  = (decri_d_form($data_01) + decri_d_form($rema_e));
      $unit_f  = encri_d_form($unit_f);
      $rema_f  = encri_d_form($rema_f);
      //$edit_item = edit_item_Ω($data_02,$unit_f,$rema_f,$date);
      $session->msg('s',"Agregado correctamente, está pendiente de ser aprobado");
      redirect('Ω-control_unit_adjus', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Ω-control_unit_adjus',false);
   }
 }
?>

<div class="row"> <?PHP//class="col-md-12"?>
  <div class="col-md-12"> <?PHP//class="col-md-12"?>
    <div class="panel panel-default"> <?PHP//class="panel panel-default"?>
      <div class="panel-format-neutral clearfix"> <?PHP//class="panel-format-neutral clearfix"?>
        <strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>restar Unidades</span></strong>
        <div class="pull-right"><?PHP//class="pull-right"?>
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>                  <?PHP//class="pull-right"?>
      </div>                                      <?PHP//class="panel-format-neutral clearfix"?>
        <form method="post" action="Ω-add_unit_adjus" autocomplete="off">
          <table class="table">
            <td class="text-center" style="width: 10%;"></td>
            <td class="text-center" style="width: 30%;">
              <label for="data-01">Cantidad de unidades:</label>
              <input type="text" class="text-center form-number" name="data-01" minlength="0" maxlength="5" autocomplete="off">
            </td>
            <td class="text-center" style="width: 40%;">
              <label for="data-02" class="control-label">Ítem</label>
              <select class="form-control" name="data-02" placeholder="Seleccionar" title="Ítem que va a quitar cantidad" data-toggle="tooltip" required> <?PHP //required?>
              <option value="">[Seleccionar]</option>
              <?php  foreach ($all_origin as $depend): ?>
              <option value="<?php echo (int)$depend['id']?>">
              <?php echo decri_d_form($depend['item_name'])?></option>
              <?php endforeach; ?>
              </select>
            </td>
            <td class="text-center" style="width: 10%;"></td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 20%;"></td>
            
            <td class="text-center" style="width: 20%;"></td>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;"><p>Descripción del porque se va a restar - <span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-03" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripción." data-toggle="tooltip" autocomplete="off" required></textarea>
            </td>
            </tr>
          </table>

          <table class="table">
            <td>
              <div id="botton-right">
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                <button type="submit" name="Ω-add_unit_adjus" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
              </div>
            </td> 
          </table>
        </form>
    </div>                            <?PHP//class="panel panel-default"?>
  </div>                  <?PHP//class="col-md-12"?>
</div>            <?PHP//class="col-md-12"?>


<?php include_once('layouts/footer.php'); ?>
