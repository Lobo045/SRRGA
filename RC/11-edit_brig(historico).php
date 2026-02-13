<?php  
defined('SITE_ROOT'); 
echo('SITE_ROOT');?>

<?php
  $page_title = 'Editar Brigada';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $brigedit = find_by_idact('brigada',(int)$_GET['id']);
  $user = current_user();
  $all_brigada = find_all('brigada');
  $all_categories = find_all('categories');
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_munact = find_allactive('municipality');
  $all_instituc = find_allactive('institucion');
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usermod = $_SESSION["user_id"];
  $date    = make_date();
  $fecha = date('m/d/Y');
  $fechanow = date('m/d/Y', strtotime($date));
  $fecha_1 = date('m/d/Y', strtotime($fechanow. '+ 1 day'));
  $fecha_2 = date('m/d/Y', strtotime($fechanow. '+ 2 day'));
  $fecha_3 = date('m/d/Y', strtotime($fechanow. '+ 3 day'));
  $fecha_4 = date('m/d/Y', strtotime($fechanow. '+ 4 day'));
  $fecha_5 = date('m/d/Y', strtotime($fechanow. '+ 5 day'));
  $fecha_6 = date('m/d/Y', strtotime($fechanow. '- 1 day'));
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
 if(isset($_POST['11-edit_brig(historico)'])){
   $req_fields = array('brig_hist');
   validate_fields($req_fields);
   if(empty($errors)){
    $brig_hist     = remove_junk($db->escape($_POST['brig_hist']));
    $date       = make_date();
    $query      = "UPDATE brigada SET";
    $query     .=" brig_hist='{$brig_hist}',us_mod='{$usermod}',last_mov='{$date}'";
    $query     .=" WHERE (id ='{$brigedit['id']}' and active = '1');";
    $result     = $db->query($query);
    if($result && $db->affected_rows() === 1){
      //$berry2 = log_edit($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
      $session->msg('s',"La Solicitud ha sido Actualizado. ");
      redirect('11-control_brigadas.php', false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('11-edit_brig(historico).php?id='.$brigedit['id'], false);
    }
} else{
$session->msg("d", $errors);
redirect('11-edit_brig(historico).php?id='.$brigedit['id'], false);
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
      <div class="panel panel-default" style="background-color: #cdd49e;">
        <div class="panel-heading">
          <strong>
          <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Evento Brigada</span>
         </strong>
</div>


<form method="post" action="11-edit_brig(historico).php?id=<?php echo (int)$brigedit['id'] ?>" class="clearfix">
<table class="table">
  <tr>
    <th class="text-center">
    <p>El evento Historico permite agregar boletas a las brigadas ya Finalizadas.</p>
    </th>
  </tr>
  </table>

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
<tr>

<td class="text-center" style="width: 10%;">
  <label for="act-nom" class="control-label">Brigada:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="X" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($brigedit['brig_descrip']);?>" disabled required>
  </td>


  <td class="text-center" style="width: 5%;">
  <label for="act-ofi" class="control-label">Dependencia Solicita:</label>
  <select type="number" class="form-control" name="X" placeholder="Seleccionar Dependencia" max="200" autocomplete="off" disabled required>
   <option value="">Seleccionar Dependencia</option>
   <?php  foreach ($all_instituc as $inst): ?>
   <option value="<?php echo (int)$inst['id'] ?>" <?php if($brigedit['brig_depend'] === $inst['id']): echo "Selected"; endif; ?>>
   <?php echo $inst['dep_name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  <td class="text-center" style="width: 5%;">
  <label for="act-fechreg" class="control-label">Fecha de Brigada:</label>
  <input type="date" class="form-control" name="X" placeholder="Fecha de Brigada" min="1800-01-01" max="2050-01-01" autocomplete="off" value="<?php echo remove_junk($brigedit['brig_dat']);?>" disabled required>
  </td>
 </tr>

</tr>
</table>

 <table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
<tr>

<td class="text-center" style="width: 10%;">
  <label for="act-nom" class="control-label">Ubicacion:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="X" placeholder="Nombre" maxlength="200" autocomplete="off" value="<?php echo remove_junk($brigedit['brig_ubi']);?>" disabled required>
  </td>

  <td class="text-center" style="width: 5%;">
  <label for="act-ofi" class="control-label">Municipio de Brigada:</label>
  <select type="number" class="form-control" name="X" placeholder="Seleccionar Municipio" max="200" autocomplete="off" disabled required>
   <option value="">Seleccionar Municipio</option>
   <?php  foreach ($all_munact as $munact): ?>
   <option value="<?php echo (int)$munact['id'] ?>" <?php if($brigedit['brig_mun'] === $munact['id']): echo "Selected"; endif; ?>>
   <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
   <?php endforeach; ?>
   </select>
  </td>
</tr>
</table>


  <?php if(remove_junk($brigedit['brig_hist']) === '0'):?>
  <table class="table">
  <tr>
    <th class="text-center">
    <h4>Evento: Brigada Asignada como Normal</h4>
    </th>
  </tr>
  </table>

  <table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
  <tr>
  <td class="text-center" style="width: 1%;">
  <label for="sagreg_activeact_2" class="control-label">Desea Convertir en Evento Historico?</u></label>
  <br>
  <input type="radio" name="brig_hist" value="0" checked>No
  <br>
  <input type="radio" name="brig_hist" value="1" >Si
  </td>
  </tr>
  </Table>
  <?php endif;?>

  <?php if(remove_junk($brigedit['brig_hist']) === '1'):?>
  <table class="table">
  <tr>
    <th class="text-center">
    <h4>Evento: Brigrada Asignada como Historico</h4>
    </th>
  </tr>
  </table>

  <table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
  <tr>
  <td class="text-center" style="width: 1%;">
  <label for="sagreg_activeact_2" class="control-label">Desea Convertir en Evento Normal?</u></label>
  <br>
  <input type="radio" name="brig_hist" value="1" checked>No
  <br>
  <input type="radio" name="brig_hist" value="0">Si
  </td>
  </tr>
  </Table>
  <?php endif;?>


<table class="table" style="border-collapse: collapse; width: 100%;">
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
    <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
  </td>
  <td class="text-center" style="width: 5%;">
  <button type="submit" name="11-edit_brig(historico)" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
  </td>

</tr>
</Table>

          </form>
         </div>
        </div>
      </div>

      </div>

<?php include_once('layouts/footer.php'); ?>
