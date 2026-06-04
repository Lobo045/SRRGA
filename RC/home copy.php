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

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>



 <div class="col-md-12">
    <div class="panel">
      <div class="jumbotron text-center">
        <?php if ($navidad === 'si'): ?>
          
              <script type="text/javascript">
              var snowmax = 100;
              var snowcolor = new Array("#ffffff", "#ffffff", "#ffffff");
              var snowtype = new Array("Arial Black", "Arial Narrow", "Times", "Arial", "Berlin");
              var snowletter = "❄";
              var sinkspeed = 0.9;
              var snowmaxsize = 30;
              var snowminsize = 10;
              var snowingzone = 1;
              var snow = new Array();
              var marginbottom;
              var marginright;
              var ScrollTop;
              var timer;
              var i_snow = 0;
              var x_mv = new Array();
              var crds = new Array();
              var lftrght = new Array();
              var browserinfos = navigator.userAgent;
              var ie5 = document.all && document.getElementById && !browserinfos.match(/Opera/);
              var ns6 = document.getElementById && !document.all;
              var opera = browserinfos.match(/Opera/);
              var browserok = ie5 || ns6 || opera;
              function randommaker(a) 
              {
                  rand = Math.floor(a * Math.random());
                  return rand
              }
              function iecompattest()
              {
              return (document.compatMode && document.compatMode != "BackCompat") ? document.documentElement : document.body 
              }
              function InitHeight() {
              if (ie5 || opera) {
              marginbottom = iecompattest().clientHeight + 5; //clientHeight;
              marginright = iecompattest().scrollWidth + 5; //clientWidth
              }
              else {
              if (ns6) {
              marginbottom = self.innerHeight;
              marginright = self.innerWidth
              }
              }
              ScrollTop = document.body.scrollTop;
              if (ScrollTop == 0) {
              if (window.pageYOffset)
              ScrollTop = window.pageYOffset;
              else
              ScrollTop = (document.body.parentElement) ? document.body.parentElement.scrollTop : 0;
              }
              marginbottom += ScrollTop;
              }
              function initsnow() 
              {
              InitHeight()
                var a = snowmaxsize - snowminsize;
                for (i = 0;i <= snowmax;i++) 
              {
              crds[i] = 0;
              lftrght[i] = Math.random() * 15;
              x_mv[i] = 0.03 + Math.random() / 10;
              snow[i] = document.getElementById("s" + i);
              snow[i].style.fontFamily = snowtype[randommaker(snowtype.length)];
              snow[i].size = randommaker(a) + snowminsize;
              snow[i].style.fontSize = snow[i].size + "px";
              snow[i].style.color = snowcolor[randommaker(snowcolor.length)];
              snow[i].sink = sinkspeed * snow[i].size / 5;
              if (snowingzone == 1) { snow[i].posx = randommaker(marginright - snow[i].size) } 
              if (snowingzone == 2) { snow[i].posx = randommaker(marginright / 2 - snow[i].size) }
              if (snowingzone == 3) { snow[i].posx = randommaker(marginright / 2 - snow[i].size) + marginright / 4 }
              if (snowingzone == 4) { snow[i].posx = randommaker(marginright / 2 - snow[i].size) + marginright / 2 }
              snow[i].posy =  randommaker(2 * marginbottom - marginbottom - 2 * snow[i].size);
              snow[i].style.left = snow[i].posx + "px";
              snow[i].style.top = snow[i].posy + "px"
                } 
                movesnow()
              }
              
              function movesnow() 
              {
              InitHeight();
              for (i = 0; i <= snowmax; i++)
              {
              crds[i] += x_mv[i];
              snow[i].posy += snow[i].sink;
              snow[i].style.left = snow[i].posx + lftrght[i] * Math.sin(crds[i]) + "px";
              snow[i].style.top = snow[i].posy + "px";
              if (snow[i].posy >= marginbottom - 2 * snow[i].size || parseInt(snow[i].style.left) > (marginright - 3 * lftrght[i])) 
              {
              if (snowingzone == 1) { snow[i].posx = randommaker(marginright - snow[i].size) }
              if (snowingzone == 2) { snow[i].posx = randommaker(marginright / 2 - snow[i].size) }
              if (snowingzone == 3) { snow[i].posx = randommaker(marginright / 2 - snow[i].size) + marginright / 4 }
              if (snowingzone == 4) { snow[i].posx = randommaker(marginright / 2 - snow[i].size) + marginright / 2 }
              snow[i].posy = ScrollTop 
              }
              }
              var a = setTimeout("movesnow()", 60) 
              }
              function hidesnow() 
              {
              if (window.timer) { clearTimeout(timer) }
              for (i = 0;i <= snowmax;i++)
              {
              document.getElementById("s" + i).style.visibility = "hidden"
              }
              }
              for (i = 0;i <= snowmax;i++)
              {
              document.write('<div id="s' + i + '" style="POSITION: absolute; Z-INDEX: 9' + i + "; VISIBILITY: visible; TOP:-" + snowmaxsize + 'px; LEFT: 15px;">' + snowletter + "</div>")
              }
              if (browserok)
              { initsnow() }
              else
              { document.write('Votre navigateur ne supporte pas ce Javascript, ') };
              </script>

        <?php endif; ?>
         <h2 style="text-align:center;">Bienvenido <span><?php echo remove_junk(ucfirst($user['name']));?> <?php echo remove_junk(ucfirst($user['ap_pat']));?> <?php echo remove_junk(ucfirst($user['ap_mat']));?></span></h2>
        <?php //echo $mensaje; ?> 
        <p>&nbsp;</p>
        <h1>
          <img  class="img-home" src="uploads\img\rc-logo-rep-3.png" alt="RC">
        </h1>

        <?php if($uarea === '1'): //1: Sistemas / 6: Supervisor?>
        <?php if($usenc ==='1' || $usenc ==='4' || $usenc ==='5'): //1: / 6: Supervisor?>
          <script language="JavaScript" type="text/javascript" src=".\libs\js\jquery-latest.js"></script>
          <script>
          $(document).ready(function() {
          var refreshId = setInterval( function(){
          $('#div-table').load('0-regre.php');//actualizas el div automaticamente
          }, 1000 );
          });
          </script>
          <table>
          <tbody>
            <td class="text-center"><h2><div id="div-table"></div><h2></td>
          </tbody>
          </table>
        <?php endif;?>
        <?php endif;?>





      </div>
    </div>
 </div>
