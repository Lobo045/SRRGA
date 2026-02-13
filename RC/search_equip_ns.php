<?php
  $page_title = 'Busqueda';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-6">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-headingwarn clearfix">
    <strong><span class="glyphicon-panel glyphicon-file"></span><span>Busqueda de Equipos por Numero de Serie (N/S)</span></strong>
      <div class="pull-right">
       <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar</a>
      </div>
  </div>
  <div class="panel-body">
    <form method="post" action="search_equip_ns_js.php" autocomplete="off" id="sug-form-serie">
      <div class="form-group"><div class="input-group">
        <span class="input-group-btn">
          <button type="submit" class="btn-search btn-warning"><span class="glyphicon-btn-s glyphicon-search"></span> Buscar por Serie</button>
        </span>
        <input style="width: 20%" type="text" id="sug_input_serie" class="form-control" name="title"  placeholder="Ingresar numero de Serie">
      </div></div>
        <button id="result-serie" class="list-group"></button>
    </form>
    <form method="post" action="search_equip_ns.php">
      <table class="table table-bordered">
        <thead>
          <th class="text-center"> No.:</th>
          <th class="text-center"> Codigo:</th>
          <th class="text-center"> C.I:</th>
          <th class="text-center"> Descripción:</th>
          <th class="text-center"> Lugar:</th>
          <th class="text-center"> Serie:</th>
          <th class="text-center"> IP:</th>
          <th class="text-center"> Asignado:</th>
          <th class="text-center"> Ingreso:</th>
          <th class="text-center"> Ultima Mod:</th>
          <th class="text-center"> Acciones:</th>
        </thead>
        <tbody  id="pro_info_serie"> </tbody>
      </table>
    </form>
  </div>
</div></div></div>


<?php include_once('layouts/footer.php'); ?>
