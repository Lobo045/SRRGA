<?php
  $page_title = 'Tablón de Anuncios - Admin';
  require_once('includes/load.php');
  $user   = current_user();
  $uarea  = remove_junk(ucfirst($user['user_dept']));
  $uid    = intval($user['id']);

  $areas  = find_by_sql("SELECT * FROM user_area WHERE active='1' ORDER BY area_name ASC");

  $edit_id   = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
  $edit_data = [];
  if ($edit_id > 0) {
      $edit_data = find_by_sql("SELECT * FROM anuncios WHERE id = {$edit_id} LIMIT 1");
      $edit_data = !empty($edit_data) ? $edit_data[0] : [];
  }

  $auto_contenidos = tableExists('contenido_automatico')
      ? find_by_sql("SELECT * FROM contenido_automatico ORDER BY tipo ASC") : [];
  $auto_labels = [
      'efemeride'     => 'Un día como hoy',
      'imagen'        => 'Imagen del día',
      'dias_festivos' => 'Alerta de día festivo',
      'arte'          => 'Obra de arte del día',
  ];
  // 'imagen' se queda fuera a propósito: Wikimedia solo publica una
  // imagen destacada por día, así que "Actualizar ahora" no puede
  // traer una distinta el mismo día — se omite el botón para no
  // sugerir que hace algo cuando no puede. 'arte' sí tiene ~2,289
  // opciones para elegir al azar, así que sí soporta reroll real.
  $auto_fetchers = [
      'efemeride'     => 'fetch_efemeride_wikimedia',
      'dias_festivos' => 'fetch_dias_festivos_mx',
      'arte'          => 'fetch_arte_del_dia_met',
  ];
?>

<?php
// ── APROBAR ───────────────────────────────────────────────────────────────────
if (isset($_GET['aprobar'])) {
    $aid = intval($_GET['aprobar']);
    $db->query("UPDATE anuncios SET aprobado='aprobado', activo=1 WHERE id = {$aid}");
    $session->msg('s', "Anuncio aprobado.");
    redirect('home-anuncios_admin', false);
}

// ── RECHAZAR ──────────────────────────────────────────────────────────────────
if (isset($_GET['rechazar'])) {
    $rid = intval($_GET['rechazar']);
    $db->query("UPDATE anuncios SET aprobado='rechazado', activo=0 WHERE id = {$rid}");
    $session->msg('d', "Anuncio rechazado.");
    redirect('home-anuncios_admin', false);
}

// ── ARCHIVAR (toggle activo) ──────────────────────────────────────────────────
if (isset($_GET['toggle'])) {
    $tid = intval($_GET['toggle']);
    $db->query("UPDATE anuncios SET activo = IF(activo=1,0,1) WHERE id = {$tid}");
    redirect('home-anuncios_admin', false);
}

// ── CONTENIDO AUTOMÁTICO (toggle activo por tipo) ──────────────────────────────
if (isset($_GET['auto_toggle']) && tableExists('contenido_automatico')) {
    $tipo = $db->escape($_GET['auto_toggle']);
    $db->query("UPDATE contenido_automatico SET activo = IF(activo=1,0,1) WHERE tipo = '{$tipo}'");
    $session->msg('s', "Preferencia de contenido automático actualizada.");
    redirect('home-anuncios_admin', false);
}

// ── CONTENIDO AUTOMÁTICO (actualizar ahora / reroll) ────────────────────────────
if (isset($_GET['auto_reroll']) && tableExists('contenido_automatico')) {
    $tipo = $_GET['auto_reroll'];
    if (array_key_exists($tipo, $auto_fetchers)) {
        $resultado = forzar_refresco_contenido_automatico($tipo, $auto_fetchers[$tipo]);
        if ($resultado['ok']) {
            $session->msg('s', "Contenido actualizado.");
        } elseif ($resultado['valores']) {
            $session->msg('d', "La fuente externa no respondió; se conservó el contenido anterior.");
        } else {
            $session->msg('d', "No se pudo obtener contenido y no había nada cacheado antes.");
        }
    }
    redirect('home-anuncios_admin', false);
}

// ── ELIMINAR ──────────────────────────────────────────────────────────────────
if (isset($_GET['del'])) {
    $did = intval($_GET['del']);
    $row = find_by_sql("SELECT imagen FROM anuncios WHERE id = {$did} LIMIT 1");
    if (!empty($row[0]['imagen'])) {
        $img_path = __DIR__ . '/uploads/anuncios/' . $row[0]['imagen'];
        if (file_exists($img_path)) unlink($img_path);
    }
    $db->query("DELETE FROM anuncios WHERE id = {$did}");
    $session->msg('s', "Anuncio eliminado.");
    redirect('home-anuncios_admin', false);
}