</div>

<!-- ── TABLÓN DE ANUNCIOS ───────────────────────────────────────────────── -->
<?php
  $anuncios = find_by_sql("
      SELECT a.*, u.name AS autor
      FROM anuncios a
      LEFT JOIN users u ON u.id = a.user_id
      WHERE a.activo = 1
        AND (a.fecha_exp IS NULL OR a.fecha_exp >= CURDATE())
        AND (a.destino = 0 OR a.destino = ".intval($uarea).")
      ORDER BY a.created_at DESC
  ");

  $nota_colores = ['#fffbe6','#fff4cc','#fef9e7','#fffde7','#fdf6b2','#fefce8'];
  $pin_colores  = ['#c0392b','#2980b9','#27ae60','#8e44ad','#e67e22'];

  $cork_path = __DIR__ . '/libs/images/cork-board.jpg';
  $cork_bg   = file_exists($cork_path)
    ? 'url("data:image/jpeg;base64,' . base64_encode(file_get_contents($cork_path)) . '")'
    : 'linear-gradient(135deg, #c9a96e 0%, #b8955a 50%, #c9a96e 100%)';

  $banners = array_filter($anuncios, function($a){ return ($a['tipo'] ?? 'sticky') === 'banner'; });
  $corcho  = array_filter($anuncios, function($a){ return ($a['tipo'] ?? 'sticky') !== 'banner'; });
?>
<?php if (!empty($anuncios)): ?>
<style>
  /* ── BANNERS ─────────────────────────────── */
  .tablon-banner-wrap { margin-bottom: 14px; }
  .tablon-banner {
    display: flex; align-items: flex-start;
    border-radius: 7px;
    box-shadow: 0 2px 8px rgba(0,0,0,.13);
    padding: 14px 20px; margin-bottom: 10px;
  }
  .tablon-banner.general { background:#e8f4fd; border-left:5px solid #2980b9; }
  .tablon-banner.area    { background:#fef6ec; border-left:5px solid #e67e22; }
  .tablon-banner-icon { font-size:22px; margin-right:14px; flex-shrink:0; margin-top:2px; }
  .tablon-banner.general .tablon-banner-icon { color:#2980b9; }
  .tablon-banner.area    .tablon-banner-icon { color:#e67e22; }
  .tablon-banner-titulo    { font-weight:bold; font-size:14px; color:#333; margin-bottom:4px; }
  .tablon-banner-contenido { font-size:12px; color:#555; line-height:1.5; }
  .tablon-banner-pie       { font-size:10px; color:#888; margin-top:6px; }

  /* ── TABLÓN CORCHO ───────────────────────── */
  .tablon-wrap {
    background-image: <?php echo $cork_bg; ?>;
    background-size: 320px auto; background-repeat: repeat;
    border-radius: 10px; padding: 36px 28px 28px;
    box-shadow: 0 4px 18px rgba(0,0,0,.35), inset 0 0 60px rgba(0,0,0,.15);
    border: 10px solid #7a5c2e; margin-bottom: 24px; position: relative;
  }
  .tablon-titulo {
    color:#fff; text-shadow:1px 1px 3px rgba(0,0,0,.7);
    font-size:16px; font-weight:bold; margin-bottom:22px;
    letter-spacing:.5px; text-align:center;
  }
  .tablon-notas {
    display:flex; flex-wrap:wrap; gap:28px;
    justify-content:flex-start; align-items:flex-start;
  }

  /* ── STICKY NOTE ─────────────────────────── */
  .nota {
    width:210px; min-height:170px; padding:28px 16px 16px;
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

  /* ── POLAROID (foto) ─────────────────────── */
  .nota-polaroid {
    width:160px; background:#fff;
    padding:6px 6px 32px; position:relative;
    box-shadow:3px 5px 14px rgba(0,0,0,.4);
    cursor:pointer; transition:transform .2s, box-shadow .2s;
  }
  .nota-polaroid:hover {
    transform:scale(1.07) rotate(0deg) !important;
    box-shadow:6px 10px 24px rgba(0,0,0,.5); z-index:10;
  }
  .nota-polaroid img { width:100%; height:130px; object-fit:cover; display:block; }
  .nota-polaroid-caption { font-size:11px; color:#555; text-align:center; margin-top:6px; padding:0 4px; }
</style>

<!-- BANNERS -->
<?php if (!empty($banners)): ?>
<div class="row"><div class="col-md-12">
  <div class="tablon-banner-wrap">
    <?php foreach ($banners as $an): $gen = ($an['destino'] == '0'); ?>
    <div class="tablon-banner <?php echo $gen ? 'general' : 'area'; ?>">
      <span class="tablon-banner-icon glyphicon glyphicon-bullhorn"></span>
      <div style="flex:1;">
        <div class="tablon-banner-titulo"><?php echo htmlspecialchars($an['titulo']); ?></div>
        <div class="tablon-banner-contenido"><?php echo nl2br(htmlspecialchars($an['contenido'])); ?></div>
        <?php if (!empty($an['imagen'])): ?>
          <img src="uploads/anuncios/<?php echo htmlspecialchars($an['imagen']); ?>"
               style="max-height:80px;margin-top:8px;border-radius:4px;cursor:pointer;"
               onclick="verImgAnuncio('uploads/anuncios/<?php echo htmlspecialchars($an['imagen']); ?>')" alt="">
        <?php endif; ?>
        <div class="tablon-banner-pie">
          <?php echo htmlspecialchars(ucfirst($an['autor'])); ?> &middot;
          <?php echo date('d/m/Y', strtotime($an['created_at'])); ?>
          <?php if (!empty($an['fecha_exp'])): ?> &middot; Expira: <?php echo date('d/m/Y', strtotime($an['fecha_exp'])); ?><?php endif; ?>
          <?php if (!$gen): ?><span class="label label-warning" style="margin-left:6px;font-size:9px;">Solo tu área</span><?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div></div>
<?php endif; ?>

<!-- TABLÓN CORCHO -->
<?php if (!empty($corcho)): ?>
<div class="row"><div class="col-md-12">
  <div class="tablon-wrap">
    <div class="tablon-titulo">
      <h3>Bienvenido <span><?php echo remove_junk(ucfirst($user['name']));?> <?php echo remove_junk(ucfirst($user['ap_pat']));?> <?php echo remove_junk(ucfirst($user['ap_mat']));?></span></h3>
    </div>
    <div class="tablon-notas">
      <?php
        $i = 0;
        foreach ($corcho as $an):
          $tipo  = $an['tipo'] ?? 'sticky';
          $rot   = rand(-6, 6);
          $color = $nota_colores[$i % count($nota_colores)];
          $pin   = $pin_colores[$i % count($pin_colores)];
          $i++;
      ?>

      <?php if ($tipo === 'foto' && !empty($an['imagen'])): ?>
      <!-- POLAROID -->
      <div class="nota-polaroid" style="transform:rotate(<?php echo $rot; ?>deg);"
           onclick="verImgAnuncio('uploads/anuncios/<?php echo htmlspecialchars($an['imagen']); ?>')"
           title="<?php echo htmlspecialchars($an['titulo']); ?>">
        <div class="nota-pin" style="background:<?php echo $pin; ?>;"></div>
        <img src="uploads/anuncios/<?php echo htmlspecialchars($an['imagen']); ?>"
             alt="<?php echo htmlspecialchars($an['titulo']); ?>">
        <div class="nota-polaroid-caption"><?php echo htmlspecialchars($an['titulo']); ?></div>
      </div>

      <?php else: /* sticky (o foto sin imagen → fallback a sticky) */ ?>
      <!-- STICKY NOTE -->
      <div class="nota<?php echo !empty($an['imagen']) ? ' nota-clickable' : ''; ?>"
           style="background:<?php echo $color; ?>;transform:rotate(<?php echo $rot; ?>deg);"
           <?php if (!empty($an['imagen'])): ?>
           onclick="verImgAnuncio('uploads/anuncios/<?php echo htmlspecialchars($an['imagen']); ?>')"
           title="Clic para ver imagen"
           <?php endif; ?>>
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
        <?php if (!empty($an['imagen'])): ?>
          <span class="nota-foto-icon glyphicon glyphicon-camera" title="Ver imagen"></span>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <?php endforeach; ?>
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
