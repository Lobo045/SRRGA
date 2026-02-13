<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Asignacion de formatos';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $ent_edit = find_by_idact('rc_format_process',(int)$_GET['id']);
  $all_categories = find_all('categories');
  $all_place = find_all_place_active('places');
  $all_tact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $usermod = $_SESSION["user_id"];
  $all_munact = find_allactive('municipality');
  $all_ussup = find_allactivesuport('users');
  $usermod = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $all_pact = find_allactive('priority');
  $all_tact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $all_eact = find_allactive('status_sol');
  $all_user = find_allOrdus('users');
  if(!$ent_edit){
    $session->msg("d","No Se Encuentra la Solicitud.");
    redirect('10-control_ent.php');
  }
?>

<?php
  $pla_ent = remove_junk($db->escape($_POST['sup-pla']));
  $pla_sub = place_inf($pla_ent);
?>

<?php foreach ($pla_sub as $plasub):?>
  <?php 
    $data_ofi = remove_junk($plasub['pla_ofi']);
    $data_mun = remove_junk($plasub['pla_mun_id']);
    $data_resp = remove_junk($plasub['pla_resp']);
  ?>
<?php endforeach; ?>

<?php
 if(isset($_POST['10-edit_ent'])){
   $req_fields = array('sup-det');
   validate_fields($req_fields);
   if(empty($errors)){
    $a_ofi =  $data_ofi;
    $a_mun =  $data_mun;
    $a_cur      = remove_junk($db->escape($_POST['sup-cur']));
    $p_det      = remove_junk($db->escape($_POST['sup-det']));
    $a_ori      = remove_junk($db->escape($_POST['sup-ori']));
    $f_mov      = remove_junk($db->escape($ent_edit['first_mov']));
    $a_id       = remove_junk($db->escape($ent_edit['id']));
    $code_dat   = remove_junk($db->escape($ent_edit['code_dat']));
    $ussoli     = remove_junk($db->escape($_POST['us-solicit']));
    $date    = make_date();
    $log_data = ("$pla_ent/$a_ofi/$a_mun/$p_det/$usermod/$date/$date/$urank/$area/6/$data_resp/$code_dat");
    $query  = "UPDATE rc_format_process SET";
    $query .=" pla_ent ='{$pla_ent}',ofi_ent='{$a_ofi}',mun_ent='{$a_mun}',rep_ent='{$p_det}',us_edit_delivery='{$usermod}',fech_edit_mov='{$date}',last_mov='{$date}',urank='{$urank}',us_are='{$area}',solu_ent='6',us_soli='{$data_resp}',code_dat='{$code_dat}'";
    $query  .=" WHERE (id ='{$ent_edit['id']}' and solu_ent IN (1,2,3,6,7) and active = '1');";
    $result = $db->query($query);
    if($result && $db->affected_rows() === 1){
      $update_1 = delivery_soli_update($a_id,$pla_ent,$a_ofi,$a_mun,$usermod,$ussoli,$urank,$area,$date);
      $log = log_alm('10-edit_ent','rc_format_process','Se edita solicitud',$a_id,$date,$log_data,$data_resp,'6',$f_mov,$code_dat);
      $session->msg('s',"El Registro se Actualizo. ");
      redirect('10-control_ent', false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('10-control_ent', false);
    }
} else{
$session->msg("d", $errors);
redirect('10-edit_ent?id='.$ent_edit['id'], false);
}
}
?>




<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>


<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Edicion de Entrega de Formato</span></strong>
      </div>
    <form method="post" action="10-edit_ent?id=<?php echo (int)$ent_edit['id'];?>" id="GeneForm" class="clearfix">
      <table class="table">
        <tr><th class="text-center">Edicion de Entrega de Formatos.</th></tr>
      </table>

      <table class="table">
        <tr>
        <td class="text-center" style="width: 20%;">
        <label for="sup-pla" class="control-label">Seleccionar Lugar:</label>
        <select class="form-control" name="sup-pla" required>
        <option value="">Ubicacion</option>
        <?php  foreach ($all_place as $apla): // Prueba?>
        <option value="<?php echo (int)$apla['id'];?>" <?php if($ent_edit['pla_ent'] === $apla['id']): echo "selected"; endif; ?>>
        <?php echo $apla['place'] ?></option>
        <?php endforeach; ?>
        </select>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 2%;">Detalle de expediente.</th></tr>
        <tr>
        <td>
        <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-det" placeholder="Anotaciones Internas." rows="3" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($ent_edit['rep_ent']);?></textarea>
        </td>
        </tr>
      </Table>

      <table class="table">
        <td class="text-center" style="width: 40%;">
        </td>
        <td class="text-center" style="width: 5%;">
        <button class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar</button>
        </td>
        <td class="text-center" style="width: 5%;">
        <button class="btn btn-warning" type="submit" name="10-edit_ent"><span class="glyphicon-btn-s glyphicon-pencil"></span> Aceptar</button>
        </td>
        </tr>
      </Table>
    </form>
    </div>
  </div>
</div>


<?php include_once('layouts/footer.php'); ?>
