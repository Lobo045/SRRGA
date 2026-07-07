<?php
$page_title = 'Info del Código';
require_once('includes/load.php');
page_require_level(9);

$user       = current_user();
$useradd    = (int)$_SESSION['user_id'];
$us_place   = (int)$user['pla_us'];

if ($us_place === 0) {
  $session->msg('d', 'Tu usuario no tiene un lugar asignado. Contacta a tu administrador.');
  redirect('home.php');
}

// ── Configurar / reemplazar el código del lugar ─────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'set_codigo') {
  $codigo = trim($_POST['codigo'] ?? '');
  if (!preg_match('/^[A-Za-z0-9]{8}$/', $codigo)) {
    $session->msg('w', 'El código debe tener exactamente 8 caracteres (solo letras y números).');
  } else {
    sum_set_lugar_codigo($us_place, $codigo, $useradd);
    sum_log('rc_sum_lugar_codigo', $us_place, 'CONFIGURAR_CODIGO', "Lugar ID:{$us_place}", $useradd);
    $session->msg('s', 'Código guardado correctamente.');
  }
  redirect('12-mi_codigo_lugar');
}

$mi_codigo_row    = sum_get_lugar_codigo($us_place);
$mi_codigo_actual = $mi_codigo_row ? decri_d_block($mi_codigo_row['codigo']) : null;
?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-lock"></span> Info del Código de Lugar</strong>
  </div>
  <div class="panel-body">
    <a href="12-mis_requisiciones" class="btn btn-default">
      <span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar
    </a>
  </div>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-info-sign"></span> Código Actual</strong>
  </div>
  <div class="panel-body">
    <p>Este código se le pedirá a Almacén para confirmar cualquier entrega hacia tu lugar.</p>
    <div class="row">
      <div class="col-md-4">
        <p><strong>Código actual:</strong><br>
          <?php if ($mi_codigo_actual): ?>
            <span style="font-size:18px;"><?php echo htmlspecialchars($mi_codigo_actual, ENT_QUOTES); ?></span>
          <?php else: ?>
            <span class="text-danger">Aún no configurado — Almacén no podrá entregarte hasta que lo hagas.</span>
          <?php endif; ?>
        </p>
      </div>
      <div class="col-md-4">
        <p><strong>Última actualización:</strong><br>
          <?php echo $mi_codigo_row ? read_date($mi_codigo_row['last_mov']) : '<span class="text-muted">—</span>'; ?>
        </p>
      </div>
    </div>
  </div>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-pencil"></span> Editar Código</strong>
  </div>
  <form method="POST" action="12-mi_codigo_lugar">
    <input type="hidden" name="action" value="set_codigo">
    <div class="panel-body">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label>Código nuevo <small class="text-muted">(8 caracteres, letras y números)</small></label>
            <input type="text" name="codigo" class="form-control" maxlength="8" pattern="[A-Za-z0-9]{8}"
              placeholder="Ej: A1B2C3D4" required
              title="Debe tener exactamente 8 caracteres, solo letras y números">
          </div>
        </div>
      </div>
    </div>
    <div class="panel-footer text-right">
      <button type="submit" class="btn btn-primary">
        <span class="glyphicon-btn-s glyphicon-ok"></span>
        <?php echo $mi_codigo_actual ? 'Reemplazar Código' : 'Guardar Código'; ?>
      </button>
    </div>
  </form>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>