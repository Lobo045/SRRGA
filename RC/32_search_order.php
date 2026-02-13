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
<div class="row">

  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
          <span class="glyphicon-panel  glyphicon-search"></span>
          <span>Busqueda de Orden por Certificado</span>
       </strong>

       <div class="pull-right">
       <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
      </div>
      <div class="panel-body">

    <form method="post" action="32_search_order_js.php" autocomplete="off" id="32-sug-form">
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-btn">
            <button type="submit" class="btn-search btn-primary"><span class="glyphicon-btn-s glyphicon-search"></span> Buscar Certificado</button>
          </span>
            <input style="width: 20%"; type="text" id="32_sug_input" class="form-control" name="title"  placeholder="Ingresar Certificado">
         </div>
         <button id="32-result-code" class="list-group"></button>
        </div>
    </form>

        <form method="post" action="32_search_order.php">
         <table class="table table-bordered">
           <thead>
            <th class="text-center"> No.:</th>
            <th class="text-center"> Nombre Difunto:</th>
            <th class="text-center"> Tipo Difunto:</th>
            <th class="text-center"> Certificado:</th>
            <th class="text-center"> Folio de Formato Inhumacion:</th>
            <th class="text-center"> Tipo:</th>
            <th class="text-center"> Usuario que Ingresa:</th>
            <th class="text-center"> Fecha de Ingreso:</th>
            <th class="text-center"> Usuario que Atiende:</th>
            <th class="text-center"> Fecha de Atendido:</th>
            <th class="text-center"> Fecha de Entrega:</th>
            <th class="text-center" style="width: 15%;"> Acciones::</th>
           </thead>
             <tbody  id="32_pro_info"> </tbody>
         </table>
       </form>
      </div>
    </div>
  </div>

</div>

<?php include_once('layouts/footer.php'); ?>
