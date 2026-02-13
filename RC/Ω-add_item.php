<?php
  $page_title = 'Agregar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ω-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $all_origin  = find_table_Ω('om_mark','list','ASC');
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
  if(isset($_POST['Ω-add_item'])){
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
    $data_in = encri_d_form('0');
    $tactive = 'Activo';
    $query   = "INSERT INTO om_item (";
    $query   .="list,item_name,detail_description,item_mark,dept,record,us_add,active,first_mov,last_mov,unit,remaining";
    $query   .=") VALUES (";
    $query   .="'{$data_letter}','{$data_01}','{$data_03}','{$data_02}','{$area}','{$record}','{$usdata}','1','{$date}','{$date}','{$data_in}','{$data_in}'";
    $query   .=")";  
    if($db->query($query)){
      $log = log_item_Ω('0','1',encri_d_form('Se Agrega Artículo '.decri_d_form($data_01).', Marca '.$data_ma.' y descripción '.decri_d_form($data_03).' - '.$tactive.'.'),$usdata,$area,$date,$date,'1',$record);
    $session->msg('s',"Artículo agregado Correctamente");
    redirect('Ω-control_item', false);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('Ω-control_item', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Ω-control_item',false);
   }
 }
?>

<div class="row"> <?PHP//class="col-md-12"?>
  <div class="col-md-12"> <?PHP//class="col-md-12"?>
    <div class="panel panel-default"> <?PHP//class="panel panel-default"?>
      <div class="panel-format-neutral clearfix"> <?PHP//class="panel-format-neutral clearfix"?>
        <strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Agregar Artículo</span></strong>
        <div class="pull-right"><?PHP//class="pull-right"?>
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>                  <?PHP//class="pull-right"?>
      </div>                                      <?PHP//class="panel-format-neutral clearfix"?>
        <form method="post" action="Ω-add_item" autocomplete="off">
          <table class="table">
            <td class="text-center" style="width: 10%;"></td>
            <td class="text-center" style="width: 30%;">
              <label for="data-01">Nombre de la Artículo:</label>
              <input type="text" class="text-center form-control" name="data-01" minlength="0" maxlength="100" autocomplete="off">
            </td>
            <td class="text-center" style="width: 10%;"></td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 20%;"></td>
            <td class="text-center" style="width: 40%;">
              <label for="data-02" class="control-label">Marca</label>
              <select class="form-control" name="data-02" placeholder="Seleccionar" title="Marca la cual pertenece el Artículo." data-toggle="tooltip" required> <?PHP //required?>
              <option value="">[Seleccionar]</option>
              <option value="0">No cuenta con Marca</option>
              <?php  foreach ($all_origin as $depend): ?>
              <option value="<?php echo (int)$depend['id']?>">
              <?php echo decri_d_form($depend['mark_name'])?></option>
              <?php endforeach; ?>
              </select>
            </td>
            <td class="text-center" style="width: 20%;"></td>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
            <td class="text-center" style="width: 30%;">
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-03" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripción." data-toggle="tooltip" autocomplete="off" required></textarea>
            </td>
            </tr>
          </table>

          <table class="table">
            <td>
              <div id="botton-right">
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                <button type="submit" name="Ω-add_item" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
              </div>
            </td> 
          </table>
        </form>
    </div>                            <?PHP//class="panel panel-default"?>
  </div>                  <?PHP//class="col-md-12"?>
</div>            <?PHP//class="col-md-12"?>


<?php include_once('layouts/footer.php'); ?>
