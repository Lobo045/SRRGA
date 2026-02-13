<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Atender Solicitud';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $act_sol = find_by_idact('act_process',(int)$_GET['id']);
  $all_munact = find_allactive('municipality');
  $all_pact   = find_allactive('priority');


  $all_uscap = find_allactivecapt('users');
  $all_eact = find_allactive('status_sol');
  $id_user = $all_uscap[0]['id'];


  $all_user = find_allactive('users');
  $count_capt = count_capt('act_process');
  $count_capt2 = count_capt2('act_process');
  $usname = remove_junk(ucfirst($act_sol['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($act_sol['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3 = remove_junk(ucfirst($act_sol['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $useradd = $_SESSION["user_id"];
  $usassign = remove_junk(ucfirst($act_sol['us_assign']));
  $see_usersassign = find_nameuser($usassign);
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $id_sol =  remove_junk(ucfirst($act_sol['id']));
  $dateassign    = make_date();
?>

<?php
  //                if ($urank === '5')
  //                redirect('home.php',false);
  //                elseif ($urank === '4')
  //                echo'';
  //                elseif ($urank === '3')
  //                echo'';
  //                elseif ($urank === '2')
  //                echo'';
  //                elseif ($urank === '1')
  //                echo'';
  //                else
  //                redirect('home.php',false);
?>

<?php
  $d_tenc = $act_sol['tip_enc'];
  $f_tenc = find_tabla_id('tip_enc',$d_tenc); 

  $d_tact = $act_sol['tip_act'];
  $f_tact = find_tabla_id('tip_act',$d_tact); 

  $d_acto = $$act_sol['tip_acto'];
  $f_acto = find_tabla_id('tip_acto',$d_acto); 

  $d_prio = $act_sol['prio_act'];
  $f_prio = find_tabla_id('priority',$d_prio); 

  $d_munic = $act_sol['mun_act'];
  $f_munic = find_tabla_id('municipality',$d_munic); 

  $d_stat = $act_sol['solu_act'];
  $f_stat = find_tabla_id('status_sol',$d_stat); 
?>

<?php
  if(isset($_POST['rev_solicitud(Cap+)'])){
    $req_fields = array('us-assign');
    validate_fields($req_fields);

  if(empty($errors)){
    $us_assign       = remove_junk($db->escape($_POST['us-assign']));
    $a_id            = remove_junk($db->escape($act_sol['id']));
    $a_prio          = remove_junk($db->escape($_POST['act-prio']));
    $date            = make_date();
    $query           = "UPDATE act_process SET";
    $query          .=" us_assign ='{$us_assign}',prio_act='{$a_prio}',assign_mov='{$dateassign}',us_assign_mov='{$useradd}'";
    $query          .=" WHERE (id ='{$act_sol['id']}' and solu_act IN (1,2,3,6,7) and active = '1');";
    $result          = $db->query($query);
      if($result && $db->affected_rows() === 1){
        $berry2 = log_atendassign($a_id,$date,$useradd,$us_assign);
        $session->msg('s',"La Solicitud ha sido Actualizado. ");
        redirect('solicitud', false);
      } else {
        $session->msg('d',' Lo siento, Actualización falló.');
        redirect('rev_solicitud(Cap+)?id='.$act_sol['id'], false);
      }
  } else{
    $session->msg("d", $errors);
    redirect('rev_solicitud(Cap+)?id='.$act_sol['id'], false);
  }
  }
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg);?>
  </div>
</div>

<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
  <div class="panel-heading  clearfix">
    <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Asignar Captura No: <?php print_r($all_uscap[0]['id']);?></span> </strong>
    <div class="pull-right">
      <a href="report_solENVIMP?id=<?php echo (int)$act_sol['id'];?>" type="submit" name="submitsol" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Imprimir</a>
    </div>
  </div>

<form method="post" action="rev_solicitud(Cap+)?id=<?php echo (int)$act_sol['id'] ?>">
  <table class="table">
    <?php foreach ($f_tenc as $tenc): ?>
      <td class="text-center" style="width: 10%;">
      <label class="control-label text-center">Origen:</label>
      <p class="form-view"><?php echo remove_junk($tenc['name_tip']);?></p>
      </td>
    <?php endforeach; ?>

    <?php foreach ($f_tact as $tact): ?>
      <td class="text-center" style="width: 10%;">
      <label class="control-label text-center">Tipo de Acta:</label>
      <p class="form-view"><?php echo remove_junk($tact['act_name']);?></p>
      </td>
    <?php endforeach; ?>

    <?php foreach ($f_acto as $acto): ?>
      <td class="text-center" style="width: 10%;">
      <label class="control-label text-center">Tipo de Acto:</label>
      <p class="form-view"><?php echo remove_junk($acto['tip_toname']);?></p>
      </td>
    <?php endforeach; ?>

    <?php foreach ($f_prio as $prio): ?>
      <td class="text-center" style="width: 10%;">
      <label class="control-label text-center">Prioridad:</label>
      <p class="form-view"><?php echo remove_junk($prio['prio_name']);?></p>
      </td>
    <?php endforeach; ?>

    <td class="text-center" style="width: 10%;">
      <label for="fech-reg" class="control-label">Ingresado:</label>
      <p class="form-view"><?php echo read_date($act_sol['first_mov']);?></p>
    </td>

    <td class="text-center" style="width: 10%;">
      <label class="control-label">Ingresado por:</label>
      <?php foreach ($see_users as $see_user): ?>
      <p class="form-view"><?php echo remove_junk($see_user['name']);?> <?php echo remove_junk($see_user['ap_pat']);?></p>
      <?php endforeach; ?>
    </td>

    <td class="text-center" style="width: 10%;">
      <label class="control-label">Editado por:</label>
      <?php foreach ($see_users3 as $see_user3): ?>
      <p class="form-view"><?php if (remove_junk(ucfirst($act_sol['us_mod'])) === '0') echo 'Sin Editar'; elseif(remove_junk(ucfirst($act_sol['us_mod'])) <> '0')  echo remove_junk($see_user3['name']);?></p>
      <?php endforeach; ?>
    </td>
  </table>

  <?php if($act_sol['tip_act'] === '1'): ?>
  <table class="table">
    <tr>
      <td class="text-center" style="width: 10%;">
      <label class="control-label text-center">Nombre de registrado</label>
      <p class="form-view"><?php echo remove_junk($act_sol['nom_reg']);?> <?php echo remove_junk($act_sol['apepat_reg']);?> <?php echo remove_junk($act_sol['apemat_reg']);?></p>
      </td>

      <td class="text-center" style="width: 10%;">
      <label class="control-label text-center">Fecha de Nacimiento</label>
      <p class="form-view"><?php echo read_dateofftime($act_sol['fechnac_reg']);?></p>
      </td>
    </tr>
  </table>

  <?php elseif($act_sol['tip_act'] === '2'): ?>
  <table class="table">
    <tr>
      <td class="text-center" style="width: 10%;">
      <label class="control-label text-center">Nombre de registrado</label>
      <p class="form-view"><?php echo remove_junk($act_sol['nom_reg']);?> <?php echo remove_junk($act_sol['apepat_reg']);?> <?php echo remove_junk($act_sol['apemat_reg']);?></p>
      </td>
    </tr>
  </table>

  <?php elseif($act_sol['tip_act'] === '3'): ?>
  <table class="table">
  <tr>
      <td class="text-center" style="width: 10%;">
        <label class="control-label text-center">Nombre de Conyugue 1</label>
        <p class="form-view"><?php echo remove_junk($act_sol['nom_reg']);?> <?php echo remove_junk($act_sol['apepat_reg']);?> <?php echo remove_junk($act_sol['apemat_reg']);?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label text-center">Nombre de Conyugue 2</label>
        <p class="form-view"><?php echo remove_junk($act_sol['nom_reg2']);?> <?php echo remove_junk($act_sol['apepat_reg2']);?> <?php echo remove_junk($act_sol['apemat_reg2']);?></p>
      </td>
  </tr>
  </table>
  <?php endif;?>

  <table class="table">
    <tr>
    <td class="text-center" style="width: 5%;">
      <label  class="control-label">No Acta</label>
      <p class="form-view"><?php echo remove_junk($act_sol['no_act']);?></p>
    </td>
    <td class="text-center" style="width: 5%;">
      <label  class="control-label">Libro:</label>
      <p class="form-view"><?php echo remove_junk($act_sol['lib_act']);?></p>
    </td>
    <td class="text-center" style="width: 10%;">
      <label  class="control-label">Fecha de Registro</label>
      <p class="form-view"><?php echo read_dateofftime($act_sol['fechreg_act']);?></p>
    </td>

    <td class="text-center" style="width: 5%;">
      <label class="control-label">Año de Registro</label>
      <p class="form-view"><?php echo remove_junk($act_sol['anreg_act']);?></p>
    </td>
    <td class="text-center" style="width: 5%;">
      <label class="control-label">Oficialía</label>
      <p class="form-view"><?php echo remove_junk($act_sol['ofi_act']);?></p>
    </td>

    <?php foreach ($f_munic as $munic): ?>
      <td class="text-center" style="width: 10%;">
      <label class="control-label text-center">Municipio de Registro:</label>
      <p class="form-view"><?php echo remove_junk($munic['name']);?></p>
      </td>
    <?php endforeach; ?>
    </tr>
  </table>

  <table class="table">
    <tr><th class="text-center" style="width: 30%;">Detalle de Solicitud</th></tr>
    <tr>
    <td class="text-center">
    <p class="form-view"><?php echo remove_junk($act_sol['rep_act']);?></p>
    </td>
    </tr>
  </table>

  <table class="table">
    <th class="text-center" style="width: 30%;">Cadena Generada con Datos de Esta Solicitud: 
    <u style="color: 	#B22222">
    <?php
    $n = 5;
    printf('%01d', $act_sol['tip_act']);
    printf('%02d', '19');
    printf('%03d', $act_sol['mun_act']);
    printf('%04d', $act_sol['ofi_act']);
    printf('%04d', $act_sol['anreg_act']);
    printf('%05d', $act_sol['no_act']);
    printf('%01d', '0');
    ?></u></th>

    <th class="text-center" style="width: 30%;">Con BIS "1" de esta Solicitud: 
    <u style="color: 	#B22222"><?php
    $n = 5;
    printf('%01d', $act_sol['tip_act']);
    printf('%02d', '19');
    printf('%03d', $act_sol['mun_act']);
    printf('%04d', $act_sol['ofi_act']);
    printf('%04d', $act_sol['anreg_act']);
    printf('%05d', $act_sol['no_act']);
    printf('%01d', '1');
    ?></u></th>
  </table>  

  <?php $capsec = remove_junk(ucfirst($act_sol['us_assign']));?>
  <?php if($capsec === '0'):?>
  <table align = "center" class="table">
  <td class="text-center" style="width: 20%;">
  <label class="control-label">Asignar a:</label>
  <select class="form-control" name="us-assign" required>
  <option value="">Seleccionar Usuario</option>
  <?php  foreach ($all_uscap as $capt): ?>
  <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
  <?php echo $capt['name'] ?> <?php echo $capt['ap_pat']; ?> <?php echo $capt['ap_mat']; ?></option>
  <?php endforeach; ?>
  </select>
  </td>

  <td class="text-center" style="width: 10%;">
  <label for="act-tip" class="control-label">Prioridad:</label>
  <select class="form-control" name="act-prio" required>
  <option value="">Seleccionar</option>
  <?php  foreach ($all_pact as $pact): ?>
  <option value="<?php echo (int)$pact['id']; ?>" <?php if($act_sol['prio_act'] === $pact['id']): echo "Selected"; endif; ?> >
  <?php echo $pact['prio_name'] ?></option>
  <?php endforeach; ?>
  </select>
  </td>
  </table>
  <?php endif;?>

  <?php if($capsec <> '0'):?>
    <table align = "center" class="table" style="width: 50%;">
  <td class="text-center" style="width: 20%;">
  <label class="control-label">Reasignar a:</label>
  <select class="form-control" name="us-assign" required>
  <option value="">Seleccionar Usuario</option>
  <?php  foreach ($all_uscap as $capt): ?>
  <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
  <?php echo $capt['name'] ?> <?php echo $capt['ap_pat']; ?> <?php echo $capt['ap_mat']; ?></option>
  <?php endforeach; ?>
  </select>
  </td>

  <td class="text-center" style="width: 10%;">
  <label for="act-tip" class="control-label">Prioridad:</label>
  <select class="form-control" name="act-prio" required>
  <option value="">Seleccionar</option>
  <?php  foreach ($all_pact as $pact): ?>
  <option value="<?php echo (int)$pact['id']; ?>" <?php if($act_sol['prio_act'] === $pact['id']): echo "Selected"; endif; ?> >
  <?php echo $pact['prio_name'] ?></option>
  <?php endforeach; ?>
  </select>
  </td>
  </table>
  <?php endif;?>

  <table align = "center" class="table" style="width: 60%;">
    <td class="text-center" style="width: 25%;">
    <?php  foreach ($count_capt as $capt): ?>
      <p class="form-view"><?php echo remove_junk($capt['name']);?></p>
    <?php endforeach; ?>
    </td>

    <td class="text-center" style="width: 25%;">
    <?php  foreach ($count_capt as $capt): ?>
      <p class="form-view">Asignadas Hoy: <?php echo remove_junk($capt['COUNT(*)']);?></p>
    <?php endforeach; ?>
    </td>

    <td class="text-center" style="width: 25%;">
    <?php  foreach ($count_capt2 as $capt2): ?>
      <p class="form-view">Total Asignadas: <?php echo remove_junk($capt2['COUNT(*)']);?></p>
    <?php endforeach; ?>
    </td>
  </table>


  <table align = "center">
    <td class="text-center" style="width: 20%;">
    </td>
    <td style="width: 10%;">
      <a onclick="location.href='./rev_solicitud?id=<?php echo (int)$act_sol['id'] ?>'" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-pencil"></span>Contestar Solicitud</a>
    </td>

    <td style="width: 10%;">
      <a href="solicitud" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </td>

    <?php if($capsec === '0'):?>
    <td style="width: 10%;">
      <button type="submit" name="rev_solicitud(Cap+)" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-random"></span>Asignar Solicitud</button>
    </td>
    <?php endif;?>

    <?php if($capsec <> '0'):?>
    <td class="text-center" style="width: 10%;">
      <?PHP//Botton Modal?>
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-random"></span>Reasignar</button>
      </td>
      <td class="text-center" style="width: 20%;">
    </td>
    <?php endif;?>
  </Table>

  <?PHP//div Modal Entrega?>
  <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
  <div class="modal-content">
  <div class="modal-header">
  <h3 class="modal-title" id="ModalbuttonLabel">Atencion!</h3>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
  <span aria-hidden="true">&times;</span>
  </button>
  </div>
  <div class="modal-body">
  <?php  foreach ($see_usersassign as $sua): ?>
  <h4>La solicitud ya fue asignada a <a style="color:#FF0000";><?php echo $sua['name']; ?> <?php echo $sua['ap_pat']; ?> <?php echo $sua['ap_mat']; ?></a>, desea asignar nuevamente?</h4>
  <?php endforeach; ?>
  </tr>
  </table>

  </div>
  <div class="modal-footer">
  <button type="button" class="btn btn-danger" data-dismiss="modal"><img class="img-botton" src=".\libs\css\img\W\cancel.png">No</button>
  <button type="submit" name="rev_solicitud(Cap+)" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Si</button>
  </div>
  </div>
  </div>
  </div>
  </form>
<?PHP//Form?>

</form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
