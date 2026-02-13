<?php
  $page_title = 'Búsqueda por Código';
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
  <div class="panel-format-neutral clearfix">
    <strong>
      <span class="glyphicon-panel  glyphicon-blackboard"></span>
      <span>Busqueda de Equipos por Codigo (000000)</span>
    </strong>       
    <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-s glyphicon-arrow-left"></span> Regresar</a>
    </div>
  </div>
  <div class="panel-body">
    <form method="post" action="search_equip_code_js.php" autocomplete="off" id="sug-form-code">
      <div class="form-group"><div class="input-group">
        <span class="input-group-btn">
        <button type="submit" class="btn-search btn-primary"><span class="glyphicon-btn-s glyphicon-search"></span> Buscar por Codigo</button></span>
        <input style="width: 20%"; type="text" id="sug_input_code" class="form-control" name="title"  placeholder="Ingresar Codigo">
        <a href="search_equip_ns" class="btn-search-2 btn-warning"><span class="glyphicon-btn-s glyphicon-search"></span> Buscar por Numero de Serie</a>
      </div></div>
      <!-- <button id="result-code" class="list-group"></button> -->
    </form>
  </div>
  <form method="post" action="search_equip_code.php">
    <table class="table table-bordered">
      <thead>
        <th class="text-center"> No.:</th>
        <th class="text-center"> Codigo:</th>
        <th class="text-center"> C.I:</th>
        <th class="text-center"> Condición:</th>
        <th class="text-center"> Descripción:</th>
        <th class="text-center"> Lugar:</th>
        <th class="text-center"> Serie:</th>
        <th class="text-center"> IP:</th>
        <th class="text-center"> Asignado:</th>
        <th class="text-center"> Ingreso:</th>
        <th class="text-center"> Ultima Mod:</th>
        <th class="text-center"> Acciones:</th>
      </thead>
      <tbody  id="pro_info_code"> </tbody>
    </table>
  </form>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
