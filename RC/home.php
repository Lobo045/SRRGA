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
          <!--NIEVE-->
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
          <!--FIN NIEVE-->
      <?php endif; ?>
         <h2>Bienvenido <span><?php echo remove_junk(ucfirst($user['name']));?> <?php echo remove_junk(ucfirst($user['ap_pat']));?> <?php echo remove_junk(ucfirst($user['ap_mat']));?></span></h2>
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


  <?php include_once('layouts/footer.php'); ?>
