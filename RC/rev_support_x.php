<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Revisar Soporte';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $sup_rev = find_by_idact('support_process',(int)$_GET['id']);
  $find_mail_one = find_place_id((int)$sup_rev['ofi_sup'],(int)$sup_rev['mun_sup']);
  $viewdetails = find_details_ofi((int)$sup_rev['pla_sub']);
  $all_categories = find_all('categories');
  $all_tact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $usermod = $_SESSION["user_id"];
  $all_oact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $usnamesoli = remove_junk(ucfirst($sup_rev['us_soli']));
  $usnameatend = remove_junk(ucfirst($sup_rev['us_atend']));
  $see_userssoli = find_nameuser($usnamesoli);
  $see_usersatend = find_nameuser($usnameatend);
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $all_pact = find_allactive('priority');
  $all_tact = find_allactive('tip_sup');
  $all_munact = find_allactive('municipality');
  $all_oact = find_allactive('tip_sup');
  $all_eact = find_allactive('status_sol');
  $all_place = find_all_place_active('places');
  if(!$sup_rev){
    $session->msg("d","No Se Encuentra la Solicitud.");
    redirect('solicitudpen.php');
  }
?>

<?php
  $pla_sup    = remove_junk($db->escape($_POST['sup-pla']));
  $pla_sub = place_inf($pla_sup);
?>

<?php foreach ($pla_sub as $plasub):?>
  <?php 
    $data_ofi = remove_junk($plasub['pla_ofi']);
    $data_mun = remove_junk($plasub['pla_mun_id']);
  ?>
<?php endforeach; ?>




