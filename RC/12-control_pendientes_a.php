<?php
$page_title = 'Pedidos Pendientes';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

$pedidos = sum_pedidos_pendientes();
$estados = ['', 'Pendiente', 'Parcial', 'Completo', 'Cancelado'];
$badges  = ['', 'warning',  'info',    'success',  'danger'];
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-inbox"></span> Pedidos Pendientes de Recibir</strong>
          <div class="pull-right">
          <a class="btn btn-danger" onclick="history.go(-1);">
            <span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar
          </a>
      </div>

  </div>

  <div class="panel-body">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th class="text-center" style="width:4%;">#</th>
          <th style="width:14%;">Folio</th>
          <th>Descripción</th>
          <th class="text-center" style="width:11%;">Estado</th>
          <th class="text-center" style="width:14%;">Fecha</th>
          <th class="text-center" style="width:13%;">Solicitado por</th>
          <th class="text-center" style="width:10%;">Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($pedidos): $n = 1; foreach ($pedidos as $p): ?>
        <tr>
          <td class="text-center"><?php echo $n++; ?></td>
          <td><strong><?php echo remove_junk($p['ped_folio']); ?></strong></td>
          <td><?php echo $p['ped_desc'] ? remove_junk($p['ped_desc']) : '<span class="text-muted">—</span>'; ?></td>
          <td class="text-center">
            <span class="label label-<?php echo $badges[$p['ped_estado']]; ?>">
              <?php echo $estados[$p['ped_estado']]; ?>
            </span>
          </td>
          <td class="text-center"><?php echo read_date($p['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($p['user_name']); ?></td>
          <td class="text-center">
            <a href="12-recibir_pedido_a?id=<?php echo (int)$p['id']; ?>"
               class="btn btn-success btn-sm" title="Recibir pedido">
              <span class="glyphicon glyphicon-ok"></span> Recibir
            </a>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr>
          <td colspan="7" class="text-center">
            <span class="text-muted">No hay pedidos pendientes de recibir.</span>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
