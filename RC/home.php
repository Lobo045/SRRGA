<?php
  $page_title = 'Inicio';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false);}
  $host= gethostname();
  $ip = gethostbyaddr($host);
  $name = $_SERVER['HTTP_HOST'];
  $browser = get_browser_name($_SERVER['HTTP_USER_AGENT']);
  $osname = get_os_name($_SERVER['HTTP_USER_AGENT']);
  $user = current_user();
  $urank = remove_junk(ucfirst($user['user_level']));
  $uarea = remove_junk(ucfirst($user['user_dept']));
  $usenc = remove_junk(ucfirst($user['user_enc']));
  $usrankup = $urank - 1;
?>

<?php include_once('libs/php/monitoring.php'); ?>

<?php 
session_start(); 
  if(isset($_SESSION['contador'])) 
  { 
    $_SESSION['contador'] = $_SESSION['contador'] + 1; 
    $mensaje = 'Número de visitas: ' . $_SESSION['contador']; 
  } 
  else 
  { 
    $_SESSION['contador'] = 1; 
    $mensaje = 'Bienvenido a Sistema de Reportes'; 
  } 
?> 
<!-- ── TABLÓN DE ANUNCIOS ───────────────────────────────────────────────── -->
<?php
  $anuncios = find_by_sql("
      SELECT a.*, u.name AS autor
      FROM anuncios a
      LEFT JOIN users u ON u.id = a.user_id
      WHERE a.activo = 1
        AND a.aprobado = 'aprobado'
        AND (a.fecha_exp IS NULL OR a.fecha_exp >= CURDATE())
        AND (a.destino = 0 OR a.destino = ".intval($uarea).")
      ORDER BY a.created_at DESC
  ");

  $nota_colores = ['#fffbe6','#fff4cc','#fef9e7','#fffde7','#fdf6b2','#fefce8'];
  $pin_colores  = ['#c0392b','#2980b9','#27ae60','#8e44ad','#e67e22'];

  $efemeride   = obtener_efemeride_hoy();
  $imagen_dia  = obtener_imagen_del_dia();
  $dia_festivo = dia_festivo_relevante_hoy();
  $arte_dia    = obtener_arte_del_dia();

?>
<?php if (!empty($anuncios) || !empty($efemeride) || !empty($imagen_dia) || !empty($dia_festivo) || !empty($arte_dia)): ?>
<style>
  /* ── TABLÓN CORCHO ───────────────────────── */
  .tablon-wrap {
    box-sizing: border-box; width: 100%;
    background: #8B5E3C;
    border-radius: 10px; padding: 36px 28px 28px;
    box-shadow: 0 4px 18px rgba(0,0,0,.35), inset 0 0 60px rgba(0,0,0,.15);
    border: 10px solid #484848; margin-bottom: 24px; position: relative;
  }
  .tablon-titulo {
    color:#fff; text-shadow:1px 1px 3px rgba(0,0,0,.7);
    font-size:16px; font-weight:bold; margin-bottom:22px;
    letter-spacing:.5px; text-align:center;
  }
  .tablon-notas {
    display:flex; flex-wrap:wrap;
    gap: clamp(12px, 2.5vw, 28px);
    justify-content:center; align-items:flex-start;
  }

  /* ── STICKY NOTE ─────────────────────────── */
  .nota {
    flex: 0 0 auto;
    width: clamp(150px, 18vw, 210px);
    min-height:170px; padding:28px 16px 16px;
    position:relative; box-shadow:3px 5px 14px rgba(0,0,0,.35);
    cursor:default; transition:transform .2s, box-shadow .2s; word-break:break-word;
  }
  .nota:hover {
    transform:scale(1.06) rotate(0deg) !important;
    box-shadow:6px 10px 24px rgba(0,0,0,.45); z-index:10;
  }
  .nota-pin {
    width:14px; height:14px; border-radius:50%;
    position:absolute; top:-7px; left:50%; transform:translateX(-50%);
    box-shadow:0 2px 5px rgba(0,0,0,.5); z-index:2;
  }
  .nota-badge { font-size:9px; padding:2px 5px; border-radius:3px; position:absolute; top:8px; right:8px; }
  .nota-titulo    { font-weight:bold; font-size:13px; color:#333; margin-bottom:8px; border-bottom:1px dashed #ccc; padding-bottom:6px; }
  .nota-contenido { font-size:12px; color:#444; line-height:1.5; }
  .nota-pie       { font-size:10px; color:#888; margin-top:10px; }
  .nota-clickable { cursor:pointer; }
  .nota-foto-icon { position:absolute; bottom:8px; right:8px; font-size:15px; color:#777; opacity:.75; }
  .nota-efemeride { background:#eaf4fd; }
  .nota-efemeride .nota-titulo { color:#1b4f72; }
  .nota-efemeride .nota-link { display:inline-block; margin-top:8px; font-size:11px; color:#2980b9; text-decoration:underline; }
  .nota-festivo { background:#fdecea; }
  .nota-festivo .nota-titulo { color:#922b21; }

  /* ── POLAROID (foto) ─────────────────────── */
  .nota-polaroid {
    flex: 0 0 auto;
    width: clamp(120px, 14vw, 160px);
    background:#fff; padding:6px 6px 32px; position:relative;
    box-shadow:3px 5px 14px rgba(0,0,0,.4);
    cursor:pointer; transition:transform .2s, box-shadow .2s;
  }
  .nota-polaroid:hover {
    transform:scale(1.07) rotate(0deg) !important;
    box-shadow:6px 10px 24px rgba(0,0,0,.5); z-index:10;
  }
  .nota-polaroid img { width:100%; height:clamp(90px,10vw,130px); object-fit:cover; display:block; }
  .nota-polaroid-caption { font-size:11px; color:#555; text-align:center; margin-top:6px; padding:0 4px; }

  /* ── OFICIO (documento pinchado) ─────────── */
  .nota-oficio, .nota-oficio-xl {
    flex: 0 0 auto;
    background: #fff;
    padding: 10px 8px 28px;
    position: relative;
    box-shadow: 3px 5px 14px rgba(0,0,0,.4);
    cursor: pointer;
    transition: transform .2s, box-shadow .2s;
  }
  .nota-oficio { width: clamp(220px, 25vw, 300px); }   /* ~3x polaroid */
  .nota-oficio-xl { width: clamp(260px, 30%, 480px); } /* 30% del tablero */
  .nota-oficio:hover, .nota-oficio-xl:hover {
    transform: scale(1.04) rotate(0deg) !important;
    box-shadow: 6px 10px 24px rgba(0,0,0,.5); z-index: 10;
  }
  /* contenedor del iframe — proporción carta */
  .nota-oficio-body {
    width: 100%; position: relative;
    padding-top: 129%; /* 11/8.5 = proporción carta */
    overflow: hidden;
    border: 1px solid #e0e0e0;
    background: #f9f9f9;
  }
  .nota-oficio-body iframe {
    position: absolute;
    top: -48px;  /* oculta toolbar superior de zoom/páginas */
    left: 0;
    width: 100%;
    height: calc(100% + 48px + 64px); /* compensa top + oculta toolbar inferior de anotaciones */
    border: none; pointer-events: none; display: block;
  }
  /* tapa el borde inferior del iframe */
  .nota-oficio-body::after {
    content: ''; position: absolute; bottom: 0; left: 0; right: 0;
    height: 28px; background: #fff; z-index: 4; pointer-events: none;
  }
  /* fallback cuando no hay PDF */
  .nota-oficio-placeholder {
    position: absolute; inset: 0;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center; gap: 8px;
    color: #bbb;
  }
  .nota-oficio-placeholder .glyphicon { font-size: 36px; }
  .nota-oficio-placeholder span { font-size: 11px; }
  .nota-oficio-caption {
    font-size: 11px; color: #555; text-align: center;
    margin-top: 7px; padding: 0 4px;
    overflow: hidden; white-space: nowrap; text-overflow: ellipsis;
  }

  /* ── BOTÓN PUBLICAR ─────────────────────── */
  .tablon-btn-publicar {
    display: inline-flex; align-items: center; justify-content: center;
    width: 38px; height: 38px; border-radius: 50%;
    background: rgba(255,255,255,.18); border: 2px solid rgba(255,255,255,.55);
    color: #fff; text-decoration: none;
    transition: background .2s, border-color .2s, transform .15s;
  }
  .tablon-btn-publicar:hover, .tablon-btn-publicar:focus {
    background: rgba(255,255,255,.32); border-color: #fff;
    color: #fff; text-decoration: none; transform: translateY(-2px);
  }

  /* ── RESPONSIVE ──────────────────────────── */
  @media (max-width: 991px) {
    .tablon-wrap { padding: 28px 18px 20px; border-width: 8px; }
  }
  @media (max-width: 767px) {
    .tablon-wrap { padding: 20px 10px 16px; border-width: 6px; border-radius: 6px; }
    .tablon-notas { gap: 14px; justify-content: center; }
    .nota, .nota-polaroid, .nota-oficio, .nota-oficio-xl { transform: none !important; margin-top: 0 !important; }
    .nota { width: calc(50% - 7px); min-height: 140px; }
    .nota-polaroid { width: calc(50% - 7px); }
    .nota-polaroid img { height: 100px; }
    .nota-oficio, .nota-oficio-xl { width: 100%; }
  }
  @media (max-width: 479px) {
    .nota { width: 100%; }
    .nota-polaroid { width: 130px; }
    .nota-oficio, .nota-oficio-xl { width: 100%; }
  }
</style>

<!-- TABLÓN CORCHO -->
<?php if (!empty($anuncios) || !empty($efemeride) || !empty($imagen_dia) || !empty($dia_festivo) || !empty($arte_dia)): ?>
<div class="row"><div class="col-md-12">
  <div class="tablon-wrap">
    <div class="tablon-titulo">
      <h3>Bienvenido <span><?php echo remove_junk(ucfirst($user['name']));?> <?php echo remove_junk(ucfirst($user['ap_pat']));?> <?php echo remove_junk(ucfirst($user['ap_mat']));?></span></h3>
    </div>
    <div class="tablon-notas">
      <?php if (!empty($efemeride)): ?>
      <!-- EFEMÉRIDE DEL DÍA -->
      <div class="nota nota-efemeride" style="transform:rotate(<?php echo rand(-6, 6); ?>deg);margin-top:<?php echo rand(0, 70); ?>px;">
        <div class="nota-pin" style="background:#2980b9;"></div>
        <span class="nota-badge" style="background:#2980b9;color:#fff;">Efeméride</span>
        <div class="nota-titulo"><?php echo htmlspecialchars($efemeride['titulo']); ?></div>
        <div class="nota-contenido"><?php echo nl2br(htmlspecialchars($efemeride['contenido'])); ?></div>
        <?php if (!empty($efemeride['url'])): ?>
          <a class="nota-link" href="<?php echo htmlspecialchars($efemeride['url']); ?>" target="_blank" rel="noopener">Leer más »</a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
      <?php if (!empty($imagen_dia)): ?>
      <!-- IMAGEN DEL DÍA -->
      <div class="nota-polaroid" style="transform:rotate(<?php echo rand(-6, 6); ?>deg);margin-top:<?php echo rand(0, 70); ?>px;"
           onclick="verImgAnuncio('<?php echo htmlspecialchars($imagen_dia['imagen_url'], ENT_QUOTES); ?>')"
           title="Imagen del día">
        <div class="nota-pin" style="background:#2980b9;"></div>
        <img src="<?php echo htmlspecialchars($imagen_dia['imagen_url']); ?>" alt="Imagen del día">
        <div class="nota-polaroid-caption">
          <?php echo htmlspecialchars($imagen_dia['contenido']); ?>
          <?php if (!empty($imagen_dia['credito_texto'])): ?>
            <br><a href="<?php echo htmlspecialchars($imagen_dia['credito_url'] ?? '#'); ?>" target="_blank" rel="noopener"
                   onclick="event.stopPropagation();" style="font-size:9px;color:#999;">© <?php echo htmlspecialchars($imagen_dia['credito_texto']); ?></a>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
      <?php if (!empty($dia_festivo)): ?>
      <!-- DÍA FESTIVO -->
      <div class="nota nota-festivo" style="transform:rotate(<?php echo rand(-6, 6); ?>deg);margin-top:<?php echo rand(0, 70); ?>px;">
        <div class="nota-pin" style="background:#c0392b;"></div>
        <span class="nota-badge" style="background:#c0392b;color:#fff;">Festivo</span>
        <div class="nota-titulo">
          <?php echo $dia_festivo['cuando'] === 'hoy' ? 'Hoy es día festivo' : 'Próximo día hábil es festivo'; ?>
        </div>
        <div class="nota-contenido">
          <?php echo htmlspecialchars($dia_festivo['nombre']); ?>
          <?php if ($dia_festivo['cuando'] === 'proximo'): ?>
            <br><small>(<?php echo date('d/m/Y', strtotime($dia_festivo['fecha'])); ?>)</small>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
      <?php if (!empty($arte_dia)): ?>
      <!-- OBRA DE ARTE DEL DÍA -->
      <div class="nota-polaroid" style="transform:rotate(<?php echo rand(-6, 6); ?>deg);margin-top:<?php echo rand(0, 70); ?>px;"
           onclick="verImgAnuncio('<?php echo htmlspecialchars($arte_dia['imagen_url'], ENT_QUOTES); ?>')"
           title="<?php echo htmlspecialchars($arte_dia['titulo']); ?>">
        <div class="nota-pin" style="background:#8e44ad;"></div>
        <img src="<?php echo htmlspecialchars($arte_dia['imagen_url']); ?>" alt="<?php echo htmlspecialchars($arte_dia['titulo']); ?>">
        <div class="nota-polaroid-caption">
          <strong><?php echo htmlspecialchars($arte_dia['titulo']); ?></strong>
          <?php if (!empty($arte_dia['contenido'])): ?>
            <br><?php echo htmlspecialchars($arte_dia['contenido']); ?>
          <?php endif; ?>
          <?php if (!empty($arte_dia['credito_texto'])): ?>
            <br><a href="<?php echo htmlspecialchars($arte_dia['credito_url'] ?? '#'); ?>" target="_blank" rel="noopener"
                   onclick="event.stopPropagation();" style="font-size:9px;color:#999;">© <?php echo htmlspecialchars($arte_dia['credito_texto']); ?></a>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
      <?php
        $i = 0;
        foreach ($anuncios as $an):
          $tipo    = $an['tipo'] ?? 'sticky';
          $rot     = rand(-6, 6);
          $mtop    = rand(0, 70);
          $color   = $nota_colores[$i % count($nota_colores)];
          $pin     = $pin_colores[$i % count($pin_colores)];
          $archivo = $an['imagen'] ?? '';
          $es_pdf  = !empty($archivo) && strtolower(pathinfo($archivo, PATHINFO_EXTENSION)) === 'pdf';
          $es_img  = !empty($archivo) && !$es_pdf;
          $i++;
      ?>

      <?php if ($tipo === 'oficio' || $tipo === 'oficio_xl'): ?>
      <!-- OFICIO -->
      <?php $css_oficio = ($tipo === 'oficio_xl') ? 'nota-oficio-xl' : 'nota-oficio'; ?>
      <?php
        if ($es_pdf)      { $of_click = "onclick=\"window.open('uploads/anuncios/".htmlspecialchars($archivo,ENT_QUOTES)."','_blank')\""; $of_title = 'Clic para abrir PDF'; }
        elseif ($es_img)  { $of_click = "onclick=\"verImgAnuncio('uploads/anuncios/".htmlspecialchars($archivo,ENT_QUOTES)."')\"";        $of_title = 'Clic para ver imagen'; }
        else              { $of_click = ''; $of_title = htmlspecialchars($an['titulo']); }
      ?>
      <div class="<?php echo $css_oficio; ?>" style="transform:rotate(<?php echo $rot; ?>deg);margin-top:<?php echo $mtop; ?>px;"
           <?php echo $of_click; ?> title="<?php echo $of_title; ?>">
        <div class="nota-pin" style="background:<?php echo $pin; ?>;"></div>
        <div class="nota-oficio-body">
          <?php if ($es_pdf): ?>
            <iframe src="uploads/anuncios/<?php echo htmlspecialchars($archivo); ?>#toolbar=0&navpanes=0&scrollbar=0&page=1&view=FitH"
                    loading="lazy" title="<?php echo htmlspecialchars($an['titulo']); ?>"></iframe>
          <?php elseif ($es_img): ?>
            <img src="uploads/anuncios/<?php echo htmlspecialchars($archivo); ?>"
                 alt="<?php echo htmlspecialchars($an['titulo']); ?>"
                 style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;display:block;">
          <?php else: ?>
            <div class="nota-oficio-placeholder">
              <span class="glyphicon glyphicon-file"></span>
              <span>Sin archivo</span>
            </div>
          <?php endif; ?>
        </div>
        <div class="nota-oficio-caption"><?php echo htmlspecialchars($an['titulo']); ?></div>
      </div>

      <?php elseif ($tipo === 'foto' && $es_img): ?>
      <!-- POLAROID -->
      <div class="nota-polaroid" style="transform:rotate(<?php echo $rot; ?>deg);margin-top:<?php echo $mtop; ?>px;"
           onclick="verImgAnuncio('uploads/anuncios/<?php echo htmlspecialchars($archivo); ?>')"
           title="<?php echo htmlspecialchars($an['titulo']); ?>">
        <div class="nota-pin" style="background:<?php echo $pin; ?>;"></div>
        <img src="uploads/anuncios/<?php echo htmlspecialchars($archivo); ?>"
             alt="<?php echo htmlspecialchars($an['titulo']); ?>">
        <div class="nota-polaroid-caption"><?php echo htmlspecialchars($an['titulo']); ?></div>
      </div>

      <?php else: /* sticky */ ?>
      <!-- STICKY NOTE -->
      <?php
        $tiene_adjunto = !empty($archivo);
        if ($es_img) {
          $onclick_attr = 'onclick="verImgAnuncio(\'uploads/anuncios/'.htmlspecialchars($archivo, ENT_QUOTES).'\')"';
          $titulo_attr  = 'title="Clic para ver imagen"';
        } else {
          $onclick_attr = '';
          $titulo_attr  = '';
        }
      ?>
      <div class="nota<?php echo ($es_img) ? ' nota-clickable' : ''; ?>"
           style="background:<?php echo $color; ?>;transform:rotate(<?php echo $rot; ?>deg);margin-top:<?php echo $mtop; ?>px;"
           <?php echo $onclick_attr; ?> <?php echo $titulo_attr; ?>>
        <div class="nota-pin" style="background:<?php echo $pin; ?>;"></div>
        <?php if ($an['destino'] != '0'): ?>
          <span class="nota-badge" style="background:#e67e22;color:#fff;">Solo tu área</span>
        <?php else: ?>
          <span class="nota-badge" style="background:#3498db;color:#fff;">General</span>
        <?php endif; ?>
        <div class="nota-titulo"><?php echo htmlspecialchars($an['titulo']); ?></div>
        <div class="nota-contenido"><?php echo nl2br(htmlspecialchars($an['contenido'])); ?></div>
        <div class="nota-pie">
          <?php echo htmlspecialchars(ucfirst($an['autor'])); ?><br>
          <?php echo date('d/m/Y', strtotime($an['created_at'])); ?>
          <?php if (!empty($an['fecha_exp'])): ?>
            &nbsp;· Expira: <?php echo date('d/m/Y', strtotime($an['fecha_exp'])); ?>
          <?php endif; ?>
        </div>
        <?php if ($es_img): ?>
          <span class="nota-foto-icon glyphicon glyphicon-camera" title="Ver imagen"></span>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <?php endforeach; ?>
    </div>

    <!-- Botón publicar anuncio -->
    <div style="text-align:right;margin-top:14px;">
      <a href="home-anuncios_user" class="tablon-btn-publicar" title="Publicar anuncio">
        <svg xmlns="http://www.w3.org/2000/svg" width="1.4em" height="1.4em" viewBox="0 0 24 24">
          <path d="M0 0h24v24H0z" fill="none"/>
          <path fill="currentColor" d="M5 8v11h14V8h-3v8l-4-2l-4 2V8zm0 13q-.825 0-1.412-.587T3 19V6.525q0-.35.113-.675t.337-.6L4.7 3.725q.275-.35.687-.538T6.25 3h11.5q.45 0 .863.188t.687.537l1.25 1.525q.225.275.338.6t.112.675V19q0 .825-.587 1.413T19 21zm.4-15h13.2l-.85-1H6.25zM10 8v4.75l2-1l2 1V8zM5 8h14z"/>
        </svg>
      </a>
    </div>
  </div>
</div></div>
<?php endif; ?>
<?php endif; ?>

<!-- Modal: imagen de anuncio -->
<div class="modal fade" id="modal-img-anuncio" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Imagen del anuncio</h4>
      </div>
      <div class="modal-body text-center" style="padding:10px;">
        <img id="modal-img-anuncio-el" src="" alt="" class="img-responsive" style="max-height:75vh;margin:auto;">
      </div>
    </div>
  </div>
</div>
<script>
function verImgAnuncio(src) {
  document.getElementById('modal-img-anuncio-el').src = src;
  $('#modal-img-anuncio').modal('show');
}
</script>

  <?php include_once('layouts/footer.php'); ?>
