<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registro de Entrega';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_categories = find_all('categories');
  $all_place = find_all_place_active_ofi('places');
  $all_tact = find_allactive('tip_ent');
  $all_oact = find_allactive('tip_ent');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $all_ussup = find_allactivesuport('users');
  $all_user = find_all_ofi_active('users');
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
                redirect('add_Entrega+.php',false);
                elseif ($uaenc === '1')
                redirect('add_Entrega+.php',false);
                elseif ($uaenc === '')
                redirect('home.php',false);
?>
-->

<?php
  $pla_ent    = remove_junk($db->escape($_POST['sup-pla']));
  $pla_sub    = place_inf($pla_ent);
?>

<?php foreach ($pla_sub as $plasub):?>
  <?php 
    $data_ofi = remove_junk($plasub['pla_ofi']);
    $data_mun = remove_junk($plasub['pla_mun_id']);
    $data_resp = remove_junk($plasub['pla_resp']);
  ?>
<?php endforeach; ?>

<?php
  if(isset($_POST['add_entport'])){
  $req_fields = array('sup-det');
   validate_fields($req_fields);
  
  if(empty($errors)){
    $p_det     = remove_junk($db->escape($_POST['sup-det']));
    $a_ofi =  $data_ofi;
    $a_mun =  $data_mun;
    $date    = make_date();
    $mounth = date('m');
    $year = date('Y');
    $code_dat = date('YmdHis');
    $log_data = ("$pla_ent/$a_ofi/$a_mun/$p_det/$useradd/$date/$urank/$area/3/$encus/$data_resp/$code_dat");
    $query  = "INSERT INTO rc_format_process (";
    $query .=" pla_ent,mounth_ent,year_ent,ofi_ent,mun_ent,rep_ent,us_add,first_mov,urank,us_are,prio_ent,us_enc,us_soli,code_dat";
    $query .=") VALUES (";
    $query .=" '{$pla_ent}','{$mounth}','{$year}','{$a_ofi}','{$a_mun}','{$p_det}','{$useradd}','{$date}','{$urank}','{$area}','3','{$encus}','{$data_resp}','{$code_dat}'";
    $query .=")";  
    if($db->query($query)){
    $log = log_alm('10-add_ent','rc_format_process','Se agrega solicitud',$a_id,$date,$log_data,$useradd,'1',$date,$code_dat);
    $session->msg('s',"Registro de Entrega Agregado Correctamente");
    redirect('10-control_ent.php', false);
    } else {
    $session->msg('d',' Lo siento, Registro de Entrega falló.');
    redirect('10-add_ent.php', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('10-add_ent.php',false);
   }
 }
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<div class="col-md-12"><div class="panel panel-default"><div class="panel-headingop clearfix">
  <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Agregar Entrega de Entrega de Formato</span></strong>
</div>


    <form method="post" action="10-add_ent.php" id="GeneForm" class="clearfix">
      <table class="table">
        <tr>
          <th class="text-center">Registro de Entrega de Formatos.</th>
        </tr>
      </table>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 20%;">
            <label for="sup-pla" class="control-label">Seleccionar Lugar: <p style='color:#a13922'>En caso de que no sea el encargado favor de notificar a Informatica antes de capturar.</p></label>
            <select class="form-control" name="sup-pla" required>
            <option value="">Seleccionar Ubicacion</option>
            <?php  foreach ($all_place as $apla): 
            $con_us     = consult_user($apla['pla_resp']);?>
            <option value="<?php echo (int)$apla['id'] //Prueba?>">
            <?php echo $apla['place'] ?> - Encargado: (<?php echo remove_junk($con_us['name']);?> <?php echo remove_junk($con_us['ap_pat']);?> <?php echo remove_junk($con_us['ap_mat']);?>)</option>
            <?php endforeach; ?>
            </select>
          </td>
        </tr>
      </table>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Detalle de expediente.</th>
        </tr>

        <tr>
          <td>
          <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-det" placeholder="Anotaciones Internas." rows="3" cols="130" maxlength="300" autocomplete="off" required></textarea>
          </td>
          </tr>
      </Table>
      <table class="table">
          <td class="text-center" style="width: 40%;">
          </td>

          <td class="text-center" style="width: 5%;">
            <button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
          </td>
          <td class="text-center" style="width: 5%;">
            <button class="btn btn-info" type="submit" name="add_entport"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
          </td>
        </tr>
      </Table>
    </form>

    </div>
  </div>
</div>
 
<?php include_once('layouts/footer.php'); ?>
