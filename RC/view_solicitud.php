<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Visualizar Solicitud';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $act_view = find_by_idact('act_process',(int)$_GET['id']);
  $usermod = $_SESSION["user_id"];
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $usname = remove_junk(ucfirst($act_view['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($act_view['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname4 = remove_junk(ucfirst($act_view['us_mod']));
  $see_users4 = find_nameuser($usname3);
  $all_eact = find_allactive('status_sol');

  $act_revs = find_by_id_sub_no_Limit('p_archive', (int)$_GET['id']);





  if(!$act_view){
    $session->msg("d","No Se Encuentra la Solicitud.");
    redirect('solicitud.php');
  }
?>

<?php
  $d_tenc = $act_view['tip_enc'];
  $f_tenc = find_tabla_id('tip_enc',$d_tenc); 

  $d_tact = $act_view['tip_act'];
  $f_tact = find_tabla_id('tip_act',$d_tact); 

  $d_acto = $act_view['tip_acto'];
  $f_acto = find_tabla_id('tip_acto',$d_acto); 

  $d_prio = $act_view['prio_act'];
  $f_prio = find_tabla_id('priority',$d_prio); 

  $d_munic = $act_view['mun_act'];
  $f_munic = find_tabla_id('municipality',$d_munic); 

  $d_stat = $act_view['solu_act'];
  $f_stat = find_tabla_id('status_sol',$d_stat); 
?>

<?php
  if($area === '4' || $area === '24' || $area === '25'){
    if($act_view['us_are'] === $area){ 
      //OK
    }
    else{
      $session->msg('d','No es el Área que solicita la petición.');
      redirect('solicitud', false);}
  }
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row"><div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Vista de Solicitud <?php print_r($act_rev[1]) ?></span></strong>
          <div class="pull-right"><?PHP//class="pull-right"?>
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <a href="report_solENVIMP.php?id=<?php echo (int)$act_view['id'];?>" type="submit" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Imprimir</a>
          </div>                  <?PHP//class="pull-right"?>
      </div>

      <div class="panel-body">
        <form class="clearfix">
          <!-- Nombre Completo de la Persona Inicio-->
          <table class="table">
            <tr>
              <th class="text-center" style="width: 100%;">Información Interna:</th></tr>
            </tr>
          </table>

          <table class="table">
            <?php foreach ($f_stat as $stat): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Estado:</label>
              <p class="form-view"><?php echo remove_junk($stat['name_tipo']);?></p>
            </td>
            <?php endforeach; ?>

            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Cadena:</label>
              <p class="form-view" style="color: 	#B22222"><?php if (empty(ucfirst($act_view['cad_act']))) echo 'Sin Cadena'; elseif(remove_junk(ucfirst($act_view['us_atend'])) <> '0') echo remove_junk($act_view['cad_act']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label">Ingresado por:</label>
              <?php foreach ($see_users as $see_user): ?>
                <p class="form-view"><?php echo remove_junk($see_user['name']);?> <?php echo remove_junk($see_user['ap_pat']);?></p>
              <?php endforeach; ?>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Ingresado el Día:</label>
              <p class="form-view"><?php echo read_date($act_view['first_mov']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label for="fech-sol" class="control-label">Atendio:</label>
              <?php foreach ($see_users2 as $see_user2): ?>
                <p class="form-view"><?php if (remove_junk(ucfirst($results['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($results['us_atend'])) <> '0') echo remove_junk($see_user2['name']);?></p>
              <?php endforeach; ?>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Atendido el Dia:</label>
              <p class="form-view"><?php if (empty(ucfirst($act_view['us_atend']))) echo 'No Atendido'; elseif(remove_junk(ucfirst($act_view['us_atend'])) <> '0') echo read_date($act_view['fech_atend']);?></p>
            </td>
          </table>

          <table class="table">
            <tr>
              <th class="text-center" style="width: 100%;">Información del Acta:</th></tr>
            </tr>
          </table>

          <!-- Tipo Acta, Nombre, Apellido Paterno, Apellido Materno,Acta,Fecha de Registro,Año de Registro,Oficialia,Municipio,Detalles, EXTRAS: USUARIO, Relacion, Folio-->
          <table class="table">
            <?php foreach ($f_tenc as $tenc): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Origen:</label>
              <p class="form-view"><?php echo remove_junk($tenc['name_tip']);?></p>
            </td>
            <?php endforeach; ?>

            <?php foreach ($f_tact as $tact): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Tipo de Acta:</label>
              <p class="form-view"><?php echo remove_junk($tact['act_name']);?></p>
            </td>
            <?php endforeach; ?>

            <?php foreach ($f_acto as $acto): ?>
            <td class="text-center" style="width: 25%;">
              <label class="control-label text-center">Tipo de Acto:</label>
              <p class="form-view"><?php echo remove_junk($acto['tip_toname']);?></p>
            </td>
            <?php endforeach; ?>

            <?php foreach ($f_prio as $prio): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Prioridad:</label>
              <p class="form-view"><?php echo remove_junk($prio['prio_name']);?></p>
            </td>
            <?php endforeach; ?>
          </table>

          <?php if($act_view['tip_act'] === '1'): //Mostrar Nombres si es de Nacimiento?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Nombre de registrado</label>
            <p class="form-view"><?php echo remove_junk($act_view['nom_reg']);?> <?php echo remove_junk($act_view['apepat_reg']);?> <?php echo remove_junk($act_view['apemat_reg']);?></p>
            </td>

            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Fecha de Nacimiento</label>
              <p class="form-view"><?php echo read_dateofftime($act_view['fechnac_reg']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($act_view['tip_act'] === '2'): //Mostrar Nombres si es de Defuncion?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Nombre del Fallecido/a</label>
            <p class="form-view"><?php echo remove_junk($act_view['nom_reg']);?> <?php echo remove_junk($act_view['apepat_reg']);?> <?php echo remove_junk($act_view['apemat_reg']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($act_view['tip_act'] === '3'): //Mostrar Nombres si es de Matrimonio?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Cónyuge 1:</label>
            <p class="form-view"><?php echo remove_junk($act_view['nom_reg']);?> <?php echo remove_junk($act_view['apepat_reg']);?> <?php echo remove_junk($act_view['apemat_reg']);?></p>
            </td>

            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Cónyuge 2:</label>
            <p class="form-view"><?php echo remove_junk($act_view['nom_reg2']);?> <?php echo remove_junk($act_view['apepat_reg2']);?> <?php echo remove_junk($act_view['apemat_reg2']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($act_view['tip_act'] === '4'): //Mostrar Nombres si es de Divorcio?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Divorciante 1:</label>
            <p class="form-view"><?php echo remove_junk($act_view['nom_reg']);?> <?php echo remove_junk($act_view['apepat_reg']);?> <?php echo remove_junk($act_view['apemat_reg']);?></p>
            </td>

            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Divorciante 2:</label>
            <p class="form-view"><?php echo remove_junk($act_view['nom_reg2']);?> <?php echo remove_junk($act_view['apepat_reg2']);?> <?php echo remove_junk($act_view['apemat_reg2']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($act_view['tip_act'] === '5'): ?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Nombre de registrado</label>
            <p class="form-view"><?php echo remove_junk($act_view['nom_reg']);?> <?php echo remove_junk($act_view['apepat_reg']);?> <?php echo remove_junk($act_view['apemat_reg']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Fecha de Nacimiento</label>
            <p class="form-view"><?php echo read_dateofftime($act_view['fechnac_reg']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($act_view['tip_act'] === '6'): ?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Nombre de registrado</label>
            <p class="form-view"><?php echo remove_junk($act_view['nom_reg']);?> <?php echo remove_junk($act_view['apepat_reg']);?> <?php echo remove_junk($act_view['apemat_reg']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Fecha de Nacimiento</label>
            <p class="form-view"><?php echo read_dateofftime($act_view['fechnac_reg']);?></p>
            </td>
            </tr>
          </table>
          <?php endif;?>

          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">No Acta</label>
              <p class="form-view"><?php echo remove_junk($act_view['no_act']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Libro de Acta</label>
              <p class="form-view"><?php echo remove_junk($act_view['lib_act']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Fecha de Registro</label>
              <p class="form-view"><?php echo read_dateofftime($act_view['fechreg_act']);?></p>
            </td>
            </tr>
          </table>

          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Año:</label>
              <p class="form-view"><?php echo remove_junk($act_view['anreg_act']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Oficialía:</label>
              <p class="form-view"><?php echo remove_junk($act_view['ofi_act']);?></p>
            </td>

            <?php foreach ($f_munic as $munic): ?>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Municipio:</label>
              <p class="form-view"><?php echo remove_junk($munic['name']);?></p>
            </td>
            <?php endforeach; ?>

            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">CURP:</label>
            <p class="form-view"><?php echo remove_junk($act_view['curp_act']);?></p>
            </td>
            </tr>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;">Detalle de Solicitud</th></tr>
            <tr>
            <td class="text-center">
            <p class="form-view"><?php echo remove_junk($act_view['rep_act']);?></p>
            </td>
            </tr>
          </table>

          <table class="table">
            <th class="text-center" style="width: 30%;">Cadena Generada con Datos de Esta Solicitud: 
            <u style="color: 	#B22222">
            <?php
            $n = 5;
            printf('%01d', $act_view['tip_act']);
            printf('%02d', '19');
            printf('%03d', $act_view['mun_act']);
            printf('%04d', $act_view['ofi_act']);
            printf('%04d', $act_view['anreg_act']);
            printf('%05d', $act_view['no_act']);
            printf('%01d', '0');
            ?></u></th>

            <th class="text-center" style="width: 30%;">Con BIS "1" de esta Solicitud: 
            <u style="color: 	#B22222"><?php
            $n = 5;
            printf('%01d', $act_view['tip_act']);
            printf('%02d', '19');
            printf('%03d', $act_view['mun_act']);
            printf('%04d', $act_view['ofi_act']);
            printf('%04d', $act_view['anreg_act']);
            printf('%05d', $act_view['no_act']);
            printf('%01d', '1');
            ?></u></th>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;">Respuesta:</th></tr>
            <tr>
            <td class="text-center">
            <p class="form-view"><?php echo remove_junk($act_view['det_sol_act']);?></p>
            </td>
            </tr>
          </table>
    
    <?php foreach ($act_revs as $act_rev): 
      $data_id = $act_rev['id']?>
    <?php if($act_rev['a_solu_req'] === '4'): {?>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Archivo Escaneado</th></tr>
      <tr>

      <?php if(!$act_rev['file_name_i']): {?>
        <table class="table">
          <td class="text-center" style="width: 30%;">
            <p class="form-view">Sin archivo Anexo</p>
          </td>
        </table>
      <?php } else: {?>
      <td class="text-center">
        <a href="Ψ-view_attached_act?data=<?php echo spec_cha_e($data_id);?>" type="submit" name="submitsol" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Ver documento de Archivo</a>
      </td>
      <?php } endif; ?>
      </tr>
    </table>
  <?php } endif; ?>
  <?php endforeach; ?>


          <Table class="table">
            <tr>
            <td class="text-center" style="width: 40%;">
            </td>
            <td class="text-center" style="width: 5%;">
              <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            </td>

            <td class="text-center" style="width: 5%;">
              <a href="report_solENVIMP.php?id=<?php echo (int)$act_view['id'];?>" type="submit" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Imprimir</a>
            </td>
            </tr>
          </Table>

        </form>
      </div>

    </div>
</div></div>

<?php include_once('layouts/footer.php'); ?>
