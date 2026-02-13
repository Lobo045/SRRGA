<?php
  $page_title = 'Busqueda';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Λ-a-data.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
?>

  <div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
  </div></div></div>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-search"></span><span>Buscar Documento</span></strong>
        <div class="pull-right">
          <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
    </div>
    <div class="panel-body">
      <form method="post" action="Λ-search_doc_js.php" autocomplete="off" id="sug-form-doc">
        <div class="form-group"><div class="input-group">
          <span class="input-group-btn"><button type="submit" class="btn-search btn-primary"><span class="glyphicon-btn-s glyphicon-search"></span> Buscar</button></span>
            <input style="width: 20%"; type="text" id="sug_input_doc" class="form-control" name="title"  placeholder="Ingresar Control Interno">
        </div>
        <button id="result-doc" class="list-group"></button>
    </div>
    <form method="post" action="Λ-search_doc">
      <table class="table table-bordered table-striped">
        <thead>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 10%;">No Interno:</th>
          <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
          <th class="text-center" style="width: 10%;">Ingresa:</th>
          <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
          <th class="text-center" style="width: 10%;">Fecha de Ultimo Mov:</th>
          <th class="text-center" style="width: 1%;">Estatus:</th>
          <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-eye-open" title="Cantidad de vistas de los Coordinadores" data-toggle="tooltip"></span></th>
          <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-send" title="Respuestas enviadas por los Coordinadores" data-toggle="tooltip"></span></th>
          <th class="text-center" style="width: 20%;">Acciones:</th>
        </thead>
        <tbody  id="pro_info_doc"> </tbody>
      </table>
    </form>
  </div></div></div>
<?php include_once('layouts/footer.php'); ?>
