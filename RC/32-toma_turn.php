

<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Turno';
require_once('includes/load.php');
include_once('layouts/header-turn.php');
?>

<script language="JavaScript" type="text/javascript" src=".\libs\js\jquery-latest.js"></script>
<script>
$(document).ready(function() {
var refreshId = setInterval( function(){
$('#div-table-01').load('32-table.php');//actualizas el div automaticamente
}, 4000 );
});
</script>



  <div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingop clearfix">
  <strong>
  <a href="home"><span class="glyphicon-panel glyphicon-home"></span></a>
  <span style="font-size:25px;">Registro Civil</span>
    </div>
    <div class="panel-body">


    <script language="JavaScript" type="text/javascript" src=".\libs\js\jquery-latest.js"></script>
    <script>
      $(document).ready(function() {
        var refreshId = setInterval( function(){
        $('#div-table-02').load('32-date.php');//actualizas el div automaticamente
        }, 1000 );
        });
        </script>
        <table>
        <tbody>
          <td class="text-center"><div id="div-table-02"></div></strong></td>
        </tbody>
        </table>

    </div>
</div></div></div>

<div id="div-table-01">

<div class="row" id="div-table-01"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingop clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-search"></span>
  <span style="font-size:25px;">Cargando Datos</span>
  </strong>
    <div class="pull-right">
    <a class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Cargando</a>
    </div>
    </div>
    <div class="panel-body">
    <table class="table table-bordered table-striped" >
      <thead>
        <tr>
          <th class="text-center">Datos:</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="text-center">cargando.....</td>
        </tr>
      </tbody>
    </table>
  </div>

</div></div></div>

</div>

