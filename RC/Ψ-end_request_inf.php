<?php
  $page_title = 'Atender Solicitud';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ψ-a-data.php');

  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);

  page_require_level(9);
  $user       = current_user();
  $act_rev    = find_by_idact('p_usupport',$id_decry);
  $all_tact   = find_allactive('tip_act');
  $all_munact = find_allactive('municipality');
  $all_oact   = find_allactive('tip_enc');
  $all_eact   = find_allactive('status_sol');
  $all_pact   = find_allactive('priority');
  $all_user   = find_allactive('users');
  $usname     = remove_junk(ucfirst($act_rev['us_add']));
  $see_users  = find_nameuser($usname);
  $usname2    = remove_junk(ucfirst($act_rev['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3    = remove_junk(ucfirst($act_rev['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $useradd    = $_SESSION["user_id"];
  $urank      = remove_junk(ucfirst($user['user_level']));
  $area       = remove_junk(ucfirst($user['user_dept']));
  $id_sol     =  remove_junk(ucfirst($act_rev['id']));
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
$solu_rep  = remove_junk($db->escape($act_rev['solu_act']));
if($solu_rep === '2'){
  if(isset($_POST['Ψ-end_request_inf'])){
  $req_fields = array('act-sol');
  validate_fields($req_fields);

  if(empty($errors)){
    $act_revt     = encri_d_form('(Se finaliza el proceso): '.remove_junk($db->escape($_POST['act-sol'])));
    $act_cade     = '';
    $act_tip      = remove_junk($db->escape($act_rev['tip_act']));
    $a_nom        = remove_junk($db->escape($act_rev['nom_reg']));
    $a_appat      = remove_junk($db->escape($act_rev['apepat_reg']));
    $a_apmat      = remove_junk($db->escape($act_rev['apemat_reg']));
    $a_id         = remove_junk($db->escape($act_rev['id']));
    $date         = make_date();
    $act_est  = '4';
    $query   = "UPDATE p_usupport SET";
    $query  .=" solu_rep_dept_2 ='{$act_revt}',solu_dept='4',solu_act='4',solu_dept_2='4',solu_us ='{$useradd}',solu_fetch ='{$date}'";
    $query  .=" WHERE (id ='{$act_rev['id']}' and solu_dept IN (2) and active = '1');";
    $result = $db->query($query);
      $msgint = msg_int($id_decry,$act_revt,$useradd,$area,$date);
      if($result && $db->affected_rows() === 1){$session->msg('s',"La Solicitud ha sido Actualizado. "); redirect('Ψ-request_inf', false);} 
      else {$session->msg('d',' Lo siento, Actualización falló.'); redirect('Ψ-end_request_inf?data='.$data_id, false);}
    
    } else{
     $session->msg("d", $errors);
     redirect('Ψ-end_request_inf.php?data='.$act_rev['id'], false);
 }
  }
}

?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Respuestas:</span></strong>
    <div class="pull-right">
      <a class="btn btn-danger" href="Ψ-rev_request_inf?data=<?php echo $data_id;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div>
  <form method="post" action="Ψ-end_request_inf.php?data=<?php echo $data_id?>">

  <table class="table">
            <tr>
              <th class="text-center" style="width: 100%;">Información Interna:</th></tr>
            </tr>
          </table>


          <table class="table">
          <td>
          </td>
          </table>

          <table class="table">
            <?php foreach ($f_stat as $stat): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Estado:</label>
              <p class="form-view"><?php echo remove_junk($stat['name_tipo']);?></p>
            </td>
            <?php endforeach; ?>
            <td class="text-center" style="width: 10%;">
              <label class="control-label">Ingresado por:</label>
              <?php foreach ($see_users as $see_user): ?>
                <p class="form-view"><?php echo remove_junk($see_user['name']);?> <?php echo remove_junk($see_user['ap_pat']);?></p>
              <?php endforeach; ?>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Ingresado el Día:</label>
              <p class="form-view"><?php echo read_date($act_rev['first_mov']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label for="fech-sol" class="control-label">Atendio:</label>
              <?php foreach ($see_users2 as $see_user2): ?>
                <p class="form-view"><?php if (remove_junk(ucfirst($results['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($results['us_atend'])) <> '0') echo remove_junk($see_user2['name']);?></p>
              <?php endforeach; ?>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Atendido el Dia:</label>
              <p class="form-view"><?php if (empty(ucfirst($act_rev['us_atend']))) echo 'No Atendido'; elseif(remove_junk(ucfirst($act_rev['us_atend'])) <> '0') echo read_date($act_rev['fech_atend']);?></p>
            </td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 20%;">
              <label class="control-label">Nombre de persona que peticiona:</label>
              <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['nom_reg']));?> <?php echo decri_d_form(remove_junk($act_rev['apepat_reg']));?> <?php echo decri_d_form(remove_junk($act_rev['apemat_reg']));?></p>
            </td>
          </table>

          <table class="table">
            <tr>
              <th class="text-center" style="width: 100%;">Información del Actas:</th></tr>
            </tr>
          </table>

          <table class="table">
            <td>
              <table class="table">
                <tr>
                  <th class="text-center" style="width: 100%;">Acta 01: 
                  <?php 
                    if(decri_d_form(remove_junk($act_rev['cad_select'])) === '1')        echo '<span class="label label-success">Debe Prevalecer</span>';
                    else  echo '<span class="label label-danger">Remover</span>';
                  ?></th></tr>
                </tr>
              </table>
              <table class="table">
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Cadena 01:</label>
                  <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['cad_01']));?></p>
                </td>
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Nombre:</label>
                  <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_nom_1']));?> <?php echo decri_d_form(remove_junk($act_rev['i_appp_1']));?> <?php echo decri_d_form(remove_junk($act_rev['i_appm_1']));?></p>
                </td>
              </table>
              <table class="table">
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Acto Registral:</label>
                  <p class="form-view"> <?php $type_act = find_table_n_foreach('tip_act',decri_d_form($act_rev['i_acr_1'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></p>
                </td>
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Numero de Acta:</label>
                  <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_na_1']));?></p>
                </td>
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Numero de Libro:</label>
                  <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_boo_1']));?></p>
                </td>
              </table>
              <table class="table">
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Fecha de Registro:</label>
                  <p class="form-view"><?php echo read_dateofftime(decri_d_form(remove_junk($act_rev['i_fr_1'])));?></p>
                </td>
                <td class="text-center" style="width: 10%;">
                  <label class="control-label">Numero Oficialia:</label>
                  <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_ofi_1']));?></p>
                </td>
                <td class="text-center" style="width: 20%;">
                  <?php $d_munic = decri_d_form(remove_junk($act_rev['i_mun_1'])); $f_munic = find_tabla_id('municipality',$d_munic); foreach ($f_munic as $munic): ?>
                  <label class="control-label">Municipio de Registro:</label>
                  <p class="form-view"><?php echo remove_junk($munic['name']);?></p>
                  <?php endforeach; ?>
                </td>
              </table>
            </td>
            <td>
              <table class="table">
                <tr>
                  <th class="text-center" style="width: 100%;">Acta 02:
                  <?php 
                    if(decri_d_form(remove_junk($act_rev['cad_select'])) === '2') echo '<span class="label label-success">Debe Prevalecer</span>';
                    else  echo '<span class="label label-danger">Remover</span>';
                  ?>
                </th></tr>
                </tr>
              </table>
              <table class="table">
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Cadena 02:</label>
                  <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['cad_02']));?></p>
                </td>
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Nombre:</label>
                  <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_nom_2']));?> <?php echo decri_d_form(remove_junk($act_rev['i_appp_2']));?> <?php echo decri_d_form(remove_junk($act_rev['i_appm_2']));?></p>
                </td>
              </table>
              <table class="table">
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Acto Registral:</label>
                  <p class="form-view"> <?php $type_act = find_table_n_foreach('tip_act',decri_d_form($act_rev['i_acr_2'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></p>
                </td>
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Numero de Acta:</label>
                  <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_na_2']));?></p>
                </td>
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Numero de Libro:</label>
                  <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_boo_2']));?></p>
                </td>
              </table>
              <table class="table">
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Fecha de Registro:</label>
                  <p class="form-view"><?php echo read_dateofftime(decri_d_form(remove_junk($act_rev['i_fr_2'])));?></p>
                </td>
                <td class="text-center" style="width: 10%;">
                  <label class="control-label">Numero Oficialia:</label>
                  <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['i_ofi_2']));?></p>
                </td>
                <td class="text-center" style="width: 20%;">
                  <?php $d_munic = decri_d_form(remove_junk($act_rev['i_mun_2'])); $f_munic = find_tabla_id('municipality',$d_munic); foreach ($f_munic as $munic): ?>
                  <label class="control-label">Municipio de Registro:</label>
                  <p class="form-view"><?php echo remove_junk($munic['name']);?></p>
                  <?php endforeach; ?>
                </td>
              </table>
            </td>
          </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Detalle de Solicitud</th></tr>
      <tr>
      <td class="text-center">
      <p class="form-view"><?php echo decri_d_form(remove_junk($act_rev['rep_act']));?></p>
      </td>
      </tr>
    </table>


    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Archivo Escaneado</th></tr>
      <tr>


      <table class="table">
            <tr>
              <td class="text-center" style="width: 30%;"></td>
              <?php if(!$act_rev['file_name_i']): {?>
                <td class="text-center" style="width: 10%;"><p class="form-view">Sin Archivos</p></td>
              <?php } else: {?>
                <td class="text-center" style="width: 10%;"><a href="Ψ-view_attached_au?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver documento Atención</a></td>
              <?php } endif; ?>

              <?php if(!$act_rev['file_name_a']): {?>
                <td class="text-center" style="width: 10%;"><p class="form-view">Sin Archivos</p></td>
              <?php } else: {?>
                <td class="text-center" style="width: 10%;"><a href="Ψ-view_attached_arch?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver documento Archivo</a></td>
              <?php } endif; ?>

              <?php if(!$act_rev['file_name_b']): {?>
                <td class="text-center" style="width: 10%;"><p class="form-view">Sin Archivos</p></td>
              <?php } else: {?>
                <td class="text-center" style="width: 10%;"><a href="Ψ-view_attached_inf?data=<?php echo $data_id;?>" type="submit" name="submitsol" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver documento Informatica</a></td>
              <?php } endif; ?>
              <td class="text-center" style="width: 30%;"></td>
            </tr>
          </table>

    <?php if($act_rev['solu_dept_2'] === '1' || $act_rev['solu_dept_2'] === '6'): $msg_sub = Ψ_find_by_sub_id_2('p_usupport_rep',$act_rev['id']);?>
      <table class="table table-bordered table-striped" >
        <tr><th class="text-center" style="width: 30%;">Mensajes recibidos: (Vista ultimos 10 mensajes)</th></tr>
      </table>
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Mensaje:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Usuario:</th>
            <th class="text-center">Departamento:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($msg_sub as $msgs):?>
          <tr>
            <td class="text-center" style="width: 1%;"> <?php echo count_id();?></td>
            <td class="text-center" style="width: 40%;"> <?php echo decri_d_form(remove_junk($msgs['msg'])); ?></td>
            <td class="text-center" style="width: 15%;"> <?php echo read_date($msgs['first_mov']); ?></td>
            <td class="text-center" style="width: 15%;"><?php $user_act = find_table_n_foreach('users',$msgs['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
            <td class="text-center" style="width: 15%;"><?php $user_dept = find_table_n_foreach('user_area',$msgs['us_are']); ?><?php echo remove_junk($user_dept['area_name']); ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>


      <table class="table">
        <td class="text-center">
        <div class="pull-right">
          <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <a href=" Ψ-cancel_request_inf?data=<?php echo $data_id;?>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Cancelar Peticion</a>
          <button type="submit" name="Ψ-rev_request_inf" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Aceptar Solicitud</button>
        </div>
        </td>
      </table>
    <?php endif;?>

    <?php if($act_rev['solu_dept_2'] === '2'): $msg_sub = Ψ_find_by_sub_id_2('p_usupport_rep',$act_rev['id']);?>
      <table class="table table-bordered table-striped" >
        <tr><th class="text-center" style="width: 30%;">Mensajes recibidos: (Vista ultimos 10 mensajes)</th></tr>
      </table>
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Mensaje:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Usuario:</th>
            <th class="text-center">Departamento:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($msg_sub as $msgs):?>
          <tr>
            <td class="text-center" style="width: 1%;"> <?php echo count_id();?></td>
            <td class="text-center" style="width: 40%;"> <?php echo decri_d_form(remove_junk($msgs['msg'])); ?></td>
            <td class="text-center" style="width: 15%;"> <?php echo read_date($msgs['first_mov']); ?></td>
            <td class="text-center" style="width: 15%;"><?php $user_act = find_table_n_foreach('users',$msgs['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
            <td class="text-center" style="width: 15%;"><?php $user_dept = find_table_n_foreach('user_area',$msgs['us_are']); ?><?php echo remove_junk($user_dept['area_name']); ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      

    
    <?php endif;?>


    <?php if($solu_rep === '2'): {?>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Archivo Escaneado</th></tr>
      <tr>


    <?php if(!$act_rev['file_name_b']): {?>
      <td class="text-center">
        <a href="Ψ-doc_attached_inf?data=<?php echo $data_id;?>&page=<?php echo spec_cha_e('Ψ-end_request_inf');?>" type="submit" name="submitsol" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-open-file"></span>Agregar Archivo (Opcional)</a>
      </td>
      <?php } else: {?>
      <td class="text-center">
        <a href="Ψ-doc_attached_inf?data=<?php echo $data_id;?>&page=<?php echo spec_cha_e('Ψ-end_request_inf');?>" type="submit" name="submitsol" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-open-file"></span>Editar o ver Archivo</a>
      </td>
      <?php } endif; ?>

      </tr>
    </table>
    <?php } endif; ?>


    <?php if($act_rev['solu_act'] === '2'):?>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Respuesta: (Limite 300 Caracteres)</th></tr>
        <tr>
        <td align = "center">
        <p><span id="counted"></span></p>
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="act-sol" placeholder="Escriba la Solucion" rows="3" cols="120" maxlength="300" autocomplete="off" required><?php echo decri_d_form(remove_junk($act_rev['solu_rep_dept_2']));?></textarea>
        </td>
        </tr>
      </table>
      <table class="table">
        <td class="text-center">
        <div class="pull-right">
          <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <button type="submit" name="Ψ-end_request_inf" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Finalizar</button>
        </div>
        </td>
      </table>
    <?php endif;?>
  
  </form>
</div></div>



<?php include_once('layouts/footer.php'); ?>
