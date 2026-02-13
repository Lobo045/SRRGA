<?php
  $page_title = 'Editar Brigada';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $brigedit = find_by_idact('brigada',(int)$_GET['id']);
  $brigname = remove_junk($brigedit['brig_depend']);
  $brigname = find_by_idact('institucion',$brigname);
  $brigname = remove_junk($brigname['dep_brig_name']);
  $idbrig = remove_junk($brigedit['id']);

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
 if(isset($_POST['edit_brig'])){
   $req_fields = array('brig_dat','act-mun','brig-dep','brig-ubic','brig-active');
   validate_fields($req_fields);
   if(empty($errors)){
    $brig_descr = $brigname;
    $brig_dat   = remove_junk($db->escape($_POST['brig_dat']));
    $brig_mun   = remove_junk($db->escape($_POST['act-mun']));
    $brig_dep   = remove_junk($db->escape($_POST['brig-dep']));
    $brig_ubic  = remove_junk($db->escape($_POST['brig-ubic']));
    $brig_active  = remove_junk($db->escape($_POST['brig-active']));
    $date       = make_date();
    $query      = "UPDATE brigada SET";
    $query     .=" brig_active='{$brig_active}',brig_descrip='{$brig_descr}',brig_dat='{$brig_dat}',brig_depend='{$brig_dep}',brig_ubi='{$brig_ubic}',brig_mun='{$brig_mun}',active='1',us_mod='{$usermod}',last_mov='{$date}'";
    $query     .=" WHERE (id ='{$brigedit['id']}' and active = '1');";
    $result     = $db->query($query);
    if($result && $db->affected_rows() === 1){
      if($brig_active === '1' ){
        $editasist = edit_assist_brig($brigedit['id'],$usermod);
      }
      //$berry2 = log_edit($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
      $session->msg('s',"La Solicitud ha sido Actualizado. ");
      redirect('edit_brig.php?id='.$brigedit['id'], false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('edit_brig.php?id='.$brigedit['id'], false);
    }
} else{
$session->msg("d", $errors);
redirect('edit_brig.php?id='.$brigedit['id'], false);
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
            <span>Editar Evento Brigada</span>
         </strong>
</div>


<form method="post" action="edit_brig.php?id=<?php echo (int)$brigedit['id'] ?>" class="clearfix">
<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
<tr>

<td class="text-center" style="width: 10%;">
  <label for="X" class="control-label">Nombre de la Brigada:</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="X" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($brigedit['brig_descrip']);?>" required>
  </td>


  <td class="text-center" style="width: 5%;">
  <label for="act-ofi" class="control-label">Dependencia Solicita:</label>
  <select type="number" class="form-control" name="brig-dep" placeholder="Seleccionar Dependencia" max="200" autocomplete="off" required>
   <option value="">Seleccionar Dependencia</option>
   <?php  foreach ($all_instituc as $inst): ?>
   <option value="<?php echo (int)$inst['id'] ?>" <?php if($brigedit['brig_depend'] === $inst['id']): echo "Selected"; endif; ?>>
   <?php echo $inst['dep_name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  <td class="text-center" style="width: 5%;">
  <label for="act-fechreg" class="control-label">Fecha de Brigada:</label>
  <input type="date" class="form-control" name="brig_dat" placeholder="Fecha de Brigada" min="1800-01-01" max="2050-01-01" autocomplete="off" value="<?php echo remove_junk($brigedit['brig_dat']);?>" required>
  </td>
 </tr>

</tr>
</table>

 <table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
<tr>

<td class="text-center" style="width: 10%;">
  <label for="act-nom" class="control-label">Ubicacion:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="brig-ubic" placeholder="Nombre" maxlength="200" autocomplete="off" value="<?php echo remove_junk($brigedit['brig_ubi']);?>" required>
  </td>

  <td class="text-center" style="width: 5%;">
  <label for="act-ofi" class="control-label">Municipio de Brigada:</label>
  <select type="number" class="form-control" name="act-mun" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
   <option value="">Seleccionar Municipio</option>
   <?php  foreach ($all_munact as $munact): ?>
   <option value="<?php echo (int)$munact['id'] ?>" <?php if($brigedit['brig_mun'] === $munact['id']): echo "Selected"; endif; ?>>
   <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
   <?php endforeach; ?>
   </select>
  </td>

<?php if($brigedit['brig_active'] === '0'):?>
  <td class="text-center" style="width: 1%;">
        <label for="brig-active" class="control-label">Proceso:</u></label>
        <br>
        <input type="radio" name="brig-active" value="0" checked>Activa
        <br>
        <input type="radio" name="brig-active" value="1" >Cancelada
      </td>
<?php endif;?>

<?php if($brigedit['brig_active'] === '1'):?>
  <td class="text-center" style="width: 1%;">
        <label for="brig-active" class="control-label">Proceso:</u></label>
        <br>
        <input type="radio" name="brig-active" value="0">Activa
        <br>
        <input type="radio" name="brig-active" value="1" checked>Cancelada
      </td>
<?php endif;?>

</tr>
</table>

<table class="table" style="border-collapse: collapse; width: 100%;">
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
    <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
  </td>
  <td class="text-center" style="width: 5%;">
  <button name="edit_brig" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
  </td>
</tr>
</Table>

          </form>
         </div>
        </div>
      </div>

      <div class="row">
  <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading">
        <strong>
        <img class="img-tittle" src=".\libs\css\img\B\note.png">
          <span>15 Brigadas Ingresadas</span>
        </strong>
      </div>


<div class="panel-body">
            <table class="table table-bordered table-striped">
            <thead>
              <tr>
              <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Brigada:</th>
                <th class="text-center" style="width: 5%;">Fecha de Evento:</th>
                <th class="text-center" style="width: 5%;">Municipio de Evento:</th>
                <th class="text-center" style="width: 5%;">Fecha de Ingreso:</th>
                <th class="text-center" style="width: 5%;">Fecha de ultimo Movimiento:</th>
                <th class="text-center" style="width: 5%;">Agregado por:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
              </tr>
            </thead>
    
            <tbody>
              <?php
              $brigad = join_brig_info();
               foreach ($brigad as $solacts):?>
              <tr>
                <td class="text-center"><?php echo count_id();?></td>               
                <td class="text-center"> <?php echo remove_junk($solacts['brig_descrip']); ?></td>
                <td class="text-center"> <?php echo read_dateofftime($solacts['brig_dat']); ?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['municip']); ?></td>
                <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
                <td class="text-center">
                <?php
                 $firstfech = read_date($solacts['first_mov']);
                 $lastfech = read_date($solacts['last_mov']);
                if ($firstfech === $lastfech)
                echo'<span class="label label-info">Sin Modificaciones</span>';
                elseif (read_date($solacts['first_mov']) <> 'Otros')
                echo read_date($solacts['last_mov']);
                ?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['username']); ?></td>
                <td class="text-center">
                  <?php
                if (read_dateadv($solacts['brig_dat']) === $fecha_1)
                echo '<span class="label label-warning">Brigada: Falta 1 Dia</span>';
                elseif (read_dateadv($solacts['brig_dat']) === $fecha_2)
                echo '<span class="label label-warning">Brigada: Falta 2 Dias</span>';
                elseif (read_dateadv($solacts['brig_dat']) === $fecha_3)
                echo '<span class="label label-warning">Brigada: Falta 3 Dias</span>';
                elseif (read_dateadv($solacts['brig_dat']) === $fecha_4)
                echo '<span class="label label-warning">Brigada: Falta 4 Dias</span>';
                elseif (read_dateadv($solacts['brig_dat']) === $fecha_5)
                echo '<span class="label label-warning">Brigada: Falta 5 Dias</span>';
                elseif (read_dateadv($solacts['brig_dat']) === $fechanow)
                echo '<span class="label label-danger">Brigada en Proceso</span>';
                elseif (read_dateadv($solacts['brig_dat']) >= $fechanow)
                echo '<span class="label label-info">Preparando Brigada</span>';
                elseif (read_dateadv($solacts['brig_dat']) <= $fechanow)
                echo'<span class="label label-success">Brigada Finalizada</span>';
                elseif (read_dateadv($solacts['brig_dat']) === '')
                echo '<span class="label label-info">*ERROR*</span>';
                elseif (read_dateadv($solacts['brig_dat']) <> 'Otro')
                echo '<span class="label label-info">**ERROR**</span>';
                ?>
              </td>

              </tr>
             <?php endforeach; ?>
            </tbody>
            </table>
      </div>

<?php include_once('layouts/footer.php'); ?>
