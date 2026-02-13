<?php
  $page_title = 'Atender Solicitud';
  require_once('includes/load.php');
  page_require_level(9);
  $user     = current_user();
  $us_03 = remove_junk(ucfirst($user['id']));

  $all_uscap = find_us_oper('users');
  $all_eact = find_allactive('status_sol');

    // Get a single random key
  $random_key = array_rand($all_uscap);

  // Use the key to get the value
  $random_value = $all_uscap[$random_key];


  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);
  $user       = current_user();
  $act_rev    = find_by_idact('p_usupport',$id_decry);
  $usname     = remove_junk(ucfirst($act_rev['us_add']));
  $see_users  = find_nameuser($usname);
  $usname2    = remove_junk(ucfirst($act_rev['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3    = remove_junk(ucfirst($act_rev['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $useradd    = $_SESSION["user_id"];
?>

<?php
  if(isset($_POST['Ψ-assign_inf'])){
    $req_fields = array('us-assign');
    validate_fields($req_fields);

  if(empty($errors)){
    $us_01   = remove_junk($db->escape($_POST['us-assign']));
    $date    = make_date();
    $query   = "UPDATE p_usupport SET";
    $query  .=" us_assign ='{$us_01}',assign_mov='{$date}',us_assign_mov='{$us_03}'";
    $query  .=" WHERE (id ='{$id_decry}' and active = '1');";
    $result  = $db->query($query);
      if($result && $db->affected_rows() === 1){
        $session->msg('s',"Asignado. ");
        redirect('Ψ-request_inf', false);
      } else {
        $session->msg('d',' Lo siento, Actualización falló.');
        redirect('Ψ-assign_inf?data='.$data_id, false);
      }
  } else{
    $session->msg("d", $errors);
    redirect('Ψ-assign_inf?data='.$data_id, false);
  }
  }
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg);?>
  </div>
</div>

<div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral">
    <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Asignar</span> </strong>
    <div class="pull-right"></div>
  </div>

<form method="post" action="Ψ-assign_inf?data=<?php echo $data_id;?>">
<table class="table">
            <tr>
              <th class="text-center" style="width: 100%;">Información Interna:<?php echo $random_value[0] ?></th></tr>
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
                  ?>
                  </th></tr>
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
    </table>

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
  </table>
  <?php endif;?>

  <table align = "center">
    <td class="text-center" style="width: 60%;">
    </td>

    <td style="width: 5%;">
      <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </td>

    <td style="width: 5%;">
      <button type="submit" name="Ψ-assign_inf" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-random"></span>Asignar Solicitud</button>
    </td>
  </Table>
</form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
