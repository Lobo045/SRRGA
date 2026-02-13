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
    redirect('11-view_brig.php',false);
    }
    else {
    redirect('11-view_brig.php',false);
    }
    }
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>



<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Asistencia de Brigada</span></strong>
  </div>


<form method="post" class="clearfix">

<table class="table">
  <tr>
    <td class="text-center" style="width: 10%;">
      <label for="act-nom" class="control-label">Brigada:</label>
      <p class="form-view"><?php echo remove_junk($brig_edit['brig_descrip']);?></p>
    </td>
    <td class="text-center" style="width: 10%;">
    <label for="act-ofi" class="control-label">Dependencia Solicita:</label>
    <p class="form-view"><?php $inst_brig = find_table_n_foreach('institucion',$brig_edit['brig_depend']); ?><?php echo remove_junk($inst_brig['dep_name']);?></span></p>
    </td>
    <td class="text-center" style="width: 5%;">
      <label for="act-fechreg" class="control-label">Fecha de Brigada:</label>
      <p class="form-view"><?php echo read_dateofftime($brig_edit['brig_dat']);?></p>
    </td>
    <td class="text-center" style="width: 5%;">
    <label for="act-ofi" class="control-label">Municipio de Brigada:</label>
    <p class="form-view"><?php $mun_brig = find_table_n_foreach('municipality',$brig_edit['brig_mun']); ?><?php echo remove_junk($mun_brig['name']);?></span></p>
    </td>
  </tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 10%;">
      <label for="act-nom" class="control-label">Ubicacion:</label>
        <p class="form-view"><?php echo remove_junk($brig_edit['brig_ubi']);?></p>
    </td>
  </tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 10%;"></td>
    <td class="text-center" style="width: 5%;">   
      <p class="form-view">
        <?php if($brig_edit['brig_active'] === '0'): //Mostrar si esta Activa la Brigada?>
        <span class="label label-success">Activa</span>
        <?php endif;?>
        <?php if($brig_edit['brig_active'] === '1'): //Mostrar si se Cancelo la Brigada?>
        <span class="label label-danger">Cancelada</span>
        <?php endif;?>
      </p>
    </td>
    <td class="text-center" style="width: 10%;"></td>
  </tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 40%;"></td>
    <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </td>

    <td class="text-center" style="width: 5%;">
      <button type="submit" value="Solucionados" class="btn btn-info" formaction=".\11-view_brig"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver Brigadas</button>
    </td>
  </tr>
</Table>


          </form>
         </div>
        </div>
      </div>




<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Asistencia de Usuarios</span>
        </strong>
      </div>


<div class="panel-body">
<table class="table table-bordered table-striped">
<thead>
<tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Usuario Asistencia:</th>
  <th class="text-center" style="width: 5%;">Fecha de Evento:</th>
  <th class="text-center" style="width: 5%;">Municipio de Evento:</th>
  <th class="text-center" style="width: 5%;">Fecha de ultimo Movimiento:</th>
  <th class="text-center" style="width: 5%;">Agregado por:</th>
  <th class="text-center" style="width: 5%;">Fecha de Ingreso:</th>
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
  <td class="text-center">
    <?php
    $firstfech = read_date($solacts['first_mov']);
    $lastfech = read_date($solacts['last_mov']);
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

<?php include_once('layouts/footer.php'); ?>
