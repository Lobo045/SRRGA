<?php
  $page_title = 'Atender Solicitud';
  require_once('includes/load.php');
  include_once('Ψ-a-data.php');
  page_require_level(9);


  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);

  $user       = current_user();
  $act_rev    = find_by_idact('p_archive',$id_decry);
  $all_tact   = find_allactive('tip_act');
  $all_munact = find_allactive('municipality');
  $all_oact   = find_allactive('tip_enc');
  $all_eact   = find_allactive('status_sol');
  $all_user   = find_allactive('users');
  $usname     = remove_junk(ucfirst($act_rev['us_add']));
  $see_users  = find_nameuser($usname);
  $usname2    = remove_junk(ucfirst($act_rev['a_us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3    = remove_junk(ucfirst($act_rev['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $useradd    = $_SESSION["user_id"];
  $urank      = remove_junk(ucfirst($user['user_level']));
  $area       = remove_junk(ucfirst($user['user_dept']));
  $id_sol     =  remove_junk(ucfirst($act_rev['id']));




  $fecha_mod      = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-10 min'));

  if(remove_junk($act_rev['a_solu_req']) === '4'){
    if((read_date_24h($act_rev['last_mov'])) > $fecha_mod){}
    else
    {$session->msg('d','La peticion no puede ser modificado despues de 10 min.'); redirect('Ψ-requests', false);}
  }
?>

<?php
  $d_tenc = $act_rev['tip_enc'];
  $f_tenc = find_tabla_id('tip_enc',$d_tenc); 

  $d_tact = $act_rev['tip_act'];
  $f_tact = find_tabla_id('tip_act',$d_tact); 

  $d_acto = $act_rev['tip_acto'];
  $f_acto = find_tabla_id('tip_acto',$d_acto); 

  $d_prio = $act_rev['prio_act'];
  $f_prio = find_tabla_id('priority',$d_prio); 

  $d_munic = $act_rev['mun_act'];
  $f_munic = find_tabla_id('municipality',$d_munic); 

  $d_stat = $act_rev['solu_act'];
  $f_stat = find_tabla_id('status_sol',$d_stat); 
?>

<?php 
  if ($urank === '100')
  redirect('home.php',false);
  elseif ($urank === '5')
  echo'';
  elseif ($urank === '4')
  echo'';
  elseif ($urank === '3')
  echo'';
  elseif ($urank === '2')
  echo'';
  elseif ($urank === '1')
  echo'';
  else
  redirect('home.php',false);
?>

<?php
 if(isset($_POST['Ψ-rev_request'])){
  if(remove_junk($act_rev['a_solu_req']) === '1' || remove_junk($act_rev['a_solu_req']) === '6'){
    $req_fields = array();
  }
  elseif(remove_junk($act_rev['a_solu_req']) === '2'){
    $req_fields = array('act-sol');
  }
  elseif(remove_junk($act_rev['a_solu_req']) === '4'){
    $req_fields = array();
  }
  validate_fields($req_fields);
 if(empty($errors)){
     $act_revt     = remove_junk($db->escape($_POST['act-sol']));
     $act_cade     = remove_junk($db->escape($_POST['act-cade']));
     $act_est      = remove_junk($db->escape($_POST['act-est']));
     $act_tip      = remove_junk($db->escape($act_rev['tip_act']));
     $a_nom        = remove_junk($db->escape($act_rev['nom_reg']));
     $a_appat      = remove_junk($db->escape($act_rev['apepat_reg']));
     $a_apmat      = remove_junk($db->escape($act_rev['apemat_reg']));
     $a_id         = remove_junk($db->escape($act_rev['id']));
     $date         = make_date();

     if(!$act_rev['file_name_i'] AND remove_junk($act_rev['a_solu_req']) === '2') {
      $session->msg('w',' No se ha anexado el archivo a esta solicitud.'); redirect('Ψ-rev_request?data='.$data_id, false);
      } 
    else{
      if(remove_junk($act_rev['a_solu_req']) === '1' || remove_junk($act_rev['a_solu_req']) === '6'){
        $query   = "UPDATE p_archive  SET";
        $query  .=" a_solu_req ='2',a_us_atend ='{$useradd}',a_fech_atend ='{$date}'";
        $query  .=" WHERE (id ='{$act_rev['id']}' and a_solu_req IN (1,2,3,4,6,7) and active = '1');";
        $result = $db->query($query);
      }
      elseif(remove_junk($act_rev['a_solu_req']) === '2'){
        $query   = "UPDATE p_archive  SET";
        $query  .=" a_det_sol_req ='{$act_revt}',a_solu_req ='4',a_us_atend ='{$useradd}',a_fech_atend ='{$date}'";
        $query  .=" WHERE (id ='{$act_rev['id']}' and a_solu_req IN (1,2,3,4,6,7) and active = '1');";
        $result = $db->query($query);
      }
      elseif(remove_junk($act_rev['a_solu_req']) === '3' || remove_junk($act_rev['a_solu_req']) === '4'){
        $query   = "UPDATE p_archive  SET";
        $query  .=" a_det_sol_req ='{$act_revt}',a_solu_req ='2',a_us_atend ='{$useradd}',a_fech_atend ='{$date}'";
        $query  .=" WHERE (id ='{$act_rev['id']}' and a_solu_req IN (1,2,3,4,6,7) and active = '1');";
        $result = $db->query($query);
      }
      if($result && $db->affected_rows() === 1){$session->msg('s',"La Solicitud ha sido Actualizado. "); redirect('Ψ-requests', false);} 
      else {$session->msg('d',' Lo siento, Actualización falló.'); redirect('Ψ-rev_request?data='.$data_id, false);}
    }

    
 } else{
     $session->msg("d", $errors);
     redirect('Ψ-rev_request?data='.$data_id, false);
 }
  }
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Solicitud:</span></strong>
    <div class="pull-right">
      <?php if(remove_junk($act_rev['a_solu_req']) === '2'):?>
        <a href="Ψ-cancel_request?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-remove"></span>Marcar error en Datos</a>
        <a href="Ψ-receipt_print?data=<?php echo $data_id;?>" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Imprimir</a>
      <?php endif;?>
    </div>
  </div>
  <form method="post" action="Ψ-rev_request?data=<?php echo $data_id?>">
    <table class="table">
      <?php foreach ($f_tenc as $tenc): ?>
        <td class="text-center-ar" style="width: 20%;">
        <label class="control-label text-center-ar">Origen:</label>
        <p class="form-view"><?php echo remove_junk($tenc['name_tip']);?></p>
        </td>
      <?php endforeach; ?>

      <?php foreach ($f_tact as $tact): ?>
        <td class="text-center-ar" style="width: 20%;">
        <label class="control-label text-center-ar">Tipo de Acta:</label>
        <p class="form-view"><?php echo remove_junk($tact['act_name']);?></p>
        </td>
      <?php endforeach; ?>

      <?php foreach ($f_acto as $acto): ?>
        <td class="text-center-ar" style="width: 25%;">
        <label class="control-label text-center-ar">Tipo de Acto:</label>
        <p class="form-view"><?php echo remove_junk($acto['tip_toname']);?></p>
        </td>
      <?php endforeach; ?>
    </table>

    <table class="table">
      <td class="text-center-ar" style="width: 10%;">
        <label class="control-label">No. Solicitud:</label>
        <p class="form-view"><?php echo remove_junk($act_rev['id']);?></p>
      </td>
      <td class="text-center-ar" style="width: 10%;">
        <label for="fech-reg" class="control-label">Ingresado:</label>
        <p class="form-view"><?php echo read_date($act_rev['first_mov']);?></p>
      </td>
      <td class="text-center-ar" style="width: 10%;">
        <label class="control-label">Ingresado por:</label>
        <?php foreach ($see_users as $see_user): ?>
        <p class="form-view"><?php echo remove_junk($see_user['name']);?></p>
        <?php endforeach; ?>
      </td>
    </table>

    <table class="table">
      <tr><th class="text-center-ar" style="width: 100%;">Detalle de Acta</th></tr>
    </table>

    <table class="table">
      <?php if($act_rev['tip_act'] === '1'):?>
      <tr>
        <td class="text-center-ar" style="width: 10%;">
          <label class="control-label">Nombre de registrado</label>
          <p class="form-view"><?php echo remove_junk($act_rev['nom_reg']);?> <?php echo remove_junk($act_rev['apepat_reg']);?> <?php echo remove_junk($act_rev['apemat_reg']);?></p>
        </td>
        
        <td class="text-center-ar" style="width: 10%;">
          <label class="control-label">Fecha de Nacimiento</label>
          <p class="form-view"><?php echo read_dateofftime($act_rev['fechnac_reg']);?></p>
        </td>
      </tr>

      <?php elseif($act_rev['tip_act'] === '2'):?>
      <tr>
        <td class="text-center-ar" style="width: 10%;">
          <label class="control-label">Nombre del Difunto</label>
          <p class="form-view"><?php echo remove_junk($act_rev['nom_reg']);?> <?php echo remove_junk($act_rev['apepat_reg']);?> <?php echo remove_junk($act_rev['apemat_reg']);?></p>
        </td>
      </tr>
      <?php elseif($act_rev['tip_act'] === '3'): ?>
        <tr>
          <td class="text-center-ar" style="width: 10%;">
            <label class="control-label">Nombre de Conyugue 1</label>
            <p class="form-view"><?php echo remove_junk($act_rev['nom_reg']);?> <?php echo remove_junk($act_rev['apepat_reg']);?> <?php echo remove_junk($act_rev['apemat_reg']);?></p>
          </td>
          <td class="text-center-ar" style="width: 10%;">
            <label class="control-label">Nombre de Conyugue 2</label>
            <p class="form-view"><?php echo remove_junk($act_rev['nom_reg2']);?> <?php echo remove_junk($act_rev['apepat_reg2']);?> <?php echo remove_junk($act_rev['apemat_reg2']);?></p>
          </td>
        </tr>
      <?php endif;?>
    </table>

    <table class="table">
      <tr>
        <td class="text-center-ar" style="width: 5%;">
          <label  class="control-label">No Acta</label>
          <p class="form-view"><?php echo remove_junk($act_rev['no_act']);?></p>
        </td>
        <td class="text-center-ar" style="width: 5%;">
          <label  class="control-label">Libro:</label>
          <p class="form-view"><?php echo remove_junk($act_rev['lib_act']);?></p>
        </td>
        <td class="text-center-ar" style="width: 10%;">
          <label  class="control-label">Fecha de Registro</label>
          <p class="form-view"><?php echo read_dateofftime($act_rev['fechreg_act']);?></p>
        </td>

        <td class="text-center-ar" style="width: 5%;">
          <label class="control-label">Año de Registro</label>
          <p class="form-view"><?php echo remove_junk($act_rev['anreg_act']);?></p>
        </td>
        <td class="text-center-ar" style="width: 5%;">
          <label class="control-label">Oficialía</label>
          <p class="form-view"><?php echo remove_junk($act_rev['ofi_act']);?></p>
        </td>

        <?php foreach ($f_munic as $munic): ?>
          <td class="text-center-ar" style="width: 10%;">
          <label class="control-label text-center-ar">Municipio de Registro:</label>
          <p class="form-view"><?php echo remove_junk($munic['name']);?></p>
          </td>
        <?php endforeach; ?>
      </tr>
    </table>


    <table class="table">
      <tr><th class="text-center-ar" style="width: 100%;">Solicitud:</th></tr>
    </table>

    <table class="table">
      <tr>
      <td align = "center">
        <p class="form-view"><?php if(empty(read_date($act_rev['a_det_req']))) echo 'Sin Observaciones'; else echo remove_junk($act_rev['a_det_req']);?></p>
      </td>
      </tr>
    </table>








    <?php if($act_rev['a_solu_req'] === '2'): {?>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Archivo Escaneado</th></tr>
      <tr>

      <?php if(!$act_rev['file_name_i']): {?>
        <table class="table">
          <tr>
            <td class="text-center" style="width: 30%;"></td>
            <td class="text-center">
              <a href="Ψ-doc_attached_act?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-open-file"></span>Agregar Archivo</a>
            </td>
            </td>
            <td class="text-center" style="width: 30%;"></td>
          </tr>
        </table>
      <?php } else: {?>
      <td class="text-center">
      <a href="Ψ-doc_attached_act?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-open-file"></span>Editar archivo anexo</a>
        <a href="Ψ-view_attached_act?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver documento de Archivo</a>
      </td>
      <?php } endif; ?>
      </tr>
    </table>
  <?php } endif; ?>

  <?php if(remove_junk($act_rev['a_solu_req']) === '2'):?>
    <table class="table">
      <tr><th class="text-center-ar" style="width: 30%;">Respuesta:</th></tr>
      <tr>
      <td align = "center">
      <p><span id="counted"></span></p>
      <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="act-sol" placeholder="Escriba la Solucion" rows="3" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($act_rev['a_det_sol_req']);?></textarea>
      </td>
      </tr>
    </table>
    <table class="table">

    <td class="text-center-ar" style="width: 10%;">
      <label for="fech-sol" class="control-label">Atendido el:</label>
      <p class="form-view"><?php echo read_date($act_rev['a_fech_atend']);?></p>
    </td>

      <td class="text-center-ar" style="width: 10%;">
        <label for="fech-sol" class="control-label">Atendio:</label>
        <?php foreach ($see_users2 as $see_user2): ?>
          <p class="form-view"><?php if (remove_junk(ucfirst($act_rev['a_us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($act_rev['a_us_atend'])) <> '0') echo remove_junk($see_user2['name']);?></p>
        <?php endforeach; ?>
      </td>
    </table>
  <?php endif;?>

  <?php if(remove_junk($act_rev['a_solu_req']) === '1' || remove_junk($act_rev['a_solu_req']) === '6'):?>
    <table class="table">
      <td class="text-center-ar">
      <div class="pull-right">
        <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        <button type="submit" name="Ψ-rev_request" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Atender: En Proceso</button>
      </div>
      </td>
    </table>
    <?php endif;?>

    <?php if(remove_junk($act_rev['a_solu_req']) === '2'):?>
    <table class="table">
      <td class="text-center-ar">
      <div class="pull-right">
        <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        <button type="submit" name="Ψ-rev_request" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Finalizar</button>
      </div>
      </td>
    </table>
  <?php endif;?>


  <?php if(remove_junk($act_rev['a_solu_req']) === '3' || remove_junk($act_rev['a_solu_req']) === '4'):?>
    <table class="table">
      <td class="text-center-ar">
      <div class="pull-right">
        <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        <button type="submit" name="Ψ-rev_request" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Regresar a "En Proceso"</button>
      </div>
      </td>
    </table>
  <?php endif;?>



  </form>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
