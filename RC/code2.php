<?php
  $page_title = 'Media';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>

<?php
 $date1 = make_date("Y-m");
 $date2 = make_date("Y-m");
 $tablelog  = 'user_log';
 $user = current_user();
 $urank = remove_junk(ucfirst($user['user_level']));
?>

<?php 
    if ($urank === '5')
    redirect('home.php',false);
    elseif ($urank === '4')
    echo'';
    elseif ($urank === '3')
    echo'';
    elseif ($urank === '2')
    echo'';
    elseif ($urank === '1')
    echo'';
    else
    redirect('home.php',false);
?>

<?php include_once('layouts/header.php'); ?>

<?php //Deteccion de Tamaño de Monitor
  if(!isset($_GET['Ancho']) && !isset($_GET['Alto']) )
  {
  echo "<script language=\"JavaScript\">
  <!-- 
  document.location=\"$PHP_SELF?Ancho=\"+screen.width+\"&Alto=\"+screen.height;
  //-->
  </script>";
  }
  else {
  if(isset($_GET['Ancho']) && isset($_GET['Alto'])) {
  // Resolución de pantalla detectada

  echo "Esta es tu resolucion de pantalla: Ancho= ".$_GET['Ancho']." y Alto= ".$_GET['Alto'];
  }
  else {
  //// error en la detección de resolución de pantalla
  echo "No se ha podido detectar la resolución de pantalla";
  }
  }
?>

<div class="row">
  <div class="col-md-6">
  <?php echo display_msg($msg); ?>
  </div>
</div>

<?php //Ventana Solicitudes Normales ?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingop clearfix">
          <strong>
            <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Solicitudes</span>
          </strong>
          <div class="pull-right">
          <td style="width: 5%;">
          

          </td>
          </div>
          </div>
          <div class="panel-body">
          <table class="table table-bordered table-striped" >

<!-- Modal-Nota -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#Modalnote"><img class="img-botton" src=".\libs\css\img\W\note.png">Nota</button>
</div>

<!-- Modal-Nota -->
<div class="modal fade" id="Modalnote" tabindex="-1" role="dialog" aria-labelledby="ModalnoteLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title" id="ModalnoteLabel">Demostracion</h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <div style=display: block;>
      <video id="myVideo" width=570  height=300 controls poster="vistaprevia.jpg">
      <source src=".\libs\video\prueba2.webm" type="video/webm">
        Lo sentimos. Este vídeo no puede ser reproducido en tu navegador.<br>
        La versión descargable está disponible en <a href="URL">Enlace</a>. 
      </video>
      </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" onclick="pauseVid()" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
</table>
</div>
</div>
</div>

<?php // Script Pausar Video con el boton Cerrar ?>
<script> 
var vid = document.getElementById("myVideo"); 
function playVid() { 
vid.play(); 
} 
function pauseVid() { 
vid.pause(); 
} 
</script>

<?php include_once('layouts/footer.php'); ?>
