<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registrar Brigada';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $brig_edit = find_by_id('brigada',(int)$_GET['id']);
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $all_instituc = find_allactive('institucion');    
  $all_user = find_allOrdus('users');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $brigada = (int)$_GET['id'];
?>

<?php 
                //if ($uaenc === '3')
                //echo'';
                //elseif ($uaenc === '2')
                //redirect('add_solicitud+.php',false);
                //elseif ($uaenc === '1')
                //redirect('add_solicitud+.php',false);
                //elseif ($uaenc === '')
                //redirect('home.php',false);
?>



<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['Backview'])) {
    redirect('view_brig.php',false);
    }
    else {
    redirect('view_brig.php',false);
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


<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span>
      <span>Asistencia de Brigada</span>
      </strong>

    <?php if($uaenc === '1'):  $id_adm = $_GET['id']; //1: Admin?>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <a href="11-edit_brig?id=<?php echo (int)$id_adm;?>" value="Editar" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-eye-open"></span>Editar (Adm)</a>
        <a href="11-add_usassistbrig?id=<?php echo (int)$id_adm;?>" value="Agregar Usuario" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-eye-open"></span>Agregar Us (Adm)</a>
      </div>
    <?php endif;?>


    </div>
    <div class="panel-body">
      <form method="post" class="clearfix">
        <table class="table">
          <tr>
            <td class="text-center" style="width: 10%;">
              <label for="act-nom" class="control-label">Brigada:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="brig-descr" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($brig_edit['brig_descrip']);?>" disabled="true" required>
            </td>
            <td class="text-center" style="width: 5%;">
              <label for="act-ofi" class="control-label">Dependencia Solicita:</label>
              <select type="number" class="form-control" name="X" placeholder="Seleccionar Dependencia" max="200" autocomplete="off" disabled="true" required>
              <option value="">Seleccionar Dependencia</option>
              <?php  foreach ($all_instituc as $inst): ?>
              <option value="<?php echo (int)$inst['id'] ?>" <?php if($brig_edit['brig_depend'] === $inst['id']): echo "Selected"; endif; ?>>
              <?php echo $inst['dep_name'] ?></option>
              <?php endforeach; ?>
              </select>
            </td>
            <td class="text-center" style="width: 5%;">
              <label for="act-fechreg" class="control-label">Fecha de Brigada:</label>
              <input type="date" class="form-control" name="X" placeholder="Fecha de Brigada" min="1800-01-01" max="2050-01-01" autocomplete="off" value="<?php echo remove_junk($brig_edit['brig_dat']);?>" disabled="true" required>
            </td>
          </tr>
        </table>
        <table class="table">
          <tr>
            <td class="text-center" style="width: 10%;">
              <label for="act-nom" class="control-label">Ubicacion:</label>
              <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="X" placeholder="Direccion Brigada" maxlength="200" autocomplete="off" value="<?php echo remove_junk($brig_edit['brig_ubi']);?>" disabled="true" required>
            </td>
            <td class="text-center" style="width: 5%;">
              <label for="act-ofi" class="control-label">Municipio de Brigada:</label>
              <select type="number" class="form-control" name="act-mun" placeholder="Seleccionar Municipio" max="200" autocomplete="off" disabled="true" required>
              <option value="">Seleccionar Municipio</option>
              <?php  foreach ($all_munact as $munact): ?>
              <option value="<?php echo (int)$munact['id'] ?>" <?php if($brig_edit['brig_mun'] === $munact['id']): echo "Selected"; endif; ?>>
              <?php echo $munact['name'] ?></option>
              <?php endforeach; ?>
              </select>
            </td>
          </tr>
        </table>
        <div id="botton-right">
          <a type="submit" value="Agregar" class="btn btn-info" formaction=".\add_brig.php"><span class="glyphicon-btn-xl glyphicon-eye-open"></span>Ver o Agregar Brigada</a>
          <a onclick="history.back()" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </form>
    </div>
  </div>
</div>



<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span>
      <span>Asistencia de Usuarios</span>
      </strong>
    </div>
    <div class="panel-body">




    <table class="table table-bordered table-striped">
            <thead>
              <tr>
              <th class="text-center" style="width: 1%;">#</th>
              <th class="text-center" style="width: 10%;">Usuario Asistencia:</th>
                <th class="text-center">Fecha de Evento:</th>
                <th class="text-center">Municipio de Evento:</th>
                <th class="text-center">Fecha de ultimo Movimiento:</th>
                <th class="text-center">Agregado por:</th>
                <th class="text-center">Fecha de Ingreso:</th>
              </tr>
            </thead>
    
            <tbody>
              <?php
              $solact = join_brigasist_info((int)$_GET['id']);
               foreach ($solact as $solacts):?>
    <tr>
      <td class="text-center"><?php echo count_id();?></td>
      <td class="text-center"> <?php echo remove_junk($solacts['userasist']); ?></td>
      <td class="text-center"> <?php echo read_dateofftime($solacts['brig_dat']); ?></td>
      <td class="text-center"> <?php echo remove_junk($solacts['munic']); ?></td>
      <td class="text-center"><?php $firstfech = read_date($solacts['first_mov']); $lastfech = read_date($solacts['last_mov']);
        if ($firstfech === $lastfech)
        echo'<span class="label label-info">Sin Modificaciones</span>';
        elseif (read_date($solacts['first_mov']) <> 'Otros')
        echo read_date($solacts['last_mov']);?>
      </td>
      <td class="text-center"> <?php echo remove_junk($solacts['username']); ?></td>
      <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    </table>



    </div>
  </div>
</div>


<?php include_once('layouts/footer.php'); ?>
