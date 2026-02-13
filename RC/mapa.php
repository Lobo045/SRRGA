<?php
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);

?>


<?php include_once('layouts/header.php'); ?>
  <div class="row">
     <div class="col-md-12">
     <?php echo display_msg($msg); ?>
     </div>
   
     <div class="panel-body">
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>
  <div class="row">
  <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
          <img class="img-tittle" src=".\libs\css\img\B\map.png">
            <span>Revisar Municipios</span>
         </strong>
</div>

<div>


<table class="table" style="width: 80%; display:block;">

<td class="text-center" style="width: 20%;">
</td>

<tr>
<th class="text-center">Pagina de INEGI, Para Revisar Se debe <u style="color: #B22222">"Seleccionar Entidad"</u>, despues Seleccione <u style="color: #B22222">"Territorio"</u> que se encuentra a la Derecha abajo del mapa, se desplegara un listado del lado Izquierdo, Seleccionar <u style="color: #B22222">"División municipal"</u>, En Seguida se Mostraran los Municipios Contados y Aceptados por el INEGI y SIDEA.</th>
</tr>
</table>

<table class="table" style="width: 80%; display:block;">
<td class="text-center" style="width: 10%;">
<img src=".\libs\images\map1.png" alt="RGA" height="250" width="400">
</td>

<td class="text-center" style="width: 10%;">
<img src=".\libs\images\map2.png" alt="RGA" height="250" width="400">
</td>

<td class="text-center" style="width: 10%;">
<img src=".\libs\images\map3.png" alt="RGA" height="250" width="400">
</td>

</table>
<table class="table" style=" width: 80%; display:block;">
<td class="text-center" style="width: 10%;">
<form target="_blank" action="http://www.cuentame.inegi.org.mx/Monografias/default.aspx?Tema=ME">
<button  type="submit" name="Nacimiento" class="btn btn-naci"><img class="img-botton" src=".\libs\css\img\W\Map.png">INEGI Maps</button>
</form>
</td>


</table>
</div>
</div>
    </div>
  </div>
  <?php include_once('layouts/footer.php'); ?>
