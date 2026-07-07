<?php
$page_title = 'Códigos de Lugares';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$secure_dep = remove_junk(ucfirst($user['user_dept']));

if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}

// ── Asignar / reemplazar el código de un lugar ───────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'set_codigo') {
  $lugar_id = (int)$_POST['lugar_id'];
  $codigo   = trim($_POST['codigo'] ?? '');

  if (!$lugar_id || !preg_match('/^[A-Za-z0-9]{8}$/', $codigo)) {
    $session->msg('w', 'El código debe tener exactamente 8 caracteres (solo letras y números).');
  } else {
    sum_set_lugar_codigo($lugar_id, $codigo, $useradd);
    sum_log('rc_sum_lugar_codigo', $lugar_id, 'RESET_CODIGO_ADMIN', "Lugar ID:{$lugar_id}", $useradd);
    $session->msg('s', 'Código actualizado correctamente.');
  }
  redirect('12-control_codigos_lugares_a');
}

// ── Generar y guardar un código aleatorio ────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'generate_codigo') {
  $lugar_id = (int)$_POST['lugar_id'];

  if (!$lugar_id) {
    $session->msg('w', 'Lugar inválido.');
  } else {
    $codigo_generado = sum_generar_codigo_lugar();
    sum_set_lugar_codigo($lugar_id, $codigo_generado, $useradd);
    sum_log('rc_sum_lugar_codigo', $lugar_id, 'RESET_CODIGO_ADMIN', "Lugar ID:{$lugar_id} (generado aleatoriamente)", $useradd);
    $session->msg('s', "Código generado y guardado correctamente: {$codigo_generado}");
  }
  redirect('12-control_codigos_lugares_a');
}

$lugares = sum_all_lugares_con_codigo();
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-lock"></span> Códigos de Lugares</strong>
    <div class="pull-right" > 
    <a href="12-control_pedidos_a" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar
    </a>
    </div>
  </div>
  <div class="panel-body">
  </div>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Lugares</strong>
    <div class="pull-right" style="width:35%;">
      <input type="text" id="filtroLugar" class="form-control input-sm" placeholder="Buscar lugar...">
    </div>
  </div>
  <div class="panel-body">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th class="text-center" style="width:4%;">#</th>
          <th>Lugar</th>
          <th class="text-center" style="width:15%;">Código actual</th>
          <th class="text-center" style="width:15%;">Última modificación</th>
          <th class="text-center" style="width:25%;">Reemplazar código</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($lugares): $n = 1; foreach ($lugares as $l): ?>
        <tr data-lugar="<?php echo strtolower(htmlspecialchars($l['lugar_nombre'], ENT_QUOTES)); ?>">
          <td class="text-center"><?php echo $n++; ?></td>
          <td><?php echo remove_junk($l['lugar_nombre']); ?></td>
          <td class="text-center">
            <?php if ($l['codigo']): ?>
              <strong><?php echo htmlspecialchars(decri_d_block($l['codigo']), ENT_QUOTES); ?></strong>
            <?php else: ?>
              <span class="label label-default">No configurado</span>
            <?php endif; ?>
          </td>
          <td class="text-center">
            <?php echo $l['last_mov'] ? read_date($l['last_mov']) : '<span class="text-muted">—</span>'; ?>
          </td>
          <td class="text-center">
            <form method="POST" action="12-control_codigos_lugares_a" class="form-inline">
              <input type="hidden" name="action" value="set_codigo">
              <input type="hidden" name="lugar_id" value="<?php echo (int)$l['lugar_id']; ?>">
              <!-- <input type="text" name="codigo" class="form-control input-sm" maxlength="8"
                pattern="[A-Za-z0-9]{8}" placeholder="8 caracteres" required
                title="Debe tener exactamente 8 caracteres, solo letras y números"
                style="width:120px;display:inline-block;">
              <button type="submit" class="btn btn-primary btn-sm">
                <span class="glyphicon-btn-s glyphicon-ok"></span> Guardar
              </button> -->
            </form>
            <form method="POST" action="12-control_codigos_lugares_a" class="form-inline" style="margin-top:4px;"
              onsubmit="return confirm('¿Generar un código aleatorio nuevo para <?php echo htmlspecialchars(addslashes($l['lugar_nombre']), ENT_QUOTES); ?>? Esto reemplaza el código actual de inmediato.');">
              <input type="hidden" name="action" value="generate_codigo">
              <input type="hidden" name="lugar_id" value="<?php echo (int)$l['lugar_id']; ?>">
              <button type="submit" class="btn btn-default btn-sm">
                <span class="glyphicon-btn-s glyphicon-random"></span> Generar y Guardar
              </button>
            </form>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="5" class="text-center text-muted">No hay lugares registrados.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>

<script>
$('#filtroLugar').on('input', function() {
  var val = $(this).val().toLowerCase();
  $('tbody tr[data-lugar]').each(function() {
    $(this).toggle($(this).data('lugar').toString().indexOf(val) >= 0);
  });
});
</script>

<?php include_once('layouts/footer.php'); ?>
