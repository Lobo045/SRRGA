<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
ob_start();
require_once('0-includes_login/load.php');

if($session->isUserLoggedIn(true)) { redirect('clasificar', false);}
date_default_timezone_set('EST');

$navidad = 'no';

?>
<?php include_once('0-layouts_login/header-intro.php'); ?>
<?php include_once('0-libs_login/php/monitoring.php'); ?>

<!-- $navidad es un apartado del codigo para agregar copos de nieve ambientales al login. -->
      <?php if ($navidad === 'si'): ?>
          <!--NIEVE-->
            <script type="text/javascript">
            var snowmax = 25;
            var snowcolor = new Array("#ffffff", "#ffffff", "#ffffff");
            var snowtype = new Array("Arial Black", "Arial Narrow", "Times", "Arial", "Berlin");
            var snowletter = "🇲🇽";
            var sinkspeed = 1;
            var snowmaxsize = 30;
            var snowminsize = 20;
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


<?php if (isset($_GET["exit"])): ?>
  <?php session_destroy(); ?>
<?php endif; ?> 

<?php if ($_GET["data"] === 'logout'): ?>
  <?php $session->msg('w',"Expulsado por inactividad, vuelva a ingresar."); 
        redirect('/',false); ?> 
<?php endif; ?> 


<?PHP $browser = get_browser_name($_SERVER['HTTP_USER_AGENT']);?>


<?php if ($browser <> '5'): ?>
  <div class="login-page">
    <div class="text-center">
       <h3>Navegador no Compatible <?php echo remove_junk($browser);?></h3>
       <h4>Favor de usar el navegador 
       <FONT COLOR="#c14d36">Mozi</FONT><FONT COLOR="#c18836">ll</FONT><FONT COLOR="#bba154">a</FONT> 
       <FONT COLOR="#3660c1">Fi</FONT><FONT COLOR="367cc1">ref</FONT><FONT COLOR="#538dc6">ox</FONT>.</h4>
     </div>
<?php endif; ?> 
<?php if ($browser === '5'): ?>


<!-- AQUÍ ESTA EL CONTENIDO DE LA PÁGINA PRINCIPAL -->

  <div class="login-page">
    <div class="text-center">
       <h3>SISTEMA INTEGRAL DE PROCEDIMIENTOS INTERNOS DE LA DIRECCIÓN 
           GENERAL DEL REGISTRO CIVIL (SIPIDGRC)</h3>
       <h1>
       <?php /*<img src=".\0-libs_login\images\login\LogoRC-2.png" 
             alt="RC" Style="height:130; width:130; !important">*/ ?>

       <img class="img-login" src=".\0-libs_login\images\login\LogoR.png" alt="RC">
       <?php /*<img src=".\0-libs_login\images\login\LogoRC.png" alt="RC" 
             Style="height:130; width:130; !important"> */?>      
      </h1>

       <h3>Iniciar sesión</h3>
     </div> <!-- Fin del div class text-center, 
            este div es el contenido del centro del login -->

      <table>
        <td class="text-center" style="width: 05%;"></td>
        <td class="text-center" style="width: 20%;"><?php echo display_msg($msg); ?></td>
        <td class="text-center" style="width: 05%;"></td>
      </table>
      <form method="post" action="Loading" class="clearfix">

        <table>
        <td class="text-center" style="width: 4.5%;"></td>
        <td class="text-center" style="width: 5%;">
          <div class="form-group">
            <label for="username" class="control-label">Usuario:</label>
            <input type="name" class="form-control" name="username" 
            placeholder="Usuario" autocomplete="on" required>
          </div>
        </td>
        <td class="text-center" style="width: 4.5%;"></td>
        </table>


        <table>
        <td class="text-center" style="width: 5%;"></td>
        <td class="text-center" style="width: 5%;"> 
          <div class="form-group">
            <label for="Password" class="control-label">Contraseña:</label>
            <input type="password" name= "password" 
            class="form-control" placeholder="Contraseña" required>
          </div>
        </td>
        <td class="text-center" style="width: 5%;"></td>
        </table>

        <div class="form-button"><button type="submit" 
        class="btn btn-info pull-right" >Acceder</button> 
      </div>

<?php endif; ?> 

 <!-- NO TENGO CERTEZA SI ESTE FRAGMENTO DE CODIGO FUNCIONA PARA ALGO POR LO TANTO VOY 
      A COMENTARLO DE MOMENTO. 
      
<script type="text/javascript">
  if (localStorage) {
  $(window).unload(function() {
      localStorage.myPageDataArr = undefined;
    });
  }
</script> -->

<?php include_once('0-layouts_login/footer.php'); ?>