// ── GUARDAR (nuevo o editar) ──────────────────────────────────────────────────
if (isset($_POST['anuncio_save'])) {
    $titulo    = remove_junk($db->escape($_POST['titulo']));
    $contenido = remove_junk($db->escape($_POST['contenido']));
    $destino   = intval($_POST['destino']);
    $fecha_exp = !empty($_POST['fecha_exp']) ? "'".$db->escape($_POST['fecha_exp'])."'" : "NULL";
    $post_id   = intval($_POST['edit_id']);
    $tipos_validos = ['sticky', 'foto', 'oficio', 'oficio_xl'];
    $tipo = in_array($_POST['tipo'] ?? '', $tipos_validos) ? $_POST['tipo'] : 'sticky';

    // Imagen opcional
    $imagen_sql = '';
    if (!empty($_FILES['imagen']['name'])) {
        $ext_allow = ['jpg','jpeg','png','gif','webp','pdf'];
        $ext       = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $ext_allow) && $_FILES['imagen']['size'] <= 10485760) {
            $fname = 'anuncio_' . time() . '_' . mt_rand(100,999) . '.' . $ext;
            $dest  = __DIR__ . '/uploads/anuncios/' . $fname;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $dest)) {
                // Borrar imagen previa si se edita
                if ($post_id > 0) {
                    $prev = find_by_sql("SELECT imagen FROM anuncios WHERE id = {$post_id} LIMIT 1");
                    if (!empty($prev[0]['imagen'])) {
                        $old = __DIR__ . '/uploads/anuncios/' . $prev[0]['imagen'];
                        if (file_exists($old)) unlink($old);
                    }
                }
                $imagen_sql = ", imagen='" . $db->escape($fname) . "'";
            }
        }
    }

    // Quitar imagen existente si se marcó el checkbox
    if (!empty($_POST['quitar_imagen']) && $post_id > 0) {
        $prev = find_by_sql("SELECT imagen FROM anuncios WHERE id = {$post_id} LIMIT 1");
        if (!empty($prev[0]['imagen'])) {
            $old = __DIR__ . '/uploads/anuncios/' . $prev[0]['imagen'];
            if (file_exists($old)) unlink($old);
        }
        $imagen_sql = ", imagen=NULL";
    }

    if ($post_id > 0) {
        $db->query("UPDATE anuncios SET titulo='{$titulo}', contenido='{$contenido}',
                    destino={$destino}, fecha_exp={$fecha_exp}, tipo='{$tipo}', aprobado='aprobado'{$imagen_sql} WHERE id={$post_id}");
        $session->msg('s', "Anuncio actualizado.");
    } else {
        $img_col = $imagen_sql ? ', imagen' : '';
        $img_val = $imagen_sql ? ", '" . $db->escape($fname) . "'" : '';
        $db->query("INSERT INTO anuncios (titulo, contenido, destino, fecha_exp, tipo, user_id, aprobado{$img_col})
                    VALUES ('{$titulo}', '{$contenido}', {$destino}, {$fecha_exp}, '{$tipo}', {$uid}, 'aprobado'{$img_val})");
        $session->msg('s', "Anuncio publicado.");
    }
    redirect('home-anuncios_admin', false);
}
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
    <div class="row">
        <div class="col-md-12"><?php echo display_msg($msg); ?></div>
    </div>
</div>

<!-- Formulario agregar / editar -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon-panel glyphicon-bullhorn"></span>
                    <?php echo $edit_id > 0 ? 'Editar Anuncio' : 'Nuevo Anuncio'; ?>
                </strong>
            </div>

            <form method="post" action="home-anuncios_admin<?php echo $edit_id > 0 ? '?edit='.$edit_id : ''; ?>"
                class="clearfix" enctype="multipart/form-data">
                <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">

                <table class="table">
                    <td style="width:5%;"></td>
                    <td style="width:40%;">
                        <label class="control-label">Título:</label>
                        <input type="text" name="titulo" maxlength="150" required
                            value="<?php echo htmlspecialchars($edit_data['titulo'] ?? ''); ?>" class="form-control">
                    </td>
                    <td style="width:5%;"></td>
                    <td style="width:20%;">
                        <label class="control-label">Visible para:</label>
                        <select name="destino" class="form-control" required>
                            <option value="0" <?php echo (($edit_data['destino'] ?? '') == '0') ? 'selected' : ''; ?>>
                                Todos</option>
                            <?php if (!empty($areas)): foreach ($areas as $a): ?>
                            <option value="<?php echo $a['id']; ?>"
                                <?php echo (isset($edit_data['destino']) && $edit_data['destino'] == $a['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($a['area_name']); ?>
                            </option>
                            <?php endforeach; endif; ?>
                        </select>
                    </td>
                    <td style="width:5%;"></td>
                    <td style="width:15%;">
                        <label class="control-label">Tipo:</label>
                        <select name="tipo" class="form-control" required>
                            <?php
                $tipos = [
                  'sticky'    => 'Sticky note (post-it)',
                  'foto'      => 'Polaroid (solo imagen)',
                  'oficio'    => 'Oficio mediano (~3× polaroid)',
                  'oficio_xl' => 'Oficio grande (30% tablero)',
                ];
                $tipo_actual = $edit_data['tipo'] ?? 'sticky';
                foreach ($tipos as $val => $label):
              ?>
                            <option value="<?php echo $val; ?>" <?php echo $tipo_actual === $val ? 'selected' : ''; ?>>
                                <?php echo $label; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td style="width:5%;"></td>
                    <td style="width:15%;">
                        <label class="control-label">Expira (opcional):</label>
                        <input type="date" name="fecha_exp"
                            value="<?php echo htmlspecialchars($edit_data['fecha_exp'] ?? ''); ?>" class="form-control">
                    </td>
                    <td style="width:5%;"></td>
                </table>

                <table class="table">
                    <td style="width:5%;"></td>
                    <td>
                        <label class="control-label">Contenido:</label>
                        <textarea name="contenido" rows="4" maxlength="1000" required
                            class="form-control"><?php echo htmlspecialchars($edit_data['contenido'] ?? ''); ?></textarea>
                    </td>
                    <td style="width:5%;"></td>
                </table>

                <table class="table">
                    <td style="width:5%;"></td>
                    <td style="width:40%;">
                        <label class="control-label">Adjunto <small class="text-muted">(opcional · JPG/PNG/GIF/WEBP/PDF
                                · máx 10 MB)</small></label>
                        <input type="file" name="imagen" accept="image/*,.pdf" class="form-control">
                        <?php if (!empty($edit_data['imagen'])): ?>
                        <?php $es_pdf = strtolower(pathinfo($edit_data['imagen'], PATHINFO_EXTENSION)) === 'pdf'; ?>
                        <div style="margin-top:8px;">
                            <?php if ($es_pdf): ?>
                            <a href="uploads/anuncios/<?php echo htmlspecialchars($edit_data['imagen']); ?>"
                                target="_blank"
                                style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border:1px solid #ddd;border-radius:4px;text-decoration:none;color:#c0392b;">
                                <span class="glyphicon glyphicon-file" style="font-size:20px;"></span>
                                <span
                                    style="font-size:12px;"><?php echo htmlspecialchars($edit_data['imagen']); ?></span>
                            </a>
                            <?php else: ?>
                            <img src="uploads/anuncios/<?php echo htmlspecialchars($edit_data['imagen']); ?>"
                                style="max-height:80px;border:1px solid #ddd;border-radius:4px;padding:2px;">
                            <?php endif; ?>
                            <label style="margin-left:10px;font-weight:normal;">
                                <input type="checkbox" name="quitar_imagen" value="1"> Quitar adjunto actual
                            </label>
                        </div>
                        <?php endif; ?>
                    </td>
                    <td style="width:5%;"></td>
                </table>

                <table class="table">
                    <td style="width:40%;"></td>
                    <td style="width:10%;">
                        <?php if ($edit_id > 0): ?>
                        <a href="home-anuncios_admin" class="btn btn-danger"><span
                                class="glyphicon-btn-xl glyphicon-remove"></span>Cancelar</a>
                        <?php endif; ?>
                    </td>
                    <td style="width:10%;">
                        <button type="submit" name="anuncio_save" class="btn btn-accept">
                            <span
                                class="glyphicon-btn-xl glyphicon-floppy-disk"></span><?php echo $edit_id > 0 ? 'Actualizar' : 'Publicar'; ?>
                        </button>
                    </td>
                </table>
            </form>
        </div>
    </div>
</div>

<!-- Contenido automático (efeméride, imagen del día, ...) -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon-panel glyphicon-refresh"></span> Contenido automático del tablón</strong>
            </div>
            <?php if (empty($auto_contenidos)): ?>
            <div class="panel-body">
                <span class="text-muted">
                    <span class="glyphicon glyphicon-warning-sign"></span>
                    La tabla <code>contenido_automatico</code> no existe todavía en la base de datos, así que estas
                    notas están desactivadas.
                </span>
            </div>
            <?php else: ?>
            <table class="table table-striped">
                <tbody>
                    <?php foreach ($auto_contenidos as $ac): ?>
                    <?php
              $ac_activo = intval($ac['activo']) === 1;

              if ($ac['tipo'] === 'dias_festivos') {
                  $festivos_cache = !empty($ac['contenido']) ? json_decode($ac['contenido'], true) : [];
                  $anio_cache     = !empty($ac['fecha']) ? substr($ac['fecha'], 0, 4) : '—';
                  $preview_html   = !empty($festivos_cache)
                      ? count($festivos_cache) . ' festivos cacheados para ' . htmlspecialchars($anio_cache)
                      : '<span class="text-muted">Sin contenido cacheado</span>';
              } elseif (!empty($ac['imagen_url'])) {
                  $preview_html = '<img src="' . htmlspecialchars($ac['imagen_url']) . '" style="height:60px;border:1px solid #ddd;border-radius:4px;">';
              } else {
                  $preview_html = !empty($ac['contenido'])
                      ? htmlspecialchars(mb_substr($ac['contenido'], 0, 80)) . (mb_strlen($ac['contenido']) > 80 ? '…' : '')
                      : '<span class="text-muted">Sin contenido cacheado</span>';
              }
            ?>
                    <tr>
                        <td><?php echo htmlspecialchars($auto_labels[$ac['tipo']] ?? $ac['tipo']); ?></td>
                        <td>
                            <span class="label label-<?php echo $ac_activo ? 'success' : 'default'; ?>">
                                <?php echo $ac_activo ? 'Activa' : 'Desactivada'; ?>
                            </span>
                        </td>
                        <td style="font-size:12px;max-width:260px;"><?php echo $preview_html; ?></td>
                        <td class="text-right">
                            <?php if (array_key_exists($ac['tipo'], $auto_fetchers)): ?>
                            <a href="home-anuncios_admin?auto_reroll=<?php echo urlencode($ac['tipo']); ?>"
                                class="btn btn-xs btn-warning">
                                <span class="glyphicon glyphicon-refresh"></span> Actualizar ahora
                            </a>
                            <?php endif; ?>
                            <a href="home-anuncios_admin?auto_toggle=<?php echo urlencode($ac['tipo']); ?>"
                                class="btn btn-xs btn-<?php echo $ac_activo ? 'default' : 'info'; ?>">
                                <span
                                    class="glyphicon <?php echo $ac_activo ? 'glyphicon-eye-close' : 'glyphicon-eye-open'; ?>"></span>
                                <?php echo $ac_activo ? 'Desactivar' : 'Activar'; ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Pendientes de aprobación -->
<?php
  $pendientes = find_by_sql("SELECT a.*, ar.area_name, u.name AS autor, u.ap_pat
                              FROM anuncios a
                              LEFT JOIN user_area ar ON ar.id = a.destino
                              LEFT JOIN users u ON u.id = a.user_id
                              WHERE a.aprobado = 'pendiente'
                              ORDER BY a.created_at ASC");
?>
<?php if (!empty($pendientes)): ?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-warning">
            <div class="panel-format-neutral clearfix" style="background:#f39c12;color:#fff;">
                <strong><span class="glyphicon-panel glyphicon-bell"></span>
                    Pendientes de aprobación
                    <span class="badge" style="background:#fff;color:#f39c12;"><?php echo count($pendientes); ?></span>
                </strong>
            </div>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Solicitante</th>
                        <th>Título</th>
                        <th>Contenido</th>
                        <th>Área</th>
                        <th>Expira</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendientes as $p): ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td><?php echo htmlspecialchars(ucfirst($p['autor']).' '.ucfirst($p['ap_pat'])); ?></td>
                        <td><?php echo htmlspecialchars($p['titulo']); ?></td>
                        <td style="font-size:12px;max-width:260px;">
                            <?php echo nl2br(htmlspecialchars($p['contenido'])); ?></td>
                        <td>
                            <?php echo $p['destino'] == '0' ? '<span class="label label-info">Todos</span>'
                : '<span class="label label-warning">'.htmlspecialchars($p['area_name'] ?? $p['destino']).'</span>'; ?>
                        </td>
                        <td><?php echo !empty($p['fecha_exp']) ? date('d/m/Y', strtotime($p['fecha_exp'])) : '—'; ?>
                        </td>
                        <td>
                            <a href="home-anuncios_admin?aprobar=<?php echo $p['id']; ?>" class="btn btn-xs btn-success"
                                title="Aprobar" onclick="return confirm('¿Aprobar este anuncio?');">
                                <span class="glyphicon glyphicon-ok"></span> Aprobar
                            </a>
                            <a href="home-anuncios_admin?rechazar=<?php echo $p['id']; ?>" class="btn btn-xs btn-danger"
                                title="Rechazar" onclick="return confirm('¿Rechazar este anuncio?');">
                                <span class="glyphicon glyphicon-remove"></span> Rechazar
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Lista de anuncios -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon-panel glyphicon-list-alt"></span> Anuncios publicados</strong>
            </div>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Visible para</th>
                        <th>Expira</th>
                        <th>Estado</th>
                        <th><span class="glyphicon glyphicon-camera"></span></th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
          $todos = find_by_sql("SELECT a.*, ar.area_name
                                FROM anuncios a
                                LEFT JOIN user_area ar ON ar.id = a.destino
                                WHERE a.aprobado != 'pendiente'
                                ORDER BY a.created_at DESC");
          if (!empty($todos)): foreach ($todos as $an):
            $activo = $an['activo'] == '1';
            $expirado = !empty($an['fecha_exp']) && $an['fecha_exp'] < date('Y-m-d');
        ?>
                    <tr class="<?php echo !$activo ? 'text-muted' : ($expirado ? 'danger' : ''); ?>">
                        <td><?php echo $an['id']; ?></td>
                        <td><?php echo htmlspecialchars($an['titulo']); ?></td>
                        <td>
                            <?php
                $tipo_labels = ['sticky'=>'Sticky','foto'=>'Polaroid','oficio'=>'Oficio','oficio_xl'=>'Oficio XL'];
                $tipo_colors = ['sticky'=>'default','foto'=>'info','oficio'=>'warning','oficio_xl'=>'danger'];
                $t = $an['tipo'] ?? 'sticky';
                $t = isset($tipo_labels[$t]) ? $t : 'sticky';
                echo '<span class="label label-'.$tipo_colors[$t].'">'.$tipo_labels[$t].'</span>';
              ?>
                        </td>
                        <td>
                            <?php echo $an['destino'] == '0' ? '<span class="label label-info">Todos</span>'
                : '<span class="label label-warning">'.htmlspecialchars($an['area_name'] ?? $an['destino']).'</span>'; ?>
                        </td>
                        <td><?php echo !empty($an['fecha_exp']) ? $an['fecha_exp'] : '—'; ?></td>
                        <td>
                            <?php if ($an['aprobado'] === 'rechazado'): ?>
                            <span class="label label-danger">Rechazado</span>
                            <?php elseif ($expirado): ?>
                            <span class="label label-danger">Expirado</span>
                            <?php elseif ($activo): ?>
                            <span class="label label-success">Activo</span>
                            <?php else: ?>
                            <span class="label label-default">Archivado</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if (!empty($an['imagen'])): ?>
                            <?php $list_es_pdf = strtolower(pathinfo($an['imagen'], PATHINFO_EXTENSION)) === 'pdf'; ?>
                            <a href="uploads/anuncios/<?php echo htmlspecialchars($an['imagen']); ?>" target="_blank"
                                title="<?php echo $list_es_pdf ? 'Ver PDF' : 'Ver imagen'; ?>">
                                <span
                                    class="glyphicon <?php echo $list_es_pdf ? 'glyphicon-file' : 'glyphicon-camera'; ?>"
                                    style="color:<?php echo $list_es_pdf ? '#c0392b' : '#337ab7'; ?>;font-size:16px;"></span>
                            </a>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td>
                            <a href="home-anuncios_admin?edit=<?php echo $an['id']; ?>" class="btn btn-xs btn-warning">
                                <span class="glyphicon glyphicon-pencil"></span>
                            </a>
                            <a href="home-anuncios_admin?toggle=<?php echo $an['id']; ?>" class="btn btn-xs btn-info">
                                <span
                                    class="glyphicon <?php echo $activo ? 'glyphicon-eye-close' : 'glyphicon-eye-open'; ?>"></span>
                            </a>
                            <a href="home-anuncios_admin?del=<?php echo $an['id']; ?>" class="btn btn-xs btn-danger"
                                onclick="return confirm('¿Eliminar este anuncio?');">
                                <span class="glyphicon glyphicon-trash"></span>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">No hay anuncios registrados.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>