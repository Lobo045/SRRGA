<?php
  $page_title = 'Publicar Anuncio';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false); }

  $user  = current_user();
  $uid   = intval($user['id']);
  $udept = intval($user['user_dept']);

  $max_exp = date('Y-m-d', strtotime('+7 days'));
  $min_exp = date('Y-m-d', strtotime('+1 day'));

// ── CANCELAR / BORRAR anuncio propio ─────────────────────────────────────────
if (isset($_GET['cancelar'])) {
    $cid = intval($_GET['cancelar']);
    $check = find_by_sql("SELECT id FROM anuncios WHERE id={$cid} AND user_id={$uid} AND aprobado IN ('pendiente','aprobado') LIMIT 1");
    if (!empty($check)) {
        $db->query("DELETE FROM anuncios WHERE id={$cid}");
        $session->msg('s', "Anuncio eliminado.");
    }
    redirect('home-anuncios_user', false);
}

// ── GUARDAR ───────────────────────────────────────────────────────────────────
if (isset($_POST['anuncio_user_save'])) {
    $titulo    = remove_junk($db->escape($_POST['titulo']));
    $contenido = remove_junk($db->escape($_POST['contenido']));

    // Validar fecha: obligatoria, máximo 7 días
    $fecha_raw = $_POST['fecha_exp'] ?? '';
    if (empty($fecha_raw) || $fecha_raw > $max_exp || $fecha_raw < $min_exp) {
        $session->msg('d', "La fecha de expiración debe estar entre mañana y los próximos 7 días.");
        redirect('home-anuncios_user', false);
    }
    $fecha_exp = "'" . $db->escape($fecha_raw) . "'";

    // Verificar que no tenga ya un anuncio activo/pendiente
    $existente = find_by_sql("SELECT id FROM anuncios
                               WHERE user_id={$uid} AND aprobado IN ('pendiente','aprobado')
                               AND (fecha_exp IS NULL OR fecha_exp >= CURDATE())
                               LIMIT 1");
    if (!empty($existente)) {
        $session->msg('d', "Ya tienes un anuncio activo o en espera de aprobación.");
        redirect('home-anuncios_user', false);
    }

    $db->query("INSERT INTO anuncios (titulo, contenido, destino, fecha_exp, tipo, user_id, aprobado)
                VALUES ('{$titulo}', '{$contenido}', {$udept}, {$fecha_exp}, 'sticky', {$uid}, 'pendiente')");
    $session->msg('s', "Solicitud enviada. Espera la aprobación del administrador.");
    redirect('home-anuncios_user', false);
}

// ── Leer anuncio actual del usuario ───────────────────────────────────────────
$mi_anuncio = find_by_sql("SELECT a.*, ar.area_name
                            FROM anuncios a
                            LEFT JOIN user_area ar ON ar.id = a.destino
                            WHERE a.user_id = {$uid}
                            ORDER BY a.created_at DESC LIMIT 1");
$mi_anuncio = !empty($mi_anuncio) ? $mi_anuncio[0] : null;
$puede_nuevo = true;
if ($mi_anuncio) {
    $exp_ok = empty($mi_anuncio['fecha_exp']) || $mi_anuncio['fecha_exp'] >= date('Y-m-d');
    if (in_array($mi_anuncio['aprobado'], ['pendiente','aprobado']) && $exp_ok) {
        $puede_nuevo = false;
    }
}
?>

<div class="panel-body">
  <div class="row">
    <div class="col-md-12"><?php echo display_msg($msg); ?></div>
  </div>
</div>

<!-- Estado del anuncio actual -->
<?php if ($mi_anuncio): ?>
<?php
  $estado     = $mi_anuncio['aprobado'];
  $exp_ok_disp = empty($mi_anuncio['fecha_exp']) || $mi_anuncio['fecha_exp'] >= date('Y-m-d');
  $badge_map  = [
    'pendiente' => ['warning', 'Pendiente de aprobación', 'time'],
    'aprobado'  => ['success', 'Aprobado y visible',      'ok-circle'],
    'rechazado' => ['danger',  'Rechazado',                'remove-circle'],
  ];
  [$bc, $bl, $bi] = $badge_map[$estado] ?? ['default','—','question-sign'];
?>
<div class="row">
  <div class="col-md-8 col-md-offset-2">
    <div class="panel panel-<?php echo $bc; ?>">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-<?php echo $bi; ?>"></span>
          Tu último anuncio — <span class="label label-<?php echo $bc; ?>"><?php echo $bl; ?></span>
        </strong>
      </div>
      <div class="panel-body">
        <p><strong>Título:</strong> <?php echo htmlspecialchars($mi_anuncio['titulo']); ?></p>
        <p><strong>Contenido:</strong><br><?php echo nl2br(htmlspecialchars($mi_anuncio['contenido'])); ?></p>
        <p>
          <strong>Área:</strong>
          <span class="label label-info"><?php echo htmlspecialchars($mi_anuncio['area_name'] ?? '—'); ?></span>
          &nbsp;
          <strong>Expira:</strong>
          <?php echo !empty($mi_anuncio['fecha_exp']) ? date('d/m/Y', strtotime($mi_anuncio['fecha_exp'])) : '—'; ?>
          &nbsp;
          <strong>Enviado:</strong> <?php echo date('d/m/Y', strtotime($mi_anuncio['created_at'])); ?>
        </p>
        <?php if (in_array($estado, ['pendiente','aprobado'])): ?>
          <a href="home-anuncios_user?cancelar=<?php echo $mi_anuncio['id']; ?>" class="btn btn-danger btn-sm"
             onclick="return confirm('¿Eliminar este anuncio?');">
            <span class="glyphicon glyphicon-trash"></span>
            <?php echo $estado === 'pendiente' ? 'Cancelar solicitud' : 'Eliminar anuncio'; ?>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Formulario nuevo anuncio -->
<?php if ($puede_nuevo): ?>
<div class="row">
  <div class="col-md-8 col-md-offset-2">
    <div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong><span class="glyphicon-panel glyphicon-bullhorn"></span> Solicitar publicación de anuncio</strong>
      </div>
      <div class="panel-body">
        <p class="text-muted" style="font-size:13px;">
          Tu anuncio será visible solo para tu área y debe expirar en un máximo de 7 días.
          Requiere aprobación del administrador antes de publicarse.
        </p>
        <form method="post" action="home-anuncios_user">
          <div class="form-group">
            <label class="control-label">Título <small class="text-muted">(máx. 150 caracteres)</small></label>
            <input type="text" name="titulo" class="form-control" maxlength="150" required
                   placeholder="Escribe el título del anuncio">
          </div>
          <div class="form-group">
            <label class="control-label">Contenido <small class="text-muted">(máx. 500 caracteres)</small></label>
            <textarea name="contenido" class="form-control" rows="5" maxlength="500" required
                      placeholder="Describe el anuncio..."></textarea>
          </div>
          <div class="form-group">
            <label class="control-label">
              Fecha de expiración
              <small class="text-muted">(obligatoria · mínimo mañana · máximo 7 días)</small>
            </label>
            <input type="date" name="fecha_exp" class="form-control"
                   min="<?php echo $min_exp; ?>" max="<?php echo $max_exp; ?>" required>
          </div>
          <div class="text-right">
            <a class="btn btn-danger" onclick="history.go(-1);" style="margin-right:8px;">
              <span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar
            </a>
            <button type="submit" name="anuncio_user_save" class="btn btn-accept">
              <span class="glyphicon-btn-xl glyphicon-send"></span> Enviar solicitud
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php else: ?>
<div class="row">
  <div class="col-md-8 col-md-offset-2">
    <div class="alert alert-info">
      <span class="glyphicon glyphicon-info-sign"></span>
      Solo puedes tener un anuncio activo o pendiente a la vez.
      <?php if ($estado === 'pendiente'): ?>
        Cancela tu solicitud actual si deseas enviar una nueva.
      <?php elseif ($estado === 'aprobado'): ?>
        Tu anuncio publicado expira el <strong><?php echo date('d/m/Y', strtotime($mi_anuncio['fecha_exp'])); ?></strong>.
      <?php endif; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<?php include_once('layouts/footer.php'); ?>
