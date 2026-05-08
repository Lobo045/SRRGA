<?php
  $page_title = 'Agregar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // Checkin What level user has permission to view this page
  $user         = current_user();
  $area  = remove_junk(ucfirst($user['user_dept']));
  $place = remove_junk(ucfirst($user['pla_us']));
  $usadd        = remove_junk(ucfirst($user['id']));
  $select     = $_GET['select_type'];
  $firstkey   = get_lowestkey_1($place, $select);
//problema con oficilai 02-05-2026
?>

<?php
  if(isset($_POST['10-add_key_format'])){
  $req_fields = array('data-1');
  validate_fields($req_fields); 

  if(empty($errors)){
    $data_1   = remove_junk($db->escape($_POST['data-1']));//Dependencia
    $data_2   = remove_junk($db->escape($_POST['data-2']));//Dependencia
    $initialQuery = search_betweenKeyFormat($place, $data_1, $data_2);


    if($initialQuery[0] === NULL){
    $session->msg('d','Lo siento, Registro falló.');
    redirect('10-control_reception_neo?select_type='.$select , false);
    } 

    if($firstkey[0]['id'] != '' || $firstkey[0]['id'] != NULL){
    $session->msg('d','Lo siento, Registro falló ya que ahorita esta un folio en uso');
    redirect('10-control_reception_neo?select_type='.$select , false);
    }

    $id_fo_pro = $initialQuery[0]['id'];
    $ofi_ent = $initialQuery[0]['ofi_entr'];
    $mun_ent = $initialQuery[0]['mun_entr'];
    $pla_ent = $initialQuery[0]['pla_entr'];
    $restantes = (int)$initialQuery[0]['ra2_entr'] - (int)$data_1;
    $process = 1; 
    $select_type = $initialQuery[0]['format_entr'];

    $secondaryQuerry = search_betweenKeyFormat_pt2($place, $data_2, $id_fo_pro);

    $tercaryQuerry = search_fromKeyFormat($place, $data_2, $id_fo_pro);
    
    foreach ($tercaryQuerry as $query) {
      echo "<script>console.log('".$query['id']."')</script>";
      $id_query = $query['id'];
      global $db;
      $sql3  = "UPDATE format_key SET process = 1, restantes = 0 WHERE id = {$id_query};";
      $db->query($sql3);
    }

    if($secondaryQuerry != NULL){
      $getdata = get_format_key($place, $data_2, $data_1);
    }


    global $db;
    $sql  = "INSERT INTO format_key (id_fo_pro, ofi_ent, mun_ent, pla_ent, restantes, process, select_type , last_move";
    $sql .=") VALUES (";  
    $sql .=" {$id_fo_pro}, {$ofi_ent}, {$mun_ent}, {$pla_ent}, {$restantes}, {$process}, {$select_type} ,CURRENT_TIMESTAMP);";
    $db->query($sql);
    if($db->query($query)){
    //$berry2 = log_sol('Digitalizacion',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
      
    $sql1  = "INSERT INTO formato_almacen (select_type,lugar,date_reg, cancel ,fo_homo";
    $sql1 .=") VALUES (";  
    $sql1 .=" '{$select_type}', '{$place}', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP,'{$data_1}');";
    $db->query($sql1);

    $session->msg('s',"Agregado Correctamente!");
    redirect('10-control_reception_neo?select_type='.$select , false);
    } else {
    $session->msg('d','Lo siento, Registro falló.');
    redirect('10-control_reception_neo?select_type='.$select , false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('10-control_reception_neo?select_type='.$select ,false);
   }
 }
?>

<div class="row"> <?PHP//class="col-md-12"?>
  <div class="col-md-12"> <?PHP//class="col-md-12"?>
    <div class="panel panel-default"> <?PHP//class="panel panel-default"?>
      <div class="panel-format-neutral clearfix"> <?PHP//class="panel-format-neutral clearfix"?>
        <strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Agregar Por Numero de folio </span></strong>
        <div class="pull-right"><?PHP//class="pull-right"?>
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>                  <?PHP//class="pull-right"?>
      </div>                                      <?PHP//class="panel-format-neutral clearfix"?>
        <form method="post" action="10-add_key_format?select_type=<?php echo $select ?>">
          <table class="table">

            <td class="text-center" style="width: 50%;">
              <label for="data-1">Numero de folio en el que vas:</label>
              <input type="text" class="form-control form-number text-center" name="data-1" minlength="0" maxlength="100" value="<?php echo remove_junk($data_i['menu_name']);?>">
            </td>
            <input type="hidden" class="form-control form-number text-center" name="data-2" minlength="0" maxlength="100" value="<?php echo $select;?>">

          </table>

          <table class="table">
            <td>
              <div id="botton-right">
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                <button type="submit" name="10-add_key_format" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Agregar</button>
              </div>
            </td> 
          </table>
        </form>
    </div>                            <?PHP//class="panel panel-default"?>
  </div>                  <?PHP//class="col-md-12"?>
</div>            <?PHP//class="col-md-12"?>


<?php include_once('layouts/footer.php'); ?>
