<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registrar Brigada';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $userbrig = current_user('3');
  $brig_edit = find_by_id('brigada',(int)$_GET['id']);
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $all_user = find_allusactbrig('users');
  $useradd = $_SESSION["user_id"];
  $date    = make_date();
  $year = date('Y');
  $fechanow = date('m/d/Y', strtotime($date));
  $fecha = date('m/d/Y');
  $fechanow = date('m/d/Y', strtotime($date));
  $fecha_1 = date('m/d/Y', strtotime($fechanow. '+ 1 day'));
  $fecha_2 = date('m/d/Y', strtotime($fechanow. '+ 2 day'));
  $fecha_3 = date('m/d/Y', strtotime($fechanow. '+ 3 day'));
  $fecha_4 = date('m/d/Y', strtotime($fechanow. '+ 4 day'));
  $fecha_5 = date('m/d/Y', strtotime($fechanow. '+ 5 day'));
  $fecha_6 = date('m/d/Y', strtotime($fechanow. '- 1 day'));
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
      //$datebrig = read_dateadv($brig_edit['brig_dat']);
      //if($datebrig <= $fecha_6)
      
     // {
        //$session->msg("d","No se puede Editar la Brigada Finalizada");
        //redirect('add_brig.php');
      //}
      //elseif (read_dateadv($solacts['brig_dat']) <> $fecha_6)
      //echo '';
?>