<?php
if(isset($_POST['rev_support_x'])){
   $req_fields = array('sup-sol','sup-est');
   validate_fields($req_fields);
   if(empty($errors)){
    $sup_revt     = remove_junk($db->escape($_POST['sup-sol']));
    $rev_sup     = remove_junk($db->escape($_POST['rep-sup']));

    $sup_pla    = remove_junk($db->escape($_POST['sup-pla']));

    $sup_est      = remove_junk($db->escape($_POST['sup-est']));
    $a_id         = remove_junk($db->escape($sup_rev['id']));

    $date_err01   = remove_junk($db->escape($_POST['data-err01']));
    $date_err02   = remove_junk($db->escape($_POST['data-err02']));

    $time_err01   = remove_junk($db->escape($_POST['time-err01']));
    $time_err02   = remove_junk($db->escape($_POST['time-err02']));

    $fetch_err_01 = ($date_err01.' '.$time_err01);
    $fetch_err_02 = ($date_err02.' '.$time_err02);
    $a_ofi =  $data_ofi;
    $a_mun =  $data_mun;

    $date    = make_date();
    $query   = " UPDATE support_process SET";
    $query  .=" us_soli='94',pla_sub ='{$pla_sup}',det_sol_sup ='{$sup_revt}',rep_sup ='{$rev_sup}',solu_sup ='{$sup_est}',us_atend ='{$useradd}',first_mov ='{$fetch_err_01}',fech_atend ='{$fetch_err_02}',ofi_sup='{$a_ofi}',mun_sup='{$a_mun}'";
    //$query  .=" det_sol_sup ='{$sup_revt}',solu_sup ='{$sup_est}',us_atend ='{$useradd}',fech_atend ='{$date}'";
    $query  .=" WHERE (id ='{$sup_rev['id']}' and solu_sup IN (1,2,3,4,5,6,7) and active = '1');";
    $result = $db->query($query);
    if($result && $db->affected_rows() === 1){
      //$berry2 = log_rev($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
      $session->msg('s',"El Registro se Actualizo. ");
      redirect('support', false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('rev_support_x?id='.$sup_rev['id'], false);
    }
} else{
$session->msg("d", $errors);
redirect('rev_support_x?id='.$sup_rev['id'], false);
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
</div>

  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitud de Soporte</span></strong>
    </div>

    <form method="post" action="rev_support_x?id=<?php echo (int)$sup_rev['id'] ?>" class="clearfix" >
      <table class="table">
        <tr><th class="text-center">Datos del Soporte:</th></tr>
      </table>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 20%;">
            <label class="control-label">Solicitud:</label>
            <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Numero de Solicitud" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['id']);?>" required>
          </td>
          <td class="text-center" style="width: 15%;">
            <label for="sup-ori" class="control-label text-center">Origen:</label>
            <select class="form-control text-center" name="sup-ori" readonly="readonly" disabled required>
            <option value="">Origen</option>
            <?php  foreach ($all_oact as $oact): ?>
            <option  value="<?php echo (int)$oact['id']; ?>" <?php if($sup_rev['tip_sup'] === $oact['id']): echo "Selected"; endif; ?> >
            <?php echo $oact['name_tip'] ?></option>
            <?php endforeach; ?>
            </select>
          </td>
          <?php foreach ($see_userssoli as $ussoli): ?>
          <td class="text-center" style="width: 20%;">
            <label class="control-label">Solicitado por:</label>
            <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Solicitante" maxlength="40" autocomplete="off" value="<?php echo remove_junk($ussoli['name']);?> <?php echo remove_junk($ussoli['ap_pat']);?> <?php echo remove_junk($ussoli['ap_mat']);?>" required>
          </td>
          <?php endforeach; ?>
        </tr>
      </table>
      <table class="table">
        <tr>
        <td class="text-center" style="width: 20%;">
          <label for="sup-pla" class="control-label">Ubicación:</label>
          <select class="form-control" name="sup-pla" title="Ubicacion que muestra el encargado del area, el sistema toma en cuenta la ubicacion en este campo." data-toggle="tooltip" required>
          <option value="">Ubicacion</option>
          <?php  foreach ($all_place as $apla):
            $con_us = consult_user($apla['pla_resp']);?>
          <option value="<?php echo (int)$apla['id'];?>" <?php if($sup_rev['pla_sub'] === $apla['id']): echo "selected"; endif; ?>>
          <?php echo $apla['place'] ?> -  Encargado: (<?php echo remove_junk($con_us['name']); ?> <?php echo remove_junk($con_us['ap_pat']); ?> <?php echo remove_junk($con_us['ap_mat']); ?>)</option>
          <?php endforeach; ?>
          </select>
        </td>

          <td class="text-center" style="width: 15%;">
            <label for="fech-sol" class="control-label text-center">Solicitud Ingresada el:</label>
            <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($sup_rev['first_mov']);?>">
          </td>
        </tr>
      </table>
      <?php $pla_rev = find_by_place($sup_rev['ofi_sup'],$sup_rev['mun_sup']); ?>
      <table class="table">
        <tr><th class="text-center">Datos de Contacto:</th></tr>
      </table>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Contacto 1:</label>
            <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Sin Contacto" maxlength="40" autocomplete="off" value="<?php echo remove_junk($pla_rev['pla_tel_conta']);?>" required>
          </td>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Numero Telefonico:</label>
            <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Sin Numero Local" maxlength="40" autocomplete="off" value="<?php echo remove_junk($pla_rev['pla_tel']);?>" required>
          </td>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Contacto 2:</label>
            <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Sin Contacto" maxlength="40" autocomplete="off" value="<?php echo remove_junk($pla_rev['pla_cel_conta']);?>" required>
          </td>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Numero Celular:</label>
            <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Tel Celular" maxlength="40" autocomplete="off" value="<?php echo remove_junk($pla_rev['pla_cel']);?>" required>
          </td>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Oficial:</label>
            <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Sin Contacto" maxlength="40" autocomplete="off" value="<?php echo remove_junk($pla_rev['pla_cel_conta_2']);?>" required>
          </td>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Numero Celular:</label>
            <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Tel Celular" maxlength="40" autocomplete="off" value="<?php echo remove_junk($pla_rev['pla_cel_2']);?>" required>
          </td>
        </tr>
      </table>
      <?php $ip_rev = find_by_ip($sup_rev['ofi_sup'],$sup_rev['mun_sup']); ?>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 20%;">
          <?php  foreach ($find_mail_one as $mai): ?>
          <label class="control-label">Correo Oficialia:</label>
                  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Correo" maxlength="40" autocomplete="off" value="<?php echo remove_junk($mai['pla_mail']);?>" required>
          <?php endforeach; ?>
          </td>
          <td class="text-center" style="width: 10%;">
          <label class="control-label">Ip Modem Lugar:</label>
                  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin IP" maxlength="40" autocomplete="off" value="<?php echo remove_junk($ip_rev['ip_ide']);?>" required>
          </td>
          <td class="text-center" style="width: 20%;">
          <?php  foreach ($find_mail_one as $mai): ?>
          <label class="control-label">Correo Titular:</label>
                  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Correo" maxlength="40" autocomplete="off" value="<?php echo remove_junk($mai['pla_mailofi']);?>" required>
          <?php endforeach; ?>
          </td>
        </tr>
      </table>
      <table class="table">
        <tr>
          <!--
            <tr><th class="text-center" style="width: 30%;">Dirección:</th></tr>
          <tr>
          <td align = "center">
          <textarea name="sup-det" readonly="readonly" disabled placeholder="Escriba el Detalle de la Solicitud" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($pla_rev['pla_dir']);?></textarea>
          </td>
          </tr>
          -->
          <td class="text-center" style="width: 10%;">
            <a type="submit" name="Map" class="btn btn-info" href="https://www.google.com.mx/maps/search/<?php echo remove_junk($pla_rev['pla_tel_conta']);?>" target="_blank"><img class="img-botton" src=".\libs\css\img\W\map.png">Ubicacion</a>
          </td>
        </tr>
      </table>

      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Para el Correo del CAS:</th></tr>
      <tr>
        <td class="form-view">
            <p>Ubicación: <?php echo remove_junk($pla_rev['pla_tel_conta']);?></p>
            <p>Titular: <?php $a_see_users = find_nameuser($pla_rev['pla_resp']); foreach ($a_see_users as $asu): echo remove_junk($asu['user_per'].' '.$asu['name'].' '.$asu['ap_pat']); endforeach;?></p>
            <p>Teléfono: <?php echo remove_junk($pla_rev['pla_tel']);?></p>
            <p>Dirección: <?php echo remove_junk($pla_rev['pla_dir']);?></p>
        </td>
      </tr>
      </table>


            </td>
          </tr>
          </table>
          </td>
        </tr>
      </table>




      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Detalle de Soporte:</th></tr>
        <tr>
          <td align = "center">
          <p><span id="counted"></span></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="rep-sup" placeholder="Escriba la Solucion" rows="2" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['rep_sup']);?></textarea>
          </td>
        </tr>
      </table>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Respuesta:</th></tr>
        <tr>
          <td align = "center">
          <p><span id="counted"></span></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-sol" placeholder="Escriba la Solucion" rows="2" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($sup_rev['det_sol_sup']);?></textarea>
          </td>
        </tr>
      </table>

      <table class="table">
      <td class="text-center" style="width: 10%;">
      <label for="data-err01" class="control-label">Fecha Inicio:</label>
      <input type="date" class="form-control text-center" name="data-err01" required id="date">
      <input type="text" class="form-control text-center" name="time-err01" required value="08:00:00" id="time">
      </td>


      <td class="text-center" style="width: 10%;">
      <label for="data-err02" class="control-label">Fecha Atendido:</label>
      <input type="date" class="form-control text-center" name="data-err02" required id="date">
      <input type="text" class="form-control text-center" name="time-err02" required value="08:10:00" id="time">
      </td>
      </table>



      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="sup-est" class="control-label">Seleccionar Estado:</label>
          <select class="form-control" name="sup-est" required>
          <option value="">Sin Estado</option>
          <?php  foreach ($all_eact as $eact): ?>
          <option  value="<?php echo (int)$eact['id']; ?>" <?php if($sup_rev['solu_sup'] === $eact['id']): echo "Selected"; endif; ?> >
          <?php echo $eact['name_tipo'] ?></option>
          <?php endforeach; ?>
          </select>
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="fech-sol" class="control-label">Atendido el:</label>
          <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($sup_rev['fech_atend']);?>">
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="fech-sol" class="control-label">Atendio:</label>
          <?php foreach ($see_usersatend as $see_atend): ?>
          <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php if (remove_junk(ucfirst($sup_rev['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($sup_rev['us_atend'])) <> '') echo remove_junk($see_atend['name']);?>">
          <?php endforeach; ?>
        </td>
      </table>
      <table class="table">
        </tr>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
          <button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
          </td>
          <td class="text-center" style="width: 5%;">
          <button type="submit" name="rev_support_x" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Responder</button>
          </td>
        </tr>
      </Table>
    </form>
  </div></div>
  <?php $id_place_data = $sup_rev['pla_sub'];
  if ($id_place_data === '56')
    {$id_place = '0';}
  elseif  ($id_place_data <> '56')
    {$id_place = $sup_rev['pla_sub'];}
  ?>
  <?php $data_equip = join_product_table_solicitud($id_place); ?>
  <div  class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Informacion de Equipos en esta Ubicacion</span></strong>
        <div class="pull-right">
        </div>
      </div>

      <table class="table table-bordered table-striped">
      <?php  if ($id_place_data <> '56'):  ?>
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#:</th>
            <th class="text-center" style="width: 1%;">Codigo:</th>
            <th class="text-center" style="width: 10%;">Estado:</th>
            <th class="text-center" style="width: 5%;">Imagen:</th>
            <th class="text-center" style="width: 10%;">Tipo:</th>
            <th class="text-center" style="width: 10%;">Marca:</th>
            <th class="text-center" style="width: 10%;">Modelo:</th>
            <th class="text-center" style="width: 10%;">N/S:</th>
            <th class="text-center" style="width: 10%;">IP:</th>
            <th class="text-center" style="width: 5%;">Asignado:</th>
            <th class="text-center" style="width: 5%;">Ultimo Movimiento:</th>
            <th class="text-center" style="width: 10%;">Acciones:</th>
          </tr>
        </thead>
        <tbody><?php foreach ($data_equip as $val): ?>
          <tr>
            <td><?php echo count_id(); ?></td>
            <td class="text-center">  <?php echo mb_strtoupper($val['pro_code']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['name_sta']); ?></td>
            <td align="center">
              <?php if($val['media_id'] === '0'): ?>
                <img class="center zoomin-img img-circle" src="uploads/models/no_image.jpg" alt="">
              <?php else: ?>
              <img class="center zoomin-img img-circle" src="uploads/models/<?php echo $val['file_name']; ?>" alt="">
              <?php endif; ?>
            </td>
            <td class="text-center"> <?php echo mb_strtoupper($val['name_cat']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['name_mark']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['name_mod']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['pro_ser']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['pro_ip']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($val['usname']); ?> <?php echo mb_strtoupper($val['ap_pat']); ?> <?php echo mb_strtoupper($val['ap_mat']); ?></td>
            <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
            <td class="text-center">
              <div class="btn-group">
              <a href="view_product.php?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
              <img class="img-minbot" src=".\libs\css\img\W\magni.png">
              </a>
              <a href="edit_product.php?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                <span class="glyphicon-btn-s glyphicon-pencil"></span>
              </a>
            </td>
          </tr>
        <?php endforeach; ?></tbody>
      <?php endif; ?>
      <?php  if ($id_place_data === '56'):  ?>
        <table class="table">
          <tr>
            <th class="text-center" style="width: 2%;">Pabellon cuenta con muchos equipos, favor de revisarlo en los filtros de Inventario.</th>
          </tr>
        </table>
      <?php endif; ?>
      </table> 
  </div></div>

  <?php //Funcion Historial ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Historial de Detalles en Sitio 10 Ultimas</span></strong>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#:</th>
            <th class="text-center">No:</th>
            <th class="text-center">Lugar:</th>
            <th class="text-center">Solicitud:</th>
            <th class="text-center">Solucion:</th>
            <th class="text-center">Fecha Solicitado:</th>
            <th class="text-center">Fecha Respuesta:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center">Atendido:</th>
          </tr>
        </thead>
        <tbody><?php foreach ($viewdetails as $viewdet):?>
        <tr>
          <td><?php echo count_id(); ?></td>
          <td class="text-center" style="width: 1%;"> <?php echo remove_junk($viewdet['id']); ?></td>
          <td class="text-center" style="width: 7%;"><?php echo remove_junk($viewdet['place']); ?></td>
          <td class="text-center" style="width: 30%;"> <?php echo remove_junk($viewdet['rep_sup']); ?></td>
          <td class="text-center" style="width: 30%;"> <?php echo remove_junk($viewdet['det_sol_sup']); ?></td>
          <td class="text-center" style="width: 7%;"> <?php echo read_date($viewdet['first_mov']); ?></td>
          <td class="text-center" style="width: 7%;"> <?php echo read_date($viewdet['fech_atend']); ?></td>
          <td class="text-center"> <?php echo remove_junk($viewdet['usname']); ?></td>
          <td class="text-center"> <?php 
            if (remove_junk($viewdet['name_tipo']) === 'Solucionado')
            echo'<span class="label label-success">Solucionado</span>';
            elseif (remove_junk($viewdet['name_tipo']) === 'En Proceso')
            echo'<span class="label label-ref">Pendiente</span>';
            elseif (remove_junk($viewdet['name_tipo']) === 'Abierto')
            echo '<span class="label label-success">Abierto</span>';
            elseif (remove_junk($viewdet['name_tipo']) === 'Cerrado')
            echo '<span class="label label-danger">Cerrado</span>';
            elseif (remove_junk($viewdet['name_tipo']) === 'Editado')
            echo '<span class="label label-tip">Editado</span>';
            elseif (remove_junk($viewdet['name_tipo']) === 'Revisar')
            echo '<span class="label label-danger">Revisar --></span>';
            elseif (remove_junk($viewdet['name_tipo']) === 'Revisar')
            echo '<span class="label label-danger">*ERROR*</span>';
            elseif (remove_junk($viewdet['name_tipo']) === 'Error')
            echo '<span class="label label-danger">Error</span>';
            elseif (remove_junk($viewdet['name_tipo']) <> 'Otro')
            echo remove_junk($viewdet['name_tipo']);?>
          </td>
          <td class="text-center"> <?php echo remove_junk($viewdet['usatend']); ?></td>
        </tr>
        <?php endforeach; ?></tbody>
      </table>
    </div>
  </div></div>

<?php include_once('layouts/footer.php'); ?>
