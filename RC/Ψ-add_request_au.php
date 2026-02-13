<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $areas  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $per_gene = remove_junk(ucfirst($user['us_per_gene']));
  $per_cap = remove_junk(ucfirst($user['us_per_cap']));
  $per_brig = remove_junk(ucfirst($user['us_per_brig']));
  $per_corr = remove_junk(ucfirst($user['us_per_corr']));
  $select = $_GET['select'];
?>


<script>
  sessionStorage.clear(remainingTimer);
  console.clear(remainingTimer)
</script>


<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
<div class="row">
<div class="col-md-12">
    <?php echo display_msg($msg); ?>
</div>
</div>
</div>


<?php // Botones ?>
<div class="row">
<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Menu</span></strong>
      <div class="pull-right">
        <a onclick="window.location.href='./Ψ-request_au'" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Solicitudes</a>
      </div>
    </div>
    <div class="panel-body">
    <?php if($area === '1'){?>
      <table class="table">
        <tr>
          <td class="text-center">
            <a onclick="window.location.href='./Ψ-add_request(N)'" type="submit" name="Nacimiento" class="btn btn-naci"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Solicitud de Nacimiento</a>
          </td>
          <td class="text-center" >
            <a onclick="window.location.href='./Ψ-add_request(D)'" type="submit" name="Defuncion" class="btn btn-defu"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Solicitud de Defuncion</a>
          </td>
          <td class="text-center">
            <a onclick="window.location.href='./Ψ-add_request(M)'" type="submit" name="Matrimonio" class="btn btn-matri"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Solicitud de Matrimonio</a>
          </td>
          <td class="text-center">
            <a onclick="window.location.href='./Ψ-add_request(DIV)'" type="submit" name="Divorcio" class="btn btn-naci"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Solicitud de Divorcio</a>
          </td>
        </tr>
      </table>
      <?php }?>

      <table class="table">
        <tr>
          <?php if($area === '1'){?>
          <td class="text-center">
            <a onclick="window.location.href='./Ψ-add_request(R)'" type="submit" name="Reconocimiento" class="btn btn-naci"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Solicitud de Reconocimiento</a>
          </td>
          <td class="text-center">
            <a onclick="window.location.href='./Ψ-add_request(ADO)'" type="submit" name="Adopción" class="btn btn-naci"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Solicitud de Adopción</a>
          </td>
          <?php }?>
          <td class="text-center">
            <a onclick="window.location.href='./Ψ-add_request_gen'" type="submit" name="Divorcio" class="btn btn-naci"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Solicitud</a>
          </td>
        </tr>
      </table>
    </div>
  </div>
</div>
</div>

<div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-list-alt"></span>
  <span>15 Solicitudes Ingresados</span>
  </strong>
  </div>

  <div class="panel-body">
  <table class="table table-bordered table-striped">
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">No:</th>
  <th class="text-center" style="width: 5%;">Tipo de Acta:</th>
  <th class="text-center" style="width: 5%;">Nombre:</th>
  <th class="text-center" style="width: 5%;">Estado:</th>
  <th class="text-center" style="width: 5%;">Respuesta:</th>
  <th class="text-center" style="width: 5%;">Ingresado:</th>
  <th class="text-center" style="width: 5%;">Ingreso:</th>
  <th class="text-center" style="width: 1%;">Accion:</th>
  </tr>
  </thead>
  <tbody>
  <?php $solact = Ψ_p_table_all(); foreach ($solact as $solacts):?>
  <tr>
  <td class="text-center"><?php echo remove_junk($solacts['id']); ?></td>
  <td class="text-center-ar"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
  <td class="text-center"><?php echo decri_d_form(remove_junk($solacts['nom_reg'])); ?> <?php echo decri_d_form(remove_junk($solacts['apepat_reg'])); ?> <?php echo decri_d_form(remove_junk($solacts['apemat_reg'])); ?></td>    
  <td class="text-center"><?php $type_act = find_table_n_foreach('status_sol',$solacts['solu_act']); ?><span class="label <?php echo remove_junk($type_act['label_type']); ?>"><?php echo remove_junk($type_act['name_tipo']); ?></span></td>
  <td class="text-center"> 
    <?php 
      if (remove_junk($solacts['fech_atend']) === '')
      echo'<span class="label label-info">Abierto</span>';
      elseif (remove_junk($solacts['fech_atend']) <> '')
      echo read_date($solacts['fech_atend']);
    ?>
  </td>
  <td class="text-center"><?php $user_act = find_table_n_foreach('users',$solacts['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
  <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>

            <td class="text-center"> 
              <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($solacts['id']);?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-search"></span>
              </a>
            </td> 
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