<?php
  if(isset($_POST['add_usassistbrig'])){
  $req_fields = array('us_asist' );
   validate_fields($req_fields);
  
  if(empty($errors)){
     $us_folio     = remove_junk($db->escape($_POST['brigada']));
     $us_asist     = remove_junk($db->escape($_POST['us_asist']));
     $dept_asist   = remove_junk($db->escape($_POST[$usedept]));
     $brig_dat     = remove_junk($db->escape($_POST['brig_dat']));
     $brig_mun     = remove_junk($db->escape($_POST['brig_mun']));
     $brig_us      = find_by_id('users',$us_asist);
     $filter_brig  = filt_brig_info_asist($us_asist,$us_folio);
     $date         = make_date();
     if(empty($filter_brig))
     {
      $add_fol      = add_fol('0',$us_asist,$us_folio,$brig_dat,$brig_mun,$useradd,$date);
      if($add_fol)
      {
        //$berry2 = log_sol('Brigada',$brig_descr,$brig_dat,$brig_mun,'2019-01-01',$brig_dat,$date,$useradd);
        $session->msg('s',"Usuario Agregado/a");
        redirect("11-add_usassistbrig?id=$us_folio", false);
      } 
      else 
      {
        $session->msg('d',' Lo siento, Registro falló.');
        redirect("11-add_usassistbrig?id=$us_folio", false);
      }
    }
    else
    {
      $session->msg("d","ya se encuentra el usuario Agregado");
      redirect("11-add_usassistbrig?id=$us_folio", false);
    }

   } else{
    $session->msg("d", $errors);
    redirect("11-add_usassistbrig?id=$us_folio", false);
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
            <span>Asistencia de Brigada</span>
         </strong>
</div>

<?php  echo $dept ?> 

<form method="post" action="11-add_usassistbrig" class="clearfix">
<table type="hidden">
 <tr>

  <td class="text-center" style="width: 1%;">
        <input onKeyUp="this.value = this.value.toUpperCase();" type="hidden" class="form-control" name="brigada" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($brig_edit['id']);?>" required>
  </td>

  <td class="text-center" style="width: 5%;">
  <input type="hidden" class="form-control" name="brig_dat" placeholder="Fecha de Brigada" min="1800-01-01" max="2050-01-01" autocomplete="off" value="<?php echo remove_junk($brig_edit['brig_dat']);?>" required>
  </td>

  <td class="text-center" style="width: 5%;">
  <input type="hidden" class="form-control" name="brig_mun" placeholder="Fecha de Brigada" min="1800-01-01" max="2050-01-01" autocomplete="off" value="<?php echo remove_junk($brig_edit['brig_mun']);?>" required>
  </td>

 </tr>
 </table>

<table class="table">
<tr>

<td class="text-center" style="width: 10%;">
  <label for="X" class="control-label">Brigada:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="X" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($brig_edit['brig_descrip']);?>" disabled="true" required>
  </td>


  <td class="text-center" style="width: 5%;">
  <label for="X" class="control-label">Dependencia Solicita:</label>
  <select type="number" class="form-control" name="X" placeholder="Seleccionar Dependencia" max="200" autocomplete="off" disabled="true" required>
   <option value="">Seleccionar Dependencia</option>
   <?php  foreach ($all_instituc as $inst): ?>
   <option value="<?php echo (int)$inst['id'] ?>" <?php if($brig_edit['brig_depend'] === $inst['id']): echo "Selected"; endif; ?>>
   <?php echo $inst['dep_name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

  <td class="text-center" style="width: 5%;">
  <label for="X" class="control-label">Fecha de Brigada:</label>
  <input type="date" class="form-control" name="X" placeholder="Fecha de Brigada" min="1800-01-01" max="2050-01-01" autocomplete="off" value="<?php echo remove_junk($brig_edit['brig_dat']);?>" disabled="true" required>
  </td>
 </tr>

</tr>
</table>

 <table class="table">
<tr>

<td class="text-center" style="width: 10%;">
  <label for="X" class="control-label">Ubicacion:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="X" placeholder="Direccion Brigada" maxlength="200" autocomplete="off" value="<?php echo remove_junk($brig_edit['brig_ubi']);?>" disabled="true" required>
  </td>

  <td class="text-center" style="width: 5%;">
  <label for="X" class="control-label">Municipio de Brigada:</label>
  <select type="number" class="form-control" name="X" placeholder="Seleccionar Municipio" max="200" autocomplete="off" disabled="true" required>
   <option value="">Seleccionar Municipio</option>
   <?php  foreach ($all_munact as $munact): ?>
   <option value="<?php echo (int)$munact['id'] ?>" <?php if($brig_edit['brig_mun'] === $munact['id']): echo "Selected"; endif; ?>>
   <?php echo $munact['name'] ?></option>
   <?php endforeach; ?>
   </select>
  </td>

</tr>
</table>

 </tr>
 </table>

 <table class="table">
  <tr>
  <th class="text-center" style="width: 2%;">Ubicacion o Calle.</th>
  </tr>
  <tr>
  <td>
  <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
  <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="view-brig-ubic" placeholder="Dirección o Ubicacion" rows="3" cols="130" maxlength="300" autocomplete="off" disabled><?php echo remove_junk($brig_edit['brig_ubi']);?></textarea>
  </td>
  </tr>
</Table>

 <table class="table">
  <tr>
    <th class="text-center"><h4>Asignacion de Asistencia</h4></th>
  </tr>
</table>

<table class="table">
<td class="text-center" style="width: 10%;">
</td>
<td class="text-center" style="width: 20%;">
        <div class="panel-body">
        <div class="col-md-12">
          <label for="us_asist">Usuario que Asiste:</label>
          <select class="form-control" name="us_asist" required>
          <div class="row">
          </span>
          <option value="">Seleccionar</option>
          <?php  foreach ($all_user as $use): ?>
          <option value="<?php echo (int)$use['id']; ?>">
          <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']); ?></option>
          <?php endforeach; ?>
          </select>
          </div>
          </div>
        </div>
        </div>
      </td>
<td class="text-center" style="width: 10%;">
</td>
</table>

<table class="table" style="border-collapse: collapse; width: 100%;">
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
    <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
  </td>
  <td class="text-center" style="width: 5%;">
  <button type="submit" name="add_usassistbrig" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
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
          <span>Asistencia de Usuarios</span>
        </strong>
      </div>


<div class="panel-body">
            <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Folio:</th>
                <th class="text-center" style="width: 5%;">Usuario Asistencia:</th>
                <th class="text-center" style="width: 5%;">Brigada:</th>
                <th class="text-center" style="width: 5%;">Fecha de Evento:</th>
                <th class="text-center" style="width: 5%;">Municipio de Evento:</th>
                <th class="text-center" style="width: 5%;">Fecha de Ingreso:</th>
                <th class="text-center" style="width: 5%;">Fecha de ultimo Movimiento:</th>
                <th class="text-center" style="width: 5%;">Agregado por:</th>
              </tr>
            </thead>
    
            <tbody>
              <?php
              $solact = join_brigasist_info((int)$_GET['id']);
               foreach ($solact as $solacts):?>
              <tr>
                <td class="text-center"><?php echo count_id();?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['id']); ?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['userasist']); ?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['brigada']); ?></td>
                <td class="text-center"> <?php echo read_dateofftime($solacts['brig_dat']); ?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['munic']); ?></td>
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
              </tr>
             <?php endforeach; ?>
            </tbody>
            </table>
      </div>

<?php include_once('layouts/footer.php'); ?>
