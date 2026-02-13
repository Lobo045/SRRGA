<?php
  $page_title = 'Filtro de Equipos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
  $search         = Ψ_find_filter_b($_REQUEST['F1'],$_REQUEST['F2'],$_REQUEST['F3']);
  $count_find       = Ψ_count_find_filter_b($_REQUEST['F1'],$_REQUEST['F2'],$_REQUEST['F3']);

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
<div class="panel panel-default">
<div class="panel-format-neutral clearfix">
<strong>
<span class="glyphicon-panel glyphicon-list-alt"></span>
<span>Busqueda</span>
</strong>
<div class="pull-right">
<a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
<a class="btn btn-accept" onclick="export_table_to_csv('Equipos.csv')"><img class="img-botton" src=".\libs\css\img\W\note.png">Generar CSV</a>
</div>
</div>
<div class="panel-body">
<table>
         </div>
        </div>
        <div class="panel-body">
        <table class="table table-bordered table-striped">
        <?php foreach ($count_find as $count):?>
          <td class="text-center"><p class="form-view">Equipos encontrados: <?php echo remove_junk($count['COUNT(*)']);?></p></td>
        <?php endforeach; ?>
        </table>
          <table class="table table-bordered table-striped">
   
              <tr>
              <th class="text-center">#</th>
              <th class="text-center">Tipo de Acta:</th>
              <th class="text-center">No. Int:</th>
              <th class="text-center">Nombre:</th>
              <th class="text-center">Ingreso:</th>
              <th class="text-center">Solicitante:</th>
              <th class="text-center">Asignado:</th>
              <th class="text-center">Asignado:</th>
              <th class="text-center" style="width: 15%;">Acciones:</th>
              </tr>

                  <?php foreach ($search as $sea):?>
                <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"> <?php $type_act = find_table_n_foreach('tip_act',decri_d_form($sea['tip_act'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo decri_d_form(remove_junk($sea['data_id_int'])); ?></td>
            <td class="text-center"> <?php echo decri_d_form(remove_junk($sea['nom_reg'])); ?> <?php echo decri_d_form(remove_junk($sea['apepat_reg'])); ?> <?php echo decri_d_form(remove_junk($sea['apemat_reg'])); ?></td>
            <td class="text-center"> <?php echo read_date($sea['first_mov']); ?></td>

            <td class="text-center"><?php $user_act = find_table_n_foreach('users',$sea['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
            

            <td class="text-center">
              <?php $us_assign = find_table_n_foreach('users',$sea['us_assign']); ?><?php
                if (remove_junk($sea['us_assign']) === '0' || IS_NULL($sea['us_assign'])) echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($sea['us_assign']) <> '0') echo remove_junk($us_assign['name'].' '.$us_assign['ap_pat'].' '.$us_assign['ap_mat']);
              ?>
            </td>
            <td class="text-center">
              <?php
                if (remove_junk($sea['us_assign']) === '0' || IS_NULL($sea['us_assign'])) echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($sea['us_assign']) <> '0') echo read_date($sea['assign_mov']);
              ?>
            </td>
            <td class="text-center">
              <a href="Ψ-view_request_au?data=<?php echo spec_cha_e($sea['id']);?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            </td>
          </tr>
              <?php endforeach; ?>
          </table>

        </div>
      </div>
    </div>
  </div>

<?php include_once('layouts/footer.php'); ?>
