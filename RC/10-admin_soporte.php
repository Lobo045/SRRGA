<?php defined('SITE_ROOT'); ?>
<?php
  $page_title = 'Soporte Admin';
  require_once('includes/load.php');
  page_require_level(9);
  $user  = current_user();
  $usfix = remove_junk(ucfirst($user['id']));

  $suppop  = sup_join_table_1();
  $supppen = sup_join_table_4();

  $fecha        = date('Y-m-d');
  $fecha_1      = date('Y-m-d', strtotime($fecha.'-1 day -0 month -0 Year'));
  $fecha_2      = date('Y-m-d', strtotime($fecha.'-2 day -0 month -0 Year'));
  $masdosdias   = date('Y-m-d', strtotime($fecha.'-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha.'-7 day -0 month -0 Year'));
?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingsolu clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-level-up"></span>
          <span>Soporte Rápido (Admin)</span>
        </strong>
        <div class="pull-right">
          <a href="10-admin_menu" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
          <a href="add_support" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Soporte</a>
          <a href="support" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-list-alt"></span>Panel Completo</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-list-alt"></span>
          <span>Soportes Abiertas</span>
        </strong>
      </div>
      <div class="panel-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center" style="width: 1%;">#</th>
              <th class="text-center" style="width: 5%;">Lugar:</th>
              <th class="text-center" style="width: 5%;">Tipo:</th>
              <th class="text-center" style="width: 5%;">Ingreso:</th>
              <th class="text-center" style="width: 5%;">Solicitante:</th>
              <th class="text-center" style="width: 5%;">Prioridad:</th>
              <th class="text-center" style="width: 5%;">Advertencia:</th>
              <th class="text-center" style="width: 5%;">Estado:</th>
              <th class="text-center" style="width: 10%;">Asignado:</th>
              <th class="text-center" style="width: 10%;">Acciones:</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($suppop as $supps): ?>
            <tr>
              <td class="text-center"> <?php echo count_id(); ?></td>
              <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
              <td class="text-center"> <?php echo remove_junk($supps['name_tip']); ?></td>
              <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
              <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
              <td class="text-center"><span class="label <?php echo remove_junk($supps['label_priority']); ?>"><?php echo remove_junk($supps['prio_name']); ?></span></td>
              <td class="text-center">
                <?php
                  if (dateofftime($supps['first_mov']) === $fecha)
                  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($supps['first_mov']) === $fecha_1)
                  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($supps['first_mov']) === $fecha_2)
                  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($supps['first_mov']) === '')
                  echo '<span class="label label-danger">*ERROR*</span>';
                  elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                  echo '<span class="label label-danger">+7D</span>';
                  elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                  echo '<span class="label label-warning">+3D</span>';
                  elseif (dateofftime($supps['first_mov']) <> 'Otro')
                  echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>
              <td class="text-center"><span class="label <?php echo remove_junk($supps['label_status']); ?>"><?php echo remove_junk($supps['name_tipo']); ?></span></td>
              <td class="text-center"> <?php echo remove_junk($supps['usassign']); ?></td>
              <td class="text-center">
                <div class="btn-group">
                  <a href="view_support?id=<?php echo (int)$supps['id']; ?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                  <a href="edit_support?id=<?php echo (int)$supps['id']; ?>" class="btn btn-warning btn-xs" title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                  <a href="rev_support?id=<?php echo (int)$supps['id']; ?>" class="btn btn-accept btn-xs" title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-comment"></span></a>
                  <?php if (remove_junk($supps['us_assign']) === '0'): ?>
                  <a href="edit_support_assign?id=<?php echo (int)$supps['id']; ?>" class="btn btn-danger btn-xs" title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                  <?php endif ?>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingwarn clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-list-alt"></span>
          <span>Soportes Pendientes</span>
        </strong>
      </div>
      <div class="panel-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center" style="width: 1%;">#</th>
              <th class="text-center" style="width: 5%;">Lugar:</th>
              <th class="text-center" style="width: 5%;">Tipo:</th>
              <th class="text-center" style="width: 5%;">Ingreso:</th>
              <th class="text-center" style="width: 5%;">Solicitante:</th>
              <th class="text-center" style="width: 5%;">Prioridad:</th>
              <th class="text-center" style="width: 5%;">Advertencia:</th>
              <th class="text-center" style="width: 5%;">Estado:</th>
              <th class="text-center" style="width: 5%;">Asignado:</th>
              <th class="text-center" style="width: 10%;">Acciones:</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($supppen as $supps): ?>
            <tr>
              <td class="text-center"> <?php echo count_id(); ?></td>
              <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
              <td class="text-center"> <?php echo remove_junk($supps['name_tip']); ?></td>
              <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
              <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
              <td class="text-center"><span class="label <?php echo remove_junk($supps['label_priority']); ?>"><?php echo remove_junk($supps['prio_name']); ?></span></td>
              <td class="text-center">
                <?php
                  if (dateofftime($supps['first_mov']) === $fecha)
                  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($supps['first_mov']) === $fecha_1)
                  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($supps['first_mov']) === $fecha_2)
                  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($supps['first_mov']) === '')
                  echo '<span class="label label-danger">*ERROR*</span>';
                  elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                  echo '<span class="label label-danger">+7D</span>';
                  elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                  echo '<span class="label label-warning">+3D</span>';
                  elseif (dateofftime($supps['first_mov']) <> 'Otro')
                  echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>
              <td class="text-center"><span class="label <?php echo remove_junk($supps['label_status']); ?>"><?php echo remove_junk($supps['name_tipo']); ?></span></td>
              <td class="text-center"> <?php echo remove_junk($supps['usassign']); ?></td>
              <td class="text-center">
                <div class="btn-group">
                  <a href="view_support?id=<?php echo (int)$supps['id']; ?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                  <a href="edit_support?id=<?php echo (int)$supps['id']; ?>" class="btn btn-warning btn-xs" title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                  <a href="rev_support?id=<?php echo (int)$supps['id']; ?>" class="btn btn-accept btn-xs" title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-comment"></span></a>
                </div>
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
