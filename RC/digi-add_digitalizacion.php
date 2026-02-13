<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registro de Digitalizacion';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_categories = find_all('categories');
  $all_place = find_all_place_active('places');
  $all_tact = find_allactive('tip_act');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $all_ussup = find_allactivesuport('users');
  $all_user = find_allOrdus('users');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<!--
<X?php 
                if ($uaenc === '3')
                echo'';
                elseif ($uaenc === '2')
                redirect('add_solicitud+.php',false);
                elseif ($uaenc === '1')
                redirect('add_solicitud+.php',false);
                elseif ($uaenc === '')
                redirect('home.php',false);
?>
-->

<?php
  $pla_dig    = remove_junk($db->escape($_POST['sup-pla']));
  $pla_sub    = place_inf($pla_dig);
  $box_dig    = remove_junk($db->escape($_POST['box-dig']));
  $rang1_dig  = remove_junk($db->escape($_POST['ra1-dig']));
  $rang2_dig  = remove_junk($db->escape($_POST['ra2-dig']));
?>

<?php foreach ($pla_sub as $plasub):?>
  <?php 
    $data_ofi = remove_junk($plasub['pla_ofi']);
    $data_mun = remove_junk($plasub['pla_mun_id']);
  ?>
<?php endforeach; ?>

<?php
  if(isset($_POST['add_digport'])){
  $req_fields = array('sup-det');
   validate_fields($req_fields);
  
  if(empty($errors)){
    $p_det     = remove_junk($db->escape($_POST['sup-det']));
    $a_ofi =  $data_ofi;
    $a_mun =  $data_mun;
    $date    = make_date();
    $mounth = date('m');
    $year = date('Y');
    $usasign = $useradd;
    $ussoli  = $useradd;
    $query  = "INSERT INTO dig_process (";
    $query .=" pla_dig,mounth_dig,year_dig,ofi_dig,mun_dig,rep_dig,us_add,first_mov,urank,us_are,prio_dig,us_enc,us_assign,are_assign,us_soli,box_dig,ra1_dig,ra2_dig";
    $query .=") VALUES (";
    $query .=" '{$pla_dig}','{$mounth}','{$year}','{$a_ofi}','{$a_mun}','{$p_det}','{$useradd}','{$date}','{$urank}','{$area}','3','{$encus}','0','1','{$ussoli}','{$box_dig}','{$rang1_dig}','{$rang2_dig}'";
    $query .=")";  
    if($db->query($query)){
    //$berry2 = log_sol('Digitalizacion',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
    $session->msg('s',"Registro de Digitalizacion Agregado Correctamente");
    redirect('digi-control', false);
    } else {
    $session->msg('d',' Lo siento, Registro de Digitalizacion falló.');
    redirect('digi-add_digitalizacion', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('digi-add_digitalizacion',false);
   }
 }
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>

  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-heading">
          <strong><img class="img-tittle" src=".\libs\css\img\B\note.png"><span>Agregar Registro de Digitalizacion</span></strong>
        </div>

    <form method="post" action="digi-add_digitalizacion" id="GeneForm" class="clearfix">
      <table class="table">
        <tr>
          <th class="text-center">Registro de Digitalizacion.</th>
        </tr>
      </table>

      <table class="table" style="border-collapse: collapse; width: 100%; display:block;">
      <tr>

          <td class="text-center" style="width: 10%;">
            <label for="sup-pla" class="control-label">Seleccionar Oficialia:</label>
            <select class="form-control" name="sup-pla" required>
            <option value="">Ubicacion</option>
            <?php  foreach ($all_place as $apla): // Prueba?>
            <option value="<?php echo (int)$apla['id'] //Prueba?>">
            <?php echo $apla['place'] ?></option>
            <?php endforeach; ?>
            </select>
          </td>

      <td class="text-center" style="width: 10%;">
        <label for="act-anreg" class="control-label">Año de Registro:</label>
        <input type="number" class="text-center form-control form-number" name="act-anreg" placeholder="Año" min="1500" max="2050" required>
      </td>

      <td class="text-center" style="width: 10%;">
      <label for="act-ori" class="control-label">Seleccionar Tipo de Acto:</label>
      <select class="form-control" name="act-tip" required>
      <option value="">Tipo:</option>
      <?php  foreach ($all_tact as $tact): ?>
      <option value="<?php echo (int)$tact['id'] ?>">
      <?php echo $tact['act_name'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>

      <td class="text-center" style="width: 10%;">
      <label for="act-lib" class="control-label">Libro:</label>
      <input type="number" class="text-center form-control form-number-1" name="act-lib" placeholder="Libro" max="200" required>
      </td>
      </table>

      <table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
        <tr>
          <td class="text-center" style="width: 10%;">
          <label for="control-label" class="control-label">Rango de Actas:</label>
          <table>
            <td class="text-center" style="width: 10%;">
            <input type="number" class="text-center form-control form-number-2" name="ra1-dig" placeholder="Inicio" max="15000" required>
            </td>
            <td class="text-center" style="width: 5%;">
            <b>a</b>
            </td>
            <td class="text-center" style="width: 10%;">
            <input type="number" class="text-center form-control form-number-3" name="ra2-dig" placeholder="Final" max="15000" required>
            </td>
          </table>
          </td>
        </tr>
      </table>


      <table class="table" style="border-collapse: collapse; width: 100%; display:block;">
      <tr>
        <td class="text-center" style="width: 10%;">
        <label for="box-dig" class="control-label">Caja:</label>
        <input type="text" class="text-center form-control form-number-4" name="box-dig" placeholder="Caja" required>
        </td>
        <td class="text-center" style="width: 20%;">
          <label for="x">Codigo de Barras:</div></label>
          <input type="text" class="text-center form-control form-number-5" name="x" minlength="5" maxlength="10" placeholder="Codigo" required>
        </td>

      </tr>
      </table>



      <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
        <tr>
          <th class="text-center" style="width: 2%;">Detalle Inicio para Digitalizacion.</th>
        </tr>

        <tr>
          <td>
          <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-det" placeholder="Anotaciones de Digitalizacion." rows="3" cols="130" maxlength="300" required></textarea>
          </td>
          </tr>
      </Table>

      <table class="table" style="border-collapse: collapse; width: 100%;">
          <td class="text-center" style="width: 40%;">
          </td>

          <td class="text-center" style="width: 5%;">
            <button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
          </td>
          <td class="text-center" style="width: 5%;">
            <button class="btn btn-info" type="submit" name="add_digport"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
          </td>
        </tr>
      </Table>
    </form>

    </div>
  </div>
</div>
  
<?php include_once('layouts/footer.php'); ?>
